<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalVehicle extends Model
{
    protected $fillable = [
        'profile_id',
        'user_name',
        'owner_name',
        'nik',
        'plate_number',
        'engine_number',
        'valid_until',
        'valid_until_text',
        'acquisition_year',
        'acquisition_cost',
        'pkb_amount',
        'notes',
    ];

    protected $casts = [
        'acquisition_cost' => 'float',
        'pkb_amount' => 'float',
        'valid_until' => 'date:Y-m-d',
    ];

    public function profile()
    {
        return $this->belongsTo(PersonalProfile::class, 'profile_id');
    }
}
