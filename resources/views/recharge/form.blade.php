@extends('layout')

@section('content')

<h2>Mobile Recharge</h2>

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('recharge.pay') }}">
    @csrf

    <label>Operator</label>
    <select name="operator_id" required
            style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;margin-top:4px;">
        @foreach ($operators as $operator)
            <option value="{{ $operator->id }}">{{ $operator->name }}</option>
        @endforeach
    </select>

    <label>Phone Number</label>
    <input type="text" name="phone_number" value="{{ old('phone_number') }}"
           placeholder="For example 01812345678" required>

    <label>Amount</label>
    <input type="number" name="amount" value="{{ old('amount') }}"
           placeholder="10 to 5000" min="10" max="5000" required>

    <label>Transaction PIN</label>
    <input type="password" name="pin" required>

    <button type="submit"
            style="width:100%;background:#198754;padding:12px;border-radius:5px;">
        Recharge
    </button>
</form>

@endsection