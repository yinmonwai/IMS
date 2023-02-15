<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorAmendmentHistory extends Model
{
    use HasFactory;

    // protected $fillable = [
    //     'InvestorName',
    //     'InvestorNationality_id',
    //     'applicationHead_id',
    //     'LocalAddress',
    //     'profile_id',
    //     'ForeignAddress',
    //     'InvestorPassport',
    //     'NRC',
    //     'phoneNo',

    //     'main_investor_type',

    // // Common Fileds
    //     'emailAddress',

    // // Investor Individual
    //     'investorType',
    //     'investor_individual_local_fax',
    //     'InvestorNationality_id',
    //     'investor_individual_foreign_fax',

    // // Investor Company
    //     'investor_company_name',
    //     'investor_company_registration_no',
    //     'investor_company_registration_date',
    //     'investor_company_country_id',
    //     'investor_company_phone',
    //     'investor_company_fax',
    //     'investor_company_email',
    //     'investor_company_address',

    // // Investor Government
    //     'investor_gov_department_name',
    //     'investor_gov_ministry_name',
    //     'investor_gov_phone',
    //     'investor_gov_fax',
    //     'investor_gov_email',
    //     'investor_gov_address',

    // ];

    protected $guarded = [];

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'InvestorNationality_id', 'id');
    }
}
