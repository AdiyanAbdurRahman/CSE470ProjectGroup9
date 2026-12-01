@extends('layout')

@section('content')
    <h2>Cash Out Receipt</h2>

    <table style="width:100%; border-collapse:collapse;">
        <tr><td style="padding:6px 0;"><strong>Reference</strong></td><td style="word-break:break-all;">{{ $reference }}</td></tr>
        <tr><td style="padding:6px 0;"><strong>Date</strong></td><td>{{ $cashOut->created_at->format('d M Y, h:i A') }}</td></tr>
        <tr><td style="padding:6px 0;"><strong>Customer</strong></td><td>{{ $customer->name }} ({{ $customer->email }})</td></tr>
        <tr><td style="padding:6px 0;"><strong>Agent</strong></td><td>{{ $agent->name }} ({{ $agent->phone }})</td></tr>
        <tr><td style="padding:6px 0;"><strong>Amount</strong></td><td>{{ number_format((float) $cashOut->amount, 2) }}</td></tr>
        <tr><td style="padding:6px 0;"><strong>Fee</strong></td><td>{{ number_format((float) $fee, 2) }}</td></tr>
        <tr><td style="padding:6px 0;"><strong>Total Deducted</strong></td><td><strong>{{ number_format((float) $total, 2) }}</strong></td></tr>
        <tr><td style="padding:6px 0;"><strong>Status</strong></td><td>{{ ucfirst($cashOut->status) }}</td></tr>
    </table>

    <p style="margin-top:20px;">
        <a href="{{ route('cashout.create') }}">New cash out</a> |
        <a href="{{ route('transactions.index') }}">Transaction history</a>
    </p>
@endsection