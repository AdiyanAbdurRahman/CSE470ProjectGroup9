@extends('layout')
@section('content')
<h2>Saved Beneficiaries</h2>

<p><a href="{{ route('beneficiaries.create') }}">+ Add beneficiary</a></p>

@forelse($beneficiaries as $b)
    <div style="border:1px solid #ddd;border-radius:6px;padding:10px;margin-top:10px">
        <strong>{{ $b->nickname }}</strong><br>
        {{ $b->receiver->name }}<br>
        {{ $b->receiver->phone }}
        <div style="margin-top:8px">
            <a href="{{ route('beneficiaries.edit', $b) }}" style="margin-right:10px">Edit</a>
            <form method="POST" action="{{ route('beneficiaries.destroy', $b) }}" style="display:inline" onsubmit="return confirm('Delete this beneficiary?')">
                @csrf @method('DELETE')
                <button style="margin:0;padding:3px 10px;background:#c00">Delete</button>
            </form>
        </div>
    </div>
@empty
    <p>No saved beneficiaries yet.</p>
@endforelse
@endsection