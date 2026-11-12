@extends('layout')

@section('content')
    <h2>Pay a Utility Bill</h2>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('payments.preview') }}">
        @csrf

        <label>Biller</label>
        <select name="biller_id" required>
            @foreach ($billers as $biller)
                <option value="{{ $biller->id }}">{{ $biller->name }} ({{ $biller->type }})</option>
            @endforeach
        </select>

        <label>Account / Reference Number</label>
        <input type="text" name="reference_number" value="{{ old('reference_number') }}" required>

        <button type="submit">Show Amount</button>
    </form>
@endsection