<?php

namespace App\Http\Controllers;

use App\Models\Biller;
use App\Models\BillPayment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BillPaymentController extends Controller
{
    public function form()
    {
        $billers = Biller::all();

        return view('payments.form', ['billers' => $billers]);
    }

    public function preview(Request $request)
    {
        $request->validate([
            'biller_id' => 'required|exists:billers,id',
            'reference_number' => 'required|string|max:50',
        ]);

        $biller = Biller::findOrFail($request->biller_id);
        $amount = $biller->sample_amount;

        return view('payments.preview', [
            'biller' => $biller,
            'reference_number' => $request->reference_number,
            'amount' => $amount,
        ]);
    }

    public function pay(Request $request)
    {
        $request->validate([
            'biller_id' => 'required|exists:billers,id',
            'reference_number' => 'required|string|max:50',
            'pin' => 'required|string',
        ]);

        $user = $request->user();

        // Verify the customer's transaction PIN.
        if (
            !$user->transaction_pin ||
            !Hash::check($request->pin, $user->transaction_pin)
        ) {
            return redirect()
                ->route('payments.form')
                ->withErrors(['pin' => 'Wrong PIN. Please try again.'])
                ->withInput($request->except('pin'));
        }

        $biller = Biller::findOrFail($request->biller_id);
        $amount = number_format((float) $biller->sample_amount, 2, '.', '');

        // Ensure the customer has a wallet.
        $user->wallet()->firstOrCreate(
            [],
            ['balance' => 0.00]
        );

        // Convert monetary values to integer cents for comparison.
        $amountInCents = (int) str_replace('.', '', $amount);

        // Generate a unique reference for the shared transaction history.
        $transactionReference = 'BILL-' . Str::upper((string) Str::uuid());

        // Deduction and both records are committed together.
        $paymentSuccessful = DB::transaction(function () use (
            $user,
            $biller,
            $amount,
            $amountInCents,
            $request,
            $transactionReference
        ) {
            $wallet = $user->wallet()
                ->lockForUpdate()
                ->firstOrFail();

            $balanceInCents = (int) str_replace(
                '.',
                '',
                number_format((float) $wallet->balance, 2, '.', '')
            );

            // Prevent payment if the wallet balance is insufficient.
            if ($balanceInCents < $amountInCents) {
                return false;
            }

            // Deduct the bill amount from the wallet.
            $wallet->decrement('balance', $amount);

            // Save the original bill payment record.
            BillPayment::create([
                'user_id' => $user->id,
                'biller_id' => $biller->id,
                'reference_number' => $request->reference_number,
                'amount' => $amount,
                'status' => 'success',
            ]);

            // Save the shared transaction history record.
            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'reference_number' => $transactionReference,
                'customer_reference' => $request->reference_number,
                'type' => 'bill_payment',
                'amount' => $amount,
                'status' => 'successful',
                'description' => $biller->name .
                    ' bill payment - Customer reference: ' .
                    $request->reference_number,
            ]);

            return true;
        });

        if (!$paymentSuccessful) {
            return redirect()
                ->route('payments.form')
                ->withErrors([
                    'pin' => 'Insufficient wallet balance. Please top up your wallet.',
                ])
                ->withInput($request->except('pin'));
        }

        return redirect()
            ->route('payments.form')
            ->with('success', 'Bill paid successfully using your wallet!');
    }
}