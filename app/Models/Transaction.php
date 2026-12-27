<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'wallet_id',
        'reference_number',
        'customer_reference',
        'transfer_reference',
        'type',
        'amount',
        'status',
        'description',
    ];
    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}