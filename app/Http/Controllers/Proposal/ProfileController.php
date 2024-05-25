<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    use Submit;

    public function __construct()
    {
        $this->desc_tag_names = [
            'commencement_date_attach',
            'clarification_no_commencement_attach',
            'company_registration_attach',
            'company_extract_attach',
        ];
    }

    public function index()
    {
        return view('proposal.profile');
    }

    public function save(Request $request)
    {
        $profile = profile();

        $profile->update([
            'CompanyName' => $request->CompanyName,
            'CompanyRegistrationNo' => $request->comRegisterNo,
            'CompanyRegistrationDate' => $request->comRegisterDate,
            'CommercialDate' => $request->commenced ? $request->comCommercialdate : null,
            'CommercialDatePre' => ! $request->commenced ? $request->CommercialDatePre : null,
            'commercialChecked' => $request->commenced,
            'companyType_id' => $request->comType,
            'companyStatus_id' => $request->comStatus,
            'ForeginCompany' => $request->comForeign,
            'SmallCompany' => $request->comSmall,
            'OfficeAddress' => $request->comOffAddress,
            'PermitNo' => $request->comPermitno,
            'PermitDate' => $request->comPermitdate,
            'formOfInvestment' => $request->comInvestmentType,
            'InvestmentType' => $request->comFormOfInvest,
            'romc' => $request->romc,
            'rofi' => $request->rofi,
            'income_tax_free_period_id' => $request->income_tax_free_period_id,
            'tax_exempt_check' => $request->tax_exempt_check,
        ]);

        if (! $profile->commercialChecked) {
            $profile->profile_attaches()->tag('commencement_date_attach')->delete();
        } else {
            $profile->profile_attaches()->tag('clarification_no_commencement_attach')->delete();
        }
    }
}
