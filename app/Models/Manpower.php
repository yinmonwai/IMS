<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manpower extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_id',
        'report_id',
        'ExecutiveSalary',
        'ExecutiveProposalLocal',
        'ExecutiveProposalExpatriate',
        'ExecutiveAppointedLocal',
        'ExecutiveAppointedExpatriate',
        'ManagerSalary',
        'ManagerProposalLocal',
        'ManagerProposalExpatriate',
        'ManagerAppointedLocal',
        'ManagerAppointedExpatriate',
        'ProfessionSalary',
        'ProfessionProposalLocal',
        'ProfessionProposalExpatriate',
        'ProfessionAppointedLocal',
        'ProfessionAppointedExpatriate',
        'TechnicalSalary',
        'TechnicalProposalLocal',
        'TechnicalProposalExpatriate',
        'TechnicalAppointedLocal',
        'TechnicalAppointedExpatriate',
        'AdvisorSalary',
        'AdvisorProposalLocal',
        'AdvisorProposalExpatriate',
        'AdvisorAppointedLocal',
        'AdvisorAppointedExpatriate',
        'SkilledSalary',
        'SkilledProposalLocal',
        'SkilledProposalExpatriate',
        'SkilledAppointedLocal',
        'SkilledAppointedExpatriate',
        'UnskilledSalary',
        'UnskilledProposalLocal',
        'UnskilledProposalExpatriate',
        'UnskilledAppointedLocal',
        'UnskilledAppointedExpatriate',
        'SalaryRateTotal',
        'ProposalLocalTotal',
        'ProposalExpatriateTotal',
        'AppointedLocalTotal',
        'AppointedExpatriateTotal',
    ];
}
