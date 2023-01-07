<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundRepatriationInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'profile_id',
        'type',
        'name',
        'nationality_id',
        'country_id',
        'passport',
        'CompanyRegistrationNo',
        'GovernmentAddress',
        'ratio',
        'repatriateAmount',
        'currency_id',
        'receiver_bank',
        'transfer_bank',
        'bank_account_no',
        'beneficiary_country_id',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function beneficiary_country()
    {
        return $this->belongsTo(Country::class, 'beneficiary_country_id', 'id');
    }

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'nationality_id', 'id');
    }
}
