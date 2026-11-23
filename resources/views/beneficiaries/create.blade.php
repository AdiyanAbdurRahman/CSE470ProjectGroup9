@extends('layout')
@section('content')
<h2>Add Beneficiary</h2>
<form method="POST" action="{{ route('beneficiaries.store') }}">
    @csrf

    <label>Receiver's Phone Number</label>
    <input name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX">
    @error('phone')<div class="error">{{ $message }}</div>@enderror

    <label>Nickname</label>
    <input name="nickname" value="{{ old('nickname') }}">
    @error('nickname')<div class="error">{{ $message }}</div>@enderror

    <button>Save Beneficiary</button>
    <p><a href="{{ route('beneficiaries.index') }}">Back to list</a></p>
</form>
@endsection