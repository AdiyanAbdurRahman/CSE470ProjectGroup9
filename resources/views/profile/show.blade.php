@extends('layout')
@section('content')
<h2>My Profile</h2>
<form method="POST" action="{{ route('profile.update') }}">
    @csrf @method('PUT')

    <label>Full Name</label>
    <input name="name" value="{{ old('name', $user->name) }}">
    @error('name')<div class="error">{{ $message }}</div>@enderror

    <label>Email (cannot be changed)</label>
    <input value="{{ $user->email }}" disabled>

    <label>Phone</label>
    <input name="phone" value="{{ old('phone', $user->phone) }}">
    @error('phone')<div class="error">{{ $message }}</div>@enderror

    <label>Address</label>
    <input name="address" value="{{ old('address', $user->address) }}">
    @error('address')<div class="error">{{ $message }}</div>@enderror

    <button>Save Changes</button>
</form>
<p><a href="{{ route('pin.form') }}">Change transaction PIN</a></p>
@endsection