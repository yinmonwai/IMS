<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncreaseInvPeriodAmendHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'InvestmentStartDate', 'InvestmentEndDate', 'InvestmentPeriod', 'InvestmentPeriodEN', 'InvYear', 'InvMonth', 'InvDay',
    ];
}
