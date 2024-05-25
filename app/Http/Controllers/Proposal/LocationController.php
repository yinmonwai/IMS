<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\PermitLand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    use Submit;

    function __construct()
    {
        $this->desc_tag_names = [
            'land_lease_agreement_attach',
            'land_increase_decrease_approve_attach',
            'land_evidence_attach',
        ];
    }

    public function index()
    {
        return view('proposal.land-tab');
    }

    public function save(Request $request)
    {
        PermitLand::where('user_id', Auth::user()->id)->update([
            'LandName' => $request->permitLand,
            'is_whole_myanmar' => $request->is_whole_myanmar,
        ]);
    }
}
