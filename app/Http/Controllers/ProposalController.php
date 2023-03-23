<?php

namespace App\Http\Controllers;

use App\Models\ActualProduct;
use App\Models\ActualService;
use App\Models\ApplicationDetailMachine;
use App\Models\ApplicationHead;
use App\Models\ApplicationType;
use App\Models\ApprovedProposalMachine;
use App\Models\Country;
use App\Models\HsCode;
use App\Models\LabourIncreaseOpening;
use App\Models\Position;
use App\Models\Profile;
use App\Models\ProposalEmployee;
use App\Models\ProposalInvPeriod;
use App\Models\QtyAmend;
use App\Models\SpecificProduct;
use App\Models\YearlyProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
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
        $request->validate([
            'position' => [
                'required',
                'exists:positions,id',
                function ($attribute, $value, $fail) {
                    profile()->proposal_employees()->whereIn('position_id', collect($value)->reject(request('id')))->exists()
                    && $fail('Position already exist');
                },
            ],
            'Qty.*' => 'required|integer',
            'Amount.*' => 'required|numeric',
            'Currency.*' => 'required|exists:currencies,id',
            'PermitList.*' => 'required|integer',
            'IncreaseList.*' => 'required|integer',
        ]);

        $labourType_id = 2;
        for ($i = 1; $i <= 2; $i++) {
            profile()->proposal_employees()->updateOrCreate([
                'position_id' => $request->id ?? $request->position,
                'labourType_id' => $labourType_id,
            ], [
                'position_id' => $request->position,
                'user_id' => Auth::user()->id,
                'currency_id' => $request->Currency[$i],
                'quantity' => $request->Qty[$i],
                'amount' => $request->Amount[$i],
                'PermittedList' => $request->PermitList[$i],
            ]);

            profile()->proposal_labour_inc()->updateOrCreate([
                'position_id' => $request->id ?? $request->position,
                'labourType_id' => $labourType_id,
            ], [
                'position_id' => $request->position,
                'user_id' => Auth::user()->id,
                'quantity' => $request->IncreaseList[$i],
                'finish' => 'yes',
            ]);

            $labourType_id--;
        }

        return response()->json([
            'status' => 200,
            'message' => 'Success',
        ]);
    }

    public function getEmployee(Position $position) {
        return $position->load([
            'employee_local',
            'employee_foreign',
            'employee_inc_local',
            'employee_inc_foreign',
        ]);
    }

    public function fetchEmployee()
    {
        $positions = Position::has('employee')->with([
            'employee_local' => fn ($q) => $q->where('profile_id', profile()->id),
            'employee_foreign' => fn ($q) => $q->where('profile_id', profile()->id),
            'employee_inc_local' => fn ($q) => $q->where('profile_id', profile()->id),
            'employee_inc_foreign' => fn ($q) => $q->where('profile_id', profile()->id),
        ])->get()->filter(fn ($p) => collect([
            'employee_local',
            'employee_foreign',
            'employee_inc_local',
            'employee_inc_foreign',
        ])->every(fn ($k) => $p->$k));

        $map = function ($k) {
            $sum = fn ($o, $k, $c) => $o->$k()->sum($c);

            $proposal = $sum(profile()->proposal_employees(), $k, 'quantity');
            $permitted = $sum(profile()->proposal_employees(), $k, 'PermittedList');
            $increased = $sum(profile()->proposal_labour_inc(), $k, 'quantity');
            $total = $proposal + $increased;
            $balance = $total - $permitted;

            return compact('proposal', 'permitted', 'increased', 'total', 'balance');
        };

        return response()->json([
            'positions' => [...$positions],
            'local' => $map('local'),
            'foreign' => $map('foreign'),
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
    public function _addProposalMachine(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required',
            'proposalHsCode_id' => 'required',
            // 'firstHsCode_id' => 'required',
            // 'hsCode_id' => 'required',
            'unit' => 'required',
            'unitPrice' => 'required',
            'qty' => 'required',
            'machineType_id' => 'required',
            'country_id' => Rule::requiredIf($request->tableNo != 3),
            'exchangeRate' => Rule::requiredIf($request->currency_id == 2),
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
            $a = ApprovedProposalMachine::create([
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

    public function getQtyQmends($id)
    {
        return QtyAmend::where('item_id', $id)->orderBy('time')->get();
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

    // Add Proposal Product and Service
    public function addProposalProduct(Request $request)
    {
        $product_types = ['product_foreign', 'product_local'];
        $is_product = array_search($request->product_type, $product_types) !== false;
        $rules = [
            'Description' => 'required',
            'type' => 'required',
            'proposalHsCode_id' => 'required',
        ];
        if ($is_product) {
            $rules['Brand'] = 'required';
        }

        $request->validate($rules);

        $product = SpecificProduct::create([
            'user_id' => Auth::user()->id,
            'profile_id' => Auth::user()->profile->id,
            'type' => $request->type,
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
                'proposalHsCode_id' => $request->proposalHsCode_id,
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
        $yearly_products = YearlyProduct::where('user_id', Auth::user()->id)->with('hscode')->get();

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
        $product = SpecificProduct::find($request->product_id);
        $rules = [
            'Description' => 'required',
            'type' => 'required',
        ];
        if ($product->product_type == 'product_foreign' || $product->product_type == 'product_local') {
            $rules['Brand'] = 'required';
            $rules['proposalHsCode_id'] = 'required';
        } elseif ($product->product_type == 'service_foreign' || $product->product_type == 'service_local') {
            $rules['proposalHsCode_id'] = 'required';
        }

        $request->validate($rules);

        $product->update([
            'type' => $request->type,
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
            'total' => 'required|numeric|min:1',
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
            'total' => 'required|numeric|min:1',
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
            'hs_code_id' => 'required|exists:hs_codes,id',
            'currency_id' => 'required|exists:currencies,id',
            'remark' => '',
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
            ->with(['hs_code', 'currency'])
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
            'investmentStartDate' => 'required|date',
            'investmentEndDate' => 'required|date|after_or_equal:investmentStartDate',
            'investmentType' => [
                Rule::in(range(0, 3)),
                Rule::when(
                    fn ($input) => collect([
                        0, // မူလ
                        1, // ပထမအကြိမ်
                        2, // ဒုတိယအကြိမ်
                    ])->contains($input->investmentType),
                    Rule::unique(ProposalInvPeriod::class, 'ApplyTimes')->where('user_id', Auth::user()->id)
                        ->whereNot('id', $request->id)
                ),
            ],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        ProposalInvPeriod::updateOrCreate(['id' => $request->id], [
            'user_id' => Auth::user()->id,
            'ApplyTimes' => $request->input('investmentType'),
            'InvestmentStartDate' => $request->investmentStartDate,
            'InvestmentEndDate' => $request->investmentEndDate,
            'InvYear' => $request->invYear,
            'InvMonth' => $request->invMonth,
            'InvDay' => $request->invDay,
            'profile_id' => Auth::user()->profile->id,
        ]);

        return response()->json([
            'message' => 'Data '.($request->id ? 'Updated' : 'Added').' successfully.',
        ]);
    }

    public function getindiinvestperiod(ProposalInvPeriod $investperiod)
    {
        return $investperiod;
    }

    public function fetchInvPeriod($value = '')
    {
        $period = ProposalInvPeriod::where('user_id', Auth::user()->id)->orderBy('ApplyTimes')->get();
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
