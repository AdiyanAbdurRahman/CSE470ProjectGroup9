<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class WalletController extends Controller
{
    // Display wallet and recent transactions
    public function index(Request $request)
    {
        $wallet = $request->user()->wallet()->firstOrCreate(
            [],
            ['balance' => 0.00]
        );

        $transactions = $request->user()
            ->transactions()
            ->latest()
            ->paginate(10);

        return view('wallet.index', compact(
            'wallet',
            'transactions'
        ));
    }

    // Display wallet top-up form
    public function topup()
    {
        auth()->user()->wallet()->firstOrCreate(
            [],
            ['balance' => 0.00]
        );

        return view('wallet.topup');
    }

    // Process simulated wallet top-up
    public function processTopup(Request $request)
    {
        // Validate submitted information
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1|max:1000000',
            'cardholder_name' => 'required|string|max:100',
            'card_number' => [
                'required',
                'string',
                'regex:/^[0-9\s-]+$/',
                'max:23',
            ],
            'expiry' => [
                'required',
                'regex:/^(0[1-9]|1[0-2])\/\d{2}$/',
            ],
            'cvv' => 'required|digits_between:3,4',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except([
                    'card_number',
                    'cvv'
                ]));
        }

        $validated = $validator->validated();

        // Normalize card number
        $cardNumber = preg_replace(
            '/[\s-]/',
            '',
            $validated['card_number']
        );

        // Check card number length and checksum
        if (
            strlen($cardNumber) < 13 ||
            strlen($cardNumber) > 19 ||
            !$this->isValidCardNumber($cardNumber)
        ) {
            return back()
                ->withErrors([
                    'card_number' => 'Please enter a valid simulated card number.'
                ])
                ->withInput($request->except([
                    'card_number',
                    'cvv'
                ]));
        }

        // Validate card expiry date
        $expiry = Carbon::createFromFormat(
            '!m/y',
            $validated['expiry']
        );

        if ($expiry->endOfMonth()->lt(now()->startOfDay())) {
            return back()
                ->withErrors([
                    'expiry' => 'Your card has expired.'
                ])
                ->withInput($request->except([
                    'card_number',
                    'cvv'
                ]));
        }

        $user = $request->user();

        // Ensure customer has a wallet
        $user->wallet()->firstOrCreate(
            [],
            ['balance' => 0.00]
        );

        $amount = $validated['amount'];

        // Simulate successful payment and update wallet
        $transaction = DB::transaction(function () use (
            $user,
            $amount
        ) {
            $wallet = Wallet::where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Add funds to wallet
            $wallet->increment('balance', $amount);

            // Create transaction record
            return Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'reference_number' => 'TOPUP-' . Str::upper(
                    Str::random(12)
                ),
                'type' => 'wallet_topup',
                'amount' => $amount,
                'status' => 'successful',
                'description' => 'Simulated wallet top-up',
            ]);
        });

        return redirect()
            ->route('wallet.receipt', $transaction->id)
            ->with('success', 'Wallet top-up completed successfully!');
    }

    // Display transaction receipt
    public function receipt(Request $request, Transaction $transaction)
    {
        // Customers can only view their own receipts
        abort_if(
            $transaction->user_id !== $request->user()->id,
            404
        );

        return view('wallet.receipt', compact('transaction'));
    }

    // Validate card number using Luhn algorithm
    private function isValidCardNumber(string $number): bool
    {
        $sum = 0;
        $alternate = false;

        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int) $number[$i];

            if ($alternate) {
                $digit *= 2;

                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $alternate = !$alternate;
        }

        return $sum % 10 === 0;
    }
}
