<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AccountStatementController extends Controller
{
    private array $creditTypes = [
        'wallet_topup',
        'transfer_credit',
        'cash_out_credit',
        'split_credit',
        'savings_refund',
    ];

    private array $debitTypes = [
        'transfer_debit',
        'bill_payment',
        'cash_out',
        'cash_out_fee',
        'split_debit',
        'mobile_recharge',
        'savings_deposit',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = !empty($filters['date_from'])
            ? Carbon::parse($filters['date_from'])->startOfDay()
            : now()->startOfMonth();

        $dateTo = !empty($filters['date_to'])
            ? Carbon::parse($filters['date_to'])->endOfDay()
            : now()->endOfDay();

        $user = $request->user();
        $wallet = $user->wallet;

        $transactions = Transaction::where('user_id', $user->id)
            ->where('status', 'successful')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->orderBy('created_at')
            ->get();

        $movementAfterStart = Transaction::where('user_id', $user->id)
            ->where('status', 'successful')
            ->where('created_at', '>=', $dateFrom)
            ->get();

        $netAfterStart = $this->calculateNetMovement($movementAfterStart);
        $periodNet = $this->calculateNetMovement($transactions);

        $currentBalance = (float) ($wallet?->balance ?? 0);

        $openingBalance = $currentBalance - $netAfterStart;
        $closingBalance = $openingBalance + $periodNet;

        return view('statements.index', compact(
            'transactions',
            'dateFrom',
            'dateTo',
            'openingBalance',
            'closingBalance',
            'currentBalance'
        ));
    }

    public function download(Request $request)
    {
        $request->validate([
            'date_from' => ['required', 'date'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
        ]);

        $user = $request->user();

        $dateFrom = Carbon::parse($request->date_from)->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->endOfDay();

        $transactions = Transaction::where('user_id', $user->id)
            ->where('status', 'successful')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->orderBy('created_at')
            ->get();

        $movementAfterStart = Transaction::where('user_id', $user->id)
            ->where('status', 'successful')
            ->where('created_at', '>=', $dateFrom)
            ->get();

        $openingBalance = (float) ($user->wallet?->balance ?? 0)
            - $this->calculateNetMovement($movementAfterStart);

        $closingBalance = $openingBalance
            + $this->calculateNetMovement($transactions);

        $pdf = Pdf::loadView('statements.pdf', [
            'user' => $user,
            'transactions' => $transactions,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'openingBalance' => $openingBalance,
            'closingBalance' => $closingBalance,
        ]);

        return $pdf->download('bankflow-account-statement.pdf');
    }

    private function calculateNetMovement($transactions): float
    {
        $net = 0;

        foreach ($transactions as $transaction) {
            if (in_array($transaction->type, $this->creditTypes)) {
                $net += (float) $transaction->amount;
            } elseif (in_array($transaction->type, $this->debitTypes)) {
                $net -= (float) $transaction->amount;
            }
        }

        return $net;
    }
}
