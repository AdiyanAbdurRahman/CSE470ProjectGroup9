@extends('layout')

@section('content')
<style>
    /* Full-width transaction history */
    .box:has(.transaction-page) {
        width: 100%;
        max-width: none;
        min-height: calc(100vh - 115px);
        margin: 0;
        padding: 30px clamp(16px, 3vw, 48px);
        border-radius: 0;
        box-sizing: border-box;
    }

    .transaction-page {
        width: 100%;
        max-width: none;
        margin: 0 auto;
        box-sizing: border-box;
    }

    .transaction-page h2 {
        margin: 0 0 6px;
        color: #172b4d;
    }

    .transaction-subtitle {
        color: #64748b;
        margin: 0 0 22px;
    }

    .filter-panel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 22px;
    }
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px 20px;
    }

    .filter-grid label {
        margin: 0;
        font-size: 13px;
        color: #334155;
    }

    .filter-grid input,
    .filter-grid select {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        box-sizing: border-box;
    }

    .filter-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: 16px;
    }

    .filter-actions button {
        margin: 0;
    }

    .clear-link {
        color: #2563eb;
        text-decoration: none;
        font-size: 14px;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .transaction-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        table-layout: auto;
        font-size: 14px;
    }

    .transaction-table th,
    .transaction-table td {
        padding: 15px 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .transaction-table th {
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Allow long descriptions to wrap */
    .transaction-table td:nth-child(6) {
        white-space: normal;
        min-width: 220px;
    }
    .status {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 12px;
        text-transform: capitalize;
    }

    .status-success,
    .status-successful {
        background: #dcfce7;
        color: #166534;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-failed {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        text-align: center;
        padding: 35px 12px;
        color: #64748b;
    }

    .results-count {
        color: #64748b;
        font-size: 13px;
        margin: 0 0 10px;
    }

    .pagination {
        margin-top: 18px;
    }

    @media (max-width: 720px) {
        .filter-grid {
            grid-template-columns: 1fr 1fr;
        }

        .box:has(.transaction-page) {
            width: calc(100% - 24px);
            padding: 16px;
        }
    }

    @media (max-width: 460px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="transaction-page">

    <h2>Transaction History</h2>

    <p class="transaction-subtitle">
        Search and filter your wallet transactions.
    </p>

    <form class="filter-panel" method="GET"
          action="{{ route('transactions.index') }}">

        <div class="filter-grid">

            <label>
                Transaction reference
                <input
                    type="text"
                    name="reference"
                    value="{{ $filters['reference'] ?? '' }}"
                    placeholder="Enter reference number"
                >
            </label>

            <label>
                Transaction type
                <select name="type">
                    <option value="">All types</option>

                    @foreach ($transactionTypes as $type)
                        <option
                            value="{{ $type }}"
                            @selected(($filters['type'] ?? '') === $type)
                        >
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Date from
                <input
                    type="date"
                    name="date_from"
                    value="{{ $filters['date_from'] ?? '' }}"
                >
            </label>

            <label>
                Date to
                <input
                    type="date"
                    name="date_to"
                    value="{{ $filters['date_to'] ?? '' }}"
                >
            </label>

            <label>
                Minimum amount
                <input
                    type="number"
                    name="amount_min"
                    min="0"
                    step="0.01"
                    value="{{ $filters['amount_min'] ?? '' }}"
                    placeholder="0.00"
                >
            </label>

            <label>
                Maximum amount
                <input
                    type="number"
                    name="amount_max"
                    min="0"
                    step="0.01"
                    value="{{ $filters['amount_max'] ?? '' }}"
                    placeholder="0.00"
                >
            </label>

        </div>

        @if ($errors->any())
            <p class="error" role="alert">
                {{ $errors->first() }}
            </p>
        @endif

        <div class="filter-actions">
            <button type="submit">Apply filters</button>

            <a class="clear-link"
               href="{{ route('transactions.index') }}">
                Clear filters
            </a>
        </div>

    </form>

    <p class="results-count">
        Showing {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }}
        of {{ $transactions->total() }} transaction(s)
    </p>

    <div class="table-wrap">

        <table class="transaction-table">


            <thead>
                <tr>
                    <th>Date</th>
                    <th>BankFlow Reference</th>
                    <th>Customer Reference</th>
                    <th>Transfer Reference</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $transaction)

                    @php
                        $status = strtolower($transaction->status);
                        $statusClass = in_array($status, ['successful', 'success'])
                            ? 'success'
                            : ($status === 'rejected' || $status === 'failed'
                                ? 'failed'
                                : 'pending');
                    @endphp

                    <tr>
                        <td>
                            {{ $transaction->created_at?->format('d M Y, h:i A') }}
                        </td>
                        <td>
                            <a href="{{ route('wallet.receipt', $transaction->id) }}"
                            style="color:#2563eb; text-decoration:underline; font-weight:500;">
                                {{ $transaction->reference_number }}
                            </a>
                        </td>
                        <td>{{ $transaction->customer_reference ?? '—' }}</td>

                        <td>
                            @if($transaction->transfer_reference)
                                <a href="{{ route('wallet.receipt', $transaction->id) }}"
                                style="color:#2563eb; text-decoration:underline;">
                                    {{ $transaction->transfer_reference }}
                                </a>
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                        </td>

                        <td>
                            {{ $transaction->description ?? '—' }}
                        </td>

                        <td>
                            ৳{{ number_format((float) $transaction->amount, 2) }}
                        </td>

                        <td>
                            <span class="status status-{{ $statusClass }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            No transactions found.
                        </td>
                    </tr>
                @endforelse
            </tbody>


        </table>

    </div>

    <div class="pagination">
        {{ $transactions->links() }}
    </div>

</div>
@endsection