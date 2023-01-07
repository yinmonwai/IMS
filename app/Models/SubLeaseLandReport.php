<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubLeaseLandReport extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'fatherName', 'nrc', 'passport', 'address', 'citizenship', 'phone', 'email', 'parentCompany', 'invType', 'parentCompanyAddress', 'landOwner', 'landType', 'rentPeriod', 'renterName', 'renterNrc', 'localAddress', 'landAcre', 'noOfBuilding', 'buildingAmount', 'landPeriod', 'landAddress', 'landPrice', 'premiumPrice'];

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'citizenship', 'id');
    }
}
