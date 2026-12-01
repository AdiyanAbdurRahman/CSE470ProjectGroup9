@extends('layout')

@section('content')
    <h2>Cash Out</h2>

    <p>Withdraw money through a registered agent. A fee of {{ $feePercent }}% is added to the amount.</p>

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

        <button type="submit">Cash Out</button>
    </form>

    <script>
        (function () {
            const feePercent = @json($feePercent);
            const amountInput = document.getElementById('amount');
            const preview = document.getElementById('fee-preview');

            function updatePreview() {
                const cents = Math.round((parseFloat(amountInput.value) || 0) * 100);

                if (cents <= 0) {
                    preview.textContent = '';
                    return;
                }

                const feeCents = Math.round(cents * feePercent / 100);
                preview.textContent =
                    'Fee: ' + (feeCents / 100).toFixed(2) +
                    '  |  Total deducted: ' + ((cents + feeCents) / 100).toFixed(2);
            }

            amountInput.addEventListener('input', updatePreview);
            updatePreview();
        })();
    </script>
@endsection