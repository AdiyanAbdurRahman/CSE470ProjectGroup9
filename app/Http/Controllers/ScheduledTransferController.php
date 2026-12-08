<?php

namespace App\Http\Controllers;

use App\Models\ScheduledTransfer;
use App\Models\TransferLimit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ScheduledTransferController extends Controller
{
    // How far ahead a transfer can be scheduled.
    private const MAX_DAYS_AHEAD = 90;

    // List the customer's scheduled transfers
    public function index(Request $request)
    {
        $scheduledTransfers = ScheduledTransfer::where('user_id', $request->user()->id)
            ->with('receiver')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('scheduled_for')
            ->paginate(10);

        return view('scheduled.index', compact('scheduledTransfers'));
    }

    // Show the form to schedule a transfer
    public function create()
    {
        return view('scheduled.create', [
            'minDate' => now()->addDay()->toDateString(),
            'maxDate' => now()->addDays(self::MAX_DAYS_AHEAD)->toDateString(),
            'minAmount' => config('bank.transfers.min_amount', 1),
            'maxAmount' => config('bank.transfers.max_amount'),
        ]);
    }

    // Save a new scheduled transfer
    public function store(Request $request)
    {
        $minAmount = config('bank.transfers.min_amount', 1);
        $maxAmount = config('bank.transfers.max_amount');

        $amountRules = ['required', 'numeric', 'decimal:0,2', 'min:' . $minAmount];

        if ($maxAmount !== null && $maxAmount !== '') {
            $amountRules[] = 'max:' . $maxAmount;
        }

        $data = $request->validate([
            'receiver_email' => ['required', 'email', 'exists:users,email'],
            'amount' => $amountRules,
            'scheduled_for' => [
                'required',
                'date_format:Y-m-d',
                'after:today',
                'before_or_equal:' . now()->addDays(self::MAX_DAYS_AHEAD)->toDateString(),
            ],
            'note' => ['nullable', 'string', 'max:150'],
            'transaction_pin' => ['required', 'digits_between:4,6'],
        ], [
            'scheduled_for.after' => 'The transfer date must be in the future.',
            'scheduled_for.before_or_equal' => 'You can schedule at most ' . self::MAX_DAYS_AHEAD . ' days ahead.',
        ]);

        $sender = $request->user();

        // Verify the sender's transaction PIN.
        if (
            !$sender->transaction_pin ||
            !Hash::check($data['transaction_pin'], $sender->transaction_pin)
        ) {
            return back()
                ->withErrors(['transaction_pin' => 'Incorrect transaction PIN.'])
                ->withInput($request->except('transaction_pin'));
        }

        $receiver = User::where('email', $data['receiver_email'])->first();

        if (!$receiver || $receiver->role !== 'customer') {
            return back()
                ->withErrors(['receiver_email' => 'The recipient account is not eligible to receive transfers.'])
                ->withInput($request->except('transaction_pin'));
        }

        if ($sender->id === $receiver->id) {
            return back()
                ->withErrors(['receiver_email' => 'You cannot schedule a transfer to your own account.'])
                ->withInput($request->except('transaction_pin'));
        }

        // Early check against the per-transaction limit (F10).
        // The daily limit and balance are checked when the transfer runs.
        $amountCents = (int) round(((float) $data['amount']) * 100);
        $limit = TransferLimit::forUser($sender->id);
        $perTransactionCents = (int) round(((float) $limit->per_transaction_limit) * 100);

        if ($amountCents > $perTransactionCents) {
            return back()
                ->withErrors(['amount' => 'This amount exceeds your per-transaction limit of '
                    . number_format($perTransactionCents / 100, 2) . '.'])
                ->withInput($request->except('transaction_pin'));
        }

        ScheduledTransfer::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => number_format($amountCents / 100, 2, '.', ''),
            'scheduled_for' => $data['scheduled_for'],
            'note' => $data['note'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('scheduled.index')
            ->with('success', 'Transfer scheduled for ' . $data['scheduled_for'] . '.');
    }

    // Cancel a pending scheduled transfer
    public function cancel(Request $request, ScheduledTransfer $scheduledTransfer)
    {
        // Customers can only cancel their own scheduled transfers.
        abort_unless($scheduledTransfer->user_id === $request->user()->id, 404);

        // Lock the row so it cannot be cancelled while the scheduler is running it.
        $cancelled = DB::transaction(function () use ($scheduledTransfer) {
            $locked = ScheduledTransfer::whereKey($scheduledTransfer->id)
                ->lockForUpdate()
                ->first();

            if (!$locked || !$locked->isPending()) {
                return false;
            }

            $locked->update([
                'status' => 'cancelled',
                'processed_at' => now(),
            ]);

            return true;
        });

        if (!$cancelled) {
            return back()->withErrors(['cancel' => 'Only pending transfers can be cancelled.']);
        }

        return redirect()
            ->route('scheduled.index')
            ->with('success', 'Scheduled transfer cancelled.');
    }
}