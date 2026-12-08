<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduledTransfer extends Model
{
    protected $fillable = [
        'user_id',
        'receiver_id',
        'amount',
        'scheduled_for',
        'note',
        'status',
        'transfer_reference',
        'failure_reason',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'scheduled_for' => 'date',
            'processed_at' => 'datetime',
        ];
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}