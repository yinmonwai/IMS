<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YearlyProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'product_id',
        'quantity',
        'unit',
        'price',
        'currency_id',
        'total',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class, 'id', 'profile_id');
    }

    public function product()
    {
        return $this->belongsTo(SpecificProduct::class, 'id', 'product_id');
    }
}
