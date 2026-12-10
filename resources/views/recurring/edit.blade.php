@extends('layout')

@section('content')

<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    input, select, button { font-family: inherit; font-size: 15px; }
    input, select { padding: 11px; border: 1px solid #ccc; border-radius: 6px; }
    button { padding: 12px; border-radius: 6px; font-weight: 600; }
</style>

<h2>Edit Recurring Bill</h2>

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('recurring.update', $bill->id) }}">
    @csrf
    @method('PUT')

    <label>Biller</label>
    <select name="biller_id" required style="width:100%;margin-top:4px;">
        @foreach ($billers as $biller)
            <option value="{{ $biller->id }}" @if ($biller->id == $bill->biller_id) selected @endif>
                {{ $biller->name }} ({{ $biller->type }})
            </option>
        @endforeach
    </select>

    <label>Account / Reference Number</label>
    <input type="text" name="reference_number" value="{{ old('reference_number', $bill->reference_number) }}" required>

    <label>Next Payment Date</label>
    <input type="date" name="next_due_date" value="{{ old('next_due_date', $bill->next_due_date) }}" required>

    <button type="submit" style="width:100%;background:#198754;">
        Save Changes
    </button>
</form>

<a href="{{ route('recurring.index') }}"
   style="display:block;text-align:center;margin-top:14px;font-size:14px;color:#0b5ed7;">
    Back
</a>

@endsection