<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConstructionPeriodInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_id',
        'ApplyTimes',
        'ConstructionYear',
        'ConstructionMonth',
        'ConstructionDay',
        'construction_date_from',
        'construction_date_to',
        'phase',
    ];
}
