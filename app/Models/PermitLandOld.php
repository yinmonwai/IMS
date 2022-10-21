<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitLandOld extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'LandName', 'TotalAcres'];
}
