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

<h2>Recurring Bills</h2>

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

<h3>Set Up a Monthly Bill</h3>

<form method="POST" action="{{ route('recurring.store') }}">
    @csrf

    <label>Biller</label>
    <select name="biller_id" required style="width:100%;margin-top:4px;">
        @foreach ($billers as $biller)
            <option value="{{ $biller->id }}">{{ $biller->name }} ({{ $biller->type }})</option>
        @endforeach
    </select>

    <label>Account / Reference Number</label>
    <input type="text" name="reference_number" value="{{ old('reference_number') }}" required>

    <label>First Payment Date</label>
    <input type="date" name="next_due_date" value="{{ old('next_due_date') }}" required>

    <label>Transaction PIN</label>
    <input type="password" name="pin" required>

    <button type="submit" style="width:100%;background:#198754;">
        + Save Recurring Bill
    </button>
</form>

<h3 style="margin-top:30px;">My Recurring Bills</h3>

@if ($bills->count() == 0)
    <p style="font-size:14px;color:#666;">You have no recurring bills yet. Set one up above.</p>
@endif

@foreach ($bills as $bill)

    <hr style="border:0;border-top:1px solid #eee;margin:22px 0;">

    <div style="display:flex;justify-content:space-between;align-items:center;">
        <strong style="font-size:17px;">{{ $bill->biller->name }}</strong>

        @if ($bill->status == 'active')
            <span style="font-size:13px;color:#198754;">Active</span>
        @else
            <span style="font-size:13px;color:#dc3545;">Cancelled</span>
        @endif
    </div>

    <p style="margin:8px 0 0 0;font-size:14px;color:#666;">
        Reference: {{ $bill->reference_number }}
    </p>

    <p style="margin:4px 0 0 0;font-size:14px;color:#666;">
        Amount: ৳{{ number_format($bill->biller->sample_amount, 2) }} every month
    </p>

    <p style="margin:4px 0 0 0;font-size:14px;color:#666;">
        Next payment: {{ $bill->next_due_date }}
    </p>

    @if ($bill->status == 'active')
        <div style="display:flex;gap:8px;margin-top:12px;">
            <a href="{{ route('recurring.edit', $bill->id) }}"
               style="flex:1;text-align:center;background:#0b5ed7;color:white;padding:11px;border-radius:6px;text-decoration:none;font-size:15px;font-weight:600;">
                Edit
            </a>

            <form method="POST" action="{{ route('recurring.cancel', $bill->id) }}" style="flex:1;margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" style="width:100%;margin-top:0;background:#dc3545;">Cancel</button>
            </form>
        </div>
    @endif

@endforeach

@endsection