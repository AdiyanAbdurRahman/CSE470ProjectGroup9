@extends('layout')

@section('content')

<h2>Savings Goals</h2>

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

<div style="background:#f8f9fa;padding:18px;border-radius:8px;margin-bottom:25px;">

    <p style="margin:0 0 5px 0;font-weight:bold;">Create a New Goal</p>

    <form method="POST" action="{{ route('savings.store') }}">
        @csrf

        <input type="text" name="name" value="{{ old('name') }}" placeholder="Goal name (for example Laptop)"
               style="margin-bottom:8px;" required>

        <input type="number" name="target_amount" value="{{ old('target_amount') }}" placeholder="Target amount"
               min="1" step="0.01" required>

        <button type="submit"
                style="width:100%;background:#198754;padding:12px;border-radius:5px;">
            + Create Goal
        </button>
    </form>

</div>

<h3>My Goals</h3>

@if ($goals->count() == 0)

    <div style="background:#f8f9fa;padding:18px;text-align:center;border-radius:5px;">
        <p>You have no savings goals yet.</p>
        <p style="font-size:13px;color:#666;">Create a goal above to start saving.</p>
    </div>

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

    <div style="border:1px solid #ddd;border-radius:8px;padding:18px;margin-bottom:18px;">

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

        <form method="POST" action="{{ route('savings.destroy', $goal->id) }}"
              style="margin-top:14px;border-top:1px solid #eee;padding-top:12px;">
            @csrf
            @method('DELETE')

            <div style="display:flex;gap:8px;align-items:center;">
                <input type="password" name="pin" placeholder="PIN to delete" required>
                <button type="submit"
                        style="margin-top:4px;background:#dc3545;white-space:nowrap;">
                    Delete Goal
                </button>
            </div>
        </form>

    </div>

@endforeach

@endsection