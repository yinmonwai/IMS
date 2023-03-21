<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentCapitalChangeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'currency_id',
        'profile_id',
        'InvestmentType',
        'ApproveInvestAmountUSD',
        'ApproveInvestAmountMMK',
        'TotalApproveAmount',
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
        'ExchangeRate',
        'totalMMK',
        'totalUSD',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'InvestmentType', 'id');
    }
}
