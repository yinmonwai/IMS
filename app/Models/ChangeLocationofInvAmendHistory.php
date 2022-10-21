<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChangeLocationofInvAmendHistory extends Model
{
    use HasFactory;
    
    protected $fillable=[
        'applicationHead_id',
        'user_id',
        'land_id',
        'status_id',
        'leaseStartDate',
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
    ];

    public function business_zone()
    {
        return $this->belongsTo(BusinessZone::class, 'businessZone_id', 'id');
    }

    public function land_type()
    {
        return $this->belongsTo(LandType::class, 'landType', 'id');
    }

    public function owner_type()
    {
        return $this->belongsTo(OwnerType::class, 'OwnerType', 'id');
    }
}
