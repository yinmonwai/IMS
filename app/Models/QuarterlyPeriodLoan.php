<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyPeriodLoan extends Model
{
    use HasFactory;

    protected $guarded = [];

    // public function share_holder()
    // {
    //     return $this->belongsTo(QuarterlyReportShareholder::class, 'quarterly_share_id', 'id');
    // }

    // public function loan_type()
    // {
    //     return $this->belongsTo(LoanType::class, 'loanType_id', 'id');
    // }
    public function loan(){
        return $this->belongsTo(LoanInformation::class, 'loan_information_id', 'id');
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }
}
