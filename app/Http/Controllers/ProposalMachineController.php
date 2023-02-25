<?php

namespace App\Http\Controllers;

use App\Models\ApprovedProposalMachine;
use Illuminate\Validation\Rule;

class ProposalMachineController extends Controller
{
    public function store()
    {
        $amend_qty = request()->collect('amend_qty')->zip(request('step', []))->map(fn ($q) => $q[0] * $q[1]);
        $amended_qty = $amend_qty->sum() + request('Qty');
        request()->merge(compact('amend_qty', 'amended_qty'));

        $old = ApprovedProposalMachine::find(request('id'));

        $validator = validator(request()->all(), [
            'Description' => 'required',
            'apply_times' => 'required|gte:0|lte:10',
            'proposalHsCode_id' => 'required',
            'Unit' => 'required',
            'UnitPrice' => 'required|numeric',
            'Qty' => 'required|integer',
            'TotalPrice' => 'required|numeric',
            'machineType_id' => 'required',
            'countries_id' => Rule::requiredIf($old?->itemType_id == 1 || request('table_id') != 3),
            'ExchangeRate' => Rule::requiredIf(request('currency_id') == 2),
            'amended_qty' => 'integer|min:0',
            'ImportQty' => 'sometimes|required|integer|lte:amended_qty',
            'time.*' => 'sometimes|required|distinct|gt:apply_times',
            'step.*' => 'sometimes|required',
            'amend_qty.*' => 'sometimes|required',
        ], [], [
            'apply_times' => 'Apply Time',
            'time.*' => 'Amend Time :input',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }

        request()->merge([
            'user_id' => user()->id,
            'profile_id' => profile()->id,
            'IsProposal' => 1,
            'IsActive' => 1,

            'IsTaxExempted' => $old?->IsTaxExempted ?? (request('table_id') != 2),
            'IsTaxExemptedCO' => $old?->IsTaxExemptedCO ?? (request('table_id') != 2),
            'itemType_id' => $old?->itemType_id ?? (request('table_id') == 3 ? 2 : 1),
        ]);

        $countries_id = request('itemType_id') == 2
            ? 151 // Myanmar
            : implode(',', request('countries_id', []));
        request()->merge(compact('countries_id'));

        $machine = ApprovedProposalMachine::updateOrCreate(request()->only('id'), request()->merge([
            'user_id' => user()->id,
            'profile_id' => profile()->id,
        ])->only([
            'user_id',
            'profile_id',
            'apply_times',
            'Description',
            'proposalHsCode_id',
            'firstHsCode_id',
            'Unit',
            'UnitPrice',
            'currency_id',
            'ExchangeRate',
            'Qty',
            'TotalPrice',
            'ImportQty',
            'ImportPrice',
            'ImportAmount',
            'machineType_id',
            'countries_id',
            'itemType_id',
            'IsTaxExempted',
            'IsTaxExemptedCO',
        ]));

        $times = request('time', []);
        $machine->qty_amends()->whereNotIn('time', $times)->delete();
        $items = request()->collect('amend_qty')->zip($times);
        foreach ($items as [$qty, $time]) {
            $machine->qty_amends()->updateOrCreate(compact('time'), compact('qty'));
        }

        return response()->json([
            'success' => true,
            'message' => 'Data inserted successfully',
        ]);
    }

    public function show(ApprovedProposalMachine $machine)
    {
        return $machine->load('qty_amends');
    }

    public function index()
    {
        return profile()->machines()->with(['machine_type', 'hs_code'])->get()->append('countries')->append('qty_amends_keyed');
    }

    public function destroy(ApprovedProposalMachine $machine)
    {
        $machine->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully',
        ]);
    }
}
