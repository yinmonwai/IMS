<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorAmendmentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'InvestorName',
        'InvestorNationality_id',
        'applicationHead_id',
        'LocalAddress',
        'profile_id',
        'ForeignAddress',
        'InvestorPassport',
        'NRC',
        'phoneNo'];

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'InvestorNationality_id', 'id');
    }
}
