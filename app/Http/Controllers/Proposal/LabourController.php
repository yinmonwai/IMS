<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\Position;
use App\Models\ProfileAttachDescription;
use App\Models\ProfileAttatchment;
use App\Models\ProposalEmployee;
use App\Models\ProposalEmploymentPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LabourController extends Controller
{
    use Submit;
    function __construct()
    {
        $this->desc_tag_names = [
            'employment_list_attach',
            'appointed_employment_list_attach',
            'increased_employment_list_attach',
        ];
    }

    public function index()
    {
        $position_ids = ProposalEmployee::where('user_id', auth()->user()->id)->where('labourType_id', 1)->pluck('position_id');
        $f_positions = Position::whereIn('id', $position_ids)->get();
        return view('proposal.labour-tab', [
            'f_positions' => $f_positions,
        ]);
    }

    public function save(Request $request)
    {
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
    }

    public function delete_attaches(Request $request){
        $att_desc = ProfileAttachDescription::where('tag_name', $request->tag_name)->first('id');
        $profile_attach = ProfileAttatchment::where('profile_id', $request->profile_id)->where('profile_attach_description_id', $att_desc->id)->first();
        @Storage::disk('upload')->delete($profile_attach->FilePath);
        $profile_attach->delete();
        return response()->json(['message' => 'Attachment Deleted Successfully!']);
    }
}
