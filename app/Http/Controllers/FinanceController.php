<?php

namespace App\Http\Controllers;

use App\Models\AmendAttachment;
use App\Models\AppDetailAmendContract;
use App\Models\AppDetailLandLeaseContract;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\Attachment;
use App\Models\BudgetInformation;
use App\Models\BuildingInformation;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ForeignCurrencyTransfer;
use App\Models\FundRepatriationInformation;
use App\Models\InvestmentPlanChange;
use App\Models\InvestmentPlanChangeHistory;
use App\Models\LandLeaseContractHistory;
use App\Models\LandType;
use App\Models\LoanApproval;
use App\Models\LoanApprovalHistory;
use App\Models\LoanInformation;
use App\Models\LoanType;
use App\Models\Nationality;
use App\Models\OtherInvestmentPlanChange;
use App\Models\OtherInvestmentPlanChangeHistory;
use App\Models\OtherProposalCapital;
use App\Models\Profile;
use App\Models\ProposalCapital;
use App\Models\ProposalLand;
use App\Models\Shareholder;
use App\Models\ShareTransfer;
use App\Models\ShareTransferHistory;
use App\Models\SubLeaseLandReport;
use App\Traits\AppHeadTrait;
use GuzzleHttp\Psr7\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class FinanceController extends Controller
{
    use AppHeadTrait;

    public function loanApproval()
    {
        $loan = LoanInformation::where('user_id', Auth::user()->id)
            ->where('LoanInfo', 'Foreign')->get();
        $loanType = LoanType::all();
        $currency = Currency::all();

        return view('finance.approvalForLoan', compact('loan', 'loanType', 'currency'));
    }

    public function loanApprovalStore(Request $request)
    {
        $allFiles = $request->allFiles();
        $other_attach_key = ['addAttach'];
        fileValidate($allFiles, $other_attach_key);
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $subject = '';

        $orgName = null;
        $amount = null;
        $rate = null;
        $foreignBank = null;
        $localBank = null;
        $orgId = null;
        $checkLoanRemove = null;
        $loanType = null;
        if ($request->loanRadio == 1) {
            $subject = 'ပြည်ပချေးငွေ ချေးယူခွင့်ပြုပါ တင်ပြလာခြင်းကိစ္စ';
            $orgName = $request->orgName;
            $amount = $request->amount;
            $loanType = $request->loanType;
            $rate = $request->rate;
            $foreignBank = $request->foreignBank;
            $localBank = $request->localBank;
        } else {
            $subject = 'ပြည်ပချေးငွေ ပြောင်းလဲခွင့်ပြုပါ တင်ပြလာခြင်းကိစ္စ';
            $orgId = $request->changeLoanOrg;
            $orgName = $request->changeOrg;
            $amount = $request->changeAmount;
            $rate = $request->changeRate;
            $checkLoanRemove = $request->loanChanges;
            $loanType = $request->loanType_id;
        }

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(38);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);
        $application_head = ApplicationHead::create([
            'permitType_id' => $permitType_id,
            'applicationType_id' => 38,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'reason' => $request->amendReason,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        $loanInfo = LoanInformation::where('profile_id', $profile->id)
            ->where('LoanInfo', 'Foreign')->get();

        // loanRadio == 1 ? loanApproval:loanRemove
        LoanApproval::create([
            'loan_info_id' => $orgId,
            'applicationHead_id' => $application_head->id,
            'loanType_id' => $loanType,
            'loanAmendType' => $request->loanRadio,
            'LoanOrganization' => $orgName,
            'LoanAmount' => $amount,
            'interest' => $rate,
            'inCashMMK' => $request->inCashMMK,
            'inCashUSD' => $request->inCashUSD,
            'inKindMMK' => $request->inKindMMK,
            'inKindUSD' => $request->inKindUSD,

            'originalCapital' => $request->originalCapital,
            'changeCapital' => $request->changeCapital,
            'originalLoan' => $request->originalLoan,
            'changeLoan' => $request->changeLoan,
            'originalAmount' => $request->originalAmount,
            'changeAmount' => $request->changeTotalInvestAmt,
            'currency_id' => $request->currency,
            'check_loan_remove' => $checkLoanRemove,
            'check_invest_amt_change' => $request->investChanges,
        ]);

        foreach ($loanInfo as $result) {
            LoanApprovalHistory::create([
                'applicationHead_id' => $application_head->id,
                'loanType_id' => $result->LoanType,
                'profile_id' => $profile->id,
                'LoanOrganization' => $result->LoanOrganization,
                'LoanAmount' => $result->LoanAmount,
                'interest' => $result->interest,
            ]);
        }

        $att1 = null;
        $coverLetterFileSize = null;
        if ($request->file('coverLetter')) {
            $coverLetter = $request->file('coverLetter');
            $coverLetter = $this->storeAttachments($coverLetter);
            $coverLetterFileSize = $coverLetter->fileSize;
            $att1 = $coverLetter->attachPath;
        }
        $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

        $att2 = null;
        $bodFileSize = null;
        if ($request->file('bod')) {
            $bod = $request->file('bod');
            $bod = $this->storeAttachments($bod);
            $bodFileSize = $bod->fileSize;
            $att2 = $bod->attachPath;
        }
        $this->createAttach($att2, $bodFileSize, 21, $application_head->id);

        $att3 = null;
        $loanAgreementAttFileSize = null;
        if ($request->file('loanAgreement')) {
            $loanAgreement = $request->file('loanAgreement');
            $loanAgreement = $this->storeAttachments($loanAgreement);
            $loanAgreementAttFileSize = $loanAgreement->fileSize;
            $att3 = $loanAgreement->attachPath;
        }
        $this->createAttach($att3, $loanAgreementAttFileSize, 42, $application_head->id);

        $att4 = null;
        $investPlantAttFileSize = null;
        if ($request->file('investPlan')) {
            $investPlan = $request->file('investPlan');
            $investPlan = $this->storeAttachments($investPlan);
            $investPlantAttFileSize = $investPlan->fileSize;
            $att4 = $investPlan->attachPath;
        }
        $this->createAttach($att4, $investPlantAttFileSize, 43, $application_head->id);

        $att5 = null;
        $centralBankAttFileSize = null;
        if ($request->file('centralBankAtt')) {
            $centralBank = $request->file('centralBankAtt');
            $centralBank = $this->storeAttachments($centralBank);
            $centralBankAttFileSize = $centralBank->fileSize;
            $att5 = $centralBank->attachPath;
        }
        $this->createAttach($att5, $centralBankAttFileSize, 88, $application_head->id);

        $i = 0;
        $Description = $request->descAttach;
        $FilePath = $request->file('addAttach');
        if ($FilePath) {
            foreach ($FilePath as $file) {
                if ($file) {
                    $att = $this->storeAdditionalAttachments($file, '/loan_approval/');
                    $fileSize = $att->fileSize;
                    $name = $att->attachPath;
                    $this->createAdditionalAttach($name, $fileSize, $Description[$i], $application_head->id);
                    $i++;
                }
            }
        }
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function getLoan(Request $request)
    {
        $loanInfo = LoanInformation::where('id', $request->loan_id)->first();

        return response()->json([
            'loanInfo' => $loanInfo,
        ]);
    }

     // reinvest profit within one year
     public function applyReinvestment()
     {
         return view('finance.applyReinvestment');
     }

     public function submitReinvestment(Request $request)
     {
        $allFiles = $request->allFiles();
        $other_attach_key = [];
        fileValidate($allFiles, $other_attach_key);
         $profile = Profile::where('user_id', Auth::user()->id)->first();

         $subject = 'ပြန်လည်ရင်းနှီးမြှုပ်နှံခွင့်ပြုပါရန် တင်ပြခြင်းကိစ္စ';

         $rId = $this->referenceIdGenerate();

         $appType = ApplicationType::find(39);
         $section_id = $appType->section_id;
         $permitType_id = $this->permitTypeGenerate($appType, $profile);

         $application_head = ApplicationHead::create([
             'permitType_id' => $permitType_id,
             'applicationType_id' => 39,
             'section_id' => $section_id,
             'status_id' => 1,
             'InvestorApplyTimes' => 1,
             'ReferenceID' => (string) $rId,
             'user_id' => Auth::user()->id,
             'profile_id' => $profile->id,
             'subject' => $subject,
             'businessActivity_id' => $profile->businessActivity_id,
             'FirstApplyDate' => now(),
             'FinalApplyDate' => now(),
         ]);

         AppDetailReinvestmentAmount::create([
             'applicationHead_id' => $application_head->id,
             'user_id' => Auth::user()->id,
             'BudgetYear' => $request->budgetYear,
             'ReinvestBudgetYear' => $request->reinvestYear,
             'FromDate' => $request->fromDate,
             'ToDate' => $request->toDate,
             'Profit' => $request->profit,
         ]);

         $att1 = null;
         $coverLetterFileSize = null;
         if ($request->file('coverLetter')) {
             $coverLetter = $request->file('coverLetter');
             $coverLetter = $this->storeAttachments($coverLetter);
             $coverLetterFileSize = $coverLetter->fileSize;
             $att1 = $coverLetter->attachPath;
         }
         $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

         $att2 = null;
         $auditReportFileSize = null;
         if ($request->file('auditReport')) {
             $auditReport = $request->file('auditReport');
             $auditReport = $this->storeAttachments($auditReport);
             $auditReportFileSize = $auditReport->fileSize;
             $att2 = $auditReport->attachPath;
         }
         $this->createAttach($att2, $auditReportFileSize, 49, $application_head->id);

         $att3 = null;
         $taxincentiveFileSize = null;
         if ($request->file('taxincentive')) {
             $taxincentive = $request->file('taxincentive');
             $taxincentive = $this->storeAttachments($taxincentive);
             $taxincentiveFileSize = $taxincentive->fileSize;
             $att3 = $taxincentive->attachPath;
         }
         $this->createAttach($att3, $taxincentiveFileSize, 50, $application_head->id);

         $att4 = null;
         $form6AttFileSize = null;
         if ($request->file('form6Att')) {
             $form6Att = $request->file('form6Att');
             $form6Att = $this->storeAttachments($form6Att);
             $form6AttFileSize = $form6Att->fileSize;
             $att4 = $form6Att->attachPath;
         }
         $this->createAttach($att4, $form6AttFileSize, 28, $application_head->id);

         $att5 = null;
         $evidenceOfinvFileSize = null;
         if ($request->file('evidenceOfinv')) {
             $evidenceOfinv = $request->file('evidenceOfinv');
             $evidenceOfinv = $this->storeAttachments($evidenceOfinv);
             $evidenceOfinvFileSize = $evidenceOfinv->fileSize;
             $att5 = $evidenceOfinv->attachPath;
         }
         $this->createAttach($att5, $evidenceOfinvFileSize, 51, $application_head->id);

         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
     }

     public function landLeaseContract()
     {
         $lands = ProposalLand::where('user_id', Auth::user()->id)
             ->get();
         $landType = LandType::all();
         $searchLand = '';

         return view('finance.landLeaseContract', compact('lands', 'searchLand', 'landType'));
     }

     public function searchLand(Request $request)
     {
         $searchLand = ProposalLand::find($request->id);
         $buildings = BuildingInformation::where('land_id', $searchLand->id)->get();

         return response()->json([
             'data' => $searchLand,
             'buildings' => $buildings,
         ]);
     }

     public function addBuilding(Request $request)
     {
         $validator = Validator::make($request->all(), [
             'qty' => 'required',
             'floor' => 'required',
             'area' => 'required',
         ]);
         // dd($request);
         if ($validator->fails()) {
             return response()->json([
                 'status' => 400,
                 'errors' => $validator->getMessageBag(),
             ]);
         } else {
             $profile = Profile::where('user_id', Auth::user()->id)->first();

             BuildingInformation::create([
                 'user_id' => Auth::user()->id,
                 'profile_id' => $profile->id,
                 'land_id' => $request->land_id,
                 'qty' => $request->qty,
                 'unit' => $request->unit,
                 'area' => $request->area,
                 'floor' => $request->floor,
             ]);

             return response()->json([
                 'status' => 200,
                 'message' => 'Successfully added building information.',
             ]);
         }
     }

     public function getBuilding(Request $request)
     {
         $buildingInfo = BuildingInformation::where('user_id', Auth::user()->id)
             ->where('land_id', $request->land_id)
             ->get();

         return response()->json([
             'buildingInfo' => $buildingInfo,
         ]);
     }

     public function deleteBuilding(Request $request)
     {
         $buildingInfo = BuildingInformation::find($request->buildingInfo);
         $buildingInfo->delete();

         return response()->json([
             'status' => 200,
             'message' => 'Deleted Successfully',
         ]);
     }

     public function submitlandLeaseContract(Request $request)
     {
        $allFiles = $request->allFiles();
        $o_key = [];
        fileValidate($allFiles, $o_key);
         $profile = Profile::where('user_id', Auth::user()->id)->first();

         $subject = 'မြေငှားစာချုပ်ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';

         $rId = $this->referenceIdGenerate();

         $appType = ApplicationType::find(40);
         $section_id = $appType->section_id;
         $permitType_id = $this->permitTypeGenerate($appType, $profile);
         $application_head = ApplicationHead::create([
             'permitType_id' => $permitType_id,
             'applicationType_id' => 40,
             'section_id' => $section_id,
             'status_id' => 1,
             'InvestorApplyTimes' => 1,
             'ReferenceID' => (string) $rId,
             'user_id' => Auth::user()->id,
             'profile_id' => $profile->id,
             'subject' => $subject,
             'businessActivity_id' => $profile->businessActivity_id,
             'FirstApplyDate' => now(),
             'FinalApplyDate' => now(),
         ]);

         foreach ($request->original as $key => $val) {
             AppDetailAmendContract::create([
                 'applicationHead_id' => $application_head->id,
                 'user_id' => Auth::user()->id,
                 'Original' => $request->original[$key],
                 'Amend' => $request->amend[$key],
             ]);
         }

         // if radio btn is yes and choose land select box
         if ($request->land_id != '' && $request->landContract == 1) {
             $land = ProposalLand::find($request->land_id);

             LandLeaseContractHistory::create([
                 'applicationHead_id' => $application_head->id,
                 'user_id' => Auth::user()->id,
                 'leaseStartDate' => $land->leaseStartDate,
                 'leaseEndDate' => $land->leaseEndDate,
                 'leasePeriod' => $land->leasePeriod,
                 'OwnerType' => $land->OwnerType,
                 'Name' => $land->Name,
                 'CompanyName' => $land->CompanyName,
                 'CompanyRegistrationNo' => $land->CompanyRegistrationNo,
                 'GovernmentName' => $land->GovernmentName,
                 'ContactName' => $land->ContactName,
                 'ContactPosition' => $land->ContactPosition,
                 'ContactPhone' => $land->ContactPhone,
                 'ContactEmail' => $land->ContactEmail,
                 'landAreaAcres' => $land->landAreaAcres,
                 'landType' => $land->landType,
                 'leasePriceOneYear' => $land->leasePriceOneYear,
                 'leasePriceOneMonth' => $land->leasePriceOneMonth,
                 'currency_id' => $land->currency_id,
                 'DetailAddress' => $land->DetailAddress,
                 'rentTypes' => $land->rentTypes,
                 'otherRental' => $land->otherRental,
             ]);

             AppDetailLandLeaseContract::create([
                 'applicationHead_id' => $application_head->id,
                 'user_id' => Auth::user()->id,
                 'land_id' => $request->land_id,
                 'leaseStartDate' => $request->landRentFrom,
                 'leaseEndDate' => $request->landRentTo,
                 'leasePeriod' => $request->leasePeriod,
                 'OwnerType' => $request->landOwnerType,
                 'Name' => $request->landIndName,
                 'CompanyName' => $request->landComName,
                 'CompanyRegistrationNo' => $request->landComReg,
                 'GovernmentName' => $request->landGovName,
                 'ContactName' => $request->landContactName,
                 'ContactPosition' => $request->landContactPosition,
                 'ContactPhone' => $request->landContactPhone,
                 'ContactEmail' => $request->landContactEmail,
                 'landAreaAcres' => $request->landArea,
                 'landType' => $request->landType,
                 'leasePriceOneYear' => $request->landLeasePriceYear,
                 'leasePriceOneMonth' => $request->landLeasePriceMonth,
                 'currency_id' => $request->currency,
                 'DetailAddress' => $request->landAddress,
                 'rentTypes' => $request->rentTypeCheck,
                 'otherRental' => $request->otherRental,
             ]);
         }

         $att1 = null;
         $coverLetterFileSize = null;
         if ($request->file('coverLetter')) {
             $coverLetter = $request->file('coverLetter');
             $coverLetter = $this->storeAttachments($coverLetter);
             $coverLetterFileSize = $coverLetter->fileSize;
             $att1 = $coverLetter->attachPath;
         }
         $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

         $att2 = null;
         $oldContractFileSize = null;
         if ($request->file('oldContract')) {
             $oldContract = $request->file('oldContract');
             $oldContract = $this->storeAttachments($oldContract);
             $oldContractFileSize = $oldContract->fileSize;
             $att2 = $oldContract->attachPath;
         }
         $this->createAttach($att2, $oldContractFileSize, 55, $application_head->id);

         $att3 = null;
         $newContractFileSize = null;
         if ($request->file('newContract')) {
             $newContract = $request->file('newContract');
             $newContract = $this->storeAttachments($newContract);
             $newContractFileSize = $newContract->fileSize;
             $att3 = $newContract->attachPath;
         }
         $this->createAttach($att3, $newContractFileSize, 56, $application_head->id);

         $att4 = null;
         $micLandContractFileSize = null;
         if ($request->file('micLandContract')) {
             $micLandContract = $request->file('micLandContract');
             $micLandContract = $this->storeAttachments($micLandContract);
             $micLandContractFileSize = $micLandContract->fileSize;
             $att4 = $micLandContract->attachPath;
         }
         $this->createAttach($att4, $micLandContractFileSize, 57, $application_head->id);

         $att5 = null;
         $govLandContractFileSize = null;
         if ($request->file('govLandContract')) {
             $govLandContract = $request->file('govLandContract');
             $govLandContract = $this->storeAttachments($govLandContract);
             $govLandContractFileSize = $govLandContract->fileSize;
             $att5 = $govLandContract->attachPath;
         }
         $this->createAttach($att5, $govLandContractFileSize, 58, $application_head->id);

         $att6 = null;
         $bodFileSize = null;
         if ($request->file('bod')) {
             $bod = $request->file('bod');
             $bod = $this->storeAttachments($bod);
             $bodFileSize = $bod->fileSize;
             $att6 = $bod->attachPath;
         }
         $this->createAttach($att6, $bodFileSize, 21, $application_head->id);

         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
     }

     public function shareTransfer()
     {
         $profile = Profile::where('user_id', Auth::user()->id)->first();
         $shareHolder = Shareholder::where('user_id', Auth::user()->id)->get();
         $countries = Country::all();
         $currencies = Currency::all();
         $nationality = Nationality::orderBy('NationalityName', 'asc')->get();

         return view('finance.shareTransfer', compact('profile', 'shareHolder', 'countries', 'nationality', 'currencies'));
     }

     public function shareTransferStore(Request $request)
     {
        // dd($request->allFiles());
        fileValidate($request->allFiles(),['addAttach']);

         $profile = Profile::where('user_id', Auth::user()->id)
             ->first();

         if (! ShareTransfer::where('user_id', Auth::user()->id)
             ->where('applicationHead_id', null)
             ->where('finish', 'no')->count()) {
             return back()->withErrors([
                 'information' => 'Table Information Required!',
             ])->withInput();
         }

         $subject = 'အစုရှယ်ယာလွှဲပြောင်းခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
         $rId = $this->referenceIdGenerate();

         $appType = ApplicationType::find(43);
         $section_id = $appType->section_id;
         $permitType_id = $this->permitTypeGenerate($appType, $profile);
         $application_head = ApplicationHead::create([
             'applicationType_id' => 43,
             'section_id' => $section_id,
             'permitType_id' => $permitType_id,
             'status_id' => 1,
             'InvestorApplyTimes' => 1,
             'reason' => $request->amendReason,
             'ReferenceID' => (string) $rId,
             'user_id' => Auth::user()->id,
             'profile_id' => $profile->id,
             'subject' => $subject,
             'businessActivity_id' => $profile->businessActivity_id,
             'FirstApplyDate' => now(),
             'FinalApplyDate' => now(),
         ]);

         $att1 = null;
         $coverLetterFileSize = null;
         if ($request->file('CVAttach')) {
             $CVLetter = $request->file('CVAttach');
             $CVLetter = $this->storeAttachments($CVLetter);
             $coverLetterFileSize = $CVLetter->fileSize;
             $att1 = $CVLetter->attachPath;
         }
         $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

         $att2 = null;
         $BODFileSize = null;
         if ($request->file('bod')) {
             $BOD = $request->file('bod');
             $BOD = $this->storeAttachments($BOD);
             $BODFileSize = $BOD->fileSize;
             $att2 = $BOD->attachPath;
         }
         $this->createAttach($att2, $BODFileSize, 21, $application_head->id);

         $att3 = null;
         $ExtractFileSize = null;
         if ($request->file('extract')) {
             $Extract = $request->file('extract');
             $Extract = $this->storeAttachments($Extract);
             $ExtractFileSize = $Extract->fileSize;
             $att3 = $Extract->attachPath;
         }
         $this->createAttach($att3, $ExtractFileSize, 53, $application_head->id);

         $att4 = null;
         $taxFreeFileSize = null;
         if ($request->file('taxFree')) {
             $taxFree = $request->file('taxFree');
             $taxFree = $this->storeAttachments($taxFree);
             $taxFreeFileSize = $taxFree->fileSize;
             $att4 = $taxFree->attachPath;
         }
         $this->createAttach($att4, $taxFreeFileSize, 71, $application_head->id);

         $att5 = null;
         $shareTransferFileSize = null;
         if ($request->file('shareTransfer')) {
             $shareTransfer = $request->file('shareTransfer');
             $shareTransfer = $this->storeAttachments($shareTransfer);
             $shareTransferFileSize = $shareTransfer->fileSize;
             $att5 = $shareTransfer->attachPath;
         }
         $this->createAttach($att5, $shareTransferFileSize, 61, $application_head->id);

         $att6 = null;
         $form8FileSize = null;
         if ($request->file('form8')) {
             $form8 = $request->file('form8');
             $form8 = $this->storeAttachments($form8);
             $form8FileSize = $form8->fileSize;
             $att6 = $form8->attachPath;
         }
         $this->createAttach($att6, $form8FileSize, 72, $application_head->id);

         $att7 = null;
         $previousAmendFileSize = null;
         if ($request->file('preAmend')) {
             $PreAmend = $request->file('preAmend');
             $PreAmend = $this->storeAttachments($PreAmend);
             $previousAmendFileSize = $PreAmend->fileSize;
             $att7 = $PreAmend->attachPath;
         }
         $this->createAttach($att7, $previousAmendFileSize, 54, $application_head->id);

         $i = 0;
         $Description = $request->descAttach;
         $FilePath = $request->file('addAttach');
         if ($FilePath) {
             foreach ($FilePath as $file) {
                 if ($file) {
                     $att = $this->storeAdditionalAttachments($file, '/share_transfer/');
                     $fileSize = $att->fileSize;
                     $name = $att->attachPath;
                     $this->createAdditionalAttach($name, $fileSize, $Description[$i], $application_head->id);
                     $i++;
                 }
             }
         }

         $shareHolder = Shareholder::where('profile_id', $profile->id)->get();

         foreach ($shareHolder as $result) {
             ShareTransferHistory::create([
                'type' => $result->type,
                'name' => $result->name,
                'nationality_id' => $result->nationality_id,
                'country_id' => $result->country_id,
                'passport' => $result->passport,
                'CompanyName' => $result->CompanyName,
                'CompanyRegistrationNo' => $result->CompanyRegistrationNo,
                'GovernmentName' => $result->GovernmentName,
                'GovernmentAddress' => $result->GovernmentAddress,
                'qty' => $result->qty,
                'rate' => $result->rate,
                'ratio' => $result->ratio,
                'total' => $result->total,
                'currency_id' => $result->currency_id,
                'incash' =>$result->incash,
                'inkind' =>$result->inkind,
                'loan' =>$result->loan,
                'ckltotal' =>$result->ckltotal,
                'currency2_id' =>$result->currency2_id,
                'totalpercent' =>$result->totalpercent,
                'ultiInvest' =>$result->ultiInvest,
                'ultiCountry' =>$result->ultiCountry,
                'applicationHead_id' => $application_head->id,
                'profile_id' => $profile->id,
             ]);
         }

         ShareTransfer::where('user_id', Auth::user()->id)
             ->where('applicationHead_id', null)->where('finish', 'no')
             ->update([
                 'applicationHead_id' => $application_head->id,
                 'finish' => 'yes',
             ]);
         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
     }

     //investment plan change
     public function investmentPlanChange()
     {
         $profile = Profile::where('user_id', Auth::user()->id)->first();
         $otherCapital = OtherProposalCapital::where('profile_id', $profile->id)->get();
         $capital = ProposalCapital::where('profile_id', $profile->id)->first();

         return view('finance.changeInvestmentPlan', compact('profile', 'capital', 'otherCapital'));
     }

     public function investmentPlanChangeStore(Request $request)
     {
        $profile = profile();
        $capital = $profile->capital;
        $total_amount_mmk = request('totalMMK');
        $total_amount_usd = request('totalUSD');
        $total_amount_mmk1 = request('totalMMK1');
        $total_amount_usd1 = request('totalUSD1');

        $messages = [];
        if($total_amount_mmk != $total_amount_mmk1){
            $messages['total'] = "The Total Amount must be the same amount of proposal total capital amount.";
        }elseif($total_amount_usd1 != $total_amount_usd){
            $messages['total'] = 'The Total Amount must be the same amount of proposal total capital amount.';
        }

        if(count($messages)){
            return back()->withErrors(new MessageBag($messages))->withInput();
        }

         $capital = ProposalCapital::where('profile_id', $profile->id)->first();
         $otherCapital = OtherProposalCapital::where('profile_id', $profile->id)->get();
         $subject = 'ရင်နှီးမြှုပ်နှံမှုထည့်ဝင်မှုပုံစံ ပြင်ဆင်ခွင့်ပြုပါရန်တင်ပြခြင်းကိစ္စ';

         $rId = $this->referenceIdGenerate();

         $appType = ApplicationType::find(46);
         $section_id = $appType->section_id;
         $permitType_id = $this->permitTypeGenerate($appType, $profile);
         $application_head = ApplicationHead::create([
             'applicationType_id' => 46,
             'permitType_id' => $permitType_id,
             'section_id' => $section_id,
             'reason' => $request->amendReason,
             'status_id' => 1,
             'InvestorApplyTimes' => 1,
             'ReferenceID' => (string) $rId,
             'user_id' => Auth::user()->id,
             'profile_id' => $profile->id,
             'subject' => $subject,
             'businessActivity_id' => $profile->businessActivity_id,
             'FirstApplyDate' => now(),
             'FinalApplyDate' => now(),
         ]);

         $att1 = null;
         $coverLetterFileSize = null;
         if ($request->file('CVAttach')) {
             $CVLetter = $request->file('CVAttach');
             $CVLetter = $this->storeAttachments($CVLetter);
             $coverLetterFileSize = $CVLetter->fileSize;
             $att1 = $CVLetter->attachPath;
         }
         $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

         $att2 = null;
         $BODFileSize = null;
         if ($request->file('bod')) {
             $BOD = $request->file('bod');
             $BOD = $this->storeAttachments($BOD);
             $BODFileSize = $BOD->fileSize;
             $att2 = $BOD->attachPath;
         }
         $this->createAttach($att2, $BODFileSize, 21, $application_head->id);

         $att7 = null;
         $previousAmendFileSize = null;
         if ($request->file('preAmend')) {
             $PreAmend = $request->file('preAmend');
             $PreAmend = $this->storeAttachments($PreAmend);
             $previousAmendFileSize = $PreAmend->fileSize;
             $att7 = $PreAmend->attachPath;
         }
         $this->createAttach($att7, $previousAmendFileSize, 54, $application_head->id);
        //  dd($profile->capital->currency_id);

         InvestmentPlanChange::create([
             'applicationHead_id' => $application_head->id,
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
             'cashTotal' => $request->cashTotal,
             'machineTotal' => $request->machineTotal,
             'constructionTotal' => $request->constructionTotal,
             'vehicleTotal' => $request->vehicleTotal,
             'rawTotal' => $request->rawTotal,
             'buildingTotal' => $request->buildingTotal,
             'furnitureTotal' => $request->furnitureTotal,
             'intellectualTotal' => $request->intellectualTotal,
             'currency_id' => $profile->capital->currency_id,
             'totalMMK' => $request->totalMMK1,
             'totalUSD' => $request->totalUSD1,
         ]);

         InvestmentPlanChangeHistory::create([
             'applicationHead_id' => $application_head->id,
             'profile_id' => $profile->id,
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
             'totalMMK' => $request->totalMMK,
             'totalUSD' => $request->totalUSD,
         ]);
        //  dd($request->otherDescription);
         if ($request->otherDescription) {
             foreach ($request->otherDescription as $key => $otherDescription) {
                 OtherInvestmentPlanChange::create([
                     'applicationHead_id' => $application_head->id,
                     'description' => $otherDescription,
                     'otherMMK' => $request->otherCapitalMMK[$key],
                     'otherUSD' => $request->otherCapitalUSD[$key],
                     'otherTotal' => $request->otherCapitalTotal[$key],
                 ]);
             }
         }
         foreach ($otherCapital as $other) {
             $otherMMK = 'otherMMK'.$other->id;
             $otherUSD = 'otherUSD'.$other->id;
             $otherTotal = 'otherTotal'.$other->id;
             OtherInvestmentPlanChange::create([
                 'applicationHead_id' => $application_head->id,
                 'other_proposal_capital_id' => $other->id,
                 'otherMMK' => $request->$otherMMK,
                 'otherUSD' => $request->$otherUSD,
                 'otherTotal' => $request->$otherTotal,
             ]);
         }

         foreach ($otherCapital as $other) {
             OtherInvestmentPlanChangeHistory::create([
                 'applicationHead_id' => $application_head->id,
                 'other_proposal_capital_id' => $other->id,
                 'otherMMK' => $other->otherMMK,
                 'otherUSD' => $other->otherUSD,
                 'otherTotal' => $other->otherTotal,
                 'profile_id' => $profile->id,
             ]);
         }

         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
     }

     //foreign currency transfer
     public function foreignCurrencyTransfer()
     {
         $currency = Currency::all();
         $countries = Country::orderBy('CountryName', 'asc')->get();
         $shareHolder = Shareholder::where('user_id', Auth::user()->id)->get();

         return view('finance.foreignCurrencyTransfer', compact('currency', 'shareHolder', 'countries'));
     }

     public function foreignCurrencyTransferStore(Request $request)
     {
        $allFiles = $request->allFiles();
        $other_attach_key = [];
        fileValidate($allFiles, $other_attach_key);
         $profile = Profile::where('user_id', Auth::user()->id)->first();

         $subject = 'ဘဏ္ဍာငွေလွှဲပြောင်းခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ';

         $rId = $this->referenceIdGenerate();

         $appType = ApplicationType::find(47);
         $section_id = $appType->section_id;
         $permitType_id = $this->permitTypeGenerate($appType, $profile);

         $application_head = ApplicationHead::create([
             'applicationType_id' => 47,
             'section_id' => $section_id,
             'permitType_id' => $permitType_id,
             'status_id' => 1,
             'InvestorApplyTimes' => 1,
             'ReferenceID' => (string) $rId,
             'user_id' => Auth::user()->id,
             'profile_id' => $profile->id,
             'subject' => $subject,
             'businessActivity_id' => $profile->businessActivity_id,
             'FirstApplyDate' => now(),
             'FinalApplyDate' => now(),
         ]);

         $att1 = null;
         $coverLetterFileSize = null;
         if ($request->file('CVAttach')) {
             $CVLetter = $request->file('CVAttach');
             $CVLetter = $this->storeAttachments($CVLetter);
             $coverLetterFileSize = $CVLetter->fileSize;
             $att1 = $CVLetter->attachPath;
         }
         $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

         $att2 = null;
         $BODFileSize = null;
         if ($request->file('bod')) {
             $BOD = $request->file('bod');
             $BOD = $this->storeAttachments($BOD);
             $BODFileSize = $BOD->fileSize;
             $att2 = $BOD->attachPath;
         }
         $this->createAttach($att2, $BODFileSize, 21, $application_head->id);

         $att3 = null;
         $AuditFileSize = null;
         if ($request->file('auditAtt')) {
             $audit = $request->file('auditAtt');
             $audit = $this->storeAttachments($audit);
             $AuditFileSize = $audit->fileSize;
             $att3 = $audit->attachPath;
         }
         $this->createAttach($att3, $AuditFileSize, 49, $application_head->id);

         $att4 = null;
         $BankFileSize = null;
         if ($request->file('bankAtt')) {
             $bank = $request->file('bankAtt');
             $bank = $this->storeAttachments($bank);
             $BankFileSize = $bank->fileSize;
             $att4 = $bank->attachPath;
         }
         $this->createAttach($att4, $BankFileSize, 74, $application_head->id);

         $att5 = null;
         $TaxFileSize = null;
         if ($request->file('taxFree')) {
             $tax = $request->file('taxFree');
             $tax = $this->storeAttachments($tax);
             $TaxFileSize = $tax->fileSize;
             $att5 = $tax->attachPath;
         }
         $this->createAttach($att5, $TaxFileSize, 71, $application_head->id);

         $att7 = null;
         $previousAmendFileSize = null;
         if ($request->file('preAmend')) {
             $PreAmend = $request->file('preAmend');
             $PreAmend = $this->storeAttachments($PreAmend);
             $previousAmendFileSize = $PreAmend->fileSize;
             $att7 = $PreAmend->attachPath;
         }
         $this->createAttach($att7, $previousAmendFileSize, 54, $application_head->id);

         ForeignCurrencyTransfer::create([
             'applicationHead_id' => $application_head->id,
             'currency_id' => $request->proposalCurrency,
             'bankBalance' => $request->bankBalance,
             'commercialDate' => $request->commercialDate,
             'incomeSource' => $request->incomeSource,
             'operationPeriod' => $request->operationPeriod,
             'repatriationPeriod' => $request->repatriationPeriod,
             'repatriationFrequency' => $request->repatriationFrequency,
             'bod_accept' => $request->bodAccept,
         ]);
         BudgetInformation::where('profile_id', $profile->id)
             ->where('applicationHead_id', null)
             ->update([
                 'applicationHead_id' => $application_head->id,
             ]);

         FundRepatriationInformation::where('profile_id', $profile->id)
             ->where('applicationHead_id', null)
             ->update([
                 'applicationHead_id' => $application_head->id,
             ]);

         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
     }

     public function budgetYearAdd(Request $request)
     {
         $profile = Profile::where('user_id', Auth::user()->id)->first();
         $validator = Validator::make($request->all(), [
             'budgetYear' => 'required',
             'gross' => 'required',
             'remainProfit' => 'required',
             'currency_id' => 'required',
         ]);
         // dd($request);
         if ($validator->fails()) {
             return response()->json([
                 'status' => 400,
                 'errors' => $validator->getMessageBag(),
             ]);
         } else {
             BudgetInformation::create([
                 'profile_id' => $profile->id,
                 'budgetYear' => $request->budgetYear,
                 'gross' => $request->gross,
                 'remainProfit' => $request->remainProfit,
                 'currency_id' => $request->currency_id,
             ]);

             return response()->json([
                 'status' => 200,
                 'message' => 'Success',
             ]);
         }
     }

     public function budgetYearGet()
     {
         $profile = Profile::where('user_id', Auth::user()->id)->first();
         $budgetInfo = DB::table('budget_information')
             ->join('currencies', 'currencies.id', '=', 'budget_information.currency_id')
             ->where('budget_information.profile_id', $profile->id)
             ->where('budget_information.applicationHead_id', null)
             ->select('budget_information.*', 'currencies.type')
             ->get();

         return response()->json([
             'budgetInfo' => $budgetInfo,
         ]);
     }

     public function budgetYearDelete(Request $request)
     {
         $budgetInfo = BudgetInformation::find($request->budget_id);
         $budgetInfo->delete();

         return response()->json([
             'status' => 200,
             'message' => ' Deleted Successfully',
         ]);
     }

     //fund repatriation information add
     public function fundAdd(Request $request)
     {
         $profile = Profile::where('user_id', Auth::user()->id)->first();
         $validator = Validator::make($request->all(), [
             'transferor' => 'required',
             'repatriateAmount' => 'required',
             'currency_id' => 'required',
         ]);

         // dd($request);
         if ($validator->fails()) {
             return response()->json([
                 'status' => 400,
                 'errors' => $validator->getMessageBag(),
             ]);
         } else {
             $shareHolder = Shareholder::find($request->transferor);

             $name = '';
             if ($shareHolder->type == 'Company') {
                 $name = $shareHolder->CompanyName;
             } elseif ($shareHolder->type == 'Individual') {
                 $name = $shareHolder->name;
             } else {
                 $name = $shareHolder->GovernmentName;
             }
             FundRepatriationInformation::create([
                 'profile_id' => $profile->id,
                 'type' => $shareHolder->type,
                 'name' => $name,
                 'nationality_id' => $shareHolder->nationality_id,
                 'country_id' => $shareHolder->country_id,
                 'passport' => $shareHolder->passport,
                 'CompanyRegistrationNo' => $shareHolder->CompanyRegistrationNo,
                 'GovernmentAddress' => $shareHolder->GovernmentAddress,
                 'ratio' => $shareHolder->ratio,
                 'repatriateAmount' => $request->repatriateAmount,
                 'currency_id' => $request->currency_id,
                 'receiver_bank' => $request->receiver_bank,
                 'transfer_bank' => $request->transfer_bank,
                 'bank_account_no' => $request->bank_account_no,
                 'beneficiary_country_id' => $request->country_id,
             ]);

             return response()->json([
                 'status' => 200,
                 'message' => 'Success',
             ]);
         }
     }

     public function fundInfoGet()
     {
         $profile = Profile::where('user_id', Auth::user()->id)->first();
         $fundInfo = DB::table('fund_repatriation_information')
             ->join('currencies', 'currencies.id', '=', 'fund_repatriation_information.currency_id')
             ->join('countries', 'countries.id', '=', 'fund_repatriation_information.beneficiary_country_id')
             ->select('fund_repatriation_information.*', 'currencies.type', 'countries.CountryName')
             ->where('fund_repatriation_information.profile_id', $profile->id)
             ->where('fund_repatriation_information.applicationHead_id', null)
             ->get();

         return response()->json([
             'fundInfo' => $fundInfo,
         ]);
     }

     public function fundDelete(Request $request)
     {
         $fundInfo = FundRepatriationInformation::find($request->fund_id);
         $fundInfo->delete();

         return response()->json([
             'status' => 200,
             'message' => ' Deleted Successfully',
         ]);
     }
     //foreign currency transfer end

     public function subLeaseLandShow($value = '')
     {
         $subLands = SubLeaseLandReport::where('user_id', Auth::user()->id)->get();

         return view('finance.subLeaseLandShow', compact('subLands'));
     }

     // sub-lease land
     public function subLeaseLand($value = '')
     {
         $lands = ProposalLand::where('user_id', Auth::user()->id)->get();
         $nationality = Nationality::all();

         return view('finance.subLeaseLand', compact('lands', 'nationality'));
     }

     // search sub land lease
     public function searchSubLeaseLand(Request $request)
     {
         $land = DB::table('proposal_lands as p')
             ->join('land_types as l', 'p.landType', 'l.id')
             ->where('p.id', $request->id)
             ->select('p.*', 'l.nameMM')
             ->first();
         $profile = Profile::where('user_id', Auth::user()->id)->first();

         return response()->json([
             'land' => $land,
             'profile' => $profile,
         ]);
     }

     public function submitSubLeaseLand(Request $request)
     {
         SubLeaseLandReport::create([
             'user_id' => Auth::user()->id,
             'name' => $request->name,
             'fatherName' => $request->fatherName,
             'nrc' => $request->nrc,
             'passport' => $request->passport,
             'address' => $request->address,
             'citizenship' => $request->citizenship,
             'phone' => $request->phone,
             'email' => $request->email,
             'parentCompany' => $request->parentCompany,
             'invType' => $request->invType,
             'parentCompanyAddress' => $request->parentCompanyAddress,
             'landOwner' => $request->landOwner,
             'landType' => $request->landType,
             'rentPeriod' => $request->rentPeriod,
             'renterName' => $request->renterName,
             'renterNrc' => $request->renterNrc,
             'localAddress' => $request->localAddress,
             'landAcre' => $request->landAcre,
             'noOfBuilding' => $request->noOfBuilding,
             'buildingAmount' => $request->buildingAmount,
             'landPeriod' => $request->landPeriod,
             'landAddress' => $request->landAddress,
             'landPrice' => $request->landPrice,
             'premiumPrice' => $request->premiumPrice,
         ]);
         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('subLeaseLandShow');
     }

     public function subLeaseLandDetail($id)
     {
         $lands = ProposalLand::where('user_id', Auth::user()->id)->get();
         $nationality = Nationality::all();
         $subLand = SubLeaseLandReport::find($id);

         return view('finance.subLeaseLand', compact('subLand', 'lands', 'nationality'));
     }

     // amend contract
     public function amendContract()
     {
         return view('finance.amendContract');
     }

     public function submitAmendContract(Request $request)
     {
        $allFiles = $request->allFiles();
        $o_key = [];
        fileValidate($allFiles, $o_key);
         $subject = 'အစိုးရဌာန/အစိုးရအဖွဲ့အစည်းနှင့် ချုပ်ဆိုထားသည့်စာချုပ်အား ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
         $user_id = Auth::user()->id;
         $profile = Profile::where('user_id', Auth::user()->id)->first();
         $rId = $this->referenceIdGenerate();
         $appType = ApplicationType::find(45);
         $section_id = $appType->section_id;

         $permitType_id = $this->permitTypeGenerate($appType, $profile);

         $application_head = ApplicationHead::create([
             'applicationType_id' => 45,
             'section_id' => $section_id,
             'status_id' => 1,
             'InvestorApplyTimes' => 1,
             'permitType_id' => $permitType_id,
             'ReferenceID' => (string) $rId,
             'user_id' => $user_id,
             'profile_id' => $profile->id,
             'subject' => $subject,
             'FirstApplyDate' => now(),
             'FinalApplyDate' => now(),
         ]);

         foreach ($request->original as $key => $val) {
             AppDetailAmendContract::create([
                 'applicationHead_id' => $application_head->id,
                 'user_id' => Auth::user()->id,
                 'Original' => $request->original[$key],
                 'Amend' => $request->amend[$key],
             ]);
         }

         $att1 = null;
         $coverLetterFileSize = null;
         if ($request->file('coverLetter')) {
             $coverLetter = $request->file('coverLetter');
             $coverLetter = $this->storeAttachments($coverLetter);
             $coverLetterFileSize = $coverLetter->fileSize;
             $att1 = $coverLetter->attachPath;
         }
         $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

         $att2 = null;
         $oldContractFileSize = null;
         if ($request->file('oldContract')) {
             $oldContract = $request->file('oldContract');
             $oldContract = $this->storeAttachments($oldContract);
             $oldContractFileSize = $oldContract->fileSize;
             $att2 = $oldContract->attachPath;
         }
         $this->createAttach($att2, $oldContractFileSize, 55, $application_head->id);

         $att3 = null;
         $newContractFileSize = null;
         if ($request->file('newContract')) {
             $newContract = $request->file('newContract');
             $newContract = $this->storeAttachments($newContract);
             $newContractFileSize = $newContract->fileSize;
             $att3 = $newContract->attachPath;
         }
         $this->createAttach($att3, $newContractFileSize, 56, $application_head->id);

         $att4 = null;
         $BodFileSize = null;
         if ($request->file('bod')) {
             $bod = $request->file('bod');
             $bod = $this->storeAttachments($bod);
             $BodFileSize = $bod->fileSize;
             $att4 = $bod->attachPath;
         }
         $this->createAttach($att4, $BodFileSize, 21, $application_head->id);

         Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

         return redirect()->route('home');
     }

     public function financeUpdate(Request $request, $id)
     {
        $allFiles = $request->allFiles();
        $other_attach_key = [];
        fileValidate($allFiles, $other_attach_key);
         $application_head = ApplicationHead::find($id);
         $attaches = AmendAttachment::where('applicationHead_id', $application_head->id)->where('status_id', 0)->get();
         $addAttaches = Attachment::where('applicationHead_id', $application_head->id)->where('status_id', 0)->get();

         if ($application_head->applicationType_id == 46) {
             $otherCapital = OtherInvestmentPlanChange::where('applicationHead_id', $id)->get();

             InvestmentPlanChange::where('applicationHead_id', $id)
                 ->update([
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
                     'cashTotal' => $request->cashTotal,
                     'machineTotal' => $request->machineTotal,
                     'constructionTotal' => $request->constructionTotal,
                     'vehicleTotal' => $request->vehicleTotal,
                     'rawTotal' => $request->rawTotal,
                     'buildingTotal' => $request->buildingTotal,
                     'furnitureTotal' => $request->furnitureTotal,
                     'intellectualTotal' => $request->intellectualTotal,
                 ]);
             foreach ($otherCapital as $other) {
                 $otherMMK = 'otherMMK'.$other->id;
                 $otherUSD = 'otherUSD'.$other->id;
                 $otherUSD = 'otherTotal'.$other->id;
                 $other->update([
                     'otherMMK' => $request->$otherMMK,
                     'otherUSD' => $request->$otherUSD,
                     'otherTotal' => $request->$otherUSD,
                 ]);
             }
         }

         foreach ($attaches as $att) {
             $file = storage_path('app/upload').$att->path;
             File::delete($file);

             $attach = $request->file('attach'.$att->id);
             $attach = $this->storeAttachments($attach);
             $fileattachSize = $attach->fileSize;
             $fileAttach = $attach->attachPath;
             $att->update([
                 'path' => $fileAttach,
                 'FileSize' => $fileattachSize,
                 'status_id' => 1,
             ]);
         }
         foreach ($addAttaches as $addAttach) {
             $file = storage_path('app/upload').$addAttach->path;
             File::delete($file);

             $attach = $request->file('add_attach'.$addAttach->id);
             if ($application_head->applicationType_id == 43) {
                 $attach = $this->storeAdditionalAttachments($attach, '/share_transfer/');
             } elseif ($application_head->applicationType_id == 38) {
                 $attach = $this->storeAdditionalAttachments($attach, '/loan_approval/');
             } else {
                 $attach = $this->storeAdditionalAttachments($attach, '/finance_attach/');
             }

             $fileattachSize = $attach->fileSize;
             $fileAttach = $attach->attachPath;
             $addAttach->update([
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

     public function storeAttachments($attach)
     {
         $path = storage_path('app/upload').'/finance_attach/';
         $name = Str::random(40).'finance_attach'.time().'.'.$attach->getClientOriginalExtension();
         $attach->move($path, $name);
         $this->attachPath = '/finance_attach/'.$name;
         $this->fileSize = number_format(File::size($path.$name) / 1048576, 3).' MB';

         return $this;
     }

     //store addition attach with form name
     public function storeAdditionalAttachments($attach, $description)
     {
         $path = storage_path('app/upload').$description;
         $name = Str::random(40).'additional_attach'.time().'.'.$attach->getClientOriginalExtension();
         $attach->move($path, $name);
         $this->attachPath = $description.$name;
         $this->fileSize = number_format(File::size($path.$name) / 1048576, 3).' MB';

         return $this;
     }

     public function createAttach($path, $filesize, $desc_id, $appHead_id)
     {
         if ($path != null && $filesize != null) {
             AmendAttachment::create([
                 'applicationHead_id' => $appHead_id,
                 'attach_description_id' => $desc_id,
                 'path' => $path,
                 'FileSize' => $filesize,
             ]);
         }
     }

     public function createAdditionalAttach($path, $filesize, $description, $appHead_id)
     {
         if ($path != null && $filesize != null) {
             Attachment::create([
                 'applicationHead_id' => $appHead_id,
                 'description' => $description,
                 'path' => $path,
                 'FileSize' => $filesize,
             ]);
         }
     }
}
