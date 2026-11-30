<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'reason',
        'description',
        'status',
        'admin_response',
    ];

    // The dispute belongs to the customer who submitted it.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // The dispute belongs to a specific transaction.
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
