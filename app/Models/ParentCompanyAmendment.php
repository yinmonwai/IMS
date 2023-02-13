<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentCompanyAmendment extends Model
{
    use HasFactory;

    // protected $fillable = [
    //     'ParentCompanyName',
    //     'parentEstablishCountry',
    //     'ParentRegistrationNo',
    //     'parentAddress',
    //     'applicationHead_id',
    //     'checkParentCompanyName',
    //     'checkParentCompanyRegNo',
    //     'checkParentCountry',
    //     'checkParentAddress',
    // ];
    protected $guarded = [];

    public function country()
    {
        return $this->belongsTo(Country::class, 'parentEstablishCountry', 'id');
    }
}
