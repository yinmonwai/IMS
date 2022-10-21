<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nationality;
use App\Models\Position;
use App\Models\Country;
use App\Models\ApplicationDetailLabourDraft;
use App\Models\ApplicationDetailLabour;
use App\Models\ApplicationHead;
use App\Models\EducationDraft;
use App\Models\Education;
use App\Models\Profile;
use App\Models\AppointedLabourOpening;
use App\Models\AppointedEducation;
use App\Models\ApplicationType;
use App\Models\Section;
use Auth;
use Illuminate\Support\Str;
use File;
use DB;
use Alert;
use App\Models\LabourIncreaseOpening;
use App\Models\ProposalEmployee;
use App\Models\StayExtension;
use Carbon\Carbon;
use Illuminate\Console\Application;
use App\Traits\AppHeadTrait;
use Illuminate\Support\Facades\Session;

class LabourApplicationController extends Controller
{
    use AppHeadTrait;
    public function applyLabour()
    {
        $user_id = Auth::user()->id;

        $details = ApplicationDetailLabourDraft::where('user_id', $user_id)->get();
        $foreign =LabourIncreaseOpening::where('user_id',Auth::user()->id)
                ->select(DB::raw('SUM(quantity) as qty'))
                ->where('labourType_id',1)
                ->where('finish','yes')
                ->groupBy('labourType_id')
                ->first();

        $proposalForeign=ProposalEmployee::where('user_id',Auth::user()->id)
                                ->select(DB::raw('SUM(quantity) as qty'))
                                ->where('labourType_id',1)
                                ->groupBy('labourType_id')->first(); 

        $labourIncreaseForeign=DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select( DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.user_id',Auth::user()->id)
                            ->where('appIncrese.labourType_id',1)
                            ->where('appHead.status_id',9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
        $detailLabour=DB::table('application_heads as appHead')
                            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                            ->where('appHead.user_id',Auth::user()->id)
                            ->where('appHead.status_id',9)
                            ->where('appLabour.ResignStatus','no')
                            ->count();
        $detailLabourDraft=ApplicationDetailLabourDraft::where('user_id',Auth::user()->id)
                            ->count();
        $appointedLabour=AppointedLabourOpening::where('user_id',Auth::user()->id)
                            ->where('finish','yes')
                            ->where('ResignStatus','no')->count();
        if($foreign !=null){
            $foreign=$foreign->qty;
        }else{
            $foreign=0;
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
        $totalProposal=$foreign +$proposalForeign +$labourIncreaseForeign;
        $totalNow=$detailLabour+$detailLabourDraft+$appointedLabour;
  
        $application_type = 1;

        return view('labour.applyLabours', compact('details', 'application_type','totalProposal','totalNow'));
    }

    public function applyNewLabours()
    {
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();

        $appHeads = ApplicationHead::where('user_id', Auth::user()->id)
                            ->where('applicationType_id', 1)
                            ->where('status_id', '!=', 9)
                            ->get();
        
        return view('labour.employeeForm', compact('nationalities', 'positions', 'countries', 'appHeads'));
    }

    public function storeDraft(Request $request)
    {
        // dd($request->all());
        //get login use id
        $user_id = Auth::user()->id;

        // save file in folder and store name in db
        $file1 = $request->file('passport_attach');
        $upload_path1 = public_path() . '/apply_labour_attach/';
        $name1 = Str::random(40) . 'PassportCopyAttach' . time() . '.' . $file1->getClientOriginalExtension();
        $file1->move($upload_path1, $name1);
        $passport = '/apply_labour_attach/' . $name1;

        $file2 = $request->file('certificate_attach');
        $upload_path2 = public_path() . '/apply_labour_attach/';
        $name2 = Str::random(40) . 'CertificateAttach' . time() . '.' . $file2->getClientOriginalExtension();
        $file2->move($upload_path2, $name2);
        $certificate = '/apply_labour_attach/' . $name2;

        $file3 = $request->file('notry_attach');
        $upload_path3 = public_path() . '/apply_labour_attach/';
        $name3 = Str::random(40) . 'NotryAttach' . time() . '.' . $file3->getClientOriginalExtension();
        $file3->move($upload_path3, $name3);
        $notry = '/apply_labour_attach/' . $name3;        

        $file4 = $request->file('labourPhoto_attach');
        $upload_path4 = public_path() . '/apply_labour_attach/';
        $name4 = Str::random(40) . 'LabourPhotoAttach' . time() . '.' . $file4->getClientOriginalExtension();
        $file4->move($upload_path4, $name4);
        $labourPhoto = '/apply_labour_attach/' . $name4;

        $file5 = $request->file('company_agreement');
        $upload_path5 = public_path() . '/apply_labour_attach/';
        $name5 = Str::random(40) . 'CompanyAgreementAttach' . time() . '.' . $file5->getClientOriginalExtension();
        $file5->move($upload_path5, $name5);
        $agreement = '/apply_labour_attach/' . $name5;
        
        $file6 = $request->file('PledgeAllegiance');
        $upload_path6 = public_path() . '/pledge_of_allegiance/';
        $name6 = Str::random(40) . 'PledgeAllegianceAttach' . time() . '.' . $file6->getClientOriginalExtension();
        $file6->move($upload_path6, $name6);
        $PledgeAllegiance = '/pledge_of_allegiance/' . $name6;

        $file7 = $request->file('TaxReturns');
        $upload_path7 = public_path() . '/tax_returns/';
        $name7 = Str::random(40) . 'TaxReturnsAttach' . time() . '.' . $file7->getClientOriginalExtension();
        $file7->move($upload_path7, $name7);
        $TaxReturns = '/tax_returns/' . $name7;

        $file9 = $request->file('list_employment');
        $upload_path9 = public_path() . '/tax_returns/';
        $name9 = Str::random(40) . 'listEmploymentAtt' . time() . '.' . $file9->getClientOriginalExtension();
        $file9->move($upload_path9, $name9);
        $ListEmployment = '/tax_returns/' . $name9;

        $file10 = $request->file('appointed_employment');
        $upload_path10 = public_path() . '/tax_returns/';
        $name10 = Str::random(40) . 'appointedListAtt' . time() . '.' . $file10->getClientOriginalExtension();
        $file10->move($upload_path10, $name10);
        $appointedList = '/tax_returns/' . $name10;


        $file11 = $request->file('cv_form');
        $upload_path11 = public_path() . '/tax_returns/';
        $name11 = Str::random(40) . 'cvFormAtt' . time() . '.' . $file11->getClientOriginalExtension();
        $file11->move($upload_path11, $name11);
        $cvForm = '/tax_returns/' . $name11;
        // dd($ListEmployment);


        $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3) . ' MB';
        $certificateSize = number_format(File::size(public_path($certificate)) / 1048576, 3) . ' MB';
        $notrySize = number_format(File::size(public_path($notry)) / 1048576, 3) . ' MB';
        $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3) . ' MB';
        $agreementSize = number_format(File::size(public_path($agreement)) / 1048576, 3) . ' MB';
        $PledgeAllegianceFileSize = number_format(File::size(public_path($PledgeAllegiance)) / 1048576, 3) . ' MB';
        $ListEmploymentFileSize = number_format(File::size(public_path($ListEmployment)) / 1048576, 3) . ' MB';
        $appointedListFileSize = number_format(File::size(public_path($appointedList)) / 1048576, 3) . ' MB';
        $cvFormFileSize = number_format(File::size(public_path($cvForm)) / 1048576, 3) . ' MB';



        $appointed_letter = NULL;
        $appointed_letterSize = NULL;
        $resigned_letter= NULL;
        $resigned_letterSize = NULL;
        
        $previousCompanyName = NULL;
        $previousSalary = NULL;
        $previous_position_id = NULL;
        $workDuration = NULL;
        $permitNo = NULL;
        $permitDate = NULL;


        if($request->workInMyanmar == 1){

            $previousCompanyName = $request->previousCompanyName;
            $previousSalary = $request->previousSalary;
            $previous_position_id = $request->previous_position_id;
            $workDuration = $request->workDuration;
            $permitNo = $request->permitNo;
            $permitDate = $request->permitDate;

            // old applicant
            if($request->file('appointed_letter')){
                $file7 = $request->file('appointed_letter');
                $upload_path7 = public_path() . '/apply_labour_attach/';
                $name7 = Str::random(40) . 'AppointedLetter' . time() . '.' . $file7->getClientOriginalExtension();
                $file7->move($upload_path7, $name7);
                $appointed_letter = '/apply_labour_attach/' . $name7;
                $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3) . ' MB';
            }
            
            
            if($request->file('resigned_letter')){
                $file8 = $request->file('resigned_letter');
                $upload_path8 = public_path() . '/apply_labour_attach/';
                $name8 = Str::random(40) . 'ResignedLetter' . time() . '.' . $file8->getClientOriginalExtension();
                $file8->move($upload_path8, $name8);
                $resigned_letter = '/apply_labour_attach/' . $name8;
                $resigned_letterSize = number_format(File::size(public_path($resigned_letter)) / 1048576, 3) . ' MB';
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
            'StayExtensionTime' => $request->stayExtentionTime,
            'LocalAddress' => $request->localAddress,
            'ForeignAddress' => $request->foreignAddress,
            'StartWorkingDate' => $request->startWorkingDate,
            'EndWorkingDate' => $request->endWorkingDate,
            'position_id' => $request->position_id,
            'workInMyanmar' => $request->workInMyanmar,
            'PreviousCompanyName' => $previousCompanyName,
            'previous_position_id' => $previous_position_id,
            'salary' => $previousSalary,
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
            'listEmploymentAtt' => $ListEmployment,
            'listEmployFilesize' => $ListEmploymentFileSize,
            'appointedListAtt' => $appointedList,
            'appointedListFilesize' => $appointedListFileSize,
            'cvFormAtt'=>$cvForm,
            'cvFormFilesize' => $cvFormFileSize
        ]);

        foreach ($request->eduBackground as $key => $eduBackground) {
            
            EducationDraft::create([
                "labourDetailDraft_id" => $labourDetailDraft->id,
                "EducationBackground" => $eduBackground,
                "InstitutionName" => $request->institutionName[$key],
                "StartDate" => $request->courseStartDate[$key],
                "EndDate" => $request->courseEndDate[$key],
            ]);

        }

        Alert::success('Congrats', 'You\'ve Successfully Created One Applicant.');

        $id = 1;

        return redirect()->route('applyLabour', ['id' => $id]);
    }

