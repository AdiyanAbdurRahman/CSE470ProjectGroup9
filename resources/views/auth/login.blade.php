@extends('layout')
@section('content')
<h2>Login</h2>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email')<div class="error">{{ $message }}</div>@enderror

    <label>Password</label>
    <input type="password" name="password">

    <label><input type="checkbox" name="remember" style="width:auto"> Remember me</label>

    <button>Login</button>
    <p><a href="{{ route('register') }}">Create an account</a></p>
</form>
@endsection