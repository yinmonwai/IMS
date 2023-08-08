<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationDraft extends Model
{
    use HasFactory;

    protected $table = 'education_drafts';

    protected $fillable = ['labourDetailDraft_id', 'education_background_id', 'degreeName', 'major', 'certificateNo', 'InstitutionName', 'StartDate', 'EndDate', 'certificateNumber'];
}
