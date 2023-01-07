<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectricityProduction extends Model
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
        'AmtofElecCounting',
        'LastYearAmtofElecQty',
        'LastYearAmtofElecAmt',
        'CurrentAmtofElecQty',
        'CurrentAmtofElecAmt',
        'EstimatedAmtofElecQty',
        'EstimatedAmtofElecAmt',
        'LossInProductCounting',
        'LastYearLossInProductQty',
        'LastYearLossInProductAmt',
        'CurrentLossInProductQty',
        'CurrentLossInProductAmt',
        'EstimatedLossInProductQty',
        'EstimatedLossInProductAmt',
        'EmissionOfElecCounting',
        'LastYearEmissionOfElecQty',
        'LastYearEmissionOfElecAmt',
        'CurrentEmissionOfElecQty',
        'CurrentEmissionOfElecAmt',
        'EstimatedEmissionOfElecQty',
        'EstimatedEmissionOfElecAmt',
        'AmtOfElecGovCounting',
        'LastYearAmtOfElecGovQty',
        'LastYearAmtOfElecGovAmt',
        'CurrentAmtOfElecGovQty',
        'CurrentAmtOfElecGovAmt',
        'EstimatedAmtOfElecGovQty',
        'EstimatedAmtOfElecGovAmt',
        'AmtOfElecPublicCounting',
        'LastYearAmtOfElecPublicQty',
        'LastYearAmtOfElecPublicAmt',
        'CurrentAmtOfElecPublicQty',
        'CurrentAmtOfElecPublicAmt',
        'EstimatedAmtOfElecPublicQty',
        'EstimatedAmtOfElecPublicAmt',
        'AmtOfElecStaffCounting',
        'LastYearAmtOfElecStaffQty',
        'LastYearAmtOfElecStaffAmt',
        'CurrentAmtOfElecStaffQty',
        'CurrentAmtOfElecStaffAmt',
        'EstimatedAmtOfElecStaffQty',
        'EstimatedAmtOfElecStaffAmt',
        'AmtOfElecCommercialCounting',
        'LastYearAmtOfElecCommercialQty',
        'LastYearAmtOfElecCommercialAmt',
        'CurrentAmtOfElecCommercialQty',
        'CurrentAmtOfElecCommercialAmt',
        'EstimatedAmtOfElecCommercialQty',
        'EstimatedAmtOfElecCommercialAmt',
    ];
}
