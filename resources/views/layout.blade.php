
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BankFlow</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f8; margin:0; }
        nav { background:#0b5ed7; color:#fff; padding:12px 20px; display:flex; justify-content:space-between; }
        nav a { color:#fff; margin-right:15px; text-decoration:none; }
        .box { max-width:420px; margin:30px auto; background:#fff; padding:24px; border-radius:8px; }
        label { display:block; margin-top:12px; font-weight:bold; }
        input { width:100%; padding:9px; margin-top:4px; box-sizing:border-box; }
        button { margin-top:16px; padding:10px 18px; background:#0b5ed7; color:#fff; border:0; border-radius:4px; cursor:pointer; }
        .error { color:#c00; font-size:13px; }
        .success { background:#d1e7dd; padding:10px; border-radius:4px; margin-bottom:10px; }
    </style>
</head>
<body>
<nav>
    <div><strong>BankFlow</strong></div>
    <div>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">Admin</a>
                <a href="{{ route('admin.freeze.index') }}">Frozen Accounts</a>
                <a href="{{ route('admin.verification.index') }}">Verifications</a>
                <a href="{{ route('admin.disputes.index') }}">Disputes</a>
                <a href="{{ route('admin.fee-rules.index') }}">Fee Rules</a>
            @else
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('profile.show') }}">Profile</a>
                <a href="{{ route('verification.show') }}">Verification</a>
                <a href="{{ route('beneficiaries.index') }}">Beneficiaries</a>
                <a href="{{ route('freeze.show') }}">Freeze</a>
                <a href="{{ route('payments.form') }}">Pay Bills</a>
                <a href="{{ route('recharge.form') }}">Recharge</a>
                <a href="{{ route('savings.index') }}">Savings</a>
                <a href="{{ route('recurring.index') }}">Recurring</a>
                <a href="{{ route('split.index') }}">Split Expenses</a>
                <a href="{{ route('wallet.index') }}">Wallet</a>
                <a href="{{ route('transfer.create') }}">Transfer Money</a>
                <a href="{{ route('scheduled.index') }}">Scheduled</a>
                <a href="{{ route('cashout.create') }}">Cash Out</a>
                <a href="{{ route('limits.edit') }}">Limits</a>
                <a href="{{ route('transactions.index') }}">Transactions</a>
                <a href="{{ route('statements.index') }}">Account Statement</a>
                <a href="{{ route('disputes.index') }}">Disputes</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf <button style="margin:0;padding:4px 10px">Logout</button>
            </form>
        @endauth
    </div>
</nav>
<div class="box">
    @if(session('success')) <div class="success">{{ session('success') }}</div> @endif
    @yield('content')
</div>
</body>
</html>
