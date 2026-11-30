<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'code',
        'parent_id',
        'npwp',
        'address',
        'notes',
    ];

    public function parent()
    {
        return $this->belongsTo(Company::class, 'parent_id');
    }

    public function subsidiaries()
    {
        return $this->hasMany(Company::class, 'parent_id');
    }

    public function isHolding(): bool
    {
        return is_null($this->parent_id);
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class, 'company_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'company_id');
    }

    public function documents()
    {
        return $this->hasMany(MonthlyDocument::class, 'company_id');
    }
}
