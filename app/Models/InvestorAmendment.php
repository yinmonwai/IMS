<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorAmendment extends Model
{
    use HasFactory;

    // protected $fillable = [
    //     'InvestorName',
    //     'InvestorNationality_id',
    //     'applicationHead_id',
    //     'LocalAddress',
    //     'checkInvestorName',
    //     'checkNationality',
    //     'checkAddress',
    //     'ForeignAddress',
    //     'InvestorPassport',
    //     'NRC',
    //     'phoneNo',
    // ];
    protected $guarded = [];

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'InvestorNationality_id', 'id');
    }
}
