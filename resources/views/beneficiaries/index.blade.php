@extends('layout')
@section('content')
<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    .btn-add { display: block; text-align: center; padding: 12px; border-radius: 6px; background: #198754; color: #fff; text-decoration: none; font-weight: 600; font-size: 15px; margin-bottom: 20px; }
    .card { border: 1px solid #eee; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
    .card .nick { font-size: 16px; font-weight: 700; }
    .card .meta { font-size: 14px; color: #666; margin-top: 4px; }
    .actions { display: flex; gap: 8px; margin-top: 12px; }
    .btn-edit { flex: 1; text-align: center; padding: 9px; border-radius: 6px; background: #0b5ed7; color: #fff; text-decoration: none; font-weight: 600; font-size: 14px; }
    .actions form { flex: 1; margin: 0; }
    .actions form button { width: 100%; margin: 0; padding: 9px; border-radius: 6px; background: #dc3545; font-weight: 600; font-size: 14px; }
    .empty { font-size: 14px; color: #666; }
</style>

<h2>Saved Beneficiaries</h2>

<a class="btn-add" href="{{ route('beneficiaries.create') }}">+ Add Beneficiary</a>

@forelse($beneficiaries as $b)
    <div class="card">
        <div class="nick">{{ $b->nickname }}</div>
        <div class="meta">{{ $b->receiver->name }}</div>
        <div class="meta">{{ $b->receiver->phone }}</div>
        <div class="actions">
            <a class="btn-edit" href="{{ route('beneficiaries.edit', $b) }}">Edit</a>
            <form method="POST" action="{{ route('beneficiaries.destroy', $b) }}" onsubmit="return confirm('Delete this beneficiary?')">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    </div>
@empty
    <p class="empty">No saved beneficiaries yet.</p>
@endforelse
@endsection