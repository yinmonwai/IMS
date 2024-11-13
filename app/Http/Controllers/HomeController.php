<?php

namespace App\Http\Controllers;

use App\Models\AppDetailAnnualRawProduct;
use App\Models\ApplicationDetailAnnualRawForm6;
use App\Models\ApplicationDetailInitialRaw;
use App\Models\ApplicationDetailLabour;
use App\Models\ApplicationDetailLabourIncrease;
use App\Models\ApplicationDetailRaw;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\ApplyItemData;
use App\Models\AppointedLabourOpening;
use App\Models\ApprovedProposalMachine;
use App\Models\Attachment;
use App\Models\Country;
use App\Models\Education;
use App\Models\Invoice;
use App\Models\ItemAttach;
use App\Models\LabourIncreaseAttachment;
use App\Models\LabourIncreaseReason;
use App\Models\MicApproveLetter;
use App\Models\MICInformation;
use App\Models\Nationality;
use App\Models\Position;
use App\Models\Profile;
use App\Models\ProposalAmount;
use App\Models\ProposalEmployee;
use App\Models\ReplyLetterReceiver;
use App\Models\Section;
use App\Models\LoanInformation;
use App\Models\LoanType;
use App\Models\Currency;
use App\Models\LoanApproval;
use App\Models\LoanApprovalHistory;
use App\Models\AmendAttachment;
use App\Models\ForeignCapitalBroughtExtend;
use App\Models\ForeignCapitalBroughtExtendHistory;
use App\Models\ForeignCurrencyTransfer;
use App\Models\BudgetInformation;
use App\Models\FundRepatriationInformation;
use App\Models\ShareTransfer;
use App\Models\ShareTransferHistory;
use App\Models\AppDetailCommercialDate;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\AppDetailAmendContract;
use App\Models\ConstructionPeriodRenewHistory;
use App\Models\ConstructionPeriodRenew;
use App\Models\InvoiceAmendHistory;
use App\Models\ApplicationDetailInvoiceAmend;
use App\Models\AppDetailStopEnterprise;
use App\Models\ApplicationDetailReturnAndRepair;
use App\Models\InvestmentCapitalChangeHistory;
use App\Models\InvestmentPlanChange;
use App\Models\InvestmentPlanChangeHistory;
use App\Models\OtherProposalCapital;
use App\Models\ProposalCapital;
use App\Models\LandLeaseContractHistory;
use App\Models\AppDetailLandLeaseContract;
use App\Models\ApplicationDetailFinishedGood;
use App\Models\ApplicationDetailReturnRaw;
use App\Models\ApplicationDetailDrawbackTI;
use App\Models\OtherInvestmentPlanChange;
use App\Models\OtherInvestmentPlanChangeHistory;
use App\Models\AppDetailChangeBusinessSystem;
use App\Models\ApplicationLabourOtherAttachment;
use App\Models\ChangeBusinessSystemHistory;
use App\Models\EducationBackground;
use App\Models\InvestmentCapitalChange;
use App\Models\LabourType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function applyForms()
    {
        // if (!profile()->freezed) return redirect()->route('proposal.index');
        // $bo = ApplicationType::where('category_id', 1)->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();
        if (!profile()->freezed) return redirect()->route('proposal.index');
        $bo = ApplicationType::where('category_id', 1)->whereIn('formNo', ['BO16', 'BO17'])->orderBy('formNo')->get()->toArray();
        foreach ($bo as $key => $item) {
            $bo[$key]['sortNumber'] = trim($item['formNo'], 'BO');
        }
        $sortNumbers = array_column($bo, 'sortNumber');
        array_multisort($sortNumbers, SORT_ASC, $bo);

        // $ia = ApplicationType::where('category_id', 2)
        //     ->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();

        // $oi = ApplicationType::where('category_id', 3)
        //     ->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();

        // $ir = ApplicationType::where('category_id', 4)
        //     ->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();

        // $ic = ApplicationType::where('category_id', 5)
        //     ->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();
        $ia = ApplicationType::where('category_id', 2)
            ->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();

        $oi = ApplicationType::where('category_id', 3)
            ->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();

        $ir = ApplicationType::where('category_id', 4)
            ->where('formNo', 'IR1')->orderBy('formNo')->get()->toArray();

        $ic = ApplicationType::where('category_id', 5)
            ->where('formNo', '<>', null)->orderBy('formNo')->get()->toArray();

        return view('applyForms', compact('bo', 'ia', 'oi', 'ir', 'ic'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if (!profile()->freezed) return redirect()->route('proposal.index');
        // dd($request->all());
        $applicationType = ApplicationType::all();
        $section = Section::all();
        $allheads = DB::table('application_heads')
            ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
            ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
            ->join('sections', 'application_types.section_id', '=', 'sections.id')
            ->join('status', 'application_heads.status_id', '=', 'status.id')
            ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name')
            ->where('application_heads.user_id', Auth::user()->id);
        if (! is_null($request->from_date) || ! is_null($request->to_date)) {
            $allheads->whereBetween('application_heads.FirstApplyDate', [$request->from_date, $request->to_date]);
        }
        if (! is_null($request->referenceId)) {
            $allheads->where('application_heads.ReferenceID', 'like', '%'.$request->referenceId.'%');
        }
        if (! is_null($request->status)) {
            if ($request->status == 1) {
                $allheads->where('application_heads.status_id', '<', 7)
                    ->orWhere('application_heads.status_id', 10);
            } elseif ($request->status == 7) {
                $allheads->where('application_heads.status_id', 7);
            } elseif ($request->status == 8) {
                $allheads->where('application_heads.status_id', 8);
            } elseif ($request->status == 9) {
                $allheads->where('application_heads.status_id', 9);
            }
        }
        if (! is_null($request->formType)) {
            if ($request->formType == 1) {
                $allheads->where('application_types.id', 1);
            } elseif ($request->formType == 2) {
                $allheads->where('application_types.id', 2);
            } elseif ($request->formType == 3) {
                $allheads->where('application_types.id', 3);
            }
        }
        if (! is_null($request->section)) {
            if ($request->section == 2) {
                $allheads->where('application_types.section_id', 2);
            } elseif ($request->section == 3) {
                $allheads->where('application_types.section_id', 3);
            } elseif ($request->section == 4) {
                $allheads->where('application_types.section_id', 4);
            }
        }

        $application_heads = $allheads->orderBy('created_at', 'desc')->get();

        return view('home', compact('application_heads', 'section', 'applicationType'));
    }
    public function commercialDateRpLetter($id){
        $application_head = ApplicationHead::find($id);
        $micInfo = MICInformation::first();
        $commercialDate = AppDetailCommercialDate::where('applicationHead_id', $id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('inspection.commercialDateRpLetter',compact('micInfo','letter_head','application_head','commercialDate'));
    }
    public function businessSystemRpLetter($id){
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('amendments.item.businessSystemRpLetter', compact('micInfo', 'letter_head', 'application_head','receiver'));
    }
    public function commercialDateSendbackShow($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        return view('inspection.commercialDateSendbackShow', compact('application_head','id','attaches'));
    }
    public function commercialDateShow($id){
        $commercialDate = AppDetailCommercialDate::where('applicationHead_id', $id)->first();
        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();
        return view('inspection.commercialDateShow', compact('commercialDate','attaches'));
    }
    //loanApprovalShow
    public function loanApprovalShow($id){
        $application_head = ApplicationHead::find($id);
        $currency = Currency::all();
        $loanType = LoanType::all();
        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();
        $addAttaches = Attachment::where('applicationHead_id',$id)->get();

        $loanApproval = LoanApproval::where('applicationHead_id',$id)->first();
        $loanInfo = LoanInformation::where('id',$loanApproval->loan_info_id)->first();
        $loanApprovalHistory = LoanApprovalHistory::where('applicationHead_id',$id)->get();

        // $loan = LoanInformation::where('user_id', Auth::user()->id)->where('LoanInfo', 'Foreign')->get();
        return view('finance.approvalForLoanShow',compact('application_head','currency','loanApproval','loanApprovalHistory','loanType','attaches','addAttaches','loanInfo'));
    }

    public function loanApprovalApprove($id){
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $micInfo = MICInformation::first();
        $loanApproval = LoanApproval::where('applicationHead_id',$id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('finance.approvalForLoanReplyLetter', compact( 'application_head', 'letter_head', 'micInfo', 'receiver', 'loanApproval'));
    }
    public function investmentCapitalSendback($id){
        $application_head = ApplicationHead::find($id);
        $attaches =  $attaches = AmendAttachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        return view('amendments.capital.investmentCapitalChangeSendback', compact('application_head', 'attaches'));
    }
    public function loanApprovalSendback($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        $addAttaches = Attachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        return view('finance.approvalForLoanSenback',compact('application_head','attaches','addAttaches'));
    }
    public function investmentCapitalApprove($id){
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $investmentCapital = InvestmentCapitalChange::where('applicationHead_id', $application_head->id)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('amendments.capital.investmentCapitalChangeApprove', compact('micInfo','letter_head','application_head','profile','investmentCapital'));
    }
    // detail labour approve reply letter
    public function labourApprove($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $micInfo = MICInformation::first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        // dd($approveLetter[0]->LetterNo);

        $application_details = $application_head->application_detail_labours;

        return view('labourDetail.labourReplyLetter', compact('application_details', 'application_head', 'letter_head', 'micInfo'));
    }
    public function investmentCapitalShow($id){
        $application_head = ApplicationHead::find($id);
        $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $id)->get();
        $otherCapitalHistory = OtherInvestmentPlanChangeHistory::where('applicationHead_id', $id)->get();
        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();
        $investmentCapital = InvestmentCapitalChange::where('applicationHead_id', $application_head->id)->with('currency')->first();
        $investmentCapitalHistory = InvestmentCapitalChangeHistory::where('applicationHead_id', $application_head->id)->with('currency')->first();
        return view('amendments.capital.investmentCapitalChangeShow', compact('application_head','investmentCapital','investmentCapitalHistory','otherCapitalHistory','otherCapital','attaches'));
    }
    public function constructionPeriodRenewSendback($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        return view('inspection.constructionPeriodRenewSendback',compact('application_head','attaches'));
    }

    public function constructionPeriodRenewShow($id){
        $application_head = ApplicationHead::find($id);
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $constructionPeriodHistory = ConstructionPeriodRenewHistory::where('applicationHead_id', $id)->first();
        $constructionPeriod = ConstructionPeriodRenew::where('applicationHead_id', $id)->first();
        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();
        return view('inspection.constructionPeriodRenewShow', compact('application_head','constructionPeriodHistory','constructionPeriod','attaches'));
    }

    public function constructionPeriodRenewApprove($id){
        $application_head = ApplicationHead::find($id);
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $micInfo = MICInformation::first();
        $constructionPeriod = ConstructionPeriodRenew::where('applicationHead_id', $id)->first();
        return view('inspection.constructionPeriodRenewReplyLetter',compact('application_head','constructionPeriod','micInfo','profile'));
    }
    // labour detail show (inprocess)
    public function labourShow($id)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        //labour_increase_openings
        $foreign = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $profile->id)
            ->where('labourType_id', 1)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();
        //labour_increase_openings
        $local = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $profile->id)
            ->where('labourType_id', 2)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();

        $proposalLocal = ProposalEmployee::where('profile_id', $profile->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 2)
            ->groupBy('labourType_id')->first();

        $proposalForeign = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 1)
            ->groupBy('labourType_id')->first();

        $permitList = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(PermittedList) as list'))
            ->where('labourType_id', 2)
            ->groupBy('labourType_id')->first();

        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.user_id', Auth::user()->id)
            ->where('appIncrese.labourType_id', 1)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.user_id', Auth::user()->id)
            ->where('appIncrese.labourType_id', 2)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();
        //application_heads and  application_detail_labours
        $detailLabour = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->select(DB::raw('count(*) as qty'))
            ->where('appHead.user_id', Auth::user()->id)
            ->where('appHead.status_id', 9)
            ->where('appLabour.ResignStatus', 'no')
            ->first();

        $appointedLabour = AppointedLabourOpening::where('user_id', Auth::user()->id)
            ->where('finish', 'yes')
            ->where('ResignStatus', 'no')->count();

        $finishLabour = 0;
        // dd($local);
        //total labour quantity

        if ($foreign != null) {
            $foreign = $foreign->qty;
        } else {
            $foreign = 0;
        }
        if ($local != null) {
            $local = $local->qty;
        } else {
            $local = 0;
        }
        if ($permitList != null) {
            $permitList = $permitList->list;
        } else {
            $permitList = 0;
        }
        if ($proposalLocal != null) {
            $proposalLocal = $proposalLocal->qty;
        } else {
            $proposalLocal = 0;
        }
        if ($proposalForeign != null) {
            $proposalForeign = $proposalForeign->qty;
        } else {
            $proposalForeign = 0;
        }
        if ($labourIncreaseForeign != null) {
            $labourIncreaseForeign = $labourIncreaseForeign->qty;
        } else {
            $labourIncreaseForeign = 0;
        }
        if ($labourIncreaseLocal != null) {
            $labourIncreaseLocal = $labourIncreaseLocal->qty;
        } else {
            $labourIncreaseLocal = 0;
        }

        $totalLocalInc = $local + $labourIncreaseLocal;
        $totalForeignInc = $foreign + $labourIncreaseForeign;
        $totalForeign = $totalForeignInc + $proposalForeign;
        $totalLocal = $totalLocalInc + $proposalLocal;

        // dd($totalOpeningLocal);
        if ($detailLabour || $appointedLabour) {
            $finishLabour = $detailLabour->qty + $appointedLabour;
        }

        // dd($totalOpeningLocal);
        $application_head = ApplicationHead::find($id);
        $application_details = $application_head->application_detail_labours;
        $labourDetail = ApplicationDetailLabour::where('applicationHead_id', $id)->first();
        $otherAttachment = ApplicationLabourOtherAttachment::where('labour_id', $labourDetail->id)->get();
        return view('labourDetail.labourShow', compact('application_head', 'application_details', 'finishLabour', 'proposalLocal', 'proposalForeign', 'totalLocalInc', 'totalForeignInc', 'totalForeign', 'totalLocal', 'permitList', 'otherAttachment'));
    }
    public function changeBusinessSystemShow($id){
        $amend = AppDetailChangeBusinessSystem::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->first();
        $history = ChangeBusinessSystemHistory::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        return view('amendments.item.changeBusinessSystemShow', compact('amend','history','attaches'));
    }
    public function businessSystemSendbackShow($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();
        return view('amendments.item.businessSystemSendbackShow', compact('application_head', 'id', 'attaches'));
    }
    // labour sendback
    public function labourSendBack($id)
    {
        $application_head = ApplicationHead::find($id);
        $sendback_attachments = null;
        if ($application_head->sendback_attachments) {
            $sendback_attachments = explode(',', $application_head->sendback_attachments);
        }
        $details = ApplicationDetailLabour::where('applicationHead_id', $id)
        ->where('status_id', '=', 0)
        ->get();
        // dd(count($details));

        return view('labourDetail.labourSendBack', compact('application_head', 'details', 'sendback_attachments'));
    }

    //labour sendback edit
    public function labourSendBackEdit($id)
    {
        $currencies = Currency::all();
        $detail = ApplicationDetailLabour::findOrFail($id);
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();
        $edubackgrounds = EducationBackground::all();
        $other_attachments = ApplicationLabourOtherAttachment::where('labour_id', $id)->get();
        $details = $detail->stay_duration;

        $appHeads = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('applicationType_id', 1)
            ->where('status_id', '!=', 9)
            ->get();
        $education = Education::where('labourDetail_id', $id);

        // return view('labourDetail.labourSendBackEdit', compact('detail', 'nationalities', 'positions', 'countries'));
        return view('labour.employeeForm', compact('detail', 'nationalities', 'positions', 'countries', 'appHeads', 'edubackgrounds', 'currencies', 'other_attachments', 'details'));
    }

    //labour send back update
    public function labourSendBackUpdate(Request $request, $id)
    {
        $allFiles = $request->allFiles();
        $o_key = ['attachments' ,'edit_attachments'];
        fileValidate($allFiles, $o_key);

        $labourDetail = ApplicationDetailLabour::find($id);
        // dd($labourDetail);

        $labourDetail->update([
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
            'country_id' => $request->country_id,
            'PassportIssueDate' => $request->issueDate,
            'PassportExpireDate' => $request->passportExpireDate,
            'ArrivalDate' => $request->arrivalDate,
            'StayExpireDate' => $request->stayExpireDate,
            // 'StayExtensionTime' => $request->stayExtentionTime,
            'StartWorkingDate' => $request->startWorkingDate,
            'EndWorkingDate' => $request->endWorkingDate,
            'position_id' => $request->position_id,
            'workInMyanmar' => $request->workInMyanmar,
            'PreviousCompanyName' => $request->previousCompanyName,
            'previous_position_id' => $request->previous_position_id,
            'salary' => $request->previousSalary,
            'previous_currency_id' => $request->previous_currency_id,
            'WorkDuration' => $request->workDuration,
            'Graduated' => $request->graduated,
            'position_detail' => $request->position_detail,
            'working_year' => $request->impyear,
            'working_month' => $request->impmonth,
            'visa_type' => $request->visa_type,
            'stay_duration' => $request->stayDuration,
            'entry' => $request->entry,
            'LocalAddress' => $request->localAddress,
            'ForeignAddress' => $request->foreignAddress,
        ]);

        // dd($labourDetail);

        // Clear all previous data
        Education::where('labourDetail_id', '=', $id)->delete();

        // Add new updated data
        foreach ($request->eduBackground as $key => $eduBackground) {
            Education::create([
                'labourDetail_id' => $labourDetail->id,
                'education_background_id' => $eduBackground,
                'degreeName' => $request->degreeName[$key],
                'major' => $request->major[$key],
                'certificateNo' => $request->certificateNo[$key],
                'InstitutionName' => $request->institutionName[$key],
                'StartDate' => $request->courseStartDate[$key],
                'EndDate' => $request->courseEndDate[$key],
                'certificateNumber' => $request->certificateNumber[$key],
            ]);
        }

        if ($request->hasFile('edit_attachments')) {
            foreach ($request->other_attach_id as $key => $attachmentId) {
                $otherAttachment = ApplicationLabourOtherAttachment::find($attachmentId);
                $file = $request->file("edit_attachments.$key");
                if ($file && $file->isValid()) {
                    $upload_path = storage_path('app/upload').'/other_attachment/';
                    $name = Str::random(40)."OtherAttachment[$key]".time().'.'.$file->getClientOriginalExtension();
                    $file->move($upload_path, $name);
                    $otherFile = '/other_attachment/'.$name;

                    if ($otherAttachment && file_exists(storage_path('app/upload').$otherAttachment->attachment)) {
                        @Storage::disk('upload')->delete($otherAttachment->attachment);
                    }

                    $otherAttachment->update([
                        'labour_id' => $labourDetail->id,
                        'title' => $request->edit_titles[$key],
                        'attachment' => $otherFile,
                        'attachmentSize' => number_format(File::size(storage_path('app/upload').$otherFile) / 1048576, 3).' MB',
                    ]);
                }
            }
        } elseif (!$request->hasFile('edit_attachments') && $request->has('edit_titles')) {
            foreach ($request->other_attach_id as $key => $attachmentId) {
                $otherAttachment = ApplicationLabourOtherAttachment::find($attachmentId);
                    $otherAttachment->update([
                        'labour_id' => $labourDetail->id,
                        'title' => $request->edit_titles[$key],
                    ]);
            }
        }
        if ($request->has('titles') && $request->has('attachments')) {
            foreach ($request->attachments as $index => $file) {
                if (!$file || !$request->titles[$index]) {
                    continue;
                }
                if ($file && $file->isValid()) {
                    $upload_path = storage_path('app/upload').'/other_attachment/';
                    $name = Str::random(40)."OtherAttachment[$index]".time().'.'.$file->getClientOriginalExtension();
                    $file->move($upload_path, $name);
                    $OtherAttachment = '/other_attachment/'.$name;

                    ApplicationLabourOtherAttachment::create([
                        'labour_id' => $labourDetail->id,
                        'title' => $request->titles[$index],
                        'attachment' => $OtherAttachment,
                        'attachmentSize' => number_format(File::size(storage_path('app/upload').$OtherAttachment) / 1048576, 3).' MB',
                    ]);
                }
            }
        }

        if ($request->hasfile('passport_attach')) {
            $filePath1 = $labourDetail->PassportCopyAttach;
            @Storage::disk('upload')->delete($filePath1);

            $file1 = $request->file('passport_attach');
            $upload_path1 = storage_path('app/upload').'/apply_labour_attach/';
            $name1 = Str::random(40).'PassportCopyAttach'.time().'.'.$file1->getClientOriginalExtension();
            $file1->move($upload_path1, $name1);
            $passport = '/apply_labour_attach/'.$name1;
        } else {
            $passport = $request->oldPassport;
        }

        if ($request->hasfile('certificate_attach')) {
            $filePath2 = $labourDetail->CertificateAttach;
            @Storage::disk('upload')->delete($filePath2);

            $file2 = $request->file('certificate_attach');
            $upload_path2 = storage_path('app/upload').'/apply_labour_attach/';
            $name2 = Str::random(40).'CertificateAttach'.time().'.'.$file2->getClientOriginalExtension();
            $file2->move($upload_path2, $name2);
            $certificate = '/apply_labour_attach/'.$name2;
        } else {
            $certificate = $request->oldCertificate;
        }

        if ($request->hasfile('notry_attach')) {
            $filePath3 = $labourDetail->NotryAttach;
            @Storage::disk('upload')->delete($filePath3);

            $file3 = $request->file('notry_attach');
            $upload_path3 = storage_path('app/upload').'/apply_labour_attach/';
            $name3 = Str::random(40).'NotryAttach'.time().'.'.$file3->getClientOriginalExtension();
            $file3->move($upload_path3, $name3);
            $notry = '/apply_labour_attach/'.$name3;
        } else {
            $notry = $request->oldNotry;
        }

        if ($request->hasfile('labourPhoto_attach')) {
            $filePath4 = $labourDetail->LabourPhotoAttach;
            @Storage::disk('upload')->delete($filePath4);

            $file4 = $request->file('labourPhoto_attach');
            $upload_path4 = storage_path('app/upload').'/apply_labour_attach/';
            $name4 = Str::random(40).'LabourPhotoAttach'.time().'.'.$file4->getClientOriginalExtension();
            $file4->move($upload_path4, $name4);
            $labourPhoto = '/apply_labour_attach/'.$name4;
        } else {
            $labourPhoto = $request->oldLabourPhoto;
        }

        if ($request->hasfile('company_agreement')) {
            $filePath5 = $labourDetail->CompanyAgreementAttach;
            @Storage::disk('upload')->delete($filePath5);

            $file5 = $request->file('company_agreement');
            $upload_path5 = storage_path('app/upload').'/apply_labour_attach/';
            $name5 = Str::random(40).'CompanyAgreementAttach'.time().'.'.$file5->getClientOriginalExtension();
            $file5->move($upload_path5, $name5);
            $agreement = '/apply_labour_attach/'.$name5;
        } else {
            $agreement = $request->oldCompanyAgreement;
        }

        if ($request->hasfile('PledgeAllegiance')) {
            $filePath6 = $labourDetail->PledgeAllegianceAttach;
            @Storage::disk('upload')->delete($filePath6);

            $file6 = $request->file('PledgeAllegiance');
            $upload_path6 = storage_path('app/upload').'/pledge_of_allegiance_attach/';
            $name6 = Str::random(40).'PledgeAllegianceAttach'.time().'.'.$file6->getClientOriginalExtension();
            $file6->move($upload_path6, $name6);
            $PledgeAllegiance = '/pledge_of_allegiance_attach/'.$name6;
        } else {
            $PledgeAllegiance = $request->oldPledgeAllegiance;
        }

        if ($request->hasfile('TaxReturns')) {
            $filePath7 = $labourDetail->TaxReturnsAttach;
            @Storage::disk('upload')->delete($filePath7);

            $file7 = $request->file('TaxReturns');
            $upload_path7 = storage_path('app/upload').'/tax_returns_attach/';
            $name7 = Str::random(40).'TaxReturnsAttach'.time().'.'.$file7->getClientOriginalExtension();
            $file7->move($upload_path7, $name7);
            $TaxReturns = '/tax_returns_attach/'.$name7;
        } else {
            $TaxReturns = $request->oldTaxReturns;
        }

        // if ($request->hasfile('LastQuarter')) {
        //     $filePath8 = $labourDetail->LastQuarterlyReportAttach;
        //     @Storage::disk('upload')->delete($filePath8);

        //     $file8 = $request->file('LastQuarter');
        //     $upload_path8 = storage_path('app/upload').'/last_quarter_attach/';
        //     $name8 = Str::random(40).'LastQuarterlyReportAttach'.time().'.'.$file8->getClientOriginalExtension();
        //     $file8->move($upload_path8, $name8);
        //     $LastQuarterlyReport = '/last_quarter_attach/'.$name8;
        // } else {
        //     $LastQuarterlyReport = $request->oldLastQuarterlyReport;
        // }

        // if ($request->hasfile('CompanyExtract')) {
        //     $filePath9 = $labourDetail->CompanyExtractAttach;
        //     @Storage::disk('upload')->delete($filePath9);

        //     $file9 = $request->file('CompanyExtract');
        //     $upload_path9 = storage_path('app/upload').'/company_extract_attach/';
        //     $name9 = Str::random(40).'CompanyExtractAttach'.time().'.'.$file9->getClientOriginalExtension();
        //     $file9->move($upload_path9, $name9);
        //     $CompanyExtract = '/company_extract_attach/'.$name9;
        // } else {
        //     $CompanyExtract = $request->oldCompanyExtract;
        // }

        if ($request->hasfile('cv_form')) {
            $filePath10 = $labourDetail->cvFormAtt;
            @Storage::disk('upload')->delete($filePath10);

            $file10 = $request->file('cv_form');
            $upload_path10 = storage_path('app/upload').'/cv_form_attach/';
            $name10 = Str::random(40).'CvFormAtt'.time().'.'.$file10->getClientOriginalExtension();
            $file10->move($upload_path10, $name10);
            $cvForm = '/cv_form_attach/'.$name10;
        } else {
            $cvForm = $request->oldCvForm;
        }
        if ($request->hasFile('receipt')) {
            // dd($request->hasFile('receipt'));
            $receipt = $labourDetail->receipt;
            @Storage::disk('upload')->delete($receipt);

            $upload_path11 = storage_path('app/upload').'/receipt/';
            $file11 = $request->file('receipt');
            $name11 = Str::random(40).'Receipt'.time().'.'.$file11->getClientOriginalExtension();
            $file11->move($upload_path11, $name11);
            $receipt = '/receipt/'.$name11;
        } else {
            $receipt = $labourDetail->receipt;
        }

        if ($request->hasFile('form_12a')) {
            $form_12a = $labourDetail->form_12a;
            @Storage::disk('upload')->delete($form_12a);

            $upload_path12 = storage_path('app/upload').'/form_twelvea/';
            $file12 = $request->file('form_12a');
            $name12 = Str::random(40).'Form12A'.time().'.'.$file12->getClientOriginalExtension();
            $file12->move($upload_path12, $name12);
            $form_12a = '/form_twelvea/'.$name12;
        } else {
            $form_12a = $labourDetail->form_12a;
        }
        $passportSize = number_format(File::size(storage_path('app/upload').$passport) / 1048576, 3).' MB';
        $certificateSize = number_format(File::size(storage_path('app/upload').$certificate) / 1048576, 3).' MB';
        $notrySize = number_format(File::size(storage_path('app/upload').$notry) / 1048576, 3).' MB';
        $labourPhotoSize = number_format(File::size(storage_path('app/upload').$labourPhoto) / 1048576, 3).' MB';
        $agreementSize = number_format(File::size(storage_path('app/upload').$agreement) / 1048576, 3).' MB';
        $PledgeAllegianceFileSize = number_format(File::size(storage_path('app/upload').$PledgeAllegiance) / 1048576, 3).' MB';
        $TaxReturnsFileSize = number_format(File::size(storage_path('app/upload').$TaxReturns) / 1048576, 3).' MB';
        // $LastQuarterlyReportFileSize = number_format(File::size(storage_path('app/upload').$LastQuarterlyReport) / 1048576, 3).' MB';
        // $CompanyExtractFileSize = number_format(File::size(storage_path('app/upload').$CompanyExtract) / 1048576, 3).' MB';
        $cvFormFileSize = number_format(File::size(storage_path('app/upload').$cvForm) / 1048576, 3).' MB';
        $receiptFileSize = number_format(File::size(storage_path('app/upload').$receipt) / 1048576, 3).' MB';
        $form_12aFileSize = number_format(File::size(storage_path('app/upload').$form_12a) / 1048576, 3).' MB';

        if ($request->hasfile('appointed_letter')) {
            $appointed_letter = $labourDetail->MICPermitAttach;
            @Storage::disk('upload')->delete($appointed_letter);

            $file3 = $request->file('appointed_letter');
            $upload_path3 = storage_path('app/upload').'/apply_labour_attach/';
            $name3 = Str::random(40).'AppointedAttach'.time().'.'.$file3->getClientOriginalExtension();
            $file3->move($upload_path3, $name3);
            $appointed_letter = '/apply_labour_attach/'.$name3;
        } else {
            $appointed_letter = $request->oldPermit;
        }

        if ($request->hasfile('resigned_letter')) {
            $resigned_letter = $labourDetail->CompanyResignAttach;
            @Storage::disk('upload')->delete($resigned_letter);

            $file5 = $request->file('resigned_letter');
            $upload_path5 = storage_path('app/upload').'/apply_labour_attach/';
            $name5 = Str::random(40).'CompanyResignAttach'.time().'.'.$file5->getClientOriginalExtension();
            $file5->move($upload_path5, $name5);
            $resigned_letter = '/apply_labour_attach/'.$name5;
        } else {
            $resigned_letter = $request->oldResign;
        }

        $appointed_letterSize = number_format(File::size(storage_path('app/upload').$appointed_letter) / 1048576, 3).' MB';
        $resigned_letterSize = number_format(File::size(storage_path('app/upload').$resigned_letter) / 1048576, 3).' MB';

        $labourDetail->update([
            'PassportCopyAttach' => $passport,
            'PassportCopyFileSize' => $passportSize,
            'CertificateAttach' => $certificate,
            'CertificateFileSize' => $certificateSize,
            'NotryAttach' => $notry,
            'NotryFileSize' => $notrySize,
            'LabourPhotoAttach' => $labourPhoto,
            'LabourPhotoFileSize' => $labourPhotoSize,
            'CompanyAgreementAttach' => $agreement,
            'CompanyAgreementFileSize' => $agreementSize,
            'PledgeAllegianceAttach' => $PledgeAllegiance,
            'PledgeAllegianceFileSize' => $PledgeAllegianceFileSize,
            'TaxReturnsAttach' => $TaxReturns,
            'TaxReturnsFileSize' => $TaxReturnsFileSize,
            // 'LastQuarterlyReportAttach' => $LastQuarterlyReport,
            // 'LastQuarterlyReportFileSize' => $LastQuarterlyReportFileSize,
            'MICPermitAttach' => $appointed_letter,
            'MICPermitFileSize' => $appointed_letterSize,
            'CompanyResignAttach' => $resigned_letter,
            'CompanyResignFileSize' => $resigned_letterSize,
            // 'CompanyExtractAttach' => $CompanyExtract,
            // 'CompanyExtractFileSize' => $CompanyExtractFileSize,
            'cvFormAtt' => $cvForm,
            'cvFormFilesize' => $cvFormFileSize,
            'receipt' => $receipt,
            'receiptFileSize' => $receiptFileSize,
            'form_12a' => $form_12a,
            'form12aFileSize' => $form_12aFileSize,
        ]);

        Alert::success('Congrats', 'You\'ve Successfully Updated.');

        $id = $labourDetail->application_head->id;

        return redirect()->route('labourSendBack', ['id' => $id]);
    }

    // labour sendback delete
    public function labourSendBackDelete($id)
    {
        //dd($id);
        $labourDetail = ApplicationDetailLabour::findOrFail($id);

        $passport = $labourDetail->PassportCopyAttach;
        @Storage::disk('upload')->delete($passport);

        $cerficate = $labourDetail->CertificateAttach;
        @Storage::disk('upload')->delete($cerficate);

        $notry = $labourDetail->NotryAttach;
        @Storage::disk('upload')->delete($notry);

        $pledgeAllegiance = $labourDetail->PledgeAllegianceAttach;
        @Storage::disk('upload')->delete($pledgeAllegiance);

        $taxReturns = $labourDetail->TaxReturnsAttach;
        @Storage::disk('upload')->delete($taxReturns);

        $lastQuarter = $labourDetail->LastQuarterlyReportAttach;
        @Storage::disk('upload')->delete($lastQuarter);

        $companyExtract = $labourDetail->CompanyExtractAttach;
        @Storage::disk('upload')->delete($companyExtract);

        $cvForm = $labourDetail->cvFormAtt;
        @Storage::disk('upload')->delete($cvForm);

        $labourPhoto = $labourDetail->LabourPhotoAttach;
        @Storage::disk('upload')->delete($labourPhoto);

        $appointed_letter = $labourDetail->MICPermitAttach;
        @Storage::disk('upload')->delete($appointed_letter);

        $resigned_letter = $labourDetail->CompanyResignAttach;
        @Storage::disk('upload')->delete($resigned_letter);

        $receipt = $labourDetail->receipt;
        @Storage::disk('upload')->delete($receipt);

        $current_appointed_labour = $labourDetail->CurrentAppointedLabourLocal;
        @Storage::disk('upload')->delete($current_appointed_labour);

        $agree = $labourDetail->CompanyAgreementAttach;
        @Storage::disk('upload')->delete($agree);

        if ($labourDetail->other_attachment) {
            foreach ($labourDetail->other_attachment as $other) {
                $attachmentPath = $other->attachment;
                @Storage::disk('upload')->delete($attachmentPath);
            }
            $labourDetail->other_attachment()->delete();
        }

        DB::table('education')->where('labourDetail_id', '=', $id)->delete();
        DB::table('application_detail_labours')->where('id', '=', $id)->delete();

        Alert::success('Congrats', 'You\'ve Successfully Deleted.');

        return redirect()->back();
    }

    // labour sendback reapply all form
    public function labourIncreaseSendBackReapply($id, Request $request)
    {
        // dd($request);

        $application_head = ApplicationHead::find($id);

        LabourIncreaseReason::create([
            'applicationHead_id' => $application_head->id,
            'reason' => $application_head->increase_attachment->reason,
        ]);
        $times = $application_head->InvestorApplyTimes;
        $apply_times = $times + 1;
        // dd($request->reason);
        LabourIncreaseAttachment::where('applicationHead_id', $application_head->id)
            ->update(['reason' => $request->reason]);
        // dd($gg);
        $application_head->update([
            'status_id' => 10,
            'InvestorApplyTimes' => $apply_times,
            'FinalApplyDate' => now(),
        ]);

        Alert::success('Congrats', 'You\'ve Successfully ReApplied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    // labour sendback reapply all form
    public function labourSendBackReapply($id)
    {
        $application_head = ApplicationHead::find($id);

        $labourDetail = ApplicationDetailLabour::where('applicationHead_id', $id)
            ->where('status_id', 0);

        // updated status in labour detail
        $labourDetail->update(['status_id' => 1]);

        $times = $application_head->InvestorApplyTimes;
        $apply_times = $times + 1;

        $application_head->update([
            'status_id' => 10,
            'InvestorApplyTimes' => $apply_times,
            'FinalApplyDate' => now(),
        ]);

        Alert::success('Congrats', 'You\'ve Successfully ReApplied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    // investor application attachment
    public function appInvestorAttach($id)
    {
        $detail = ApplicationDetailLabour::find($id);

        return view('labourDetail.appLabourAttach', compact('detail'));
    }

    public function profile(Request $request)
    {
        return view('profile');
    }

    public function proposal(Request $request)
    {
        return view('applyform');
    }

    public function labourIncreaseShow($id)
    {
        $application_head = ApplicationHead::find($id);
        //total new emp local and foriegn
        $foreignIncreaseNow = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', $id)
            ->where('appIncrese.labourType_id', 1)
            ->groupBy('appIncrese.labourType_id')
            ->first();
        $localIncreaseNow = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', $id)
            ->where('appIncrese.labourType_id', 2)
            ->groupBy('appIncrese.labourType_id')
            ->first();

        if ($localIncreaseNow == null) {
            $localIncreaseNow = 0;
        } else {
            $localIncreaseNow = $localIncreaseNow->qty;
        }

        if ($foreignIncreaseNow == null) {
            $foreignIncreaseNow = 0;
        } else {
            $foreignIncreaseNow = $foreignIncreaseNow->qty;
        }
        // dd($foreignIncreaseNow);
        //labour_increase_openings
        $foreign = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 1)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();
        // dd($foreign);
        //labour_increase_openings
        $local = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 2)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();

        $proposalLocal = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 2)
            ->groupBy('labourType_id')->first();

        $proposalForeign = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 1)
            ->groupBy('labourType_id')->first();
        // dd($proposalForeign) ;
        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', '<', $application_head->id)
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appIncrese.labourType_id', 1)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', '<', $application_head->id)
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appIncrese.labourType_id', 2)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();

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

        if ($proposalLocal != null) {
            $proposalLocal = $proposalLocal->qty;
        } else {
            $proposalLocal = 0;
        }
        if ($proposalForeign != null) {
            $proposalForeign = $proposalForeign->qty;
        } else {
            $proposalForeign = 0;
        }

        if ($foreign != null) {
            $foreign = $foreign->qty;
        } else {
            $foreign = 0;
        }
        if ($local != null) {
            $local = $local->qty;
        } else {
            $local = 0;
        }
        if ($labourIncreaseForeign != null) {
            $labourIncreaseForeign = $labourIncreaseForeign->qty;
        } else {
            $labourIncreaseForeign = 0;
        }
        if ($labourIncreaseLocal != null) {
            $labourIncreaseLocal = $labourIncreaseLocal->qty;
        } else {
            $labourIncreaseLocal = 0;
        }
        $totalLocalInc = $local + $labourIncreaseLocal;
        $totalForeignInc = $foreign + $labourIncreaseForeign;
        $totalForeign = $totalForeignInc + $foreignIncreaseNow + $proposalForeign;
        $totalLocal = $totalLocalInc + $localIncreaseNow + $proposalLocal;
        $local_foreign_quantities = ApplicationDetailLabourIncrease::where('applicationHead_id', $application_head->id)->select('position_id')
        ->selectRaw('SUM(CASE WHEN labourType_id = 1 THEN quantity ELSE 0 END) AS foreign_quantity')
        ->selectRaw('SUM(CASE WHEN labourType_id = 2 THEN quantity ELSE 0 END) AS local_quantity')
        ->with('position')
        ->groupBy('position_id')
        ->get();
        return view('labourDetail.labourIncreaseShow', compact('application_head', 'totalForeignInc', 'totalLocalInc', 'foreignIncreaseNow', 'localIncreaseNow', 'finishLabour', 'labourIncreaseForeign', 'labourIncreaseLocal', 'totalForeign', 'totalLocal', 'proposalLocal', 'proposalForeign', 'local_foreign_quantities'));
    }

    public function labourIncreaseSendback($id)
    {
        $application_head = ApplicationHead::find($id);
        $foreignIncreaseNow = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', $id)
            ->where('appIncrese.labourType_id', 1)
            ->groupBy('appIncrese.labourType_id')
            ->first();
        $localIncreaseNow = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', $id)
            ->where('appIncrese.labourType_id', 2)
            ->groupBy('appIncrese.labourType_id')
            ->first();

        if ($localIncreaseNow == null) {
            $localIncreaseNow = 0;
        } else {
            $localIncreaseNow = $localIncreaseNow->qty;
        }

        if ($foreignIncreaseNow == null) {
            $foreignIncreaseNow = 0;
        } else {
            $foreignIncreaseNow = $foreignIncreaseNow->qty;
        }
        // dd($foreignIncreaseNow);
        //labour_increase_openings
        $foreign = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 1)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();
        // dd($foreign);
        //labour_increase_openings
        $local = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 2)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();
        $proposalLocal = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 2)
            ->groupBy('labourType_id')->first();

        $proposalForeign = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 1)
            ->groupBy('labourType_id')->first();
        // dd($proposalForeign) ;
        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', '<', $application_head->id)
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appIncrese.labourType_id', 1)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', '<', $application_head->id)
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appIncrese.labourType_id', 2)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();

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

        if ($proposalLocal != null) {
            $proposalLocal = $proposalLocal->qty;
        } else {
            $proposalLocal = 0;
        }
        if ($proposalForeign != null) {
            $proposalForeign = $proposalForeign->qty;
        } else {
            $proposalForeign = 0;
        }

        if ($foreign != null) {
            $foreign = $foreign->qty;
        } else {
            $foreign = 0;
        }
        if ($local != null) {
            $local = $local->qty;
        } else {
            $local = 0;
        }
        if ($labourIncreaseForeign != null) {
            $labourIncreaseForeign = $labourIncreaseForeign->qty;
        } else {
            $labourIncreaseForeign = 0;
        }
        if ($labourIncreaseLocal != null) {
            $labourIncreaseLocal = $labourIncreaseLocal->qty;
        } else {
            $labourIncreaseLocal = 0;
        }
        $totalLocalInc = $local + $labourIncreaseLocal;
        $totalForeignInc = $foreign + $labourIncreaseForeign;
        $totalForeign = $totalForeignInc + $foreignIncreaseNow + $proposalForeign;
        $totalLocal = $totalLocalInc + $localIncreaseNow + $proposalLocal;
        $labourType = LabourType::All();
        $position = Position::All();
        return view('labourDetail.labourIncreaseSendBack', compact('application_head', 'totalForeignInc', 'totalLocalInc', 'foreignIncreaseNow', 'localIncreaseNow', 'finishLabour', 'labourIncreaseForeign', 'labourIncreaseLocal', 'totalForeign', 'totalLocal', 'proposalLocal', 'proposalForeign', 'labourType', 'position'));
    }

    public function labourIncreaseApprove($id)
    {
        // dd($id);
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $app_labourInc = $application_head->app_detail_labour_increases;
        $application_head = ApplicationHead::find($id);
        $foreignIncreaseNow = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', $id)
            ->where('appIncrese.labourType_id', 1)
            ->groupBy('appIncrese.labourType_id')
            ->first();
        $localIncreaseNow = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', $id)
            ->where('appIncrese.labourType_id', 2)
            ->groupBy('appIncrese.labourType_id')
            ->first();

        if ($localIncreaseNow == null) {
            $localIncreaseNow = 0;
        } else {
            $localIncreaseNow = $localIncreaseNow->qty;
        }

        if ($foreignIncreaseNow == null) {
            $foreignIncreaseNow = 0;
        } else {
            $foreignIncreaseNow = $foreignIncreaseNow->qty;
        }
        // dd($foreignIncreaseNow);
        //labour_increase_openings
        $foreign = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 1)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();
        // dd($foreign);
        //labour_increase_openings
        $local = DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id', $application_head->profile_id)
            ->where('labourType_id', 2)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();
        $proposalLocal = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 2)
            ->groupBy('labourType_id')->first();

        $proposalForeign = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 1)
            ->groupBy('labourType_id')->first();
        // dd($proposalForeign) ;
        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', '<', $application_head->id)
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appIncrese.labourType_id', 1)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.id', '<', $application_head->id)
            ->where('appHead.user_id', $application_head->user_id)
            ->where('appIncrese.labourType_id', 2)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();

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

        if ($proposalLocal != null) {
            $proposalLocal = $proposalLocal->qty;
        } else {
            $proposalLocal = 0;
        }
        if ($proposalForeign != null) {
            $proposalForeign = $proposalForeign->qty;
        } else {
            $proposalForeign = 0;
        }

        if ($foreign != null) {
            $foreign = $foreign->qty;
        } else {
            $foreign = 0;
        }
        if ($local != null) {
            $local = $local->qty;
        } else {
            $local = 0;
        }
        if ($labourIncreaseForeign != null) {
            $labourIncreaseForeign = $labourIncreaseForeign->qty;
        } else {
            $labourIncreaseForeign = 0;
        }
        if ($labourIncreaseLocal != null) {
            $labourIncreaseLocal = $labourIncreaseLocal->qty;
        } else {
            $labourIncreaseLocal = 0;
        }
        $totalLocalInc = $local + $labourIncreaseLocal;
        $totalForeignInc = $foreign + $labourIncreaseForeign;
        $totalForeign = $totalForeignInc + $foreignIncreaseNow + $proposalForeign;
        $totalLocal = $totalLocalInc + $localIncreaseNow + $proposalLocal;
        $micInfo = MICInformation::first();

        return view('labourDetail.labourIncreaseReplyLetter', compact('app_labourInc', 'application_head', 'letter_head', 'totalForeignInc', 'totalLocalInc', 'foreignIncreaseNow', 'localIncreaseNow', 'finishLabour', 'labourIncreaseForeign', 'labourIncreaseLocal', 'totalForeign', 'totalLocal', 'proposalLocal', 'proposalForeign', 'micInfo'));
    }
    public function labourIncreaseSendbackEdit($id){
        $increaseLabour = ApplicationDetailLabourIncrease::find($id);
        if ($increaseLabour) {
            return response()->json([
                'increaseLabour' => $increaseLabour,
            ]);
        }
    }
    public function labourIncreaseSendBackUpdate(Request $request)
    {
        $increaseLabour = ApplicationDetailLabourIncrease::findOrFail($request->editId);
        $increaseLabour->update([
            'labourType_id' => $request->labourtype,
            'position_id' => $request->position,
            'quantity' => $request->qty,
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Updated.');

        return redirect()->back();
    }
    public function labourIncreaseSendbackDestroy($id){
        $labourIncrease = ApplicationDetailLabourIncrease::find($id);
        $labourIncrease->delete();
        Alert::success('Congrats', 'You\'ve Successfully Deleted.');

        return redirect()->back();
    }
    // machine form 6 show for inprocess
    public function machineForm6Show($id)
    {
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
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();

        return view('machine.itemForm6Show', compact('machineItems', 'buildingItems', 'item_attaches', 'item_data'));
    }

    // machine form 6 approve display
    public function machineForm6ReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $machineItems = ApprovedProposalMachine::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', '=', $id)
            ->where('IsTaxExempted', '=', 1)
            ->where('itemType_id', '=', 1)
            ->where('machineType_id', '=', 1)
            ->get();

        $buildingItems = ApprovedProposalMachine::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', '=', $id)
            ->where('IsTaxExempted', '=', 1)
            ->where('itemType_id', '=', 1)
            ->where('machineType_id', '=', 2)
            ->get();

        $taxexempted = DB::table('approved_proposal_machines as am')
            ->select(DB::raw('COUNT(*) as count, SUM(am.TotalPrice) as amount'))
            ->where('am.applicationHead_id', '=', $id)
            ->where('am.IsTaxExempted', '=', 1)
            ->where('am.itemType_id', '=', 1)
            ->get();

        $tax = DB::table('approved_proposal_machines as am')
            ->select(DB::raw('COUNT(*) as count, SUM(am.TotalPrice) as amount'))
            ->where('am.applicationHead_id', '=', $id)
            ->where('am.IsTaxExempted', '=', 0)
            ->where('am.itemType_id', '=', 1)
            ->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();

        return view('machine.itemForm6ReplyLetter', compact('application_head', 'letter_head', 'machineItems', 'buildingItems', 'taxexempted', 'tax', 'receiver', 'micInfo'));
    }

    // machine form 6 send back display
    public function machineForm6SendBackShow($id)
    {
        $attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('machine.itemForm6SendBackShow', compact('id', 'attaches'));
    }

    // machine Invoice show for inprocess
    public function machineInvoiceShow($id)
    {
        $application_head = ApplicationHead::find($id);

        $machineItems = DB::table('application_detail_machines as ad')
            ->join('approved_proposal_machines as am', 'ad.proposal_machine_id', '=', 'am.id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'sec_hs_code_gps.code', 'am.Unit', 'am.UnitPrice', 'am.Qty', 'am.TotalPrice', 'countries.CountryName')
            ->where('ad.applicationHead_id', $id)
            ->where('am.machineType_id', 1)
            ->get();

        $buildingItems = DB::table('application_detail_machines as ad')
            ->join('approved_proposal_machines as am', 'ad.proposal_machine_id', '=', 'am.id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'sec_hs_code_gps.code', 'am.Unit', 'am.UnitPrice', 'am.Qty', 'am.TotalPrice', 'countries.CountryName')
            ->where('ad.applicationHead_id', $id)
            ->where('am.machineType_id', 2)
            ->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();

        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();

        return view('machine.itemInvoiceShow', compact('machineItems', 'buildingItems', 'item_attaches', 'application_head', 'invoices', 'micLetters'));
    }

    // machine invoice show for sendback
    public function machineInvoiceSendBackShow($id)
    {
        $item_attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('machine.itemInvoiceSendBackShow', compact('id', 'item_attaches', 'invoices', 'micLetters'));
    }

    // machine invoice approve display
    public function machineInvoiceReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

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

        $amount = DB::table('application_detail_machines as ad')
            ->select(DB::raw('SUM(ad.ImportAmount) as total'))
            ->where('applicationHead_id', $id)
            ->get();
        $amount = $amount[0]->total;
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micInfo = MICInformation::first();

        return view('machine.itemInvoiceReplyLetter', compact('application_head', 'letter_head', 'machineItems', 'buildingItems', 'amount', 'invoices', 'micLetters', 'receiver', 'micInfo'));
    }

    // raw form 6 show for inprocess
    public function rawForm6Show($id)
    {
        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)
            ->where('IsActive', '!=', 0)
            ->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $products = AppDetailAnnualRawProduct::where('applicationHead_id', $id)
            ->where('IsActive', '!=', 0)->get();

        return view('machine.itemForm6Show', compact('raws', 'item_attaches', 'item_data', 'products'));
    }

    // annual raw form 6 approve display
    public function rawForm6ReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();

        $taxexempted = DB::table('application_detail_annual_raw_form6s')
            ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
            ->where('IsTaxExemptedCO', '=', 1)
            ->where('applicationHead_id', '=', $id)
            ->get();
        $micInfo = MICInformation::first();

        return view('machine.itemForm6ReplyLetter', compact('application_head', 'letter_head', 'raws', 'taxexempted', 'micInfo'));
    }

    // annual raw form 6 send back(tax exempted) display
    public function rawForm6SendBackShow($id)
    {
        $attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('machine.itemForm6SendBackShow', compact('id', 'attaches'));
    }

    // annual raw with tax
    public function annualRawTaxShow($id)
    {
        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)
            ->where('IsActive', '!=', 0)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $products = AppDetailAnnualRawProduct::where('applicationHead_id', $id)
            ->where('IsActive', '!=', 0)->get();

        return view('machine.itemForm6Show', compact('raws', 'item_attaches', 'item_data', 'products'));
    }

    // annual raw tax approve display
    public function anRawTaxReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();

        $tax = DB::table('application_detail_annual_raw_form6s')
            ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
            ->where('IsTaxExemptedCO', '=', 0)
            ->where('applicationHead_id', '=', $id)
            ->get();

        return view('machine.itemTaxReplyLetter', compact('application_head', 'letter_head', 'raws', 'tax', 'micInfo'));
    }

    // raw inovice show for inprocess
    public function rawInvoiceShow($id)
    {
        $application_head = ApplicationHead::find($id);

        $raws = DB::table('application_detail_raws as ad')
            ->join('application_detail_annual_raw_form6s as am', 'ad.proposal_raw_id', '=', 'am.id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'sec_hs_code_gps.code', 'am.Unit', 'am.UnitPrice', 'am.Qty', 'am.TotalPrice', 'countries.CountryName')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();

        return view('machine.itemInvoiceShow', compact('raws', 'item_attaches', 'application_head', 'invoices', 'micLetters'));
    }

    // raw invoice show for sendback
    public function rawInvoiceSendBackShow($id)
    {
        $item_attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('machine.itemInvoiceSendBackShow', compact('id', 'item_attaches', 'invoices', 'micLetters'));
    }

    public function rawInvoiceReapply(Request $request)
    {
        $application_head = ApplicationHead::find($request->applicationHead_id);
        $user_id = Auth::user()->id;
        $year = $application_head->Year;

        $raws = ApplicationDetailRaw::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0)->get();

        $item_attaches = ItemAttach::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0)->first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0)->get();

        foreach ($raws as $raw) {
            if ($request->item[$raw->id] == $raw->id) {
                $raw->update([
                    'ImportQty' => $request->qty[$raw->id],
                    'ImportPrice' => $request->unitPrice[$raw->id],
                    'ImportAmount' => $request->qty[$raw->id] * $request->unitPrice[$raw->id],
                ]);
            }
        }

        $balanceTotal = 0;
        $invoiceTotal = 0;
        $returnedTotal = 0;

        // balance total (from previous reapply raw)
        // ခွင့်ပြုပြီး
        $invoice = DB::table('application_detail_raws as ad')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ad.proposal_raw_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->where('ah.status_id', '!=', 8)
            ->where('am.IsTaxExempted', 1)
            ->select(DB::raw('SUM(ad.ImportAmount) as total'))
            ->where('ad.user_id', '=', $user_id)
            ->where('ah.Year', $year)
            ->where('am.IsActive', '!=', 0)
            ->get();
        $invoiceTotal = $invoice[0]->total;

        // ပြန်အပ်ပြီး (tax exempt)
        $returnRaws = DB::table('application_detail_return_raws as ar')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
            ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
            ->where('am.IsTaxExempted', 1)
            ->where('ah.status_id', 9)
            ->select(DB::raw('SUM(ReturnAmount) as total'))
            ->where('ar.user_id', '=', $user_id)
            ->where('ah.Year', $year)
            ->where('am.IsActive', '!=', 0)
            ->get();
        $returnedTotal = $returnRaws[0]->total;

        // substract return amount from appproved invoice amount
        $balanceTotal = $invoiceTotal - $returnedTotal;

        $proposaltotal = ProposalAmount::where('user_id', $user_id) // year အလိုက် amount
            ->where('Year', $year)
            ->get();
        $proposaltotal = $proposaltotal[0]->TaxExemptedRaw;

        $balanceTotal = (float) $balanceTotal;

        if (abs($balanceTotal) > abs($proposaltotal)) {
            return redirect()->back()->with('error', 'Your Imported total amount must not be greater than total amount in Proposal!');
        } else {
            $raws = ApplicationDetailRaw::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0);

            $raws->update([
                'status_id' => 1,
            ]);

            // invoice
            foreach ($invoices as $val) {
                $file = public_path().$val->InvoiceAttach;
                $contract = public_path().$val->SaleContractAttach;
                File::delete($file);
                File::delete($contract);

                $attach = $request->file('invoice'.$val->id.'');
                $upload_path = public_path().'/item_attach/';
                $name = Str::random(40).'ItemAttach'.time().'.'.$attach->getClientOriginalExtension();
                $attach->move($upload_path, $name);
                $fileAttach = '/item_attach/'.$name;
                $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

                $contract = $request->file('contract'.$val->id.'');
                $upload_path = public_path().'/item_attach/';
                $name = Str::random(40).'SaleContract'.time().'.'.$contract->getClientOriginalExtension();
                $contract->move($upload_path, $name);
                $filecontract = '/item_attach/'.$name;
                $filecontractSize = number_format(File::size(public_path($filecontract)) / 1048576, 3).' MB';

                $val->update([
                    'InvoiceAttach' => $fileAttach,
                    'InvoiceFileSize' => $fileattachSize,
                    'SaleContractAttach' => $filecontract,
                    'SaleContractFileSize' => $filecontractSize,
                    'status_id' => 1,
                ]);
            }
            foreach ($micLetters as $att) {
                $file = public_path().$att->LetterAttach;
                File::delete($file);

                $attach = $request->file('letter'.$att->id.'');
                $upload_path = public_path().'/item_attach/';
                $name = Str::random(40).'permit'.time().'.'.$attach->getClientOriginalExtension();
                $attach->move($upload_path, $name);
                $fileAttach = '/item_attach/'.$name;

                $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

                $att->update([
                    'LetterAttach' => $fileAttach,
                    'LetterFileSize' => $fileattachSize,
                    'status_id' => 1,
                ]);
            }
            foreach ($item_attaches as $att) {
                $file = public_path().$att->path;
                File::delete($file);

                $attach = $request->file('attach'.$att->id.'');
                $upload_path = public_path().'/item_attach/';
                $name = Str::random(40).'ItemAttach'.time().'.'.$attach->getClientOriginalExtension();
                $attach->move($upload_path, $name);
                $fileAttach = '/item_attach/'.$name;

                $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

                $att->update([
                    'path' => $fileAttach,
                    'FileSize' => $fileattachSize,
                    'status_id' => 1,
                ]);
            }

            // update permit
            $item_data = ApplyItemData::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0);
            if ($item_data->count() != 0) {
                $item_data->update([
                    'PermitNo' => $request->permitNo,
                    'PermitDate' => $request->permitDate,
                    'status_id' => 1,
                ]);
            }
            $times = $application_head->InvestorApplyTimes;
            $apply_times = $times + 1;

            $application_head->update([
                'status_id' => 10,
                'InvestorApplyTimes' => $apply_times,
                'FinalApplyDate' => now(),
            ]);

            Alert::success('Congrats', 'You\'ve Successfully ReApplied. Please Wait for Approval.');

            return redirect()->route('home');
        }
    }

    // raw invoice approve display (tax exemption)
    public function rawInvoiceReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();

        $raws = DB::table('application_detail_raws as ad')
            ->join('application_detail_annual_raw_form6s as am', 'ad.proposal_raw_id', '=', 'am.id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'am.Unit', 'sec_hs_code_gps.code', 'countries.CountryName')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $amount = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ad.ImportAmount) as total'))
            ->where('applicationHead_id', $id)
            ->get();
        $amount = $amount[0]->total;
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.itemInvoiceReplyLetter', compact('application_head', 'letter_head', 'raws', 'amount', 'invoices', 'micLetters', 'receiver', 'micInfo'));
    }

    // raw inovice show for inprocess (tax)
    public function rawInvoiceTaxShow($id)
    {
        $application_head = ApplicationHead::find($id);

        $raws = DB::table('application_detail_raws as ad')
            ->join('application_detail_annual_raw_form6s as am', 'ad.proposal_raw_id', '=', 'am.id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'sec_hs_code_gps.code', 'am.Unit', 'am.UnitPrice', 'am.Qty', 'am.TotalPrice', 'countries.CountryName')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();

        return view('machine.itemInvoiceShow', compact('raws', 'item_attaches', 'application_head', 'invoices', 'micLetters'));
    }

    // raw invoice approve display (Tax)
    public function rawInvoiceTaxReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = DB::table('application_detail_raws as ad')
            ->join('application_detail_annual_raw_form6s as am', 'ad.proposal_raw_id', '=', 'am.id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
            ->join('countries', 'countries.id', '=', 'am.country_id')
            ->select('ad.*', 'am.Description', 'am.Unit', 'sec_hs_code_gps.code', 'countries.CountryName')
            ->where('ad.applicationHead_id', $id)
            ->get();

        $amount = DB::table('application_detail_raws as ad')
            ->select(DB::raw('SUM(ad.ImportAmount) as total'))
            ->where('applicationHead_id', $id)
            ->get();
        $amount = $amount[0]->total;

        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micInfo = MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();

        return view('machine.itemInvoiceReplyLetter', compact('application_head', 'letter_head', 'raws', 'amount', 'item_data', 'invoices', 'micInfo', 'receiver', 'micLetters'));
    }

    // initial raw form 6 show for inprocess
    public function initialRawForm6Show($id)
    {
        $raws = ApplicationDetailInitialRaw::where('applicationHead_id', $id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $countries = Country::all();

        return view('machine.initialRawShow', compact('raws', 'item_attaches', 'invoices','countries'));
    }

    // initial raw form 6 send back
    public function initialRawForm6SendBackShow($id)
    {
        $item_attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('machine.initialRawForm6SendBackShow', compact('id', 'item_attaches', 'invoices'));
    }

    // initial raw form 6 reply letter
    public function initialRawForm6ReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $countries = Country::all();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();
        $raws = ApplicationDetailInitialRaw::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.initialRawReplyLetter', compact('application_head', 'letter_head', 'raws', 'invoices', 'micInfo','countries'));
    }

    // Export
    // reexport raw show
    public function reexportRawShow($id)
    {
        $application_head = $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;

        $raws = DB::table('application_detail_reexport_raws as ar')
            ->join('application_detail_raws as ad', 'ad.id', 'ar.invoice_raw_id')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
            ->get();

        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();

        return view('export.reexportShow', compact('raws', 'item_attaches', 'item_data', 'id', 'appType_id', 'invoices', 'micLetters', 'application_head'));
    }

    // reexport raw show for sendback
    public function reexportRawSendbackShow($id)
    {
        $item_attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('export.reexportSendbackShow', compact('id', 'item_attaches', 'invoices', 'micLetters'));
    }

    // raw/ machine reexport reapply
    public function reexportReapply(Request $request)
    {
        $id = $request->head_id;
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;

        // update attach file
        $item_attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0)->get();

        // invoice
        foreach ($invoices as $val) {
            $file = public_path().$val->InvoiceAttach;
            File::delete($file);

            $attach = $request->file('invoice'.$val->id.'');
            $upload_path = public_path().'/item_attach/';
            $name = Str::random(40).'ItemAttach'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/'.$name;

            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

            $val->update([
                'InvoiceAttach' => $fileAttach,
                'FileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        foreach ($micLetters as $att) {
            $file = public_path().$att->LetterAttach;
            File::delete($file);

            $attach = $request->file('letter'.$att->id.'');
            $upload_path = public_path().'/item_attach/';
            $name = Str::random(40).'permit'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/'.$name;

            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

            $att->update([
                'LetterAttach' => $fileAttach,
                'LetterFileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        foreach ($item_attaches as $att) {
            // delete existing file
            $file = public_path().$att->path;
            File::delete($file);

            $attach = $request->file('attach'.$att->id.'');
            $upload_path = public_path().'/item_attach/';
            $name = Str::random(40).'ItemAttach'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/'.$name;

            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

            $att->update([
                'path' => $fileAttach,
                'FileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        $times = $application_head->InvestorApplyTimes;
        $apply_times = $times + 1;

        $application_head->update([
            'status_id' => 10,
            'InvestorApplyTimes' => $apply_times,
            'FinalApplyDate' => now(),
        ]);

        Alert::success('Congrats', 'You\'ve Successfully ReApplied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    // raw reexport reply letter
    public function reexportRawReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();
        $raws = DB::table('application_detail_reexport_raws as ar')
            ->join('application_detail_raws as ad', 'ad.id', 'ar.invoice_raw_id')
            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate', 'am.Unit')
            ->get();

        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('export.reexportReplyLetter', compact('application_head', 'letter_head', 'raws', 'item_data', 'appType_id', 'invoices', 'micInfo', 'micLetters', 'receiver'));
    }

    // reexport machine show
    public function reexportMachineShow($id)
    {
        $application_head = $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;

        // reexport machine (tax exempt)/ tax
        $machines = DB::table('application_detail_reexport_machines as ar')
            ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
            ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->where('am.IsTaxExempted', 1)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
            ->get();

        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();

        return view('export.reexportShow', compact('machines', 'item_attaches', 'item_data', 'id', 'appType_id', 'invoices', 'item_data', 'micLetters', 'application_head'));
    }

    // reexport machine show for sendback
    public function reexportMachineSendbackShow($id)
    {
        $item_attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('export.reexportSendbackShow', compact('id', 'item_attaches', 'invoices', 'micLetters'));
    }

    // machine reexport reply letter
    public function reexportMachineReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();

        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();

        $machines = DB::table('application_detail_reexport_machines as ar')
            ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
            ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->where('am.IsTaxExempted', 1)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate', 'am.Unit')
            ->get();

        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('export.reexportReplyLetter', compact('application_head', 'letter_head', 'machines', 'item_data', 'appType_id', 'invoices', 'micInfo', 'micLetters', 'receiver'));
    }

    // return machine show
    public function returnMachineShow($id)
    {
        $machines = DB::table('application_detail_return_machines as ar')
            ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
            ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
            ->where('ar.applicationHead_id', $id)
            ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate', 'am.ImportQty as reRegisterQty')
            ->get();

        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();

        return view('import.returnItemShow', compact('machines', 'item_attaches', 'item_data', 'id', 'invoices'));
    }

    public function temporaryStopRpLetter($id){
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $stopPeriod = AppDetailStopEnterprise::where('applicationHead_id', $id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('inspection.temporaryStopRpLetter', compact('micInfo','letter_head','application_head','stopPeriod','receiver'));
    }

    public function temporaryStopSendbackShow($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();

        return view('inspection.temporaryStopSendbackShow',compact('id', 'application_head', 'attaches'));
    }

    public function returnMachineSendbackShow($id)
    {
        $item_attaches = ItemAttach::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('import.returnSendbackShow', compact('id', 'item_attaches', 'invoices', 'micLetters'));
    }

    // machine return reply letter
    public function returnMachineReplyLetter($id)
    {
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
    }

    public function foreignCapitalExtendSendback($id){
        $application_head = ApplicationHead::find($id);
        $addAttaches = Attachment::where('applicationHead_id', $id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();
        return view('amendments.capital.foreignCapitalExtendSenback',compact('application_head','attaches','addAttaches'));
    }
    //foreignCapitalExtendShow
    public function foreignCapitalExtendShow($id){
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $application_head = ApplicationHead::find($id);
        $foreignCapital = ForeignCapitalBroughtExtend::where('applicationHead_id',$id)->first();
        $foreignCapitalHistory = ForeignCapitalBroughtExtendHistory::where('applicationHead_id',$id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $addAttaches = Attachment::where('applicationHead_id', $id)->get();

        return view('amendments.capital.foreignCapitalExtendShow',compact('application_head','foreignCapital','foreignCapitalHistory','profile','attaches','addAttaches'));
    }

    //foreignCapitalExtendApprove
    public function foreignCapitalExtendApprove($id){

        $foreignCapitalHistory = ForeignCapitalBroughtExtendHistory::where('applicationHead_id',$id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $addAttaches = Attachment::where('applicationHead_id', $id)->get();

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $application_head = ApplicationHead::find($id);
        $micInfo = MICInformation::first();
        $foreignCapital = ForeignCapitalBroughtExtend::where('applicationHead_id',$id)->first();
        $foreignCapitalHistory = ForeignCapitalBroughtExtendHistory::where('applicationHead_id',$id)->get();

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


        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $addAttaches = Attachment::where('applicationHead_id', $id)->get();

        return view('amendments.capital.foreignCapitalExtendApprove',compact('application_head','foreignCapital','foreignCapitalHistory','profile','micInfo','permit','year','addAttaches','attaches'));
    }
    public function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }

    //amendContractShow
    public function amendContractShow($id){
        $application_head = ApplicationHead::find($id);

        $amend = AppDetailAmendContract::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        return view('finance.amendContractShow',compact('application_head','amend','attaches'));
    }

    public function reinvestRpLetter($id){
        $application_head = ApplicationHead::find($id);
        $reinvest = AppDetailReinvestmentAmount::where('applicationHead_id',$id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $micInfo = MICInformation::first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('finance.reinvestRpLetter', compact('micInfo','letter_head','application_head','reinvest'));
    }

    //reinvestShow
    public function reinvestShow($id){
        $reinvest = AppDetailReinvestmentAmount::where('applicationHead_id',$id)->first();

        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();

        return view('finance.reinvestShow',compact('attaches','reinvest'));
    }
    public function shareTransferSendback($id)
    {
        $application_head = ApplicationHead::find($id);
        $attaches =AmendAttachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        $addAttaches =Attachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        return view('finance.shareTransferSendback', compact('application_head', 'attaches','addAttaches'));
    }

    public function reinvestSendbackShow($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        return view ('finance.reinvestSendbackShow',compact('application_head','attaches','id'));
    }
    //shareTransferShow
    public function shareTransferShow($id){
        $shareTransfer = ShareTransfer::where('applicationHead_id',$id)->get();
        $shareTransferHistory=ShareTransferHistory::where('applicationHead_id',$id)->get();
        $application_head = ApplicationHead::find($id);
        $attaches =AmendAttachment::where('applicationHead_id',$id)->get();
        $addAttaches =Attachment::where('applicationHead_id',$id)->get();

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $show_id = $id;

        return view('finance.shareTransferShow',compact('shareTransferHistory','application_head','shareTransfer','attaches','addAttaches','show_id','profile'));
    }
    public function shareTransferApprove($id){
        $application_head = ApplicationHead::find($id);
        $micInfo = MICInformation::first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('finance.shareTransferReplyLetter' , compact('micInfo','letter_head','approveLetter','application_head','receiver'));
    }

    public function foreignCurrencyTransferSendback($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();
        return view('finance.foreignCurrencyTransferSendback', compact('application_head','attaches'));
    }

    //foreignCurrencyTransferShow
    public function foreignCurrencyTransferShow($id){

        $application_head = ApplicationHead::find($id);
        $foreignCurrency = ForeignCurrencyTransfer::where('applicationHead_id',$id)->first();
        $budgetInfo =BudgetInformation::where('applicationHead_id',$id)->get();
        $fundInfo =FundRepatriationInformation::where('applicationHead_id',$id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        return view('finance.foreignCurrencyTransferShow',compact('application_head','attaches','fundInfo','budgetInfo','foreignCurrency'));
    }

    public function foreignCurrencyTransferApprove($id){
        $application_head = ApplicationHead::find($id);
        $budgetInfo =BudgetInformation::where('applicationHead_id',$id)->first();
        $micInfo = MICInformation::first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $budgetYearStart = BudgetInformation::where('applicationHead_id', $id)->first();
        $budgetYearEnd = BudgetInformation::where('applicationHead_id', $id)
            ->orderBy('id', 'desc')->first();
        $budgetYearStart = $budgetYearStart->budgetYear;
        $budgetYearEnd = $budgetYearEnd->budgetYear;
        $foreignCurrency = ForeignCurrencyTransfer::where('applicationHead_id',$id)->first();
        $fundData = FundRepatriationInformation::where('applicationHead_id', $id);
        $fundTotal = $fundData->select(DB::raw('SUM(repatriateAmount) as fundTotal'))
            ->groupBy('applicationHead_id')->first();
        $fundInfo =FundRepatriationInformation::where('applicationHead_id',$id)->get();
        return view('finance.foreignCurrencyTransferReplyLetter',compact('micInfo','letter_head','application_head','budgetInfo','budgetYearStart','foreignCurrency','fundTotal','fundInfo','budgetYearEnd'));
    }

    //temporaryStopEnterpriseShow
    public function temporaryStopEnterpriseShow($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        return view('inspection.temporaryStopEnterpriseShow',compact('application_head','attaches'));
    }

    public function amendContractRpLetter($id){
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('finance.amendContractRpLetter',compact('micInfo','letter_head','application_head','receiver'));
    }

    public function amendContractSendbackShow($id){
        $application_head = ApplicationHead::find($id);
        $id = $application_head->id;
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();
        return view('finance.amendContractSendbackShow',compact('application_head', 'id', 'attaches'));
    }
    public function inspectionUpdate(Request $request,$id){
        $allFiles = $request->allFiles();
        $other_attach_key = [];
        fileValidate($allFiles, $other_attach_key);
        $application_head = ApplicationHead::find($id);
        $inspectionAttaches = AmendAttachment::where('applicationHead_id',$id)->where('status_id', 0)->get();
        // dd($inspectionAttaches);

        foreach($inspectionAttaches as $att){
            // delete existing file
            $file = $att->path;
            @Storage::disk('upload')->delete($file);

            $attach = $request->file('attach'.$att->id.'');
            $upload_path = storage_path('app/upload').'/item_attach/';
            $name = Str::random(40).'ItemAttach'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/'.$name;
            $fileattachSize = number_format(File::size(($upload_path.$name)) / 1048576, 3).' MB';

            $att->update([
                'path' => $fileAttach,
                'FileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        $times = $application_head->InvestorApplyTimes;
         $apply_times = $times + 1;
         // dd($gg);
         $application_head->update([
             'status_id' => 10,
             'InvestorApplyTimes' => $apply_times,
             'FinalApplyDate' => now(),
         ]);
         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
    }

    public function amendContractReapply(Request $request, $id){
        $allFiles = $request->allFiles();
        $o_keys = [];
        fileValidate($allFiles, $o_keys);
        $application_head = ApplicationHead::find($id);
        $contractAttaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();

        foreach($contractAttaches as $att){
            $file = $att->path;
            @Storage::disk('upload')->delete($file);

            $attach = $request->file('attach'.$att->id.'');
            $upload_path = storage_path('app/upload').'/finance_attach/';
            $name = Str::random(40).'FinanceAttach'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/finance_attach/'.$name;
            $fileattachSize = number_format(File::size($upload_path.$name) / 1048576, 3).' MB';

            $att->update([
                'path' => $fileAttach,
                'FileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        $times = $application_head->InvestorApplyTimes;
        $apply_times = $times + 1;

        $application_head->update([
            'status_id' => 10,
            'InvestorApplyTimes' => $apply_times,
            'FinalApplyDate' => now(),
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function landContractReapply(Request $request, $id){
        $allFiles = $request->allFiles();
        $o_keys = [];
        fileValidate($allFiles, $o_keys);
        $application_head = ApplicationHead::find($id);
        $contractAttaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();

        foreach($contractAttaches as $att){
            $file = $att->path;
            @Storage::disk('upload')->delete($file);

            $attach = $request->file('attach'.$att->id.'');
            $upload_path = storage_path('app/upload').'/finance_attach/';
            $name = Str::random(40).'FinanceAttach'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/finance_attach/'.$name;
            $fileattachSize = number_format(File::size($upload_path.$name) / 1048576, 3).' MB';

            $att->update([
                'path' => $fileAttach,
                'FileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        $times = $application_head->InvestorApplyTimes;
        $apply_times = $times + 1;

        $application_head->update([
            'status_id' => 10,
            'InvestorApplyTimes' => $apply_times,
            'FinalApplyDate' => now(),
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function itemReApply(Request $request,$id){
        $application_head = ApplicationHead::find($id);

        $reAttaches = ItemAttach::where('applicationHead_id',$id)->where('status_id', 0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->where('status_id', 0)->get();

        foreach($reAttaches as $att){
            // delete existing file
            $file = public_path().$att->path;
            File::delete($file);

            $attach = $request->file('attach'.$att->id.'');
            $upload_path = public_path().'/item_attach/';
            $name = Str::random(40).'ItemAttach'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/'.$name;
            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

            $att->update([
                'path' => $fileAttach,
                'FileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }

        foreach($invoices as $att){
            // delete existing file
            $file = public_path().$att->path;
            File::delete($file);

            $invoice = $request->file('invoice'.$att->id.'');
            $upload_path = public_path().'/item_attach/';
            $name = Str::random(40).'ItemAttach'.time().'.'.$invoice->getClientOriginalExtension();
            $invoice->move($upload_path, $name);
            $fileAttach = '/item_attach/'.$name;
            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3).' MB';

            $att->update([
                'InvoiceAttach' => $fileAttach,
                'InvoiceFileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        $times = $application_head->InvestorApplyTimes;
         $apply_times = $times + 1;
         // dd($gg);
         $application_head->update([
             'status_id' => 10,
             'InvestorApplyTimes' => $apply_times,
             'FinalApplyDate' => now(),
         ]);
         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
    }

    public function invoiceAmendShow ($id){
        $history = InvoiceAmendHistory::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->first();
        $amend = ApplicationDetailInvoiceAmend::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();

        return view('amendments.item.invoiceAmendShow',compact('history','amend','attaches'));
    }

    public function repairShow($id){
        $machines = ApplicationDetailReturnAndRepair::where('applicationHead_id',$id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        return view('machine.repairShow', compact('machines', 'micLetters', 'item_attaches', 'invoices'));

    }
    public function investmentPlanChangeApprove($id){
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('finance.changeInvestmentPlanReplyLetter', compact('micInfo','letter_head','application_head','receiver'));
    }
    public function investmentPlanChangeSendback($id){
        $application_head = ApplicationHead::where('id', $id)->first();
        $capital = InvestmentPlanChange::where('applicationHead_id', $application_head->id)->first();
        $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $application_head->id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $application_head->id)->where('status_id', 0)->get();
        return view('finance.changeInvestmentPlanSendback', compact('application_head','capital','otherCapital','attaches'));
    }

    public function investmentPlanChangeShow($id){
        $application_head = ApplicationHead::where('id', $id)->first();
        // dd($application_head->profile->CompanyName);
        $profile = Profile::where('user_id', '=', Auth::user()->id)->first();
        $capital = InvestmentPlanChange::where('applicationHead_id', $application_head->id)->first();
        $capitalHistory = InvestmentPlanChangeHistory::where('applicationHead_id', $id)->first();
        $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $application_head->id)->get();
        $otherCapitalHistory = OtherInvestmentPlanChangeHistory::where('applicationHead_id', $application_head->id)->get();
        $attaches = AmendAttachment::where('applicationHead_id', $application_head->id)->get();
        // dd($capitalHistory);

        return view('finance.changeInvestmentPlanShow' , compact('capitalHistory', 'profile', 'capital', 'otherCapitalHistory','application_head', 'otherCapital', 'attaches'));
    }

    public function landContractShow($id){
        $history = LandLeaseContractHistory::where('applicationHead_id',$id)->first();
        $amend = AppDetailLandLeaseContract::where('applicationHead_id',$id)->first();
        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();
        $amendList = AppDetailAmendContract::where('applicationHead_id',$id)->get();

        return view('finance.landContractShow',compact('history','amend','amendList','attaches'));
    }

    public function landContractSendbackShow($id){
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();
        return view('finance.landContractSendbackShow', compact('id', 'application_head', 'attaches'));
    }

    public function finishGoodShow($id){
        $products= ApplicationDetailFinishedGood::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->get();
        $item_data = ApplyItemData::where('applicationHead_id',$id)->where('status_id',1)->first();

        $item_attaches = ItemAttach::where('applicationHead_id',$id)->get();
        $invoices = Invoice::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->get();

        return view('export.finishGoodShow',compact('products','item_data','item_attaches','invoices'));
    }
    public function returnRawShow($id){
        $raws = ApplicationDetailReturnRaw::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->get();
        $micApprovedLetters = MicApproveLetter::where('applicationHead_id',$id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id',$id)->get();
        $invoices = Invoice::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->get();

        return view('import.returnItemShow',compact('raws','item_attaches','invoices','micApprovedLetters'));
    }
    public function drawbackTIShow($id){
        $drawback = ApplicationDetailDrawbackTI::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->get();
        $invoices = Invoice::where('applicationHead_id',$id)->where('user_id',Auth::user()->id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id',$id)->where('status_id',1)->get();
        $attaches = AmendAttachment::where('applicationHead_id',$id)->get();

        return view('machine.drawbackTIShow',compact('drawback','invoices','item_attaches','attaches'));
    }
}
