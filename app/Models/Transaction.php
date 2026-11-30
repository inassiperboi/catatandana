<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'entity_type',
        'profile_id',
        'company_id',
        'bank_account_id',
        'date_type',
        'trans_date',
        'trans_date_end',
        'date_display',
        'description',
        'currency',
        'nominal',
        'exchange_rate',
        'total_idr',
        'mutation_type',
        'from_party_name',
        'to_party_name',
        'category_name',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'nominal' => 'float',
        'exchange_rate' => 'float',
        'total_idr' => 'float',
        'trans_date' => 'date:Y-m-d',
        'trans_date_end' => 'date:Y-m-d',
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function profile()
    {
        return $this->belongsTo(PersonalProfile::class, 'profile_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
