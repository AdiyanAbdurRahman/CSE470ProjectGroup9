@extends('layout')

@section('content')

<h2>Confirm Payment</h2>

<div style="background:#0b5ed7;color:white;padding:22px;border-radius:8px;margin-bottom:20px;">
    <p style="margin:0;font-size:14px;">Amount to pay</p>
    <h1 style="margin:10px 0;">৳{{ number_format($amount, 2) }}</h1>
    <p style="margin:0;font-size:12px;">{{ $biller->name }} ({{ $biller->type }})</p>
</div>

<div style="background:#f8f9fa;padding:14px 18px;border-radius:8px;margin-bottom:20px;font-size:14px;">
    <div style="display:flex;justify-content:space-between;">
        <span style="color:#666;">Biller</span>
        <strong>{{ $biller->name }}</strong>
    </div>
    <div style="display:flex;justify-content:space-between;margin-top:8px;">
        <span style="color:#666;">Reference number</span>
        <strong>{{ $reference_number }}</strong>
    </div>
</div>

<form method="POST" action="{{ route('payments.pay') }}">
    @csrf

    <input type="hidden" name="biller_id" value="{{ $biller->id }}">
    <input type="hidden" name="reference_number" value="{{ $reference_number }}">

    <input type="password" name="pin" placeholder="Transaction PIN" required>

    <button type="submit"
            style="width:100%;background:#198754;padding:12px;border-radius:5px;">
        Pay Now
    </button>
</form>

<a href="{{ route('payments.form') }}"
   style="display:block;text-align:center;margin-top:14px;font-size:14px;color:#0b5ed7;">
    Back
</a>

@endsection