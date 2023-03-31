<?php

namespace App\Http\Controllers;

use App\Models\AffiliateInvestCompany;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\AppointedLabourOpening;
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
use App\Models\CreditorRelation;
use App\Models\Currency;
use App\Models\DirectorProfile;
use App\Models\District;
use App\Models\ExportCountry;
use App\Models\ExportType;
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
use App\Models\ProposalEmployee;
use App\Models\ProposalEmploymentPlan;
use App\Models\ProposalLand;
use App\Models\ProposalLandArea;
use App\Models\ProposalLandLease;
use App\Models\Region;
use App\Models\Sector;
use App\Models\Shareholder;
use App\Models\ShareTransfer;
use App\Models\Subtownship;
use App\Models\TermRange;
use App\Models\Township;
use App\Models\User;
use App\Models\WorkPermitDuration;
use App\Models\ShareTransferHistory;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web,admin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('/admin');
        }

        /** @var User */
        $user = Auth::user();
        /** @var Profile */
        $profile = $user->profile()->firstOrCreate([], ['status' => 0]);
        $profile->capital()->firstOrCreate(['user_id' => $user->id], [
            'local_currency_id' => 2, // MMK
            'foreign_currency_id' => 1, // USD
        ]);
        $profile->permit_land()->firstOrCreate(['user_id' => $user->id]);
        $profile->proposal_plans()->firstOrCreate(['user_id' => $user->id]);

        $investDiv = DB::table('profiles')
            ->join('business_activities', 'business_activities.id', '=', 'profiles.businessActivity_id')
            ->join('investment_divisions', 'investment_divisions.id', '=', 'business_activities.investDiv_id')
            ->select('investment_divisions.name')
            ->where('user_id', '=', $user->id)
            ->first();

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
        $businessSystems = BusinessSystem::whereNull('profile_id')->get();
        $formOfInvest = FormOfInvestment::all();
        $export_types = ExportType::all();
        $permitType = PermitEndorsementType::all();
        $currencies = Currency::all();
        $creditorRelations = CreditorRelation::all();
        $termranges = TermRange::all();
        $loanType = LoanType::all();
        $ownerTypes = OwnerType::all();

        View::share([
            'profile' => $profile,
            'files' => ProfileAttachDescription::whereNotIn('tag_name', [
                'amend_machinery_list_attach',
                'amend_constrction_list_attach',
                'amend_raw_list_attach',
            ])->get()->keyBy('tag_name'),
            'attach' => [$profile, 'attach'],
            'attaches' => [$profile, 'attaches'],
        ]);

        $foreignCurrency = Currency::find(1);
        $localCurrency = Currency::find(2);

        $more_attaches = $profile->profile_additional_attaches()->get()->groupBy('group');

        $work_permit_durations = WorkPermitDuration::all();
        $machine_types = MachineType::all();

        return view('proposal', compact(
            'user',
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
            'businessSystems',
            'formOfInvest',
            'export_types',
            'permitType',
            'currencies',
            'loanType',
            'ownerTypes',
            'more_attaches',
            'work_permit_durations',
            'foreignCurrency',
            'localCurrency',
            'machine_types',
            'creditorRelations',
            'termranges',
        ));
    }

    public function profileValidator()
    {
        /** @var Profile */
        $profile = Auth::user()->profile;

        $proposalEmp = $profile->proposal_employees()->foreign()->sum('PermittedList');
        $appointedLabour = $profile->appointed_labour_openings()->count();

        $local_capital = request()->collect(['cashLocal', 'loanLocal'])->sum();
        $foreign_capital = request()->collect(['cashForeign', 'loanForeign'])->sum();

        $total_capital_in_mmk = request('LocalCapitalAmount') + request('ForeignCapitalAmount') * request('exchange_rate');
        $total_investment_in_mmk = request('TotalInvestmentAmount') * (request('total_currency_id', 1) == 1 ? request('exchange_rate') : 1);

        $required_attach = fn ($tag, $field = true) => Rule::requiredIf(($field === true || request($field)) && $profile->profile_attaches()->tag($tag)->doesntExist());

        return validator(
            request()->all(),
            collect([
                'permit_attach',
                // 'investment_plan_attach',
                'investment_plan_approved_attach',
                'employment_list_attach',
                // 'machinery_list_attach',
                // 'construction_list_attach',
                // 'raw_list_attach',
                // 'production_list_attach',
                // 'service_list_attach',

            ])->mapWithKeys(fn ($v) => [$v => $required_attach($v)])->merge([
                'exchange_rate' => 'required|numeric|gt:0',
                'comPermitno' => 'required',
                'comPermitdate' => 'date|required',
                'comBusinessType' => ['required', 'exists:business_activities,id'],
                'businessTypeDes' => 'required',
                'comCommercialdate' => [request('commenced') ? 'required' : 'nullable', 'date'],
                'CommercialDatePre' => [request('commenced') ? 'nullable' : 'required', 'date'],
                'commencement_date_attach' => $required_attach('commencement_date_attach', 'commenced'),
            ])->merge(collect([
                'investment_extension_attach',
                'construction_extension_attach',
                'appointed_employment_list_attach',
                'increased_employment_list_attach',
                // 'amend_machinery_list_attach',
                'updated_machinery_list_attach',
                // 'amend_constrction_list_attach',
                'updated_construction_list_attach',
                // 'amend_raw_list_attach',
                'updated_raw_list_attach',
                'amend_production_list_attach',
            ])->mapWithKeys(fn ($v) => [$v => $required_attach($v, Str::remove('_attach', $v))]))->toArray()
        )->after(fn (Validator $v) => $v->errors()
            ->addIf(
                $proposalEmp != $appointedLabour,
                'appointed_labour',
                'Appointed List must be equal to Foregin Technician List'
            )->addIf(
                request('LocalCapitalAmount') != $local_capital,
                'LocalCapitalAmount',
                'Local Capital Contributed does not match Local Capital Amount'
            )->addIf(
                request('ForeignCapitalAmount') != $foreign_capital,
                'ForeignCapitalAmount',
                'Foreign Capital Contributed does not match Foreign Capital Amount'
            )->addIf(
                $total_investment_in_mmk != $total_capital_in_mmk,
                'TotalInvestmentAmount',
                'Total Capital Amount does not match Total Investment Amount'
            )->addIf(
                request('totalMMK') != $local_capital,
                'totalMMK',
                'Approved Local Total does not match Local Capital Amount'
            )->addIf(
                request('totalUSD') != $foreign_capital,
                'totalUSD',
                'Approved Foreign Total does not match Foreign Capital Amount'
            )->addIf(
                // 1 => Wholly Myanmar Citizen Investment
                request('comFormOfInvest') != 1 && ! $profile->proposal_inv_period()->count(),
                'investment_period',
                'Investment Period is required'
            )->addIf(
                profile()->machines()->where('IsTaxExempted', 1)->sum('ImportAmount') > profile()->machines()->where('IsTaxExempted', 1)->sum('TotalPrice'),
                'imported_exempt_machine_total',
                'Total Imported Exempt Machines Amount must be less than or equal to Total Exempt Machines Amount'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $upload_max_filesize = env('upload_max_filesize', 1024 * 15);
        $formatted = ($upload_max_filesize / 1024) . 'MB';
        validator(request()->allFiles(), [
            "*.*" => "file|max:{$upload_max_filesize}",
        ], [
            'max' => "The attachment :attribute exceed upload file size {$formatted}",
        ])->validate();

        /** @var Profile */
        $profile = Auth::user()->profile;
        $getTotal = fn ($t) => request()->collect(array_map((fn ($k) => $k.$t), [
            'cash',
            'machine',
            'raw',
            'construction',
            'vehicle',
            'building',
            'furniture',
            'intellectual',
        ]))->merge(request('otherCapital.other'.$t))->sum();

        request()->merge([
            'totalMMK' => $getTotal('MMK'),
            'totalUSD' => $getTotal('USD'),
        ]);

        // $request->is_phase_construction || profile()->construction_period()->update(['phase' => null]);

        // $profile->service_countries()->syncWithPivotValues($request->Scountry, ['type' => 'service']);
        // $profile->product_countries()->syncWithPivotValues($request->Pcountry, ['type' => 'product']);

        // $profile->update([
            // 'InvestorPassport' => null,
            // 'NRC' => null,
            // 'ForeignAddress' => null,
            // 'ParentCompanyName' => null,
            // 'parentAddress' => null,
            // 'parentEstablishCountry' => null,
            // 'ParentRegistrationNo' => null,
            // 'ParentGovName' => null,
            // 'ultimate_company_name' => null,
            // 'ultimate_address' => null,
            // 'ultimate_established_country' => null,
            // 'ultimate_company_registration_no' => null,
            // 'ultimate_gov_name' => null,

            // 'current_InvestorPassport' => null,
            // 'current_NRC' => null,
            // 'current_ForeignAddress' => null,
            // 'current_ParentCompanyName' => null,
            // 'current_parentAddress' => null,
            // 'current_parentEstablishCountry' => null,
            // 'current_ParentRegistrationNo' => null,
            // 'current_ParentGovName' => null,
            // 'current_ultimate_company_name' => null,
            // 'current_ultimate_address' => null,
            // 'current_ultimate_established_country' => null,
            // 'current_ultimate_company_registration_no' => null,
            // 'current_ultimate_gov_name' => null,

        // ]);

        // $investorType = null;
        // $phone = null;
        // $nrc = null;
        // $email = null;
        // $passport = null;
        // $investor_individual_foreign_nationality = null;
        // $foreignAddress = null;
        // $investor_individual_foreign_fax = null;
        // $investor_individual_local_fax = null;

        // // Investor Company
        // $investor_company_name = null;
        // $investor_company_registration_no = null;
        // $investor_company_registration_date = null;
        // $investor_company_country_id = null;
        // $investor_company_phone = null;
        // $investor_company_fax = null;
        // $investor_company_email = null;
        // $investor_company_address = null;

        // // Investor Government
        // $investor_gov_department_name = null;
        // $investor_gov_ministry_name = null;
        // $investor_gov_phone = null;
        // $investor_gov_fax = null;
        // $investor_gov_email = null;
        // $investor_gov_address = null;

        // $main_investor_type = $request->main_investor_type;

        // $investor_individual_name = $request->comInvestorName;
        // $investor_individual_local_address = $request->comLocalAddress;

        // if ($main_investor_type == 1) {
        //     if ($request->investorRadio == 1) {
        //         $investorType = 'local';
        //         $nrc = $request->localInvestorNRC;
        //         $phone = $request->phoneNoLocal;
        //         $investor_individual_local_fax = $request->investor_individual_local_fax;
        //         $email = $request->emailLocal;
        //     } else {
        //         $investorType = 'foreign';
        //         $passport = $request->investorPassport;
        //         $investor_individual_foreign_nationality = $request->investorNationality;
        //         $phone = $request->phoneNoForeign;
        //         $investor_individual_foreign_fax = $request->investor_individual_foreign_fax;
        //         $email = $request->emailForeign;
        //         $foreignAddress = $request->comIncorporateAddress;
        //     }
        // } elseif ($main_investor_type == 2) {
        //     $investor_company_name = $request->investor_company_name;
        //     $investor_company_registration_no = $request->investor_company_registration_no;
        //     $investor_company_registration_date = $request->investor_company_registration_date;
        //     $investor_company_country_id = $request->investor_company_country_id;
        //     $investor_company_phone = $request->investor_company_phone;
        //     $investor_company_fax = $request->investor_company_fax;
        //     $investor_company_email = $request->investor_company_email;
        //     $investor_company_address = $request->investor_company_address;
        // } elseif ($main_investor_type == 3) {
        //     $investor_gov_department_name = $request->investor_gov_department_name;
        //     $investor_gov_ministry_name = $request->investor_gov_ministry_name;
        //     $investor_gov_phone = $request->investor_gov_phone;
        //     $investor_gov_fax = $request->investor_gov_fax;
        //     $investor_gov_email = $request->investor_gov_email;
        //     $investor_gov_address = $request->investor_gov_address;
        // }

        // $parentType = 0;
        // $parentComName = null;
        // $parent_company_registration_date = null;
        // $parent_company_phone = null;
        // $parent_company_fax = null;
        // $parent_company_email = null;
        // $parentAddress = null;
        // $parentRegister = null;
        // $parentGov = null;
        // $parentCountry = null;
        // $parent_gov_ministry_name = null;
        // $parent_gov_phone = null;
        // $parent_gov_fax = null;
        // $parent_gov_email = null;

        // if ($request->parentRadio == 1) {
        //     $parentType = $request->parentType;
        //     $parentAddress = $request->parentAddress;
        //     if ($parentType == 'Company') {
        //         $parentComName = $request->parentCompanyName;
        //         $parentRegister = $request->ParentRegistrationNo;
        //         $parent_company_registration_date = $request->parent_company_registration_date;
        //         $parentCountry = $request->parentCountry;
        //         $parent_company_phone = $request->parent_company_phone;
        //         $parent_company_fax = $request->parent_company_fax;
        //         $parent_company_email = $request->parent_company_email;
        //     } else {
        //         $parentGov = $request->parentGovName;
        //         $parent_gov_ministry_name = $request->parent_gov_ministry_name;
        //         $parent_gov_phone = $request->parent_gov_phone;
        //         $parent_gov_fax = $request->parent_gov_fax;
        //         $parent_gov_email = $request->parent_gov_email;
        //     }
        // }
        // $ultimateType = 0;
        // $ultimateComName = null;
        // $ultimate_company_registration_date = null;
        // $ultimate_company_phone = null;
        // $ultimate_company_fax = null;
        // $ultimate_company_email = null;
        // $ultimateAddress = null;
        // $ultimateRegister = null;
        // $ultimateGov = null;
        // $ultimateCountry = null;
        // $ultimate_gov_ministry_name = null;
        // $ultimate_gov_phone = null;
        // $ultimate_gov_fax = null;
        // $ultimate_gov_email = null;

        // if ($request->ultimateRadio == 1) {
        //     $ultimateType = $request->ultimateType;
        //     $ultimateAddress = $request->ultimateAddress;
        //     if ($ultimateType == 'Company') {
        //         $ultimateComName = $request->ultimateCompanyName;
        //         $ultimateRegister = $request->ultimateRegistrationNo;
        //         $ultimate_company_registration_date = $request->ultimate_company_registration_date;
        //         $ultimateCountry = $request->ultimateCountry;
        //         $ultimate_company_phone = $request->ultimate_company_phone;
        //         $ultimate_company_fax = $request->ultimate_company_fax;
        //         $ultimate_company_email = $request->ultimate_company_email;
        //     } else {
        //         $ultimateGov = $request->ultimateGovName;
        //         $ultimate_gov_ministry_name = $request->ultimate_gov_ministry_name;
        //         $ultimate_gov_phone = $request->ultimate_gov_phone;
        //         $ultimate_gov_fax = $request->ultimate_gov_fax;
        //         $ultimate_gov_email = $request->ultimate_gov_email;
        //     }
        // }

        // $current_investorType = null;
        // $current_phone = null;
        // $current_nrc = null;
        // $current_email = null;
        // $current_passport = null;
        // $current_investor_individual_foreign_nationality = null;
        // $current_foreignAddress = null;
        // $current_investor_individual_foreign_fax = null;
        // $current_investor_individual_local_fax = null;

        // // Investor Company
        // $current_investor_company_name = null;
        // $current_investor_company_registration_no = null;
        // $current_investor_company_registration_date = null;
        // $current_investor_company_country_id = null;
        // $current_investor_company_phone = null;
        // $current_investor_company_fax = null;
        // $current_investor_company_email = null;
        // $current_investor_company_address = null;

        // // Investor Government
        // $current_investor_gov_department_name = null;
        // $current_investor_gov_ministry_name = null;
        // $current_investor_gov_phone = null;
        // $current_investor_gov_fax = null;
        // $current_investor_gov_email = null;
        // $current_investor_gov_address = null;

        // $current_main_investor_type = $request->current_main_investor_type;

        // $current_investor_individual_name = $request->current_comInvestorName;
        // $current_investor_individual_local_address = $request->current_comLocalAddress;

        // if ($current_main_investor_type == 1) {
        //     if ($request->current_investorRadio == 1) {
        //         $current_investorType = 'local';
        //         $current_nrc = $request->current_localInvestorNRC;
        //         $current_phone = $request->current_phoneNoLocal;
        //         $current_investor_individual_local_fax = $request->current_investor_individual_local_fax;
        //         $current_email = $request->current_emailLocal;
        //     } else {
        //         $current_investorType = 'foreign';
        //         $current_passport = $request->current_investorPassport;
        //         $current_investor_individual_foreign_nationality = $request->current_investorNationality;
        //         $current_phone = $request->current_phoneNoForeign;
        //         $current_investor_individual_foreign_fax = $request->current_investor_individual_foreign_fax;
        //         $current_email = $request->current_emailForeign;
        //         $current_foreignAddress = $request->current_comIncorporateAddress;
        //     }
        // } elseif ($current_main_investor_type == 2) {
        //     $current_investor_company_name = $request->current_investor_company_name;
        //     $current_investor_company_registration_no = $request->current_investor_company_registration_no;
        //     $current_investor_company_registration_date = $request->current_investor_company_registration_date;
        //     $current_investor_company_country_id = $request->current_investor_company_country_id;
        //     $current_investor_company_phone = $request->current_investor_company_phone;
        //     $current_investor_company_fax = $request->current_investor_company_fax;
        //     $current_investor_company_email = $request->current_investor_company_email;
        //     $current_investor_company_address = $request->current_investor_company_address;
        // } elseif ($current_main_investor_type == 3) {
        //     $current_investor_gov_department_name = $request->current_investor_gov_department_name;
        //     $current_investor_gov_ministry_name = $request->current_investor_gov_ministry_name;
        //     $current_investor_gov_phone = $request->current_investor_gov_phone;
        //     $current_investor_gov_fax = $request->current_investor_gov_fax;
        //     $current_investor_gov_email = $request->current_investor_gov_email;
        //     $current_investor_gov_address = $request->current_investor_gov_address;
        // }

        // $current_parentType = 0;
        // $current_parentComName = null;
        // $current_parent_company_registration_date = null;
        // $current_parent_company_phone = null;
        // $current_parent_company_fax = null;
        // $current_parent_company_email = null;
        // $current_parentAddress = null;
        // $current_parentRegister = null;
        // $current_parentGov = null;
        // $current_parentCountry = null;
        // $current_parent_gov_ministry_name = null;
        // $current_parent_gov_phone = null;
        // $current_parent_gov_fax = null;
        // $current_parent_gov_email = null;

        // $current_parentType = $request->current_parentType;
        // $current_parentAddress = $request->current_parentAddress;
        // if ($current_parentType == 'Company') {
        //     $current_parentComName = $request->current_parentCompanyName;
        //     $current_parentRegister = $request->current_ParentRegistrationNo;
        //     $current_parent_company_registration_date = $request->current_parent_company_registration_date;
        //     $current_parentCountry = $request->current_parentCountry;
        //     $current_parent_company_phone = $request->current_parent_company_phone;
        //     $current_parent_company_fax = $request->current_parent_company_fax;
        //     $current_parent_company_email = $request->current_parent_company_email;
        // } else {
        //     $current_parentGov = $request->current_parentGovName;
        //     $current_parent_gov_ministry_name = $request->current_parent_gov_ministry_name;
        //     $current_parent_gov_phone = $request->current_parent_gov_phone;
        //     $current_parent_gov_fax = $request->current_parent_gov_fax;
        //     $current_parent_gov_email = $request->current_parent_gov_email;
        // }

        // $current_ultimateType = 0;
        // $current_ultimateComName = null;
        // $current_ultimate_company_registration_date = null;
        // $current_ultimate_company_phone = null;
        // $current_ultimate_company_fax = null;
        // $current_ultimate_company_email = null;
        // $current_ultimateAddress = null;
        // $current_ultimateRegister = null;
        // $current_ultimateGov = null;
        // $current_ultimateCountry = null;
        // $current_ultimate_gov_ministry_name = null;
        // $current_ultimate_gov_phone = null;
        // $current_ultimate_gov_fax = null;
        // $current_ultimate_gov_email = null;

        // $current_ultimateType = $request->current_ultimateType;
        // $current_ultimateAddress = $request->current_ultimateAddress;
        // if ($current_ultimateType == 'Company') {
        //     $current_ultimateComName = $request->current_ultimateCompanyName;
        //     $current_ultimateRegister = $request->current_ultimateRegistrationNo;
        //     $current_ultimate_company_registration_date = $request->current_ultimate_company_registration_date;
        //     $current_ultimateCountry = $request->current_ultimateCountry;
        //     $current_ultimate_company_phone = $request->current_ultimate_company_phone;
        //     $current_ultimate_company_fax = $request->current_ultimate_company_fax;
        //     $current_ultimate_company_email = $request->current_ultimate_company_email;
        // } else {
        //     $current_ultimateGov = $request->current_ultimateGovName;
        //     $current_ultimate_gov_ministry_name = $request->current_ultimate_gov_ministry_name;
        //     $current_ultimate_gov_phone = $request->current_ultimate_gov_phone;
        //     $current_ultimate_gov_fax = $request->current_ultimate_gov_fax;
        //     $current_ultimate_gov_email = $request->current_ultimate_gov_email;
        // }

        // if (
        //     $request->businessSystem &&
        //     ($request->businessSystem == -1 ||
        //         $profile->other_business_system?->id == $request->businessSystem
        //     )
        // ) {
        //     $request->merge([
        //         'businessSystem' => $profile->other_business_system()->updateOrCreate([], [
        //             'name' => request('otherBusinessSystem', ''),
        //             'nameMM' => request('otherBusinessSystem', ''),
        //         ])->id,
        //     ]);
        // } else {
        //     $profile->other_business_system()->delete();
        // }

        $profile->update([
            // 'CompanyName' => $request->CompanyName,
            // 'PermitNo' => $request->comPermitno,
            // 'PermitDate' => $request->comPermitdate,
            // 'CompanyRegistrationNo' => $request->comRegisterNo,
            // 'CompanyRegistrationDate' => $request->comRegisterDate,
            // 'CommercialDate' => $request->commenced ? $request->comCommercialdate : null,
            // 'CommercialDatePre' => ! $request->commenced ? $request->CommercialDatePre : null,
            // 'commercialChecked' => $request->commenced,
            // 'InvestmentType' => $request->comFormOfInvest,
            // 'formOfInvestment' => $request->comInvestmentType,
            // 'companyType_id' => $request->comType,
            // 'companyStatus_id' => $request->comStatus,
            // 'ForeginCompany' => $request->comForeign,
            // 'SmallCompany' => $request->comSmall,
            // 'OfficeAddress' => $request->comOffAddress,

            // 'main_investor_type' => $main_investor_type,
            // 'current_main_investor_type' => $current_main_investor_type,

            // 'is_phase_construction' => request('is_phase_construction'),

            // // Common Fileds
            // 'InvestorName' => $investor_individual_name,
            // 'LocalAddress' => $investor_individual_local_address,
            // 'phoneNo' => $phone,
            // 'emailAddress' => $email,

            // 'current_InvestorName' => $current_investor_individual_name,
            // 'current_LocalAddress' => $current_investor_individual_local_address,
            // 'current_phoneNo' => $current_phone,
            // 'current_emailAddress' => $current_email,

            // // Investor Individual
            // 'investorType' => $investorType,

            // 'NRC' => $nrc,
            // 'investor_individual_local_fax' => $investor_individual_local_fax,

            // 'InvestorPassport' => $passport,
            // 'InvestorNationality_id' => $investor_individual_foreign_nationality,
            // 'ForeignAddress' => $foreignAddress,
            // 'investor_individual_foreign_fax' => $investor_individual_foreign_fax,
            // 'hasCurrentInvestor' => request('currentRadio'),
            // 'current_investorType' => $current_investorType,

            // 'current_NRC' => $current_nrc,
            // 'current_investor_individual_local_fax' => $current_investor_individual_local_fax,

            // 'current_InvestorPassport' => $current_passport,
            // 'current_InvestorNationality_id' => $current_investor_individual_foreign_nationality,
            // 'current_ForeignAddress' => $current_foreignAddress,
            // 'current_investor_individual_foreign_fax' => $current_investor_individual_foreign_fax,
            // // Investor Company
            // 'investor_company_name' => $investor_company_name,
            // 'investor_company_registration_no' => $investor_company_registration_no,
            // 'investor_company_registration_date' => $investor_company_registration_date,
            // 'investor_company_country_id' => $investor_company_country_id,
            // 'investor_company_phone' => $investor_company_phone,
            // 'investor_company_fax' => $investor_company_fax,
            // 'investor_company_email' => $investor_company_email,
            // 'investor_company_address' => $investor_company_address,

            // 'current_investor_company_name' => $current_investor_company_name,
            // 'current_investor_company_registration_no' => $current_investor_company_registration_no,
            // 'current_investor_company_registration_date' => $current_investor_company_registration_date,
            // 'current_investor_company_country_id' => $current_investor_company_country_id,
            // 'current_investor_company_phone' => $current_investor_company_phone,
            // 'current_investor_company_fax' => $current_investor_company_fax,
            // 'current_investor_company_email' => $current_investor_company_email,
            // 'current_investor_company_address' => $current_investor_company_address,

            // // Investor Government
            // 'investor_gov_department_name' => $investor_gov_department_name,
            // 'investor_gov_ministry_name' => $investor_gov_ministry_name,
            // 'investor_gov_phone' => $investor_gov_phone,
            // 'investor_gov_fax' => $investor_gov_fax,
            // 'investor_gov_email' => $investor_gov_email,
            // 'investor_gov_address' => $investor_gov_address,

            // 'current_investor_gov_department_name' => $current_investor_gov_department_name,
            // 'current_investor_gov_ministry_name' => $current_investor_gov_ministry_name,
            // 'current_investor_gov_phone' => $current_investor_gov_phone,
            // 'current_investor_gov_fax' => $current_investor_gov_fax,
            // 'current_investor_gov_email' => $current_investor_gov_email,
            // 'current_investor_gov_address' => $current_investor_gov_address,

            // 'ParentOrganizationType' => $parentType,
            // 'current_ParentOrganizationType' => $current_parentType,

            // // Common Fields
            // 'parentAddress' => $parentAddress,
            // 'current_parentAddress' => $current_parentAddress,

            // // Parent Company
            // 'ParentCompanyName' => $parentComName,
            // 'ParentRegistrationNo' => $parentRegister,
            // 'parent_company_registration_date' => $parent_company_registration_date,
            // 'parentEstablishCountry' => $parentCountry,
            // 'parent_company_phone' => $parent_company_phone,
            // 'parent_company_fax' => $parent_company_fax,
            // 'parent_company_email' => $parent_company_email,

            // 'current_ParentCompanyName' => $current_parentComName,
            // 'current_ParentRegistrationNo' => $current_parentRegister,
            // 'current_parent_company_registration_date' => $current_parent_company_registration_date,
            // 'current_parentEstablishCountry' => $current_parentCountry,
            // 'current_parent_company_phone' => $current_parent_company_phone,
            // 'current_parent_company_fax' => $current_parent_company_fax,
            // 'current_parent_company_email' => $current_parent_company_email,

            // // Parent Government
            // 'ParentGovName' => $parentGov,
            // 'parent_gov_ministry_name' => $parent_gov_ministry_name,
            // 'parent_gov_phone' => $parent_gov_phone,
            // 'parent_gov_fax' => $parent_gov_fax,
            // 'parent_gov_email' => $parent_gov_email,

            // 'ultimate_organization_type' => $ultimateType,

            // 'current_ParentGovName' => $current_parentGov,
            // 'current_parent_gov_ministry_name' => $current_parent_gov_ministry_name,
            // 'current_parent_gov_phone' => $current_parent_gov_phone,
            // 'current_parent_gov_fax' => $current_parent_gov_fax,
            // 'current_parent_gov_email' => $current_parent_gov_email,

            // 'current_ultimate_organization_type' => $current_ultimateType,
            // // Common Fields
            // 'ultimate_address' => $ultimateAddress,
            // 'current_ultimate_address' => $current_ultimateAddress,

            // // ultimate Company
            // 'ultimate_company_name' => $ultimateComName,
            // 'ultimate_company_registration_no' => $ultimateRegister,
            // 'ultimate_company_registration_date' => $ultimate_company_registration_date,
            // 'ultimate_established_country' => $ultimateCountry,
            // 'ultimate_company_phone' => $ultimate_company_phone,
            // 'ultimate_company_fax' => $ultimate_company_fax,
            // 'ultimate_company_email' => $ultimate_company_email,

            // 'current_ultimate_company_name' => $current_ultimateComName,
            // 'current_ultimate_company_registration_no' => $current_ultimateRegister,
            // 'current_ultimate_company_registration_date' => $current_ultimate_company_registration_date,
            // 'current_ultimate_established_country' => $current_ultimateCountry,
            // 'current_ultimate_company_phone' => $current_ultimate_company_phone,
            // 'current_ultimate_company_fax' => $current_ultimate_company_fax,
            // 'current_ultimate_company_email' => $current_ultimate_company_email,

            // // ultimate Government
            // 'ultimate_gov_name' => $ultimateGov,
            // 'ultimate_gov_ministry_name' => $ultimate_gov_ministry_name,
            // 'ultimate_gov_phone' => $ultimate_gov_phone,
            // 'ultimate_gov_fax' => $ultimate_gov_fax,
            // 'ultimate_gov_email' => $ultimate_gov_email,

            // 'current_ultimate_gov_name' => $current_ultimateGov,
            // 'current_ultimate_gov_ministry_name' => $current_ultimate_gov_ministry_name,
            // 'current_ultimate_gov_phone' => $current_ultimate_gov_phone,
            // 'current_ultimate_gov_fax' => $current_ultimate_gov_fax,
            // 'current_ultimate_gov_email' => $current_ultimate_gov_email,

            // 'local_sale_ratio' => $request->localBusinessRatio,
            // 'foreign_sale_ratio' => $request->foreignBusinessRatio,

            // 'businessActivity_id' => $request->comBusinessType,
            // 'BusinessTypeDes' => $request->businessTypeDes,
            // 'business_system_id' => $request->businessSystem,
            // 'romc' => $request->romc,
            // 'rofi' => $request->rofi,

            // 'product_export_type_id' => $request->PexportType,
            // 'service_export_type_id' => $request->SexportType,
        ]);

        // PermitLand::where('user_id', Auth::user()->id)
        //     ->update([
        //         'LandName' => $request->permitLand,
        //     ]);

        // DB::transaction(function () use ($profile) {
        //     $profile->other_capital()
        //         ->whereNotIn('id', request('otherCapital.id', []))
        //         ->delete();

        //     foreach (request('otherCapital.description', []) as $index => $description) {
        //         $id = request('otherCapital.id.'.$index);
        //         $otherMMK = request('otherCapital.otherMMK.'.$index);
        //         $otherUSD = request('otherCapital.otherUSD.'.$index);
        //         if ($otherMMK || $otherUSD || $description) {
        //             $profile->other_capital()->updateOrCreate(
        //                 compact('id'),
        //                 array_merge(
        //                     compact('otherMMK', 'otherUSD'),
        //                     ['description' => $description ?? ''],
        //                 ),
        //             );
        //         }
        //     }
        // });

        // $profile->capital()->update($request->only([
        //     'exchange_rate',
        //     'TotalInvestmentAmount',
        //     'total_currency_id',

        //     'LocalCapitalAmount',   'ForeignCapitalAmount',
        //     // 'local_currency_id',    'foreign_currency_id',

        //     'cashLocal',            'cashForeign',
        //     'loanLocal',            'loanForeign',

        //     'cashMMK',              'cashUSD',
        //     'machineMMK',           'machineUSD',
        //     'rawMMK',               'rawUSD',
        //     'constructionMMK',      'constructionUSD',
        //     'vehicleMMK',           'vehicleUSD',
        //     'buildingMMK',          'buildingUSD',
        //     'furnitureMMK',         'furnitureUSD',
        //     'intellectualMMK',      'intellectualUSD',
        //     'totalMMK',             'totalUSD',
        // ]));

        // ProposalEmploymentPlan::where('user_id', Auth::user()->id)
        //     ->update([
        //         'localYear1' => $request->yearMM1,
        //         'foreignYear1' => $request->yearFor1,
        //         'localYear2' => $request->yearMM2,
        //         'foreignYear2' => $request->yearFor2,
        //         'localYear3' => $request->yearMM3,
        //         'foreignYear3' => $request->yearFor3,
        //         'localYear4' => $request->yearMM4,
        //         'foreignYear4' => $request->yearFor4,
        //         'localYear5' => $request->yearMM5,
        //         'foreignYear5' => $request->yearFor5,
        //         'localYear6' => $request->yearMM6,
        //         'foreignYear6' => $request->yearFor6,
        //         'localYear7' => $request->yearMM7,
        //         'foreignYear7' => $request->yearFor7,
        //         'localYear8' => $request->yearMM8,
        //         'foreignYear8' => $request->yearFor8,
        //         'localYear9' => $request->yearMM9,
        //         'foreignYear9' => $request->yearFor9,
        //         'localYear10' => $request->yearMM10,
        //         'foreignYear10' => $request->yearFor10,
        //     ]);
        // store attachments
        $att = null;
        $fileSize = null;

        $descs = ProfileAttachDescription::all();
        $profile->profile_attaches()
            ->whereNotIn(
                'id',
                $descs->flatMap(fn ($d) => request($d->tag_name.'_id'))->filter()->toArray()
            )->delete();

        foreach ($descs as $desc) {
            $ids = request($desc->tag_name.'_id', []);
            foreach ($request->file($desc->tag_name, []) as $index => $file) {
                $file = $this->storeAttachments($file);
                $profile->profile_attaches()->updateOrCreate(['id' => $ids[$index]], [
                    'FilePath' => $file->attachPath,
                    'FileSize' => $file->fileSize,
                    'profile_attach_description_id' => $desc->id,
                ]);
            }
        }

        $groups = collect(['license', 'other', 'contract']);
        $profile->profile_additional_attaches()
            ->whereNotIn(
                'id',
                $groups->flatMap(fn ($d) => request($d.'_id'))->filter()->toArray()
            )->delete();
        foreach ($groups as $group) {
            $ids = request($group.'_id', []);
            $descs = request($group.'_desc', []);
            foreach ($request->file($group, []) as $index => $file) {
                $file = $this->storeAttachments($file);
                $profile->profile_additional_attaches()->updateOrCreate(['id' => $ids[$index]], [
                    'description' => $descs[$index] ?? '',
                    'user_id' => $profile->user_id,
                    'file_path' => $file->attachPath,
                    'file_size' => $file->fileSize,
                    'group' => $group,
                ]);
            }

            foreach ($descs as $index => $desc) {
                ProfileAdditionalAttachment::find($ids[$index])?->update(['description' => $desc ?? '']);
            }
        }

        if ($request->btnApprove) {
            $v = $this->profileValidator();
            $v->after(fn (Validator $v) => $v->errors()
                ->addIf(
                    profile()->hasDuplicatedConstruction,
                    'duplicated_construction_period',
                    'Duplication construction periods'
                )->addIf(
                    profile()->phaseMissing,
                    'phase_construction_period',
                    'Construction Phase is required for all construction period',
                )
            );
            $v->validate();
            $profile->update(['status' => 1]);
        }

        Alert::success(request('btnDraft') ? 'Your profile/ve been updated' : 'Your profile/ve been submitted');

        return back();
    }

    public function saveOtherAttachments($name, $att, $fileSize, $group, $request, $profile)
    {
        foreach (request($name, []) as $key => $value) {
            if (! isset($value['desc']) || ! isset($value['attach'])) {
                continue;
            }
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
        $file = public_path().$additional_attachment->file_path;
        File::delete($file);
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
                $file = public_path().$profileAtt->FilePath;
                File::delete($file);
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
        $path = public_path().'/profile_attach/';
        $name = Str::random(40).'profile_attach'.time().'.'.$attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $attachPath = '/profile_attach/'.$name;
        $fileSize = number_format(File::size(public_path($attachPath)) / 1048576, 3).' MB';

        return (object) compact('attachPath', 'fileSize');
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
        $validator = validator($request->all(), [
            'name' => 'required|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|max:191',
            'address' => 'required',
            'nationality_id' => 'required|exists:nationalities,id',
            'nrcandpassport' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            DirectorProfile::updateOrCreate([
                'id' => $request->id,
            ], [
                'name' => $request->input('name'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'address' => $request->input('address'),
                'nationality_id' => $request->input('nationality_id'),
                'nrcandpassport' => $request->input('nrcandpassport'),
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Director'.($request->id ? 'Updated' : 'Added').'Already',
            ]);
        }
    }

    public function getindidirector(DirectorProfile $director)
    {
        return $director;
    }

    public function fetchDirector()
    {
        $director = DirectorProfile::with('nationality')->where('user_id', Auth::user()->id)->get();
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
        $validator = validator($request->all(), [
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
            $jointCom = new JointCompany;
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
        $validator = validator($request->all(), [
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
            AffiliateInvestCompany::updateOrCreate([
                'id' => $request->id,
            ], [
                'name' => $request->input('affiliateName'),
                'country_id' => $request->input('affiliateCountry'),
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Affiliate Company '.($request->id ? 'Updated' : 'Added').' Already',
            ]);
        }
    }

    public function getindividualAffiliateCompany(AffiliateInvestCompany $company)
    {
        return $company;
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
        $invest = Shareholder::select(DB::raw('SUM(ratio) as sumRatio'))->groupby('user_id')->where('user_id', Auth::user()->id)->where('id', '!=', $request->id)->first();
        if ($invest == null) {
            $invest = 0;
        } else {
            $ratio = $ratio - $invest->sumRatio;
        }

        $validator = validator($request->all(), [
            'type' => 'required',
            'shareQty' => ['required', 'numeric'],
            'shareRate' => ['required', 'numeric'],
            'shareRatio' => ['required', 'numeric'],
            'shareTotal' => ['required', 'numeric'],
            'currency_id' => ['required', 'exists:currencies,id'],

            'shareHolderName' => 'required_if:type,Individual',
            'shareNationality' => 'required_if:type,Individual',
            'sharePassport' => 'required_if:type,Individual',

            'shareCompanyName' => 'required_if:type,Company',
            'shareCompanyRegNo' => 'required_if:type,Company',
            'shareCompanyRegDate' => 'required_if:type,Company',
            'country2' => 'required_if:type,Company',

            'shareGovernmentName' => 'required_if:type,Government',
            'shareGovAddress' => 'required_if:type,Government',

            'ultiInvest' => 'required_if:hasUltimateShareholder,1',
            'ultiCountry' => 'required_if:hasUltimateShareholder,1',
        ])->sometimes(
            ['currency2_id', 'totalpercent', 'incash', 'inkind', 'loan'],
            [
                'currency2_id' => ['required', 'exists:currencies,id'],
                'totalpercent' => ['required', 'numeric'],
                'incash' => ['required', 'numeric'],
                'inkind' => ['required', 'numeric'],
                'loan' => ['required', 'numeric'],
            ],
            fn ($input) => request('incash') || request('inkind') || request('loan') || request('currency2_id') || request('totalpercent')
        )->after(fn (Validator $v) => $v->errors()
            ->addIf(
                $ratio < $request->shareRatio,
                'shareRatio',
                'Invest Ratio total cannot be greater than 100 %'
            )
        );

        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        }

        $country = 0;
        if ($request->type == 'Government') {
            $country = 151;
        } elseif ($request->type == 'Individual') {
            $country = $request->country1;
        } else {
            $country = $request->country2;
        }

        Shareholder::updateOrCreate(['id' => $request->id], [
            'type' => request('type'),
            'country_id' => $country,
            'name' => request('shareHolderName'),
            'nationality_id' => request('shareNationality'),
            'passport' => request('sharePassport'),
            'CompanyName' => request('shareCompanyName'),
            'CompanyRegistrationNo' => request('shareCompanyRegNo'),
            'CompanyRegistrationDate' => request('shareCompanyRegDate'),
            'GovernmentName' => request('shareGovernmentName'),
            'GovernmentAddress' => request('shareGovAddress'),
            'qty' => request('shareQty'),
            'rate' => request('shareRate'),
            'ratio' => request('shareRatio'),
            'total' => request('shareTotal'),
            'currency_id' => request('currency_id'),
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
            'incash' => request('incash'),
            'inkind' => request('inkind'),
            'loan' => request('loan'),
            'ckltotal' => request('ckltotal'),
            'currency2_id' => request('currency2_id'),
            'totalpercent' => request('totalpercent'),
            'ultiInvest' =>  $request->hasUltimateShareholder == 1 ? $request->ultiInvest : null,
            'ultiCountry' => $request->hasUltimateShareholder == 1 ? $request->ultiCountry : null,

        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Shareholder '.($request->id ? 'Updated' : 'Added').'Already',
            'date' => $request->shareCompanyRegDate,
        ]);
    }

    public function getindishareholder(Shareholder $shareholder)
    {
        return $shareholder;
    }

    public function fetchShareholder()
    {
        $shareholder = Shareholder::leftJoin('currencies', 'currencies.id', '=', 'shareholders.currency_id')
            ->select('shareholders.*', 'currencies.type as currency')
            ->where('user_id', Auth::user()->id)->with('ulticountry')->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'shareholder' => $shareholder,
            'profile' => $profile,
        ]);
    }
    public function showShareholder(Request $request)
    {
        $id = $request->input('show_id');
        $originOrAmend = $request->input('originOrAmend');
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        if($originOrAmend == 'shareHolderTableShowAmend'){
            $shareholder = ShareTransfer::where('applicationHead_id',$id)->with('ulticountry','currency')->get();
        }else{
            $shareholder = ShareTransferHistory::where('applicationHead_id',$id)->with('ulticountry','currency')->get();
        }
        return response()->json([
            'profile' => $profile,
            'shareholder' => $shareholder,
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
    //     $validator = validator($request->all(), [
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
        $validator = validator($request->all(), [
            'country' => 'required',
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $exportCountry = new ExportCountry;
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
        $validator = validator($request->all(), [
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
            $buildingId = $request->input('building_id');

            $building = BuildingInformation::updateOrCreate([
                'id' => $buildingId,
            ], [
                'qty' => $request->input('qty'),
                'unit' => $request->input('unit'),
                'area' => $request->input('area'),
                'floor' => $request->input('floor'),
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'land_id' => $request->input('land_id'),
            ]);

            $message = $buildingId ? 'Successfully Updated Building Information.' : 'Successfully Added Building Information.';

            return response()->json([
                'status' => 200,
                'message' => $message,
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
        $validator = validator(
            $request->all(),
            [
                'leaseStartDate' => 'required|date',
                'leaseEndDate' => 'required|date|after_or_equal:leaseStartDate',
                'leasePeriod.*' => 'sometimes|nullable|integer|min:0',
                'information' => [
                    'required',
                    Rule::when(
                        fn ($input) => collect([
                            0, // မူလ
                            1, // ပထမအကြိမ်
                            2, // ဒုတိယအကြိမ်
                        ])->except(ProposalLandLease::find($input['landRentId'])?->information)->contains($input->information),
                        Rule::unique(ProposalLandLease::class, 'information')->where('proposal_land_id', request('proposal_land_id')),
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
        } else {
            $land_rent_id = $request['landRentId'];

            $landRent = ProposalLandLease::updateOrCreate([
                'id' => $land_rent_id,
            ], [
                'leaseStartDate' => $request['leaseStartDate'],
                'leaseEndDate' => $request['leaseEndDate'],
                'leasePeriod' => implode(',', $request['leasePeriod']),
                'information' => $request['information'],
                'proposal_land_id' => $request['proposal_land_id'],
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
            ]
            );
            $message = $land_rent_id ? 'Land Rent Updated Already' : 'Land Rent Added Already';

            return response()->json([
                'status' => 200,
                'message' => $message,
            ]);
        }
    }

    public function fetchLandRent(ProposalLand $id)
    {
        return [
            'landRents' => $id->proposal_land_leases()->orderby('information', 'asc')->orderby('leaseEndDate', 'asc')->get(),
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
        $validator = validator($req->all(), [
            'landAreaAcres' => 'required',
            'landType' => 'required',
            'landLeasePrice' => 'required',
            'information' => [
                'required',
                Rule::when(
                    fn ($input) => collect([
                        0, // မူလ
                        1, // ပထမအကြိမ်
                        2, // ဒုတိယအကြိမ်
                    ])->except(ProposalLandArea::find($input['landAreaId'])?->information)->contains($input->information),
                    Rule::unique(ProposalLandArea::class, 'information')->where('proposal_land_id', request('proposal_land_id')),
                ),
            ],
            // 'information' => ['required', function ($attr, $value, $fail) {
            //     if ($value == 3) {
            //         return;
            //     }
            //     $count = ProposalLandArea::where('information', $value)
            //         ->where('proposal_land_id', request('proposal_land_id'))->count();
            //     if ($count) {
            //         $fail('Duplicating ApplyTimes.');
            //     }
            // }],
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

            $landAreaId = $req['landAreaId'];

            $newLandArea = ProposalLandArea::updateOrCreate([
                'id' => $landAreaId,
            ], [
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

            $message = $landAreaId ? 'Land Area Updated Already' : 'Land Area Added Already';

            return response()->json([
                'status' => 200,
                'message' => $message,
            ]);
        }
    }

    public function fetchLandArea()
    {
        $landAreas = ProposalLandArea::where('user_id', Auth::user()->id)->orderby('information', 'asc')->get();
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

    public function initialLandRendModal()
    {
        $newLandRent = ProposalLand::create([
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
        ]);

        return response()->json([
            'status' => 200,
            'newLandRent' => $newLandRent,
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
            'landRegion' => 'required',
            'landDistrict' => 'required',
            'landTownship' => 'required',
            'landWard' => 'required',
            'landAddress' => 'required',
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
        $validator = validator($request->all(), $rules);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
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
                'businessZone_id' => $request->checkZone ? $request->businessZone : null,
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
        // dd($lands->toJSON());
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

        return response()->json([
            'lands' => $lands,
        ]);
    }

    public function viewLandInfo(Request $request)
    {
        $land = ProposalLand::where('id', $request->id)->first();
        $landAreas = ProposalLandArea::where('proposal_land_id', '=', $land->id)->orderBy('information')->get();
        $landRents = ProposalLandLease::where('proposal_land_id', '=', $land->id)->orderBy('information')->orderBy('leaseEndDate')->get();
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

    public function viewLandRentInfo(Request $request)
    {
        $landRents = ProposalLandLease::where('id', $request->id)->first();

        return response()->json([
            'landRents' => $landRents,
        ]);
    }

    public function viewBuildingInfo(Request $request)
    {
        $buildingInfo = BuildingInformation::where('id', $request->id)->first();

        return response()->json([
            'buildingInfo' => $buildingInfo,
        ]);
    }

    public function viewLandAreaInfo(Request $request)
    {
        $landAreaInfo = ProposalLandArea::where('id', $request->id)->first();

        $landLeasePrice = $landAreaInfo->leasePriceOneMonth ? $landAreaInfo->leasePriceOneMonth : $landAreaInfo->leasePriceOneYear;

        return response()->json([
            'landAreaInfo' => $landAreaInfo,
            'landLeasePrice' => $landLeasePrice,
        ]);
    }

    public function viewLoanInfo(Request $request)
    {
        $loanInfo = LoanInformation::where('id', $request->id)->first();

        return response()->json([
            'loanInfo' => $loanInfo,
        ]);
    }

    public function viewForeignCapitalInfo(Request $request)
    {
        $foreignCapitalInfo = ForeignCapitalBroughtInfo::where('id', $request->id)->first();

        return response()->json([
            'foreignCapitalInfo' => $foreignCapitalInfo,
        ]);
    }

    public function viewReInvestInfo(Request $request)
    {
        $reInvestInfo = AppDetailReinvestmentAmount::where('id', $request->id)->first();

        return response()->json([
            'reInvestInfo' => $reInvestInfo,
        ]);
    }

    public function viewTransferInfo(Request $request)
    {
        $transferInfo = ProfitTransfer::where('id', $request->id)->first();

        return response()->json([
            'transferInfo' => $transferInfo,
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
        $validator = validator($request->all(), $rules);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            AppDetailReinvestmentAmount::updateOrCreate([
                'id' => $request->reinvestId,
            ], [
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

            $message = $request->reinvestId ? 'Successfully Updated Data.' : 'Successfully Added Data.';

            return response()->json([
                'status' => 200,
                'message' => $message,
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
        $validator = validator($request->all(), [
            'transferYear' => 'required|string',
            'transferAmount' => 'required|numeric',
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
            ProfitTransfer::updateOrCreate([
                'id' => $request->tannsferId,
            ], [
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'transfer_year' => $request->transferYear,
                'transfer_amount' => $request->transferAmount,
                'currency_id' => $request->transferCurrency,
                'transfree_name' => $request->transfereeName,
                'country_id' => $request->transferCountry,
            ]);

            $message = $request->tannsferId ? 'Successfully Updated Data.' : 'Successfully Added Data.';

            return response()->json([
                'status' => 200,
                'message' => $message,
            ]);
        }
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
            'loanAmount' => 'required|numeric',
            'loanInterest' => 'required|numeric',
            'loanCurrency' => 'required',
            'loanTermRange' => 'required',
            'creditorRelation' => 'required',
            'loancountry' => 'required',

        ];
        if ($request->input('loanId')) {
            if ($request->loanRadio == 'option1') {
                if (LoanInformation::find($request->input('loanId'))->LoanAttah == null) {
                    $rules['loanAtt'] = 'required';
                }
            }
        } elseif ($request->loanRadio == 'option1') {
            $rules['loanAtt'] = 'required';
        }

        $validator = validator($request->all(), [...$rules]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $data = [
                'LoanType' => $request->input('loanType'),
                'LoanInfo' => $request->input('loanInfo'),
                'LoanOrganization' => $request->input('loanOrg'),
                'LoanAmount' => $request->input('loanAmount'),
                'currency_id' => $request->input('loanCurrency'),
                'interest' => $request->input('loanInterest'),
                'country_id' => $request->input('loancountry'),
                'creditor_relation_id' => $request->input('creditorRelation'),
                'term_range_id' => $request->input('loanTermRange'),
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
            ];

            if ($request->loanRadio == 'option2') {
                $data['LoanAttah'] = null;
                $data['LoanAttahFilSize'] = null;
            } elseif ($request->file('loanAtt')) {
                $loanAttach = $request->file('loanAtt');
                $upload_path1 = public_path().'/profile_attach/';
                $name1 = Str::random(40).'profile_attach'.time().'.'.$loanAttach->getClientOriginalExtension();
                $loanAttach->move($upload_path1, $name1);
                $att1 = '/profile_attach/'.$name1;
                $loanFileSize = number_format(File::size(public_path($att1)) / 1048576, 3).' MB';
                $data['LoanAttah'] = $att1;
                $data['LoanAttahFilSize'] = $loanFileSize;
            }

            $loanInfo = LoanInformation::updateOrCreate([
                'id' => $request->input('loanId'),
            ], $data);

            $message = $request->input('loanId') ? 'Loan Infomation Updated Already' : 'Loan Infomation Added Already';

            return response()->json([
                'status' => 200,
                'message' => $message,
            ]);
        }
    }

    public function fetchLoanInfo()
    {
        $loanInfo = LoanInformation::join('loan_types', 'loan_types.id', '=', 'loan_information.LoanType')
            ->select('loan_information.*', 'loan_types.name')
            ->with(['country', 'currency', 'creditor_relation', 'term_range'])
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
        $loanAtt = public_path().$loanInfo->LoanAttah;

        File::delete($loanInfo->LoanAttah);
        $loanInfo->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    //add foreigncapital info
    public function addForeignCapitalBrought(Request $request)
    {
        $validator = validator($request->all(), [
            // 'foreignCapitalType' => [
            //     'required',
            //     Rule::when(
            //         fn ($input) => $input['foreignCapitalId'] == null && $input->foreignCapitalType!=1,
            //         Rule::unique(ForeignCapitalBroughtInfo::class, 'foreignCapitalType')
            //             ->where('user_id', Auth::user()->id)
            //     ),
            // ],
            'foreignCapitalType' => ['required', function ($attr, $value, $fail) {
                $unique = [
                    0, // မူလ
                ];
                if (! in_array($value, $unique)) {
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
            ForeignCapitalBroughtInfo::updateOrCreate([
                'id' => $request->foreignCapitalId,
            ], [
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'type' => $request->foreignCapitalType,
                'CapitalBroughtDateFrom' => $request->capitalFrom,
                'CapitalBroughtDateTo' => $request->capitalTo,
                'capital_brought_year' => $request->capitalYear,
                'capital_brought_month' => $request->capitalMonth,
            ]);

            $message = $request->foreignCapitalId ? 'Successfully Updated' : 'Successfully Added';

            return response()->json([
                'status' => 200,
                'message' => $message,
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
        $validator = validator($request->all(), [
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
            $transferInfo = new CapitalTransferInformation;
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
        $is_phase = $request->is_phase_construction == 1;
        $validator = validator($request->all(), [
            'conStartDate' => 'required|date',
            'conEndDate' => 'required|date|after_or_equal:conStartDate',
            'phase' => [Rule::when($is_phase, Rule::in(range(1, 5)))],
            'constructionType' => [
                Rule::in(range(0, 3)),
                Rule::when(
                    fn ($input) => collect([
                        0, // မူလ
                        1, // ပထမအကြိမ်
                        2, // ဒုတိယအကြိမ်
                    ])->contains($input->constructionType),
                    Rule::unique(ConstructionPeriodInformation::class, 'ApplyTimes')->where('user_id', Auth::user()->id)
                        ->whereNot('id', $request->id)
                        ->where('phase', $request->phase),
                ),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        }

        ConstructionPeriodInformation::updateOrCreate(['id' => $request->id], [
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
            'phase' => $is_phase ? $request->phase : null,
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

    public function getindiconstruction(ConstructionPeriodInformation $construction)
    {
        return $construction;
    }

    public function fetchConstructionInfo()
    {
        $constructionPeriod = ConstructionPeriodInformation::where('user_id', Auth::user()->id)->orderBy('phase')->orderBy('ApplyTimes')->orderBy('construction_date_to')->get();

        return response()->json([
            'constructionPeriod' => $constructionPeriod,
            'profile' => profile()->only('status', 'hasDuplicatedConstruction', 'phaseMissing'),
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
            'ultiInvest' => 'required',
            'ultiCountry' => 'required'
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

        $validator = validator($request->all(), $rules);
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
                $shareholder_id = $request->input('id');
                $shareholder = ShareTransfer::updateOrCreate([
                    'id' => $shareholder_id,
                ],[
                    'type' =>$request->input('type'),
                    'country_id' => $country,
                    'name' =>$request->input('shareHolderName'),
                    'nationality_id' =>$request->input('shareNationality'),
                    'passport' =>$request->input('sharePassport'),
                    'CompanyName' =>$request->input('shareCompanyName'),
                    'CompanyRegistrationNo' =>$request->input('shareCompanyRegNo'),
                    'CompanyRegistrationDate' =>$request->input('shareCompanyRegDate'),
                    'GovernmentName' =>$request->input('shareGovernmentName'),
                    'GovernmentAddress' =>$request->input('shareGovAddress'),
                    'qty' =>$request->input('shareQty'),
                    'rate' =>$request->input('shareRate'),
                    'ratio' =>$request->input('shareRatio'),
                    'total' =>$request->input('shareTotal'),
                    'currency_id' =>$request->input('currency'),
                    'incash' =>$request->input('incash'),
                    'inkind' =>$request->input('inkind'),
                    'loan' =>$request->input('loan'),
                    'ckltotal' =>$request->input('ckltotal1'),
                    'currency2_id' =>$request->input('currency2_id'),
                    'totalpercent' =>$request->input('totalpercent'),
                    'ultiInvest' =>$request->input('ultiInvest'),
                    'ultiCountry' =>$request->input('ultiCountry'),
                    'user_id' => Auth::user()->id,
                ]);

                $message = $shareholder_id ? 'Updated' : 'Successed';

                return response()->json([
                    'status' => 200,
                    'message' => $message,
                ]);
            }
        }
    }

    public function fetchInvestCompanyAmend()
    {
        $investComInfo = ShareTransfer::with(['nationality', 'ulticountry', 'country', 'currency'])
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
            'labourPhoto_attach' => 'max:2048',
        ]);

        if (is_null($request->labourId)) {
            // save file in folder and store name in db
            $file1 = null;
            $passport = null;
            $passportSize = null;
            if ($request->file('passport_attach')) {
                $file1 = $request->file('passport_attach');
                $upload_path1 = public_path().'/apply_labour_attach/';
                $name1 = Str::random(40).'PassportCopyAttach'.time().'.'.$file1->getClientOriginalExtension();
                $file1->move($upload_path1, $name1);
                $passport = '/apply_labour_attach/'.$name1;
                $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3).' MB';
            }
            $file4 = null;
            $labourPhoto = null;
            $labourPhotoSize = null;
            if ($request->file('labourPhoto_attach')) {
                $file4 = $request->file('labourPhoto_attach');
                $upload_path4 = public_path().'/apply_labour_attach/';
                $name4 = Str::random(40).'LabourPhotoAttach'.time().'.'.$file4->getClientOriginalExtension();
                $file4->move($upload_path4, $name4);
                $labourPhoto = '/apply_labour_attach/'.$name4;
                $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3).' MB';
            }

            $file7 = null;
            $appointed_letter = null;
            $appointed_letterSize = null;
            if ($request->file('appointed_letter')) {
                $file7 = $request->file('appointed_letter');
                $upload_path7 = public_path().'/apply_labour_attach/';
                $name7 = Str::random(40).'AppointedLetter'.time().'.'.$file7->getClientOriginalExtension();
                $file7->move($upload_path7, $name7);
                $appointed_letter = '/apply_labour_attach/'.$name7;
                $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3).' MB';
            }

            $file8 = null;
            $PledgeAllegiance = null;
            $PledgeAllegianceSize = null;
            if ($request->file('PledgeAllegianceAttach')) {
                $file8 = $request->file('PledgeAllegianceAttach');
                $upload_path8 = public_path().'/pledge_of_allegiance_attach/';
                $name8 = Str::random(40).'PledgeAllegiance'.time().'.'.$file8->getClientOriginalExtension();
                $file8->move($upload_path8, $name8);
                $PledgeAllegiance = '/pledge_of_allegiance_attach/'.$name8;
                $PledgeAllegianceSize = number_format(File::size(public_path($PledgeAllegiance)) / 1048576, 3).' MB';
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
                $filePath1 = public_path().$appointedLabour->PassportCopyAttach;
                File::delete($filePath1);
                $file1 = $request->file('passport_attach');
                $upload_path1 = public_path().'/apply_labour_attach/';
                $name1 = Str::random(40).'PassportCopyAttach'.time().'.'.$file1->getClientOriginalExtension();
                $file1->move($upload_path1, $name1);
                $passport = '/apply_labour_attach/'.$name1;
                $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3).' MB';
            } else {
                $passport = $appointedLabour->PassportCopyAttach;
                $passportSize = $appointedLabour->PassportCopyFileSize;
            }
            if ($request->hasfile('labourPhoto_attach')) {
                $filePath5 = public_path().$appointedLabour->LabourPhotoAttach;
                File::delete($filePath5);

                $file5 = $request->file('labourPhoto_attach');
                $upload_path5 = public_path().'/apply_labour_attach/';
                $name5 = Str::random(40).'LabourPhotoAttach'.time().'.'.$file5->getClientOriginalExtension();
                $file5->move($upload_path5, $name5);
                $labourPhoto = '/apply_labour_attach/'.$name5;
                $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3).' MB';
            } else {
                $labourPhoto = $appointedLabour->LabourPhotoAttach;
                $labourPhotoSize = $appointedLabour->LabourPhotoFileSize;
            }

            if ($request->hasfile('appointed_letter')) {
                $filePath1 = public_path().$appointedLabour->MICPermitAttach;
                File::delete($filePath1);

                $file3 = $request->file('appointed_letter');
                $upload_path3 = public_path().'/apply_labour_attach/';
                $name3 = Str::random(40).'AppointedAttach'.time().'.'.$file3->getClientOriginalExtension();
                $file3->move($upload_path3, $name3);
                $appointed_letter = '/apply_labour_attach/'.$name3;
                $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3).' MB';
            } else {
                $appointed_letter = $appointedLabour->MICPermitAttach;
                $appointed_letterSize = $appointedLabour->MICPermitFileSize;
            }

            if ($request->hasfile('PledgeAllegianceAttach')) {
                $filePath4 = public_path().$appointedLabour->PledgeAllegianceAttach;
                File::delete($filePath4);

                $file4 = $request->file('PledgeAllegianceAttach');
                $upload_path4 = public_path().'/pledge_of_allegiance_attach/';
                $name4 = Str::random(40).'PledgeAllegiance'.time().'.'.$file4->getClientOriginalExtension();
                $file4->move($upload_path4, $name4);
                $PledgeAllegiance = '/pledge_of_allegiance_attach/'.$name4;
                $PledgeAllegianceSize = number_format(File::size(public_path($PledgeAllegiance)) / 1048576, 3).' MB';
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
            if (isset($descs[$m->id]) && ! isset($files[$m->id])) {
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
            'message' => ($request->labourId ? 'Update ' : '').'Success',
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
