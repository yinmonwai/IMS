<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherInvestmentPlanChangeHistory extends Model
{
    use HasFactory;
    protected $fillable=[  
        'applicationHead_id',
        'profile_id',
        'other_proposal_capital_id',
        'otherMMK',
        'otherUSD',
        'otherTotal'];
    
        public function other_capital()
        {
            return $this->belongsTo(OtherProposalCapital::class, 'other_proposal_capital_id', 'id');
        }

}
