<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SharedExpense extends Model
{
    protected $fillable = [
        'creator_id',
        'title',
        'total_amount',
        'split_type',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function shares()
    {
        return $this->hasMany(ExpenseShare::class);
    }
}