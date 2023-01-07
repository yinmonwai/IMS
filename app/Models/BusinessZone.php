<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessZone extends Model
{
    use HasFactory;

    protected $fillable = ['name',
        'nameMM', 'region_id'];

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id', 'id');
    }
}
