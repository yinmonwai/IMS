<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandLeaseContractHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'leaseStartDate', 'leaseEndDate', 'leasePeriod', 'OwnerType', 'Name', 'CompanyName', 'CompanyRegistrationNo', 'GovernmentName', 'ContactName', 'ContactPosition', 'ContactPhone', 'ContactEmail', 'landAreaAcres', 'landType', 'leasePriceOneYear', 'leasePriceOneMonth', 'rentTypes', 'DetailAddress', 'currency_id', 'otherRental'];
}
