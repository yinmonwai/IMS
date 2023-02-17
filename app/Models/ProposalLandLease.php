<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalLandLease extends Model
{
    use HasFactory;

    protected $fillable = [
        'leaseStartDate',
        'leaseStartDate',
        'leaseEndDate',
        'leasePeriod',
        'information',
        'user_id',
        'profile_id',
        'proposal_land_id',
    ];

    // public function proposal_land()
    // {
    //     return $this->belongsTo(ProposalLand::class, 'proposal_land_id', 'id');
    // }
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
