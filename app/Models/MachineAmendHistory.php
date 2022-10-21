<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachineAmendHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id',
                        'user_id',
                        'proposal_id',
                        'machine_amend_id',
                        'status_id',
                        'Description',
                        'proposalHsCode_id',
                        'firstHsCode_id',
                        'hsCode_id',
                        'Unit',
                        'UnitPrice',
                        'Qty',
                        'TotalPrice',
                        'country_id',
                        'itemType_id',
                        'machineType_id',
                        'IsTaxExempted',
                        'AppliedQty',
                        'AppliedAmount',
                        'ReturnedQty',
                        'ReturnedAmt',
                        'ApplyingQty',
                        'ApplyingAmount',
                        'BalanceQty',
                        'BalanceAmt'];
    public function hscode()
    {
        return $this->belongsTo(FirstHsCodeGp::class, "proposalHsCode_id", "id");
    }
}
