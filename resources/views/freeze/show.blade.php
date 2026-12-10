@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    .badge { display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    .badge-active { background: #d1e7dd; color: #0f5132; }
    .badge-frozen { background: #f8d7da; color: #842029; }
    .info { font-size: 14px; color: #666; margin: 14px 0; }
    .row { display: flex; justify-content: space-between; font-size: 14px; padding: 10px 0; border-bottom: 1px solid #eee; }
    .row span:first-child { color: #666; }
    .box form button { width: 100%; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 15px; }
</style>

<h2>Account Freeze</h2>

@error('frozen')
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">{{ $message }}</div>
@enderror

@if($user->is_frozen)
    <span class="badge badge-frozen">Frozen</span>

    <div class="row" style="margin-top:16px;">
        <span>Frozen at</span>
        <span>{{ $user->frozen_at->format('d M Y, h:i A') }}</span>
    </div>

    @if($user->reactivation_requested_at)
        <div class="row">
            <span>Reactivation requested</span>
            <span>{{ $user->reactivation_requested_at->format('d M Y, h:i A') }}</span>
        </div>
        <p class="info">Your request is pending. Please wait for admin approval.</p>
    @else
        <p class="info">Transfers, payments and cash-out are blocked while your account is frozen.</p>
        <form method="POST" action="{{ route('freeze.reactivate') }}">
            @csrf
            <button type="submit" style="background:#198754;">Request Reactivation</button>
        </form>
    @endif
@else
    <span class="badge badge-active">Active</span>

    <p class="info">Freezing your account blocks transfers, payments and cash-out until an admin reactivates it.</p>

    <form method="POST" action="{{ route('freeze.store') }}">
        @csrf
        <button type="submit" style="background:#dc3545;">Freeze My Account</button>
    </form>
@endif
@endsection