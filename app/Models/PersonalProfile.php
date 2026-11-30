<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalProfile extends Model
{
    protected $fillable = [
        'name',
        'nik',
        'phone',
        'notes',
    ];

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class, 'profile_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'profile_id');
    }
}
