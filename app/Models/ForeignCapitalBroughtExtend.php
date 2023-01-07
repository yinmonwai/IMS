<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForeignCapitalBroughtExtend extends Model
{
    use HasFactory;

    protected $fillable = ['CapitalBroughtDateFrom',
        'CapitalBroughtDateTo',
        'capital_brought_year',
        'capital_brought_month',
        'investmentRatio',
        'applicationHead_id',
        'investAmountUSD',
        'ApproveInvestAmountUSD'];
}
