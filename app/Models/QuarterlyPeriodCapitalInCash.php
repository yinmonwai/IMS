<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyPeriodCapitalInCash extends Model
{
    use HasFactory;

    protected $fillable = [
        'quarterly_report_id',
        'profile_id',
        'quarterly_share_id',
        'currency_id',
        'capitalLastQuarter',
        'retainLastQuarter',
        'reserveLastQuarter',
        'totalEquityLastQuarter',
        'capital',
        'retain',
        'reserve',
        'equity',
        'totalCapital',
        'totalRetain',
        'totalReserve',
        'totalEquity',
        'nonCapitalLastQuarter',
        'nonCapital',
        'totalNonCapital',
    ];

    public function share_holder()
    {
        return $this->belongsTo(QuarterlyReportShareholder::class, 'quarterly_share_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }
}
