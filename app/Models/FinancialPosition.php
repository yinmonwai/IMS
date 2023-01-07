<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_id',
        'report_id',
        'LastYearStart',
        'LastYearEnd',
        'CurrentYearStart',
        'CurrentYearEnd',
        'EstimatedYearStart',
        'EstimatedYearEnd',
        'LastYearIncomeKyat',
        'CurrentIncomeKyat',
        'EstimatedIncomeKyat',
        'LastYearIncomeUS',
        'CurrentIncomeUS',
        'EstimatedIncomeUS',
        'LastYearExpendKyat',
        'CurrentExpendKyat',
        'EstimatedExpendKyat',
        'LastYearExpendUS',
        'CurrentExpendUS',
        'EstimatedExpendUS',
        'LastYearProfitPreTaxKyat',
        'CurrentProfitPreTaxKyat',
        'EstimatedProfitPreTaxKyat',
        'LastYearProfitPreTaxUS',
        'CurrentProfitPreTaxUS',
        'EstimatedProfitPreTaxUS',
        'LastYearCommercialTaxKyat',
        'CurrentCommercialTaxKyat',
        'EstimatedCommercialTaxKyat',
        'LastYearCommercialTaxUS',
        'CurrentCommercialTaxUS',
        'EstimatedCommercialTaxUS',
        'LastYearIncomeTaxKyat',
        'CurrentIncomeTaxKyat',
        'EstimatedIncomeTaxKyat',
        'LastYearIncomeTaxUS',
        'CurrentIncomeTaxUS',
        'EstimatedIncomeTaxUS',
        'LastYearProfitPostTaxKyat',
        'CurrentProfitPostTaxKyat',
        'EstimatedProfitPostTaxKyat',
        'LastYearProfitPostTaxUS',
        'CurrentProfitPostTaxUS',
        'EstimatedProfitPostTaxUS',
        'FinancialLastYearTotalKyat',
        'FinancialLastYearTotalUS',
        'FinancialCurrentTotalKyat',
        'FinancialCurrentTotalUS',
        'FinancialEstimatedTotalKyat',
        'FinancialEstimatedTotalUS',
    ];
}
