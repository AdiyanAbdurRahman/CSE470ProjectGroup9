@extends('layout')
@section('content')
<h2>Change Transaction PIN</h2>
<form method="POST" action="{{ route('pin.update') }}">
    @csrf @method('PUT')

    <label>Current PIN</label>
    <input type="password" name="current_pin" inputmode="numeric" maxlength="6">
    @error('current_pin')<div class="error">{{ $message }}</div>@enderror

    <label>New PIN</label>
    <input type="password" name="new_pin" inputmode="numeric" maxlength="6">
    @error('new_pin')<div class="error">{{ $message }}</div>@enderror

    <label>Confirm New PIN</label>
    <input type="password" name="new_pin_confirmation" inputmode="numeric" maxlength="6">

    <button>Update PIN</button>
</form>
@endsection