@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .border {
            padding: 10px 12px;
            border: 1px solid #7a7a52 !important;
        }

        .formborder {
            padding: 10px 25px;
            border: 1px solid #7a7a52 !important;
        }
    </style>

    <div class="container">
        <div class="mb-5">
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">IC4</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Application for repatriation of funds </b></span>
                <span class="mm"><b>ဘဏ္ဍာငွေလွှဲပြောင်းခွင့်ပြုပါရန်လျှောက်ထားခြင်း</b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('foreignCurrencyTransferStore') }}" class="formborder" method="post"
            enctype="multipart/form-data">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <!-- Font Awesome exclamation triangle icon -->
                    <ul class="list-unstyled">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-caret-right"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- <br> --}}
            <label for="" class="en"><b>repatriation of funds</b></label><label for=""
                class="mm"><b>ဘဏ္ဍာငွေလွှဲပြောင်းခြင်း</b></label>
            <div class="row mt-2">
                <div class="col-md-6">
                    <label class="required"> <span class="en">Type of foreign currency mentioned in original proposal </span> <span
                            class="mm">မူလအဆိုပြုလွှာတွင်ဖော်ပြခဲ့သည့်နိုင်ငံခြားငွေအမျိုးအစား</span> </label>
                    <select name="proposalCurrency" class="form-control" required>
                        <option value="">Select</option>
                        @foreach ($currency as $result)
                            <option value="{{ $result->id }}">{{ $result->description }}({{ $result->type }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="required"><span class="en">Source of income for the repatriation </span> <span
                            class="mm">လွှဲပြောင်းမည့်နိုင်ငံခြားငွေရရှိမှုအရင်းအမြစ် </span> </label>
                    <select name="incomeSource" class="form-control" required>
                        <option value="">Select</option>
                        <option value="Transfer of Share">Transfer of Share</option>
                        <option value="Profit Share">Profit Share</option>
                        <option value="Salary">Salary</option>
                        <option value="Dividend">Dividend</option>
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="required"><span class="en">Bank balance of the company </span> <span
                            class="mm">ကုမ္ပဏီ၏ဘဏ်လက်ကျန် </span> </label>
                    <input type="number" class="form-control" name="bankBalance" required>
                </div>
                <div class="col-md-6">
                    <label class="required"><span class="en">Commercial operation date</span> <span
                            class="mm">စီးပွားဖြစ်စတင်သည့်နေ့ရက်</span> </label>
                    <input required type="date" class="form-control" name="commercialDate">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-4">
                    <label class="required"><span class="en">Operation period of the business </span> <span
                            class="mm">လုပ်ငန်း၏အကောင်အထည်ပေါ်မှုကာလ </span> </label>
                    <input type="text" required class="form-control" name="operationPeriod">
                </div>
                <div class="col-md-4">
                    <label class="required"><span class="en">Funds repatriation period</span> <span class="mm">နိုင်ငံခြားငွေ
                            လွှဲပြောင်းမည့်အချိန်ကာလ</span> </label>
                    <input type="text" required class="form-control" name="repatriationPeriod">
                </div>
                <div class="col-md-4">
                    <label class="required"><span class="en">Funds repatriation frequency</span> <span class="mm">နိုင်ငံခြားငွေ
                            လွှဲပြောင်းမည့်အကြိမ်အရေအတွက်</span> </label>
                    <input type="text" required class="form-control" name="repatriationFrequency">
                </div>
            </div>
            <div class="mt-3">
                <label for="">
                    <span class="mm">ပြောင်းလဲမှုနှင့်ပတ်သက်ပြီး BOD အစည်းအဝေးမှသဘောတူညီမှုရှိပါသလား ?</span>
                    <span class="en">Is there consensus from the BOD meeting regarding the change?</span>
                </label>
                <input type="radio" id="bodyes" name="bodAccept" value="1" style="width: 15px; height:15px;">
                <label for="bodyes" style="margin-right: 20px;"><span class="en">Yes </span><span
                        class="mm">Yes</span></label>

                <input type="radio" id="bodno" name="bodAccept" value="0" style="width: 15px; height:15px;"
                    checked>
                <label for="bodno"><span class="en">No </span><span class="mm">No</span></label>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <b><span class="mm">ဘဏ္ဍာငွေအချက်အလက်</span><span class="en"> Budget Information</span></b>
                    <br>
                    <button type="button" class="btn btn-sm btn-success mt-2" data-bs-toggle="modal"
                        data-bs-target="#budget_info"><i class="fa fa-plus-circle"></i> <span
                            class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></button>
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th><span class="mm">ဘဏ္ဍာနှစ်</span> <span class="en">Budget Year</span> </th>
                                <th><span class="mm">အသားတင်အမြတ်/(အရှုံး)</span> <span class="en">Gross Profit
                                        And Loss</span> </th>
                                <th><span class="mm">ချန်ထားအမြတ်ငွေ</span> <span class="en">Remain Profit</span>
                                </th>
                                <th><span class="mm">ငွေကြေးပုံစံ</span> <span class="en">Currency </span> </th>
                                <th><span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action </span></th>
                            </tr>
                        </thead>
                        <tbody id="budgetInfoTable">

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <b> <span class="mm">နိုင်ငံခြားငွေလွှဲပြောင်းမှုနှင့်ပတ်သက်သည့်အချက်အလက်များ</span><span
                            class="en">Information related to foreign capital repatriation</span></b>
                    <br>
                    <button type="button" class="btn btn-sm btn-success mt-2" data-bs-toggle="modal"
                        data-bs-target="#foreign_currency"><i class="fa fa-plus-circle"></i> <span
                            class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></button>
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th><span class="mm">အစုရှယ်ယာရှင်အမည်</span> <span class="en">Shareholder
                                        Name</span> </th>
                                <th><span class="mm">အစုရှယ်ယာပိုင်ဆိုင်မှု</span> <span class="en"></span> </th>
                                <th><span class="mm">အမြတ်ငွေဝေစု</span> <span class="en">Profit </span> </th>
                                <th><span class="mm">ငွေကြေးပုံစံ</span> <span class="en">Currency </span> </th>
                                <th> <span class="mm">လက်ခံမည့်နိုင်ငံ</span> <span class="en">Country of
                                        beneficiary</span> </th>
                                <th> <span class="mm">ဘဏ်အမည်</span> <span class="en">Name of receiving
                                        bank</span> </th>
                                <th> <span class="mm">လွှဲပြောင်းမည့်ဘဏ်အမည်</span> <span class="en">Name of bank
                                        to be transferred </span> </th>
                                <th> <span class="mm">ဘဏ်စာရင်းအမှတ်</span> <span class="en">Bank Account
                                        No.</span> </th>

                                <th><span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action </span></th>
                            </tr>
                        </thead>
                        <tbody id="fundInfoTable">

                        </tbody>
                    </table>
                </div>
            </div>
            <div class=" mt-3">
                <div class="row">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Cover Letter</span><span
                                class="mm">ကုမ္ပဏီမှလျှောက်ထားသည့်စာ
                            </span></label>
                        <input type="file" class="form-control mt-1" name="CVAttach" required
                            accept="application/pdf">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Board of Directors' resolution </span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက်</span></label>
                        <input type="file" class="form-control mt-1" name="bod" required
                            accept="application/pdf">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Audit Report</span><span
                                class="mm">စာရင်းစစ်အစီရင်ခံစာ
                            </span></label>
                        <input type="file" class="form-control mt-1" name="auditAtt" required
                            accept="application/pdf">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Bank Statement </span><span
                                class="mm">ဘဏ်လက်ကျန်စာရင်း</span></label>
                        <input type="file" class="form-control mt-1" name="bankAtt" required
                            accept="application/pdf">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for=""><span class="mm">အခွန်ကင်းရှင်းကြောင်းထောက်ခံချက် </span><span
                                class="en">Recommendation letter for the clearance of taxes </span></label>
                        <input type="file" class="form-control mt-1" name="taxFree" accept="application/pdf">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span
                                class="mm">ယခင်ဘဏ္ဍာငွေလွှဲပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span
                                class="en">Previous repatriation of funds Attachment </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend" accept="application/pdf">
                        <small style="color: red;"><span
                                class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span
                                class="en">If no previous Investment Plan Amend (No need to attach a
                                file)</span></small>
                    </div>
                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    {{-- budget information modal  --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="budget_info" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm">ဘဏ္ဍာငွေအချက်အလက်</span><span
                            class="en"> Budget Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addBudgetInfo" method="POST" enctype="multipart/form-data">
                    <div class="modal-body ">
                        <ul id="errorBudgetInfo">

                        </ul>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="required"><span class="en">Budget Year </span> <span class="mm">ဘဏ္ဍာနှစ် </span>
                                </label>
                                <input type="text" class="form-control" name="budgetYear" step="any"
                                    placeholder="2015-2016" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required"><span class="mm">အသားတင်အမြတ်/(အရှုံး) </span>
                                    <class class="en">Gross Profit And Loss </class>
                                </label>
                                <input type="number" class="form-control" step="any" name="gross" required>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="required"> <span class="mm">ချန်ထားအမြတ်ငွေ </span>
                                    <class class="en">Remain Profit </class>
                                </label>
                                <input type="number" class="form-control" step="any" name="remainProfit" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required"> <span class="mm">ငွေကြေးပုံစံ </span>
                                    <class class="en">Currency </class>
                                </label>
                                <select name="currency_id" class="form-control" required>
                                    <option value="">Select</option>
                                    @foreach ($currency as $result)
                                        <option value="{{ $result->id }}">{{ $result->type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="text-danger mt-3">
                                <span class="mm">*ငွေပမာဏများ
                                ထည့်သွင်းရာတွင်အမေရိကန်ဒေါ်လာသန်း(သို့မဟုတ်)မြန်မာကျပ်သန်းသို့ပြောင်းလဲပြီးထည့်သွင်းပေးပါရန်။</span>
                                <span class="en">When entering amounts, convert them to million US dollars (or million Myanmar kyats) and enter them.</span>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary ">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- foreign currency modal  --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="foreign_currency" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> <span
                            class="mm">နိုင်ငံခြားငွေလွှဲပြောင်းမှုနှင့်ပတ်သက်သည့်အချက်အလက်များ</span><span
                            class="en">Information related to foreign capital repatriation</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addFundInfo" method="POST" enctype="multipart/form-data">
                    <div class="modal-body ">
                        <ul id="errorFund">

                        </ul>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="required"><span class="en"> Transferor Name </span> <span
                                        class="mm">လွှဲပြောင်းမည့်လူပုဂ္ဂိုလ်အမည် </span> </label>
                                <select name="transferor" class="form-control mt-2" required>
                                    <option value="">Select</option>
                                    @foreach ($shareHolder as $result)
                                        @if ($result->name != null)
                                            <option value="{{ $result->id }}">{{ $result->name }}</option>
                                        @elseif($result->CompanyName != null)
                                            <option value="{{ $result->id }}">{{ $result->CompanyName }}</option>
                                        @elseif($result->GovernmentName != null)
                                            <option value="{{ $result->id }}">{{ $result->GovernmentName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <label class="col-md-12 required"><span class="mm">လွဲပြောင်းလိုသည့်ပမာဏ
                                            (သန်းဖြင့်ဖော်ပြရန်)</span> <span class="en">Amount to be repatriated (In
                                            million)</span> </label>
                                    <div class="col-md-9 mt-2">
                                        <input class="form-control " type="number" min="0" step="any"
                                            name="repatriateAmount" required>
                                    </div>
                                    <div class="col-md-3 mt-2">
                                        <select name="currency_id" class="form-control" required>
                                            <option value="">Select</option>
                                            @foreach ($currency as $result)
                                                <option value="{{ $result->id }}">{{ $result->type }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="required"> <span class="mm">လက်ခံမည့်နိုင်ငံ </span> <span class="en">Country of
                                        beneficiary </span></label>
                                <select name="country_id" class="form-control mt-2" required>
                                    <option value="">Select</option>
                                    @foreach ($countries as $result)
                                        <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-md-6">
                                <label class="required"> <span class="mm">ဘဏ်အမည် </span> <span class="en">Name of receiving
                                        bank </span></label>
                                <input type="text" class="form-control mt-2" name="receiver_bank" required>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="required"> <span class="mm">လွှဲပြောင်းမည့်ဘဏ်အမည် </span> <span class="en">Name of
                                        bank to be transferred </span></label>
                                <input type="text" class="form-control mt-2" name="transfer_bank" required>
                            </div>
                            <div class="col-md-6">
                                <label class="required"> <span class="mm">ဘဏ်စာရင်းအမှတ် </span> <span class="en">Bank Account
                                        No. </span></label>
                                <input type="text" class="form-control mt-2" name="bank_account_no" required>
                            </div>
                            <span class="text-danger mt-3">
                                <span class="mm">*ငွေပမာဏများ
                                ထည့်သွင်းရာတွင်အမေရိကန်ဒေါ်လာသန်း(သို့မဟုတ်)မြန်မာကျပ်သန်းသို့ပြောင်းလဲပြီးထည့်သွင်းပေးပါရန်။</span>
                                <span class="en">When entering amounts, convert them to million US dollars (or million Myanmar kyats) and enter them.</span>
                            </span>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary ">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        var budgetYearAdd = "{{ URL::route('budgetYearAdd') }}";
        var budgetYearGet = "{{ URL::route('budgetYearGet') }}";
        var budgetYearDelete = "{{ URL::route('budgetYearDelete') }}";

        var fundAdd = "{{ URL::route('fundAdd') }}";
        var fundInfoGet = "{{ URL::route('fundInfoGet') }}";
        var fundDelete = "{{ URL::route('fundDelete') }}";
    </script>
    <script src="{{ mix('js/customJSFiles/finance/foreignCurrencyTransfer.js') }}"></script>
@endsection
