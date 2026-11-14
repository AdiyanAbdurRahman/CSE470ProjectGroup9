@extends('layout')

@section('content')

<h2>Wallet Top-up</h2>

<p style="color:#666;font-size:14px;">
    Add demo funds to your BankFlow wallet using our simulated payment system.
</p>

<div style="background:#e7f1ff;padding:12px;border-radius:5px;margin-bottom:20px;font-size:13px;">
    <strong>Demo Payment:</strong>
    No real money will be charged. This is a simulated transaction.
</div>

<form method="POST" action="{{ route('wallet.process') }}">

    @csrf

    <h3>Top-up Amount</h3>

    <label for="amount">Amount (BDT)</label>

    <input
        type="number"
        id="amount"
        name="amount"
        value="{{ old('amount') }}"
        min="1"
        max="1000000"
        step="0.01"
        placeholder="Enter amount (e.g. 500)"
        required
    >

    @error('amount')
        <div class="error">{{ $message }}</div>
    @enderror

    <hr style="margin:25px 0;border:0;border-top:1px solid #ddd;">

    <h3>Simulated Card Details</h3>

    <p style="font-size:12px;color:#777;">
        Enter demo card information. Do not use real payment card details.
    </p>

    <label for="cardholder_name">Cardholder Name</label>

    <input
        type="text"
        id="cardholder_name"
        name="cardholder_name"
        value="{{ old('cardholder_name') }}"
        placeholder="Name on card"
        maxlength="100"
        required
    >

    @error('cardholder_name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="card_number">Card Number</label>

    <input
        type="text"
        id="card_number"
        name="card_number"
        value="{{ old('card_number') }}"
        placeholder="Enter simulated card number"
        inputmode="numeric"
        autocomplete="off"
        maxlength="23"
        required
    >

    @error('card_number')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="expiry">Expiry Date (MM/YY)</label>

    <input
        type="text"
        id="expiry"
        name="expiry"
        value="{{ old('expiry') }}"
        placeholder="MM/YY"
        maxlength="5"
        required
    >

    @error('expiry')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="cvv">CVV</label>

    <input
        type="password"
        id="cvv"
        name="cvv"
        placeholder="3 or 4 digits"
        inputmode="numeric"
        maxlength="4"
        autocomplete="off"
        required
    >

    @error('cvv')
        <div class="error">{{ $message }}</div>
    @enderror

    <button type="submit" style="width:100%;">
        Confirm Wallet Top-up
    </button>

</form>

<div style="margin-top:15px;text-align:center;">

    <a href="{{ route('wallet.index') }}"
       style="color:#0b5ed7;text-decoration:none;font-size:14px;">
        Back to Wallet
    </a>

</div>

@endsection
