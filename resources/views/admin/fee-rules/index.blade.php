
@extends('layout')

@section('content')
<div class="container" style="max-width: 1000px; margin: 20px auto; padding: 20px;">

    <h2>Transaction Fee Management</h2>
    <p>Manage transaction fees applied by BankFlow.</p>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:6px; margin:15px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:6px; margin:15px 0;">
            <ul style="margin:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background:#f8fafc; padding:20px; border-radius:8px; margin:20px 0;">
        <h3>Add New Fee Rule</h3>

        <form method="POST" action="{{ route('admin.fee-rules.store') }}">
            @csrf

            <label>Transaction Type</label>
            <select name="transaction_type" required style="display:block; width:100%; padding:10px; margin:8px 0 15px;">
                <option value="">Select transaction type</option>
                <option value="cash_out">Cash Out</option>
            </select>

            <label>Fee Type</label>
            <select name="fee_type" required style="display:block; width:100%; padding:10px; margin:8px 0 15px;">
                <option value="percentage">Percentage (%)</option>
                <option value="fixed">Fixed Amount (BDT)</option>
            </select>

            <label>Fee Value</label>
            <input type="number" name="fee_value" min="0" max="1000000" step="0.01" required
                style="display:block; width:100%; padding:10px; margin:8px 0 15px;">

            <button type="submit" style="padding:10px 18px; background:#2563eb; color:white; border:0; border-radius:5px;">
                Add Fee Rule
            </button>
        </form>
    </div>

    <h3>Existing Fee Rules</h3>

    @forelse($rules as $rule)
        <div style="border:1px solid #ddd; padding:18px; border-radius:8px; margin:15px 0;">

            <h4>{{ strtoupper(str_replace('_', ' ', $rule->transaction_type)) }}</h4>

            <p>
                Fee:
                <strong>
                    {{ $rule->fee_type === 'percentage'
                        ? number_format((float)$rule->fee_value, 2) . '%'
                        : 'BDT ' . number_format((float)$rule->fee_value, 2) }}
                </strong>
            </p>

            <p>
                Status:
                <strong>{{ $rule->is_active ? 'Active' : 'Inactive' }}</strong>
            </p>

            <form method="POST" action="{{ route('admin.fee-rules.update', $rule) }}"
                style="margin-bottom:12px;">
                @csrf
                @method('PUT')

                <label>Fee Type</label>
                <select name="fee_type" required style="padding:8px;">
                    <option value="percentage" @selected($rule->fee_type === 'percentage')>Percentage</option>
                    <option value="fixed" @selected($rule->fee_type === 'fixed')>Fixed Amount</option>
                </select>

                <label>Fee Value</label>
                <input type="number" name="fee_value" min="0" max="1000000" step="0.01"
                    value="{{ $rule->fee_value }}" required style="padding:8px;">

                <button type="submit" style="padding:8px 12px;">Update</button>
            </form>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <form method="POST" action="{{ route('admin.fee-rules.toggle', $rule) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" style="padding:8px 12px;">
                        {{ $rule->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.fee-rules.destroy', $rule) }}"
                    onsubmit="return confirm('Are you sure you want to delete this fee rule?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding:8px 12px; color:#dc2626;">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p>No fee rules have been created yet.</p>
    @endforelse

</div>
@endsection

