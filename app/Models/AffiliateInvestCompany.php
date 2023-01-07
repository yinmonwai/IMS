<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateInvestCompany extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'user_id', 'country_id', 'profile_id'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
}
