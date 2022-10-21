<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApplicationHead;
use App\Models\AppointedLabourOpening;
use App\Models\ApplicationDetailLabourIncrease;
use App\Models\ProposalEmployee;
use App\Models\ApprovedProposalMachine;
use App\Models\ApprovedProposalRaw;
use App\Models\ApplicationType;
use App\Models\CompanyAmendment;
use App\Models\InvestorAmendment;
use App\Models\ReplyLetterReceiver;
use App\Models\ApplyItemData;
use App\Models\ParentCompanyAmendment;
use App\Models\Profile;
use App\Models\Invoice;
use App\Models\InvestmentFormAmendment;
use App\Models\ApplicationDetailAnnualRawForm6;
use App\Models\ApplicationDetailDrawbackTI;
use App\Models\InvoiceAmendHistory;
use App\Models\ApplicationDetailInvoiceAmend;
use App\Models\ItemAttach;
use App\Models\ApplicationDetailInitialRaw;
use App\Models\DrawbackTIExport;
use App\Models\AppDetailIncreaseInvPeriod;
use App\Models\SaleRatioAmendment;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ChangeLocationofInvAmendHistory;
use App\Models\AppDetailChangeLocationofInv;
use App\Models\AppDetailCommercialDate;
use App\Models\ConstructionPeriodRenew;
use App\Models\ForeignCapitalBroughtExtend;
use App\Models\ForeignCapitalBroughtExtendHistory;
use App\Models\IncreaseInvPeriodAmendHistory;
use App\Models\InvestmentCapitalChange;
use App\Models\PermitLandOld;
use App\Models\PermitLandNew;
use App\Models\AppDetailStopEnterprise;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\LoanApproval;
use App\Models\TypeofBusinessAmendHistory;
use App\Models\AppDetailTypeofBusinessAmend;
use App\Models\BudgetInformation;
use App\Models\ForeignCurrencyTransfer;
use App\Models\FundRepatriationInformation;
use App\Models\InvestmentPlanChange;
use App\Models\InvestmentPlanChangeHistory;
use App\Models\ShareTransfer;
use App\Models\ShareTransferHistory;
use App\Models\MicApproveLetter;
use App\Models\OtherInvestmentPlanChange;
use App\Models\OtherInvestmentPlanChangeHistory;
use App\Models\PermitLand;
use App\Models\AmendAttachment;
use App\Models\AppDetailProductAmend;
use App\Models\MICInformation;
use App\Models\AppDetailRawAmend;
use App\Models\ProductAmendHistory;
use App\Models\AskQuestion;
use App\Models\AppDetailProductAmendIncreaseRaw;
use App\Models\ApplicationDetailMachineAmend;

class FormController extends Controller
{
    public function printLabourReply($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        // dd($approveLetter[0]->LetterNo);

        $application_details = $application_head->application_detail_labours;

        return view('labourDetail.printLabourReply', compact('application_details','application_head', 'letter_head','micInfo'));
    }

    public function printLabourIncreaseReply($id)
    {
        // dd($id);
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $app_labourInc = $application_head->app_detail_labour_increases;
        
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
            $proposalLocal=ProposalEmployee::where('user_id',$application_head->user_id)
                            ->select(DB::raw('SUM(quantity) as qty'))
                            ->where('labourType_id',2)
                            ->groupBy('labourType_id')->first();

            $proposalForeign=ProposalEmployee::where('user_id',$application_head->user_id)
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

        return view('labourDetail.printLabourIncreaseReply', compact('app_labourInc','application_head', 'letter_head','totalForeignInc','totalLocalInc','foreignIncreaseNow','localIncreaseNow','finishLabour','labourIncreaseForeign', 'labourIncreaseLocal' ,'totalForeign','totalLocal','proposalLocal','proposalForeign','micInfo'));
    }

