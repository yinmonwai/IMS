<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanInformation extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'LoanType',
        'LoanOrganization',
        'interest',
        'LoanAttah',
        'LoanAttahFilSize',
        'LoanAmount',
        'currency',
        'LoanInfo'
    ];

    public function loan_type()
    {
        return $this->belongsTo(LoanType::class, 'LoanType', 'id');
    }
 
}
