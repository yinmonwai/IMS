<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailMachineAmend extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'IsActive', 'IsEdit', 'user_id', 'proposal_id', 'status_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'Qty', 'TotalPrice', 'country_id', 'currency_id', 'itemType_id', 'machineType_id', 'IsTaxExempted', 'IsProposal', 'IsAmendProposal', 'AppliedQty', 'AppliedAmount', 'ReturnedQty', 'ReturnedAmt', 'ApplyingQty', 'ApplyingAmount', 'BalanceQty', 'BalanceAmt'];

    public function hscode()
    {
        return $this->belongsTo(FirstHsCodeGp::class, 'proposalHsCode_id', 'id');
    }
}
