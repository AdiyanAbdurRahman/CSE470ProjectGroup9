@extends('layout')
@section('content')
<h2>Edit Beneficiary</h2>
<form method="POST" action="{{ route('beneficiaries.update', $beneficiary) }}">
    @csrf @method('PUT')

    <label>Receiver</label>
    <input value="{{ $beneficiary->receiver->name }} ({{ $beneficiary->receiver->phone }})" disabled>

    <label>Nickname</label>
    <input name="nickname" value="{{ old('nickname', $beneficiary->nickname) }}">
    @error('nickname')<div class="error">{{ $message }}</div>@enderror

    <button>Update</button>
    <p><a href="{{ route('beneficiaries.index') }}">Back to list</a></p>
</form>
@endsection