<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailIncreaseInvPeriod extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'status_id', 'InvestmentStartDate', 'InvestmentEndDate', 'InvestmentPeriod', 'InvYear', 'InvMonth', 'InvDay','ApplyTimes'
    ];
}
