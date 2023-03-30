<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return view('proposal.profile');
    }

    public function store(Request $request) {
        profile()->update([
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
        ]);
        return back();
    }
}
