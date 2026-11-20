@extends('layout')
@section('content')
<h2>Identity Verification</h2>

@if($latest)
    <p><strong>Status:</strong> {{ ucfirst($latest->status) }}</p>
    <p><strong>Document:</strong> {{ strtoupper(str_replace('_', ' ', $latest->document_type)) }} ({{ $latest->document_number }})</p>
    <p><strong>Submitted:</strong> {{ $latest->created_at->format('d M Y, h:i A') }}</p>
    @if($latest->status === 'rejected' && $latest->admin_note)
        <p class="error">Reason: {{ $latest->admin_note }}</p>
    @endif
@endif

@if(!$hasActive)
    <h3>{{ $latest ? 'Submit again' : 'Submit your details' }}</h3>
    <form method="POST" action="{{ route('verification.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Document Type</label>
        <select name="document_type" style="width:100%;padding:9px;margin-top:4px">
            <option value="nid" @selected(old('document_type') === 'nid')>NID</option>
            <option value="passport" @selected(old('document_type') === 'passport')>Passport</option>
            <option value="driving_license" @selected(old('document_type') === 'driving_license')>Driving License</option>
        </select>
        @error('document_type')<div class="error">{{ $message }}</div>@enderror

        <label>Document Number</label>
        <input name="document_number" value="{{ old('document_number') }}">
        @error('document_number')<div class="error">{{ $message }}</div>@enderror

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        @error('date_of_birth')<div class="error">{{ $message }}</div>@enderror

        <label>Document (JPG, PNG or PDF, max 2 MB)</label>
        <input type="file" name="document">
        @error('document')<div class="error">{{ $message }}</div>@enderror

        <button>Submit for Verification</button>
    </form>
@endif
@endsection