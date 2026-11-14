@extends('layout')

@section('content')

<h2>My Wallet</h2>

<div style="background:#0b5ed7;color:white;padding:22px;border-radius:8px;margin-bottom:20px;">

    <p style="margin:0;font-size:14px;">Available Balance</p>

    <h1 style="margin:10px 0;">
        ৳{{ number_format((float)$wallet->balance, 2) }}
    </h1>

    <p style="margin:0;font-size:12px;">
        BankFlow Digital Wallet
    </p>

</div>

<a href="{{ route('wallet.topup') }}"
   style="display:block;text-align:center;background:#198754;color:white;padding:12px;text-decoration:none;border-radius:5px;margin-bottom:25px;">
    + Add Money to Wallet
</a>

<h3>Recent Transactions</h3>

@if($transactions->count() > 0)

    <div style="overflow-x:auto;">

        <table style="width:100%;border-collapse:collapse;font-size:13px;">

            <thead>
                <tr style="background:#f1f3f5;">
                    <th style="padding:10px;text-align:left;">Reference</th>
                    <th style="padding:10px;text-align:left;">Amount</th>
                    <th style="padding:10px;text-align:left;">Status</th>
                    <th style="padding:10px;text-align:left;">Date</th>
                </tr>
            </thead>

            <tbody>

                @foreach($transactions as $transaction)

                    <tr style="border-bottom:1px solid #ddd;">

                        <td style="padding:10px;">
                            <a href="{{ route('wallet.receipt', $transaction->id) }}"
                               style="color:#0b5ed7;">
                                {{ $transaction->reference_number }}
                            </a>
                        </td>

                        <td style="padding:10px;">
                            ৳{{ number_format((float)$transaction->amount, 2) }}
                        </td>

                        <td style="padding:10px;">
                            <span style="color:{{ $transaction->status === 'successful' ? 'green' : 'red' }};">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>

                        <td style="padding:10px;">
                            {{ $transaction->created_at->format('d M Y') }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div style="margin-top:20px;">
        {{ $transactions->links() }}
    </div>

@else

    <div style="background:#f8f9fa;padding:18px;text-align:center;border-radius:5px;">

        <p>You haven't made any wallet transactions yet.</p>

        <p style="font-size:13px;color:#666;">
            Your wallet transactions will appear here.
        </p>

    </div>

@endif

@endsection
