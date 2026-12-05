@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    input[disabled] { background: #f1f3f5; color: #666; }
    .field-error { color: #dc3545; font-size: 13px; margin-top: 4px; }
    .box form button { width: 100%; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 15px; background: #0b5ed7; }
    .back { display: block; text-align: center; margin-top: 16px; font-size: 14px; color: #0b5ed7; text-decoration: none; }
</style>

<h2>Edit Beneficiary</h2>

<form method="POST" action="{{ route('beneficiaries.update', $beneficiary) }}">
    @csrf
    @method('PUT')

    <label>Receiver</label>
    <input value="{{ $beneficiary->receiver->name }} ({{ $beneficiary->receiver->phone }})" disabled>

    <label>Nickname</label>
    <input name="nickname" value="{{ old('nickname', $beneficiary->nickname) }}">
    @error('nickname')<div class="field-error">{{ $message }}</div>@enderror

    <button type="submit">Update</button>
    <a class="back" href="{{ route('beneficiaries.index') }}">Back to list</a>
</form>
@endsection