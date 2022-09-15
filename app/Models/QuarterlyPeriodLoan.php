<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyPeriodLoan extends Model
{
    use HasFactory;
    protected $fillable=[ 
        'quarterly_report_id',
        'profile_id',
        'quarterly_share_id',
        'loanType_id',
        'currency_id',
        'debtInsLast',
        'newDebtLast',
        'debtExtLast',
        'totalDebtLast',
        'debtIns',
        'newDebt',
        'debtExt',
        'debt',
        'totalDebtIns',
        'totalNewDebt',
        'totalDebtExt',
        'totalDebt',
        ];

        public function share_holder()
        {
            return $this->belongsTo(QuarterlyReportShareholder::class, 'quarterly_share_id','id');
        }
        public function loan_type()
        {
            return $this->belongsTo(LoanType::class, 'loanType_id','id');
        }
        public function currency()
        {
            return $this->belongsTo(Currency::class, 'currency_id','id');
        }
}
