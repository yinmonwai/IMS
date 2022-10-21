<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConstructionReceipt extends Model
{
    use HasFactory;
    protected $fillable = ['user_id',
                        'profile_id',
                        'report_id',
                        'LastYearStart',
                        'LastYearEnd',
                        'CurrentYearStart',
                        'CurrentYearEnd',
                        'EstimatedYearStart',
                        'EstimatedYearEnd',
                        'LastYearLandUse',
                        'CurrentLandUse',
                        'EstimatedLandUse',
                        'LastYearVehicle',
                        'CurrentVehicle',
                        'EstimatedVehicle',
                        'LastYearVehicleMedium',
                        'CurrentVehicleMedium',
                        'EstimatedVehicleMedium',
                        'LastYearPessengerBus',
                        'CurrentPessengerBus',
                        'EstimatedPessengerBus',
                        'LastYearTruckMedium',
                        'CurrentTruckMedium',
                        'EstimatedTruckMedium',
                        'LastYearTruckLarge',
                        'CurrentTruckLarge',
                        'EstimatedTruckLarge',
                        'LastYearBridgeUse',
                        'CurrentBridgeUse',
                        'EstimatedBridgeUse',
                        'LastYearIncome',
                        'CurrentIncome',
                        'EstimatedIncome',
                        'LastYearOthers',
                        'CurrentOthers',
                        'EstimatedOthers'];
}
