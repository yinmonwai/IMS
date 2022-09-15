<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ApprovedProposalRaw;
use App\Models\HsCode;
use App\Models\ProposalRawEditHistory;
use App\Models\Country;
use App\Models\ApplicationHead;
use App\Models\Profile;
use App\Models\ApplicationType;
use App\Models\ItemAttach;
use App\Models\ApplicationDetailRaw;
use App\Models\SpecificProduct;
use App\Models\ApplyItemData;
use App\Models\ReexportItem;
use App\Models\Invoice;
use App\Models\ApplicationDetailReexportRaw;
use App\Models\ApplicationDetailReturnRaw;
use App\Models\ApplicationDetailAnnualRawForm6;
use App\Models\AppDetailAnnualRawProduct;
use App\Models\ProposalAmount;
use App\Models\ApplicationDetailInitialRaw;
use App\Models\ApplicationDetailFinishedGood;
use Carbon\Carbon;
use Auth;
use DB;
use Alert;
use Illuminate\Support\Str;
use File;
use DataTables;
use App\Models\AppDetailAnnualRawBalance;
use App\Models\MicApproveLetter;
use App\Models\FormOfInvestment;
use App\Models\SpecificProductHistory;
use App\Traits\AppHeadTrait;

class RawController extends Controller
{
    use AppHeadTrait;
    public function applyAnnualRaw($id)
    {       
        $hsCode = HsCode::all();
        $countries = Country::all();
        $appType_id = $id;
        $formOfInvest = FormOfInvestment::all();

        return view('machine.applyAnnualRaw', compact('hsCode', 'countries', 'appType_id', 'formOfInvest'));
    }
    // fetch raw
    public function fetchRawForm6(Request $request)
    {                
        $raws = DB::table('approved_proposal_raws')
                        ->join('countries', 'approved_proposal_raws.country_id', '=', 'countries.id')
                        ->leftjoin('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'approved_proposal_raws.hsCode_id')
                        ->join('hs_codes', 'hs_codes.id', '=', 'approved_proposal_raws.proposalHsCode_id')
                        ->select('approved_proposal_raws.*', 'countries.CountryName', 'approved_proposal_raws.proposalHsCode_id as proposalCode', 'sec_hs_code_gps.code as HsCode', 'hs_codes.code as PHSCode')
                        ->where('user_id', Auth::user()->id)
                        ->where('itemType_id', '=', 1)
                        ->where('IsActive', '!=', 0)
                        ->get();

        if($request->ajax())
        {
            $data = $raws;
            return DataTables::of($data)
                            ->addIndexColumn()
                            ->addColumn('action', function($row){
                                $actionBtn = '<a href="javascript:void(0)" class="btn-edit btn btn-warning btn-sm" data-table_id="1"><i class="fas fa-edit"></i></a> <a href="javascript:void(0)" class="btn-delete btn btn-danger btn-sm" data-table_id="1"><i class="far fa-trash-alt"></i></a>'; // table_id used for displaying table correspondin with rawType and Istaxexempted
                                return $actionBtn;
                            })
                            ->rawColumns(['action'])
                            ->make(true);
        }
                                      
    }

    //Raw Proposal
    public function addRawForm6(Request $request)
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
        if($request->tableNo == 1){
            ApprovedProposalRaw::create([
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
                'itemType_id' => 1,
                'IsActive' => 3, // add
            ]);
        }     
        return response()->json([
                'success' => true,
                'message' => 'Data inserted successfully'
            ]);
        
    }
    // update proposal raw
    public function updateRawForm6(Request $request)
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
        $raw = ApprovedProposalRaw::find($request->id);

