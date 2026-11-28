@extends('layout')

@section('content')

<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    h3 { font-size: 16px; margin: 22px 0 10px 0; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    input, select, button { font-family: inherit; font-size: 15px; }
    input, select { padding: 11px; border: 1px solid #ccc; border-radius: 6px; }
    button { padding: 12px; border-radius: 6px; font-weight: 600; }
</style>

<h2>Savings Goals</h2>

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

<h3>Create a New Goal</h3>

<form method="POST" action="{{ route('savings.store') }}">
    @csrf

    <label>Goal Name</label>
    <input type="text" name="name" value="{{ old('name') }}" placeholder="For example Laptop" required>

    <label>Target Amount</label>
    <input type="number" name="target_amount" value="{{ old('target_amount') }}"
           placeholder="Target amount" min="1" step="0.01" required>

    <button type="submit" style="width:100%;background:#198754;">
        + Create Goal
    </button>
</form>

<h3 style="margin-top:30px;">My Goals</h3>

@if ($goals->count() == 0)
    <p style="font-size:14px;color:#666;">You have no savings goals yet. Create one above to start saving.</p>
@endif

@foreach ($goals as $goal)

    @php
        $percent = 0;
        if ($goal->target_amount > 0) {
            $percent = ($goal->saved_amount / $goal->target_amount) * 100;
        }
        $percent = round($percent);

        $barColor = '#0b5ed7';
        if ($percent >= 100) {
            $barColor = '#198754';
        }
    @endphp

    <hr style="border:0;border-top:1px solid #eee;margin:22px 0;">

    <div style="display:flex;justify-content:space-between;align-items:center;">
        <strong style="font-size:17px;">{{ $goal->name }}</strong>
        <span style="font-size:13px;color:#666;">{{ $percent }}%</span>
    </div>

    <div style="background:#e9ecef;border-radius:20px;height:10px;margin:12px 0;">
        <div style="background:{{ $barColor }};border-radius:20px;height:10px;width:{{ $percent }}%;"></div>
    </div>

    <p style="margin:0 0 14px 0;font-size:14px;">
        <strong>৳{{ number_format($goal->saved_amount, 2) }}</strong>
        <span style="color:#666;"> of ৳{{ number_format($goal->target_amount, 2) }}</span>
    </p>

    <form method="POST" action="{{ route('savings.add', $goal->id) }}">
        @csrf

        <div style="display:flex;gap:8px;">
            <input type="number" name="amount" placeholder="Amount" min="1" step="0.01" required>
            <input type="password" name="pin" placeholder="PIN" required>
        </div>

        <button type="submit" style="width:100%;">Add Money</button>
    </form>

    <form method="POST" action="{{ route('savings.destroy', $goal->id) }}" style="margin-top:12px;">
        @csrf
        @method('DELETE')

        <div style="display:flex;gap:8px;align-items:center;">
            <input type="password" name="pin" placeholder="PIN to delete" required>
            <button type="submit" style="margin-top:4px;background:#dc3545;white-space:nowrap;">
                Delete Goal
            </button>
        </div>
    </form>

@endforeach

@endsection