<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSaleRatioHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'proposal_id', 'country_id', 'ExportType'];

    public function export()
    {
        return $this->belongsTo(FormOfInvestment::class, 'ExportType', 'id');
    }
}
