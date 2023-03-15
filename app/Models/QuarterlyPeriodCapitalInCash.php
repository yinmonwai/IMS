<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyPeriodCapitalInCash extends Model
{
    use HasFactory;

    protected $guarded = [];

    // public function share_holder()
    // {
    //     return $this->belongsTo(QuarterlyReportShareholder::class, 'quarterly_share_id', 'id');
    // }
    public function shareholder(){
        return $this->belongsTo(Shareholder::class, 'shareholder_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }
}
