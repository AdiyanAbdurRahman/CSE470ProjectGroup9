<?php

namespace App\Console\Commands;

use App\Models\BillPayment;
use App\Models\RecurringBill;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayRecurringBills extends Command
{
    protected $signature = 'bills:pay-recurring';

    protected $description = 'Pay recurring bills that are due';

    public function handle()
    {
        $today = Carbon::today()->toDateString();

        $dueBills = RecurringBill::where('status', 'active')
            ->where('next_due_date', '<=', $today)
            ->with('biller')
            ->get();

        $this->info('Due bills found: ' . $dueBills->count());

        foreach ($dueBills as $bill) {
            $result = DB::transaction(function () use ($bill) {
                $wallet = Wallet::where('user_id', $bill->user_id)
                    ->lockForUpdate()
                    ->first();

                if (!$wallet) {
                    return 'No wallet found.';
                }

                // TODO: frozen account check (Arnob F04)
                // TODO: transfer limit check (Adiyan F10)

                $amount = number_format((float) $bill->biller->sample_amount, 2, '.', '');
                $amountInCents = (int) str_replace('.', '', $amount);

                $balanceInCents = (int) str_replace('.', '', number_format((float) $wallet->balance, 2, '.', ''));

                if ($balanceInCents < $amountInCents) {
                    return 'Insufficient wallet balance.';
                }

                $wallet->decrement('balance', $amount);

                BillPayment::create([
                    'user_id' => $bill->user_id,
                    'biller_id' => $bill->biller_id,
                    'reference_number' => $bill->reference_number,
                    'amount' => $amount,
                    'status' => 'success',
                ]);

                Transaction::create([
                    'user_id' => $bill->user_id,
                    'wallet_id' => $wallet->id,
                    'reference_number' => 'BILL-' . Str::upper((string) Str::uuid()),
                    'customer_reference' => $bill->reference_number,
                    'type' => 'bill_payment',
                    'amount' => $amount,
                    'status' => 'successful',
                    'description' => $bill->biller->name .
                        ' recurring bill payment - Customer reference: ' .
                        $bill->reference_number,
                ]);

                $nextDate = Carbon::parse($bill->next_due_date)->addMonth();
                $bill->next_due_date = $nextDate->toDateString();
                $bill->save();

                return null;
            });

            if ($result === null) {
                $this->info('Paid bill ' . $bill->id);
            } else {
                $this->warn('Skipped bill ' . $bill->id . ': ' . $result);
            }
        }

        return 0;
    }
}