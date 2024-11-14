<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDetailLabour;
use App\Models\AppointedLabourOpening;
use App\Models\Country;
use App\Models\Nationality;
use App\Models\Position;
use App\Models\Profile;
use App\Models\ProposalEmployee;
use App\Models\StayExtension;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class AppointedLabourOpeningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        // dd($profile);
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

        // dd($appointedLabour);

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

        // dd($totalLocalInc);
        if ($detailLabour || $appointedLabour) {
            $finishLabour = $detailLabour->qty + $appointedLabour;
        }

        // dd($foreignLeftToApply);

        // dd($profile->id);
        $appointedLabourOpening = AppointedLabourOpening::where('profile_id', $profile->id)
            ->where('ResignStatus', 'no')
            ->where('finish', 'no')
            ->get();

        // dd($appointedLabourOpening);

        $applicationHead = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->join('positions', 'appLabour.position_id', '=', 'positions.id')
            ->join('nationalities', 'appLabour.nationality_id', '=', 'nationalities.id')
            ->select('appLabour.LabourName as LabourName', 'appLabour.id as id', 'positions.PositionName as PositionName', 'nationalities.NationalityName as NationalityName')
            ->where('appHead.user_id', Auth::user()->id)
            ->where('appHead.status_id', 9)
            ->where('appLabour.ResignStatus', 'no')
            ->get();
        // dd($applicationHead);

        // $resignLabour=ApplicationDetailLabour::where('ResignStatus','yes')->count();
        $resignBO16 = DB::table('application_heads as appHead')
                        ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                        ->select('appLabour.ResignStatus')
                        ->where('appHead.user_id',Auth::user()->id)
                        ->where('appLabour.ResignStatus','yes')
                        ->count();
        $resign=AppointedLabourOpening::where('user_id', Auth::user()->id)
                ->where('ResignStatus','yes')
                ->count();
        $resignLabour=$resignBO16+$resign;

        return view('labour.appointedEmployees', compact('appointedLabourOpening', 'applicationHead', 'proposalLocal',
            'proposalForeign', 'totalLocalInc', 'totalForeignInc', 'finishLabour', 'permitList', 'totalForeign', 'totalLocal','resignLabour'));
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
     * @param  \App\Models\AppointedLabourOpening  $appointedLabourOpening
     * @return \Illuminate\Http\Response
     */
    public function show(AppointedLabourOpening $appointedLabourOpening)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AppointedLabourOpening  $appointedLabourOpening
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $appointLabourOpening = appointedLabourOpening::find($id);
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();
        $stayExtension = StayExtension::all();
        // dd($stayExtension);
        return view('labour.detailAppointedLabours', compact('appointLabourOpening', 'nationalities', 'positions', 'countries', 'stayExtension'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AppointedLabourOpening  $appointedLabourOpening
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $appointLabourOpening = AppointedLabourOpening::find($id);
        $appointLabourOpening->update(['ResignStatus' => 'yes']);
        Alert::success('Congrats', 'You\'ve Successfully Resigned');

        return redirect('/appointedLabour');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AppointedLabourOpening  $appointedLabourOpening
     * @return \Illuminate\Http\Response
     */
    public function destroy(AppointedLabourOpening $appointedLabourOpening)
    {
        //
    }

    public function editApproveLabour($id)
    {
        $appointLabourOpening = ApplicationDetailLabour::find($id);
        $nationalities = Nationality::all();
        $positions = Position::all();
        $countries = Country::all();

        return view('labour.detailApproveLabours', compact('appointLabourOpening', 'nationalities', 'positions', 'countries'));
    }

    public function resignAppointedLabour($id)
    {
        $appointLabourOpening = AppointedLabourOpening::find($id);
        // dd($appointLabourOpening);
        $now = Carbon::now()->toDateString();
        $to = Carbon::createFromFormat('Y-m-d', $now);
        $from = Carbon::createFromFormat('Y-m-d', $appointLabourOpening->ApproveDate);
        $diff_in_months = $to->diffInMonths($from);

        if ($diff_in_months <= 6) {
            return back()->with('resign_error', $appointLabourOpening->LabourName.' သည်လုပ်သက် (၆လ) မပြည့်သေးပါသဖြင့် Resign လုပ်လို့မရပါ။');
        }

        return view('labour.employeeResign', compact('appointLabourOpening'));
    }

    //one view with 2 function
    public function resignApproveLabour($id)
    {
        // dd($id);
        $appointLabourOpening = ApplicationDetailLabour::find($id);
        $now = Carbon::now()->toDateString();
        $approve_date = $appointLabourOpening->application_head->ApprovedDate;
        $to = Carbon::createFromFormat('Y-m-d', $now);
        $from = Carbon::createFromFormat('Y-m-d', $approve_date);
        $diff_in_months = $to->diffInMonths($from);

        if ($diff_in_months <= 6) {
            return back()->with('resign_error', $appointLabourOpening->LabourName.' သည်လုပ်သက် (၆လ) မပြည့်သေးပါသဖြင့် Resign လုပ်လို့မရပါ။');
        }

        return view('labour.employeeResign', compact('appointLabourOpening'));
    }

    public function updateApproveLabour($id, Request $request)
    {
        $approveLabour = ApplicationDetailLabour::find($id);
        $att = null;
        $ResignFileSize = null;
        $att1 = null;
        $airlineTicketFileSize = null;
        $att2 = null;
        $MICResignFileSize = null;
        $att3 = null;
        $PassportFileSize = null;

        if ($request->file('resign_attach')) {
            $resignAtt = $request->file('resign_attach');

            $upload_path = public_path().'/apply_labour_attach/';
            $name = Str::random(40).'increasePermitAttach'.time().'.'.$resignAtt->getClientOriginalExtension();
            $resignAtt->move($upload_path, $name);
            $att = '/apply_labour_attach/'.$name;
            $ResignFileSize = number_format(File::size(public_path($att)) / 1048576, 3).' MB';
        }
        if ($request->file('permit_attach')) {
            $MICResignAtt = $request->file('permit_attach');

            $upload_path1 = public_path().'/apply_labour_attach/';
            $name1 = Str::random(40).'increasePermitAttach'.time().'.'.$MICResignAtt->getClientOriginalExtension();
            $MICResignAtt->move($upload_path1, $name1);
            $att1 = '/apply_labour_attach/'.$name1;
            $MICResignFileSize = number_format(File::size(public_path($att1)) / 1048576, 3).' MB';
        }
        if ($request->file('airlineticket')) {
            $airlineAtt = $request->file('airlineticket');

            $upload_path = public_path().'/airline_ticket/';
            $name = Str::random(40).'increasePermitAttach'.time().'.'.$resignAtt->getClientOriginalExtension();
            $airlineAtt->move($upload_path, $name);
            $att2 = '/airline_ticket/'.$name;
            $airlineTicketFileSize = number_format(File::size(public_path($att2)) / 1048576, 3).' MB';
        }

        if ($request->file('passport_attach')) {
            $passport = $request->file('passport_attach');

            $upload_path = storage_path('app/upload').'/passport_attach/';
            $name = Str::random(40).'passport'.time().'.'.$resignAtt->getClientOriginalExtension();
            $passport->move($upload_path, $name);
            $att3 = '/passport_attach/'.$name;
            $PassportFileSize = number_format(File::size($upload_path.$name) / 1048576, 3).' MB';
        }

        $approveLabour->update(['ResignStatus' => 'yes',
            'CompanyResignDate' => $request->resign_date,
            'departure_date' => $request->departure_date,
            'SystemResignDate' => now(),
            'SystemResignAttach' => $att,
            'SystemResignFileSize' => $ResignFileSize,
            'MICPermitResign' => $att1,
            'MICResignFileSize' => $MICResignFileSize,
            'AirlineTicket' => $att2,
            'AirlineTicketFileSize' => $airlineTicketFileSize,
            'Passport' => $att3,
            'PassportFileSize' => $PassportFileSize,
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Resigned');

        return redirect('/appointedLabour');
    }

    public function updateAppointedLabour($id, Request $request)
    {
        // dd($request->allFiles());
        $attachment = $request->allFiles();
        $otherAttachment = [];
        fileValidate($attachment, $otherAttachment);

        $appointLabourOpening = AppointedLabourOpening::find($id);

        $att = null;
        $ResignFileSize = null;
        $att1 = null;
        $MICResignFileSize = null;
        $att2 = null;
        $airlineTicketFileSize = null;
        $att3 = null;
        $PassportFileSize = null;

        if ($request->file('resign_attach')) {
            $resignAtt = $request->file('resign_attach');

            $upload_path =  storage_path('app/upload').'/resign_attach/';
            $name = Str::random(40).'increasePermitAttach'.time().'.'.$resignAtt->getClientOriginalExtension();
            $resignAtt->move($upload_path, $name);
            $att = '/resign_attach/'.$name;
            $ResignFileSize = number_format(File::size($upload_path.$name) / 1048576, 3).' MB';
        }

        if ($request->file('permit_attach')) {
            $MICResignAtt = $request->file('permit_attach');

            $upload_path = storage_path('app/upload').'/permit_attach/';
            $name = Str::random(40).'increasePermitAttach'.time().'.'.$MICResignAtt->getClientOriginalExtension();
            $MICResignAtt->move($upload_path, $name);
            $att1 = '/permit_attach/'.$name;
            $MICResignFileSize = number_format(File::size($upload_path.$name) / 1048576, 3).' MB';
        }
        if ($request->file('airlineticket')) {
            $airlineAtt = $request->file('airlineticket');

            $upload_path = storage_path('app/upload').'/airlineticket/';
            $name = Str::random(40).'increasePermitAttach'.time().'.'.$resignAtt->getClientOriginalExtension();
            $airlineAtt->move($upload_path, $name);
            $att2 = '/airlineticket/'.$name;
            $airlineTicketFileSize = number_format(File::size($upload_path.$name) / 1048576, 3).' MB';
        }
        
        if ($request->file('passport_attach')) {
            $passport = $request->file('passport_attach');

            $upload_path = storage_path('app/upload').'/passport_attach/';
            $name = Str::random(40).'passport'.time().'.'.$resignAtt->getClientOriginalExtension();
            $passport->move($upload_path, $name);
            $att3 = '/passport_attach/'.$name;
            $PassportFileSize = number_format(File::size($upload_path.$name) / 1048576, 3).' MB';
        }


        $appointLabourOpening->update([
            'ResignStatus' => 'yes',
            'CompanyResignDate' => $request->resign_date,
            'departure_date' => $request->departure_date,
            'SystemResignDate' => now(),
            'SystemResignAttach' => $att,
            'SystemResignFileSize' => $ResignFileSize,
            'MICPermitResign' => $att1,
            'MICResignFileSize' => $MICResignFileSize,
            'AirlineTicket' => $att2,
            'AirlineTicketFileSize' => $airlineTicketFileSize,
            'Passport' => $att3,
            'PassportFileSize' => $PassportFileSize,
        ]);

        Alert::success('Congrats', 'You\'ve Successfully Resigned');

        return redirect('/appointedLabour');
    }

    public function resighList()
    {
        // dd($id);
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $applicationDetail = DB::table('application_heads as appHead')
            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
            ->join('positions', 'appLabour.position_id', '=', 'positions.id')
            ->join('nationalities', 'appLabour.nationality_id', '=', 'nationalities.id')
            ->select('appLabour.LabourName as LabourName', 'appLabour.id as id', 'positions.PositionName as PositionName', 'nationalities.NationalityName as NationalityName')
            ->where('appHead.user_id', Auth::user()->id)
            ->where('appHead.status_id', 9)
            ->where('appLabour.ResignStatus', 'yes')
            ->get();
        $appointedLabourOpening = AppointedLabourOpening::where('profile_id', $profile->id)
            ->where('ResignStatus', 'yes')
            ->where('finish', 'yes')
            ->get();
        // dd($appointLabourOpening);

        return view('labour.resignedLabours', compact('appointedLabourOpening', 'applicationDetail'));
    }
}
