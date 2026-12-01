<?php

namespace App\Http\Controllers;

use App\Models\TransferLimit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LimitController extends Controller
{
    // Show the limit settings page
    public function edit(Request $request)
    {
        $userId = $request->user()->id;
        $limit = TransferLimit::forUser($userId);

        $usedCents = TransferLimit::usedTodayCents($userId);
        $dailyCents = (int) round(((float) $limit->daily_limit) * 100);

        return view('limits.edit', [
            'limit' => $limit,
            'usedToday' => $usedCents / 100,
            'remainingToday' => max(0, $dailyCents - $usedCents) / 100,
            'ranges' => config('bank.limits'),
        ]);
    }

    // Save new limits
    public function update(Request $request)
    {
        $per = config('bank.limits.per_transaction');
        $daily = config('bank.limits.daily');

        $data = $request->validate([
            'per_transaction_limit' => [
                'required', 'numeric', 'decimal:0,2',
                'min:' . $per['min'], 'max:' . $per['max'],
                'lte:daily_limit',
            ],
            'daily_limit' => [
                'required', 'numeric', 'decimal:0,2',
                'min:' . $daily['min'], 'max:' . $daily['max'],
            ],
            'transaction_pin' => ['required', 'digits_between:4,6'],
        ], [
            'per_transaction_limit.lte' => 'The per-transaction limit cannot be higher than the daily limit.',
        ]);

        $user = $request->user();

        if (
            !$user->transaction_pin ||
            !Hash::check($data['transaction_pin'], $user->transaction_pin)
        ) {
            return back()
                ->withErrors(['transaction_pin' => 'Incorrect transaction PIN.'])
                ->withInput($request->except('transaction_pin'));
        }

        $limit = TransferLimit::forUser($user->id);

        $limit->update([
            'per_transaction_limit' => number_format((float) $data['per_transaction_limit'], 2, '.', ''),
            'daily_limit' => number_format((float) $data['daily_limit'], 2, '.', ''),
        ]);

        return redirect()
            ->route('limits.edit')
            ->with('success', 'Transfer limits updated.');
    }
}