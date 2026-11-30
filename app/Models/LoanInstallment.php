<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanInstallment extends Model
{
    protected $fillable = [
        'loan_id',
        'installment_no',
        'due_date',
        'payment_date',
        'days_elapsed',
        'principal_amount',
        'interest_p',
        'pph23_amount',
        'installment_p',
        'interest_np',
        'total_installment',
        'net_interest',
        'outstanding_balance',
        'from_account',
        'to_account',
        'check_date',
        'check_bank',
        'check_number',
        'account_np',
        'bupot_number',
        'bupot_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'principal_amount' => 'float',
        'interest_p' => 'float',
        'pph23_amount' => 'float',
        'installment_p' => 'float',
        'interest_np' => 'float',
        'total_installment' => 'float',
        'net_interest' => 'float',
        'outstanding_balance' => 'float',
        'due_date' => 'date:Y-m-d',
        'payment_date' => 'date:Y-m-d',
        'check_date' => 'date:Y-m-d',
        'bupot_date' => 'date:Y-m-d',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
