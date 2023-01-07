<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessInformation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id',
        'profile_id',
        'land_id',
        'HSCode',
        'Brand',
        'localRatio',
        'foreignRatio',
        'exportCountry_id'];
}
