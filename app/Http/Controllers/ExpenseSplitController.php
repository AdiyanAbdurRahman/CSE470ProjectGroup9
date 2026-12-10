<?php

namespace App\Http\Controllers;

use App\Models\ExpenseShare;
use App\Models\SharedExpense;
use App\Models\Transaction;
use App\Models\TransferLimit;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ExpenseSplitController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $myExpenses = SharedExpense::where('creator_id', $userId)
            ->with('shares.user')
            ->latest()
            ->get();

        $myShares = ExpenseShare::where('user_id', $userId)
            ->with('expense.creator')
            ->latest()
            ->get();

        return view('split.index', [
            'myExpenses' => $myExpenses,
            'myShares' => $myShares,
        ]);
    }

    public function create(Request $request)
    {
        $friends = User::where('role', 'customer')
            ->where('id', '!=', $request->user()->id)
            ->orderBy('name')
            ->get();

        return view('split.create', [
            'friends' => $friends,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'total_amount' => 'required|numeric|min:1|decimal:0,2',
            'split_type' => 'required|in:equal,custom',
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id',
            'custom_amounts' => 'nullable|array',
        ]);

        $creator = $request->user();
        $totalCents = (int) round($data['total_amount'] * 100);

        $participantIds = [];
        foreach ($data['participants'] as $id) {
            $id = (int) $id;

            if ($id == $creator->id) {
                continue;
            }

            $friend = User::find($id);

            if (!$friend || $friend->role !== 'customer') {
                return back()
                    ->withErrors(['participants' => 'Only customers can be added to a split.'])
                    ->withInput();
            }

            $participantIds[] = $id;
        }

        $participantIds = array_values(array_unique($participantIds));

        if (count($participantIds) == 0) {
            return back()
                ->withErrors(['participants' => 'Pick at least one friend.'])
                ->withInput();
        }

        $shareCents = [];

        if ($data['split_type'] == 'equal') {
            $count = count($participantIds);
            $baseShare = intdiv($totalCents, $count);
            $remainder = $totalCents % $count;

            foreach ($participantIds as $index => $id) {
                $shareCents[$id] = $baseShare;

                if ($index == $count - 1) {
                    $shareCents[$id] = $baseShare + $remainder;
                }
            }
        } else {
            $customAmounts = $data['custom_amounts'] ?? [];
            $sumCents = 0;

            foreach ($participantIds as $id) {
                $typed = $customAmounts[$id] ?? 0;
                $cents = (int) round(((float) $typed) * 100);

                if ($cents <= 0) {
                    return back()
                        ->withErrors(['custom_amounts' => 'Enter an amount for every friend you picked.'])
                        ->withInput();
                }

                $shareCents[$id] = $cents;
                $sumCents = $sumCents + $cents;
            }

            if ($sumCents != $totalCents) {
                return back()
                    ->withErrors(['custom_amounts' => 'The custom amounts must add up to the total amount.'])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($creator, $data, $shareCents) {
            $expense = SharedExpense::create([
                'creator_id' => $creator->id,
                'title' => $data['title'],
                'total_amount' => number_format($data['total_amount'], 2, '.', ''),
                'split_type' => $data['split_type'],
            ]);

            foreach ($shareCents as $userId => $cents) {
                ExpenseShare::create([
                    'shared_expense_id' => $expense->id,
                    'user_id' => $userId,
                    'amount' => number_format($cents / 100, 2, '.', ''),
                    'status' => 'pending',
                ]);
            }
        });

        return redirect()
            ->route('split.index')
            ->with('success', 'Shared expense created.');
    }

        public function pay(Request $request, $id)
    {
        $request->validate([
            'pin' => 'required|digits_between:4,6',
        ]);

        $payer = $request->user();

        $share = ExpenseShare::where('id', $id)
            ->where('user_id', $payer->id)
            ->with('expense.creator')
            ->firstOrFail();

        if (!$payer->transaction_pin || !Hash::check($request->pin, $payer->transaction_pin)) {
            return back()->withErrors(['pin' => 'Incorrect transaction PIN.']);
        }

        $creator = $share->expense->creator;

        $amount = number_format((float) $share->amount, 2, '.', '');
        $amountInCents = (int) str_replace('.', '', $amount);

        $payerWallet = Wallet::firstOrCreate(
            ['user_id' => $payer->id],
            ['balance' => 0]
        );

        $creatorWallet = Wallet::firstOrCreate(
            ['user_id' => $creator->id],
            ['balance' => 0]
        );

        $reference = 'SPL-' . Str::upper((string) Str::uuid());

        try {
            DB::transaction(function () use ($share, $payer, $creator, $payerWallet, $creatorWallet, $amount, $amountInCents, $reference) {

                // lock the share row so it cannot be paid twice
                $lockedShare = ExpenseShare::where('id', $share->id)->lockForUpdate()->first();

                if ($lockedShare->status != 'pending') {
                    throw new \RuntimeException('This share is already paid.');
                }

                // lock both wallets in id order
                $wallets = Wallet::whereIn('id', [$payerWallet->id, $creatorWallet->id])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('user_id');

                $lockedPayerWallet = $wallets->get($payer->id);
                $lockedCreatorWallet = $wallets->get($creator->id);

                $limitError = TransferLimit::check($payer->id, $amountInCents);

                if ($limitError !== null) {
                    throw new \RuntimeException($limitError);
                }

                $balanceInCents = (int) str_replace(
                    '.',
                    '',
                    number_format((float) $lockedPayerWallet->balance, 2, '.', '')
                );

                if ($balanceInCents < $amountInCents) {
                    throw new \RuntimeException('Insufficient wallet balance.');
                }

                $lockedPayerWallet->decrement('balance', $amount);
                $lockedCreatorWallet->increment('balance', $amount);

                Transaction::create([
                    'user_id' => $payer->id,
                    'wallet_id' => $lockedPayerWallet->id,
                    'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                    'transfer_reference' => $reference,
                    'type' => 'split_debit',
                    'amount' => $amount,
                    'status' => 'successful',
                    'description' => 'Split share paid to ' . $creator->email,
                ]);

                Transaction::create([
                    'user_id' => $creator->id,
                    'wallet_id' => $lockedCreatorWallet->id,
                    'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                    'transfer_reference' => $reference,
                    'type' => 'split_credit',
                    'amount' => $amount,
                    'status' => 'successful',
                    'description' => 'Split share received from ' . $payer->email,
                ]);

                $lockedShare->status = 'paid';
                $lockedShare->paid_at = now();
                $lockedShare->save();
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['pin' => $exception->getMessage()]);
        }

        return redirect()
            ->route('split.index')
            ->with('success', 'Your share was paid.');
    }


}