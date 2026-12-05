@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    .card { border: 1px solid #eee; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
    .card .nick { font-size: 16px; font-weight: 700; }
    .card .meta { font-size: 14px; color: #666; margin-top: 4px; }
    .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-top: 8px; }
    .badge-pending { background: #fff3cd; color: #664d03; }
    .badge-approved { background: #d1e7dd; color: #0f5132; }
    .badge-rejected { background: #f8d7da; color: #842029; }
    .btn-doc { display: block; text-align: center; margin-top: 12px; padding: 9px; border: 1px solid #0b5ed7; border-radius: 6px; font-size: 14px; font-weight: 600; color: #0b5ed7; text-decoration: none; }
    .actions { margin-top: 12px; }
    .actions form { margin: 0 0 8px 0; }
    .actions form button { width: 100%; margin: 0; padding: 9px; border-radius: 6px; font-weight: 600; font-size: 14px; }
    .reason { background: #f8d7da; color: #842029; padding: 8px 10px; border-radius: 5px; margin-top: 10px; font-size: 13px; }
    .empty { font-size: 14px; color: #666; }
</style>

<h2>Identity Verifications</h2>

@error('status')
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">{{ $message }}</div>
@enderror

@forelse($items as $v)
    <div class="card">
        <div class="nick">{{ $v->user->name }}</div>
        <div class="meta">{{ $v->user->email }}</div>
        <div class="meta">{{ strtoupper(str_replace('_', ' ', $v->document_type)) }}: {{ $v->document_number }}</div>
        <div class="meta">Date of birth: {{ $v->date_of_birth->format('d M Y') }}</div>
        <div class="meta">Submitted: {{ $v->created_at->format('d M Y, h:i A') }}</div>

        <span class="badge badge-{{ $v->status }}">{{ ucfirst($v->status) }}</span>

        @if($v->status === 'rejected' && $v->admin_note)
            <div class="reason">Reason: {{ $v->admin_note }}</div>
        @endif

        <a class="btn-doc" href="{{ route('admin.verification.document', $v) }}">View Document</a>


        @if($v->status === 'pending')
            <div class="actions">
                <form method="POST" action="{{ route('admin.verification.approve', $v) }}">
                    @csrf
                    <button type="submit" style="background:#198754;">Approve</button>
                </form>
                <form method="POST" action="{{ route('admin.verification.reject', $v) }}">
                    @csrf
                    <input name="admin_note" placeholder="Reason for rejection" required>
                    <button type="submit" style="background:#dc3545;">Reject</button>
                </form>
            </div>
        @endif
    </div>
@empty
    <p class="empty">No verification submissions yet.</p>
@endforelse
@endsection