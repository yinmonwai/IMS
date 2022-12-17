<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActualProduct extends Model
{
    use HasFactory;
    protected $fillable = [
        'desc',
        'unit',
        'brand',
        'qty',
        'total',
        'export_type',
        'hs_code_id',
        'currency_id',
        'user_id',
        'profile_id',
    ];

    function hs_code() {
        return $this->belongsTo(HsCode::class);
    }
    function currency() {
        return $this->belongsTo(Currency::class);
    }
}
