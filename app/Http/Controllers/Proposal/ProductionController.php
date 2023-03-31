<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {
        return view('proposal.production-tab');
    }

    public function store(Request $request) {
        $profile = profile();
        $profile->service_countries()->syncWithPivotValues($request->Scountry, ['type' => 'service']);
        $profile->product_countries()->syncWithPivotValues($request->Pcountry, ['type' => 'product']);
        $profile->update([
            'product_export_type_id' => $request->PexportType,
            'service_export_type_id' => $request->SexportType,
        ]);

        return back();
    }
}
