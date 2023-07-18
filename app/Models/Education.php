<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    protected $fillable = ['labourDetail_id', 'education_background_id', 'degreeName', 'major', 'certificateNo', 'InstitutionName', 'StartDate', 'EndDate'];
}