    // print machine form 6
    public function printMachineForm6($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $machineItems = ApprovedProposalMachine::where('applicationHead_id', '=', $id)
                    ->where('IsTaxExemptedCO', '=', 1)
                    ->where('itemType_id', '=', 1)
                    ->where('machineType_id', '=', 1)
                    ->get();

        $buildingItems = ApprovedProposalMachine::where('applicationHead_id', '=', $id)
                    ->where('IsTaxExemptedCO', '=', 1)
                    ->where('itemType_id', '=', 1)
                    ->where('machineType_id', '=', 2)
                    ->get();

        $machineItemTax = ApprovedProposalMachine::where('IsTaxExemptedCO', '=', 0)
                    ->where('itemType_id', '=', 1)
                    ->where('machineType_id', '=', 1)
                    ->where('applicationHead_id', '=', $id)
                    ->get();

        $buildingItemTax = ApprovedProposalMachine::where('IsTaxExemptedCO', '=', 0)
                    ->where('itemType_id', '=', 1)
                    ->where('machineType_id', '=', 2)
                    ->where('applicationHead_id', '=', $id)
                    ->get();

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

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.printItemTaxExempted', compact('application_head', 'letter_head', 'machineItems', 'buildingItems', 'taxexempted', 'tax', 'machineItemTax', 'buildingItemTax', 'receiver','micInfo'));
    }

    // print raw form 6
    public function printRawForm6($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', '=', $id)
                    ->where('IsTaxExemptedCO', '=', 1)
                    ->get();

        $rawTax = ApplicationDetailAnnualRawForm6::where('applicationHead_id', '=', $id)
                    ->where('IsTaxExemptedCO', '=', 0)
                    ->get();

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
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.printItemTaxExempted', compact('application_head', 'letter_head', 'raws', 'taxexempted', 'tax', 'rawTax', 'receiver','micInfo'));
    }

    // print raw form 6
    public function printAnnualRawTax($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = ApplicationDetailAnnualRawForm6::where('applicationHead_id', $id)->get();
        
        $tax = DB::table('application_detail_annual_raw_form6s')
                        ->select(DB::raw('COUNT(*) as count, SUM(TotalPrice) as amount'))
                        ->where('IsTaxExemptedCO', '=', 0)
                        ->where('applicationHead_id', '=', $id)
                        ->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.printItemTax', compact('application_head', 'letter_head', 'raws', 'tax', 'receiver','micInfo'));
    }

    public function printMachineInvoice($id)
    {
        $micInfo=MICInformation::first();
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

        return view('machine.printItemInvoice', compact('application_head', 'letter_head', 'machineItems', 'buildingItems', 'amount', 'invoices', 'micLetters', 'receiver','micInfo'));
    }

    // raw invoice (tax exempted)
    public function printRawInvoice($id)
    {
        $micInfo=MICInformation::first();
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

        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.printItemInvoice', compact('application_head', 'letter_head', 'raws', 'amount', 'invoices', 'micLetters', 'receiver','micInfo'));
    }

    // print initial raw form 6
    public function printInitialRaw($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = ApplicationDetailInitialRaw::where('applicationHead_id', $id)->get();

        $item_attaches = ItemAttach::where('applicationHead_id', $id)->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('machine.printInitialRaw', compact('application_head', 'letter_head', 'raws', 'item_attaches', 'invoices','micInfo', 'receiver'));
    }

