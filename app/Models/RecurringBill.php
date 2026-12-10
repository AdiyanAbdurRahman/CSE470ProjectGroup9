<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecurringBill extends Model
{
    protected $fillable = [
        'user_id',
        'biller_id',
        'reference_number',
        'next_due_date',
        'status',
    ];

    public function biller()
    {
        return $this->belongsTo(Biller::class);
    }
}