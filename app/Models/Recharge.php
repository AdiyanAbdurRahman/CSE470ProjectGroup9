<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recharge extends Model
{
    //
    protected $fillable = [
    'user_id',
    'operator_id',
    'phone_number',
    'amount',
    'status',
];

public function operator()
{
    return $this->belongsTo(Operator::class);
}
}
