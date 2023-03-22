<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShareTransfer extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id',
        'type',
        'name',
        'nationality_id',
        'country_id',
        'passport',
        'CompanyName',
        'CompanyRegistrationNo',
        'CompanyRegistrationDate',
        'GovernmentName',
        'GovernmentAddress',
        'qty',
        'rate',
        'ratio',
        'total',
        'currency_id',
        'user_id',
        'check',
        'finish',
        'user_id',
        'incash',
        'inkind',
        'loan',
        'ckltotal',
        'currency2_id',
        'totalpercent',
        'ultiInvest',
        'ultiCountry'
    ];
    public function ulticountry()
    {
        return $this->belongsTo(Country::class, 'ultiCountry', 'id');
    }
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'nationality_id', 'id');
    }
}
