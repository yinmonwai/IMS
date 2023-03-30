<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Models\ProposalEmploymentPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LabourController extends Controller
{
    public function index()
    {
        return view('proposal.labour-tab');
    }

    public function store(Request $request) {
        ProposalEmploymentPlan::where('user_id', Auth::user()->id)
            ->update([
                'localYear1' => $request->yearMM1,
                'foreignYear1' => $request->yearFor1,
                'localYear2' => $request->yearMM2,
                'foreignYear2' => $request->yearFor2,
                'localYear3' => $request->yearMM3,
                'foreignYear3' => $request->yearFor3,
                'localYear4' => $request->yearMM4,
                'foreignYear4' => $request->yearFor4,
                'localYear5' => $request->yearMM5,
                'foreignYear5' => $request->yearFor5,
                'localYear6' => $request->yearMM6,
                'foreignYear6' => $request->yearFor6,
                'localYear7' => $request->yearMM7,
                'foreignYear7' => $request->yearFor7,
                'localYear8' => $request->yearMM8,
                'foreignYear8' => $request->yearFor8,
                'localYear9' => $request->yearMM9,
                'foreignYear9' => $request->yearFor9,
                'localYear10' => $request->yearMM10,
                'foreignYear10' => $request->yearFor10,
            ]);
        return back();
    }
}
