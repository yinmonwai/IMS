<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalMachineEditHistory extends Model
{
    use HasFactory;

    protected $fillable = ['machine_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'Qty', 'country_id', 'itemType_id', 'IsTaxExempted', 'machineType_id'];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function item_type()
    {
        return $this->belongsTo(ItemType::class, 'itemType_id', 'id');
    }

    public function hs_code()
    {
        return $this->belongsTo(HsCode::class, 'hsCode_id', 'id');
    }
}
