<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use Illuminate\Http\Request;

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
}
