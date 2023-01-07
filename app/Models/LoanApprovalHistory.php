<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApprovalHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'profile_id',
        'loanType_id',
        'LoanOrganization',
        'LoanAmount',
        'interest',
    ];

    public function loan_type()
    {
        return $this->belongsTo(LoanType::class, 'loanType_id', 'id');
    }
}
