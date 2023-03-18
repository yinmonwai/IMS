<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailInitialRaw extends Model
{
    use HasFactory;

    // protected $fillable = ['applicationHead_id', 'status_id', 'user_id', 'raw_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'currency_id', 'ExchangeRate', 'Qty', 'TotalPrice', 'country_id', 'itemType_id', 'IsTaxExempted', 'IsTaxExemptedCO', 'rawType_id', 'IsActive', 'ImportQty'];
    protected $guarded = [];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function getCountriesIdAttribute($v) {
        return explode(',', $v);
    }

    public function raw_type()
    {
        return $this->belongsTo(RawType::class, 'rawType_id', 'id');
    }
    public function hs_code()
    {
        return $this->belongsTo(HsCode::class, 'proposalHsCode_id');
    }

    public function sec_hs_code()
    {
        return $this->belongsTo(SecHsCodeGp::class, 'hsCode_id', 'id');
    }
}
