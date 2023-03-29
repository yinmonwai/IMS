<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProposalEmployee extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'profile_id', 'position_id', 'quantity', 'PermittedList', 'labourType_id',
        // 'currency_id',
        // 'amount',
    ];

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'id');
    }

    public function scopeProposalLabour($query, $profile_id)
    {
        return $query->select(DB::raw('SUM(quantity) as qty,SUM(PermittedList) as list'))
            ->groupBy('labourType_id')
            ->where('profile_id', $profile_id);
    }

    public function labour_type()
    {
        return $this->belongsTo(LabourType::class, 'labourType_id');
    }

    public function scopeForeign(Builder $query)
    {
        return $query->where('labourType_id', 1);
    }

    public function scopeLocal(Builder $query)
    {
        return $query->where('labourType_id', 2);
    }
}
