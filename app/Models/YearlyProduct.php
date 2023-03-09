<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YearlyProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_id',
        'product_id',
        'quantity',
        'unit',
        'proposalHsCode_id',
        'price',
        'currency_id',
        'total',
        'year',
    ];

    public function hscode()
    {
        return $this->belongsTo(HsCode::class, 'proposalHsCode_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(SpecificProduct::class, 'id', 'product_id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'id', 'currency_id');
    }
}
