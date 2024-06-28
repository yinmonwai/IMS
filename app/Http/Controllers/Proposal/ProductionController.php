<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\ProfileAttachDescription;
use App\Models\ProfileAttatchment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductionController extends Controller
{
    use Submit;

    public function __construct()
    {
        $this->desc_tag_names = [
            'production_list_attach',
            'service_list_attach',
            'amend_production_list_attach',
            'amend_service_list_attach',
        ];
    }

    public function index()
    {
        return view('proposal.production-tab');
    }

    public function save(Request $request)
    {
        $profile = profile();
        $profile->service_countries()->syncWithPivotValues($request->Scountry, ['type' => 'service']);
        $profile->product_countries()->syncWithPivotValues($request->Pcountry, ['type' => 'product']);
        $profile->update([
            'product_export_type_id' => $request->PexportType,
            'service_export_type_id' => $request->SexportType,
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