        if($raw->IsActive == 3){ // not origin/ add data
            $isActive = 3;
        }else{
            $isActive = 4;  // update
        }   
        $raw->update([
            'Description' => $request->description,
            'proposalHsCode_id' => $request->proposalHsCode_id,
            'firstHsCode_id' => $request->firstHsCode_id,
            'hsCode_id' => $request->hsCode_id,
            'Unit' => $request->unit,
            'UnitPrice' => $request->unitPrice,
            'Qty' => $request->qty,
            'TotalPrice' => $request->totalPrice,
            'country_id' => $request->country_id,    
            'IsActive' => $isActive,
        ]);          
        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully'
        ]);
    }

    // delete proposal raw
    public function deleteRawForm6(Request $request)
    {
        $proposal = ApprovedProposalRaw::find($request->id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully'
        ]);
    }

    // specific product
    public function fetchSpecificProduct(Request $request)
    {
        $products = DB::table('specific_products as s')
                    ->join('hs_codes', 'hs_codes.id', '=', 's.proposalHsCode_id')
                    ->leftjoin('countries', 'countries.id', 's.country_id')
                    ->leftjoin('form_of_investments as f', 'f.id', 's.ExportType')
                    ->select('s.*','hs_codes.code', 'countries.CountryName', 'f.ExportTypeMM')
                    ->where('user_id', Auth::user()->id)
                    ->where('IsActive', '!=', 0)
                    ->get();
        $countries = Country::all();
        return response()->json([
            'data' => $products,
            'countries' => $countries,
        ]);      
    }
    public function addSpecificProduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Pdescription' => 'required',
            'PhsCode_id' => 'required',
            'PunitPrice' => 'required',
            'Pqty' => 'required',
            'brand' => 'required',
            'exportType' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $Pcountry = NULL;
        if($request->input('Pcountry') != null){
            $Pcountry = $request->input('Pcountry');
            $Pcountry = implode(',', $Pcountry);
        }
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        SpecificProduct::create([
            'user_id' => Auth::user()->id,
            'profile_id' => $profile->id,
            'Description' => $request->input('Pdescription'),
            'proposalHsCode_id' => $request->input('PhsCode_id'),
            'Brand' => $request->input('brand'),
            'UnitPrice' => $request->input('PunitPrice'),
            'Unit' => $request->input('Punit'),
            'Qty' => $request->input('Pqty'),
            'TotalPrice' => $request->input('PTotal'),
            'country_id' => $Pcountry,
            'ExportType' => $request->input('exportType'),
            'IsActive' => 3, // add
        ]);     
        return response()->json([
                'success' => true,
                'message' => 'Data inserted successfully'
            ]);
        
    }
    public function editSpecificProduct(Request $request)
    {
        $product = SpecificProduct::find($request->id);
        $countries = explode(",", $product->country_id);
        return response()->json([
            'data' => $product,
            'countries' => $countries,
        ]);
    }
    // update specific product
    public function updateSpecificProduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Pdescription' => 'required',
            'PhsCode_id' => 'required',
            'PunitPrice' => 'required',
            'Pqty' => 'required',
            'brand' => 'required',
            'exportType' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        $product = SpecificProduct::find($request->id);
        $Pcountry = NULL;
        if($request->input('Pcountry') != null){
            $Pcountry = $request->input('Pcountry');
            $Pcountry = implode(',', $Pcountry);
        }
        if($product->IsActive == 3){
            $isActive = 3;
        }else{
            $isActive = 4;
        }
        $history = SpecificProductHistory::where('user_id', Auth::user()->id)
                            ->whereNull('applicationHead_id')
                            ->where('product_id', $request->id)->count();
        if($history == 0){
            SpecificProductHistory::create([
                'user_id' => Auth::user()->id,
                'product_id' => $request->id,
                'Description' => $product->Description,
                'proposalHsCode_id' => $product->proposalHsCode_id,
                'firstHsCode_id' => $product->firstHsCode_id,
                'hsCode_id' => $product->hsCode_id,
                'Unit' => $product->Unit,
                'UnitPrice' => $product->UnitPrice,
                'Qty' => $product->Qty,
                'TotalPrice' => $product->TotalPrice,
                'Brand' => $product->Brand,
                'country_id' => $product->country_id,
                'ExportType' => $product->ExportType,
            ]);
        }
        $product->update([
            'Description' => $request->input('Pdescription'),
            'proposalHsCode_id' => $request->input('PhsCode_id'),
            'Brand' => $request->input('brand'),
            'UnitPrice' => $request->input('PunitPrice'),
            'Unit' => $request->input('Punit'),
            'Qty' => $request->input('Pqty'),
            'TotalPrice' => $request->input('PTotal'),
            'country_id' => $Pcountry,
            'ExportType' => $request->input('exportType'),
            'IsActive' => $isActive,
        ]);     
        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully'
        ]);
    }
    public function deleteSpecificProduct(Request $request)
    {
        $product = SpecificProduct::where('id', $request->id)->first();
        // if added data, delete row
        if($product->IsActive == 3){
            $product->delete();
        }else{ // if exited data, update IsActive 0
            $product->update(['IsActive' => 0]);
        }
        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully'
        ]);
    }

    public function fetchRawHistory()
    {
        $history = AppDetailAnnualRawBalance::where('user_id', Auth::user()->id)
                    ->where('applicationHead_id', NULL)->get();
        return response()->json([
            'data' => $history,
        ]);
    }
    public function addRawHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'BudgetYear' => 'required',
            'ApprovedQty' => 'required',
            'ApprovedAmt' => 'required',
            'ApprovedImportQty' => 'required',
            'ApprovedImportAmt' => 'required',
            'ImportLicenceQty' => 'required',
            'ImportLicenceAmt' => 'required',
            'ActualImportQty' => 'required',
            'ActualImportAmt' => 'required',
            'ActualManufactureQty' => 'required',
            'ActualManufactureAmt' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()->all(),
            ]);
        }
        AppDetailAnnualRawBalance::create([
            'user_id' => Auth::user()->id,
            'BudgetYear' => $request->BudgetYear,
            'ApprovedQty' => $request->ApprovedQty,
            'ApprovedAmt' => $request->ApprovedAmt,
            'ApprovedImportQty' => $request->ApprovedImportQty,
            'ApprovedImportAmt' => $request->ApprovedImportAmt,
            'ImportLicenceQty' => $request->ImportLicenceQty,
            'ImportLicenceAmt' => $request->ImportLicenceAmt,
            'ActualImportQty' => $request->ActualImportQty,
            'ActualImportAmt' => $request->ActualImportAmt,
            'ActualManufactureQty' => $request->ActualManufactureQty,
            'ActualManufactureAmt' => $request->ActualManufactureAmt,
        ]);
        return response()->json([
            'message' => 'Successfully added data',
        ]);
    }

    public function deleteRawHistory(Request $request)
    {
        AppDetailAnnualRawBalance::find($request->id)->delete();
    }
    public function submitAnnualRaw(Request $request)
    {
        $investmentIncome = $request->investmentIncome;
        $exportIncome = $request->exportIncome;
        $user_id = Auth::user()->id;
        if($request->appType_id == 5){
            $subject = 'တစ်နှစ်စာ ကုန်ကြမ်းပစ္စည်းအား အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် ပုံစံ(၆) ဖြင့်  တင်ပြလာခြင်းကိစ္စ';
        }
        else{
            $subject = 'တစ်နှစ်စာ ကုန်ကြမ်းပစ္စည်းအား အခွန်ပေးဆောင်၍ တင်သွင်းခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
        }
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $rId = $this->referenceIdGenerate();     
        $appType = ApplicationType::find($request->appType_id);
        $section_id = $appType->section_id;

        $permitType_id = $this->permitTypeGenerate($appType,$profile);

        $year = ApplicationHead::where('user_id', $user_id)
                            ->where('applicationType_id', $request->appType_id)
                            ->where('status_id', '9')
                            ->select('Year')
                            ->distinct('Year')
                            ->get();
        if($year->count() == 0){
            $year = 1;
        }else{
            $year = $year[0]->Year + 1;
        }
        
        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->appType_id,
            'section_id' => $section_id,
            'status_id' => 1,
            'Year' => $year,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        if($request->appType_id == 5) // taxexempt
            $isTaxExempt = 1;
        else // tax
            $isTaxExempt = 0;

        // classify tax exempt or not according to application type id
        ApprovedProposalRaw::where('user_id', $user_id)
                            ->where('itemType_id', 1)->update([
                                'IsTaxExempted' => $isTaxExempt,
                                'IsTaxExemptedCO' => $isTaxExempt,
                            ]);
        // save detail annual raw yearly
        $proposals = ApprovedProposalRaw::where('user_id', $user_id)
                                    ->where('itemType_id', 1)
                                    ->get();
        foreach ($proposals as $val) {
            ApplicationDetailAnnualRawForm6::create([
                'applicationHead_id' => $application_head->id,
                'user_id' => Auth::user()->id,
                'profile_id' => $profile->id,
                'Description' => $val->Description,
                'proposalHsCode_id' => $val->proposalHsCode_id,
                'firstHsCode_id' => $val->firstHsCode_id,
                'hsCode_id' => $val->hsCode_id,
                'Unit' => $val->Unit,
                'UnitPrice' => $val->UnitPrice,
                'currency_id' => 1,
                'Qty' => $val->Qty,
                'TotalPrice' => $val->TotalPrice,
                'country_id' => $val->country_id,
                'itemType_id' => $val->itemType_id,
                'IsTaxExempted' => $val->IsTaxExempted,
                'IsTaxExemptedCO' => $val->IsTaxExemptedCO,
                'IsActive' => $val->IsActive,
            ]);
        }
        // save product need for annual raw yearly
        $products = SpecificProduct::where('user_id', Auth::user()->id)->get();
        foreach ($products as $val) {
            AppDetailAnnualRawProduct::create([
                'applicationHead_id' => $application_head->id,
                'user_id' => Auth::user()->id,
                'proposal_id' => $val->id,
                'profile_id' => $profile->id,
                'Description' => $val->Description,
                'proposalHsCode_id' => $val->proposalHsCode_id,
                'firstHsCode_id' => $val->firstHsCode_id,
                'hsCode_id' => $val->hsCode_id,
                'Unit' => $val->Unit,
                'UnitPrice' => $val->UnitPrice,
                'Qty' => $val->Qty,
                'TotalPrice' => $val->TotalPrice,
                'Brand' => $val->Brand,
                'country_id' => $val->country_id,
                'ExportType' => $val->ExportType,
                'IsActive' => $val->IsActive,
            ]);
        }

        SpecificProductHistory::where('user_id', Auth::user()->id)
                    ->whereNull('applicationHead_id')->update([
                        'applicationHead_id' => $application_head->id,
                    ]);
        
        AppDetailAnnualRawBalance::where('user_id', Auth::user()->id)
                    ->whereNull('applicationHead_id')
                    ->update(['applicationHead_id' => $application_head->id]);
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
        // imported raws
        $att2 = NULL;
        $importRawFileSize = NULL;
        if($request->file('importRaw')){
            $importRaw = $request->file('importRaw');
            $importRaw = $this->storeAttachments($importRaw);
            $importRawFileSize = $importRaw->fileSize;
            $att2 = $importRaw->attachPath;
        }
        $this->createAttach($att2,$importRawFileSize,82,$application_head->id);
        // imported products
        $att3 = NULL;
        $importProductFileSize = NULL;
        if($request->file('importProduct')){
            $importProduct = $request->file('importProduct');
            $importProduct = $this->storeAttachments($importProduct);
            $importProductFileSize = $importProduct->fileSize;
            $att3 = $importProduct->attachPath;
        }
        $this->createAttach($att3,$importProductFileSize,83,$application_head->id);
        // product plans
        $att4 = NULL;
        $productPlanFileSize = NULL;
        if($request->file('productPlan')){
            $productPlan = $request->file('productPlan');
            $productPlan = $this->storeAttachments($productPlan);
            $productPlanFileSize = $productPlan->fileSize;
            $att4 = $productPlan->attachPath;
        }
        $this->createAttach($att4,$productPlanFileSize,84,$application_head->id);
        // import declaration
        $att5 = NULL;
        $importDeclarationFileSize = NULL;
        if($request->file('importDeclaration')){
            $importDeclaration = $request->file('importDeclaration');
            $importDeclaration = $this->storeAttachments($importDeclaration);
            $importDeclarationFileSize = $importDeclaration->fileSize;
            $att5 = $importDeclaration->attachPath;
        }
        $this->createAttach($att5,$importDeclarationFileSize,9,$application_head->id);
        // export declaration
        $att6 = NULL;
        $exportDeclarationFileSize = NULL;
        if($request->file('exportDeclaration')){
            $exportDeclaration = $request->file('exportDeclaration');
            $exportDeclaration = $this->storeAttachments($exportDeclaration);
            $exportDeclarationFileSize = $exportDeclaration->fileSize;
            $att6 = $exportDeclaration->attachPath;
        }
        $this->createAttach($att6,$exportDeclarationFileSize,10,$application_head->id);
        // form6
        $att7 = NULL;
        $form6FileSize = NULL;
        if($request->file('form6')){
            $form6 = $request->file('form6');
            $form6 = $this->storeAttachments($form6);
            $form6FileSize = $form6->fileSize;
            $att7 = $form6->attachPath;
        }
        $this->createAttach($att7,$form6FileSize,28,$application_head->id);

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
        // permit no and date insert
        ApplyItemData::create([
            'applicationHead_id' => $application_head->id,
            'status_id' => 1,
            'InvestmentIncome' => $investmentIncome,
            'ExportIncome' => $exportIncome,
        ]);        
        Alert::success('Congrats', 'You\'ve Successfully Applied.');
        return redirect()->route('home');
    }

    // annual raw invoice (tax exempted)
    public function applyRawWithInvoice(Request $request)
    {
        $application_type = 6;
        $year = $request->year;

        $years = ApplicationHead::where('applicationType_id', 5)
                        ->where('user_id', Auth::user()->id)
                        ->where(function($query){
                            $query->where('status_id', 9)
                                ->orWhere('reRegisterStatus', 1);
                        })
                        ->select('Year')
                        ->distinct('Year')
                        ->get();
        $raws = '';
        if($year != NULL){
            $raws = DB::table('application_detail_annual_raw_form6s as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('am.*', 'sec_hs_code_gps.code', 'ah.Year', 'ah.ApprovedLetterNo')
                    ->where('ah.applicationType_id', 5)
                    ->where('ah.user_id', Auth::user()->id)
                    ->where('ah.Year', $year)
                    ->where(function($query){
                        $query->where('ah.status_id', 9)
                            ->orWhere('ah.reRegisterStatus', 1);
                    })
                    ->where('am.IsTaxExempted', 1)
                    ->where('IsActive', '!=', 0)
                    ->get();
        }          
        return view('machine.applyRawInvoice', compact('raws', 'years', 'application_type','year'));
    }

    // annual raw invoice (tax)
    public function applyRawWithInvoiceTax(Request $request)
    {
        $application_type = 10;
        $year = $request->year;

        $years = ApplicationHead::where('applicationType_id', 9)
                        ->where('user_id', Auth::user()->id)
                        ->where(function($query){
                            $query->where('status_id', 9)
                                ->orWhere('reRegisterStatus', 1);
                        })
                        ->select('Year')
                        ->distinct('Year')
                        ->get();
        $raws = '';
        if($year != NULL){
            $raws = DB::table('application_detail_annual_raw_form6s as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('am.*', 'sec_hs_code_gps.code', 'ah.Year', 'ah.ApprovedLetterNo')
                    ->where('ah.applicationType_id', 9)
                    ->where('ah.user_id', Auth::user()->id)
                    ->where('ah.Year', $year)
                    ->where(function($query){
                        $query->where('ah.status_id', 9)
                            ->orWhere('ah.reRegisterStatus', 1);
                    })
                    ->where('am.IsTaxExempted', 0)
                    ->where('IsActive', '!=', 0)
                    ->get();
        }          
        return view('machine.applyRawInvoice', compact('raws', 'years', 'application_type','year'));
    }

    // submit annual raw invoice(tax exempt)
    public function submitRawInvoice(Request $request)
    {
        $user_id = Auth::user()->id;
        $year = $request->year;

        if($request->appType_id == 6){
            // raw approved by form 6 of each year (year အလိုက်လျှောက်ထားတဲ့ form 6 data)
            $raws = DB::table('application_detail_annual_raw_form6s as am')
                        ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                        ->select('am.*')
                        ->where('ah.applicationType_id', 5)
                        ->where(function($query){
                            $query->where('ah.status_id', 9)
                                ->orWhere('ah.reRegisterStatus', 1);
                        })
                        ->where('ah.user_id', $user_id)
                        ->where('ah.Year', $year)
                        ->where('IsActive', '!=', 0)
                        ->get();

            $isTaxExempt = 1;
            $redirectRoute = 'applyRawWithInvoice';
        }else{
            // raw approved by tax of each year (year အလိုက်လျှောက်ထားတဲ့ tax data)
            $raws = DB::table('application_detail_annual_raw_form6s as am')
                        ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                        ->select('am.*')
                        ->where('ah.applicationType_id', 9)
                        ->where(function($query){
                            $query->where('ah.status_id', 9)
                                ->orWhere('ah.reRegisterStatus', 1);
                        })
                        ->where('ah.user_id', $user_id)
                        ->where('ah.Year', $year)
                        ->where('IsActive', '!=', 0)
                        ->get();
            $isTaxExempt = 0;
            $redirectRoute = 'applyRawWithInvoiceTax';
        }
        $total = 0;
        $importTotal = 0;
        $balanceTotal = 0;
        $invoiceTotal = 0;
        $returnedTotal = 0;

        // import total
        foreach ($raws as $raw) {
            if($request->has('checkbox'.$raw->id)){
                $importTotal += $request->qty[$raw->id] * $request->unitPrice[$raw->id]; 
            }
        }

        // balance total (from previous apply raw) [ခွင့်ပြုပြီး/ လျှောက်ထားဆဲ/ reregistered]
        // ခွင့်ပြုပြီး (year အလိုက် Invoice နဲ့ခွင့်ပြုပြီး amount)
        $invoice = DB::table('application_detail_raws as ad')
                            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ad.proposal_raw_id')
                            ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                            ->where(function($query){
                                $query->where('ah.status_id', '!=', 8)
                                      ->orWhere('ah.reRegisterStatus', 1);
                            })
                            ->where('am.IsTaxExempted', $isTaxExempt)
                            ->select(DB::raw('SUM(ad.ImportAmount) as total'))
                            ->where('ad.user_id', '=', $user_id)
                            ->where('ah.Year', $year)
                            ->where('am.IsActive', '!=', 0)
                            ->get();
        $invoiceTotal = $invoice[0]->total;

        // ပြန်အပ်ပြီး (tax exempt)
        $returnRaws = DB::table('application_detail_return_raws as ar')
                            ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ar.proposal_raw_id')
                            ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                            ->where('am.IsTaxExempted', $isTaxExempt)
                            ->where('ah.status_id', 9)
                            ->select(DB::raw('SUM(ReturnAmount) as total'))
                            ->where('ar.user_id', '=', $user_id)
                            ->where('ah.Year', $year)
                            ->where('am.IsActive', '!=', 0)
                            ->get();
        $returnedTotal = $returnRaws[0]->total;
        
        // substract return amount from appproved invoice amount (ခွင့်ပြုပြီး - အပ်နှံ့ပြီး)
        $balanceTotal = $invoiceTotal - $returnedTotal;

        // current applying amount + approved amount
        $total = $importTotal+$balanceTotal;

        $proposaltotal = ProposalAmount::where('user_id', $user_id) // year အလိုက် amount
                            ->where('Year', $year)
                            ->first();
        if($request->appType_id == 6){
            $proposaltotal = $proposaltotal->TaxExemptedRaw;
        }else{
            $proposaltotal = $proposaltotal->TaxRaw;
        }       
        $total = (float) $total;

        if(abs($total) > abs($proposaltotal)){           
            return redirect($redirectRoute)->with('error', 'Your Imported total amount must not be greater than total amount in Proposal!');
        }
        else{ 
            if($request->appType_id == 6){
                $subject = 'ကုန်ကြမ်းပစ္စည်းများအား အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            }else{
                $subject = 'ကုန်ကြမ်းပစ္စည်းများအား အခွန်ပေးဆောင်၍ တင်သွင်းခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
            }
            $profile = Profile::where('user_id', Auth::user()->id)->first();
            $rId = $this->referenceIdGenerate();     
            $appType = ApplicationType::find($request->appType_id);
            $section_id = $appType->section_id;

            $permitType_id = $this->permitTypeGenerate($appType,$profile);
            $profile = Profile::where('user_id', $user_id)->first();
            $rId = $this->referenceIdGenerate();

            // save invoice application by each year
            $application_head = ApplicationHead::create([
                'applicationType_id' => $request->appType_id,
                'section_id' => $section_id,
                'status_id' => 1,
                'Year' => $year,
                'InvestorApplyTimes' => 1,
                'permitType_id'=>$permitType_id,
                'ReferenceID' => (string)$rId,
                'user_id' => $user_id,
                'profile_id' => $profile->id,
                'subject' => $subject,
                'FirstApplyDate' => now(),
                'FinalApplyDate' => now(),
            ]);
            foreach ($raws as $raw) {
                if($request->has('checkbox'.$raw->id)){
                    ApplicationDetailRaw::create([
                        'applicationHead_id' => $application_head->id,
                        'user_id' => $user_id,
                        'proposal_raw_id' => $raw->id,
                        'status_id' => 1,
                        'ImportQty' => $request->qty[$raw->id],
                        'ImportPrice' => $request->unitPrice[$raw->id],
                        'ImportAmount' => $request->qty[$raw->id] * $request->unitPrice[$raw->id],
                        'LetterNo' => $request->letterNo[$raw->id],
                        'InvoiceNo' => $request->invoiceId[$raw->id],
                        'SerialNo' => $request->serialNo[$raw->id],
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
            // Save invoice and attach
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

    

    // Initial raw material
    public function applyInitialRawForm6($value='')
    {
        $appType_id = 11;
        $hsCode = HsCode::all();
        $countries = Country::all();
        return view('machine.applyInitialRaw', compact('hsCode', 'countries', 'appType_id'));
    }
    // fetch initial raw
    public function fetchInitialRaw(Request $request)
    {                
        $raws = DB::table('approved_proposal_raws as am')
                        ->leftjoin('countries', 'am.country_id', '=', 'countries.id')
                        ->leftjoin('sec_hs_code_gps', 'sec_hs_code_gps.id', '=', 'am.hsCode_id')
                        ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
                        ->select('am.*', 'countries.CountryName', 'am.proposalHsCode_id as proposalCode', 'sec_hs_code_gps.code as HsCode', 'hs_codes.code as code')
                        ->where('user_id', Auth::user()->id)
                        ->where('itemType_id', '=', 1)
                        ->where('IsActive', '!=', 0)
                        ->get();
        return response()->json([
            'data' => $raws,
        ]);
                                      
    }
    public function editInitailRaw(Request $request)
    {
        $raw = ApprovedProposalRaw::find($request->id);
        return response()->json([
            'data' => $raw,
        ]);
    }
    // update proposal raw
    public function updateInitailRawForm6(Request $request)
    {
        $raw = ApprovedProposalRaw::find($request->id);

        if($request->IsChanged == 'option1'){
            // save old proposal data in history table
            $editHistory = ProposalRawEditHistory::where('raw_id', $request->id)->count();
            if($editHistory == 0){
                ProposalRawEditHistory::create([
                    'raw_id' => $raw->id,
                    'Description' => $raw->Description,
                    'hsCode_id' => $raw->proposalHsCode_id,
                    'Unit' => $raw->Unit,
                    'UnitPrice' => $raw->UnitPrice,
                    'currency_id' => $raw->currency_id,
                    'Qty' => $raw->Qty,
                    'country_id' => $raw->country_id,
                ]);
            }           
        }
        $raw->update([
                'Description' => $request->description,
                'proposalHsCode_id' => $request->proposalHsCode_id,
                'firstHsCode_id' => $request->firstHsCode_id,
                'hsCode_id' => $request->hsCode_id,
                'Unit' => $request->unit,
                'UnitPrice' => $request->unitPrice,
                'Qty' => $request->qty,
                'TotalPrice' => $request->totalPrice,
                'country_id' => $request->country_id,
        ]);              
        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully'
        ]);
    }

    public function submitInitialRawForm6(Request $request)
    {
        $user_id = Auth::user()->id;
        $subject = 'ကနဦး ကုန်ကြမ်းပစ္စည်းများအား အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် ပုံစံ(၆) ဖြင့် တင်ပြလာခြင်း';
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
        $raws = ApprovedProposalRaw::where('user_id', Auth::user()->id)
                                    ->where('itemType_id', 1)
                                    ->where('IsActive', '!=', 0)
                                    ->get();
        foreach ($raws as $raw) {
            if($request->has('checkbox'.$raw->id)){
                ApplicationDetailInitialRaw::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => $user_id,
                    'raw_id' => $raw->id,
                    'Description' => $raw->Description,
                    'proposalHsCode_id' => $raw->proposalHsCode_id,
                    'firstHsCode_id' => $raw->firstHsCode_id,
                    'hsCode_id' => $raw->hsCode_id,
                    'Unit' =>  $raw->Unit,
                    'UnitPrice' => $raw->UnitPrice,
                    'currency_id' => $raw->currency_id,
                    'Qty' => $raw->Qty,
                    'TotalPrice' => $raw->TotalPrice,
                    'country_id' => $raw->country_id,
                    'itemType_id' => $raw->itemType_id,
                    'IsTaxExempted' => $raw->IsTaxExempted,
                    'IsTaxExemptedCO' => 1,
                    'ImportQty' => $request->qty[$raw->id],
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
                    'TermOfPayment' => $request->termOfPayment[$i],
                    'InvoiceAttach' => $invoiceAttach,
                    'InvoiceFileSize' => $invoiceSize,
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
        $att2 = NULL;
        $progressImgFileSize = NULL;
        if($request->file('progressImg')){
            $progressImg = $request->file('progressImg');
            $progressImg = $this->storeAttachments($progressImg);
            $progressImgFileSize = $progressImg->fileSize;
            $att2 = $progressImg->attachPath;
        }
        $this->createAttach($att2,$progressImgFileSize,8,$application_head->id);
        $att3 = NULL;
        $investmentFileSize = NULL;
        if($request->file('investment')){
            $investment = $request->file('investment');
            $investment = $this->storeAttachments($investment);
            $investmentFileSize = $investment->fileSize;
            $att3 = $investment->attachPath;
        }
        $this->createAttach($att3,$investmentFileSize,99,$application_head->id);
        $att4 = NULL;
        $creditAdviseFileSize = NULL;
        if($request->file('creditAdvise')){
            $creditAdvise = $request->file('creditAdvise');
            $creditAdvise = $this->storeAttachments($creditAdvise);
            $creditAdviseFileSize = $creditAdvise->fileSize;
            $att4 = $creditAdvise->attachPath;
        }
        $this->createAttach($att4,$creditAdviseFileSize,100,$application_head->id);

        Alert::success('Congrats', 'You\'ve Successfully Applied.');
        return redirect()->route('home');
    }

    // Export
    // Reexport raw materials (tax exempt)
    public function applyReexportRaw(Request $request)
    {
        $application_type = 13;
        $year = $request->year;

        $years = ApplicationHead::where('user_id', Auth::user()->id)
                        ->where(function($query){
                            $query->where('status_id', 9)
                                  ->orWhere('reRegisterStatus', 1);
                        })
                        ->where(function($query){
                            $query->where('applicationType_id', 6) // raw invoice(no tax)
                                  ->orWhere('applicationType_id', 10); // raw (tax)
                        })
                        ->select('Year')
                        ->distinct('Year')
                        ->get();

        $raws = '';
        if($year != NULL){
            $raws = DB::table('application_detail_raws as ad')
                    ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ad.proposal_raw_id')
                    ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('ad.*', 'sec_hs_code_gps.code', 'ah.Year', 'ah.ApprovedDate', 'am.Description', 'am.Qty', 'am.UnitPrice', 'ah.ApprovedLetterNo')
                    ->where(function($query){
                        $query->where('ah.status_id', 9)
                              ->orWhere('ah.reRegisterStatus', 1);
                    })
                    ->where('ah.user_id', Auth::user()->id)
                    ->where('ah.Year', $year)
                    ->where('am.IsActive', '!=', 0)
                    ->get();

        }
        return view('export.applyRawReexport', compact('raws', 'years', 'application_type','year'));
    }

    // submit reexport raw
    public function submitReexportRaw(Request $request)
    {
        $user_id = Auth::user()->id;
        $type = $request->appType_id;
        $year = $request->year;

        $raws = DB::table('application_detail_raws as ad')
                ->join('application_detail_annual_raw_form6s as am', 'am.id', '=', 'ad.proposal_raw_id')
                ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                ->select('ad.*')            
                ->where('ad.user_id', '=', $user_id)
                ->where('am.itemType_id', '=', 1)
                ->where('am.IsActive', '!=', 0)
                ->where(function($query){
                    $query->where('ah.status_id', 9)
                          ->orWhere('ah.reRegisterStatus', '=', 1);
                })
                ->where('ah.Year', $year)
                ->get();
        $subject = 'ခွင့်ပြုပြီး ကုန်ကြမ်းပစ္စည်းများအား ပြည်ပသို့ ပြန်လည်တင်ပို့ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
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
            'Year' => $year,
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
        foreach ($raws as $raw) {
            if($request->has('checkbox'.$raw->id)){
                $reexportAmt = $request->reexportQty[$raw->id] * $request->reexportPrice[$raw->id];
                ApplicationDetailReexportRaw::create([
                    'applicationHead_id' => $application_head->id,
                    'invoice_raw_id' => $raw->id,
                    'user_id' => $user_id,
                    'proposal_raw_id' => $raw->proposal_raw_id,
                    'status_id' => 1,
                    'ReExportQty' => $request->reexportQty[$raw->id],
                    'ReExportPrice' => $request->reexportPrice[$raw->id],
                    'ReExportAmount' => $reexportAmt,
                    'LetterNo' => $request->letterNo[$raw->id],
                    'InvoiceNo' => $request->invoiceId[$raw->id],
                    'SerialNo' => $request->serialNo[$raw->id],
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
    // Return raw (tax exempt)
    public function applyReturnRaw(Request $request)
    {
        $application_type = 16;
        $year = $request->year;
        $years = ApplicationHead::where('user_id', Auth::user()->id)
                    ->where(function($query){
                        $query->where('status_id', 9)
                              ->orWhere('reRegisterStatus', 1);
                    })
                    ->where(function($query){
                        $query->where('applicationType_id', 6) // raw invoice(no tax)
                              ->orWhere('applicationType_id', 10); // raw (tax)
                    })
                    ->select('Year')
                    ->distinct('Year')
                    ->get();
        $raws = '';
        if($year != NULL){ // raw invoice data(tax exempt/tax)
            $raws = DB::table('application_detail_raws as ad')
                    ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ad.proposal_raw_id')
                    ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
                    ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
                    ->select('ad.*', 'sec_hs_code_gps.code', 'ah.Year', 'ah.ApprovedDate', 'am.Description', 'am.Qty', 'am.UnitPrice', 'ah.ApprovedLetterNo')
                    ->where(function($query){
                        $query->where('ah.status_id', 9)
                              ->orWhere('ah.reRegisterStatus', 1);
                    })
                    ->where('ah.user_id', Auth::user()->id)
                    ->where('ah.Year', $year)
                    ->where('am.IsActive', '!=', 0)
                    ->get();
        }       
        return view('import.applyReturnRaw', compact('raws', 'years', 'application_type','year'));
    }

    // Return raw (tax)
    // public function applyReturnRawTax(Request $request)
    // {
    //     $application_type = 17;

    //     $year = $request->year;

    //     $years = ApplicationHead::where('applicationType_id', 10) // rawInvoice(tax)
    //                     ->where('user_id', Auth::user()->id)
    //                     ->where('status_id', '!=', 8)
    //                     ->select('Year')
    //                     ->distinct('Year')
    //                     ->get();

    //     $raws = '';
    //     if($year != NULL){
    //         $raws = DB::table('application_detail_raws as ad')
    //                 ->join('application_detail_annual_raw_form6s as am', 'am.id', 'ad.proposal_raw_id')
    //                 ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')
    //                 ->join('sec_hs_code_gps', 'sec_hs_code_gps.id', 'am.hsCode_id')
    //                 ->select('ad.*', 'sec_hs_code_gps.code', 'ah.Year', 'ah.ApprovedDate', 'am.Description', 'am.Qty', 'am.UnitPrice', 'am.ImportQty as reRegisterQty')
    //                 ->where('ah.applicationType_id', 10)
    //                 ->where(function($query){
    //                     $query->where('ah.status_id', 9)
    //                           ->orWhere('ah.reRegisterStatus', 1);
    //                 })
    //                 ->where('ah.user_id', Auth::user()->id)
    //                 ->where('ah.Year', $year)
    //                 ->where('am.IsTaxExempted', 0)
    //                 ->where('am.IsActive', '!=', 0)
    //                 ->get();

    //     }      
    //     return view('import.applyReturnRaw', compact('raws', 'years', 'application_type','year'));
    // }

    // submit return raw (tax exempt/ tax)
    public function submitReturnRaw(Request $request)
    {
        $user_id = Auth::user()->id;
        $appType_id = $request->appType_id;
        $year = $request->year;

        $raws = DB::table('application_detail_raws as ad')
                ->join('application_detail_annual_raw_form6s as am', 'am.id', '=', 'ad.proposal_raw_id')
                ->join('application_heads as ah', 'ah.id', 'ad.applicationHead_id')           
                ->where('ad.user_id', '=', $user_id)
                ->where('am.IsActive', '!=', 0)
                ->where(function($query){
                    $query->where('ah.status_id', 9)
                          ->orWhere('ah.reRegisterStatus', 1);
                })
                ->where('ah.Year', $year)
                ->select('ad.*')
                ->get();       

        $subject = 'ခွင့်ပြုပြီးကုန်ကြမ်းပစ္စည်းများ ပြန်လည်အပ်နှံခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';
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
            'Year' => $year,
            'InvestorApplyTimes' => 1,
            'permitType_id'=>$permitType_id,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);  
        // Save return raw (tax exempt/ tax)
        foreach ($raws as $raw) {
            if($request->has('checkbox'.$raw->id)){
                ApplicationDetailReturnRaw::create([
                    'applicationHead_id' => $application_head->id,
                    'invoice_raw_id' => $raw->id,
                    'user_id' => $user_id,
                    'proposal_raw_id' => $raw->proposal_raw_id,
                    'status_id' => 1,
                    'ReturnQty' => $request->returnQty[$raw->id],
                    'ReturnPrice' => $raw->ImportPrice, // invoice applied price
                    'ReturnAmount' => $request->returnQty[$raw->id] * $raw->ImportPrice,
                    'LetterNo' => $request->letterNo[$raw->id],
                    'InvoiceNo' => $request->invoiceId[$raw->id],
                    'SerialNo' => $request->serialNo[$raw->id],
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

    // finished good
    public function applyFinishedGood(Request $request)
    {
        $application_type = 26;
        $year = $request->year;

        $years = ApplicationHead::where('applicationType_id', 5)
                        ->where('user_id', Auth::user()->id)
                        ->where('status_id', '!=', 8)
                        ->select('Year')
                        ->distinct('Year')
                        ->get();
        $products = '';
        $productTax = '';
        if($year != NULL){
            $products = DB::table('app_detail_annual_raw_products as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('hs_codes', 'hs_codes.id', 'am.proposalHsCode_id')
                    ->select('am.*', 'hs_codes.code', 'ah.Year')
                    ->where(function($query){
                        $query->where('ah.applicationType_id', 5);
                    })
                    ->where('ah.user_id', Auth::user()->id)
                    ->where('ah.Year', $year)
                    ->where('IsActive', '!=', 0)
                    ->get();
            $productTax = DB::table('app_detail_annual_raw_products as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->join('hs_codes', 'hs_codes.id', 'am.proposalHsCode_id')
                    ->select('am.*', 'hs_codes.code', 'ah.Year')
                    ->where(function($query){
                        $query->where('ah.applicationType_id', 9);
                    })
                    ->where('ah.user_id', Auth::user()->id)
                    ->where('ah.Year', $year)
                    ->where('IsActive', '!=', 0)
                    ->get();
        }        
        return view('export.applyFinishedGood', compact('products', 'years', 'application_type','year', 'productTax'));
    }

    public function submitFinishedGood(Request $request)
    {
        $user_id = Auth::user()->id;
        $year = $request->year;

        $products = DB::table('app_detail_annual_raw_products as am')
                    ->leftjoin('application_heads as ah', 'ah.id', 'am.applicationHead_id')
                    ->select('am.*')
                    ->where(function($query){
                        $query->where('ah.applicationType_id', 5)
                              ->orWhere('ah.applicationType_id', 9);
                    })
                    ->where('ah.user_id', $user_id)
                    ->where('ah.Year', $year)
                    // ->where('IsTaxExempted', 1)
                    ->where('IsActive', '!=', 0)
                    ->get();
        
        $subject = 'ကုန်ချောပစ္စည်းများအား ပြည်ပသို့တင်ပို့ခွင့်ပြုပါရန် တင်ပြလာခြင်းကိစ္စ';

        $profile = Profile::where('user_id', $user_id)
                    ->get();

        $referenceId = ApplicationHead::select('ReferenceID')
            ->where('FirstApplyDate', '=', Carbon::now()->format('Y-m-d'))
            ->latest()->first();

        if ($referenceId == NULL) {
            $rId = str_replace('-','',Carbon::now()->format('Y-m-d')).'0001';
            $rId = substr($rId, 2);
        } else {
            $rId = $referenceId->ReferenceID + 1;

        }

        $appType = ApplicationType::find($request->application_type);
        $section_id = $appType->section_id;

        // save invoice application by each year
        $application_head = ApplicationHead::create([
            'applicationType_id' => $request->application_type,
            'section_id' => $section_id,
            'status_id' => 1,
            'Year' => $year,
            'InvestorApplyTimes' => 1,
            'ReferenceID' => (string)$rId,
            'user_id' => $user_id,
            'profile_id' => $profile[0]->id,
            'subject' => $subject,
            'FirstApplyDate' => now(),
            'FinalApplyDate' => now(),
        ]);

        foreach ($products as $val) {
            if($request->has('checkbox'.$val->id)){
                ApplicationDetailFinishedGood::create([
                    'applicationHead_id' => $application_head->id,
                    'user_id' => $user_id,
                    'product_id' => $val->id,
                    'status_id' => 1,
                    'ExportQty' => $request->qty[$val->id],
                    'ExportPrice' => $request->unitPrice[$val->id],
                    'ExportAmount' => $request->qty[$val->id] * $request->unitPrice[$val->id],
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
                    'Shipment' => $request->shipment[$i],
                    'PortOfLoading' => $request->port[$i],
                    'CountryOfOrigin' => $request->country[$i],
                    'PortOfDestination' => $request->destination[$i],
                    'ModeOfTransport' => $request->transport[$i],
                    'TermOfPayment' => $request->termOfPayment[$i],
                    'Buyer' => $request->buyer[$i],
                    'Seller' => $request->seller[$i],
                    'InvoiceAttach' => $invoiceAttach,
                    'FileSize' => $invoiceSize,
                ]);
            }                 
        }

        // sale contract attach insert
        if($request->hasfile('product')){
            $product = $request->file('product');
            $upload_path = public_path() . '/item_attach/';
            $name = Str::random(40) . 'product' . time() . '.' . $product->getClientOriginalExtension();
            $product->move($upload_path, $name);
            $productAttach = '/item_attach/' . $name;

            $productSize = number_format(File::size(public_path($productAttach)) / 1048576, 3) . ' MB';

            ItemAttach::create([
                        'applicationHead_id' => $application_head->id,
                        'status_id' => 1,
                        'path' => $productAttach,
                        'attach_description_id' => 11,
                        'FileSize' => $productSize,
                    ]);   
        }
        
        // permit attach insert 
        if($request->hasfile('permit')){ 
            $permit = $request->file('permit');
            $upload_path = public_path() . '/item_attach/';
            $name = Str::random(40) . 'permit' . time() . '.' . $permit->getClientOriginalExtension();
            $permit->move($upload_path, $name);
            $permitAttach = '/item_attach/' . $name;

            $permitSize = number_format(File::size(public_path($permitAttach)) / 1048576, 3) . ' MB';

            ItemAttach::create([
                        'applicationHead_id' => $application_head->id,
                        'status_id' => 1,
                        'path' => $permitAttach,
                        'attach_description_id' => 3,
                        'FileSize' => $permitSize,
                    ]);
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

        // permit no and date/ invoice no/ recommendation insert
        $permitNo = $request->permitNo;
        $permitDate = $request->permitDate;
        ApplyItemData::create([
            'applicationHead_id' => $application_head->id,
            'status_id' => 1,
            'PermitNo' => $permitNo,
            'PermitDate' => $permitDate,
        ]);                  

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
