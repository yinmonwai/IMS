<?php

namespace App\Http\Controllers;

use App\Models\AmendAttachment;
use App\Models\AppDetailCommercialDate;
use App\Models\AppDetailStopEnterprise;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\ConstructionPeriodExtend;
use App\Models\ConstructionPeriodExtendHistory;
use App\Models\ConstructionPeriodInformation;
use App\Models\ConstructionPeriodRenew;
use App\Models\ConstructionPeriodRenewHistory;
use App\Models\MICInformation;
use App\Models\Profile;
use App\Traits\AppHeadTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class InspectionController extends Controller
{
    use AppHeadTrait;

    public function constructionPeriod()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('constructionPeriodExtension', compact('profile'));
    }

    public function storeConstructionPeriod(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $constructionExtend = ApplicationHead::join('construction_period_extends', 'construction_period_extends.applicationHead_id', '=', 'application_heads.id')
                    ->where('application_heads.profile_id', $profile->id)->count();
        $subject = 'တည်ဆောက်ရေးကာလတိုးမြှင့်ပေးပါရန်တင်ပြလာခြင်းကိစ္စ';

        $appType = ApplicationType::find(32);
        $section_id = $appType->section_id;
        $rId = $this->referenceIdGenerate();
        $permitType_id = $this->permitTypeGenerate($appType, $profile);
        $application_head = ApplicationHead::create([
            'permitType_id' => $permitType_id,
            'applicationType_id' => 32,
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
        $ConstructionFileSize = null;
        if ($request->file('ConstructionAttach')) {
            $construction = $request->file('ConstructionAttach');
            $construction = $this->storeAttachments($construction);
            $ConstructionFileSize = $construction->fileSize;
            $att2 = $construction->attachPath;
        }
        $this->createAttach($att2, $ConstructionFileSize, 32, $application_head->id);

        $att3 = null;
        $MachineFileSize = null;
        if ($request->file('machineAttach')) {
            $machine = $request->file('machineAttach');
            $machine = $this->storeAttachments($machine);
            $MachineFileSize = $machine->fileSize;
            $att3 = $machine->attachPath;
        }
        $this->createAttach($att3, $MachineFileSize, 31, $application_head->id);

        $att4 = null;
        $BODFileSize = null;
        if ($request->file('bod')) {
            $bod = $request->file('bod');
            $bod = $this->storeAttachments($bod);
            $BODFileSize = $bod->fileSize;
            $att4 = $bod->attachPath;
        }
        $this->createAttach($att4, $BODFileSize, 21, $application_head->id);

        ConstructionPeriodExtend::create([
            'construction_date_from' => $request->extendDateFrom,
            'construction_date_to' => $request->extendDateTo,
            'ConstructionYear' => $request->constructYear,
            'ConstructionMonth' => $request->constructMonth,
            'ConstructionDay' => $request->constructDay,
            'applicationHead_id' => $application_head->id,
        ]);

        foreach ($profile->construction_period as $result) {
            ConstructionPeriodExtendHistory::create([
                'ApplyTimes' => $result->ApplyTimes,
                'construction_date_from' => $result->construction_date_from,
                'construction_date_to' => $result->construction_date_to,
                'ConstructionYear' => $result->ConstructionYear,
                'ConstructionMonth' => $result->ConstructionMonth,
                'ConstructionDay' => $result->ConstructionDay,
                'applicationHead_id' => $application_head->id,
                'profile_id' => $profile->id,
            ]);
        }

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect('home');
    }

    public function constructionExtendShow($id)
    {
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $constructionPeriod = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                            ->where('ApplyTimes', null)->first();
        $constructionPeriodAdmin = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                ->where('ApplyTimes', '!=', null)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $attaches = AmendAttachment::where('applicationHead_id', $id)->get();
        $dateFrom = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                                    ->orderBy('ApplyTimes', 'asc')->first();

        $dateTo = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                                    ->orderBy('ApplyTimes', 'desc')->first();

        $micInfo = MICInformation::first();

        return view('inspection.constructionExtendShow', compact('micInfo', 'profile', 'application_head', 'attaches', 'constructionPeriod', 'letter_head', 'dateFrom', 'dateTo', 'constructionPeriodAdmin'));
    }

    public function constructionExtendSendback($id)
    {
        $application_head = ApplicationHead::find($id);
        $attaches = AmendAttachment::where('applicationHead_id', $id)
                                    ->where('status_id', 0)
                                    ->get();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('inspection.constructionExtendSendback', compact('profile', 'application_head', 'attaches'));
    }

    public function constructionExtendApprove($id)
    {
        $application_head = ApplicationHead::find($id);
        $constructionPeriodAdmin = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('user_id', $application_head->user_id)->first();
        $dateFrom = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                                    ->orderBy('ApplyTimes', 'asc')->first();

        $dateTo = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                                    ->orderBy('ApplyTimes', 'desc')->first();
        $history = ConstructionPeriodExtendHistory::where('applicationHead_id', $application_head->id)
                                        ->selectRaw('sum(ConstructionYear) as year,sum(ConstructionMonth) as month,sum(ConstructionDay) as day')
                                        ->groupBy('applicationHead_id')->first();

        return view('inspection.constructionExtendReplyLetter', compact('profile', 'application_head', 'constructionPeriodAdmin', 'dateFrom', 'dateTo', 'history'));
    }

    public function printConstructionExtend($id)
    {
        $application_head = ApplicationHead::find($id);
        $approveLetter = ApplicationType::where('id', $application_head->applicationType_id)->first();
        $letter_head = $approveLetter->approve_letter_no->LetterNo;
        $constructionPeriodAdmin = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                ->where('ApplyTimes', '!=', null)->get();
        $profile = Profile::where('user_id', $application_head->user_id)->first();
        $dateFrom = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                                    ->orderBy('ApplyTimes', 'asc')->first();

        $dateTo = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                                    ->orderBy('ApplyTimes', 'desc')->first();
        $history = ConstructionPeriodExtendHistory::where('applicationHead_id', $application_head->id)
                                            ->selectRaw('sum(ConstructionYear) as year,sum(ConstructionMonth) as month,sum(ConstructionDay) as day')
                                            ->groupBy('applicationHead_id')->first();
        $micInfo = MICInformation::first();

        return view('inspection.printConstructionExtendReplyLetter', compact('profile', 'application_head', 'letter_head', 'constructionPeriodAdmin', 'dateFrom', 'dateTo', 'history', 'micInfo'));
    }

    public function printConstructionAmendCard($id)
    {
        $application_head = ApplicationHead::find($id);
        $constructionPeriodAdmin = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)->get();
        $profile = Profile::where('user_id', $application_head->user_id)->first();
        $history = ConstructionPeriodExtendHistory::where('applicationHead_id', $application_head->id)
                                        ->selectRaw('sum(ConstructionYear) as year,sum(ConstructionMonth) as month,sum(ConstructionDay) as day')
                                        ->groupBy('applicationHead_id')->first();
        $dateFrom = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                        ->orderBy('ApplyTimes', 'asc')->first();

        $dateTo = ConstructionPeriodExtend::where('applicationHead_id', $application_head->id)
                                        ->orderBy('ApplyTimes', 'desc')->first();

        return view('inspection.printConstructionExtendAmendCard', compact('profile', 'application_head', 'constructionPeriodAdmin', 'history', 'dateFrom', 'dateTo'));
    }

    public function applyCommercialDate()
    {
        return view('inspection.applyCommercialDate');
    }

    public function submitCommercialDate(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $subject = 'စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန် တင်ပြလာခြင်းကိစ္စ';

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(33);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);
        $application_head = ApplicationHead::create([
            'permitType_id' => $permitType_id,
            'applicationType_id' => 33,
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

        AppDetailCommercialDate::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'CommercialDate' => $request->commercialDate,
            'Reason' => $request->reason,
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
        $form14AttFileSize = null;
        if ($request->file('form14Att')) {
            $form14Att = $request->file('form14Att');
            $form14Att = $this->storeAttachments($form14Att);
            $form14AttFileSize = $form14Att->fileSize;
            $att3 = $form14Att->attachPath;
        }
        $this->createAttach($att3, $form14AttFileSize, 27, $application_head->id);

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
        $permitAttFileSize = null;
        if ($request->file('permitAtt')) {
            $permitAtt = $request->file('permitAtt');
            $permitAtt = $this->storeAttachments($permitAtt);
            $permitAttFileSize = $permitAtt->fileSize;
            $att5 = $permitAtt->attachPath;
        }
        $this->createAttach($att5, $permitAttFileSize, 29, $application_head->id);

        $att6 = null;
        $permittedListAttFileSize = null;
        if ($request->file('permittedListAtt')) {
            $permittedListAtt = $request->file('permittedListAtt');
            $permittedListAtt = $this->storeAttachments($permittedListAtt);
            $permittedListAttFileSize = $permittedListAtt->fileSize;
            $att6 = $permittedListAtt->attachPath;
        }
        $this->createAttach($att6, $permittedListAttFileSize, 30, $application_head->id);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

        //construction period renew
    public function constructionPeriodRenew()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $constructionPeriod = ConstructionPeriodInformation::where('profile_id', $profile->id)
                            ->where('ApplyTimes', 0)->first();

        return view('inspection.constructionPeriodRenew', compact('profile', 'constructionPeriod'));
    }

    public function constructionPeriodRenewStore(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $constructionPeriod = ConstructionPeriodInformation::where('profile_id', $profile->id)
                                ->where('ApplyTimes', 0)->first();
        $subject = 'တည်ဆောက်ရေးကာလစတင်သည့်နေ့အားပြန်လည် သတ်မှတ်ပေးပါရန် တင်ပြလာခြင်းကိစ္စ';

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(36);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);
        $application_head = ApplicationHead::create([
            'permitType_id' => $permitType_id,
            'applicationType_id' => 36,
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

        $constructYear = null;
        $constructMonth = null;
        $constructDay = null;
        if ($request->constructYear > 0) {
            $constructYear = $request->constructYear;
        }if ($request->constructMonth > 0) {
            $constructMonth = $request->constructMonth;
        }if ($request->constructDay > 0) {
            $constructDay = $request->constructDay;
        }

        ConstructionPeriodRenew::create([
            'construction_date_from' => $request->constDateFrom,
            'construction_date_to' => $request->constDateTo,
            'ConstructionYear' => $constructYear,
            'ConstructionMonth' => $constructMonth,
            'ConstructionDay' => $constructDay,
            'applicationHead_id' => $application_head->id,
        ]);
        ConstructionPeriodRenewHistory::create([
            'construction_date_from' => $constructionPeriod->construction_date_from,
            'construction_date_to' => $constructionPeriod->construction_date_to,
            'ConstructionYear' => $constructionPeriod->ConstructionYear,
            'ConstructionMonth' => $constructionPeriod->ConstructionDay,
            'ConstructionDay' => $constructionPeriod->ConstructionMonth,
            'applicationHead_id' => $application_head->id,
            'profile_id' => $profile->id,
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
        $permitAttFileSize = null;
        if ($request->file('permitAtt')) {
            $permitAtt = $request->file('permitAtt');
            $permitAtt = $this->storeAttachments($permitAtt);
            $permitAttFileSize = $permitAtt->fileSize;
            $att3 = $permitAtt->attachPath;
        }
        $this->createAttach($att3, $permitAttFileSize, 46, $application_head->id);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }
    //construction period renew end

    public function temporaryStopEnterprise()
    {
        return view('inspection.temporaryStopEnterprise');
    }

    public function submitTemporaryStop(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $subject = 'လုပ်ငန်းယာယီရပ်ဆိုင်းခွင့်ပြုပါရန် တင်ပြခြင်းကိစ္စ';

        $rId = $this->referenceIdGenerate();

        $appType = ApplicationType::find(33);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'permitType_id' => $permitType_id,
            'applicationType_id' => 37,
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

        AppDetailStopEnterprise::create([
            'applicationHead_id' => $application_head->id,
            'user_id' => Auth::user()->id,
            'status_id' => 1,
            'FromDate' => $request->stopFrom,
            'ToDate' => $request->stopTo,
            'Peroid' => $request->period,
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
        $labourPlanFileSize = null;
        if ($request->file('labourPlan')) {
            $labourPlan = $request->file('labourPlan');
            $labourPlan = $this->storeAttachments($labourPlan);
            $labourPlanFileSize = $labourPlan->fileSize;
            $att2 = $labourPlan->attachPath;
        }
        $this->createAttach($att2, $labourPlanFileSize, 47, $application_head->id);

        $att3 = null;
        $taxExemptedWorkFileSize = null;
        if ($request->file('taxExemptedWork')) {
            $taxExemptedWork = $request->file('taxExemptedWork');
            $taxExemptedWork = $this->storeAttachments($taxExemptedWork);
            $taxExemptedWorkFileSize = $taxExemptedWork->fileSize;
            $att3 = $taxExemptedWork->attachPath;
        }
        $this->createAttach($att3, $taxExemptedWorkFileSize, 48, $application_head->id);

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function storeAttachments($attach)
    {
        $path = public_path().'/inspection_attach/';
        $name = Str::random(40).'inspection_attach'.time().'.'.$attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $this->attachPath = '/inspection_attach/'.$name;
        $this->fileSize = number_format(File::size(public_path($this->attachPath)) / 1048576, 3).' MB';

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
}
