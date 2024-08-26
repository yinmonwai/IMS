<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\BusinessSector;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    use Submit;

    function __construct()
    {
        $this->desc_tag_names = [
            'investment_extension_attach',
            'construction_extension_attach',
            'last_amend_business_type_attach',
        ];
    }

    public function index()
    {
        return view('proposal.business-tab');
    }

    public function save(Request $request)
    {
        $profile = profile();
        $request->is_phase_construction || profile()->construction_period()->update(['phase' => null]);

        if ($request->businessSystem && ($request->businessSystem == -1 || $profile->other_business_system?->id == $request->businessSystem)) {
            $request->merge([
                'businessSystem' => $profile->other_business_system()->updateOrCreate([], [
                    'name' => request('otherBusinessSystem', ''),
                    'nameMM' => request('otherBusinessSystem', ''),
                ])->id,
            ]);
        } else {
            $profile->other_business_system()->delete();
        }
        $profile->update([
            'businessActivity_id' => $request->comBusinessType,
            'business_system_id' => $request->businessSystem,
            'is_business_type_amend' => $request->is_business_type_amend,
            'BusinessTypeDes' => $request->businessTypeDes,
            'amend_business_type' => $request->amend_business_type,
            'local_sale_ratio' => $request->localBusinessRatio,
            'foreign_sale_ratio' => $request->foreignBusinessRatio,
            'is_phase_construction' => request('is_phase_construction'),
            'business_sector_id'=>$request->businessSectors,
        ]);
    }
}
