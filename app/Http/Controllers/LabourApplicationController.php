<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDetailLabour;
use App\Models\ApplicationDetailLabourDraft;
use App\Models\ApplicationHead;
use App\Models\ApplicationLabourOtherAttachment;
use App\Models\ApplicationType;
use App\Models\AppointedLabourOpening;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Education;
use App\Models\EducationBackground;
use App\Models\EducationDraft;
use App\Models\LabourIncreaseOpening;
use App\Models\LabourOtherAttachmentDraft;
use App\Models\Nationality;
use App\Models\Position;
use App\Models\Profile;
use App\Models\ProposalEmployee;
use App\Models\StayExtension;
use App\Traits\AppHeadTrait;
use Illuminate\Console\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Controllers\Carbon;

class LabourApplicationController extends Controller
{
    use AppHeadTrait;

    public function applyLabour()
    {
        $user_id = Auth::user()->id;
        $profile = Profile::where('user_id', $user_id)->first();
        $check_currentDate= now()->subDays(31)->format('Y-m-d');
        $check_date='true';

        $positions = Position::profile()
        ->has('employee_local')
        ->has('employee_inc_local')
        ->with([
            'employee_local',
            'employee_inc_local',
        ])->orderBy('id')->get();

        $_positions = Position::get();

        $map = function ($k) {
            $sum = fn ($o, $k, $c) => $o->$k()->sum($c);
            $proposal = $sum(profile()->proposal_employees(), $k, 'quantity');
            $permitted = $sum(profile()->proposal_employees(), $k, 'PermittedList');
            $increased = $sum(profile()->proposal_labour_inc(), $k, 'quantity');
            $total = $proposal + $increased;
            $balance = $total - $permitted;
            return compact('proposal', 'permitted', 'increased');
        };

        $local = $map('local');

        $details = ApplicationDetailLabourDraft::where('user_id', $user_id)->get();
        $foreign = LabourIncreaseOpening::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 1)
            ->where('finish', 'yes')
            ->groupBy('labourType_id')
            ->first();

        $proposalForeign = ProposalEmployee::where('user_id', Auth::user()->id)
            ->select(DB::raw('SUM(quantity) as qty'))
            ->where('labourType_id', 1)
            ->groupBy('labourType_id')->first();

