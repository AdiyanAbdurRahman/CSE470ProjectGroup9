<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseShare extends Model
{
    protected $fillable = [
        'shared_expense_id',
        'user_id',
        'amount',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function expense()
    {
        return $this->belongsTo(SharedExpense::class, 'shared_expense_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}