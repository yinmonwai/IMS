<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\ProfileAdditionalAttachment;
use App\Models\ProfileAttachDescription;
use App\Models\ProfileAttatchment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    use Submit;

    protected $files;

    public function __construct()
    {
        $except = [
            // these files are pulled from other views
            'investment_plan_attach',
            'investment_plan_approved_attach',
            'capital_increase_decrease_attach',
            'loan_permission_attach',
            'reinvest_permission_attach',
            'transferred_foreign_currency_permission_attach',
            'employment_list_attach',
            'appointed_employment_list_attach',
            'increased_employment_list_attach',
            'land_lease_agreement_attach',
            'land_increase_decrease_approve_attach',
            'land_evidence_attach',
            'machinery_list_attach',
            'balance_machinery_list_attach',
            'construction_list_attach',
            'balance_construction_list_attach',
            'production_list_attach',
            'service_list_attach',
            'commencement_date_attach',
            'clarification_no_commencement_attach',
            'raw_list_attach',
            'balance_raw_list_attach',
            'company_extract_attach',
            'company_registration_attach',

            // these files are excluded as per business req
            'amend_machinery_list_attach',
            'amend_constrction_list_attach',
            'amend_raw_list_attach',
        ];

        $this->files = ProfileAttachDescription::whereNotIn('tag_name', $except)->get()->keyBy('tag_name');
        $this->desc_tag_names = $this->files->pluck('tag_name')->toArray();
    }

    public function index()
    {
        return view('proposal.attachment-tab', ['files' => $this->files]);
    }

    public function save()
    {
        $profile = profile();
        $groups = collect(['license', 'other', 'contract']);
        $profile->profile_additional_attaches()
            ->whereNotIn(
                'id',
                $groups->flatMap(fn ($d) => request($d.'_id'))->filter()->toArray()
            )->get()->each->delete(); // required to fire model events https://github.com/laravel/framework/issues/2536

        foreach ($groups as $group) {
            $ids = request($group.'_id', []);
            $descs = request($group.'_desc', []);
            foreach (request()->file($group, []) as $index => $file) {
                $file = $this->storeAttachments($file);
                $profile->profile_additional_attaches()->updateOrCreate(['id' => $ids[$index]], [
                    'description' => $descs[$index] ?? '',
                    'user_id' => $profile->user_id,
                    'file_path' => $file->attachPath,
                    'file_size' => $file->fileSize,
                    'group' => $group,
                ]);
            }

            foreach ($descs as $index => $desc) {
                ProfileAdditionalAttachment::find($ids[$index])?->update(['description' => $desc ?? '']);
            }
        }
    }

    public function delete_attach(Request $request){
        $att_desc = ProfileAttachDescription::where('tag_name', $request->tag_name)->first('id');
        $profile_attach = ProfileAttatchment::where('profile_id', $request->profile_id)->where('profile_attach_description_id', $att_desc->id)->first();
        @Storage::disk('upload')->delete($profile_attach->FilePath);
        $profile_attach->delete();
        return response()->json(['message' => 'Attachment Deleted Successfully!']);
    }
}
