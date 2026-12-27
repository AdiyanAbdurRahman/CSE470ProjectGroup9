<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransferLimit;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\TransactionFeeRule;

class CashOutController extends Controller
{
    // Show the cash-out form
    public function create(Request $request)
    {
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['balance' => 0]
        );

        return view('cashout.create', [
            'wallet' => $wallet,
            'feeRule' => TransactionFeeRule::where('transaction_type', 'cash_out')
                ->where('is_active', true)
                ->first(),
            'minAmount' => config('bank.cash_out.min_amount', 1),
            'maxAmount' => config('bank.cash_out.max_amount'),
        ]);
    }

    // Process the cash-out
    public function store(Request $request)
    {
        $minAmount = config('bank.cash_out.min_amount', 1);
        $maxAmount = config('bank.cash_out.max_amount');

        $amountRules = ['required', 'numeric', 'decimal:0,2', 'min:' . $minAmount];

        if ($maxAmount !== null && $maxAmount !== '') {
            $amountRules[] = 'max:' . $maxAmount;
        }

        $data = $request->validate([
            'agent_identifier' => ['required', 'string', 'max:150'],
            'amount' => $amountRules,
            'transaction_pin' => ['required', 'digits_between:4,6'],
        ]);

        $customer = $request->user();

        // Verify the customer's transaction PIN.
        if (
            !$customer->transaction_pin ||
            !Hash::check($data['transaction_pin'], $customer->transaction_pin)
        ) {
            return back()
                ->withErrors(['transaction_pin' => 'Incorrect transaction PIN.'])
                ->withInput($request->except('transaction_pin'));
        }

        // Find a registered agent by email or phone.
        $identifier = trim($data['agent_identifier']);

        $agent = User::where('role', 'agent')
            ->where(function ($query) use ($identifier) {
                $query->where('email', $identifier)
                    ->orWhere('phone', $identifier);
            })
            ->first();

        if (!$agent) {
            return back()
                ->withErrors(['agent_identifier' => 'No registered agent found with that phone or email.'])
                ->withInput($request->except('transaction_pin'));
        }

        // All money maths in integer cents.
        $feeRule = TransactionFeeRule::where('transaction_type', 'cash_out')
            ->where('is_active', true)
            ->first();

        if (!$feeRule) {
            return back()
                ->withErrors(['amount' => 'Cash-out is currently unavailable because no active fee rule exists.'])
                ->withInput($request->except('transaction_pin'));
        }

        $amountCents = $this->toCents($data['amount']);

        if ($feeRule->fee_type === 'percentage') {
            $feeCents = (int) round(
                $amountCents * (float) $feeRule->fee_value / 100
            );
        } else {
            $feeCents = $this->toCents($feeRule->fee_value);
        }

        $totalCents = $amountCents + $feeCents;

        $feePercent = $feeRule->fee_type === 'percentage'
            ? (float) $feeRule->fee_value
            : null;


        $amount = $this->fromCents($amountCents);
        $fee = $this->fromCents($feeCents);
        $total = $this->fromCents($totalCents);

        // Ensure both users have wallets.
        $customerWallet = Wallet::firstOrCreate(['user_id' => $customer->id], ['balance' => 0]);
        $agentWallet = Wallet::firstOrCreate(['user_id' => $agent->id], ['balance' => 0]);

        $reference = 'CSH-' . Str::upper((string) Str::uuid());

        try {
            DB::transaction(function () use (
                $customer, $agent, $customerWallet, $agentWallet,
                $amount, $fee, $total, $amountCents, $feeCents, $totalCents,
                $feePercent, $feeRule, $reference
            ) {
                // Lock wallets in ID order to reduce deadlock risk.
                $wallets = Wallet::whereIn('id', [$customerWallet->id, $agentWallet->id])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('user_id');

                $lockedCustomerWallet = $wallets->get($customer->id);
                $lockedAgentWallet = $wallets->get($agent->id);

                if (!$lockedCustomerWallet || !$lockedAgentWallet) {
                    throw new \RuntimeException('A wallet could not be found.');
                }
                
                // F10: Enforce the customer's transfer limits (fee excluded).
                $limitError = TransferLimit::check($customer->id, $amountCents);

                if ($limitError !== null) {
                    throw new \RuntimeException($limitError);
                }

                // Balance must cover amount + fee.
                if ($this->toCents($lockedCustomerWallet->balance) < $totalCents) {
                    throw new \RuntimeException(
                        'Insufficient wallet balance. You need ' . $total . ' (amount + fee).'
                    );
                }

                // Customer pays amount + fee; agent receives amount; fee kept by the bank.
                $lockedCustomerWallet->decrement('balance', $total);
                $lockedAgentWallet->increment('balance', $amount);

                // Customer: cash-out amount
                Transaction::create([
                    'user_id' => $customer->id,
                    'wallet_id' => $lockedCustomerWallet->id,
                    'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                    'transfer_reference' => $reference,
                    'type' => 'cash_out',
                    'amount' => $amount,
                    'status' => 'successful',
                    'description' => 'Cash out via agent ' . $agent->name . ' (' . $agent->phone . ')',
                ]);

                // Customer: cash-out fee
                if ($feeCents > 0) {
                    Transaction::create([
                        'user_id' => $customer->id,
                        'wallet_id' => $lockedCustomerWallet->id,
                        'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                        'transfer_reference' => $reference,
                        'type' => 'cash_out_fee',
                        'amount' => $fee,
                        'status' => 'successful',
                        'description' => $feeRule->fee_type === 'percentage'
                            ? 'Cash out fee (' . $feeRule->fee_value . '%)'
                            : 'Cash out fixed fee (BDT ' . $feeRule->fee_value . ')',
                    ]);
                }

                // Agent: credit
                Transaction::create([
                    'user_id' => $agent->id,
                    'wallet_id' => $lockedAgentWallet->id,
                    'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                    'transfer_reference' => $reference,
                    'type' => 'cash_out_credit',
                    'amount' => $amount,
                    'status' => 'successful',
                    'description' => 'Cash out from ' . $customer->email,
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()
                ->withErrors(['amount' => $exception->getMessage()])
                ->withInput($request->except('transaction_pin'));
        }

        return redirect()
            ->route('cashout.receipt', $reference)
            ->with('success', 'Cash out completed successfully.');
    }

    // Show the cash-out receipt
    public function receipt(Request $request, string $reference)
    {
        $transactions = Transaction::where('transfer_reference', $reference)
            ->whereIn('type', ['cash_out', 'cash_out_fee', 'cash_out_credit'])
            ->with('user')
            ->get();

        // Only people involved in this cash-out can view it.
        abort_unless($transactions->contains('user_id', $request->user()->id), 404);

        $cashOut = $transactions->firstWhere('type', 'cash_out');
        $feeRow = $transactions->firstWhere('type', 'cash_out_fee');
        $credit = $transactions->firstWhere('type', 'cash_out_credit');

        abort_unless($cashOut && $credit, 404);

        $feeCents = $feeRow ? $this->toCents($feeRow->amount) : 0;
        $totalCents = $this->toCents($cashOut->amount) + $feeCents;

        return view('cashout.receipt', [
            'reference' => $reference,
            'cashOut' => $cashOut,
            'customer' => $cashOut->user,
            'agent' => $credit->user,
            'fee' => $this->fromCents($feeCents),
            'total' => $this->fromCents($totalCents),
        ]);
    }

    private function toCents($value): int
    {
        return (int) str_replace('.', '', number_format((float) $value, 2, '.', ''));
    }

    private function fromCents(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}