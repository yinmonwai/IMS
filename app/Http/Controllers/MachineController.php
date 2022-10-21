<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApprovedProposalMachine;
use App\Models\HsCode;
use App\Models\ProposalMachineEditHistory;
use App\Models\Country;
use App\Models\ApplicationHead;
use App\Models\Profile;
use App\Models\ApplicationType;
use App\Models\ItemAttach;
use App\Models\ApplyItemData;
use App\Models\ApplicationDetailMachine;
use App\Models\ReexportItem;
use App\Models\ApplicationDetailReturnMachine;
use App\Models\ApplicationDetailReturnRaw;
use App\Models\ApplicationDetailReexportMachine;
use App\Models\ApplicationDetailReturnAndRepair;
use App\Models\Invoice;
use App\Models\ProposalAmount;
use Carbon\Carbon;
use Auth;
use DB;
use Alert;
use App\Models\ApplicationDetailDrawbackTI;
use App\Models\DrawbackTIExport;
use App\Models\MachineType;
use Illuminate\Support\Str;
use File;
use DataTables;
use Illuminate\Support\Facades\Validator;
use App\Models\MicApproveLetter;
use App\Models\MICInformation;
use App\Traits\AppHeadTrait;

class MachineController extends Controller
{
    use AppHeadTrait;
    public function applyMachineTaxException($value='')
    {       
        $hsCode = HsCode::all();
        $countries = Country::all();
        $appType_id = 3;

        return view('machine.applyMachineTaxException', compact('hsCode', 'countries', 'appType_id'));
    }

    // fetch machine
    public function fetchMachine(Request $request)
    {                
        $machines = DB::table('approved_proposal_machines')
                        ->join('countries', 'approved_proposal_machines.country_id', '=', 'countries.id')
                        ->leftjoin('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'approved_proposal_machines.hsCode_id')
                        ->join('hs_codes', 'hs_codes.id', '=', 'approved_proposal_machines.proposalHsCode_id')
                        ->select('approved_proposal_machines.*', 'countries.CountryName', 'approved_proposal_machines.proposalHsCode_id as proposalCode', 'sec_hs_code_gps.code as HsCode', 'hs_codes.code as PHSCode')
                        ->where('user_id', Auth::user()->id)
                        ->where('itemType_id', '=', 1)
                        ->where('IsTaxExempted', '=', 1)
                        ->get();

        if($request->ajax())
        {
            $data = $machines;
            return DataTables::of($data)
                            ->addIndexColumn()
                            ->addColumn('action', function($row){
                                $actionBtn = '<a href="javascript:void(0)" class="btn-edit btn btn-warning btn-sm" data-table_id="1"><i class="fas fa-edit"></i></a> '; // table_id used for displaying table correspondin with machineType and Istaxexempted
                                return $actionBtn;
                            })
                            ->rawColumns(['action'])
                            ->make(true);
        }                              
    }

    // update proposal machine with description, hscode
    public function updateMachineForm6(Request $request)
    {
        $validator = Validator::make($request->all(), [
           'description' => 'required',
           'proposalHsCode_id' => 'required',
           'firstHsCode_id' => 'required',
           'hsCode_id' => 'required',
           'machineType_id' => 'required',
       ]);

       if ($validator->fails()) {
           return response()->json([
               'status' => 400,
               'errors' => $validator->errors()->all(),
           ]);
       }

        $machine = ApprovedProposalMachine::find($request->id);

        if($request->IsChanged == 'option1'){
            // save old proposal data in history table
            $editHistory = ProposalMachineEditHistory::where('machine_id', $request->id)->count();
            if($editHistory == 0){
                ProposalMachineEditHistory::create([
                    'machine_id' => $machine->id,
                    'Description' => $machine->Description,
                    'hsCode_id' => $machine->proposalHsCode_id,
                    'Unit' => $machine->Unit,
                    'UnitPrice' => $machine->UnitPrice,
                    'currency_id' => $machine->currency_id,
                    'Qty' => $machine->Qty,
                    'country_id' => $machine->country_id,
                    'itemType_id' => $machine->itemType_id,
                    'IsTaxExempted' => $machine->IsTaxExempted,
                    'machineType_id' => $machine->machineType_id,
                ]);
            }           
        }

        // machine with taxexempted
        if($request->tableNo == 1){

            $machine->update([
                    'Description' => $request->description,
                    'proposalHsCode_id' => $request->proposalHsCode_id,
                    'firstHsCode_id' => $request->firstHsCode_id,
                    'hsCode_id' => $request->hsCode_id,
                    'machineType_id' => $request->machineType_id,
                    'Unit' => $request->unit,
                    'UnitPrice' => $request->unitPrice,
                    'Qty' => $request->qty,
                    'TotalPrice' => $request->totalPrice,
                    'country_id' => $request->country_id,
                    'IsTaxExemptedCO' => 1,
                    'IsProposal' => 1,
                    'IsActive' => 1,
            ]);
        }

        // building machine with taxexempted
        // else if($request->tableNo == 2){

        //     $machine->update([
        //             'Description' => $request->description,
        //             'proposalHsCode_id' => $request->proposalHsCode_id,
        //             'firstHsCode_id' => $request->firstHsCode_id,
        //             'hsCode_id' => $request->hsCode_id,
        //             'Unit' => $request->unit,
        //             'UnitPrice' => $request->unitPrice,
        //             'Qty' => $request->qty,
        //             'TotalPrice' => $request->totalPrice,
        //             'country_id' => $request->country_id,
        //             'IsTaxExemptedCO' => 1,
        //             'IsProposal' => 1,
        //             'IsActive' => 1,
        //     ]);
        // }
               
        return response()->json([
                'success' => true,
                'message' => 'Data updated successfully'
            ]);
    }

    public function applyMachineForm6(Request $request)
    {
        $user_id = Auth::user()->id;

        $subject = 'စက်ပစ္စည်းများအား အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် ပုံစံ(၆) ဖြင့် တင်ပြလာခြင်းကိစ္စ';

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $rId = $this->referenceIdGenerate();     
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType,$profile);
        $profile = Profile::where('user_id', $user_id)->first();
        $rId = $this->referenceIdGenerate();

        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);  

