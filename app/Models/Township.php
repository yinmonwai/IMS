<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Township extends Model
{
    use HasFactory;

    protected $fillable = ['TownshipName', 'TownshipNameEN', 'district_id', 'zone_id'];

    public function subtownships()
    {
        return $this->hasMany(Subtownship::class);
    }
}
