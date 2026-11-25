<?php

namespace App\Http\Controllers;

use App\Models\Operator;
use App\Models\Recharge;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RechargeController extends Controller
{
    public function form()
    {
        $operators = Operator::all();

        return view('recharge.form', ['operators' => $operators]);
    }

    public function pay(Request $request)
    {
        $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'phone_number' => ['required', 'regex:/^01[0-9]{9}$/'],
            'amount' => 'required|numeric|min:10|max:5000',
            'pin' => 'required|string',
        ]);

        $user = $request->user();

        if (!$user->transaction_pin || !Hash::check($request->pin, $user->transaction_pin)) {
            return redirect()
                ->route('recharge.form')
                ->withErrors(['pin' => 'Wrong PIN. Please try again.'])
                ->withInput($request->except('pin'));
        }

        // TODO: frozen account check (Arnob F04)

        $operator = Operator::findOrFail($request->operator_id);
        $prefixes = [
        'Grameenphone' => ['017', '013'],
        'Robi' => ['018'],
        'Banglalink' => ['019', '014'],
        'Airtel' => ['016'],
    ];

    $firstThree = substr($request->phone_number, 0, 3);
    $allowedPrefixes = $prefixes[$operator->name] ?? [];

    if (!in_array($firstThree, $allowedPrefixes)) {
        return redirect()
            ->route('recharge.form')
            ->withErrors(['phone_number' => 'This number does not match the selected operator.'])
            ->withInput($request->except('pin'));
    }
        $amount = number_format((float) $request->amount, 2, '.', '');
        $amountInCents = (int) str_replace('.', '', $amount);
        $transactionReference = 'RCH-' . Str::upper((string) Str::uuid());

        $user->wallet()->firstOrCreate([], ['balance' => 0.00]);

        $done = DB::transaction(function () use ($user, $operator, $request, $amount, $amountInCents, $transactionReference) {
            $wallet = $user->wallet()->lockForUpdate()->firstOrFail();

            $balanceInCents = (int) str_replace('.', '', number_format((float) $wallet->balance, 2, '.', ''));

            if ($balanceInCents < $amountInCents) {
                return false;
            }

            $wallet->decrement('balance', $amount);

            Recharge::create([
                'user_id' => $user->id,
                'operator_id' => $operator->id,
                'phone_number' => $request->phone_number,
                'amount' => $amount,
                'status' => 'success',
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'reference_number' => $transactionReference,
                'customer_reference' => $request->phone_number,
                'type' => 'mobile_recharge',
                'amount' => $amount,
                'status' => 'successful',
                'description' => $operator->name . ' recharge - Phone: ' . $request->phone_number,
            ]);

            return true;
        });

        if (!$done) {
            return redirect()
                ->route('recharge.form')
                ->withErrors(['amount' => 'Insufficient wallet balance. Please top up your wallet.'])
                ->withInput($request->except('pin'));
        }

        return redirect()
            ->route('recharge.form')
            ->with('success', 'Recharge successful!');
    }
}