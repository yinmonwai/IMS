<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplyItemData extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'status_id', 'InvoiceNo', 'InvoiceDate', 'DepartmentName', 'PermitNo', 'PermitDate', 'RecommendLetterNo', 'RecommendLetterDate', 'InvestmentIncome', 'ExportIncome', 'Reason'];
}
