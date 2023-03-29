<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecificProduct extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'type', 'profile_id', 'status_id', 'product_type', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'Qty', 'TotalPrice', 'Brand', 'country_id', 'ExportType', 'IsProposal', 'IsAmendProposal', 'IsActive', 'IsApplying', 'Action', 'Remark', 'expected_income'];

    public function hscode()
    {
        return $this->belongsTo(HsCode::class, 'proposalHsCode_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function export()
    {
        return $this->belongsTo(ExportType::class, 'ExportType', 'id');
    }
}
