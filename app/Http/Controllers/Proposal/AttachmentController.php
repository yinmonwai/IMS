<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Models\ProfileAttachDescription;

class AttachmentController extends Controller
{
    use Submit;

    public function index()
    {
        $except = [
            // these files are pulled from other views
            'investment_plan_attach',
            'investment_plan_approved_attach',
            'employment_list_attach',
            'appointed_employment_list_attach',
            'increased_employment_list_attach',
            'land_lease_agreement_attach',
            'land_evidence_attach',
            'machinery_list_attach',
            'balance_machinery_list_attach',
            'construction_list_attach',
            'balance_construction_list_attach',
            'production_list_attach',
            'service_list_attach',
            'commencement_date_attach',
            'raw_list_attach',
            'balance_raw_list_attach',

            // these files are excluded as per business req
            'amend_machinery_list_attach',
            'amend_constrction_list_attach',
            'amend_raw_list_attach',
        ];

        return view('proposal.attachment-tab', [
            'files' => ProfileAttachDescription::whereNotIn('tag_name', $except)->get()->keyBy('tag_name'),
        ]);
    }

    public function save()
    {
    }
}
