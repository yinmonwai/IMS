<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $table = 'positions';

    protected $fillable = [
        'PositionName', 'PositionNameMM',
    ];

    public function scopeProfile($q)
    {
        $p = fn ($q) => $q->where('profile_id', profile()->id);
        ProposalEmployee::addGlobalScope($p);
        LabourIncreaseOpening::addGlobalScope($p);
    }

    public function employee()
    {
        return $this->hasMany(ProposalEmployee::class);
    }

    public function employee_local()
    {
        return $this->hasOne(ProposalEmployee::class)->local();
    }

    public function employee_foreign()
    {
        return $this->hasOne(ProposalEmployee::class)->foreign();
    }

    public function employee_inc()
    {
        return $this->hasMany(LabourIncreaseOpening::class);
    }

    public function employee_inc_local()
    {
        return $this->hasOne(LabourIncreaseOpening::class)->approved()->local();
    }

    public function employee_inc_foreign()
    {
        return $this->hasOne(LabourIncreaseOpening::class)->approved()->foreign();
    }
}
