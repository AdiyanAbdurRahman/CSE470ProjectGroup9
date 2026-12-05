@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    .field-error { color: #dc3545; font-size: 13px; margin-top: 4px; }
    .remember { display: flex; align-items: center; gap: 8px; font-weight: 400; margin-top: 14px; }
    .remember input { width: auto; margin: 0; }
    .box form button { width: 100%; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 15px; background: #0b5ed7; }
    .back { display: block; text-align: center; margin-top: 16px; font-size: 14px; color: #0b5ed7; text-decoration: none; }
</style>

<h2>Login</h2>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="For example name@email.com">
    @error('email')<div class="field-error">{{ $message }}</div>@enderror

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter your password">

    <label class="remember"><input type="checkbox" name="remember"> Remember me</label>

    <button type="submit">Login</button>
    <a class="back" href="{{ route('register') }}">Create an account</a>
</form>
@endsection