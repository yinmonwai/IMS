<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovedProposalRaw extends Model
{
    use HasFactory;

    protected $fillable = ['countries_id', 'applicationHead_id', 'status_id', 'user_id', 'profile_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'ExchangeRate', 'Qty', 'TotalPrice', 'country_id', 'itemType_id', 'IsTaxExempted', 'IsTaxExemptedCO', 'rawType_id', 'IsProposal', 'IsAmendProposal', 'IsActive', 'IsApplying', 'Action', 'ImportQty', 'ImportPrice', 'ImportAmount', 'total_foreign_wtax_raws'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function raw_type()
    {
        return $this->belongsTo(RawType::class, 'rawType_id', 'id');
    }

    public function hs_code()
    {
        return $this->belongsTo(HsCode::class, 'proposalHsCode_id', 'id');
    }
}
