<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailAnnualRawForm6 extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'proposal_id', 'profile_id', 'status_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'Qty', 'TotalPrice', 'country_id', 'itemType_id', 'IsTaxExempted', 'IsTaxExemptedCO', 'rawType_id', 'IsProposal', 'IsAmendProposal', 'IsActive', 'IsApplying', 'Action', 'ImportQty', 'ImportPrice', 'ImportAmount'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function sec_hs_code()
    {
        return $this->belongsTo(SecHsCodeGp::class, 'hsCode_id', 'id');
    }
}
