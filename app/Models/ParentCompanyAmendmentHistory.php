<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentCompanyAmendmentHistory extends Model
{
    use HasFactory;

    // protected $fillable = [
    //     'ParentCompanyName',
    //     'parentEstablishCountry',
    //     'ParentRegistrationNo',
    //     'parentAddress',
    //     'applicationHead_id',
    //     'profile_id',
    // ];

    protected $guarded = [];

    public function country()
    {
        return $this->belongsTo(Country::class, 'parentEstablishCountry', 'id');
    }
}
