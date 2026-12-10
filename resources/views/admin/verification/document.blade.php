@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    .meta { font-size: 14px; color: #666; margin-bottom: 4px; }
    .doc { width: 100%; border: 1px solid #eee; border-radius: 8px; margin-top: 14px; }
    iframe.doc { height: 500px; }
    .back { display: block; text-align: center; margin-top: 16px; padding: 11px; border-radius: 6px; background: #6c757d; color: #fff; text-decoration: none; font-weight: 600; font-size: 15px; }
</style>

<h2>Submitted Document</h2>

<div class="meta">{{ $verification->user->name }} ({{ $verification->user->email }})</div>
<div class="meta">{{ strtoupper(str_replace('_', ' ', $verification->document_type)) }}: {{ $verification->document_number }}</div>

@if(str_ends_with(strtolower($verification->document_path), '.pdf'))
    <iframe class="doc" src="{{ route('admin.verification.file', $verification) }}"></iframe>
@else
    <img class="doc" src="{{ route('admin.verification.file', $verification) }}" alt="Submitted document">
@endif

<a class="back" href="{{ route('admin.verification.index') }}">Back to Verifications</a>
@endsection