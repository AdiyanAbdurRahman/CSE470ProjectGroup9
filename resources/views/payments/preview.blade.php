@extends('layout')

@section('content')
    <h2>Confirm Payment</h2>

    <p>Biller: {{ $biller->name }} ({{ $biller->type }})</p>
    <p>Reference number: {{ $reference_number }}</p>
    <p>Amount to pay: {{ number_format($amount, 2) }}</p>

    <form method="POST" action="{{ route('payments.pay') }}">
        @csrf

        <input type="hidden" name="biller_id" value="{{ $biller->id }}">
        <input type="hidden" name="reference_number" value="{{ $reference_number }}">

        <label>Transaction PIN</label>
        <input type="password" name="pin" required>

        <button type="submit">Pay Now</button>
    </form>

    <a href="{{ route('payments.form') }}">Back</a>
@endsection