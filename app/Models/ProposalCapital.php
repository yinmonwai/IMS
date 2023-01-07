<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalCapital extends Model
{
    use HasFactory;

    protected $guarded = [];
    // protected $fillable=[
    // 'businessSector_id',
    // 'incorporateCountry',
    // 'ForeignCapitalAmount',
    // 'ApproveInvestAmountUSD',
    // 'ApproveInvestAmountMMK',
    // 'TotalApproveAmount',
    // 'cashMMK',
    // 'cashUSD',
    // 'machineMMK',
    // 'machineUSD',
    // 'rawMMK',
    // 'rawUSD',
    // 'constructionMMK',
    // 'constructionUSD',
    // 'vehicleMMK',
    // 'vehicleUSD',
    // 'buildingMMK',
    // 'buildingUSD',
    // 'furnitureMMK',
    // 'furnitureUSD',
    // 'intellectualUSD',
    // 'intellectualMMK',
    // 'user_id',
    // 'profile_id',
    // 'cashTotal',
    // 'machineTotal',
    // 'constructionTotal',
    // 'vehicleTotal',
    // 'rawTotal',
    // 'buildingTotal',
    // 'furnitureTotal',
    // 'intellectualTotal',
    // 'currency_id',
    // 'cashLocal',
    // 'cashForeign',
    // 'loanLocal',
    // 'loanForeign'
    // ];

    public function business_sector()
    {
        return $this->belongsTo(BusinessTypeBySector::class, 'businessSector_id', 'id');
    }
}
