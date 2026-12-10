@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    input[disabled] { background: #f1f3f5; color: #666; }
    .field-error { color: #dc3545; font-size: 13px; margin-top: 4px; }
    .box form button { width: 100%; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 15px; background: #198754; }
    .link-btn { display: block; text-align: center; margin-top: 16px; padding: 11px; border: 1px solid #0b5ed7; border-radius: 6px; font-size: 14px; font-weight: 600; color: #0b5ed7; text-decoration: none; }
</style>

<h2>My Profile</h2>

<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PUT')

    <label>Full Name</label>
    <input name="name" value="{{ old('name', $user->name) }}" placeholder="Enter your full name">
    @error('name')<div class="field-error">{{ $message }}</div>@enderror

    <label>Email (cannot be changed)</label>
    <input value="{{ $user->email }}" disabled>

    <label>Phone</label>
    <input name="phone" value="{{ old('phone', $user->phone) }}" placeholder="For example 01812345678">
    @error('phone')<div class="field-error">{{ $message }}</div>@enderror

    <label>Address</label>
    <input name="address" value="{{ old('address', $user->address) }}" placeholder="For example House 12, Road 5, Dhaka">
    @error('address')<div class="field-error">{{ $message }}</div>@enderror

    <button type="submit">Save Changes</button>
</form>

<a class="link-btn" href="{{ route('pin.form') }}">Change Transaction PIN</a>
@endsection