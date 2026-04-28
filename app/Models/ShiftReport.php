<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftReport extends Model
{
    protected $fillable = [
        'report_date',
        'cashier_name',
        'expected_cash',
        'actual_cash',
        'difference',
        'notes',
    ];
}
