<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabourIncreaseOpening extends Model
{
    use HasFactory;

    protected $fillable = ['position_id', 'profile_id', 'user_id', 'quantity', 'labourType_id', 'finish'];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function labour_type()
    {
        return $this->belongsTo(LabourType::class, 'labourType_id');
    }

    // labour qty with labour type id
    public function scopeLabouropening($query, $profile_id, $labourType_id)
    {
        return $query->where('profile_id', $profile_id)
            ->where('labourType_id', $labourType_id)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->sum('quantity');
    }

    public function scopeForeign(Builder $query)
    {
        return $query->where('labourType_id', 1);
    }

    public function scopeLocal(Builder $query)
    {
        return $query->where('labourType_id', 2);
    }

    public function scopeApproved(Builder $query) {
        return $query->where('finish', 'yes');
    }
}
