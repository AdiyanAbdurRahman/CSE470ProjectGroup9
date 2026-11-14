
@extends('layout')

@section('content')

@php
    $type = $transaction->type;
    $status = strtolower($transaction->status);

    $isSuccessful = in_array($status, ['successful', 'success']);

    $title = match ($type) {
        'wallet_topup' => 'Wallet Top-up',
        'bill_payment' => 'Bill Payment',
        'transfer_debit' => 'Money Transfer',
        'transfer_credit' => 'Money Received',
        default => ucwords(str_replace('_', ' ', $type)),
    };

    $amountLabel = match ($type) {
        'wallet_topup' => 'Amount Added',
        'transfer_credit' => 'Amount Received',
        default => 'Transaction Amount',
    };

    $amountPrefix = match ($type) {
        'wallet_topup', 'transfer_credit' => '+ ',
        'bill_payment', 'transfer_debit' => '− ',
        default => '',
    };

    $statusColor = $isSuccessful ? '#198754' : '#dc3545';
@endphp

<div style="text-align:center;margin-bottom:25px;">

    <div style="font-size:55px;color:{{ $statusColor }};">
        {{ $isSuccessful ? '✓' : '✕' }}
    </div>

    <h2 style="color:{{ $statusColor }};margin:5px 0;">
        {{ $title }} {{ $isSuccessful ? 'Successful!' : 'Rejected' }}
    </h2>

    <p style="color:#666;font-size:14px;">
        {{ $isSuccessful
            ? 'Your transaction has been processed successfully.'
            : 'Your transaction was not completed successfully.' }}
    </p>

</div>

<div style="background:#f8f9fa;padding:20px;border-radius:8px;">

    <div style="text-align:center;margin-bottom:20px;">

        <p style="font-size:13px;color:#666;margin:0;">
            {{ $amountLabel }}
        </p>

        <h1 style="color:{{ $statusColor }};margin:8px 0;">
            {{ $amountPrefix }}৳{{ number_format((float)$transaction->amount, 2) }}
        </h1>

    </div>

    <hr style="border:0;border-top:1px dashed #ccc;">

    <div style="margin-top:15px;">

        <p><strong>Transaction Reference:</strong></p>

        <p style="font-size:13px;word-break:break-all;">
            {{ $transaction->reference_number }}
        </p>

        @if($transaction->customer_reference)
            <p>
                <strong>Customer Reference:</strong>
                {{ $transaction->customer_reference }}
            </p>
        @endif

        @if($transaction->transfer_reference)
            <p>
                <strong>Transfer Reference:</strong>
                {{ $transaction->transfer_reference }}
            </p>
        @endif

        <p>
            <strong>Transaction Type:</strong>
            {{ $title }}
        </p>

        <p>
            <strong>Status:</strong>

            <span style="color:{{ $statusColor }};font-weight:bold;">
                {{ ucfirst($transaction->status) }}
            </span>
        </p>

        <p>
            <strong>Description:</strong>
            {{ $transaction->description ?? '—' }}
        </p>

        <p>
            <strong>Date:</strong>
            {{ $transaction->created_at->format('d M Y, h:i A') }}
        </p>

    </div>

</div>

<div style="margin-top:20px;">

    <a href="{{ route('transactions.index') }}"
       style="display:block;text-align:center;background:#0b5ed7;color:white;padding:12px;text-decoration:none;border-radius:5px;">
        Return to Transaction History
    </a>

</div>

@endsection
