<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgricultureOilAndGasProduction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_id',
        'report_id',
        'LastYearStart',
        'LastYearEnd',
        'CurrentYearStart',
        'CurrentYearEnd',
        'EstimatedYearStart',
        'EstimatedYearEnd',
        'ProductionCounting',
        'LastYearProductionQty',
        'LastYearProductionAmt',
        'CurrentProductionQty',
        'CurrentProductionAmt',
        'EstimatedProductionQty',
        'EstimatedProductionAmt',
        'ExportCounting',
        'LastYearExportQty',
        'LastYearExportAmt',
        'CurrentExportQty',
        'CurrentExportAmt',
        'EstimatedExportQty',
        'EstimatedExportAmt',
        'SaleCountingUS',
        'LastYearSaleQtyUS',
        'LastYearSaleAmtUS',
        'CurrentSaleQtyUS',
        'CurrentSaleAmtUS',
        'EstimatedSaleQtyUS',
        'EstimatedSaleAmtUS',
        'SaleCountingKyat',
        'LastYearSaleQtyKyat',
        'LastYearSaleAmtKyat',
        'CurrentSaleQtyKyat',
        'CurrentSaleAmtKyat',
        'EstimatedSaleQtyKyat',
        'EstimatedSaleAmtKyat',
    ];
}