     //print investor amend
     public function printInvestorAmendReply($id){

        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $investorAmend=InvestorAmendment::where('applicationHead_id',$application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $profile=Profile::where('user_id',$application_head->user_id)->first();
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','investorAmend','profile','micInfo'));
    }
    //print company amend
    public function printCompanyAmendReply($id){
        // dd($id);
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $companyAmend=CompanyAmendment::where('applicationHead_id',$application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $profile=Profile::where('user_id',$application_head->user_id)->first();
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','companyAmend','profile','micInfo'));
    }
    //print parent company amend
    public function printParentAmendReply($id){
        // dd($id);
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $parentComAmend=ParentCompanyAmendment::where('applicationHead_id',$application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $profile=Profile::where('user_id',$application_head->user_id)->first();
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','parentComAmend','profile','micInfo'));
    }
    //print form of invest amend
    public function printFormofInvestAmendReply($id){
        // dd($id);
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $investForm=InvestmentFormAmendment::where('applicationHead_id',$application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $profile=Profile::where('user_id',$application_head->user_id)->first();
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','investForm','profile','micInfo'));
    }
    
    //print share transfer
    public function printShareTransfer($id){
        $application_head=ApplicationHead::find($id);
        $profile=Profile::where('id', $application_head->profile_id)->first();
        $shareTransfer=ShareTransfer::where('applicationHead_id',$application_head->id)->get();
        $shareTransferHistory=ShareTransferHistory::where('applicationHead_id',$application_head->id)->get();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo=MICInformation::first();
        return view("finance.printShareTransferReplyLetter",compact('profile','application_head','shareTransfer','shareTransferHistory', 'letter_head','receiver','micInfo'));

    }
    //print investment plan change
    public function printInvestmentPlanChange($id){
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $profile=Profile::where('id', $application_head->profile_id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $capital = InvestmentPlanChange::where('applicationHead_id', $id)->first();
        $capitalHistory = InvestmentPlanChangeHistory::where('applicationHead_id', $id)->first();
        $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $id)->get();
        $otherCapitalHistory = OtherInvestmentPlanChangeHistory::where('applicationHead_id', $id)->get();

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view("finance.printChangeInvestmentPlanReplyLetter",compact('profile','application_head', 'letter_head','receiver','capital','capitalHistory','otherCapital','otherCapitalHistory','micInfo'));

    }

    //print foreign currency transfer 
    public function printForeignCurrencyTransfer($id){
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        $budgetInfo=BudgetInformation::where('applicationHead_id',$application_head->id)->get();
        

        $budgetYearStart=BudgetInformation::where('applicationHead_id',$application_head->id)->first();
        $budgetYearEnd=BudgetInformation::where('applicationHead_id',$application_head->id)
                        ->orderBy('id','desc')->first();
        $budgetYearStart=$budgetYearStart->budgetYear;
        $budgetYearEnd=$budgetYearEnd->budgetYear;
        $fundData=FundRepatriationInformation::where('applicationHead_id',$application_head->id);
        $fundInfo =$fundData->get();
         
        $fundTotal=$fundData->select(DB::raw('SUM(repatriateAmount) as fundTotal'))
                            ->groupBy('applicationHead_id')->first();
        $fundTotal=$fundTotal->fundTotal;

        $foreignCurrency=ForeignCurrencyTransfer::where('applicationHead_id',$application_head->id)->first();        
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view("finance.printForeignCurrencyTransferReplyLetter",compact('application_head','budgetInfo','fundInfo','letter_head','foreignCurrency','budgetYearStart','budgetYearEnd','fundInfo','fundTotal','micInfo'));

    }
    // Export (print)
    // print raw reexport
    public function printRawReexport ($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        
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

        return view('export.printReexport', compact('application_head', 'letter_head', 'raws', 'item_data', 'appType_id', 'invoices','micInfo', 'micLetters', 'receiver'));
    }

    // machine reexport
    public function printMachineReexport ($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
     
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

        return view('export.printReexport', compact('application_head', 'letter_head', 'machines', 'item_data', 'appType_id', 'invoices','micInfo', 'micLetters', 'receiver'));
    }

    // machine return (tax exempt)
    public function printMachineReturn($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();                      
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $machines = DB::table('application_detail_return_machines as ar')
                        ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
                        ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
                        ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                        ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                        ->where('ar.applicationHead_id', $id)
                        ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate', 'am.Unit')
                        ->get();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('import.printReturnItem', compact('application_head', 'letter_head', 'machines', 'appType_id', 'invoices', 'receiver','micInfo'));
    }

    // raw return (tax exempt/ tax)
    public function printRawReturn($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();                      
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $raws = DB::table('application_detail_return_raws as ar')
                        ->join('application_detail_raws as ad', 'ad.id', 'ar.invoice_raw_id')
                        ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
                        ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                        ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                        ->where('ar.applicationHead_id', $id)
                        ->select('ar.*', 'am.Description', 'am.Qty', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate', 'am.Unit')
                        ->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('import.printReturnItem', compact('application_head', 'letter_head', 'raws', 'appType_id', 'invoices', 'receiver','micInfo'));
    }

    // machine amend
    public function printMachineAmend($id)
    {
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();                      
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $amends = ApplicationDetailMachineAmend::where('applicationHead_id', $id)
                ->where('IsActive', '!=', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('amendments.item.printItemAmend', compact('application_head', 'letter_head', 'micInfo','receiver', 'amends', 'micLetters'));
    }

    // raw amend
    public function printRawAmend($id)
    {
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();                      
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $amends = AppDetailRawAmend::where('applicationHead_id', $id)
                ->where('IsActive', '!=', 0)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('amendments.item.printItemAmend', compact('application_head', 'letter_head', 'micInfo','receiver', 'amends', 'micLetters'));
    }

    public function printInvoiceAmend($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        $user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();                      
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $histories = InvoiceAmendHistory::where('applicationHead_id', $id)->get();
        $amends = ApplicationDetailInvoiceAmend::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('amendments.item.printInvoiceAmend', compact('application_head', 'letter_head', 'histories', 'amends', 'micLetters', 'receiver','micInfo'));
    }

    public function printDrawBackTI($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $items = ApplicationDetailDrawbackTI::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('machine.printDrawbackTI', compact('application_head','letter_head', 'invoices','micInfo', 'items', 'micLetters', 'receiver'));
    }

    public function printDrawBackTIExport($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $items = DrawbackTIExport::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('machine.printDrawbackTI', compact('application_head','letter_head', 'invoices', 'micInfo', 'items', 'micLetters', 'receiver'));
    }

    public function printRepairAndReturn ($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
     
        $machines = DB::table('application_detail_return_and_repairs as ar')
                    ->join('application_detail_machines as ad', 'ad.id', 'ar.invoice_machine_id')
                    ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
                    ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->where('ar.applicationHead_id', $id)
                    ->select('ar.*', 'am.Description', 'am.Qty', 'am.Unit', 'am.UnitPrice', 'sec_hs_code_gps.code', 'ad.ImportQty', 'ah.ApprovedDate')
                    ->get();  
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $micLetters = MicApproveLetter::where('applicationHead_id', $id)->get();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        return view('export.printRepairAndReturn', compact('application_head', 'letter_head', 'machines', 'appType_id', 'invoices','micInfo', 'receiver', 'micLetters'));
    }

    public function printFinishGood($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $appType_id = $application_head->applicationType_id;
        //$user_id = $application_head->user_id;

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        
        $products = DB::table('application_detail_finished_goods as ad')
                    ->join('app_detail_annual_raw_products as am', 'ad.product_id', '=', 'am.id')
                    ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
                    ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                    ->select('ad.*', 'am.Description', 'hs_codes.code', 'am.Unit', 'am.UnitPrice', 'am.Qty', 'ah.Year')
                    ->where('ad.applicationHead_id', $id)
                    ->get();
        
        $invoices = Invoice::where('applicationHead_id', $id)->get();
        $item_data = ApplyItemData::where('applicationHead_id', $id)->first();

        return view('export.printFinishGood', compact('application_head', 'letter_head', 'products', 'item_data', 'appType_id', 'invoices','micInfo'));
    }

    public function printIncreaseInvPeriod($id){
        // dd($id);
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();   
        $history = IncreaseInvPeriodAmendHistory::where('applicationHead_id', $id)->first();       
        $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id',$application_head->id)->first();
        $profile = Profile::find($application_head->profile_id);
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','amend', 'history', 'profile','micInfo'));
    }

    public function printSaleRatioAmendReply($id){
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $saleRatioAmend=SaleRatioAmendment::where('applicationHead_id',$application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('amendments.printSaleRatioAmendmentReplyLetter',compact('application_head','letter_head','saleRatioAmend','receiver','micInfo'));
    }

    public function printChangeLocOfInv($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $oldPermitLand = PermitLandOld::where('applicationHead_id', $id)->first();
        $newPermitLand = PermitLandNew::where('applicationHead_id', $id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('amendments.land.printChangeLocOfInv', compact('application_head', 'letter_head', 'oldPermitLand', 'newPermitLand', 'receiver','micInfo'));
    }

    public function printChangeLocOfInvAmend($id){
        // dd($id);
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();   
        $history = IncreaseInvPeriodAmendHistory::where('applicationHead_id', $id)->first();       
        $amend = PermitLandNew::where('applicationHead_id', $id)->first();
        $profile = Profile::find($application_head->profile_id);
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','amend', 'history', 'profile','micInfo'));
    }

    public function printCommercialDate($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $commercialDate = AppDetailCommercialDate::where('applicationHead_id', $id)->first();
        return view('inspection.printCommercialDate', compact('application_head', 'letter_head', 'commercialDate','micInfo'));
    }

    public function printForeignCapitalExtend($id){ 
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $profile = Profile::find($application_head->profile_id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $foreignCapital = ForeignCapitalBroughtExtend::where('applicationHead_id', $id)->first();
        $foreignCapitalHistory = ForeignCapitalBroughtExtendHistory::where('applicationHead_id', $id)->get();
        $permitYear=0;
        $permitMonth=0;
  
        foreach($foreignCapitalHistory as $result){
            $permitYear +=$result->foreign_capital->capital_brought_year;
            $permitMonth +=$result->foreign_capital->capital_brought_month;
        }

        if($permitMonth > 12){
            $permitYear=$permitYear+1;
            $permitMonth=$permitMonth-12;
        }
        $permit='';
        if($permitYear !=0 && $permitMonth !=0){
            $permit=$this->en2mmNumber($permitYear).'နှစ်'.$this->en2mmNumber($permitMonth);
        }else if($permitYear == 0 && $permitMonth !=0){
            $permit=$this->en2mmNumber($permitMonth).'လ';
        }else{
            $permit=$this->en2mmNumber($permitYear).'နှစ်';
        }
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','foreignCapital','foreignCapitalHistory','profile','permit','micInfo'));
    }
    public function printInvestmentCapital($id){
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $profile = Profile::find($application_head->profile_id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $investmentCapital = InvestmentCapitalChange::where('applicationHead_id', $id)->first();
        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','investmentCapital','profile','micInfo'));
    }

    public function printTemporaryStopEnterprise($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $stopPeriod = AppDetailStopEnterprise::where('applicationHead_id', $id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('inspection.printTemporaryStopEnterprise', compact('application_head', 'letter_head', 'receiver', 'stopPeriod','micInfo'));
    }    
    public function printConstructionPeriodRenew($id){
        $micInfo=MICInformation::first();
        $application_head=ApplicationHead::find($id);
        $constructionPeriod = ConstructionPeriodRenew::where('applicationHead_id', $id)->first();
        $profile=Profile::where('id',$application_head->profile_id)->first();
        return view('inspection.printConstructionPeriodRenewReplyLetter',compact('application_head','constructionPeriod','profile','micInfo'));
    }

    public function printReinvestProfit($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;

        $reinvest = AppDetailReinvestmentAmount::where('applicationHead_id', $id)->first();
        $isTaxIncentive = AmendAttachment::where('applicationHead_id', $id)
                            ->where('attach_description_id', 51)->count();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('finance.printReinvestProfit', compact('application_head', 'letter_head', 'reinvest', 'isTaxIncentive', 'receiver','micInfo'));
    }
    public function printLoanApproval($id){

        $application_head = ApplicationHead::find($id);

        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo=MICInformation::first();
        $loanApproval = LoanApproval::where('applicationHead_id', $id)->first();
        return view('finance.printApprovalForLoanReplyLetter', compact('application_head', 'letter_head', 'loanApproval','receiver','micInfo'));
    }
    public function printLandLeaseContract($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('finance.printLandLeaseContract', compact('application_head', 'letter_head', 'receiver','micInfo'));
    } 

    public function printAmendProduct($id)
    {
        $micInfo = MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $historyProducts = ProductAmendHistory::where('applicationHead_id', $id)->get();
        $amendProducts = AppDetailProductAmend::where('applicationHead_id', $id)
                            ->where('IsEdit', '!=', NULL)
                            ->where('IsActive', '!=', 0)->get(); 
        $amendRaws = AppDetailProductAmendIncreaseRaw::where('applicationHead_id', $id)->get();
        $question = AskQuestion::where('applicationHead_id', $id)->first();
        
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('amendments.item.printAmendProduct', compact('application_head', 'letter_head', 'receiver', 'amendProducts','micInfo', 'historyProducts', 'question', 'amendRaws'));
    }

    public function printChangeTypeOfBusiness($id){
        // dd($id);
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();   
        $history = TypeofBusinessAmendHistory::where('applicationHead_id', $id)->first();       
        $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id',$application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $profile = Profile::find($application_head->profile_id);

        return view('amendments.printPermitAmendmentReplyLetter',compact('application_head','letter_head','amend', 'history','profile','micInfo'));
    }

    public function printChangeBusinessSystem($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $profile = Profile::find($application_head->profile_id);
        return view('amendments.item.printChangeBusinessSystem', compact('application_head', 'letter_head', 'receiver', 'profile','micInfo'));
    }

    public function printAmendContract($id)
    {
        $micInfo=MICInformation::first();
        $application_head = ApplicationHead::find($id);

        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();           
            
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();

        return view('finance.printAmendContract', compact('application_head', 'letter_head', 'receiver','micInfo'));
    }   
    public function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀','၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
  
        return str_replace($en, $my, (string) $content);
    }
}
