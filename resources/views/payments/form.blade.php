@extends('layout')

@section('content')

<h2>Pay a Utility Bill</h2>

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('payments.preview') }}">
    @csrf

    <label>Biller</label>
    <select name="biller_id" required
            style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;margin-top:4px;">
        @foreach ($billers as $biller)
            <option value="{{ $biller->id }}">{{ $biller->name }} ({{ $biller->type }})</option>
        @endforeach
    </select>

    <label>Account / Reference Number</label>
    <input type="text" name="reference_number" value="{{ old('reference_number') }}" required>

    <button type="submit"
            style="width:100%;background:#198754;padding:12px;border-radius:5px;">
        Show Amount
    </button>
</form>

@endsection