<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyReportInsurance extends Model
{
    use HasFactory;

    protected $fillable = ['profile_id',
        'quarterly_report_id',
        'insuranceName',
        'insuranceType'];
}
