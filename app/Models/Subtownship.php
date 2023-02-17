<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subtownship extends Model
{
    use HasFactory;

    protected $fillable = ['subtownship_name', 'subtownship_name_mm', 'township_id'];

    public function township()
    {
        return $this->belongsTo(Township::class);
    }
}
