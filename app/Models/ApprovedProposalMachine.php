<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovedProposalMachine extends Model
{
    use HasFactory;

    protected $fillable = ['countries_id', 'applicationHead_id', 'status_id', 'user_id', 'profile_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'ExchangeRate', 'Qty', 'TotalPrice', 'country_id', 'itemType_id', 'IsTaxExempted', 'IsTaxExemptedCO', 'machineType_id', 'IsProposal', 'IsAmendProposal', 'IsActive', 'Action', 'ImportQty', 'ImportPrice', 'ImportAmount', 'total_foreign_wtax_machines'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function item_type()
    {
        return $this->belongsTo(ItemType::class, 'itemType_id', 'id');
    }

    public function sec_hs_code()
    {
        return $this->belongsTo(SecHsCodeGp::class, 'hsCode_id', 'id');
    }

    public function machine_type()
    {
        return $this->belongsTo(MachineType::class, 'machineType_id', 'id');
    }
}
