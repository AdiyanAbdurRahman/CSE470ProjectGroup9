@extends('layout')

@section('content')
    <h2>Scheduled Transfers</h2>

    <p><a href="{{ route('scheduled.create') }}">+ Schedule a new transfer</a></p>

    @if($errors->any())
        <div style="color:red; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @php
        $statusColors = [
            'pending' => '#0b5ed7',
            'completed' => '#198754',
            'failed' => '#dc3545',
            'cancelled' => '#6c757d',
        ];
    @endphp

    @forelse($scheduledTransfers as $item)
        <div style="border:1px solid #ddd; border-radius:6px; padding:12px; margin-bottom:10px;">
            <div style="display:flex; justify-content:space-between;">
                <strong>{{ number_format((float) $item->amount, 2) }}</strong>
                <span style="color:{{ $statusColors[$item->status] ?? '#333' }}; font-weight:bold;">
                    {{ ucfirst($item->status) }}
                </span>
            </div>

            <div>To: {{ $item->receiver?->name }} ({{ $item->receiver?->email }})</div>
            <div>Date: {{ $item->scheduled_for->format('d M Y') }}</div>

            @if($item->note)
                <div>Note: {{ $item->note }}</div>
            @endif

            @if($item->status === 'failed' && $item->failure_reason)
                <div class="error">Reason: {{ $item->failure_reason }}</div>
            @endif

            @if($item->status === 'completed' && $item->transfer_reference)
                <a href="{{ route('transfer.receipt', $item->transfer_reference) }}">View receipt</a>
            @endif

            @if($item->isPending())
                <form method="POST"
                      action="{{ route('scheduled.cancel', $item) }}"
                      onsubmit="return confirm('Cancel this scheduled transfer?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#dc3545; margin-top:8px; padding:6px 12px;">
                        Cancel
                    </button>
                </form>
            @endif
        </div>
    @empty
        <p>You have no scheduled transfers.</p>
    @endforelse

    {{ $scheduledTransfers->links() }}
@endsection