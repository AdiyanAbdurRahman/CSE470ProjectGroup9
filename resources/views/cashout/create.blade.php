
@extends('layout')

@section('content')
    <h2>Cash Out</h2>

    @if($feeRule)
        <p>
            Cash-out fee:
            @if($feeRule->fee_type === 'percentage')
                {{ number_format((float) $feeRule->fee_value, 2) }}%
            @else
                BDT {{ number_format((float) $feeRule->fee_value, 2) }}
            @endif
        </p>
    @else
        <p style="color:red;">
            Cash-out is currently unavailable because no active fee rule exists.
        </p>
    @endif

    <p><strong>Wallet balance:</strong> {{ number_format((float) $wallet->balance, 2) }}</p>

    @if($errors->any())
        <div style="color:red; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('cashout.store') }}">
        @csrf

        <label for="agent_identifier">Agent Phone or Email</label>
        <input
            type="text"
            id="agent_identifier"
            name="agent_identifier"
            value="{{ old('agent_identifier') }}"
            placeholder="01XXXXXXXXX or agent@example.com"
            required
        >

        <label for="amount">Amount</label>
        <input
            type="number"
            id="amount"
            name="amount"
            value="{{ old('amount') }}"
            min="{{ $minAmount }}"
            @if($maxAmount) max="{{ $maxAmount }}" @endif
            step="0.01"
            required
        >

        <p id="fee-preview" style="font-size:13px; color:#555; margin:6px 0 0;"></p>

        <label for="transaction_pin">Transaction PIN</label>
        <input
            type="password"
            id="transaction_pin"
            name="transaction_pin"
            inputmode="numeric"
            maxlength="6"
            required
        >

        <button type="submit" @if(!$feeRule) disabled @endif>
            Cash Out
        </button>
    </form>

    <script>
        (function () {
            const feeRule = @json($feeRule ? [
                'type' => $feeRule->fee_type,
                'value' => (float) $feeRule->fee_value,
            ] : null);

            const amountInput = document.getElementById('amount');
            const preview = document.getElementById('fee-preview');

            function updatePreview() {
                const amount = parseFloat(amountInput.value);

                if (!feeRule || !Number.isFinite(amount) || amount <= 0) {
                    preview.textContent = '';
                    return;
                }

                const amountCents = Math.round(amount * 100);

                const feeCents = feeRule.type === 'percentage'
                    ? Math.round(amountCents * feeRule.value / 100)
                    : Math.round(feeRule.value * 100);

                const totalCents = amountCents + feeCents;

                preview.textContent =
                    'Fee: BDT ' + (feeCents / 100).toFixed(2) +
                    ' | Total deducted: BDT ' + (totalCents / 100).toFixed(2);
            }

            amountInput.addEventListener('input', updatePreview);
            updatePreview();
        })();
    </script>
@endsection
