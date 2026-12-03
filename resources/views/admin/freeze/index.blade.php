@extends('layout')
@section('content')
<h2>Frozen Accounts</h2>

@error('frozen')
    <div class="error">{{ $message }}</div>
@enderror

@if($users->isEmpty())
    <p>No frozen accounts.</p>
@else
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Frozen at</th>
            <th>Reactivation request</th>
            <th>Action</th>
        </tr>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->frozen_at ? $u->frozen_at->format('d M Y, h:i A') : '-' }}</td>
                <td>{{ $u->reactivation_requested_at ? $u->reactivation_requested_at->format('d M Y, h:i A') : 'Not requested' }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.freeze.approve', $u) }}" style="display:inline">
                        @csrf
                        <button>Approve</button>
                    </form>
                    @if($u->reactivation_requested_at)
                        <form method="POST" action="{{ route('admin.freeze.reject', $u) }}" style="display:inline">
                            @csrf
                            <button>Reject</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endif
@endsection