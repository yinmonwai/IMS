<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\PermitLand;
use App\Models\ProfileAttachDescription;
use App\Models\ProfileAttatchment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

    public function delete_attach(Request $request){
        $att_desc = ProfileAttachDescription::where('tag_name', $request->tag_name)->first('id');
        $profile_attach = ProfileAttatchment::where('profile_id', $request->profile_id)->where('profile_attach_description_id', $att_desc->id)->first();
        @Storage::disk('upload')->delete($profile_attach->FilePath);
        $profile_attach->delete();
        return response()->json(['message' => 'Attachment Deleted Successfully!']);
    }
}
