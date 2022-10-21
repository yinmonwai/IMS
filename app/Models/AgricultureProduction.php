<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgricultureProduction extends Model
{
    use HasFactory;

    protected $fillable = ['user_id',
                        'profile_id',
                        'report_id',
                        'CurrentYearStart',
                        'CurrentYearEnd',
                        'EstimatedYearStart',
                        'EstimatedYearEnd',
                        'ProductionCounting',
                        'CurrentProductionQty',
                        'CurrentProductionAmt',
                        'EstimatedProductionQty',
                        'EstimatedProductionAmt',
                        'ExportCounting',
                        'CurrentExportQty',
                        'CurrentExportAmt',
                        'EstimatedExportQty',
                        'EstimatedExportAmt',
                        'CMPCounting',
                        'CurrentCMPQty',
                        'CurrentCMPAmt',
                        'EstimatedCMPQty',
                        'EstimatedCMPAmt',
                        'SaleCountingUS',
                        'CurrentSaleQtyUS',
                        'CurrentSaleAmtUS',
                        'EstimatedSaleQtyUS',
                        'EstimatedSaleAmtUS',
                        'SaleCountingKyat',
                        'CurrentSaleQtyKyat',
                        'CurrentSaleAmtKyat',
                        'EstimatedSaleQtyKyat',
                        'EstimatedSaleAmtKyat'];
}
