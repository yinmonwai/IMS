<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalEmployee extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'profile_id', 'position_id', 'currency_id', 'quantity', 'amount', 'PermittedList', 'labourType_id'];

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

    function labour_type()
    {
        return $this->belongsTo(LabourType::class, 'labourType_id');
    }

    function scopeForeign(Builder $query)
    {
        return $query->where('labourType_id', 1);
    }

    function scopeLocal(Builder $query)
    {
        return $query->where('labourType_id', 2);
    }
}
