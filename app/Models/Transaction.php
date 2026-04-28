<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_name',
        'order_type',
        'table_number',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_method',
        'status',
        'user_id',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
