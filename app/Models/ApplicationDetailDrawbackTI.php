<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailDrawbackTI extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'user_id',
        'status_id',
        'Description',
        'proposalHsCode_id',
        'firstHsCode_id',
        'hsCode_id',
        'Unit',
        'UnitPrice',
        'currency_id',
        'ExchangeRate',
        'Qty',
        'TotalPrice',
        'country_id',
        'itemType_id',
        'machineType_id',
    ];

    public function hsCode()
    {
        return $this->belongsTo(SecHsCodeGp::class, 'hsCode_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
}
