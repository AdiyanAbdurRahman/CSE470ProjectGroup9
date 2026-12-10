@extends('layout')

@section('content')

<style>
    h2 { font-size: 22px; margin-bottom: 18px; }
    h3 { font-size: 16px; margin: 22px 0 10px 0; }
    label { font-size: 14px; font-weight: 600; color: #333; }
    input, select, button { font-family: inherit; font-size: 15px; }
    input[type=text], input[type=number] { padding: 11px; border: 1px solid #ccc; border-radius: 6px; }
    button { padding: 12px; border-radius: 6px; font-weight: 600; }
    .friend-row { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .custom-box { display: none; width: 110px; }
    input[type=radio], input[type=checkbox] { width: auto; margin: 0; }
    .radio-label { display: inline-flex; align-items: center; gap: 6px; margin-top: 0; }
</style>

<h2>New Shared Expense</h2>

@if ($errors->any())
    <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;">
        {{ $errors->first() }}
    </div>
@endif

@php
    $pickedFriends = old('participants', []);
    $pickedType = old('split_type', 'equal');
@endphp

<form method="POST" action="{{ route('split.store') }}">
    @csrf

    <label>Title</label>
    <input type="text" name="title" value="{{ old('title') }}" placeholder="For example Dinner" required>

    <label>Total Amount</label>
    <input type="number" name="total_amount" value="{{ old('total_amount') }}"
           placeholder="Total amount" min="1" step="0.01" required>

    <h3>Split Type</h3>

    <div style="margin-bottom:14px;">
        <label class="radio-label">
            <input type="radio" name="split_type" value="equal" onclick="showCustomBoxes()"
                   {{ $pickedType == 'equal' ? 'checked' : '' }}>
            Equal
        </label>
        &nbsp;&nbsp;
        <label class="radio-label">
            <input type="radio" name="split_type" value="custom" onclick="showCustomBoxes()"
                   {{ $pickedType == 'custom' ? 'checked' : '' }}>
            Custom
        </label>
    </div>

    <h3>Pick Friends</h3>

    @if ($friends->count() == 0)
        <p style="font-size:14px;color:#666;">There are no other customers to pick yet.</p>
    @endif

    @foreach ($friends as $friend)
        <div class="friend-row">
            <input type="checkbox" name="participants[]" value="{{ $friend->id }}"
                   {{ in_array($friend->id, $pickedFriends) ? 'checked' : '' }}>
            <span style="min-width:180px;">{{ $friend->name }}</span>
            <input type="number" class="custom-box" name="custom_amounts[{{ $friend->id }}]"
                   value="{{ old('custom_amounts.' . $friend->id) }}"
                   placeholder="Amount" min="0" step="0.01">
        </div>
    @endforeach

    <button type="submit" style="width:100%;background:#198754;margin-top:14px;">
        Create Expense
    </button>
</form>

<p style="margin-top:16px;">
    <a href="{{ route('split.index') }}" style="color:#0b5ed7;font-size:14px;">Back to Split Expenses</a>
</p>

<script>
    function showCustomBoxes() {
        var customRadio = document.querySelector('input[name=split_type][value=custom]');
        var boxes = document.querySelectorAll('.custom-box');

        for (var i = 0; i < boxes.length; i++) {
            if (customRadio.checked) {
                boxes[i].style.display = 'block';
            } else {
                boxes[i].style.display = 'none';
            }
        }
    }

    showCustomBoxes();
</script>

@endsection