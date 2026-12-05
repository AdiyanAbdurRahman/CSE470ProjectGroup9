@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    .field-error { color: #dc3545; font-size: 13px; margin-top: 4px; }
    .box form button { width: 100%; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 15px; background: #198754; }
    .back { display: block; text-align: center; margin-top: 16px; font-size: 14px; color: #0b5ed7; text-decoration: none; }
</style>

<h2>Change Transaction PIN</h2>

<form method="POST" action="{{ route('pin.update') }}">
    @csrf
    @method('PUT')

    <label>Current PIN</label>
    <input type="password" name="current_pin" inputmode="numeric" maxlength="6" placeholder="Enter your current PIN">
    @error('current_pin')<div class="field-error">{{ $message }}</div>@enderror

    <label>New PIN</label>
    <input type="password" name="new_pin" inputmode="numeric" maxlength="6" placeholder="Enter new PIN">
    @error('new_pin')<div class="field-error">{{ $message }}</div>@enderror

    <label>Confirm New PIN</label>
    <input type="password" name="new_pin_confirmation" inputmode="numeric" maxlength="6" placeholder="Enter new PIN again">

    <button type="submit">Update PIN</button>
    <a class="back" href="{{ route('profile.show') }}">Back to profile</a>
</form>
@endsection