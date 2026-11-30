<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyDocument extends Model
{
    protected $fillable = [
        'company_id',
        'profile_id',
        'entity_type',
        'year',
        'month',
        'title',
        'category',
        'original_filename',
        'stored_filename',
        'file_path',
        'file_size',
        'mime_type',
        'notes',
        'uploaded_by',
    ];

    protected $casts = [
        'year' => 'integer',
        'month' => 'integer',
        'file_size' => 'integer',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function profile()
    {
        return $this->belongsTo(PersonalProfile::class, 'profile_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
