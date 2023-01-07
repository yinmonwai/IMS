<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovedProposalItemHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'profile_id', 'status_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'ExchangeRate', 'Qty', 'TotalPrice', 'country_id', 'itemType_id', 'IsTaxExempted', 'IsTaxExemptedCO', 'machineType_id', 'rawType_id', 'ImportQty', 'ImportQtyPercent'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function raw_type()
    {
        return $this->belongsTo(RawType::class, 'rawType_id', 'id');
    }

    public function sec_hs_code()
    {
        return $this->belongsTo(SecHsCodeGp::class, 'hsCode_id', 'id');
    }
}
