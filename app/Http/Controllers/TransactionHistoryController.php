<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionHistoryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'reference' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'amount_min' => ['nullable', 'numeric', 'min:0'],
            'amount_max' => ['nullable', 'numeric', 'min:0', 'gte:amount_min'],
            'type' => ['nullable', 'string', 'max:50'],
        ]);

        // Only retrieve transactions belonging to the logged-in customer.
        $query = Transaction::query()
            ->where('user_id', $request->user()->id);

        // Search all three reference numbers.
        if (!empty($filters['reference'])) {
            $reference = $filters['reference'];

            $query->where(function ($subQuery) use ($reference) {
                $subQuery->where('reference_number', 'like', "%{$reference}%")
                    ->orWhere('customer_reference', 'like', "%{$reference}%")
                    ->orWhere('transfer_reference', 'like', "%{$reference}%");
            });
        }

        // Filter by date range.
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Filter by minimum amount.
        if (isset($filters['amount_min']) && $filters['amount_min'] !== '') {
            $query->where('amount', '>=', $filters['amount_min']);
        }

        // Filter by maximum amount.
        if (isset($filters['amount_max']) && $filters['amount_max'] !== '') {
            $query->where('amount', '<=', $filters['amount_max']);
        }

        // Filter by transaction type.
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        // Latest transactions first.
        $transactions = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        // Get available transaction types for this customer.
        $transactionTypes = Transaction::query()
            ->where('user_id', $request->user()->id)
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('transactions.index', compact(
            'transactions',
            'transactionTypes',
            'filters'
        ));
    }
}
