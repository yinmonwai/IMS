<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActualService extends Model
{
    use HasFactory;

    protected $fillable = [
        'desc',
        'remark',
        'unit',
        'qty',
        'total',
        'expected_income',
        'export_type',
        'hs_code_id',
        'currency_id',
        'user_id',
        'profile_id',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
    public function hs_code()
    {
        return $this->belongsTo(HsCode::class);
    }
}
