
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>BankFlow Account Statement</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #0b5ed7;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #0b5ed7;
            margin-bottom: 5px;
        }

        .summary {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }

        .summary td {
            background: #f1f4f8;
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
            width: 50%;
        }

        table.transactions {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .transactions th {
            background: #0b5ed7;
            color: white;
            padding: 8px 5px;
            text-align: left;
        }

        .transactions td {
            border: 1px solid #ddd;
            padding: 7px 5px;
        }

        .credit {
            color: #198754;
            font-weight: bold;
        }

        .debit {
            color: #dc3545;
            font-weight: bold;
        }

        .totals {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }

        .totals td {
            padding: 10px;
            border: 1px solid #ddd;
            background: #f1f4f8;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>

<body>

    @php
        $creditTypes = [
            'wallet_topup',
            'transfer_credit',
            'cash_out_credit',
            'split_credit',
            'savings_refund',
        ];

        $debitTypes = [
            'transfer_debit',
            'bill_payment',
            'cash_out',
            'cash_out_fee',
            'split_debit',
            'mobile_recharge',
            'savings_deposit',
        ];

        $totalCredits = $transactions
            ->whereIn('type', $creditTypes)
            ->sum('amount');

        $totalDebits = $transactions
            ->whereIn('type', $debitTypes)
            ->sum('amount');
    @endphp

    <div class="header">
        <h1>BankFlow</h1>
        <h2>Account Statement</h2>

        <p>Customer: {{ $user->name }}</p>
        <p>Email: {{ $user->email }}</p>

        <p>
            Period:
            {{ $dateFrom->format('d M Y') }}
            -
            {{ $dateTo->format('d M Y') }}
        </p>
    </div>

    <h3>Account Summary</h3>

    <table class="summary">
        <tr>
            <td>
                <strong>Opening Balance</strong>
                <br><br>
                BDT {{ number_format($openingBalance, 2) }}
            </td>

            <td>
                <strong>Closing Balance</strong>
                <br><br>
                BDT {{ number_format($closingBalance, 2) }}
            </td>
        </tr>
    </table>

    <h3>Transaction Details</h3>

    <table class="transactions">
        <thead>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>Type</th>
                <th>Description</th>
                <th>Credit (BDT)</th>
                <th>Debit (BDT)</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transactions as $transaction)

                <tr>
                    <td>
                        {{ $transaction->created_at->format('d M Y') }}
                    </td>

                    <td>
                        {{ $transaction->reference_number }}
                    </td>

                    <td>
                        {{ ucwords(str_replace('_', ' ', $transaction->type)) }}
                    </td>

                    <td>
                        {{ $transaction->description ?? 'N/A' }}
                    </td>

                    <td class="credit">
                        @if(in_array($transaction->type, $creditTypes))
                            {{ number_format($transaction->amount, 2) }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="debit">
                        @if(in_array($transaction->type, $debitTypes))
                            {{ number_format($transaction->amount, 2) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" style="text-align:center; padding:15px;">
                        No transactions found for this period.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

    <h3>Transaction Summary</h3>

    <table class="totals">
        <tr>
            <td>
                <strong>Total Credits</strong>
                <br><br>
                <span class="credit">
                    BDT {{ number_format($totalCredits, 2) }}
                </span>
            </td>

            <td>
                <strong>Total Debits</strong>
                <br><br>
                <span class="debit">
                    BDT {{ number_format($totalDebits, 2) }}
                </span>
            </td>
        </tr>
    </table>

    <div class="footer">
        <p>This statement was generated electronically by BankFlow.</p>
        <p>It includes successful transactions recorded in the selected period.</p>
    </div>

</body>
</html>
