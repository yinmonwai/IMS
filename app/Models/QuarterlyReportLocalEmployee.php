<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyReportLocalEmployee extends Model
{
    use HasFactory;

    protected $fillable = ['profile_id',
        'quarterly_report_id',
        'position_id',
        'appointedQty'];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }
}
