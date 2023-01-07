<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointedEducation extends Model
{
    use HasFactory;

    protected $fillable = ['labourOpening_id', 'EducationBackground', 'InstitutionName', 'StartDate', 'EndDate'];
}
