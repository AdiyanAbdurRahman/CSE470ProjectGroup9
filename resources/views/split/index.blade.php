@extends('layout')

@section('content')

<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    h3 { font-size: 16px; margin: 22px 0 10px 0; }
    input, button { font-family: inherit; font-size: 15px; }
    input { padding: 11px; border: 1px solid #ccc; border-radius: 6px; }
    button { padding: 12px; border-radius: 6px; font-weight: 600; }
</style>

<h2>Split Expenses</h2>

@if (session('success'))
    <div style="background:#d1e7dd;color:#0f5132;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

<a href="{{ route('split.create') }}"
   style="display:block;text-align:center;background:#198754;color:#fff;padding:12px;border-radius:6px;font-weight:600;text-decoration:none;">
    + New Shared Expense
</a>

<h3 style="margin-top:30px;">Shares I Owe</h3>

@if ($myShares->count() == 0)
    <p style="font-size:14px;color:#666;">Nobody has added you to a split yet.</p>
@endif

@foreach ($myShares as $share)

    <hr style="border:0;border-top:1px solid #eee;margin:18px 0;">

    <div style="display:flex;justify-content:space-between;align-items:center;">
        <strong style="font-size:16px;">{{ $share->expense->title }}</strong>
        @if ($share->status == 'paid')
            <span style="font-size:13px;color:#198754;font-weight:600;">Paid</span>
        @else
            <span style="font-size:13px;color:#dc3545;font-weight:600;">Pending</span>
        @endif
    </div>

    <p style="margin:6px 0 10px 0;font-size:14px;color:#666;">
        Pay {{ $share->expense->creator->name }}:
        <strong style="color:#000;">&#2547;{{ number_format($share->amount, 2) }}</strong>
    </p>

    @if ($share->status == 'pending')
        <form method="POST" action="{{ route('split.pay', $share->id) }}">
            @csrf

            <div style="display:flex;gap:8px;align-items:center;">
                <input type="password" name="pin" placeholder="PIN" required>
                <button type="submit" style="background:#0b5ed7;color:#fff;border:0;white-space:nowrap;">
                    Pay My Share
                </button>
            </div>
        </form>
    @endif

@endforeach

<h3 style="margin-top:34px;">Expenses I Created</h3>

@if ($myExpenses->count() == 0)
    <p style="font-size:14px;color:#666;">You have not created any shared expenses yet.</p>
@endif

@foreach ($myExpenses as $expense)

    <hr style="border:0;border-top:1px solid #eee;margin:18px 0;">

    <div style="display:flex;justify-content:space-between;align-items:center;">
        <strong style="font-size:16px;">{{ $expense->title }}</strong>
        <span style="font-size:13px;color:#666;">{{ ucfirst($expense->split_type) }} split</span>
    </div>

    <p style="margin:6px 0 10px 0;font-size:14px;">
        Total: <strong>&#2547;{{ number_format($expense->total_amount, 2) }}</strong>
    </p>

    @foreach ($expense->shares as $share)
        <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:4px;">
            <span>{{ $share->user->name }}</span>
            <span>
                &#2547;{{ number_format($share->amount, 2) }}
                @if ($share->status == 'paid')
                    <span style="color:#198754;font-weight:600;">Paid</span>
                @else
                    <span style="color:#dc3545;font-weight:600;">Pending</span>
                @endif
            </span>
        </div>
    @endforeach

@endforeach

@endsection