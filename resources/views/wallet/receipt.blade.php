@extends('layout')

@section('content')

<div style="text-align:center;margin-bottom:25px;">

    <div style="font-size:55px;color:#198754;">
        ✓
    </div>

    <h2 style="color:#198754;margin:5px 0;">
        Top-up Successful!
    </h2>

    <p style="color:#666;font-size:14px;">
        Your wallet has been credited successfully.
    </p>

</div>

<div style="background:#f8f9fa;padding:20px;border-radius:8px;">

    <div style="text-align:center;margin-bottom:20px;">

        <p style="font-size:13px;color:#666;margin:0;">
            Amount Added
        </p>

        <h1 style="color:#198754;margin:8px 0;">
            + ৳{{ number_format((float)$transaction->amount, 2) }}
        </h1>

    </div>

    <hr style="border:0;border-top:1px dashed #ccc;">

    <div style="margin-top:15px;">

        <p><strong>Transaction Reference:</strong></p>

        <p style="font-size:13px;word-break:break-all;">
            {{ $transaction->reference_number }}
        </p>

        <p>
            <strong>Transaction Type:</strong>
            {{ ucwords(str_replace('_', ' ', $transaction->type)) }}
        </p>

        <p>
            <strong>Status:</strong>

            <span style="color:#198754;font-weight:bold;">
                {{ ucfirst($transaction->status) }}
            </span>
        </p>

        <p>
            <strong>Description:</strong>
            {{ $transaction->description }}
        </p>

        <p>
            <strong>Date:</strong>
            {{ $transaction->created_at->format('d M Y, h:i A') }}
        </p>

    </div>

</div>

<div style="margin-top:20px;">

    <a href="{{ route('wallet.index') }}"
       style="display:block;text-align:center;background:#0b5ed7;color:white;padding:12px;text-decoration:none;border-radius:5px;">
        Return to My Wallet
    </a>

</div>

@endsection
