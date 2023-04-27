<?php

namespace App\Models;

use App\Traits\HasAmends;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovedProposalRaw extends Model
{
    use HasFactory, HasAmends;

    // protected $fillable = ['countries_id', 'applicationHead_id', 'status_id', 'user_id', 'profile_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'ExchangeRate', 'Qty', 'TotalPrice', 'country_id', 'itemType_id', 'IsTaxExempted', 'IsTaxExemptedCO', 'rawType_id', 'IsProposal', 'IsAmendProposal', 'IsActive', 'IsApplying', 'Action', 'ImportQty', 'ImportPrice', 'ImportAmount', 'total_foreign_wtax_raws'];
    protected $guarded = [];
    protected $appends = ['UnitPriceExchanged'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function raw_type()
    {
        return $this->belongsTo(RawType::class, 'rawType_id', 'id');
    }

    public function item_type()
    {
        return $this->belongsTo(ItemType::class, 'itemType_id');
    }

    public function hs_code()
    {
        return $this->belongsTo(HsCode::class, 'proposalHsCode_id');
    }

    public function first_hs_code()
    {
        return $this->belongsTo(FirstHsCodeGp::class, 'firstHsCode_id');
    }

    public function sec_hs_code()
    {
        return $this->belongsTo(SecHsCodeGp::class, 'hsCode_id');
    }

    public function getCountriesIdAttribute($v) {
        return explode(',', $v);
    }

    public function getCountriesAttribute($v)
    {
        return Country::whereIn('id', $this->countries_id)->get();
    }

    public function getUnitPriceExchangedAttribute() {
        $v = $this->UnitPrice;
        return $this->currency_id == 2 ? ($v / $this->ExchangeRate) : $v;
    }
}
