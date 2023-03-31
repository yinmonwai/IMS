<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusinessController extends Controller
{
    public function index()
    {
        return view('proposal.business-tab');
    }

    public function store(Request $request) {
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
            'BusinessTypeDes' => $request->businessTypeDes,
            'local_sale_ratio' => $request->localBusinessRatio,
            'foreign_sale_ratio' => $request->foreignBusinessRatio,
            'is_phase_construction' => request('is_phase_construction'),
        ]);
        return back();
    }
}
