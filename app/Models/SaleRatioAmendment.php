<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleRatioAmendment extends Model
{
    use HasFactory;

    protected $fillable = ['local_sale_ratio',
        'foreign_sale_ratio',
        'applicationHead_id',
        'BODAttach',
        'BODFileSize',
        'CVAttach',
        'CVFileSize',
        'CapitalBroughtAtt',
        'CapitalBroughtFileSize',
        'PreviousAmendAttach',
        'PreviousAmendFileSize',
        'checkCapital',
        'checkBOD',
        'checkCV', ];
}
