<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailAnnualRawBalance extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'status_id', 'BudgetYear', 'ApprovedQty', 'ApprovedAmt', 'ApprovedImportQty', 'ApprovedImportAmt', 'ImportLicenceQty', 'ImportLicenceAmt', 'ActualImportQty', 'ActualImportAmt', 'ActualManufactureQty', 'ActualManufactureAmt'];
}
