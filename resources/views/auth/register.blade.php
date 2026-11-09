@extends('layout')
@section('content')
<h2>Create Account</h2>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <label>Full Name</label>
    <input name="name" value="{{ old('name') }}">
    @error('name')<div class="error">{{ $message }}</div>@enderror

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email')<div class="error">{{ $message }}</div>@enderror

    <label>Phone</label>
    <input name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX">
    @error('phone')<div class="error">{{ $message }}</div>@enderror

    <label>Password</label>
    <input type="password" name="password">
    @error('password')<div class="error">{{ $message }}</div>@enderror

    <label>Confirm Password</label>
    <input type="password" name="password_confirmation">

    <label>Transaction PIN (4-6 digits)</label>
    <input type="password" name="pin" inputmode="numeric" maxlength="6">
    @error('pin')<div class="error">{{ $message }}</div>@enderror

    <label>Confirm PIN</label>
    <input type="password" name="pin_confirmation" inputmode="numeric" maxlength="6">

    <button>Register</button>
    <p><a href="{{ route('login') }}">Already have an account?</a></p>
</form>
@endsection