<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyReportProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'quarterly_report_id',
        'country_id',
        'product_description',
        'brand',
        'market_type',
        'qty',
        'unitPrice',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
