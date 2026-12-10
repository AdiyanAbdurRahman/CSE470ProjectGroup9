@extends('layout')

@section('content')
    <h2>Schedule a Transfer</h2>

    <p>The money is sent once on the chosen date. Your balance and limits are checked on that day, not now.</p>

    @if($errors->any())
        <div style="color:red; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('scheduled.store') }}">
        @csrf

        <label for="receiver_email">Recipient Email</label>
        <input
            type="email"
            id="receiver_email"
            name="receiver_email"
            value="{{ old('receiver_email') }}"
            placeholder="recipient@example.com"
            required
        >

        <label for="amount">Amount</label>
        <input
            type="number"
            id="amount"
            name="amount"
            value="{{ old('amount') }}"
            min="{{ $minAmount }}"
            @if($maxAmount) max="{{ $maxAmount }}" @endif
            step="0.01"
            required
        >

        <label for="scheduled_for">Transfer Date</label>
        <input
            type="date"
            id="scheduled_for"
            name="scheduled_for"
            value="{{ old('scheduled_for', $minDate) }}"
            min="{{ $minDate }}"
            max="{{ $maxDate }}"
            required
        >

        <label for="note">Note (optional)</label>
        <input
            type="text"
            id="note"
            name="note"
            value="{{ old('note') }}"
            maxlength="150"
        >

        <label for="transaction_pin">Transaction PIN</label>
        <input
            type="password"
            id="transaction_pin"
            name="transaction_pin"
            inputmode="numeric"
            maxlength="6"
            required
        >

        <button type="submit">Schedule Transfer</button>
    </form>

    <p style="margin-top:15px;"><a href="{{ route('scheduled.index') }}">Back to scheduled transfers</a></p>
@endsection