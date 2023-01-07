<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherInvestmentPlanChange extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'other_proposal_capital_id',
        'otherMMK',
        'otherUSD',
        'otherTotal',
        'description'];

    public function other_capital()
    {
        return $this->belongsTo(OtherProposalCapital::class, 'other_proposal_capital_id', 'id');
    }
}
