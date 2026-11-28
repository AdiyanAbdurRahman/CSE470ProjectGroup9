@extends('layout')

@section('content')
    <h2>Savings Goals</h2>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <h3>New Goal</h3>
    <form method="POST" action="{{ route('savings.store') }}">
        @csrf

        <label>Goal Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Target Amount</label>
        <input type="number" name="target_amount" value="{{ old('target_amount') }}" min="1" step="0.01" required>

        <button type="submit">Create Goal</button>
    </form>

    <h3>My Goals</h3>

    @if ($goals->count() == 0)
        <p>You have no goals yet.</p>
    @endif

    @foreach ($goals as $goal)
        @php
            $percent = 0;
            if ($goal->target_amount > 0) {
                $percent = ($goal->saved_amount / $goal->target_amount) * 100;
            }
            $percent = round($percent);
        @endphp

        <hr>
        <strong>{{ $goal->name }}</strong>
        <p>৳{{ number_format($goal->saved_amount, 2) }} of ৳{{ number_format($goal->target_amount, 2) }} ({{ $percent }}%)</p>

        <div style="background:#e9ecef; border-radius:4px; height:10px;">
            <div style="background:#0b5ed7; border-radius:4px; height:10px; width:{{ $percent }}%;"></div>
        </div>

        <form method="POST" action="{{ route('savings.add', $goal->id) }}">
            @csrf

            <label>Add Money</label>
            <input type="number" name="amount" min="1" step="0.01" required>

            <label>Transaction PIN</label>
            <input type="password" name="pin" required>

            <button type="submit">Add</button>
        </form>

        <form method="POST" action="{{ route('savings.destroy', $goal->id) }}">
            @csrf
            @method('DELETE')

            <label>Transaction PIN (to delete this goal)</label>
            <input type="password" name="pin" required>

            <button type="submit">Delete Goal</button>
        </form>
    @endforeach
@endsection