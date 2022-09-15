<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApproval extends Model
{
    use HasFactory;
    protected $fillable = [
        'loan_info_id',
        'applicationHead_id',
        'loanAmendType',
        'loanType_id',
        'LoanOrganization',
        'LoanAmount',
        'interest',
        'inCashMMK',
        'inKindMMK',
        'inCashUSD',
        'inKindUSD',
        'originalCapital',
        'changeCapital',
        'originalLoan',
        'changeLoan',
        'originalAmount',
        'changeAmount',
        'currency_id',
        'check_loan_remove',
        'check_invest_amt_change',
    ];

    public function loan_type()
    {
        return $this->belongsTo(LoanType::class, 'loanType_id', 'id');
    }
    

}
