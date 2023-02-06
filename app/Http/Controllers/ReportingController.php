<?php

namespace App\Http\Controllers;

use App\Models\AgricultureOilAndGasProduction;
use App\Models\AnnualReport;
use App\Models\AnnualReportLoanInfo;
use App\Models\AppointedLabourOpening;
use App\Models\BusinessActivity;
use App\Models\ConstructionReceipt;
use App\Models\CostofOperation;
use App\Models\Country;
use App\Models\District;
use App\Models\ElectricityProduction;
use App\Models\FinancialPosition;
use App\Models\FiscalYearAnnualEquity;
use App\Models\HotelTourismReceipt;
use App\Models\LoanType;
use App\Models\Manpower;
use App\Models\Position;
use App\Models\Profile;
use App\Models\ProposalAnnualEquity;
use App\Models\ProposalEmployee;
use App\Models\QuarterlyPeriodAttachment;
use App\Models\QuarterlyPeriodCapitalInCash;
use App\Models\QuarterlyPeriodLoan;
use App\Models\QuarterlyPeriodReport;
use App\Models\QuarterlyReportInsurance;
use App\Models\QuarterlyReportLocalEmployee;
use App\Models\QuarterlyReportProduct;
use App\Models\QuarterlyReportShareholder;
use App\Models\Region;
use App\Models\TotalAnnualEquity;
use App\Models\Township;
use App\Models\TypeofBusiness;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class ReportingController extends Controller
{
    public function quarterlyReportList()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $quarterlyReport = QuarterlyPeriodReport::where('profile_id', $profile->id)
                         ->orderBy('id', 'desc')->get();

        return view('quarterlyReportList', compact('quarterlyReport', 'profile'));
    }

    public function quarterlyReport()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $region = Region::all();
        $district = District::all();
        $township = Township::all();
        $businessType = BusinessActivity::all();
        $countries = Country::all();
        $position = Position::all();
        //labour_increase_openings
        $local = DB::table('labour_increase_openings')
               ->select(DB::raw('SUM(quantity) as qty'))
               ->where('profile_id', $profile->id)
               ->where('labourType_id', 2)
               ->where('finish', 'yes')
               ->groupBy('labourType_id')
               ->first();

        $foreign = DB::table('labour_increase_openings')
                    ->select(DB::raw('SUM(quantity) as qty'))
                    ->where('profile_id', $profile->id)
                    ->where('labourType_id', 1)
                    ->where('finish', 'yes')
                    ->groupBy('labourType_id')
                    ->first();
    //    dd($foreign);

        $proposalLocal = ProposalEmployee::where('profile_id', $profile->id)
                     ->select(DB::raw('SUM(quantity) as qty'))
                     ->where('labourType_id', 2)
                     ->groupBy('labourType_id')->first();

        $proposalForeign = ProposalEmployee::where('profile_id', $profile->id)
                                        ->select(DB::raw('SUM(quantity) as qty'))
                                        ->where('labourType_id', 1)
                                        ->groupBy('labourType_id')->first();

        $labourIncreaseForeign = DB::table('application_heads as appHead')
                                    ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                                    ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
                                    ->where('appHead.profile_id', $profile->id)
                                    ->where('appIncrese.labourType_id', 1)
                                    ->where('appHead.status_id', 9)
                                    ->groupBy('appIncrese.labourType_id')
                                    ->first();

        //application_heads and  application_detail_labour_increases and labour id=2
        $labourIncreaseLocal = DB::table('application_heads as appHead')
                            ->join('application_detail_labour_increases as appIncrese', 'appHead.id', '=', 'appIncrese.applicationHead_id')
                            ->select(DB::raw('SUM(appIncrese.quantity) as qty'))
                            ->where('appHead.profile_id', $profile->id)
                            ->where('appIncrese.labourType_id', 2)
                            ->where('appHead.status_id', 9)
                            ->groupBy('appIncrese.labourType_id')
                            ->first();
        $detailLabour = DB::table('application_heads as appHead')
                            ->join('application_detail_labours as appLabour', 'appHead.id', '=', 'appLabour.applicationHead_id')
                            ->select(DB::raw('count(*) as qty'))
                            ->where('appHead.user_id', $profile->user_id)
                            ->where('appHead.status_id', 9)
                            ->where('appLabour.ResignStatus', 'no')
                            ->first();

        $appointedLabour = AppointedLabourOpening::where('user_id', $profile->user_id)
                        ->where('finish', 'yes')
                        ->where('ResignStatus', 'no')->count();

        $finishLabour = 0;
        if ($detailLabour || $appointedLabour) {
            $finishLabour = $detailLabour->qty + $appointedLabour;
        }

        if ($foreign != null) {
            $foreign = $foreign->qty;
        } else {
            $foreign = 0;
        }
        if ($local != null) {
            $local = $local->qty;
        } else {
            $local = 0;
        }
        if ($proposalLocal != null) {
            $proposalLocal = $proposalLocal->qty;
        } else {
            $proposalLocal = 0;
        }
        if ($proposalForeign != null) {
            $proposalForeign = $proposalForeign->qty;
        } else {
            $proposalForeign = 0;
        }
        if ($labourIncreaseForeign != null) {
            $labourIncreaseForeign = $labourIncreaseForeign->qty;
        } else {
            $labourIncreaseForeign = 0;
        }
        if ($labourIncreaseLocal != null) {
            $labourIncreaseLocal = $labourIncreaseLocal->qty;
        } else {
            $labourIncreaseLocal = 0;
        }
        $totalLocalInc = $local + $labourIncreaseLocal;
        $totalForeignInc = $foreign + $labourIncreaseForeign;
        $totalForeign = $totalForeignInc + $proposalForeign;
        $totalLocal = $totalLocalInc + $proposalLocal;

        return view('QuarterlyPerformanceReport', compact('profile', 'region', 'district', 'township', 'businessType', 'countries', 'position', 'totalForeign', 'totalLocal', 'finishLabour'));
    }

    public function quarterlyReportShare(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shareHolderName' => 'required',
            'shareRatio' => 'required',
            'country' => 'required',
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $profile = Profile::where('user_id', Auth::user()->id)->first();
            $shareholder = new QuarterlyReportShareholder();
            $shareholder->country_id = $request->input('country');
            $shareholder->name = $request->input('shareHolderName');
            $shareholder->ratio = $request->input('shareRatio');
            $shareholder->profile_id = $profile->id;
            $shareholder->save();

            return response()->json([
                'status' => 200,
                'message' => 'Success',
            ]);
        }
    }

    public function updateIndividualShareHolder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shareName' => 'required',
            'shareRatio' => 'required',
            'country' => 'required',
            'share_id' => 'required',
        ]);

        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $shareholder = QuarterlyReportShareholder::find($request->share_id);
            $shareholder->update([
                'country_id' => $request->country,
                'name' => $request->shareName,
                'ratio' => $request->shareRatio,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Update Success',
            ]);
        }
    }

    public function fetchQuarterlyReportShare()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $shareholder = QuarterlyReportShareholder::join('countries', 'countries.id', '=', 'quarterly_report_shareholders.country_id')
                        ->select('quarterly_report_shareholders.*', 'countries.CountryName')
                        ->where('profile_id', $profile->id)
                        ->where('quarterly_report_id', null)->get();
        $loanTypes = LoanType::all();

        return response()->json([
            'shareholder' => $shareholder,
            'loanTypes' => $loanTypes,
        ]);
    }

    public function deleteQuarterlyReportShare(Request $request)
    {
        $shareholder = QuarterlyReportShareholder::find($request->share_id);
        $shareholder->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

    public function getIndividualShareHolder(Request $request)
    {
        $shareholder = QuarterlyReportShareholder::find($request->share_id);

        return response()->json([
            'shareholder' => $shareholder,
        ]);
    }

    //insurance add
    public function quarterlyReportInsurance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'insuranceType' => 'required',
            'insuranceCom' => 'required',
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $profile = Profile::where('user_id', Auth::user()->id)->first();
            $insurance = new QuarterlyReportInsurance();
            $insurance->insuranceType = $request->input('insuranceType');
            $insurance->insuranceName = $request->input('insuranceCom');
            $insurance->profile_id = $profile->id;
            $insurance->save();

            return response()->json([
                'status' => 200,
                'message' => 'Success',
            ]);
        }
    }

    //insurance show
    public function fetchQuarterlyReportInsurance()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $insurance = QuarterlyReportInsurance::where('profile_id', $profile->id)
                        ->where('quarterly_report_id', null)->get();

        return response()->json([
            'insurance' => $insurance,
        ]);
    }

    //insurance delete
    public function deleteQuarterlyReportInsurance(Request $request)
    {
        $insurance = QuarterlyReportInsurance::find($request->insurance_id);
        $insurance->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Deleted Successfully',
        ]);
    }

      //local emp add
      public function quarterlyReportLocalEmp(Request $request)
      {
          $validator = Validator::make($request->all(), [
              'position' => 'required',
              'appointedEmp' => 'required',
          ]);
          // dd($request);
          if ($validator->fails()) {
              return response()->json([
                  'status' => 400,
                  'errors' => $validator->getMessageBag(),
              ]);
          } else {
              $profile = Profile::where('user_id', Auth::user()->id)->first();
              $localEmp = new QuarterlyReportLocalEmployee();
              $localEmp->position_id = $request->input('position');
              $localEmp->appointedQty = $request->input('appointedEmp');
              $localEmp->profile_id = $profile->id;
              $localEmp->save();

              return response()->json([
                  'status' => 200,
                  'message' => 'Success',
              ]);
          }
      }

    //local emp show
    public function fetchQuarterlyReportLocalEmp()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $localEmp = QuarterlyReportLocalEmployee::join('positions', 'positions.id', '=', 'quarterly_report_local_employees.position_id')
                        ->select('quarterly_report_local_employees.*', 'positions.PositionName')
                        ->where('profile_id', $profile->id)
                        ->where('quarterly_report_id', null)->get();

        return response()->json([
            'localEmp' => $localEmp,
        ]);
    }

      //local emp delete
      public function deleteQuarterlyReportLocalEmp(Request $request)
      {
          $localEmp = QuarterlyReportLocalEmployee::find($request->localEmp_id);
          $localEmp->delete();

          return response()->json([
              'status' => 200,
              'message' => 'Deleted Successfully',
          ]);
      }

    //store quarterly product
    public function quarterlyReportPrduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'productName' => 'required',
            'brand' => 'required',
            'exportCountry' => 'required',
            'productMarket' => 'required',
            'productQty' => 'required',
            'productUnit' => 'required',
        ]);
        // dd($request);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->getMessageBag(),
            ]);
        } else {
            $profile = Profile::where('user_id', Auth::user()->id)->first();
            QuarterlyReportProduct::create([
                'profile_id' => $profile->id,
                'country_id' => $request->exportCountry,
                'product_description' => $request->productName,
                'brand' => $request->brand,
                'market_type' => $request->productMarket,
                'qty' => $request->productQty,
                'unitPrice' => $request->productUnit,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Success',
            ]);
        }
    }

    //show product quarterly
    public function fetchQuarterlyReportProduct()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $product = QuarterlyReportProduct::join('countries', 'countries.id', '=', 'quarterly_report_products.country_id')
                        ->select('quarterly_report_products.*', 'countries.CountryName')
                        ->where('profile_id', $profile->id)
                        ->where('quarterly_report_id', null)->get();

        return response()->json([
            'product' => $product,
        ]);
    }

      //product delete
      public function deleteQuarterlyReportProduct(Request $request)
      {
          $product = QuarterlyReportProduct::find($request->product_id);
          $product->delete();

          return response()->json([
              'status' => 200,
              'message' => 'Deleted Successfully',
          ]);
      }

    //store quarterly report
    public function storeQuarterlyReport(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $oldQuarterly = QuarterlyPeriodReport::where('profile_id', $profile->id)->get();

        // dd($request->all());
        $from_date = '';
        $to_date = '';
        $due_date = '';

        if ($request->quarterlyPeriod == '1') {
            $from_date = Carbon::now()->format('Y').'-01-01';
            $to_date = Carbon::now()->format('Y').'-03-31';
            $due_date = Carbon::now()->format('Y').'-04-30';
        } elseif ($request->quarterlyPeriod == '2') {
            $from_date = Carbon::now()->format('Y').'-04-01';
            $to_date = Carbon::now()->format('Y').'-06-30';
            $due_date = Carbon::now()->format('Y').'-07-31';
        } elseif ($request->quarterlyPeriod == '3') {
            $from_date = Carbon::now()->format('Y').'-07-01';
            $to_date = Carbon::now()->format('Y').'-09-30';
            $due_date = Carbon::now()->format('Y').'-10-31';
        } elseif ($request->quarterlyPeriod == '4') {
            if (Carbon::now()->format('m') != '12') {
                $from_date = Carbon::now()->subYear()->format('Y').'-10-01';
                $to_date = Carbon::now()->subYear()->format('Y').'-12-31';
                $due_date = Carbon::now()->format('Y').'-01-31';
            } else {
                $from_date = Carbon::now()->subYear()->format('Y').'-10-01';
                $to_date = Carbon::now()->subYear()->format('Y').'-12-31';
                $due_date = Carbon::now()->format('Y').'-01-31';
            }
        }

        if ($oldQuarterly->count() > 0) {
            foreach ($oldQuarterly as $result) {
                if ($result->quarterly_period_from_date == $from_date) {
                    return redirect('quarterlyReport')->with('error', 'ရွေးချယ်ထားသော Quarterly Period သည်တင်ထားပြီးသားဖြစ်နေသောကြောင့်ထပ်မံလျှောက်ထား၍မရပါ။');
                }
            }
        }
        // dd($request->all());

        $quarterlyPeriod = QuarterlyPeriodReport::create([
            'profile_id' => $profile->id,
            'quarterlyPeriod' => $request->quarterlyPeriod,
            'quarterly_period_from_date' => $from_date,
            'quarterly_period_to_date' => $to_date,
            'quarterly_period_due_date' => $due_date,
            'CompanyName' => $request->comName,
            'PermitNo' => $request->permitNo,
            'PermitDate' => $request->permitDate,
            'CompanyRegistrationNo' => $request->comRegNo,
            'office_region_id' => $request->officeRegion,
            'office_district_id' => $request->officeDistrict,
            'office_township_id' => $request->officeTownship,
            'OfficeAddress' => $request->officeAddress,
            'formOfInvestment' => $request->comFormOfInvest,
            'businessActivity_id' => $request->businessType,
            'CommencementDate' => $request->commencement,
            'expected_commence_date' => $request->expectedCommencement,
            'landProgress' => $request->land,
            'buildingProgress' => $request->factoryBuilding,
            'building_progress_date' => $request->constructionCommence,
            'machineProgress' => $request->machinery,
            'machine_progress_date' => $request->machCommenceDate,

            'total_revenue_quarter' => $request->totalRevenue,
            'total_value_export_quarter' => $request->totalExportQuarter,
            'total_value_import_quarter' => $request->totalImportQuarter,
            'value_raw_import_quarter' => $request->rawImportQuarter,
            'mic_approve_local_emp' => $request->localEmpMICApprove,
            'mic_approve_foreign_emp' => $request->foreignEmpMICApprove,
            'appointed_emp' => $request->appointedForeign,
        ]);

        $shareHolders = QuarterlyReportShareholder::where('profile_id', $profile->id)
                                                ->whereNull('quarterly_report_id')->get();

        foreach ($shareHolders as $shareHolder) {
            $currency_id = 'currencyCapital'.$shareHolder->id;

            $capitalLastQuarter = 'capitalLastQuarter'.$shareHolder->id;
            $NonCapitalLastQuarter = 'NonCapitalLastQuarter'.$shareHolder->id;
            $retainLastQuarter = 'retainLastQuarter'.$shareHolder->id;
            $reserveLastQuarter = 'reserveLastQuarter'.$shareHolder->id;
            $totalEquityLastQuarter = 'totalEquityLastQuarter'.$shareHolder->id;

            $capital = 'capital'.$shareHolder->id;
            $nonCapital = 'nonCapital'.$shareHolder->id;
            $retain = 'retain'.$shareHolder->id;
            $reserve = 'reserve'.$shareHolder->id;
            $equity = 'equity'.$shareHolder->id;

            QuarterlyPeriodCapitalInCash::create([
                'quarterly_report_id' => $quarterlyPeriod->id,
                'profile_id' => $profile->id,
                'quarterly_share_id' => $shareHolder->id,
                'currency_id' => $request->$currency_id,
                'capitalLastQuarter' => $request->$capitalLastQuarter,
                'nonCapitalLastQuarter' => $request->$NonCapitalLastQuarter,
                'retainLastQuarter' => $request->$retainLastQuarter,
                'reserveLastQuarter' => $request->$reserveLastQuarter,
                'totalEquityLastQuarter' => $request->$totalEquityLastQuarter,
                'capital' => $request->$capital,
                'nonCapital' => $request->$nonCapital,
                'retain' => $request->$retain,
                'reserve' => $request->$reserve,
                'equity' => $request->$equity,
                'totalCapital' => $request->$capitalLastQuarter + $request->$capital,
                'totalNonCapital' => $request->$NonCapitalLastQuarter + $request->$nonCapital,
                'totalRetain' => $request->$retainLastQuarter + $request->$retain,
                'totalReserve' => $request->$reserveLastQuarter + $request->$reserve,
                'totalEquity' => $request->$totalEquityLastQuarter + $request->$equity,
            ]);

            $currency_loan = 'currencyLoan'.$shareHolder->id;
            $loanType_id = 'loanType'.$shareHolder->id;

            $debtInsLast = 'debtInsLast'.$shareHolder->id;
            $newDebtLast = 'newDebtLast'.$shareHolder->id;
            $debtExtLast = 'debtExtLast'.$shareHolder->id;
            $totalDebtLast = 'totalDebtLast'.$shareHolder->id;

            $debtIns = 'debtIns'.$shareHolder->id;
            $newDebt = 'newDebt'.$shareHolder->id;
            $debtExt = 'debtExt'.$shareHolder->id;
            $debt = 'debt'.$shareHolder->id;

            QuarterlyPeriodLoan::create([
                'quarterly_report_id' => $quarterlyPeriod->id,
                'profile_id' => $profile->id,
                'quarterly_share_id' => $shareHolder->id,
                'loanType_id' => $request->$loanType_id,
                'currency_id' => $request->$currency_loan,
                'debtInsLast' => $request->$debtInsLast,
                'newDebtLast' => $request->$newDebtLast,
                'debtExtLast' => $request->$debtExtLast,
                'totalDebtLast' => $request->$totalDebtLast,
                'debtIns' => $request->$debtIns,
                'newDebt' => $request->$newDebt,
                'debtExt' => $request->$debtExt,
                'debt' => $request->$debt,
                'totalDebtIns' => $request->$loanType_id + $request->$debtIns,
                'totalNewDebt' => $request->$newDebtLast + $request->$newDebt,
                'totalDebtExt' => $request->$debtExtLast + $request->$debtExt,
                'totalDebt' => $request->$totalDebtLast + $request->$debt,
            ]);
        }
        // for store in quarterly_period_attachments
        $att1 = null;
        $LastCapitalFileSize = null;
        if ($request->file('lastQuarterCapital')) {
            $lastCapital = $request->file('lastQuarterCapital');
            $lastCapital = $this->storeAttachments($lastCapital);
            $LastCapitalFileSize = $lastCapital->fileSize;
            $att1 = $lastCapital->attachPath;
        }
        $this->createAttach($att1, $LastCapitalFileSize, 15, $quarterlyPeriod->id);

        $att2 = null;
        $CapitalFileSize = null;
        if ($request->file('QuarterCapital')) {
            $capital = $request->file('QuarterCapital');
            $capital = $this->storeAttachments($capital);
            $CapitalFileSize = $capital->fileSize;
            $att2 = $capital->attachPath;
        }
        $this->createAttach($att2, $CapitalFileSize, 16, $quarterlyPeriod->id);

        $att3 = null;
        $LastNonCapitalFileSize = null;
        if ($request->file('lastQuarterNonCapital')) {
            $lastNonCapital = $request->file('lastQuarterNonCapital');
            $lastNonCapital = $this->storeAttachments($lastNonCapital);
            $LastNonCapitalFileSize = $lastNonCapital->fileSize;
            $att3 = $lastNonCapital->attachPath;
        }
        $this->createAttach($att3, $LastNonCapitalFileSize, 13, $quarterlyPeriod->id);

        $att4 = null;
        $NonCapitalFileSize = null;
        if ($request->file('QuarterNonCapital')) {
            $NonCapital = $request->file('QuarterNonCapital');
            $NonCapital = $this->storeAttachments($NonCapital);
            $NonCapitalFileSize = $NonCapital->fileSize;
            $att4 = $NonCapital->attachPath;
        }
        $this->createAttach($att4, $NonCapitalFileSize, 14, $quarterlyPeriod->id);

        $att5 = null;
        $lastLocalLoanFileSize = null;
        if ($request->file('lastQuarterLocalLoan')) {
            $lastLocalLoan = $request->file('lastQuarterLocalLoan');
            $lastLocalLoan = $this->storeAttachments($lastLocalLoan);
            $lastLocalLoanFileSize = $lastLocalLoan->fileSize;
            $att5 = $lastLocalLoan->attachPath;
        }
        $this->createAttach($att5, $lastLocalLoanFileSize, 17, $quarterlyPeriod->id);

        $att6 = null;
        $LocalLoanFileSize = null;
        if ($request->file('QuarterLocalLoan')) {
            $LocalLoan = $request->file('QuarterLocalLoan');
            $LocalLoan = $this->storeAttachments($LocalLoan);
            $LocalLoanFileSize = $LocalLoan->fileSize;
            $att6 = $LocalLoan->attachPath;
        }
        $this->createAttach($att6, $LocalLoanFileSize, 18, $quarterlyPeriod->id);

        $att7 = null;
        $lastForeignLoanFileSize = null;
        if ($request->file('lastQuarterForeignLoan')) {
            $lastForeignLoan = $request->file('lastQuarterForeignLoan');
            $lastForeignLoan = $this->storeAttachments($lastForeignLoan);
            $lastForeignLoanFileSize = $lastForeignLoan->fileSize;
            $att7 = $lastForeignLoan->attachPath;
        }
        $this->createAttach($att7, $lastForeignLoanFileSize, 19, $quarterlyPeriod->id);

        $att8 = null;
        $ForeignLoanFileSize = null;
        if ($request->file('QuarterForeignLoan')) {
            $ForeignLoan = $request->file('QuarterForeignLoan');
            $ForeignLoan = $this->storeAttachments($ForeignLoan);
            $ForeignLoanFileSize = $ForeignLoan->fileSize;
            $att8 = $ForeignLoan->attachPath;
        }
        $this->createAttach($att8, $ForeignLoanFileSize, 20, $quarterlyPeriod->id);

        QuarterlyReportInsurance::where('profile_id', $profile->id)
            ->where('quarterly_report_id', null)
            ->update(['quarterly_report_id' => $quarterlyPeriod->id]);

        QuarterlyReportShareholder::where('profile_id', $profile->id)
            ->where('quarterly_report_id', null)
            ->update(['quarterly_report_id' => $quarterlyPeriod->id]);

        QuarterlyReportLocalEmployee::where('profile_id', $profile->id)
            ->where('quarterly_report_id', null)
            ->update(['quarterly_report_id' => $quarterlyPeriod->id]);

        QuarterlyReportProduct::where('profile_id', $profile->id)
            ->where('quarterly_report_id', null)
            ->update(['quarterly_report_id' => $quarterlyPeriod->id]);

        Alert::success('Congrats', 'Successfully Created.');

        $id = 1;

        return redirect()->route('quarterlyReportList');
    }

    public function showQuarterlyReport($id)
    {
        $quarterlyReport = QuarterlyPeriodReport::find($id);
        $region = Region::all();
        $district = District::all();
        $township = Township::all();
        $businessType = BusinessActivity::all();
        $countries = Country::all();
        $position = Position::all();

        return view('QuarterlyPerformanceReport', compact('quarterlyReport', 'region', 'district', 'township', 'businessType', 'countries', 'position'));
    }

    public function annualReportList($value = '')
    {
        $reports = AnnualReport::where('user_id', Auth::user()->id)
                    ->where('profile_id', '!=', null)
                    ->get();

        return view('annualReportList', compact('reports'));
    }

    public function createAnnualReport($value = '')
    {
        $typeOfBusiness = TypeofBusiness::all();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        // firstly pre save Annual report data one time when user create report
        $annualReport = AnnualReport::where('user_id', Auth::user()->id)
                        ->where('profile_id', null)->count();
        if ($annualReport == 0) {
            AnnualReport::create(['user_id' => Auth::user()->id]);
            ProposalAnnualEquity::create(['user_id' => Auth::user()->id]);
            FiscalYearAnnualEquity::create(['user_id' => Auth::user()->id]);
            TotalAnnualEquity::create(['user_id' => Auth::user()->id]);
            AnnualReportLoanInfo::create(['user_id' => Auth::user()->id]);
            ConstructionReceipt::create(['user_id' => Auth::user()->id]);
            HotelTourismReceipt::create(['user_id' => Auth::user()->id]);
            CostofOperation::create(['user_id' => Auth::user()->id]);
            AgricultureOilAndGasProduction::create(['user_id' => Auth::user()->id]);
            ElectricityProduction::create(['user_id' => Auth::user()->id]);
            Manpower::create(['user_id' => Auth::user()->id]);
            FinancialPosition::create(['user_id' => Auth::user()->id]);
        }

        $annualReport = AnnualReport::where('user_id', Auth::user()->id)
                        ->where('profile_id', null)->first();
        $proposalEquity = ProposalAnnualEquity::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $yearEquity = FiscalYearAnnualEquity::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $totalEquity = TotalAnnualEquity::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $annualLoan = AnnualReportLoanInfo::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $constructionReceipt = ConstructionReceipt::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $hotelReceipt = HotelTourismReceipt::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $costOfOperation = CostofOperation::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $oilAgriculture = AgricultureOilAndGasProduction::where('user_id', Auth::user()->id)->where('profile_id', null)->first();
        $electricProduct = ElectricityProduction::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $manPower = Manpower::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();
        $financialPosition = FinancialPosition::where('user_id', Auth::user()->id)
                                ->where('profile_id', null)->first();

        return view('annualReport', compact('profile', 'typeOfBusiness', 'annualReport', 'proposalEquity', 'yearEquity', 'totalEquity', 'annualLoan', 'constructionReceipt', 'hotelReceipt', 'costOfOperation', 'oilAgriculture', 'electricProduct', 'manPower', 'financialPosition'));
    }

    public function submitAnnualReport(Request $request)
    {
        AnnualReport::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'InvestorName' => $request->investorName,
                'businessType_id' => $request->typeOfBusiness,
                'FromDate' => $request->fromDate,
                'ToDate' => $request->toDate,
                'P_NameofEnterprise' => $request->proposalBusinessName,
                'NameofEnterprise' => $request->businessName,
                'P_PermitNo' => $request->permitNoProposal,
                'PermitNo' => $request->permitNo,
                'P_PermitDate' => $request->permitDateProposal,
                'PermitDate' => $request->permitDate,
                'P_BusinessType' => $request->businessTypePro,
                'BusinessType' => $request->businessType,
                'P_JVAgreeDate' => $request->jointContractPro,
                'JVAgreeDate' => $request->jointContract,
                'P_LeaseAgreeDate' => $request->constructionContractPro,
                'LeaseAgreeDate' => $request->constructionContract,
                'P_BOTAgreeDate' => $request->landLeaseContractPro,
                'BOTAgreeDate' => $request->landLeaseContract,
                'P_NoofIncorporation' => $request->noOfIncorporationPro,
                'NoofIncorporation' => $request->noOfIncorporation,
                'P_DateofIncorporation' => $request->dateofIncorporationPro,
                'DateofIncorporation' => $request->dateofIncorporation,
                'P_CompanyAddress' => $request->companyAddressPro,
                'CompanyAddress' => $request->companyAddress,
                'P_BusinessLocation' => $request->factoryAddressPro,
                'BusinessLocation' => $request->factoryAddress,
                'P_GovApprovalDate' => $request->dateOfApprovalPro,
                'GovApprovalDate' => $request->dateOfApproval,
                'P_LandLeasePayment' => $request->landLeasePayPro,
                'LandLeasePayment' => $request->landLeasePay,
                'P_LandLeaseDate' => $request->landLeasePayDatePro,
                'LandLeaseDate' => $request->landLeasePayDate,
                'P_BankGruranteeAmt' => $request->bankAmountPro,
                'BankGruranteeAmt' => $request->bankAmount,
                'P_BankGruranteeDate' => $request->bankIssueDatePro,
                'BankGruranteeDate' => $request->bankIssueDate,
                'P_BankInsuranceAmt' => $request->bankInsuranceAmtPro,
                'BankInsuranceAmt' => $request->bankInsuranceAmt,
                'P_BankInsuranceDate' => $request->insuredDatePro,
                'BankInsuranceDate' => $request->insuredDate,
                'P_NoofBuilding' => $request->noOfBuildingPro,
                'NoofBuilding' => $request->noOfBuilding,
                'P_ConstructionDate' => $request->constructionDatePro,
                'ConstructionDate' => $request->constructionDate,
                'P_ConstructionProgress' => $request->constructionProgressPro,
                'ConstructionProgress' => $request->constructionProgress,
                'P_PeriodInitialDate' => $request->constructionInititalDatePro,
                'PeriodInitialDate' => $request->constructionInititalDate,
                'P_PeriodOfficialDate' => $request->constructionOfficialDatePro,
                'PeriodOfficialDate' => $request->constructionOfficialDate,
                'P_CommencementDate' => $request->commencementDatePro,
                'CommencementDate' => $request->commencementDate,
                'P_Others' => $request->othersProposal,
                'Others' => $request->others,
            ]);
        ProposalAnnualEquity::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'PaidUpLocal' => $request->PaidUpLocal,
                'PaidUpForeignKyat' => $request->PaidUpForeignKyat,
                'PaidUpForeignUS' => $request->PaidUpForeignUS,
                'MachineLocal' => $request->MachineLocal,
                'MachineForeignKyat' => $request->MachineForeignKyat,
                'MachineForeignUS' => $request->MachineForeignUS,
                'MaterialLocal' => $request->MaterialLocal,
                'MaterialForeignKyat' => $request->MaterialForeignKyat,
                'MaterialForeignUS' => $request->MaterialForeignUS,
                'VehicleLocal' => $request->VehicleLocal,
                'VehicleForeignKyat' => $request->VehicleForeignKyat,
                'VehicleForeignUS' => $request->VehicleForeignUS,
                'LandLocal' => $request->LandLocal,
                'LandForeignKyat' => $request->LandForeignKyat,
                'LandForeignUS' => $request->LandForeignUS,
                'BuildingLocal' => $request->BuildingLocal,
                'BuildingForeignKyat' => $request->BuildingForeignKyat,
                'BuildingForeignUS' => $request->BuildingForeignUS,
                'FurnitureLocal' => $request->FurnitureLocal,
                'FurnitureForeignKyat' => $request->FurnitureForeignKyat,
                'FurnitureForeignUS' => $request->FurnitureForeignUS,
                'ShareLocal' => $request->ShareLocal,
                'ShareForeignKyat' => $request->ShareForeignKyat,
                'ShareForeignUS' => $request->ShareForeignUS,
                'TechnologyLocal' => $request->TechnologyLocal,
                'TechnologyForeignKyat' => $request->TechnologyForeignKyat,
                'TechnologyForeignUS' => $request->TechnologyForeignUS,
                'OthersLocal' => $request->OthersLocal,
                'OthersForeignKyat' => $request->OthersForeignKyat,
                'OthersForeignUS' => $request->OthersForeignUS,
                'TotalLocal' => $request->TotalProposalLocal,
                'TotalForeignKyat' => $request->TotalProposalForeignKyat,
                'TotalForeignUS' => $request->TotalProposalForeignUS,
                'TotalAmount' => $request->TotalProposalAmount,
            ]);
        FiscalYearAnnualEquity::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'PaidUpLocal' => $request->PaidUpLocal_Y,
                'PaidUpForeignKyat' => $request->PaidUpForeignKyat_Y,
                'PaidUpForeignUS' => $request->PaidUpForeignUS_Y,
                'MachineLocal' => $request->MachineLocal_Y,
                'MachineForeignKyat' => $request->MachineForeignKyat_Y,
                'MachineForeignUS' => $request->MachineForeignUS_Y,
                'MaterialLocal' => $request->MaterialLocal_Y,
                'MaterialForeignKyat' => $request->MaterialForeignKyat_Y,
                'MaterialForeignUS' => $request->MaterialForeignUS_Y,
                'VehicleLocal' => $request->VehicleLocal_Y,
                'VehicleForeignKyat' => $request->VehicleForeignKyat_Y,
                'VehicleForeignUS' => $request->VehicleForeignUS_Y,
                'LandLocal' => $request->LandLocal_Y,
                'LandForeignKyat' => $request->LandForeignKyat_Y,
                'LandForeignUS' => $request->LandForeignUS_Y,
                'BuildingLocal' => $request->BuildingLocal_Y,
                'BuildingForeignKyat' => $request->BuildingForeignKyat_Y,
                'BuildingForeignUS' => $request->BuildingForeignUS_Y,
                'FurnitureLocal' => $request->FurnitureLocal_Y,
                'FurnitureForeignKyat' => $request->FurnitureForeignKyat_Y,
                'FurnitureForeignUS' => $request->FurnitureForeignUS_Y,
                'ShareLocal' => $request->ShareLocal_Y,
                'ShareForeignKyat' => $request->ShareForeignKyat_Y,
                'ShareForeignUS' => $request->ShareForeignUS_Y,
                'TechnologyLocal' => $request->TechnologyLocal_Y,
                'TechnologyForeignKyat' => $request->TechnologyForeignKyat_Y,
                'TechnologyForeignUS' => $request->TechnologyForeignUS_Y,
                'OthersLocal' => $request->OthersLocal_Y,
                'OthersForeignKyat' => $request->OthersForeignKyat_Y,
                'OthersForeignUS' => $request->OthersForeignUS_Y,
                'TotalLocal' => $request->TotalLocal_Y,
                'TotalForeignKyat' => $request->TotalForeignKyat_Y,
                'TotalForeignUS' => $request->TotalForeignUS_Y,
                'TotalAmount' => $request->TotalAmount_Y,
            ]);
        TotalAnnualEquity::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'PaidUpLocal' => $request->PaidUpLocal_T,
                'PaidUpForeignKyat' => $request->PaidUpForeignKyat_T,
                'PaidUpForeignUS' => $request->PaidUpForeignUS_T,
                'MachineLocal' => $request->MachineLocal_T,
                'MachineForeignKyat' => $request->MachineForeignKyat_T,
                'MachineForeignUS' => $request->MachineForeignUS_T,
                'MaterialLocal' => $request->MaterialLocal_T,
                'MaterialForeignKyat' => $request->MaterialForeignKyat_T,
                'MaterialForeignUS' => $request->MaterialForeignUS_T,
                'VehicleLocal' => $request->VehicleLocal_T,
                'VehicleForeignKyat' => $request->VehicleForeignKyat_T,
                'VehicleForeignUS' => $request->VehicleForeignUS_T,
                'LandLocal' => $request->LandLocal_T,
                'LandForeignKyat' => $request->LandForeignKyat_T,
                'LandForeignUS' => $request->LandForeignUS_T,
                'BuildingLocal' => $request->BuildingLocal_T,
                'BuildingForeignKyat' => $request->BuildingForeignKyat_T,
                'BuildingForeignUS' => $request->BuildingForeignUS_T,
                'FurnitureLocal' => $request->FurnitureLocal_T,
                'FurnitureForeignKyat' => $request->FurnitureForeignKyat_T,
                'FurnitureForeignUS' => $request->FurnitureForeignUS_T,
                'ShareLocal' => $request->ShareLocal_T,
                'ShareForeignKyat' => $request->ShareForeignKyat_T,
                'ShareForeignUS' => $request->ShareForeignUS_T,
                'TechnologyLocal' => $request->TechnologyLocal_T,
                'TechnologyForeignKyat' => $request->TechnologyForeignKyat_T,
                'TechnologyForeignUS' => $request->TechnologyForeignUS_T,
                'OthersLocal' => $request->OthersLocal_T,
                'OthersForeignKyat' => $request->OthersForeignKyat_T,
                'OthersForeignUS' => $request->OthersForeignUS_T,
                'TotalLocal' => $request->TotalLocal_T,
                'TotalForeignKyat' => $request->TotalForeignKyat_T,
                'TotalForeignUS' => $request->TotalForeignUS_T,
                'TotalAmount' => $request->TotalAmount_T,
            ]);
        AnnualReportLoanInfo::where('user_id', Auth::user()->id)
                ->where('profile_id', null)->update([
                    'ProposalLoanPrincipal' => $request->ProposalLoanPrincipal,
                    'ProposalLoanInterest' => $request->ProposalLoanInterest,
                    'ProposalForeignPrincipal' => $request->ProposalForeignPrincipal,
                    'ProposalForeignInterest' => $request->ProposalForeignInterest,
                    'FiscalYearLoanPrincipal' => $request->FiscalYearLoanPrincipal,
                    'FiscalYearLoanInterest' => $request->FiscalYearLoanInterest,
                    'FiscalYearForeignPrincipal' => $request->FiscalYearForeignPrincipal,
                    'FiscalYearForeignInterest' => $request->FiscalYearForeignInterest,
                    'DebtLoanPrincipal' => $request->DebtLoanPrincipal,
                    'DebtLoanInterest' => $request->DebtLoanInterest,
                    'DebtForeignPrincipal' => $request->DebtForeignPrincipal,
                    'DebtForeignInterest' => $request->DebtForeignInterest,
                ]);
        ConstructionReceipt::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'LastYearStart' => $request->LastYearStart_C,
                'LastYearEnd' => $request->LastYearEnd_C,
                'CurrentYearStart' => $request->CurrentYearStart_C,
                'CurrentYearEnd' => $request->CurrentYearEnd_C,
                'EstimatedYearStart' => $request->EstimatedYearStart_C,
                'EstimatedYearEnd' => $request->EstimatedYearEnd_C,
                'LastYearLandUse' => $request->LastYearLandUse_C,
                'CurrentLandUse' => $request->CurrentLandUse_C,
                'EstimatedLandUse' => $request->EstimatedLandUse_C,
                'LastYearVehicle' => $request->LastYearVehicle_C,
                'CurrentVehicle' => $request->CurrentVehicle_C,
                'EstimatedVehicle' => $request->EstimatedVehicle_C,
                'LastYearVehicleMedium' => $request->LastYearVehicleMedium_C,
                'CurrentVehicleMedium' => $request->CurrentVehicleMedium_C,
                'EstimatedVehicleMedium' => $request->EstimatedVehicleMedium_C,
                'LastYearPessengerBus' => $request->LastYearPessengerBus_C,
                'CurrentPessengerBus' => $request->CurrentPessengerBus_C,
                'EstimatedPessengerBus' => $request->EstimatedPessengerBus_C,
                'LastYearTruckMedium' => $request->LastYearTruckMedium_C,
                'CurrentTruckMedium' => $request->CurrentTruckMedium_C,
                'EstimatedTruckMedium' => $request->EstimatedTruckMedium_C,
                'LastYearTruckLarge' => $request->LastYearTruckLarge_C,
                'CurrentTruckLarge' => $request->CurrentTruckLarge_C,
                'EstimatedTruckLarge' => $request->EstimatedTruckLarge_C,
                'LastYearBridgeUse' => $request->LastYearBridgeUse_C,
                'CurrentBridgeUse' => $request->CurrentBridgeUse_C,
                'EstimatedBridgeUse' => $request->EstimatedBridgeUse_C,
                'LastYearIncome' => $request->LastYearIncome_C,
                'CurrentIncome' => $request->CurrentIncome_C,
                'EstimatedIncome' => $request->EstimatedIncome_C,
                'LastYearOthers' => $request->LastYearOthers_C,
                'CurrentOthers' => $request->CurrentOthers_C,
                'EstimatedOthers' => $request->EstimatedOthers_C,
            ]);
        HotelTourismReceipt::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'LastYearStart' => $request->LastYearStart_H,
                'LastYearEnd' => $request->LastYearEnd_H,
                'CurrentYearStart' => $request->CurrentYearStart_H,
                'CurrentYearEnd' => $request->CurrentYearEnd_H,
                'EstimatedYearStart' => $request->EstimatedYearStart_H,
                'EstimatedYearEnd' => $request->EstimatedYearEnd_H,
                'LastYearRoomRentFee' => $request->LastYearRoomRentFee_H,
                'CurrentRoomRentFee' => $request->CurrentRoomRentFee_H,
                'EstimatedRoomRentFee' => $request->EstimatedRoomRentFee_H,
                'LastYearFoodIncome' => $request->LastYearFoodIncome_H,
                'CurrentFoodIncome' => $request->CurrentFoodIncome_H,
                'EstimatedFoodIncome' => $request->EstimatedFoodIncome_H,
                'LastYearCarRentFee' => $request->LastYearCarRentFee_H,
                'CurrentCarRentFee' => $request->CurrentCarRentFee_H,
                'EstimatedCarRentFee' => $request->EstimatedCarRentFee_H,
                'LastYearOperationFee' => $request->LastYearOperationFee_H,
                'CurrentOperationFee' => $request->CurrentOperationFee_H,
                'EstimatedOperationFee' => $request->EstimatedOperationFee_H,
                'LastYearOthers' => $request->LastYearOthers_H,
                'CurrentOthers' => $request->CurrentOthers_H,
                'EstimatedOthers' => $request->EstimatedOthers_H,
            ]);
        AgricultureOilAndGasProduction::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'LastYearStart' => $request->LastYearStart_AO,
                'LastYearEnd' => $request->LastYearEnd_AO,
                'CurrentYearStart' => $request->CurrentYearStart_AO,
                'CurrentYearEnd' => $request->CurrentYearEnd_AO,
                'EstimatedYearStart' => $request->EstimatedYearStart_AO,
                'EstimatedYearEnd' => $request->EstimatedYearEnd_AO,
                'ProductionCounting' => $request->ProductionCounting,
                'LastYearProductionQty' => $request->LastYearProductionQty,
                'LastYearProductionAmt' => $request->LastYearProductionAmt,
                'CurrentProductionQty' => $request->CurrentProductionQty,
                'CurrentProductionAmt' => $request->CurrentProductionAmt,
                'EstimatedProductionQty' => $request->EstimatedProductionQty,
                'EstimatedProductionAmt' => $request->EstimatedProductionAmt,
                'ExportCounting' => $request->ExportCounting,
                'LastYearExportQty' => $request->LastYearExportQty,
                'LastYearExportAmt' => $request->LastYearExportAmt,
                'CurrentExportQty' => $request->CurrentExportQty,
                'CurrentExportAmt' => $request->CurrentExportAmt,
                'EstimatedExportQty' => $request->EstimatedExportQty,
                'EstimatedExportAmt' => $request->EstimatedExportAmt,
                'SaleCountingUS' => $request->SaleCountingUS,
                'LastYearSaleQtyUS' => $request->LastYearSaleQtyUS,
                'LastYearSaleAmtUS' => $request->LastYearSaleAmtUS,
                'CurrentSaleQtyUS' => $request->CurrentSaleQtyUS,
                'CurrentSaleAmtUS' => $request->CurrentSaleAmtUS,
                'EstimatedSaleQtyUS' => $request->EstimatedSaleQtyUS,
                'EstimatedSaleAmtUS' => $request->EstimatedSaleAmtUS,
                'SaleCountingKyat' => $request->SaleCountingKyat,
                'LastYearSaleQtyKyat' => $request->LastYearSaleQtyKyat,
                'LastYearSaleAmtKyat' => $request->LastYearSaleAmtKyat,
                'CurrentSaleQtyKyat' => $request->CurrentSaleQtyKyat,
                'CurrentSaleAmtKyat' => $request->CurrentSaleAmtKyat,
                'EstimatedSaleQtyKyat' => $request->EstimatedSaleQtyKyat,
                'EstimatedSaleAmtKyat' => $request->EstimatedSaleAmtKyat,
            ]);
        ElectricityProduction::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'LastYearStart' => $request->LastYearStart_E,
                'LastYearEnd' => $request->LastYearEnd_E,
                'CurrentYearStart' => $request->CurrentYearStart_E,
                'CurrentYearEnd' => $request->CurrentYearEnd_E,
                'EstimatedYearStart' => $request->EstimatedYearStart_E,
                'EstimatedYearEnd' => $request->EstimatedYearEnd_E,
                'AmtofElecCounting' => $request->AmtofElecCounting,
                'LastYearAmtofElecQty' => $request->LastYearAmtofElecQty,
                'LastYearAmtofElecAmt' => $request->LastYearAmtofElecAmt,
                'CurrentAmtofElecQty' => $request->CurrentAmtofElecQty,
                'CurrentAmtofElecAmt' => $request->CurrentAmtofElecAmt,
                'EstimatedAmtofElecQty' => $request->EstimatedAmtofElecQty,
                'EstimatedAmtofElecAmt' => $request->EstimatedAmtofElecAmt,
                'LossInProductCounting' => $request->LossInProductCounting,
                'LastYearLossInProductQty' => $request->LastYearLossInProductQty,
                'LastYearLossInProductAmt' => $request->LastYearLossInProductAmt,
                'CurrentLossInProductQty' => $request->CurrentLossInProductQty,
                'CurrentLossInProductAmt' => $request->CurrentLossInProductAmt,
                'EstimatedLossInProductQty' => $request->EstimatedLossInProductQty,
                'EstimatedLossInProductAmt' => $request->EstimatedLossInProductAmt,
                'EmissionOfElecCounting' => $request->EmissionOfElecCounting,
                'LastYearEmissionOfElecQty' => $request->LastYearEmissionOfElecQty,
                'LastYearEmissionOfElecAmt' => $request->LastYearEmissionOfElecAmt,
                'CurrentEmissionOfElecQty' => $request->CurrentEmissionOfElecQty,
                'CurrentEmissionOfElecAmt' => $request->CurrentEmissionOfElecAmt,
                'EstimatedEmissionOfElecQty' => $request->EstimatedEmissionOfElecQty,
                'EstimatedEmissionOfElecAmt' => $request->EstimatedEmissionOfElecAmt,
                'AmtOfElecGovCounting' => $request->AmtOfElecGovCounting,
                'LastYearAmtOfElecGovQty' => $request->LastYearAmtOfElecGovQty,
                'LastYearAmtOfElecGovAmt' => $request->LastYearAmtOfElecGovAmt,
                'CurrentAmtOfElecGovQty' => $request->CurrentAmtOfElecGovQty,
                'CurrentAmtOfElecGovAmt' => $request->CurrentAmtOfElecGovAmt,
                'EstimatedAmtOfElecGovQty' => $request->EstimatedAmtOfElecGovQty,
                'EstimatedAmtOfElecGovAmt' => $request->EstimatedAmtOfElecGovAmt,
                'AmtOfElecPublicCounting' => $request->AmtOfElecPublicCounting,
                'LastYearAmtOfElecPublicQty' => $request->LastYearAmtOfElecPublicQty,
                'LastYearAmtOfElecPublicAmt' => $request->LastYearAmtOfElecPublicAmt,
                'CurrentAmtOfElecPublicQty' => $request->CurrentAmtOfElecPublicQty,
                'CurrentAmtOfElecPublicAmt' => $request->CurrentAmtOfElecPublicAmt,
                'EstimatedAmtOfElecPublicQty' => $request->EstimatedAmtOfElecPublicQty,
                'EstimatedAmtOfElecPublicAmt' => $request->EstimatedAmtOfElecPublicAmt,
                'AmtOfElecStaffCounting' => $request->AmtOfElecStaffCounting,
                'LastYearAmtOfElecStaffQty' => $request->LastYearAmtOfElecStaffQty,
                'LastYearAmtOfElecStaffAmt' => $request->LastYearAmtOfElecStaffAmt,
                'CurrentAmtOfElecStaffQty' => $request->CurrentAmtOfElecStaffQty,
                'CurrentAmtOfElecStaffAmt' => $request->CurrentAmtOfElecStaffAmt,
                'EstimatedAmtOfElecStaffQty' => $request->EstimatedAmtOfElecStaffQty,
                'EstimatedAmtOfElecStaffAmt' => $request->EstimatedAmtOfElecStaffAmt,
                'AmtOfElecCommercialCounting' => $request->AmtOfElecCommercialCounting,
                'LastYearAmtOfElecCommercialQty' => $request->LastYearAmtOfElecCommercialQty,
                'LastYearAmtOfElecCommercialAmt' => $request->LastYearAmtOfElecCommercialAmt,
                'CurrentAmtOfElecCommercialQty' => $request->CurrentAmtOfElecCommercialQty,
                'CurrentAmtOfElecCommercialAmt' => $request->CurrentAmtOfElecCommercialAmt,
                'EstimatedAmtOfElecCommercialQty' => $request->EstimatedAmtOfElecCommercialQty,
                'EstimatedAmtOfElecCommercialAmt' => $request->EstimatedAmtOfElecCommercialAmt,
            ]);
        CostofOperation::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'LastYearStart' => $request->LastYearStart_Cost,
                'LastYearEnd' => $request->LastYearEnd_Cost,
                'CurrentYearStart' => $request->CurrentYearStart_Cost,
                'CurrentYearEnd' => $request->CurrentYearEnd_Cost,
                'EstimatedYearStart' => $request->EstimatedYearStart_Cost,
                'EstimatedYearEnd' => $request->EstimatedYearEnd_Cost,
                'LastYearMaintenceCostKyat' => $request->LastYearMaintenceCostKyat,
                'LastYearMaintenceCostUS' => $request->LastYearMaintenceCostUS,
                'CurrentMaintenceCostKyat' => $request->CurrentMaintenceCostKyat,
                'CurrentMaintenceCostUS' => $request->CurrentMaintenceCostUS,
                'EstimatedMaintenceCostKyat' => $request->EstimatedMaintenceCostKyat,
                'EstimatedMaintenceCostUS' => $request->EstimatedMaintenceCostUS,
                'LastYearDepositKyat' => $request->LastYearDepositKyat,
                'LastYearDepositUS' => $request->LastYearDepositUS,
                'CurrentDepositKyat' => $request->CurrentDepositKyat,
                'CurrentDepositUS' => $request->CurrentDepositUS,
                'EstimatedDepositKyat' => $request->EstimatedDepositKyat,
                'EstimatedDepositUS' => $request->EstimatedDepositUS,
                'LastYearRoomRentKyat' => $request->LastYearRoomRentKyat,
                'LastYearRoomRentUS' => $request->LastYearRoomRentUS,
                'CurrentRoomRentKyat' => $request->CurrentRoomRentKyat,
                'CurrentRoomRentUS' => $request->CurrentRoomRentUS,
                'EstimatedRoomRentKyat' => $request->EstimatedRoomRentKyat,
                'EstimatedRoomRentUS' => $request->EstimatedRoomRentUS,
                'LastYearFoodKyat' => $request->LastYearFoodKyat,
                'LastYearFoodUS' => $request->LastYearFoodUS,
                'CurrentFoodKyat' => $request->CurrentFoodKyat,
                'CurrentFoodUS' => $request->CurrentFoodUS,
                'EstimatedFoodKyat' => $request->EstimatedFoodKyat,
                'EstimatedFoodUS' => $request->EstimatedFoodUS,
                'LastYearLandLeaseKyat' => $request->LastYearLandLeaseKyat,
                'LastYearLandLeaseUS' => $request->LastYearLandLeaseUS,
                'CurrentLandLeaseKyat' => $request->CurrentLandLeaseKyat,
                'CurrentLandLeaseUS' => $request->CurrentLandLeaseUS,
                'EstimatedLandLeaseKyat' => $request->EstimatedLandLeaseKyat,
                'EstimatedLandLeaseUS' => $request->EstimatedLandLeaseUS,
                'LastYearRawKyat' => $request->LastYearRawKyat,
                'LastYearRawUS' => $request->LastYearRawUS,
                'CurrentRawKyat' => $request->CurrentRawKyat,
                'CurrentRawUS' => $request->CurrentRawUS,
                'EstimatedRawKyat' => $request->EstimatedRawKyat,
                'EstimatedRawUS' => $request->EstimatedRawUS,
                'LastYearLabourCostKyat' => $request->LastYearLabourCostKyat,
                'LastYearLabourCostUS' => $request->LastYearLabourCostUS,
                'CurrentLabourCostKyat' => $request->CurrentLabourCostKyat,
                'CurrentLabourCostUS' => $request->CurrentLabourCostUS,
                'EstimatedLabourCostKyat' => $request->EstimatedLabourCostKyat,
                'EstimatedLabourCostUS' => $request->EstimatedLabourCostUS,
                'LastYearFactoryCostKyat' => $request->LastYearFactoryCostKyat,
                'LastYearFactoryCostUS' => $request->LastYearFactoryCostUS,
                'CurrentFactoryCostKyat' => $request->CurrentFactoryCostKyat,
                'CurrentFactoryCostUS' => $request->CurrentFactoryCostUS,
                'EstimatedFactoryCostKyat' => $request->EstimatedFactoryCostKyat,
                'EstimatedFactoryCostUS' => $request->EstimatedFactoryCostUS,
                'LastYearDistributionCostKyat' => $request->LastYearDistributionCostKyat,
                'LastYearDistributionCostUS' => $request->LastYearDistributionCostUS,
                'CurrentDistributionCostKyat' => $request->CurrentDistributionCostKyat,
                'CurrentDistributionCostUS' => $request->CurrentDistributionCostUS,
                'EstimatedDistributionCostKyat' => $request->EstimatedDistributionCostKyat,
                'EstimatedDistributionCostUS' => $request->EstimatedDistributionCostUS,
                'LastYearOperationCostKyat' => $request->LastYearOperationCostKyat,
                'LastYearOperationCostUS' => $request->LastYearOperationCostUS,
                'CurrentOperationCostKyat' => $request->CurrentOperationCostKyat,
                'CurrentOperationCostUS' => $request->CurrentOperationCostUS,
                'EstimatedOperationCostKyat' => $request->EstimatedOperationCostKyat,
                'EstimatedOperationCostUS' => $request->EstimatedOperationCostUS,
                'LastYearRawKyat' => $request->LastYearRawKyat,
                'LastYearRawUS' => $request->LastYearRawUS,
                'CurrentRawKyat' => $request->CurrentRawKyat,
                'CurrentRawUS' => $request->CurrentRawUS,
                'EstimatedRawKyat' => $request->EstimatedRawKyat,
                'EstimatedRawUS' => $request->EstimatedRawUS,
                'LastYearLabourCostKyat' => $request->LastYearLabourCostKyat,
                'LastYearLabourCostUS' => $request->LastYearLabourCostUS,
                'CurrentLabourCostKyat' => $request->CurrentLabourCostKyat,
                'CurrentLabourCostUS' => $request->CurrentLabourCostUS,
                'EstimatedLabourCostKyat' => $request->EstimatedLabourCostKyat,
                'EstimatedLabourCostUS' => $request->EstimatedLabourCostUS,
                'LastYearFactoryCostKyat' => $request->LastYearFactoryCostKyat,
                'LastYearFactoryCostUS' => $request->LastYearFactoryCostUS,
                'CurrentFactoryCostKyat' => $request->CurrentFactoryCostKyat,
                'CurrentFactoryCostUS' => $request->CurrentFactoryCostUS,
                'EstimatedFactoryCostKyat' => $request->EstimatedFactoryCostKyat,
                'EstimatedFactoryCostUS' => $request->EstimatedFactoryCostUS,
                'LastYearDistributionCostKyat' => $request->LastYearDistributionCostKyat,
                'LastYearDistributionCostUS' => $request->LastYearDistributionCostUS,
                'CurrentDistributionCostKyat' => $request->CurrentDistributionCostKyat,
                'CurrentDistributionCostUS' => $request->CurrentDistributionCostUS,
                'EstimatedDistributionCostKyat' => $request->EstimatedDistributionCostKyat,
                'EstimatedDistributionCostUS' => $request->EstimatedDistributionCostUS,
                'LastYearOperationCostKyat' => $request->LastYearOperationCostKyat,
                'LastYearOperationCostUS' => $request->LastYearOperationCostUS,
                'CurrentOperationCostKyat' => $request->CurrentOperationCostKyat,
                'CurrentOperationCostUS' => $request->CurrentOperationCostUS,
                'EstimatedOperationCostKyat' => $request->EstimatedOperationCostKyat,
                'EstimatedOperationCostUS' => $request->EstimatedOperationCostUS,
                'LastYearSalaryKyat' => $request->LastYearSalaryKyat,
                'LastYearSalaryUS' => $request->LastYearSalaryUS,
                'CurrentSalaryKyat' => $request->CurrentSalaryKyat,
                'CurrentSalaryUS' => $request->CurrentSalaryUS,
                'EstimatedSalaryKyat' => $request->EstimatedSalaryKyat,
                'EstimatedSalaryUS' => $request->EstimatedSalaryUS,
                'LastYearServiceCostKyat' => $request->LastYearServiceCostKyat,
                'LastYearServiceCostUS' => $request->LastYearServiceCostUS,
                'CurrentServiceCostKyat' => $request->CurrentServiceCostKyat,
                'CurrentServiceCostUS' => $request->CurrentServiceCostUS,
                'EstimatedServiceCostKyat' => $request->EstimatedServiceCostKyat,
                'EstimatedServiceCostUS' => $request->EstimatedServiceCostUS,
                'LastYearAdminCostKyat' => $request->LastYearAdminCostKyat,
                'LastYearAdminCostUS' => $request->LastYearAdminCostUS,
                'CurrentAdminCostKyat' => $request->CurrentAdminCostKyat,
                'CurrentAdminCostUS' => $request->CurrentAdminCostUS,
                'EstimatedAdminCostKyat' => $request->EstimatedAdminCostKyat,
                'EstimatedAdminCostUS' => $request->EstimatedAdminCostUS,
                'LastYearOtherCostKyat' => $request->LastYearOtherCostKyat,
                'LastYearOtherCostUS' => $request->LastYearOtherCostUS,
                'CurrentOtherCostKyat' => $request->CurrentOtherCostKyat,
                'CurrentOtherCostUS' => $request->CurrentOtherCostUS,
                'EstimatedOtherCostKyat' => $request->EstimatedOtherCostKyat,
                'EstimatedOtherCostUS' => $request->EstimatedOtherCostUS,
                'LastYearInsuranceKyat' => $request->LastYearInsuranceKyat,
                'LastYearInsuranceUS' => $request->LastYearInsuranceUS,
                'CurrentInsuranceKyat' => $request->CurrentInsuranceKyat,
                'CurrentInsuranceUS' => $request->CurrentInsuranceUS,
                'EstimatedInsuranceKyat' => $request->EstimatedInsuranceKyat,
                'EstimatedInsuranceUS' => $request->EstimatedInsuranceUS,
                'LastYearDepreciationKyat' => $request->LastYearDepreciationKyat,
                'LastYearDepreciationUS' => $request->LastYearDepreciationUS,
                'CurrentDepreciationKyat' => $request->CurrentDepreciationKyat,
                'CurrentDepreciationUS' => $request->CurrentDepreciationUS,
                'EstimatedDepreciationKyat' => $request->EstimatedDepreciationKyat,
                'EstimatedDepreciationUS' => $request->EstimatedDepreciationUS,
                'LastYearInterestKyat' => $request->LastYearInterestKyat,
                'LastYearInterestUS' => $request->LastYearInterestUS,
                'CurrentInterestKyat' => $request->CurrentInterestKyat,
                'CurrentInterestUS' => $request->CurrentInterestUS,
                'EstimatedInterestKyat' => $request->EstimatedInterestKyat,
                'EstimatedInterestUS' => $request->EstimatedInterestUS,
                'LastYearCommercialTaxKyat' => $request->LastYearCommercialTaxKyat,
                'LastYearCommercialTaxUS' => $request->LastYearCommercialTaxUS,
                'CurrentCommercialTaxKyat' => $request->CurrentCommercialTaxKyat,
                'CurrentCommercialTaxUS' => $request->CurrentCommercialTaxUS,
                'EstimatedCommercialTaxKyat' => $request->EstimatedCommercialTaxKyat,
                'EstimatedCommercialTaxUS' => $request->EstimatedCommercialTaxUS,
                'LastYearIncomeTaxKyat' => $request->LastYearIncomeTaxKyat,
                'LastYearIncomeTaxUS' => $request->LastYearIncomeTaxUS,
                'CurrentIncomeTaxKyat' => $request->CurrentIncomeTaxKyat,
                'CurrentIncomeTaxUS' => $request->CurrentIncomeTaxUS,
                'EstimatedIncomeTaxKyat' => $request->EstimatedIncomeTaxKyat,
                'EstimatedIncomeTaxUS' => $request->EstimatedIncomeTaxUS,
                'LastYearOtherKyat' => $request->LastYearOtherKyat,
                'LastYearOtherUS' => $request->LastYearOtherUS,
                'CurrentOtherKyat' => $request->CurrentOtherKyat,
                'CurrentOtherUS' => $request->CurrentOtherUS,
                'EstimatedOtherKyat' => $request->EstimatedOtherKyat,
                'EstimatedOtherUS' => $request->EstimatedOtherUS,
                'LastYearTotalKyat' => $request->LastYearTotalKyat,
                'LastYearTotalUS' => $request->LastYearTotalUS,
                'CurrentTotalKyat' => $request->CurrentTotalKyat,
                'CurrentTotalUS' => $request->CurrentTotalUS,
                'EstimatedTotalKyat' => $request->EstimatedTotalKyat,
                'EstimatedTotalUS' => $request->EstimatedTotalUS,
            ]);
        Manpower::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'ExecutiveSalary' => $request->ExecutiveSalary,
                'ExecutiveProposalLocal' => $request->ExecutiveProposalLocal,
                'ExecutiveProposalExpatriate' => $request->ExecutiveProposalExpatriate,
                'ExecutiveAppointedLocal' => $request->ExecutiveAppointedLocal,
                'ExecutiveAppointedExpatriate' => $request->ExecutiveAppointedExpatriate,
                'ManagerSalary' => $request->ManagerSalary,
                'ManagerProposalLocal' => $request->ManagerProposalLocal,
                'ManagerProposalExpatriate' => $request->ManagerProposalExpatriate,
                'ManagerAppointedLocal' => $request->ManagerAppointedLocal,
                'ManagerAppointedExpatriate' => $request->ManagerAppointedExpatriate,
                'ProfessionSalary' => $request->ProfessionSalary,
                'ProfessionProposalLocal' => $request->ProfessionProposalLocal,
                'ProfessionProposalExpatriate' => $request->ProfessionProposalExpatriate,
                'ProfessionAppointedLocal' => $request->ProfessionAppointedLocal,
                'ProfessionAppointedExpatriate' => $request->ProfessionAppointedExpatriate,
                'TechnicalSalary' => $request->TechnicalSalary,
                'TechnicalProposalLocal' => $request->TechnicalProposalLocal,
                'TechnicalProposalExpatriate' => $request->TechnicalProposalExpatriate,
                'TechnicalAppointedLocal' => $request->TechnicalAppointedLocal,
                'TechnicalAppointedExpatriate' => $request->TechnicalAppointedExpatriate,
                'AdvisorSalary' => $request->AdvisorSalary,
                'AdvisorProposalLocal' => $request->AdvisorProposalLocal,
                'AdvisorProposalExpatriate' => $request->AdvisorProposalExpatriate,
                'AdvisorAppointedLocal' => $request->AdvisorAppointedLocal,
                'AdvisorAppointedExpatriate' => $request->AdvisorAppointedExpatriate,
                'SkilledSalary' => $request->SkilledSalary,
                'SkilledProposalLocal' => $request->SkilledProposalLocal,
                'SkilledProposalExpatriate' => $request->SkilledProposalExpatriate,
                'SkilledAppointedLocal' => $request->SkilledAppointedLocal,
                'SkilledAppointedExpatriate' => $request->SkilledAppointedExpatriate,
                'UnskilledSalary' => $request->UnskilledSalary,
                'UnskilledProposalLocal' => $request->UnskilledProposalLocal,
                'UnskilledProposalExpatriate' => $request->UnskilledProposalExpatriate,
                'UnskilledAppointedLocal' => $request->UnskilledAppointedLocal,
                'UnskilledAppointedExpatriate' => $request->UnskilledAppointedExpatriate,
                'SalaryRateTotal' => $request->SalaryRateTotal,
                'ProposalLocalTotal' => $request->ProposalLocalTotal,
                'ProposalExpatriateTotal' => $request->ProposalExpatriateTotal,
                'AppointedLocalTotal' => $request->AppointedLocalTotal,
                'AppointedExpatriateTotal' => $request->AppointedExpatriateTotal,
            ]);
        FinancialPosition::where('user_id', Auth::user()->id)
            ->where('profile_id', null)->update([
                'LastYearStart' => $request->LastYearStart_F,
                'LastYearEnd' => $request->LastYearEnd_F,
                'CurrentYearStart' => $request->CurrentYearStart_F,
                'CurrentYearEnd' => $request->CurrentYearEnd_F,
                'EstimatedYearStart' => $request->EstimatedYearStart_F,
                'EstimatedYearEnd' => $request->EstimatedYearEnd_F,
                'LastYearIncomeKyat' => $request->LastYearIncomeKyat,
                'CurrentIncomeKyat' => $request->CurrentIncomeKyat,
                'EstimatedIncomeKyat' => $request->EstimatedIncomeKyat,
                'LastYearIncomeUS' => $request->LastYearIncomeUS,
                'CurrentIncomeUS' => $request->CurrentIncomeUS,
                'EstimatedIncomeUS' => $request->EstimatedIncomeUS,
                'LastYearExpendKyat' => $request->LastYearExpendKyat,
                'CurrentExpendKyat' => $request->CurrentExpendKyat,
                'EstimatedExpendKyat' => $request->EstimatedExpendKyat,
                'LastYearExpendUS' => $request->LastYearExpendUS,
                'CurrentExpendUS' => $request->CurrentExpendUS,
                'EstimatedExpendUS' => $request->EstimatedExpendUS,
                'LastYearProfitPreTaxKyat' => $request->LastYearProfitPreTaxKyat,
                'CurrentProfitPreTaxKyat' => $request->CurrentProfitPreTaxKyat,
                'EstimatedProfitPreTaxKyat' => $request->EstimatedProfitPreTaxKyat,
                'LastYearProfitPreTaxUS' => $request->LastYearProfitPreTaxUS,
                'CurrentProfitPreTaxUS' => $request->CurrentProfitPreTaxUS,
                'EstimatedProfitPreTaxUS' => $request->EstimatedProfitPreTaxUS,
                'LastYearCommercialTaxKyat' => $request->LastYearCommercialTaxKyat,
                'CurrentCommercialTaxKyat' => $request->CurrentCommercialTaxKyat,
                'EstimatedCommercialTaxKyat' => $request->EstimatedCommercialTaxKyat,
                'LastYearCommercialTaxUS' => $request->LastYearCommercialTaxUS,
                'CurrentCommercialTaxUS' => $request->CurrentCommercialTaxUS,
                'EstimatedCommercialTaxUS' => $request->EstimatedCommercialTaxUS,
                'LastYearIncomeTaxKyat' => $request->LastYearIncomeTaxKyat,
                'CurrentIncomeTaxKyat' => $request->CurrentIncomeTaxKyat,
                'EstimatedIncomeTaxKyat' => $request->EstimatedIncomeTaxKyat,
                'LastYearIncomeTaxUS' => $request->LastYearIncomeTaxUS,
                'CurrentIncomeTaxUS' => $request->CurrentIncomeTaxUS,
                'EstimatedIncomeTaxUS' => $request->EstimatedIncomeTaxUS,
                'LastYearProfitPostTaxKyat' => $request->LastYearProfitPostTaxKyat,
                'CurrentProfitPostTaxKyat' => $request->CurrentProfitPostTaxKyat,
                'EstimatedProfitPostTaxKyat' => $request->EstimatedProfitPostTaxKyat,
                'LastYearProfitPostTaxUS' => $request->LastYearProfitPostTaxUS,
                'CurrentProfitPostTaxUS' => $request->CurrentProfitPostTaxUS,
                'EstimatedProfitPostTaxUS' => $request->EstimatedProfitPostTaxUS,
                'FinancialLastYearTotalKyat' => $request->FinancialLastYearTotalKyat,
                'FinancialLastYearTotalUS' => $request->FinancialLastYearTotalUS,
                'FinancialCurrentTotalKyat' => $request->FinancialCurrentTotalKyat,
                'FinancialCurrentTotalUS' => $request->FinancialCurrentTotalUS,
                'FinancialEstimatedTotalKyat' => $request->FinancialEstimatedTotalKyat,
                'FinancialEstimatedTotalUS' => $request->FinancialEstimatedTotalUS,
            ]);
        if ($request->btnSubmit) {
            $profile = Profile::where('user_id', Auth::user()->id)->first();
            $profile_id = $profile->id;
            AnnualReport::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            ProposalAnnualEquity::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            FiscalYearAnnualEquity::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            TotalAnnualEquity::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            AnnualReportLoanInfo::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            ConstructionReceipt::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            HotelTourismReceipt::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            CostofOperation::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            AgricultureOilAndGasProduction::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            ElectricityProduction::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            Manpower::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);
            FinancialPosition::where('user_id', Auth::user()->id)
                            ->where('profile_id', null)
                            ->update(['profile_id' => $profile_id]);

            Alert::success('Your annual report/ve been submited');

            return redirect('annualReportList');
        } else {
            return redirect('/createAnnualReport');
        }
    }

    public function storeAttachments($attach)
    {
        $path = public_path().'/report_attach/';
        $name = Str::random(40).'report_attach'.time().'.'.$attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $this->attachPath = '/report_attach/'.$name;
        $this->fileSize = number_format(File::size(public_path($this->attachPath)) / 1048576, 3).' MB';

        return $this;
    }

    public function createAttach($path, $filesize, $desc_id, $quarterly_report_id)
    {
        if ($path != null && $filesize != null) {
            QuarterlyPeriodAttachment::create([
                'quarterly_report_id' => $quarterly_report_id,
                'attach_description_id' => $desc_id,
                'path' => $path,
                'FileSize' => $filesize,
            ]);
        }
    }
}
