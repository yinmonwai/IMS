<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentFormAmendmentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'InvestmentType',
        'applicationHead_id',
        'profile_id',
    ];
}
