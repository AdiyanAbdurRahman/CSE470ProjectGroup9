@extends('layout')
@section('content')
<h2>Account Freeze</h2>

@if(session('success'))
    <p><strong>{{ session('success') }}</strong></p>
@endif

@error('frozen')
    <div class="error">{{ $message }}</div>
@enderror

@if($user->is_frozen)
    <p><strong>Status:</strong> Frozen</p>
    <p><strong>Frozen at:</strong> {{ $user->frozen_at->format('d M Y, h:i A') }}</p>
    <p>Transfers, payments and cash-out are blocked while your account is frozen.</p>

    @if($user->reactivation_requested_at)
        <p><strong>Reactivation requested:</strong> {{ $user->reactivation_requested_at->format('d M Y, h:i A') }}</p>
        <p>Please wait for admin approval.</p>
    @else
        <form method="POST" action="{{ route('freeze.reactivate') }}">
            @csrf
            <button>Request Reactivation</button>
        </form>
    @endif
@else
    <p><strong>Status:</strong> Active</p>
    <p>Freezing your account blocks transfers, payments and cash-out until it is reactivated.</p>

    <form method="POST" action="{{ route('freeze.store') }}">
        @csrf
        <button>Freeze My Account</button>
    </form>
@endif
@endsection