<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelTourismReceipt extends Model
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
                        'LastYearRoomRentFee',
                        'CurrentRoomRentFee',
                        'EstimatedRoomRentFee',
                        'LastYearFoodIncome',
                        'CurrentFoodIncome',
                        'EstimatedFoodIncome',
                        'LastYearCarRentFee',
                        'CurrentCarRentFee',
                        'EstimatedCarRentFee',
                        'LastYearOperationFee',
                        'CurrentOperationFee',
                        'EstimatedOperationFee',
                        'LastYearOthers',
                        'CurrentOthers',
                        'EstimatedOthers'];
}
