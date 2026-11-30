<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'portfolio_type',
        'bank_name',
        'owner_name',
        'product_name',
        'account_or_cert_no',
        'currency',
        'rate',
        'units',
        'nominal_value',
        'maturity_date',
        'notes',
    ];

    protected $casts = [
        'rate' => 'float',
        'units' => 'float',
        'nominal_value' => 'float',
        'maturity_date' => 'date:Y-m-d',
    ];
}
