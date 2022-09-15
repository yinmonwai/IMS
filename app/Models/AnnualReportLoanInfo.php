<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnualReportLoanInfo extends Model
{
    use HasFactory;

    protected $fillable = ['user_id',
                        'profile_id',
                        'report_id',
                        'ProposalLoanPrincipal',
                        'ProposalLoanInterest',
                        'ProposalForeignPrincipal',
                        'ProposalForeignInterest',
                        'FiscalYearLoanPrincipal',
                        'FiscalYearLoanInterest',
                        'FiscalYearForeignPrincipal',
                        'FiscalYearForeignInterest',
                        'DebtLoanPrincipal',
                        'DebtLoanInterest',
                        'DebtForeignPrincipal',
                        'DebtForeignInterest'];
}