        $labourIncreaseForeign = DB::table('application_heads as appHead')
            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
            ->where('appHead.user_id', Auth::user()->id)
            ->where('appIncrese.labourType_id', 1)
            ->where('appHead.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->first();
        $detailLabour = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->where('appHead.user_id', Auth::user()->id)
            ->where('appHead.status_id', 9)
            ->where('appLabour.ResignStatus', 'no')
            ->count();
        $detailLabourDraft = ApplicationDetailLabourDraft::where('user_id', Auth::user()->id)
            ->count();
        $appointedLabour = AppointedLabourOpening::where('user_id', Auth::user()->id)
            // ->where('finish', 'yes')
            ->where('ResignStatus', 'no')->count();
        if ($foreign != null) {
            $foreign = $foreign->qty;
        } else {
            $foreign = 0;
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
        $totalProposal = $foreign + $proposalForeign + $labourIncreaseForeign;
        $totalNow = $detailLabour + $detailLabourDraft + $appointedLabour;

        $application_type = 1;

        return view('labour.applyLabours', compact('check_date', 'check_currentDate', 'profile', 'local', '_positions', 'positions', 'details', 'application_type', 'totalProposal', 'totalNow'));
    }

    public function form_emp_create(Request $request){

        $request->validate([
            'position' => [
                'required',
                'exists:positions,id',
                function ($attribute, $value, $fail) {
                    profile()->proposal_employees()->whereIn('position_id', collect($value)->reject(request('id')))->exists()
                    && $fail('Position already exist');
                },
            ],
            'mm_pro_qty' => 'required|integer',
            'mm_inc_qty' => 'required|integer',
            'mm_per_list' => 'required|integer',
        ]);
        $positionId = $request->position;
        $userId = auth()->user()->id;

        profile()->proposal_employees()->createMany([
            [
                'position_id' => $positionId,
                'labourType_id' => 2,
                'user_id' => $userId,
                'quantity' => $request->mm_pro_qty,
                'PermittedList' => $request->mm_per_list,
            ],
            [
                'position_id' => $positionId,
                'labourType_id' => 1,
                'user_id' => $userId,
                'quantity' => 0,
                'PermittedList' => 0,
            ],
        ]);

        profile()->proposal_labour_inc()->createMany([
            [
                'position_id' => $positionId,
                'labourType_id' => 2,
                'user_id' => $userId,
                'quantity' => $request->mm_inc_qty,
                'finish' => 'yes',
            ],
            [
                'position_id' => $positionId,
                'labourType_id' => 1,
                'user_id' => $userId,
                'quantity' => 0,
                'finish' => 'yes',
            ],
        ]);
        Alert::success('Created Successfully');
        return redirect()->route('applyLabour');
    }

    public function form_emp_del($id){
        $proposalEmp = ProposalEmployee::where('user_id', Auth::user()->id)
            ->where('position_id', $id)->delete();

        $foreignInc = LabourIncreaseOpening::where('user_id', Auth::user()->id)
            ->where('position_id', $id)->delete();

        Alert::success('Deleted Successfully');
        return redirect()->route('applyLabour');
    }

    public function form_emp_edit($id, Request $request){
        $request->validate([
            // 'position' => [
            //     'required',
            //     'exists:positions,id',
            //     function ($attribute, $value, $fail) {
            //         profile()->proposal_employees()->whereIn('position_id', collect($value)->reject(request('id')))->exists()
            //         && $fail('Position already exist');
            //     },
            // ],
            // 'mm_pro_qty' => 'required|integer',
            // 'mm_inc_qty' => 'required|integer',
            'mm_per_list' => 'required|integer',
        ]);

        $positionId = $request->position;
        $userId = auth()->user()->id;

        ProposalEmployee::where('user_id', Auth::user()->id)->where('position_id', $id)->where('labourType_id', 2)->update([
            // 'position_id' => $positionId,
            'user_id' => $userId,
            // 'quantity' => $request->mm_pro_qty,
            'PermittedList' => $request->mm_per_list,
        ]);

        LabourIncreaseOpening::where('user_id', Auth::user()->id)->where('position_id', $id)->where('labourType_id', 2)->update([
            // 'position_id' => $positionId,
            'user_id' => $userId,
            // 'quantity' => $request->mm_inc_qty,
            // 'finish' => 'yes',
        ]);

        Alert::success('Updated Successfully');
        return redirect()->route('applyLabour');
    }

    public function applyNewLabours()
    {
        $currencies = Currency::all();
        $nationalities = Nationality::all();
        $profile_positions = ProposalEmployee::where('user_id', auth()->user()->id)->where('labourType_id', 1)->where('quantity', '!=', 0)->pluck('position_id')->toArray();
        $positions = Position::whereIn('id', $profile_positions)->get();
        $countries = Country::all();
        $detaildraft = ApplicationDetailLabourDraft::where('user_id', Auth::user()->id)->pluck('PassportNo');
        $appHeads = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('applicationType_id', 1)
            ->where('status_id', '!=', 9)
            ->get();
        $edubackgrounds = EducationBackground::all();
        return view('labour.employeeForm', compact('nationalities', 'currencies', 'positions', 'detaildraft', 'countries', 'appHeads', 'edubackgrounds', 'detaildraft'));
    }

    public function storeDraft(Request $request)
    {
        $allFiles = $request->allFiles();
        $other_attach_key = ['attachments', 'edit_attachments'];
        fileValidate($allFiles, $other_attach_key);
        // dd($request->all());
        $request->validate([
            'issueDate' => 'required|date',
            'passportExpireDate' => 'required|date|after_or_equal:issueDate',
            'passportNo' => 'required|unique:application_detail_labour_drafts,PassportNo'
        ]);
        //get login use id
        $user_id = Auth::user()->id;

        // save file in folder and store name in db
        $file1 = $request->file('passport_attach');
        $upload_path1 = storage_path('app/upload').'/apply_labour_attach/';
        $name1 = Str::random(40).'PassportCopyAttach'.time().'.'.$file1->getClientOriginalExtension();
        $file1->move($upload_path1, $name1);
        $passport = '/apply_labour_attach/'.$name1;

        $file2 = $request->file('certificate_attach');
        $upload_path2 = storage_path('app/upload').'/apply_labour_attach/';
        $name2 = Str::random(40).'CertificateAttach'.time().'.'.$file2->getClientOriginalExtension();
        $file2->move($upload_path2, $name2);
        $certificate = '/apply_labour_attach/'.$name2;

        $file3 = $request->file('notry_attach');
        $upload_path3 = storage_path('app/upload').'/apply_labour_attach/';
        $name3 = Str::random(40).'NotryAttach'.time().'.'.$file3->getClientOriginalExtension();
        $file3->move($upload_path3, $name3);
        $notry = '/apply_labour_attach/'.$name3;

        $file4 = $request->file('labourPhoto_attach');
        $upload_path4 = storage_path('app/upload').'/apply_labour_attach/';
        $name4 = Str::random(40).'LabourPhotoAttach'.time().'.'.$file4->getClientOriginalExtension();
        $file4->move($upload_path4, $name4);
        $labourPhoto = '/apply_labour_attach/'.$name4;

        $file5 = $request->file('company_agreement');
        $upload_path5 = storage_path('app/upload').'/apply_labour_attach/';
        $name5 = Str::random(40).'CompanyAgreementAttach'.time().'.'.$file5->getClientOriginalExtension();
        $file5->move($upload_path5, $name5);
        $agreement = '/apply_labour_attach/'.$name5;

        $file6 = $request->file('PledgeAllegiance');
        $upload_path6 = storage_path('app/upload').'/pledge_of_allegiance_attach/';
        $name6 = Str::random(40).'PledgeAllegianceAttach'.time().'.'.$file6->getClientOriginalExtension();
        $file6->move($upload_path6, $name6);
        $PledgeAllegiance = '/pledge_of_allegiance_attach/'.$name6;

        $file7 = $request->file('TaxReturns');
        $upload_path7 = storage_path('app/upload').'/tax_returns_attach/';
        $name7 = Str::random(40).'TaxReturnsAttach'.time().'.'.$file7->getClientOriginalExtension();
        $file7->move($upload_path7, $name7);
        $TaxReturns = '/tax_returns_attach/'.$name7;

        // $file9 = $request->file('list_employment');
        // $upload_path9 = public_path().'/tax_returns_attach/';
        // $name9 = Str::random(40).'listEmploymentAtt'.time().'.'.$file9->getClientOriginalExtension();
        // $file9->move($upload_path9, $name9);
        // $ListEmployment = '/tax_returns_attach/'.$name9;

        // $file10 = $request->file('appointed_employment');
        // $upload_path10 = public_path().'/tax_returns_attach/';
        // $name10 = Str::random(40).'appointedListAtt'.time().'.'.$file10->getClientOriginalExtension();
        // $file10->move($upload_path10, $name10);
        // $appointedList = '/tax_returns_attach/'.$name10;

        $file10 = $request->file('cv_form');
        $upload_path10 = storage_path('app/upload').'/cv_form_attach/';
        $name10 = Str::random(40).'cvFormAtt'.time().'.'.$file10->getClientOriginalExtension();
        $file10->move($upload_path10, $name10);
        $cvForm = '/cv_form_attach/'.$name10;
        // dd($ListEmployment);
        $file11 = $request->file('receipt');
        $upload_path11 = storage_path('app/upload').'/receipt/';
        $name11 = Str::random(40).'Receipt'.time().'.'.$file11->getClientOriginalExtension();
        $file11->move($upload_path11, $name11);
        $receipt = '/receipt/'.$name11;

        $file12 = $request->file('form_12a');
        $upload_path12 = storage_path('app/upload').'/form_twelvea/';
        $name12 = Str::random(40).'Form12A'.time().'.'.$file12->getClientOriginalExtension();
        $file12->move($upload_path12, $name12);
        $form_12a = '/form_twelvea/'.$name12;

        $passportSize = number_format(File::size($upload_path1.$name1) / 1048576, 3).' MB';
        $certificateSize = number_format(File::size($upload_path2.$name2) / 1048576, 3).' MB';
        $notrySize = number_format(File::size($upload_path3.$name3) / 1048576, 3).' MB';
        $labourPhotoSize = number_format(File::size($upload_path4.$name4) / 1048576, 3).' MB';
        $agreementSize = number_format(File::size($upload_path5.$name5) / 1048576, 3).' MB';
        $PledgeAllegianceFileSize = number_format(File::size($upload_path6.$name6) / 1048576, 3).' MB';
        $TaxReturnsFileSize = number_format(File::size($upload_path7.$name7) / 1048576, 3).' MB';
        $cvFormFileSize = number_format(File::size($upload_path10.$name10) / 1048576, 3).' MB';
        $receiptFileSize = number_format(File::size($upload_path11.$name11) / 1048576, 3). ' MB';
        $form12aFileSize = number_format(File::size($upload_path12.$name12) / 1048576, 3). ' MB';
        // $ListEmploymentFileSize = number_format(File::size(public_path($ListEmployment)) / 1048576, 3).' MB';
        // $appointedListFileSize = number_format(File::size(public_path($appointedList)) / 1048576, 3).' MB';

        $appointed_letter = null;
        $appointed_letterSize = null;
        $resigned_letter = null;
        $resigned_letterSize = null;

        $previousCompanyName = null;
        $previousCurrency = null;
        $previousSalary = null;
        $previous_position_id = null;
        $workDuration = null;
        $permitNo = null;
        $permitDate = null;

        if ($request->workInMyanmar == 1) {
            $previousCompanyName = $request->previousCompanyName;
            $previousSalary = $request->previousSalary;
            $previousCurrency = $request->previous_currency_id;
            $previous_position_id = $request->previous_position_id;
            $workDuration = $request->workDuration;
            $permitNo = $request->permitNo;
            $permitDate = $request->permitDate;

            // old applicant
            if ($request->file('appointed_letter')) {
                $file7 = $request->file('appointed_letter');
                $upload_path7 =storage_path('app/upload').'/apply_labour_attach/';
                $name7 = Str::random(40).'AppointedLetter'.time().'.'.$file7->getClientOriginalExtension();
                $file7->move($upload_path7, $name7);
                $appointed_letter = '/apply_labour_attach/'.$name7;
                $appointed_letterSize = number_format(File::size($upload_path7.$name7) / 1048576, 3).' MB';
            }

            if ($request->file('resigned_letter')) {
                $file8 = $request->file('resigned_letter');
                $upload_path8 =storage_path('app/upload').'/apply_labour_attach/';
                $name8 = Str::random(40).'ResignedLetter'.time().'.'.$file8->getClientOriginalExtension();
                $file8->move($upload_path8, $name8);
                $resigned_letter = '/apply_labour_attach/'.$name8;
                $resigned_letterSize = number_format(File::size($upload_path8.$name8) / 1048576, 3).' MB';
            }
        }
        //dd($fileSize1);
        $labourDetailDraft = ApplicationDetailLabourDraft::create([
            'user_id' => $user_id,
            'LabourName' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'PassportNo' => $request->passportNo,
            'nationality_id' => $request->nationality_id,
            'DateOfBirth' => $request->dateOfBirth,
            'gender' => $request->gender,
            'MaritalStatus' => $request->maritalStatus,
            'CurrentSalary' => $request->currentSalary,
            'currency_id' => $request->currency_id,
            'country_id' => $request->country_id,
            'PassportIssueDate' => $request->issueDate,
            'PassportExpireDate' => $request->passportExpireDate,
            'ArrivalDate' => $request->arrivalDate,
            'StayExpireDate' => $request->stayExpireDate,
            'StayExtensionTime' => '',
            'LocalAddress' => $request->localAddress,
            'ForeignAddress' => $request->foreignAddress,
            'StartWorkingDate' => $request->startWorkingDate,
            'EndWorkingDate' => $request->endWorkingDate,
            'position_id' => $request->position_id,
            'workInMyanmar' => $request->workInMyanmar,
            'PreviousCompanyName' => $previousCompanyName,
            'previous_position_id' => $previous_position_id,
            'salary' => $previousSalary,
            'previous_currency_id' => $previousCurrency,
            'WorkDuration' => $workDuration,
            'PermitNo' => $permitNo,
            'PermitDate' => $permitDate,
            'Graduated' => $request->graduated,
            'ResignStatus' => 'no',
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
            'CompanyAgreementAttach' => $agreement,
            'CompanyAgreementFileSize' => $agreementSize,
            'PledgeAllegianceAttach' => $PledgeAllegiance,
            'PledgeAllegianceFileSize' => $PledgeAllegianceFileSize,
            'TaxReturnsAttach' => $TaxReturns,
            'TaxReturnsFileSize' => $TaxReturnsFileSize,
            // 'listEmploymentAtt' => $ListEmployment,
            // 'listEmployFilesize' => $ListEmploymentFileSize,
            // 'appointedListAtt' => $appointedList,
            // 'appointedListFilesize' => $appointedListFileSize,
            'cvFormAtt' => $cvForm,
            'cvFormFilesize' => $cvFormFileSize,
            'position_detail' => $request->position_detail,
            'working_year' => $request->impyear,
            'working_month' => $request->impmonth,
            'visa_type' => $request->visa_type,
            'stay_duration' => $request->stayDuration,
            'entry' => $request->entry,
            'receipt' => $receipt,
            'receiptFileSize' => $receiptFileSize,
            'form_12a' => $form_12a,
            'form12aFileSize' => $form12aFileSize,
        ]);

        foreach ($request->eduBackground as $key => $eduBackground) {
            $request->validate([
                'courseStartDate.*' => 'required|min:1|date',
                'courseEndDate.*' => 'required|min:1|date|after_or_equal:StartDate',
                'certificateNo'=>'',
                'certificateNumber'=>''
            ]);
            // [ 'certificateNo.unique' => 'Teacher Training Certificate must be unique',
            //     'certificateNumber.unique' => 'Certificate Number must be unique',]
            // dd($request->certificateNumber[$key]);
            $education = EducationDraft::create([
                'labourDetailDraft_id' => $labourDetailDraft->id,
                'education_background_id' => $eduBackground,
                'degreeName' => $request->degreeName[$key],
                'certificateNumber' => $request->certificateNumber[$key],
                'major' => $request->major[$key],
                'certificateNo' => $request->certificateNo[$key],
                'InstitutionName' => $request->institutionName[$key],
                'StartDate' => $request->courseStartDate[$key],
                'EndDate' => $request->courseEndDate[$key],
            ]);
        }

        if ($request->attachments) {
            foreach ($request->attachments as $key => $file) {
                if ($file && $file->isValid()) {
                    $upload_path =storage_path('app/upload').'/other_attachment/';
                    $name = Str::random(40)."OtherAttachment[$key]".time().'.'.$file->getClientOriginalExtension();
                    $file->move($upload_path, $name);
                    $OtherAttachment = '/other_attachment/'.$name;
                    LabourOtherAttachmentDraft::create([
                        'labourDraft_id' => $labourDetailDraft->id,
                        'title' => $request->titles[$key],
                        'attachment' => $OtherAttachment,
                        'attachmentSize' => number_format(File::size($upload_path.$name) / 1048576, 3).' MB',
                    ]);
                }
            }
        }

        Alert::success('Congrats', 'You\'ve Successfully Created One Applicant.');

        $id = 1;

        return redirect()->route('applyLabour', ['id' => $id]);
    }

    public function edit($id)
    {
        $detail = ApplicationDetailLabourDraft::findOrFail($id);
        $detaildraft = ApplicationDetailLabourDraft::where('user_id', Auth::user()->id)->pluck('PassportNo');
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();
        $edubackgrounds = EducationBackground::all();
        $currencies = Currency::all();
        $other_attachments = LabourOtherAttachmentDraft::where('labourDraft_id', $id)->get();
        // $edubg = EducationDraft::where('labourDetailDraft_id', $detail->id)->get();
        // dd($edubg);
        $appHeads = ApplicationHead::where('user_id', Auth::user()->id)
            ->where('applicationType_id', 1)
            ->where('status_id', '!=', 9)
            ->get();


        return view('labour.employeeForm', compact('detail', 'nationalities', 'currencies', 'detaildraft', 'positions', 'countries', 'appHeads', 'edubackgrounds', 'other_attachments'));
    }

    public function update($id, Request $request)
    {
        $allFiles = $request->allFiles();
        $other_attach_key = ['attachments', 'edit_attachments'];
        fileValidate($allFiles, $other_attach_key);
        $request->validate([
            'passportNo' => 'required|sometimes|unique:application_detail_labour_drafts,PassportNo,' . $id,
            // 'certificateNo'=>'unique:education_drafts,certificateNo',
            // 'certificateNumber'=>'unique:education_drafts,certificateNumber'
            ]);
        $labourDetailDraft = ApplicationDetailLabourDraft::find($id);

        $appointed_letter = null;
        $appointed_letterSize = null;
        $resigned_letter = null;
        $resigned_letterSize = null;

        $previousCompanyName = null;
        $previousSalary = null;
        $previousCurrency = null;
        $previous_position_id = null;
        $workDuration = null;
        $permitNo = null;
        $permitDate = null;

        if ($request->workInMyanmar == 1) {
            $previousCompanyName = $request->previousCompanyName;
            $previousSalary = $request->previousSalary;
            $previousCurrency = $request->previous_currency_id;
            $previous_position_id = $request->previous_position_id;
            $workDuration = $request->workDuration;
            $permitNo = $request->permitNo;
            $permitDate = $request->permitDate;

            if ($request->hasfile('appointed_letter')) {
                $appointed_letter = $labourDetailDraft->MICPermitAttach;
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
                $resigned_letter = $labourDetailDraft->CompanyResignAttach;
                Storage::disk('upload')->delete($resigned_letter);

                $file5 = $request->file('resigned_letter');
                $upload_path5 = storage_path('app/upload').'/apply_labour_attach/';
                $name5 = Str::random(40).'CompanyResignAttach'.time().'.'.$file5->getClientOriginalExtension();
                $file5->move($upload_path5, $name5);
                $resigned_letter = '/apply_labour_attach/'.$name5;
            } else {
                $resigned_letter = $request->oldResign;
            }

            // dd($request->hasFile('receipt'));

            $appointed_letterSize = number_format(File::size(storage_path('app/upload').$appointed_letter) / 1048576, 3).' MB';
            $resigned_letterSize = number_format(File::size(storage_path('app/upload').$resigned_letter) / 1048576, 3).' MB';
        }

        $labourDetailDraft->update([
            'LabourName' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'PassportNo' => $request->passportNo,
            'nationality_id' => $request->nationality_id,
            'DateOfBirth' => $request->dateOfBirth,
            'gender' => $request->gender,
            'MaritalStatus' => $request->maritalStatus,
            'CurrentSalary' => $request->currentSalary,
            'currency_id' => $request->currency_id,
            'country_id' => $request->country_id,
            'PassportIssueDate' => $request->issueDate,
            'PassportExpireDate' => $request->passportExpireDate,
            'ArrivalDate' => $request->arrivalDate,
            'StayExpireDate' => $request->stayExpireDate,
            'StayExtensionTime' => '',
            'LocalAddress' => $request->localAddress,
            'ForeignAddress' => $request->foreignAddress,
            'StartWorkingDate' => $request->startWorkingDate,
            'EndWorkingDate' => $request->endWorkingDate,
            'position_id' => $request->position_id,
            'workInMyanmar' => $request->workInMyanmar,
            'PreviousCompanyName' => $previousCompanyName,
            'previous_position_id' => $previous_position_id,
            'salary' => $previousSalary,
            'previous_currency_id' => $previousCurrency,
            'WorkDuration' => $workDuration,
            'PermitNo' => $permitNo,
            'PermitDate' => $permitDate,
            'Graduated' => $request->graduated,
            'position_detail' => $request->position_detail,
            'working_year' => $request->impyear,
            'working_month' => $request->impmonth,
            'visa_type' => $request->visa_type,
            'stay_duration' => $request->stayDuration,
            'entry' => $request->entry,
        ]);


        // Clear all previous data
        EducationDraft::where('labourDetailDraft_id', '=', $id)->delete();

        // Add new updated data
        foreach ($request->eduBackground as $key => $eduBackground) {
            EducationDraft::create([
                'labourDetailDraft_id' => $labourDetailDraft->id,
                'education_background_id' => $eduBackground,
                'degreeName' => $request->degreeName[$key],
                'certificateNumber' => $request->certificateNumber[$key],
                'major' => $request->major[$key],
                'certificateNo' => $request->certificateNo[$key],
                'InstitutionName' => $request->institutionName[$key],
                'StartDate' => $request->courseStartDate[$key],
                'EndDate' => $request->courseEndDate[$key],
            ]);
        }
        if ($request->hasFile('edit_attachments')) {
            foreach ($request->other_attach_id as $key => $attachmentId) {
                $otherAttachment = LabourOtherAttachmentDraft::find($attachmentId);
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
                        'labourDraft_id' => $labourDetailDraft->id,
                        'title' => $request->edit_titles[$key],
                        'attachment' => $otherFile,
                        'attachmentSize' => number_format(File::size($upload_path.$name) / 1048576, 3).' MB',
                    ]);
                }
            }
        } elseif (!$request->hasFile('edit_attachments') && $request->has('edit_titles')) {
            foreach ($request->other_attach_id as $key => $attachmentId) {
                $otherAttachment = LabourOtherAttachmentDraft::find($attachmentId);
                    $otherAttachment->update([
                        'labourDraft_id' => $labourDetailDraft->id,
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

                    LabourOtherAttachmentDraft::create([
                        'labourDraft_id' => $labourDetailDraft->id,
                        'title' => $request->titles[$index],
                        'attachment' => $OtherAttachment,
                        'attachmentSize' => number_format(File::size($upload_path.$name) / 1048576, 3).' MB',
                    ]);
                }
            }
        }

        if ($request->hasfile('passport_attach')) {
            $filePath1 = $labourDetailDraft->PassportCopyAttach;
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
            $filePath2 = $labourDetailDraft->CertificateAttach;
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
            $filePath3 = $labourDetailDraft->NotryAttach;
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
            $filePath4 = $labourDetailDraft->LabourPhotoAttach;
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
            $filePath5 = $labourDetailDraft->CompanyAgreementAttach;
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
            $filePath6 = $labourDetailDraft->PledgeAllegianceAttach;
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
            $filePath7 = $labourDetailDraft->TaxReturnsAttach;
            Storage::disk('upload')->delete($filePath7);

            $file7 = $request->file('TaxReturns');
            $upload_path7 = storage_path('app/upload').'/tax_returns_attach/';
            $name7 = Str::random(40).'TaxReturnsAttach'.time().'.'.$file7->getClientOriginalExtension();
            $file7->move($upload_path7, $name7);
            $TaxReturns = '/tax_returns_attach/'.$name7;
        } else {
            $TaxReturns = $request->oldTaxReturns;
        }

        if ($request->hasfile('cv_form')) {
            $filePath10 = $labourDetailDraft->cvFormAtt;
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
                $receipt = $labourDetailDraft->receipt;
                @Storage::disk('upload')->delete($receipt);

                $file11 = $request->file('receipt');
                $upload_path11 = storage_path('app/upload').'/receipt/';
                $name11 = Str::random(40).'Receipt'.time().'.'.$file11->getClientOriginalExtension();
                $file11->move($upload_path11, $name11);
                $receipt = '/receipt/'.$name11;
        } else {
                $receipt = $labourDetailDraft->receipt;
        }

        if ($request->hasFile('form_12a')) {
                $form_12a = $labourDetailDraft->form_12a;
                @Storage::disk('upload')->delete($form_12a);

                $file12 = $request->file('form_12a');
                $upload_path12 = storage_path('app/upload').'/form_twelvea/';
                $name12 = Str::random(40).'Form12A'.time().'.'.$file12->getClientOriginalExtension();
                $file12->move($upload_path12, $name12);
                $form_12a = '/form_twelvea/'.$name12;
        } else {
                $form_12a = $labourDetailDraft->form_12a;
        }

        $passportSize = number_format(File::size(storage_path('app/upload').$passport) / 1048576, 3).' MB';
        $certificateSize = number_format(File::size(storage_path('app/upload').$certificate) / 1048576, 3).' MB';
        $notrySize = number_format(File::size(storage_path('app/upload').$notry) / 1048576, 3).' MB';
        $labourPhotoSize = number_format(File::size(storage_path('app/upload').$labourPhoto) / 1048576, 3).' MB';
        $agreementSize = number_format(File::size(storage_path('app/upload').$agreement) / 1048576, 3).' MB';
        $PledgeAllegianceFileSize = number_format(File::size(storage_path('app/upload').$PledgeAllegiance) / 1048576, 3).' MB';
        $TaxReturnsFileSize = number_format(File::size(storage_path('app/upload').$TaxReturns) / 1048576, 3).' MB';
        $cvFormFileSize = number_format(File::size(storage_path('app/upload').$cvForm) / 1048576, 3).' MB';
        $receipt_fileSize = number_format(File::size(storage_path('app/upload').$receipt) / 1048576, 3). ' MB';
        $form12aFileSize = number_format(File::size(storage_path('app/upload').$form_12a) / 1048576, 3). ' MB';

        $labourDetailDraft->update([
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
            'CompanyAgreementAttach' => $agreement,
            'CompanyAgreementFileSize' => $agreementSize,
            'PledgeAllegianceAttach' => $PledgeAllegiance,
            'PledgeAllegianceFileSize' => $PledgeAllegianceFileSize,
            'TaxReturnsAttach' => $TaxReturns,
            'TaxReturnsFileSize' => $TaxReturnsFileSize,
            'cvFormAtt' => $cvForm,
            'cvFormFilesize' => $cvFormFileSize,
            'receipt' => $receipt,
            'receiptFileSize' => $receipt_fileSize,
            'form_12a' => $form_12a,
            'form12aFileSize' => $form12aFileSize,
        ]);

        // dd($labourDetailDraft);

        Alert::success('Congrats', 'You\'ve Successfully Updated.');

        $id = 1;

        return redirect()->route('applyLabour', ['id' => $id]);
    }

    public function other_attach_delete(Request $request){
        $attachId = $request->attachId;
        $labourId = $request->labourId;
        $attachmentDraft = LabourOtherAttachmentDraft::where('labourDraft_id', $labourId)->where('id', $attachId)->first();
        $attachment = ApplicationLabourOtherAttachment::where('labour_id', $labourId)->where('id', $attachId)->first();
        if ($attachmentDraft) {
            @Storage::disk('upload')->delete($attachmentDraft->attachment);
            $attachmentDraft->delete();
        }
        else if ($attachment) {
            @Storage::disk('upload')->delete($attachment->attachment);
            $attachment->delete();
        }
        return response()->json(['message' => 'Attachment deleted successfully']);
    }
    public function delete($id)
    {
        //dd($id);
        $labourDetailDraft = ApplicationDetailLabourDraft::findOrFail($id);

        $passport = $labourDetailDraft->PassportCopyAttach;
        @Storage::disk('upload')->delete($passport);

        $cerficate = $labourDetailDraft->CertificateAttach;
        @Storage::disk('upload')->delete($cerficate);

        $notry = $labourDetailDraft->NotryAttach;
        @Storage::disk('upload')->delete($notry);

        $pledgeAllegiance = $labourDetailDraft->PledgeAllegianceAttach;
        @Storage::disk('upload')->delete($pledgeAllegiance);

        $companyAgree = $labourDetailDraft->CompanyAgreementAttach;
        @Storage::disk('upload')->delete($companyAgree);

        $taxReturns = $labourDetailDraft->TaxReturnsAttach;
        @Storage::disk('upload')->delete($taxReturns);

        $cvForm = $labourDetailDraft->cvFormAtt;
        @Storage::disk('upload')->delete($cvForm);

        $labourPhoto = $labourDetailDraft->LabourPhotoAttach;
        @Storage::disk('upload')->delete($labourPhoto);

        $appointed_letter = $labourDetailDraft->MICPermitAttach;
        @Storage::disk('upload')->delete($appointed_letter);

        $resigned_letter = $labourDetailDraft->CompanyResignAttach;
        @Storage::disk('upload')->delete($resigned_letter);

        $receipt = $labourDetailDraft->receipt;
        @Storage::disk('upload')->delete($receipt);

        $form_12a = $labourDetailDraft->form_12a;
        @Storage::disk('upload')->delete($form_12a);

        if ($labourDetailDraft->other_attachment_drafts) {
            foreach ($labourDetailDraft->other_attachment_drafts as $other) {
                $attachmentPath = $other->attachment;
                @Storage::disk('upload')->delete($attachmentPath);
            }
            $labourDetailDraft->other_attachment_drafts()->delete();
        }

        DB::table('education_drafts')->where('labourDetailDraft_id', '=', $id)->delete();
        DB::table('application_detail_labour_drafts')->where('id', '=', $id)->delete();

        Alert::success('Congrats', 'You\'ve Successfully Deleted.');

        return redirect()->back();
    }

    public function draftFiles(Request $request){
        $allFiles = $request->allFiles();
        fileValidate($allFiles, []);
        $user_id = auth()->user()->id;
        $labourDetailDraft = ApplicationDetailLabourDraft::where('user_id', $user_id)->get();
        $att1 = $request->LastQuarterlyReportAttach;
        $LastQuarterFileSize=null;
        if ($request->file('LastQuarter')) {
            $LastQuarter = $request->file('LastQuarter');
            $upload_path1 = storage_path('app/upload').'/last_quarter_attach/';
            $name1 = Str::random(40).'LastQuarter'.time().'.'.$LastQuarter->getClientOriginalExtension();
            $LastQuarter->move($upload_path1, $name1);
            $att1 = '/last_quarter_attach/'.$name1;
            $LastQuarterFileSize = number_format(File::size($upload_path1.$name1) / 1048576, 1).' MB';
        }

        $att2 = $request->CompanyExtractAttach;
        $CompanyExtractFileSize=null;
        if ($request->file('CompanyExtract')) {
            $CompanyExtract = $request->file('CompanyExtract');
            $upload_path2 = storage_path('app/upload').'/company_extract_attach/';
            $name2 = Str::random(40).'CompanyExtract'.time().'.'.$CompanyExtract->getClientOriginalExtension();
            $CompanyExtract->move($upload_path2, $name2);
            $att2 = '/company_extract_attach/'.$name2;
            $CompanyExtractFileSize = number_format(File::size($upload_path2.$name2) / 1048576, 2).' MB';
        }

        $att3 = $request->CurrentAppointedLabourLocal;
        $LocalLabourFileSize=null;
        if ($request->file('LocalLabour')) {
            $LocalLabourAttach = $request->file('LocalLabour');
            $upload_path3 = storage_path('app/upload').'/current_local_labour_appointed_attach/';
            $name3 = Str::random(40).'LocalLabour'.time().'.'.$LocalLabourAttach->getClientOriginalExtension();
            $LocalLabourAttach->move($upload_path3, $name3);
            $att3 = '/current_local_labour_appointed_attach/'.$name3;
            $LocalLabourFileSize = number_format(File::size($upload_path3.$name3) / 1048576, 3).' MB';
        }

        $att4 = $request->delegate_att;
        $delegateFileSize=null;
        if ($request->file('delegate_att')) {
            $delegate_att = $request->file('delegate_att');
            $upload_path4 = storage_path('app/upload').'/delegate_attach/';
            $name4 = Str::random(40).'delegate_att'.time().'.'.$delegate_att->getClientOriginalExtension();
            $delegate_att->move($upload_path4, $name4);
            $att4 = '/delegate_attach/'.$name4;
            $delegateFileSize = number_format(File::size($upload_path4.$name4) / 1048576, 3).' MB';
        }

        foreach ($labourDetailDraft as $draft) {
            $draft->update([
                'LastQuarterlyReportAttach' => $att1,
                'LastQuarterlyReportFileSize' => $LastQuarterFileSize,
                'CompanyExtractAttach' => $att2,
                'CompanyExtractFileSize' => $CompanyExtractFileSize,
                'CurrentAppointedLabourLocal' => $att3,
                'CurrentAppointedLabourLocalFileSize'=> $LocalLabourFileSize,
                'delegate_att' => $att4,
                'delegate_att_file_size'=> $delegateFileSize,
            ]);
        }

        Alert::success('Congrats', 'Attachments saved successfully!.');

        return redirect()->back();
    }

    public function reapplyDraftFiles(Request $request){
        $allFiles = $request->allFiles();
        fileValidate($allFiles, []);
        $application_head_id = $request->application_head_id;
        $labourDetail = ApplicationDetailLabour::where('applicationHead_id', $application_head_id)->get();

        if($request->has('LastQuarterlyReportAttach_old')) {
            $att1 = $request->LastQuarterlyReportAttach_old;
            $LastQuarterFileSize=null;
            if ($request->file('LastQuarterlyReportAttach')) {
                Storage::disk('upload')->delete($att1);
                $LastQuarter = $request->file('LastQuarterlyReportAttach');
                $upload_path1 = storage_path('app/upload').'/last_quarter_attach/';
                $name1 = Str::random(40).'LastQuarter'.time().'.'.$LastQuarter->getClientOriginalExtension();
                $LastQuarter->move($upload_path1, $name1);
                $att1 = '/last_quarter_attach/'.$name1;
                $LastQuarterFileSize = number_format(File::size($upload_path1.$name1) / 1048576, 1).' MB';
            }
        }

        if($request->has('CompanyExtractAttach_old')) {
            $att2 = $request->CompanyExtractAttach_old;
            $CompanyExtractFileSize=null;
            if ($request->file('CompanyExtractAttach')) {
                Storage::disk('upload')->delete($att2);
                $CompanyExtract = $request->file('CompanyExtractAttach');
                $upload_path2 = storage_path('app/upload').'/company_extract_attach/';
                $name2 = Str::random(40).'CompanyExtract'.time().'.'.$CompanyExtract->getClientOriginalExtension();
                $CompanyExtract->move($upload_path2, $name2);
                $att2 = '/company_extract_attach/'.$name2;
                $CompanyExtractFileSize = number_format(File::size($upload_path2.$name2) / 1048576, 2).' MB';
            }
        }

        if ($request->has('CurrentAppointedLabourLocal_old')) {
            $att3 = $request->CurrentAppointedLabourLocal_old;
            $LocalLabourFileSize=null;
            if ($request->file('CurrentAppointedLabourLocal')) {
                Storage::disk('upload')->delete($att3);
                $LocalLabourAttach = $request->file('CurrentAppointedLabourLocal');
                $upload_path3 = storage_path('app/upload').'/current_local_labour_appointed_attach/';
                $name3 = Str::random(40).'LocalLabour'.time().'.'.$LocalLabourAttach->getClientOriginalExtension();
                $LocalLabourAttach->move($upload_path3, $name3);
                $att3 = '/current_local_labour_appointed_attach/'.$name3;
                $LocalLabourFileSize = number_format(File::size($upload_path3.$name3) / 1048576, 3).' MB';
            }
        }

        if ($request->has('delegate_att_old')) {
            $att4 = $request->delegate_att_old;
            $delegateFileSize=null;
            if ($request->file('delegate_att')) {
                Storage::disk('upload')->delete($att4);
                $delegate_att = $request->file('delegate_att');
                $upload_path4 = storage_path('app/upload').'/delegate_attach/';
                $name4 = Str::random(40).'delegate_att'.time().'.'.$delegate_att->getClientOriginalExtension();
                $delegate_att->move($upload_path4, $name4);
                $att4 = '/delegate_attach/'.$name4;
                $delegateFileSize = number_format(File::size($upload_path4.$name4) / 1048576, 3).' MB';
            }
        }

        foreach ($labourDetail as $detail) {
            $updateData = [];

            if ($request->has('LastQuarterlyReportAttach_old')) {
                $updateData['LastQuarterlyReportAttach'] = $att1;
                $updateData['LastQuarterlyReportFileSize'] = $LastQuarterFileSize;
            }

            if ($request->has('CompanyExtractAttach_old')) {
                $updateData['CompanyExtractAttach'] = $att2;
                $updateData['CompanyExtractFileSize'] = $CompanyExtractFileSize;
            }

            if ($request->has('CurrentAppointedLabourLocal_old')) {
                $updateData['CurrentAppointedLabourLocal'] = $att3;
                $updateData['CurrentAppointedLabourLocalFileSize'] = $LocalLabourFileSize;
            }

            if ($request->has('delegate_att_old')) {
                $updateData['delegate_att'] = $att4;
                $updateData['delegate_att_file_size'] = $delegateFileSize;
            }

            if (!empty($updateData)) {
                $detail->update($updateData);
            }
        }

        Alert::success('Congrats', 'Attachments saved successfully!.');

        return redirect()->back();
    }

    // Store all form in application_head and labour_app_detail
    public function storeAllForm($id, Request $request)
    {
        $allFiles = $request->allFiles();
        $other_attach_key = ['attachments', 'edit_attachments'];
        fileValidate($allFiles, $other_attach_key);
        function number_convert($string)
        {
            $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

            $num = range(0, 9);

            return str_replace($num, $mm, $string);
        }

        $user_id = Auth::user()->id;
        //dd($id);
        $labourDetailDraft = ApplicationDetailLabourDraft::where('user_id', $user_id)->get();

        $profile = Profile::where('user_id', $user_id)
            // ->select('id', 'CompanyName')
            ->get();

        // dd($profile[0]->CompanyName);

        //$subject = $profile[0]["CompanyName"] . ' ကုမ္ပဏီမှ နိုင်ငံခြားသား ကျွမ်းကျင်သူ (' . $labourDetailDraft->count() . ') ဦး အလုပ်လုပ်ခွင့်လျှောက်ထားခြင်းကိစ္စ';

        $count = number_convert($labourDetailDraft->count());
        //dd($count);

        $subject = 'နိုင်ငံခြားသား ကျွမ်းကျင်သူ ('. $count .') ဦး အလုပ်လုပ်ခွင့်လျှောက်ထားခြင်း';

        //dd($subject);
        // $app_type = ApplicationType::find($id);
        // $subject = $app_type->nameMM;
        //dd($subject);

        $rId = $this->referenceIdGenerate();
        //dd($rId);

        $appType = ApplicationType::find($id);

        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'permitType_id' => $permitType_id,
            'applicationType_id' => $id,
            'section_id' => $section_id,
            // 'status_id' => ApplicationHead::PAYMENT_REQUIRED, //Payment Required status
            'status_id' => ApplicationHead::PAYMENT_COMPLETED, //Skip payment
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => $user_id,
            'profile_id' => $profile[0]['id'],
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        foreach ($labourDetailDraft as $detail) {
            // dd($request->final);

            $app_detail = ApplicationDetailLabour::create([
                'applicationHead_id' => $application_head->id,
                'status_id' => 1,
                'LabourName' => $detail->LabourName,
                'phone' => $detail->phone,
                'email' => $detail->email,
                'PassportNo' => $detail->PassportNo,
                'nationality_id' => $detail->nationality_id,
                'DateOfBirth' => $detail->DateOfBirth,
                'gender' => $detail->gender,
                'MaritalStatus' => $detail->MaritalStatus,
                'CurrentSalary' => $detail->CurrentSalary,
                'currency_id' => $detail->currency_id,
                'country_id' => $detail->country_id,
                'PassportIssueDate' => $detail->PassportIssueDate,
                'PassportExpireDate' => $detail->PassportExpireDate,
                'ArrivalDate' => $detail->ArrivalDate,
                'StayExpireDate' => $detail->StayExpireDate,
                'StayExtensionTime' => '',
                'LocalAddress' => $detail->LocalAddress,
                'ForeignAddress' => $detail->ForeignAddress,
                'StartWorkingDate' => $detail->StartWorkingDate,
                'EndWorkingDate' => $detail->EndWorkingDate,
                'position_id' => $detail->position_id,
                'workInMyanmar' => $detail->workInMyanmar,
                'PreviousCompanyName' => $detail->PreviousCompanyName,
                'previous_position_id' => $detail->previous_position_id,
                'salary' => $detail->salary,
                'previous_currency_id' => $detail->previous_currency_id,
                'WorkDuration' => $detail->WorkDuration,
                'PermitNo' => $detail->PermitNo,
                'PermitDate' => $detail->PermitDate,
                'Graduated' => $detail->Graduated,
                'ResignStatus' => 'no',
                'PassportCopyAttach' => $detail->PassportCopyAttach,
                'PassportCopyFileSize' => $detail->PassportCopyFileSize,
                'CertificateAttach' => $detail->CertificateAttach,
                'CertificateFileSize' => $detail->CertificateFileSize,
                'NotryAttach' => $detail->NotryAttach,
                'NotryFileSize' => $detail->NotryFileSize,
                'LabourPhotoAttach' => $detail->LabourPhotoAttach,
                'LabourPhotoFileSize' => $detail->LabourPhotoFileSize,
                'CompanyAgreementAttach' => $detail->CompanyAgreementAttach,
                'CompanyAgreementFileSize' => $detail->CompanyAgreementFileSize,
                'MICPermitAttach' => $detail->MICPermitAttach,
                'MICPermitFileSize' => $detail->MICPermitFileSize,
                'CompanyResignAttach' => $detail->CompanyResignAttach,
                'CompanyResignFileSize' => $detail->CompanyResignFileSize,
                'PledgeAllegianceAttach' => $detail->PledgeAllegianceAttach,
                'PledgeAllegianceFileSize' => $detail->PledgeAllegianceFileSize,
                'TaxReturnsAttach' => $detail->TaxReturnsAttach,
                'TaxReturnsFileSize' => $detail->TaxReturnsFileSize,
                'LastQuarterlyReportAttach' => $detail->LastQuarterlyReportAttach,
                'LastQuarterlyReportFileSize' => $detail->LastQuarterlyReportFileSize,
                'CompanyExtractAttach' => $detail->CompanyExtractAttach,
                'CompanyExtractFileSize' => $detail->CompanyExtractFileSize,
                'cvFormAtt' => $detail->cvFormAtt,
                'cvFormFilesize' => $detail->cvFormFilesize,
                'position_detail' => $detail->position_detail,
                'final' => 0,
                'working_year' => $detail->working_year,
                'working_month' => $detail->working_month,
                'visa_type' => $detail->visa_type,
                'stay_duration' => $detail->stay_duration,
                'entry' => $detail->entry,
                'receipt' => $detail->receipt,
                'receiptFileSize' => $detail->receiptFileSize,
                'form_12a' => $detail->form_12a,
                'form12aFileSize' => $detail->form12aFileSize,
                'CurrentAppointedLabourLocal' => $detail->CurrentAppointedLabourLocal,
                'CurrentAppointedLabourLocalFileSize' => $detail->CurrentAppointedLabourLocalFileSize,
                'delegate_att' => $detail->delegate_att,
                'delegate_att_file_size' => $detail->delegate_att_file_size,
                'blacklist' => 0,
            ]);

            $educations = EducationDraft::where('labourDetailDraft_id', $detail->id)->get();
            foreach ($educations as $edu) {
                Education::create([
                    'labourDetail_id' => $app_detail->id,
                    'education_background_id' => $edu->education_background_id,
                    'degreeName' => $edu->degreeName,
                    'major' => $edu->major,
                    'certificateNo' => $edu->certificateNo,
                    'certificateNumber' => $edu->certificateNumber,
                    'InstitutionName' => $edu->InstitutionName,
                    'StartDate' => $edu->StartDate,
                    'EndDate' => $edu->EndDate,
                ]);
            }
            DB::table('education_drafts')->where('labourDetailDraft_id', '=', $detail->id)->delete();

            $otherAttachments = LabourOtherAttachmentDraft::where('labourDraft_id', $detail->id)->get();
            foreach ($otherAttachments as $other) {
                ApplicationLabourOtherAttachment::create([
                    'labour_id' => $app_detail->id,
                    'title' => $other->title,
                    'attachment' => $other->attachment,
                    'attachmentSize' => $other->attachmentSize,
                ]);
                $other->delete();
            }
        }

        DB::table('application_detail_labour_drafts')->where('user_id', '=', $user_id)->delete();

        $countDraft = $labourDetailDraft->count();

        $totalFee = $countDraft * (int) $appType->Fee;

        // Session::put('formNo', $appType->formNo);
        // Session::put('formMM', $appType->formMM);
        // Session::put('companyName', $profile[0]->CompanyName);
        // Session::put('permitNo', $profile[0]->PermitNo);
        // Session::put('fee', $totalFee);

        // Session::put('applicationHeadId', $application_head->id);

        // return redirect()->route('payment');

        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');
    }

    public function educationDelete($id)
    {
        dd($id);
    }

    public function applyOpeningLabour()
    {
        $user_id = Auth::user()->id;
        $appointedOpeningLabour = AppointedLabourOpening::where('user_id', $user_id)
            ->where('finish', 'no')->get();
        $proposalEmployee = ProposalEmployee::where('labourType_id', 1)
            ->where('user_id', $user_id)->sum('PermittedList');
        $appointedEmp = AppointedLabourOpening::where('user_id', $user_id)
            ->where('finish', 'yes')->get()->count();
        // dd($appointedEmp);
        return view('labour.applyOpeningLabours', compact('appointedOpeningLabour', 'proposalEmployee', 'appointedEmp'));
    }

    public function applyNewOpeningLabours()
    {
        $stayExtension = StayExtension::all();
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();
        $edubackgrounds = EducationBackground::all();
        return view('labour.employeeForm', compact('nationalities', 'positions', 'countries', 'stayExtension', 'edubackgrounds'));
    }

    public function openingStore(Request $request)
    {
        // dd($request->all());
        //get login use id
        $user_id = Auth::user()->id;

        // save file in folder and store name in db
        $file1 = $request->file('passport_attach');
        $upload_path1 = public_path().'/apply_labour_attach/';
        $name1 = Str::random(40).'PassportCopyAttach'.time().'.'.$file1->getClientOriginalExtension();
        $file1->move($upload_path1, $name1);
        $passport = '/apply_labour_attach/'.$name1;

        $file4 = $request->file('labourPhoto_attach');
        $upload_path4 = public_path().'/apply_labour_attach/';
        $name4 = Str::random(40).'LabourPhotoAttach'.time().'.'.$file4->getClientOriginalExtension();
        $file4->move($upload_path4, $name4);
        $labourPhoto = '/apply_labour_attach/'.$name4;

        $file7 = '';
        $appointed_letter = '';
        $appointed_letterSize = '';
        // old applicant
        if ($request->file('appointed_letter')) {
            $file7 = $request->file('appointed_letter');
            $upload_path7 = public_path().'/apply_labour_attach/';
            $name7 = Str::random(40).'AppointedLetter'.time().'.'.$file7->getClientOriginalExtension();
            $file7->move($upload_path7, $name7);
            $appointed_letter = '/apply_labour_attach/'.$name7;
            $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3).' MB';
        }

        $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3).' MB';
        $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3).' MB';

        $profile = Profile::where('user_id', $user_id)
            ->select('id', 'CompanyName')
            ->get();

        $appLabourOpening = AppointedLabourOpening::create([
            'user_id' => $user_id,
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
            'PassportIssueDate' => null,
            'PassportExpireDate' => null,
            'ArrivalDate' => null,
            'StayExpireDate' => null,
            'StayExtensionTime' => '',
            'stayExtension_id' => $request->workPermit,
            'LocalAddress' => $request->localAddress,
            'ForeignAddress' => $request->foreignAddress,
            'StartWorkingDate' => $request->startWorkingDate,
            'EndWorkingDate' => $request->endWorkingDate,
            'position_id' => $request->position_id,
            'ApproveLetterNo' => $request->approveLetterNo,
            'ApproveDate' => $request->approveDate,
            'workInMyanmar' => null,
            'PreviousCompanyName' => null,
            'previous_position_id' => null,
            'salary' => null,
            'WorkDuration' => null,
            'PermitNo' => null,
            'PermitDate' => null,
            'Graduated' => null,
            'profile_id' => $profile[0]['id'],
            'finish' => 'no',
            'ResignStatus' => 'no',
            'Graduated' => null,
            'PassportCopyAttach' => $passport,
            'PassportCopyFileSize' => $passportSize,
            'CertificateAttach' => null,
            'CertificateFileSize' => null,

            'NotryAttach' => null,
            'NotryFileSize' => null,
            'LabourPhotoAttach' => $labourPhoto,
            'LabourPhotoFileSize' => $labourPhotoSize,
            'MICPermitAttach' => $appointed_letter,
            'MICPermitFileSize' => $appointed_letterSize,
            'CompanyResignAttach' => null,
            'CompanyResignFileSize' => null,
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Created One Applicant.');

        return redirect()->route('applyOpeningLabour');
    }

    public function deleteOpeningLabour($id)
    {
        //dd($id);
        $openingAppointedLabour = AppointedLabourOpening::findOrFail($id);

        $passport = public_path().$openingAppointedLabour->PassportCopyAttach;
        File::delete($passport);

        $MICPermit = public_path().$openingAppointedLabour->MICPermitAttach;
        File::delete($MICPermit);
        $labourPhoto = public_path().$openingAppointedLabour->LabourPhotoAttach;
        File::delete($labourPhoto);
        Alert::success('Congrats', 'You\'ve Successfully Deleted.');

        return redirect()->back();
    }

    public function storeAllOpeningForm()
    {
        $user_id = Auth::user()->id;
        AppointedLabourOpening::where('user_id', $user_id)
            ->where('finish', 'no')
            ->update(['finish' => 'yes']);
        Alert::success('Congrats', 'You\'ve Successfully Save .');

        return redirect()->back();
    }

    public function editOpeningLabour($id)
    {
        $detail = AppointedLabourOpening::findOrFail($id);
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();
        $stayExtension = StayExtension::all();
        $edubackgrounds = EducationBackground::all();
        // dd($detail->appointed_education);
        return view('labour.employeeForm', compact('detail', 'nationalities', 'positions', 'countries', 'stayExtension', 'edubackgrounds'));
    }

    public function updateOpeningLabour($id, Request $request)
    {
        $appointedLabourOpening = AppointedLabourOpening::find($id);
        // dd($appointedLabourOpening);

        $appointedLabourOpening->update(['LabourName' => $request->name]);
        $appointedLabourOpening->update(['phone' => $request->phone]);
        $appointedLabourOpening->update(['email' => $request->email]);
        $appointedLabourOpening->update(['PassportNo' => $request->passportNo]);
        $appointedLabourOpening->update(['nationality_id' => $request->nationality_id]);
        $appointedLabourOpening->update(['DateOfBirth' => $request->dateOfBirth]);
        $appointedLabourOpening->update(['gender' => $request->gender]);
        $appointedLabourOpening->update(['MartialStatus' => $request->maritalStatus]);
        $appointedLabourOpening->update(['CurrentSalary' => $request->currentSalary]);
        $appointedLabourOpening->update(['currency_id' => $request->currency_id]);
        $appointedLabourOpening->update(['country_id' => $request->country_id]);
        $appointedLabourOpening->update(['StayExtensionTime' => $request->stayExtentionTime]);

        $appointedLabourOpening->update(['stayExtension_id' => $request->workPermit]);
        $appointedLabourOpening->update(['StartWorkingDate' => $request->startWorkingDate]);
        $appointedLabourOpening->update(['EndWorkingDate' => $request->endWorkingDate]);

        $appointedLabourOpening->update(['LocalAddress' => $request->localAddress]);
        $appointedLabourOpening->update(['ForeignAddress' => $request->foreignAddress]);
        $appointedLabourOpening->update(['position_id' => $request->position_id]);
        $appointedLabourOpening->update(['ApproveLetterNo' => $request->approveLetterNo]);
        $appointedLabourOpening->update(['ApproveDate' => $request->approveDate]);

        if ($request->hasfile('passport_attach')) {
            $filePath1 = public_path().$appointedLabourOpening->PassportCopyAttach;
            File::delete($filePath1);
            $file1 = $request->file('passport_attach');
            $upload_path1 = public_path().'/apply_labour_attach/';
            $name1 = Str::random(40).'PassportCopyAttach'.time().'.'.$file1->getClientOriginalExtension();
            $file1->move($upload_path1, $name1);
            $passport = '/apply_labour_attach/'.$name1;
        } else {
            $passport = $request->oldPassport;
        }

        if ($request->hasfile('labourPhoto_attach')) {
            $filePath5 = public_path().$appointedLabourOpening->LabourPhotoAttach;
            File::delete($filePath5);

            $file5 = $request->file('labourPhoto_attach');
            $upload_path5 = public_path().'/apply_labour_attach/';
            $name5 = Str::random(40).'LabourPhotoAttach'.time().'.'.$file5->getClientOriginalExtension();
            $file5->move($upload_path5, $name5);
            $labourPhoto = '/apply_labour_attach/'.$name5;
        } else {
            $labourPhoto = $request->oldLabourPhoto;
        }

        $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3).' MB';
        $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3).' MB';

        if ($request->hasfile('appointed_letter')) {
            $appointed_letter = public_path().$appointedLabourOpening->MICPermitAttach;
            File::delete($appointed_letter);

            $file3 = $request->file('appointed_letter');
            $upload_path3 = public_path().'/apply_labour_attach/';
            $name3 = Str::random(40).'AppointedAttach'.time().'.'.$file3->getClientOriginalExtension();
            $file3->move($upload_path3, $name3);
            $appointed_letter = '/apply_labour_attach/'.$name3;
        } else {
            $appointed_letter = $request->oldPermit;
        }

        $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3).' MB';

        $appointedLabourOpening->update([
            'PassportCopyAttach' => $passport,
            'PassportCopyFileSize' => $passportSize,
            'LabourPhotoAttach' => $labourPhoto,
            'LabourPhotoFileSize' => $labourPhotoSize,
            'MICPermitAttach' => $appointed_letter,
            'MICPermitFileSize' => $appointed_letterSize,
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Updated.');

        return redirect()->route('applyOpeningLabour');
    }
}
