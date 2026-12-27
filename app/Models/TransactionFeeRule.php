<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionFeeRule extends Model
{
    protected $fillable = [
        'transaction_type',
        'fee_type',
        'fee_value',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fee_value' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
