<?php

namespace App\Http\Controllers;

use App\Models\BillPayment;
use Illuminate\Http\Request;

class TransactionHistoryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'reference' => ['nullable', 'string', 'max:50'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'amount_min' => ['nullable', 'numeric', 'min:0'],
            'amount_max' => ['nullable', 'numeric', 'min:0', 'gte:amount_min'],
            'type' => ['nullable', 'string', 'max:50'],
        ]);

        // F16 currently reads the payment records already stored by this project.
        // Scope every query to the signed-in customer to prevent data leakage.
        $query = BillPayment::query()
            ->with('biller')
            ->where('user_id', $request->user()->id);

        if (!empty($filters['reference'])) {
            $query->where('reference_number', 'like', '%' . $filters['reference'] . '%');
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['amount_min']) && $filters['amount_min'] !== '') {
            $query->where('amount', '>=', $filters['amount_min']);
        }

        if (isset($filters['amount_max']) && $filters['amount_max'] !== '') {
            $query->where('amount', '<=', $filters['amount_max']);
        }

        if (!empty($filters['type'])) {
            $query->whereHas('biller', function ($billerQuery) use ($filters) {
                $billerQuery->where('type', $filters['type']);
            });
        }

        $transactions = $query->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        // Available categories are derived from billers already in the database.
        $transactionTypes = \App\Models\Biller::query()
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('transactions.index', compact('transactions', 'transactionTypes', 'filters'));
    }
}
