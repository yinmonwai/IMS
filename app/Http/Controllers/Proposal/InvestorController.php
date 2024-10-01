<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\ProfileAttachDescription;
use App\Models\ProfileAttatchment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvestorController extends Controller
{
    use Submit;

    function __construct()
    {
        $this->desc_tag_names = [
            'commission_approve_attach',
            'investor_passport_copy'
        ];
    }

    public function index()
    {
        return view('proposal.profile-tab');
    }

    public function save(Request $request)
    {
        // dd($request->all());
        profile()->update([
            'InvestorPassport' => null,
            'NRC' => null,
            'ForeignAddress' => null,
            'ParentCompanyName' => null,
            'parentAddress' => null,
            'parentEstablishCountry' => null,
            'ParentRegistrationNo' => null,
            'ParentGovName' => null,
            'ultimate_company_name' => null,
            'ultimate_address' => null,
            'ultimate_established_country' => null,
            'ultimate_company_registration_no' => null,
            'ultimate_gov_name' => null,

            'current_InvestorPassport' => null,
            'current_NRC' => null,
            'current_ForeignAddress' => null,
            'current_ParentCompanyName' => null,
            'current_parentAddress' => null,
            'current_parentEstablishCountry' => null,
            'current_ParentRegistrationNo' => null,
            'current_ParentGovName' => null,
            'current_ultimate_company_name' => null,
            'current_ultimate_address' => null,
            'current_ultimate_established_country' => null,
            'current_ultimate_company_registration_no' => null,
            'current_ultimate_gov_name' => null,

        ]);
        $investorType = null;
        $phone = null;
        $nrc = null;
        $email = null;
        $passport = null;
        $investor_individual_foreign_nationality = null;
        $foreignAddress = null;
        $investor_individual_foreign_fax = null;
        $investor_individual_local_fax = null;

        // Investor Company
        $investor_company_name = null;
        $investor_company_registration_no = null;
        $investor_company_registration_date = null;
        $investor_company_country_id = null;
        $investor_company_phone = null;
        $investor_company_fax = null;
        $investor_company_email = null;
        $investor_company_address = null;

        // Investor Government
        $investor_gov_department_name = null;
        $investor_gov_ministry_name = null;
        $investor_gov_phone = null;
        $investor_gov_fax = null;
        $investor_gov_email = null;
        $investor_gov_address = null;

        $main_investor_type = $request->main_investor_type;

        $investor_individual_name = $request->comInvestorName;
        $investor_individual_local_address = $request->comLocalAddress;

        if ($main_investor_type == 1) {
            if ($request->investorRadio == 1) {
                $investorType = 'local';
                $nrc = $request->localInvestorNRC;
                $phone = $request->phoneNoLocal;
                $investor_individual_local_fax = $request->investor_individual_local_fax;
                $email = $request->emailLocal;
            } else {
                $investorType = 'foreign';
                $passport = $request->investorPassport;
                $investor_individual_foreign_nationality = $request->investorNationality;
                $phone = $request->phoneNoForeign;
                $investor_individual_foreign_fax = $request->investor_individual_foreign_fax;
                $email = $request->emailForeign;
                $foreignAddress = $request->comIncorporateAddress;
            }
        } elseif ($main_investor_type == 2) {
            $investor_company_name = $request->investor_company_name;
            $investor_company_registration_no = $request->investor_company_registration_no;
            $investor_company_registration_date = $request->investor_company_registration_date;
            $investor_company_country_id = $request->investor_company_country_id;
            $investor_company_phone = $request->investor_company_phone;
            $investor_company_fax = $request->investor_company_fax;
            $investor_company_email = $request->investor_company_email;
            $investor_company_address = $request->investor_company_address;
        } elseif ($main_investor_type == 3) {
            $investor_gov_department_name = $request->investor_gov_department_name;
            $investor_gov_ministry_name = $request->investor_gov_ministry_name;
            $investor_gov_phone = $request->investor_gov_phone;
            $investor_gov_fax = $request->investor_gov_fax;
            $investor_gov_email = $request->investor_gov_email;
            $investor_gov_address = $request->investor_gov_address;
        }

        $parentType = 0;
        $parentComName = null;
        $parent_company_registration_date = null;
        $parent_company_phone = null;
        $parent_company_fax = null;
        $parent_company_email = null;
        $parentAddress = null;
        $parentRegister = null;
        $parentGov = null;
        $parentCountry = null;
        $parent_gov_ministry_name = null;
        $parent_gov_phone = null;
        $parent_gov_fax = null;
        $parent_gov_email = null;

        if ($request->parentRadio == 1) {
            $parentType = $request->parentType;
            $parentAddress = $request->parentAddress;
            if ($parentType == 'Company') {
                $parentComName = $request->parentCompanyName;
                $parentRegister = $request->ParentRegistrationNo;
                $parent_company_registration_date = $request->parent_company_registration_date;
                $parentCountry = $request->parentCountry;
                $parent_company_phone = $request->parent_company_phone;
                $parent_company_fax = $request->parent_company_fax;
                $parent_company_email = $request->parent_company_email;
            } else {
                $parentGov = $request->parentGovName;
                $parent_gov_ministry_name = $request->parent_gov_ministry_name;
                $parent_gov_phone = $request->parent_gov_phone;
                $parent_gov_fax = $request->parent_gov_fax;
                $parent_gov_email = $request->parent_gov_email;
            }
        }
        $ultimateType = 0;
        $ultimateComName = null;
        $ultimate_company_registration_date = null;
        $ultimate_company_phone = null;
        $ultimate_company_fax = null;
        $ultimate_company_email = null;
        $ultimateAddress = null;
        $ultimateRegister = null;
        $ultimateGov = null;
        $ultimateCountry = null;
        $ultimate_gov_ministry_name = null;
        $ultimate_gov_phone = null;
        $ultimate_gov_fax = null;
        $ultimate_gov_email = null;

        if ($request->ultimateRadio == 1) {
            $ultimateType = $request->ultimateType;
            $ultimateAddress = $request->ultimateAddress;
            if ($ultimateType == 'Company') {
                $ultimateComName = $request->ultimateCompanyName;
                $ultimateRegister = $request->ultimateRegistrationNo;
                $ultimate_company_registration_date = $request->ultimate_company_registration_date;
                $ultimateCountry = $request->ultimateCountry;
                $ultimate_company_phone = $request->ultimate_company_phone;
                $ultimate_company_fax = $request->ultimate_company_fax;
                $ultimate_company_email = $request->ultimate_company_email;
            } else {
                $ultimateGov = $request->ultimateGovName;
                $ultimate_gov_ministry_name = $request->ultimate_gov_ministry_name;
                $ultimate_gov_phone = $request->ultimate_gov_phone;
                $ultimate_gov_fax = $request->ultimate_gov_fax;
                $ultimate_gov_email = $request->ultimate_gov_email;
            }
        }

        $current_investorType = null;
        $current_phone = null;
        $current_nrc = null;
        $current_email = null;
        $current_passport = null;
        $current_investor_individual_foreign_nationality = null;
        $current_foreignAddress = null;
        $current_investor_individual_foreign_fax = null;
        $current_investor_individual_local_fax = null;

        // Investor Company
        $current_investor_company_name = null;
        $current_investor_company_registration_no = null;
        $current_investor_company_registration_date = null;
        $current_investor_company_country_id = null;
        $current_investor_company_phone = null;
        $current_investor_company_fax = null;
        $current_investor_company_email = null;
        $current_investor_company_address = null;

        // Investor Government
        $current_investor_gov_department_name = null;
        $current_investor_gov_ministry_name = null;
        $current_investor_gov_phone = null;
        $current_investor_gov_fax = null;
        $current_investor_gov_email = null;
        $current_investor_gov_address = null;

        $current_main_investor_type = $request->current_main_investor_type;

        $current_investor_individual_name = $request->current_comInvestorName;
        $current_investor_individual_local_address = $request->current_comLocalAddress;

        if ($current_main_investor_type == 1) {
            if ($request->current_investorRadio == 1) {
                $current_investorType = 'local';
                $current_nrc = $request->current_localInvestorNRC;
                $current_phone = $request->current_phoneNoLocal;
                $current_investor_individual_local_fax = $request->current_investor_individual_local_fax;
                $current_email = $request->current_emailLocal;
            } else {
                $current_investorType = 'foreign';
                $current_passport = $request->current_investorPassport;
                $current_investor_individual_foreign_nationality = $request->current_investorNationality;
                $current_phone = $request->current_phoneNoForeign;
                $current_investor_individual_foreign_fax = $request->current_investor_individual_foreign_fax;
                $current_email = $request->current_emailForeign;
                $current_foreignAddress = $request->current_comIncorporateAddress;
            }
        } elseif ($current_main_investor_type == 2) {
            $current_investor_company_name = $request->current_investor_company_name;
            $current_investor_company_registration_no = $request->current_investor_company_registration_no;
            $current_investor_company_registration_date = $request->current_investor_company_registration_date;
            $current_investor_company_country_id = $request->current_investor_company_country_id;
            $current_investor_company_phone = $request->current_investor_company_phone;
            $current_investor_company_fax = $request->current_investor_company_fax;
            $current_investor_company_email = $request->current_investor_company_email;
            $current_investor_company_address = $request->current_investor_company_address;
        } elseif ($current_main_investor_type == 3) {
            $current_investor_gov_department_name = $request->current_investor_gov_department_name;
            $current_investor_gov_ministry_name = $request->current_investor_gov_ministry_name;
            $current_investor_gov_phone = $request->current_investor_gov_phone;
            $current_investor_gov_fax = $request->current_investor_gov_fax;
            $current_investor_gov_email = $request->current_investor_gov_email;
            $current_investor_gov_address = $request->current_investor_gov_address;
        }

        $current_parentType = 0;
        $current_parentComName = null;
        $current_parent_company_registration_date = null;
        $current_parent_company_phone = null;
        $current_parent_company_fax = null;
        $current_parent_company_email = null;
        $current_parentAddress = null;
        $current_parentRegister = null;
        $current_parentGov = null;
        $current_parentCountry = null;
        $current_parent_gov_ministry_name = null;
        $current_parent_gov_phone = null;
        $current_parent_gov_fax = null;
        $current_parent_gov_email = null;

        $current_parentType = $request->current_parentType;
        $current_parentAddress = $request->current_parentAddress;
        if ($current_parentType == 'Company') {
            $current_parentComName = $request->current_parentCompanyName;
            $current_parentRegister = $request->current_ParentRegistrationNo;
            $current_parent_company_registration_date = $request->current_parent_company_registration_date;
            $current_parentCountry = $request->current_parentCountry;
            $current_parent_company_phone = $request->current_parent_company_phone;
            $current_parent_company_fax = $request->current_parent_company_fax;
            $current_parent_company_email = $request->current_parent_company_email;
        } else {
            $current_parentGov = $request->current_parentGovName;
            $current_parent_gov_ministry_name = $request->current_parent_gov_ministry_name;
            $current_parent_gov_phone = $request->current_parent_gov_phone;
            $current_parent_gov_fax = $request->current_parent_gov_fax;
            $current_parent_gov_email = $request->current_parent_gov_email;
        }

        $current_ultimateType = 0;
        $current_ultimateComName = null;
        $current_ultimate_company_registration_date = null;
        $current_ultimate_company_phone = null;
        $current_ultimate_company_fax = null;
        $current_ultimate_company_email = null;
        $current_ultimateAddress = null;
        $current_ultimateRegister = null;
        $current_ultimateGov = null;
        $current_ultimateCountry = null;
        $current_ultimate_gov_ministry_name = null;
        $current_ultimate_gov_phone = null;
        $current_ultimate_gov_fax = null;
        $current_ultimate_gov_email = null;

        $current_ultimateType = $request->current_ultimateType;
        $current_ultimateAddress = $request->current_ultimateAddress;
        if ($current_ultimateType == 'Company') {
            $current_ultimateComName = $request->current_ultimateCompanyName;
            $current_ultimateRegister = $request->current_ultimateRegistrationNo;
            $current_ultimate_company_registration_date = $request->current_ultimate_company_registration_date;
            $current_ultimateCountry = $request->current_ultimateCountry;
            $current_ultimate_company_phone = $request->current_ultimate_company_phone;
            $current_ultimate_company_fax = $request->current_ultimate_company_fax;
            $current_ultimate_company_email = $request->current_ultimate_company_email;
        } else {
            $current_ultimateGov = $request->current_ultimateGovName;
            $current_ultimate_gov_ministry_name = $request->current_ultimate_gov_ministry_name;
            $current_ultimate_gov_phone = $request->current_ultimate_gov_phone;
            $current_ultimate_gov_fax = $request->current_ultimate_gov_fax;
            $current_ultimate_gov_email = $request->current_ultimate_gov_email;
        }
        profile()->update([
            'main_investor_type' => $main_investor_type,
            'current_main_investor_type' => $current_main_investor_type,

            // Common Fileds
            'InvestorName' => $investor_individual_name,
            'LocalAddress' => $investor_individual_local_address,
            'phoneNo' => $phone,
            'emailAddress' => $email,
            'current_InvestorName' => $current_investor_individual_name,
            'current_LocalAddress' => $current_investor_individual_local_address,
            'current_phoneNo' => $current_phone,
            'current_emailAddress' => $current_email,
            // Investor Individual
            'investorType' => $investorType,

            'NRC' => $nrc,
            'investor_individual_local_fax' => $investor_individual_local_fax,

            'InvestorPassport' => $passport,
            'InvestorNationality_id' => $investor_individual_foreign_nationality,
            'ForeignAddress' => $foreignAddress,
            'investor_individual_foreign_fax' => $investor_individual_foreign_fax,
            'hasCurrentInvestor' => request('currentRadio'),
            'current_investorType' => $current_investorType,

            'current_NRC' => $current_nrc,
            'current_investor_individual_local_fax' => $current_investor_individual_local_fax,

            'current_InvestorPassport' => $current_passport,
            'current_InvestorNationality_id' => $current_investor_individual_foreign_nationality,
            'current_ForeignAddress' => $current_foreignAddress,
            'current_investor_individual_foreign_fax' => $current_investor_individual_foreign_fax,
            // Investor Company
            'investor_company_name' => $investor_company_name,
            'investor_company_registration_no' => $investor_company_registration_no,
            'investor_company_registration_date' => $investor_company_registration_date,
            'investor_company_country_id' => $investor_company_country_id,
            'investor_company_phone' => $investor_company_phone,
            'investor_company_fax' => $investor_company_fax,
            'investor_company_email' => $investor_company_email,
            'investor_company_address' => $investor_company_address,

            'current_investor_company_name' => $current_investor_company_name,
            'current_investor_company_registration_no' => $current_investor_company_registration_no,
            'current_investor_company_registration_date' => $current_investor_company_registration_date,
            'current_investor_company_country_id' => $current_investor_company_country_id,
            'current_investor_company_phone' => $current_investor_company_phone,
            'current_investor_company_fax' => $current_investor_company_fax,
            'current_investor_company_email' => $current_investor_company_email,
            'current_investor_company_address' => $current_investor_company_address,

            // Investor Government
            'investor_gov_department_name' => $investor_gov_department_name,
            'investor_gov_ministry_name' => $investor_gov_ministry_name,
            'investor_gov_phone' => $investor_gov_phone,
            'investor_gov_fax' => $investor_gov_fax,
            'investor_gov_email' => $investor_gov_email,
            'investor_gov_address' => $investor_gov_address,
            'ParentOrganizationType' => $parentType,

            'current_investor_gov_department_name' => $current_investor_gov_department_name,
            'current_investor_gov_ministry_name' => $current_investor_gov_ministry_name,
            'current_investor_gov_phone' => $current_investor_gov_phone,
            'current_investor_gov_fax' => $current_investor_gov_fax,
            'current_investor_gov_email' => $current_investor_gov_email,
            'current_investor_gov_address' => $current_investor_gov_address,

            'current_ParentOrganizationType' => $current_parentType,

            // Common Fields
            'parentAddress' => $parentAddress,
            'current_parentAddress' => $current_parentAddress,

            // Parent Company
            'ParentCompanyName' => $parentComName,
            'ParentRegistrationNo' => $parentRegister,
            'parent_company_registration_date' => $parent_company_registration_date,
            'parentEstablishCountry' => $parentCountry,
            'parent_company_phone' => $parent_company_phone,
            'parent_company_fax' => $parent_company_fax,
            'parent_company_email' => $parent_company_email,

            'current_ParentCompanyName' => $current_parentComName,
            'current_ParentRegistrationNo' => $current_parentRegister,
            'current_parent_company_registration_date' => $current_parent_company_registration_date,
            'current_parentEstablishCountry' => $current_parentCountry,
            'current_parent_company_phone' => $current_parent_company_phone,
            'current_parent_company_fax' => $current_parent_company_fax,
            'current_parent_company_email' => $current_parent_company_email,

            // Parent Government
            'ParentGovName' => $parentGov,
            'parent_gov_ministry_name' => $parent_gov_ministry_name,
            'parent_gov_phone' => $parent_gov_phone,
            'parent_gov_fax' => $parent_gov_fax,
            'parent_gov_email' => $parent_gov_email,

            'ultimate_organization_type' => $ultimateType,

            'current_ParentGovName' => $current_parentGov,
            'current_parent_gov_ministry_name' => $current_parent_gov_ministry_name,
            'current_parent_gov_phone' => $current_parent_gov_phone,
            'current_parent_gov_fax' => $current_parent_gov_fax,
            'current_parent_gov_email' => $current_parent_gov_email,

            'current_ultimate_organization_type' => $current_ultimateType,
            // Common Fields
            'ultimate_address' => $ultimateAddress,
            'current_ultimate_address' => $current_ultimateAddress,

            // ultimate Company
            'ultimate_company_name' => $ultimateComName,
            'ultimate_company_registration_no' => $ultimateRegister,
            'ultimate_company_registration_date' => $ultimate_company_registration_date,
            'ultimate_established_country' => $ultimateCountry,
            'ultimate_company_phone' => $ultimate_company_phone,
            'ultimate_company_fax' => $ultimate_company_fax,
            'ultimate_company_email' => $ultimate_company_email,

            'current_ultimate_company_name' => $current_ultimateComName,
            'current_ultimate_company_registration_no' => $current_ultimateRegister,
            'current_ultimate_company_registration_date' => $current_ultimate_company_registration_date,
            'current_ultimate_established_country' => $current_ultimateCountry,
            'current_ultimate_company_phone' => $current_ultimate_company_phone,
            'current_ultimate_company_fax' => $current_ultimate_company_fax,
            'current_ultimate_company_email' => $current_ultimate_company_email,

            // ultimate Government
            'ultimate_gov_name' => $ultimateGov,
            'ultimate_gov_ministry_name' => $ultimate_gov_ministry_name,
            'ultimate_gov_phone' => $ultimate_gov_phone,
            'ultimate_gov_fax' => $ultimate_gov_fax,
            'ultimate_gov_email' => $ultimate_gov_email,

            'current_ultimate_gov_name' => $current_ultimateGov,
            'current_ultimate_gov_ministry_name' => $current_ultimate_gov_ministry_name,
            'current_ultimate_gov_phone' => $current_ultimate_gov_phone,
            'current_ultimate_gov_fax' => $current_ultimate_gov_fax,
            'current_ultimate_gov_email' => $current_ultimate_gov_email,
        ]);
    }

    public function delete_attach(Request $request){
        $att_desc = ProfileAttachDescription::where('tag_name', $request->tag_name)->first('id');
        $profile_attach = ProfileAttatchment::where('profile_id', $request->profile_id)->where('profile_attach_description_id', $att_desc->id)->first();
        @Storage::disk('upload')->delete($profile_attach->FilePath);
        $profile_attach->delete();
        return response()->json(['message' => 'Attachment Deleted Successfully!']);
    }
}
