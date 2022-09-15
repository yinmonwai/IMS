<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConstructionPeriodExtendHistory extends Model
{
    use HasFactory;
    protected $fillable=[
        'ApplyTimes',
        'construction_date_from',
        'construction_date_to',
        'ConstructionYear',
        'ConstructionMonth',
        'ConstructionDay',
        'applicationHead_id',
        'profile_id'
        ];

}
