<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    protected $fillable = [
        'user_id',
        'can_access_pribadi',
        'pribadi_profile_ids',
        'can_access_perusahaan',
        'company_ids',
        'can_access_pt_perbulan',
        'pt_perbulan_company_ids',
        'can_access_loans',
        'can_access_saham',
        'can_manage_master',
        'can_manage_users',
        'can_edit_transactions',
        'can_delete_transactions',
    ];

    protected $casts = [
        'can_access_pribadi' => 'boolean',
        'can_access_perusahaan' => 'boolean',
        'can_access_pt_perbulan' => 'boolean',
        'can_access_loans' => 'boolean',
        'can_access_saham' => 'boolean',
        'can_manage_master' => 'boolean',
        'can_manage_users' => 'boolean',
        'can_edit_transactions' => 'boolean',
        'can_delete_transactions' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
