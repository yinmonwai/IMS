<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyPeriodAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'quarterly_report_id',
        'attach_description_id',
        'path',
        'FileSize',
    ];

    public function description()
    {
        return $this->belongsTo(AttachDescription::class, 'attach_description_id', 'id');
    }
}
