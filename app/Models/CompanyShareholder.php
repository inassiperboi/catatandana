<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyShareholder extends Model
{
    protected $fillable = [
        'company_name',
        'shareholder_name',
        'position',
        'ownership_percentage',
        'authorized_capital',
        'paid_up_capital',
        'shares_count',
        'receivable_amount',
        'pending_deed_capital',
        'total_investment',
        'notes',
    ];

    protected $casts = [
        'ownership_percentage' => 'float',
        'authorized_capital' => 'float',
        'paid_up_capital' => 'float',
        'shares_count' => 'float',
        'receivable_amount' => 'float',
        'pending_deed_capital' => 'float',
        'total_investment' => 'float',
    ];
}
