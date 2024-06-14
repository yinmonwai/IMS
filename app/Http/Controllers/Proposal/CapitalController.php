<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;
use App\Models\ProfileAttatchment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CapitalController extends Controller
{
    use Submit;

    function __construct()
    {
        $this->desc_tag_names = [
            'investment_plan_attach',
            'investment_plan_approved_attach',
            'capital_increase_decrease_attach',
            'loan_permission_attach',
            'reinvest_permission_attach',
            'transferred_foreign_currency_permission_attach',
        ];
    }

    public function index()
    {
        $revised = ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 5)->count();

        return view('proposal.capital-tab', compact('revised'));
    }

    public function save(Request $request)
    {
        $profile = profile();
        $getTotal = fn ($t) => request()->collect(array_map((fn ($k) => $k.$t), [
            'cash',
            'machine',
            'raw',
            'construction',
            'vehicle',
            'building',
            'furniture',
            'intellectual',
        ]))->merge(request('otherCapital.other'.$t))->sum();

        request()->merge([
            'totalMMK' => $getTotal('MMK'),
            'totalUSD' => $getTotal('USD'),
        ]);

        DB::transaction(function () use ($profile) {
            $profile->other_capital()
                ->whereNotIn('id', request('otherCapital.id', []))
                ->delete();

            foreach (request('otherCapital.description', []) as $index => $description) {
                $id = request('otherCapital.id.'.$index);
                $otherMMK = request('otherCapital.otherMMK.'.$index);
                $otherUSD = request('otherCapital.otherUSD.'.$index);
                if ($otherMMK || $otherUSD || $description) {
                    $profile->other_capital()->updateOrCreate(
                        compact('id'),
                        array_merge(
                            compact('otherMMK', 'otherUSD'),
                            ['description' => $description ?? ''],
                        ),
                    );
                }
            }
        });

        $profile->capital()->update($request->only([
            'exchange_rate',
            'TotalInvestmentAmount',
            'total_currency_id',
            'TotalProposalInvestmentAmount', 'total_proposal_currency_id',
            'LocalCapitalAmount',   'ForeignCapitalAmount',
            // 'local_currency_id',    'foreign_currency_id',

            'cashLocal',            'cashForeign',
            'loanLocal',            'loanForeign',

            'cashMMK',              'cashUSD',
            'machineMMK',           'machineUSD',
            'rawMMK',               'rawUSD',
            'constructionMMK',      'constructionUSD',
            'vehicleMMK',           'vehicleUSD',
            'buildingMMK',          'buildingUSD',
            'furnitureMMK',         'furnitureUSD',
            'intellectualMMK',      'intellectualUSD',
            'totalMMK',             'totalUSD',
        ]));
    }

    public function delete_attach($id){
        $profile_attach = ProfileAttatchment::where('profile_id', $id)->where('profile_attach_description_id', 5)->first();
        @Storage::disk('upload')->delete($profile_attach->FilePath);
        $profile_attach->delete();

        return response()->json(['message' => 'Attachment Deleted Successfully!']);
    }
}
