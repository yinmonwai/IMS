<?php

namespace App\Http\Controllers;

use App\Models\AppointedLabourOpening;
use App\Models\LabourIncreaseOpening;
use App\Models\Position;
use App\Models\LabourType;
use Illuminate\Http\Request;
use App\Models\Profile;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;

use Positions;

class LabourIncreaseOpeningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profile=Profile::where('user_id',Auth::user()->id)->first();
        $position=Position::All();
        $labourType=LabourType::All();
        $labourIncreaseOpening=LabourIncreaseOpening::where('finish','no')
                                ->where('profile_id',$profile->id)->get();
       
        return view('labour.increaseOpeningEmployee',compact('position','labourType','labourIncreaseOpening'));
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
        $profile=Profile::where('user_id',Auth::user()->id)->first();
        // dd($request);
        $labourDetailDraft = LabourIncreaseOpening::create([
            'position_id' => $request->position,
            'quantity' => $request->qty,
            'labourType_id' => $request->labourtype,
            'profile_id' => $profile->id,
            'finish' => 'no',
        ]);
        Alert::success('Congrats', 'You\'ve Successfully Added.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LabourIncreaseOpening  $labourIncreaseOpening
     * @return \Illuminate\Http\Response
     */
    public function show(LabourIncreaseOpening $labourIncreaseOpening)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $profile=Profile::where('user_id',Auth::user()->id)->first();
        $labourIncreaseOpening=LabourIncreaseOpening::where('finish','no')
                                ->where('profile_id',$profile->id)->get();
        $profile=Profile::where('user_id',Auth::user()->id)->first();
        $position=Position::All();
        $labourType=LabourType::All();
       return view('labour.increaseOpeningEmployee',compact('position','labourType','labourIncreaseOpening'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LabourIncreaseOpening  $labourIncreaseOpening
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LabourIncreaseOpening $labourIncreaseOpening)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LabourIncreaseOpening  $labourIncreaseOpening
     * @return \Illuminate\Http\Response
     */
    public function destroy( $id)
    {
        $labourIncreaseOpening=LabourIncreaseOpening::find($id);
        $labourIncreaseOpening->delete();
        Alert::success('Congrats', 'You\'ve Successfully Deleted.');
        return redirect()->back();
    }
    public function editOpeningLabour(Request $request)
    {
        $appointLabourOpening=LabourIncreaseOpening::find($request->labourid);
        if($appointLabourOpening){
            return response()->json([
                'status' => 200,
                'appointLabourOpening' => $appointLabourOpening,
            ]);
        }else{
            return response()->json([
                'status' => 404,
                'appointLabourOpening' => 'Opening Labour NotFound',
            ]);
        }
    }
    public function updateOpeningLabour(Request $request){
        $labourIncreaseOpening= LabourIncreaseOpening::find($request->editId);
        $labourIncreaseOpening->update(['labourType_id' => $request->labourtype]);
        $labourIncreaseOpening->update(['position_id' => $request->position]);
        $labourIncreaseOpening->update(['quantity' => $request->qty]);
        Alert::success('Congrats', 'You\'ve Successfully Updated.');
        return redirect()->back();
    }

    public function storeAll()
    {
        $profile=Profile::where('user_id',Auth::user()->id)->first();
        
        // dd($user_id);
        LabourIncreaseOpening::where('profile_id', $profile->id)
                                ->where('finish', 'no')
                                ->update(['finish' => 'yes']);
        Alert::success('Congrats', 'You\'ve Successfully Save .');
        return redirect()->back();
        
    }

}
