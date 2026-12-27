
@extends('layout')

@section('content')

<style>
    /* Full-width dispute page */
    .box:has(.dispute-page) {
        width: 100%;
        max-width: none;
        min-height: calc(100vh - 115px);
        margin: 0;
        padding: 30px clamp(16px, 3vw, 48px);
        border-radius: 0;
        box-sizing: border-box;
    }

    .dispute-page {
        width: 100%;
        max-width: none;
        margin: 0 auto;
        box-sizing: border-box;
    }

    .dispute-page .dispute-form {
        width: 100%;
        box-sizing: border-box;
    }

    .dispute-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .dispute-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .dispute-table th,
    .dispute-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .dispute-table th {
        background: #f1f5f9;
    }

    @media (max-width: 720px) {
        .box:has(.dispute-page) {
            width: 100%;
            padding: 16px;
        }
    }
</style>


<div class="dispute-page">

    <h2>Transaction Disputes</h2>

    <p>Submit a dispute if you have an issue with one of your transactions.</p>



    @if ($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; margin:15px 0; border-radius:6px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="dispute-form" style="background:#f8fafc; padding:24px; border:1px solid #e2e8f0; border-radius:10px; margin:25px 0;">
        <h3>Submit a New Dispute</h3>

        @if ($transactions->isEmpty())

            <p>You don't have any transactions to dispute.</p>

        @else

            <form method="POST" action="{{ route('disputes.store') }}">
                @csrf

                <div style="margin-bottom:18px;">
                    <label for="transaction_id">Select Transaction</label>

                    <select
                        name="transaction_id"
                        id="transaction_id"
                        required
                        style="display:block; width:100%; padding:10px; margin-top:6px;"
                    >
                        <option value="">Choose a transaction</option>

                        @foreach ($transactions as $transaction)
                            <option
                                value="{{ $transaction->id }}"
                                @selected(old('transaction_id') == $transaction->id)
                            >
                                {{ $transaction->reference_number }}
                                — {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                                — ৳{{ number_format((float) $transaction->amount, 2) }}
                                — {{ $transaction->created_at->format('d M Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label for="reason">Reason for Dispute</label>

                    <select
                        name="reason"
                        id="reason"
                        required
                        style="display:block; width:100%; padding:10px; margin-top:6px;"
                    >
                        <option value="">Select a reason</option>
                        <option value="Incorrect amount" @selected(old('reason') === 'Incorrect amount')>Incorrect amount</option>
                        <option value="Unauthorized transaction" @selected(old('reason') === 'Unauthorized transaction')>Unauthorized transaction</option>
                        <option value="Duplicate transaction" @selected(old('reason') === 'Duplicate transaction')>Duplicate transaction</option>
                        <option value="Failed transaction" @selected(old('reason') === 'Failed transaction')>Failed transaction</option>
                        <option value="Other" @selected(old('reason') === 'Other')>Other</option>
                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label for="description">Describe Your Issue</label>

                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        required
                        minlength="20"
                        maxlength="2000"
                        placeholder="Explain what happened with this transaction..."
                        style="display:block; width:100%; padding:10px; margin-top:6px; box-sizing:border-box;"
                    >{{ old('description') }}</textarea>

                    <small>Minimum 20 characters; maximum 2000 characters.</small>
                </div>

                <button type="submit">
                    Submit Dispute
                </button>
            </form>

        @endif

    </div>

    <h3>My Submitted Disputes</h3>

    @if ($disputes->isEmpty())

        <p>You haven't submitted any disputes yet.</p>

    @else

        <div class="dispute-table-wrap">
            <table class="dispute-table" style="margin-top:15px;">

                <thead>
                    <tr style="background:#f1f5f9; text-align:left;">
                        <th style="padding:12px;">Date</th>
                        <th style="padding:12px;">Transaction Reference</th>
                        <th style="padding:12px;">Reason</th>
                        <th style="padding:12px;">Status</th>
                        <th style="padding:12px;">Admin Response</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($disputes as $dispute)
                        <tr style="border-bottom:1px solid #e2e8f0;">
                            <td style="padding:12px;">
                                {{ $dispute->created_at->format('d M Y') }}
                            </td>

                            <td style="padding:12px;">
                                {{ $dispute->transaction->reference_number ?? 'Unavailable' }}
                            </td>

                            <td style="padding:12px;">
                                {{ $dispute->reason }}
                            </td>

                            <td style="padding:12px;">
                                {{ ucfirst($dispute->status) }}
                            </td>

                            <td style="padding:12px;">
                                {{ $dispute->admin_response ?? 'Awaiting review' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection
