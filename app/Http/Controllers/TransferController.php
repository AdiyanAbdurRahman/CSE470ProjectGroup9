<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\TransferLimit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TransferController extends Controller
{
    public function create()
    {
        return view('transfer.create');
    }

    public function store(Request $request)
    {
        $minAmount = config('bank.transfers.min_amount', 1);
        $maxAmount = config('bank.transfers.max_amount');

        $amountRules = [
            'required',
            'numeric',
            'decimal:0,2',
            'min:' . $minAmount,
        ];

        if ($maxAmount !== null && $maxAmount !== '') {
            $amountRules[] = 'max:' . $maxAmount;
        }

        $data = $request->validate([
            'receiver_email' => [
                'required',
                'email',
                'exists:users,email',
            ],
            'amount' => $amountRules,
            'transaction_pin' => [
                'required',
                'digits_between:4,6',
            ],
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

        // Find the receiver by email.
        $receiver = User::where('email', $data['receiver_email'])->first();

        if (!$receiver || $receiver->role !== 'customer') {
            return back()
                ->withErrors(['receiver_email' => 'The recipient account is not eligible to receive transfers.'])
                ->withInput();
        }

        // Prevent sending money to yourself.
        if ($sender->id === $receiver->id) {
            return back()
                ->withErrors(['receiver_email' => 'You cannot transfer money to your own account.'])
                ->withInput();
        }

        $amount = number_format((float) $data['amount'], 2, '.', '');
        $amountInCents = (int) str_replace('.', '', $amount);

        // Ensure both customers have wallets.
        $senderWallet = Wallet::firstOrCreate(
            ['user_id' => $sender->id],
            ['balance' => 0]
        );

        $receiverWallet = Wallet::firstOrCreate(
            ['user_id' => $receiver->id],
            ['balance' => 0]
        );

        // One database transaction ensures both sides succeed or neither does.
        $transferReference = 'TRF-' . Str::upper((string) Str::uuid());

        try {
            DB::transaction(function () use (
                $sender,
                $receiver,
                $senderWallet,
                $receiverWallet,
                $amount,
                $amountInCents,
                $transferReference
            ) {
                // Lock wallets in ID order to reduce deadlock risk.
                $wallets = Wallet::whereIn('id', [
                    $senderWallet->id,
                    $receiverWallet->id,
                ])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('user_id');

                $lockedSenderWallet = $wallets->get($sender->id);
                $lockedReceiverWallet = $wallets->get($receiver->id);

                if (!$lockedSenderWallet || !$lockedReceiverWallet) {
                    throw new \RuntimeException('A wallet could not be found.');
                }
                
                // F10: Enforce the sender's transfer limits.
                $limitError = TransferLimit::check($sender->id, $amountInCents);

                if ($limitError !== null) {
                    throw new \RuntimeException($limitError);
                }

                // Compare balances in cents to avoid floating-point comparisons.
                $balanceInCents = (int) str_replace(
                    '.',
                    '',
                    number_format((float) $lockedSenderWallet->balance, 2, '.', '')
                );

                if ($balanceInCents < $amountInCents) {
                    throw new \RuntimeException('Insufficient wallet balance.');
                }

                // Update both balances.
                $lockedSenderWallet->decrement('balance', $amount);
                $lockedReceiverWallet->increment('balance', $amount);

                // Record the sender's debit.
                Transaction::create([
                    'user_id' => $sender->id,
                    'wallet_id' => $lockedSenderWallet->id,
                    'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                    'transfer_reference' => $transferReference,
                    'type' => 'transfer_debit',
                    'amount' => $amount,
                    'status' => 'successful',
                    'description' => 'Money transferred to ' . $receiver->email,
                ]);

                // Record the receiver's credit.
                Transaction::create([
                    'user_id' => $receiver->id,
                    'wallet_id' => $lockedReceiverWallet->id,
                    'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                    'transfer_reference' => $transferReference,
                    'type' => 'transfer_credit',
                    'amount' => $amount,
                    'status' => 'successful',
                    'description' => 'Money received from ' . $sender->email,
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()
                ->withErrors(['amount' => $exception->getMessage()])
                ->withInput($request->except('transaction_pin'));
        }

        return redirect()
            ->route('transfer.receipt', $transferReference)
            ->with('success', 'Money transferred successfully.');
    }

    public function receipt(Request $request, string $transferReference)
    {
        $transactions = Transaction::where('transfer_reference', $transferReference)
            ->with('user')
            ->get();

        // Only the sender or receiver can view this receipt.
        abort_unless(
            $transactions->contains('user_id', $request->user()->id),
            404
        );

        abort_unless($transactions->count() === 2, 404);

        return view('transfer.receipt', [
            'transactions' => $transactions,
            'transferReference' => $transferReference,
        ]);
    }
}
