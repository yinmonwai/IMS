<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabourIncreaseAttachment extends Model
{
    use HasFactory;

    protected $fillable = ['reason', 'companyLetterPath', 'companyLetterFileSize', 'BODPermitPath', 'BODPermitFileSize', 'applicationHead_id', 'IncreasePermitPath', 'IncreasePermitFileSize', 'IssuedCapitalPath', 'IssuedCapitalFileSize','final','LastQuarterlyReportAttach','LastQuarterlyReportFileSize'];
}
