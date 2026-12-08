<?php

namespace App\Console\Commands;

use App\Models\ScheduledTransfer;
use App\Models\Transaction;
use App\Models\TransferLimit;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RunScheduledTransfers extends Command
{
    protected $signature = 'transfers:run-scheduled
                            {--date= : Treat this date (Y-m-d) as today, for testing}';

    protected $description = 'Run scheduled transfers that are due (each runs only once)';

    public function handle(): int
    {
        $runDate = $this->option('date')
            ? Carbon::createFromFormat('Y-m-d', $this->option('date'))->toDateString()
            : Carbon::today()->toDateString();

        $dueIds = ScheduledTransfer::where('status', 'pending')
            ->whereDate('scheduled_for', '<=', $runDate)
            ->orderBy('scheduled_for')
            ->orderBy('id')
            ->pluck('id');

        $this->info("Run date: {$runDate}. Due scheduled transfers: " . $dueIds->count());

        foreach ($dueIds as $id) {
            $result = $this->process($id);
            $this->line("Scheduled transfer #{$id}: {$result}");
        }

        return self::SUCCESS;
    }

    private function process(int $id): string
    {
        return DB::transaction(function () use ($id) {
            // Lock the row and re-check the status so it can never run twice.
            $scheduled = ScheduledTransfer::whereKey($id)->lockForUpdate()->first();

            if (!$scheduled || !$scheduled->isPending()) {
                return 'skipped (no longer pending)';
            }

            $sender = User::find($scheduled->user_id);
            $receiver = User::find($scheduled->receiver_id);

            if (!$sender || !$receiver || $receiver->role !== 'customer') {
                return $this->markFailed($scheduled, 'The recipient is no longer eligible to receive transfers.');
            }

            // F04: frozen accounts cannot send money.
            if ($sender->is_frozen) {
                return $this->markFailed($scheduled, 'Your account was frozen when this transfer was due.');
            }

            $amountCents = $this->toCents($scheduled->amount);
            $amount = number_format($amountCents / 100, 2, '.', '');

            $senderWallet = Wallet::firstOrCreate(['user_id' => $sender->id], ['balance' => 0]);
            $receiverWallet = Wallet::firstOrCreate(['user_id' => $receiver->id], ['balance' => 0]);

            // Lock wallets in ID order to reduce deadlock risk.
            $wallets = Wallet::whereIn('id', [$senderWallet->id, $receiverWallet->id])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('user_id');

            $lockedSenderWallet = $wallets->get($sender->id);
            $lockedReceiverWallet = $wallets->get($receiver->id);

            if (!$lockedSenderWallet || !$lockedReceiverWallet) {
                return $this->markFailed($scheduled, 'A wallet could not be found.');
            }

            // F10: limits are checked on the day the transfer runs.
            $limitError = TransferLimit::check($sender->id, $amountCents);

            if ($limitError !== null) {
                return $this->markFailed($scheduled, $limitError);
            }

            if ($this->toCents($lockedSenderWallet->balance) < $amountCents) {
                return $this->markFailed($scheduled, 'Insufficient wallet balance when the transfer was due.');
            }

            $transferReference = 'TRF-' . Str::upper((string) Str::uuid());

            $lockedSenderWallet->decrement('balance', $amount);
            $lockedReceiverWallet->increment('balance', $amount);

            // Same transaction types as a normal transfer, so history, receipts and limits all see it.
            Transaction::create([
                'user_id' => $sender->id,
                'wallet_id' => $lockedSenderWallet->id,
                'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                'transfer_reference' => $transferReference,
                'type' => 'transfer_debit',
                'amount' => $amount,
                'status' => 'successful',
                'description' => 'Scheduled transfer to ' . $receiver->email,
            ]);

            Transaction::create([
                'user_id' => $receiver->id,
                'wallet_id' => $lockedReceiverWallet->id,
                'reference_number' => 'TXN-' . Str::upper((string) Str::uuid()),
                'transfer_reference' => $transferReference,
                'type' => 'transfer_credit',
                'amount' => $amount,
                'status' => 'successful',
                'description' => 'Scheduled transfer from ' . $sender->email,
            ]);

            $scheduled->update([
                'status' => 'completed',
                'transfer_reference' => $transferReference,
                'failure_reason' => null,
                'processed_at' => now(),
            ]);

            return 'completed (' . $transferReference . ')';
        });
    }

    // Mark as failed; it will not be retried.
    private function markFailed(ScheduledTransfer $scheduled, string $reason): string
    {
        $scheduled->update([
            'status' => 'failed',
            'failure_reason' => $reason,
            'processed_at' => now(),
        ]);

        return 'failed: ' . $reason;
    }

    private function toCents($value): int
    {
        return (int) str_replace('.', '', number_format((float) $value, 2, '.', ''));
    }
}