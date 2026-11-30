<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalCvCapital extends Model
{
    protected $fillable = [
        'year',
        'cv_name',
        'owner_name',
        'ownership_percentage',
        'opening_capital',
        'capital_addition',
        'income_share',
        'capital_return',
        'prive',
        'closing_capital',
    ];

    protected $casts = [
        'year' => 'integer',
        'ownership_percentage' => 'float',
        'opening_capital' => 'float',
        'capital_addition' => 'float',
        'income_share' => 'float',
        'capital_return' => 'float',
        'prive' => 'float',
        'closing_capital' => 'float',
    ];
}
