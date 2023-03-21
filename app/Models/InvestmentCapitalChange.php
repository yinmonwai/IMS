<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentCapitalChange extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'InvestmentType',
        'amend_type',
        'permit_label',
        'investAmountUSD',
        'investAmountMMK',
        'TotalApproveAmount',
        'check_machine_increase',
        'check_loan_increase',
        'cashMMK',
        'cashUSD',
        'machineMMK',
        'machineUSD',
        'rawMMK',
        'rawUSD',
        'constructionMMK',
        'constructionUSD',
        'vehicleMMK',
        'vehicleUSD',
        'buildingMMK',
        'buildingUSD',
        'furnitureMMK',
        'furnitureUSD',
        'intellectualUSD',
        'intellectualMMK',
        'cashTotal',
        'machineTotal',
        'constructionTotal',
        'vehicleTotal',
        'rawTotal',
        'buildingTotal',
        'furnitureTotal',
        'intellectualTotal',
        'currency_id',
        'ExchangeRate',
        'totalMMK',
        'totalUSD',
    ];
    public function currency(){
        return $this->belongsTo(Currency::class, 'InvestmentType', 'id');
    }
}
