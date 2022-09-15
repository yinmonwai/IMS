<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleRatioAmendmentHistory extends Model
{
    use HasFactory;
    protected $fillable = [ 
        'local_sale_ratio',
        'foreign_sale_ratio',
        'applicationHead_id',
        'profile_id',
        ];
}
