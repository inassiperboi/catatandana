<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'entity_type',
        'profile_id',
        'company_id',
        'bank_name',
        'account_number',
        'account_name',
        'account_category',
        'currency',
        'initial_balance',
        'notes',
    ];

    protected $casts = [
        'initial_balance' => 'float',
    ];

    public function profile()
    {
        return $this->belongsTo(PersonalProfile::class, 'profile_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'bank_account_id');
    }
}
