<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentPlanChangeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'profile_id',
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
        'totalUSD',
        'totalMMK',
    ];
}
