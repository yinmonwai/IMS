<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailLabourIncreaseDraft extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'position_id', 'quantity', 'labourType_id'];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function labour_type()
    {
        return $this->belongsTo(LabourType::class, 'labourType_id');
    }
}
