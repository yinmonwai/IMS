<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfitTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'transfer_year',
        'transfer_amount',
        'currency_id',
        'transfree_name',
        'country_id',
        'user_id',
        'profile_id',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
