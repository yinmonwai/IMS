<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalMachine extends Model
{
    use HasFactory;

    protected $fillable = ['status_id', 'user_id', 'profile_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'ExchangeRate', 'Qty', 'TotalPrice', 'country_id', 'itemType_id', 'IsTaxExempted', 'IsTaxExemptedCO', 'machineType_id'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function sec_hs_code()
    {
        return $this->belongsTo(SecHsCodeGp::class, 'hsCode_id', 'id');
    }
}
