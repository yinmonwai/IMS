<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\ProfileAttachDescription;
use App\Models\ProfileAttatchment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MachineController extends Controller
{
    use Submit;

    public function __construct()
    {
        $this->desc_tag_names = [
            'machinery_list_attach',
            'balance_machinery_list_attach',
            'construction_list_attach',
            'balance_construction_list_attach',
            'updated_construction_list_attach',
            'updated_machinery_list_attach',
        ];
    }

    public function index()
    {
        return view('proposal.machine-tab');
    }
    public function delete_attach(Request $request){
        $att_desc = ProfileAttachDescription::where('tag_name', $request->tag_name)->first('id');
        $profile_attach = ProfileAttatchment::where('profile_id', $request->profile_id)->where('profile_attach_description_id', $att_desc->id)->first();
        @Storage::disk('upload')->delete($profile_attach->FilePath);
        $profile_attach->delete();
        return response()->json(['message' => 'Attachment Deleted Successfully!']);
    }

    public function save()
    {
    }
}
