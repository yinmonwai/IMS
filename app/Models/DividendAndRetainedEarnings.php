<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DividendAndRetainedEarnings extends Model
{
    use HasFactory;

    protected $fillable = [
        'quarterly_period_report_id',
        'profile_id',
        'currency_id',
        'profitAfterTax',
        'dividend',
        'retainedEarnings',
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }
}
