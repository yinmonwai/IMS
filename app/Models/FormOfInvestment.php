<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormOfInvestment extends Model
{
    use HasFactory;

    protected $fillable = ['descriptionNameMM', 'descriptionNameENG', 'ExportTypeEN', 'ExportTypeMM'];
}
