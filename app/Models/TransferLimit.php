<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferLimit extends Model
{
    // Transaction types that count towards the customer's limits.
    public const COUNTED_TYPES = ['transfer_debit', 'cash_out'];

    protected $fillable = [
        'user_id',
        'per_transaction_limit',
        'daily_limit',
    ];

    protected function casts(): array
    {
        return [
            'per_transaction_limit' => 'decimal:2',
            'daily_limit' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Get the customer's limits, creating them with default values if missing.
    public static function forUser(int $userId): self
    {
        return static::firstOrCreate(
            ['user_id' => $userId],
            [
                'per_transaction_limit' => config('bank.limits.per_transaction.default'),
                'daily_limit' => config('bank.limits.daily.default'),
            ]
        );
    }

    // Total sent today (transfers + cash-outs, fees excluded), in cents.
    public static function usedTodayCents(int $userId): int
    {
        $sum = Transaction::where('user_id', $userId)
            ->whereIn('type', self::COUNTED_TYPES)
            ->where('status', 'successful')
            ->where('created_at', '>=', now()->startOfDay())
            ->sum('amount');

        return (int) round(((float) $sum) * 100);
    }

    // Returns an error message if the amount breaks a limit, or null if allowed.
    // Call this inside the DB transaction after locking the sender's wallet.
    public static function check(int $userId, int $amountCents): ?string
    {
        $limit = static::forUser($userId);

        $perTransactionCents = (int) round(((float) $limit->per_transaction_limit) * 100);
        $dailyCents = (int) round(((float) $limit->daily_limit) * 100);

        if ($amountCents > $perTransactionCents) {
            return 'This amount exceeds your per-transaction limit of '
                . number_format($perTransactionCents / 100, 2) . '.';
        }

        $usedCents = static::usedTodayCents($userId);

        if ($usedCents + $amountCents > $dailyCents) {
            $remainingCents = max(0, $dailyCents - $usedCents);

            return 'This would exceed your daily limit of '
                . number_format($dailyCents / 100, 2)
                . '. Remaining today: ' . number_format($remainingCents / 100, 2) . '.';
        }

        return null;
    }
}