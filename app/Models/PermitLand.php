<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitLand extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'profile_id', 'LandName', 'TotalAcres', 'is_whole_myanmar'];
}
