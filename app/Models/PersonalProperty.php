<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalProperty extends Model
{
    protected $fillable = [
        'profile_id',
        'owner_name',
        'property_name',
        'nop',
        'njopkp',
        'land_area',
        'building_area',
        'acquisition_year',
        'acquisition_cost',
        'notes',
    ];

    protected $casts = [
        'njopkp' => 'float',
        'land_area' => 'float',
        'building_area' => 'float',
        'acquisition_cost' => 'float',
    ];

    public function profile()
    {
        return $this->belongsTo(PersonalProfile::class, 'profile_id');
    }
}
