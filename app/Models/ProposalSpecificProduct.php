<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalSpecificProduct extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'profile_id', 'status_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'Qty', 'TotalPrice', 'Brand', 'country_id', 'ExportType'];

    public function hs_code()
    {
        return $this->belongsTo(HsCode::class, 'proposalHsCode_id', 'id');
    }
}
