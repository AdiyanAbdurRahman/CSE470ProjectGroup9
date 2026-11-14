@extends('layout')

@section('content')
<div class="box">
    <h2>Person-to-Person Transfer</h2>

    <p>Send money to another registered customer using their email address.</p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('transfer.store') }}">
        @csrf

        <label>Recipient Email</label>
        <input
            type="email"
            name="receiver_email"
            value="{{ old('receiver_email') }}"
            placeholder="recipient@example.com"
            required
        >

        <label>Amount</label>
        <input
            type="number"
            name="amount"
            value="{{ old('amount') }}"
            min="{{ config('bank.transfers.min_amount', 1) }}"
            @if(config('bank.transfers.max_amount'))
                max="{{ config('bank.transfers.max_amount') }}"
            @endif
            step="0.01"
            placeholder="Enter amount"
            required
        >

        <label>Transaction PIN</label>
        <input
            type="password"
            name="transaction_pin"
            inputmode="numeric"
            minlength="4"
            maxlength="6"
            placeholder="Enter your PIN"
            required
        >

        <button type="submit">Transfer Money</button>
    </form>

    <p style="margin-top: 15px;">
        <a href="{{ route('wallet.index') }}">Back to Wallet</a>
    </p>
</div>
@endsection
