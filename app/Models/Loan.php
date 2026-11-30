<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'code',
        'borrower_name',
        'lender_name',
        'loan_type',
        'principal_amount',
        'annual_rate',
        'monthly_rate_p',
        'monthly_rate_np',
        'pph23_rate',
        'start_date',
        'due_date',
        'tenor_months',
        'day_count_basis',
        'current_outstanding',
        'target_account',
        'status',
        'notes',
    ];

    protected $casts = [
        'principal_amount' => 'float',
        'annual_rate' => 'float',
        'monthly_rate_p' => 'float',
        'monthly_rate_np' => 'float',
        'pph23_rate' => 'float',
        'current_outstanding' => 'float',
        'start_date' => 'date:Y-m-d',
        'due_date' => 'date:Y-m-d',
    ];

    public function installments()
    {
        return $this->hasMany(LoanInstallment::class)->orderBy('installment_no', 'asc');
    }
}
