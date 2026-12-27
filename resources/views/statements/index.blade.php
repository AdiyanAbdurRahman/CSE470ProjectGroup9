
@extends('layout')

@section('content')
<div style="max-width:100%;">

    <h2>Account Statement</h2>
    <p>View your transaction history and download your account statement.</p>

    <form method="GET" action="{{ route('statements.index') }}"
          style="display:flex; gap:15px; flex-wrap:wrap; align-items:end;">

        <div>
            <label for="date_from">From Date</label>
            <input type="date" id="date_from" name="date_from"
                   value="{{ request('date_from', $dateFrom->format('Y-m-d')) }}">
        </div>

        <div>
            <label for="date_to">To Date</label>
            <input type="date" id="date_to" name="date_to"
                   value="{{ request('date_to', $dateTo->format('Y-m-d')) }}">
        </div>

        <button type="submit">Generate Statement</button>
    </form>

    <hr style="margin:25px 0;">

    <h3>Statement Summary</h3>

    <div style="display:flex; gap:15px; flex-wrap:wrap; margin:20px 0;">
        <div style="background:#e9ecef; padding:15px; border-radius:8px; flex:1; min-width:150px;">
            <strong>Opening Balance</strong>
            <h3>৳{{ number_format($openingBalance, 2) }}</h3>
        </div>

        <div style="background:#d1e7dd; padding:15px; border-radius:8px; flex:1; min-width:150px;">
            <strong>Closing Balance</strong>
            <h3>৳{{ number_format($closingBalance, 2) }}</h3>
        </div>

        <div style="background:#cfe2ff; padding:15px; border-radius:8px; flex:1; min-width:150px;">
            <strong>Current Balance</strong>
            <h3>৳{{ number_format($currentBalance, 2) }}</h3>
        </div>
    </div>

    <form method="GET" action="{{ route('statements.download') }}">
        <input type="hidden" name="date_from" value="{{ $dateFrom->format('Y-m-d') }}">
        <input type="hidden" name="date_to" value="{{ $dateTo->format('Y-m-d') }}">
        <button type="submit">Download PDF Statement</button>
    </form>

    <hr style="margin:25px 0;">

    <h3>Transactions</h3>

    @if($transactions->isEmpty())
        <p>No successful transactions found for this period.</p>
    @else
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <thead>
                    <tr style="background:#e9ecef;">
                        <th style="padding:10px; text-align:left;">Date</th>
                        <th style="padding:10px; text-align:left;">Reference</th>
                        <th style="padding:10px; text-align:left;">Type</th>
                        <th style="padding:10px; text-align:left;">Description</th>
                        <th style="padding:10px; text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                        <tr style="border-bottom:1px solid #ddd;">
                            <td style="padding:10px;">
                                {{ $transaction->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td style="padding:10px;">
                                {{ $transaction->reference_number }}
                            </td>
                            <td style="padding:10px;">
                                {{ ucwords(str_replace('_', ' ', $transaction->type)) }}
                            </td>
                            <td style="padding:10px;">
                                {{ $transaction->description ?? 'N/A' }}
                            </td>
                            <td style="padding:10px; text-align:right;">
                                ৳{{ number_format($transaction->amount, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <p style="margin-top:20px; color:#666; font-size:12px;">
        Statement balances are reconstructed from successful transaction records.
    </p>
</div>
@endsection
