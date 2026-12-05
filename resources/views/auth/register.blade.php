@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    .field-error { color: #dc3545; font-size: 13px; margin-top: 4px; }
    .box form button { width: 100%; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 15px; background: #198754; }
    .back { display: block; text-align: center; margin-top: 16px; font-size: 14px; color: #0b5ed7; text-decoration: none; }
</style>

<h2>Create Account</h2>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <label>Full Name</label>
    <input name="name" value="{{ old('name') }}" placeholder="Enter your full name">
    @error('name')<div class="field-error">{{ $message }}</div>@enderror

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="For example name@email.com">
    @error('email')<div class="field-error">{{ $message }}</div>@enderror

    <label>Phone</label>
    <input name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX">
    @error('phone')<div class="field-error">{{ $message }}</div>@enderror

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter your password">
    @error('password')<div class="field-error">{{ $message }}</div>@enderror

    <label>Confirm Password</label>
    <input type="password" name="password_confirmation" placeholder="Enter your password again">

    <label>Transaction PIN (4-6 digits)</label>
    <input type="password" name="pin" inputmode="numeric" maxlength="6" placeholder="Enter a 4 to 6 digit PIN">
    @error('pin')<div class="field-error">{{ $message }}</div>@enderror

    <label>Confirm PIN</label>
    <input type="password" name="pin_confirmation" inputmode="numeric" maxlength="6" placeholder="Enter your PIN again">

    <button type="submit">Register</button>
    <a class="back" href="{{ route('login') }}">Already have an account?</a>
</form>
@endsection