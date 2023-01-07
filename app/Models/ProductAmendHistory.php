<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAmendHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'IsApplying', 'proposal_id', 'amend_product_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'Qty', 'TotalPrice', 'Brand', 'country_id', 'ExportType'];

    public function hscode()
    {
        return $this->belongsTo(FirstHsCodeGp::class, 'proposalHsCode_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function export()
    {
        return $this->belongsTo(FormOfInvestment::class, 'ExportType', 'id');
    }
}
