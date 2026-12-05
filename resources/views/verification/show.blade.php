@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    h3 { font-size: 16px; margin: 22px 0 10px; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    .badge { display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    .badge-pending { background: #fff3cd; color: #664d03; }
    .badge-approved { background: #d1e7dd; color: #0f5132; }
    .badge-rejected { background: #f8d7da; color: #842029; }
    .row { display: flex; justify-content: space-between; font-size: 14px; padding: 10px 0; border-bottom: 1px solid #eee; }
    .row span:first-child { color: #666; }
    .reason { background: #f8d7da; color: #842029; padding: 10px; border-radius: 5px; margin-top: 14px; font-size: 14px; }
    .field-error { color: #dc3545; font-size: 13px; margin-top: 4px; }
    .box form button { width: 100%; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 15px; background: #198754; }
</style>

<h2>Identity Verification</h2>

@if($latest)
    <span class="badge badge-{{ $latest->status }}">{{ ucfirst($latest->status) }}</span>

    <div class="row" style="margin-top:16px;">
        <span>Document</span>
        <span>{{ strtoupper(str_replace('_', ' ', $latest->document_type)) }} ({{ $latest->document_number }})</span>
    </div>
    <div class="row">
        <span>Submitted</span>
        <span>{{ $latest->created_at->format('d M Y, h:i A') }}</span>
    </div>

    @if($latest->status === 'rejected' && $latest->admin_note)
        <div class="reason">Reason: {{ $latest->admin_note }}</div>
    @endif
@endif

@if(!$hasActive)
    <h3>{{ $latest ? 'Submit again' : 'Submit your details' }}</h3>

    <form method="POST" action="{{ route('verification.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Document Type</label>
        <select name="document_type" style="width:100%;padding:11px;margin-top:4px;box-sizing:border-box;">
            <option value="nid" @selected(old('document_type') === 'nid')>NID</option>
            <option value="passport" @selected(old('document_type') === 'passport')>Passport</option>
            <option value="driving_license" @selected(old('document_type') === 'driving_license')>Driving License</option>
        </select>
        @error('document_type')<div class="field-error">{{ $message }}</div>@enderror

        <label>Document Number</label>
        <input name="document_number" value="{{ old('document_number') }}" placeholder="For example 1234567890">
        @error('document_number')<div class="field-error">{{ $message }}</div>@enderror

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        @error('date_of_birth')<div class="field-error">{{ $message }}</div>@enderror

        <label>Document (JPG, PNG or PDF, max 2 MB)</label>
        <input type="file" name="document">
        @error('document')<div class="field-error">{{ $message }}</div>@enderror

        <button type="submit">Submit for Verification</button>
    </form>
@endif
@endsection