    public function edit($id)
    {
        $detail = ApplicationDetailLabourDraft::findOrFail($id);
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();

        $appHeads = ApplicationHead::where('user_id', Auth::user()->id)
                            ->where('applicationType_id', 1)
                            ->where('status_id', '!=', 9)
                            ->get();

        return view('labour.employeeForm', compact('detail', 'nationalities', 'positions', 'countries', 'appHeads'));
    }

    public function update($id, Request $request)
    {
        $labourDetailDraft = ApplicationDetailLabourDraft::find($id);
        //dd($labourDetailDraft);

        $appointed_letter = NULL;
        $appointed_letterSize = NULL;
        $resigned_letter= NULL;
        $resigned_letterSize = NULL;
        
        $previousCompanyName = NULL;
        $previousSalary = NULL;
        $previous_position_id = NULL;
        $workDuration = NULL;
        $permitNo = NULL;
        $permitDate = NULL;

        if($request->workInMyanmar == 1){
            $previousCompanyName = $request->previousCompanyName;
            $previousSalary = $request->previousSalary;
            $previous_position_id = $request->previous_position_id;
            $workDuration = $request->workDuration;
            $permitNo = $request->permitNo;
            $permitDate = $request->permitDate;

            if ($request->hasfile('appointed_letter')) {
                $appointed_letter = public_path() . $labourDetailDraft->MICPermitAttach;
                if (File::exists($appointed_letter) && $labourDetailDraft->MICPermitAttach != NULL)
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
                $resigned_letter = public_path() . $labourDetailDraft->CompanyResignAttach;
                if (File::exists($resigned_letter) && $labourDetailDraft->CompanyResignAttach != NULL)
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
                    'StayExtensionTime' => $request->stayExtentionTime,
                    'LocalAddress' => $request->localAddress,
                    'ForeignAddress' => $request->foreignAddress,
                    'StartWorkingDate' => $request->startWorkingDate,
                    'EndWorkingDate' => $request->endWorkingDate,
                    'position_id' => $request->position_id,
                    'workInMyanmar' => $request->workInMyanmar,
                    'PreviousCompanyName' => $previousCompanyName,
                    'previous_position_id' => $previous_position_id,
                    'salary' => $previousSalary,
                    'WorkDuration' => $workDuration,
                    'PermitNo' => $permitNo,
                    'PermitDate' => $permitDate,
                    'Graduated' => $request->graduated,
            ]);

       
        // Clear all previous data
        EducationDraft::where("labourDetailDraft_id", "=", $id)->delete();

        // Add new updated data
        foreach ($request->eduBackground as $key => $eduBackground) {

            EducationDraft::create([
                "labourDetailDraft_id" => $labourDetailDraft->id,
                "EducationBackground" => $eduBackground,
                "InstitutionName" => $request->institutionName[$key],
                "StartDate" => $request->courseStartDate[$key],
                "EndDate" => $request->courseEndDate[$key],
            ]);
        }


        if ($request->hasfile('passport_attach')) {
            $filePath1 = public_path() . $labourDetailDraft->PassportCopyAttach;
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
            $filePath2 = public_path() . $labourDetailDraft->CertificateAttach;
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
            $filePath3 = public_path() . $labourDetailDraft->NotryAttach;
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
            $filePath5 = public_path() . $labourDetailDraft->LabourPhotoAttach;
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

        
        if ($request->hasfile('company_agreement')) {
            $filePath6 = public_path() . $labourDetailDraft->CompanyAgreementAttach;
            if (File::exists($filePath6))
                unlink($filePath6);

            $file6 = $request->file('company_agreement');
            $upload_path6 = public_path() . '/apply_labour_attach/';
            $name6 = Str::random(40) . 'CompanyAgreementAttach' . time() . '.' . $file6->getClientOriginalExtension();
            $file6->move($upload_path6, $name6);
            $agreement = '/apply_labour_attach/' . $name6;
        } else {
            $agreement = $request->oldCompanyAgreement;
        }
        
        if ($request->hasfile('PledgeAllegiance')) {
            $filePath7 = public_path() . $labourDetailDraft->PledgeAllegianceAttach;
            if (File::exists($filePath7))
                unlink($filePath7);

            $file7 = $request->file('PledgeAllegiance');
            $upload_path7 = public_path() . '/pledge_of_allegiance/';
            $name7 = Str::random(40) . 'CompanyAgreementAttach' . time() . '.' . $file7->getClientOriginalExtension();
            $file7->move($upload_path7, $name7);
            $PledgeAllegiance = '/pledge_of_allegiance/' . $name7;
        } else {
            $PledgeAllegiance = $request->oldPledgeAllegiance;
        }
       
        
        $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3) . ' MB';
        $certificateSize = number_format(File::size(public_path($certificate)) / 1048576, 3) . ' MB';
        $notrySize = number_format(File::size(public_path($notry)) / 1048576, 3) . ' MB';
        $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3) . ' MB';   
        $agreementSize = number_format(File::size(public_path($agreement)) / 1048576, 3) . ' MB';
        $PledgeAllegianceFileSize = number_format(File::size(public_path($PledgeAllegiance)) / 1048576, 3) . ' MB';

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
            'PledgeAllegianceFileSize' => $PledgeAllegianceFileSize
        ]);

        Alert::success('Congrats', 'You\'ve Successfully Updated.');

        $id = 1;

        return redirect()->route('applyLabour', ['id' => $id]);
    }

    public function delete($id)
    {
        //dd($id);
        $labourDetailDraft = ApplicationDetailLabourDraft::findOrFail($id);

        $passport = public_path() . $labourDetailDraft->PassportCopyAttach;
        if (File::exists($passport))
            unlink($passport);

        $cerficate = public_path() . $labourDetailDraft->CertificateAttach;
        if (File::exists($cerficate))
            unlink($cerficate);

        $notry = public_path() . $labourDetailDraft->NotryAttach;
        if (File::exists($notry))
            unlink($notry);

        $labourPhoto = public_path() . $labourDetailDraft->LabourPhotoAttach;
        if (File::exists($labourPhoto))
            unlink($labourPhoto);

        $appointed_letter = public_path() . $labourDetailDraft->MICPermitAttach;
        if (File::exists($appointed_letter) && $labourDetailDraft->MICPermitAttach != NULL)
            unlink($appointed_letter);

        $resigned_letter = public_path() . $labourDetailDraft->CompanyResignAttach;
        if (File::exists($resigned_letter) && $labourDetailDraft->CompanyResignAttach != NULL)
            unlink($resigned_letter);

        
        DB::table('education_drafts')->where('labourDetailDraft_id', '=', $id)->delete();
        DB::table('application_detail_labour_drafts')->where('id', '=', $id)->delete();

        Alert::success('Congrats', 'You\'ve Successfully Deleted.');

        return redirect()->back();
    }
    // Store all form in application_head and labour_app_detail
    public function storeAllForm($id)
    {
        function number_convert($string)
        {
            $mm = ['၀','၁', '၂', '၃', '၄', '၅', '၆','၇','၈','၉'];
            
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

        $subject = ' နိုင်ငံခြားသား ကျွမ်းကျင်သူ (' . $count . ') ဦး အလုပ်လုပ်ခွင့်လျှောက်ထားခြင်း';

        //dd($subject);
        // $app_type = ApplicationType::find($id);
        // $subject = $app_type->nameMM;
        //dd($subject);

        $rId=$this->referenceIdGenerate();
        //dd($rId);

        $appType = ApplicationType::find($id);

        $section_id = $appType->section_id;
        $permitType_id=$this->permitTypeGenerate($appType,$profile);

        $application_head = ApplicationHead::create([
            'permitType_id'=>$permitType_id,
            'applicationType_id' => $id,
            'section_id' => $section_id,
            'status_id' => 11,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile[0]["id"],
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        foreach ($labourDetailDraft as $detail) {
            // dd($detail);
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
                'StayExtensionTime' => $detail->StayExtensionTime,
                'LocalAddress' => $detail->LocalAddress,
                'ForeignAddress' => $detail->ForeignAddress,
                'StartWorkingDate' => $detail->StartWorkingDate,
                'EndWorkingDate' => $detail->EndWorkingDate,
                'position_id' => $detail->position_id,
                'workInMyanmar' => $detail->workInMyanmar,
                'PreviousCompanyName' => $detail->PreviousCompanyName,
                'previous_position_id' => $detail->previous_position_id,
                'salary' => $detail->salary,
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

                'MICPermitAttach' => $detail->MICPermitAttach,
                'MICPermitFileSize' =>$detail->MICPermitFileSize,
                'CompanyResignAttach' => $detail->CompanyResignAttach,
                'CompanyResignFileSize' => $detail->CompanyResignFileSize,
                'PledgeAllegianceAttach' => $detail->PledgeAllegianceAttach,
                'PledgeAllegianceFileSize' => $detail->PledgeAllegianceFileSize

            ]);

            $educations = EducationDraft::where('labourDetailDraft_id', $detail->id)->get();
            foreach ($educations as $edu) {
                Education::create([
                    'labourDetail_id' => $app_detail->id,
                    'EducationBackground' => $edu->EducationBackground,
                    'InstitutionName' => $edu->InstitutionName,
                    'StartDate' => $edu->StartDate,
                    'EndDate' => $edu->EndDate,
                ]);
            }
            DB::table('education_drafts')->where('labourDetailDraft_id', '=', $detail->id)->delete();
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
        $proposalEmployee=ProposalEmployee::where('labourType_id',1)
                            ->where('user_id', $user_id)->sum('PermittedList');
        $appointedEmp=AppointedLabourOpening::where('user_id', $user_id)
                       ->where('finish', 'yes')->get()->count();
        // dd($appointedEmp);
        return view('labour.applyOpeningLabours', compact('appointedOpeningLabour','proposalEmployee','appointedEmp'));
    }
    public function applyNewOpeningLabours()
    {
        $stayExtension= StayExtension::all();
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();
        
        return view('labour.employeeForm', compact('nationalities', 'positions', 'countries','stayExtension'));
    }

    public function openingStore(Request $request)
    {
        // dd($request->all());
        //get login use id
        $user_id = Auth::user()->id;

        // save file in folder and store name in db
        $file1 = $request->file('passport_attach');
        $upload_path1 = public_path() . '/apply_labour_attach/';
        $name1 = Str::random(40) . 'PassportCopyAttach' . time() . '.' . $file1->getClientOriginalExtension();
        $file1->move($upload_path1, $name1);
        $passport = '/apply_labour_attach/' . $name1;

        $file4 = $request->file('labourPhoto_attach');
        $upload_path4 = public_path() . '/apply_labour_attach/';
        $name4 = Str::random(40) . 'LabourPhotoAttach' . time() . '.' . $file4->getClientOriginalExtension();
        $file4->move($upload_path4, $name4);
        $labourPhoto = '/apply_labour_attach/' . $name4;

        $file7 = '';
        $appointed_letter = '';
        $appointed_letterSize = '';
        // old applicant
        if($request->file('appointed_letter')){
            $file7 = $request->file('appointed_letter');
            $upload_path7 = public_path() . '/apply_labour_attach/';
            $name7 = Str::random(40) . 'AppointedLetter' . time() . '.' . $file7->getClientOriginalExtension();
            $file7->move($upload_path7, $name7);
            $appointed_letter = '/apply_labour_attach/' . $name7;
            $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3) . ' MB';
        }
        
         $passportSize = number_format(File::size(public_path($passport)) / 1048576, 3) . ' MB';
        $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3) . ' MB';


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
            'StayExtensionTime' => $request->stayExtentionTime,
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
            'WorkDuration' =>null,
            'PermitNo' => null,
            'PermitDate' => null,
            'Graduated' =>null,
            'profile_id' => $profile[0]["id"],
            'finish' => 'no',
            'ResignStatus'=>'no',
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

        $passport = public_path() . $openingAppointedLabour->PassportCopyAttach;
        if (File::exists($passport))
            unlink($passport);
        
        $MICPermit = public_path() . $openingAppointedLabour->MICPermitAttach;
            if (File::exists($MICPermit))
                unlink($MICPermit);
        $labourPhoto = public_path() . $openingAppointedLabour->LabourPhotoAttach;
            if (File::exists($labourPhoto))
                unlink($labourPhoto);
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

        // dd($detail->appointed_education);
        return view('labour.employeeForm', compact('detail', 'nationalities', 'positions', 'countries','stayExtension'));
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
            $filePath1 = public_path() . $appointedLabourOpening->PassportCopyAttach;
            if(File::exists($filePath1))
                unlink($filePath1);
            $file1 = $request->file('passport_attach');
            $upload_path1 = public_path() . '/apply_labour_attach/';
            $name1 = Str::random(40) . 'PassportCopyAttach' . time() . '.' . $file1->getClientOriginalExtension();
            $file1->move($upload_path1, $name1);
            $passport = '/apply_labour_attach/' . $name1;
        } else {
            $passport = $request->oldPassport;
        }

        if ($request->hasfile('labourPhoto_attach')) {
            $filePath5 = public_path() . $appointedLabourOpening->LabourPhotoAttach;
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
        $labourPhotoSize = number_format(File::size(public_path($labourPhoto)) / 1048576, 3) . ' MB';   


        if ($request->hasfile('appointed_letter')) {
            $appointed_letter = public_path() . $appointedLabourOpening->MICPermitAttach;
            if (File::exists($appointed_letter) && $appointedLabourOpening->MICPermitAttach != NULL)
                unlink($appointed_letter);

            $file3 = $request->file('appointed_letter');
            $upload_path3 = public_path() . '/apply_labour_attach/';
            $name3 = Str::random(40) . 'AppointedAttach' . time() . '.' . $file3->getClientOriginalExtension();
            $file3->move($upload_path3, $name3);
            $appointed_letter = '/apply_labour_attach/' . $name3;
        } else {
            $appointed_letter = $request->oldPermit;
        }
        
        $appointed_letterSize = number_format(File::size(public_path($appointed_letter)) / 1048576, 3) . ' MB';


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
