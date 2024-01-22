<?php

namespace App\Http\Controllers;

use App\Models\AmendAttachment;
use App\Models\AmendBalanceAmt;
use App\Models\AppDetailChangeBusinessSystem;
use App\Models\AppDetailChangeLocationofInv;
use App\Models\AppDetailIncreaseInvPeriod;
use App\Models\AppDetailProductAmend;
use App\Models\AppDetailProductAmendIncreaseRaw;
use App\Models\AppDetailRawAmend;
use App\Models\AppDetailRawAmendHistory;
use App\Models\AppDetailTypeofBusinessAmend;
use App\Models\ApplicationDetailInvoiceAmend;
use App\Models\ApplicationDetailMachineAmend;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\ApprovedProposalMachine;
use App\Models\ApprovedProposalRaw;
use App\Models\AskQuestion;
use App\Models\AttachDescription;
use App\Models\Attachment;
use App\Models\BuildingInformation;
use App\Models\BusinessActivity;
use App\Models\BusinessSystem;
use App\Models\ChangeBuildingofLocation;
use App\Models\ChangeBuildingofLocationHistory;
use App\Models\ChangeBusinessSystemHistory;
use App\Models\ChangeLocationofInvAmendHistory;
use App\Models\CompanyAmendment;
use App\Models\CompanyAmendmentHistory;
use App\Models\Country;
use App\Models\Currency;
use App\Models\District;
use App\Models\ExportType;
use App\Models\ForeignCapitalBroughtExtend;
use App\Models\ForeignCapitalBroughtExtendHistory;
use App\Models\ForeignCapitalBroughtInfo;
use App\Models\FormOfInvestment;
use App\Models\HsCode;
use App\Models\IncreaseInvPeriodAmendHistory;
use App\Models\InvestmentCapitalChange;
use App\Models\InvestmentCapitalChangeHistory;
use App\Models\InvestmentFormAmendment;
use App\Models\InvestmentFormAmendmentHistory;
use App\Models\InvestorAmendment;
use App\Models\InvestorAmendmentHistory;
use App\Models\Invoice;
use App\Models\InvoiceAmendHistory;
use App\Models\LandType;
use App\Models\MachineAmendHistory;
use App\Models\MachineType;
use App\Models\MicApproveLetter;
use App\Models\MICInformation;
use App\Models\Nationality;
use App\Models\OtherInvestmentPlanChange;
use App\Models\OtherInvestmentPlanChangeHistory;
use App\Models\OtherProposalCapital;
use App\Models\OwnerType;
use App\Models\ParentCompanyAmendment;
use App\Models\ParentCompanyAmendmentHistory;
use App\Models\PermitLand;
use App\Models\PermitLandNew;
use App\Models\PermitLandOld;
use App\Models\ProductAmendHistory;
use App\Models\ProductSaleRatioHistory;
use App\Models\Profile;
use App\Models\ProposalInvPeriod;
use App\Models\ProposalLand;
use App\Models\Region;
use App\Models\ReplyLetterReceiver;
use App\Models\SaleRatioAmendment;
use App\Models\SaleRatioAmendmentHistory;
use App\Models\SpecificProduct;
use App\Models\Township;
use App\Models\TypeofBusinessAmendHistory;
use App\Traits\AppHeadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class AmendmentController extends Controller
{
    use AppHeadTrait;

    public function InvestorAmendForm()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $nationality = Nationality::orderBy('NationalityName', 'asc')->get();
        $country = Country::all();

        return view('permitAmend.changeInvestorProfile', compact('profile', 'nationality','country'));
    }

    public function storeInvestorAmend(Request $request)
    {
        $request->validate([
            'coverLetter' => 'required',
            'bod' => 'required',
            'passportAtt' => 'required',
            'companyExtract' => 'required',
            'comReg' => 'required',
        ]);

        fileValidate($request->allFiles(),['']);

        $profile = Profile::where('user_id', Auth::user()->id)
            ->first();

        $subject = 'ကော်မရှင် ခွင့်ပြုမိန့်ပါ ရင်းနှီးမြှုပ်နှံသူအမည် ၊ နိုင်ငံသား ၊ နေရပ်လိပ်စာပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြခြင်း';

        $appType = ApplicationType::find(7);
        $section_id = $appType->section_id;
        $rId = $this->referenceIdGenerate();
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 7,
            'section_id' => $section_id,
            'status_id' => 1,
            'reason' => $request->amendReason,
            'InvestorApplyTimes' => 1,
            'permitType_id' => $permitType_id,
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
        if ($request->file('coverLetter')) {
            $CVLetter = $request->file('coverLetter');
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
        $ShareTransferFileSize = null;
        if ($request->file('shareTransfer')) {
            $share = $request->file('shareTransfer');
            $share = $this->storeAttachments($share);
            $ShareTransferFileSize = $share->fileSize;
            $att3 = $share->attachPath;
        }
        $this->createAttach($att3, $ShareTransferFileSize, 61, $application_head->id);

        $att4 = null;
        $ExtractFileSize = null;
        if ($request->file('mycoExtract')) {
            $extract = $request->file('mycoExtract');
            $extract = $this->storeAttachments($extract);
            $ExtractFileSize = $extract->fileSize;
            $att4 = $extract->attachPath;
        }
        $this->createAttach($att4, $ExtractFileSize, 85, $application_head->id);

        $att5 = null;
        $PassportFileSize = null;
        if ($request->file('passportAtt')) {
            $passport = $request->file('passportAtt');
            $passport = $this->storeAttachments($passport);
            $PassportFileSize = $passport->fileSize;
            $att5 = $passport->attachPath;
        }
        $this->createAttach($att5, $PassportFileSize, 60, $application_head->id);

        $att6 = null;
        $previousAmendFileSize = null;
        if ($request->file('preAmend')) {
            $PreAmend = $request->file('preAmend');
            $PreAmend = $this->storeAttachments($PreAmend);
            $previousAmendFileSize = $PreAmend->fileSize;
            $att6 = $PreAmend->attachPath;
        }
        $this->createAttach($att6, $previousAmendFileSize, 54, $application_head->id);

        $att7 = null;
        $companyExtractFileSize = null;
        if ($request->file('companyExtract')) {
            $companyExtract = $request->file('companyExtract');
            $companyExtract = $this->storeAttachments($companyExtract);
            $companyExtractFileSize = $companyExtract->fileSize;
            $att7 = $companyExtract->attachPath;
        }
        $this->createAttach($att7, $companyExtractFileSize, 53, $application_head->id);

        $att8 = null;
        $ComRegFileSize = null;
        if ($request->file('comReg')) {
            $comReg = $request->file('comReg');
            $comReg = $this->storeAttachments($comReg);
            $ComRegFileSize = $comReg->fileSize;
            $att8 = $comReg->attachPath;
        }
        $this->createAttach($att8, $ComRegFileSize, 52, $application_head->id);

        $new_investorType = null;
        $new_investor_phone = null;
        $new_investor_email = null;
        if($request->main_investor_type == "1"){
            $new_investorType = $request->investorRadio;
        }
        if($request->investorRadio == "1"){
            $new_investor_phone = $request->phoneNoLocal;
            $new_investor_email = $request->emailLocal;
        }else if($request->investorRadio == "0"){
            $new_investor_phone = $request->phoneNoForeign;
            $new_investor_email = $request->emailForeign;
        }
        InvestorAmendment::create([
            // 'InvestorName' => $request->newName,
            // 'InvestorNationality_id' => $request->nationality,
            'applicationHead_id' => $application_head->id,
            // 'LocalAddress' => $request->newLocalAddress,
            // 'ForeignAddress' => $request->newForeignAddress,
            // 'InvestorPassport' => $request->passport,
            // 'NRC' => $request->nrc,
            // 'phoneNo' => $request->phoneNo,

            'main_investor_type' => $request->main_investor_type,

            // Common Fileds
            'InvestorName' =>  $request->InvestorName,
            'LocalAddress' => $request->comLocalAddress,
            'phoneNo' => $new_investor_phone,
            'emailAddress' => $new_investor_email,

            // Investor Individual
                'investorType' => $new_investorType,
                'NRC' => $request->localInvestorNRC,
                'investor_individual_local_fax' => $request->investor_individual_local_fax,
                'InvestorPassport' => $request->investorPassport,
                'InvestorNationality_id' => $request->investorNationality,
                'ForeignAddress' => $request->comIncorporateAddress,
                'investor_individual_foreign_fax' => $request->investor_individual_foreign_fax,

            // Investor Company
                'investor_company_name' => $request->investor_company_name,
                'investor_company_registration_no' => $request->investor_company_registration_no,
                'investor_company_registration_date' => $request->investor_company_registration_date,
                'investor_company_country_id' => $request->investor_company_country_id,
                'investor_company_phone' => $request->investor_company_phone,
                'investor_company_fax' => $request->investor_company_fax,
                'investor_company_email' => $request->investor_company_email,
                'investor_company_address' => $request->investor_company_address,


            // Investor Government
                'investor_gov_department_name' => $request->investor_gov_department_name,
                'investor_gov_ministry_name' => $request->investor_gov_ministry_name,
                'investor_gov_phone' => $request->investor_gov_phone,
                'investor_gov_fax' => $request->investor_gov_fax,
                'investor_gov_email' => $request->investor_gov_email,
                'investor_gov_address' => $request->investor_gov_address,
        ]);

        $old_investorType =null;
        if($profile->investorType =="foreign"){
            $old_investorType = "0";
        }else if($profile->investorType =="local"){
            $old_investorType = "1";
        }

        InvestorAmendmentHistory::create([
            'InvestorName' => $profile->InvestorName,
            'InvestorNationality_id' => $profile->InvestorNationality_id,
            'applicationHead_id' => $application_head->id,
            'LocalAddress' => $profile->LocalAddress,
            'profile_id' => $profile->id,
            'ForeignAddress' => $profile->ForeignAddress,
            'InvestorPassport' => $profile->InvestorPassport,
            'NRC' => $profile->NRC,
            'phoneNo' => $profile->phoneNo,

            'main_investor_type' => $profile->main_investor_type,

            // Common Fileds
            'emailAddress' => $profile->emailAddress,

            // Investor Individual
                'investorType' => $old_investorType,
                'investor_individual_local_fax' => $profile->investor_individual_local_fax,
                'InvestorNationality_id' => $profile->InvestorNationality_id,
                'investor_individual_foreign_fax' => $profile->investor_individual_foreign_fax,

            // Investor Company
                'investor_company_name' => $profile->investor_company_name,
                'investor_company_registration_no' => $profile->investor_company_registration_no,
                'investor_company_registration_date' => $profile->investor_company_registration_date,
                'investor_company_country_id' => $profile->investor_company_country_id,
                'investor_company_phone' => $profile->investor_company_phone,
                'investor_company_fax' => $profile->investor_company_fax,
                'investor_company_email' => $profile->investor_company_email,
                'investor_company_address' => $profile->investor_company_address,


            // Investor Government
                'investor_gov_department_name' => $profile->investor_gov_department_name,
                'investor_gov_ministry_name' => $profile->investor_gov_ministry_name,
                'investor_gov_phone' => $profile->investor_gov_phone,
                'investor_gov_fax' => $profile->investor_gov_fax,
                'investor_gov_email' => $profile->investor_gov_email,
                'investor_gov_address' => $profile->investor_gov_address,
        ]);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function showInvestorAmend($id)
    {
        // dd($id);
        $application_head = ApplicationHead::find($id);
        $investorAmend = InvestorAmendment::where('applicationHead_id', $application_head->id)->first();
        $investorAmendHistory = InvestorAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        $country = Country::all();
        $nationality = Nationality::orderBy('NationalityName', 'asc')->get();

        return view('amendments.permitAmendmentShow', compact('investorAmendHistory', 'application_head', 'investorAmend', 'attaches','country','nationality'));
    }

    public function sendbackInvestorAmend($id)
    {
        // dd($id);
        $application_head = ApplicationHead::find($id);
        $investorAmend = InvestorAmendment::where('applicationHead_id', $application_head->id)->first();
        $investorAmendHistory = InvestorAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $nationality = Nationality::orderBy('NationalityName', 'asc')->get();

        return view('amendments.permitAmendmentSendback', compact('profile', 'application_head', 'investorAmend', 'nationality', 'attaches', 'investorAmendHistory'));
    }

    public function sendbackCompanyAmend($id)
    {
        // dd($id);
        $application_head = ApplicationHead::find($id);
        $companyAmend = CompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('amendments.permitAmendmentSendback', compact('profile', 'application_head', 'companyAmend', 'attaches'));
    }

    //sale ratio sendback
    public function sendbackSaleRatioAmend($id)
    {
        // dd($id);
        $application_head = ApplicationHead::find($id);
        $saleRatioAmend = SaleRatioAmendment::where('applicationHead_id', $application_head->id)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('amendments.saleRatioAmendmentSendback', compact('profile', 'application_head', 'saleRatioAmend'));
    }

    public function sendbackAmendUpdate(Request $request, $id)
    {
        // dd($request->allFiles());
        $attachments = $request->allFiles();
        $other_attachments = [];
        fileValidate($attachments, $other_attachments);

        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id', $application_head->id)->where('status_id', 0)->get();

        foreach($attaches as $value){
            $attach = 'attach'.$value->id;
            $request->validate([
                $attach => 'required'
            ]);
        }

        fileValidate($request->allFiles(),['']);

        if ($application_head->applicationType_id == 7) {
            $investorAmend = InvestorAmendment::where('applicationHead_id', $application_head->id)->first();
            $this->amendAttachUpdate($attaches, $request);
            $investorAmend->update([
                'InvestorName' => $request->newName,
                'InvestorNationality_id' => $request->newInvestorNationality,
                'LocalAddress' => $request->newLocalAddress,
                'ForeignAddress' => $request->newForeignAddress,
                'checkInvestorName' => null,
                'checkNationality' => null,
                'checkAddress' => null,
            ]);
        } elseif ($application_head->applicationType_id == 8) {
            $companyAmend = CompanyAmendment::where('applicationHead_id', $application_head->id)->first();
            $this->amendAttachUpdate($attaches, $request);
            $companyAmend->update([
                'CompanyName' => $request->comName,
                'checkCompanyName' => null,
            ]);
        } elseif ($application_head->applicationType_id == 14) {
            $parentComAmend = ParentCompanyAmendment::where('applicationHead_id', $application_head->id)->first();
            $this->amendAttachUpdate($attaches, $request);
            $parentComAmend->update([
                'ParentCompanyName' => $request->newParentName,
                'parentEstablishCountry' => $request->newParentCountry,
                'parentAddress' => $request->newParentAddress,
                'ParentRegistrationNo' => $request->newComReg,
                'checkParentCompanyName' => null,
                'checkParentCountry' => null,
                'checkParentAddress' => null,
                'checkParentCompanyRegNo' => null,
            ]);
        } elseif ($application_head->applicationType_id == 22) {
            $investForm = InvestmentFormAmendment::where('applicationHead_id', $application_head->id)->first();
            $this->amendAttachUpdate($attaches, $request);
            $investForm->update([
                'InvestmentType' => $request->comFormOfInvest,
                'checkFormOfInvest' => null,
            ]);
        } elseif ($application_head->applicationType_id == 29) {
            fileValidate($request->allFiles(),['']);

            $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $application_head->id)->where('status_id', 0)->first();
            if($request->investmentStartDate && $request->investmentEndDate){
                $amend->update([
                    'InvestmentStartDate' => $request->investmentStartDate,
                    'InvestmentEndDate' => $request->investmentEndDate,
                    'InvYear' => $request->invYear,
                    'InvMonth' => $request->invMonth,
                    'InvDay' => $request->invDay,
                    'status_id' => 1,
                ]);
            }

            // amend attaches
            $this->amendAttachUpdate($attaches, $request);
        } elseif ($application_head->applicationType_id == 28) {
            $saleRatioAmend = SaleRatioAmendment::where('applicationHead_id', $application_head->id)->first();

            $att1 = null;
            $coverLetterFileSize = null;
            if ($request->file('CVAttach')) {
                $CVLetter = $request->file('CVAttach');
                $filePath1 = public_path().$saleRatioAmend->CVAttach;
                File::delete($filePath1);
                $CVLetter = $this->storeAttachments($CVLetter);
                $coverLetterFileSize = $CVLetter->fileSize;
                $att1 = $CVLetter->attachPath;
            } else {
                $att1 = $saleRatioAmend->CVAttach;
                $coverLetterFileSize = $saleRatioAmend->CVFileSize;
            }

            $att2 = null;
            $BODFileSize = null;
            if ($request->file('bod')) {
                $BOD = $request->file('bod');
                $filePath2 = public_path().$saleRatioAmend->BODAttach;
                File::delete($filePath2);
                $BOD = $this->storeAttachments($BOD);
                $BODFileSize = $BOD->fileSize;
                $att2 = $BOD->attachPath;
            } else {
                $att2 = $saleRatioAmend->BODAttach;
                $BODFileSize = $saleRatioAmend->BODFilesize;
            }

            $att3 = null;
            $foreignInvestFileSize = null;

            if ($request->file('foreignInvestAtt')) {
                $Invest = $request->file('foreignInvestAtt');
                $filePath3 = public_path().$saleRatioAmend->CapitalBroughtAtt;
                File::delete($filePath3);
                $Invest = $this->storeAttachments($Invest);
                $foreignInvestFileSize = $Invest->fileSize;
                $att3 = $Invest->attachPath;
            } else {
                $att3 = $saleRatioAmend->CapitalBroughtAtt;
                $foreignInvestFileSize = $saleRatioAmend->CapitalBroughtFileSize;
            }

            $saleRatioAmend->update([
                'BODAttach' => $att2,
                'BODFileSize' => $BODFileSize,
                'CVAttach' => $att1,
                'CVFileSize' => $coverLetterFileSize,
                'CapitalBroughtAtt' => $att3,
                'CapitalBroughtFileSize' => $foreignInvestFileSize,
                'checkCapital' => null,
                'checkBOD' => null,
                'checkCV' => null,
            ]);
        } elseif ($application_head->applicationType_id == 30) {
            $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $application_head->id)->where('status_id', 0)->first();
            $amend->update([
                'BusinessTypeDes' => $request->businessType,
                'status_id' => 1,
            ]);

            // amend attaches
            $this->amendAttachUpdate($attaches, $request);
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

    public function approveInvestorAmend($id)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $investorAmend = InvestorAmendment::where('applicationHead_id', $application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();

        return view('amendments.permitAmendmentApprove', compact('application_head', 'letter_head', 'investorAmend', 'profile', 'micInfo'));
    }

    //company amendment
    public function CompanyAmendForm()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('permitAmend.changeCompanyName', compact('profile'));
    }

    public function storeCompanyAmend(Request $request)
    {
        // dd($request->all());
        $attachments = $request->allFiles();
        $other_attachments = [];
        fileValidate($attachments, $other_attachments);

        $profile = Profile::where('user_id', Auth::user()->id)
            ->first();

        $subject = 'ကုမ္ပဏီအမည်ပြောင်းလဲခွင့်ပြုပါရန် လျှောက်ထားခြင်း';

        $rId = $this->referenceIdGenerate();

        //type 8 company name change
        $appType = ApplicationType::find(8);

        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $section_id = $appType->section_id;

        $application_head = ApplicationHead::create([
            'applicationType_id' => 8,
            'section_id' => $section_id,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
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

        AskQuestion::create([
            'applicationHead_id' => $application_head->id,
            'IsChangeShare' => $request->shareChange,
            'user_id' => Auth::user()->id,
        ]);

        $att1 = null;
        $comRegisterFileSize = null;
        if ($request->file('comRegAtt')) {
            $comReg = $request->file('comRegAtt');
            $comReg = $this->storeAttachments($comReg);
            $comRegisterFileSize = $comReg->fileSize;
            $att1 = $comReg->attachPath;
            // dd($comRegisterFileSize, $att1);
        }
        $this->createAttach($att1, $comRegisterFileSize, 52, $application_head->id);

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
        if ($request->file('mycoExtract')) {
            $extract = $request->file('mycoExtract');
            $extract = $this->storeAttachments($extract);
            $ExtractFileSize = $extract->fileSize;
            $att3 = $extract->attachPath;
        }
        $this->createAttach($att3, $ExtractFileSize, 85, $application_head->id);

        $att4 = null;
        $coverLetterFileSize = null;
        if ($request->file('coverLetter')) {
            $CVLetter = $request->file('coverLetter');
            $CVLetter = $this->storeAttachments($CVLetter);
            $coverLetterFileSize = $CVLetter->fileSize;
            $att4 = $CVLetter->attachPath;
        }
        $this->createAttach($att4, $coverLetterFileSize, 6, $application_head->id);

        $att5 = null;
        $previousAmendFileSize = null;
        if ($request->file('preAmend')) {
            $PreAmend = $request->file('preAmend');
            $PreAmend = $this->storeAttachments($PreAmend);
            $previousAmendFileSize = $PreAmend->fileSize;
            $att5 = $PreAmend->attachPath;
        }
        $this->createAttach($att5, $previousAmendFileSize, 54, $application_head->id);

        $att7 = null;
        $companyExtractFileSize = null;
        if ($request->file('companyExtract')) {
            $companyExtract = $request->file('companyExtract');
            $companyExtract = $this->storeAttachments($companyExtract);
            $companyExtractFileSize = $companyExtract->fileSize;
            $att7 = $companyExtract->attachPath;
        }
        $this->createAttach($att7, $companyExtractFileSize, 53, $application_head->id);

        CompanyAmendment::create([
            'CompanyName' => $request->comName,
            'applicationHead_id' => $application_head->id,
        ]);
        CompanyAmendmentHistory::create([
            'CompanyName' => $profile->CompanyName,
            'applicationHead_id' => $application_head->id,
            'profile_id' => $profile->id,
        ]);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function showCompanyAmend($id)
    {
        // dd($id);
        $application_head = ApplicationHead::find($id);
        $companyAmend = CompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $companyAmendHistory = CompanyAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        return view('amendments.permitAmendmentShow', compact('companyAmendHistory', 'application_head', 'companyAmend', 'attaches'));
    }

    public function approveCompanyAmend($id)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $companyAmend = CompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();

        return view('amendments.permitAmendmentApprove', compact('application_head', 'letter_head', 'companyAmend', 'profile', 'letter_head','micInfo'));
    }

    //parent company amend
    public function storeParentComAmend(Request $request)
    {
        // dd($request);
        // if share(ရှယ်ယာပြောင်းလဲမှုရှိပါသလား) value = 1, need 2 more validation
        $rules = [
            'CVAttach' => 'required',
            'comReg' => 'required',
            'bod' => 'required',
            'companyExtract' => 'required'
        ];

        if($request->share == '1'){
            $additional = [
                'mycoExtract' => 'required',
                'shareChanges' => 'required'
            ];
            $rules = collect([$rules,$additional])->collapse()->all();
        }

        Validator::make($request->all(),$rules)->validate();

        fileValidate($request->allFiles(),['']);

        $profile = Profile::where('user_id', Auth::user()->id)
            ->first();

        $subject = 'ပင်မအဖွဲ့အစည်းအမည် ၊ လိပ်စာနှင့် ဖွဲ့စည်းရာအရပ်ပြောင်းလဲခွင့်ပြုပါရန် တင်ပြခြင်း';

        $rId = $this->referenceIdGenerate();

        //type 14 parent company name change
        $appType = ApplicationType::find(14);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 14,
            'section_id' => $section_id,
            'reason' => $request->amendReason,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        AskQuestion::create([
            'applicationHead_id' => $application_head->id,
            'IsChangeShare' => $request->share,
            'user_id' => Auth::user()->id,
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
        $ComRegFileSize = null;
        if ($request->file('comReg')) {
            $comReg = $request->file('comReg');
            $comReg = $this->storeAttachments($comReg);
            $ComRegFileSize = $comReg->fileSize;
            $att3 = $comReg->attachPath;
        }
        $this->createAttach($att3, $ComRegFileSize, 52, $application_head->id);

        $att4 = null;
        $mycoExtractFileSize = null;
        if ($request->file('mycoExtract')) {
            $mycoExtract = $request->file('mycoExtract');
            $mycoExtract = $this->storeAttachments($mycoExtract);
            $mycoExtractFileSize = $mycoExtract->fileSize;
            $att4 = $mycoExtract->attachPath;
        }
        $this->createAttach($att4, $mycoExtractFileSize, 85, $application_head->id);

        $att5 = null;
        $shareChangeFileSize = null;
        if ($request->file('shareChanges')) {
            $shareChange = $request->file('shareChanges');
            $shareChange = $this->storeAttachments($shareChange);
            $shareChangeFileSize = $shareChange->fileSize;
            $att5 = $shareChange->attachPath;
        }
        $this->createAttach($att5, $shareChangeFileSize, 86, $application_head->id);

        $att6 = null;
        $previousAmendFileSize = null;
        if ($request->file('preAmend')) {
            $PreAmend = $request->file('preAmend');
            $PreAmend = $this->storeAttachments($PreAmend);
            $previousAmendFileSize = $PreAmend->fileSize;
            $att6 = $PreAmend->attachPath;
        }
        $this->createAttach($att6, $previousAmendFileSize, 54, $application_head->id);

        $att7 = null;
        $companyExtractFileSize = null;
        if ($request->file('companyExtract')) {
            $companyExtract = $request->file('companyExtract');
            $companyExtract = $this->storeAttachments($companyExtract);
            $companyExtractFileSize = $companyExtract->fileSize;
            $att7 = $companyExtract->attachPath;
        }
        $this->createAttach($att7, $companyExtractFileSize, 53, $application_head->id);

        // ParentCompanyAmendment::create([
        //     'applicationHead_id' => $application_head->id,
        //     'ParentCompanyName' => $request->newParentName,
        //     'parentEstablishCountry' => $request->newParentCountry,
        //     'parentAddress' => $request->newParentAddress,
        //     'ParentRegistrationNo' => $request->newRegNo,
        // ]);
        //

        $data = [
            'applicationHead_id'=>$application_head->id,
            'phone'=>$request->phone,
            'fax'=>$request->fax,
            'email'=>$request->email,
            'parentAddress'=>$request->newParentAddress
        ];

        if($request->parentType == "Company"){

            $data['ParentCompanyName'] = $request->newParentName;
            $data['ParentRegistrationNo'] = $request->newRegNo;
            $data['parentRegistrationDate'] = $request->newRegDate;
            $data['parentEstablishCountry'] = $request->newParentCountry;
            $data['ParentOrganizationType'] = "Company";

        }else{
            $data['parentGovName'] = $request->newGovName;
            $data['parentMinistryName'] = $request->newMinistryName;
            $data['ParentOrganizationType'] ="Government";
        }

        ParentCompanyAmendment::create($data);

        if($profile->ParentOrganizationType == "Company"){
            $phone = $profile->parent_company_phone;
            $fax = $profile->parent_company_fax;
            $email = $profile->parent_company_email;
        }else{
            $phone = $profile->parent_gov_phone;
            $fax = $profile->parent_gov_fax;
            $email = $profile->parent_gov_email;
        }

        $data2 =[
            'applicationHead_id'=>$application_head->id,
            'profile_id' => $profile->id,
            'parentAddress'=>$profile->parentAddress,
            'phone'=>$phone,
            'fax'=>$fax,
            'email'=>$email
        ];
        // dd($profile->ParentOrganizationType);
        if($profile->ParentOrganizationType == "Company"){
            $data2['ParentCompanyName'] = $profile->ParentCompanyName;
            $data2['ParentRegistrationNo'] = $profile->ParentRegistrationNo;
            $data2['parentRegistrationDate'] = $profile->parent_company_registration_date;
            $data2['parentEstablishCountry'] = $profile->parentEstablishCountry;
            $data2['ParentOrganizationType'] = "Company";
        }else{
            $data2['parentGovName'] = $profile->ParentGovName;
            $data2['parentMinistryName'] = $profile->parent_gov_ministry_name;
            $data2['ParentOrganizationType'] = "Government";
        }
        ParentCompanyAmendmentHistory::create($data2);

        // ParentCompanyAmendmentHistory::create([
        //     'applicationHead_id' => $application_head->id,
        //     'ParentCompanyName' => $profile->ParentCompanyName,
        //     'parentEstablishCountry' => $profile->parentEstablishCountry,
        //     'parentAddress' => $profile->parentAddress,
        //     'ParentRegistrationNo' => $profile->ParentRegistrationNo,
        //     'profile_id' => $profile->id,
        // ]);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function showParentComAmend($id)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $country = Country::all();
        $application_head = ApplicationHead::find($id);
        $parentComAmend = ParentCompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $parentComAmendHistory = ParentCompanyAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        return view('amendments.permitAmendmentShow', compact('attaches', 'application_head', 'parentComAmend', 'parentComAmendHistory','profile','country'));
    }

    public function sendbackParentComAmend($id)
    {
        $application_head = ApplicationHead::find($id);
        $parentComAmend = ParentCompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $country = Country::all();
        $attaches = AmendAttachment::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('amendments.permitAmendmentSendback', compact('profile', 'application_head', 'parentComAmend', 'country', 'attaches'));
    }

    public function approveParentComAmend($id)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $parentComAmend = ParentCompanyAmendment::where('applicationHead_id', $application_head->id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();

        return view('amendments.permitAmendmentApprove', compact('application_head', 'letter_head', 'parentComAmend', 'profile', 'micInfo'));
    }

    //form of investment amend
    public function formofInvestmentForm()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $formOfInvestment = FormOfInvestment::all();

        return view('permitAmend.changeFormofInvestment', compact('profile', 'formOfInvestment'));
    }

    public function storeFormofInvestmentAmend(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)
            ->first();

        $subject = 'ကော်မရှင်ခွင့်ပြုမိန့်ပါ ရင်းနှီးမြှုပ်နှံမှုပုံစံ ပြင်ဆင်ခြင်း';
        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(22);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 22,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id' => $permitType_id,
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
        $JointVentureFileSize = null;
        if ($request->file('jointVenture')) {
            $jointVenture = $request->file('jointVenture');
            $jointVenture = $this->storeAttachments($jointVenture);
            $JointVentureFileSize = $jointVenture->fileSize;
            $att3 = $jointVenture->attachPath;
        }
        $this->createAttach($att3, $JointVentureFileSize, 73, $application_head->id);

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

        $att7 = null;
        $previousAmendFileSize = null;
        if ($request->file('preAmend')) {
            $PreAmend = $request->file('preAmend');
            $PreAmend = $this->storeAttachments($PreAmend);
            $previousAmendFileSize = $PreAmend->fileSize;
            $att7 = $PreAmend->attachPath;
        }
        $this->createAttach($att7, $previousAmendFileSize, 54, $application_head->id);

        InvestmentFormAmendment::create([
            'InvestmentType' => $request->comFormOfInvest,
            'applicationHead_id' => $application_head->id,
        ]);
        InvestmentFormAmendmentHistory::create([
            'InvestmentType' => $profile->InvestmentType,
            'applicationHead_id' => $application_head->id,
            'profile_id' => $profile->id,
        ]);

        Session::put('formNo', $appType->formNo);
        Session::put('formMM', $appType->formMM);
        Session::put('companyName', $profile->CompanyName);
        Session::put('permitNo', $profile->PermitNo);

        return redirect()->route('payment');

        // Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');
        // return redirect()->route('home');
        // dd($rId);
    }

    public function showFormofInvest($id)
    {
        $application_head = ApplicationHead::find($id);
        $investForm = InvestmentFormAmendment::where('applicationHead_id', $application_head->id)->first();
        $investFormHistory = InvestmentFormAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('amendments.permitAmendmentShow', compact('profile', 'application_head', 'investForm', 'investFormHistory', 'attaches'));
    }

    public function sendbackFormofInvest($id)
    {
        $application_head = ApplicationHead::find($id);
        $investForm = InvestmentFormAmendment::where('applicationHead_id', $application_head->id)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)
            ->where('status_id', 0)->get();

        return view('amendments.permitAmendmentSendback', compact('profile', 'application_head', 'investForm', 'attaches'));
    }

    public function approveFormofInvestAmend($id)
    {
        $application_head = ApplicationHead::find($id);
        $investForm = InvestmentFormAmendment::where('applicationHead_id', $application_head->id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('amendments.permitAmendmentApprove', compact('application_head', 'letter_head', 'profile', 'investForm', 'micInfo'));
    }
    //form of invest amend end

    //parent company amend
    public function ParentAmendForm()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $country = Country::all();

        return view('permitAmend.changeParentCompanyName', compact('profile', 'country'));
    }

    //sale ratio amend
    public function saleRatioAmendForm()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('amendments.changeSaleRatioAmend', compact('profile'));
    }

    public function storeSaleRatioAmend(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $subject = 'ပြည်တွင်း ပြည်ပ ရောင်းချမှု အချိုးပြောင်းလဲခွင့်ပြုပါရန် တင်ပြခြင်း';
        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(28);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 28,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'permitType_id' => $permitType_id,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
            'reason' => $request->amendReason,
        ]);

        $att1 = null;
        $coverLetterFileSize = null;

        if ($request->file('CVAttach')) {
            $CVLetter = $request->file('CVAttach');
            $CVLetter = $this->storeAttachments($CVLetter);
            $coverLetterFileSize = $CVLetter->fileSize;
            $att1 = $CVLetter->attachPath;
        }

        $att2 = null;
        $BODFileSize = null;

        if ($request->file('bod')) {
            $BOD = $request->file('bod');
            $BOD = $this->storeAttachments($BOD);
            $BODFileSize = $BOD->fileSize;
            $att2 = $BOD->attachPath;
        }

        $att3 = null;
        $foreignInvestFileSize = null;

        if ($request->file('foreignInvestAtt')) {
            $Invest = $request->file('foreignInvestAtt');
            $Invest = $this->storeAttachments($Invest);
            $foreignInvestFileSize = $Invest->fileSize;
            $att3 = $Invest->attachPath;
        }

        $att7 = null;
        $previousAmendFileSize = null;
        if ($request->file('preAmend')) {
            $PreAmend = $request->file('preAmend');
            $PreAmend = $this->storeAttachments($PreAmend);
            $previousAmendFileSize = $PreAmend->fileSize;
            $att7 = $PreAmend->attachPath;
        }
        SaleRatioAmendment::create([
            'local_sale_ratio' => $request->saleRatioLocal,
            'foreign_sale_ratio' => $request->saleRatioFor,
            'BODAttach' => $att2,
            'BODFileSize' => $BODFileSize,
            'CVAttach' => $att1,
            'CVFileSize' => $coverLetterFileSize,
            'applicationHead_id' => $application_head->id,
            'CapitalBroughtAtt' => $att3,
            'CapitalBroughtFileSize' => $foreignInvestFileSize,
            'PreviousAmendAttach' => $att7,
            'PreviousAmendFileSize' => $previousAmendFileSize,
        ]);

        SaleRatioAmendmentHistory::create([
            'local_sale_ratio' => $profile->local_sale_ratio,
            'foreign_sale_ratio' => $profile->foreign_sale_ratio,
            'applicationHead_id' => $application_head->id,
            'profile_id' => $profile->id,
        ]);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    // investment period increase
    public function increaseInvestmentPeriod()
    {

        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $invPeriodStart = ProposalInvPeriod::where('user_id', Auth::user()->id)->first();
        $invPeriodEnd = ProposalInvPeriod::where('user_id', Auth::user()->id)
            ->latest()->first();

        $proposalPeriod = ProposalInvPeriod::where('user_id', Auth::user()->id)->orderBy('ApplyTimes')->get();
        $period = '';
        $periodEN = '';
        $i = 0;
        $numItems = count($proposalPeriod);
        foreach ($proposalPeriod as $key => $val) {
            $period .= formatPeriodMM($val->InvYear, $val->InvMonth, $val->InvDay);
            $periodEN .= formatPeriodEN($val->InvYear, $val->InvMonth, $val->InvDay);
            if (++$i != $numItems) { // check last record
                $period .= ' + ';
                $periodEN .= ' + ';
            }
        }
        return view('permitAmend.increaseInvestmentPeriod', compact('profile', 'invPeriodStart', 'invPeriodEnd','proposalPeriod', 'period','periodEN'));
    }

    public function submitIncreaseInvPeriod(Request $request)
    {
        $request->validate([
            'investmentStartDate'    => 'required|date',
            'investmentEndDate' => 'required|date|after_or_equal:investmentStartDate',
            'reason' => 'required',
            'coverLetter' => 'required',
            'bod' => 'required',
            'landContract' => 'required',
            'evidence' => 'required',
            'landOwnerEvidence' => 'required',
        ]);

        fileValidate($request->allFiles(),['addatt']);

        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $subject = 'ခွင့်ပြုမိန့် သို့မဟုတ် အတည်ပြုမိန့် သက်တမ်း တိုးမြှင့်ခွင့်ပြုပါရန် လျှောက်ထားခြင်း';

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(29);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 29,
            'section_id' => $section_id,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
            'reason' => $request->reason,
        ]);

        $invPerioddate = ProposalInvPeriod::where('user_id', Auth::user()->id)->selectRaw('SUM(InvYear) as totalyear, SUM(InvMonth) as totalmonth, SUM(InvDay) as totalday')->first();
        $invPeriodStart = ProposalInvPeriod::where('user_id', Auth::user()->id)->first();
        $invPeriodEnd = ProposalInvPeriod::where('user_id', Auth::user()->id)->latest()->first();

        IncreaseInvPeriodAmendHistory::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'InvestmentStartDate' => $invPeriodStart->InvestmentStartDate,
            'InvestmentEndDate' => $invPeriodEnd->InvestmentEndDate,
            'InvestmentPeriod' => $request->period,
            'InvestmentPeriodEN' => $request->periodEN,
            'InvYear' => $invPerioddate->totalyear,
            'InvMonth' => $invPerioddate->totalmonth,
            'InvDay' => $invPerioddate->totalday,
        ]);

        $period = '';
        if ($request->invYear != 0) {
            $period .= $this->en2mmNumber($request->invYear).'နှစ် ';
        }
        if ($request->invMonth != 0) {
            $period .= $this->en2mmNumber($request->invMonth).'လ ';
        }
        if ($request->invDay != 0) {
            $period .= $this->en2mmNumber($request->invDay).'ရက် ';
        }
        $apply_times = (int) $request->investmentType;

        AppDetailIncreaseInvPeriod::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'InvestmentStartDate' => $request->investmentStartDate,
            'InvestmentEndDate' => $request->investmentEndDate,
            'InvestmentPeriod' => $period,
            'InvYear' => $request->invYear,
            'InvMonth' => $request->invMonth,
            'InvDay' => $request->invDay,
            'ApplyTimes' => $apply_times,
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
        $bodFileSize = null;
        if ($request->file('bod')) {
            $bod = $request->file('bod');
            $bod = $this->storeAttachments($bod);
            $bodFileSize = $bod->fileSize;
            $att2 = $bod->attachPath;
        }
        $this->createAttach($att2, $bodFileSize, 21, $application_head->id);

        $att3 = null;
        $landContractFileSize = null;
        if ($request->file('landContract')) {
            $landContract = $request->file('landContract');
            $landContract = $this->storeAttachments($landContract);
            $landContractFileSize = $landContract->fileSize;
            $att3 = $landContract->attachPath;
        }
        $this->createAttach($att3, $landContractFileSize, 22, $application_head->id);

        $att4 = null;
        $evidenceFileSize = null;
        if ($request->file('evidence')) {
            $evidence = $request->file('evidence');
            $evidence = $this->storeAttachments($evidence);
            $evidenceFileSize = $evidence->fileSize;
            $att4 = $evidence->attachPath;
        }
        $this->createAttach($att4, $evidenceFileSize, 71, $application_head->id);

        $att5 = null;
        $landOwnerEvidenceFileSize = null;
        if ($request->file('landOwnerEvidence')) {
            $landOwnerEvidence = $request->file('landOwnerEvidence');
            $landOwnerEvidence = $this->storeAttachments($landOwnerEvidence);
            $landOwnerEvidenceFileSize = $evidence->fileSize;
            $att5 = $landOwnerEvidence->attachPath;
        }
        $this->createAttach($att5, $landOwnerEvidenceFileSize, 38, $application_head->id);

        if ($request->hasfile('addatt')) {
            $i = 0;
            $Description = $request->addDesc;

            $FilePath = $request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path = storage_path('app/upload').'/amendment_attach/';
                        $filename = Str::random(40).'AppoveLetter'.time().'.'.$file->getClientOriginalExtension();
                        $name = '/amendment_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size($upload_path.$filename) / 1048576, 3).' MB';
                        AmendAttachment::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'attach_description_id' => 54,
                            'path' => $name,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }
        }

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function increaseInvPeriodShow($id)
    {
        $application_head = ApplicationHead::find($id);

        $history = IncreaseInvPeriodAmendHistory::where('applicationHead_id', $id)->first();
        $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $id)->first();
        $originperiod = ProposalInvPeriod::where('user_id', Auth::user()->id)->orderBy('ApplyTimes')->get();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        return view('amendments.permitAmendmentShow', compact('application_head', 'history', 'amend', 'attaches','originperiod'));
    }

    public function increaseInvPeriodSendbackShow($id)
    {
        $application_head = ApplicationHead::find($id);
        $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $id)
            ->where('status_id', 0)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();

        return view('amendments.permitAmendmentSendback', compact('application_head', 'amend', 'attaches'));
    }

    public function increaseInvPeriodRpLetter($id)
    {
        $application_head = ApplicationHead::find($id);
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $history = IncreaseInvPeriodAmendHistory::where('applicationHead_id', $id)->first();
        $amend = AppDetailIncreaseInvPeriod::where('applicationHead_id', $application_head->id)->first();
        $micInfo = MICInformation::first();

        return view('amendments.permitAmendmentApprove', compact('application_head', 'letter_head', 'amend', 'history', 'profile', 'micInfo'));
    }

    // change type of business
    public function changeTypeofBusiness()
    {
        $businessTypes = BusinessActivity::all();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $hsCode = HsCode::all();
        $countries = Country::orderBy('CountryName', 'asc')->get();
        $export_types = ExportType::all();
        // get original products
        $products = SpecificProduct::where('user_id', Auth::user()->id)
            ->where('IsActive', '!=', 0)->get();
        $history = ProductAmendHistory::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->count();
        $amend = AppDetailProductAmend::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->count();
        // check product amend is in-process state
        $application_head = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('applicationType_id', 41)
            ->where('status_id', '!=', 8)
            ->where('status_id', '!=', 9)->count();
        // dd($profile);
        // check if original product is already saved in product amend
        // if it's not saved ? save
        if ($amend == 0 && $application_head == 0 && $history == 0) {
            foreach ($products as $key => $val) {
                AppDetailProductAmend::create([
                    'user_id' => Auth::user()->id,
                    'IsApplying' => 1,
                    'proposal_id' => $val->id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'Brand' => $val->Brand,
                    'ExportType' => $val->ExportType,
                    'IsActive' => $val->IsActive,
                ]);
                ProductAmendHistory::create([
                    'user_id' => Auth::user()->id,
                    'proposal_id' => $val->id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'Brand' => $val->Brand,
                    'ExportType' => $val->ExportType,
                    'IsActive' => $val->IsActive,
                ]);
            }
        }
        $approvedDate = ApplicationHead::where('user_id', Auth::user()->id)
            ->where(function ($query) {
                $query->where('applicationType_id', 5)
                    ->orWhere('applicationType_id', 9);
            })->latest()->first();

        return view('permitAmend.changeTypeofBusiness', compact('profile', 'businessTypes', 'approvedDate', 'hsCode', 'countries', 'export_types', 'application_head'));
    }

    public function submitChangeTypeofBusiness(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        if ($request->isChangeIncrease == 'increase') {
            $subject = 'ရင်းနှီးမြှုပ်နှံသည့်လုပ်ငန်းအမျိုးအစား တိုးချဲ့ခွင့်';
        } else {
            $subject = 'ရင်းနှီးမြှုပ်နှံသည့်လုပ်ငန်းအမျိုးအစား ပြောင်းလဲခွင့်';
        }

        if ($request->increase && $request->increaseQty) {
            $tmp = '၊ ထုတ်ကုန်အမျိုးအစား တိုးမြှင့်ခွင့်နှင့် ထုတ်ကုန်ပစ္စည်းအရေအတွက် တိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 1;
        } elseif ($request->increase) {
            $tmp = 'နှင့် ထုတ်ကုန်အမျိုးအစား တိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 1;
        } elseif ($request->increaseQty) {
            $tmp = 'နှင့် ထုတ်ကုန်ပစ္စည်းအရေအတွက် တိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 1;
        } elseif ($request->amend) {
            $tmp = 'နှင့် ထုတ်ကုန်ပစ္စည်းများ ပြောင်းလဲ/ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 2;
        } else {
            $tmp = 'ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
        }
        $subject = $subject.$tmp;

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(30);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 30,
            'section_id' => $section_id,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
            'reason' => $request->reason,
        ]);

        TypeofBusinessAmendHistory::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'businessActivity_id' => $profile->businessActivity_id,
            'BusinessTypeDes' => $profile->BusinessTypeDes,
        ]);

        AppDetailTypeofBusinessAmend::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'businessActivity_id' => $request->businessType_id,
            'BusinessTypeDes' => $request->businessType,
            'ChangeType' => $request->checkISIC,
        ]);
        AskQuestion::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'ChangeType' => $changeType,
            'IsChangeRaw' => $request->changeRaw,
            'IsChangeMachine' => $request->changeMachine,
            'IsChangeInv' => $request->isChangeInv,
            'IsChangeEmployee' => $request->isChangeEmp,
        ]);

        if ($request->productChange) {
            ProductAmendHistory::where('user_id', Auth::user()->id)
                ->where('applicationHead_id', null)
                ->update(['applicationHead_id' => $application_head->id]);
            AppDetailProductAmend::where('user_id', Auth::user()->id)
                ->where('applicationHead_id', null)
                ->update(['applicationHead_id' => $application_head->id]);
            AppDetailProductAmendIncreaseRaw::where('user_id', Auth::user()->id)
                ->where('applicationHead_id', null)
                ->update(['applicationHead_id' => $application_head->id]);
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
        $invPlanFileSize = null;
        if ($request->file('invPlan')) {
            $invPlan = $request->file('invPlan');
            $invPlan = $this->storeAttachments($invPlan);
            $invPlanFileSize = $invPlan->fileSize;
            $att3 = $invPlan->attachPath;
        }
        $this->createAttach($att3, $invPlanFileSize, 95, $application_head->id);

        $att3 = null;
        $normFileSize = null;
        if ($request->file('norm')) {
            $norm = $request->file('norm');
            $norm = $this->storeAttachments($norm);
            $normFileSize = $norm->fileSize;
            $att3 = $norm->attachPath;
        }
        $this->createAttach($att3, $normFileSize, 68, $application_head->id);

        // $att5 = NULL;
        // $yearlyRawFileSize = NULL;
        // if($request->file('yearlyRaw')){
        //     $yearlyRaw = $request->file('yearlyRaw');
        //     $yearlyRaw = $this->storeAttachments($yearlyRaw);
        //     $yearlyRawFileSize = $yearlyRaw->fileSize;
        //     $att5 = $yearlyRaw->attachPath;
        // }
        // $this->createAttach($att5,$yearlyRawFileSize,69,$application_head->id);

        // $att6 = NULL;
        // $productListFileSize = NULL;
        // if($request->file('productList')){
        //     $productList = $request->file('productList');
        //     $productList = $this->storeAttachments($productList);
        //     $productListFileSize = $productList->fileSize;
        //     $att6 = $productList->attachPath;
        // }
        // $this->createAttach($att6,$productListFileSize,70,$application_head->id);

        $att8 = null;
        $isicCodeFileSize = null;
        if ($request->file('isicCode')) {
            $isicCode = $request->file('isicCode');
            $isicCode = $this->storeAttachments($isicCode);
            $isicCodeFileSize = $isicCode->fileSize;
            $att8 = $isicCode->attachPath;
        }
        $this->createAttach($att8, $isicCodeFileSize, 94, $application_head->id);

        $att9 = null;
        $permitFileSize = null;
        if ($request->file('permit')) {
            $permit = $request->file('permit');
            $permit = $this->storeAttachments($permit);
            $permitFileSize = $permit->fileSize;
            $att9 = $permit->attachPath;
        }
        $this->createAttach($att9, $permitFileSize, 34, $application_head->id);

        if ($request->hasfile('addatt')) {
            $i = 0;
            $Description = $request->addDesc;

            $FilePath = $request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path = public_path().'/amendment_attach/';
                        $filename = Str::random(40).'amendment_attach'.time().'.'.$file->getClientOriginalExtension();
                        $name = '/amendment_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3).' MB';
                        AmendAttachment::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'attach_description_id' => 54,
                            'path' => $name,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }
        }
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function changeBusinessShow($id)
    {
        $application_head = ApplicationHead::find($id);

        $history = TypeofBusinessAmendHistory::where('applicationHead_id', $id)->first();
        $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $id)->first();

        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();

        return view('amendments.permitAmendmentShow', compact('application_head', 'history', 'amend', 'attaches'));
    }

    public function changeBusinessSendbackShow($id)
    {
        $application_head = ApplicationHead::find($id);
        $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $id)
            ->where('status_id', 0)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->where('status_id', 0)->get();

        return view('amendments.permitAmendmentSendback', compact('application_head', 'amend', 'attaches'));
    }

    public function changeBusinessRpLetter($id)
    {
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();
        $amend = AppDetailTypeofBusinessAmend::where('applicationHead_id', $application_head->id)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('amendments.permitAmendmentApprove', compact('application_head', 'letter_head', 'amend', 'profile', 'micInfo'));
    }

    public function changeBusinessSystem()
    {
        $businessSystem = BusinessSystem::all();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $formOfInvest = ExportType::all();
        $hsCode = HsCode::all();
        $countries = Country::orderBy('CountryName', 'asc')->get();

        return view('amendments.item.changeBusinessSystem', compact('profile', 'businessSystem', 'formOfInvest', 'hsCode', 'countries'));
    }

    public function fetchProductRatio()
    {
        $products = DB::table('specific_products as ad')
            ->join('hs_codes', 'hs_codes.id', '=', 'ad.proposalHsCode_id')
            ->leftjoin('countries', 'countries.id', 'ad.country_id')
            ->leftjoin('export_types as f', 'f.id', 'ad.ExportType')
            ->select('ad.*', 'hs_codes.code as code', 'countries.CountryName', 'f.ExportTypeMM')
            ->where('ad.user_id', Auth::user()->id)
            ->where('ad.IsActive', '!=', 0)
            ->get();
        $countries = Country::all();

        return response()->json([
            'data' => $products,
            'countries' => $countries,
        ]);
    }

    public function editProductRatio(Request $request)
    {
        $product = SpecificProduct::find($request->id);
        $countries = explode(',', $product->country_id);

        return response()->json([
            'data' => $product,
            'countries' => $countries,
        ]);
    }

    public function updateProductRatio(Request $request)
    {
        $product = SpecificProduct::find($request->id);
        $history = ProductSaleRatioHistory::where('proposal_id', $request->id)->count();
        if ($history == 0) {
            ProductSaleRatioHistory::create([
                'user_id' => Auth::user()->id,
                'proposal_id' => $product->id,
                'country_id' => $product->country_id,
                'ExportType' => $product->ExportType,
            ]);
        }
        $Pcountry = null;
        if ($request->input('Pcountry') != null) {
            $Pcountry = $request->input('Pcountry');
            $Pcountry = implode(',', $Pcountry);
        }
        $product->update([
            'country_id' => $Pcountry,
            'ExportType' => $request->input('exportType'),
        ]);

        return response()->json([
            'message' => 'Successfully updated data.',
        ]);
    }

    public function submitChangeBusinessSystem(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $subject = 'လုပ်ငန်းဆောင်ရွက်မှုစနစ် ပြောင်းလဲခွင့်ပြုပါရန် လျှောက်ထားခြင်း';

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(42);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 42,
            'section_id' => $section_id,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
            'reason' => $request->reason,
            'AmmendType' => $request->changeRatio, //(foreign/local/foreign,local)
        ]);

        ChangeBusinessSystemHistory::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'BusinessSystem' => $profile->BusinessSystem,
        ]);

        AppDetailChangeBusinessSystem::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'BusinessSystem' => $request->businessSystem,
            'AmendType' => $request->changeType,
        ]);

        ProductSaleRatioHistory::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->update(['applicationHead_id' => $application_head->id]);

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
        $exportFileSize = null;
        if ($request->file('export')) {
            $export = $request->file('export');
            $export = $this->storeAttachments($export);
            $exportFileSize = $export->fileSize;
            $att3 = $export->attachPath;
        }
        $this->createAttach($att3, $exportFileSize, 66, $application_head->id);

        $att4 = null;
        $importedSKDFileSize = null;
        if ($request->file('importedSKD')) {
            $importedSKD = $request->file('importedSKD');
            $importedSKD = $this->storeAttachments($importedSKD);
            $importedSKDFileSize = $importedSKD->fileSize;
            $att4 = $importedSKD->attachPath;
        }
        $this->createAttach($att4, $importedSKDFileSize, 67, $application_head->id);

        $att5 = null;
        $normFileSize = null;
        if ($request->file('norm')) {
            $norm = $request->file('norm');
            $norm = $this->storeAttachments($norm);
            $normFileSize = $norm->fileSize;
            $att5 = $norm->attachPath;
        }
        $this->createAttach($att5, $normFileSize, 68, $application_head->id);

        $att6 = null;
        $yearlyRawFileSize = null;
        if ($request->file('yearlyRaw')) {
            $yearlyRaw = $request->file('yearlyRaw');
            $yearlyRaw = $this->storeAttachments($yearlyRaw);
            $yearlyRawFileSize = $yearlyRaw->fileSize;
            $att6 = $yearlyRaw->attachPath;
        }
        $this->createAttach($att6, $yearlyRawFileSize, 69, $application_head->id);

        $att7 = null;
        $draftContractFileSize = null;
        if ($request->file('draftContract')) {
            $draftContract = $request->file('draftContract');
            $draftContract = $this->storeAttachments($draftContract);
            $draftContractFileSize = $draftContract->fileSize;
            $att7 = $draftContract->attachPath;
        }
        $this->createAttach($att7, $draftContractFileSize, 65, $application_head->id);
        $att8 = null;
        $productListFileSize = null;
        if ($request->file('productList')) {
            $productList = $request->file('productList');
            $productList = $this->storeAttachments($productList);
            $productListFileSize = $productList->fileSize;
            $att8 = $productList->attachPath;
        }
        $this->createAttach($att8, $productListFileSize, 70, $application_head->id);
        $att9 = null;
        $permitFileSize = null;
        if ($request->file('permit')) {
            $permit = $request->file('permit');
            $permit = $this->storeAttachments($permit);
            $permitFileSize = $permit->fileSize;
            $att9 = $permit->attachPath;
        }
        $this->createAttach($att9, $permitFileSize, 34, $application_head->id);
        $att10 = null;
        $amendRawFileSize = null;
        if ($request->file('amendRaw')) {
            $amendRaw = $request->file('amendRaw');
            $amendRaw = $this->storeAttachments($amendRaw);
            $amendRawFileSize = $amendRaw->fileSize;
            $att10 = $amendRaw->attachPath;
        }
        $this->createAttach($att10, $amendRawFileSize, 96, $application_head->id);

        $att11 = null;
        $originRawFileSize = null;
        if ($request->file('originRaw')) {
            $originRaw = $request->file('originRaw');
            $originRaw = $this->storeAttachments($originRaw);
            $originRawFileSize = $originRaw->fileSize;
            $att11 = $originRaw->attachPath;
        }
        $this->createAttach($att11, $originRawFileSize, 97, $application_head->id);

        $att12 = null;
        $originProductFileSize = null;
        if ($request->file('originProduct')) {
            $originProduct = $request->file('originProduct');
            $originProduct = $this->storeAttachments($originProduct);
            $originProductFileSize = $originProduct->fileSize;
            $att12 = $originProduct->attachPath;
        }
        $this->createAttach($att12, $originProductFileSize, 98, $application_head->id);

        if ($request->hasfile('addatt')) {
            $i = 0;
            $Description = $request->addDesc;

            $FilePath = $request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path = public_path().'/amendment_attach/';
                        $filename = Str::random(40).'amendment_attach'.time().'.'.$file->getClientOriginalExtension();
                        $name = '/amendment_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3).' MB';
                        AmendAttachment::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'attach_description_id' => 54,
                            'path' => $name,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }
        }
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function showSaleRatioAmend($id)
    {
        $application_head = ApplicationHead::find($id);
        $saleRatioAmend = SaleRatioAmendment::where('applicationHead_id', $application_head->id)->first();
        $saleRatioHistory = SaleRatioAmendmentHistory::where('applicationHead_id', $application_head->id)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('amendments.saleRatioAmendmentShow', compact('profile', 'application_head', 'saleRatioAmend', 'saleRatioHistory'));
    }

    public function approveSaleRatioAmend($id)
    {
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $saleRatioAmend = SaleRatioAmendment::where('applicationHead_id', $application_head->id)->first();
        $receiver = ReplyLetterReceiver::where('applicationHead_id', $id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $micInfo = MICInformation::first();

        return view('amendments.saleRatioAmendmentApprove', compact('application_head', 'letter_head', 'saleRatioAmend', 'receiver', 'micInfo'));
    }
    //sale ration amend end

    //capital brought extend
    public function foreignCapital()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $capitalInfoStartDate = ForeignCapitalBroughtInfo::where('profile_id', $profile->id)
            ->orderBy('CapitalBroughtDateTo', 'desc')
            ->first();

        return view('amendments.capital.foreignCapitalExtend', compact('profile', 'capitalInfoStartDate'));
    }

    public function foreignCapitalStore(Request $request)
    {
        $request->validate([
            'capitalExtendDateFrom' => 'required|date',
            'capitalExtendDateTo' => 'required|date|after_or_equal:capitalExtendDateFrom',
            'foreignAmount' => 'required',
            'foreignAmountRatio' => 'required',
            'amendReason' => 'required',
            'coverLetter' => 'required',
            'bod' => 'required',
            'capitalBroughtEvidence' => 'required',
            'capitalBrought' => 'required'
        ]);

        fileValidate($request->allFiles(),['addAttach']);

        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $foreignCapital = ForeignCapitalBroughtInfo::where('profile_id', $profile->id)->get();
        $subject = 'နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာမည့်ကာလတိုးမြှင့်ခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ';

        $appType = ApplicationType::find(34);
        $section_id = $appType->section_id;
        $rId = $this->referenceIdGenerate();
        $permitType_id = $this->permitTypeGenerate($appType, $profile);
        $application_head = ApplicationHead::create([
            'applicationType_id' => 34,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id' => $permitType_id,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'reason' => $request->amendReason,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        $att1 = null;
        $coverLetterFileSize = null;
        if ($request->file('coverLetter')) {
            $CVLetter = $request->file('coverLetter');
            $CVLetter = $this->storeAttachments($CVLetter);
            $coverLetterFileSize = $CVLetter->fileSize;
            $att1 = $CVLetter->attachPath;
        }
        $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

        $att2 = null;
        $CapitalBroughtEvidenceFileSize = null;
        if ($request->file('capitalBroughtEvidence')) {
            $capitalEvidence = $request->file('capitalBroughtEvidence');
            $capitalEvidence = $this->storeAttachments($capitalEvidence);
            $CapitalBroughtEvidenceFileSize = $capitalEvidence->fileSize;
            $att2 = $capitalEvidence->attachPath;
        }
        $this->createAttach($att2, $CapitalBroughtEvidenceFileSize, 33, $application_head->id);

        $att3 = null;
        $BODFileSize = null;
        if ($request->file('bod')) {
            $bod = $request->file('bod');
            $bod = $this->storeAttachments($bod);
            $BODFileSize = $bod->fileSize;
            $att3 = $bod->attachPath;
        }
        $this->createAttach($att3, $BODFileSize, 21, $application_head->id);

        $att4 = null;
        $CapitalBroughtFileSize = null;
        if ($request->file('capitalBrought')) {
            $capitalBrought = $request->file('capitalBrought');
            $capitalBrought = $this->storeAttachments($capitalBrought);
            $CapitalBroughtFileSize = $capitalBrought->fileSize;
            $att4 = $capitalBrought->attachPath;
        }
        $this->createAttach($att4, $CapitalBroughtFileSize, 87, $application_head->id);

        ForeignCapitalBroughtExtend::create([
            'CapitalBroughtDateFrom' => $request->capitalExtendDateFrom,
            'CapitalBroughtDateTo' => $request->capitalExtendDateTo,
            'capital_brought_year' => $request->capitalExtendYear,
            'capital_brought_month' => $request->capitalExtendMonth,
            'investmentRatio' => $request->foreignAmountRatio,
            'ApproveInvestAmountUSD' => $request->approveAmt,
            'applicationHead_id' => $application_head->id,
            'investAmountUSD' => $request->foreignAmount,
        ]);
        foreach ($foreignCapital as $result) {
            ForeignCapitalBroughtExtendHistory::create([
                'capital_brought_info_id' => $result->id,
                'applicationHead_id' => $application_head->id,
                'profile_id' => $profile->id,
            ]);
        }

        $i = 0;
        $Description = $request->descAttach;

        $FilePath = $request->file('addAttach');
        if ($FilePath) {
            foreach ($FilePath as $file) {
                if ($file) {
                    $upload_path = storage_path('app/upload').'/foreign_capital_attach/';
                    $filename = Str::random(40).'addAttatchment'.time().'.'.$file->getClientOriginalExtension();
                    $name = '/foreign_capital_attach/'.$filename;
                    $file->move($upload_path, $filename);
                    $fileSize = number_format(File::size($upload_path.$filename) / 1048576, 3).' MB';
                    Attachment::create([
                        'applicationHead_id' => $application_head->id,
                        'path' => $name,
                        'description' => $Description[$i],
                        'FileSize' => $fileSize,
                    ]);
                    $i++;
                }
            }
        }
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect('home');
    }

    //capital brough extend end

    //investment amount increase or decrease
    public function investmentCapital()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $currencies = Currency::all();
        $otherCapital = OtherProposalCapital::where('profile_id', $profile->id)->get();


        return view('amendments.capital.investmentCapitalChange', compact('profile', 'otherCapital', 'currencies'));
    }

    public function investmentCapitalStore(Request $request)
    {
        $total_capital_in_mmk = request('capitalMMK') + request('capitalUSD') * request('exchangeRate');
        $total_capital_in_usd = request('capitalUSD') + request('capitalMMK')/request('exchangeRate');
        $total_currency_id = request('currency');
        $total_invest_amount_mmk = request('totalMMK1') + request('totalUSD1') * request('exchangeRate');
        $total_invest_amount_usd = request('totalUSD1') + request('totalMMK1') / request('exchangeRate');

        $request->validate([
            'capitalTotal' => function ($attribute, $value, $fail) use ($total_capital_in_mmk, $total_currency_id, $total_capital_in_usd, $total_invest_amount_mmk, $total_invest_amount_usd){
                if($total_currency_id=='2' && ($value != $total_capital_in_mmk || $value != $total_invest_amount_mmk)){
                    $fail('The '.$attribute.' MMK must be the correct amount.');
                }else if($total_currency_id=='1' && ($value != $total_capital_in_usd || $value != $total_invest_amount_usd)){
                    $fail('The '.$attribute.' USD must be the correct amount.');
                }
            }
        ]);
        // dd($request);
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $otherCapital = OtherProposalCapital::where('profile_id', $profile->id)->get();
        $changeInvestAmtUSD = 0;
        $changeInvestAmtMMK = 0;
        $changeTotalAmt = 0;
        $changeInvestAmtUSD = $request->capitalUSD;
        $changeInvestAmtMMK = $request->capitalMMK;
        $changeTotalAmt = $request->capitalTotal;
        $subject = '';
        $type = '';
        if ($request->capitalChange == '1') {
            $subject = 'နိုင်ငံခြားမတည်ငွေရင်းပမာဏတိုးမြှင့်ခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ';
            $type = 'increase';
        } else {
            $subject = 'နိုင်ငံခြားမတည်ငွေရင်းပမာဏလျှော့ချခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ';
            $type = 'decrease';
        }
        $appType = ApplicationType::find(35);
        $section_id = $appType->section_id;
        $rId = $this->referenceIdGenerate();
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 35,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id' => $permitType_id,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'reason' => $request->amendReason,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        $att1 = null;
        $coverLetterFileSize = null;
        if ($request->file('coverLetter')) {
            $CVLetter = $request->file('coverLetter');
            $CVLetter = $this->storeAttachments($CVLetter);
            $coverLetterFileSize = $CVLetter->fileSize;
            $att1 = $CVLetter->attachPath;
        }
        $this->createAttach($att1, $coverLetterFileSize, 6, $application_head->id);

        $att2 = null;
        $incraseMachineFileSize = null;
        if ($request->file('increaseMachine')) {
            $increaseMachine = $request->file('increaseMachine');
            $increaseMachine = $this->storeAttachments($increaseMachine);
            $incraseMachineFileSize = $increaseMachine->fileSize;
            $att2 = $increaseMachine->attachPath;
        }
        $this->createAttach($att2, $incraseMachineFileSize, 41, $application_head->id);

        $att3 = null;
        $BODFileSize = null;
        if ($request->file('bod')) {
            $bod = $request->file('bod');
            $bod = $this->storeAttachments($bod);
            $BODFileSize = $bod->fileSize;
            $att3 = $bod->attachPath;
        }
        $this->createAttach($att3, $BODFileSize, 21, $application_head->id);

        $att4 = null;
        $loanFileSize = null;
        if ($request->file('increaseLoan')) {
            $loan = $request->file('increaseLoan');
            $loan = $this->storeAttachments($loan);
            $loanFileSize = $loan->fileSize;
            $att4 = $loan->attachPath;
        }
        $this->createAttach($att4, $loanFileSize, 42, $application_head->id);

        $att5 = null;
        $formOfInvestFileSize = null;
        if ($request->file('formOfInvest')) {
            $formOfInvest = $request->file('formOfInvest');
            $formOfInvest = $this->storeAttachments($formOfInvest);
            $formOfInvestFileSize = $formOfInvest->fileSize;
            $att5 = $formOfInvest->attachPath;
        }
        $this->createAttach($att5, $formOfInvestFileSize, 43, $application_head->id);

        $att6 = null;
        $InvestedCapitalFileSize = null;
        if ($request->file('investedCapital')) {
            $investedCapital = $request->file('investedCapital');
            $investedCapital = $this->storeAttachments($investedCapital);
            $InvestedCapitalFileSize = $investedCapital->fileSize;
            $att6 = $investedCapital->attachPath;
        }
        $this->createAttach($att6, $InvestedCapitalFileSize, 44, $application_head->id);

        $att7 = null;
        $balanceMachineFileSize = null;
        if ($request->file('balanceMachine')) {
            $balanceMachine = $request->file('balanceMachine');
            $balanceMachine = $this->storeAttachments($balanceMachine);
            $balanceMachineFileSize = $balanceMachine->fileSize;
            $att7 = $balanceMachine->attachPath;
        }
        $this->createAttach($att7, $balanceMachineFileSize, 45, $application_head->id);

        InvestmentCapitalChange::create([
            'applicationHead_id' => $application_head->id,
            'InvestmentType' => $profile->InvestmentType,
            'currency_id' => $profile->capital->total_currency_id,
            'amend_type' => $type,
            'investAmountUSD' => $changeInvestAmtUSD,
            'investAmountMMK' => $changeInvestAmtMMK,
            'TotalApproveAmount' => $changeTotalAmt,
            'check_machine_increase' => $request->machinery,
            'check_loan_increase' => $request->loan,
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
            'ExchangeRate' => $request->exchangeRate,
            'totalMMK' => $request->totalMMK1,
            'totalUSD'=> $request->totalUSD1,
        ]);

        InvestmentCapitalChangeHistory::create([
            'applicationHead_id' => $application_head->id,
            'profile_id' => $profile->id,
            'currency_id' => $profile->capital->total_currency_id,
            'InvestmentType' => $profile->InvestmentType,
            'ApproveInvestAmountUSD' => $profile->capital->ForeignCapitalAmount,
            'ApproveInvestAmountMMK' => $profile->capital->LocalCapitalAmount,
            'TotalApproveAmount' => $profile->capital->TotalInvestmentAmount,
            'cashMMK' => $profile->capital->cashMMK,
            'cashUSD' => $profile->capital->cashUSD,
            'machineMMK' => $profile->capital->machineMMK,
            'machineUSD' => $profile->capital->machineUSD,
            'rawMMK' => $profile->capital->rawMMK,
            'rawUSD' => $profile->capital->rawUSD,
            'constructionMMK' => $profile->capital->constructionMMK,
            'constructionUSD' => $profile->capital->constructionUSD,
            'vehicleMMK' => $profile->capital->vehicleMMK,
            'vehicleUSD' => $profile->capital->vehicleUSD,
            'buildingMMK' => $profile->capital->buildingMMK,
            'buildingUSD' => $profile->capital->buildingUSD,
            'furnitureMMK' => $profile->capital->furnitureMMK,
            'furnitureUSD' => $profile->capital->furnitureUSD,
            'intellectualUSD' => $profile->capital->intellectualUSD,
            'intellectualMMK' => $profile->capital->intellectualMMK,
            'ExchangeRate' => $profile->capital->exchange_rate,
            'totalMMK' => $request->totalMMK,
            'totalUSD' => $request->totalUSD,
            'cashTotal' => $profile->capital->cashTotal,
            'machineTotal' => $profile->capital->machineTotal,
            'constructionTotal' => $profile->capital->constructionTotal,
            'vehicleTotal' => $profile->capital->vehicleTotal,
            'rawTotal' => $profile->capital->rawTotal,
            'buildingTotal' => $profile->capital->buildingTotal,
            'furnitureTotal' => $profile->capital->furnitureTotal,
            'intellectualTotal' => $profile->capital->intellectualTotal,
        ]);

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
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect('home');
    }
    //investment amount increase or decrease  end

    //paymendSend
    public function paymentSend($id)
    {
        $application_head = ApplicationHead::find($id);
        $application_head->update([
            'status_id' => 12,
        ]);
        Alert::success('Congrats', 'Payment Success.');

        return redirect()->route('home');
    }

    public function proposalMachineAmend($value = '')
    {
        $hsCode = HsCode::all();
        $countries = Country::all();
        $machine_types = MachineType::all();
        $appType_id = 20;
        $this->saveMachineAmend();

        return view('amendments.item.applyMachineAmend', compact('hsCode', 'countries', 'machine_types', 'appType_id'));
    }

    public function approvedMachineAmend($value = '')
    {
        $hsCode = HsCode::all();
        $countries = Country::all();
        $machine_types = MachineType::all();
        $appType_id = 52;
        $this->saveMachineAmend();

        return view('amendments.item.applyMachineAmend', compact('hsCode', 'countries', 'machine_types', 'appType_id'));
    }

    public function saveMachineAmend($value = '')
    {
        $balanceAmtTotal = 0;
        ApplicationDetailMachineAmend::where('applicationHead_id', null)
            ->where('user_id', Auth::user()->id)->delete();
        MachineAmendHistory::where('applicationHead_id', null)
            ->where('user_id', Auth::user()->id)->delete();
        $machines = ApprovedProposalMachine::where('user_id', Auth::user()->id)
            ->where('itemType_id', 1)
            ->where('IsTaxExempted', 1)
            ->where('IsActive', '!=', 0)
            ->get();
        foreach ($machines as $val) {
            $appliedQty = 0;
            $appliedAmount = 0;
            $applyingQty = 0;
            $applyingAmount = 0;
            $returnedQty = 0;
            $returnedAmt = 0;
            $balanceQty = 0;
            $balanceAmt = 0;
            $applied = DB::table('application_detail_machines as ad')
                ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                ->where(function ($query) {
                    $query->where('ah.status_id', 9)
                        ->orWhere('ah.reRegisterStatus', 1);
                })
                ->where('ad.proposal_machine_id', '=', $val->id)
                ->where('ad.user_id', Auth::user()->id)
                ->groupBy('ad.proposal_machine_id')
                ->get();
            $isReturn = DB::table('application_detail_return_machines as ar')
                ->select(DB::raw('SUM(ReturnQty) AS qty, SUM(ReturnAmount) as amount'))
                ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                ->where('ah.status_id', 9)
                ->where('ar.proposal_machine_id', $val->id)
                ->groupBy('ar.proposal_machine_id')
                ->get();
            $applying = DB::table('application_detail_machines as ad')
                ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                ->where('ah.status_id', '!=', 9)
                ->where('ah.status_id', '!=', 8)
                ->where('ad.proposal_machine_id', '=', $val->id)
                ->where('ad.user_id', Auth::user()->id)
                ->groupBy('ad.proposal_machine_id')
                ->get();
            if ($applied->count() != 0) {
                $appliedQty = $applied[0]->qty;
                $appliedAmount = $applied[0]->amount;
            }
            if ($isReturn->count() != 0) {
                $returnedQty = $isReturn[0]->qty;
                $returnedAmt = $isReturn[0]->amount;
            }
            if ($applying->count() != 0) {
                $applyingQty = $applying[0]->qty;
                $applyingAmount = $applying[0]->amount;
            }
            // for balance qty and amount
            $balanceQty = ($val->Qty - ($appliedQty + $applyingQty)) + $returnedQty;

            if ($balanceQty == 0) {
                $balanceAmt = 0;
            } else {
                $balanceAmt = ($val->TotalPrice - ($appliedAmount + $applyingAmount)) + $returnedAmt;
            }

            $balanceAmtTotal += $balanceAmt;

            ApplicationDetailMachineAmend::create([
                'IsActive' => 1,
                'user_id' => Auth::user()->id,
                'proposal_id' => $val->id,
                'Description' => $val->Description,
                'proposalHsCode_id' => $val->proposalHsCode_id,
                'firstHsCode_id' => $val->firstHsCode_id,
                'hsCode_id' => $val->hsCode_id,
                'Unit' => $val->Unit,
                'UnitPrice' => $val->UnitPrice,
                'Qty' => $val->Qty,
                'TotalPrice' => $val->TotalPrice,
                'country_id' => $val->country_id,
                'currency_id' => $val->currency_id,
                'itemType_id' => $val->itemType_id,
                'machineType_id' => $val->machineType_id,
                'IsTaxExempted' => $val->IsTaxExempted,
                'IsProposal' => $val->IsProposal,
                'IsAmendProposal' => $val->IsAmendProposal,
                'AppliedQty' => $appliedQty,
                'AppliedAmount' => $appliedAmount,
                'ReturnedQty' => $returnedQty,
                'ReturnedAmt' => $returnedAmt,
                'ApplyingQty' => $applyingQty,
                'ApplyingAmount' => $applyingAmount,
                'BalanceQty' => $balanceQty,
                'BalanceAmt' => $balanceAmt,
            ]);
        }
        $amendBalanceAmt = AmendBalanceAmt::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->where('AmendType', 2)
            ->delete();
        // save origin balance amount
        AmendBalanceAmt::create([
            'user_id' => Auth::user()->id,
            'AmendType' => 2, // machine amend
            'OriginBalanceAmt' => $balanceAmtTotal,
            'AmendBalanceAmt' => $amendBalanceAmt,
        ]);
    }

    public function fetchMachineAmendList(Request $request)
    {
        $machinesAmends = DB::table('application_detail_machine_amends as h')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'h.hsCode_id')
            ->select('sec_hs_code_gps.code', 'h.*')
            ->where('applicationHead_id', null)
            ->where('user_id', Auth::user()->id)
            ->where('IsActive', '!=', 0)
            ->get();

        return response()->json([
            'data' => $machinesAmends,
        ]);
    }

    public function addMachineAmendList(Request $request)
    {
        // for display user (balance tmp table)/ for caculate amended balance amount
        ApplicationDetailMachineAmend::create([
            'IsActive' => 3, // add data
            'IsEdit' => 2, // change add data
            'user_id' => Auth::user()->id,
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'country_id' => $request->country_id,
            'itemType_id' => 1,
            'currency_id' => 1,
            'machineType_id' => $request->machineType_id,
            'IsTaxExempted' => $request->isTaxExempt,
            'AppliedQty' => 0,
            'AppliedAmount' => 0,
            'ReturnedQty' => 0,
            'ReturnedAmt' => 0,
            'ApplyingQty' => 0,
            'ApplyingAmount' => 0,
            'BalanceQty' => $request->qty,
            'BalanceAmt' => $request->totalPrice,
        ]);

        return response()->json([
            'message' => 'Successfully added data',
        ]);
    }

    public function editMachineAmendList(Request $request)
    {
        $amendMachine = ApplicationDetailMachineAmend::find($request->id);

        return response()->json([
            'data' => $amendMachine,
        ]);
    }

    public function updateMachineAmendList(Request $request)
    {
        $amendMachine = ApplicationDetailMachineAmend::find($request->id);

        if ($amendMachine->IsActive != 3) {
            $history = MachineAmendHistory::where('machine_amend_id', $request->id)
                ->count();
            if ($history == 0) {
                // save app detail raw amend history
                MachineAmendHistory::create([
                    'user_id' => Auth::user()->id,
                    'machine_amend_id' => $request->id,
                    'proposal_id' => $amendMachine->proposal_id,
                    'Description' => $amendMachine->Description,
                    'proposalHsCode_id' => $amendMachine->proposalHsCode_id,
                    'firstHsCode_id' => $amendMachine->firstHsCode_id,
                    'hsCode_id' => $amendMachine->hsCode_id,
                    'Unit' => $amendMachine->Unit,
                    'UnitPrice' => $amendMachine->UnitPrice,
                    'Qty' => $amendMachine->Qty,
                    'TotalPrice' => $amendMachine->TotalPrice,
                    'country_id' => $amendMachine->country_id,
                    'itemType_id' => $amendMachine->itemType_id,
                    'IsTaxExempted' => $amendMachine->IsTaxExempted,
                    'AppliedQty' => $amendMachine->AppliedQty,
                    'AppliedAmount' => $amendMachine->AppliedAmount,
                    'ReturnedQty' => $amendMachine->ReturnedQty,
                    'ReturnedAmt' => $amendMachine->ReturnedAmt,
                    'ApplyingQty' => $amendMachine->ApplyingQty,
                    'ApplyingAmount' => $amendMachine->ApplyingAmount,
                    'BalanceQty' => $amendMachine->BalanceQty,
                    'BalanceAmt' => $amendMachine->BalanceAmt,
                ]);
            }
            $isActive = 2; // update
            $isEdit = 1; // update status
        } else {
            $isActive = 3; // add
            $isEdit = 2; // add status
        }
        $amendMachine->update([
            'IsEdit' => $isEdit, // change data
            'IsActive' => $isActive, // update data or add data
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'country_id' => $request->country_id,
            'itemType_id' => 1,
            'machineType_id' => $request->machineType_id,
            'IsTaxExempted' => $request->isTaxExempt,
            'BalanceQty' => $request->remainQty,
            'BalanceAmt' => $request->remainAmt,
        ]);

        return response()->json([
            'message' => 'Successfully updated data.',
        ]);
    }

    public function deleteMachineAmendList(Request $request)
    {
        $amendMachine = ApplicationDetailMachineAmend::find($request->id);
        if ($amendMachine->IsActive == 3) {
            $amendMachine->delete();
        } else {
            $history = MachineAmendHistory::where('machine_amend_id', $request->id)
                ->count();
            if ($history == 0) {
                // save app detail raw amend history
                MachineAmendHistory::create([
                    'user_id' => Auth::user()->id,
                    'machine_amend_id' => $request->id,
                    'proposal_id' => $amendMachine->proposal_id,
                    'Description' => $amendMachine->Description,
                    'proposalHsCode_id' => $amendMachine->proposalHsCode_id,
                    'firstHsCode_id' => $amendMachine->firstHsCode_id,
                    'hsCode_id' => $amendMachine->hsCode_id,
                    'Unit' => $amendMachine->Unit,
                    'UnitPrice' => $amendMachine->UnitPrice,
                    'Qty' => $amendMachine->Qty,
                    'TotalPrice' => $amendMachine->TotalPrice,
                    'country_id' => $amendMachine->country_id,
                    'itemType_id' => $amendMachine->itemType_id,
                    'IsTaxExempted' => $amendMachine->IsTaxExempted,
                    'AppliedQty' => $amendMachine->AppliedQty,
                    'AppliedAmount' => $amendMachine->AppliedAmount,
                    'ReturnedQty' => $amendMachine->ReturnedQty,
                    'ReturnedAmt' => $amendMachine->ReturnedAmt,
                    'ApplyingQty' => $amendMachine->ApplyingQty,
                    'ApplyingAmount' => $amendMachine->ApplyingAmount,
                    'BalanceQty' => $amendMachine->BalanceQty,
                    'BalanceAmt' => $amendMachine->BalanceAmt,
                ]);
            }
            $amendMachine->update([
                'IsActive' => 0,
                'IsEdit' => 1, // change data
            ]);
        }

        return response()->json([
            'message' => 'Successfully deleted data.',
        ]);
    }

    public function submitMachineAmend(Request $request)
    {
        $user_id = Auth::user()->id;
        if ($request->appType_id == 20) {
            $subject = 'အဆိုပြုချက်ပါ စက်ပစ္စည်း / လုပ်ငန်းသုံးပစ္စည်းများအား အစားထိုးတင်သွင်းခွင့်/ ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြလာခြင်း';
        } else {
            $subject = 'ခွင့်ပြုပြီးစက်ပစ္စည်းများ အစားထိုးတင်သွင်းခွင့်/ ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြလာခြင်း';
        }
        $amendBalance = DB::table('application_detail_machine_amends as ad')
            ->select(DB::raw('SUM(BalanceAmt) as amount'))
            ->where('IsActive', '!=', 0)
            ->get();
        $amendBalanceAmt = $amendBalance[0]->amount;

        $originBalanceAmt = AmendBalanceAmt::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->where('AmendType', 2) // machine amend
            ->first();
        $originBalanceAmt = $originBalanceAmt->OriginBalanceAmt;

        if (abs($amendBalanceAmt) > abs($originBalanceAmt)) {
            return redirect()->back()->with('error', 'Your Amended total amount must not be greater than total amount in Proposal!');
        } else {
            $profile = Profile::where('user_id', $user_id)->first();
            $rId = $this->referenceIdGenerate();
            $appType = ApplicationType::find($request->appType_id);
            $section_id = $appType->section_id;
            $permitType_id = $this->permitTypeGenerate($appType, $profile);

            $application_head = ApplicationHead::create([
                'applicationType_id' => $request->appType_id,
                'section_id' => $section_id,
                'status_id' => 1,
                'permitType_id' => $permitType_id,
                'InvestorApplyTimes' => 1,
                'ReferenceID' => (string) $rId,
                'user_id' => $user_id,
                'profile_id' => $profile->id,
                'subject' => $subject,
                'FirstApplyDate' => now(),
                'FinalApplyDate' => now(),
            ]);
            AmendBalanceAmt::where('user_id', $user_id)
                ->where('applicationHead_id', null)
                ->where('AmendType', 2) //machine amend
                ->update([
                    'AmendBalanceAmt' => $amendBalanceAmt,
                    'applicationHead_id' => $application_head->id,
                ]);
            // update head-id in amend histories table
            MachineAmendHistory::where('user_id', $user_id)
                ->where('applicationHead_id', null)
                ->update(['applicationHead_id' => $application_head->id]);
            // update head-id in application detail amend
            ApplicationDetailMachineAmend::where('user_id', $user_id)
                ->where('applicationHead_id', null)
                ->update(['applicationHead_id' => $application_head->id]);

            // Save approve letter and attach
            if ($request->hasfile('permit')) {
                $FilePath = $request->file('permit');

                for ($i = 0; $i < count($FilePath); $i++) {
                    // permit attach
                    $permit = $FilePath[$i];
                    $upload_path = public_path().'/item_attach/';
                    $name = Str::random(40).'permit'.time().'.'.$permit->getClientOriginalExtension();
                    $permit->move($upload_path, $name);
                    $permitAttach = '/item_attach/'.$name;

                    $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3).' MB';

                    MicApproveLetter::create([
                        'applicationHead_id' => $application_head->id,
                        'LetterNo' => $request->permitNo[$i],
                        'LetterDate' => $request->permitDate[$i],
                        'LetterAttach' => $permitAttach,
                        'LetterFileSize' => $permitSize,
                    ]);
                }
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
            Alert::success('Congrats', 'You\'ve Successfully Applied.');

            return redirect()->route('home');
        }
    }

    // raw amend tax exempt
    public function rawAmendTaxExempt(Request $request)
    {
        $hsCode = HsCode::all();
        $countries = Country::all();
        $appType_id = 21;
        $year = $request->year;

        $years = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('status_id', 9)
            ->where('applicationType_id', 5)
            ->select('Year')
            ->distinct('Year')
            ->get();
        $yearCount = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('status_id', 9)
            ->where('applicationType_id', 5)
            ->count();

        return view('amendments.item.applyRawAmend', compact('hsCode', 'countries', 'appType_id', 'years', 'year', 'yearCount'));
    }

    // raw amend (tax)
    public function rawAmendTax(Request $request)
    {
        $hsCode = HsCode::all();
        $countries = Country::all();
        $appType_id = 51;
        $year = $request->year;

        $years = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('status_id', 9)
            ->where('applicationType_id', 9)
            ->select('Year')
            ->distinct('Year')
            ->get();
        $yearCount = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('status_id', 9)
            ->where('applicationType_id', 9)
            ->count();

        return view('amendments.item.applyRawAmend', compact('hsCode', 'countries', 'appType_id', 'years', 'year', 'yearCount'));
    }

    public function searchRawBalance(Request $request)
    {
        // if search, delete all raw amend and amend history data and create new
        if ($request->appType_id == 21) {
            $appType_id = 5;
        } else {
            $appType_id = 9;
        }
        $year = $request->year;
        $balanceAmtTotal = 0;
        if ($year != null) {
            $raws = DB::table('application_detail_annual_raw_form6s as am')
                ->join('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                ->select('am.*', 'ah.Year', 'ah.ApprovedLetterNo')
                ->where('ah.applicationType_id', $appType_id)
                ->where(function ($query) {
                    $query->where('ah.status_id', 9)
                        ->orWhere('ah.reRegisterStatus', 1);
                })
                ->where('ah.user_id', Auth::user()->id)
                ->where('ah.Year', $year)
                ->where('IsActive', '!=', 0)
                ->get();
        } else {
            $raws = ApprovedProposalRaw::where('user_id', Auth::user()->id)
                ->where('itemType_id', 1)
                ->where('IsActive', '!=', 0)->get();
        }
        // delete raw amend and history
        AppDetailRawAmend::where('applicationHead_id', null)
            ->where('user_id', Auth::user()->id)->delete();
        AppDetailRawAmendHistory::where('applicationHead_id', null)
            ->where('user_id', Auth::user()->id)->delete();
        foreach ($raws as $val) {
            $appliedQty = 0;
            $appliedAmount = 0;
            $applyingQty = 0;
            $applyingAmount = 0;
            $returnedQty = 0;
            $returnedAmt = 0;
            $balanceQty = 0;
            $balanceAmt = 0;
            if ($year != null) {
                $applied = DB::table('application_detail_raws as ad')
                    ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                    ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                    ->where(function ($query) {
                        $query->where('ah.status_id', 9)
                            ->orWhere('ah.reRegisterStatus', 1);
                    })
                    ->where('ah.Year', $val->Year)
                    ->where('ad.proposal_raw_id', '=', $val->id)
                    ->where('ad.user_id', Auth::user()->id)
                    ->groupBy('ad.proposal_raw_id')
                    ->get();
                $isReturn = DB::table('application_detail_return_raws as ar')
                    ->select(DB::raw('SUM(ReturnQty) AS qty, SUM(ReturnAmount) as amount'))
                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                    ->where('ah.status_id', 9)
                    ->where('ah.Year', $val->Year)
                    ->where('ar.proposal_raw_id', $val->id)
                    ->groupBy('ar.proposal_raw_id')
                    ->get();
                $applying = DB::table('application_detail_raws as ad')
                    ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                    ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                    ->where('ah.status_id', '!=', 9)
                    ->where('ah.status_id', '!=', 8)
                    ->where('ah.Year', $val->Year)
                    ->where('ad.proposal_raw_id', '=', $val->id)
                    ->where('ad.user_id', Auth::user()->id)
                    ->groupBy('ad.proposal_raw_id')
                    ->get();
                if ($applied->count() != 0) {
                    $appliedQty = $applied[0]->qty;
                    $appliedAmount = $applied[0]->amount;
                }
                if ($isReturn->count() != 0) {
                    $returnedQty = $isReturn[0]->qty;
                    $returnedAmt = $isReturn[0]->amount;
                }
                if ($applying->count() != 0) {
                    $applyingQty = $applying[0]->qty;
                    $applyingAmount = $applying[0]->amount;
                }
                // for balance qty and amount
                $balanceQty = ($val->Qty - ($appliedQty + $applyingQty)) + $returnedQty;

                if ($balanceQty == 0) {
                    $balanceAmt = 0;
                } else {
                    $balanceAmt = ($val->TotalPrice - ($appliedAmount + $applyingAmount)) + $returnedAmt;
                }

                $balanceAmtTotal += $balanceAmt;
            }
            AppDetailRawAmend::create([
                'IsActive' => 1,
                'user_id' => Auth::user()->id,
                'proposal_id' => $val->id,
                'Description' => $val->Description,
                'proposalHsCode_id' => $val->proposalHsCode_id,
                'firstHsCode_id' => $val->firstHsCode_id,
                'hsCode_id' => $val->hsCode_id,
                'Unit' => $val->Unit,
                'UnitPrice' => $val->UnitPrice,
                'Qty' => $val->Qty,
                'TotalPrice' => $val->TotalPrice,
                'country_id' => $val->country_id,
                'currency_id' => $val->currency_id,
                'itemType_id' => $val->itemType_id,
                'IsTaxExempted' => $val->IsTaxExempted,
                'IsProposal' => $val->IsProposal,
                'IsAmendProposal' => $val->IsAmendProposal,
                'AppliedQty' => $appliedQty,
                'AppliedAmount' => $appliedAmount,
                'ReturnedQty' => $returnedQty,
                'ReturnedAmt' => $returnedAmt,
                'ApplyingQty' => $applyingQty,
                'ApplyingAmount' => $applyingAmount,
                'BalanceQty' => $balanceQty,
                'BalanceAmt' => $balanceAmt,
            ]);
        }
        $amendBalanceAmt = AmendBalanceAmt::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->where('AmendType', 1)
            ->delete();
        // save origin balance amount
        AmendBalanceAmt::create([
            'user_id' => Auth::user()->id,
            'AmendType' => 1, // raw amend
            'OriginBalanceAmt' => $balanceAmtTotal,
        ]);

        return response()->json([
            'message' => 'Successfully search',
        ]);
    }

    public function fetchRawBalance(Request $request)
    {
        $rawAmends = DB::table('app_detail_raw_amends as h')
            ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'h.hsCode_id')
            ->select('sec_hs_code_gps.code', 'h.*')
            ->where('applicationHead_id', null)
            ->where('user_id', Auth::user()->id)
            ->where('IsActive', '!=', 0)
            ->get();

        return response()->json([
            'data' => $rawAmends,
        ]);
    }

    public function addRawBalance(Request $request)
    {
        // for display user (balance tmp table)/ for caculate amended balance amount
        $rawAmend = AppDetailRawAmend::create([
            'IsActive' => 3, // add data
            'IsEdit' => 2, // change add data
            'user_id' => Auth::user()->id,
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'country_id' => $request->country_id,
            'itemType_id' => 1,
            'IsTaxExempted' => $request->isTaxExempt,
            'AppliedQty' => 0,
            'AppliedAmount' => 0,
            'ReturnedQty' => 0,
            'ReturnedAmt' => 0,
            'ApplyingQty' => 0,
            'ApplyingAmount' => 0,
            'BalanceQty' => $request->qty,
            'BalanceAmt' => $request->totalPrice,
        ]);

        return response()->json([
            'message' => 'Successfully added data',
        ]);
    }

    public function editRawBalance(Request $request)
    {
        $amendRaw = AppDetailRawAmend::find($request->id);

        return response()->json([
            'data' => $amendRaw,
        ]);
    }

    public function updateRawBalance(Request $request)
    {
        $amendRaw = AppDetailRawAmend::find($request->id);

        if ($amendRaw->IsActive != 3) {
            $history = AppDetailRawAmendHistory::where('raw_amend_id', $request->id)
                ->count();
            if ($history == 0) {
                // save app detail raw amend history
                AppDetailRawAmendHistory::create([
                    'user_id' => Auth::user()->id,
                    'raw_amend_id' => $request->id,
                    'proposal_id' => $amendRaw->proposal_id,
                    'Description' => $amendRaw->Description,
                    'proposalHsCode_id' => $amendRaw->proposalHsCode_id,
                    'firstHsCode_id' => $amendRaw->firstHsCode_id,
                    'hsCode_id' => $amendRaw->hsCode_id,
                    'Unit' => $amendRaw->Unit,
                    'UnitPrice' => $amendRaw->UnitPrice,
                    'Qty' => $amendRaw->Qty,
                    'TotalPrice' => $amendRaw->TotalPrice,
                    'country_id' => $amendRaw->country_id,
                    'itemType_id' => $amendRaw->itemType_id,
                    'IsTaxExempted' => $amendRaw->IsTaxExempted,
                    'AppliedQty' => $amendRaw->AppliedQty,
                    'AppliedAmount' => $amendRaw->AppliedAmount,
                    'ReturnedQty' => $amendRaw->ReturnedQty,
                    'ReturnedAmt' => $amendRaw->ReturnedAmt,
                    'ApplyingQty' => $amendRaw->ApplyingQty,
                    'ApplyingAmount' => $amendRaw->ApplyingAmount,
                    'BalanceQty' => $amendRaw->BalanceQty,
                    'BalanceAmt' => $amendRaw->BalanceAmt,
                ]);
            }
            $isActive = 2; // update
            $isEdit = 1; // update status
        } else {
            $isActive = 3; // add
            $isEdit = 2; // add status
        }
        $amendRaw->update([
            'IsEdit' => $isEdit, // change data
            'IsActive' => $isActive, // update data or add data
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'country_id' => $request->country_id,
            'itemType_id' => 1,
            'IsTaxExempted' => $request->isTaxExempt,
            'BalanceQty' => $request->remainQty,
            'BalanceAmt' => $request->remainAmt,
        ]);

        return response()->json([
            'message' => 'Successfully updated data.',
        ]);
    }

    public function deleteRawBalance(Request $request)
    {
        $amendRaw = AppDetailRawAmend::find($request->id);
        if ($amendRaw->IsActive == 3) {
            $amendRaw->delete();
        } else {
            $history = AppDetailRawAmendHistory::where('raw_amend_id', $request->id)
                ->count();
            if ($history == 0) {
                // save app detail raw amend history
                AppDetailRawAmendHistory::create([
                    'user_id' => Auth::user()->id,
                    'raw_amend_id' => $request->id,
                    'proposal_id' => $amendRaw->proposal_id,
                    'Description' => $amendRaw->Description,
                    'proposalHsCode_id' => $amendRaw->proposalHsCode_id,
                    'firstHsCode_id' => $amendRaw->firstHsCode_id,
                    'hsCode_id' => $amendRaw->hsCode_id,
                    'Unit' => $amendRaw->Unit,
                    'UnitPrice' => $amendRaw->UnitPrice,
                    'Qty' => $amendRaw->Qty,
                    'TotalPrice' => $amendRaw->TotalPrice,
                    'country_id' => $amendRaw->country_id,
                    'itemType_id' => $amendRaw->itemType_id,
                    'IsTaxExempted' => $amendRaw->IsTaxExempted,
                    'AppliedQty' => $amendRaw->AppliedQty,
                    'AppliedAmount' => $amendRaw->AppliedAmount,
                    'ReturnedQty' => $amendRaw->ReturnedQty,
                    'ReturnedAmt' => $amendRaw->ReturnedAmt,
                    'ApplyingQty' => $amendRaw->ApplyingQty,
                    'ApplyingAmount' => $amendRaw->ApplyingAmount,
                    'BalanceQty' => $amendRaw->BalanceQty,
                    'BalanceAmt' => $amendRaw->BalanceAmt,
                ]);
            }
            $amendRaw->update([
                'IsActive' => 0,
                'IsEdit' => 1, // change data
            ]);
        }

        return response()->json([
            'message' => 'Successfully deleted data.',
        ]);
    }

    public function submitRawAmend(Request $request)
    {
        $user_id = Auth::user()->id;
        $year = $request->year;
        if ($request->appType_id == 21) {
            $routeName = 'rawAmendTaxExempt';
            $subject = 'ကုန်ကြမ်းစာရင်းအား ပြင်ဆင်၊ဖြည့်စွက်ခွင့်ပြုပါရန် တင်ပြလာခြင်း(အခွန်ကင်းလွတ်)';
        } elseif ($request->appType_id == 51) {
            $routeName = 'rawAmendTax';
            $subject = 'ကုန်ကြမ်းစာရင်းအား ပြင်ဆင်၊ဖြည့်စွက်ခွင့်ပြုပါရန် တင်ပြလာခြင်း(အခွန်ပေးဆောင်)';
        } else {
            $routeName = 'rawAmendTaxExempt';
            $subject = 'မူလအဆိုပြုချက်ပါ ကုန်ကြမ်းစာရင်းအား ပြင်ဆင်၊ဖြည့်စွက်ခွင့်ပြုပါရန် တင်ပြလာခြင်း';
        }
        $amendBalance = DB::table('app_detail_raw_amends as ad')
            ->select(DB::raw('SUM(BalanceAmt) as amount'))
            ->where('IsActive', '!=', 0)
            ->get();
        $amendBalanceAmt = $amendBalance[0]->amount;

        $originBalanceAmt = AmendBalanceAmt::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->where('AmendType', 1)
            ->first();
        $originBalanceAmt = $originBalanceAmt->OriginBalanceAmt;

        if (abs($amendBalanceAmt) > abs($originBalanceAmt)) {
            return redirect($routeName)->with('error', 'Your Amended total amount must not be greater than total balance amount.');
        } else {
            $profile = Profile::where('user_id', $user_id)->first();
            $rId = $this->referenceIdGenerate();
            $appType = ApplicationType::find($request->appType_id);
            $section_id = $appType->section_id;
            $permitType_id = $this->permitTypeGenerate($appType, $profile);

            $application_head = ApplicationHead::create([
                'applicationType_id' => $request->appType_id,
                'section_id' => $section_id,
                'status_id' => 1,
                'permitType_id' => $permitType_id,
                'Year' => $year,
                'InvestorApplyTimes' => 1,
                'ReferenceID' => (string) $rId,
                'user_id' => $user_id,
                'profile_id' => $profile->id,
                'subject' => $subject,
                'FirstApplyDate' => now(),
                'FinalApplyDate' => now(),
            ]);
            AmendBalanceAmt::where('user_id', $user_id)
                ->where('applicationHead_id', null)
                ->where('AmendType', 1)
                ->update([
                    'AmendBalanceAmt' => $amendBalanceAmt,
                    'applicationHead_id' => $application_head->id,
                ]);
            // update head-id in amend histories table
            AppDetailRawAmendHistory::where('user_id', $user_id)
                ->where('applicationHead_id', null)
                ->update(['applicationHead_id' => $application_head->id]);
            // update head-id in application detail amend
            AppDetailRawAmend::where('user_id', $user_id)
                ->where('applicationHead_id', null)
                ->update(['applicationHead_id' => $application_head->id]);

            // Save approve letter and attach
            if ($request->hasfile('permit')) {
                $FilePath = $request->file('permit');

                for ($i = 0; $i < count($FilePath); $i++) {
                    // permit attach
                    $permit = $FilePath[$i];
                    $upload_path = public_path().'/item_attach/';
                    $name = Str::random(40).'permit'.time().'.'.$permit->getClientOriginalExtension();
                    $permit->move($upload_path, $name);
                    $permitAttach = '/item_attach/'.$name;

                    $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3).' MB';

                    MicApproveLetter::create([
                        'applicationHead_id' => $application_head->id,
                        'LetterNo' => $request->permitNo[$i],
                        'LetterDate' => $request->permitDate[$i],
                        'LetterAttach' => $permitAttach,
                        'LetterFileSize' => $permitSize,
                    ]);
                }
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
            $normFileSize = null;
            if ($request->file('norm')) {
                $norm = $request->file('norm');
                $norm = $this->storeAttachments($norm);
                $normFileSize = $norm->fileSize;
                $att2 = $norm->attachPath;
            }
            $this->createAttach($att2, $normFileSize, 68, $application_head->id);
            // imported products
            $att3 = null;
            $importProductFileSize = null;
            if ($request->file('importProduct')) {
                $importProduct = $request->file('importProduct');
                $importProduct = $this->storeAttachments($importProduct);
                $importProductFileSize = $importProduct->fileSize;
                $att3 = $importProduct->attachPath;
            }
            $this->createAttach($att3, $importProductFileSize, 83, $application_head->id);
            // product plans
            $att4 = null;
            $productPlanFileSize = null;
            if ($request->file('productPlan')) {
                $productPlan = $request->file('productPlan');
                $productPlan = $this->storeAttachments($productPlan);
                $productPlanFileSize = $productPlan->fileSize;
                $att4 = $productPlan->attachPath;
            }
            $this->createAttach($att4, $productPlanFileSize, 84, $application_head->id);
            Alert::success('Congrats', 'You\'ve Successfully Applied.');

            return redirect()->route('home');
        }
    }

    public function invoiceAmend()
    {
        $appType_id = 24;
        $invoices = Invoice::where('user_id', Auth::user()->id)->get();

        return view('amendments.item.invoiceAmend', compact('invoices', 'appType_id'));
    }

    public function updateInvoiceAmend(Request $request)
    {
        $user_id = Auth::user()->id;
        $invoice = Invoice::find($request->id);

        // check if exist update invoice at least one time
        $historyCount = InvoiceAmendHistory::where('user_id', $user_id)->whereNull('applicationHead_id')->where('invoice_id', $invoice->id)->count();
        if ($historyCount == 0) {
            InvoiceAmendHistory::create([
                'user_id' => $user_id,
                'invoice_id' => $invoice->id,
                'InvoiceNo' => $invoice->InvoiceNo,
                'InvoiceDate' => $invoice->InvoiceDate,
                'Amount' => $invoice->Amount,
                'PortOfLoading' => $invoice->PortOfLoading,
                'CountryOfOrigin' => $invoice->CountryOfOrigin,
                'PortOfDestination' => $invoice->PortOfDestination,
                'ModeOfTransport' => $invoice->ModeOfTransport,
                'TermOfPayment' => $invoice->TermOfPayment,
                'Buyer' => $invoice->Buyer,
                'Seller' => $invoice->Seller,
                'InvoiceAttach' => $invoice->InvoiceAttach,
                'FileSize' => $invoice->FileSize,
            ]);
        }
        $amendCount = ApplicationDetailInvoiceAmend::where('user_id', $user_id)->whereNull('applicationHead_id')->where('invoice_id', $invoice->id)->count();
        if ($amendCount == 0) {
            if ($request->hasfile('newInvoice')) {
                $newInvoice = $request->file('newInvoice');
                $upload_path = public_path().'/invoice_attach/';
                $name = Str::random(40).'newInvoice'.time().'.'.$newInvoice->getClientOriginalExtension();
                $newInvoice->move($upload_path, $name);
                $newInvoiceAttach = '/invoice_attach/'.$name;

                $newInvoiceSize = number_format(File::size(public_path($newInvoiceAttach)) / 1048576, 3).' MB';
                ApplicationDetailInvoiceAmend::create([
                    'user_id' => $user_id,
                    'invoice_id' => $invoice->id,
                    'InvoiceNo' => $request->input('invoiceNo'),
                    'InvoiceDate' => $request->input('invoiceDate'),
                    'PortOfLoading' => $request->input('port'),
                    'CountryOfOrigin' => $request->input('country'),
                    'PortOfDestination' => $request->input('destination'),
                    'ModeOfTransport' => $request->input('transport'),
                    'TermOfPayment' => $request->input('term'),
                    'Buyer' => $request->input('buyer'),
                    'Seller' => $request->input('seller'),
                    'InvoiceAttach' => $newInvoiceAttach,
                    'FileSize' => $newInvoiceSize,
                ]);
            }
        } else {
            if ($request->hasfile('newInvoice')) {
                $newInvoice = $request->file('newInvoice');
                $upload_path = public_path().'/invoice_attach/';
                $name = Str::random(40).'newInvoice'.time().'.'.$newInvoice->getClientOriginalExtension();
                $newInvoice->move($upload_path, $name);
                $newInvoiceAttach = '/invoice_attach/'.$name;

                $newInvoiceSize = number_format(File::size(public_path($newInvoiceAttach)) / 1048576, 3).' MB';
                ApplicationDetailInvoiceAmend::where('user_id', $user_id)->whereNull('applicationHead_id')->where('invoice_id', $invoice->id)->update([
                    'InvoiceNo' => $request->input('invoiceNo'),
                    'InvoiceDate' => $request->input('invoiceDate'),
                    'PortOfLoading' => $request->input('port'),
                    'CountryOfOrigin' => $request->input('country'),
                    'PortOfDestination' => $request->input('destination'),
                    'ModeOfTransport' => $request->input('transport'),
                    'TermOfPayment' => $request->input('term'),
                    'Buyer' => $request->input('buyer'),
                    'Seller' => $request->input('seller'),
                    'InvoiceAttach' => $newInvoiceAttach,
                    'FileSize' => $newInvoiceSize,
                ]);
            }
        }

        return redirect()->back();
    }

    public function submitInvoiceAmend(Request $request)
    {
        $user_id = Auth::user()->id;
        $subject = 'ကော်မရှင်ခွင့်ပြုပြီး ကုန်ပို့လွှာ (Invoice) ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြလာခြင်း';

        $profile = Profile::where('user_id', $user_id)->first();
        $rId = $this->referenceIdGenerate();
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);
        ApplicationDetailInvoiceAmend::where('user_id', $user_id)->whereNull('applicationHead_id')->update(['applicationHead_id' => $application_head->id]);
        InvoiceAmendHistory::where('user_id', $user_id)->whereNull('applicationHead_id')->update(['applicationHead_id' => $application_head->id]);
        // Save approve letter and attach
        if ($request->hasfile('permit')) {
            $FilePath = $request->file('permit');

            for ($i = 0; $i < count($FilePath); $i++) {
                // permit attach
                $permit = $FilePath[$i];
                $upload_path = public_path().'/item_attach/';
                $name = Str::random(40).'permit'.time().'.'.$permit->getClientOriginalExtension();
                $permit->move($upload_path, $name);
                $permitAttach = '/item_attach/'.$name;

                $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3).' MB';

                MicApproveLetter::create([
                    'applicationHead_id' => $application_head->id,
                    'LetterNo' => $request->permitNo[$i],
                    'LetterDate' => $request->permitDate[$i],
                    'LetterAttach' => $permitAttach,
                    'LetterFileSize' => $permitSize,
                ]);
            }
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

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    // change location of investment
    public function changeLocationofInv($value = '')
    {
        $lands = ProposalLand::where('user_id', Auth::user()->id)->get();
        $isApplyingOldCase = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('applicationType_id', 31)
            ->where('status_id', '!=', 9)->count();

        //$profile = Profile::where('user_id', Auth::user()->id)->get();
        $region = Region::all();
        $district = District::all();
        $township = Township::all();
        $landType = LandType::all();
        $ownerTypes = OwnerType::all();
        $currencies = Currency::all();

        $invAmends = ChangeLocationofInvAmendHistory::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->count();

        // store all histories only one time on click form if it does not have previous old form (အရင်လျှောက်ထားတဲ့ case approve ကျမှ ထည့်မယ်)
        if ($invAmends == 0 && $isApplyingOldCase == 0) {
            foreach ($lands as $key => $val) {
                $history = ChangeLocationofInvAmendHistory::create([
                    'user_id' => Auth::user()->id,
                    'land_id' => $val->id,
                    'status_id' => 1,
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

                // get building info deals with proposal land id
                $buildings = BuildingInformation::where('land_id', $val->id)->get();
                // save building history deal with change location history land id
                foreach ($buildings as $val) {
                    ChangeBuildingofLocationHistory::create([
                        'user_id' => Auth::user()->id,
                        'land_id' => $history->id,
                        'qty' => $val->qty,
                        'unit' => $val->unit,
                        'area' => $val->area,
                        'floor' => $val->floor,
                    ]);
                }
            }
        }

        // store permit only one time on click form
        $oldPermitLand = PermitLandOld::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->count();
        $permitLand = PermitLand::where('user_id', Auth::user()->id)->first();

        if ($oldPermitLand == 0) {
            PermitLandOld::create([
                'user_id' => Auth::user()->id,
                'LandName' => $permitLand->LandName,
                'TotalAcres' => $permitLand->TotalAcres,
            ]);
        }

        return view('amendments.land.changeLocationofInv', compact('lands', 'region', 'district', 'township', 'landType', 'ownerTypes', 'currencies'));
    }

    public function addLandFormInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'landRentFrom' => 'required',
            'landRentTo' => 'required',
            'landOwnerType' => 'required',
            'landWard' => 'required',
            'landAddress' => 'required',
            'landArea' => 'required',
            'landType' => 'required',
        ]);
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

            if ($request->paymentType == 1) {
                $perYear = $request['landLeasePriceYear'];
                $perMonth = null;
            } else {
                $perYear = null;
                $perMonth = $request['landLeasePriceYear'];
            }
            $land = AppDetailChangeLocationofInv::create([
                'user_id' => Auth::user()->id,
                'status_id' => 1, // add data/ edit data
                'leaseStartDate' => $request['landRentFrom'],
                'leaseEndDate' => $request['landRentTo'],
                'leasePeriod' => $request['leasePeriod'],
                'OwnerType' => $request['landOwnerType'],
                'Name' => $request['landIndName'],
                'CompanyName' => $request['landComName'],
                'CompanyRegistrationNo' => $request['landComReg'],
                'GovernmentName' => $request['landGovName'],
                'ContactName' => $request['landContactName'],
                'ContactPosition' => $request['landContactPosition'],
                'ContactPhone' => $request['landContactPhone'],
                'ContactEmail' => $request['landContactEmail'],
                'region_id' => $request['landRegion'],
                'district_id' => $request['landDistrict'],
                'township_id' => $request['landTownship'],
                'ward' => $request['landWard'],
                'DetailAddress' => $request['landAddress'],
                'businessZone_id' => $businessZone,
                'landAreaAcres' => $request['landArea'],
                'landType' => $request['landType'],
                'leasePriceOneYear' => $perYear,
                'leasePriceOneMonth' => $perMonth,
                'currency_id' => $request['currency_id'],
                'rentTypes' => $request['rentTypeCheck'],
                'otherRental' => $request['otherRental'],
            ]);

            ChangeBuildingofLocation::where('user_id', Auth::user()->id)
                ->where('land_id', null)
                ->update([
                    'land_id' => $land->id,
                ]);

            return response()->json([
                'status' => 200,
                'message' => 'Building Infomation Added Already',
            ]);
        }
    }

    public function fetchLandFormInfo()
    {
        $oldLands = ChangeLocationofInvAmendHistory::where('status_id', '!=', 0)
            ->where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->get();

        $newLands = AppDetailChangeLocationofInv::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->get();

        return response()->json([
            'oldLands' => $oldLands,
            'newLands' => $newLands,
        ]);
    }

    public function viewLandFormInfo(Request $request)
    {
        if ($request->showId == 1) {
            $land = ChangeLocationofInvAmendHistory::where('id', $request->id)->first();
            $buildings = BuildingInformation::where('land_id', $land->land_id)->get();
        } else {
            $land = AppDetailChangeLocationofInv::where('id', $request->id)->first();
            $buildings = ChangeBuildingofLocation::where('land_id', $land->id)->get();
        }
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
        ]);
    }

    public function deleteLandFormInfo(Request $request)
    {
        // update status from old data
        if ($request->deleteId == 1) {
            ChangeLocationofInvAmendHistory::where('id', $request->id)->update(['status_id' => 0]);

            $land = ChangeLocationofInvAmendHistory::find($request->id);
            BuildingInformation::where('land_id', $land->land_id)->delete();
        } else { // delete from add new data
            $newLand = AppDetailChangeLocationofInv::find($request->id);
            $newLand->delete();
            ChangeBuildingofLocation::where('land_id', $newLand->id)->delete();
        }

        return response()->json([
            'message' => 'Successfully deleted.',
        ]);
    }

    // public function showByLandtype(Request $request)
    // {
    //     $land = ProposalLand::where('id', $request->id)->first();
    //     $zone = $land->business_zone->nameMM;
    //     $regionId = $land->business_zone->region_id;

    //     return response()->json([
    //         'land' => $land,
    //         'zone' => $zone,
    //         'regionId' => $regionId,
    //     ]);
    // }

    public function addBuildingAmend(Request $request)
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
            $buildingInfo = new ChangeBuildingofLocation;
            $buildingInfo->user_id = Auth::user()->id;
            $buildingInfo->qty = $request->qty;
            $buildingInfo->unit = $request->unit;
            $buildingInfo->area = $request->area;
            $buildingInfo->floor = $request->floor;
            $buildingInfo->save();

            return response()->json([
                'status' => 200,
                'message' => 'Successfully added building information.',
            ]);
        }
    }

    public function fetchBuildingAmend()
    {
        $buildingInfo = ChangeBuildingofLocation::where('user_id', Auth::user()->id)
            ->where('land_id', null)
            ->get();

        return response()->json([
            'buildingInfo' => $buildingInfo,
        ]);
    }

    public function deleteBuildingAmend(Request $request)
    {
        $buildingInfo = ChangeBuildingofLocation::find($request->id);
        $buildingInfo->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    public function submitChangeLocationofInv(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $changeType = '';

        if ($request->changeType == 'all') {
            $subject = 'ရင်းနှီးမြှုပ်နှံမှု ပြုလုပ်သည့်အရပ်ဒေသ ပြောင်းလဲဆောင်ရွက်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = $request->changeType;
        } elseif ($request->changeType == 'locIncrease') {
            $subject = 'ရင်းနှီးမြှုပ်နှံမှု ပြုလုပ်သည့်အရပ်ဒေသ တိုးချဲ့ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = $request->changeType;
        } else {
            $subject = 'ရင်းနှီးမြှုပ်နှံမှု ပြုလုပ်သည့်အရပ်ဒေသ လျှော့ချခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = $request->changeType;
        }
        $isIncreased = null;
        if ($request->has('isIncreasedInv')) {
            if ($request->isApplied == 1) { // already applied investment increase
                $isIncreased = 1;
            } else { // still applying investment increase
                $isIncreased = 2;
            }
        }

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(31);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 31,
            'section_id' => $section_id,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
            'AmmendType' => $changeType,
            'IsIncreaseInv' => $isIncreased,
        ]);

        ChangeBuildingofLocation::where('applicationHead_id', null)
            ->where('user_id', Auth::user()->id)
            ->update(['applicationHead_id' => $application_head->id]);

        ChangeLocationofInvAmendHistory::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->update(['applicationHead_id' => $application_head->id]);

        AppDetailChangeLocationofInv::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->update(['applicationHead_id' => $application_head->id]);
        PermitLandOld::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->update(['applicationHead_id' => $application_head->id]);

        PermitLandNew::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'LandName' => $request->permitLand,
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
        $bodFileSize = null;
        if ($request->file('bod')) {
            $bod = $request->file('bod');
            $bod = $this->storeAttachments($bod);
            $bodFileSize = $bod->fileSize;
            $att2 = $bod->attachPath;
        }
        $this->createAttach($att2, $bodFileSize, 21, $application_head->id);

        $att3 = null;
        $landContractFileSize = null;
        if ($request->file('landContract')) {
            $landContract = $request->file('landContract');
            $landContract = $this->storeAttachments($landContract);
            $landContractFileSize = $landContract->fileSize;
            $att3 = $landContract->attachPath;
        }
        $this->createAttach($att3, $landContractFileSize, 22, $application_head->id);

        $att4 = null;
        $evidenceFileSize = null;
        if ($request->file('evidence')) {
            $evidence = $request->file('evidence');
            $evidence = $this->storeAttachments($evidence);
            $evidenceFileSize = $evidence->fileSize;
            $att4 = $evidence->attachPath;
        }
        $this->createAttach($att4, $evidenceFileSize, 23, $application_head->id);

        $attPayment = null;
        $paymentTableFileSize = null;
        if ($request->file('paymentTable')) {
            $paymentTable = $request->file('paymentTable');
            $paymentTable = $this->storeAttachments($paymentTable);
            $paymentTableFileSize = $paymentTable->fileSize;
            $attPayment = $paymentTable->attachPath;
        }
        $this->createAttach($attPayment, $paymentTableFileSize, 76, $application_head->id);

        $att5 = null;
        $extLandContractFileSize = null;
        if ($request->file('extLandContract')) {
            $extLandContract = $request->file('extLandContract');
            $extLandContract = $this->storeAttachments($extLandContract);
            $extLandContractFileSize = $extLandContract->fileSize;
            $att5 = $extLandContract->attachPath;
        }
        $this->createAttach($att5, $extLandContractFileSize, 24, $application_head->id);

        $att6 = null;
        $extEvidenceFileSize = null;
        if ($request->file('extEvidence')) {
            $extEvidence = $request->file('extEvidence');
            $extEvidence = $this->storeAttachments($extEvidence);
            $extEvidenceFileSize = $extEvidence->fileSize;
            $att6 = $extEvidence->attachPath;
        }
        $this->createAttach($att6, $extEvidenceFileSize, 25, $application_head->id);

        $attMap = null;
        $distanceMapFileSize = null;
        if ($request->file('distanceMap')) {
            $distanceMap = $request->file('distanceMap');
            $distanceMap = $this->storeAttachments($distanceMap);
            $distanceMapFileSize = $distanceMap->fileSize;
            $attMap = $distanceMap->attachPath;
        }
        $this->createAttach($attMap, $distanceMapFileSize, 77, $application_head->id);

        $att7 = null;
        $invIncreaseFileSize = null;
        if ($request->file('invIncrease')) {
            $invIncrease = $request->file('invIncrease');
            $invIncrease = $this->storeAttachments($invIncrease);
            $invIncreaseFileSize = $invIncrease->fileSize;
            $att7 = $invIncrease->attachPath;
        }
        $this->createAttach($att7, $invIncreaseFileSize, 26, $application_head->id);

        $attOwnerAgree = null;
        $ownerAgreeFileSize = null;
        if ($request->file('ownerAgree')) {
            $ownerAgree = $request->file('ownerAgree');
            $ownerAgree = $this->storeAttachments($ownerAgree);
            $ownerAgreeFileSize = $ownerAgree->fileSize;
            $attOwnerAgree = $ownerAgree->attachPath;
        }
        $this->createAttach($attOwnerAgree, $ownerAgreeFileSize, 78, $application_head->id);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function amendProduct()
    {
        $hsCode = HsCode::all();
        $countries = Country::orderBy('CountryName', 'asc')->get();
        $formOfInvest = ExportType::all();

        // get original products
        $products = SpecificProduct::where('user_id', Auth::user()->id)
            ->where('IsActive', '!=', 0)->get();

        $history = ProductAmendHistory::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->count();
        $amend = AppDetailProductAmend::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->count();
        // check product amend is in-process state
        $application_head = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('applicationType_id', 41)
            ->where('status_id', '!=', 8)
            ->where('status_id', '!=', 9)->count();

        // check if original product is already saved in product amend
        // if it's not saved ? save
        if ($amend == 0 && $application_head == 0 && $history == 0) {
            foreach ($products as $key => $val) {
                AppDetailProductAmend::create([
                    'user_id' => Auth::user()->id,
                    'proposal_id' => $val->id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'Brand' => $val->Brand,
                    'ExportType' => $val->ExportType,
                    'IsActive' => $val->IsActive,
                ]);

                ProductAmendHistory::create([
                    'user_id' => Auth::user()->id,
                    'proposal_id' => $val->id,
                    'Description' => $val->Description,
                    'proposalHsCode_id' => $val->proposalHsCode_id,
                    'firstHsCode_id' => $val->firstHsCode_id,
                    'hsCode_id' => $val->hsCode_id,
                    'Unit' => $val->Unit,
                    'UnitPrice' => $val->UnitPrice,
                    'Qty' => $val->Qty,
                    'TotalPrice' => $val->TotalPrice,
                    'country_id' => $val->country_id,
                    'Brand' => $val->Brand,
                    'ExportType' => $val->ExportType,
                    'IsActive' => $val->IsActive,
                ]);
            }
        }
        $approvedDate = ApplicationHead::where('user_id', Auth::user()->id)
            ->where(function ($query) {
                $query->where('applicationType_id', 5)
                    ->orWhere('applicationType_id', 9);
            })->latest()->first();

        return view('amendments.item.amendProduct', compact('hsCode', 'application_head', 'countries', 'formOfInvest', 'approvedDate'));
    }

    public function fetchProductAmend()
    {
        $products = DB::table('app_detail_product_amends as ad')
            ->join('hs_codes', 'hs_codes.id', '=', 'ad.proposalHsCode_id')
            ->leftjoin('countries', 'countries.id', 'ad.country_id')
            ->leftjoin('export_types as f', 'f.id', 'ad.ExportType')
            ->select('ad.*', 'hs_codes.code as code', 'countries.CountryName', 'f.ExportTypeMM')
            ->where('ad.user_id', Auth::user()->id)
            ->where('ad.IsActive', '!=', 0)
            ->where('applicationHead_id', null)
            ->get();
        $countries = Country::all();

        return response()->json([
            'data' => $products,
            'countries' => $countries,
        ]);
    }

    public function editProductAmend(Request $request)
    {
        $product = AppDetailProductAmend::find($request->id);
        $countries = explode(',', $product->country_id);

        return response()->json([
            'data' => $product,
            'countries' => $countries,
        ]);
    }

    public function addProductAmend(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Pdescription' => 'required',
            'PhsCode_id' => 'required',
            'PunitPrice' => 'required',
            'Pqty' => 'required',
            'brand' => 'required',
            'exportType' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $Pcountry = null;
        if ($request->input('Pcountry') != null) {
            $Pcountry = $request->input('Pcountry');
            $Pcountry = implode(',', $Pcountry);
        }
        AppDetailProductAmend::create([
            'user_id' => Auth::user()->id,
            'IsApplying' => 1,
            'IsEdit' => 2, // change add data
            'IsActive' => 3, // status for adding
            'Description' => $request->input('Pdescription'),
            'proposalHsCode_id' => $request->input('PhsCode_id'),
            'Brand' => $request->input('brand'),
            'UnitPrice' => $request->input('PunitPrice'),
            'Unit' => $request->input('Punit'),
            'Qty' => $request->input('Pqty'),
            'TotalPrice' => $request->input('PTotal'),
            'country_id' => $Pcountry,
            'ExportType' => $request->input('exportType'),
        ]);

        return response()->json([
            'message' => 'Successfully added data.',
        ]);
    }

    public function updateProductAmend(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Pdescription' => 'required',
            'PhsCode_id' => 'required',
            'PunitPrice' => 'required',
            'Pqty' => 'required',
            'brand' => 'required',
            'exportType' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $product = AppDetailProductAmend::find($request->id);
        $Pcountry = null;
        if ($request->input('Pcountry') != null) {
            $Pcountry = $request->input('Pcountry');
            $Pcountry = implode(',', $Pcountry);
        }
        if ($product->proposal_id == null) { // အသစ်ထပ်ထည့်ထားတဲ့ product ဆိုရင် update လုပ်လည်း အသစ်ထပ်ထည့်တဲ့ status 3 ပဲပြန်ထားမယ်
            $isActive = 3;
            $isEdit = 2; // add data
        } else {
            // $history = ProductAmendHistory::where('amend_product_id', $request->id)->count();
            // if($history == 0){
            //     ProductAmendHistory::create([
            //         'user_id' => Auth::user()->id,
            //         'amend_product_id' => $request->id,
            //         'proposal_id' => $product->proposal_id,
            //         'Description' => $product->Description,
            //         'proposalHsCode_id' => $product->proposalHsCode_id,
            //         'Brand' => $product->Brand,
            //         'country_id' => $product->country_id,
            //         'UnitPrice' => $product->UnitPrice,
            //         'Unit' => $product->Unit,
            //         'Qty' => $product->Qty,
            //         'TotalPrice' => $product->TotalPrice,
            //         'ExportType' => $product->ExportType,
            //     ]);
            // }
            $isActive = 2;
            $isEdit = 1; // edit data
        }
        $product->update([
            'IsActive' => $isActive,
            'IsEdit' => $isEdit,
            'Description' => $request->input('Pdescription'),
            'proposalHsCode_id' => $request->input('PhsCode_id'),
            'Brand' => $request->input('brand'),
            'UnitPrice' => $request->input('PunitPrice'),
            'Unit' => $request->input('Punit'),
            'Qty' => $request->input('Pqty'),
            'TotalPrice' => $request->input('PTotal'),
            'country_id' => $Pcountry,
            'ExportType' => $request->input('exportType'),
        ]);

        return response()->json([
            'message' => 'Successfully updated data.',
        ]);
    }

    public function deleteProductAmend(Request $request)
    {
        $product = AppDetailProductAmend::find($request->id);

        $history = ProductAmendHistory::where('amend_product_id', $request->id)->count();

        if ($product->proposal_id == null) { // အခုမှ အသစ်ထည့်တဲ့ data ဆိုရင် အပြီးဖျက်မယ်
            $product->delete();
        } else { // နဂိုရှိပြီးသား data ဆိုရင် IsActive ကို 0 ပြောင်း
            // if($history == 0){
            //     ProductAmendHistory::create([
            //         'user_id' => Auth::user()->id,
            //         'amend_product_id' => $product->id,
            //         'proposal_id' => $product->proposal_id,
            //         'Description' => $product->Description,
            //         'proposalHsCode_id' => $product->proposalHsCode_id,
            //         'Brand' => $product->Brand,
            //         'country_id' => $product->country_id,
            //         'UnitPrice' => $product->UnitPrice,
            //         'Qty' => $product->Qty,
            //         'TotalPrice' => $product->TotalPrice,
            //         'ExportType' => $product->ExportType,
            //     ]);
            // }
            $product->update([
                'IsEdit' => 1, // change data (edit)
                'IsActive' => 0,
            ]);
        }

        return response()->json([
            'message' => 'Successfully deleted data.',
        ]);
    }

    public function fetchIncreaseRaw()
    {
        $increaseRaws = DB::table('app_detail_product_amend_increase_raws as ad')
            ->join('countries', 'countries.id', 'ad.country_id')
            ->leftjoin('sec_hs_code_gps', 'sec_hs_code_gps.id', 'ad.hsCode_id')
            ->where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->select('ad.*', 'countries.CountryName', 'sec_hs_code_gps.code')
            ->get();

        return response()->json([
            'data' => $increaseRaws,
        ]);
    }

    public function addIncreaseRaw(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required',
            'proposalHsCode_id' => 'required',
            'firstHsCode_id' => 'required',
            'hsCode_id' => 'required',
            'unit' => 'required',
            'unitPrice' => 'required',
            'qty' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        AppDetailProductAmendIncreaseRaw::create([
            'user_id' => Auth::user()->id,
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'country_id' => $request->country_id,
            'itemType_id' => 1,
            //'IsTaxExempted' => $request->isTaxExempt,
            //'IsTaxExemptedCO' => $request->isTaxExempt,
        ]);

        return response()->json([
            'message' => 'Successfully added data',
        ]);
    }

    public function editIncreaseRaw(Request $request)
    {
        $raws = AppDetailProductAmendIncreaseRaw::find($request->id);

        return response()->json([
            'data' => $raws,
        ]);
    }

    public function updateIncreaseRaw(Request $request)
    {
        AppDetailProductAmendIncreaseRaw::where('id', $request->id)
            ->update([
                'Description' => $request->description,
                'proposalHsCode_id' => $request->proposalHsCode_id,
                'firstHsCode_id' => $request->firstHsCode_id,
                'hsCode_id' => $request->hsCode_id,
                'Unit' => $request->unit,
                'UnitPrice' => $request->unitPrice,
                'Qty' => $request->qty,
                'TotalPrice' => $request->totalPrice,
                'country_id' => $request->country_id,
                //'IsTaxExempted' => $request->isTaxExempt,
                //'IsTaxExemptedCO' => $request->isTaxExempt,
            ]);

        return response()->json([
            'message' => 'Successfully updated data',
        ]);
    }

    public function deleteIncreaseRaw(Request $request)
    {
        AppDetailProductAmendIncreaseRaw::find($request->id)->delete();

        return response()->json([
            'message' => 'Successfully deleted data',
        ]);
    }

    public function submitAmendProduct(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        if ($request->increase && $request->increaseQty) {
            $subject = 'ထုတ်ကုန်အမျိုးအစား တိုးမြှင့်ခွင့်နှင့် ထုတ်ကုန်ပစ္စည်းအရေအတွက် တိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 1;
        } elseif ($request->increase) {
            $subject = 'ထုတ်ကုန်အမျိုးအစား တိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 1;
        } elseif ($request->increaseQty) {
            $subject = 'ထုတ်ကုန်ပစ္စည်းအရေအတွက် တိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 1;
        } else {
            $subject = 'ထုတ်ကုန်ပစ္စည်းများ ပြောင်းလဲ/ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            $changeType = 2;
        }

        $rId = $this->referenceIdGenerate();
        $appType = ApplicationType::find(41);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'applicationType_id' => 41,
            'section_id' => $section_id,
            'status_id' => 1,
            'permitType_id' => $permitType_id,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
            'reason' => $request->reason,
        ]);
        ProductAmendHistory::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->update(['applicationHead_id' => $application_head->id]);
        AppDetailProductAmend::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->update(['applicationHead_id' => $application_head->id]);
        AppDetailProductAmendIncreaseRaw::where('user_id', Auth::user()->id)
            ->where('applicationHead_id', null)
            ->update(['applicationHead_id' => $application_head->id]);
        AskQuestion::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'ChangeType' => $changeType,
            'IsChangeRaw' => $request->changeRaw,
            'IsChangeMachine' => $request->changeMachine,
            'IsChangeInv' => $request->isChangeInv,
            'IsChangeEmployee' => $request->isChangeEmp,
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
        $bodFileSize = null;
        if ($request->file('bod')) {
            $bod = $request->file('bod');
            $bod = $this->storeAttachments($bod);
            $bodFileSize = $bod->fileSize;
            $att2 = $bod->attachPath;
        }
        $this->createAttach($att2, $bodFileSize, 21, $application_head->id);

        $att3 = null;
        $normFileSize = null;
        if ($request->file('norm')) {
            $norm = $request->file('norm');
            $norm = $this->storeAttachments($norm);
            $normFileSize = $norm->fileSize;
            $att3 = $norm->attachPath;
        }
        $this->createAttach($att3, $normFileSize, 68, $application_head->id);

        $att4 = null;
        $invPlanFileSize = null;
        if ($request->file('invPlan')) {
            $invPlan = $request->file('invPlan');
            $invPlan = $this->storeAttachments($invPlan);
            $invPlanFileSize = $invPlan->fileSize;
            $att4 = $invPlan->attachPath;
        }
        $this->createAttach($att4, $invPlanFileSize, 95, $application_head->id);

        // $att4 = NULL;
        // $amendRawFileSize = NULL;
        // if($request->file('amendRaw')){
        //     $amendRaw = $request->file('amendRaw');
        //     $amendRaw = $this->storeAttachments($amendRaw);
        //     $amendRawFileSize = $amendRaw->fileSize;
        //     $att4 = $amendRaw->attachPath;
        // }
        // $this->createAttach($att4,$amendRawFileSize,63,$application_head->id);

        // $att5 = NULL;
        // $tableOfhistoryFileSize = NULL;
        // if($request->file('tableOfhistory')){
        //     $tableOfhistory = $request->file('tableOfhistory');
        //     $tableOfhistory = $this->storeAttachments($tableOfhistory);
        //     $tableOfhistoryFileSize = $tableOfhistory->fileSize;
        //     $att5 = $tableOfhistory->attachPath;
        // }
        // $this->createAttach($att5,$tableOfhistoryFileSize,64,$application_head->id);

        $att6 = null;
        $draftContractFileSize = null;
        if ($request->file('draftContract')) {
            $draftContract = $request->file('draftContract');
            $draftContract = $this->storeAttachments($draftContract);
            $draftContractFileSize = $draftContract->fileSize;
            $att6 = $draftContract->attachPath;
        }
        $this->createAttach($att6, $draftContractFileSize, 65, $application_head->id);

        $att7 = null;
        $productPhotoFileSize = null;
        if ($request->file('productPhoto')) {
            $productPhoto = $request->file('productPhoto');
            $productPhoto = $this->storeAttachments($productPhoto);
            $productPhotoFileSize = $productPhoto->fileSize;
            $att7 = $productPhoto->attachPath;
        }
        $this->createAttach($att7, $productPhotoFileSize, 93, $application_head->id);

        // $att8 = NULL;
        // $productListFileSize = NULL;
        // if($request->file('productList')){
        //     $productList = $request->file('productList');
        //     $productList = $this->storeAttachments($productList);
        //     $productListFileSize = $productList->fileSize;
        //     $att8 = $productList->attachPath;
        // }
        // $this->createAttach($att8,$productListFileSize,70,$application_head->id);

        $att9 = null;
        $isicCodeFileSize = null;
        if ($request->file('isicCode')) {
            $isicCode = $request->file('isicCode');
            $isicCode = $this->storeAttachments($isicCode);
            $isicCodeFileSize = $isicCode->fileSize;
            $att9 = $isicCode->attachPath;
        }
        $this->createAttach($att9, $isicCodeFileSize, 94, $application_head->id);

        $att10 = null;
        $permitFileSize = null;
        if ($request->file('permit')) {
            $permit = $request->file('permit');
            $permit = $this->storeAttachments($permit);
            $permitFileSize = $permit->fileSize;
            $att10 = $permit->attachPath;
        }
        $this->createAttach($att10, $permitFileSize, 34, $application_head->id);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }

    public function storeAttachments($attach)
    {
        $path = storage_path('app/upload').'/amendment_attach/';
        $name = Str::random(40).'amendment_attach'.time().'.'.$attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $this->attachPath = '/amendment_attach/'.$name;
        $this->fileSize = number_format(File::size($path.$name) / 1048576, 3).' MB';

        return $this;
    }

    public function createAttach($path, $filesize, $desc_id, $appHead_id)
    {
        // dd($path, $filesize, $desc_id, $appHead_id);
        if ($path != null && $filesize != null) {
            AmendAttachment::create([
                'applicationHead_id' => $appHead_id,
                'attach_description_id' => $desc_id,
                'path' => $path,
                'FileSize' => $filesize,
            ]);
        }
    }

    public function attachDesc()
    {
        $attachDesc = AttachDescription::all();

        return view('attachDesc', compact('attachDesc'));
    }

    public function storeAttachDesc(Request $request)
    {
        AttachDescription::create([
            'name' => $request->desc,
            'nameMM' => $request->descMM,
        ]);

        return redirect()->route('attachDesc');
    }

    public function amendAttachUpdate($attaches, $request)
    {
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
    }
}
