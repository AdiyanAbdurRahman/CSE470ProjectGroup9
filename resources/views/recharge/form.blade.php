@extends('layout')

@section('content')
    <h2>Mobile Recharge</h2>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('recharge.pay') }}">
        @csrf

        <label>Operator</label>
        <select name="operator_id" required>
            @foreach ($operators as $operator)
                <option value="{{ $operator->id }}">{{ $operator->name }}</option>
            @endforeach
        </select>

        <label>Phone Number</label>
        <input type="text" name="phone_number" value="{{ old('phone_number') }}" required>

        <label>Amount</label>
        <input type="number" name="amount" value="{{ old('amount') }}" min="10" max="5000" required>

        <label>Transaction PIN</label>
        <input type="password" name="pin" required>

        <button type="submit">Recharge</button>
    </form>
@endsection