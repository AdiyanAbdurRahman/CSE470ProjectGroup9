
@extends('layout')

@section('content')
<div class="box">
    <h2>Transfer Receipt</h2>

    <p style="color: green; font-weight: bold;">
        Transfer Successful
    </p>

    <p>
        <strong>Transfer Reference:</strong><br>
        {{ $transferReference }}
    </p>

    @foreach($transactions as $transaction)
        @if($transaction->type === 'transfer_debit')
            <p>
                <strong>Sender:</strong><br>
                {{ $transaction->user->name }} ({{ $transaction->user->email }})
            </p>
            <p>
                <strong>Amount Debited:</strong><br>
                ৳{{ number_format((float) $transaction->amount, 2) }}
            </p>
        @elseif($transaction->type === 'transfer_credit')
            <p>
                <strong>Receiver:</strong><br>
                {{ $transaction->user->name }} ({{ $transaction->user->email }})
            </p>
            <p>
                <strong>Amount Credited:</strong><br>
                ৳{{ number_format((float) $transaction->amount, 2) }}
            </p>
        @endif
    @endforeach

    <p>
        <strong>Date:</strong><br>
        {{ $transactions->first()->created_at->format('d M Y, h:i A') }}
    </p>

    <a href="{{ route('wallet.index') }}">Return to Wallet</a>
</div>
@endsection
