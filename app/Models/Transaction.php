<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'person_name',
        'item_description',
        'category',
        'amount',
        'paid_amount',
        'status',
        'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_amount' => 'integer',
            'transaction_date' => 'date',
        ];
    }

    public function remainingAmount(): int
    {
        return max(0, $this->amount - $this->paid_amount);
    }
}
