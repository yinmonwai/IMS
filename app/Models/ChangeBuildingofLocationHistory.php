<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChangeBuildingofLocationHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'user_id',
        'land_id',
        'qty',
        'unit',
        'area',
        'floor',
    ];
}
