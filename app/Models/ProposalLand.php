<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalLand extends Model
{
    use HasFactory;

    protected $fillable = ['leaseStartDate',
        'leaseEndDate',
        'leasePeriod',
        'OwnerType',
        'Name',
        'NRC',
        'phone',
        'email',
        'CompanyName',
        'CompanyRegistrationNo',
        'GovernmentName',
        'Address',
        'ContactName',
        'ContactPosition',
        'ContactPhone',
        'ContactEmail',
        'region_id',
        'district_id',
        'township_id',
        'subtownship_id',
        'ward',
        'DetailAddress',
        'businessZone_id',
        'landAreaAcres',
        'landType',
        'leasePriceOneYear',
        'leasePriceOneMonth',
        'currency_id',
        'rentTypes',
        'otherRental',
        'user_id',
        'profile_id',
    ];
    protected $appends = [
        'startDate',
        'endDate',
        'LandArea',
    ];
    public function business_zone()
    {
        return $this->belongsTo(BusinessZone::class, 'businessZone_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function land_type()
    {
        return $this->belongsTo(LandType::class, 'landType', 'id');
    }

    public function buildings()
    {
        return $this->hasMany(BuildingInformation::class, 'land_id', 'id');
    }

    public function proposal_land_leases()
    {
        return $this->hasMany(ProposalLandLease::class);
    }

    public function proposal_land_areas()
    {
        return $this->hasMany(ProposalLandArea::class);
    }

    public function owner_type()
    {
        return $this->belongsTo(OwnerType::class, 'OwnerType', 'id');
    }

    public function subtownship()
    {
        return $this->belongsTo(Subtownship::class);
    }
    public function getStartDateAttribute()
    {
        return $this->proposal_land_leases()->select('leaseStartDate')->where('information', 0)->first()?->leaseStartDate;
    }
    public function getEndDateAttribute()
    {
        return $this->proposal_land_leases()->select('leaseEndDate')->orderByDesc('information')->orderByDesc('leaseEndDate')->first()?->leaseEndDate;
    }
    public function getLandAreaAttribute()
    {
        return $this->proposal_land_areas()->orderByDesc('information')->latest()->with('currency')->first();
    }
}
