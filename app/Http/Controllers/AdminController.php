<?php

namespace App\Http\Controllers;

use App\Exports\AdminEducationReport;
use DateTime;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Admin;
use App\Models\Region;
use App\Models\Remark;
use App\Models\Country;
use App\Models\Invoice;
use App\Models\Profile;
use App\Models\Section;
use App\Models\Currency;
use App\Models\District;
use App\Models\LandType;
use App\Models\Position;
use App\Models\Township;
use App\Models\OwnerType;
use App\Models\Attachment;
use App\Models\ItemAttach;
use App\Models\PermitLand;
use App\Models\AskQuestion;
use App\Models\CompanyType;
use App\Models\MachineType;
use App\Models\Nationality;
use App\Models\Shareholder;
use Illuminate\Support\Str;
use App\Models\BusinessZone;
use App\Models\LoanApproval;
use App\Models\ProposalLand;
use Illuminate\Http\Request;
use App\Models\ActualProduct;
use App\Models\ActualService;
use App\Models\ApplyItemData;
use App\Models\CompanyStatus;
use App\Models\ExportCountry;
use App\Models\PermitLandNew;
use App\Models\PermitLandOld;
use App\Models\ProfileRemark;
use App\Models\ShareTransfer;
use App\Models\StayExtension;
use App\Models\YearlyProduct;
use App\Models\MICInformation;
use App\Models\ProfitTransfer;
use App\Models\ProposalAmount;
use App\Models\AmendAttachment;
use App\Models\AmendBalanceAmt;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\DirectorProfile;
use App\Models\LoanInformation;
use App\Models\ProposalCapital;
use App\Models\SendBackHistory;
use App\Models\SpecificProduct;
use App\Models\AppTypeChecklist;
use App\Models\BusinessActivity;
use App\Models\CompanyAmendment;
use App\Models\DrawbackTIExport;
use App\Models\FormOfInvestment;
use App\Models\MicApproveLetter;
use App\Models\NotesheetHistory;
use App\Models\ProposalEmployee;
use App\Models\ProposalLandArea;
use App\Models\RemarkAttachment;
use App\Models\AppDetailRawAmend;
use App\Models\BudgetInformation;
use App\Models\InvestorAmendment;
use App\Models\ProposalInvPeriod;
use App\Models\ProposalLandLease;
use App\Models\SelectedChecklist;
use App\Models\SaleRatioAmendment;
use Illuminate\Support\Facades\DB;
use App\Models\ApprovedProposalRaw;
use App\Models\BuildingInformation;
use App\Models\InvoiceAmendHistory;
use App\Models\LoanApprovalHistory;
use App\Models\MachineAmendHistory;
use App\Models\ProductAmendHistory;
use App\Models\ReplyLetterReceiver;
use App\Models\ApplicationDetailRaw;
use App\Models\InvestmentPlanChange;
use App\Models\OtherProposalCapital;
use App\Models\ProfileRemarkHistory;
use App\Models\ShareTransferHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\AppDetailProductAmend;
use App\Models\LabourIncreaseOpening;
use App\Models\PermitEndorsementType;
use App\Models\QuarterlyPeriodReport;
use App\Models\AffiliateInvestCompany;
use App\Models\AppDetailAmendContract;
use App\Models\AppointedLabourOpening;
use App\Models\ParentCompanyAmendment;
use App\Models\ProposalRawEditHistory;
use App\Models\SpecificProductHistory;
use App\Models\AppDetailCommercialDate;
use App\Models\AppDetailStopEnterprise;
use App\Models\ApplicationDetailLabour;
use App\Models\ApprovedProposalMachine;
use App\Models\CompanyAmendmentHistory;
use App\Models\ConstructionPeriodRenew;
use App\Models\ForeignCurrencyTransfer;
use App\Models\InvestmentCapitalChange;
use App\Models\InvestmentFormAmendment;
use App\Models\ProductSaleRatioHistory;
use App\Models\AppDetailRawAmendHistory;
use App\Models\ApplicationDetailMachine;
use App\Models\ChangeBuildingofLocation;
use App\Models\ConstructionPeriodExtend;
use App\Models\InvestorAmendmentHistory;
use App\Models\LandLeaseContractHistory;
use App\Models\ProfileAttachDescription;
use RealRashid\SweetAlert\Facades\Alert;
use App\Exports\AdminForeignLabourExport;
use App\Exports\AdminProfileReport;
use App\Exports\AdminResignReport;
use App\Exports\ExistingForeignLabourExport;
use App\Exports\ApproveExport;
use App\Exports\FilingHistoryExport;
use App\Exports\ForeignLabourExport;
use App\Exports\NewCaseExport;
use App\Exports\ProfileForeignLabourAdminExport;
use App\Exports\RejectExport;
use App\Mail\ApproveMail;
use App\Mail\RejectMail;
use App\Models\AppDetailAnnualRawBalance;
use App\Models\AppDetailAnnualRawProduct;
use App\Models\ForeignCapitalBroughtInfo;
use App\Models\OtherInvestmentPlanChange;
use App\Models\SaleRatioAmendmentHistory;
use App\Models\AppDetailIncreaseInvPeriod;
use App\Models\AppDetailLandLeaseContract;
use App\Models\CapitalTransferInformation;
use App\Models\ProposalMachineEditHistory;
use App\Models\TypeofBusinessAmendHistory;
use App\Models\AppDetailItemInvoiceHistory;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\ApplicationDetailDrawbackTI;
use App\Models\ApplicationDetailInitialRaw;
use App\Models\ApprovedProposalItemHistory;
use App\Models\ChangeBusinessSystemHistory;
use App\Models\ForeignCapitalBroughtExtend;
use App\Models\FundRepatriationInformation;
use App\Models\InvestmentPlanChangeHistory;
use App\Models\AppDetailChangeLocationofInv;
use App\Models\AppDetailTypeofBusinessAmend;
use App\Models\AppDetailChangeBusinessSystem;
use App\Models\ApplicationDetailInvoiceAmend;
use App\Models\ApplicationDetailMachineAmend;
use App\Models\ConstructionPeriodInformation;
use App\Models\IncreaseInvPeriodAmendHistory;
use App\Models\ParentCompanyAmendmentHistory;
use App\Models\ConstructionPeriodRenewHistory;
use App\Models\InvestmentCapitalChangeHistory;
use App\Models\InvestmentFormAmendmentHistory;
use App\Models\ApplicationDetailAnnualRawForm6;
use App\Models\ApplicationDetailLabourIncrease;
use App\Models\ChangeLocationofInvAmendHistory;
use App\Models\ConstructionPeriodExtendHistory;
use App\Models\AppDetailProductAmendIncreaseRaw;
use App\Models\ApplicationDetailReturnAndRepair;
use App\Models\BusinessSector;
use App\Models\CustomRemark;
use App\Models\Education;
use App\Models\OtherInvestmentPlanChangeHistory;
use App\Models\ForeignCapitalBroughtExtendHistory;
use App\Models\FormRankManagement;
use App\Models\IncomeTaxFreePeriod;
use App\Models\ProfileAttatchment;
use App\Models\ProfileConditionRemark;
use App\Models\Status;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        // $this->middleware(['auth:admin','superadmin']);
    }

    public function notificationQuery($status){
        $sections = Section::all();
        $section = collect(Auth::user()->sections);
        // $admin_id = Auth::user()->id;
        return DB::table('application_types')
                ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', $status)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->count();
    }

    public function notificationCount(){
        $section = collect(Auth::user()->sections);
        $admin_id = Auth::user()->id;
        $all_cases = DB::table('application_heads')
                    ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                    ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                    ->join('sections', 'application_types.section_id', '=', 'sections.id')
                    ->join('status', 'application_heads.status_id', '=', 'status.id')
                    ->leftjoin('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                    ->leftjoin('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                    ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                    ->whereNotNull('application_heads.status_id')
                    ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                        return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                    })
                    ->when(auth()->user()->permitType_id == 1 || auth()->user()->permitType_id == 2, function($q){
                        return $q->whereIn('application_heads.permitType_id', [1, 2]);
                    })->count();
        if (Auth::user()->sections->isEmpty()) {
            $newcase = ApplicationHead::where('status_id', 1)->count();
            $assign = ApplicationHead::where('status_id', 2)->count();
            $inprocess = ApplicationHead::where('status_id', 3)->count();
            $approve = ApplicationHead::where('status_id', 9)->count();
            $reject = ApplicationHead::where('status_id', 8)->count();
            $sendback = ApplicationHead::where('status_id', 7)->count();

            $inbox = DB::table('remarks')
                ->join('application_heads', 'remarks.applicationHead_id', '=', 'application_heads.id')
                ->where([
                    ['remarks.toAdmin_id', '=', $admin_id],
                    ['application_heads.status_id', '>=', 3],
                    ['application_heads.status_id', '<=', 6],
                    ['remarks.SubmittedStatus', '0'],
                ])->count();

            $outbox = DB::table('remarks')
                ->join('application_heads', 'remarks.applicationHead_id', '=', 'application_heads.id')
                ->where([
                    ['remarks.toAdmin_id', '=', $admin_id],
                    ['application_heads.status_id', '>=', 3],
                    ['application_heads.status_id', '<=', 5],
                    ['remarks.SubmittedStatus', '0'],
                ])->count();
        }else{
            $newcase = $this->notificationQuery(1);
            $inprocess = $this->notificationQuery(3);
            $sendback = $this->notificationQuery(7);
            $approve = $this->notificationQuery(9);
            $reject = $this->notificationQuery(8);

            $assign1 = DB::table('application_types')
                ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', 2)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where('application_heads.caseOfficer_id', '=', $admin_id)
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();
            $assign2 = DB::table('application_types')
                ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', 2)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where('application_heads.caseAssignOfficer_id', '=', $admin_id)
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();

            $assign = $assign1 + $assign2;

            $inbox1 = DB::table('remarks')
                ->join('application_heads', 'remarks.applicationHead_id', '=', 'application_heads.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where([
                    ['remarks.toAdmin_id', '=', $admin_id],
                    ['application_heads.status_id', '>=', 3],
                    ['application_heads.status_id', '<=', 6],
                    ['remarks.SubmittedStatus', '0'],
                ])
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();

            $inbox2 = DB::table('application_heads')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', '=', 10)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where('application_heads.caseOfficer_id', '=', $admin_id)
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();

            $inbox = $inbox1 + $inbox2;

            $outbox = DB::table('application_heads')
                ->join('remarks', 'application_heads.id', '=', 'remarks.applicationHead_id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where([
                    ['remarks.fromAdmin_id', '=', $admin_id],
                    ['application_heads.status_id', '>=', 3],
                    ['application_heads.status_id', '<=', 5],
                ]);
                // ->whereIn('application_types.section_id', $section->pluck('id')->all())
                // ->count();

            if (! Auth::user()->sections->isEmpty()) {
                $outbox->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }
            $outbox = $outbox->count();
        }

        $newcase = $newcase !=0 ? $newcase :'';
        $assign = $assign !=0 ? $assign :'';
        $inbox = $inbox !=0 ? $inbox :'';
        $outbox = $outbox !=0 ? $outbox :'';
        $inprocess = $inprocess !=0 ? $inprocess :'';
        $approve = $approve !=0 ? $approve :'';
        $reject = $reject !=0 ? $reject :'';
        $sendback = $sendback !=0 ? $sendback :'';
        $all_users = User::count();
        return response()->json([
            'all_cases' => $all_cases,
            'newcase'=>$newcase,
            'assign'=>$assign,
            'inbox'=>$inbox,
            'outbox'=>$outbox,
            'inprocess'=>$inprocess,
            'approve'=>$approve,
            'reject'=>$reject,
            'sendback'=>$sendback,
            'all_users' => $all_users,
        ]);
    }

    public function dashboard()
    {
        $section = collect(Auth::user()->sections);
        if (Auth::user()->sections->isEmpty()) {
            $newcase = ApplicationHead::where('status_id', 1)->count();
            $inprocess = ApplicationHead::where('status_id', 3)->count();
            $approve = ApplicationHead::where('status_id', 9)->count();
            $reject = ApplicationHead::where('status_id', 8)->count();
        // dd($newcase);
        } else {
            $newcase = DB::table('application_types')
                ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', 1)
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();
            $inprocess = DB::table('application_types')
                ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', 3)
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();
            $approve = DB::table('application_types')
                ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', 9)
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();
            $reject = DB::table('application_types')
                ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->where('application_heads.status_id', 8)
                ->whereIn('application_types.section_id', $section->pluck('id')->all())->count();
        }
        $labourNewCase = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 1)
            ->where('application_types.section_id', 2)->count();
        $labourInprocess = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', '<>', 8)
            ->where('application_heads.status_id', '<>', 9)
            ->where('application_types.section_id', 2)->count();
        $labourApprove = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 9)
            ->where('application_types.section_id', 2)->count();
        $labourReject = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 8)
            ->where('application_types.section_id', 2)->count();
        $itemNewCase = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 1)
            ->where('application_types.section_id', 3)->count();
        $itemInprocess = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', '<>', 8)
            ->where('application_heads.status_id', '<>', 9)
            ->where('application_types.section_id', 3)->count();
        $itemApprove = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 9)
            ->where('application_types.section_id', 3)->count();
        $itemReject = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 8)
            ->where('application_types.section_id', 3)->count();
        $financeNewCase = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 1)
            ->where('application_types.section_id', 4)->count();
        $financeInprocess = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', '<>', 8)
            ->where('application_heads.status_id', '<>', 9)
            ->where('application_types.section_id', 4)->count();
        $financeApprove = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 9)
            ->where('application_types.section_id', 4)->count();
        $financeReject = DB::table('application_types')
            ->join('application_heads', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->where('application_heads.status_id', 8)
            ->where('application_types.section_id', 4)->count();

        return view('admin.dashboard', compact('newcase', 'inprocess', 'approve', 'reject', 'labourInprocess', 'labourApprove', 'labourReject', 'itemInprocess', 'itemApprove', 'itemReject', 'financeInprocess', 'financeApprove', 'financeReject', 'labourNewCase', 'itemNewCase', 'financeNewCase'));
    }
    public function relatedAssign(Request $request){
        $id = $request->id;
        $sections = Section::all();
        $admin_id = Auth::user()->id;
        $section = collect(Auth::user()->sections);

        if($id == 0){
            $heads1 = $this->appAssignQuery(1);//assigned to other
            $heads2 = $this->appAssignQuery(2);// assinged by other

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads1->whereIn('application_heads.section_id', $section->pluck('id')->all());
                $heads2->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }
            $app_head_assign1 = $heads1->orderBy('created_at', 'desc')->get();
            $app_head_assign2 = $heads2->orderBy('created_at', 'desc')->get();
            // dd($app_head_assign1);
            $app_head_assign = [...$app_head_assign1,...$app_head_assign2];
            return compact('app_head_assign');

        }else{
            if($id == 1){//assigned to other - can check to applicationSend() function
                $heads = $this->appAssignQuery(1);
            }else{ // assigned by other
                $heads = $this->appAssignQuery(2);
            }
                // ->where('application_heads.caseOfficer_id', '=', $admin_id);
            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $app_head_assign = $heads->orderBy('created_at', 'desc')->get();
            return compact('app_head_assign');
        }
    }

    // show application form
    public function showApplication($id)
    {
        $sections = Section::all();
        $admin_id = Auth::user()->id;
        $section = collect(Auth::user()->sections);
        $application_heads = [];
        // new case
        if ($id == 0) {
            //dd(Auth::user()->rank->IsCaseAssignmentOfficer);
            if (Auth::user()->rank->IsCaseAssignmentOfficer == 1) {
                $heads = DB::table('application_heads')
                    ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                    ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                    ->join('sections', 'application_types.section_id', '=', 'sections.id')
                    ->join('status', 'application_heads.status_id', '=', 'status.id')
                    ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name')
                    ->where('application_heads.status_id', 1)
                    // ->when(auth()->user()->permitType_id == 1 || auth()->user()->permitType_id == 2, function($q){
                    //     return $q->whereIn('application_heads.permitType_id', [1, 2, 16, 13]);
                    // })
                    ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                        return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                    });

                // AD, DD, SO, DSO with section
                if (! Auth::user()->sections->isEmpty()) {
                    $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
                }

                $application_heads = $heads->orderBy('created_at', 'desc')
                    ->get();
            }
            return view('admin.showApplication', compact('application_heads', 'id'));
        }

        // inbox
        elseif ($id == 1) {
            $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 2)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where('application_heads.caseOfficer_id', '=', $admin_id);

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $app_head_assign = $heads->orderBy('created_at', 'desc')
                ->get();
            //dd($app_head_assign);

            $heads = DB::table('remarks')
                ->join('application_heads', 'remarks.applicationHead_id', '=', 'application_heads.id')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'a1.id', '=', 'remarks.fromAdmin_id')
                ->join('admins as a2', 'application_heads.caseOfficer_id', '=', 'a2.id')
                ->join('admins as a3', 'application_heads.caseAssignOfficer_id', '=', 'a3.id')
                ->select('remarks.*', 'a1.UserName', 'a2.UserName as caseofficer', 'a3.UserName as caseAssignOfficer', 'profiles.CompanyName', 'application_heads.ReferenceID', 'application_heads.FirstApplyDate', 'status.name', 'application_heads.subject', 'sections.SectionName', 'application_heads.id', 'application_heads.applicationType_id')
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where([
                    ['remarks.toAdmin_id', '=', $admin_id],
                    ['application_heads.status_id', '>=', 3],
                    ['application_heads.status_id', '<=', 6],
                    ['remarks.SubmittedStatus', '0'],
                ]);
            // SELECT * FROM `application_heads` AS h JOIN ( select r.* from remarks as r where r.toAdmin_id = 2 and r.id in (SELECT max(id) FROM remarks GROUP BY applicationHead_id )) AS x ON h.id = x.applicationHead_id;

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $section->pluck('id')[0] != 1 ? $heads->whereIn('application_heads.section_id', $section->pluck('id')->all()) : $heads->get();
            }

            $app_head_inprocess = $heads->orderBy('created_at', 'desc')
                ->get();
            //dd($app_head_inprocess);

            $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 10)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where('application_heads.caseOfficer_id', '=', $admin_id);

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $app_head_reapply = $heads->orderBy('created_at', 'desc')
                ->get();

            return view('admin.showApplication', compact('app_head_assign', 'app_head_inprocess', 'app_head_reapply', 'id'));
        }

        // outbox
        elseif ($id == 3) {
            $heads = DB::table('application_heads')
                ->join('remarks', 'application_heads.id', '=', 'remarks.applicationHead_id')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'status.name', 'sections.SectionName', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id)
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                })
                ->where([
                    ['remarks.fromAdmin_id', '=', $admin_id],
                    ['application_heads.status_id', '>=', 3],
                    ['application_heads.status_id', '<=', 5],
                ]);

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $section->pluck('id')[0] != 1 ? $heads->whereIn('application_heads.section_id', $section->pluck('id')->all()) : $heads->get();
            }

            $application_heads = $heads->distinct()
                ->orderby('created_at', 'desc')
                ->get();

            return view('admin.showApplication', compact('application_heads', 'id'));
        }

        // inprocess
        elseif ($id == 4) {
            $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 3)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                });

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $application_heads = $heads->orderBy('created_at', 'desc')
                ->get();

            return view('admin.showApplication', compact('application_heads', 'id'));
        }

        // rejected
        elseif ($id == 5) {
            $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 8)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                });

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $application_heads = $heads->orderBy('created_at', 'desc')
                ->get();

            return view('admin.showApplication', compact('application_heads', 'id'));
        }

        // approved
        elseif ($id == 6) {
            $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 9)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                });

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $application_heads = $heads->orderBy('created_at', 'desc')
                ->get();

            return view('admin.showApplication', compact('application_heads', 'id'));
        }

        // send back
        elseif ($id == 7) {
            //dd($app_head_assign);

            $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 7)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                });

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $application_heads = $heads->orderBy('created_at', 'desc')
                ->get();

            return view('admin.showApplication', compact('application_heads', 'id'));
        }

        //payment
        elseif ($id == 11) {
            $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 11)
                ->orWhere('application_heads.status_id', '=', 12)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                });

            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $application_heads = $heads->orderBy('created_at', 'desc')
                ->get();

            return view('admin.showApplication', compact('application_heads', 'id'));
        }
        //filing history
        elseif($id == 8){
            $status = 'all';
            $startDate = null;
            $endDate = null;
            $heads = DB::table('application_heads')
            ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
            ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->join('sections', 'application_types.section_id', '=', 'sections.id')
            ->join('status', 'application_heads.status_id', '=', 'status.id')
            ->leftjoin('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
            ->leftjoin('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
            ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
            ->whereNotNull('application_heads.status_id')
            // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
            ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
            })
            ->when(auth()->user()->permitType_id == 1 || auth()->user()->permitType_id == 2, function($q){
                return $q->whereIn('application_heads.permitType_id', [1, 2]);
            });

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $application_heads = $heads->orderBy('created_at', 'desc')
                ->get();
            $status_lists = DB::table('status')->whereIn('id', [1, 2, 3, 6, 7, 8, 9, 10])->get();
            return view('admin.showApplication', compact('application_heads', 'id', 'status', 'startDate', 'endDate', 'status_lists'));
        }
        //report
        elseif ($id == 9) {
            $i = 1;
            $reports = [
                '1' => 'Foreign Labour Information Report',
                '2' => 'Resign Report',
                '3' => 'Education Report',
                '4' => 'Company Profile Registration Report',
                '5' => 'Existing Foreign Labour Information Report'
            ];
            return view('admin.showAdminReport', compact('i', 'reports', 'id'));
        }
        // assign
        elseif ($id == 2) {

            $heads1 = $this->appAssignQuery(1);//assigned to other
            $heads2 = $this->appAssignQuery(2);// assinged by other

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads1->whereIn('application_heads.section_id', $section->pluck('id'));
                $heads2->whereIn('application_heads.section_id', $section->pluck('id'));
            }
            $app_head_assign1 = $heads1->orderBy('created_at', 'desc')->get();
            $app_head_assign2 = $heads2->orderBy('created_at', 'desc')->get();
            $app_head_assign = [...$app_head_assign1,...$app_head_assign2];

            // $app_head_assign = $heads->orderBy('created_at', 'desc')
            //     ->paginate(20);
            //dd($app_head_assign);
            return view('admin.showApplication', compact('app_head_assign', 'id'));
        }
        //registerd_users
        elseif ($id == 10) {
            $users = User::where('approve', false)->get();
            $approved_users = User::where('approve', 1)->count();
            $registered_users = User::where('approve', 0)->count();
            $status = 'registered';
            return view('admin.showApplication', compact('users', 'id', 'approved_users', 'registered_users', 'status'));
        }
    }

    public function new_case_excel(Request $request){
        $sections = Section::all();
        $admin_id = Auth::user()->id;
        $section = collect(Auth::user()->sections);
        $application_heads = [];
        $heads = DB::table('application_heads')
            ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
            ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->join('sections', 'application_types.section_id', '=', 'sections.id')
            ->join('status', 'application_heads.status_id', '=', 'status.id')
            ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name')
            ->where('application_heads.status_id', 1)
            ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
            });

        // AD, DD, SO, DSO with section
        if (! Auth::user()->sections->isEmpty()) {
            $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
        }
        $application_heads = $heads->orderBy('created_at', 'desc')->get();
        return Excel::download(new NewCaseExport($application_heads),'new-case-report.xlsx');
    }
    public function approve_excel()
    {
        $section = collect(Auth::user()->sections);
        $heads = DB::table('application_heads')
            ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
            ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->join('sections', 'application_types.section_id', '=', 'sections.id')
            ->join('status', 'application_heads.status_id', '=', 'status.id')
            ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
            ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
            ->select(
                'application_heads.*',
                'profiles.CompanyName',
                'sections.SectionName',
                'status.name as status_name',
                'a1.UserName as caseofficer',
                'a2.UserName as caseAssignOfficer'
            )
            ->where('application_heads.status_id', '=', 9)
            ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function ($q) {
                return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
            });

        if (!$section->isEmpty()) {
            $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
        }

    
        $application_heads = $heads->orderBy('application_heads.created_at', 'desc')->get();
        return Excel::download(new ApproveExport($application_heads), 'approve-report.xlsx');
    }

    public function reject_excel()
    {
        // Fetch the data with the provided query
        $heads = DB::table('application_heads')
            ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
            ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->join('sections', 'application_types.section_id', '=', 'sections.id')
            ->join('status', 'application_heads.status_id', '=', 'status.id')
            ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
            ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
            ->select(
                'application_heads.*', 
                'profiles.CompanyName', 
                'sections.SectionName', 
                'status.name', 
                'a1.UserName as caseofficer', 
                'a2.UserName as caseAssignOfficer'
            )
            ->where('application_heads.status_id', '=', 8)
            ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q) {
                return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
            });

        // Filter by user's sections if applicable
        if (!auth()->user()->sections->isEmpty()) {
            $heads->whereIn('application_heads.section_id', auth()->user()->sections->pluck('id')->all());
        }
        $application_heads = $heads->orderBy('created_at', 'desc')->get();
        return Excel::download(new RejectExport($application_heads), 'reject-report.xlsx');
    }
    public function appAssignQuery($id){
        $admin_id = Auth::user()->id;
        $heads = DB::table('application_heads')
                ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                ->join('sections', 'application_types.section_id', '=', 'sections.id')
                ->join('status', 'application_heads.status_id', '=', 'status.id')
                ->join('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
                ->join('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
                ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
                ->where('application_heads.status_id', '=', 2)
                // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
                ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
                    return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
                });
                // ->where('application_heads.caseOfficer_id', '=', $admin_id);
        if($id == 1){
            return $heads->where('application_heads.caseAssignOfficer_id', '=', $admin_id);
        }else{
            return $heads->where('application_heads.caseOfficer_id', '=', $admin_id);
        }
    }
    public function showAdminReport($key){
        $i = 1;
        // Foreign Labour Information Report is key 1
        // dd($initial);
        if ($key == 1) {
            $countries = Country::all();
            $nationalities = Nationality::all();
            $businessTypes = BusinessActivity::all();
            $sectors = BusinessSector::all();
            $regions = Region::all();

            $startDate = null;
            $endDate = null;
            // $search = '';
            $data = $this->reportZeroQuery($startDate,$endDate,'','','','','','');
            $companies = $data['companies'];
            $proposal_local_labours = $data['proposal_local_labours'];
            $proposal_foreign_labours = $data['proposal_foreign_labours'];
            $actual_local_labours = $data['actual_local_labours'];
            $actual_foreign_labours = $data['actual_foreign_labours'];
            return view('admin.adminForeignLabourReport', compact('companies', 'i', 'proposal_local_labours',
                'proposal_foreign_labours', 'actual_local_labours', 'actual_foreign_labours', 'key','countries','nationalities',
                'businessTypes','sectors','regions'
            ));
            //Existing Labour Information Report $key is 5
        } else if ($key == 5) {
            $i = 1;
            $appointedEmployee = AppointedLabourOpening::where('finish', 'no')->where('ResignStatus', 'no')->get();
            $BO16_application_head_ids = ApplicationHead::where('applicationType_id', 1)->where('section_id', 2)->where('status_id', 9)->pluck('id');
            $BO16_approved_labours =ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)->where('ResignStatus', 'no')->get();
            return view('admin.reports.existingForeignLabourReport', compact('appointedEmployee', 'i', 'BO16_approved_labours', 'key'));
        }
        // Resign Report is key 2
        else if ($key == 2){
            // table from re-register
            $resign1 = DB::table('appointed_labour_openings as alo')
                // ->select('*')
                ->selectRaw('
                    p.CompanyName,
                    p.PermitNo,
                    p.PermitDate,
                    alo.LabourName,
                    NationalityName,
                    PassportNo,
                    PositionName,
                    StartWorkingDate,
                    EndWorkingDate,
                    alo.ApproveLetterNo as approvedLetterNo,
                    alo.ApproveDate as approvedDate,
                    StayExtensionTime,
                    StayExpireDate as stayExpireDate,
                    CompanyResignDate,
                    departure_date,
                    alo.id as resignId,
                    ? as tbl
                ',['openingLabour'])
                ->join('profiles as p','p.id','=','alo.profile_id')
                ->join('nationalities as n','n.id','=','alo.nationality_id')
                ->join('positions as pst','pst.id','=','alo.position_id')
                ->where('ResignStatus','yes')
                ->get()
            ;
            // table from applyForms
            $resign2 = DB::table('application_detail_labours as adl')->selectRaw('
                    p.CompanyName,
                    p.PermitNo,
                    p.PermitDate,
                    adl.LabourName,
                    NationalityName,
                    PassportNo,
                    PositionName,
                    StartWorkingDate,
                    EndWorkingDate,
                    ah.ApprovedLetterNo as approvedLetterNo,
                    ah.ApprovedDate as approvedDate,
                    StayExtensionTime,
                    StayExpireDate as stayExpireDate,
                    CompanyResignDate,
                    departure_date,
                    adl.id as resignId,
                    ? as tbl
                ',['detailLabour'])
                ->join('application_heads as ah','ah.id','=','adl.applicationHead_id')
                ->join('profiles as p','p.id','=','ah.profile_id')
                ->join('nationalities as n','n.id','=','adl.nationality_id')
                ->join('positions as pst','pst.id','=','adl.position_id')
                ->where('ResignStatus','yes')
                ->get()
            ;
            $startDate = '';
            $endDate = '';
            $resignSearch = '';

            $resigns = [...$resign1,...$resign2];
            // dd($resigns);
            return view('admin.reports.adminResignReport',compact('resigns','startDate','endDate','key','resignSearch'));
        }
        // Education Report is key 3
        else if($key == 3){

            $educationLabour = DB::select('select a.edubackground, a.total, b.edu_total
                from
                (
                select b.edubackground, count(b.edubackground) total
                from application_heads h join application_detail_labours d
                on h.id = d.applicationHead_id
                join education e
                on d.id = e.labourDetail_id
                join education_backgrounds b
                on b.id = e.education_background_id
                where h.status_id = 1
                group by b.edubackground
                ) as a
                left join
                (
                select b.edubackground, count(b.edubackground) edu_total
                from application_heads h join application_detail_labours d
                on h.id = d.applicationHead_id
                join education e
                on d.id = e.labourDetail_id
                join education_backgrounds b
                on b.id = e.education_background_id
                join profiles p
                on p.id = h.profile_id
                where h.status_id = 1
                and p.business_sector_id = 12
                group by b.edubackground
                ) as b
                on a.edubackground = b.edubackground
            ');

            // dd($educationLabour);

            $startDate = '';
            $endDate = '';
            return view('admin.reports.adminEducationReport',compact('startDate','endDate','key','educationLabour'));
        }
        // Company Profile Registration Report is key 4
        else if ($key == 4) {
            $startDate = null;
            $endDate = null;
            $profiles = Profile::query()->where(function ($query) {
                    $query->whereIn('status', [0, 3])
                          ->whereNotNull('remark')
                          ->orWhereIn('status', [1, 2, 6, 4, 5, 7]);
            })->orderBy('apply_date','desc')->get();
            return view('admin.reports.adminProfileReport',compact('profiles', 'key', 'startDate', 'endDate'));
        }
    }
    public function adminResignSearch(Request $request){
        $key = 2;
        $startDate = request()->startDate;
        $endDate = request()->endDate;
        $resignSearch = request()->resignSearch;

        $resigns = $this->resignQuery($startDate,$endDate,$resignSearch);
        return view('admin.reports.adminResignReport',compact('resigns','startDate','endDate','key','resignSearch'));
    }
    public function adminEducationSearch(Request $request){
        $key =3;
        $startDate = request()->startDate;
        $endDate = request()->endDate;
        $educationLabour = $this->educationQuery($startDate,$endDate);
        return view('admin.reports.adminEducationReport',compact('educationLabour','startDate','endDate','key'));

    }

    public function adminProfileSearch(Request $request){
        $key = 4;
        $startDate = $request->startDate;
        $endDate = $request->endDate;
        $profiles = $this->companyProfileRegistrationQuery($startDate, $endDate);
        return view('admin.reports.adminProfileReport',compact('profiles','startDate','endDate','key'));
    }

    public function adminProfileRegChartFetch(Request $request)
    {
        $dateType = $request->date_type;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        switch ($dateType) {
            case 'month':
                $selectStatement = 'DATE_FORMAT(apply_date, "%Y-%m") as period, COUNT(*) as count';
                break;
            case 'year':
                $selectStatement = 'YEAR(apply_date) as period, COUNT(*) as count';
                break;
            default:
                $selectStatement = 'DATE(apply_date) as period, COUNT(*) as count';
                break;
        }

        $profiles = Profile::query()
            ->selectRaw($selectStatement)
            ->where(function ($query) {
                $query->whereIn('status', [0, 3])
                    ->whereNotNull('remark')
                    ->orWhereIn('status', [1, 2, 6, 4, 5, 7]);
            })
            ->whereNotNull('apply_date')
            ->when($start_date, function($query, $value) {
                $query->whereDate('apply_date', '>=', $value);
            })
            ->when($end_date, function($query, $value) {
                $query->whereDate('apply_date', '<=', $value);
            })
            ->groupBy('period')
            ->orderBy('period', 'asc')
            ->get();

        return response()->json(['data' => $profiles]);
    }

    public function profile_foreign_labour_excel(Request $request, $profile_id){
        $appointedEmployee = AppointedLabourOpening::where('profile_id', $profile_id)->where('finish', 'no')->get();
        $BO16_application_head_ids = ApplicationHead::where('profile_id', $profile_id)->where('applicationType_id', 1)->where('section_id', 2)->where('status_id', 9)->pluck('id');
        $BO16_approved_labours =ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)->get();
        return Excel::download(new ProfileForeignLabourAdminExport($appointedEmployee, $BO16_approved_labours),'profile-foreign-labour-report.xlsx');
    }

    public function exportReport($key, Request $request){
        if($key == 1){
            $report_no = $request->report_no;
            // dd($request->all());
            if($report_no != 0){
                list($year,$month) = explode("-", $request->year_month);
            }

            if($report_no == 0){

                $startDate = $request->fromDate;
                $endDate = $request->toDate;
                $approveStartDate = $request->approveFromDate;
                $approveEndDate = $request->approveToDate;
                $search = $request->search;

                $country_id = $request->country_id;
                $sector_id = $request->sector_id;
                $nationality_id = $request->nationality_id;
                $zone_id = $request->zone_id;
                $businessType_id = $request->businessType_id;

                $year = '';
                $month = '';
                $columns = $request->columns;
                // dd($columns);
                $data = $this->reportZeroQuery($startDate,$endDate,$country_id,$sector_id,$nationality_id,$zone_id,$businessType_id,$search, $approveStartDate, $approveEndDate);
                return Excel::download(new AdminForeignLabourExport($year,$month,$report_no,$data,$columns),'admin-foreign-labour.xlsx');
            }
            if($report_no == 1){
                $data = $this->reportOneQuery($year,$month);
                $month_abbr = $this->convertMonthToAbbreviation($month,0);
                return Excel::download(new AdminForeignLabourExport(
                    $year,
                    $month_abbr,
                    $report_no,
                    $data,
                    '' //custom header need only on report no 0
                ),'general.xlsx');
            }
            if($report_no == 2){
                $data = $this->reportTwoQuery($year,$month);
                $month_abbr = $this->convertMonthToAbbreviation($month,0);
                return Excel::download(new AdminForeignLabourExport(
                    $year,
                    $month_abbr,
                    $report_no,
                    $data,
                    '' //custom header need only on report no 0
                ),'natinality.xlsx');
            }
            if($report_no == 3){
                $data = $this->reportThreeQuery($year,$month);
                $month_abbr = $this->convertMonthToAbbreviation($month,0);
                return Excel::download(new AdminForeignLabourExport(
                    $year,
                    $month_abbr,
                    $report_no,
                    $data,
                    '' //custom header need only on report no 0
                ),'companies.xlsx');
            }
        }
        // resign report download
        if($key == 2){
            $resigns = null;
            $resigns = $this->resignQuery($request->start_date,$request->end_date,$request->resignSearch);
            // dd($resigns);
            return Excel::download(new AdminResignReport($resigns),'admin-resign-report.xlsx');
        }

        if($key == 3){
            $educationLabour = null;
            $educationLabour = $this->educationQuery($request->start_date,$request->end_date);
            // dd($educationLabour);
            return Excel::download(new AdminEducationReport($educationLabour),'admin-education-report.xlsx');
        }

        if($key == 4){
            $company_profile = null;
            $company_profile = $this->companyProfileRegistrationQuery($request->start_date,$request->end_date);
            // dd($educationLabour);
            return Excel::download(new AdminProfileReport($company_profile), 'admin-companyprofile-registration.xlsx');
        }
    }
    // resign attachment
    public function resignAttach($id, $tbl)
    {
        if($tbl =='detailLabour'){
            $detail = ApplicationDetailLabour::find($id);
        }else{
            $detail = AppointedLabourOpening::find($id);
        }
        return view('admin.attachment.resignAttach', compact('detail'));
    }
    // resign query for excel export and search
    public function resignQuery($startDate,$endDate,$resignSearch){
        $resign1 = DB::table('appointed_labour_openings as alo')->where('ResignStatus','yes')
            ->when($startDate,
                function($q,$date){
                    $q->where('SystemResignDate','>=',$date);
                })
            ->when($endDate,
                function($q,$date){
                    $q->where('SystemResignDate','<=',$date);
                })
            ->when($resignSearch,function($q,$s){
                $q->where('alo.LabourName','like','%'.$s.'%');
            })
            // ->select('*')
            ->selectRaw('
                p.CompanyName,
                p.PermitNo,
                p.PermitDate,
                alo.LabourName,
                NationalityName,
                PassportNo,
                PositionName,
                TIMESTAMPDIFF(YEAR, StartWorkingDate, EndWorkingDate) AS working_year,
                TIMESTAMPDIFF(MONTH, StartWorkingDate, EndWorkingDate) % 12 AS working_month,
                alo.ApproveLetterNo as approvedLetterNo,
                alo.ApproveDate as approvedDate,
                StayExtensionTime,
                StayExpireDate as stayExpireDate,
                CompanyResignDate,
                departure_date,
                alo.id as resignId,
                ? as tbl
            ',['openingLabour'])
            ->join('profiles as p','p.id','=','alo.profile_id')
            ->join('nationalities as n','n.id','=','alo.nationality_id')
            ->join('positions as pst','pst.id','=','alo.position_id')
            ->get()
            ;

        $resign2 = DB::table('application_detail_labours as adl')->where('ResignStatus','yes')
            ->when($startDate,
                function($q,$date){
                    $q->where('SystemResignDate','>=',$date);
                })
            ->when($endDate,
                function($q,$date){
                    $q->where('SystemResignDate','<=',$date);
                })
            ->when($resignSearch,function($q,$s){
                    $q->where('adl.LabourName','like','%'.$s.'%');
                })
            // ->select('*')
            ->selectRaw('
                p.CompanyName,
                p.PermitNo,
                p.PermitDate,
                adl.LabourName,
                NationalityName,
                PassportNo,
                PositionName,
                working_year,
                working_month,
                ah.ApprovedLetterNo as approvedLetterNo,
                ah.ApprovedDate as approvedDate,
                StayExtensionTime,
                StayExpireDate as stayExpireDate,
                CompanyResignDate,
                departure_date,
                adl.id as resignId,
                ? as tbl
            ',['detailLabour'])
            ->join('application_heads as ah','ah.id','=','adl.applicationHead_id')
            ->join('profiles as p','p.id','=','ah.profile_id')
            ->join('nationalities as n','n.id','=','adl.nationality_id')
            ->join('positions as pst','pst.id','=','adl.position_id')
            ->get();

        return [...$resign1,...$resign2];
    }

    public function educationQuery($startDate,$endDate){
        // and (h.ApprovedDate IS NULL OR h.ApprovedDate >= ?)
        // and (h.ApprovedDate IS NULL OR h.ApprovedDate <= ?)
        $educationLabour = DB::select('select a.edubackground, a.total, b.edu_total
                from
                (
                select b.edubackground, count(b.edubackground) total
                from application_heads h join application_detail_labours d
                on h.id = d.applicationHead_id
                join education e
                on d.id = e.labourDetail_id
                join education_backgrounds b
                on b.id = e.education_background_id
                where h.status_id = 1
                group by b.edubackground
                ) as a
                left join
                (
                select b.edubackground, count(b.edubackground) edu_total
                from application_heads h join application_detail_labours d
                on h.id = d.applicationHead_id
                join education e
                on d.id = e.labourDetail_id
                join education_backgrounds b
                on b.id = e.education_background_id
                join profiles p
                on p.id = h.profile_id
                where h.status_id = 1
                and p.business_sector_id = 12
                group by b.edubackground
                ) as b
                on a.edubackground = b.edubackground
            ');
        return $educationLabour;
    }

    public function companyProfileRegistrationQuery($startDate, $endDate){

        $profiles = Profile::query()->where(function ($query) {
            $query->whereIn('status', [0, 3])
                ->whereNotNull('remark')
                ->orWhereIn('status', [1, 2, 6, 4, 5, 7]);
            })
            ->when($startDate, function($q, $date){
                $q->where('apply_date', '>=', date('Y-m-d 00:00:00', strtotime($date)));
            })
            ->when($endDate, function($q, $date){
                $q->where('apply_date', '<=', date('Y-m-d 00:00:00', strtotime($date)));
            })->orderBy('apply_date','asc')->get();

        return $profiles;
    }
    public function labourCountQuery($status_id,$columnName,$year,$month){

       return DB::table('application_detail_labours')
            ->join('application_heads as ah','ah.id','=','application_detail_labours.applicationHead_id')
            ->select('profile_id')
            ->where('ah.status_id',$status_id)

            ->whereYear($columnName,'=', $year)
            ->whereMonth($columnName,'=', $month)
        ;
    }
    public function reportZeroQuery($startDate,$endDate,$sector_id,$nationality_id,$businessType_id,$search,$approveStartDate, $approveEndDate){
        $companies = DB::table('application_detail_labours')
            ->join('application_heads', 'application_heads.id', 'application_detail_labours.applicationHead_id')
            ->join('profiles', 'application_heads.profile_id', 'profiles.id')
            ->join('business_activities as ba','ba.id','=','profiles.businessActivity_id')
            ->join('permit_lands as pl','pl.profile_id','=','profiles.id')
            ->join('business_sectors as bs','bs.id','=','profiles.business_sector_id')
            ->join('proposal_lands as proland','proland.profile_id','profiles.id')
            // ->join('countries', 'countries.id', 'country_id')
            ->join('nationalities as n','n.id','=','application_detail_labours.nationality_id')
            ->join('positions', 'positions.id', 'position_id')
            // ->join('business_zones as bz','bz.id','=','proland.businessZone_id')
            ->join('education', 'labourDetail_id', 'application_detail_labours.id')
            ->join('education_backgrounds', 'education.education_background_id', 'education_backgrounds.id')
            ->select(
                'application_detail_labours.id',
                'profiles.companyname',
                'profiles.PermitNo',
                'profiles.PermitDate',
                'profiles.BusinessTypeDes',
                'ba.name as businessType',
                'pl.LandName',
                'application_heads.ApprovedLetterNo',
                'application_heads.ApprovedDate AS approve_date',
                'bs.name as sectorName',
                // 'bz.name as businessZone',
                'profiles.InvestmentType',
                'labourname',
                // 'countries.CountryName',
                'n.NationalityName',
                'gender',
                'PassportNo',
                'positions.PositionName',
                'application_detail_labours.working_year',
                'application_detail_labours.working_month',
                'education_backgrounds.edubackground',
                'education.degreeName',
                'education.major',
                'education.certificateNo',
                'education.InstitutionName',
                'PassportExpireDate',
                'StayExpireDate',
                'ArrivalDate',
                'application_heads.FirstApplyDate',
                'profiles.id AS profile_id',
            )
            ->when($startDate,function($q,$date){
                $q->where('application_heads.FirstApplyDate','>=',$date);
            })
            ->when($endDate,function($q,$date){
                $q->where('application_heads.FirstApplyDate','<=',$date);
            })
            ->when($approveStartDate,function($q,$date){
                $q->where('application_heads.ApprovedDate','>=',$date);
            })
            ->when($approveEndDate,function($q,$date){
                $q->where('application_heads.ApprovedDate','<=',$date);
            })
            ->when($search, function($q, $s) {
                $q->where(function($query) use ($s) {
                    $query->where('profiles.companyname', 'like', '%' . $s . '%')
                        // ->orWhere('bs.name', 'like', '%' . $s . '%')
                        ->orWhere('profiles.PermitNo','like','%'.$s.'%')
                        ->orWhere('application_detail_labours.LabourName','like','%'.$s.'%')
                    ;
                });
            })
            // ->when($country_id,function($q,$id){
            //     $q->where('countries.id','=',$id);
            // })
            ->when($sector_id,function($q,$id){
                $q->where('bs.id','=',$id);
            })
            ->when($nationality_id,function($q,$id){
                $q->where('n.id','=',$id);
            })
            // ->when($zone_id,function($q,$id){
            //     $q->where('bz.id','=',$id);
            // })
            ->when($businessType_id, function($q,$id){
                $q->where('ba.id','=',$id);
            })
            ->whereNotIn('application_heads.status_id', [8])
            ->distinct()
            ->get()->unique('id')->values();

        $proposal_local_labours = [];
        $proposal_foreign_labours = [];
        $actual_local_labours = [];
        $actual_foreign_labours = [];
        foreach ($companies as $company) {
            $appointedEmployeeCount = AppointedLabourOpening::where('profile_id', $company->profile_id)->where('ResignStatus', 'yes')->count();
            $BO16_application_head_ids = ApplicationHead::where('profile_id', $company->profile_id)->where('applicationType_id', 1)->where('section_id', 2)->where('status_id', 9)->pluck('id');
            $BO16_approved_labours =ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)->get();
            $BO16_approved_labours_count = ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)->where('ResignStatus', 'no')->count();

            $proposal_emp_l = ProposalEmployee::where('labourType_id', 2)->where('profile_id', $company->profile_id)->sum('quantity');
            $proposal_emp_inc_l = LabourIncreaseOpening::where('labourType_id', 2)->where('profile_id', $company->profile_id)->sum('quantity');
            $proposal_local_labours[$company->profile_id] = $proposal_emp_l + $proposal_emp_inc_l;

            $proposal_emp_f = ProposalEmployee::where('labourType_id', 1)->where('profile_id', $company->profile_id)->sum('quantity');
            $proposal_emp_inc_f = LabourIncreaseOpening::where('labourType_id', 1)->where('profile_id', $company->profile_id)->sum('quantity');
            $proposal_foreign_labours[$company->profile_id] = $proposal_emp_f + $proposal_emp_inc_f;

            $actual_local_labours[$company->profile_id] = ProposalEmployee::where('labourType_id', 2)
                ->where('profile_id', $company->profile_id)
                ->sum('PermittedList');

            $actual_foreign_labours[$company->profile_id] = ProposalEmployee::where('labourType_id', 1)
                ->where('profile_id', $company->profile_id)
                ->sum('PermittedList');

            $actual_foreign_labours[$company->profile_id] = ($actual_foreign_labours[$company->profile_id] + ($BO16_approved_labours_count ?: 0)) - ($appointedEmployeeCount ?: 0);
        }

        return [
            'companies' => $companies,
            'proposal_local_labours' => $proposal_local_labours,
            'proposal_foreign_labours' => $proposal_foreign_labours,
            'actual_local_labours' => $actual_local_labours,
            'actual_foreign_labours' => $actual_foreign_labours
        ];
    }
    public function reportOneQuery($year,$month){

        $appliedLabour1 = $this->labourCountQuery(1,'FirstApplyDate',$year,$month)->groupBy('profile_id')->get();
        $appliedLabour2 = $this->labourCountQuery(1,'FirstApplyDate',$year,$month)->get();

        $approvedLabour1 = DB::table('appointed_labour_openings')
            ->select('profile_id')
            ->whereYear('ApproveDate',$year)
            ->whereMonth('ApproveDate',$month)
        ;
        $approvedLabour2 = $this->labourCountQuery(9,'ApprovedDate',$year,$month);
        // dd($approvedLabour2->groupBy('profile_id')->get()->count());

        $approvedCompaniesData = [...$approvedLabour1->get(),...$approvedLabour2->get()];

        $rejects = $this->labourCountQuery(8,'RejectDate',$year,$month);

        $appliedCompanies = $appliedLabour1->count();
        $appliedLabours = $appliedLabour2->count();

        $approvedCompanies = collect($approvedCompaniesData)->groupBy('profile_id')->count();
        $approvedLabours = $approvedLabour1->count() + $approvedLabour2->count();
        // dd($approvedCompanies,$approvedLabours);

        $rejectedCompanies = $rejects->groupBy('profile_id')->get()->count();
        $rejectedLabours = $rejects->get()->count();

        return [
            'appliedCompanies' =>$appliedCompanies,
            'appliedLabours' =>$appliedLabours,
            'approvedCompanies' =>$approvedCompanies,
            'approvedLabours' =>$approvedLabours,
            'rejectedCompanies' =>$rejectedCompanies,
            'rejectedLabours' =>$rejectedLabours
        ];
    }
    public function reportTwoQuery($year,$month){
        $approvedNationalityLabour1 = DB::table('appointed_labour_openings as alo')
                ->join('nationalities as n','n.id','=','alo.nationality_id')
                ->select('nationality_id','n.NationalityName',DB::raw('COUNT(*) as count'))
                ->whereYear('alo.ApproveDate',$year)
                ->whereMonth('alo.ApproveDate',$month)
                ->groupBy('nationality_id','n.NationalityName')
                ->get()
            ;
            $approvedNationalityLabour2 = DB::table('application_detail_labours as adl')
                ->join('nationalities as n','n.id','=','adl.nationality_id')
                ->join('application_heads as ah','ah.id','=','adl.applicationHead_id')
                ->select('nationality_id','n.NationalityName',DB::raw('COUNT(*) AS count'))
                ->whereYear('ah.ApprovedDate',$year)
                ->whereMonth('ah.ApprovedDate',$month)
                ->where('ah.status_id',9)
                ->groupBy('nationality_id','n.NationalityName')
                ->get()
            ;
            // dd($approvedNationalityLabour1,$approvedNationalityLabour2);
            $approvedNationalityLabours = [...$approvedNationalityLabour1,...$approvedNationalityLabour2];
            // dd($approvedNationalityLabours);

            $mergeNationalityLabours = [];
            $wholeCount = 0;

            foreach ($approvedNationalityLabours as $item) {
                $wholeCount += $item->count;
                $nationalityId = $item->nationality_id;

                if (array_key_exists($nationalityId, $mergeNationalityLabours)) {

                    $mergeNationalityLabours[$nationalityId]->count += $item->count;

                } else {
                    $mergeNationalityLabours[$nationalityId] = $item;
                }
            }
            $mergeNationalityLabours = array_values($mergeNationalityLabours);

        return [
            'mergeNationalityLabours' =>$mergeNationalityLabours,
            'wholeCount' =>$wholeCount
        ];
    }
    public function reportThreeQuery($year,$month){
        $approvedCompanyLabour1 = DB::table('appointed_labour_openings as alo')
            ->join('profiles as p','p.id','=','alo.profile_id')
            ->select(
                'profile_id',
                'CompanyName',
                'p.PermitNo as PermitNo',
                'p.PermitDate as PermitDate',
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('alo.ApproveDate',$year)
            ->whereMonth('alo.ApproveDate',$month)
            ->groupBy('profile_id','CompanyName','p.PermitNo','p.PermitDate')
            ->get()
        ;
        $approvedCompanyLabour2 = DB::table('application_detail_labours as adl')
            ->join('application_heads as ah','ah.id','=','adl.applicationHead_id')
            ->select(
                'profile_id',
                'CompanyName',
                'ah.PermitNo as PermitNo',
                'ah.PermitDate as PermitDate',
                DB::raw('COUNT(*) as count')
            )
            ->where('ah.status_id',9)
            ->whereYear('ApprovedDate',$year)
            ->whereMonth('ApprovedDate',$month)
            ->groupBy('profile_id','CompanyName','ah.PermitNo','ah.PermitDate')
            ->get()
        ;
        $approvedCompanyLabours = [...$approvedCompanyLabour1,...$approvedCompanyLabour2];
        // dd($approvedCompanyLabours);
        $mergeCompanyLabours = [];

        foreach ($approvedCompanyLabours as $item) {
            $profileId = $item->profile_id;

            if (array_key_exists($profileId, $mergeCompanyLabours)) {

                $mergeCompanyLabours[$profileId]->count += $item->count;

            } else {
                $mergeCompanyLabours[$profileId] = $item;
            }
        }
        $mergeCompanyLabours = array_values($mergeCompanyLabours);

        return [
            'mergeCompanyLabours' => $mergeCompanyLabours
        ];
    }

    public function foreign_labour_filter(Request $request) {
        // dd($request->report_no);
        $report_no = $request->report_no;
        if($report_no != '0'){
            list($year,$month) = explode("-", $request->year_month);
        }

        if($report_no == '0'){

            $startDate = $request->fromDate;
            $endDate = $request->toDate;

            $approveStartDate = $request->approveFromDate;
            $approveEndDate = $request->approveToDate;

            $search = $request->search;
            // $country_id = $request->country_id;
            $sector_id = $request->sector_id;
            $nationality_id = $request->nationality_id;
            // $zone_id = $request->zone_id;
            $businessType_id = $request->businessType_id;

            // dd($request->all());

            $data = $this->reportZeroQuery($startDate,$endDate,$sector_id,$nationality_id,$businessType_id,$search, $approveStartDate, $approveEndDate);

            return response()->json([
                'companies' => $data['companies'],
                'proposal_local_labours' => $data['proposal_local_labours'],
                'proposal_foreign_labours' => $data['proposal_foreign_labours'],
                'actual_local_labours' => $data['actual_local_labours'],
                'actual_foreign_labours' => $data['actual_foreign_labours']
            ]);
        }
        if($report_no == '1'){
            // dd($year,$month);
            $data = $this->reportOneQuery($year,$month);
            // dd($data['approvedCompanies']);
            $month_abbr = $this->convertMonthToAbbreviation($month,1);
            return response()->json([
                'year' => $year,
                'month'=> $month_abbr,
                'appliedLabours' => $data['appliedLabours'],
                'appliedCompanies' => $data['appliedCompanies'],
                'approvedLabours' => $data['approvedLabours'],
                'approvedCompanies' => $data['approvedCompanies'],
                'rejectedLabours' => $data['rejectedLabours'],
                'rejectedCompanies' => $data['rejectedCompanies']
            ]);
        }
        if($report_no == '2'){
            $data = $this->reportTwoQuery($year,$month);
            $month_abbr = $this->convertMonthToAbbreviation($month,1);
            return response()->json([
                'year' => $year,
                'month'=> $month_abbr,
                'approvedNationalityLabours' => $data['mergeNationalityLabours'],
                'wholeCount' => $data['wholeCount']
            ]);
        }
        if($report_no == '3'){
            $data = $this->reportThreeQuery($year,$month);
            $month_abbr = $this->convertMonthToAbbreviation($month,1);
            return response()->json([
                'year' => $year,
                'month'=> $month_abbr,
                'approvedCompanyLabours' => $data['mergeCompanyLabours']
            ]);
        }
    }

    public function exist_foreign_labour_filter(Request $request){
        $appointedEmployee = AppointedLabourOpening::where('finish', 'no')
        ->where('ResignStatus', 'no')
        ->when($request->approveFrom, function ($q) use ($request) {
            return $q->where('ApproveDate', '>=', $request->approveFrom);
        })
        ->when($request->approveTo, function ($q) use ($request) {
            return $q->where('ApproveDate', '<=', $request->approveTo);
        })
        ->with([
            'profile',
            'profile.user',
            'profile.user.permit_type_relation',
            'profile.businessActivity',
            'profile.investment_type',
            'profile.business_system',
            'profile.permit_land',
            'nationality',
            'country',
            'position',
        ])
        ->get();

        $BO16_application_head_ids = ApplicationHead::where('applicationType_id', 1)->where('section_id', 2)->where('status_id', 9)->pluck('id');

        $BO16_approved_labours =ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)
        ->where('ResignStatus', 'no')
        ->whereHas('application_head', function($q) use($request) {
            return $q->when($request->approveFrom, function ($q) use ($request) {
                return $q->where('ApprovedDate', '>=', $request->approveFrom);
            })->when($request->approveTo, function ($q) use ($request) {
                return $q->where('ApprovedDate', '<=', $request->approveTo);
            });
        })->with([
            'application_head',
            'application_head.profile',
            'application_head.profile.businessActivity',
            'application_head.profile.investment_type',
            'application_head.profile.business_system',
            'application_head.profile.permit_land',
            'application_head.profile.user',
            'application_head.profile.user.permit_type_relation',
            'nationality',
            'country',
            'position',
        ])
        ->get();

        return response()->json([
            'appointedEmployee' => $appointedEmployee,
            'BO16_approved_labours' => $BO16_approved_labours,
        ]);
    }

    public function convertMonthToAbbreviation($monthNumber,$status) {
        if($status== 1){
            $months = [
                '01' => 'Jan',
                '02' => 'Feb',
                '03' => 'Mar',
                '04' => 'Apr',
                '05' => 'May',
                '06' => 'Jun',
                '07' => 'Jul',
                '08' => 'Aug',
                '09' => 'Sep',
                '10' => 'Oct',
                '11' => 'Nov',
                '12' => 'Dec'
            ];
        }else{
            $months = [
                '01' => 'ဇန်နဝါရီ',
                '02' => 'ဖေဖဝါရီ',
                '03' => 'မတ်',
                '04' => 'အေပရယ်',
                '05' => 'မေ',
                '06' => 'ဇွန်',
                '07' => 'ဇူလှိုင်',
                '08' => 'သြ‌ဂုတ်',
                '09' => 'စက်တင်ဘာ',
                '10' => 'အောက်တိုဘာ',
                '11' => 'နိုဝင်ဘာ',
                '12' => 'ဒီဇင်ဘာ'
            ];
        }
        return isset($months[$monthNumber]) ? $months[$monthNumber] : 'Invalid Month';
    }

    public function profiles(Request $request)
    {
        if (session('profiles')) {
            $startDate = $request->startDate ?? null;
            $endDate = $request->endDate ?? null;
            $fil_status = $request->fil_status ?? null;
            $com_name = $request->com_name ?? null;
            $assignfil = $request->a_f ?? null;
            $ass_admin = $request->assigned_admin ?? null;
        } else {
            $startDate = null;
            $endDate = null;
            $fil_status = null;
            $com_name = null;
            $assignfil = null;
            $ass_admin = null;
        }

        $director = admin()->can('approve');
        $applied = Profile::where('status', 1)->where('assign_id', null)->where('assignby_id', null)->whereDoesntHave('profile_remark')
        // ->where('formOfInvestment', admin()->permitType_id)
        ->count();
        $assigned = Profile::where('status' , 4)->where('assign_id', admin()->id)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->count();
        $assign_to = Profile::where('status', 4)->where('assignby_id', admin()->id)->count();
        $total_assigned = Profile::where('status', 4)->count();
        $savedraft = Profile::where('status', 8)->where('assign_id', admin()->id)->count();
        $inprocess = $director ? Profile::where('status', 1)->has('profile_remark')->has('profile_remark', '<', 4)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->whereDoesntHave('profile_remark', fn ($q) => $q->where('submitted_section_id', 1))->count() : Profile::where('status', 1)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->whereHas('profile_remark')->count();
        $submitted = Profile::where('status' , 5)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->count();
        $sendback = Profile::where('status', 0)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->whereNotNull('remark')->count();
        $resubmit = Profile::where('status', 7)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->where('assign_id', admin()->id)->count();
        $resubmit_total = Profile::where('status', 7)->count();
        if (admin()->id == 6) {
            $turndown = Profile::where('status', 6)->count();
        } else {
            $turndown = Profile::where('status', 6)
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('assign_id', admin()->id)->count();
        }
        $turndown_total = Profile::where('status', 6)->count();
        $approved = Profile::where('status', 2)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->count();
        $reject = Profile::where('status', 3)
        // ->where('formOfInvestment', admin()->permitType_id)
        ->whereNotNull('remark')->count();
        $all = Profile::where(function ($query) {
                    $query->whereIn('status', [0, 3])
                    ->whereNotNull('remark')
                    ->orWhereIn('status', [1, 2, 6, 4, 5, 7]);
                })
                // ->where('formOfInvestment', admin()->permitType_id)
                ->count();

        $status_counts = [
            'applied' => $applied,
            'assigned' => $assigned,
            'assign_to' => $assign_to,
            'total_assigned' => $total_assigned,
            'inprocess' => $inprocess,
            'submitted' => $submitted,
            'sendback' => $sendback,
            'resubmit' => $resubmit,
            'savedraft' => $savedraft,
            'resubmit_total' => $resubmit_total,
            'turndown' => $turndown,
            'turndown_total' => $turndown_total,
            'approved' => $approved,
            'reject' => $reject,
            'all' => $all,
        ];
        if(empty($request->all())){
            if (admin()->rank_id == 4 || admin()->rank_id == 5) {
                $status = request('status', 'applied');
            } else if (admin()->rank_id != 4 && admin()->rank_id != 5 && admin()->rank_id != 6 && admin()->rank_id != 7 && admin()->rank_id != 8) {
                $status = request('status', 'assign');
            } else {
                $status = request('status', 'submitted');
            }
        } else {
            $status = $request->status ? $request->status : $request->cur_status;
        }
        if (session('profiles')) {
            $profiles = session('profiles');
        } else {
            $profiles = Profile::query()
                ->when($status == 'applied', function ($q) use ($director) { //for ad and dd only
                    $q->where('status', 1)
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('assign_id', null)->where('assignby_id', null);
                    if ($director) {
                        // $q->has('profile_remark', 4) original condition
                        // $q->has('profile_remark')
                        //     ->orWhereHas('profile_remark', fn ($q) => $q->where('submitted_section_id', 1));
                    } else {
                        // $q->whereDoesntHave('profile_remark', fn ($q) => $q->where('submitted_by', admin()->id));
                        // $q->whereDoesntHave('profile_remark', fn ($q) => $q->where('submitted_section_id', admin()->sections->first()->id));
                        $q->whereDoesntHave('profile_remark');
                    }
                })
                ->when($status == 'assign', function($q) use ($director) { //only can seen by assigner and assigned officer
                    $q->where('status' , 4)
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ;
                    if ($director) {
                        # code...
                    } else {
                        $q
                        // ->where('formOfInvestment', admin()->permitType_id)
                        ->where('assign_id', admin()->id);
                    }
                })
                ->when($status == 'submitted', function($q) { //seen by all //director ddg dg can do all actions
                    $q
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('status' , 5);
                })
                ->when($status == 'savedraft', function($q) { //seen by all //director ddg dg can do all actions
                    $q->where('assign_id', admin()->id)
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('status' , 8);
                })
                ->when($status == 'inprocess', function ($q) use ($director) { //seen by all
                    $q
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('status', 1);
                    if ($director) {
                        $q->has('profile_remark')
                            ->has('profile_remark', '<', 4)
                            ->whereDoesntHave('profile_remark', fn ($q) => $q->where('submitted_section_id', 1));
                    } else {
                        // $q->whereHas('profile_remark', fn ($q) => $q->where('submitted_by', admin()->id));
                        $q
                        // ->where('formOfInvestment', admin()->permitType_id)
                        ->whereHas('profile_remark');
                    }
                })
                ->when($status == 'sendback', function ($q) { //seen by all
                    $q
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('status', 0)
                        ->whereNotNull('remark');
                })
                ->when($status == 'rejected', function ($q) { //seen by all
                    $q
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('status', 3)
                        ->whereNotNull('remark');
                })
                ->when($status == 'approved', function ($q) { //seen by all
                    $q
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('status', 2);
                })
                ->when($status == 'resubmit', function ($q) { //case officer only
                    $q
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where('status', 7)->where('assign_id', admin()->id);
                })
                ->when($status == 'turndown', function ($q) { //case officer and the one who turned down only
                    if(admin()->id == 6) {
                        $q
                        // ->where('formOfInvestment', admin()->permitType_id)
                        ->where('status', 6);
                    } else {
                        $q
                        // ->where('formOfInvestment', admin()->permitType_id)
                        ->where('status', 6)->where('assign_id', admin()->id);
                    }
                })
                ->when($status == 'all', function ($q) {
                    $q
                    // ->where('formOfInvestment', admin()->permitType_id)
                    ->where(function ($query) {
                        $query->whereIn('status', [0, 3])
                              ->whereNotNull('remark')
                              ->orWhereIn('status', [1, 2, 6, 4, 5, 7]);
                });
            })->orderBy('apply_date','desc')->paginate(20);
            $profiles->appends([
                'cur_status' => $status,
            ]);
        }
        $admins = Admin::whereNotIn('rank_id', [1, 6, 7, 8])->whereIn('permitType_id', [1, 2])->withCount('profiles')->get();
        return view('admin.profileList', [
            'profiles' => $profiles,
            'status' => $status,
            'a_f' => $assignfil,
            'com_name' => $com_name,
            'fil_status'=> $fil_status,
            'status_counts' => $status_counts,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'admins' => $admins,
            'ass_admin' => $ass_admin
        ]);
    }

    public function assignfilter(Request $request){
        $status = $request->status;
        $company = $request->company;
        $profiles = Profile::query()
            ->when($request->assign_filter == 1, fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('assignby_id', admin()->id))
            ->when($request->assign_filter == 2, fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('assign_id', admin()->id))
            ->when($company, fn($query, $company) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('CompanyName', 'LIKE', '%'. $company .'%'))
            ->orderBy('apply_date','desc')
            ->get();
        $assignfil = $request->assign_filter;

        return redirect()->route('profiles.index', [
            'status' => $status,
            'a_f' => $assignfil,
            'com_name' => $company,
        ])->with([
            'profiles' => $profiles,
        ]);
    }

    public function statusfilter(Request $request){
        $startDate = $request->startDate; //y-m-d
        $company = $request->c_name;
        $endDate = $request->endDate;
        $status = $request->profile_status;
        $tab_status = $request->status;
        $assigned_admin = $request->assigned_admin;
        $profiles = Profile::query()
            ->when($status == 'all', fn ($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where(fn($q) => $q->whereIn('status', [0, 3])->whereNotNull('remark')->orWhereIn('status', [1, 2, 6, 4, 5, 7])))
            ->when($status == 'applied', fn ($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 1)->whereDoesntHave('profile_remark'))
            ->when($status == 'inprocess', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 1)->wherehas('profile_remark'))
            ->when($status == 'approve', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 2))
            ->when($status == 'reject', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 3)->whereNotNull('remark'))
            ->when($status == 'assign', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 4))
            ->when($status == 'submitted', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 5))
            ->when($status == 'turndown', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 6))
            ->when($status == 'sendback', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 0)->whereNotNull('remark'))
            ->when($status == 'resubmit', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 7))
            ->when($status == 'savedraft', fn($q) => $q->where('status', 8))
            ->when($company, fn($query, $company) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('CompanyName', 'LIKE', '%'. $company .'%'))
            ->when($startDate, fn ($query, $startDate) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('apply_date', '>=', date('Y-m-d 00:00:00', strtotime($startDate))))
            ->when($endDate, fn ($query, $endDate) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('apply_date', '<=', date('Y-m-d 23:59:59', strtotime($endDate))))
            ->when($assigned_admin, fn ($query, $assigned_admin) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('assign_id', $assigned_admin))
            ->orderBy('apply_date','desc')
            ->get();

        return redirect()->route('profiles.index', [
            'fil_status' => $status,
            'status' => $tab_status,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'com_name' => $company,
            'assigned_admin' => $assigned_admin,
        ])->with([
            'profiles' => $profiles,
        ]);
    }

    public function profilecom_search(Request $request){
        $com_name = $request->com_name;
        $status = $request->status;
        $profiles = Profile::query()
            ->when($status == 'applied', fn ($query) => $query->where('status', 1)
            // ->where('formOfInvestment', admin()->permitType_id)
            ->whereDoesntHave('profile_remark'))
            ->when($status == 'inprocess', fn($query) => $query->where('status', 1)
            // ->where('formOfInvestment', admin()->permitType_id)
            ->wherehas('profile_remark'))
            ->when($status == 'approve', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 2))
            ->when($status == 'reject', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 3)->whereNotNull('remark'))
            ->when($status == 'submitted', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 5))
            ->when($status == 'turndown', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 6))
            ->when($status == 'sendback', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 0)->whereNotNull('remark'))
            ->when($status == 'resubmit', fn($query) => $query
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('status', 7))
            ->when($com_name, fn($q, $com_name) => $q
            // ->where('formOfInvestment', admin()->permitType_id)
            ->where('CompanyName', 'LIKE', '%'. $com_name .'%'))
            ->orderBy('apply_date','desc')
            ->get();
        return redirect()->route('profiles.index', [
            'status' => $status,
            'com_name' => $com_name,
        ])->with([
            'profiles' => $profiles,
        ]);
    }

    public function profile($id, Request $request)
    {
        // dd($request->status);
        $companyType = CompanyType::all();
        $companyStatus = CompanyStatus::all();
        $formOfInvest = FormOfInvestment::all();
        $permitType = PermitEndorsementType::all();
        $currencies = Currency::all();
        $profile = Profile::find($request->id);
        // dd($profile);
        $transfers = ProfitTransfer::where('user_id', $profile->user_id)->get();
        $transfer = $transfers->count();
        $investPeriod = ProposalInvPeriod::where('profile_id', $profile->id)->orderBy('ApplyTimes')->get();
        $constPeriod = ConstructionPeriodInformation::where('profile_id', $profile->id)->orderBy('ApplyTimes')->get();
        $directors = DirectorProfile::where('profile_id', $profile->id)->get();
        $nationality = Nationality::all();
        $countries = Country::all();
        $businessType = BusinessActivity::all();
        $affiliate = AffiliateInvestCompany::where('profile_id', $profile->id)->get();
        $capitalTransfer = CapitalTransferInformation::where('profile_id', $profile->id)->get();
        $exportCountry = ExportCountry::where('profile_id', $profile->id)->get();
        $shareHolders = ShareHolder::where('profile_id', $profile->id)->get();

        $foreignEmp = ProposalEmployee::where('profile_id', $profile->id)
            ->where('labourType_id', 1)->get();
        $localEmp = ProposalEmployee::where('profile_id', $profile->id)
            ->where('labourType_id', 2)->get();
        $foreignIncrease = LabourIncreaseOpening::where('profile_id', $profile->id)
            ->where('labourType_id', 1)->get();
        $localIncrease = LabourIncreaseOpening::where('profile_id', $profile->id)
            ->where('labourType_id', 2)->get();

        $region = Region::all();
        $district = District::all();
        $township = Township::all();
        $proposalLands = ProposalLand::where('profile_id', $profile->id)->get();
        $ownerTypes = OwnerType::all();
        $reinvests = AppDetailReinvestmentAmount::where('user_id', $profile->user_id)
            ->where('applicationHead_id', null)
            ->get();
        $reinvest = $reinvests->count();
        $machineTaxExempts = ApprovedProposalMachine::where('user_id', $profile->user_id)
            ->where('itemType_id', 1)
            ->where('IsTaxExempted', 1)
            ->get();
        $machineTax = ApprovedProposalMachine::where('user_id', $profile->user_id)
            ->where('itemType_id', 1)
            ->where('IsTaxExempted', 0)
            ->get();
        $localMachines = ApprovedProposalMachine::where('user_id', $profile->user_id)
            ->where('itemType_id', 2)
            ->get();
        $foreignRaws = ApprovedProposalRaw::where('user_id', $profile->user_id)
            ->where('itemType_id', 1)
            ->get();
        $localRaws = ApprovedProposalRaw::where('user_id', $profile->user_id)
            ->where('itemType_id', 2)
            ->get();
        $products = SpecificProduct::where('user_id', $profile->user_id)->get();
        $yearlyProducts = YearlyProduct::all();
        $appointedEmployee = AppointedLabourOpening::where('profile_id', $profile->id)->where('finish', 'no')->get();

        $more_attaches = $profile->profile_additional_attaches()->get()->groupBy('group');

        $product_foreign = SpecificProduct::where('profile_id', $profile->id)->where('product_type', 'product_foreign')->orderBy('type')->get();
        $product_local = SpecificProduct::where('profile_id', $profile->id)->where('product_type', 'product_local')->orderBy('type')->get();
        $service_foreign = SpecificProduct::where('profile_id', $profile->id)->where('product_type', 'service_foreign')->orderBy('type')->get();
        $service_local = SpecificProduct::where('profile_id', $profile->id)->where('product_type', 'service_local')->orderBy('type')->get();

        $product_countries = $profile->product_countries->unique();
        $service_countries = $profile->service_countries->unique();

        //lands
        $lands = ProposalLand::where('profile_id', '=', $request->id)->get();
        // dd($lands);
        $landRents = ProposalLandLease::where('profile_id', '=', $request->id)->get();
        $landAreas = ProposalLandArea::where('profile_id', '=', $request->id)->get();
        $landTypes = LandType::all();
        $zones = BusinessZone::all();
        $actual_products = ActualProduct::where('profile_id', $request->id)->with(['currency', 'hs_code'])->get()->groupBy('export_type');
        $actual_services = ActualService::where('profile_id', $request->id)->with(['currency','hs_code'])->get()->groupBy('export_type');
        $machine_types = MachineType::all();
        $incomeTaxFreePeriods = IncomeTaxFreePeriod::all();
        $BO16_application_head_ids = ApplicationHead::where('profile_id', $request->id)->where('applicationType_id', 1)->where('section_id', 2)->where('status_id', 9)->pluck('id');
        $BO16_approved_labours =ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)->get();
        $BO16_approved_labours_count = ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)
                                        ->where('ResignStatus', 'no')
                                        ->select('position_id', DB::raw('count(*) as total'))
                                        ->groupBy('position_id')
                                        ->get();
        $appointedEmployeeCount = AppointedLabourOpening::where('profile_id', $profile->id)
                                    ->where('finish', 'no')
                                    ->where('ResignStatus', 'yes')
                                    ->select('position_id', DB::raw('count(*) as total'))
                                    ->groupBy('position_id')
                                    ->get();
        //assignAdmins
        $admins = Admin::where('rank_id', '>', 1)->where('rank_id', '<', 6)->where('permitType_id', Auth::user()->permitType_id)->withCount('profiles')->get();

        View::share([
            'profile' => $profile,
            'files' => ProfileAttachDescription::all()->keyBy('tag_name'),
            'attach' => [$profile, 'attach'],
            'attaches' => [$profile, 'attaches'],
            'countries' => $countries,
        ]);

        return view('admin.companyProfile', compact(
            'appointedEmployeeCount',
            'BO16_approved_labours_count',
            'BO16_approved_labours',
            'profile',
            'companyType',
            'companyStatus',
            'formOfInvest',
            'permitType',
            'currencies',
            'nationality',
            'countries',
            'businessType',
            'reinvest',
            'transfer',
            'transfers',
            'investPeriod',
            'constPeriod',
            'directors',
            'affiliate',
            'capitalTransfer',
            'capitalTransfer',
            'exportCountry',
            'shareHolders',
            'foreignEmp',
            'localEmp',
            'foreignIncrease',
            'localIncrease',
            'proposalLands',
            'ownerTypes',
            'region',
            'district',
            'township',
            'reinvests',
            'machineTaxExempts',
            'machineTax',
            'localMachines',
            'foreignRaws',
            'localRaws',
            'products',
            'appointedEmployee',
            'more_attaches',
            'machine_types',
            'yearlyProducts',
            'product_foreign',
            'product_local',
            'actual_products',
            'service_foreign',
            'service_local',
            'actual_services',
            'product_countries',
            'service_countries',
            'lands',
            'landRents',
            'landAreas',
            'landTypes',
            'zones',
            'admins',
            'incomeTaxFreePeriods',
        ));
    }

    public function assignProfile(Request $request){
        $profile = Profile::where('id', $request->profileId)->first();
        $status = 'assign';
        $profile->update([
            'status' => 4,
            'assignby_id' => admin()->id,
            'assign_id' => $request->assign_id,
        ]);
        return redirect()->route('profiles.index', [
            'status' => $status,
        ]);
    }

    public function confirmState(Request $request){
        $status = $request->status;
        $profile = Profile::where('id', $request->profileId)->first();
        $profile->update([
            'status' => $status == 'save' ? 1 : 5,
        ]);
        return redirect()->route('profiles.index', [
            'status' => $status,
        ]);
    }

    public function fetch_remark(Request $request){
        $profile_remark = ProfileRemark::where('id', $request->id)->first();
        return response()->json(['remark' => $profile_remark]);
    }

    public function profileRemarkStore(Request $request)
    {
        if ($request->remarkId) {
            ProfileRemark::where('id', $request->remarkId)->update([
                'profile_id' => $request->profileId,
                'status' => $request->confirm,
                'remark' => $request->remark,
                'submitted_by' => Auth::user()->id,
                'submitted_section_id' => Auth::user()->sections[0]->id,
            ]);
            return back()->with(['message' => 'Remark Edited Successfully!']);
        } else {
            ProfileRemark::create([
                'profile_id' => $request->profileId,
                'status' => $request->confirm,
                'remark' => $request->remark,
                'submitted_by' => Auth::user()->id,
                'submitted_section_id' => Auth::user()->sections[0]->id,
            ]);
            $status = 'savedraft';
            $profile = Profile::where('id', $request->profileId)->first();
            if ($profile->assign_id == admin()->id) {
                $profile->update([
                    'status' => 8,
                ]);
            }

            return redirect()->route('profiles.index', [
                'status' => $status,
            ]);
        }
    }

    public function companyProfileApprove($id)
    {
        $status = 'approved';
        $profile = Profile::where('id', $id)
            ->update([
                'status' => 2,
                'approved_by' => Auth::user()->id,
                'remark' => null,
                'ApproveDate' => now(),
            ]);

        return redirect()->route('profiles.index', [
            'status' => $status,
        ]);
    }

    public function companyProfileSendback(Request $request, $id)
    {
        $status = 'sendback';
        $profile = Profile::where('id', $id)
            ->update([
                'status' => 0,
                'remark' => $request->remark,
            ]);

        if(admin()->rank_id == 6 || admin()->rank_id == 7 || admin()->rank_id == 8)
        {
            ProfileConditionRemark::create([
                'status' => 0,
                'remark' => $request->remark,
                'profile_id' => $id,
            ]);
        }else
        {
            ProfileRemarkHistory::create([
                'profile_id' =>$id,
                'status' => 2, //this is sendback status
                'remark' => $request->remark,
                'submitted_by' => admin()->id,
                'submitted_section_id' => admin()->sections->first()->id,
            ]);
        }

        $profileRemark = ProfileRemark::where('profile_id', $id);
        $remark = $profileRemark->get();
        foreach ($remark as $result) {
            ProfileRemarkHistory::create([
                'profile_id' => $result->profile_id,
                'status' => $result->status,
                'remark' => $result->remark,
                'submitted_by' => $result->submitted_by,
                'submitted_section_id' => $result->submitted_section_id,
            ]);
        }
        $profileRemark->delete();
        $p = Profile::find($id);
        email_send($p->user_id,'Your profile has been sent back. Please fulfill the requirements and submit later. Thank you for your patience.');
        return redirect()->route('profiles.index', [
            'status'=> $status,
        ]);
    }

    public function companyProfileReject(Request $request, $id)
    {
        $status = 'rejected';
        $profile = Profile::where('id', $id)
            ->update([
                'status' => 3,
                'remark' => $request->remark,
            ]);

        ProfileConditionRemark::create([
            'status' => 3,
            'remark' => $request->remark,
            'profile_id' => $id,
            'admin_id' => admin()->id,
        ]);

        $profileRemark = ProfileRemark::where('profile_id', $id);
        $remark = $profileRemark->get();
        foreach ($remark as $result) {
            ProfileRemarkHistory::create([
                'profile_id' => $result->profile_id,
                'status' => $result->status,
                'remark' => $result->remark,
                'submitted_by' => $result->submitted_by,
                'submitted_section_id' => $result->submitted_section_id,
            ]);
        }
        $profileRemark->delete();

        return redirect()->route('profiles.index', [
            'status' => $status,
        ]);
    }

    public function companyProfileTurnDown(Request $request, $id)
    {
        $status = 'turndown';
        $profile = Profile::where('id', $id)
            ->update([
                'status' => 6,
            ]);

        ProfileConditionRemark::create([
            'status' => 6,
            'remark' => $request->remark,
            'profile_id' => $id,
            'admin_id' => admin()->id,
        ]);

        $profileRemark = ProfileRemark::where('profile_id', $id);
        $remark = $profileRemark->get();
        foreach ($remark as $result) {
            ProfileRemarkHistory::create([
                'profile_id' => $result->profile_id,
                'status' => $result->status,
                'remark' => $result->remark,
                'submitted_by' => $result->submitted_by,
                'submitted_section_id' => $result->submitted_section_id,
            ]);
        }
        $profileRemark->delete();

        return redirect()->route('profiles.index', [
            'status' => $status,
        ]);
    }

    // show appliction detail labour
    public function appDetailLabour($id, $formId)
    {
        $letter_head = '';
        $application_head = ApplicationHead::find($id);
        $custom_remarks = [];
        $custom_remarks = CustomRemark::where('application_head_id', $application_head->id)->get();
        $formattedConstructionDate = null;
        $totalYears = null;
        $totalMonths = null;
        $totalDays = null;
        $finalYears = null;
        $finalMonths = null;

        // max construction period
        if ($application_head->profile->construction_period->max('construction_date_to')){
            $maxConstructionDate = $application_head->profile->construction_period->max('construction_date_to');
            $constructionDateTime = DateTime::createFromFormat('Y-m-d', $maxConstructionDate);
            $formattedConstructionDate = $constructionDateTime->format('d-m-Y');
            // sum construction period
            $totalConstructionPeriod = $application_head->profile->construction_period->toArray();

            foreach ($totalConstructionPeriod as $item) {
                $totalYears += $item['ConstructionYear'] ?? 0;
                $totalMonths += $item['ConstructionMonth'] ?? 0;
                $totalDays += $item['ConstructionDay'] ?? 0;
            }
            // Convert excess months to years and excess days to months
            $totalMonths += floor($totalDays / 30);
            $totalDays = $totalDays % 30;

            // Convert excess years to months
            $totalMonths += $totalYears * 12;
            $totalYears = 0;

            // Calculate the final result in years, months, and days
            $finalYears = floor($totalMonths / 12);
            $finalMonths = $totalMonths % 12;
        }

        $formattedInvestmentDate = null;
        $invYears = null;
        $invMonths = null;
        $invDays = null;
        $finalInvYears = null;
        $finalInvMonths = null;

        if($application_head->profile->proposal_inv_period->max('InvestmentEndDate')){
            // max investment period
            $investmentPeriod = $application_head->profile->proposal_inv_period->toArray();
            $maxInvestmentDate = $application_head->profile->proposal_inv_period->max('InvestmentEndDate');
            $chgInvestmentDateTime = DateTime::createFromFormat('Y-m-d', $maxInvestmentDate);
            $formattedInvestmentDate = $chgInvestmentDateTime->format('d-m-Y');

            // sum investment period
            foreach ($investmentPeriod as $item) {
                $invYears += $item['InvYear'] ?? 0;
                $invMonths += $item['InvMonth'] ?? 0;
                $invDays += $item['InvDay'] ?? 0;
            }
            // Convert excess months to years and excess days to months
            $invMonths += floor($invDays / 30);
            $invDays = $invDays % 30;

            // Convert excess years to months
            $invMonths += $invYears * 12;
            $invYears = 0;

            // Calculate the final result in years, months, and days
            $finalInvYears = floor($invMonths / 12);
            $finalInvMonths = $invMonths % 12;
        }

        $labourDetail = ApplicationDetailLabour::where('applicationHead_id', $id)->first();

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        // dd($application_head->id);
        //labour_increase_openings
        $foreign = LabourIncreaseOpening::Labouropening($application_head->profile_id, 1);
        $local = LabourIncreaseOpening::Labouropening($application_head->profile_id, 2);
        // dd($local);
        $foreignProposal = ProposalEmployee::ProposalLabour($application_head->profile_id)->where('labourType_id', 1)->first();
        $localProposal = ProposalEmployee::ProposalLabour($application_head->profile_id)->where('labourType_id', 2)->first();

        $proposalForeign = $foreignProposal == null ? 0 : $foreignProposal->qty;
        $proposalLocal = $localProposal == null ? 0 : $localProposal->qty;
        $permitList = $localProposal == null ? 0 : $localProposal->list;

        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign = ApplicationHead::PreviousLabourIncrease($id, $application_head->user_id, 1);

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal = ApplicationHead::PreviousLabourIncrease($id, $application_head->user_id, 2);

        //application_heads and  application_detail_labours
        $detailLabour = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->select(DB::raw('count(*) as qty'))
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appHead.status_id', 9)
            ->where('appHead.id', '!=', $id)
            ->where('appLabour.ResignStatus', 'no')
            ->where('appHead.applicationType_id', 1)
            ->first();

        $appointedLabour = AppointedLabourOpening::where('user_id', $application_head->user_id)
            ->where('finish', 'no')
            ->where('ResignStatus', 'no')->count();

        $finishLabour = 0;
        if ($detailLabour || $appointedLabour) {
            $finishLabour = $detailLabour->qty + $appointedLabour;
        }
        // dd($finishLabour);
        $totalLocalInc = $local + $labourIncreaseLocal;
        $totalForeignInc = $foreign + $labourIncreaseForeign;
        $totalForeign = $totalForeignInc + $proposalForeign;
        $totalLocal = $totalLocalInc + $proposalLocal;
        // dd($local);
        //dd($labourIncreaseForeign);
        // $appointedLabourOpening=AppointedLabourOpening::where('profile_id',$application_head->profile_id)
        //     ->join('nationalities', 'appLabour.nationality_id', '=', 'nationalities.id')
        //     ->where('ResignStatus','no')
        //     ->where('finish','yes')
        //     ->get();

        $appointedLabourOpening = DB::table('appointed_labour_openings as app')
            ->join('positions', 'app.position_id', '=', 'positions.id')
            ->join('nationalities', 'app.nationality_id', '=', 'nationalities.id')
            ->join('stay_extensions', 'stay_extensions.id', '=', 'app.stayExtension_id')
            // ->select('app.LabourName as LabourName','positions.PositionName as PositionName','nationalities.NationalityName as NationalityName',
            //         'app.ApproveLetterNo as ApproveLetterNo','app.ApproveDate as ApproveDate',
            //         'app.StartWorkingDate as StartWorkingDate','app.EndWorkingDate as EndWorkingDate','stay_extensions.StayExtensionMM as StayExtensionMM')
            ->where('app.profile_id', $application_head->profile_id)
            ->where('app.finish', 'no')
            ->where('app.ResignStatus', 'no')
            ->get();
        // dd($appointedLabourOpening);
        $applicationHead = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->join('positions', 'appLabour.position_id', '=', 'positions.id')
            ->join('nationalities', 'appLabour.nationality_id', '=', 'nationalities.id')
            ->join('stay_extensions', 'stay_extensions.id', '=', 'appHead.stayExtension_id')
            ->select(
                'appLabour.LabourName as LabourName',
                'appLabour.id as id',
                'positions.PositionName as PositionName',
                'nationalities.NationalityName as NationalityName',
                'appHead.ApprovedLetterNo as ApproveLetterNo',
                'appHead.ApprovedDate as ApproveDate',
                'appLabour.StartWorkingDate as StartWorkingDate',
                'appLabour.EndWorkingDate as EndWorkingDate',
                'stay_extensions.StayExtensionMM as StayExtensionMM',
            )
            ->where('appHead.profile_id', $application_head->profile_id)
            ->where('appHead.status_id', 9)
            ->where('appLabour.ResignStatus', 'no')
            ->where('appHead.id', '!=', $id)
            ->get();
        $proposalLocalAppointed = ProposalEmployee::where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 2)->get();
        // dd($proposalLocalAppointed);

        $micInfo = MICInformation::first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $desc = ProfileAttachDescription::where('tag_name', 'permit_attach')->first();
        $file = ProfileAttatchment::where('profile_attach_description_id', $desc->id)->where('profile_id', $application_head->profile_id)->first();
        return view('admin.labourDetail.appDetailLabour', compact('file', 'application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'proposalForeign', 'proposalLocal', 'labourIncreaseForeign', 'labourIncreaseLocal', 'finishLabour', 'stay_extensions', 'totalForeign', 'totalLocal', 'permitList', 'totalForeignInc', 'totalLocalInc', 'appointedLabourOpening', 'applicationHead', 'proposalLocalAppointed', 'micInfo', 'labourDetail', 'formattedConstructionDate', 'totalDays', 'finalMonths', 'finalYears', 'finalInvMonths', 'finalInvYears', 'invDays', 'formattedInvestmentDate', 'custom_remarks'));
    }

    // detail attach
    public function appDetailLabourAttach($id)
    {
        $detail = ApplicationDetailLabour::find($id);

        return view('admin.labourDetail.appDetailLabourAttach', compact('detail'));
    }

    // toName (ajax)
    public function toName(Request $request)
    {
        $toname = DB::table('admins')
            ->join('ranks', 'admins.rank_id', '=', 'ranks.id')
            ->select('admins.*', 'ranks.RankName', 'ranks.RankNameMM')
            ->where('admins.id', $request->get('id'))->get();

        return response()->json($toname);
    }

    public function foreignLabourExport(Request $request){
        $appointed = $request->appointed;
        $headAppointed = $request->headAppointed;

        return Excel::download(new ForeignLabourExport($appointed, $headAppointed),'foreign_labour_export.xlsx');
    }

    public function existing_foreign_labour_export(Request $request){
        $appointedEmployee = AppointedLabourOpening::where('finish', 'no')
        ->where('ResignStatus', 'no')
        ->when($request->approveFrom, function ($q) use ($request) {
            return $q->where('ApproveDate', '>=', $request->approveFrom);
        })
        ->when($request->approveTo, function ($q) use ($request) {
            return $q->where('ApproveDate', '<=', $request->approveTo);
        })
        ->get();

        $BO16_application_head_ids = ApplicationHead::where('applicationType_id', 1)->where('section_id', 2)->where('status_id', 9)->pluck('id');

        $BO16_approved_labours =ApplicationDetailLabour::whereIn('applicationHead_id', $BO16_application_head_ids)
        ->where('ResignStatus', 'no')
        ->whereHas('application_head', function($q) use($request) {
            return $q->when($request->approveFrom, function ($q) use ($request) {
                return $q->where('ApprovedDate', '>=', $request->approveFrom);
            })->when($request->approveTo, function ($q) use ($request) {
                return $q->where('ApprovedDate', '<=', $request->approveTo);
            });
        })
        ->get();
        return Excel::download(new ExistingForeignLabourExport($appointedEmployee, $BO16_approved_labours),'existing_foreign_labour_export.xlsx');
    }

    // application detail labour increase
    public function appDetailLabourIncrease($id, $formId)
    {
        $remarks = '';
        $letter_head = '';
        $application_head = ApplicationHead::find($id);
        $custom_remarks = [];
        $custom_remarks = CustomRemark::where('application_head_id', $application_head->id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        $finalYears = null;
        $finalMonths = null;
        $formattedConstructionDate = null;
        $totalDays = null;
        $totalYears = null;
        $totalMonths = null;

        // max construction period
        if ($application_head->profile->construction_period->max('construction_date_to')) {
            $maxConstructionDate = $application_head->profile->construction_period->max('construction_date_to');
            $constructionDateTime = DateTime::createFromFormat('Y-m-d', $maxConstructionDate);
            $formattedConstructionDate = $constructionDateTime->format('d-m-Y');

            // sum construction period
            $totalConstructionPeriod = $application_head->profile->construction_period->toArray();

            foreach ($totalConstructionPeriod as $item) {
                $totalYears += $item['ConstructionYear'] ?? 0;
                $totalMonths += $item['ConstructionMonth'] ?? 0;
                $totalDays += $item['ConstructionDay'] ?? 0;
            }
            // Convert excess months to years and excess days to months
            $totalMonths += floor($totalDays / 30);
            $totalDays = $totalDays % 30;

            // Convert excess years to months
            $totalMonths += $totalYears * 12;
            $totalYears = 0;

            // Calculate the final result in years, months, and days
            $finalYears = floor($totalMonths / 12);
            $finalMonths = $totalMonths % 12;
        }

        $invYears = null;
        $invMonths = null;
        $invDays = null;
        $formattedInvestmentDate = null;
        $finalInvYears = null;
        $finalInvMonths = null;

        if ($application_head->profile->proposal_inv_period->max('InvestmentEndDate')) {
            // max investment period
            $investmentPeriod = $application_head->profile->proposal_inv_period->toArray();
            $maxInvestmentDate = $application_head->profile->proposal_inv_period->max   ('InvestmentEndDate');
            $chgInvestmentDateTime = DateTime::createFromFormat('Y-m-d', $maxInvestmentDate);
            $formattedInvestmentDate = $chgInvestmentDateTime->format('d-m-Y');

            // sum investment period
            foreach ($investmentPeriod as $item) {
                $invYears += $item['InvYear'] ?? 0;
                $invMonths += $item['InvMonth'] ?? 0;
                $invDays += $item['InvDay'] ?? 0;
            }
            // Convert excess months to years and excess days to months
            $invMonths += floor($invDays / 30);
            $invDays = $invDays % 30;

            // Convert excess years to months
            $invMonths += $invYears * 12;
            $invYears = 0;

            // Calculate the final result in years, months, and days
            $finalInvYears = floor($invMonths / 12);
            $finalInvMonths = $invMonths % 12;
        }

        $labourDetail = ApplicationDetailLabour::where('applicationHead_id', $id)->first();


        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();
        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        //total new emp local and foriegn with scope function in application head
        $foreignIncreaseNow = ApplicationHead::labourincrease($id, 1);
        $localIncreaseNow = ApplicationHead::labourincrease($id, 2);

        // dd($foreignIncreaseNow);
        //labour_increase_openings with scope
        $foreign = LabourIncreaseOpening::Labouropening($application_head->profile_id, 1);
        $local = LabourIncreaseOpening::Labouropening($application_head->profile_id, 2);

        $foreignProposal = ProposalEmployee::ProposalLabour($application_head->profile_id)->where('labourType_id', 1)->first();
        $localProposal = ProposalEmployee::ProposalLabour($application_head->profile_id)->where('labourType_id', 2)->first();
        $proposalForeign = $foreignProposal == null ? 0 : $foreignProposal->qty;
        $proposalLocal = $localProposal == null ? 0 : $localProposal->qty;
        $permitList = $localProposal == null ? 0 : $localProposal->list;

        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign = ApplicationHead::Previouslabourincrease($id, $application_head->user_id, 1);

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal = ApplicationHead::Previouslabourincrease($id, $application_head->user_id, 2);
        //application_heads and  application_detail_labours
        $detailLabour = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->select(DB::raw('count(*) as qty'))
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appHead.status_id', 9)
            ->where('appLabour.ResignStatus', 'no')
            ->first();

        $appointedLabour = AppointedLabourOpening::where('user_id', $application_head->user_id)
            ->where('finish', 'yes')
            ->where('ResignStatus', 'no')->count();

        $finishLabour = 0;
        if ($detailLabour || $appointedLabour) {
            $finishLabour = $detailLabour->qty + $appointedLabour;
        }

        $totalLocalInc = $local + $labourIncreaseLocal;
        $totalForeignInc = $foreign + $labourIncreaseForeign;
        $totalForeign = $totalForeignInc + $foreignIncreaseNow + $proposalForeign;
        $totalLocal = $totalLocalInc + $localIncreaseNow + $proposalLocal;

        $appointedLabourOpening = DB::table('appointed_labour_openings as app')
            ->join('positions', 'app.position_id', '=', 'positions.id')
            ->join('nationalities', 'app.nationality_id', '=', 'nationalities.id')
            ->join('stay_extensions', 'stay_extensions.id', '=', 'app.stayExtension_id')
            ->select(
                'app.LabourName as LabourName',
                'positions.PositionName as PositionName',
                'nationalities.NationalityName as NationalityName',
                'app.ApproveLetterNo as ApproveLetterNo',
                'app.ApproveDate as ApproveDate',
                'app.StartWorkingDate as StartWorkingDate',
                'app.EndWorkingDate as EndWorkingDate',
                'stay_extensions.StayExtensionMM as StayExtensionMM'
            )
            ->where('app.profile_id', $application_head->profile_id)
            ->where('app.ResignStatus', 'no')
            ->where('app.finish', 'yes')
            ->get();
        // dd($appointedLabourOpening);
        $applicationHead = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->join('positions', 'appLabour.position_id', '=', 'positions.id')
            ->join('nationalities', 'appLabour.nationality_id', '=', 'nationalities.id')
            ->join('stay_extensions', 'stay_extensions.id', '=', 'appHead.stayExtension_id')
            ->select(
                'appLabour.LabourName as LabourName',
                'appLabour.id as id',
                'positions.PositionName as PositionName',
                'nationalities.NationalityName as NationalityName',
                'appHead.ApprovedLetterNo as ApproveLetterNo',
                'appHead.ApprovedDate as ApproveDate',
                'appLabour.StartWorkingDate as StartWorkingDate',
                'appLabour.EndWorkingDate as EndWorkingDate',
                'stay_extensions.StayExtensionMM as StayExtensionMM'
            )
            ->where('appHead.profile_id', $application_head->profile_id)
            ->where('appHead.status_id', 9)
            ->where('appLabour.ResignStatus', 'no')
            ->get();

        $proposalLocalAppointed = ProposalEmployee::where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 2)->get();
        // dd($applicationHead);

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        $local_foreign_quantities = ApplicationDetailLabourIncrease::where('applicationHead_id', $application_head->id)->select('position_id')
        ->selectRaw('SUM(CASE WHEN labourType_id = 1 THEN quantity ELSE 0 END) AS foreign_quantity')
        ->selectRaw('SUM(CASE WHEN labourType_id = 2 THEN quantity ELSE 0 END) AS local_quantity')
        ->with('position')
        ->groupBy('position_id')
        ->get();

        $adminRank = Auth::user()->rank;
        $current_admin = auth()->user();
        $true_admin = FormRankManagement::where('permit_endorsement_type_id', $current_admin->permitType_id)
                    ->where('rank_id', $current_admin->rank_id)
                    ->where('application_type_id', $application_head->applicationType_id)
                    ->where(function($query) use($application_head) {
                        $query->where('section_id', 1)->orWhere('section_id', $application_head->section_id);
                    })->first();
        return view('admin.labourDetail.appDetailLabourIncrease', compact('true_admin','application_head', 'admins', 'remarks', 'formId', 'checklists', 'selectedLists', 'letter_head', 'totalForeignInc', 'totalLocalInc', 'foreignIncreaseNow', 'localIncreaseNow', 'finishLabour', 'labourIncreaseForeign', 'labourIncreaseLocal', 'totalForeign', 'totalLocal', 'proposalLocal', 'proposalForeign', 'permitList', 'appointedLabourOpening', 'applicationHead', 'proposalLocalAppointed', 'receiver', 'micInfo', 'notesheet', 'adminPerson', 'finalYears', 'finalMonths', 'totalDays', 'formattedConstructionDate', 'finalInvYears', 'finalInvMonths', 'invDays', 'formattedInvestmentDate', 'labourDetail', 'custom_remarks', 'local_foreign_quantities'));
    }

    // applicaton detail machine form 6
    public function appDetailMachineForm6($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $machineItems = ApprovedProposalMachine::where('applicationHead_id', $id)
            ->where('IsTaxExempted', '=', 1)
            ->where('itemType_id', '=', 1)
            ->where('machineType_id', '=', 1)
            ->get();

        $buildingItems = ApprovedProposalMachine::where('applicationHead_id', $id)
            ->where('IsTaxExempted', '=', 1)
            ->where('itemType_id', '=', 1)
            ->where('machineType_id', '=', 2)
            ->get();
        $items = ApprovedProposalMachine::where('applicationHead_id', $id)
            ->where('IsTaxExempted', '=', 1)
            ->where('itemType_id', '=', 1)
            ->get();

        //$user_id = $application_head->user_id;
        $taxexempted = DB::table('approved_proposal_machines as am')
            ->select(DB::raw('COUNT(*) as count, SUM(am.TotalPrice) as amount'))
            ->where('am.IsTaxExemptedCO', '=', 1)
            ->where('am.itemType_id', '=', 1)
            ->where('am.applicationHead_id', '=', $id)
            ->get();

        $tax = DB::table('approved_proposal_machines as am')
            ->select(DB::raw('COUNT(*) as count, SUM(am.TotalPrice) as amount'))
            ->where('am.IsTaxExemptedCO', '=', 0)
            ->where('am.itemType_id', '=', 1)
            ->where('am.applicationHead_id', '=', $id)
            ->get();

        $proposalAmt = ProposalAmount::where('user_id', $user_id)
            ->where('Year', 0)->first();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $applyItemData = ApplyItemData::where('applicationHead_id', $id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.itemDetail.appDetailMachineForm6', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'machineItems', 'buildingItems', 'taxexempted', 'tax', 'attaches', 'applyItemData', 'receiver', 'proposalAmt', 'micInfo', 'notesheet', 'adminPerson', 'items'));
    }

    // application detail for machine with invoice
    public function appDetailMachineInvoice($id, $formId)
    {
        $letter_head = '';
        $appliedAmount = 0;
        $returnedAmount = 0;
        $applyingAmount = 0;
        $currentApplyAmount = 0;

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();
        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $applyMachines = DB::table('application_detail_machines as ad')
            ->join('approved_proposal_machines as am', 'am.id', '=', 'ad.proposal_machine_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'am.Qty', 'am.UnitPrice', 'sec_hs_code_gps.code', 'hs_codes.name', 'countries.CountryName', 'am.Unit', 'am.TotalPrice')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $permitLand = PermitLand::where('user_id', $application_head->user_id)->first();

        // Proposal Amount balance sheet
        $proposalAmount = ProposalAmount::where('user_id', $user_id)
            ->where('Year', 0)
            ->first();
        $proposalAmount = $proposalAmount->TaxExemptedMachine;

        // applied Amount balance sheet
        $applied = DB::table('application_detail_machines as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
            ->where(function ($query) {
                $query->where('ah.status_id', 9)
                    ->orWhere('ah.reRegisterStatus', 1);
            })
            ->where('ad.applicationHead_id', '!=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($applied[0]->amount != null) {
            $appliedAmount = $applied[0]->amount;
        }

        // returned amount
        $returned = DB::table('application_detail_return_machines as ar')
            ->select(DB::raw('SUM(ReturnAmount) AS amount'))
            ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
            ->where('ah.status_id', 9)
            ->where('ar.user_id', $user_id)
            ->get();
        if ($returned[0]->amount != null) {
            $returnedAmount = $returned[0]->amount;
        }

        // reregistered apply amount
        // $reregistered = DB::table('approved_proposal_machines as am')
        //                 ->select(DB::raw('SUM(ImportAmount) as amount'))
        //                 ->where('itemType_id', 1)
        //                 ->where('IsTaxExempted', 1)
        //                 ->where('user_id', $user_id)
        //                 ->get();
        // $reregisteredAmt = $reregistered[0]->amount;

        // applying Amount balance sheet
        $applying = DB::table('application_detail_machines as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
            ->where('ah.status_id', '!=', 9)
            ->where('ah.status_id', '!=', 8)
            ->where('ad.applicationHead_id', '!=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($applying[0]->amount != null) {
            $applyingAmount = $applying[0]->amount;
        }

        // applying Amount balance sheet
        $currentApply = DB::table('application_detail_machines as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->where('ad.applicationHead_id', '=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($currentApply->count() != 0) {
            $currentApplyAmount = $currentApply[0]->amount;
        }

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.itemDetail.appDetailItemInvoice', compact('application_head', 'admins', 'formId', 'letter_head', 'checklists', 'selectedLists', 'applyMachines', 'user_id', 'attaches', 'proposalAmount', 'micLetters', 'appliedAmount', 'returnedAmount', 'applyingAmount', 'currentApplyAmount', 'invoices', 'receiver', 'permitLand', 'micInfo', 'notesheet', 'adminPerson'));
    }

    // application detail for raw form 6
    public function appDetailRawForm6($id, $formId)
    {
        $letter_head = '';
        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();
        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();
        $rawHistories = AppDetailAnnualRawBalance::where('applicationHead_id', $id)->get();

        $taxexempted = DB::table('application_detail_annual_raw_form6s')
            ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
            ->where('IsTaxExemptedCO', '=', 1)
            ->where('applicationHead_id', '=', $id)
            ->get();
        $tax = DB::table('application_detail_annual_raw_form6s')
            ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
            ->where('IsTaxExemptedCO', '=', 0)
            ->where('applicationHead_id', '=', $id)
            ->get();
        $products = AppDetailAnnualRawProduct::where('applicationHead_id', $id)->get();
        $productHistories = SpecificProductHistory::where('applicationHead_id', $id)->get();
        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $applyItemData = ApplyItemData::where('applicationHead_id', $id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();

        return view('admin.itemDetail.appDetailRawForm6', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'raws', 'taxexempted', 'tax', 'attaches', 'applyItemData', 'products', 'rawHistories', 'receiver', 'micInfo', 'productHistories', 'notesheet', 'adminPerson'));
    }

    // application detail for raw with invoice (tax exempted)
    public function appDetailRawInvoice($id, $formId)
    {
        $letter_head = '';
        $appliedAmount = 0;
        $returnedAmount = 0;
        $applyingAmount = 0;
        $currentApplyAmount = 0;

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $year = $application_head->Year;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $applyRaws = DB::table('application_detail_raws as ad')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', '=', 'ad.proposal_raw_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'am.Qty', 'am.UnitPrice', 'sec_hs_code_gps.code', 'hs_codes.name', 'countries.CountryName', 'am.Unit', 'am.TotalPrice')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();

        // Proposal Amount balance sheet
        $proposalAmount = ProposalAmount::where('user_id', $user_id)
            ->where('Year', $year)
            ->first();
        $proposalAmount = $proposalAmount->TaxExemptedRaw;

        // applied Amount balance sheet (ခွင့်ပြုပြီး) tax exempt
        $applied = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
            ->where('ah.applicationType_id', 6)
            ->where(function ($query) {
                $query->where('ah.status_id', 9)
                    ->orWhere('ah.reRegisterStatus', 1);
            })
            ->where('ah.Year', $year)
            ->where('ad.applicationHead_id', '!=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($applied[0]->amount != null) {
            $appliedAmount = $applied[0]->amount;
        }

        // returned amount
        $returned = DB::table('application_detail_return_raws as ar')
            ->select(DB::raw('SUM(ReturnAmount) AS amount'))
            ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
            ->where('ah.status_id', 9)
            ->where('ar.user_id', $user_id)
            ->get();
        if ($returned[0]->amount != null) {
            $returnedAmount = $returned[0]->amount;
        }

        // applying Amount balance sheet
        $applying = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
            ->where('ah.applicationType_id', 6)
            ->where('ah.status_id', '!=', 9)
            ->where('ah.status_id', '!=', 8)
            ->where('ah.Year', $year)
            ->where('ad.applicationHead_id', '!=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($applying[0]->amount != null) {
            $applyingAmount = $applying[0]->amount;
        }

        // current apply Amount balance sheet
        $currentApply = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->where('ad.applicationHead_id', '=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($currentApply->count() != 0) {
            $currentApplyAmount = $currentApply[0]->amount;
        }

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.itemDetail.appDetailItemInvoice', compact('application_head', 'admins', 'formId', 'letter_head', 'checklists', 'selectedLists', 'applyRaws', 'user_id', 'attaches', 'proposalAmount', 'micLetters', 'appliedAmount', 'returnedAmount', 'applyingAmount', 'currentApplyAmount', 'invoices', 'receiver', 'micInfo', 'notesheet', 'adminPerson'));
    }

    // application detail for raw with invoice (tax)
    public function appDetailRawTaxInvoice($id, $formId)
    {
        $letter_head = '';
        $appliedAmount = 0;
        $returnedAmount = 0;
        $applyingAmount = 0;
        $currentApplyAmount = 0;

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $year = $application_head->Year;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $applyRaws = DB::table('application_detail_raws as ad')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', '=', 'ad.proposal_raw_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'am.Qty', 'am.UnitPrice', 'sec_hs_code_gps.code', 'hs_codes.name', 'countries.CountryName', 'am.Unit', 'am.TotalPrice')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();

        // Proposal Amount balance sheet (tax)
        $proposalAmount = ProposalAmount::where('user_id', $user_id)
            ->where('Year', $year)
            ->first();
        $proposalAmount = $proposalAmount->TaxRaw;

        // applied Amount balance sheet (ခွင့်ပြုပြီး) tax
        $applied = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
            ->where('ah.applicationType_id', 10)
            ->where(function ($query) {
                $query->where('ah.status_id', 9)
                    ->orWhere('ah.reRegisterStatus', 1);
            })
            ->where('ah.Year', $year)
            ->where('ad.applicationHead_id', '!=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($applied[0]->amount != null) {
            $appliedAmount = $applied[0]->amount;
        }

        // returned amount
        $returned = DB::table('application_detail_return_raws as ar')
            ->select(DB::raw('SUM(ReturnAmount) AS amount'))
            ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
            ->where('ah.status_id', 9)
            ->where('ar.user_id', $user_id)
            ->get();
        if ($returned[0]->amount != null) {
            $returnedAmount = $returned[0]->amount;
        }

        // applying Amount balance sheet
        $applying = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
            ->where('ah.applicationType_id', 10)
            ->where('ah.status_id', '!=', 9)
            ->where('ah.status_id', '!=', 8)
            ->where('ah.Year', $year)
            ->where('ad.applicationHead_id', '!=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($applying[0]->amount != null) {
            $applyingAmount = $applying[0]->amount;
        }

        // current apply Amount balance sheet
        $currentApply = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ImportAmount) AS amount'))
            ->where('ad.applicationHead_id', '=', $application_head->id)
            ->where('ad.user_id', $user_id)
            ->get();
        if ($currentApply->count() != 0) {
            $currentApplyAmount = $currentApply[0]->amount;
        }

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.itemDetail.appDetailItemInvoice', compact('application_head', 'admins', 'formId', 'letter_head', 'checklists', 'selectedLists', 'applyRaws', 'user_id', 'attaches', 'proposalAmount', 'micLetters', 'appliedAmount', 'returnedAmount', 'applyingAmount', 'currentApplyAmount', 'invoices', 'receiver', 'micInfo', 'notesheet', 'adminPerson'));
    }

    // application detail for annual raw tax
    public function appDetailAnRawTax($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();
        $rawHistories = AppDetailAnnualRawBalance::where('applicationHead_id', $id)->get();

        $tax = DB::table('application_detail_annual_raw_form6s')
            ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
            ->where('IsTaxExemptedCO', '=', 0)
            ->where('applicationHead_id', '=', $id)
            ->get();
        $products = AppDetailAnnualRawProduct::where('applicationHead_id', $id)->get();
        $productHistories = SpecificProductHistory::where('applicationHead_id', $id)->get();
        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $applyItemData = ApplyItemData::where('applicationHead_id', $id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.itemDetail.appDetailRawForm6', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'raws', 'attaches', 'applyItemData', 'products', 'tax', 'rawHistories', 'receiver', 'micInfo', 'productHistories', 'notesheet', 'adminPerson'));
    }

    // application detail for Initial raw form 6
    public function appDetailInitialRawForm6($id, $formId)
    {
        $letter_head = '';
        $countries = Country::all();
        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $raws = ApplicationDetailInitialRaw::where('applicationHead_id', $id)->with('hs_code')->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.itemDetail.appDetailInitialRawForm6', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'raws', 'attaches', 'invoices', 'micInfo', 'receiver', 'notesheet', 'adminPerson', 'countries'));
    }

    // invoice amend
    public function appDetailInvoiceAmend($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $histories = InvoiceAmendHistory::where('applicationHead_id', $id)->get();
        $amends = ApplicationDetailInvoiceAmend::where('applicationHead_id', $id)->get();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.amendment.item.appDetailInvoiceAmend', compact('application_head', 'admins', 'formId', 'letter_head', 'checklists', 'selectedLists', 'user_id', 'attaches', 'histories', 'amends', 'micInfo', 'receiver', 'notesheet', 'section', 'adminPerson', 'micLetters'));
    }

    // applicant submit
    public function applicationSend(Request $request)
    {
        // dd($request->all());
        if($request->hasfile('addatt')){
            $desc = $request->addDesc;
            foreach($request->addatt as $index => $file){
                $descValue =$desc[$index];
                Validator::make(['addDesc' => $descValue],[
                    'addDesc' => 'required'
                ])->validate();
            }
        }

        $allFiles = $request->allFiles();
        $attach_array_key = ['addatt'];
        fileValidate($allFiles, $attach_array_key);
        $application_head = ApplicationHead::find($request->application_head_id);

        $apply_times = $application_head->InvestorApplyTimes;
        if ($request->saveDraft) {
            if ($application_head->applicationType_id == 3) {
                $items = ApprovedProposalMachine::where('applicationHead_id', $application_head->id)
                    ->where('IsTaxExempted', 1)
                    ->where('itemType_id', 1)
                    ->get();
            } elseif ($application_head->applicationType_id == 5) {
                $items = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $application_head->id)
                    ->where('IsActive', '!=', 0)
                    ->get();
            }
            foreach ($items as $item) {
                if ($request->has('isTaxCheck'.$item->id)) {
                    $item->update([
                        'IsTaxExemptedCO' => 1,
                    ]);
                } else {
                    $item->update([
                        'IsTaxExemptedCO' => 0,
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Your data has already saved.');
        }
        // Apply state(1), btnassign
        if ($request->assign) {
            $toAdminID = $request->ToAdminID;
            $admin = Admin::find($toAdminID);
            $ToRankID = $admin->rank->id;
            //dd($ToRankID);

            // update status assign
            $application_head->update([
                'status_id' => '2',
                'caseAssignOfficer_id' => Auth::user()->id,
                'caseAssignOfficerRank_id' => Auth::user()->rank_id,
                'assign_mgs' => $request->assign_mgs,
                'caseOfficer_id' => $toAdminID,
                'caseOfficerRank_id' => $ToRankID,
            ]);
            if ($request->custom_remark) {
                $custom_remark = CustomRemark::create([
                    'application_head_id' => $request->application_head_id,
                    'remark' => $request->custom_remark,
                    'admin_id' => Auth::user()->id,
                    'rank_id' => Auth::user()->rank->id,
                    'date' => now(),
                ]);
            }
            // redirect newcase blade
            $id = 0;

            return redirect()->route('showApplication', ['id' => $id]);
        }

        // btnsubmit
        elseif ($request->submit) {
            // machine and annual raw with form 6 (case officer)
            if (($application_head->applicationType_id == 3 || $application_head->applicationType_id == 5) && (Auth::user()->rank->IsCaseOfficer == 1)) {
                if ($application_head->applicationType_id == 3) {
                    $items = ApprovedProposalMachine::where('applicationHead_id', $application_head->id)
                        ->where('IsTaxExempted', '=', 1)
                        ->where('itemType_id', '=', 1)
                        ->get();
                } elseif ($application_head->applicationType_id == 5) {
                    $items = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $application_head->id)
                        ->where('IsActive', '!=', 0)
                        ->get();
                }

                foreach ($items as $item) {
                    if ($request->has('isTaxCheck'.$item->id)) {
                        $item->update([
                            'IsTaxExemptedCO' => 1,
                        ]);
                    } else {
                        $item->update([
                            'IsTaxExemptedCO' => 0,
                        ]);
                    }
                }
            }

            // Assign State(2), btnsumbit
            if ($application_head->status_id == 2) {
                $admin = Admin::find($request->ToAdminID);
                $ToRankID = $admin->rank->id;

                $application_head = ApplicationHead::find($request->application_head_id);
                // dd($application_head);

                // checklist
                $selected = '';
                $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

                // check selected list already exist (for second time apply | caseofficer)
                $hasSelectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
                // delete old selected list
                if (! is_null($hasSelectedLists)) {
                    SelectedChecklist::where('applicationHead_id', $application_head->id)->delete();
                }

                // save isChecked or not with 1/0
                foreach ($checklists as $cl) {
                    if ($request->has('checkList'.$cl->id)) {
                        $selected = SelectedChecklist::create([
                            'applicationHead_id' => $application_head->id,
                            'app_type_checklist_id' => $cl->id,
                            'isChecked' => 1,
                        ]);
                    } else {
                        $selected = SelectedChecklist::create([
                            'applicationHead_id' => $application_head->id,
                            'app_type_checklist_id' => $cl->id,
                            'isChecked' => 0,
                        ]);
                    }
                }
                //dd($selected);
                // update status in-process
                $application_head->update(['status_id' => 3]);

                // update remark
                $remark = Remark::where('applicationHead_id', $application_head->id);

                $remark->update(['SubmittedStatus' => 1]);
                // start to add new record to remarks with submitted status 0
                if ($request->Remark == 'option1') {
                    $remark = Remark::create([
                        'applicationHead_id' => $request['application_head_id'],
                        'ApplyTimes' => $apply_times,
                        'comment' => $request['Comment1'],
                        'CommentDate' => now(),
                        'fromAdmin_id' => Auth::user()->id,
                        'fromRank_id' => Auth::user()->rank->id,
                        'toAdmin_id' => $request['ToAdminID'],
                        'toRank_id' => $ToRankID,
                        'SubmittedStatus' => 0,
                    ]);
                } else {
                    $remark = Remark::create([
                        'applicationHead_id' => $request['application_head_id'],
                        'ApplyTimes' => $apply_times,
                        'comment' => $request['Comment2'],
                        'CommentDate' => now(),
                        'fromAdmin_id' => Auth::user()->id,
                        'fromRank_id' => Auth::user()->rank->id,
                        'toAdmin_id' => $request['ToAdminID'],
                        'toRank_id' => $ToRankID,
                        'SubmittedStatus' => 0,
                    ]);
                }
                if ($request->custom_remark) {
                    $custom_remark = CustomRemark::create([
                        'application_head_id' => $request->application_head_id,
                        'remark' => $request->custom_remark,
                        'admin_id' => Auth::user()->id,
                        'rank_id' => Auth::user()->rank->id,
                        'date' => now(),
                    ]);
                }
                // remark attach
                if ($request->hasfile('addatt')) {
                    $i = 0;
                    $Description = $request->addDesc;

                    $FilePath = $request->file('addatt');

                    if ($FilePath) {
                        foreach ($FilePath as $file) {
                            if ($file) {
                                $upload_path = storage_path('app/upload').'/remark_attach/';
                                $filename = Str::random(40).'RemarkAttach'.time().'.'.$file->getClientOriginalExtension();
                                $name = '/remark_attach/'.$filename;
                                $file->move($upload_path, $filename);
                                $fileSize = number_format(File::size($upload_path.$filename) / 1048576, 3).' MB';

                                RemarkAttachment::create([
                                    'remark_id' => $remark->id,
                                    'path' => $name,
                                    'description' => $Description[$i],
                                    'FileSize' => $fileSize,
                                ]);

                                $i++;
                            }
                        }
                    }
                }

                // redirect inbox blade
                $id = 1;

                return redirect()->route('showApplication', ['id' => $id]);
            }

            // Inprocess State(3), btnsubmit
            elseif ($application_head->status_id == 3) {
                $admin = Admin::find($request->ToAdminID);
                $ToRankID = $admin->rank->id;

                $application_head = ApplicationHead::find($request->application_head_id);

                if (Auth::user()->rank_id == 2 || Auth::user()->rank_id == 3) {
                    // checklist
                    $selected = '';
                    $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

                    // check selected list already exist (for second time apply | caseofficer)
                    $hasSelectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

                    // delete old selected list
                    if (! is_null($hasSelectedLists)) {
                        SelectedChecklist::where('applicationHead_id', $application_head->id)->delete();
                    }

                    // save isChecked or not with 1/0
                    foreach ($checklists as $cl) {
                        if ($request->has('checkList'.$cl->id)) {
                            $selected = SelectedChecklist::create([
                                'applicationHead_id' => $application_head->id,
                                'app_type_checklist_id' => $cl->id,
                                'isChecked' => 1,
                            ]);
                        } else {
                            $selected = SelectedChecklist::create([
                                'applicationHead_id' => $application_head->id,
                                'app_type_checklist_id' => $cl->id,
                                'isChecked' => 0,
                            ]);
                        }
                    }
                    //dd($selected);
                }

                // update status to in-process
                $application_head->update(['status_id' => 3]);

                // update remark
                $remark = Remark::where('applicationHead_id', $application_head->id);

                $remark->update(['SubmittedStatus' => 1]);

                // add one new record with submitted status 0
                if ($request->Remark == 'option1') {
                    $remark = Remark::create([
                        'applicationHead_id' => $request['application_head_id'],
                        'ApplyTimes' => $apply_times,
                        'comment' => $request['Comment1'],
                        'CommentDate' => now(),
                        'fromAdmin_id' => Auth::user()->id,
                        'fromRank_id' => Auth::user()->rank->id,
                        'toAdmin_id' => $request['ToAdminID'],
                        'toRank_id' => $ToRankID,
                        'SubmittedStatus' => 0,
                    ]);
                } else {
                    $remark = Remark::create([
                        'applicationHead_id' => $request['application_head_id'],
                        'ApplyTimes' => $apply_times,
                        'comment' => $request['Comment2'],
                        'CommentDate' => now(),
                        'fromAdmin_id' => Auth::user()->id,
                        'fromRank_id' => Auth::user()->rank->id,
                        'toAdmin_id' => $request['ToAdminID'],
                        'toRank_id' => $ToRankID,
                        'SubmittedStatus' => 0,
                    ]);
                }

                // remark attach
                if ($request->hasfile('addatt')) {
                    $i = 0;
                    $Description = $request->addDesc;

                    $FilePath = $request->file('addatt');

                    if ($FilePath) {
                        foreach ($FilePath as $file) {
                            if ($file) {
                                $upload_path = storage_path('app/upload').'/remark_attach/';
                                $filename = Str::random(40).'RemarkAttach'.time().'.'.$file->getClientOriginalExtension();
                                $name = '/remark_attach/'.$filename;
                                $file->move($upload_path, $filename);
                                $fileSize = number_format(File::size($upload_path.$filename) / 1048576, 3).' MB';

                                RemarkAttachment::create([
                                    'remark_id' => $remark->id,
                                    'path' => $name,
                                    'description' => $Description[$i],
                                    'FileSize' => $fileSize,
                                ]);

                                $i++;
                            }
                        }
                    }
                }
                if ($request->custom_remark) {
                    $custom_remark = CustomRemark::create([
                        'application_head_id' => $request->application_head_id,
                        'remark' => $request->custom_remark,
                        'admin_id' => Auth::user()->id,
                        'rank_id' => Auth::user()->rank->id,
                        'date' => now(),
                    ]);
                }
                // redirect inbox blade
                $id = 1;

                return redirect()->route('showApplication', ['id' => $id]);
            }

            // Reapply State(10), btnsubmit
            elseif ($application_head->status_id == 10) {
                $admin = Admin::find($request->ToAdminID);
                $ToRankID = $admin->rank->id;

                $application_head = ApplicationHead::find($request->application_head_id);

                // checklist
                $selected = '';
                $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

                // check selected list already exist (for second time apply | caseofficer)
                $hasSelectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

                // delete old selected list
                if (! is_null($hasSelectedLists)) {
                    SelectedChecklist::where('applicationHead_id', $application_head->id)->delete();
                }

                // save isChecked or not with 1/0
                foreach ($checklists as $cl) {
                    if ($request->has('checkList'.$cl->id)) {
                        $selected = SelectedChecklist::create([
                            'applicationHead_id' => $application_head->id,
                            'app_type_checklist_id' => $cl->id,
                            'isChecked' => 1,
                        ]);
                    } else {
                        $selected = SelectedChecklist::create([
                            'applicationHead_id' => $application_head->id,
                            'app_type_checklist_id' => $cl->id,
                            'isChecked' => 0,
                        ]);
                    }
                }
                //dd($selected);

                // update status to in-process
                $application_head->update(['status_id' => 3]);

                // update remark
                $remark = Remark::where('applicationHead_id', $application_head->id);

                $remark->update(['SubmittedStatus' => 1]);

                // add one new record with submitted status 0
                if ($request->Remark == 'option1') {
                    $remark = Remark::create([
                        'applicationHead_id' => $request['application_head_id'],
                        'ApplyTimes' => $apply_times,
                        'comment' => $request['Comment1'],
                        'CommentDate' => now(),
                        'fromAdmin_id' => Auth::user()->id,
                        'fromRank_id' => Auth::user()->rank->id,
                        'toAdmin_id' => $request['ToAdminID'],
                        'toRank_id' => $ToRankID,
                        'SubmittedStatus' => 0,
                    ]);
                } else {
                    $remark = Remark::create([
                        'applicationHead_id' => $request['application_head_id'],
                        'ApplyTimes' => $apply_times,
                        'comment' => $request['Comment2'],
                        'CommentDate' => now(),
                        'fromAdmin_id' => Auth::user()->id,
                        'fromRank_id' => Auth::user()->rank->id,
                        'toAdmin_id' => $request['ToAdminID'],
                        'toRank_id' => $ToRankID,
                        'SubmittedStatus' => 0,
                    ]);
                }

                // remark attach
                if ($request->hasfile('addatt')) {
                    $i = 0;
                    $Description = $request->addDesc;

                    $FilePath = $request->file('addatt');

                    if ($FilePath) {
                        foreach ($FilePath as $file) {
                            if ($file) {
                                $upload_path = storage_path('app/upload').'/remark_attach/';
                                $filename = Str::random(40).'RemarkAttach'.time().'.'.$file->getClientOriginalExtension();
                                $name = '/remark_attach/'.$filename;
                                $file->move($upload_path, $filename);
                                $fileSize = number_format(File::size($upload_path.$filename) / 1048576, 3).' MB';

                                RemarkAttachment::create([
                                    'remark_id' => $remark->id,
                                    'path' => $name,
                                    'description' => $Description[$i],
                                    'FileSize' => $fileSize,
                                ]);

                                $i++;
                            }
                        }
                    }
                }
                if ($request->custom_remark) {
                    $custom_remark = CustomRemark::create([
                        'application_head_id' => $request->application_head_id,
                        'remark' => $request->custom_remark,
                        'admin_id' => Auth::user()->id,
                        'rank_id' => Auth::user()->rank->id,
                        'date' => now(),
                    ]);
                }
                // redirect inbox blade
                $id = 1;

                return redirect()->route('showApplication', ['id' => $id]);
            }
        }
    }

    // application approve
    public function approve(Request $request, $id)
    {
        $stayExtension = '';
        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $profile_id = $application_head->profile_id;

        // apply labour
        if ($application_head->applicationType_id == 1) {
            $detailLabour = DB::table('application_heads as appHead')
                ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                ->select(DB::raw('count(*) as qty'))
                ->where('appHead.user_id', $user_id)
                ->where('appHead.id', '!=', $id)
                ->where('appHead.applicationType_id', 1)
                ->where('appLabour.ResignStatus', 'no')
                ->first();

            $appointedLabour = AppointedLabourOpening::where('user_id', $application_head->user_id)
                ->where('finish', 'no')
                ->where('ResignStatus', 'no')->count();

            $finishLabour = 0;
            if ($detailLabour || $appointedLabour) {
                $finishLabour = $detailLabour->qty + $appointedLabour;
            }
            $foreign = LabourIncreaseOpening::Labouropening($application_head->profile_id, 1);
            $local = LabourIncreaseOpening::Labouropening($application_head->profile_id, 2);
            //application_heads application_detail_labour_increases and labour id=1
            $labourIncreaseForeign = ApplicationHead::PreviousLabourIncrease($id, $application_head->user_id, 1);
            //application_heads and  application_detail_labour_increases and labour id=2
            $labourIncreaseLocal = ApplicationHead::PreviousLabourIncrease($id, $application_head->user_id, 2);
            $totalLocalInc = $local + $labourIncreaseLocal;
            $totalForeignInc = $foreign + $labourIncreaseForeign;

            $localProposal = ProposalEmployee::ProposalLabour($application_head->profile_id)->where('labourType_id', 2)->first();
            $permitList = $localProposal == null ? 0 : $localProposal->list;
            $stayExtension = $request->stay_extension;
            $application_head->update([
                'stayExtension_id' => $stayExtension,
                'appointed_foreign_approved' => $finishLabour,
                'inc_foreign_approved' => $totalForeignInc,
                'appointed_local_approved' => $permitList,
                'inc_local_approved' => $totalLocalInc,
            ]);
        }

        // increase labour
        elseif ($application_head->applicationType_id == 2) {
            // save isChecked or not with 1/0
            foreach ($application_head->app_detail_labour_increases as $result) {
                if ($request->has('check'.$result->id) == false) {
                    $increase = 'increase';
                    $checkId = $result->id;
                    $final = $increase.$checkId;
                    $appIncrease = ApplicationDetailLabourIncrease::find($checkId);
                    $appIncrease->update(['old_quantity' => $appIncrease->quantity]);
                    $appIncrease->update(['quantity' => $request->$final]);
                }
            }
        }

        // raw form 6
        elseif ($application_head->applicationType_id == 5) {
            // approved raw form 6 amount for each year
            $taxexempted = DB::table('application_detail_annual_raw_form6s')
                ->select(DB::raw('SUM(TotalPrice) as amount'))
                ->where('IsTaxExemptedCO', '=', 1)
                ->where('applicationHead_id', '=', $id)
                ->get();
            $amount = $taxexempted[0]->amount;

            $user_id = $application_head->user_id;
            $year = $application_head->Year;

            // to check if it is already exist currently approved year
            $proposal = ProposalAmount::where('user_id', $user_id)
                ->where('Year', $year)
                ->first();
            // save or update proposal amount for Invoice of each year
            if ($proposal == null) {
                ProposalAmount::create([
                    'user_id' => $user_id,
                    'profile_id' => $application_head->profile_id,
                    'Year' => $year,
                    'TaxExemptedRaw' => $amount,
                ]);
            } else {
                $proposal->update(['TaxExemptedRaw' => $amount]);
            }

            DB::statement("UPDATE `application_detail_annual_raw_form6s` SET IsTaxExempted = IsTaxExemptedCO WHERE applicationHead_id = $id");

            //DB::statement("UPDATE `approved_proposal_raws` SET IsTaxExempted=0, IsTaxExemptedCO=0 WHERE id In (SELECT proposal_id FROM application_detail_annual_raw_form6s WHERE applicationHead_id = $id AND IsTaxExemptedCO=0)");

            SpecificProduct::where('user_id', $application_head->user_id)
                ->where('IsActive', '!=', 0)
                ->update(['IsActive' => 1]);

            $startDate = $request->startDate;
            $endDate = $request->endDate;

            $application_head->update([
                'AnnualRawStartDate' => $startDate,
                'AnnualRawEndDate' => $endDate,
            ]);
        }

        // annual raw tax
        elseif ($application_head->applicationType_id == 9) {
            // approved raw form 6 amount for each year
            $tax = DB::table('application_detail_annual_raw_form6s')
                ->select(DB::raw('SUM(TotalPrice) as amount'))
                ->where('IsTaxExemptedCO', '=', 0)
                ->where('applicationHead_id', '=', $id)
                ->get();
            $amount = $tax[0]->amount;

            $user_id = $application_head->user_id;
            $year = $application_head->Year;

            // to check if it is already exist currently approved year
            $proposal = ProposalAmount::where('user_id', $user_id)
                ->where('Year', $year)
                ->first();
            // save or update proposal amount for Invoice of each year
            if ($proposal->count() == 0) {
                ProposalAmount::create([
                    'user_id' => $user_id,
                    'profile_id' => $application_head->profile_id,
                    'Year' => $year,
                    'TaxRaw' => $amount,
                ]);
            } else {
                $proposal->update([
                    'TaxRaw' => $amount,
                ]);
            }
            SpecificProduct::where('user_id', $application_head->user_id)
                ->where('IsActive', '!=', 0)
                ->update(['IsActive' => 1]);

            $startDate = $request->startDate;
            $endDate = $request->endDate;

            $application_head->update([
                'AnnualRawStartDate' => $startDate,
                'AnnualRawEndDate' => $endDate,
            ]);
        }
        //investor amend
        elseif ($application_head->applicationType_id == 7) {
            $investorAmend = InvestorAmendment::where('applicationHead_id', $id)->first();
            $type = '';
            if ($investorAmend->InvestorNationality_id == 119) {
                $type = 'local';
            } else {
                $type = 'foreign';
            }
            Profile::where('id', $application_head->profile_id)
                ->update([
                    'investorType' => $type,
                    'InvestorName' => $investorAmend->InvestorName,
                    'InvestorNationality_id' => $investorAmend->InvestorNationality_id,
                    'LocalAddress' => $investorAmend->LocalAddress,
                    'ForeignAddress' => $investorAmend->ForeignAddress,
                    'InvestorPassport' => $investorAmend->InvestorPassport,
                    'NRC' => $investorAmend->NRC,
                    'phoneNo' => $investorAmend->phoneNo,
                ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        }
        //company amend
        elseif ($application_head->applicationType_id == 8) {
            $companyAmend = CompanyAmendment::where('applicationHead_id', $id)->first();
            Profile::where('id', $application_head->profile_id)
                ->update([
                    'CompanyName' => $companyAmend->CompanyName,
                ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        }

        //parent company amend
        elseif ($application_head->applicationType_id == 14) {
            $parentAmend = ParentCompanyAmendment::where('applicationHead_id', $id)->first();
            Profile::where('id', $application_head->profile_id)
                ->update([
                    'ParentCompanyName' => $parentAmend->ParentCompanyName,
                    'parentEstablishCountry' => $parentAmend->parentEstablishCountry,
                    'parentAddress' => $parentAmend->parentAddress,
                    'ParentRegistrationNo' => $parentAmend->ParentRegistrationNo,
                ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        } elseif ($application_head->applicationType_id == 28) {
            $saleAmend = SaleRatioAmendment::where('applicationHead_id', $application_head->id)->first();
            Profile::where('id', $application_head->profile_id)
                ->update([
                    'local_sale_ratio' => $saleAmend->local_sale_ratio,
                    'foreign_sale_ratio' => $saleAmend->foreign_sale_ratio,
                ]);
        }
        //form of invest amend
        elseif ($application_head->applicationType_id == 22) {
            $investForm = InvestmentFormAmendment::where('applicationHead_id', $application_head->id)->first();
            Profile::where('id', $application_head->profile_id)
                ->update([
                    'InvestmentType' => $investForm->InvestmentType,
                ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        } elseif ($application_head->applicationType_id == 32) {
            $application_head->update([
                'status_id' => 9,
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
                'AmendApproveDate' => now(),
            ]);
        }

        //share transfer approve
        elseif ($application_head->applicationType_id == 43) {
            $shareInfo = ShareHolder::where('profile_id', $application_head->profile_id)->delete();
            $shareTransfer = ShareTransfer::where('applicationHead_id', $id)->get();
            $profile = Profile::where('id', $application_head->profile_id)->first();
            foreach ($shareTransfer as $result) {
                Shareholder::create([
                    'type' => $result->type,
                    'name' => $result->name,
                    'nationality_id' => $result->nationality_id,
                    'passport' => $result->passport,
                    'CompanyRegistrationNo' => $result->CompanyRegistrationNo,
                    'GovernmentName' => $result->GovernmentName,
                    'GovernmentAddress' => $result->GovernmentAddress,
                    'qty' => $result->qty,
                    'rate' => $result->rate,
                    'total' => $result->total,
                    'CompanyName' => $result->CompanyName,
                    'ratio' => $result->ratio,
                    'currency_id' => $result->currency_id,
                    'country_id' => $result->country_id,
                    'profile_id' => $profile->id,
                    'user_id' => $profile->user_id,
                ]);
            }
        }

        // commercial date
        elseif ($application_head->applicationType_id == 33) {
            AppDetailCommercialDate::where('applicationHead_id', $id)
                ->update([
                    'CommercialDate' => $request->commercialDate,
                    'TaxExemptedTerm' => $request->taxExemptedTerm,
                    'TaxExemptedDate' => $request->taxExemptedDate,
                    'Law' => $request->law,
                    'TaxExemptedLaw' => $request->taxExemptedlaw,
                ]);
        } elseif ($application_head->applicationType_id == 34) {
            $profile = Profile::where('id', $application_head->profile_id)->first();
            $foreignCapital = ForeignCapitalBroughtExtend::where('applicationHead_id', $application_head->id)
                ->update([
                    'CapitalBroughtDateFrom' => $request->capitalExtendDateFrom,
                    'CapitalBroughtDateTo' => $request->capitalExtendDateTo,
                    'capital_brought_year' => $request->capitalExtendYear,
                    'capital_brought_month' => $request->capitalExtendMonth,
                ]);
            $foreignCapital = ForeignCapitalBroughtExtend::where('applicationHead_id', $application_head->id)->first();
            ForeignCapitalBroughtInfo::create([
                'profile_id' => $profile->id,
                'user_id' => $profile->user_id,
                'type' => 1,
                'CapitalBroughtDateFrom' => $foreignCapital->CapitalBroughtDateFrom,
                'CapitalBroughtDateTo' => $foreignCapital->CapitalBroughtDateTo,
                'capital_brought_year' => $foreignCapital->capital_brought_year,
                'capital_brought_month' => $foreignCapital->capital_brought_month,
            ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        } elseif ($application_head->applicationType_id == 35) {
            $profile = Profile::where('id', $application_head->profile_id)->first();
            $investmentCapital = InvestmentCapitalChange::where('applicationHead_id', $application_head->id)->first();
            $investmentCapitalHistory = InvestmentCapitalChangeHistory::where('applicationHead_id', $application_head->id)->first();

            $otherCapitalProposal = OtherProposalCapital::where('profile_id', $profile->id)->get();
            $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $id)->get();

            $totalUSD = null;
            $totalMMK = null;
            $cashUSD = null;
            $cashMMK = null;
            $machineMMK = null;
            $machineUSD = null;
            $rawMMK = null;
            $rawUSD = null;
            $constructionMMK = null;
            $constructionUSD = null;
            $vehicleMMK = null;
            $vehicleUSD = null;
            $buildingMMK = null;
            $buildingUSD = null;
            $furnitureMMK = null;
            $furnitureUSD = null;
            $intellectualMMK = null;
            $intellectualUSD = null;
            $cashTotal = null;
            $machineTotal = null;
            $constructionTotal = null;
            $vehicleTotal = null;
            $rawTotal = null;
            $buildingTotal = null;
            $furnitureTotal = null;
            $intellectualTotal = null;

            if ($investmentCapital->amend_type == 'increase') {
                $totalUSD = $investmentCapitalHistory->ApproveInvestAmountUSD + $investmentCapital->investAmountUSD;
                $totalMMK = $investmentCapitalHistory->ApproveInvestAmountMMK + $investmentCapital->investAmountMMK;
                $total = $investmentCapitalHistory->TotalApproveAmount + $investmentCapital->TotalApproveAmount;
                $cashUSD = $investmentCapitalHistory->cashUSD + $investmentCapital->cashUSD;
                $cashMMK = $investmentCapitalHistory->cashMMK + $investmentCapital->cashMMK;
                $machineMMK = $investmentCapitalHistory->machineMMK + $investmentCapital->machineMMK;
                $machineUSD = $investmentCapitalHistory->machineUSD + $investmentCapital->machineUSD;
                $rawMMK = $investmentCapitalHistory->rawMMK + $investmentCapital->rawMMK;
                $rawUSD = $investmentCapitalHistory->rawUSD + $investmentCapital->rawUSD;
                $constructionMMK = $investmentCapitalHistory->constructionMMK + $investmentCapital->constructionMMK;
                $constructionUSD = $investmentCapitalHistory->constructionUSD + $investmentCapital->constructionUSD;
                $vehicleMMK = $investmentCapitalHistory->vehicleMMK + $investmentCapital->vehicleMMK;
                $vehicleUSD = $investmentCapitalHistory->vehicleUSD + $investmentCapital->vehicleUSD;
                $buildingMMK = $investmentCapitalHistory->buildingMMK + $investmentCapital->buildingMMK;
                $buildingUSD = $investmentCapitalHistory->buildingUSD + $investmentCapital->buildingUSD;
                $furnitureMMK = $investmentCapitalHistory->furnitureMMK + $investmentCapital->furnitureMMK;
                $furnitureUSD = $investmentCapitalHistory->furnitureUSD + $investmentCapital->furnitureUSD;
                $intellectualMMK = $investmentCapitalHistory->intellectualMMK + $investmentCapital->intellectualMMK;
                $intellectualUSD = $investmentCapitalHistory->intellectualUSD + $investmentCapital->intellectualUSD;
                $cashTotal = $investmentCapitalHistory->cashTotal + $investmentCapital->cashTotal;
                $machineTotal = $investmentCapitalHistory->machineTotal + $investmentCapital->machineTotal;
                $constructionTotal = $investmentCapitalHistory->constructionTotal + $investmentCapital->constructionTotal;
                $vehicleTotal = $investmentCapitalHistory->vehicleTotal + $investmentCapital->vehicleTotal;
                $rawTotal = $investmentCapitalHistory->rawTotal + $investmentCapital->rawTotal;
                $buildingTotal = $investmentCapitalHistory->buildingTotal + $investmentCapital->buildingTotal;
                $furnitureTotal = $investmentCapitalHistory->furnitureTotal + $investmentCapital->furnitureTotal;
                $intellectualTotal = $investmentCapitalHistory->intellectualTotal + $investmentCapital->intellectualTotal;
            } else {
                $totalUSD = $investmentCapitalHistory->ApproveInvestAmountUSD - $investmentCapital->investAmountUSD;
                $totalMMK = $investmentCapitalHistory->ApproveInvestAmountMMK - $investmentCapital->investAmountMMK;
                $total = $investmentCapitalHistory->TotalApproveAmount - $investmentCapital->TotalApproveAmount;
                $cashUSD = $investmentCapitalHistory->cashUSD - $investmentCapital->cashUSD;
                $cashMMK = $investmentCapitalHistory->cashMMK - $investmentCapital->cashMMK;
                $machineMMK = $investmentCapitalHistory->machineMMK - $investmentCapital->machineMMK;
                $machineUSD = $investmentCapitalHistory->machineUSD - $investmentCapital->machineUSD;
                $rawMMK = $investmentCapitalHistory->rawMMK - $investmentCapital->rawMMK;
                $rawUSD = $investmentCapitalHistory->rawUSD - $investmentCapital->rawUSD;
                $constructionMMK = $investmentCapitalHistory->constructionMMK - $investmentCapital->constructionMMK;
                $constructionUSD = $investmentCapitalHistory->constructionUSD - $investmentCapital->constructionUSD;
                $vehicleMMK = $investmentCapitalHistory->vehicleMMK - $investmentCapital->vehicleMMK;
                $vehicleUSD = $investmentCapitalHistory->vehicleUSD - $investmentCapital->vehicleUSD;
                $buildingMMK = $investmentCapitalHistory->buildingMMK - $investmentCapital->buildingMMK;
                $buildingUSD = $investmentCapitalHistory->buildingUSD - $investmentCapital->buildingUSD;
                $furnitureMMK = $investmentCapitalHistory->furnitureMMK - $investmentCapital->furnitureMMK;
                $furnitureUSD = $investmentCapitalHistory->furnitureUSD - $investmentCapital->furnitureUSD;
                $intellectualMMK = $investmentCapitalHistory->intellectualMMK - $investmentCapital->intellectualMMK;
                $intellectualUSD = $investmentCapitalHistory->intellectualUSD - $investmentCapital->intellectualUSD;
                $cashTotal = $investmentCapitalHistory->cashTotal - $investmentCapital->cashTotal;
                $machineTotal = $investmentCapitalHistory->machineTotal - $investmentCapital->machineTotal;
                $constructionTotal = $investmentCapitalHistory->constructionTotal - $investmentCapital->constructionTotal;
                $vehicleTotal = $investmentCapitalHistory->vehicleTotal - $investmentCapital->vehicleTotal;
                $rawTotal = $investmentCapitalHistory->rawTotal - $investmentCapital->rawTotal;
                $buildingTotal = $investmentCapitalHistory->buildingTotal - $investmentCapital->buildingTotal;
                $furnitureTotal = $investmentCapitalHistory->furnitureTotal - $investmentCapital->furnitureTotal;
                $intellectualTotal = $investmentCapitalHistory->intellectualTotal - $investmentCapital->intellectualTotal;
            }

            foreach ($otherCapitalProposal as $otherCapHistory) {
                foreach ($otherCapital as $otherCap) {
                    if ($otherCapHistory->id == $otherCap->other_proposal_capital_id) {
                        $otherCapHistory->update([
                            'otherMMK' => $investmentCapital->amend_type == 'increase' ? $otherCapHistory->otherMMK + $otherCap->otherMMK : $otherCapHistory->otherMMK - $otherCap->otherMMK,
                            'otherUSD' => $investmentCapital->amend_type == 'increase' ? $otherCapHistory->otherUSD + $otherCap->otherUSD : $otherCapHistory->otherUSD - $otherCap->otherUSD,
                            'otherTotal' => $investmentCapital->amend_type == 'increase' ? $otherCapHistory->otherTotal + $otherCap->otherTotal : $otherCapHistory->otherTotal - $otherCap->otherTotal,
                        ]);
                    }
                }
            }

            foreach ($otherCapital as $otherCap) {
                if ($otherCap->description) {
                    OtherProposalCapital::create([
                        'description' => $otherCap->description,
                        'otherMMK' => $otherCap->otherMMK,
                        'otherUSD' => $otherCap->otherUSD,
                        'otherTotal' => $otherCap->otherTotal,
                        'profile_id' => $profile->id,
                    ]);
                }
            }

            ProposalCapital::where('profile_id', $profile->id)->update([
                'ApproveInvestAmountUSD' => $totalUSD,
                'ApproveInvestAmountMMK' => $totalMMK,
                'TotalApproveAmount' => $total,
                'cashMMK' => $cashMMK,
                'cashUSD' => $cashUSD,
                'machineMMK' => $machineMMK,
                'machineUSD' => $machineUSD,
                'rawMMK' => $rawMMK,
                'rawUSD' => $rawUSD,
                'constructionMMK' => $constructionMMK,
                'constructionUSD' => $constructionUSD,
                'vehicleMMK' => $vehicleMMK,
                'vehicleUSD' => $vehicleUSD,
                'buildingMMK' => $buildingMMK,
                'buildingUSD' => $buildingUSD,
                'furnitureMMK' => $furnitureMMK,
                'furnitureUSD' => $furnitureUSD,
                'intellectualUSD' => $intellectualUSD,
                'intellectualMMK' => $intellectualMMK,
                'cashTotal' => $cashTotal,
                'machineTotal' => $machineTotal,
                'constructionTotal' => $constructionTotal,
                'vehicleTotal' => $vehicleTotal,
                'rawTotal' => $rawTotal,
                'buildingTotal' => $buildingTotal,
                'furnitureTotal' => $furnitureTotal,
                'intellectualTotal' => $intellectualTotal,
            ]);

            InvestmentCapitalChange::where('applicationHead_id', $application_head->id)
                ->update([
                    'permit_label' => $request->capitalAmendLabel,
                ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        } elseif ($application_head->applicationType_id == 36) {
            ConstructionPeriodRenew::where('applicationHead_id', $application_head->id)
                ->update([
                    'construction_date_from' => $request->constructDateFrom,
                    'construction_date_to' => $request->constructDateTo,
                    'ConstructionYear' => $request->constructYear,
                    'ConstructionMonth' => $request->constructMonth,
                    'ConstructionDay' => $request->constructDay,
                ]);
            $constructionPeriod = ConstructionPeriodRenew::where('applicationHead_id', $application_head->id)->first();
            ConstructionPeriodInformation::where('profile_id', $application_head->profile_id)
                ->where('ApplyTimes', 0)
                ->update([
                    'construction_date_from' => $constructionPeriod->construction_date_from,
                    'construction_date_to' => $constructionPeriod->construction_date_to,
                    'ConstructionYear' => $constructionPeriod->ConstructionYear,
                    'ConstructionMonth' => $constructionPeriod->ConstructionMonth,
                    'ConstructionDay' => $constructionPeriod->ConstructionDay,
                ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        }
        // increase investment period
        elseif ($application_head->applicationType_id == 29) {
            $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $id)->first();

            ProposalInvPeriod::create([
                'user_id' => $application_head->user_id,
                'profile_id' => $application_head->profile_id,
                'InvestmentStartDate' => $amend->InvestmentStartDate,
                'InvestmentEndDate' => $amend->InvestmentEndDate,
                'InvYear' => $amend->InvYear,
                'InvMonth' => $amend->InvMonth,
                'InvDay' => $amend->InvDay,
            ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        }
        // change type of business
        elseif ($application_head->applicationType_id == 30) {
            // update proposal business type
            $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $id)->first();
            // also change isic code
            if ($amend->ChangeType == 0) {
                Profile::where('id', $application_head->profile_id)
                    ->update([
                        'businessActivity_id' => $amend->businessActivity_id,
                        'BusinessTypeDes' => $amend->BusinessTypeDes,
                    ]);
            } else { // only change business description
                Profile::where('id', $application_head->profile_id)
                    ->update(['BusinessTypeDes' => $amend->BusinessTypeDes]);
            }

            // update or delete product
            $amendProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 1)
                ->get();
            foreach ($amendProducts as $val) {
                SpecificProduct::where('id', $val->proposal_id)->update([
                    'IsActive' => $val->IsActive,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'Brand' => $val->Brand,
                    'country_id' => $val->country_id,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'ExportType' => $val->ExportType,
                ]);
            }
            // added product
            $addProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 2) // added products
                ->where('IsActive', '!=', 0)
                ->get();
            foreach ($addProducts as $val) {
                SpecificProduct::create([
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'IsActive' => $val->IsActive, // status for adding
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'Brand' => $val->Brand,
                    'country_id' => $val->country_id,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'ExportType' => $val->ExportType,
                ]);
            }
            $increaseRaws = AppDetailProductAmendIncreaseRaw::where('applicationHead_id', $id)->get();

            // if($app_head->IsIncreaseInv == 1){ // add balance to updated
            //     $app = ApplicationDetailAnnualRawForm6::where('user_id', $user_id)
            //             ->latest()->first();

            //     foreach ($increaseRaws as $val) {
            //         ApplicationDetailAnnualRawForm6::create([
            //             'applicationHead_id' => $app->applicationHead_id,
            //             'user_id' => $user_id,
            //             'profile_id' => $profile_id,
            //             'Description' => $val->Description,
            //             'proposalHsCode_id' => $val->proposalHsCode_id,
            //             'firstHsCode_id' => $val->firstHsCode_id,
            //             'hsCode_id' => $val->hsCode_id,
            //             'Unit' => $val->Unit,
            //             'UnitPrice' => $val->UnitPrice,
            //             'Qty' => $val->Qty,
            //             'TotalPrice' => $val->TotalPrice,
            //             'country_id' => $val->country_id,
            //             'itemType_id' => $val->itemType_id,
            //             'IsTaxExempted' => $val->IsTaxExempted,
            //             'IsTaxExemptedCO' => $val->IsTaxExempted,
            //             'IsActive' => 1,
            //             'Action' => 2, // increase raw
            //         ]);
            //     }
            // }
            foreach ($increaseRaws as $val) {
                ApprovedProposalRaw::create([
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'itemType_id' => $val->itemType_id,
                    // 'IsTaxExempted' => $val->IsTaxExempted,
                    // 'IsTaxExemptedCO' => $val->IsTaxExempted,
                    'IsActive' => 1,
                    'Action' => 2, // တိုးမြှင့်ကုန်ကြမ်း
                ]);
            }

            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        }
        // change loc of inv and increase loc of inv
        elseif ($application_head->applicationType_id == 31) {
            $user_id = $application_head->user_id;
            $profile_id = $application_head->profile_id;

            // remove deleted old lands in proposal land and builing info corresponding with deleted old lands
            $oldLands = ChangeLocationofInvAmendHistory::where('applicationHead_id', $id)->where('status_id', 0)->get();
            foreach ($oldLands as $val) {
                BuildingInformation::where('land_id', $val->land_id)
                    ->where('user_id', $user_id)->delete();
                ProposalLand::where('id', $val->land_id)->delete();
            }

            // add amended lands in propsal lands
            $newLands = AppDetailChangeLocationofInv::where('applicationHead_id', $id)->get();
            foreach ($newLands as $val) {
                $land = ProposalLand::create([
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'leaseStartDate' => $val->leaseStartDate,
                    'leaseEndDate' => $val->leaseEndDate,
                    'leasePeriod' => $val->leasePeriod,
                    'OwnerType' => $val->OwnerType,
                    'Name' => $val->Name,
                    'CompanyName' => $val->CompanyName,
                    'CompanyRegistrationNo' => $val->CompanyRegistrationNo,
                    'GovernmentName' => $val->GovernmentName,
                    'ContactName' => $val->ContactName,
                    'ContactPosition' => $val->ContactPosition,
                    'ContactPhone' => $val->ContactPhone,
                    'ContactEmail' => $val->ContactEmail,
                    'region_id' => $val->region_id,
                    'district_id' => $val->district_id,
                    'township_id' => $val->township_id,
                    'ward' => $val->ward,
                    'DetailAddress' => $val->DetailAddress,
                    'businessZone_id' => $val->businessZone_id,
                    'landAreaAcres' => $val->landAreaAcres,
                    'landType' => $val->landType,
                    'leasePriceOneYear' => $val->leasePriceOneYear,
                    'leasePriceOneMonth' => $val->leasePriceOneMonth,
                    'currency_id' => $val->currency_id,
                    'rentTypes' => $val->rentTypes,
                    'otherRental' => $val->otherRental,
                ]);

                // create proposal building informations deals with amended proposal land id
                $buildings = ChangeBuildingofLocation::where('land_id', $val->id)->get();

                foreach ($buildings as $val) {
                    BuildingInformation::create([
                        'user_id' => $user_id,
                        'profile_id' => $profile_id,
                        'land_id' => $land->id,
                        'qty' => $val->qty,
                        'unit' => $val->unit,
                        'width' => $val->width,
                        'height' => $val->height,
                        'floor' => $val->floor,
                    ]);
                }
            }
            // update proposal permit land
            $newPermitLand = PermitLandNew::where('applicationHead_id', $id)
                ->update([
                    'LandName' => $request->permitLand,
                ]);
            PermitLand::where('user_id', $user_id)->update([
                'LandName' => $request->permitLand,
            ]);
            $application_head->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        }
        //approval for loan
        elseif ($application_head->applicationType_id == 38) {
            $loanApproval = LoanApproval::where('applicationHead_id', $id)->first();
            if ($loanApproval->loanAmendType == 1) {
                LoanInformation::create([
                    'user_id' => $application_head->user_id,
                    'profile_id' => $application_head->profile_id,
                    'LoanInfo' => 'Foreign',
                    'LoanType' => $loanApproval->loanType_id,
                    'LoanOrganization' => $loanApproval->LoanOrganization,
                    'interest' => $loanApproval->interest,
                    'LoanAmount' => $loanApproval->LoanAmount,
                ]);
            } else {
                if ($loanApproval->check_loan_remove == 1) {
                    $loanInfo = LoanInformation::find($loanApproval->loan_info_id);
                    $loanInfo->delete();
                } else {
                    $loanInfo = LoanInformation::find($loanApproval->loan_info_id);
                    $loanInfo->update([
                        'LoanType' => 'Foreign',
                        'LoanOrganization' => $loanApproval->LoanOrganization,
                        'interest' => $loanApproval->interest,
                        'LoanAmount' => $loanApproval->LoanAmount,
                    ]);
                }
            }
        }
        // reinvest profit within one year
        elseif ($application_head->applicationType_id == 39) {
            AppDetailReinvestmentAmount::where('applicationHead_id', $id)
                ->update([
                    'BudgetYear' => $request->budgetYear,
                    'ReinvestBudgetYear' => $request->reinvestYear,
                    'FromDate' => $request->fromDate,
                    'ToDate' => $request->toDate,
                    'Profit' => $request->profit,
                    'ApprovedYear' => $request->approvedYear,
                    'ApprovedYearFrom' => $request->approvedYearFrom,
                    'ApprovedYearTo' => $request->approvedYearTo,
                    'TaxIncentiveYear' => $request->taxIncentiveYear,
                    'TaxYearFrom' => $request->taxYearFrom,
                    'TaxYearTo' => $request->taxYearTo,
                    'TaxIncentiveProfit' => $request->taxIncentiveProfit,
                ]);
        }
        //investment plan change
        elseif ($application_head->applicationType_id == 46) {
            $profile = Profile::where('id', $application_head->profile_id)->first();
            $capital = InvestmentPlanChange::where('applicationHead_id', $id)->first();
            $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $id)->get();

            ProposalCapital::where('profile_id', $application_head->profile->id)
                ->update([
                    'cashMMK' => $capital->cashMMK,
                    'cashUSD' => $capital->cashUSD,
                    'machineMMK' => $capital->machineMMK,
                    'machineUSD' => $capital->machineUSD,
                    'rawMMK' => $capital->rawMMK,
                    'rawUSD' => $capital->rawUSD,
                    'constructionMMK' => $capital->constructionMMK,
                    'constructionUSD' => $capital->constructionUSD,
                    'vehicleMMK' => $capital->vehicleMMK,
                    'vehicleUSD' => $capital->vehicleUSD,
                    'buildingMMK' => $capital->buildingMMK,
                    'buildingUSD' => $capital->buildingUSD,
                    'furnitureMMK' => $capital->furnitureMMK,
                    'furnitureUSD' => $capital->furnitureUSD,
                    'intellectualUSD' => $capital->intellectualUSD,
                    'intellectualMMK' => $capital->intellectualMMK,
                    'cashTotal' => $capital->cashTotal,
                    'machineTotal' => $capital->machineTotal,
                    'constructionTotal' => $capital->constructionTotal,
                    'vehicleTotal' => $capital->vehicleTotal,
                    'rawTotal' => $capital->rawTotal,
                    'buildingTotal' => $capital->buildingTotal,
                    'furnitureTotal' => $capital->furnitureTotal,
                    'intellectualTotal' => $capital->intellectualTotal,
                ]);
            $otherProposalCapital = OtherProposalCapital::where('profile_id', $application_head->profile_id)->get();
            foreach ($otherProposalCapital as $otherProposalCap) {
                foreach ($otherCapital as $otherCap) {
                    if ($otherProposalCap->id == $otherCap->other_proposal_capital_id) {
                        $otherProposalCap->update([
                            'otherMMK' => $otherCap->otherMMK,
                            'otherUSD' => $otherCap->otherUSD,
                            'otherTotal' => $otherCap->otherTotal,
                        ]);
                    }
                }
            }
            foreach ($otherCapital as $otherCap) {
                if ($otherCap->description) {
                    OtherProposalCapital::create([
                        'description' => $otherCap->description,
                        'otherMMK' => $otherCap->otherMMK,
                        'otherUSD' => $otherCap->otherUSD,
                        'otherTotal' => $otherCap->otherTotal,
                        'profile_id' => $profile->id,
                    ]);
                }
            }
        }
        // land lease contract approve
        elseif ($application_head->applicationType_id == 40) {
            ProposalLand::find($request->land_id)->update([
                'leaseStartDate' => $request->landRentFrom,
                'leaseEndDate' => $request->landRentTo,
                'leasePeriod' => $request->leasePeriod,
            ]);
        }

        $approve = true;
        if ($application_head->applicationType_id != 32) {
            // call helper function ApproveCase (app/Helper.php)
            $approve = $this->ApproveCase($application_head, $id);
            // dd("hello", $application_head, $id);
        }
        if ($approve) {
            Alert::success('Congrats', 'You\'ve Successfully Approved.');

            return redirect()->route('dashboard');
        } else {
            return redirect()->back()->with('message', 'Unfortunately duplicate Approve LetterNo. Try again!');
            // message return to appDetailLabour.blade
        }
    }

    // machine,raw (form6) /annual raw tax/ machine,raw taxexempted (invoice)  /foreign currency transfer approve/ machine,raw (amend)
    public function itemApprove($id)
    {
        $app_head = ApplicationHead::find($id);
        $user_id = $app_head->user_id;
        $profile_id = $app_head->profile_id;

        // machine form 6 approve
        if ($app_head->applicationType_id == 3) {
            // copy IsTaxExemptedCO to IsTaxExempted column
            DB::statement("UPDATE `approved_proposal_machines` SET IsTaxExempted = IsTaxExemptedCO WHERE applicationHead_id = $id");

            $taxexempted = DB::table('approved_proposal_machines as am')
                ->select(DB::raw('COUNT(*) as count, SUM(am.TotalPrice) as amount'))
                ->where('am.IsTaxExemptedCO', '=', 1)
                ->where('am.applicationHead_id', '=', $id)
                ->get();
            $taxexemptedAmt = $taxexempted[0]->amount;

            ProposalAmount::where('user_id', $user_id)
                ->where('Year', 0)
                ->update(['TaxExemptedMachine' => $taxexemptedAmt]);
        }
        // machine amend (proposal amend, approved balance amend)
        elseif ($app_head->applicationType_id == 20 || $app_head->applicationType_id == 52) {
            // edit and delete machine
            $amendMachines = ApplicationDetailMachineAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 1)->get();
            foreach ($amendMachines as $val) {
                ApprovedProposalMachine::where('id', $val->proposal_id)
                    ->update([
                        'Description' => $val->Description,
                        'proposalHsCode_id' => $val->proposalHsCode_id,
                        'firstHsCode_id' => $val->firstHsCode_id,
                        'hsCode_id' => $val->hsCode_id,
                        'Unit' => $val->Unit,
                        'UnitPrice' => $val->UnitPrice,
                        'Qty' => $val->Qty,
                        'TotalPrice' => $val->TotalPrice,
                        'country_id' => $val->country_id,
                        'itemType_id' => $val->itemType_id,
                        'machineType_id' => $val->machineType_id,
                        'IsTaxExempted' => $val->IsTaxExempted,
                        'IsTaxExemptedCO' => $val->IsTaxExempted,
                        'IsActive' => $val->IsActive,
                    ]);
            }
            // added new machine
            $addMachines = ApplicationDetailMachineAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 2) // added machine
                ->get();
            foreach ($addMachines as $val) {
                ApprovedProposalMachine::create([
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'itemType_id' => $val->itemType_id,
                    'machineType_id' => $val->machineType_id,
                    'IsTaxExempted' => $val->IsTaxExempted,
                    'IsTaxExemptedCO' => $val->IsTaxExempted,
                    'IsActive' => $val->IsActive,
                    'Action' => 1, // amend machine
                ]);
            }
        }
        // raw amend(tax exempt, tax)
        elseif ($app_head->applicationType_id == 21 || $app_head->applicationType_id == 51) {
            // edit and delete raw
            $amendRaws = AppDetailRawAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 1)
                ->get();
            foreach ($amendRaws as $val) {
                ApplicationDetailAnnualRawForm6::where('id', $val->proposal_id)
                    ->update([
                        'Description' => $val->Description,
                        'proposalHsCode_id' => $val->proposalHsCode_id,
                        'firstHsCode_id' => $val->firstHsCode_id,
                        'hsCode_id' => $val->hsCode_id,
                        'Unit' => $val->Unit,
                        'UnitPrice' => $val->UnitPrice,
                        'Qty' => $val->Qty,
                        'TotalPrice' => $val->TotalPrice,
                        'country_id' => $val->country_id,
                        'itemType_id' => $val->itemType_id,
                        'IsTaxExempted' => $val->IsTaxExempted,
                        'IsTaxExemptedCO' => $val->IsTaxExempted,
                        'IsActive' => $val->IsActive,
                    ]);
                $annualRawHead_id = ApplicationDetailAnnualRawForm6::where('id', $val->proposal_id)->first();
                $annualRawHead_id = $annualRawHead_id->applicationHead_id;
            }
            // added new raw
            $amendRaws = AppDetailRawAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 2) // added raw
                ->get();
            foreach ($amendRaws as $val) {
                // link with previous form6 approve head id
                ApplicationDetailAnnualRawForm6::create([
                    'applicationHead_id' => $annualRawHead_id,
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'itemType_id' => $val->itemType_id,
                    'IsTaxExempted' => $val->IsTaxExempted,
                    'IsTaxExemptedCO' => $val->IsTaxExempted,
                    'IsActive' => $val->IsActive,
                    'Action' => 1, // amend raw
                ]);
            }
        }
        // raw amend(proposal)
        elseif ($app_head->applicationType_id == '') {
            // edit and delete raw
            $amendRaws = AppDetailRawAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 1)
                ->get();
            foreach ($amendRaws as $val) {
                ApprovedProposalRaw::where('id', $val->proposal_id)
                    ->update([
                        'Description' => $val->Description,
                        'proposalHsCode_id' => $val->proposalHsCode_id,
                        'firstHsCode_id' => $val->firstHsCode_id,
                        'hsCode_id' => $val->hsCode_id,
                        'Unit' => $val->Unit,
                        'UnitPrice' => $val->UnitPrice,
                        'Qty' => $val->Qty,
                        'TotalPrice' => $val->TotalPrice,
                        'country_id' => $val->country_id,
                        'itemType_id' => $val->itemType_id,
                        'IsTaxExempted' => $val->IsTaxExempted,
                        'IsTaxExemptedCO' => $val->IsTaxExempted,
                        'IsActive' => $val->IsActive,
                    ]);
            }
            // added new raw
            $amendRaws = AppDetailRawAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 2) // added raw
                ->get();
            foreach ($amendRaws as $val) {
                ApprovedProposalRaw::create([
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'itemType_id' => $val->itemType_id,
                    'IsTaxExempted' => $val->IsTaxExempted,
                    'IsTaxExemptedCO' => $val->IsTaxExempted,
                    'IsActive' => $val->IsActive,
                    'Action' => 1, // amend raw
                ]);
            }
        }
        // amend product
        elseif ($app_head->applicationType_id == 41) {
            // update or delete product
            $amendProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 1)->get();
            foreach ($amendProducts as $val) {
                SpecificProduct::where('id', $val->proposal_id)->update([
                    'Action' => 1, // amend products
                    'IsActive' => 1,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'Brand' => $val->Brand,
                    'country_id' => $val->country_id,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'ExportType' => $val->ExportType,
                ]);
            }
            // added product
            $addProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('IsEdit', 2) // added products
                ->where('IsActive', '!=', 0)
                ->get();
            foreach ($addProducts as $val) {
                SpecificProduct::create([
                    'Action' => 1, // increase products
                    'IsActive' => 1,
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'Brand' => $val->Brand,
                    'country_id' => $val->country_id,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'ExportType' => $val->ExportType,
                ]);
            }
            SpecificProduct::where('IsActive', '!=', 0)->update(['IsActive' => 1]);

            $increaseRaws = AppDetailProductAmendIncreaseRaw::where('applicationHead_id', $id)->get();

            // if($app_head->IsIncreaseInv == 1){ // add balance to updated
            //     $app = ApplicationDetailAnnualRawForm6::where('user_id', $user_id)
            //             ->latest()->first();

            //     foreach ($increaseRaws as $val) {
            //         ApplicationDetailAnnualRawForm6::create([
            //             'applicationHead_id' => $app->applicationHead_id,
            //             'user_id' => $user_id,
            //             'profile_id' => $profile_id,
            //             'Description' => $val->Description,
            //             'proposalHsCode_id' => $val->proposalHsCode_id,
            //             'firstHsCode_id' => $val->firstHsCode_id,
            //             'hsCode_id' => $val->hsCode_id,
            //             'Unit' => $val->Unit,
            //             'UnitPrice' => $val->UnitPrice,
            //             'Qty' => $val->Qty,
            //             'TotalPrice' => $val->TotalPrice,
            //             'country_id' => $val->country_id,
            //             'itemType_id' => $val->itemType_id,
            //             'IsTaxExempted' => $val->IsTaxExempted,
            //             'IsTaxExemptedCO' => $val->IsTaxExempted,
            //             'IsActive' => 1,
            //             'Action' => 2, // increase raw
            //         ]);
            //     }
            // }
            foreach ($increaseRaws as $val) {
                ApprovedProposalRaw::create([
                    'user_id' => $user_id,
                    'profile_id' => $profile_id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'itemType_id' => $val->itemType_id,
                    // 'IsTaxExempted' => $val->IsTaxExempted,
                    // 'IsTaxExemptedCO' => $val->IsTaxExempted,
                    'IsActive' => 1,
                    'Action' => 2, // တိုးမြှင့်ကုန်ကြမ်း
                ]);
            }
        }
        // call helper function ApproveCase (app/Helper.php)
        $approve = $this->ApproveCase($app_head, $id);

        if ($approve) {
            Alert::success('Congrats', 'You\'ve Successfully Approved.');
            // redirect inbox blade
            $id = 1;

            return redirect()->route('showApplication', ['id' => $id]);
        } else {
            return redirect()->back()->with('message', 'Unfortunately duplicate Approve LetterNo. Try again!');
            // message return to appDetailLabour.blade
        }
    }

    // amend approve
    public function approveAmend($id)
    {
        $application_head = ApplicationHead::find($id);
        $approve = $this->ApproveCase($application_head, $id);
        $profile = Profile::where('id', $application_head->profile_id)->first();
        $user_id = $application_head->user_id;

        // change business system
        if ($application_head->applicationType_id == 42) {
            $amend = AppDetailChangeBusinessSystem::where('applicationHead_id', $id)->first();
            Profile::where('user_id', $user_id)->update([
                'business_system_id' => $amend->BusinessSystem,
            ]);
        }

        // call helper function ApproveCase (app/Helper.php)
        $approve = $this->ApproveCase($application_head, $id);

        if ($approve) {
            Alert::success('Congrats', 'You\'ve Successfully Approved.');

            return redirect()->route('dashboard');
        } else {
            return redirect()->back()->with('message', 'Unfortunately duplicate Approve LetterNo. Try again!');
            // message return to appDetailLabour.blade
        }
    }

    public function reject(Request $request, $id)
    {
        $app_head = ApplicationHead::find($id);
        $user_id = $app_head->user_id;

        // machine form 6
        if ($app_head->applicationType_id == 3) {
            if ($request->IsRejectSave == 'SaveYes') {
                $proposalMachines = ApprovedProposalMachine::where('applicationHead_id', $id)->get();
                foreach ($proposalMachines as $machine) {
                    ApprovedProposalItemHistory::create([
                        'applicationHead_id' => $machine->applicationHead_id,
                        'user_id' => $machine->user_id,
                        'profile_id' => $machine->profile_id,
                        'status_id' => $machine->status_id,
                        'Description' => $machine->Description,
                        'proposalHsCode_id' => $machine->proposalHsCode_id,
                        'firstHsCode_id' => $machine->firstHsCode_id,
                        'hsCode_id' => $machine->hsCode_id,
                        'Unit' => $machine->Unit,
                        'UnitPrice' => $machine->UnitPrice,
                        'currency_id' => $machine->currency_id,
                        'ExchangeRate' => $machine->ExchangeRate,
                        'Qty' => $machine->Qty,
                        'TotalPrice' => $machine->TotalPrice,
                        'country_id' => $machine->country_id,
                        'itemType_id' => $machine->itemType_id,
                        'IsTaxExempted' => $machine->IsTaxExempted,
                        'IsTaxExemptedCO' => $machine->IsTaxExemptedCO,
                        'machineType_id' => $machine->machineType_id,
                    ]);
                }
                DB::table('approved_proposal_machines')
                    ->where('applicationHead_id', $id)
                    ->update([
                        'applicationHead_id' => null,
                    ]);
            }
        }

        // annual raw from 6 / tax
        // else if($app_head->applicationType_id == 5 || $app_head->applicationType_id == 9){
        //     if($request->IsRejectSave == 'SaveYes'){
        //         $proposalRaws = ApprovedProposalRaw::where('applicationHead_id', $id)->get();
        //         foreach ($proposalRaws as $raw) {
        //             ApprovedProposalItemHistory::create([
        //                 'applicationHead_id' => $raw->applicationHead_id,
        //                 'user_id' => $raw->user_id,
        //                 'profile_id' => $raw->profile_id,
        //                 'status_id' => $raw->status_id,
        //                 'Description' => $raw->Description,
        //                 'proposalHsCode_id' => $raw->proposalHsCode_id,
        //                 'firstHsCode_id' => $raw->firstHsCode_id,
        //                 'hsCode_id' => $raw->hsCode_id,
        //                 'Unit' => $raw->Unit,
        //                 'UnitPrice' => $raw->UnitPrice,
        //                 'currency_id' => $raw->currency_id,
        //                 'ExchangeRate' => $raw->ExchangeRate,
        //                 'Qty' => $raw->Qty,
        //                 'TotalPrice' => $raw->TotalPrice,
        //                 'country_id' => $raw->country_id,
        //                 'itemType_id' => $raw->itemType_id,
        //                 'IsTaxExempted' => $raw->IsTaxExempted,
        //                 'IsTaxExemptedCO' => $raw->IsTaxExemptedCO,
        //                 'rawType_id' => $raw->rawType_id,
        //             ]);
        //         }
        //         DB::table('approved_proposal_raws')
        //             ->where('applicationHead_id', $id)
        //             ->update([
        //                 'applicationHead_id' => NULL,
        //             ]);
        //     }
        // }

        // machine invoice (tax exemped)
        // if($app_head->applicationType_id == 4){
        //     if($request->IsRejectSave == 'SaveYes'){
        //         // insert into history table
        //         $appDetailMachines = ApplicationDetailMachine::where('applicationHead_id', $id)->get();
        //         foreach ($appDetailMachines as $machine) {
        //             AppDetailItemInvoiceHistory::create([
        //                 'applicationHead_id' => $id,
        //                 'user_id' => $user_id,
        //                 'proposal_machine_id' => $machine->proposal_machine_id,
        //                 'ApplyTimes' => $machine->ApplyTimes,
        //                 'status_id' => $machine->status_id,
        //                 'ImportQty' => $machine->ImportQty,
        //                 'ImportPrice' => $machine->ImportPrice,
        //                 'ImportAmount' => $machine->ImportAmount,
        //             ]);
        //         }
        //         // delete from apply table (applicatondetailmachines)
        //         ApplicationDetailMachine::where('applicationHead_id', $id)->delete();
        //     }
        // }
        // // raw invoice (tax exempted)/ tax
        // else if($app_head->applicationType_id == 6 || $app_head->applicationType_id == 10){
        //     if($request->IsRejectSave == 'SaveYes'){
        //         $appDetailRaws = ApplicationDetailRaw::where('applicationHead_id', $id)->get();
        //         foreach ($appDetailRaws as $raw) {
        //             AppDetailItemInvoiceHistory::create([
        //                 'applicationHead_id' => $id,
        //                 'user_id' => $user_id,
        //                 'proposal_raw_id' => $raw->proposal_raw_id,
        //                 'ApplyTimes' => $raw->ApplyTimes,
        //                 'status_id' => $raw->status_id,
        //                 'ImportQty' => $raw->ImportQty,
        //                 'ImportPrice' => $raw->ImportPrice,
        //                 'ImportAmount' => $raw->ImportAmount,
        //             ]);
        //         }
        //         ApplicationDetailRaw::where('applicationHead_id', $id)->delete();
        //     }
        // }

        // initial raw from 6
        elseif ($app_head->applicationType_id == 11) {
            if ($request->IsRejectSave == 'SaveYes') {
                $proposalRaws = ApprovedProposalRaw::where('applicationHead_id', $id)->get();
                foreach ($proposalRaws as $raw) {
                    ApprovedProposalItemHistory::create([
                        'applicationHead_id' => $raw->applicationHead_id,
                        'user_id' => $raw->user_id,
                        'profile_id' => $raw->profile_id,
                        'status_id' => $raw->status_id,
                        'Description' => $raw->Description,
                        'proposalHsCode_id' => $raw->proposalHsCode_id,
                        'firstHsCode_id' => $raw->firstHsCode_id,
                        'hsCode_id' => $raw->hsCode_id,
                        'Unit' => $raw->Unit,
                        'UnitPrice' => $raw->UnitPrice,
                        'currency_id' => $raw->currency_id,
                        'ExchangeRate' => $raw->ExchangeRate,
                        'Qty' => $raw->Qty,
                        'TotalPrice' => $raw->TotalPrice,
                        'country_id' => $raw->country_id,
                        'itemType_id' => $raw->itemType_id,
                        'IsTaxExempted' => $raw->IsTaxExempted,
                        'IsTaxExemptedCO' => $raw->IsTaxExemptedCO,
                        'rawType_id' => $raw->rawType_id,
                        'ImportQty' => $raw->ImportQty,
                        'ImportQtyPercent' => $raw->ImportQtyPercent,
                    ]);
                }
                DB::table('approved_proposal_raws')
                    ->where('applicationHead_id', $id)
                    ->update([
                        'applicationHead_id' => null,
                    ]);
            }
        }

        // raw amend reject
        elseif ($app_head->applicationType_id == 21) {
            // firstly, update 0 to IsActive all amend items
            DB::statement("UPDATE `approved_proposal_raws` SET IsActive=0 WHERE id In (SELECT proposal_id FROM application_detail_raw_amends WHERE applicationHead_id = $id)");

            // replace orginal proposal item from amend history to approved proposal item
            $amend_histories = AppDetailRawAmendHistory::where('applicationHead_id', $id)
                ->get();

            foreach ($amend_histories as $val) {
                DB::table('approved_proposal_raws')
                    ->where('id', $val->proposal_id)
                    ->update([
                        'Description' => $val->Description,
                        'proposalHsCode_id' => $val->proposalHsCode_id,
                        'firstHsCode_id' => $val->firstHsCode_id,
                        'hsCode_id' => $val->hsCode_id,
                        'Unit' => $val->Unit,
                        'UnitPrice' => $val->UnitPrice,
                        'currency_id' => $val->currency_id,
                        'Qty' => $val->Qty,
                        'TotalPrice' => $val->TotalPrice,
                        'country_id' => $val->country_id,
                        'itemType_id' => $val->itemType_id,
                        'IsTaxExempted' => $val->IsTaxExempted,
                        'IsProposal' => $val->IsProposal,
                        'IsAmendProposal' => $val->IsAmendProposal,
                        'IsActive' => 1,
                    ]);
            }
        }

        // machine amend reject
        elseif ($app_head->applicationType_id == 20) {
            // firstly, update 0 to IsActive all amend items
            DB::statement("UPDATE `approved_proposal_machines` SET IsActive=0 WHERE id In (SELECT proposal_id FROM application_detail_machine_amends WHERE applicationHead_id = $id)");

            // replace orginal proposal item from amend history to approved proposal item
            $amend_histories = MachineAmendHistory::where('applicationHead_id', $id)
                ->get();

            foreach ($amend_histories as $val) {
                DB::table('approved_proposal_machines')
                    ->where('id', $val->proposal_id)
                    ->update([
                        'Description' => $val->Description,
                        'proposalHsCode_id' => $val->proposalHsCode_id,
                        'firstHsCode_id' => $val->firstHsCode_id,
                        'hsCode_id' => $val->hsCode_id,
                        'Unit' => $val->Unit,
                        'UnitPrice' => $val->UnitPrice,
                        'currency_id' => $val->currency_id,
                        'Qty' => $val->Qty,
                        'TotalPrice' => $val->TotalPrice,
                        'country_id' => $val->country_id,
                        'itemType_id' => $val->itemType_id,
                        'IsTaxExempted' => $val->IsTaxExempted,
                        'machineType_id' => $val->machineType_id,
                        'IsProposal' => $val->IsProposal,
                        'IsAmendProposal' => $val->IsAmendProposal,
                        'IsActive' => 1,
                    ]);
            }
        } elseif ($app_head->applicationType_id == 42) {
            $histories = ProductSaleRatioHistory::where('applicationHead_id', $id)->get();
            foreach ($histories as $val) {
                SpecificProduct::where('id', $val->proposal_id)->update([
                    'country_id' => $val->country_id,
                    'ExportType' => $val->ExportType,
                ]);
            }
        }

        $app_head->update([
            'status_id' => 8,
            'RejectDate' => now(),
            'RejectComment' => $request->Comment,
            'rejectAdmin_id' => Auth::user()->id,
            'rejectRank_id' => Auth::user()->rank_id,
        ]);

        // $data = array(
        //             'username' => $app_head->user->name,
        //             // 'cmt' => $request->cmt,
        //             'email' => $app_head->user->email,
        //             'CompanyName' => $app_head->CompanyName,
        //             'ReferenceID' => $app_head->ReferenceID,
        //             'subject' => $app_head->subject,
        //             'comment' => $app_head->RejectComment,
        //         );

        // \Mail::send(
        //     'admin.labourDetail.rejectLabourMail',
        //     ['data' => $data],
        //     function ($message) use ($data) {
        //         $message
        //             ->from('htetyadana123@gmail.com', 'DICA')
        //             ->to($data['email'])->subject('Your Application had been rejected.');
        //     }
        // );

        Alert::success('Congrats', 'You\'ve Successfully rejected.');

        return redirect()->route('dashboard');
    }

    // send back
    public function sendback(Request $request, $id)
    {
        $request->validate([
            'Comment' => 'required',
        ]);
        $app_head = ApplicationHead::find($id);

        $sendback_attachments = [
            $request->last_quarterly,
            $request->extract,
            $request->appointed_labour_local,
            $request->delegate,
        ];

        $sendback_attachments = implode(',', array_filter($sendback_attachments, fn($value) => $value !== null && $value !== ''));
        $app_head->update([
            'sendback_attachments' => $sendback_attachments,
        ]);

        $apply_times = $app_head->InvestorApplyTimes;

        //dd($apply_times);
        // apply labour
        if ($app_head->applicationType_id == 1) {
            foreach ($app_head->application_detail_labours as $key => $ad) {
                if ($request->has('applicant' . $ad->id)) {
                    $ad->update(['status_id' => 0]);
                }
            }
        }
        // machine form 6/tax raw form6/ raw tax/ machine return/ raw return/ initial raw/ import drawback/ repair and return
        elseif ($app_head->applicationType_id == 3 || $app_head->applicationType_id == 50 || $app_head->applicationType_id == 5 || $app_head->applicationType_id == 9 || $app_head->applicationType_id == 4 || $app_head->applicationType_id == 49 || $app_head->applicationType_id == 6 || $app_head->applicationType_id == 10 || $app_head->applicationType_id == 15 || $app_head->applicationType_id == 16 || $app_head->applicationType_id == 12 || $app_head->applicationType_id == 13 || $app_head->applicationType_id == 11 || $app_head->applicationType_id == 23 || $app_head->applicationType_id == 27 || $app_head->applicationType_id == 25) {
            $attaches = ItemAttach::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                if ($request->has('attach' . $attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
            $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
            foreach ($micLetters as $val) {
                if ($request->has('letter' . $val->id)) {
                    $val->update([
                        'status_id' => 0,
                    ]);
                }
            }
            $invoices = Invoice::where('applicationHead_id', $id)->get();
            foreach ($invoices as $val) {
                if ($request->has('invoice' . $val->id)) {
                    $val->update([
                        'status_id' => 0,
                    ]);
                }
            }
        }
        // both attach and mic letters
        // machine amend/ raw amend(tax exempt/tax)/ invoice amend
        elseif ($app_head->applicationType_id == 20 || $app_head->applicationType_id == 21 || $app_head->applicationType_id == 51 || $app_head->applicationType_id == 20 || $app_head->applicationType_id == 52 || $app_head->applicationType_id == 24) {
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();

            foreach ($attaches as $attach) {
                if ($request->has('attach' . $attach->id)) {
                    $attach->update(['status_id' => 0]);
                }
            }
            foreach ($micLetters as $val) {
                if ($request->has('letter' . $val->id)) {
                    $val->update(['status_id' => 0]);
                }
            }
            if ($app_head->applicationType_id == 24) {
                $amends = ApplicationDetailInvoiceAmend::where('applicationHead_id', $id)->get();
                foreach ($amends as $val) {
                    if ($request->has('amend' . $val->id)) {
                        $val->update(['status_id' => 0]);
                    }
                }
            }
        }

        // investor amendment
        elseif ($app_head->applicationType_id == 7) {
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                // update status 0 in item_attaches
                if ($request->has('attach' . $attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
            $investorAmend = InvestorAmendment::where('applicationHead_id', $app_head->id)->first();
            $investorAmend->update([
                'checkInvestorName' => $request->name,
                'checkNationality' => $request->nationality,
                'checkAddress' => $request->address,
            ]);
        }

        //company amendment
        elseif ($app_head->applicationType_id == 8) {
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                if ($request->has('attach' . $attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
            $companyAmend = CompanyAmendment::where('applicationHead_id', $app_head->id)->first();
            $companyAmend->update([
                'checkCompanyName' => $request->companyName,
            ]);
        }
        //parent company amendment
        elseif ($app_head->applicationType_id == 14) {
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
            $parentAmend = ParentCompanyAmendment::where('applicationHead_id', $app_head->id)->first();
            $parentAmend->update([
                'checkParentCompanyName' => $request->parentComName,
                'checkParentCountry' => $request->parentCountry,
                'checkParentAddress' => $request->parentAddress,
                'checkParentCompanyRegNo' => $request->parentRegNo,
            ]);
        } elseif ($app_head->applicationType_id == 22) {
            // dd(count($request->parentAddress));
            $formOfInvestment = InvestmentFormAmendment::where('applicationHead_id', $app_head->id)->first();
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }

            $formOfInvestment->update([
                'checkFormOfInvest' => $request->formOfInvest,
            ]);
        } elseif ($app_head->applicationType_id == 28) {
            $parentAmend = SaleRatioAmendment::where('applicationHead_id', $app_head->id)->first();
            $parentAmend->update([
                'checkCapital' => $request->capitalBrought,
                'checkBOD' => $request->bod,
                'checkCV' => $request->companyLetter,
            ]);
        }

        // increase investment period
        elseif ($app_head->applicationType_id == 29) {
            $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $id)->first();
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

            if ($request->has('increasePeriod')) {
                $amend->update([
                    'status_id' => 0,
                ]);
            }
            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
        }
        // change type of business
        elseif ($app_head->applicationType_id == 30) {
            $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $id)->first();
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

            if ($request->has('businessType')) {
                $amend->update([
                    'status_id' => 0,
                ]);
            }
            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
        }
        // change location and increase loc of inv
        elseif ($app_head->applicationType_id == 31) {
            $lands = AppDetailChangeLocationofInv::where('applicationHead_id', $id)->get();
            // foreach ($lands as $land) {
            //     // update status 0 in item_attaches
            //     if($request->has('land'.$land->id)){
            //         $land->update([
            //             'status_id' => 0,
            //         ]);
            //     }
            // }

            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
        }
        //foreign capital extend
        elseif ($app_head->applicationType_id == 34 || $app_head->applicationType_id == 43 || $app_head->applicationType_id == 38) {
            $addAttaches = Attachment::where('applicationHead_id', $id)->get();
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
            foreach ($addAttaches as $result) {
                if ($request->has('add_attach'.$result->id)) {
                    $result->update([
                        'status_id' => 0,
                    ]);
                }
            }
        }
        // commercial date //construction period//construction period renew  // temporary stop enterprise // land lease contract // amend product
        elseif ($app_head->applicationType_id == 33 || $app_head->applicationType_id == 32 || $app_head->applicationType_id == 35 || $app_head->applicationType_id == 36 || $app_head->applicationType_id == 37 || $app_head->applicationType_id == 39 || $app_head->applicationType_id == 40 || $app_head->applicationType_id == 41 || $app_head->applicationType_id == 42 || $app_head->applicationType_id == 45 || $app_head->applicationType_id == 47) {
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
        }
        //investment plan change
        elseif ($app_head->applicationType_id == 46) {
            $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
            foreach ($attaches as $attach) {
                if ($request->has('attach'.$attach->id)) {
                    $attach->update([
                        'status_id' => 0,
                    ]);
                }
            }
            $capital = InvestmentPlanChange::where('applicationHead_id', $id)->first();
            $capital->update([
                'checkCapital' => $request->checkCapital,
            ]);
        }
        $app_head->update([
            'status_id' => 7,
            'SendBackDate' => now(),
            'SendBackComment' => $request->Comment,
            'sendbackAdmin_id' => Auth::user()->id,
            'sendbackRank_id' => Auth::user()->rank_id,
        ]);

        SendBackHistory::create([
            'applicationHead_id' => $id,
            'ApplyTimes' => $apply_times,
            'SendBackDate' => now(),
            'SendBackComment' => $request->Comment,
            'sendbackAdmin_id' => Auth::user()->id,
            'sendbackRank_id' => Auth::user()->rank_id,
        ]);

        $data = [
            'username' => $app_head->user->name,
            // 'cmt' => $request->cmt,
            'email' => $app_head->user->email,
            'CompanyName' => $app_head->CompanyName,
            'ReferenceID' => $app_head->ReferenceID,
            'subject' => $app_head->subject,
            'comment' => $app_head->SendBackComment,
        ];

        // \Mail::send(
        //     'admin.labourDetail.sendBackLabourMail',
        //     ['data' => $data],
        //     function ($message) use ($data) {
        //         $message
        //             ->from('htetyadana123@gmail.com', 'DICA')
        //             ->to($data['email'])->subject('Your Application had been rejected.');
        //     }
        // );

        Alert::success('Congrats', 'You\'ve Successfully Send back.');

        // redirect inbox blade
        $id = 1;

        return redirect()->route('showApplication', ['id' => $id]);
    }

    public function instructionRequest(Request $request, $id)
    {
        // send to DG
        $admin = Admin::where('rank_id', '=', 8)->get();
        //dd($admin[0]["id"]);

        $application_head = ApplicationHead::find($id);

        $apply_times = $application_head->InvestorApplyTimes;

        // update status instruction request
        $application_head->update([
            'status_id' => 4,
            'requestAdmin_id' => Auth::user()->id,
            'requestAdminRank_id' => Auth::user()->rank->id,
        ]);

        // start to add new record to remarks with submitted status 0
        $remark = Remark::create([
            'applicationHead_id' => $id,
            'ApplyTimes' => $apply_times,
            'comment' => $request->Comment,
            'CommentDate' => now(),
            'fromAdmin_id' => Auth::user()->id,
            'fromRank_id' => Auth::user()->rank->id,
            'toAdmin_id' => $admin[0]['id'],
            'toRank_id' => 8,
            'SubmittedStatus' => 0,
        ]);
        // redirect inbox blade
        $id = 1;

        return redirect()->route('showApplication', ['id' => $id]);
    }

    // instruction return
    public function instructionReturn(Request $request, $id)
    {
        $application_head = ApplicationHead::find($id);

        $apply_times = $application_head->InvestorApplyTimes;

        // send to request admin_id
        $toAdminID = $application_head->requestAdmin_id;
        $toRankID = $application_head->requestAdminRank_id;

        // update status instruction received
        $application_head->update(['status_id' => 5]);

        // update remark
        $remark = Remark::where('applicationHead_id', $id);

        $remark->update(['SubmittedStatus' => 1]);

        // add new record to remarks with submitted status 0
        $remark = Remark::create([
            'applicationHead_id' => $id,
            'ApplyTimes' => $apply_times,
            'comment' => $request->Comment,
            'CommentDate' => now(),
            'fromAdmin_id' => Auth::user()->id,
            'fromRank_id' => Auth::user()->rank->id,
            'toAdmin_id' => $toAdminID,
            'toRank_id' => $toRankID,
            'SubmittedStatus' => 0,
        ]);

        // redirect inbox blade
        $id = 1;

        return redirect()->route('showApplication', ['id' => $id]);
    }

    // applicant details
    public function applicantDetail($id)
    {
        $applicant = ApplicationDetailLabour::find($id);

        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();

        return view('admin.labourDetail.applicantDetail', compact('applicant', 'nationalities', 'positions', 'countries'));
    }

    // View Proposal history data in item (form 6)
    // public function viewProposalItem($id, $itemType)
    // {
    //     // machine proposal data
    //     if($itemType == 1){
    //         $item = ProposalMachineEditHistory::find($id);

    //     }else{ // raw proposal data
    //         $item = ProposalRawEditHistory::find($id);
    //         dd($item);
    //     }
    // }

    // reply letter send to
    public function replyLetterSendTo(Request $request, $id)
    {
        $formId = $request->formId;
        $btnSubmit = $request->btnSubmit;

        if ($btnSubmit == null) {
            ReplyLetterReceiver::create([
                'applicationHead_id' => $id,
                'SendTo' => $request->sendTo,
                'CopyTo' => $request->copyTo,
                'Description' => $request->description,
                'ApproveLetter' => $request->letter,
            ]);
        } else {
            $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

            $receiver->update([
                'SendTo' => $request->sendTo,
                'CopyTo' => $request->copyTo,
                'Description' => $request->description,
                'ApproveLetter' => $request->letter,
            ]);
        }

        return redirect()->back();
    }

     //amendment
    //investor amend
    public function investorAmend($id, $formId)
    {
        // dd($id);
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        $investorAmend = InvestorAmendment::where('applicationHead_id', $application_head->id)->first();
        $investorAmendHistory = InvestorAmendmentHistory::where('applicationHead_id', $application_head->id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();
        $micInfo = MICInformation::first();
        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        // dd($investorAmend);

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        $country = Country::all();
        $nationality = Nationality::orderBy('NationalityName', 'asc')->get();

        return view('admin.amendment.permitAmendment', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'investorAmend', 'profile', 'investorAmendHistory', 'attaches', 'notesheet', 'adminPerson', 'micInfo', 'country', 'nationality'));
    }

    //amendment investor
    public function printReplyLetterInvestorAmend($id, $appTypeId)
    {
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        if ($appTypeId == 7) {
            $investorAmend = InvestorAmendment::where('applicationHead_id', $application_head->id)->first();

            return view('admin.amendment.printReplyInvestorAmendment', compact('application_head', 'approveLetter', 'investorAmend', 'letter_head'));
        }
    }

    public function printReplyLetterCompanyAmend($id, $appTypeId)
    {
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        if ($appTypeId == 8) {
            $companyAmend = CompanyAmendment::where('applicationHead_id', $application_head->id)->first();

            return view('admin.amendment.printReplyInvestorAmendment', compact('application_head', 'approveLetter', 'companyAmend', 'letter_head'));
        }
    }

    public function companyAmend($id, $formId)
    {
        // dd($id);
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        $companyAmend = CompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $companyAmendHistory = CompanyAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $question = AskQuestion::where('applicationHead_id', $id)->first();
        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        // dd($investorAmend);

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        $micInfo = MICInformation::first();

        return view('admin.amendment.permitAmendment', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'companyAmend',
            'profile',
            'companyAmendHistory',
            'attaches',
            'notesheet',
            'adminPerson',
            'micInfo',
            'question'
        ));
    }

    //Parent Company Amend
    public function parentComAmend($id, $formId)
    {
        // dd($id);
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $country = Country::all();

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        $parentComAmend = ParentCompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $parentComAmendHistory = ParentCompanyAmendmentHistory::where('applicationHead_id', $application_head->id)->first();

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        $question = AskQuestion::where('applicationHead_id', $id)->first();

        // dd($investorAmend);

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        $micInfo = MICInformation::first();

        return view('admin.amendment.permitAmendment', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'parentComAmend',
            'profile',
            'parentComAmendHistory',
            'attaches',
            'notesheet',
            'adminPerson',
            'micInfo',
            'question',
            'country'
        ));
    }

    //form of investment amend
    public function formofInvestAmend($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        $investForm = InvestmentFormAmendment::where('applicationHead_id', $application_head->id)->first();
        $investFormHistory = InvestmentFormAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        // dd($investmentCompany);
        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        // dd($investorAmend);

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        $investorAmendHistory = InvestorAmendmentHistory::where('applicationHead_id', $application_head->id)->first();

        return view('admin.amendment.permitAmendment', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'profile',
            'investForm',
            'investFormHistory',
            'attaches',
            'micInfo',
            'notesheet',
            'adminPerson',
            'investorAmendHistory'
        ));
    }

     //Parent Company Amend
     public function saleRatioAmend($id, $formId)
     {
         // dd($id);
         $letter_head = '';

         $application_head = ApplicationHead::find($id);

         $stay_extensions = StayExtension::all();

         if ($application_head->status_id == 9) {
             $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

             $letter_head = $approveLetter->approve_letter_no->LetterNo;
         }

         $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
         $saleRatioAmend = SaleRatioAmendment::where('applicationHead_id', $application_head->id)->first();
         $saleRatioHistory = SaleRatioAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
         // checklists
         $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

         $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
         $profile = Profile::where('id', $application_head->profile_id)->first();
         // dd($investorAmend);
         // helper fun (Admin())
         $admins = $this->Admin($application_head);

         $micInfo = MICInformation::first();
         $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
         $section = collect(Auth::user()->sections);
         $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
             ->select('admins.*')
             ->where('admins.permitType_id', Auth::user()->permitType_id)
             ->where(function ($query) use ($section) {
                 $query->whereIn('s.section_id', $section->pluck('id')->all())
                     ->orwhereNull('s.section_id');
             })->get();

        return view('admin.amendment.saleRatioAmendment', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'saleRatioAmend',
            'profile',
            'saleRatioHistory',
            'receiver',
            'adminPerson',
            'micInfo',
            'notesheet'
        ));
    }

    //construction period extend
    public function constructionPeriodExtend($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        $constructionPeriod = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
            ->where('ApplyTimes', null)->first();
        $constructionPeriodAdmin = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
            ->where('ApplyTimes', '!=', null)->get();

        $dateFrom = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
            ->where('ApplyTimes', '!=', null)
            ->orderBy('ApplyTimes', 'asc')->first();

        $dateTo = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
            ->where('ApplyTimes', '!=', null)
            ->orderBy('ApplyTimes', 'desc')->first();

        $history = ConstructionPeriodExtendHistory::where('applicationHead_id', $application_head->id)
            ->selectRaw('sum(ConstructionYear) as year,sum(ConstructionMonth) as month,sum(ConstructionDay) as day')
            ->groupBy('applicationHead_id')->first();

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();

        $admins = $this->Admin($application_head);
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();

        return view('admin.inspectionDetail.appDetailConstructionExtend', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'constructionPeriod',
            'profile',
            'attaches',
            'constructionPeriodAdmin',
            'dateFrom',
            'dateTo',
            'history',
            'micInfo'
        ));
    }

    public function constructionPeriodStore(Request $request)
    {
        ConstructionPeriodExtend::create([
            'ApplyTimes' => $request->constructionType,
            'construction_date_from' => $request->conStartDate,
            'construction_date_to' => $request->conEndDate,
            'ConstructionYear' => $request->conYear,
            'ConstructionMonth' => $request->conMonth,
            'ConstructionDay' => $request->conDay,
            'applicationHead_id' => $request->head_id,
        ]);

        return redirect()->route('constructionPeriodExtend', ['id' => $request->head_id, 'formId' => 1]);
    }

    public function constructionPeriodDelete($id, $headId)
    {
        $construction = ConstructionPeriodExtend::find($id);
        $construction->delete();

        return redirect()->route('constructionPeriodExtend', ['id' => $headId, 'formId' => 1]);
    }

    public function appDetailIncreaseInvPeriod($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }
        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $profile = Profile::where('id', $application_head->profile_id)->first();

        $history = IncreaseInvPeriodAmendHistory::where('applicationHead_id', $id)->first();
        $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        $land = ProposalLand::where('user_id', $application_head->user_id)->first();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.amendment.permitAmendment', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'history', 'profile', 'amend', 'attaches', 'land', 'micInfo', 'notesheet', 'adminPerson'));
    }

    public function appDetailChangeTypeofBusiness($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $profile = Profile::where('id', $application_head->profile_id)->first();

        $history = TypeofBusinessAmendHistory::where('applicationHead_id', $id)->first();
        $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        $historyProducts = ProductAmendHistory::where('applicationHead_id', $id)->get();
        $amendProducts = AppDetailProductAmend::where('applicationHead_id', $id)
            ->where('IsEdit', '!=', null)->where('IsActive', '!=', 0)->get();
        $addProducts = AppDetailProductAmend::where('applicationHead_id', $id)
            ->where('proposal_id', null)->get();

        $amendRaws = AppDetailProductAmendIncreaseRaw::where('applicationHead_id', $id)->get();
        $question = AskQuestion::where('applicationHead_id', $id)->first();

        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.amendment.permitAmendment', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'history', 'profile', 'amend', 'attaches', 'micInfo', 'notesheet', 'adminPerson', 'historyProducts', 'amendProducts', 'addProducts', 'amendRaws', 'question'));
    }

    public function appDetailForeignCapitalExtend($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        $foreignCapital = ForeignCapitalBroughtExtend::where('applicationHead_id', $id)->first();
        $foreignCapitalHistory = ForeignCapitalBroughtExtendHistory::where('applicationHead_id', $id)->get();

        $year = '';
        $date = '';
        $permitYear = 0;
        $permitMonth = 0;
        $count = $foreignCapitalHistory->count();
        $i = 1;
        foreach ($foreignCapitalHistory as $result) {
            $permitYear += $result->foreign_capital->capital_brought_year;
            $permitMonth += $result->foreign_capital->capital_brought_month;
            if ($i++ == $count) {
                $date .= ' ('.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateFrom)->format('d-m-Y')).'-'.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateTo)->format('d-m-Y')).')';
                if ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month != 0) {
                    $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်'.$this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ';
                } elseif ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month == 0) {
                    $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်';
                } else {
                    $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ';
                }
            } else {
                $date .= '('.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateFrom)->format('d-m-Y')).' - '.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateTo)->format('d-m-Y')).') +';
                if ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month != 0) {
                    $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်'.$this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ+';
                } elseif ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month == 0) {
                    $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်+';
                } else {
                    $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ+';
                }
            }
        }

        if ($permitMonth > 12) {
            $permitYear = $permitYear + 1;
            $permitMonth = $permitMonth - 12;
        }
        $permit = '';
        if ($permitYear != 0 && $permitMonth != 0) {
            $permit = $this->en2mmNumber($permitYear).'နှစ်'.$this->en2mmNumber($permitMonth).'လ';
        } elseif ($permitYear == 0 && $permitMonth != 0) {
            $permit = $this->en2mmNumber($permitMonth).'လ';
        } else {
            $permit = $this->en2mmNumber($permitYear).'နှစ်';
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        // dd($investorAmend);
        // helper fun (Admin())
        $micInfo = MICInformation::first();
        $admins = $this->Admin($application_head);
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $additionalAtt = Attachment::where('applicationHead_id', $id)->get();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.amendment.appDetailForeginCapitalExtend', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'foreignCapital',
            'profile',
            'attaches',
            'foreignCapitalHistory',
            'year',
            'date',
            'permit',
            'additionalAtt',
            'micInfo',
            'notesheet',
            'adminPerson'
        ));
    }

    public function appDetailInvestmentCapitalChange($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        // dd($investorAmend);
        // helper fun (Admin())
        $micInfo = MICInformation::first();
        $admins = $this->Admin($application_head);
        $investmentCapital = InvestmentCapitalChange::where('applicationHead_id', $id)->first();
        $investmentCapitalHistory = InvestmentCapitalChangeHistory::where('applicationHead_id', $id)->first();
        $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $id)->get();
        $otherCapitalHistory = OtherInvestmentPlanChangeHistory::where('applicationHead_id', $id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        return view('admin.amendment.appDetailInvestmentCapitalChange', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'investmentCapital',
            'profile',
            'attaches',
            'investmentCapitalHistory',
            'otherCapital',
            'otherCapitalHistory',
            'micInfo'
        ));
    }

    public function appDetailConstructionPeriodRenew($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stay_extensions = StayExtension::all();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        // dd($investorAmend);
        // helper fun (Admin())
        $micInfo = MICInformation::first();
        $admins = $this->Admin($application_head);
        $constructionPeriod = ConstructionPeriodRenew::where('applicationHead_id', $id)->first();
        $constructionPeriodHistory = ConstructionPeriodRenewHistory::where('applicationHead_id', $id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        return view('admin.inspectionDetail.appDetailConstructionPeriodRenew', compact(
            'application_head',
            'admins',
            'formId',
            'checklists',
            'selectedLists',
            'letter_head',
            'constructionPeriodHistory',
            'profile',
            'attaches',
            'constructionPeriod',
            'micInfo'
        ));
    }

    // company name amend note sheet print
    public function printAmendNotesheet(Request $request, $id)
    {
        $application_head = ApplicationHead::find($id);
        $profile = Profile::find($application_head->profile_id);
        $writtenBy_rank = Admin::find($request->written_by);
        $checkBy_rank = Admin::find($request->check_by);
        $manageBy_rank = Admin::find($request->manage_by);
        $question = AskQuestion::where('applicationHead_id', $id)->first();

        $comment = $request->Comment;

        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $notesheetCount = NotesheetHistory::where('applicationHead_id', $id)->count();
        if ($notesheetCount == 0) {
            NotesheetHistory::create([
                'applicationHead_id' => $id,
                'ChecklistDate' => now(),
                'ChecklistComment' => $comment,
                'writtenBy_id' => $request->written_by,
                'writtenBy_rank_id' => $writtenBy_rank->rank_id,
                'checkBy_id' => $request->check_by,
                'checkBy_rank_id' => $checkBy_rank->rank_id,
                'manageBy_id' => $request->manage_by,
                'manageBy_rank_id' => $manageBy_rank->rank_id,
            ]);
        } else {
            $notesheet->update([
                'ChecklistDate' => now(),
                'ChecklistComment' => $comment,
                'writtenBy_id' => $request->written_by,
                'writtenBy_rank_id' => $writtenBy_rank->rank_id,
                'checkBy_id' => $request->check_by,
                'checkBy_rank_id' => $checkBy_rank->rank_id,
                'manageBy_id' => $request->manage_by,
                'manageBy_rank_id' => $manageBy_rank->rank_id,
            ]);
        }
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $constructionPeriod = ConstructionPeriodInformation::where('profile_id', $profile->id)->orderBy('ApplyTimes', 'asc')->get();
        $constructionStartDate = ConstructionPeriodInformation::where('profile_id', $profile->id)->orderBy('ApplyTimes', 'asc')->orderBy('construction_date_from', 'asc')->first();
        $constructionEndDate = ConstructionPeriodInformation::where('profile_id', $profile->id)->orderBy('ApplyTimes', 'desc')->orderBy('construction_date_to', 'desc')->first();
        $invPeriod = ProposalInvPeriod::where('profile_id', $profile->id)->get();
        $invPeriodDateFrom = ProposalInvPeriod::where('profile_id', $profile->id)->orderBy('ApplyTimes', 'asc')->orderBy('InvestmentStartDate', 'asc')->first();
        $invPeriodDateTo = ProposalInvPeriod::where('profile_id', $profile->id)->orderBy('ApplyTimes', 'desc')->orderBy('InvestmentEndDate', 'desc')->first();
        $date = ConstructionPeriodInformation::where('profile_id', $profile->id)
            ->orderBy('ApplyTimes', 'desc')->first();

        //investor amend
        if ($application_head->applicationType_id == 7) {
            $investorAmend = InvestorAmendment::where('applicationHead_id', $application_head->id)->first();
            $originalInvestor = ApplicationHead::join('investor_amendment_histories as ih', 'ih.applicationHead_id', 'application_heads.id')
                ->join('nationalities as n', 'n.id', 'ih.InvestorNationality_id')
                ->select('ih.*', 'n.NationalityName')
                ->where('ih.profile_id', $application_head->profile_id)
                ->where('application_heads.status_id', 9)
                ->where('application_heads.id', '<', $application_head->id)
                ->orderBy('ih.id', 'asc')
                ->first();

            $investorAmendHistory = InvestorAmendmentHistory::where('applicationHead_id', $application_head->id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'investorAmend', 'investorAmendHistory', 'originalInvestor', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        //company amend
        elseif ($application_head->applicationType_id == 8) {
            $originalCompanyName = ApplicationHead::join('company_amendment_histories as ch', 'ch.applicationHead_id', 'application_heads.id')
                ->select('ch.*')
                ->where('ch.profile_id', $application_head->profile_id)
                ->where('application_heads.status_id', 9)
                ->where('application_heads.id', '<', $application_head->id)
                ->orderBy('ch.id', 'asc')
                ->first();
            $companyAmend = CompanyAmendment::where('applicationHead_id', $application_head->id)->first();
            $companyAmendHistory = CompanyAmendmentHistory::where('applicationHead_id', $application_head->id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'companyAmend', 'companyAmendHistory', 'originalCompanyName', 'question', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        //parent company amend
        elseif ($application_head->applicationType_id == 14) {
            $parentComAmend = ParentCompanyAmendment::where('applicationHead_id', $application_head->id)->first();
            $originalParentCom = ApplicationHead::join('parent_company_amendment_histories as ph', 'ph.applicationHead_id', 'application_heads.id')
                ->join('countries as c', 'c.id', 'ph.parentEstablishCountry')
                ->select('ph.*', 'c.CountryName')
                ->where([
                    ['ph.profile_id', $application_head->profile_id],
                    ['application_heads.status_id', 9],
                    ['application_heads.id', '<', $application_head->id],
                ])
                ->orderBy('ph.id', 'asc')
                ->first();
            $parentComAmendHistory = ParentCompanyAmendmentHistory::where('applicationHead_id', $application_head->id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'parentComAmend', 'parentComAmendHistory', 'originalParentCom', 'question', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        //sale ratio
        elseif ($application_head->applicationType_id == 28) {
            $saleRatioAmend = SaleRatioAmendment::where('applicationHead_id', $application_head->id)->first();
            $saleRatioHistory = SaleRatioAmendmentHistory::where('applicationHead_id', $application_head->id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'saleRatioAmend', 'saleRatioHistory', 'question', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        //app detail labour increase
        elseif ($application_head->applicationType_id == 2) {
            //labour increase now
            //total new emp local and foriegn with scope function in application head
            $foreignIncreaseNow = ApplicationHead::labourincrease($id, 1);
            $localIncreaseNow = ApplicationHead::labourincrease($id, 2);

            // dd($foreignIncreaseNow);
            //labour_increase_openings with scope
            $foreign = LabourIncreaseOpening::Labouropening($application_head->profile_id, 1);
            $local = LabourIncreaseOpening::Labouropening($application_head->profile_id, 2);

            $foreignProposal = ProposalEmployee::ProposalLabour($application_head->profile_id)->where('labourType_id', 1)->first();
            $localProposal = ProposalEmployee::ProposalLabour($application_head->profile_id)->where('labourType_id', 2)->first();

            //application_heads application_detail_labour_increases and labour id=1
            $labourIncreaseForeign = ApplicationHead::PreviousLabourIncrease($id, $application_head->user_id, 1);

            //application_heads and  application_detail_labour_increases and labour id=2
            $labourIncreaseLocal = ApplicationHead::PreviousLabourIncrease($id, $application_head->user_id, 2);

            $proposalForeign = $foreignProposal == null ? 0 : $foreignProposal->qty;
            $proposalLocal = $localProposal == null ? 0 : $localProposal->qty;
            $permitList = $localProposal == null ? 0 : $localProposal->list;

            //application_heads and  application_detail_labours
            $detailLabour = DB::table('application_heads as appHead')
                ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                ->select(DB::raw('count(*) as qty'))
                ->where('appHead.user_id', $application_head->user_id)
                ->where('appHead.status_id', 9)
                ->where('appLabour.ResignStatus', 'no')
                ->first();
            $appointedLabour = AppointedLabourOpening::where('user_id', $application_head->user_id)
                ->where('finish', 'yes')
                ->where('ResignStatus', 'no')->count();

            $finishLabour = 0;
            if ($detailLabour || $appointedLabour) {
                $finishLabour = $detailLabour->qty + $appointedLabour;
            }
            $totalLocalInc = $local + $labourIncreaseLocal;
            $totalForeignInc = $foreign + $labourIncreaseForeign;
            $totalForeign = $totalForeignInc + $foreignIncreaseNow + $proposalForeign;
            $totalLocal = $totalLocalInc + $localIncreaseNow + $proposalLocal;

            $detailLabourIncreaseForeign = ApplicationHead::IndividualLabour($id, 1);
            $detailLabourIncreaseLocal = ApplicationHead::IndividualLabour($id, 2);

            return view('admin.printNoteSheet', compact(
                'application_head',
                'comment',
                'profile',
                'date',
                'constructionPeriod',
                'constructionStartDate',
                'constructionEndDate',
                'notesheet',
                'totalLocalInc',
                'totalForeignInc',
                'totalForeign',
                'totalLocal',
                'localIncreaseNow',
                'foreignIncreaseNow',
                'proposalForeign',
                'proposalLocal',
                'permitList',
                'finishLabour',
                'detailLabourIncreaseForeign',
                'detailLabourIncreaseLocal',
                'invPeriod',
                'invPeriodDateFrom',
                'invPeriodDateTo'
            ));
        }
        // foreign capital brought
        elseif ($application_head->applicationType_id == 34) {
            $foreignCapital = ForeignCapitalBroughtExtend::where('applicationHead_id', $id)->first();
            $foreignCapitalHistory = ForeignCapitalBroughtExtendHistory::where('applicationHead_id', $id)->get();

            $capitalDate = '';
            $year = '';
            $count = $foreignCapitalHistory->count();
            $i = 1;
            foreach ($foreignCapitalHistory as $result) {
                if ($i++ == $count) {
                    $capitalDate .= ' ('.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateFrom)->format('d-m-Y')).'-'.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateTo)->format('d-m-Y')).')';
                    if ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month != 0) {
                        $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်'.$this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ';
                    } elseif ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month == 0) {
                        $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်';
                    } else {
                        $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ';
                    }
                } else {
                    $capitalDate .= '('.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateFrom)->format('d-m-Y')).' - '.$this->en2mmNumber(Carbon::parse($result->foreign_capital->CapitalBroughtDateTo)->format('d-m-Y')).') +';
                    if ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month != 0) {
                        $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်'.$this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ+';
                    } elseif ($result->foreign_capital->capital_brought_year != 0 && $result->foreign_capital->capital_brought_month == 0) {
                        $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_year).'နှစ်+';
                    } else {
                        $year .= $this->en2mmNumber($result->foreign_capital->capital_brought_month).'လ+';
                    }
                }
            }

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'foreignCapital', 'foreignCapitalHistory', 'capitalDate', 'year', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        // increase inv period
        elseif ($application_head->applicationType_id == 29) {
            $history = IncreaseInvPeriodAmendHistory::where('applicationHead_id', $id)->first();
            $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $id)->first();
            $land = ProposalLand::where('user_id', $application_head->user_id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'history', 'amend', 'land', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        // change type of business
        elseif ($application_head->applicationType_id == 30) {
            $history = TypeofBusinessAmendHistory::where('applicationHead_id', $id)->first();
            $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $id)->first();
            $historyProducts = ProductAmendHistory::where('applicationHead_id', $id)->get();
            $amendProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('IsEdit', '!=', null)->where('IsActive', '!=', 0)->get();
            $addProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('proposal_id', null)->get();
            $amendRaws = AppDetailProductAmendIncreaseRaw::where('applicationHead_id', $id)->get();
            $question = AskQuestion::where('applicationHead_id', $id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'history', 'amend', 'historyProducts', 'amendProducts', 'addProducts', 'amendRaws', 'question'));
        }
        // change business system
        elseif ($application_head->applicationType_id == 42) {
            $history = ChangeBusinessSystemHistory::where('applicationHead_id', $id)->first();
            $amend = AppDetailChangeBusinessSystem::where('applicationHead_id', $id)->first();
            $products = SpecificProduct::where('user_id', $application_head->user_id)
                ->where('IsActive', '!=', 0)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'history', 'amend', 'products', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        //loan approval
        elseif ($application_head->applicationType_id == 38) {
            $loanApproval = LoanApproval::where('applicationHead_id', $id)->first();
            $loanApprovalHistory = LoanApprovalHistory::where('applicationHead_id', $id)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'loanApprovalHistory', 'loanApproval', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        // amend or increase product
        elseif ($application_head->applicationType_id == 41) {
            $historyProducts = ProductAmendHistory::where('applicationHead_id', $id)->get();
            $amendProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('IsEdit', '!=', null)
                ->where('IsActive', '!=', 0)->get();
            $addProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                ->where('proposal_id', null)->get();

            $amendRaws = AppDetailProductAmendIncreaseRaw::where('applicationHead_id', $id)->get();
            $historyCount = $historyProducts->count();
            $amendCount = AppDetailProductAmend::where('applicationHead_id', $id)->count();
            $question = AskQuestion::where('applicationHead_id', $id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'historyProducts', 'amendProducts', 'addProducts', 'amendRaws', 'historyCount', 'amendCount', 'question', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        // share transfer
        elseif ($application_head->applicationType_id == 43) {
            $shareTransfer = ShareTransfer::where('applicationHead_id', $application_head->id)->get();
            $shareTransferHistory = ShareTransferHistory::where('applicationHead_id', $application_head->id)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'shareTransferHistory', 'shareTransfer', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        } elseif ($application_head->applicationType_id == 31) {
            $oldLands = ChangeLocationofInvAmendHistory::where('applicationHead_id', $id)->get();
            $newLands = AppDetailChangeLocationofInv::where('applicationHead_id', $id)->get();

            $unEditedLands = ChangeLocationofInvAmendHistory::where('applicationHead_id', $id)->where('status_id', '!=', 0)->get();
            $deletedLands = ChangeLocationofInvAmendHistory::where('applicationHead_id', $id)->where('status_id', 0)->get();

            $oldPermitLand = PermitLandOld::where('applicationHead_id', $id)->first();
            $newPermitLand = PermitLandNew::where('applicationHead_id', $id)->first();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'oldLands', 'newLands', 'unEditedLands', 'deletedLands', 'oldPermitLand', 'newPermitLand', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo'));
        }
        // raw form6/ tax
        elseif ($application_head->applicationType_id == 5 || $application_head->applicationType_id == 9) {
            if ($application_head->applicationType_id == 5) {
                $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)
                    ->where('IsTaxExemptedCO', 1)->get();
            } else {
                $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();
            }
            $rawHistories = AppDetailAnnualRawBalance::where('applicationHead_id', $id)->get();
            $products = AppDetailAnnualRawProduct::where('applicationHead_id', $id)
                ->where('IsActive', '!=', 0)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'raws', 'rawHistories', 'taxexempted', 'tax', 'products'));
        }
        // machine form6/ tax
        elseif ($application_head->applicationType_id == 3 || $application_head->applicationType_id == 50) {
            if ($application_head->applicationType_id == 3) {
                $isTaxExempt = 1;
            } else {
                $isTaxExempt = 0;
            }

            $machineItems = ApprovedProposalMachine::where('applicationHead_id', $application_head->id)
                ->where('IsTaxExemptedCO', '=', $isTaxExempt)
                ->where('itemType_id', '=', 1)
                ->where('machineType_id', '=', 1)
                ->get();
            $buildingItems = ApprovedProposalMachine::where('applicationHead_id', $application_head->id)
                ->where('IsTaxExemptedCO', '=', $isTaxExempt)
                ->where('itemType_id', '=', 1)
                ->where('machineType_id', '=', 2)
                ->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'machineItems', 'buildingItems'));
        }
        // machine invoice(tax exempt/tax)
        elseif ($application_head->applicationType_id == 4 || $application_head->applicationType_id == 49) {
            $machineItems = DB::table('application_detail_machines as ad')
                ->join('approved_proposal_machines as am', 'ad.proposal_machine_id', '=', 'am.id')
                ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
                ->join('countries', 'countries.id', '=', 'am.country_id')
                ->select('ad.*', 'am.Description', 'am.Unit', 'sec_hs_code_gps.code', 'countries.CountryName')
                ->where('ad.applicationHead_id', $id)
                ->where('am.machineType_id', 1)
                ->get();
            $buildingItems = DB::table('application_detail_machines as ad')
                ->join('approved_proposal_machines as am', 'ad.proposal_machine_id', '=', 'am.id')
                ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
                ->join('countries', 'countries.id', '=', 'am.country_id')
                ->select('ad.*', 'am.Description', 'am.Unit', 'sec_hs_code_gps.code', 'countries.CountryName')
                ->where('ad.applicationHead_id', $id)
                ->where('am.machineType_id', 2)
                ->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'machineItems', 'buildingItems'));
        }
        // raw invoice(tax exempt/tax)
        elseif ($application_head->applicationType_id == 6 || $application_head->applicationType_id == 10) {
            $raws = DB::table('application_detail_raws as ad')
                ->join('application_detail_annual_raw_form6s as am', 'ad.proposal_raw_id', '=', 'am.id')
                ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
                ->join('countries', 'countries.id', '=', 'am.country_id')
                ->select('ad.*', 'am.Description', 'am.Unit', 'sec_hs_code_gps.code', 'countries.CountryName')
                ->where('ad.applicationHead_id', $id)
                ->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'raws'));
        }
        // return machine
        elseif ($application_head->applicationType_id == 15) {
            $items = DB::table('application_detail_return_machines as ar')
                ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
                ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
                ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                ->where('ar.applicationHead_id', $id)
                ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'am.Unit')
                ->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'items'));
        }
        // return raw
        elseif ($application_head->applicationType_id == 16) {
            $items = DB::table('application_detail_return_raws as ar')
                ->join('application_detail_raws as ad', 'ad.id', 'ar.invoice_raw_id')
                ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
                ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                ->where('ar.applicationHead_id', $id)
                ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'am.Unit')
                ->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'items'));
        }
        // reexport machine
        elseif ($application_head->applicationType_id == 12) {
            $items = DB::table('application_detail_reexport_machines as ar')
                ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
                ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
                ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                ->where('ar.applicationHead_id', $id)
                ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate', 'am.Unit')
                ->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'items'));
        }
        // reexport raw
        elseif ($application_head->applicationType_id == 13) {
            $items = DB::table('application_detail_reexport_raws as ar')
                ->join('application_detail_raws as ad', 'ad.id', 'ar.invoice_raw_id')
                ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
                ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                ->where('ar.applicationHead_id', $id)
                ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate', 'am.Unit')
                ->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'items'));
        }
        // initial raw
        elseif ($application_head->applicationType_id == 11) {
            $raws = ApplicationDetailInitialRaw::where('applicationHead_id', $id)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'raws'));
        }
        // drawback import
        elseif ($application_head->applicationType_id == 23) {
            $items = ApplicationDetailDrawbackTI::where('applicationHead_id', $id)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'items'));
        }
        // drawback export
        elseif ($application_head->applicationType_id == 27) {
            $items = DrawbackTIExport::where('applicationHead_id', $id)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'items'));
        }
        // repair and return
        elseif ($application_head->applicationType_id == 25) {
            $machines = ApplicationDetailReturnAndRepair::where('applicationHead_id', $id)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'machines'));
        }
        // raw amend (tax exempt/tax)
        elseif ($application_head->applicationType_id == 21 || $application_head->applicationType_id == 51) {
            $amends = AppDetailRawAmend::where('applicationHead_id', $id)
                ->where('IsActive', '!=', 0)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'amends'));
        }
        // machine amend(proposal/approved amend)
        elseif ($application_head->applicationType_id == 20 || $application_head->applicationType_id == 52) {
            $amends = ApplicationDetailMachineAmend::where('applicationHead_id', $id)
                ->where('IsActive', '!=', 0)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'amends'));
        }
        // invoice amend
        elseif ($application_head->applicationType_id == 24) {
            $histories = InvoiceAmendHistory::where('applicationHead_id', $id)->get();
            $amends = ApplicationDetailInvoiceAmend::where('applicationHead_id', $id)->get();

            return view('admin.printNoteSheet', compact('application_head', 'comment', 'profile', 'date', 'constructionPeriod', 'constructionStartDate', 'constructionEndDate', 'notesheet', 'invPeriod', 'invPeriodDateFrom', 'invPeriodDateTo', 'amends', 'histories'));
        }
    }

    //request payment amend
    public function RequestPaymentAmend($id, Request $request)
    {
        $application_head = ApplicationHead::find($id);
        if ($application_head->applicationType_id == 22) {
            $formOfInvestAmend = InvestmentFormAmendment::where('applicationHead_id', $application_head->id)->first();
            $formOfInvestAmend->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        } elseif ($application_head->applicationType_id == 29) {
            $investment = AppDetailIncreaseInvPeriod::where('applicationHead_id', $application_head->id)->first();
            $investment->update([
                'meetingDate' => $request->meetingDate,
                'meetingTimes' => $request->meetingTimes,
            ]);
        } elseif ($application_head->applicationType_id == 32) {
            ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                ->where('ApplyTimes', null)
                ->delete();
            $approve = $this->RequestPaymentWithReply($application_head, $id);
            $construction = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)->get();

            foreach ($construction as $result) {
                ConstructionPeriodInformation::create([
                    'user_id' => $application_head->user_id,
                    'profile_id' => $application_head->profile_id,
                    'ApplyTimes' => $result->ApplyTimes,
                    'ConstructionYear' => $result->ConstructionYear,
                    'ConstructionMonth' => $result->ConstructionMonth,
                    'ConstructionDay' => $result->ConstructionDay,
                    'construction_date_from' => $result->construction_date_from,
                    'construction_date_to' => $result->construction_date_to,
                ]);
            }

            // $data = array(
            //             'username' => $app_head->user->name,
            //             // 'cmt' => $request->cmt,
            //             'email' => $app_head->user->email,
            //             'CompanyName' => $app_head->CompanyName,
            //             'ReferenceID' => $app_head->ReferenceID,
            //             'subject' => $app_head->subject,
            //         );

            // \Mail::send(
            //     'admin.labourDetail.approveLabourMail',
            //     ['data' => $data],
            //     function ($message) use ($data) {
            //         $message
            //             ->from('htetyadana123@gmail.com', 'DICA')
            //             ->to($data['email'])->subject('Your Application had been approved.');
            //     }
            // );
        }
        $application_head->update([
            'paymentRemark' => $request->meetingComment,
            'status_id' => 11,
        ]);

        return redirect()->route('dashboard');
    }

    // Export
    // Reexport raw
    public function appDetailReExportRaw($id, $formId)
    {
        $letter_head = '';
        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        // reexport raw (tax exempt)/ tax
        $raws = DB::table('application_detail_reexport_raws as ar')
            ->join('application_detail_raws as ad', 'ad.id', 'ar.invoice_raw_id')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
            ->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.exportDetail.appDetailReExport', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'raws', 'attaches', 'id', 'user_id', 'appType_id', 'invoices', 'micInfo', 'micLetters', 'receiver', 'notesheet', 'adminPerson'));
    }

    // Reexport machine sendback
    public function appDetailReExportMachine($id, $formId)
    {
        $letter_head = '';
        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();
        $machines = DB::table('application_detail_reexport_machines as ar')
            ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
            ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
            ->get();
        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.exportDetail.appDetailReExport', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'machines', 'attaches', 'id', 'user_id', 'appType_id', 'invoices', 'micLetters', 'receiver', 'micInfo', 'notesheet', 'adminPerson'));
    }

    // Import
    // Return Machine
    public function appDetailReturnMachine($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $machines = DB::table('application_detail_return_machines as ar')
            ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
            ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
            ->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.importDetail.appDetailReturn', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'machines', 'attaches', 'item_data', 'id', 'user_id', 'appType_id', 'invoices', 'receiver', 'micInfo', 'notesheet', 'adminPerson', 'micLetters'));
    }

    // Return raw
    public function appDetailReturnRaw($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $raws = DB::table('application_detail_return_raws as ar')
            ->join('application_detail_raws as ad', 'ad.id', 'ar.invoice_raw_id')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
            ->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.importDetail.appDetailReturn', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'raws', 'attaches', 'item_data', 'id', 'user_id', 'appType_id', 'invoices', 'micInfo', 'receiver', 'micLetters', 'notesheet', 'adminPerson'));
    }

    // Export/ Import Amend
    // Machine list amend
    public function appDetailMachineAmend($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $amends = ApplicationDetailMachineAmend::where('applicationHead_id', $id)
            ->where('IsActive', '!=', 0)->get();
        $amendHistories = MachineAmendHistory::where('applicationHead_id', $id)->get();
        $addItems = ApplicationDetailMachineAmend::where('applicationHead_id', $id)
            ->where('proposal_id', null)->get();
        $balanceAmt = AmendBalanceAmt::where('applicationHead_id', $id)->first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.amendment.item.appDetailItemAmend', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'amends', 'amendHistories', 'micLetters', 'attaches', 'micInfo', 'amendHistories', 'balanceAmt', 'receiver', 'addItems', 'notesheet', 'adminPerson'));
    }

    // Raw list amend
    public function appDetailRawAmend($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;
        $year = $application_head->Year;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $amends = AppDetailRawAmend::where('applicationHead_id', $id)
            ->where('IsActive', '!=', 0)->get();
        $amendHistories = AppDetailRawAmendHistory::where('applicationHead_id', $id)->get();
        $addItems = AppDetailRawAmend::where('applicationHead_id', $id)
            ->where('proposal_id', null)->get();
        $balanceAmt = AmendBalanceAmt::where('applicationHead_id', $id)->first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.amendment.item.appDetailItemAmend', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'amends', 'amendHistories', 'micLetters', 'attaches', 'micInfo', 'amendHistories', 'balanceAmt', 'receiver', 'addItems', 'notesheet', 'adminPerson'));
    }

    //draw back ti
    public function appDetailDrawbackTI($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $drawback = ApplicationDetailDrawbackTI::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('admin.importDetail.drawBackTI', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'drawback', 'attaches', 'id', 'user_id', 'appType_id', 'invoices', 'micInfo', 'receiver', 'notesheet', 'adminPerson', 'micLetters'));
    }

    public function appDetailExportDrawbackTI($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $exportDrawback = DrawbackTIExport::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.importDetail.drawBackTI', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'exportDrawback', 'attaches', 'id', 'user_id', 'appType_id', 'invoices', 'micInfo', 'receiver', 'notesheet', 'adminPerson', 'micLetters'));
    }

    // repair and return
    public function appDetailRepairAndReturn($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $machines = DB::table('application_detail_return_and_repairs as ar')
            ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
            ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'am.Unit', 'am.UnitPrice', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
            ->get();

        $attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.itemDetail.appDetailRepairAndReturn', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'machines', 'attaches', 'id', 'user_id', 'appType_id', 'invoices', 'micInfo', 'micLetters', 'receiver', 'notesheet', 'adminPerson'));
    }

    public function appDetailFinishGood($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;
        $appType_id = $application_head->applicationType_id;

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $products = DB::table('application_detail_finished_goods as ad')
            ->join('app_detail_annual_raw_products as am', 'ad.product_id', '=', 'am.id')
            ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->select('ad.*', 'am.Description', 'hs_codes.code', 'am.Unit', 'am.UnitPrice', 'am.Qty', 'ah.Year')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.exportDetail.appDetailFinishGood', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'products', 'item_attaches', 'item_data', 'id', 'user_id', 'appType_id', 'invoices', 'micInfo'));
    }

    public function fishishGoodSendBack($id)
    {
        $application_head = ApplicationHead::find($id);

        $appType_id = $application_head->applicationType_id;

        $products = DB::table('application_detail_finished_goods as ad')
            ->join('app_detail_annual_raw_products as am', 'ad.product_id', '=', 'am.id')
            ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->select('ad.*', 'am.Description', 'hs_codes.code', 'am.Unit', 'am.UnitPrice', 'am.Qty', 'ah.Year')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();

        return view('admin.exportDetail.fishishGoodSendBack', compact('products', 'id', 'item_attaches', 'item_data', 'appType_id', 'invoices'));
    }

    public function quarterlyReportAdmin($id)
    {
        $quarterlyReport = QuarterlyPeriodReport::find($id);
        $region = Region::all();
        $district = District::all();
        $township = Township::all();
        $businessType = BusinessActivity::all();
        $countries = Country::all();
        $position = Position::all();

        return view('admin.quarterlyReport', compact('quarterlyReport', 'region', 'district', 'township', 'businessType', 'countries', 'position'));
    }

    public function appDetailChangeLocOfInv($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $oldLands = ChangeLocationofInvAmendHistory::where('applicationHead_id', $id)->get();
        $newLands = AppDetailChangeLocationofInv::where('applicationHead_id', $id)->get();

        $unEditedLands = ChangeLocationofInvAmendHistory::where('applicationHead_id', $id)->where('status_id', '!=', 0)->get();
        $deletedLands = ChangeLocationofInvAmendHistory::where('applicationHead_id', $id)->where('status_id', 0)->get();

        $oldPermitLand = PermitLandOld::where('applicationHead_id', $id)->first();
        $newPermitLand = PermitLandNew::where('applicationHead_id', $id)->first();
        $profile = Profile::where('id', $application_head->profile_id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.amendment.permitAmendment', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'oldLands', 'newLands', 'unEditedLands', 'attaches', 'oldPermitLand', 'newPermitLand', 'application_head', 'deletedLands', 'profile', 'receiver', 'micInfo', 'notesheet', 'adminPerson'));
    }

    public function appDetailCommercialDate($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $commercialDate = AppDetailCommercialDate::where('applicationHead_id', $id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();

        return view('admin.inspectionDetail.appDetailCommercialDate', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'commercialDate', 'attaches', 'micInfo'));
    }

    public function appDetailStopEnterprise($id, $formId)
    {
        // dd($id);
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $stopPeriod = AppDetailStopEnterprise::where('applicationHead_id', $id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();

        $admins = $this->Admin($application_head);

        return view('admin.inspectionDetail.appDetailStopEnterprise', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'attaches', 'stopPeriod', 'receiver', 'micInfo'));
    }

    public function appDetailReinvestProfit($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $reinvest = AppDetailReinvestmentAmount::where('applicationHead_id', $id)->first();
        $previousReinvest = DB::select('select * from app_detail_reinvestment_amounts where id!=(select max(id) from app_detail_reinvestment_amounts) and user_id = '.$application_head->user_id.'');

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        // check if user also apply tax incentive
        $isTaxIncentive = AmendAttachment::where('applicationHead_id', $id)
            ->where('attach_description_id', 51)->count();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.financeDetail.appDetailReinvestProfit', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'reinvest', 'attaches', 'isTaxIncentive', 'receiver', 'previousReinvest', 'micInfo'));
    }

    public function appDetailLoanApproval($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }
        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $loanApproval = LoanApproval::where('applicationHead_id', $id)->first();

        $loanApprovalHistory = LoanApprovalHistory::where('applicationHead_id', $id)->get();
        $currency = Currency::all();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        $addAttaches = Attachment::where('applicationHead_id', $id)->get();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.financeDetail.appDetailLoanApporval', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'loanApproval', 'loanApprovalHistory', 'attaches', 'currency', 'receiver', 'micInfo', 'addAttaches', 'notesheet', 'adminPerson'));
    }

    public function appDetailLandLeaseContract($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $history = LandLeaseContractHistory::where('applicationHead_id', $id)->first();
        $amend = AppDetailLandLeaseContract::where('applicationHead_id', $id)->first();
        $amendList = AppDetailAmendContract::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();

        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.financeDetail.appDetailLandLeaseContract', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'history', 'amend', 'attaches', 'receiver', 'amendList', 'micInfo'));
    }

    public function appDetailAmendProduct($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $historyProducts = ProductAmendHistory::where('applicationHead_id', $id)->get();
        $amendProducts = AppDetailProductAmend::where('applicationHead_id', $id)
            ->where('IsEdit', '!=', null)->where('IsActive', '!=', 0)->get();
        $addProducts = AppDetailProductAmend::where('applicationHead_id', $id)
            ->where('proposal_id', null)->get();

        $amendRaws = AppDetailProductAmendIncreaseRaw::where('applicationHead_id', $id)->get();

        $question = AskQuestion::where('applicationHead_id', $id)->first();

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.amendment.item.appDetailAmendProduct', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'historyProducts', 'amendProducts', 'attaches', 'receiver', 'micInfo', 'amendRaws', 'addProducts', 'question', 'adminPerson', 'notesheet'));
    }

    public function appDetailChangeBusinessSystem($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $history = ChangeBusinessSystemHistory::where('applicationHead_id', $id)->first();
        $amend = AppDetailChangeBusinessSystem::where('applicationHead_id', $id)->first();
        $products = SpecificProduct::where('user_id', $application_head->user_id)
            ->where('IsActive', '!=', 0)->get();

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.amendment.item.appDetailChangeBusinessSystem', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'history', 'amend', 'attaches', 'receiver', 'micInfo', 'products', 'notesheet', 'adminPerson'));
    }

    public function appDetailShareTransfer($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $shareTransfer = ShareTransfer::where('applicationHead_id', $application_head->id)->get();
        $shareTransferHistory = ShareTransferHistory::where('applicationHead_id', $application_head->id)->get();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $addAttaches = Attachment::where('applicationHead_id', $id)->get();
        $currencies = Currency::all();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);
        $micInfo = MICInformation::first();
        $notesheet = NotesheetHistory::where('applicationHead_id', $id)->first();
        $section = collect(Auth::user()->sections);
        $adminPerson = Admin::leftJoin('admin_sections as s', 'admins.id', 's.admin_id')->where('admins.id', '!=', 1)
            ->select('admins.*')
            ->where('admins.permitType_id', Auth::user()->permitType_id)
            ->where(function ($query) use ($section) {
                $query->whereIn('s.section_id', $section->pluck('id')->all())
                    ->orwhereNull('s.section_id');
            })->get();

        return view('admin.financeDetail.appDetailShareTransfer', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'shareTransferHistory', 'attaches', 'shareTransfer', 'receiver', 'addAttaches', 'currencies', 'micInfo', 'notesheet', 'adminPerson'));
    }

    public function appDetailInvestmentPlanChange($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $shareTransfer = ShareTransfer::where('applicationHead_id', $application_head->id)->get();
        $shareTransferHistory = ShareTransferHistory::where('applicationHead_id', $application_head->id)->get();

        $capital = InvestmentPlanChange::where('applicationHead_id', $id)->first();
        $capitalHistory = InvestmentPlanChangeHistory::where('applicationHead_id', $id)->first();
        $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $id)->get();
        $otherCapitalHistory = OtherInvestmentPlanChangeHistory::where('applicationHead_id', $id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.financeDetail.appDetailInvestmentPlanChange', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'attaches', 'capital', 'capitalHistory', 'otherCapital', 'otherCapitalHistory', 'receiver', 'micInfo'));
    }

    public function appDetailForeignCurrencyTransfer($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $budgetInfo = BudgetInformation::where('applicationHead_id', $application_head->id)->get();

        $budgetYearStart = BudgetInformation::where('applicationHead_id', $application_head->id)->first();
        $budgetYearEnd = BudgetInformation::where('applicationHead_id', $application_head->id)
            ->orderBy('id', 'desc')->first();
        $budgetYearStart = $budgetYearStart?->budgetYear;
        $budgetYearEnd = $budgetYearEnd?->budgetYear;
        $fundData = FundRepatriationInformation::where('applicationHead_id', $application_head->id);
        $fundInfo = $fundData->get();

        $fundTotal = $fundData->select(DB::raw('SUM(repatriateAmount) as fundTotal'))
            ->groupBy('applicationHead_id')->first();
        $fundTotal = $fundTotal?->fundTotal;

        $foreignCurrency = ForeignCurrencyTransfer::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $currency = Currency::all();
        $countries = Country::orderBy('CountryName', 'asc')->get();
        $micInfo = MICInformation::first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.financeDetail.appDetailForeignCurrencyTransfer', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'attaches', 'budgetInfo', 'fundInfo', 'foreignCurrency', 'currency', 'countries', 'budgetYearStart', 'budgetYearEnd', 'fundTotal', 'micInfo'));
    }

    public function appDetailAmendContract($id, $formId)
    {
        $letter_head = '';

        $application_head = ApplicationHead::find($id);

        if ($application_head->status_id == 9) {
            $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

            $letter_head = $approveLetter->approve_letter_no->LetterNo;
        }

        // checklists
        $checklists = AppTypeChecklist::where('applicationType_id', $application_head->applicationType_id)->get();

        $selectedLists = SelectedChecklist::where('applicationHead_id', $application_head->id)->get();

        $amend = AppDetailAmendContract::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        // helper fun (Admin())
        $admins = $this->Admin($application_head);

        return view('admin.financeDetail.appDetailAmendContract', compact('application_head', 'admins', 'formId', 'checklists', 'selectedLists', 'letter_head', 'amend', 'attaches', 'receiver', 'micInfo'));
    }

    public function budgeInfoShow(Request $request)
    {
        $budgetInfo = BudgetInformation::find($request->budget_info_id);

        return response()->json([
            'budgetInfo' => $budgetInfo,
        ]);
    }

    public function budgeInfoUpdate(Request $request)
    {
        $budgetInfo = BudgetInformation::find($request->budget_id);
        $budgetInfo->update([
            'budgetYear' => $request->budgetYear,
            'gross' => $request->gross,
            'remainProfit' => $request->remainProfit,
            'currency_id' => $request->currency_id,
        ]);

        return redirect()->route('appDetailForeignCurrencyTransfer', ['id' => $request->head_id, 'formId' => 1]);
    }

    public function fundInfoShow(Request $request)
    {
        $fundInfo = FundRepatriationInformation::find($request->fund_info_id);

        return response()->json([
            'fundInfo' => $fundInfo,
        ]);
    }

    public function fundInfoUpdate(Request $request)
    {
        $fundInfo = FundRepatriationInformation::find($request->fund_id);
        $fundInfo->update([
            'name' => $request->orgName,
            'repatriateAmount' => $request->repatriateAmount,
            'currency_id' => $request->currency_id,
            'receiver_bank' => $request->receiver_bank,
            'transfer_bank' => $request->transfer_bank,
            'bank_account_no' => $request->bank_account_no,
            'beneficiary_country_id' => $request->country_id,
        ]);

        return redirect()->route('appDetailForeignCurrencyTransfer', ['id' => $request->head_id, 'formId' => 1]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function destroy(Admin $admin)
    {
        //
    }

    public function RequestPaymentWithReply($app_head, $id)
    {
        $year = now()->year;
        $ApproveLetterNo = DB::select('SELECT ApprovedLetterNo FROM application_heads WHERE year(ApprovedDate) = '.$year.' AND status_id = 9 ORDER BY updated_at DESC LIMIT 1');

        if ($ApproveLetterNo != null) {
            $no = substr($ApproveLetterNo[0]->ApprovedLetterNo, 5, 5) + 100001;
            $no = substr($no, 1);

            $letterno = $year.'('.$no.')';
        } else {
            $letterno = $year.'(00001)';
        }

        $approveLetter = ApplicationType::where('id', $app_head->applicationType_id)->first();

        $approve_letter_id = $approveLetter->approve_letter_no->id;

        //  dd($approve_letter_id);

        $profile = DB::table('profiles')
            ->join('application_heads', 'application_heads.profile_id', '=', 'profiles.id')
            ->where('application_heads.id', '=', $id)
            ->select('profiles.*')
            ->get();

        $app_head->update([
            'ApprovedDate' => now(),
            'approveLetter_id' => $approve_letter_id,
            'ApprovedLetterNo' => $letterno,
            'approvedAdmin_id' => Auth::user()->id,
            'approvedAdminRank_id' => Auth::user()->rank_id,
            'status_id' => 11,
            'CompanyName' => $profile[0]->CompanyName,
            'PermitNo' => $profile[0]->PermitNo,
            'PermitDate' => $profile[0]->PermitDate,
            'CompanyRegistrationNo' => $profile[0]->CompanyRegistrationNo,
            'CommercialDate' => $profile[0]->CommercialDate,
            'InvestmentType' => $profile[0]->InvestmentType,
            'LocalAddress' => $profile[0]->LocalAddress,
            'businessActivity_id' => $profile[0]->businessActivity_id,
        ]);

        return true;
    }

    public function ApproveCase($app_head, $id)
    {
        try {
            $year = now()->year;

            $ApproveLetterNo = DB::select('SELECT ApprovedLetterNo FROM application_heads WHERE year(ApprovedDate) = '.$year.' AND (status_id = 9 OR status_id = 11) ORDER BY updated_at DESC LIMIT 1');

            if ($ApproveLetterNo != null) {
                $no = substr($ApproveLetterNo[0]->ApprovedLetterNo, 5, 5) + 100001;
                $no = substr($no, 1);

                $letterno = $year.'('.$no.')';
            } else {
                $letterno = $year.'(00001)';
            }

            // dd($ApproveLetterNo, $letterno);
            $approveLetter = ApplicationType::where('id', $app_head->applicationType_id)->first();

            $approve_letter_id = $approveLetter->approve_letter_no->id;

            $profile = DB::table('profiles')
                ->join('application_heads', 'application_heads.profile_id', '=', 'profiles.id')
                ->where('application_heads.id', '=', $id)
                ->select('profiles.*')
                ->get();
            $permitLand = PermitLand::where('user_id', $app_head->user_id)->first();

            $app_head->update([
                'ApprovedDate' => now(),
                'approveLetter_id' => $approve_letter_id,
                'ApprovedLetterNo' => $letterno,
                'approvedAdmin_id' => Auth::user()->id,
                'approvedAdminRank_id' => Auth::user()->rank_id,
                'status_id' => 9,
                'CompanyName' => $profile[0]->CompanyName,
                'PermitNo' => $profile[0]->PermitNo,
                'PermitDate' => $profile[0]->PermitDate,
                'CompanyRegistrationNo' => $profile[0]->CompanyRegistrationNo,
                'CommercialDate' => $profile[0]->CommercialDate,
                'InvestmentType' => $profile[0]->InvestmentType,
                'LocalAddress' => $permitLand->LandName,
                'businessActivity_id' => $profile[0]->businessActivity_id,
            ]);
            // $data = array(
            //             'username' => $app_head->user->name,
            //             // 'cmt' => $request->cmt,
            //             'email' => $app_head->user->email,
            //             'CompanyName' => $app_head->CompanyName,
            //             'ReferenceID' => $app_head->ReferenceID,
            //             'subject' => $app_head->subject,
            //         );

            // \Mail::send(
            //     'admin.labourDetail.approveLabourMail',
            //     ['data' => $data],
            //     function ($message) use ($data) {
            //         $message
            //             ->from('htetyadana123@gmail.com', 'DICA')
            //             ->to($data['email'])->subject('Your Application had been approved.');
            //     }
            // );

            return true;
        } catch (\Exception $e) {
            // dd($e);
            if ($e->getCode() == 23000) { // catch (approve letter no)sql unique error
                return false;
                // message return to appDetailLabour.blade
            }
            //print($e);
        }
    }

    public function Admin($application_head)
    {
        $section = collect(Auth::user()->sections);
        // new case/ Instruction received (case assign officer)
        if (($application_head->status_id == 1 || $application_head->status_id == 5) and Auth::user()->rank->IsCaseAssignmentOfficer == 1) {
            if ($section->isEmpty()) {
                $admins = Admin::where('admins.rank_id', '<', '5')
                    ->where('admins.rank_id', '>', '1')
                    ->where('permitType_id', Auth::user()->permitType_id)->get();
            } else {
                $admins = Admin::join('admin_sections as as', 'as.admin_id', 'admins.id')
                    ->select('admins.*')
                    ->where('admins.rank_id', '<', '5')
                    ->where('admins.rank_id', '>', '1')
                    ->whereIn('as.section_id', $section->pluck('id')->all())
                    ->where('permitType_id', Auth::user()->permitType_id)->get();
            }
        }

        // case officer detail (assign state)
        // ****
        elseif ($application_head->status_id == 2 && Auth::user()->rank->IsCaseOfficer == 1) {
            $admins = Admin::leftJoin('admin_sections as as', 'as.admin_id', 'admins.id')
                ->select('admins.*')
                ->where('admins.rank_id', '>', Auth::user()->rank_id)
                ->where('permitType_id', Auth::user()->permitType_id)
                ->where(function ($query) use ($section) {
                    $query->whereIn('as.section_id', $section->pluck('id')->all())
                        ->orwhereNull('as.section_id');
                })->get();
        }

        // inprocess (so, dso, ad, dd)
        elseif ($application_head->status_id == 3 && Auth::user()->rank_id < 6) {
            $admins = Admin::leftJoin('admin_sections as as', 'as.admin_id', 'admins.id')
                ->select('admins.*')
                ->where('admins.rank_id', '>', '1')
                ->where('permitType_id', Auth::user()->permitType_id)
                ->where('admins.id', '!=', Auth::user()->id)
                ->where(function ($query) use ($section) {
                    $query->whereIn('as.section_id', $section->pluck('id')->all())
                        ->orwhereNull('as.section_id');
                })->get();
        }

        // reapply state (case officer)
        elseif ($application_head->status_id == 10) {
            $sendback_histories = SendBackHistory::where('applicationHead_id', $application_head->id)->get();
            $admins = Admin::leftJoin('admin_sections as as', 'as.admin_id', 'admins.id')
                ->select('admins.*')
                ->where('admins.rank_id', '>', Auth::user()->rank_id)
                ->where('permitType_id', Auth::user()->permitType_id)
                ->where('admins.id', '!=', Auth::user()->id)
                ->where(function ($query) use ($section) {
                    $query->whereIn('as.section_id', $section->pluck('id')->all())
                        ->orwhereNull('as.section_id');
                })->get();
        }

        // other rank (Director, DDG, DG) All Sections
        else {
            $admins = Admin::where('rank_id', '>', '1')
                ->where('permitType_id', Auth::user()->permitType_id)
                ->where('id', '!=', Auth::user()->id)
                ->get();
        }

        return $admins;
    }

    public function fetchLandAdmin(Request $request)
    {
        $land = ProposalLand::where('id', $request->id)->first();
        // return $land['DetailAddress'];
        $buildings = $land->buildings;
        if ($land->businessZone_id) {
            $zone = $land->business_zone->nameMM;
            $regionId = $land->business_zone->region_id;

            return response()->json([
                'land' => $land,
                'buildings' => $buildings,
                'zone' => $zone,
                'regionId' => $regionId,
            ]);
        } else {
            return response()->json([
                'land' => $land,
                'buildings' => $buildings,
            ]);
        }
    }

    public function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }

    public function myinoAPI($value = '')
    {
        return view('myinoAPI');
    }

    public function fetchPhaseIData(Request $request)
    {
        $start = $request->startDate;
        $end = $request->endDate;

        $url = 'http://203.81.88.195:8209/api/master/GetPermitDataByDate?fromDate='.$start.'&toDate='.$end.'';

        $token = '9PBFP_mJJS7ozKty2OCuVQnQPv6gsKe-fOWZ1jMVc6rnhypJcpl6E0Rsjh95-BF0MUs2K_6nhVBZxBhnLL8dAD8IWeEfUd7XDa-3mX_qRRiGPRmc68-OsQBcxfuHwBALzw1rF1azSM8POyG8gq2p7bjIloxHdDrYCg6qrE8tW8Pc3n2N4_WuFWQgqhXR2bHbQ-Px-EIlv6Sm9YbytumrXq0T8hi1rf-MAaPUZbySwRdhA_6SqmQ-BqNHIPWnDroGVsx3iata2v9tl9CfPtn7vGElsaRy5kH0h1AjePgIIDUUOFGUjzZsBxT7mXj9NBmHQt-DRN8WBGGBEcM6Rh7iPe4Z_5d44QaJORMN8DR8WReybBUtP_8ZCk0o2L2qXoJaIQ3AIFyv1t61YqfP6v46V-nm352PWgIAcdIvbVnAu_3XHVPyZMNnn3jS-Os-j0DIGYn6M0Yx-F7rw9yTrSQbcYCBsOQeQEU0r7nLZZVO9wymCNVrCVX2Q0e0la8O5zdTEQTHnxLLJqGqoTPnqvpsTw';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json;charset=utf-8',
        ]);

        $result = curl_exec($ch);

        $result = json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        echo $result;
    }

    // Blacklist Controller Methods

    public function sendToCheck($id)
    {
        $application_head = ApplicationHead::find($id);
        $application_head->checkingBlacklist = 1;
        $application_head->save();

        return back();
    }

    public function checkLabourCase()
    {
        $application_head = ApplicationHead::where('checkingBlacklist', 1)->get();

        return view('admin.checkLabourCase.checkLabourCase', compact('application_head'));
    }

    public function showLabourCase($id)
    {
        $application_head = ApplicationHead::find($id);
        $labours = $application_head->application_detail_labours;

        return view('admin.checkLabourCase.showLabourCase', compact('labours', 'application_head'));
    }

    public function blacklistApprove($id)
    {
        $application_head = ApplicationHead::find($id);
        $application_head->blacklist_status = 1;
        $application_head->checkingBlacklist = null;
        $application_head->save();

        return redirect()->route('checkLabourCase');
    }

    public function blacklistReject(Request $request, $id)
    {
        $application_head = ApplicationHead::find($id);
        $application_head->blacklist_reject_comment = $request->blacklist_remark;
        $application_head->blacklist_status = 2;
        $application_head->checkingBlacklist = null;
        $application_head->save();

        return redirect()->route('checkLabourCase');
    }

    public function approve_user(Request $request){
        $user = User::findOrFail($request->user_id);
        $user->update([
            'approve_by_id' => admin()->id,
            'approve' => true,
            'approve_date' => now(),
        ]);
        Mail::to($user['email'])->cc($user['secondary_email'])->send(new ApproveMail($user));
        return redirect()->route('showApplication', 10)->with('approve', 'User Approved Successfully!');
    }

    public function reject_user(Request $request){
        $user = User::findOrFail($request->user_id);
        if ($user->profile) {
            foreach ($user->profile->profile_attaches as $attach) {
                if (Storage::disk('upload')->exists($attach->FilePath)) {
                    Storage::disk('upload')->delete($attach->FilePath);
                }
                $attach->delete();
            }
            $user->profile->delete();
        }
        Mail::to($user['email'])->cc($user['secondary_email'])->send(new RejectMail($user, $request->reject_comment));
        $user->delete();
        return redirect()->route('showApplication', 10)->with('reject', 'User Rejected Successfully!');
    }

    public function user_status($status){
        $id = 10;
        $approved_users = User::where('approve', 1)->count();
        $registered_users = User::where('approve', 0)->count();
        if ($status == 'approved') {
            $users = User::where('approve', true)->orderBy('created_at','desc')->get();
        } else {
            $users = User::where('approve', false)->orderBy('created_at','desc')->get();
        }
        return view('admin.showApplication', compact('users', 'id', 'approved_users', 'registered_users', 'status'));
    }

    public function filingHistorySearch(Request $request){
        $id = 8;
        $section = collect(Auth::user()->sections);
        $startDate = request()->startDate;
        $endDate = request()->endDate;
        $status = $request->status;
        $status_lists = DB::table('status')->whereIn('id', [1, 2, 3, 6, 7, 8, 9, 10])->get();

        $heads = DB::table('application_heads')
        ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
        ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
        ->join('sections', 'application_types.section_id', '=', 'sections.id')
        ->join('status', 'application_heads.status_id', '=', 'status.id')
        ->leftjoin('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
        ->leftjoin('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
        ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
        ->whereNotNull('application_heads.status_id')
        // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
        ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
            return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
        })
        ->when(auth()->user()->permitType_id == 1 || auth()->user()->permitType_id == 2, function($q){
            return $q->whereIn('application_heads.permitType_id', [1, 2]);
        })
        ->when($status != 'all' && $status != null, function($q) use($status){
            return $q->where('application_heads.status_id', $status);
        })
        ->when($startDate, function($q) use($startDate){
            $q->where('FirstApplyDate', '>=', $startDate);
        })
        ->when($endDate, function($q) use($endDate){
            $q->where('FirstApplyDate', '<=', $endDate);
        });

        // AD, DD, SO, DSO with section
        if (! Auth::user()->sections->isEmpty()) {
            $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
        }

        $application_heads = $heads->orderBy('created_at', 'desc')
            ->get();

        return view('admin.showApplication',compact('status_lists', 'startDate', 'endDate', 'id', 'status', 'application_heads'));
    }

    public function filing_history_export(Request $request){
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $status = $request->status;

        return Excel::download(new FilingHistoryExport($startDate, $endDate, $status), 'admin-filing-history.xlsx');
    }

    public function userStatusSearch(Request $request){
        $id = 10;
        $status = $request->status;
        $startDate = request()->startDate;
        $endDate = request()->endDate;
        $users = $this->userStatusQuery($startDate, $endDate, $status);
        $approved_users = User::where('approve', 1)->count();
        $registered_users = User::where('approve', 0)->count();
        return view('admin.showApplication',compact('startDate', 'endDate', 'id', 'status', 'approved_users', 'registered_users', 'users'));
    }

    public function userStatusQuery($startDate, $endDate, $status){
        if($status == 'approved'){
            $users = User::with('permit_type_relation')
            ->where('approve', true)
            ->when($startDate,
                function($q,$date){
                    $q->where('created_at','>=',$date);
                })
            ->when($endDate,
                function($q,$date){
                    $q->where('created_at','<=',$date);
                })->orderBy('created_at', 'desc')->get();
            return $users;
        } else {
            $users = User::with('permit_type_relation')->where('approve', false)
            ->when($startDate, function($q,$date){
                    $q->where('created_at','>=',$date);
                })
            ->when($endDate, function($q,$date){
                    $q->where('created_at','<=',$date);
                })->orderBy('created_at', 'desc')->get();
            return $users;
        }
    }

    public function filingHistory(Request $request){

        $section = collect(Auth::user()->sections);
        $application_heads = [];

        $heads = DB::table('application_heads')
            ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
            ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->join('sections', 'application_types.section_id', '=', 'sections.id')
            ->join('status', 'application_heads.status_id', '=', 'status.id')
            ->leftjoin('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
            ->leftjoin('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
            ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
            ->whereNotNull('application_heads.status_id')
            ->where('application_heads.profile_id', $request->profile_id)
            ->where('application_heads.permitType_id', Auth::user()->permitType_id);

            // AD, DD, SO, DSO with section
            if (! Auth::user()->sections->isEmpty()) {
                $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
            }

            $application_heads = $heads->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'application_heads' => $application_heads,
            ]);

    }


}
