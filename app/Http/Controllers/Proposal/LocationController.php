<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Models\PermitLand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    public function index()
    {
        return view('proposal.land-tab');
    }

    public function store(Request $request) {
        PermitLand::where('user_id', Auth::user()->id)->update([
            'LandName' => $request->permitLand,
        ]);
        return back();
    }
}
