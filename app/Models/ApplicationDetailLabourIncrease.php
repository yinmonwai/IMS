<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailLabourIncrease extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'profile_id', 'position_id', 'quantity', 'old_quantity', 'labourType_id'];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function labourtype()
    {
        return $this->belongsTo(LabourType::class, 'labourType_id');
    }
}
