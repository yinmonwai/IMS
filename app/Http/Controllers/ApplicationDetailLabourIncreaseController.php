<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDetailLabourIncrease;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\Attachment;
use App\Models\DetailLabourIncreaseDraft;
use App\Models\LabourIncreaseAttachment;
use App\Models\LabourType;
use App\Models\Position;
use App\Models\Profile;
use App\Traits\AppHeadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class ApplicationDetailLabourIncreaseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    use AppHeadTrait;

    public function index()
    {
        $application_type = 2;
        $position = Position::All();
        $labourType = LabourType::All();

        $profile = Profile::where('user_id', Auth::user()->id)->count();
        $labourIncreaseDraft = DetailLabourIncreaseDraft::where('user_id', Auth::user()->id)->get();

        // dd($profile);
        return view('labour.increaseNewEmployees', compact('position', 'labourType', 'labourIncreaseDraft', 'application_type', 'profile'));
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
        // dd($request);
        $labourDetailDraft = DetailLabourIncreaseDraft::create([
            'position_id' => $request->position,
            'quantity' => $request->qty,
            'labourType_id' => $request->labourtype,
            'user_id' => Auth::user()->id,
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Added.');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ApplicationDetailLabourIncrease  $applicationDetailLabourIncrease
     * @return \Illuminate\Http\Response
     */
    public function show(ApplicationDetailLabourIncrease $applicationDetailLabourIncrease)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ApplicationDetailLabourIncrease  $applicationDetailLabourIncrease
     * @return \Illuminate\Http\Response
     */
    public function edit(ApplicationDetailLabourIncrease $applicationDetailLabourIncrease)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ApplicationDetailLabourIncrease  $applicationDetailLabourIncrease
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ApplicationDetailLabourIncrease $applicationDetailLabourIncrease)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ApplicationDetailLabourIncrease  $applicationDetailLabourIncrease
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $labourIncreaseDraft = DetailLabourIncreaseDraft::find($id);
        $labourIncreaseDraft->delete();
        Alert::success('Congrats', 'You\'ve Successfully Deleted.');

        return redirect()->back();
    }

    public function editIncreaseLabour(Request $request)
    {
        $LabourIncreaseDraft = DetailLabourIncreaseDraft::find($request->labourId);
        if ($LabourIncreaseDraft) {
            return response()->json([
                'status' => 200,
                'LabourIncreaseDraft' => $LabourIncreaseDraft,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'LabourIncreaseDraft' => 'Increase Labour NotFound',
            ]);
        }
    }

    public function updateIncreaseLabour(Request $request)
    {
        $LabourIncreaseDraft = DetailLabourIncreaseDraft::find($request->id);
        $LabourIncreaseDraft->update(['labourType_id' => $request->labourtype]);
        $LabourIncreaseDraft->update(['position_id' => $request->position]);
        $LabourIncreaseDraft->update(['quantity' => $request->qty]);
        Alert::success('Congrats', 'You\'ve Successfully Updated.');

        return redirect()->back();
    }

    public function storeAll($id, Request $request)
    {
        //  dd($request->reason);
        $allFiles = $request->allFiles();
        fileValidate($allFiles,['addAttach']);

        $profile = Profile::where('user_id', Auth::user()->id)
            ->first();

        $local = DB::table('detail_labour_increase_drafts')
            ->select('labourType_id', DB::raw('SUM(quantity) as qty'))
            ->where('user_id', Auth::user()->id)
            ->where('labourType_id', 2)
            ->groupBy('labourType_id')
            ->get();

        $foreign = DB::table('detail_labour_increase_drafts')
            ->select('labourType_id', DB::raw('SUM(quantity) as qty'))
            ->where('user_id', Auth::user()->id)
            ->where('labourType_id', 1)
            ->groupBy('labourType_id')
            ->get();
        $applicationType = ApplicationType::where('id', $id)->first();

        $subject = 'ဝန်ထမ်းအရေအတွက် တိုးမြှင့်ခွင့်တင်ပြလာခြင်း';
        // dd($subject);

        $rId = $this->referenceIdGenerate();

        //$rId = now()->year.now()->month.now()->day.$referenceId;
        //dd($rId);

        //dd($reference);

        $appType = ApplicationType::find($id);
        $section_id = $appType->section_id;
        $permitType_id = $this->permitTypeGenerate($appType, $profile);

        $application_head = ApplicationHead::create([
            'permitType_id' => $permitType_id,
            'applicationType_id' => $id,
            'section_id' => $section_id,
            'status_id' => ApplicationHead::PAYMENT_COMPLETED,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string) $rId,
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'reason' => $request->reason,
            'businessActivity_id' => $profile->businessActivity_id,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        $labourIncreaseDraft = DetailLabourIncreaseDraft::where('user_id', Auth::user()->id)->get();
        // dd($labourIncreaseDraft);
        foreach ($labourIncreaseDraft as $result) {
            ApplicationDetailLabourIncrease::create([
                'applicationHead_id' => $application_head->id,
                'profile_id' => $profile->id,
                'position_id' => $result->position_id,
                'quantity' => $result->quantity,
                'labourType_id' => $result->labourType_id,
            ]);
        }
        DetailLabourIncreaseDraft::where('user_id', Auth::user()->id)->delete();

        $comLetter = $request->file('companyLetter');

        $upload_path1 = storage_path('app/upload').'/apply_labour_increase_attach/';

        $name1 = Str::random(40).'companyattach'.time().'.'.$comLetter->getClientOriginalExtension();
        $comLetter->move($upload_path1, $name1);
        $att1 = '/apply_labour_increase_attach/'.$name1;
        $comLetterFileSize = number_format(File::size($upload_path1.$name1) / 1048576, 3).' MB';

        $BOD = $request->file('BODPermit');

        $upload_path2 = storage_path('app/upload').'/apply_labour_increase_attach/';
        $name2 = Str::random(40).'bodAttach'.time().'.'.$BOD->getClientOriginalExtension();
        $BOD->move($upload_path2, $name2);
        $att2 = '/apply_labour_increase_attach/'.$name2;
        $BODfileSize = number_format(File::size($upload_path2.$name2) / 1048576, 3).' MB';


        $att3 = null;
        $incPermitFileSize = null;
        if ($request->file('increasePermit')) {
            $incPermit = $request->file('increasePermit');

            $upload_path3 = storage_path('app/upload').'/apply_labour_increase_attach/';
            $name3 = Str::random(40).'increasePermitAttach'.time().'.'.$incPermit->getClientOriginalExtension();
            $incPermit->move($upload_path3, $name3);
            $att3 = '/apply_labour_increase_attach/'.$name3;
            $incPermitFileSize = number_format(File::size($upload_path3.$name3) / 1048576, 3).' MB';
        }
        $att4 = null;
        $issuedCapitalFileSize=null;
        if ($request->file('issued_capital')) {
            $issuedCapital = $request->file('issued_capital');
            $upload_path4 = storage_path('app/upload').'/issued_capital_attach/';
            $name4 = Str::random(40).'issuedCapitalAttach'.time().'.'.$incPermit->getClientOriginalExtension();
            $issuedCapital->move($upload_path4, $name4);
            $att4 = '/issued_capital_attach/'.$name4;
            $issuedCapitalFileSize = number_format(File::size($upload_path4.$name4) / 1048576, 4).' MB';
        }
        $att5 = null;
        $LastQuarterlyReportFileSize=null;
        if ($request->file('lastQuarterlyReport')) {
            $LastQuarterlyReportAttach = $request->file('lastQuarterlyReport');
            $upload_path5 = storage_path('app/upload').'/last_quarterly_report_attach/';
            $name5 = Str::random(40).'lastQuarterlyReport'.time().'.'.$LastQuarterlyReportAttach->getClientOriginalExtension();
            $LastQuarterlyReportAttach->move($upload_path5, $name5);
            $att5 = '/last_quarterly_report_attach/'.$name5;
            $LastQuarterlyReportFileSize = number_format(File::size($upload_path5.$name5) / 1048576, 5).' MB';
        }

        LabourIncreaseAttachment::create([
            'applicationHead_id' => $application_head->id,
            'reason' => $request->reason,
            'companyLetterPath' => $att1,
            'companyLetterFileSize' => $comLetterFileSize,
            'BODPermitPath' => $att2,
            'BODPermitFileSize' => $BODfileSize,
            'IncreasePermitPath' => $att3,
            'IncreasePermitFileSize' => $incPermitFileSize,
            'IssuedCapitalPath' => $att4,
            'IssuedCapitalFileSize' => $issuedCapitalFileSize,
            'final'=>0,
            'LastQuarterlyReportAttach'=>$att5,
            'LastQuarterlyReportFileSize'=>$LastQuarterlyReportFileSize,

        ]);

        $i = 0;
        $Description = $request->descAttach;
        $FilePath = $request->file('addAttach');
        if ($FilePath) {
            foreach ($FilePath as $file) {
                if ($file) {
                    $upload_path = storage_path('app/upload').'/apply_labour_increase_attach/';
                    $filename = Str::random(40).'addAttatchment'.time().'.'.$file->getClientOriginalExtension();
                    $name = '/apply_labour_increase_attach/'.$filename;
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

        return redirect()->route('home');
    }
}
