@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    .card { border: 1px solid #eee; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
    .card .nick { font-size: 16px; font-weight: 700; }
    .card .meta { font-size: 14px; color: #666; margin-top: 4px; }
    .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-top: 8px; }
    .badge-wait { background: #fff3cd; color: #664d03; }
    .badge-none { background: #e9ecef; color: #555; }
    .actions { display: flex; gap: 8px; margin-top: 12px; }
    .actions form { flex: 1; margin: 0; }
    .actions form button { width: 100%; margin: 0; padding: 9px; border-radius: 6px; font-weight: 600; font-size: 14px; }
    .empty { font-size: 14px; color: #666; }
</style>

<h2>Frozen Accounts</h2>

@error('frozen')
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">{{ $message }}</div>
@enderror

@forelse($users as $u)
    <div class="card">
        <div class="nick">{{ $u->name }}</div>
        <div class="meta">{{ $u->email }}</div>
        <div class="meta">Frozen at: {{ $u->frozen_at ? $u->frozen_at->format('d M Y, h:i A') : '-' }}</div>

        @if($u->reactivation_requested_at)
            <span class="badge badge-wait">Reactivation requested: {{ $u->reactivation_requested_at->format('d M Y, h:i A') }}</span>
        @else
            <span class="badge badge-none">No request</span>
        @endif

        <div class="actions">
            <form method="POST" action="{{ route('admin.freeze.approve', $u) }}">
                @csrf
                <button type="submit" style="background:#198754;">Approve</button>
            </form>
            @if($u->reactivation_requested_at)
                <form method="POST" action="{{ route('admin.freeze.reject', $u) }}">
                    @csrf
                    <button type="submit" style="background:#dc3545;">Reject</button>
                </form>
            @endif
        </div>
    </div>
@empty
    <p class="empty">No frozen accounts.</p>
@endforelse
@endsection