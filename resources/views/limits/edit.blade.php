@extends('layout')

@section('content')
    <h2>Transfer Limits</h2>

    <p>These limits apply to transfers and cash-outs. Fees do not count towards them.</p>

    <table style="width:100%; margin-bottom:15px;">
        <tr><td>Per-transaction limit</td><td><strong>{{ number_format((float) $limit->per_transaction_limit, 2) }}</strong></td></tr>
        <tr><td>Daily limit</td><td><strong>{{ number_format((float) $limit->daily_limit, 2) }}</strong></td></tr>
        <tr><td>Used today</td><td>{{ number_format($usedToday, 2) }}</td></tr>
        <tr><td>Remaining today</td><td>{{ number_format($remainingToday, 2) }}</td></tr>
    </table>

    @if($errors->any())
        <div style="color:red; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('limits.update') }}">
        @csrf
        @method('PUT')

        <label for="per_transaction_limit">Per-transaction limit</label>
        <input
            type="number"
            id="per_transaction_limit"
            name="per_transaction_limit"
            value="{{ old('per_transaction_limit', $limit->per_transaction_limit) }}"
            min="{{ $ranges['per_transaction']['min'] }}"
            max="{{ $ranges['per_transaction']['max'] }}"
            step="0.01"
            required
        >
        <small>Allowed: {{ number_format($ranges['per_transaction']['min']) }} – {{ number_format($ranges['per_transaction']['max']) }}</small>

        <label for="daily_limit">Daily limit</label>
        <input
            type="number"
            id="daily_limit"
            name="daily_limit"
            value="{{ old('daily_limit', $limit->daily_limit) }}"
            min="{{ $ranges['daily']['min'] }}"
            max="{{ $ranges['daily']['max'] }}"
            step="0.01"
            required
        >
        <small>Allowed: {{ number_format($ranges['daily']['min']) }} – {{ number_format($ranges['daily']['max']) }}</small>

        <label for="transaction_pin">Transaction PIN</label>
        <input
            type="password"
            id="transaction_pin"
            name="transaction_pin"
            inputmode="numeric"
            maxlength="6"
            required
        >

        <button type="submit">Save Limits</button>
    </form>
@endsection