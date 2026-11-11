<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillPayment extends Model
{
    protected $fillable = [
        'user_id',
        'biller_id',
        'reference_number',
        'amount',
        'status',
    ];

    public function biller()
    {
        return $this->belongsTo(Biller::class);
    }
}