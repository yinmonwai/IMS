<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyReportShareholder extends Model
{
    use HasFactory;

    protected $fillable = ['profile_id',
        'quarterly_report_id',
        'country_id',
        'name',
        'ratio'];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
