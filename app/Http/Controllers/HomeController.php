<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ApplicationHead;
use App\Models\Education;
use App\Models\ApplicationDetailLabour;
use App\Models\Nationality;
use App\Models\Position;
use App\Models\Country;
use App\Models\HsCode;
use App\Models\Section;
use App\Models\AppointedLabourOpening;
use App\Models\Profile;
use Auth;
use DB;
use Illuminate\Support\Str;
use File;
use Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;
use App\Models\ApplicationDetailLabourIncrease;
use App\Models\ApplicationType;
use App\Models\LabourIncreaseAttachment;
use App\Models\LabourIncreaseReason;
use App\Models\LabourType;
use App\Models\ProposalEmployee;
use App\Models\ApprovedProposalMachine;
use App\Models\ApprovedProposalRaw;
use App\Models\ItemAttach;
use App\Models\ApplicationDetailMachine;
use App\Models\ApplicationDetailRaw;
use App\Models\ApplyItemData;
use App\Models\ReplyLetterReceiver;
use App\Models\SpecificProduct;
use App\Models\ProposalRawEditHistory;
use App\Models\ReexportItem;
use App\Models\Invoice;
use App\Models\ApplicationDetailReexportRaw;
use App\Models\ApplicationDetailReexportMachine;
use App\Models\ApplicationDetailReturnMachine;
use App\Models\ApplicationDetailReturnRaw;
use App\Models\ApplicationDetailAnnualRawForm6;
use App\Models\AppDetailAnnualRawProduct;
use App\Models\ApplicationDetailDrawbackTI;
use App\Models\ProposalAmount;
use App\Models\InvoiceAmendHistory;
use App\Models\ApplicationDetailInvoiceAmend;
use App\Models\ApplicationDetailInitialRaw;
use App\Models\ChangeLocationofInvAmendHistory;
use App\Models\AppDetailChangeLocationofInv;
use App\Models\ChangeBuildingofLocationHistory;
use App\Models\ChangeBuildingofLocation;
use App\Models\AmendAttachment;
use App\Models\ConstructionPeriodExtend;
use App\Models\AppDetailCommercialDate;
use App\Models\ConstructionPeriodRenew;
use App\Models\ConstructionPeriodRenewHistory;
use App\Models\ForeignCapitalBroughtExtend;
use App\Models\ForeignCapitalBroughtExtendHistory;
use App\Models\InvestmentCapitalChange;
use App\Models\InvestmentCapitalChangeHistory;
use App\Models\PermitLandOld;
use App\Models\PermitLandNew;
use App\Models\AppDetailStopEnterprise;
use App\Models\LoanApproval;
use App\Models\LoanApprovalHistory;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\LandLeaseContractHistory;
use App\Models\AppDetailLandLeaseContract;
use App\Models\ProductAmendHistory;
use App\Models\AppDetailProductAmend;
use App\Models\ShareTransfer;
use App\Models\ShareTransferHistory;
use App\Models\ChangeBusinessSystemHistory;
use App\Models\AppDetailChangeBusinessSystem;
use App\Models\AppDetailAmendContract;
use App\Models\InvestmentPlanChange;
use App\Models\InvestmentPlanChangeHistory;
use App\Models\OtherInvestmentPlanChange;
use App\Models\OtherInvestmentPlanChangeHistory;
use App\Models\BudgetInformation;
use App\Models\ForeignCurrencyTransfer;
use App\Models\FundRepatriationInformation;
use App\Models\MicApproveLetter;
use App\Models\Currency;
use App\Models\Attachment;
use App\Models\MICInformation;
use App\Models\AppDetailRawAmend;
use App\Models\AppDetailProductAmendIncreaseRaw;
use App\Models\DrawbackTIExport;
use App\Models\ApplicationDetailReturnAndRepair;
use App\Models\ApplicationDetailMachineAmend;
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
        $bo = ApplicationType::where('category_id', 1)
                            ->where('formNo', '<>', NULL)->orderBy('formNo')->get()->toArray();
        foreach($bo as $key=>$item) {
            $bo[$key]['sortNumber'] = trim($item['formNo'], 'BO');
        }
        $sortNumbers  = array_column($bo, 'sortNumber');
        array_multisort($sortNumbers, SORT_ASC, $bo);
        
        $ia = ApplicationType::where('category_id', 2)
                            ->where('formNo', '<>', NULL)->orderBy('formNo')->get()->toArray();
        
        $oi = ApplicationType::where('category_id', 3)
                            ->where('formNo', '<>', NULL)->orderBy('formNo')->get()->toArray();
        
        $ir = ApplicationType::where('category_id', 4)
                            ->where('formNo', '<>', NULL)->orderBy('formNo')->get()->toArray();
        
        $ic = ApplicationType::where('category_id', 5)
                            ->where('formNo', '<>', NULL)->orderBy('formNo')->get()->toArray();
        
                            
        return view('applyForms', compact('bo', 'ia', 'oi', 'ir', 'ic'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index(Request $request)
    {
        // dd($request->all());
        $applicationType=ApplicationType::all();
        $section =Section::all();
        $allheads = DB::table('application_heads')
                            ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
                            ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
                            ->join('sections', 'application_types.section_id', '=', 'sections.id')
                            ->join('status', 'application_heads.status_id', '=', 'status.id')
                            ->select('application_heads.*','profiles.CompanyName','sections.SectionName', 'status.name')
                            ->where('application_heads.user_id', Auth::user()->id);
        if (!is_null($request->from_date) || !is_null($request->to_date)) {
                                $allheads->whereBetween('application_heads.FirstApplyDate', [$request->from_date, $request->to_date]);
        }
        if (!is_null($request->referenceId) ) {
                                $allheads->where('application_heads.ReferenceID','like','%'.$request->referenceId.'%');
        }
        if (!is_null($request->status) ) {
                            if($request->status== 1){
                                $allheads->where('application_heads.status_id','<',7)
                                          ->orWhere('application_heads.status_id',10);
                            }
                            elseif($request->status== 7){
                                $allheads->where('application_heads.status_id',7);
                            }
                            elseif($request->status== 8){
                                $allheads->where('application_heads.status_id',8);
                            }
                            elseif($request->status== 9){
                                $allheads->where('application_heads.status_id',9);
                            }
                            
                               
        }
        if (!is_null($request->formType) ) {
            if($request->formType== 1){
                $allheads->where('application_types.id',1);
            }
            elseif($request->formType== 2){
                $allheads->where('application_types.id',2);
            }
            elseif($request->formType== 3){
                $allheads->where('application_types.id',3);
            }  
        }
        if (!is_null($request->section) ) {       
                if($request->section ==2) {
                    $allheads->where('application_types.section_id',2);                    
                }  
                else if($request->section ==3) {
                    $allheads->where('application_types.section_id',3);                    
                } 
                else if($request->section ==4) {
                    $allheads->where('application_types.section_id',4);                    
                }       
                                   
        }
       
        $application_heads=$allheads->orderBy('created_at', 'desc')->get();

        return view('home', compact('application_heads','section', 'applicationType'));

    }
    // detail labour approve reply letter
    public function labourApprove($id)
    {
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $micInfo=MICInformation::first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        // dd($approveLetter[0]->LetterNo);

        $application_details = $application_head->application_detail_labours;

        return view('labourDetail.labourReplyLetter', compact('application_details','application_head', 'letter_head','micInfo'));
    }


    // labour detail show (inprocess)
    public function labourShow($id)
    {
        $profile=Profile::where('user_id',Auth::user()->id)->first();
        //labour_increase_openings
        $foreign =DB::table('labour_increase_openings')
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('profile_id',$profile->id)
                    ->where('labourType_id',1)
                    ->where('finish','yes')
                    ->groupBy('labourType_id')
                    ->first();
        //labour_increase_openings
        $local =DB::table('labour_increase_openings')
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('profile_id',$profile->id)
                    ->where('labourType_id',2)
                    ->where('finish','yes')
                    ->groupBy('labourType_id')
                    ->first();

        $proposalLocal=ProposalEmployee::where('profile_id',$profile->id)
                        ->select(DB::raw('SUM(quantity) as qty'))
                        ->where('labourType_id',2)
                        ->groupBy('labourType_id')->first();
       

        $proposalForeign=ProposalEmployee::where('user_id',Auth::user()->id)
                        ->select(DB::raw('SUM(quantity) as qty'))
                        ->where('labourType_id',1)
                        ->groupBy('labourType_id')->first();

        $permitList=ProposalEmployee::where('user_id',Auth::user()->id)
                        ->select(DB::raw('SUM(PermittedList) as list'))
                        ->where('labourType_id',2)
                        ->groupBy('labourType_id')->first();

        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.user_id',Auth::user()->id)
                            ->where('appIncrese.labourType_id',1)
                            ->where('appHead.status_id',9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.user_id',Auth::user()->id)
                            ->where('appIncrese.labourType_id',2)
                            ->where('appHead.status_id',9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
        //application_heads and  application_detail_labours    
        $detailLabour=DB::table('application_heads as appHead')
                            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                            ->select(DB::raw('count(*) as qty'))
                            ->where('appHead.user_id',Auth::user()->id)
                            ->where('appHead.status_id',9)
                            ->where('appLabour.ResignStatus','no')
                            ->first();

        $appointedLabour=AppointedLabourOpening::where('user_id',Auth::user()->id)
                        ->where('finish','yes')
                        ->where('ResignStatus','no')->count();

        
        $finishLabour=0;
        // dd($local);
        //total labour quantity
        
        if($foreign !=null){
            $foreign=$foreign->qty;
        }else{
            $foreign=0;
        }
        if($local !=null){
            $local=$local->qty;
        }else{
            $local=0;
        }
        if($permitList !=null){
            $permitList=$permitList->list;
        }else{
            $permitList=0;
        }
        if($proposalLocal !=null){
            $proposalLocal=$proposalLocal->qty;

        }else{
            $proposalLocal=0;
        }
        if($proposalForeign !=null){
            $proposalForeign=$proposalForeign->qty;
        }else{
            $proposalForeign=0;
        }
        if($labourIncreaseForeign !=null){
            $labourIncreaseForeign=$labourIncreaseForeign->qty;
        }else{
            $labourIncreaseForeign=0;
        }
        if($labourIncreaseLocal !=null){
            $labourIncreaseLocal=$labourIncreaseLocal->qty;
        }else{
            $labourIncreaseLocal=0;
        }
       
        $totalLocalInc=$local+$labourIncreaseLocal;
        $totalForeignInc=$foreign+$labourIncreaseForeign;
        $totalForeign=$totalForeignInc  +$proposalForeign;
        $totalLocal=$totalLocalInc+$proposalLocal;
        
        // dd($totalOpeningLocal);
        if($detailLabour || $appointedLabour){
            $finishLabour=$detailLabour->qty+$appointedLabour;
        }
        
        // dd($totalOpeningLocal);

        $application_head = ApplicationHead::find($id);

        $application_details = $application_head->application_detail_labours;

        return view('labourDetail.labourShow', compact('application_head', 'application_details','finishLabour','proposalLocal','proposalForeign' ,'totalLocalInc','totalForeignInc','totalForeign','totalLocal','permitList'));
    }

    // labour sendback
    public function labourSendBack($id)
    {
        $application_head = ApplicationHead::find($id);

        $details = ApplicationDetailLabour::where('applicationHead_id', $id)
                                        ->where('status_id', '=', 0)
                                        ->get();

        return view('labourDetail.labourSendBack', compact('application_head', 'details'));
    }

    //labour sendback edit
    public function labourSendBackEdit($id)
    {
        $detail = ApplicationDetailLabour::findOrFail($id);
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();

        // dd($detail);

        $appHeads = ApplicationHead::where('user_id', Auth::user()->id)
                            ->where('applicationType_id', 1)
                            ->where('status_id', '!=', 9)
                            ->get();

        // return view('labourDetail.labourSendBackEdit', compact('detail', 'nationalities', 'positions', 'countries'));
        return view("labour.employeeForm",compact('detail', 'nationalities', 'positions', 'countries', 'appHeads'));
    }

    //labour send back update
    public function labourSendBackUpdate(Request $request, $id)
    {
        $labourDetail = ApplicationDetailLabour::find($id);
        //dd($labourDetail);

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
                'StayExtensionTime' => $request->stayExtentionTime,
                'StartWorkingDate' => $request->startWorkingDate,
                'EndWorkingDate' => $request->endWorkingDate,
                'position_id' => $request->position_id,
                'workInMyanmar' => $request->workInMyanmar,
                'PreviousCompanyName' => $request->previousCompanyName,
                'previous_position_id' => $request->previous_position_id,
                'salary' => $request->previousSalary,
                'WorkDuration' => $request->workDuration,
                'Graduated' => $request->graduated,
            ]);


        // Clear all previous data
        Education::where("labourDetail_id", "=", $id)->delete();

        // Add new updated data
        foreach ($request->eduBackground as $key => $eduBackground) {

            Education::create([
                "labourDetail_id" => $labourDetail->id,
                "EducationBackground" => $eduBackground,
                "InstitutionName" => $request->institutionName[$key],
                "StartDate" => $request->courseStartDate[$key],
                "EndDate" => $request->courseEndDate[$key],
            ]);
        }

        
        if ($request->hasfile('passport_attach')) {
            $filePath1 = public_path() . $labourDetail->PassportCopyAttach;
            if (File::exists($filePath1))
                unlink($filePath1);

            $file1 = $request->file('passport_attach');
            $upload_path1 = public_path() . '/apply_labour_attach/';
            $name1 = Str::random(40) . 'PassportCopyAttach' . time() . '.' . $file1->getClientOriginalExtension();
            $file1->move($upload_path1, $name1);
            $passport = '/apply_labour_attach/' . $name1;
        } else {
            $passport = $request->oldPassport;
        }

        if ($request->hasfile('certificate_attach')) {
            $filePath2 = public_path() . $labourDetail->CertificateAttach;
            if (File::exists($filePath2))
                unlink($filePath2);

            $file2 = $request->file('certificate_attach');
            $upload_path2 = public_path() . '/apply_labour_attach/';
            $name2 = Str::random(40) . 'CertificateAttach' . time() . '.' . $file2->getClientOriginalExtension();
            $file2->move($upload_path2, $name2);
            $certificate = '/apply_labour_attach/' . $name2;
        } else {
            $certificate = $request->oldCertificate;
        }

        if ($request->hasfile('notry_attach')) {
            $filePath3 = public_path() . $labourDetail->NotryAttach;
            if (File::exists($filePath3))
                unlink($filePath3);

            $file3 = $request->file('notry_attach');
            $upload_path3 = public_path() . '/apply_labour_attach/';
            $name3 = Str::random(40) . 'NotryAttach' . time() . '.' . $file3->getClientOriginalExtension();
            $file3->move($upload_path3, $name3);
            $notry = '/apply_labour_attach/' . $name3;
        } else {
            $notry = $request->oldNotry;
        }
        

        if ($request->hasfile('labourPhoto_attach')) {
            $filePath5 = public_path() . $labourDetail->LabourPhotoAttach;
            if (File::exists($filePath5))
                unlink($filePath5);

            $file5 = $request->file('labourPhoto_attach');
            $upload_path5 = public_path() . '/apply_labour_attach/';
            $name5 = Str::random(40) . 'LabourPhotoAttach' . time() . '.' . $file5->getClientOriginalExtension();
            $file5->move($upload_path5, $name5);
            $labourPhoto = '/apply_labour_attach/' . $name5;
        } else {
            $labourPhoto = $request->oldLabourPhoto;
        }
       
        
        $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3) . ' MB';
        $certificateSize = number_format(File::size(public_path($certificate)) / 1048576, 3) . ' MB';
        $notrySize = number_format(File::size(public_path($notry)) / 1048576, 3) . ' MB';
        $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3) . ' MB';   



        if ($request->hasfile('appointed_letter')) {
            $appointed_letter = public_path() . $labourDetail->MICPermitAttach;
            if (File::exists($appointed_letter) && $labourDetail->MICPermitAttach != NULL)
                unlink($appointed_letter);

            $file3 = $request->file('appointed_letter');
            $upload_path3 = public_path() . '/apply_labour_attach/';
            $name3 = Str::random(40) . 'AppointedAttach' . time() . '.' . $file3->getClientOriginalExtension();
            $file3->move($upload_path3, $name3);
            $appointed_letter = '/apply_labour_attach/' . $name3;
        } else {
            $appointed_letter = $request->oldPermit;
        }
        

        if ($request->hasfile('resigned_letter')) {
            $resigned_letter = public_path() . $labourDetail->CompanyResignAttach;
            if (File::exists($resigned_letter) && $labourDetail->CompanyResignAttach != NULL)
                unlink($resigned_letter);

            $file5 = $request->file('resigned_letter');
            $upload_path5 = public_path() . '/apply_labour_attach/';
            $name5 = Str::random(40) . 'CompanyResignAttach' . time() . '.' . $file5->getClientOriginalExtension();
            $file5->move($upload_path5, $name5);
            $resigned_letter = '/apply_labour_attach/' . $name5;
        } else {
            $resigned_letter = $request->oldResign;
        }

        $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3) . ' MB';
        $resigned_letterSize = number_format(File::size(public_path($resigned_letter)) / 1048576, 3) . ' MB';

        $labourDetail->update([
            'PassportCopyAttach' => $passport,
            'PassportCopyFileSize' => $passportSize,
            'CertificateAttach' => $certificate,
            'CertificateFileSize' => $certificateSize,
            'NotryAttach' => $notry,
            'NotryFileSize' => $notrySize,
            'LabourPhotoAttach' => $labourPhoto,
            'LabourPhotoFileSize' => $labourPhotoSize,
            'MICPermitAttach' => $appointed_letter,
            'MICPermitFileSize' => $appointed_letterSize,
            'CompanyResignAttach' => $resigned_letter,
            'CompanyResignFileSize' => $resigned_letterSize,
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

        $passport = public_path() . $labourDetail->PassportCopyAttach;
        if (File::exists($passport))
            unlink($passport);

        $cerficate = public_path() . $labourDetail->CertificateAttach;
        if (File::exists($cerficate))
            unlink($cerficate);

        $notry = public_path() . $labourDetail->NotryAttach;
        if (File::exists($notry))
            unlink($notry);

        $labourPhoto = public_path() . $labourDetail->LabourPhotoAttach;
        if (File::exists($labourPhoto))
            unlink($labourPhoto);

        $appointed_letter = public_path() . $labourDetail->MICPermitAttach;
        if (File::exists($appointed_letter) && $labourDetail->MICPermitAttach != NULL)
            unlink($appointed_letter);

        $resigned_letter = public_path() . $labourDetail->CompanyResignAttach;
        if (File::exists($resigned_letter) && $labourDetail->CompanyResignAttach != NULL)
            unlink($resigned_letter);

        DB::table('education')->where('labourDetail_id', '=', $id)->delete();
        DB::table('application_detail_labours')->where('id', '=', $id)->delete();

        Alert::success('Congrats', 'You\'ve Successfully Deleted.');

        return redirect()->back();
    }

    // labour sendback reapply all form
    public function labourIncreaseSendBackReapply($id,Request $request)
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
         LabourIncreaseAttachment::where('applicationHead_id',$application_head->id)
                                      -> update(['reason' => $request->reason]);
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
        $application_head=ApplicationHead::find($id);
        //total new emp local and foriegn 
        $foreignIncreaseNow=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id',$id)
                            ->where('appIncrese.labourType_id',1)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
        $localIncreaseNow=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id',$id)
                            ->where('appIncrese.labourType_id',2)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
       
        if($localIncreaseNow == null ){
            $localIncreaseNow =0;
        }else{
            $localIncreaseNow =$localIncreaseNow->qty;
        }

        if($foreignIncreaseNow == null ){
            $foreignIncreaseNow =0;
        }else{
            $foreignIncreaseNow =$foreignIncreaseNow->qty;
        }
        // dd($foreignIncreaseNow);
        //labour_increase_openings
        $foreign =DB::table('labour_increase_openings')
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('profile_id',$application_head->profile_id)
                    ->where('labourType_id',1)
                    ->where('finish','yes')
                    ->groupBy('labourType_id')
                    ->first();
        // dd($foreign);
        //labour_increase_openings
        $local =DB::table('labour_increase_openings')
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('profile_id',$application_head->profile_id)
                    ->where('labourType_id',2)
                    ->where('finish','yes')
                    ->groupBy('labourType_id')
                    ->first();
                    
        $proposalLocal=ProposalEmployee::where('user_id',Auth::user()->id)
                                    ->select(DB::raw('SUM(quantity) as qty'))
                                     ->where('labourType_id',2)
                                     ->groupBy('labourType_id')->first();

        $proposalForeign=ProposalEmployee::where('user_id',Auth::user()->id)
                            ->select(DB::raw('SUM(quantity) as qty'))
                            ->where('labourType_id',1)
                            ->groupBy('labourType_id')->first();
        // dd($proposalForeign) ;                 
        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id','<' ,$application_head->id)
                            ->where('appHead.user_id',$application_head->user_id)
                            ->where('appIncrese.labourType_id',1)
                            ->where('appHead.status_id',9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
        

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id','<' ,$application_head->id)
                            ->where('appHead.user_id',$application_head->user_id)
                            ->where('appIncrese.labourType_id',2)
                            ->where('appHead.status_id',9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();

        //application_heads and  application_detail_labours 
        $detailLabour=DB::table('application_heads as appHead')
                            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                            ->select(DB::raw('count(*) as qty'))
                            ->where('appHead.user_id',$application_head->user_id)
                            ->where('appHead.status_id',9)
                            ->where('appLabour.ResignStatus','no')
                            ->first();

        $appointedLabour=AppointedLabourOpening::where('user_id',$application_head->user_id)
                        ->where('finish','yes')
                        ->where('ResignStatus','no')->count();
        
        $finishLabour=0;                
        if($detailLabour || $appointedLabour){
            $finishLabour=$detailLabour->qty+$appointedLabour;
        }

        if($proposalLocal !=null){
            $proposalLocal=$proposalLocal->qty;
        }else{
            $proposalLocal=0;
        }
        if($proposalForeign !=null){
            $proposalForeign=$proposalForeign->qty;
        }else{
            $proposalForeign=0;
        }

        if($foreign !=null){
            $foreign=$foreign->qty;
        }else{
            $foreign=0;
        }
        if($local !=null){
            $local=$local->qty;
        }else{
            $local=0;
        }
        if($labourIncreaseForeign !=null){
            $labourIncreaseForeign=$labourIncreaseForeign->qty;
        }else{
            $labourIncreaseForeign=0;
        }
        if($labourIncreaseLocal !=null){
            $labourIncreaseLocal=$labourIncreaseLocal->qty;
        }else{
            $labourIncreaseLocal=0;
        }
        $totalLocalInc=$local+$labourIncreaseLocal;
        $totalForeignInc=$foreign+$labourIncreaseForeign;
        $totalForeign=$totalForeignInc +$foreignIncreaseNow +$proposalForeign;
        $totalLocal=$totalLocalInc+$localIncreaseNow+$proposalLocal;
        return view('labourDetail.labourIncreaseShow',compact('application_head','totalForeignInc','totalLocalInc','foreignIncreaseNow','localIncreaseNow','finishLabour','labourIncreaseForeign', 'labourIncreaseLocal' ,'totalForeign','totalLocal','proposalLocal','proposalForeign'));
    }

    public function labourIncreaseSendback($id){
        
        $application_head=ApplicationHead::find($id);
        $foreignIncreaseNow=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id',$id)
                            ->where('appIncrese.labourType_id',1)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
        $localIncreaseNow=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id',$id)
                            ->where('appIncrese.labourType_id',2)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
       
        if($localIncreaseNow == null ){
            $localIncreaseNow =0;
        }else{
            $localIncreaseNow =$localIncreaseNow->qty;
        }

        if($foreignIncreaseNow == null ){
            $foreignIncreaseNow =0;
        }else{
            $foreignIncreaseNow =$foreignIncreaseNow->qty;
        }
        // dd($foreignIncreaseNow);
        //labour_increase_openings
        $foreign =DB::table('labour_increase_openings')
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('profile_id',$application_head->profile_id)
                    ->where('labourType_id',1)
                    ->where('finish','yes')
                    ->groupBy('labourType_id')
                    ->first();
        // dd($foreign);
        //labour_increase_openings
        $local =DB::table('labour_increase_openings')
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('profile_id',$application_head->profile_id)
                    ->where('labourType_id',2)
                    ->where('finish','yes')
                    ->groupBy('labourType_id')
                    ->first();
        $proposalLocal=ProposalEmployee::where('user_id',Auth::user()->id)
                                    ->select(DB::raw('SUM(quantity) as qty'))
                                     ->where('labourType_id',2)
                                     ->groupBy('labourType_id')->first();

        $proposalForeign=ProposalEmployee::where('user_id',Auth::user()->id)
                            ->select(DB::raw('SUM(quantity) as qty'))
                            ->where('labourType_id',1)
                            ->groupBy('labourType_id')->first();
        // dd($proposalForeign) ;                 
        //application_heads application_detail_labour_increases and labour id=1
        $labourIncreaseForeign=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id','<' ,$application_head->id)
                            ->where('appHead.user_id',$application_head->user_id)
                            ->where('appIncrese.labourType_id',1)
                            ->where('appHead.status_id',9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
        

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.id','<' ,$application_head->id)
                            ->where('appHead.user_id',$application_head->user_id)
                            ->where('appIncrese.labourType_id',2)
                            ->where('appHead.status_id',9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();

        //application_heads and  application_detail_labours 
        $detailLabour=DB::table('application_heads as appHead')
                            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                            ->select(DB::raw('count(*) as qty'))
                            ->where('appHead.user_id',$application_head->user_id)
                            ->where('appHead.status_id',9)
                            ->where('appLabour.ResignStatus','no')
                            ->first();

        $appointedLabour=AppointedLabourOpening::where('user_id',$application_head->user_id)
                        ->where('finish','yes')
                        ->where('ResignStatus','no')->count();
        
        $finishLabour=0;                
        if($detailLabour || $appointedLabour){
            $finishLabour=$detailLabour->qty+$appointedLabour;
        }

        if($proposalLocal !=null){
            $proposalLocal=$proposalLocal->qty;
        }else{
            $proposalLocal=0;
        }
        if($proposalForeign !=null){
            $proposalForeign=$proposalForeign->qty;
        }else{
            $proposalForeign=0;
        }

        if($foreign !=null){
            $foreign=$foreign->qty;
        }else{
            $foreign=0;
        }
        if($local !=null){
            $local=$local->qty;
        }else{
            $local=0;
        }
        if($labourIncreaseForeign !=null){
            $labourIncreaseForeign=$labourIncreaseForeign->qty;
        }else{
            $labourIncreaseForeign=0;
        }
        if($labourIncreaseLocal !=null){
            $labourIncreaseLocal=$labourIncreaseLocal->qty;
        }else{
            $labourIncreaseLocal=0;
        }
        $totalLocalInc=$local+$labourIncreaseLocal;
        $totalForeignInc=$foreign+$labourIncreaseForeign;
        $totalForeign=$totalForeignInc +$foreignIncreaseNow +$proposalForeign;
        $totalLocal=$totalLocalInc+$localIncreaseNow+$proposalLocal;
        return view ('labourDetail.labourIncreaseSendBack',compact('application_head','totalForeignInc','totalLocalInc','foreignIncreaseNow','localIncreaseNow','finishLabour','labourIncreaseForeign', 'labourIncreaseLocal' ,'totalForeign','totalLocal','proposalLocal','proposalForeign'));
    }
    
    public function labourIncreaseApprove($id){
        // dd($id);
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $app_labourInc = $application_head->app_detail_labour_increases;
        $application_head=ApplicationHead::find($id);
        $foreignIncreaseNow=DB::table('application_heads as appHead')
                        ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                        ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                        ->where('appHead.id',$id)
                        ->where('appIncrese.labourType_id',1)
                        ->groupBy('appIncrese.labourType_id')
                        ->first();
        $localIncreaseNow=DB::table('application_heads as appHead')
                    ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                    ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                    ->where('appHead.id',$id)
                    ->where('appIncrese.labourType_id',2)
                    ->groupBy('appIncrese.labourType_id')
                    ->first();

            if($localIncreaseNow == null ){
            $localIncreaseNow =0;
            }else{
            $localIncreaseNow =$localIncreaseNow->qty;
            }

            if($foreignIncreaseNow == null ){
            $foreignIncreaseNow =0;
            }else{
            $foreignIncreaseNow =$foreignIncreaseNow->qty;
            }
            // dd($foreignIncreaseNow);
            //labour_increase_openings
            $foreign =DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id',$application_head->profile_id)
            ->where('labourType_id',1)
            ->where('finish','yes')
            ->groupBy('labourType_id')
            ->first();
            // dd($foreign);
            //labour_increase_openings
            $local =DB::table('labour_increase_openings')
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('profile_id',$application_head->profile_id)
            ->where('labourType_id',2)
            ->where('finish','yes')
            ->groupBy('labourType_id')
            ->first();
            $proposalLocal=ProposalEmployee::where('user_id',Auth::user()->id)
                            ->select(DB::raw('SUM(quantity) as qty'))
                            ->where('labourType_id',2)
                            ->groupBy('labourType_id')->first();

            $proposalForeign=ProposalEmployee::where('user_id',Auth::user()->id)
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('labourType_id',1)
                    ->groupBy('labourType_id')->first();
            // dd($proposalForeign) ;                 
            //application_heads application_detail_labour_increases and labour id=1
            $labourIncreaseForeign=DB::table('application_heads as appHead')
                    ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                    ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                    ->where('appHead.id','<' ,$application_head->id)
                    ->where('appHead.user_id',$application_head->user_id)
                    ->where('appIncrese.labourType_id',1)
                    ->where('appHead.status_id',9)
                    ->groupBy('appIncrese.labourType_id')
                    ->first();


            //application_heads and  application_detail_labour_increases and labour id=2
            $labourIncreaseLocal=DB::table('application_heads as appHead')
                    ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                    ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                    ->where('appHead.id','<' ,$application_head->id)
                    ->where('appHead.user_id',$application_head->user_id)
                    ->where('appIncrese.labourType_id',2)
                    ->where('appHead.status_id',9)
                    ->groupBy('appIncrese.labourType_id')
                    ->first();

            //application_heads and  application_detail_labours 
            $detailLabour=DB::table('application_heads as appHead')
                    ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                    ->select(DB::raw('count(*) as qty'))
                    ->where('appHead.user_id',$application_head->user_id)
                    ->where('appHead.status_id',9)
                    ->where('appLabour.ResignStatus','no')
                    ->first();

            $appointedLabour=AppointedLabourOpening::where('user_id',$application_head->user_id)
                ->where('finish','yes')
                ->where('ResignStatus','no')->count();

            $finishLabour=0;                
            if($detailLabour || $appointedLabour){
            $finishLabour=$detailLabour->qty+$appointedLabour;
            }

            if($proposalLocal !=null){
            $proposalLocal=$proposalLocal->qty;
            }else{
            $proposalLocal=0;
            }
            if($proposalForeign !=null){
            $proposalForeign=$proposalForeign->qty;
            }else{
            $proposalForeign=0;
            }

            if($foreign !=null){
            $foreign=$foreign->qty;
            }else{
            $foreign=0;
            }
            if($local !=null){
            $local=$local->qty;
            }else{
            $local=0;
            }
            if($labourIncreaseForeign !=null){
            $labourIncreaseForeign=$labourIncreaseForeign->qty;
            }else{
            $labourIncreaseForeign=0;
            }
            if($labourIncreaseLocal !=null){
            $labourIncreaseLocal=$labourIncreaseLocal->qty;
            }else{
            $labourIncreaseLocal=0;
            }
            $totalLocalInc=$local+$labourIncreaseLocal;
            $totalForeignInc=$foreign+$labourIncreaseForeign;
            $totalForeign=$totalForeignInc +$foreignIncreaseNow +$proposalForeign;
            $totalLocal=$totalLocalInc+$localIncreaseNow+$proposalLocal;
            $micInfo=MICInformation::first();
            
        return view('labourDetail.labourIncreaseReplyLetter', compact('app_labourInc','application_head', 'letter_head','totalForeignInc','totalLocalInc','foreignIncreaseNow','localIncreaseNow','finishLabour','labourIncreaseForeign', 'labourIncreaseLocal' ,'totalForeign','totalLocal','proposalLocal','proposalForeign','micInfo'));

    }
    public function labourIncreaseSendBackUpdate(Request $request ){
        $increaseLabour= ApplicationDetailLabourIncrease::find($request->editId);
        $increaseLabour->update(['labourType_id' => $request->labourtype]);
        $increaseLabour->update(['position_id' => $request->position]);
        $increaseLabour->update(['quantity' => $request->qty]);
        Alert::success('Congrats', 'You\'ve Successfully Updated.');
        return redirect()->back();
    }

    // machine form 6 show for inprocess
    public function machineForm6Show($id)
    {
        $machineItems = ApprovedProposalMachine::
                    where('applicationHead_id', $id)
                    ->where('IsTaxExempted', '=', 1)
                    ->where('itemType_id', '=', 1)
                    ->where('machineType_id', '=', 1)
                    ->get();

        $buildingItems = ApprovedProposalMachine::
                    where('applicationHead_id', $id)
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
        $application_head=ApplicationHead::find($id);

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
        $micInfo=MICInformation::first();

        return view('machine.itemForm6ReplyLetter', compact('application_head', 'letter_head', 'machineItems', 'buildingItems', 'taxexempted', 'tax', 'receiver','micInfo'));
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
        $micInfo=MICInformation::first();

        return view('machine.itemInvoiceReplyLetter', compact('application_head', 'letter_head', 'machineItems', 'buildingItems', 'amount', 'invoices', 'micLetters', 'receiver','micInfo'));
    }

    // raw form 6 show for inprocess
    public function rawForm6Show($id)
    {
        $raws = ApplicationDetailAnnualRawForm6::
                    where('applicationHead_id', $id)
                    ->where('IsActive', '!=', 0)
                    ->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $products = AppDetailAnnualRawProduct::where('applicationHead_id', $id)
                    ->where('IsActive', '!=', 0)->get();

        return view('machine.itemForm6Show', compact('raws', 'item_attaches', 'item_data','products'));
    }

    // annual raw form 6 approve display
    public function rawForm6ReplyLetter($id)
    {
        $application_head=ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();

        $taxexempted = DB::table('application_detail_annual_raw_form6s')
                        ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
                        ->where('IsTaxExemptedCO', '=', 1)
                        ->where('applicationHead_id', '=', $id)
                        ->get();
        $micInfo=MICInformation::first();

        return view('machine.itemForm6ReplyLetter', compact('application_head', 'letter_head', 'raws', 'taxexempted','micInfo'));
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
        
        return view('machine.itemForm6Show', compact('raws', 'item_attaches', 'item_data','products'));
    }

    // annual raw tax approve display
    public function anRawTaxReplyLetter($id)
    {
        $application_head=ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();
        $micInfo=MICInformation::first();

        $tax = DB::table('application_detail_annual_raw_form6s')
                        ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
                        ->where('IsTaxExemptedCO', '=', 0)
                        ->where('applicationHead_id', '=', $id)
                        ->get();

        return view('machine.itemTaxReplyLetter', compact('application_head', 'letter_head', 'raws', 'tax','micInfo'));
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
            if($request->item[$raw->id] == $raw->id){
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

        if(abs($balanceTotal) > abs($proposaltotal)){
            
            return redirect()->back()->with('error', 'Your Imported total amount must not be greater than total amount in Proposal!');
        }else{
            $raws = ApplicationDetailRaw::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0);

            $raws->update([
                'status_id' => 1,
            ]);

            // invoice
            foreach ($invoices as $val) {
                $file = public_path() . $val->InvoiceAttach;
                $contract = public_path() . $val->SaleContractAttach;
                if (File::exists($file))
                    unlink($file);
                if (File::exists($contract))
                    unlink($contract);

                $attach = $request->file('invoice'.$val->id.'');
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'ItemAttach' . time() . '.' . $attach->getClientOriginalExtension();
                $attach->move($upload_path, $name);
                $fileAttach = '/item_attach/' . $name;
                $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3) . ' MB';

                $contract = $request->file('contract'.$val->id.'');
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'SaleContract' . time() . '.' . $contract->getClientOriginalExtension();
                $contract->move($upload_path, $name);
                $filecontract = '/item_attach/' . $name;
                $filecontractSize = number_format(File::size(public_path($filecontract)) / 1048576, 3) . ' MB';

                $val->update([
                    'InvoiceAttach' => $fileAttach,
                    'InvoiceFileSize' => $fileattachSize,
                    'SaleContractAttach' => $filecontract,
                    'SaleContractFileSize' => $filecontractSize,
                    'status_id' => 1,
                ]);
            }
            foreach ($micLetters as $att) {
                $file = public_path() . $att->LetterAttach;
                if (File::exists($file))
                    unlink($file);

                $attach = $request->file('letter'.$att->id.'');
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'permit' . time() . '.' . $attach->getClientOriginalExtension();
                $attach->move($upload_path, $name);
                $fileAttach = '/item_attach/' . $name;

                $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3) . ' MB';

                $att->update([
                    'LetterAttach' => $fileAttach,
                    'LetterFileSize' => $fileattachSize,
                    'status_id' => 1,
                ]);
            }
            foreach ($item_attaches as $att) {
                $file = public_path() . $att->path;
                if (File::exists($file))
                    unlink($file);

                $attach = $request->file('attach'.$att->id.'');
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'ItemAttach' . time() . '.' . $attach->getClientOriginalExtension();
                $attach->move($upload_path, $name);
                $fileAttach = '/item_attach/' . $name;

                $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3) . ' MB';

                $att->update([
                    'path' => $fileAttach,
                    'FileSize' => $fileattachSize,
                    'status_id' => 1,
                ]);
            }

            // update permit
            $item_data = ApplyItemData::where('applicationHead_id', $request->applicationHead_id)->where('status_id',0);
            if($item_data->count() != 0){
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
        $application_head=ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo=MICInformation::first();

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

        return view('machine.itemInvoiceReplyLetter', compact('application_head', 'letter_head', 'raws', 'amount', 'invoices', 'micLetters', 'receiver','micInfo'));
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
        $application_head=ApplicationHead::find($id);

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
        $micInfo=MICInformation::first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        return view('machine.itemInvoiceReplyLetter', compact('application_head', 'letter_head', 'raws', 'amount', 'item_data', 'invoices','micInfo', 'receiver', 'micLetters'));
    }

    // initial raw form 6 show for inprocess
    public function initialRawForm6Show($id)
    {
        $raws = ApplicationDetailInitialRaw::where('applicationHead_id', $id)->get();
        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        return view('machine.initialRawShow', compact('raws', 'item_attaches', 'invoices'));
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
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo=MICInformation::first();
        $raws = ApplicationDetailInitialRaw::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.initialRawReplyLetter', compact('application_head', 'letter_head', 'raws', 'invoices','micInfo'));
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
                            ->where('status_id',0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
                            ->where('status_id',0)->get();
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
                                    ->where('status_id',0)->get();
        $invoices = Invoice::where('applicationHead_id', $id)
                                    ->where('status_id',0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $request->applicationHead_id)->where('status_id', 0)->get();

        // invoice
        foreach ($invoices as $val) {
            $file = public_path() . $val->InvoiceAttach;
            if (File::exists($file))
                unlink($file);

            $attach = $request->file('invoice'.$val->id.'');
            $upload_path = public_path() . '/item_attach/';
            $name = Str::random(40) . 'ItemAttach' . time() . '.' . $attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/' . $name;

            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3) . ' MB';

            $val->update([
                'InvoiceAttach' => $fileAttach,
                'FileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        foreach ($micLetters as $att) {
            $file = public_path() . $att->LetterAttach;
            if (File::exists($file))
                unlink($file);

            $attach = $request->file('letter'.$att->id.'');
            $upload_path = public_path() . '/item_attach/';
            $name = Str::random(40) . 'permit' . time() . '.' . $attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/' . $name;

            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3) . ' MB';

            $att->update([
                'LetterAttach' => $fileAttach,
                'LetterFileSize' => $fileattachSize,
                'status_id' => 1,
            ]);
        }
        foreach ($item_attaches as $att) {
            // delete existing file
            $file = public_path() . $att->path;
                if (File::exists($file))
                    unlink($file);

            $attach = $request->file('attach'.$att->id.'');
            $upload_path = public_path() . '/item_attach/';
            $name = Str::random(40) . 'ItemAttach' . time() . '.' . $attach->getClientOriginalExtension();
            $attach->move($upload_path, $name);
            $fileAttach = '/item_attach/' . $name;

            $fileattachSize = number_format(File::size(public_path($fileAttach)) / 1048576, 3) . ' MB';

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
        $micInfo=MICInformation::first();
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

        return view('export.reexportReplyLetter', compact('application_head', 'letter_head', 'raws', 'item_data', 'appType_id', 'invoices','micInfo', 'micLetters', 'receiver'));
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
        $micInfo=MICInformation::first();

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

        return view('export.reexportReplyLetter', compact('application_head', 'letter_head', 'machines', 'item_data', 'appType_id', 'invoices','micInfo', 'micLetters', 'receiver'));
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
      
}