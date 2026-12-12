
@extends('layout')

@section('content')

<style>
    h2 {
        font-size: 22px;
        margin-bottom: 18px;
    }

    .dispute-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 15px;
    }

    .dispute-title {
        font-size: 16px;
        font-weight: 700;
    }

    .meta {
        font-size: 13px;
        color: #666;
        margin-top: 6px;
        line-height: 1.5;
    }

    .description {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        margin-top: 12px;
        font-size: 14px;
        white-space: pre-wrap;
    }

    .badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 8px;
    }

    .pending {
        background: #fff3cd;
        color: #664d03;
    }

    .approved {
        background: #d1e7dd;
        color: #0f5132;
    }

    .rejected {
        background: #f8d7da;
        color: #842029;
    }

    .response {
        margin-top: 14px;
        padding: 12px;
        background: #f1f5f9;
        border-radius: 6px;
    }

    .response textarea {
        width: 100%;
        min-height: 75px;
        padding: 9px;
        box-sizing: border-box;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-family: Arial, sans-serif;
    }

    .actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .actions form {
        flex: 1;
        margin: 0;
    }

    .actions button {
        width: 100%;
        margin-top: 0;
        font-weight: 600;
    }

    .approve {
        background: #198754;
    }

    .reject {
        background: #dc3545;
    }

    .empty {
        color: #666;
        font-size: 14px;
    }

    .pagination {
        margin-top: 15px;
    }
</style>

<h2>Customer Dispute Management</h2>

@error('dispute')
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:12px;">
        {{ $message }}
    </div>
@enderror

@error('admin_response')
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:12px;">
        {{ $message }}
    </div>
@enderror

@forelse($disputes as $dispute)

    <div class="dispute-card">

        <div class="dispute-title">
            Dispute #{{ $dispute->id }} — {{ $dispute->reason }}
        </div>

        <span class="badge {{ $dispute->status }}">
            {{ ucfirst($dispute->status) }}
        </span>

        <div class="meta">
            <strong>Customer:</strong>
            {{ $dispute->user->name ?? 'Unknown' }}
            ({{ $dispute->user->email ?? 'N/A' }})
        </div>

        <div class="meta">
            <strong>Transaction ID:</strong>
            {{ $dispute->transaction_id }}
        </div>

        <div class="meta">
            <strong>Transaction Reference:</strong>
            {{ $dispute->transaction->reference_number ?? 'N/A' }}
        </div>

        <div class="meta">
            <strong>Transaction Amount:</strong>
            BDT {{ number_format((float) ($dispute->transaction->amount ?? 0), 2) }}
        </div>

        <div class="meta">
            <strong>Submitted:</strong>
            {{ $dispute->created_at->format('d M Y, h:i A') }}
        </div>

        <div class="description">
            <strong>Customer Explanation:</strong>
            {{ $dispute->description }}
        </div>

        @if($dispute->status === 'pending')

            <div class="response">
                <form method="POST"
                      action="{{ route('admin.disputes.approve', $dispute) }}">
                    @csrf

                    <label><strong>Admin response (required):</strong></label>

                    <textarea
                        name="admin_response"
                        required
                        minlength="5"
                        maxlength="2000"
                        placeholder="Explain why this dispute is approved..."
                    ></textarea>

                    <div class="actions">
                        <button type="submit" class="approve">
                            Approve Dispute
                        </button>
                    </div>
                </form>

                <form method="POST"
                      action="{{ route('admin.disputes.reject', $dispute) }}">
                    @csrf

                    <label><strong>Rejection explanation (required):</strong></label>

                    <textarea
                        name="admin_response"
                        required
                        minlength="5"
                        maxlength="2000"
                        placeholder="Explain why this dispute is rejected..."
                    ></textarea>

                    <div class="actions">
                        <button type="submit" class="reject">
                            Reject Dispute
                        </button>
                    </div>
                </form>
            </div>

        @else

            <div class="response">
                <strong>Admin Response:</strong>
                <p>{{ $dispute->admin_response }}</p>
            </div>

        @endif

    </div>

@empty

    <p class="empty">No customer disputes have been submitted yet.</p>

@endforelse

<div class="pagination">
    {{ $disputes->links() }}
</div>

@endsection
