<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailReinvestmentAmount extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'BudgetYear', 'ReinvestBudgetYear', 'FromDate', 'ToDate', 'Profit', 'ApprovedYear', 'ApprovedYearFrom', 'ApprovedYearTo', 'TaxIncentiveYear', 'TaxYearFrom', 'TaxYearTo', 'TaxIncentiveProfit', 'ReinvestCurrency', 'TaxCurrency', 'reinvest_tax_exempt'];

    function reinvestCur() {
        return $this->belongsTo(Currency::class, 'ReinvestCurrency');
    }

    function taxCur() {
        return $this->belongsTo(Currency::class, 'TaxCurrency');
    }
}