        // to edit
        $machines = DB::table('approved_proposal_machines')
                        ->where('user_id', Auth::user()->id)
                        ->where('itemType_id', 1)
                        ->where('IsTaxExempted', 1)
                        ->update([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                        ]);
        // company application letter
        $att1 = NULL;
        $comAppLetterFileSize = NULL;
        if($request->file('comAppLetter')){
            $comAppLetter = $request->file('comAppLetter');
            $comAppLetter = $this->storeAttachments($comAppLetter);
            $comAppLetterFileSize = $comAppLetter->fileSize;
            $att1 = $comAppLetter->attachPath;
        }
        $this->createAttach($att1,$comAppLetterFileSize,6,$application_head->id);

        $att2 = NULL;
        $form6FileSize = NULL;
        if($request->file('form6')){
            $form6 = $request->file('form6');
            $form6 = $this->storeAttachments($form6);
            $form6FileSize = $form6->fileSize;
            $att2 = $form6->attachPath;
        }
        $this->createAttach($att2,$form6FileSize,28,$application_head->id);
        
        Alert::success('Congrats', 'You\'ve Successfully Applied.');

        return redirect()->route('home');
    }

    // machine invoice (tax exempted)
    public function applyMachineWithInvoice()
    {       
        $application_type = 4;

        $machineItems = DB::table('approved_proposal_machines as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('sec_hs_code_gps.code', 'am.*', 'ah.ApprovedLetterNo')
                    ->where('am.user_id', Auth::user()->id)
                    ->where('am.IsTaxExempted', '=', 1)
                    ->where('am.itemType_id', '=', 1)
                    ->where('am.machineType_id', '=', 1)
                    ->where('am.IsActive', '!=', 0)
                    ->get();

        $buildingItems = DB::table('approved_proposal_machines as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('sec_hs_code_gps.code', 'am.*', 'ah.ApprovedLetterNo')
                    ->where('am.user_id', Auth::user()->id)
                    ->where('am.IsTaxExempted', '=', 1)
                    ->where('am.itemType_id', '=', 1)
                    ->where('am.machineType_id', '=', 2)
                    ->where('am.IsActive', '!=', 0)
                    ->get();

        return view('machine.applyMachineInvoice', compact('machineItems', 'buildingItems', 'application_type'));
    }

    // machine invoice (tax)
    public function applyMachineWithInvoiceTax()
    {       
        $application_type = 49;
        $machineItems = DB::table('approved_proposal_machines as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('sec_hs_code_gps.code', 'am.*', 'ah.ApprovedLetterNo')
                    ->where('am.user_id', Auth::user()->id)
                    ->where('am.IsTaxExempted', '=', 0)
                    ->where('am.itemType_id', '=', 1)
                    ->where('am.machineType_id', '=', 1)
                    ->where('am.IsActive', '!=', 0)
                    ->get();

        $buildingItems = DB::table('approved_proposal_machines as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('sec_hs_code_gps.code', 'am.*', 'ah.ApprovedLetterNo')
                    ->where('am.user_id', Auth::user()->id)
                    ->where('am.IsTaxExempted', '=', 0)
                    ->where('am.itemType_id', '=', 1)
                    ->where('am.machineType_id', '=', 2)
                    ->where('am.IsActive', '!=', 0)
                    ->get();

        return view('machine.applyMachineInvoice', compact('machineItems', 'buildingItems', 'application_type'));
    }
    // submit machine invoice (tax exempted)
    public function submitMachineInvoice(Request $request)
    {
        $user_id = Auth::user()->id;
        if($request->appType_id == 4){
            $machines = ApprovedProposalMachine::where('user_id', $user_id)
                            ->where('IsTaxExempted', '=', 1)
                            ->where('itemType_id', '=', 1)
                            ->where('IsActive', '!=', 0)
                            ->get();
            $redirectRoute = 'applyMachineWithInvoice';
        }else{
            $machines = ApprovedProposalMachine::where('user_id', $user_id)
                            ->where('IsTaxExempted', '=', 0)
                            ->where('itemType_id', '=', 1)
                            ->where('IsActive', '!=', 0)
                            ->get();
            $redirectRoute = 'applyMachineWithInvoiceTax';
        }
        $total = 0;
        $importTotal = 0;
        $balanceTotal = 0;
        $invoiceTotal = 0;
        $returnedTotal = 0;
        // import total
        foreach ($machines as $machine) {
            if($request->has('checkbox'.$machine->id)){
                $importTotal += $request->qty[$machine->id] * $request->unitPrice[$machine->id];                
            }
        }

        // check if reregistered invoice amount
        // $reregistered = DB::table('approved_proposal_machines')
        //                 ->select(DB::raw('SUM(ImportAmount) as amount'))
        //                 ->where('user_id', $user_id)
        //                 ->where('IsTaxExempted', '=', 1)
        //                 ->where('itemType_id', '=', 1)
        //                 ->where('IsActive', '!=', 0)
        //                 ->get();
        // $reregisteredTotal = $reregistered[0]->amount;

        // invoice total (from previous apply machine)
        // ခွင့်ပြုပြီး/ လျှောက်ထားဆဲ/ reregistered amount
        $invoice = DB::table('application_detail_machines as ad')
                            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                            ->join('approved_proposal_machines as am', 'am.id', 'ad.proposal_machine_id')
                            ->select(DB::raw('SUM(ad.ImportAmount) as total'))
                            ->where('ad.user_id', '=', $user_id)
                            ->where(function($query){
                                $query->where('ah.status_id', '!=', 8)
                                      ->orWhere('ah.reRegisterStatus', 1);
                            })
                            ->where('am.IsActive', '!=', 0)
                            ->get();
        $invoiceTotal = $invoice[0]->total;
        
        // ပြန်အပ်ပြီး
        $returnMachines = DB::table('application_detail_return_machines as ar')
                            ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                            ->join('approved_proposal_machines as am', 'am.id', 'ar.proposal_machine_id')
                            ->where('ah.status_id', 9)
                            ->select(DB::raw('SUM(ReturnAmount) as total'))
                            ->where('ar.user_id', '=', $user_id)
                            ->where('am.IsActive', '!=', 0)
                            ->get();
        $returnedTotal = $returnMachines[0]->total;
        
        //dd($returnedTotal);
        // substract return amount from appproved invoice amount
        $balanceTotal = $invoiceTotal - $returnedTotal;
        //dd($balanceTotal);

        // current applying amount + approved amount
        $total = $importTotal+$balanceTotal;

        $proposaltotal = ProposalAmount::where('user_id', $user_id)
                                ->where('Year', 0)
                                ->first();
        if($request->appType_id == 4){ // tax exempt
            $proposaltotal = $proposaltotal->TaxExemptedMachine;
        }else{ // tax
            $proposaltotal = $proposaltotal->TaxMachine;
        }        
        $total = (float) $total;
        
        if(abs($total) > abs($proposaltotal)){           
            return redirect($redirectRoute)->with('error', 'Your Imported total amount must not be greater than total amount in Proposal!');
        }
        else{
            if($request->appType_id == 4){
                $subject = 'စက်ပစ္စည်းများအား အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် တင်ပြလာခြင်း';
            }else{
                $subject = 'စက်ပစ္စည်းများအား အခွန်ပေးဆောင်၍ တင်သွင်းခွင့်ပြုပါရန် တင်ပြလာခြင်း';
            }
            $profile = Profile::where('user_id', Auth::user()->id)->first();
            $rId = $this->referenceIdGenerate();     
            $appType = ApplicationType::find($request->appType_id);
            $section_id = $appType->section_id;

            $permitType_id = $this->permitTypeGenerate($appType,$profile);
            $profile = Profile::where('user_id', $user_id)->first();

            $application_head = ApplicationHead::create([
                'applicationType_id' => $request->appType_id,
                'section_id' => $section_id,
                'status_id' => 1,
                'InvestorApplyTimes' => 1,
                'permitType_id'=>$permitType_id,
                'ReferenceID' => (string)$rId,
                'user_id' => $user_id,
                'profile_id' => $profile->id,
                'subject' => $subject,
                'FirstApplyDate' => now(),
                'FinalApplyDate' => now(),
            ]);  

            foreach ($machines as $machine) {
                if($request->has('checkbox'.$machine->id)){
                    ApplicationDetailMachine::create([
                        'applicationHead_id' => $application_head->id,
                        'user_id' => $user_id,
                        'proposal_machine_id' => $machine->id,
                        'status_id' => 1,
                        'ImportQty' => $request->qty[$machine->id],
                        'ImportPrice' => $request->unitPrice[$machine->id],
                        'ImportAmount' => $request->qty[$machine->id] * $request->unitPrice[$machine->id],
                        'LetterNo' => $request->letterNo[$machine->id],
                        'InvoiceNo' => $request->invoiceId[$machine->id],
                        'SerialNo' => $request->serialNo[$machine->id],
                    ]);
                }
            }        
            // Save approve letter and attach
            if($request->hasfile('permit')){
                $FilePath=$request->file('permit');
           
                for ($i=0; $i < sizeof($FilePath); $i++) {
                    // permit attach
                    $permit = $FilePath[$i];
                    $upload_path = public_path() . '/item_attach/';
                    $name = Str::random(40) . 'permit' . time() . '.' . $permit->getClientOriginalExtension();
                    $permit->move($upload_path, $name);
                    $permitAttach = '/item_attach/' . $name;

                    $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3) . ' MB';

                    MicApproveLetter::create([
                        'applicationHead_id' => $application_head->id,
                        'LetterNo' => $request->permitNo[$i],
                        'LetterDate' => $request->permitDate[$i],
                        'LetterAttach' => $permitAttach,
                        'LetterFileSize' => $permitSize,
                    ]);
                }                 
            }                
            // Save invoice,sale contract and attach
            if($request->hasfile('invoice')){
                $FilePath=$request->file('invoice');
           
                for ($i=0; $i < sizeof($FilePath); $i++) {
                    // invoice attach
                    $invoice = $FilePath[$i];
                    $upload_path = public_path() . '/item_attach/';
                    $name = Str::random(40) . 'invoice' . time() . '.' . $invoice->getClientOriginalExtension();
                    $invoice->move($upload_path, $name);
                    $invoiceAttach = '/item_attach/' . $name;

                    $invoiceSize = number_format(File::size(public_path($invoiceAttach)) / 1048576, 3) . ' MB';

                    // sale contract attach
                    $saleContract = $request->saleContract[$i];
                    $upload_path = public_path() . '/item_attach/';
                    $name = Str::random(40) . 'SaleContract' . time() . '.' . $saleContract->getClientOriginalExtension();
                    $saleContract->move($upload_path, $name);
                    $saleContractAttach = '/item_attach/' . $name;

                    $saleContractSize = number_format(File::size(public_path($saleContractAttach)) / 1048576, 3) . ' MB';

                    Invoice::create([
                        'applicationHead_id' => $application_head->id,
                        'user_id' => Auth::user()->id,
                        'InvoiceNo' => $request->invoiceNo[$i],
                        'InvoiceDate' => $request->invoiceDate[$i],
                        'Amount' => $request->amount[$i],
                        'TermOfPayment' => $request->termOfPayment[$i],
                        'InvoiceAttach' => $invoiceAttach,
                        'InvoiceFileSize' => $invoiceSize,
                        'SaleContractAttach' => $saleContractAttach,
                        'SaleContractFileSize' => $saleContractSize,
                    ]);
                }                 
            }
            // Recommendation (additional attach)
            if($request->hasfile('addatt')){

                $i = 0;
                $Description=$request->addDesc;

                $FilePath=$request->file('addatt');

                if ($FilePath) {
                    foreach ($FilePath as $file) {
                        if ($file) {
                            $upload_path =public_path().'/item_attach/';
                            $filename = Str::random(40) . 'recommendation' . time() .'.' .$file->getClientOriginalExtension();
                            $name = '/item_attach/'.$filename;
                            $file->move($upload_path, $filename);
                            $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                            ItemAttach::create([
                                'applicationHead_id' => $application_head->id,
                                'status_id' => 1,
                                'path' => $name,
                                'attach_description_id' => 4,
                                'FileSize' => $fileSize,
                            ]);
                            $i++;
                        }
                    }
                }                  
            } 
            // Other approve letter (additional attach)
            if($request->hasfile('otheratt')){
                $i = 0;
                $Description=$request->addDesc;

                $FilePath=$request->file('otheratt');

                if ($FilePath) {
                    foreach ($FilePath as $file) {
                        if ($file) {
                            $upload_path =public_path().'/item_attach/';
                            $filename = Str::random(40) . 'OtherApproveLetter' . time() .'.' .$file->getClientOriginalExtension();
                            $name = '/item_attach/'.$filename;
                            $file->move($upload_path, $filename);
                            $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                            ItemAttach::create([
                                'applicationHead_id' => $application_head->id,
                                'status_id' => 1,
                                'path' => $name,
                                'attach_description_id' => 75,
                                'FileSize' => $fileSize,
                            ]);
                            $i++;
                        }
                    }
                }                  
            }    
            $att1 = NULL;
            $coverLetterFileSize = NULL;
            if($request->file('coverLetter')){
                $coverLetter = $request->file('coverLetter');
                $coverLetter = $this->storeAttachments($coverLetter);
                $coverLetterFileSize = $coverLetter->fileSize;
                $att1 = $coverLetter->attachPath;
            }
            $this->createAttach($att1,$coverLetterFileSize,6,$application_head->id);                          
            Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');
            return redirect()->route('home');
        }

    }

    // Export
    // Reexport machines(Tax exempt/tax)
    public function applyReexportMachine()
    {
        $application_type = 12;
        $machines = DB::table('application_detail_machines as ad')
                    ->join('approved_proposal_machines as am', 'am.id', '=', 'ad.proposal_machine_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
                    ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                    ->select('ad.*', 'sec_hs_code_gps.code', 'am.Description', 'am.Qty', 'ah.ApprovedDate', 'am.UnitPrice', 'ah.ApprovedLetterNo')
                    ->where('am.user_id', '=', Auth::user()->id)
                    ->where('am.itemType_id', '=', 1)
                    ->where('am.IsActive', '!=', 0)
                    ->where(function($query){
                        $query->where('ah.status_id', 9)
                              ->orWhere('ah.reRegisterStatus', '=', 1); // reregister
                    })->get();      
        return view('export.applyMachineReexport', compact('machines', 'application_type'));
    }

    // submit reexport machine (tax exempt/ tax)
    public function submitReexportMachine(Request $request)
    {
        $user_id = Auth::user()->id;
        $type = $request->appType_id;
        $machines = DB::table('application_detail_machines as ad')
                ->join('approved_proposal_machines as am', 'am.id', '=', 'ad.proposal_machine_id')
                ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                ->select('ad.*')            
                ->where('ad.user_id', '=', $user_id)
                ->where('am.itemType_id', '=', 1)
                ->where('am.IsActive', '!=', 0)
                ->where(function($query){
                    $query->where('ah.status_id', 9)
                          ->orWhere('ah.reRegisterStatus', '=', 1);
                })->get();
        
        $subject = 'ခွင့်ပြုပြီးစက်ပစ္စည်းများ ပြည်ပသို့ ပြန်လည်တင်ပို့ခွင့်ပြုပါရန် တင်ပြလာခြင်း';    
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $rId = $this->referenceIdGenerate();     
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType,$profile);
        $profile = Profile::where('user_id', $user_id)->first();
        $rId = $this->referenceIdGenerate();

        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);
        // Save reexport data
        foreach ($machines as $machine) {
            if($request->has('checkbox'.$machine->id)){
                $reexportAmt = $request->reexportQty[$machine->id] * $request->reexportPrice[$machine->id];
                ApplicationDetailReexportMachine::create([
                    'applicationHead_id' => $application_head->id,
                    'invoice_machine_id' => $machine->id,
                    'user_id' => $user_id,
                    'proposal_machine_id' => $machine->proposal_machine_id,
                    'status_id' => 1,
                    'ReExportQty' => $request->reexportQty[$machine->id],
                    'ReExportPrice' => $request->reexportPrice[$machine->id],
                    'ReExportAmount' => $reexportAmt,
                    'LetterNo' => $request->letterNo[$machine->id],
                    'InvoiceNo' => $request->invoiceId[$machine->id],
                    'SerialNo' => $request->serialNo[$machine->id],
                ]);
            }
        }
        // Save approve letter and attach
        if($request->hasfile('permit')){
            $FilePath=$request->file('permit');
       
            for ($i=0; $i < sizeof($FilePath); $i++) {
                // permit attach
                $permit = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'permit' . time() . '.' . $permit->getClientOriginalExtension();
                $permit->move($upload_path, $name);
                $permitAttach = '/item_attach/' . $name;

                $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3) . ' MB';

                MicApproveLetter::create([
                    'applicationHead_id' => $application_head->id,
                    'LetterNo' => $request->permitNo[$i],
                    'LetterDate' => $request->permitDate[$i],
                    'LetterAttach' => $permitAttach,
                    'LetterFileSize' => $permitSize,
                ]);
            }                 
        } 
        // Save invoice data and attach
        if($request->hasfile('invoice')){
            $FilePath=$request->file('invoice');
       
            for ($i=0; $i < sizeof($FilePath); $i++) {
                //dd($request->invoiceNo[0]);
                $invoice = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'invoice' . time() . '.' . $invoice->getClientOriginalExtension();
                $invoice->move($upload_path, $name);
                $invoiceAttach = '/item_attach/' . $name;

                $invoiceSize = number_format(File::size(public_path($invoiceAttach)) / 1048576, 3) . ' MB';
                Invoice::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => Auth::user()->id,
                    'InvoiceNo' => $request->invoiceNo[$i],
                    'InvoiceDate' => $request->invoiceDate[$i],
                    'Amount' => $request->amount[$i],
                    'InvoiceAttach' => $invoiceAttach,
                    'FileSize' => $invoiceSize,
                ]);
            }                 
        }
        // Recommendation (additional attach)
        if($request->hasfile('addatt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'recommendation' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 4,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        } 
        // Other approve letter (additional attach)
        if($request->hasfile('otheratt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('otheratt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'OtherApproveLetter' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 75,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        }
        $att1 = NULL;
        $coverLetterFileSize = NULL;
        if($request->file('coverLetter')){
            $coverLetter = $request->file('coverLetter');
            $coverLetter = $this->storeAttachments($coverLetter);
            $coverLetterFileSize = $coverLetter->fileSize;
            $att1 = $coverLetter->attachPath;
        }   
        $this->createAttach($att1,$coverLetterFileSize,6,$application_head->id);                    
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');

        return redirect()->route('home');

    }

    // Import
    // Return machines
    public function applyReturnMachine()
    {
        $application_type = 15;

        // machine invoice data (tax exempt/tax)
        $machines = DB::table('application_detail_machines as ad')
                    ->join('approved_proposal_machines as am', 'am.id', '=', 'ad.proposal_machine_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
                    ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                    ->select('ad.*', 'sec_hs_code_gps.code', 'am.Description', 'am.Qty', 'ah.ApprovedDate', 'ah.ApprovedLetterNo')
                    ->where('am.itemType_id', '=', 1)
                    ->where(function($query){
                        $query->where('ah.status_id', 9)
                              ->orWhere('ah.reRegisterStatus', 1);
                    })
                    ->where('am.user_id', '=', Auth::user()->id)
                    ->where('am.IsActive', '!=', 0)
                    ->get();
        return view('import.applyReturnMachine', compact('machines', 'application_type'));
    }

    // submit return machine
    public function submitReturnMachine(Request $request)
    {
        $user_id = Auth::user()->id;
        $subject = 'ခွင့်ပြုပြီးစက်ပစ္စည်းများ ပြန်လည်အပ်နှံခွင့်ပြုပါရန် တင်ပြလာခြင်း';

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $rId = $this->referenceIdGenerate();     
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType,$profile);
        $profile = Profile::where('user_id', $user_id)->first();
        $rId = $this->referenceIdGenerate();

        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);
        // Save return machine (tax exempt/tax)
        $machines = DB::table('application_detail_machines as ad')
                        ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                        ->join('approved_proposal_machines as am', 'am.id', 'ad.proposal_machine_id')
                        ->where(function($query){
                            $query->where('ah.status_id', 9)
                                  ->orWhere('ah.reRegisterStatus', 1);
                        })
                        ->select('ad.*')
                        ->where('am.itemType_id', '=', 1)
                        ->where('am.IsActive', '!=', 0)
                        ->where('ad.user_id', $user_id)
                        ->get();        
        foreach ($machines as $machine) {
            if($request->has('checkbox'.$machine->id)){
                ApplicationDetailReturnMachine::create([
                    'applicationHead_id' => $application_head->id,
                    'invoice_machine_id' => $machine->id,
                    'user_id' => $user_id,
                    'proposal_machine_id' => $machine->proposal_machine_id,
                    'status_id' => 1,
                    'ReturnQty' => $request->returnQty[$machine->id],
                    'ReturnPrice' => $machine->ImportPrice, // invoice applied price
                    'ReturnAmount' => $request->returnQty[$machine->id] * $machine->ImportPrice,
                    'LetterNo' => $request->letterNo[$machine->id],
                    'InvoiceNo' => $request->invoiceId[$machine->id],
                    'SerialNo' => $request->serialNo[$machine->id],
                ]);
            }
        }  
        // Save approve letter and attach
        if($request->hasfile('permit')){
            $FilePath=$request->file('permit');
       
            for ($i=0; $i < sizeof($FilePath); $i++) {
                // permit attach
                $permit = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'permit' . time() . '.' . $permit->getClientOriginalExtension();
                $permit->move($upload_path, $name);
                $permitAttach = '/item_attach/' . $name;

                $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3) . ' MB';

                MicApproveLetter::create([
                    'applicationHead_id' => $application_head->id,
                    'LetterNo' => $request->permitNo[$i],
                    'LetterDate' => $request->permitDate[$i],
                    'LetterAttach' => $permitAttach,
                    'LetterFileSize' => $permitSize,
                ]);
            }                 
        } 
        // Save invoice data and attach
        if($request->hasfile('invoice')){
            $FilePath=$request->file('invoice');
       
            for ($i=0; $i < sizeof($FilePath); $i++) {
                //dd($request->invoiceNo[0]);
                $invoice = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'invoice' . time() . '.' . $invoice->getClientOriginalExtension();
                $invoice->move($upload_path, $name);
                $invoiceAttach = '/item_attach/' . $name;

                $invoiceSize = number_format(File::size(public_path($invoiceAttach)) / 1048576, 3) . ' MB';

                Invoice::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => Auth::user()->id,
                    'InvoiceNo' => $request->invoiceNo[$i],
                    'InvoiceDate' => $request->invoiceDate[$i],
                    'Amount' => $request->amount[$i],
                    'InvoiceAttach' => $invoiceAttach,
                    'FileSize' => $invoiceSize,
                ]);
            }                 
        }
        $att1 = NULL;
        $importDeclarationFileSize = NULL;
        if($request->file('importDeclaration')){
            $importDeclaration = $request->file('importDeclaration');
            $importDeclaration = $this->storeAttachments($importDeclaration);
            $importDeclarationFileSize = $importDeclaration->fileSize;
            $att1 = $importDeclaration->attachPath;
        }
        $this->createAttach($att1,$importDeclarationFileSize,9,$application_head->id);

        $att2 = NULL;
        $customBalanceFileSize = NULL;
        if($request->file('customBalance')){
            $customBalance = $request->file('customBalance');
            $customBalance = $this->storeAttachments($customBalance);
            $customBalanceFileSize = $customBalance->fileSize;
            $att2 = $customBalance->attachPath;
        }
        $this->createAttach($att2,$customBalanceFileSize,79,$application_head->id);

        $att3 = NULL;
        $budgetTaxFileSize = NULL;
        if($request->file('budgetTax')){
            $budgetTax = $request->file('budgetTax');
            $budgetTax = $this->storeAttachments($budgetTax);
            $budgetTaxFileSize = $budgetTax->fileSize;
            $att3 = $budgetTax->attachPath;
        }
        $this->createAttach($att3,$budgetTaxFileSize,80,$application_head->id);

        $att4 = NULL;
        $importLicenceFileSize = NULL;
        if($request->file('importLicence')){
            $importLicence = $request->file('importLicence');
            $importLicence = $this->storeAttachments($importLicence);
            $importLicenceFileSize = $importLicence->fileSize;
            $att4 = $importLicence->attachPath;
        }
        $this->createAttach($att4,$importLicenceFileSize,81,$application_head->id);

        $att5 = NULL;
        $coverLetterFileSize = NULL;
        if($request->file('coverLetter')){
            $coverLetter = $request->file('coverLetter');
            $coverLetter = $this->storeAttachments($coverLetter);
            $coverLetterFileSize = $coverLetter->fileSize;
            $att5 = $coverLetter->attachPath;
        }   
        $this->createAttach($att5,$coverLetterFileSize,6,$application_head->id);
                          
        // Recommendation (additional attach)
        if($request->hasfile('addatt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'recommendation' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 4,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        } 
        // Other approve letter (additional attach)
        if($request->hasfile('otheratt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('otheratt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'OtherApproveLetter' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 75,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        }
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');
        return redirect()->route('home');
    }
    public function applyMachineDrawbackTI($value='')
    {   
        $appType_id = 23;
        $hsCode = HsCode::all();
        $countries = Country::all();
        $machineType= MachineType::all();
        return view('import.applyMachineDrawbackTI', compact('hsCode', 'countries', 'machineType', 'appType_id'));
    }
    public function exportMachineDrawbackTI()
    {     
        $appType_id =27;
        $importDrawBack= DB::table('application_detail_drawback_t_i_s as ad')
                        ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                        ->leftjoin('sec_hs_code_gps as hs', 'hs.id', '=', 'ad.hsCode_id')
                        ->where('ah.status_id', '=', 9)
                        ->where('ad.user_id', Auth::user()->id)
                        ->select('ad.*','hs.code')
                        ->get();
        // dd($importDrawBack);
        $hsCode = HsCode::all();
        $countries = Country::all();
        $machineType= MachineType::all();
        return view('export.exportMachineDrawTI', compact('hsCode', 'countries', 'machineType','importDrawBack', 'appType_id'));
    } 
    //Raw Proposal
    public function addMachineDrawback(Request $request)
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
        ApplicationDetailDrawbackTI::create([
           'user_id' => Auth::user()->id,
           'Description' => $request->description,
           'proposalHsCode_id' => $request->proposalHsCode_id,
           'firstHsCode_id' => $request->firstHsCode_id,
           'hsCode_id' => $request->hsCode_id,
           'Unit' => $request->unit,
           'UnitPrice' => $request->unitPrice,
           'currency_id' => 1,
           'Qty' => $request->qty,
           'TotalPrice' => $request->totalPrice,
           'country_id' => $request->country_id,
           'itemType_id' => $request->importType_id,
           'machineType_id' => $request->importType_id,
       ]);
       return response()->json([
           'success' => true,
           'message' => 'Data inserted successfully'
       ]);
           
    }
    //fetch machine drawback ti
    public function fetchMachineDrawback(Request $request)
   {                
        $raws = DB::table('application_detail_drawback_t_i_s')
                       ->join('countries', 'application_detail_drawback_t_i_s.country_id', '=', 'countries.id')
                       ->leftjoin('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'application_detail_drawback_t_i_s.hsCode_id')
                       ->join('hs_codes', 'hs_codes.id', '=', 'application_detail_drawback_t_i_s.proposalHsCode_id')
                       ->select('application_detail_drawback_t_i_s.*', 'countries.CountryName', 'application_detail_drawback_t_i_s.proposalHsCode_id as proposalCode', 'sec_hs_code_gps.code as HsCode', 'hs_codes.code as PHSCode')
                       ->where('user_id', Auth::user()->id)
                       ->where('applicationHead_id', null)
                       ->get();
       if($request->ajax())
       {
           $data = $raws;
           return DataTables::of($data)
                           ->addIndexColumn()
                           ->addColumn('action', function($row){
                               $actionBtn = '<a href="javascript:void(0)" class="btn-edit btn btn-warning btn-sm" ><i class="fas fa-edit"></i></a> <a href="javascript:void(0)" class="btn-delete btn btn-danger btn-sm" ><i class="fas fa-trash"></i></a>'; 
                               return $actionBtn;
                           })
                           ->rawColumns(['action'])
                           ->make(true);
       }                           
    }
    public function updateMachineDrawback(Request $request)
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
       // raw with taxexempted
       $drawback = ApplicationDetailDrawbackTI::find($request->id);
       $drawback->update([
               'Description' => $request->description,
               'proposalHsCode_id' => $request->proposalHsCode_id,
               'firstHsCode_id' => $request->firstHsCode_id,
               'hsCode_id' => $request->hsCode_id,
               'Unit' => $request->unit,
               'UnitPrice' => $request->unitPrice,
               'currency_id' => 1,
               'Qty' => $request->qty,
               'TotalPrice' => $request->totalPrice,
               'country_id' => $request->country_id,
               'itemType_id' => $request->importType_id,
               'machineType_id' => $request->importType_id,
           ]);
       return response()->json([
           'success' => true,
           'message' => 'Data inserted successfully'
       ]);
           
    }
    // delete drawback raw
    public function deleteMachineDrawback(Request $request)
    {
        $drawback = ApplicationDetailDrawbackTI::find($request->id);
        $drawback->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully'
        ]);
    }
    public function MachineDrawbackTI(Request $request){
        $user_id = Auth::user()->id;
        $subject = 'စက်ပစ္စည်းများအား Drawback/TI စနစ်ဖြင့်တင်သွင်းခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ';

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $rId = $this->referenceIdGenerate();     
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType,$profile);
        $profile = Profile::where('user_id', $user_id)->first();
        $rId = $this->referenceIdGenerate();

        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);
        ApplicationDetailDrawbackTI::whereNull('applicationHead_id')
                        ->where('user_id', $user_id)
                        ->update(['applicationHead_id' => $application_head->id]);

        $att1 = NULL;
        $comAppLetterFileSize = NULL;
        if($request->file('comAppLetter')){
            $comAppLetter = $request->file('comAppLetter');
            $comAppLetter = $this->storeAttachments($comAppLetter);
            $comAppLetterFileSize = $comAppLetter->fileSize;
            $att1 = $comAppLetter->attachPath;
        }
        $this->createAttach($att1,$comAppLetterFileSize,101,$application_head->id);
        $att2 = NULL;
        $coverLetterFileSize = NULL;
        if($request->file('coverLetter')){
            $coverLetter = $request->file('coverLetter');
            $coverLetter = $this->storeAttachments($coverLetter);
            $coverLetterFileSize = $coverLetter->fileSize;
            $att2 = $coverLetter->attachPath;
        }   
        $this->createAttach($att2,$coverLetterFileSize,6,$application_head->id); 
        // Save invoice data and attach
        if($request->hasfile('invoice')){
            $FilePath=$request->file('invoice');
       
            for ($i=0; $i < sizeof($FilePath); $i++) {
                //dd($request->invoiceNo[0]);
                $invoice = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'invoice' . time() . '.' . $invoice->getClientOriginalExtension();
                $invoice->move($upload_path, $name);
                $invoiceAttach = '/item_attach/' . $name;

                $invoiceSize = number_format(File::size(public_path($invoiceAttach)) / 1048576, 3) . ' MB';
                Invoice::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => Auth::user()->id,
                    'InvoiceNo' => $request->invoiceNo[$i],
                    'InvoiceDate' => $request->invoiceDate[$i],
                    'Amount' => $request->amount[$i],
                    'InvoiceAttach' => $invoiceAttach,
                    'FileSize' => $invoiceSize,
                ]);
            }                 
        }
        // Recommendation (additional attach)
        if($request->hasfile('addatt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'recommendation' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 4,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        } 
        // Other approve letter (additional attach)
        if($request->hasfile('otheratt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('otheratt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'OtherApproveLetter' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 75,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        } 
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');
        return redirect()->route('home');

    }
    //export machine drawback ti
    public function   exportDrawbackTIStore(Request $request){
        $user_id = Auth::user()->id;
        $subject = 'စက်ပစ္စည်းများအား Drawback/TI စနစ်ဖြင့် ပြန်လည်တင်ပို့ခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ';

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $rId = $this->referenceIdGenerate();     
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType,$profile);
        $profile = Profile::where('user_id', $user_id)->first();
        $rId = $this->referenceIdGenerate();
        
        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);
        $drawback= DB::table('application_detail_drawback_t_i_s as ad')
                ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                ->leftjoin('sec_hs_code_gps as hs', 'hs.id', '=', 'ad.hsCode_id')
                ->where('ah.status_id', '=', 9)
                ->where('ad.user_id', Auth::user()->id)
                ->select('ad.*')
                ->get();
        foreach ($drawback as $result) {
            if($request->has('checkbox'.$result->id)){
             DrawbackTIExport::create([
                'applicationHead_id' => $application_head->id,
                'user_id' => $user_id,
                'drawback_id' => $result->id,
                'Qty' => $request->qty[$result->id],
             ]);
            }
        }
        $att1 = NULL;
        $importDeclarationFileSize = NULL;
        if($request->file('importDeclaration')){
            $importDeclaration = $request->file('importDeclaration');
            $importDeclaration = $this->storeAttachments($importDeclaration);
            $importDeclarationFileSize = $importDeclaration->fileSize;
            $att1 = $importDeclaration->attachPath;
        }
        $this->createAttach($att1,$importDeclarationFileSize,9,$application_head->id);
        $att2 = NULL;
        $coverLetterFileSize = NULL;
        if($request->file('coverLetter')){
            $coverLetter = $request->file('coverLetter');
            $coverLetter = $this->storeAttachments($coverLetter);
            $coverLetterFileSize = $coverLetter->fileSize;
            $att2 = $coverLetter->attachPath;
        }   
        $this->createAttach($att2,$coverLetterFileSize,6,$application_head->id); 
        if($request->hasfile('permit')){
            // permit attach
            $permit = $request->file('permit');
            $upload_path = public_path() . '/item_attach/';
            $name = Str::random(40) . 'permit' . time() . '.' . $permit->getClientOriginalExtension();
            $permit->move($upload_path, $name);
            $permitAttach = '/item_attach/' . $name;
            $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3) . ' MB';
            MicApproveLetter::create([
                'applicationHead_id' => $application_head->id,
                'LetterNo' => $request->permitNo,
                'LetterDate' => $request->permitDate,
                'LetterAttach' => $permitAttach,
                'LetterFileSize' => $permitSize,
            ]);                
        }
        // Save invoice data and attach
        if($request->hasfile('invoice')){
            $FilePath=$request->file('invoice');     
            for ($i=0; $i < sizeof($FilePath); $i++) {
                //dd($request->invoiceNo[0]);
                $invoice = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'invoice' . time() . '.' . $invoice->getClientOriginalExtension();
                $invoice->move($upload_path, $name);
                $invoiceAttach = '/item_attach/' . $name;

                $invoiceSize = number_format(File::size(public_path($invoiceAttach)) / 1048576, 3) . ' MB';
                Invoice::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => Auth::user()->id,
                    'InvoiceNo' => $request->invoiceNo[$i],
                    'InvoiceDate' => $request->invoiceDate[$i],
                    'Amount' => $request->amount[$i],
                    'InvoiceAttach' => $invoiceAttach,
                    'FileSize' => $invoiceSize,
                ]);
            }                 
        }
        // Recommendation (additional attach)
        if($request->hasfile('addatt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'recommendation' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 4,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        } 
        // Other approve letter (additional attach)
        if($request->hasfile('otheratt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('otheratt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'OtherApproveLetter' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 75,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        }   
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');
        return redirect()->route('home');
    }

    // machine repair and repair
    function applyRepairAndReturn()
    {
        $application_type = 25;
        $machines = DB::table('application_detail_machines as ad')
                    ->join('approved_proposal_machines as am', 'am.id', '=', 'ad.proposal_machine_id')
                    ->leftjoin('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
                    ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                    ->select('ad.*', 'sec_hs_code_gps.code', 'am.Description', 'am.Qty', 'ah.ApprovedDate', 'am.UnitPrice')
                    ->where('ad.user_id', '=', Auth::user()->id)
                    ->where('am.itemType_id', '=', 1)
                    ->where(function($query){
                        $query->where('ah.status_id', 9)
                              ->orWhere('ah.reRegisterStatus', '=', 1);
                    })->get();
        return view('export.applyRepairAndReturn', compact('machines', 'application_type'));
    }
    public function submitRepairAndReturn(Request $request)
    {
        $user_id = Auth::user()->id;

        $subject = 'ကော်မရှင်တင်သွင်းခွင့်ပြုပြီး စက်ပစ္စည်များအနက်မှ Repair and Return စနစ်ဖြင့် တင်ပို့ခွင့်နှင့် ပြန်လည်တင်သွင်းခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $rId = $this->referenceIdGenerate();     
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType,$profile);
        $profile = Profile::where('user_id', $user_id)->first();
        $rId = $this->referenceIdGenerate();
        
        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);
        // Save repair and return machine
        $machines = DB::table('application_detail_machines as ad')
                        ->join('application_heads as ah', 'ah.id','ad.applicationHead_id')
                        ->join('approved_proposal_machines as am', 'am.id', 'ad.proposal_machine_id')
                        ->where('am.itemType_id', '=', 1)
                        ->where(function($query){
                            $query->where('ah.status_id', 9)
                                  ->orWhere('ah.reRegisterStatus', 1);
                        })
                        ->where('ad.user_id', $user_id)
                        ->select('ad.*')
                        ->get();       
        foreach ($machines as $machine) {
            if($request->has('checkbox'.$machine->id)){
                ApplicationDetailReturnAndRepair::create([
                    'applicationHead_id' => $application_head->id,
                    'invoice_machine_id' => $machine->id,
                    'user_id' => $user_id,
                    'proposal_machine_id' => $machine->proposal_machine_id,
                    'status_id' => 1,
                    'ReturnQty' => $request->returnQty[$machine->id],
                    'ReturnPrice' => $machine->ImportPrice, // invoice applied price
                    'ReturnAmount' => $request->returnQty[$machine->id] * $machine->ImportPrice,
                ]);
            }
        }          
        // Save invoice data and attach
        if($request->hasfile('invoice')){
            $FilePath=$request->file('invoice');
       
            for ($i=0; $i < sizeof($FilePath); $i++) {
                //dd($request->invoiceNo[0]);
                $invoice = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'invoice' . time() . '.' . $invoice->getClientOriginalExtension();
                $invoice->move($upload_path, $name);
                $invoiceAttach = '/item_attach/' . $name;

                $invoiceSize = number_format(File::size(public_path($invoiceAttach)) / 1048576, 3) . ' MB';
                Invoice::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => Auth::user()->id,
                    'InvoiceNo' => $request->invoiceNo[$i],
                    'InvoiceDate' => $request->invoiceDate[$i],
                    'Amount' => $request->amount[$i],
                    'InvoiceAttach' => $invoiceAttach,
                    'FileSize' => $invoiceSize,
                ]);
            }                 
        }
        // Save approve letter and attach
        if($request->hasfile('permit')){
            $FilePath=$request->file('permit');
       
            for ($i=0; $i < sizeof($FilePath); $i++) {
                // permit attach
                $permit = $FilePath[$i];
                $upload_path = public_path() . '/item_attach/';
                $name = Str::random(40) . 'permit' . time() . '.' . $permit->getClientOriginalExtension();
                $permit->move($upload_path, $name);
                $permitAttach = '/item_attach/' . $name;

                $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3) . ' MB';

                MicApproveLetter::create([
                    'applicationHead_id' => $application_head->id,
                    'LetterNo' => $request->permitNo[$i],
                    'LetterDate' => $request->permitDate[$i],
                    'LetterAttach' => $permitAttach,
                    'LetterFileSize' => $permitSize,
                ]);
            }                 
        }                  
        // Recommendation (additional attach)
        if($request->hasfile('addatt')){
            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('addatt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'recommendation' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 4,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        } 
        // Other approve letter (additional attach)
        if($request->hasfile('otheratt')){

            $i = 0;
            $Description=$request->addDesc;

            $FilePath=$request->file('otheratt');

            if ($FilePath) {
                foreach ($FilePath as $file) {
                    if ($file) {
                        $upload_path =public_path().'/item_attach/';
                        $filename = Str::random(40) . 'OtherApproveLetter' . time() .'.' .$file->getClientOriginalExtension();
                        $name = '/item_attach/'.$filename;
                        $file->move($upload_path, $filename);
                        $fileSize = number_format(File::size(public_path($name)) / 1048576, 3) . ' MB';

                        ItemAttach::create([
                            'applicationHead_id' => $application_head->id,
                            'status_id' => 1,
                            'path' => $name,
                            'attach_description_id' => 75,
                            'FileSize' => $fileSize,
                        ]);
                        $i++;
                    }
                }
            }                  
        }    
        $att1 = NULL;
        $coverLetterFileSize = NULL;
        if($request->file('coverLetter')){
            $coverLetter = $request->file('coverLetter');
            $coverLetter = $this->storeAttachments($coverLetter);
            $coverLetterFileSize = $coverLetter->fileSize;
            $att1 = $coverLetter->attachPath;
        }   
        $this->createAttach($att1,$coverLetterFileSize,6,$application_head->id);
        Alert::success('Congrats', 'You\'ve Successfully Applied. Please Wait for Approval.');
        return redirect()->route('home');
    }

  
    public function storeAttachments($attach)
    {
        $path =  public_path() . '/item_attach/';
        $name =  Str::random(40) . 'item_attach' . time() . '.' . $attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $this->attachPath ='/item_attach/' . $name;
        $this->fileSize = number_format(File::size(public_path($this->attachPath)) / 1048576, 3) . ' MB';
        return $this;
    }

    public function createAttach($path,$filesize,$desc_id,$appHead_id)
    {
        if($path !=null && $filesize !=null){
            ItemAttach::create([
                'applicationHead_id' => $appHead_id,
                'attach_description_id' => $desc_id,
                'path' => $path,
                'FileSize' => $filesize
            ]);
        }
    }
}
