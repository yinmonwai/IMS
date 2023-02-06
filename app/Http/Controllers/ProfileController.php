<?php

namespace App\Http\Controllers;

use App\Models\AffiliateInvestCompany;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\AppointedLabourOpening;
use App\Models\Attachment;
use App\Models\BuildingInformation;
use App\Models\BusinessActivity;
use App\Models\BusinessInformation;
use App\Models\BusinessSystem;
use App\Models\BusinessTypeBySector;
use App\Models\BusinessZone;
use App\Models\CapitalTransferInformation;
use App\Models\CompanyStatus;
use App\Models\CompanyType;
use App\Models\ConstructionPeriodInformation;
use App\Models\Country;
use App\Models\Currency;
use App\Models\DirectorProfile;
use App\Models\District;
use App\Models\ExportCountry;
use App\Models\ForeignCapitalBroughtInfo;
use App\Models\FormOfInvestment;
use App\Models\HsCode;
use App\Models\JointCompany;
use App\Models\LandType;
use App\Models\LoanInformation;
use App\Models\LoanType;
use App\Models\MachineType;
use App\Models\Nationality;
use App\Models\OtherProposalCapital;
use App\Models\OwnerType;
use App\Models\PermitEndorsementType;
use App\Models\PermitLand;
use App\Models\Position;
use App\Models\Profile;
use App\Models\ProfileAdditionalAttachment;
use App\Models\ProfileAttachDescription;
use App\Models\ProfileAttatchment;
use App\Models\ProfitTransfer;
use App\Models\ProposalCapital;
use App\Models\ProposalEmployee;
use App\Models\ProposalEmploymentPlan;
use App\Models\ProposalLand;
use App\Models\ProposalLandArea;
use App\Models\ProposalLandLease;
use App\Models\Region;
use App\Models\Sector;
use App\Models\Shareholder;
use App\Models\ShareTransfer;
use App\Models\SpecificProduct;
use App\Models\Subtownship;
use App\Models\Township;
use App\Models\User;
use App\Models\WorkPermitDuration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = User::find(Auth::user()->id);
        $profile = Profile::where('user_id', $user->id)->first();
        // dd($profile);
        if ($profile == null) {
            $proposalProfile = Profile::create([
                'user_id' => $user->id,
                'status' => 0,
            ]);
            // dd($proposalProfile);
            ProposalCapital::create([
                'user_id' => $user->id,
                'profile_id' => $proposalProfile->id,
            ]);

            PermitLand::create([
                'user_id' => $user->id,
                'profile_id' => $proposalProfile->id,
            ]);

            ProposalEmploymentPlan::create([
                'user_id' => $user->id,
                'profile_id' => $proposalProfile->id,
            ]);
        }
        $investDiv = null;

        if ($profile) {
            $investDiv = DB::table('profiles')
                ->join('business_activities', 'business_activities.id', '=', 'profiles.businessActivity_id')
                ->join('investment_divisions', 'investment_divisions.id', '=', 'business_activities.investDiv_id')
                ->select('investment_divisions.name')
                ->where('user_id', '=', $user->id)
                ->first();
        }

        $profile = Profile::where('user_id', $user->id)->first();
        // $positionEmp= Position::whereNotIn('id',ProposalEmployee::select('position_id'))->get();
        $region = Region::all();
        $district = District::all();
        $township = Township::all();
        $position = Position::all();
        $nationality = Nationality::orderBy('NationalityName', 'asc')->get();
        $businessType = BusinessActivity::all();
        $hsCode = HsCode::all();
        $countries = Country::orderBy('CountryName', 'asc')->get();
        $companyType = CompanyType::all();
        $companyStatus = CompanyStatus::all();
        $landType = LandType::all();
        $ISICBtype = BusinessTypeBySector::all();
        $reinvest = AppDetailReinvestmentAmount::where('user_id', Auth::user()->id)->where('applicationHead_id', null)->count();
        $transfer = ProfitTransfer::where('user_id', Auth::user()->id)->count();
        $businessSystem = BusinessSystem::all();
        $formOfInvest = FormOfInvestment::all();
        $permitType = PermitEndorsementType::all();
        $currencies = Currency::all();
        $loanType = LoanType::all();
        $ownerTypes = OwnerType::all();
        $attachFile = ProfileAttachDescription::where('group', 0)->get();
        $attachFileOne = ProfileAttachDescription::where('group', 1)->get();
        $foreignCurrency = Currency::where('id', 1)->first();
        $localCurrency = Currency::where('id', 2)->first();

        $additional_license_attaches = ProfileAdditionalAttachment::where('profile_id', $profile->id)
            ->where('group', 'license')->get();
        $additional_contract_attaches = ProfileAdditionalAttachment::where('profile_id', $profile->id)
            ->where('group', 'contract')->get();
        $additional_other_attaches = ProfileAdditionalAttachment::where('profile_id', $profile->id)
            ->where('group', 'other')->get();

        $product = SpecificProduct::where('profile_id', $profile->id)
            ->where('product_type', 'product_foreign')->first();

        $productExportType = $product?->ExportType;
        $PECountryId = $profile->product_countries->map->id;

        $service = SpecificProduct::where('profile_id', $profile->id)
            ->where('product_type', 'service_foreign')->first();

        $serviceExportType = $service?->ExportType;
        $SECountryId = $profile->service_countries->map->id;

        $work_permit_durations = WorkPermitDuration::all();
        $machine_types = MachineType::all();

        return view('proposal', compact(
            'region',
            'district',
            'township',
            'nationality',
            'profile',
            'businessType',
            'investDiv',
            'position',
            'hsCode',
            'countries',
            'companyType',
            'companyStatus',
            'landType',
            'ISICBtype',
            'reinvest',
            'transfer',
            'businessSystem',
            'formOfInvest',
            'permitType',
            'currencies',
            'loanType',
            'ownerTypes',
            'attachFile',
            'attachFileOne',
            'additional_license_attaches',
            'additional_contract_attaches',
            'additional_other_attaches',
            'work_permit_durations',
            'foreignCurrency',
            'localCurrency',
            'product',
            'service',
            'productExportType',
            'serviceExportType',
            'PECountryId',
            'SECountryId',
            'machine_types',
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $profile = Auth::user()->profile;
        $profile->update([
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
        ]);

        $profile->product_countries()->sync(collect($request->Pcountry)->mapWithKeys(fn ($c) => [$c => ['user_id' => auth()->user()->id, 'type' => 'product']]));
        SpecificProduct::where('user_id', Auth::user()->id)
            ->whereIn('product_type', ['product_foreign', 'product_local'])
            ->update(['ExportType' => $request->PexportType]);

        $profile->service_countries()->sync(collect($request->Scountry)->mapWithKeys(fn ($c) => [$c => ['user_id' => auth()->user()->id, 'type' => 'service']]));

        SpecificProduct::where('user_id', Auth::user()->id)
            ->whereIn('product_type', ['service_foreign', 'service_local'])
            ->update(['ExportType' => $request->SexportType]);

        if ($request->btnApprove) {
            $ids = [
                'permit_attach' => 1,
                'land_evidence_attach' => 2,
                'investment_plan_attach' => 3,
                'employment_list_attach' => 21,
            ];
            $attach = ProfileAttatchment::where('profile_id', $profile->id)
                ->whereIn('profile_attach_description_id', array_values($ids))
                ->pluck('profile_attach_description_id');
            $rules = collect($ids)->mapWithKeys(fn ($v, $k) => $attach->contains($v) ? [] : [$k => 'required'])->toArray();

            $request->validate($rules);
            $proposalEmp = ProposalEmployee::where('profile_id', $profile->id)->groupBy('labourType_id')->where('labourType_id', 1)->sum('PermittedList');
            $appointedLabour = AppointedLabourOpening::where('profile_id', $profile->id)->count();
            if ($proposalEmp != $appointedLabour) {
                return redirect('profile')->with('error', 'Appointed List Must be equal to Foregin Technician List');
            }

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
            if ($request->commercialChecked == 1) {
                $requestCommercialdate = $request->comCommercialdate;
            } else {
                $requestCommercialdate = null;
            }
            if ($request->commercialChecked == 2) {
                $requestCommercialDatePre = $request->CommercialDatePre;
            } else {
                $requestCommercialDatePre = null;
            }

            Profile::where('user_id', Auth::user()->id)
                ->update([
                    'status' => 1,
                    'CompanyName' => $request['CompanyName'],
                    'PermitNo' => $request['comPermitno'],
                    'PermitDate' => $request['comPermitdate'],
                    'CompanyRegistrationNo' => $request['comRegisterNo'],
                    'CompanyRegistrationDate' => $request['comRegisterDate'],
                    'CommercialDate' => $requestCommercialdate,
                    'CommercialDatePre' => $requestCommercialDatePre,
                    'commercialChecked' => $request['commercialChecked'],
                    'InvestmentType' => $request['comFormOfInvest'],
                    'formOfInvestment' => $request['comInvestmentType'],
                    'companyType_id' => $request['comType'],
                    'companyStatus_id' => $request['comStatus'],
                    'ForeginCompany' => $request['comForeign'],
                    'SmallCompany' => $request['comSmall'],
                    'OfficeAddress' => $request['comOffAddress'],

                    'main_investor_type' => $main_investor_type,

                    // Common Fileds
                    'InvestorName' => $investor_individual_name,
                    'LocalAddress' => $investor_individual_local_address,
                    'phoneNo' => $phone,
                    'emailAddress' => $email,

                    // Investor Individual
                    'investorType' => $investorType,

                    'NRC' => $nrc,
                    'investor_individual_local_fax' => $investor_individual_local_fax,

                    'InvestorPassport' => $passport,
                    'InvestorNationality_id' => $investor_individual_foreign_nationality,
                    'ForeignAddress' => $foreignAddress,
                    'investor_individual_foreign_fax' => $investor_individual_foreign_fax,

                    // Investor Company
                    'investor_company_name' => $investor_company_name,
                    'investor_company_registration_no' => $investor_company_registration_no,
                    'investor_company_registration_date' => $investor_company_registration_date,
                    'investor_company_country_id' => $investor_company_country_id,
                    'investor_company_phone' => $investor_company_phone,
                    'investor_company_fax' => $investor_company_fax,
                    'investor_company_email' => $investor_company_email,
                    'investor_company_address' => $investor_company_address,

                    // Investor Government
                    'investor_gov_department_name' => $investor_gov_department_name,
                    'investor_gov_ministry_name' => $investor_gov_ministry_name,
                    'investor_gov_phone' => $investor_gov_phone,
                    'investor_gov_fax' => $investor_gov_fax,
                    'investor_gov_email' => $investor_gov_email,
                    'investor_gov_address' => $investor_gov_address,

                    'ParentOrganizationType' => $parentType,

                    // Common Fields
                    'parentAddress' => $parentAddress,

                    // Parent Company
                    'ParentCompanyName' => $parentComName,
                    'ParentRegistrationNo' => $parentRegister,
                    'parent_company_registration_date' => $parent_company_registration_date,
                    'parentEstablishCountry' => $parentCountry,
                    'parent_company_phone' => $parent_company_phone,
                    'parent_company_fax' => $parent_company_fax,
                    'parent_company_email' => $parent_company_email,

                    // Parent Government
                    'ParentGovName' => $parentGov,
                    'parent_gov_ministry_name' => $parent_gov_ministry_name,
                    'parent_gov_phone' => $parent_gov_phone,
                    'parent_gov_fax' => $parent_gov_fax,
                    'parent_gov_email' => $parent_gov_email,

                    'ultimate_organization_type' => $ultimateType,
                    // Common Fields
                    'ultimate_address' => $ultimateAddress,

                    // ultimate Company
                    'ultimate_company_name' => $ultimateComName,
                    'ultimate_company_registration_no' => $ultimateRegister,
                    'ultimate_company_registration_date' => $ultimate_company_registration_date,
                    'ultimate_established_country' => $ultimateCountry,
                    'ultimate_company_phone' => $ultimate_company_phone,
                    'ultimate_company_fax' => $ultimate_company_fax,
                    'ultimate_company_email' => $ultimate_company_email,

                    // ultimate Government
                    'ultimate_gov_name' => $ultimateGov,
                    'ultimate_gov_ministry_name' => $ultimate_gov_ministry_name,
                    'ultimate_gov_phone' => $ultimate_gov_phone,
                    'ultimate_gov_fax' => $ultimate_gov_fax,
                    'ultimate_gov_email' => $ultimate_gov_email,

                    'local_sale_ratio' => $request['localBusinessRatio'],
                    'foreign_sale_ratio' => $request['foreignBusinessRatio'],

                    'businessActivity_id' => $request['comBusinessType'],
                    'BusinessTypeDes' => $request->businessTypeDes,
                    'BusinessSystem' => $request->businessSystem,
                    'romc' => $request->romc,
                    'rofi' => $request->rofi,
                ]);

            PermitLand::where('user_id', Auth::user()->id)
                ->update([
                    'LandName' => $request->permitLand,
                ]);
            //proposal capital
            ProposalCapital::where('user_id', Auth::user()->id)
                ->update([
                    'TotalInvestmentAmount' => $request->TotalInvestmentAmount,
                    'total_currency_id' => $request->total_currency_id,
                    'ForeignCapitalAmount' => $request->ForeignCapitalAmount,
                    'foreign_currency_id' => $request->foreign_currency_id,
                    'LocalCapitalAmount' => $request->LocalCapitalAmount,
                    'local_currency_id' => $request->local_currency_id,

                    'totalMMK' => $request->totalMMK,
                    'totalUSD' => $request->totalUSD,

                    'cashLocal' => $request->cashLocal,
                    'cashForeign' => $request->cashForeign,
                    'loanLocal' => $request->loanLocal,
                    'loanForeign' => $request->loanForeign,
                    'cashMMK' => $request->cashMMK,
                    'cashUSD' => $request->cashUSD,
                    'machineMMK' => $request->machineMMK,
                    'machineUSD' => $request->machineUSD,
                    'rawMMK' => $request->rawMMK,
                    'rawUSD' => $request->rawUSD,
                    'constructionMMK' => $request->constructionMMK,
                    'constructionUSD' => $request->constructionUSD,
                    'vehicleMMK' => $request->vehicleMMK,
                    'vehicleUSD' => $request->vehicleUSD,
                    'buildingMMK' => $request->buildingMMK,
                    'buildingUSD' => $request->buildingUSD,
                    'furnitureMMK' => $request->furnitureMMK,
                    'furnitureUSD' => $request->furnitureUSD,
                    'intellectualUSD' => $request->intellectualUSD,
                    'intellectualMMK' => $request->intellectualMMK,

                ]);

            $profile = Profile::where('user_id', Auth::user()->id)->first();
            // dd($profile);
            $otherCapital = OtherProposalCapital::where('profile_id', $profile->id)->get();

            if ($otherCapital) {
                foreach ($otherCapital as  $result) {
                    $otherMMK = 'otherCapitalMMK' . $result->id;
                    $OtherUSD = 'otherCapitalUSD' . $result->id;
                    $OtherTotal = 'otherCapitalTotal' . $result->id;
                    $result->update([
                        'otherMMK' => $request->$otherMMK,
                        'otherUSD' => $request->$OtherUSD,
                        'otherTotal' => $request->$OtherTotal,
                    ]);
                }
            }

            if ($request->otherDescription) {
                foreach ($request->otherDescription as $key => $otherDescription) {
                    OtherProposalCapital::create([
                        'profile_id' => $profile->id,
                        'description' => $otherDescription,
                        'otherMMK' => $request->otherMMK[$key],
                        'otherUSD' => $request->otherUSD[$key],
                        // 'otherTotal'=> $request->otherTotal[$key],
                    ]);
                }
            }

            ProposalEmploymentPlan::where('user_id', Auth::user()->id)
                ->update([
                    'localYear1' => $request->yearMM1,
                    'foreignYear1' => $request->yearFor1,
                    'localYear2' => $request->yearMM2,
                    'foreignYear2' => $request->yearFor2,
                    'localYear3' => $request->yearMM3,
                    'foreignYear3' => $request->yearFor3,
                    'localYear4' => $request->yearMM4,
                    'foreignYear4' => $request->yearFor4,
                    'localYear5' => $request->yearMM5,
                    'foreignYear5' => $request->yearFor5,
                    'localYear6' => $request->yearMM6,
                    'foreignYear6' => $request->yearFor6,
                    'localYear7' => $request->yearMM7,
                    'foreignYear7' => $request->yearFor7,
                    'localYear8' => $request->yearMM8,
                    'foreignYear8' => $request->yearFor8,
                    'localYear9' => $request->yearMM9,
                    'foreignYear9' => $request->yearFor9,
                    'localYear10' => $request->yearMM10,
                    'foreignYear10' => $request->yearFor10,
                ]);
            // store attachments
            $att = null;
            $fileSize = null;

            $this->saveProfileAttachment('permit_attach', $att, $fileSize, 1, $request, $profile);
            $this->saveProfileAttachment('land_evidence_attach', $att, $fileSize, 2, $request, $profile);
            $this->saveProfileAttachment('investment_plan_attach', $att, $fileSize, 3, $request, $profile);
            $this->saveProfileAttachment('investment_plan_approved_attach', $att, $fileSize, 4, $request, $profile);
            $this->saveProfileAttachment('machinery_list_attach', $att, $fileSize, 5, $request, $profile);
            $this->saveProfileAttachment('amend_machinery_list_attach', $att, $fileSize, 6, $request, $profile);
            $this->saveProfileAttachment('updated_machinery_list_attach', $att, $fileSize, 7, $request, $profile);
            $this->saveProfileAttachment('balance_machinery_list_attach', $att, $fileSize, 8, $request, $profile);
            $this->saveProfileAttachment('raw_list_attach', $att, $fileSize, 9, $request, $profile);
            $this->saveProfileAttachment('amend_raw_list_attach', $att, $fileSize, 10, $request, $profile);
            $this->saveProfileAttachment('updated_raw_list_attach', $att, $fileSize, 11, $request, $profile);
            $this->saveProfileAttachment('balance_raw_list_attach', $att, $fileSize, 12, $request, $profile);
            $this->saveProfileAttachment('construction_list_attach', $att, $fileSize, 13, $request, $profile);
            $this->saveProfileAttachment('amend_constrction_list_attach', $att, $fileSize, 14, $request, $profile);
            $this->saveProfileAttachment('updated_construction_list_attach', $att, $fileSize, 15, $request, $profile);
            $this->saveProfileAttachment('balance_construction_list_attach', $att, $fileSize, 16, $request, $profile);
            $this->saveProfileAttachment('commencement_date_attach', $att, $fileSize, 17, $request, $profile);
            $this->saveProfileAttachment('construction_extension_attach', $att, $fileSize, 18, $request, $profile);
            $this->saveProfileAttachment('updated_quarterly_report_attach', $att, $fileSize, 19, $request, $profile);
            $this->saveProfileAttachment('temporary_suspension_attach', $att, $fileSize, 20, $request, $profile);
            $this->saveProfileAttachment('employment_list_attach', $att, $fileSize, 21, $request, $profile);
            $this->saveProfileAttachment('increased_employment_list_attach', $att, $fileSize, 22, $request, $profile);
            $this->saveProfileAttachment('appointed_employment_list_attach', $att, $fileSize, 23, $request, $profile);

            $this->saveProfileAttachment('land_lease_agreement_attach', $att, $fileSize, 24, $request, $profile);
            $this->saveProfileAttachment('product_sharing_contract_attach', $att, $fileSize, 25, $request, $profile);
            $this->saveProfileAttachment('joint_venture_agreement_attach', $att, $fileSize, 26, $request, $profile);
            $this->saveProfileAttachment('joint_operation_agreement_attach', $att, $fileSize, 27, $request, $profile);
            $this->saveProfileAttachment('transfer_agreement_attach', $att, $fileSize, 28, $request, $profile);

            $this->saveOtherAttachments('addLicenseAtt', $att, $fileSize, 'license', $request, $profile);
            $this->saveOtherAttachments('addContractAtt', $att, $fileSize, 'contract', $request, $profile);
            $this->saveOtherAttachments('addOtherAtt', $att, $fileSize, 'other', $request, $profile);

            Alert::success('Your profile/ve been submitted');

            return redirect('/home');
        } elseif ($request->btnDraft) {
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
            if ($request->commercialChecked == 1) {
                $requestCommercialdate = $request->comCommercialdate;
            } else {
                $requestCommercialdate = null;
            }
            if ($request->commercialChecked == 2) {
                $requestCommercialDatePre = $request->CommercialDatePre;
            } else {
                $requestCommercialDatePre = null;
            }
            Profile::where('user_id', Auth::user()->id)
                ->update([
                    'CompanyName' => $request['CompanyName'],
                    'PermitNo' => $request['comPermitno'],
                    'PermitDate' => $request['comPermitdate'],
                    'CompanyRegistrationNo' => $request['comRegisterNo'],
                    'CompanyRegistrationDate' => $request['comRegisterDate'],
                    'CommercialDate' => $requestCommercialdate,
                    'CommercialDatePre' => $requestCommercialDatePre,
                    'commercialChecked' => $request['commercialChecked'],
                    'InvestmentType' => $request['comFormOfInvest'],
                    'formOfInvestment' => $request['comInvestmentType'],
                    'companyType_id' => $request['comType'],
                    'companyStatus_id' => $request['comStatus'],
                    'ForeginCompany' => $request['comForeign'],
                    'SmallCompany' => $request['comSmall'],
                    'OfficeAddress' => $request['comOffAddress'],

                    'main_investor_type' => $main_investor_type,

                    // Common Fileds
                    'InvestorName' => $investor_individual_name,
                    'LocalAddress' => $investor_individual_local_address,
                    'phoneNo' => $phone,
                    'emailAddress' => $email,

                    // Investor Individual
                    'investorType' => $investorType,

                    'NRC' => $nrc,
                    'investor_individual_local_fax' => $investor_individual_local_fax,

                    'InvestorPassport' => $passport,
                    'InvestorNationality_id' => $investor_individual_foreign_nationality,
                    'ForeignAddress' => $foreignAddress,
                    'investor_individual_foreign_fax' => $investor_individual_foreign_fax,

                    // Investor Company
                    'investor_company_name' => $investor_company_name,
                    'investor_company_registration_no' => $investor_company_registration_no,
                    'investor_company_registration_date' => $investor_company_registration_date,
                    'investor_company_country_id' => $investor_company_country_id,
                    'investor_company_phone' => $investor_company_phone,
                    'investor_company_fax' => $investor_company_fax,
                    'investor_company_email' => $investor_company_email,
                    'investor_company_address' => $investor_company_address,

                    // Investor Government
                    'investor_gov_department_name' => $investor_gov_department_name,
                    'investor_gov_ministry_name' => $investor_gov_ministry_name,
                    'investor_gov_phone' => $investor_gov_phone,
                    'investor_gov_fax' => $investor_gov_fax,
                    'investor_gov_email' => $investor_gov_email,
                    'investor_gov_address' => $investor_gov_address,

                    'ParentOrganizationType' => $parentType,

                    // Common Fields
                    'parentAddress' => $parentAddress,

                    // Parent Company
                    'ParentCompanyName' => $parentComName,
                    'ParentRegistrationNo' => $parentRegister,
                    'parent_company_registration_date' => $parent_company_registration_date,
                    'parentEstablishCountry' => $parentCountry,
                    'parent_company_phone' => $parent_company_phone,
                    'parent_company_fax' => $parent_company_fax,
                    'parent_company_email' => $parent_company_email,

                    // Parent Government
                    'ParentGovName' => $parentGov,
                    'parent_gov_ministry_name' => $parent_gov_ministry_name,
                    'parent_gov_phone' => $parent_gov_phone,
                    'parent_gov_fax' => $parent_gov_fax,
                    'parent_gov_email' => $parent_gov_email,

                    //Ultimates
                    'ultimate_organization_type' => $ultimateType,
                    // Common Fields
                    'ultimate_address' => $ultimateAddress,

                    // ultimate Company
                    'ultimate_company_name' => $ultimateComName,
                    'ultimate_company_registration_no' => $ultimateRegister,
                    'ultimate_company_registration_date' => $ultimate_company_registration_date,
                    'ultimate_established_country' => $ultimateCountry,
                    'ultimate_company_phone' => $ultimate_company_phone,
                    'ultimate_company_fax' => $ultimate_company_fax,
                    'ultimate_company_email' => $ultimate_company_email,

                    // ultimate Government
                    'ultimate_gov_name' => $ultimateGov,
                    'ultimate_gov_ministry_name' => $ultimate_gov_ministry_name,
                    'ultimate_gov_phone' => $ultimate_gov_phone,
                    'ultimate_gov_fax' => $ultimate_gov_fax,
                    'ultimate_gov_email' => $ultimate_gov_email,

                    'local_sale_ratio' => $request['localBusinessRatio'],
                    'foreign_sale_ratio' => $request['foreignBusinessRatio'],

                    'businessActivity_id' => $request['comBusinessType'],
                    'BusinessTypeDes' => $request->businessTypeDes,
                    'BusinessSystem' => $request->businessSystem,
                    'romc' => $request->romc,
                    'rofi' => $request->rofi,
                ]);

            PermitLand::where('user_id', Auth::user()->id)
                ->update([
                    'LandName' => $request->permitLand,
                ]);
            //proposal capital
            ProposalCapital::where('user_id', Auth::user()->id)
                ->update([
                    'TotalInvestmentAmount' => $request->TotalInvestmentAmount,
                    'total_currency_id' => $request->total_currency_id,
                    'ForeignCapitalAmount' => $request->ForeignCapitalAmount,
                    'foreign_currency_id' => $request->foreign_currency_id,
                    'LocalCapitalAmount' => $request->LocalCapitalAmount,
                    'local_currency_id' => $request->local_currency_id,

                    'totalMMK' => $request->totalMMK,
                    'totalUSD' => $request->totalUSD,

                    'cashLocal' => $request->cashLocal,
                    'cashForeign' => $request->cashForeign,
                    'loanLocal' => $request->loanLocal,
                    'loanForeign' => $request->loanForeign,
                    'cashMMK' => $request->cashMMK,
                    'cashUSD' => $request->cashUSD,
                    'machineMMK' => $request->machineMMK,
                    'machineUSD' => $request->machineUSD,
                    'rawMMK' => $request->rawMMK,
                    'rawUSD' => $request->rawUSD,
                    'constructionMMK' => $request->constructionMMK,
                    'constructionUSD' => $request->constructionUSD,
                    'vehicleMMK' => $request->vehicleMMK,
                    'vehicleUSD' => $request->vehicleUSD,
                    'buildingMMK' => $request->buildingMMK,
                    'buildingUSD' => $request->buildingUSD,
                    'furnitureMMK' => $request->furnitureMMK,
                    'furnitureUSD' => $request->furnitureUSD,
                    'intellectualUSD' => $request->intellectualUSD,
                    'intellectualMMK' => $request->intellectualMMK,

                ]);

            $profile = Profile::where('user_id', Auth::user()->id)->first();
            // dd($profile);
            $otherCapital = OtherProposalCapital::where('profile_id', $profile->id)->get();

            if ($otherCapital) {
                foreach ($otherCapital as  $result) {
                    $otherMMK = 'otherCapitalMMK' . $result->id;
                    $OtherUSD = 'otherCapitalUSD' . $result->id;
                    $OtherTotal = 'otherCapitalTotal' . $result->id;
                    $result->update([
                        'otherMMK' => $request->$otherMMK,
                        'otherUSD' => $request->$OtherUSD,
                        'otherTotal' => $request->$OtherTotal,
                    ]);
                }
            }

            if ($request->otherDescription) {
                foreach ($request->otherDescription as $key => $otherDescription) {
                    OtherProposalCapital::create([
                        'profile_id' => $profile->id,
                        'description' => $otherDescription,
                        'otherMMK' => $request->otherMMK[$key],
                        'otherUSD' => $request->otherUSD[$key],
                        // 'otherTotal'=> $request->otherTotal[$key],
                    ]);
                }
            }

            ProposalEmploymentPlan::where('user_id', Auth::user()->id)
                ->update([
                    'localYear1' => $request->yearMM1,
                    'foreignYear1' => $request->yearFor1,
                    'localYear2' => $request->yearMM2,
                    'foreignYear2' => $request->yearFor2,
                    'localYear3' => $request->yearMM3,
                    'foreignYear3' => $request->yearFor3,
                    'localYear4' => $request->yearMM4,
                    'foreignYear4' => $request->yearFor4,
                    'localYear5' => $request->yearMM5,
                    'foreignYear5' => $request->yearFor5,
                    'localYear6' => $request->yearMM6,
                    'foreignYear6' => $request->yearFor6,
                    'localYear7' => $request->yearMM7,
                    'foreignYear7' => $request->yearFor7,
                    'localYear8' => $request->yearMM8,
                    'foreignYear8' => $request->yearFor8,
                    'localYear9' => $request->yearMM9,
                    'foreignYear9' => $request->yearFor9,
                    'localYear10' => $request->yearMM10,
                    'foreignYear10' => $request->yearFor10,
                ]);
            // store attachments
            $att = null;
            $fileSize = null;

            $this->saveProfileAttachment('permit_attach', $att, $fileSize, 1, $request, $profile);
            $this->saveProfileAttachment('land_evidence_attach', $att, $fileSize, 2, $request, $profile);
            $this->saveProfileAttachment('investment_plan_attach', $att, $fileSize, 3, $request, $profile);
            $this->saveProfileAttachment('investment_plan_approved_attach', $att, $fileSize, 4, $request, $profile);
            $this->saveProfileAttachment('machinery_list_attach', $att, $fileSize, 5, $request, $profile);
            $this->saveProfileAttachment('amend_machinery_list_attach', $att, $fileSize, 6, $request, $profile);
            $this->saveProfileAttachment('updated_machinery_list_attach', $att, $fileSize, 7, $request, $profile);
            $this->saveProfileAttachment('balance_machinery_list_attach', $att, $fileSize, 8, $request, $profile);
            $this->saveProfileAttachment('raw_list_attach', $att, $fileSize, 9, $request, $profile);
            $this->saveProfileAttachment('amend_raw_list_attach', $att, $fileSize, 10, $request, $profile);
            $this->saveProfileAttachment('updated_raw_list_attach', $att, $fileSize, 11, $request, $profile);
            $this->saveProfileAttachment('balance_raw_list_attach', $att, $fileSize, 12, $request, $profile);
            $this->saveProfileAttachment('construction_list_attach', $att, $fileSize, 13, $request, $profile);
            $this->saveProfileAttachment('amend_constrction_list_attach', $att, $fileSize, 14, $request, $profile);
            $this->saveProfileAttachment('updated_construction_list_attach', $att, $fileSize, 15, $request, $profile);
            $this->saveProfileAttachment('balance_construction_list_attach', $att, $fileSize, 16, $request, $profile);
            $this->saveProfileAttachment('commencement_date_attach', $att, $fileSize, 17, $request, $profile);
            $this->saveProfileAttachment('construction_extension_attach', $att, $fileSize, 18, $request, $profile);
            $this->saveProfileAttachment('updated_quarterly_report_attach', $att, $fileSize, 19, $request, $profile);
            $this->saveProfileAttachment('temporary_suspension_attach', $att, $fileSize, 20, $request, $profile);
            $this->saveProfileAttachment('employment_list_attach', $att, $fileSize, 21, $request, $profile);
            $this->saveProfileAttachment('increased_employment_list_attach', $att, $fileSize, 22, $request, $profile);
            $this->saveProfileAttachment('appointed_employment_list_attach', $att, $fileSize, 23, $request, $profile);

            $this->saveProfileAttachment('land_lease_agreement_attach', $att, $fileSize, 24, $request, $profile);
            $this->saveProfileAttachment('product_sharing_contract_attach', $att, $fileSize, 25, $request, $profile);
            $this->saveProfileAttachment('joint_venture_agreement_attach', $att, $fileSize, 26, $request, $profile);
            $this->saveProfileAttachment('joint_operation_agreement_attach', $att, $fileSize, 27, $request, $profile);
            $this->saveProfileAttachment('transfer_agreement_attach', $att, $fileSize, 28, $request, $profile);

            $this->saveOtherAttachments('addLicenseAtt', $att, $fileSize, 'license', $profile);
            $this->saveOtherAttachments('addContractAtt', $att, $fileSize, 'contract', $profile);
            $this->saveOtherAttachments('addOtherAtt', $att, $fileSize, 'other', $profile);

            Alert::success('Your profile/ve been updated');

            return redirect('/profile');
        }
    }

    public function saveOtherAttachments($name, $att, $fileSize, $group, $profile)
    {
        foreach (request($name, []) as $key => $value) {
            if (!isset($value['desc']) || !isset($value['attach'])) continue;
            $additional_attachment = ProfileAdditionalAttachment::where('description', $value['desc'])
                ->where('profile_id', $profile->id)->first();
            $attach = $value['attach'];
            $attach = $this->storeAttachments($attach);
            $fileSize = $attach->fileSize;
            $att = $attach->attachPath;
            $this->createAdditionalAttach($value['desc'], $att, $fileSize, $group, $profile->id);
        }
    }

    public function deleteProfileAtt($id)
    {
        $additional_attachment = ProfileAdditionalAttachment::findOrFail($id);
        $file = public_path() . $additional_attachment->file_path;
        if (File::exists($file)) {
            File::delete($file);
        }
        $additional_attachment->delete();

        return back();
    }

    public function createAdditionalAttach($desc, $path, $fileSize, $group, $profile_id)
    {
        if ($path != null && $fileSize != null) {
            // dd($desc, $path, $fileSize, $group, $profile_id);
            ProfileAdditionalAttachment::create([
                'profile_id' => $profile_id,
                'user_id' => auth()->user()->id,
                'description' => $desc,
                'file_path' => $path,
                'file_size' => $fileSize,
                'group' => $group,
            ]);
        }
    }

    public function saveProfileAttachment($name, $att, $fileSize, $descId, $request, $profile)
    {
        if ($request->file($name)) {
            $profileAtt = ProfileAttatchment::where('profile_attach_description_id', $descId)
                ->where('profile_id', $profile->id)->first();

            $attach = $request->file($name);
            // dd($attach->getClientOriginalExtension());
            $attach = $this->storeAttachments($attach);
            $fileSize = $attach->fileSize;
            $att = $attach->attachPath;

            if ($profileAtt) {
                $file = public_path() . $profileAtt->FilePath;
                if (File::exists($file)) {
                    unlink($file);
                }
                $profileAtt->update([
                    'FilePath' => $att,
                    'FileSize' => $fileSize,
                ]);
            } else {
                $this->createAttach($att, $fileSize, $descId, $profile->id);
            }
        }
    }

    public string $attachPath;

    public string $fileSize;

    public function storeAttachments($attach)
    {
        $path = public_path() . '/profile_attach/';
        $name = Str::random(40) . 'profile_attach' . time() . '.' . $attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $this->attachPath = '/profile_attach/' . $name;
        $this->fileSize = number_format(File::size(public_path($this->attachPath)) / 1048576, 3) . ' MB';
        // dd($this);
        return $this;
    }

    public function createAttach($path, $filesize, $desc_id, $profile_id)
    {
        // dd($path, $filesize);
        if ($path != null && $filesize != null) {
            ProfileAttatchment::create([
                'profile_id' => $profile_id,
                'user_id' => auth()->user()->id,
                'profile_attach_description_id' => $desc_id,
                'FilePath' => $path,
                'FileSize' => $filesize,
            ]);
        }
    }
    public function fetchothercapital()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $otherCapital = OtherProposalCapital::where('profile_id', $profile->id)->get();

        return response()->json([
            'otherCapital' => $otherCapital,
            'profile' => $profile,
        ]);
    }

    public function otherCapitalDelete($id)
    {
        $other = OtherProposalCapital::find($id);
        $other->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function show(Profile $profile)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function edit(Profile $profile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Profile $profile)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function destroy(Profile $profile)
    {
        //
    }

    public function addDirector(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|max:191',
            'address' => 'required',
            'nationality' => 'required',
            'nrcandpassport' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $director = new DirectorProfile();
            $director->name = $request->input('name');
            $director->phone = $request->input('phone');
            $director->email = $request->input('email');
            $director->address = $request->input('address');
            $director->nationality = $request->input('nationality');
            $director->nrcandpassport = $request->input('nrcandpassport');
            $director->user_id = Auth::user()->id;
            $director->profile_id = Auth::user()->profile->id;
            $director->save();

            return response()->json([
                'status' => 200,
                'message' => 'Director Added Already',
            ]);
        }
    }

    public function fetchDirector()
    {
        $director = DirectorProfile::where('user_id', Auth::user()->id)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'director' => $director,
            'profile' => $profile,
        ]);
    }

    public function deleteDirector(Request $request)
    {
        $director = DirectorProfile::find($request->deleteDirector);
        $director->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Director Deleted Successfully',
        ]);
    }

    public function addjointComapany(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:191',
            'email' => 'required|email|max:191',
            'phoneno' => 'required|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $jointCom = new JointCompany();
            $jointCom->name = $request->input('name');
            $jointCom->address = $request->input('address');
            $jointCom->phone = $request->input('phoneno');
            $jointCom->fax = $request->input('fax');
            $jointCom->OrganizationType = $request->input('organizationType');
            $jointCom->email = $request->input('email');
            $jointCom->country_id = $request->input('country');
            $jointCom->ShareAmount = $request->input('shareAmt');
            $jointCom->user_id = Auth::user()->id;
            $jointCom->profile_id = null;
            $jointCom->save();

            return response()->json([
                'status' => 200,
                'message' => 'Joint Company Added Already',
            ]);
        }
    }

    public function fetchJointCompany()
    {
        $jointCom = DB::table('joint_companies')
            ->join('countries', 'countries.id', '=', 'joint_companies.country_id')
            ->where('joint_companies.user_id', Auth::user()->id)
            ->select('joint_companies.*', 'countries.CountryName')
            ->get();

        return response()->json([
            'jointCompany' => $jointCom,
        ]);
    }

    public function deleteJointCom(Request $request)
    {
        $jointCom = JointCompany::find($request->jointcom);
        $jointCom->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Joint Company Deleted Successfully',
        ]);
    }

    //affiliate
    public function addAffiliateCompany(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'affiliateName' => 'required|max:191',
            'affiliateCountry' => 'required',
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $affiliateCom = new AffiliateInvestCompany();
            $affiliateCom->name = $request->input('affiliateName');
            $affiliateCom->country_id = $request->input('affiliateCountry');
            $affiliateCom->user_id = Auth::user()->id;
            $affiliateCom->profile_id = Auth::user()->profile->id;
            $affiliateCom->save();

            return response()->json([
                'status' => 200,
                'message' => 'Affiliate Company Added Already',
            ]);
        }
    }

    public function fetchAffiliateCompany()
    {
        $affiliateCom = DB::table('affiliate_invest_companies')
            ->join('countries', 'countries.id', '=', 'affiliate_invest_companies.country_id')
            ->where('affiliate_invest_companies.user_id', Auth::user()->id)
            ->select('affiliate_invest_companies.*', 'countries.CountryName')
            ->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'affiliateCompany' => $affiliateCom,
            'profile' => $profile,
        ]);
    }

    public function deleteAffiliateCom(Request $request)
    {
        $affiliateCom = AffiliateInvestCompany::find($request->afflilateCom);
        $affiliateCom->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Joint Company Deleted Successfully',
        ]);
    }

    public function investmentDivision(Request $request)
    {
        $id = $request->get('select');
        $data = DB::table('business_activities')
            ->join('investment_divisions', 'investment_divisions.id', '=', 'business_activities.investDiv_id')
            ->select('investment_divisions.name')
            ->where('business_activities.id', $id)
            ->first();

        return response()->json([
            'data' => $data,
        ]);
    }
    //shareholder

    public function addShareholder(Request $request)
    {
        $ratio = 100;
        $invest = Shareholder::select(DB::raw('SUM(ratio) as sumRatio'))->groupby('user_id')->where('user_id', Auth::user()->id)->first();
        if ($invest == null) {
            $invest = 0;
        } else {
            $ratio = $ratio - $invest->sumRatio;
        }
        if ($request->type == 'Individual') {
            $validator = Validator::make($request->all(), [
                'type' => 'required',
                'shareQty' => 'required',
                'shareRate' => 'required',
                'shareRatio' => 'required',
                'shareTotal' => 'required',
                'currency_id' => 'required',
                'shareHolderName' => 'required',
                'shareNationality' => 'required',
                'sharePassport' => 'required',
            ]);
        } elseif ($request->type == 'Government') {
            $validator = Validator::make($request->all(), [
                'type' => 'required',
                'shareQty' => 'required',
                'shareRate' => 'required',
                'shareRatio' => 'required',
                'shareTotal' => 'required',
                'currency_id' => 'required',
                'shareGovernmentName' => 'required',
                'shareGovAddress' => 'required',
            ]);
        } elseif ($request->type == 'Company') {
            $validator = Validator::make($request->all(), [
                'type' => 'required',
                'shareQty' => 'required',
                'shareRate' => 'required',
                'shareRatio' => 'required',
                'shareTotal' => 'required',
                'currency_id' => 'required',
                'shareCompanyName' => 'required',
                'shareCompanyRegNo' => 'required',
                'shareCompanyRegDate' => 'required',
            ]);
        }

        $rules = [
            'type' => 'required',
            'shareQty' => 'required',
            'shareRate' => 'required',
            'shareRatio' => 'required',
            'shareTotal' => 'required',
            'currency_id' => 'required',
        ];
        if ($request->type == 'Individual') {
            $rules['shareHolderName'] = 'required';
            $rules['shareNationality'] = 'required';
            $rules['sharePassport'] = 'required';

            if ($request->incash != '' || $request->inkind != '' || $request->loan != '' || $request->currency2_id != '' || $request->totalpercent != '') {
                $rules['currency2_id'] = 'required';
                $rules['totalpercent'] = 'required';
            }
        } elseif ($request->type == 'Government') {
            $rules['shareGovernmentName'] = 'required';
            $rules['shareGovAddress'] = 'required';

            if ($request->incash != '' || $request->inkind != '' || $request->loan != '' || $request->currency2_id != '' || $request->totalpercent != '') {
                $rules['currency2_id'] = 'required';
                $rules['totalpercent'] = 'required';
            }
        } elseif ($request->type == 'Company') {
            $rules['shareCompanyName'] = 'required';
            $rules['shareCompanyRegNo'] = 'required';
            $rules['shareCompanyRegDate'] = 'required';
            $rules['country2'] = 'required';

            if ($request->incash != '' || $request->inkind != '' || $request->loan != '' || $request->currency2_id != '' || $request->totalpercent != '') {
                $rules['currency2_id'] = 'required';
                $rules['totalpercent'] = 'required';
            }
        }
        $validator = Validator::make($request->all(), [...$rules]);

        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            if ($ratio < $request->shareRatio) {
                return response()->json([
                    'status' => 250,
                    'errors' => 'Invest Ratio total cannot be greater than 100 %',
                ]);
            } else {
                $country = 0;
                if ($request->type == 'Government') {
                    $country = 151;
                } elseif ($request->type == 'Individual') {
                    $country = $request->country1;
                } else {
                    $country = $request->country2;
                }
                $shareholder = new Shareholder();
                $shareholder->type = $request->input('type');
                $shareholder->country_id = $country;
                $shareholder->name = $request->input('shareHolderName');
                $shareholder->nationality_id = $request->input('shareNationality');
                $shareholder->passport = $request->input('sharePassport');
                $shareholder->CompanyName = $request->input('shareCompanyName');
                $shareholder->CompanyRegistrationNo = $request->input('shareCompanyRegNo');
                $shareholder->CompanyRegistrationDate = $request->input('shareCompanyRegDate');
                $shareholder->GovernmentName = $request->input('shareGovernmentName');
                $shareholder->GovernmentAddress = $request->input('shareGovAddress');
                $shareholder->qty = $request->input('shareQty');
                $shareholder->rate = $request->input('shareRate');
                $shareholder->ratio = $request->input('shareRatio');
                $shareholder->total = $request->input('shareTotal');
                $shareholder->currency_id = $request->input('currency_id');
                $shareholder->user_id = Auth::user()->id;
                $shareholder->profile_id = Auth::user()->profile->id;
                $shareholder->incash = $request->input('incash');
                $shareholder->inkind = $request->input('inkind');
                $shareholder->loan = $request->input('loan');
                $shareholder->ckltotal = $request->input('ckltotal');
                $shareholder->currency2_id = $request->input('currency2_id');
                $shareholder->totalpercent = $request->input('totalpercent');
                $shareholder->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Shareholder Added Already',
                    'date' => $request->shareCompanyRegDate,
                ]);
            }
        }
    }

    public function fetchShareholder()
    {
        $shareholder = Shareholder::leftJoin('currencies', 'currencies.id', '=', 'shareholders.currency_id')
            ->select('shareholders.*', 'currencies.type as currency')
            ->where('user_id', Auth::user()->id)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'shareholder' => $shareholder,
            'profile' => $profile,
        ]);
    }

    public function deleteShareholder(Request $request)
    {
        $shareholder = Shareholder::find($request->shareholder);
        $shareholder->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Shareholder Deleted Successfully',
        ]);
    }

    public function detailShareholder(Request $request)
    {
        $shareholder = Shareholder::with(['currency', 'currency2'])->find($request->sharholderID);

        return response()->json([
            'shareholder' => $shareholder,
        ]);
    }

    public function detailInvestCom(Request $request)
    {
        $shareholder = ShareTransfer::find($request->sharholderID);

        return response()->json([
            'shareholder' => $shareholder,
        ]);
    }

    // public function addBusinessInfo(Request $request){
    //     $validator = Validator::make($request->all(), [
    //         'hscode' => 'required',
    //         'brand' => 'required',
    //     ]);
    //     // dd($request);
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => 400,
    //             'errors' => $validator->getMessageBag(),
    //         ]);
    //     } else {
    //         $businessInfo = new BusinessInformation();
    //         $businessInfo->HSCode = $request->input('hscode');
    //         $businessInfo->Brand = $request->input('brand');
    //         $businessInfo->localRatio = $request->input('localratio');
    //         $businessInfo->foreignRatio = $request->input('foreignratio');
    //         $businessInfo->exportCountry_id = $request->input('exportCountry');
    //         $businessInfo->user_id = Auth::user()->id;
    //         $businessInfo->save();
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'Business Infomation Added Already',
    //         ]);
    //     }

    // }
    // public function fetchBusinessInfo()
    // {
    //     $businessInfo = DB::table('business_information')
    //             ->join('hs_codes', 'hs_codes.id', '=', 'business_information.HSCode')
    //             ->leftJoin('countries', 'countries.id', '=', 'business_information.exportCountry_id')
    //             ->select('business_information.*','countries.CountryName','hs_codes.name')
    //             ->where('business_information.user_id',Auth::user()->id)
    //             ->get();
    //     return response()->json([
    //         'businessInfo' => $businessInfo,
    //     ]);
    // }
    // public function deleteBusinessInfo(Request $request){
    //     $businessInfo = BusinessInformation::find($request->business_id);
    //     $businessInfo->delete();
    //     return response()->json([
    //         'status' => 200,
    //         'message' => 'Deleted Successfully'
    //     ]);
    // }

    public function addExportCountry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country' => 'required',
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $exportCountry = new ExportCountry();
            $exportCountry->country_id = $request->input('country');
            $exportCountry->user_id = Auth::user()->id;
            $exportCountry->profile_id = Auth::user()->profile->id;
            $exportCountry->save();

            return response()->json([
                'status' => 200,
                'message' => 'Export Country Added Already',
            ]);
        }
    }

    public function fetchExportCountry()
    {
        $exportCountry = DB::table('export_countries')
            ->Join('countries', 'countries.id', '=', 'export_countries.country_id')
            ->select('export_countries.*', 'countries.CountryName')
            ->where('export_countries.user_id', Auth::user()->id)
            ->get();

        return response()->json([
            'exportCountry' => $exportCountry,
        ]);
    }

    public function deleteExportCountry(Request $request)
    {
        $exportCountry = ExportCountry::find($request->country);
        $exportCountry->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    public function addBuildingInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'qty' => 'required',
            'area' => 'required',
            'floor' => 'required',
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $buildingInfo = new BuildingInformation();
            $buildingInfo->qty = $request->input('qty');
            $buildingInfo->unit = $request->input('unit');
            $buildingInfo->area = $request->input('area');
            $buildingInfo->floor = $request->input('floor');
            $buildingInfo->land_id = $request->input('land_id');
            $buildingInfo->user_id = Auth::user()->id;
            $buildingInfo->profile_id = Auth::user()->profile->id;
            $buildingInfo->save();

            return response()->json([
                'status' => 200,
                'message' => 'Successfully added building information.',
            ]);
        }
    }

    public function fetchBuildingInfo()
    {
        $buildingInfo = BuildingInformation::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'buildingInfo' => $buildingInfo,
        ]);
    }

    public function deleteBuildingInfo(Request $request)
    {
        $buildingInfo = BuildingInformation::find($request->buildingInfo);
        $buildingInfo->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    // add land rent
    public function addLandRent(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'leaseStartDate' => 'required|date',
                'leaseEndDate' => 'required|date|after_or_equal:leaseStartDate',
                'leasePeriod.*' => 'sometimes|nullable|integer|min:0',
                'information' => [
                    'required',
                    Rule::when(
                        fn ($input) => $input->information != 3,
                        Rule::unique(ProposalLandLease::class, 'information')
                            ->where('proposal_land_id', request('proposal_land_id'))
                    ),
                ],
            ],
            [
                'integer' => ':attribute must be a number',
            ],
            [
                'leasePeriod.0' => 'Year',
                'leasePeriod.1' => 'Month',
                'leasePeriod.2' => 'Day',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        }

        $LandRent = ProposalLandLease::create([
            'leaseStartDate' => $request['leaseStartDate'],
            'leaseEndDate' => $request['leaseEndDate'],
            'leasePeriod' => implode(',', $request['leasePeriod']),
            'information' => $request['information'],
            'proposal_land_id' => $request['proposal_land_id'],
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Land Rent Added Already',
        ]);
    }

    public function fetchLandRent(ProposalLand $id)
    {
        return [
            'landRents' => $id->proposal_land_leases,
            'profile' => auth()->user()->profile,
        ];
    }

    public function deleteLandRent(Request $req)
    {
        ProposalLandLease::find($req['toDelLandRent'])->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    // land Area
    public function addLandArea(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'landAreaAcres' => 'required',
            'landType' => 'required',
            'landLeasePrice' => 'required',
            'information' => ['required', function ($attr, $value, $fail) {
                if ($value == 3) {
                    return;
                }
                $count = ProposalLandArea::where('information', $value)
                    ->where('proposal_land_id', request('proposal_land_id'))->count();
                if ($count) {
                    $fail('Duplicating ApplyTimes.');
                }
            }],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            if ($req->paymentType == 1) {
                $perYear = $req['landLeasePrice'];
                $perMonth = null;
            } else {
                $perYear = null;
                $perMonth = $req['landLeasePrice'];
            }

            $newLandArea = ProposalLandArea::create([
                'landAreaAcres' => $req['landAreaAcres'],
                'landType' => $req['landType'],
                'leasePriceOneYear' => $perYear,
                'leasePriceOneMonth' => $perMonth,
                'paymentType' => $req['paymentType'],
                'currency_id' => $req['currency_id'],
                'information' => $req['information'],
                'proposal_land_id' => $req['proposal_land_id'],
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Land Area Added Already',
            ]);
        }
    }

    public function fetchLandArea()
    {
        $landAreas = ProposalLandArea::where('user_id', Auth::user()->id)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();
        $landTypes = LandType::all();

        return response()->json([
            'landAreas' => $landAreas,
            'landTypes' => $landTypes,
            'profile' => $profile,
        ]);
    }

    public function deleteLandArea(Request $req)
    {
        ProposalLandArea::find($req['toDelLandArea'])->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    public function initialLandInfo()
    {
        $newLand = ProposalLand::create([
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
        ]);

        return response()->json([
            'status' => 200,
            'newLand' => $newLand,
        ]);
    }

    public function cancleLandInfo(Request $req)
    {
        $land = ProposalLand::find($req->id);
        $landLeases = ProposalLandLease::where('proposal_land_id', '=', $land->id)->get();
        $landAreas = ProposalLandArea::where('proposal_land_id', '=', $land->id)->get();

        foreach ($landLeases as $key => $landLease) {
            $landLease->delete();
        }

        foreach ($landAreas as $key => $landArea) {
            $landArea->delete();
        }

        $land->delete();

        return response()->json([
            'landLeases' => $landLeases,
            'landAreas' => $landAreas,
        ]);
    }

    // add land info
    public function addLandInfo(Request $request)
    {
        $rules = [
            // 'landRentFrom' => 'required',
            // 'landRentTo' => 'required',
            'landOwnerType' => 'required',
            'landContactName' => 'required',
            'landContactPosition' => 'required',
            'landRegion' => 'required',
            'landDistrict' => 'required',
            'landTownship' => 'required',
            'landWard' => 'required',
            'landAddress' => 'required',
            'landContactPhone' => 'required',
            'landContactEmail' => 'required',
            // 'landArea' => 'required',
            // 'landType' => 'required',
        ];
        if ($request->landOwnerType == '1') {
            $rules['landIndName'] = 'required';
        } elseif ($request->landOwnerType == '2') {
            $rules['landComName'] = 'required';
            $rules['landComReg'] = 'required';
        } elseif ($request->landOwnerType == '3') {
            $rules['landGovName'] = 'required';
        }
        $validator = Validator::make($request->all(), $rules);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            if ($request->checkZone == 1) {
                $businessZone = $request['businessZone'];
            } else {
                $businessZone = null;
            }

            // if($request->paymentType == 1){
            //     $perYear = $request['landLeasePriceYear'];
            //     $perMonth = NULL;
            // }
            // else{
            //     $perYear = NULL;
            //     $perMonth = $request['landLeasePriceYear'];
            // }

            $land = ProposalLand::find($request['proposal_land_id'])->update([
                // 'leaseStartDate'=>$request['landRentFrom'],
                // 'leaseEndDate'=>$request['landRentTo'],
                // 'leasePeriod'=>$request['leasePeriod'],
                'OwnerType' => $request['landOwnerType'],
                'Name' => $request['landIndName'],
                'NRC' => $request['landIndNRC'],
                'phone' => $request['landIndPhone'],
                'email' => $request['landIndEmail'],
                'CompanyName' => $request['landComName'],
                'CompanyRegistrationNo' => $request['landComReg'],
                'GovernmentName' => $request['landGovName'],
                'Address' => $request['landIndAddress'],
                'ContactName' => $request['landContactName'],
                'ContactPosition' => $request['landContactPosition'],
                'ContactPhone' => $request['landContactPhone'],
                'ContactEmail' => $request['landContactEmail'],
                'region_id' => $request['landRegion'],
                'district_id' => $request['landDistrict'],
                'township_id' => $request['landTownship'],
                'subtownship_id' => $request['landSubtownship'],
                'ward' => $request['landWard'],
                'DetailAddress' => $request['landAddress'],
                'businessZone_id' => $businessZone,
                // 'landAreaAcres'=>$request['landArea'],
                // 'landType'=>$request['landType'],
                // 'leasePriceOneYear' => $perYear,
                // 'leasePriceOneMonth'=> $perMonth,
                // 'currency_id'=>$request['currency_id'],
                // 'rentTypes'=>$request['rentTypeCheck'],
                'otherRental' => $request['otherRental'],
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
            ]);

            // BuildingInformation::where('user_id', Auth::user()->id)
            //                     ->where('land_id', NULL)
            //                     ->update([
            //                         'land_id' => $land->id,
            //                     ]);
            return response()->json([
                'status' => 200,
                'message' => 'Building Infomation Added Already',
            ]);
        }
    }

    public function fetchLandInfo()
    {
        $lands = ProposalLand::where('user_id', Auth::user()->id)->get();
        $leaseStartDate = null;
        $leaseEndDate = [];
        $firstLand = null;
        $lastLand = null;

        foreach ($lands as $key => $land) {
            if ($land->DetailAddress == null) {
                $buildings = BuildingInformation::where('land_id', '=', $land->id)->get();
                foreach ($buildings as $key => $building) {
                    $building->delete();
                }
                $landAreas = ProposalLandArea::with(['currency'])->where('proposal_land_id', '=', $land->id)->get();
                foreach ($landAreas as $key => $landArea) {
                    $landArea->delete();
                }
                $landRents = ProposalLandLease::with(['currency'])->where('proposal_land_id', '=', $land->id)->get();
                foreach ($landRents as $key => $landRent) {
                    $landRent->delete();
                }
                $land->delete();
            }
        }

        $lands = ProposalLand::where('user_id', Auth::user()->id)->get();
        // foreach ($lands as $key => $land) {
        $firstLandLeases = ProposalLandLease::with(['currency'])->select('leaseStartDate', 'leaseEndDate', 'proposal_land_id')->where('information', '=', 0)
            ->where('user_id', Auth::user()->id)
            ->get();
        $lastLandLeases = ProposalLandLease::with(['currency'])->select('leaseEndDate', 'proposal_land_id')->where('information', '=', 3)
            ->where('user_id', Auth::user()->id)
            ->get();
        $firstLandAreas = ProposalLandArea::with(['currency'])->where('information', '=', 0)->where('user_id', Auth::user()->id)
            ->get();
        $lastLandAreas = ProposalLandArea::with(['currency'])->where('information', '=', 3)->where('user_id', Auth::user()->id)
            ->get();

        return response()->json([
            'lands' => $lands,
            'firstLandLeases' => $firstLandLeases,
            'lastLandLeases' => $lastLandLeases,
            'lastLandAreas' => $lastLandAreas,
            'firstLandAreas' => $firstLandAreas,
        ]);
    }

    public function viewLandInfo(Request $request)
    {
        $land = ProposalLand::where('id', $request->id)->first();
        $landAreas = ProposalLandArea::where('proposal_land_id', '=', $land->id)->get();
        $landRents = ProposalLandLease::where('proposal_land_id', '=', $land->id)->get();
        $buildings = BuildingInformation::where('land_id', '=', $land->id)->get();
        $landTypes = LandType::all();
        // $buildings = $land->buildings;
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        if ($land->businessZone_id != null && $land->business_zone != null) {
            $zone = $land->business_zone->nameMM;
            $regionId = $land->business_zone->region_id;
        } else {
            $regionId = null;
            $zone = null;
        }

        return response()->json([
            'land' => $land,
            'buildings' => $buildings,
            'zone' => $zone,
            'regionId' => $regionId,
            'profile' => $profile,
            'landRents' => $landRents,
            'landAreas' => $landAreas,
            'landTypes' => $landTypes,
        ]);
    }

    public function deleteLandInfo(Request $request)
    {
        $land = ProposalLand::find($request->id);

        $buildings = BuildingInformation::where('land_id', $land->id)->get();
        foreach ($buildings as $key => $building) {
            $building->delete();
        }
        $landAreas = ProposalLandArea::where('proposal_land_id', '=', $land->id)->get();
        foreach ($landAreas as $key => $landArea) {
            $landArea->delete();
        }
        $landRents = ProposalLandLease::where('proposal_land_id', '=', $land->id)->get();
        foreach ($landRents as $key => $landRent) {
            $landRent->delete();
        }
        $land->delete();

        return response()->json([
            'message' => 'Successfully deleted.',
        ]);
    }

    public function addReinvest(Request $request)
    {
        $rules = [
            'budgetYear' => 'required',
            'reinvestYear' => 'required',
            'fromDate' => 'required',
            'toDate' => 'required',
            'profit' => 'required',
        ];
        if ($request->reinvestTaxExempt == '1') {
            $rules['approvedYear'] = 'required';
            $rules['approvedYearFrom'] = 'required';
            $rules['approvedYearTo'] = 'required';
            $rules['taxIncentiveYear'] = 'required';
            $rules['taxYearFrom'] = 'required';
            $rules['taxYearTo'] = 'required';
            $rules['taxIncentiveProfit'] = 'required';
        }
        $validator = Validator::make($request->all(), $rules);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            AppDetailReinvestmentAmount::create([
                'user_id' => Auth::user()->id,
                'BudgetYear' => $request->budgetYear,
                'ReinvestBudgetYear' => $request->reinvestYear,
                'FromDate' => $request->fromDate,
                'ToDate' => $request->toDate,
                'Profit' => $request->profit,
                'ReinvestCurrency' => $request->reinvestCurrency,
                'ApprovedYear' => $request->approvedYear,
                'ApprovedYearFrom' => $request->approvedYearFrom,
                'ApprovedYearTo' => $request->approvedYearTo,
                'TaxIncentiveYear' => $request->taxIncentiveYear,
                'TaxYearFrom' => $request->taxYearFrom,
                'TaxYearTo' => $request->taxYearTo,
                'TaxIncentiveProfit' => $request->taxIncentiveProfit,
                'TaxCurrency' => $request->taxCurrency,
                'reinvest_tax_exempt' => $request->reinvestTaxExempt,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Successfully added data.',
            ]);
        }
    }

    public function fetchReinvest()
    {
        $data = AppDetailReinvestmentAmount::with(['reinvestCur:id,type', 'taxCur:id,type'])
            ->where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'data' => $data,
            'profile' => $profile,
        ]);
    }

    public function deleteReinvest(Request $request)
    {
        $data = AppDetailReinvestmentAmount::find($request->id);
        $data->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    // Transfer Currency

    public function createProfitTransfer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transferYear' => 'required|string',
            'transferAmount' => 'required|integer',
            'transferCurrency' => 'required|exists:currencies,id',
            'transfereeName' => 'required',
            'transferCountry' => 'required|exists:countries,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            ProfitTransfer::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'transfer_year' => $request->transferYear,
                'transfer_amount' => $request->transferAmount,
                'currency_id' => $request->transferCurrency,
                'transfree_name' => $request->transfereeName,
                'country_id' => $request->transferCountry,
            ]);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Successfully added data.',
        ]);
    }

    public function getProfitTransfers()
    {
        $data = ProfitTransfer::where('profile_id', Auth::user()->profile->id)
            ->with(['country', 'currency'])
            ->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function deleteProfitTransfer(Request $request)
    {
        $data = ProfitTransfer::find($request->id);
        $data->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    //add loan info
    public function addLoanInfo(Request $request)
    {
        $rules = [
            'loanType' => 'required',
            'loanInfo' => 'required',
            'loanOrg' => 'required',
            'loanAmount' => 'required|integer',
            'loanInterest' => 'required|integer',
            'loneCurrency' => 'required',

        ];

        if ($request->loanRadio == 'option1') {
            $rules['loanAtt'] = 'required';
        }

        $validator = Validator::make($request->all(), [...$rules]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $att1 = null;
            $loanFileSize = null;

            if ($request->file('loanAtt')) {
                $loanAttach = $request->file('loanAtt');
                $upload_path1 = public_path() . '/profile_attach/';
                $name1 = Str::random(40) . 'profile_attach' . time() . '.' . $loanAttach->getClientOriginalExtension();
                $loanAttach->move($upload_path1, $name1);
                $att1 = '/profile_attach/' . $name1;
                $loanFileSize = number_format(File::size(public_path($att1)) / 1048576, 3) . ' MB';
            }
            $loanInfo = new LoanInformation();
            $loanInfo->LoanType = $request->input('loanType');
            $loanInfo->LoanInfo = $request->input('loanInfo');
            $loanInfo->LoanOrganization = $request->input('loanOrg');
            $loanInfo->LoanAmount = $request->input('loanAmount');
            $loanInfo->currency = $request->input('loneCurrency');
            $loanInfo->interest = $request->input('loanInterest');
            $loanInfo->LoanAttah = $att1;
            $loanInfo->LoanAttahFilSize = $loanFileSize;
            $loanInfo->user_id = Auth::user()->id;
            $loanInfo->profile_id = Auth::user()->profile->id;
            $loanInfo->save();

            return response()->json([
                'status' => 200,
                'message' => 'Loan Infomation Added Already',
            ]);
        }
    }

    public function fetchLoanInfo()
    {
        $loanInfo = LoanInformation::join('loan_types', 'loan_types.id', '=', 'loan_information.LoanType')
            ->select('loan_information.*', 'loan_types.name')
            ->where('loan_information.user_id', Auth::user()->id)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'loanInfo' => $loanInfo,
            'profile' => $profile,
        ]);
    }

    public function deleteLoanInfo(Request $request)
    {
        $loanInfo = LoanInformation::find($request->deleteLoan);
        $loanAtt = public_path() . $loanInfo->LoanAttah;
        if ($loanInfo->LoanAttah != null) {
            unlink($loanAtt);
        }
        $loanInfo->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    //add foreigncapital info
    public function addForeignCapitalBrought(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'foreignCapitalType' => ['required', function ($attr, $value, $fail) {
                $unique = [
                    0, // မူလ
                ];
                if (!in_array($value, $unique)) {
                    return;
                }
                $count = ForeignCapitalBroughtInfo::where('type', $value)
                    ->where('user_id', Auth::user()->id)->count();
                if ($count) {
                    $fail('Duplicate Apply Times.');
                }
            }],
            'capitalFrom' => 'required',
            'capitalTo' => ['required', function ($attr, $value, $fail) {
                if ($value < request('capitalFrom')) {
                    $fail('End Date should be greater than Start Date.');
                }
            }],
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            ForeignCapitalBroughtInfo::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'type' => $request->foreignCapitalType,
                'CapitalBroughtDateFrom' => $request->capitalFrom,
                'CapitalBroughtDateTo' => $request->capitalTo,
                'capital_brought_year' => $request->capitalYear,
                'capital_brought_month' => $request->capitalMonth,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Success',
            ]);
        }
    }

    public function getForeignCapitalBrought()
    {
        $foreignCapital = ForeignCapitalBroughtInfo::where('user_id', Auth::user()->id)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'foreignCapital' => $foreignCapital,
            'profile' => $profile,
        ]);
    }

    public function delForeignCapitalBrought(Request $request)
    {
        $foreignCapital = ForeignCapitalBroughtInfo::find($request->foreignCapital_id);
        $foreignCapital->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    //add capital transfer info
    public function addCapitalInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'TransfereeType' => 'required',
            'TransfereeName' => 'required',
            'amount' => 'required',
        ]);

        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $transferInfo = new CapitalTransferInformation();
            $transferInfo->TransfereeType = $request->input('TransfereeType');
            $transferInfo->TransfereeName = $request->input('TransfereeName');
            $transferInfo->AmountUSD = $request->input('amount');
            $transferInfo->user_id = Auth::user()->id;
            $transferInfo->profile_id = Auth::user()->profile->id;
            $transferInfo->save();

            return response()->json([
                'status' => 200,
                'message' => 'Capital Transfer Infomation Added Already',
            ]);
        }
    }

    public function fetchCapitalInfo()
    {
        $capitalInfo = CapitalTransferInformation::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'capitalInfo' => $capitalInfo,
        ]);
    }

    public function deleteCapital(Request $request)
    {
        $capitalInfo = CapitalTransferInformation::find($request->deleteCapital);
        $capitalInfo->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    //add construction period
    public function addConstructionInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'conStartDate' => 'required|date',
            'conEndDate' => 'required|date|after_or_equal:conStartDate',
            'constructionType' => [
                'required',
                Rule::when(
                    fn ($input) => in_array($input->constructionType, [
                        0, // မူလ
                        1, // ပထမအကြိမ်
                        2, // ဒုတိယအကြိမ်
                    ]),
                    Rule::unique(ConstructionPeriodInformation::class, 'ApplyTimes')->where('user_id', Auth::user()->id),
                ),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        }

        ConstructionPeriodInformation::create([
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
            'ApplyTimes' => $request->constructionType,
            'ConstructionYear' => $request->conYear,
            'ConstructionMonth' => $request->conMonth,
            'ConstructionDay' => $request->conDay,
            'construction_date_from' => $request->conStartDate,
            'construction_date_to' => $request->conEndDate,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Success',
        ]);
    }

    public function fetchConstructionInfo()
    {
        $constructionPeriod = ConstructionPeriodInformation::where('user_id', Auth::user()->id)->orderBy('ApplyTimes', 'asc')->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'constructionPeriod' => $constructionPeriod,
            'profile' => $profile,
        ]);
    }

    public function deleteConstructionInfo(Request $request)
    {
        $construction = ConstructionPeriodInformation::find($request->construction_id);
        $construction->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    //form of invest  company amend
    public function addAmendInvestCompany(Request $request)
    {
        $ratio = 100;
        $invest = ShareTransfer::select(DB::raw('SUM(ratio) as sumRatio'))->groupby('user_id')->where('applicationHead_id', null)->where('user_id', Auth::user()->id)->first();
        if ($invest == null) {
            $invest = 0;
        } else {
            $ratio = $ratio - $invest->sumRatio;
        }
        $rules = [
            'type' => 'required',
            'shareQty' => 'required',
            'shareRatio' => 'required',
            'shareRate' => 'required',
            'shareTotal' => 'required',
            'currency' => 'required',
        ];
        if ($request->type == 'Individual') {
            $rules['shareHolderName'] = 'required';
            $rules['shareNationality'] = 'required';
            $rules['sharePassport'] = 'required';
        }
        if ($request->type == 'Company') {
            $rules['shareCompanyName'] = 'required';
            $rules['shareCompanyRegNo'] = 'required';
            $rules['shareCompanyRegDate'] = 'required';
            $rules['country2'] = 'required';
        }
        if ($request->type == 'Government') {
            $rules['shareGovernmentName'] = 'required';
            $rules['shareGovAddress'] = 'required';
        }

        $validator = Validator::make($request->all(), $rules);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            if ($ratio < $request->shareRatio) {
                return response()->json([
                    'status' => 250,
                    'errors' => 'Invest Ratio total cannot be greater than 100 %',
                ]);
            } else {
                $country = 0;
                if ($request->type == 'Government') {
                    $country = 151;
                } elseif ($request->type == 'Individual') {
                    $country = $request->country1;
                } else {
                    $country = $request->country2;
                }
                $shareholder = new ShareTransfer();
                $shareholder->type = $request->input('type');
                $shareholder->country_id = $country;
                $shareholder->name = $request->input('shareHolderName');
                $shareholder->nationality_id = $request->input('shareNationality');
                $shareholder->passport = $request->input('sharePassport');
                $shareholder->CompanyName = $request->input('shareCompanyName');
                $shareholder->CompanyRegistrationNo = $request->input('shareCompanyRegNo');
                $shareholder->CompanyRegistrationDate = $request->input('shareCompanyRegDate');
                $shareholder->GovernmentName = $request->input('shareGovernmentName');
                $shareholder->GovernmentAddress = $request->input('shareGovAddress');
                $shareholder->qty = $request->input('shareQty');
                $shareholder->rate = $request->input('shareRate');
                $shareholder->ratio = $request->input('shareRatio');
                $shareholder->total = $request->input('shareTotal');
                $shareholder->currency_id = $request->input('currency');
                $shareholder->user_id = Auth::user()->id;
                $shareholder->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Success',
                ]);
            }
        }
    }

    public function fetchInvestCompanyAmend()
    {
        $investComInfo = ShareTransfer::with(['nationality', 'country', 'currency'])
            ->where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->where('finish', 'no')
            ->get();

        return response()->json([
            'investComInfo' => $investComInfo,
        ]);
    }

    public function deleteInvestCompanyAmend(Request $request)
    {
        $investComInfo = ShareTransfer::find($request->deleteInvestment);
        $investComInfo->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    //fetch business zone
    public function fetchBusinessZone(Request $request)
    {
        $businessZone = BusinessZone::where('region_id', $request->select)->get();

        return response()->json([
            'businessZone' => $businessZone,
        ]);
    }

    //fetch Business Sector
    public function fetchBusinessSector(Request $request)
    {
        $businessSector = Sector::where('id', $request->id)->first();

        return response()->json([
            'businessSector' => $businessSector,
        ]);
    }

    //appointed employee add
    public function addAppointedEmployee(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'passportNo' => 'required',
            'nationality_id' => 'required',
            'dateOfBirth' => 'required',
            'gender' => 'required',
            'maritalStatus' => 'required',
            'currentSalary' => 'required',
            'currency_id' => 'required',
            'passport_country_id' => 'required',
            'workPermit' => 'required',
            'localAddress' => 'required',
            'foreignAddress' => 'required',
            'startWorkingDate' => 'required',
            'endWorkingDate' => 'required',
            'position_id' => 'required',
            'approveLetterNo' => 'required',
            'approveDate' => 'required',
        ]);

        if (is_null($request->labourId)) {
            // save file in folder and store name in db
            $file1 = null;
            $passport = null;
            $passportSize = null;
            if ($request->file('passport_attach')) {
                $file1 = $request->file('passport_attach');
                $upload_path1 = public_path() . '/apply_labour_attach/';
                $name1 = Str::random(40) . 'PassportCopyAttach' . time() . '.' . $file1->getClientOriginalExtension();
                $file1->move($upload_path1, $name1);
                $passport = '/apply_labour_attach/' . $name1;
                $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3) . ' MB';
            }
            $file4 = null;
            $labourPhoto = null;
            $labourPhotoSize = null;
            if ($request->file('labourPhoto_attach')) {
                $file4 = $request->file('labourPhoto_attach');
                $upload_path4 = public_path() . '/apply_labour_attach/';
                $name4 = Str::random(40) . 'LabourPhotoAttach' . time() . '.' . $file4->getClientOriginalExtension();
                $file4->move($upload_path4, $name4);
                $labourPhoto = '/apply_labour_attach/' . $name4;
                $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3) . ' MB';
            }

            $file7 = null;
            $appointed_letter = null;
            $appointed_letterSize = null;
            if ($request->file('appointed_letter')) {
                $file7 = $request->file('appointed_letter');
                $upload_path7 = public_path() . '/apply_labour_attach/';
                $name7 = Str::random(40) . 'AppointedLetter' . time() . '.' . $file7->getClientOriginalExtension();
                $file7->move($upload_path7, $name7);
                $appointed_letter = '/apply_labour_attach/' . $name7;
                $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3) . ' MB';
            }

            $file8 = null;
            $PledgeAllegiance = null;
            $PledgeAllegianceSize = null;
            if ($request->file('PledgeAllegianceAttach')) {
                $file8 = $request->file('PledgeAllegianceAttach');
                $upload_path8 = public_path() . '/pledge_of_allegiance/';
                $name8 = Str::random(40) . 'PledgeAllegiance' . time() . '.' . $file8->getClientOriginalExtension();
                $file8->move($upload_path8, $name8);
                $PledgeAllegiance = '/pledge_of_allegiance/' . $name8;
                $PledgeAllegianceSize = number_format(File::size(public_path($PledgeAllegiance)) / 1048576, 3) . ' MB';
            }

            $profile = Profile::where('user_id', Auth::user()->id)->first();

            $appointedLabour = AppointedLabourOpening::create([
                'user_id' => Auth::user()->id,
                'LabourName' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'PassportNo' => $request->passportNo,
                'nationality_id' => $request->nationality_id,
                'DateOfBirth' => $request->dateOfBirth,
                'gender' => $request->gender,
                'MartialStatus' => $request->maritalStatus,
                'CurrentSalary' => $request->currentSalary,
                'currency_id' => $request->currency_id,
                'country_id' => $request->passport_country_id,
                'StayExtensionTime' => $request->stayExtentionTime,
                'stayExtension_id' => $request->workPermit,
                'LocalAddress' => $request->localAddress,
                'ForeignAddress' => $request->foreignAddress,
                'StartWorkingDate' => $request->startWorkingDate,
                'EndWorkingDate' => $request->endWorkingDate,
                'position_id' => $request->position_id,
                'ApproveLetterNo' => $request->approveLetterNo,
                'ApproveDate' => $request->approveDate,
                'profile_id' => $profile->id,
                'finish' => 'no',
                'ResignStatus' => 'no',
                'PassportCopyAttach' => $passport,
                'PassportCopyFileSize' => $passportSize,
                'LabourPhotoAttach' => $labourPhoto,
                'LabourPhotoFileSize' => $labourPhotoSize,
                'MICPermitAttach' => $appointed_letter,
                'MICPermitFileSize' => $appointed_letterSize,
                'PledgeAllegianceAttach' => $PledgeAllegiance,
                'PledgeAllegianceFileSize' => $PledgeAllegianceSize,
            ]);
        } else {
            $appointedLabour = AppointedLabourOpening::find($request->labourId);

            if ($request->hasfile('passport_attach')) {
                $filePath1 = public_path() . $appointedLabour->PassportCopyAttach;
                if (File::exists($filePath1)) {
                    unlink($filePath1);
                }
                $file1 = $request->file('passport_attach');
                $upload_path1 = public_path() . '/apply_labour_attach/';
                $name1 = Str::random(40) . 'PassportCopyAttach' . time() . '.' . $file1->getClientOriginalExtension();
                $file1->move($upload_path1, $name1);
                $passport = '/apply_labour_attach/' . $name1;
                $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3) . ' MB';
            } else {
                $passport = $appointedLabour->PassportCopyAttach;
                $passportSize = $appointedLabour->PassportCopyFileSize;
            }
            if ($request->hasfile('labourPhoto_attach')) {
                $filePath5 = public_path() . $appointedLabour->LabourPhotoAttach;
                if (File::exists($filePath5)) {
                    unlink($filePath5);
                }

                $file5 = $request->file('labourPhoto_attach');
                $upload_path5 = public_path() . '/apply_labour_attach/';
                $name5 = Str::random(40) . 'LabourPhotoAttach' . time() . '.' . $file5->getClientOriginalExtension();
                $file5->move($upload_path5, $name5);
                $labourPhoto = '/apply_labour_attach/' . $name5;
                $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3) . ' MB';
            } else {
                $labourPhoto = $appointedLabour->LabourPhotoAttach;
                $labourPhotoSize = $appointedLabour->LabourPhotoFileSize;
            }

            if ($request->hasfile('appointed_letter')) {
                $filePath1 = public_path() . $appointedLabour->MICPermitAttach;
                if (File::exists($filePath1)) {
                    unlink($filePath1);
                }

                $file3 = $request->file('appointed_letter');
                $upload_path3 = public_path() . '/apply_labour_attach/';
                $name3 = Str::random(40) . 'AppointedAttach' . time() . '.' . $file3->getClientOriginalExtension();
                $file3->move($upload_path3, $name3);
                $appointed_letter = '/apply_labour_attach/' . $name3;
                $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3) . ' MB';
            } else {
                $appointed_letter = $appointedLabour->MICPermitAttach;
                $appointed_letterSize = $appointedLabour->MICPermitFileSize;
            }

            if ($request->hasfile('PledgeAllegianceAttach')) {
                $filePath4 = public_path() . $appointedLabour->PledgeAllegianceAttach;
                if (File::exists($filePath4)) {
                    unlink($filePath4);
                }

                $file4 = $request->file('PledgeAllegianceAttach');
                $upload_path4 = public_path() . '/pledge_of_allegiance/';
                $name4 = Str::random(40) . 'PledgeAllegiance' . time() . '.' . $file4->getClientOriginalExtension();
                $file4->move($upload_path4, $name4);
                $PledgeAllegiance = '/pledge_of_allegiance/' . $name4;
                $PledgeAllegianceSize = number_format(File::size(public_path($PledgeAllegiance)) / 1048576, 3) . ' MB';
            } else {
                $PledgeAllegiance = $appointedLabour->PledgeAllegianceAttach;
                $PledgeAllegianceSize = $appointedLabour->PledgeAllegianceFileSize;
            }

            $appointedLabour->update([
                'LabourName' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'PassportNo' => $request->passportNo,
                'nationality_id' => $request->nationality_id,
                'DateOfBirth' => $request->dateOfBirth,
                'gender' => $request->gender,
                'MartialStatus' => $request->maritalStatus,
                'CurrentSalary' => $request->currentSalary,
                'currency_id' => $request->currency_id,
                'country_id' => $request->passport_country_id,
                'StayExtensionTime' => $request->stayExtentionTime,
                'stayExtension_id' => $request->workPermit,
                'LocalAddress' => $request->localAddress,
                'ForeignAddress' => $request->foreignAddress,
                'StartWorkingDate' => $request->startWorkingDate,
                'EndWorkingDate' => $request->endWorkingDate,
                'position_id' => $request->position_id,
                'ApproveLetterNo' => $request->approveLetterNo,
                'ApproveDate' => $request->approveDate,
                'PassportCopyAttach' => $passport,
                'PassportCopyFileSize' => $passportSize,
                'LabourPhotoAttach' => $labourPhoto,
                'LabourPhotoFileSize' => $labourPhotoSize,
                'MICPermitAttach' => $appointed_letter,
                'MICPermitFileSize' => $appointed_letterSize,
                'PledgeAllegianceAttach' => $PledgeAllegiance,
                'PledgeAllegianceFileSize' => $PledgeAllegianceSize,
            ]);
        }

        $descs = $request->descAttach ?? [];
        $files = $request->file('addAttach') ?? [];
        $media = $appointedLabour->getMedia();
        foreach ($media as $m) {
            if (isset($descs[$m->id]) && !isset($files[$m->id])) {
                $m->name = $descs[$m->id];
                $m->save();
            } else {
                $m->delete();
            }
        }

        foreach ($files as $id => $file) {
            $appointedLabour->addMedia($file)
                ->usingName($descs[$id])
                ->toMediaCollection();
        }

        return response()->json([
            'status' => 200,
            'message' => ($request->labourId ? 'Update ' : '') . 'Success',
        ]);
    }

    public function getAppointedEmployee()
    {
        $appointedLabours = AppointedLabourOpening::with(['nationality', 'stay_extension', 'position'])
            ->where('user_id', Auth::user()->id)
            ->where('finish', 'no')
            ->get();

        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return compact('appointedLabours', 'profile');
    }

    public function deleteAppointedEmployee(Request $request)
    {
        $appointeLabour = AppointedLabourOpening::find($request->appointedLabour_id);
        $appointeLabour->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    public function getIndividualEmployee(Request $request)
    {
        return [
            'appointedLabour' => AppointedLabourOpening::with('media')->find($request->appointedLabour_id),
        ];
    }

    public function getDistrict(Request $request)
    {
        return District::where('region_id', $request->region_id)->get();
    }

    public function getTownship(Request $request)
    {
        return Township::withCount('subtownships')->where('district_id', $request->district_id)->get();
    }

    public function getSubtownship()
    {
        return Subtownship::where('township_id', request('township_id'))->get();
    }
}
