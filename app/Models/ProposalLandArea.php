<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalLandArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'leaseStartDate',
        'landAreaAcres',
        'landType',
        'leasePriceOneYear',
        'leasePriceOneMonth',
        'paymentType',
        'currency_id',
        'user_id',
        'information',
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
