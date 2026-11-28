<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SavingsGoalController extends Controller
{
    public function index(Request $request)
    {
        $goals = SavingsGoal::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('savings.index', ['goals' => $goals]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'target_amount' => 'required|numeric|min:1|max:10000000',
        ]);

        SavingsGoal::create([
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'target_amount' => $request->target_amount,
            'saved_amount' => 0,
        ]);

        return redirect()
            ->route('savings.index')
            ->with('success', 'Savings goal created!');
    }

    public function addMoney(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'pin' => 'required|string',
        ]);

        $user = $request->user();

        if (!$user->transaction_pin || !Hash::check($request->pin, $user->transaction_pin)) {
            return redirect()
                ->route('savings.index')
                ->withErrors(['pin' => 'Wrong PIN. Please try again.']);
        }

        // TODO: frozen account check (Arnob F04)

        $amount = number_format((float) $request->amount, 2, '.', '');
        $amountInCents = (int) str_replace('.', '', $amount);

        $user->wallet()->firstOrCreate([], ['balance' => 0.00]);

        $message = DB::transaction(function () use ($user, $id, $amount, $amountInCents) {
            $wallet = $user->wallet()->lockForUpdate()->firstOrFail();

            $goal = SavingsGoal::where('id', $id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $targetInCents = (int) str_replace('.', '', number_format((float) $goal->target_amount, 2, '.', ''));
            $savedInCents = (int) str_replace('.', '', number_format((float) $goal->saved_amount, 2, '.', ''));
            $remainingInCents = $targetInCents - $savedInCents;

            if ($amountInCents > $remainingInCents) {
                return 'Amount is more than what is left for this goal.';
            }

            $balanceInCents = (int) str_replace('.', '', number_format((float) $wallet->balance, 2, '.', ''));

            if ($balanceInCents < $amountInCents) {
                return 'Insufficient wallet balance. Please top up your wallet.';
            }

            $wallet->decrement('balance', $amount);
            $goal->increment('saved_amount', $amount);

            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'reference_number' => 'SAV-' . Str::upper((string) Str::uuid()),
                'type' => 'savings_deposit',
                'amount' => $amount,
                'status' => 'successful',
                'description' => 'Added to savings goal: ' . $goal->name,
            ]);

            return null;
        });

        if ($message !== null) {
            return redirect()
                ->route('savings.index')
                ->withErrors(['amount' => $message]);
        }

        return redirect()
            ->route('savings.index')
            ->with('success', 'Money added to your goal!');
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'pin' => 'required|string',
        ]);

        $user = $request->user();

        if (!$user->transaction_pin || !Hash::check($request->pin, $user->transaction_pin)) {
            return redirect()
                ->route('savings.index')
                ->withErrors(['pin' => 'Wrong PIN. Please try again.']);
        }

        $user->wallet()->firstOrCreate([], ['balance' => 0.00]);

        DB::transaction(function () use ($user, $id) {
            $wallet = $user->wallet()->lockForUpdate()->firstOrFail();

            $goal = SavingsGoal::where('id', $id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $savedAmount = number_format((float) $goal->saved_amount, 2, '.', '');

            if ((float) $savedAmount > 0) {
                $wallet->increment('balance', $savedAmount);

                Transaction::create([
                    'user_id' => $user->id,
                    'wallet_id' => $wallet->id,
                    'reference_number' => 'SAV-' . Str::upper((string) Str::uuid()),
                    'type' => 'savings_refund',
                    'amount' => $savedAmount,
                    'status' => 'successful',
                    'description' => 'Returned from savings goal: ' . $goal->name,
                ]);
            }

            $goal->delete();
        });

        return redirect()
            ->route('savings.index')
            ->with('success', 'Goal deleted. Saved money was returned to your wallet.');
    }
}