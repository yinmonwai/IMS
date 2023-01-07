<?php

namespace App\Http\Controllers;

use App\Models\ActualProduct;
use App\Models\ActualService;
use App\Models\ApplicationDetailMachine;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\ApprovedProposalMachine;
use App\Models\ApprovedProposalRaw;
use App\Models\Country;
use App\Models\ExportCountry;
use App\Models\HsCode;
use App\Models\LabourIncreaseOpening;
use App\Models\Position;
use App\Models\Profile;
use App\Models\ProposalEmployee;
use App\Models\ProposalInvPeriod;
use App\Models\SpecificProduct;
use App\Models\YearlyProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class ProposalController extends Controller
{
    public function index()
    {
        $position = Position::all();

        return view('proposal', compact('position'));
    }

    public function indexTest()
    {
        $position = Position::all();

        return view('proposal.index', compact('position'));
    }

    public function addEmployee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'position' => 'required',
        ]);
        $proposal = ProposalEmployee::where('position_id', $request->position)
            ->where('user_id', Auth::user()->id)->count();
        $error = 'Position already exist';
        if ($validator->fails()) {
            return response()->json([
                'status' => '400',
                'errors' => $validator->getMessageBag(),
            ]);
        } elseif ($proposal > 0) {
            return response()->json([
                'status' => '300',
                'errors' => $error,
            ]);
        } else {
            $j = 2;
            for ($i = 1; $i <= 2; $i++) {
                $employee = ProposalEmployee::create([
                    'user_id' => Auth::user()->id,
                    'profile_id' => Auth::user()->profile->id,
                    'labourType_id' => $j,
                    'position_id' => $request->position,
                    'currency_id' => $request->Currency[$i],
                    'quantity' => $request->Qty[$i],
                    'amount' => $request->Amount[$i],
                    'PermittedList' => $request->PermitList[$i],
                ]);
                $increaseEmployee = LabourIncreaseOpening::create([
                    'user_id' => Auth::user()->id,
                    'profile_id' => Auth::user()->profile->id,
                    'labourType_id' => $j,
                    'position_id' => $request->position,
                    'quantity' => $request->IncreaseList[$i],
                    'finish' => 'yes',
                ]);
                $j--;
            }

            return response()->json([
                'status' => 200,
                'message' => 'Employee Added Already',
            ]);
        }
    }

    public function fetchEmployee()
    {
        $foreignEmp = DB::table('proposal_employees')
            ->join('positions', 'positions.id', '=', 'proposal_employees.position_id')
            ->select('proposal_employees.*', 'positions.PositionName as pname')
            ->where('labourType_id', 1)
            ->where('user_id', Auth::user()->id)
            ->get();
        $localEmp = ProposalEmployee::where('user_id', Auth::user()->id)
            ->where('labourType_id', 2)->get();
        $foreignInc = LabourIncreaseOpening::where('user_id', Auth::user()->id)
            ->where('labourType_id', 1)->get();
        $localInc = LabourIncreaseOpening::where('user_id', Auth::user()->id)
            ->where('labourType_id', 2)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'foreignEmp' => $foreignEmp,
            'localEmp' => $localEmp,
            'foreignInc' => $foreignInc,
            'localInc' => $localInc,
            'profile' => $profile,
        ]);
    }

    public function deleteEmployee(Request $request)
    {
        $position = $request->position;
        $proposalEmp = ProposalEmployee::where('user_id', Auth::user()->id)
            ->where('position_id', $position)->delete();

        $foreignInc = LabourIncreaseOpening::where('user_id', Auth::user()->id)
            ->where('position_id', $position)->delete();

        return response()->json([
            'status' => 200,
            'message' => ' Deleted Successfully',
        ]);
        Alert::success('Deleted Successfully');
    }

    // public function proposalMachine($value='')
    // {
    //     $hsCode = HsCode::all();
    //     $countries = Country::all();

    //     return  view('proposalMachine', compact('hsCode', 'countries'));
    // }

    // Machine Proposal
    public function addProposalMachine(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required',
            'proposalHsCode_id' => 'required',
            'firstHsCode_id' => 'required',
            // 'hsCode_id' => 'required',
            'unit' => 'required',
            'unitPrice' => 'required',
            'qty' => 'required',
            'machineType_id' => 'required',
            'importPrice' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $qty = $request->importQty;
        $price = $request->importPrice;
        $amount = $request->importAmt;
        if (null == $qty || null == $price) {
            $qty = 0;
            $price = 0;
            $amount = 0;
        }

        if (3 != $request->tableNo) {
            $MEcountry = $request->input('country_id');
            $MEcountry = implode(',', $MEcountry);
        }

        // return response()->json([
        //     'status' => 400,
        //     "country" =>  $request->input('country_id')
        // ]);
        // foreach ($Pcountry as $key => $value) {
        //     ExportCountry::create([
        //         'country_id' => $value,
        //         'user_id' => auth()->user()->id,
        //         'profile_id' => auth()->user()->profile->id
        //     ]);
        // }
        // return response()->json([
        //     'status' => 400,
        //     "country" =>  $MEcountry
        // ]);

        // machine with taxexempted
        if (1 == $request->tableNo) {
            $machine = ApprovedProposalMachine::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'Description' => $request->description,
                'proposalHsCode_id' => $request->proposalHsCode_id,
                'firstHsCode_id' => $request->firstHsCode_id,
                // 'hsCode_id' => $request->hsCode_id,
                'Unit' => $request->unit,
                'UnitPrice' => $request->unitPrice,
                'currency_id' => $request->currency_id,
                'ExchangeRate' => $request->exchangeRate,
                'Qty' => $request->qty,
                'TotalPrice' => $request->totalPrice,
                'countries_id' => $MEcountry,
                'itemType_id' => 1,
                'ImportQty' => $qty,
                'ImportPrice' => $price,
                'ImportAmount' => $amount,
                'IsTaxExempted' => 1,
                'IsTaxExemptedCO' => 1,
                'machineType_id' => $request->machineType_id,
                'IsProposal' => 1,
                'IsActive' => 1,
            ]);

            // if it has previous approved item, save data in application_detail_machines by reregister status
            if (null != $qty && null != $price) {
                // check if exist old approved items by invoice (in reregister state)
                $application_head = ApplicationHead::where('user_id', Auth::user()->id)
                    ->where('applicationType_id', 4)
                    ->where('status_id', null)
                    ->where('reRegisterStatus', 1)
                    ->get();

                $appType = ApplicationType::find(4);
                $section_id = $appType->section_id;

                if (0 == $application_head->count()) {
                    $application_head = ApplicationHead::create([
                        'applicationType_id' => 4,
                        'reRegisterStatus' => 1,
                        'section_id' => $section_id,
                        'InvestorApplyTimes' => 1,
                        'user_id' => Auth::user()->id,
                        'profile_id' => Auth::user()->profile->id,
                        'FinalApplyDate' => now(),
                        // loat kyan htar tii
                        'permitType_id' => 1,
                    ]);
                    $application_head = [$application_head];
                }
                // return response()->json($application_head);

                ApplicationDetailMachine::create([
                    'applicationHead_id' => $application_head[0]->id,
                    'user_id' => Auth::user()->id,
                    'proposal_machine_id' => $machine->id,
                    'status_id' => 1,
                    'ImportQty' => $qty,
                    'ImportPrice' => $price,
                    'ImportAmount' => $amount,
                ]);
            }
        }
        // machine with tax
        elseif (2 == $request->tableNo) {
            $machine = ApprovedProposalMachine::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'Description' => $request->description,
                'proposalHsCode_id' => $request->proposalHsCode_id,
                'firstHsCode_id' => $request->firstHsCode_id,
                // 'hsCode_id' => $request->hsCode_id,
                'Unit' => $request->unit,
                'UnitPrice' => $request->unitPrice,
                'currency_id' => $request->currency_id,
                'ExchangeRate' => $request->exchangeRate,
                'Qty' => $request->qty,
                'TotalPrice' => $request->totalPrice,
                'countries_id' => $MEcountry,
                'itemType_id' => 1,
                'ImportQty' => $qty,
                'ImportPrice' => $price,
                'ImportAmount' => $amount,
                'IsTaxExempted' => 0,
                'IsTaxExemptedCO' => 0,
                'machineType_id' => $request->machineType_id,
                'IsProposal' => 1,
                'IsActive' => 1,
            ]);
            // if it has previous approved item, save data in application_detail_machines by reregister status
            if (null != $qty && null != $price) {
                // check if exist old approved items by invoice (in reregister state)
                $application_head = ApplicationHead::where('user_id', Auth::user()->id)
                    ->where('applicationType_id', 49)
                    ->where('status_id', null)
                    ->where('reRegisterStatus', 1)
                    ->get();

                $appType = ApplicationType::find(49);
                $section_id = $appType->section_id;

                if (0 == $application_head->count()) {
                    $application_head = ApplicationHead::create([
                        'applicationType_id' => 49,
                        'reRegisterStatus' => 1,
                        'section_id' => $section_id,
                        'InvestorApplyTimes' => 1,
                        'user_id' => Auth::user()->id,
                        'profile_id' => Auth::user()->profile->id,
                        'FinalApplyDate' => now(),
                    ]);

                    $application_head = [$application_head];
                }
                ApplicationDetailMachine::create([
                    'applicationHead_id' => $application_head[0]->id,
                    'user_id' => Auth::user()->id,
                    'proposal_machine_id' => $machine->id,
                    'status_id' => 1,
                    'ImportQty' => $qty,
                    'ImportPrice' => $price,
                    'ImportAmount' => $amount,
                ]);
            }
        }
        // local machine
        elseif (3 == $request->tableNo) {
            ApprovedProposalMachine::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'Description' => $request->description,
                'proposalHsCode_id' => $request->proposalHsCode_id,
                'firstHsCode_id' => $request->firstHsCode_id,
                // 'hsCode_id' => $request->hsCode_id,
                'Unit' => $request->unit,
                'UnitPrice' => $request->unitPrice,
                'currency_id' => $request->currency_id,
                'ExchangeRate' => $request->exchangeRate,
                'Qty' => $request->qty,
                'TotalPrice' => $request->totalPrice,
                'countries_id' => 151, // country-Myanmar
                'itemType_id' => 2, // local machine
                'ImportQty' => $qty,
                'ImportPrice' => $price,
                'ImportAmount' => $amount,
                'IsTaxExempted' => 1,
                'IsTaxExemptedCO' => 1,
                'machineType_id' => $request->machineType_id,
                'IsProposal' => 1,
                'IsActive' => 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data inserted successfully',
        ]);
        // return response()->json($application_head);
    }

    public function editProposalMachine(Request $request)
    {
        $machines = ApprovedProposalMachine::find($request->id);

        return response()->json([
            'data' => $machines,
        ]);
    }

    // machine with taxexempted
    public function fetchMachineProposal(Request $request)
    {
        $machines = DB::table('approved_proposal_machines as am')
            // ->join('countries', 'am.country_id', '=', 'countries.id')
            // ->leftjoin('sec_hs_code_gps', 'am.hsCode_id', '=', 'sec_hs_code_gps.id')
            // ->leftjoin('first_hs_code_gps', 'sec_hs_code_gps.firstCode_id', '=', 'first_hs_code_gps.id')
            ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
            ->join('first_hs_code_gps', 'first_hs_code_gps.id', '=', 'am.firstHsCode_id')
            ->join('item_types', 'item_types.id', '=', 'am.itemType_id')
            ->leftjoin('machine_types', 'machine_types.id', '=', 'am.machineType_id')
            ->select('am.*', 'hs_codes.code', 'item_types.name as ItemName', 'hs_codes.id as hscodeId', 'first_hs_code_gps.id as fHsCodeId', 'machine_types.name as machinetype')
            ->where('user_id', Auth::user()->id)
            ->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();
        $countries = Country::all();

        return response()->json([
            'data' => $machines,
            'countries' => $countries,
            'profile' => $profile,
        ]);
    }

    // update proposal machine
    public function updateProposalMachine(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required',
            'proposalHsCode_id' => 'required',
            'firstHsCode_id' => 'required',
            'hsCode_id' => 'required',
            'unit' => 'required',
            'unitPrice' => 'required',
            'qty' => 'required',
            'country_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $qty = $request->importQty;
        $price = $request->importPrice;
        $amount = $request->importAmt;
        if (null == $qty || null == $price) {
            $qty = 0;
            $price = 0;
            $amount = 0;
        }
        $machine = ApprovedProposalMachine::find($request->id);

        if (1 == $machine->IsTaxExempted) { // pre-added machine with invoice tax exempt app id
            $appType_id = 4;
        } else { // pre-added machine with invoice tax app id
            $appType_id = 49;
        }
        $MEcountry = $request->input('country_id');
        $MEcountry = implode(',', $MEcountry);

        if (null != $qty && null != $price) {
            // check if exist old approved items by invoice (in reregister state)
            $application_head = ApplicationHead::where('user_id', Auth::user()->id)
                ->where('applicationType_id', $appType_id)
                ->where('status_id', null)
                ->where('reRegisterStatus', 1)
                ->first();
            // ပထမအကြိမ် add လုပ်တုန်းက သွင်းပြီးတန်ဖိုးကို မထည့်ခဲ့ဘဲနဲ့ ပြန်ပြီး edit တဲ့ state
            if (0 == $machine->ImportQty && 0 == $machine->ImportPrice) {
                if (null == $application_head) {
                    $appType = ApplicationType::find($appType_id);
                    $section_id = $appType->section_id;
                    $application_head = ApplicationHead::create([
                        'applicationType_id' => $appType_id,
                        'reRegisterStatus' => 1,
                        'section_id' => $section_id,
                        'InvestorApplyTimes' => 1,
                        'user_id' => Auth::user()->id,
                        'profile_id' => Auth::user()->profile->id,
                        'FinalApplyDate' => now(),
                    ]);
                }
                ApplicationDetailMachine::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => Auth::user()->id,
                    'proposal_machine_id' => $machine->id,
                    'status_id' => 1,
                    'ImportQty' => $qty,
                    'ImportPrice' => $price,
                    'ImportAmount' => $amount,
                ]);
            } else {
                ApplicationDetailMachine::where('applicationHead_id', $application_head->id)->where('proposal_machine_id', $machine->id)
                    ->update([
                        'ImportQty' => $qty,
                        'ImportPrice' => $price,
                        'ImportAmount' => $amount,
                    ]);
            }
        }
        $machine->update([
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'currency_id' => $request->currency_id,
            'ExchangeRate' => $request->exchangeRate,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'countries_id' => $MEcountry,
            'machineType_id' => $request->machineType_id,
            'ImportQty' => $qty,
            'ImportPrice' => $price,
            'ImportAmount' => $amount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully',
        ]);
    }

    // delete proposal machine
    public function deleteProposalMachine(Request $request)
    {
        // return response()->json($request->all());
        $approved_pm = ApprovedProposalMachine::find($request->id);
        ApplicationDetailMachine::where('proposal_machine_id', $approved_pm->id)->delete();
        $approved_pm->delete();
        // return response()->json($item);

        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully',
        ]);
    }

    public function get_firstHscode(Request $request)
    {
        $firstGps = DB::table('first_hs_code_gps')->wherecode_id($request->code_id)->get();

        return response()->json($firstGps);
    }

    public function get_secHscode(Request $request)
    {
        $secGps = DB::table('sec_hs_code_gps')->where('firstCode_id', $request->code_id)->get();

        return response()->json($secGps);
    }

    // Raw Proposal
    public function addProposalRaw(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required',
            'proposalHsCode_id' => 'required',
            'firstHsCode_id' => 'required',
            // 'hsCode_id' => 'required',
            'unit' => 'required',
            'unitPrice' => 'required',
            'qty' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $qty = $request->importQty;
        $price = $request->importPrice;
        $amount = $request->importAmt;
        if (null == $qty) {
            $qty = 0;
        }
        if (null == $price) {
            $price = 0;
        }
        if (null == $amount) {
            $amount = 0;
        }

        if (1 == $request->tableNo) {
            $Rcountry = $request->input('country_id');
            $Rcountry = implode(',', $Rcountry);
        }

        $wTaxRaw = 1 == $request->isTaxExempt ? $request->wTaxFRaw : null;

        // foreign raw
        if (1 == $request->tableNo) {
            ApprovedProposalRaw::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'Description' => $request->description,
                'proposalHsCode_id' => $request->proposalHsCode_id,
                'firstHsCode_id' => $request->firstHsCode_id,
                // 'hsCode_id' => $request->hsCode_id,
                'Unit' => $request->unit,
                'UnitPrice' => $request->unitPrice,
                'currency_id' => $request->currency_id,
                'ExchangeRate' => $request->exchangeRate,
                'Qty' => $request->qty,
                'TotalPrice' => $request->totalPrice,
                'countries_id' => $Rcountry,
                'itemType_id' => 1,
                'IsTaxExempted' => $request->isTaxExempt,
                'IsTaxExemptedCO' => $request->isTaxExempt,
                'ImportQty' => $qty,
                'ImportPrice' => $price,
                'ImportAmount' => $amount,
                'IsProposal' => 1,
                'IsActive' => 1,
                'total_foreign_wtax_raws' => $wTaxRaw,
            ]);
        }
        // local raw
        elseif (2 == $request->tableNo) {
            ApprovedProposalRaw::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'Description' => $request->description,
                'proposalHsCode_id' => $request->proposalHsCode_id,
                'firstHsCode_id' => $request->firstHsCode_id,
                // 'hsCode_id' => $request->hsCode_id,
                'Unit' => $request->unit,
                'UnitPrice' => $request->unitPrice,
                'currency_id' => $request->currency_id,
                'ExchangeRate' => $request->exchangeRate,
                'Qty' => $request->qty,
                'TotalPrice' => $request->totalPrice,
                'countries_id' => 151, // country-Myanmar
                'itemType_id' => 2, // local
                'IsTaxExempted' => $request->isTaxExempt,
                'IsTaxExemptedCO' => $request->isTaxExempt,
                'ImportQty' => $qty,
                'ImportPrice' => $price,
                'ImportAmount' => $amount,
                'IsProposal' => 1,
                'IsActive' => 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data inserted successfully',
        ]);
    }

    // raws with taxexempted
    public function fetchRaw(Request $request)
    {
        $raws = DB::table('approved_proposal_raws')
            // ->join('countries', 'approved_proposal_raws.country_id', '=', 'countries.id')
            // ->leftjoin('sec_hs_code_gps', 'approved_proposal_raws.hsCode_id', '=', 'sec_hs_code_gps.id')
            // ->leftjoin('first_hs_code_gps', 'sec_hs_code_gps.firstCode_id', '=', 'first_hs_code_gps.id')
            ->join('hs_codes', 'hs_codes.id', '=', 'proposalHsCode_id')
            ->join('first_hs_code_gps', 'first_hs_code_gps.id', '=', 'firstHsCode_id')
            ->join('item_types', 'item_types.id', '=', 'approved_proposal_raws.itemType_id')
            ->select('approved_proposal_raws.*', 'item_types.name as ItemName', 'hs_codes.id as hscodeId', 'first_hs_code_gps.id as fHsCodeId', 'hs_codes.code')
            ->where('user_id', Auth::user()->id)
            ->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();
        $countries = Country::all();

        return response()->json([
            'data' => $raws,
            'countries' => $countries,
            'profile' => $profile,
        ]);
    }

    public function editProposalRaw(Request $request)
    {
        $raws = ApprovedProposalRaw::find($request->id);

        return response()->json([
            'data' => $raws,
        ]);
    }

    // update proposal raw
    public function updateProposalRaw(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required',
            'proposalHsCode_id' => 'required',
            'firstHsCode_id' => 'required',
            'hsCode_id' => 'required',
            'unit' => 'required',
            'unitPrice' => 'required',
            'qty' => 'required',
            'country_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $qty = $request->importQty;
        $price = $request->importPrice;
        $amount = $request->importAmt;
        if (null == $qty) {
            $qty = 0;
        }
        if (null == $price) {
            $price = 0;
        }
        if (null == $amount) {
            $amount = 0;
        }

        $Rcountry = $request->input('country_id');
        $Rcountry = implode(',', $Rcountry);

        $raw = ApprovedProposalRaw::find($request->id);
        $raw->update([
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'currency_id' => $request->currency_id,
            'ExchangeRate' => $request->exchangeRate,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'countries_id' => $Rcountry,
            'IsTaxExempted' => $request->isTaxExempt,
            'IsTaxExemptedCO' => $request->isTaxExempt,
            'ImportQty' => $qty,
            'ImportPrice' => $price,
            'ImportAmount' => $amount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully',
        ]);
    }

    // delete proposal raw
    public function deleteProposalRaw(Request $request)
    {
        ApprovedProposalRaw::where('id', $request->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully',
        ]);
    }

    // Add Proposal Product and Service
    public function addProposalProduct(Request $request)
    {
        // return $request->all();
        // $validator = Validator::make($request->all(), [
        //     'Description' => 'required',
        //     'proposalHsCode_id' => 'required',
        //     'Brand' => 'required',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'status' => 400,
        //         'errors' => $validator->errors()->all(),
        //     ]);
        // }
        $validator = Validator::make($request->all(), [
            'Description' => 'required',
            'proposalHsCode_id' => 'required',
            'Brand' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => $validator->errors()->all(),
            ]);
        }

        $product = SpecificProduct::create([
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
            'Description' => $request->Description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'Brand' => $request->Brand,
            'Remark' => $request->Remark,
            'IsProposal' => 1,
            'IsActive' => 1,
            'product_type' => $request->product_type,
        ]);

        for ($i = 0; $i < 10; $i++) {
            $y = $i;
            $year = ++$y;
            YearlyProduct::create([
                'user_id' => Auth::user()->id,
                'profile_id' => Auth::user()->profile->id,
                'product_id' => $product->id,
                'quantity' => $request->qty[$i],
                'unit' => $request->unit[$i],
                'price' => $request->price[$i],
                'currency_id' => $request->currency,
                'total' => $request->total[$i],
                'year' => $year,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data inserted successfully',
        ]);
    }

    // Fetch Products And Services
    public function fetchProduct(Request $request)
    {
        $products = SpecificProduct::where('user_id', Auth::user()->id)->with('hscode')->get();
        $yearly_products = YearlyProduct::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'products' => $products,
            'yearly_products' => $yearly_products,
        ]);
    }

    // Call Edit Modal With Data
    public function editProposalProduct(Request $request)
    {
        $product = SpecificProduct::find($request->id);
        $yearly_products = YearlyProduct::where('product_id', $request->id)->get();

        return response()->json([
            'product' => $product,
            'yearly_products' => $yearly_products,
        ]);
    }

    // Update Proposal Product and Service
    public function updateProposalProduct(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'Description' => 'required',
        //     'proposalHsCode_id' => 'required',
        //     'Brand' => 'required',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'status' => 400,
        //         'errors' => $validator->errors()->all(),
        //     ]);
        // }

        $product = SpecificProduct::find($request->product_id);

        $product->update([
            'Description' => $request->Description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'Brand' => $request->Brand,
            'Remark' => $request->Remark,
        ]);

        $yearly_products = YearlyProduct::where('product_id', $product->id)->get();

        foreach ($yearly_products as $key => $value) {
            $value->update([
                'quantity' => $request->qty[$key],
                'unit' => $request->unit[$key],
                'price' => $request->price[$key],
                'total' => $request->total[$key],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully',
        ]);
    }

    // Delete Proposal Product and Service
    public function deleteProposalProduct(Request $request)
    {
        SpecificProduct::where('id', $request->id)->delete();
        $yearly_products = YearlyProduct::where('product_id', $request->id)->get();

        foreach ($yearly_products as $key => $value) {
            $value->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully',
        ]);
    }

    public function createActualProduct()
    {
        return ActualProduct::create(array_merge(request()->validate([
            'desc' => 'required|string',
            'unit' => 'required|string',
            'brand' => 'required|string',
            'qty' => 'required|integer|min:1',
            'total' => 'required|integer|min:1',
            'export_type' => 'required|in:local,foreign',
            'hs_code_id' => 'required|exists:hs_codes,id',
            'currency_id' => 'required|exists:currencies,id',
        ]), [
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
        ]));
    }

    public function getActualProducts()
    {
        return ActualProduct::where('profile_id', Auth::user()->profile->id)
            ->when(request('export_type'), function ($query, $export_type) {
                $query->where('export_type', $export_type);
            })
            ->with(['hs_code', 'currency'])
            ->get();
    }

    public function getActualProduct(ActualProduct $id)
    {
        if ($id->profile_id === Auth::user()->profile->id) {
            return $id;
        }
    }

    public function updateActualProduct(ActualProduct $id)
    {
        $id->update(request()->validate([
            'desc' => 'required|string',
            'unit' => 'required|string',
            'brand' => 'required|string',
            'qty' => 'required|integer|min:1',
            'total' => 'required|integer|min:1',
            'hs_code_id' => 'required|exists:hs_codes,id',
        ]));

        return $id;
    }

    public function deleteActualProduct(ActualProduct $id)
    {
        if ($id->profile_id === Auth::user()->profile->id) {
            return $id->delete();
        }
    }

    public function validateActualService()
    {
        return request()->validate([
            'desc' => 'required',
            'unit' => 'required',
            'qty' => 'required|integer|min:1',
            'total' => 'required|numeric|min:1',
            'export_type' => 'required|in:local,foreign',
            'currency_id' => 'required|exists:currencies,id',
        ]);
    }

    public function createActualService()
    {
        $validated = $this->validateActualService();

        debug($validated);

        return ActualService::create([
            ...$validated,
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
        ]);
    }

    public function getActualServices()
    {
        return ActualService::where('profile_id', Auth::user()->profile->id)
            ->when(request('export_type'), function ($query, $export_type) {
                $query->where('export_type', $export_type);
            })
            ->with(['currency'])
            ->get();
    }

    public function getActualService(ActualService $id)
    {
        if ($id->profile_id === Auth::user()->profile->id) {
            return $id;
        }
    }

    public function updateActualService(ActualService $id)
    {
        $id->update($this->validateActualService());

        return $id;
    }

    public function deleteActualService(ActualService $id)
    {
        if ($id->profile_id === Auth::user()->profile->id) {
            return $id->delete();
        }
    }

    public function addInvPeriod(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'investmentStartDate' => 'required',
            'investmentEndDate' => 'required',
            'invYear' => 'required',
            'invMonth' => 'required',
            'invDay' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        ProposalInvPeriod::create([
            'user_id' => Auth::user()->id,
            'InvestmentStartDate' => $request->investmentStartDate,
            'InvestmentEndDate' => $request->investmentEndDate,
            'InvYear' => $request->invYear,
            'InvMonth' => $request->invMonth,
            'InvDay' => $request->invDay,
            'profile_id' => Auth::user()->profile->id,
        ]);

        return response()->json([
            'message' => 'Data added successfully.',
        ]);
    }

    public function fetchInvPeriod($value = '')
    {
        $period = ProposalInvPeriod::where('user_id', Auth::user()->id)->get();
        $profile = Profile::where('user_id', Auth::user()->id)->get();

        return response()->json([
            'data' => $period,
            'profile' => $profile,
        ]);
    }

    public function deleteInvPeriod(Request $request)
    {
        ProposalInvPeriod::where('id', $request->id)->delete();

        return response()->json([
            'message' => 'Data deleted successfully.',
        ]);
    }
}
