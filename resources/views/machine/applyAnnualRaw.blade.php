@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .tabcontent {
            padding: 16px 22px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
        }

        @media screen and (min-width: 676px) {
            .modal-dialog {
                max-width: 700px;
                /* New width for default modal */
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        .tr:nth-of-type(odd) {
            background: #eee;
        }

        th {
            color: black;
            font-weight: bold;
        }

        table.dataTable thead th,
        table.dataTable thead td {
            padding: 10px 18px;
            border-bottom: 1px solid #eae5e5;
        }

        table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #eae5e5;
        }
    </style>

    <div class="container ">
        @php
            if ($appType_id == 5) {
                $title = 'Apply annual raw materials for Tax exemption with form 6';
                $titleMM = 'တစ်နှစ်စာ ကုန်ကြမ်းပစ္စည်းများအား အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် ပုံစံ (၆) ဖြင့် တင်ပြခြင်း';
                $Bo5 = 'BO5';
            } else {
                $title = 'Apply annual raw materials for Tax';
                $titleMM = 'တစ်နှစ်စာ ကုန်ကြမ်းပစ္စည်းများအား အခွန်ပေးဆောင်၍ တင်သွင်းခွင့်ပြုပါရန် တင်ပြခြင်း';
                $Bo5 = 'BO6';
            }
        @endphp
        <div class="row">
            <div class="col-6">
                <p class="mt-5 "><span class="mm">သို့</span><span class="en">To</span> <strong> <br /><br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                        </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                            Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong>
                </p>
            </div>
            <div class="col-6">
                <p class="fw-bold mt-5 text-end">{{ $Bo5 }}</p>
            </div>
        </div>
        <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="en"><b>{{ $title }}</b></span>
            <span class="mm"><b>{{ $titleMM }}</b></span>
        </p>

        <form action="{{ route('submitAnnualRaw') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="appType_id" value="{{ $appType_id }}">
            <div class="my-5 tabcontent">
                <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#RawModal"
                    style="float: right;" id="rawTable1">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
                <table class="table table-bordered hover cell-border data-table text-center" id="myRawTable1"
                    width="100%">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th colspan="10"><b> <span class="en">Proposal Raw </span> <span
                                        class="mm">ထုတ်လုပ်မှုအတွက် လိုအပ်သည့်သွင်းအားစုစာရင်း
                                        (ကုန်ကြမ်းပစ္စည်း)</span></b></th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Raw Name</span><span class="mm">ကုန်ကြမ်းအမျိုးအမည်</span> </th>
                            <th><span class="en">HS Code</span><span class="mm">HS ကုတ်</span></th>
                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                            <th><span class="en">Total Price</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>
                            <th><span class="en">Country of <br> Origin</span><span class="mm">တင်သွင်းသည့် <br>
                                    နိုင်ငံ</span></th>
                            <th width="10%"></th>
                        </tr>
                    </thead>

                </table>
                <br><br>
                <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal"
                    data-bs-target="#ProductModal" id="productBtn" style="float: right;">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
                <table class="table table-bordered hover cell-border data-table text-center" id="myTableProduct"
                    width="100%">
                    <thead>
                        <tr class="tr">
                            <th colspan="10"><span class="en">Product list</span><span
                                    class="mm">ထုတ်ကုန်ပစ္စည်းစာရင်း</span></th>
                        </tr>
                        <tr>
                            <th>#</th>
                            <th><span class="en">Product Name/ HS Code</span><span class="mm">ထုတ်ကုန်အမည်/ HS
                                    ကုတ်နံပါတ်</span></th>
                            <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                            <th><span class="en">Export Country</span><span class="mm">တင်ပို့မည့်နိုင်ငံ</span>
                            </th>
                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                            <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                            <th><span class="en">Sale System</span><span class="mm">ရောင်းချမှုစနစ်</span></th>
                            <th width="10%"><span class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="productBody">

                    </tbody>
                </table>
                <br>
                <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal"
                    data-bs-target="#BalanceHistoryModal" id="historyAdd" style="float: right;">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
                <table class="table table-bordered display hover cell-border text-center" id="historyTable"
                    width="100%">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="12"><b> <span class="en">Annual Raw Balance History (Last
                                        years)</span><span class="mm">ယခင်နှစ်တင်သွင်းခဲ့သည့်စာရင်း</span> </b></th>
                        </tr>
                        <tr>
                            <th rowspan="2"><span class="en">Budget Year</span><span
                                    class="mm">ဘဏ္ဍာနှစ်</span></th>
                            <th colspan="2"><span class="en">Approved by MIC</span><span
                                    class="mm">ကော်မရှင်မှ မူလတင်သွင်းခွင့်ပြုထားမှု</span></th>
                            <th colspan="2"><span class="en">Approve for importation by MIC</span><span
                                    class="mm">ကော်မရှင်မှ တင်သွင်းခွင့်ပြုခဲ့မှု</span></th>
                            <th colspan="2"><span class="en">Import Licence</span><span
                                    class="mm">သွင်းကုန်လိုင်စင်လျှောက်ထားခဲ့မှု </span></th>
                            <th colspan="2"><span class="en">Actually Imported</span><span
                                    class="mm">အမှန်တင်သွင်းခဲ့မှု</span></th>
                            <th colspan="2"><span class="en">Actually Manufactured</span><span
                                    class="mm">ထုတ်လုပ်ပြီးစီးမှု</span></th>
                            <th rowspan="2"></th>
                        </tr>
                        <tr>
                            <th><span class="en">Qty</span><span class="mm">ပမာဏ</span></th>
                            <th><span class="en">Amount</span><span class="mm">တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">ပမာဏ</span></th>
                            <th><span class="en">Amount</span><span class="mm">တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">ပမာဏ</span></th>
                            <th><span class="en">Amount</span><span class="mm">တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">ပမာဏ</span></th>
                            <th><span class="en">Amount</span><span class="mm">တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">ပမာဏ</span></th>
                            <th><span class="en">Amount</span><span class="mm">တန်ဖိုး</span></th>
                        </tr>
                    </thead>
                    <tbody id="historyBody"></tbody>
                </table>

                <div class="row m-1 mt-4">
                    <h4 class="p-3">Attachments</h4>
                    @if ($appType_id == 5)
                        <div class="row">
                            <div class="col-md-6 p-2">
                                <label class="required" for="investmentIncome">
                                    <span class="en">An expected amount as per year to be earned from the investment </span>
                                    <span class="mm">ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းမှ ရရှိမည့် တစ်နှစ်စာမျှော်မှန်းဝင်ငွေ </span>
                                </label>
                                <input id="investmentIncome" type="number" step="any" class="form-control mt-1"
                                    name="investmentIncome" required>
                            </div>
                            <div class="col-md-6 p-2">
                                <label class="required" for="exportIncome">
                                    <span class="en">Foreign Currency from export as per year </span>
                                    <span class="mm">ပို့ကုန်များမှ ရရှိသောတစ်နှစ်စာ နိုင်ငံခြားဝင်ငွေ </span>
                                </label>
                                <input id="exportIncome" type="number" step="any" class="form-control mt-1"
                                    name="exportIncome" required>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6 p-2">
                            <label class="mb-2"><span class="en">Cover Letter</span><span
                                    class="mm">ကုမ္ပဏီတင်ပြစာ</span></label>
                            <input type="file" class="form-control mt-1" name="comAppLetter" accept=".pdf">
                        </div>
                        <div class="col-md-6 p-2">
                            <label class="required">
                                <span class="en">Raw Materials used for one unit of Product(Norm) </span>
                                <span class="mm">ကုန်ချောတစ်ယူနစ်ထွက်ရှိရန်အတွက် အသုံးပြုမည့်ကုန်ကြမ်းပမာဏ </span>
                            </label>
                            <input type="file" class="form-control mt-1" name="rawForProduct" accept=".pdf"
                                required>
                        </div>
                        <div class="col-md-6 p-2">
                            <label class="required"><span class="en">Imported Raw Materials </span><span
                                    class="mm">တင်သွင်းမည့်ကုန်ကြမ်းစာရင်း </span></label>
                            <input type="file" class="form-control mt-1" name="importRaw" accept=".pdf" required>
                        </div>
                        <div class="col-md-6 p-2">
                            <label class="required"><span class="en">Imported Product Lists </span><span
                                    class="mm">ထုတ်လုပ်မည့်ကုန်ချောစာရင်း </span></label>
                            <input type="file" class="form-control mt-1" name="importProduct" accept=".pdf"
                                required>
                        </div>
                        <div class="col-md-6 p-2">
                            <label class="required"><span class="en">Sale Plan of Production </span><span
                                    class="mm">ကုန်ချောထုတ်လုပ်ရောင်းချမှုအစီအစဉ် </span></label>
                            <input type="file" class="form-control mt-1" name="productPlan" accept=".pdf" required>
                        </div>
                        @if ($appType_id == 5)
                            <div class="col-md-6 p-2">
                                <label><span class="en">Import Declaration</span><span
                                        class="mm">သွင်းကုန်ကြေညာလွှာ</span></label>
                                <input type="file" class="form-control mt-1" name="importDeclaration" accept=".pdf">
                                <small class="text-danger">
                                    <span class="mm">ယခင်နှစ်တင်သွင်းခဲ့သည့် အထောက်အထားများ တင်ပြရန်</span>
                                    <span class="en">To present the information presented last year</span>
                                </small>
                            </div>
                            <div class="col-md-6 p-2">
                                <label class="required"><span class="en">Export Declaration </span><span
                                        class="mm">ပို့ကုန်ကြေညာလွှာ </span></label>
                                <input type="file" class="form-control mt-1" name="exportDeclaration" accept=".pdf"
                                    required>
                                <small class="text-danger">
                                    <span class="mm">ယခင်နှစ်တင်သွင်းခဲ့သည့် အထောက်အထားများ တင်ပြရန် *</span>
                                    <span class="en">To present the information presented last year</span>
                                </small>
                            </div>
                            <div class="col-md-6 p-2">
                                <label class="required"><span class="en">Form 6 </span><span class="mm">ပုံစံ(၆) </span></label>
                                <input type="file" class="form-control mt-1" name="form6" accept=".pdf" required>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6 p-2">
                        <div id="dynamic-attach-area">
                            <label><span class="en">MIC Approve Letter</span> <span class="mm">ယခင်နှစ်
                                    တစ်နှစ်စာကုန်ကြမ်း တင်သွင်းခွင့်အတွက် ကော်မရှင်ခွင့်ပြုစာ</span></label>
                            <div class="d-flex">
                                <input type="file" class="form-control mt-1" accept="application/pdf"
                                    name="addatt[]" />
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                class="btn btn-sm btn-outline-green">+ Add More</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end my-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button class="btn btn-outline-danger" onclick="history.back();">Cancel</button>
                </div>
            </div>
        </form>
        <br>
        @include('proposal.raw-modal');
        {{-- <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="RawModal" tabindex="-1" role="dialog" aria-labelledby="RawModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #00ab46;">
                        <h5 class="modal-title-raw" id="exampleModalLabel">
                            <i class="fa fa-user-o" aria-hidden="true"></i><span
                                class="mm">ကုန်ကြမ်းအချက်အလက်</span><span class="en">New Raw Information </span>

                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row container">
                        <input type="hidden" name="" id="rawTable_id">
                        <input type="hidden" name="id" id="raw_id">

                        <input type="hidden" id="fcode">
                        <input type="hidden" id="scode">
                        <ul id="errorRaw">

                        </ul>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="modallabel">
                                    <span class="en">Raw Name</span> <span class="mm">ကုန်ကြမ်းအမည် </span>
                                </label>
                                <input type="text" class="form-control description" name="description" required>
                            </div>

                        </div>
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control hsCode_id" name="hsCode_id" required autocomplete="off">
                                    <option value="">Select</option>
                                    @foreach ($hsCode as $code)
                                        <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                            {{ $code->code }} | {{ $code->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control first_hsCode_id" name="first_hsCode_id" required disabled
                                    autocomplete="off">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control sec_hsCode_id" name="sec_hsCode_id" required disabled
                                    autocomplete="off">
                                    <option value="">Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel">
                                    <span class="en">Unit</span> <span class="mm">ရေတွက်ပုံ </span>
                                </label>
                                <input type="text" class="form-control unit" name="unit">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Quantity</span></label>
                                <input type="number" class="form-control qty" name="qty" required min="0"
                                    step="any">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                                <input type="number" class="form-control unitPrice" name="unitPrice" required
                                    min="0" step="any">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total Price</span></label>
                                <input type="text" class="form-control totalPrice" name="totalPrice" disabled>
                            </div>
                        </div>
                        <div class="row mt-2">
                            {{-- <div class="col-md-6">
              <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">တင်သွင်းသည့်ပုံစံ</span><span class="en">Import From </span></label>
              <select class="form-control importType_id" name="importType_id">
                <option class="rawImport" value="1">Foreign</option>
                <option class="rawImport" value="2">Local</option>
              </select>
            </div> --}}
                            {{-- <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="en">Country of
                                        Origin</span></label>
                                <select class="form-control country_id" name="country_id">
                                    <option value="151">Select</option>
                                    @foreach ($countries as $country)
                                        <option class="country{{ $country->id }}" value="{{ $country->id }}">
                                            {{ $country->CountryName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success btnSaveRaw">Save</button>
                        <button type="button" class="btn btn-success btnUpdateRaw">Update</button>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- Product Modal -->
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="ProductModal" tabindex="-1" role="dialog" aria-labelledby="ProductModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #00ab46;">
                        <h5 class="modal-title-product" id="exampleModalLabel">
                            <i class="fa fa-user-o" aria-hidden="true"></i><span
                                class="mm">ထုတ်ကုန်ပစ္စည်းစာရင်း</span><span class="en">The specific product(s) of
                                the investment </span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" id="productForm">
                        @csrf
                        <div class="modal-body row container">
                            <input type="hidden" name="id" id="product_id">
                            <ul id="errorProduct">

                            </ul>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <label class="modallabel">
                                        <span class="en">Product Name</span> <span class="mm">ထုတ်ကုန်ပစ္စည်းအမည်
                                        </span>
                                    </label>
                                    <input type="text" class="form-control Pdescription" name="Pdescription" required>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                            ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                    <select class="form-select PhsCode_id" name="PhsCode_id" required autocomplete="off">
                                        <option value="">Select</option>
                                        @foreach ($hsCode as $code)
                                            <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                            {{ $code->code }} | {{ $code->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">ထုတ်ကုန်တံဆိပ်</span><span class="en">Brand</span></label>
                                    <input type="text" class="form-control PBrand" name="brand" required
                                        min="0" step="any">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label for="" class="modallabel col-md-12 " style="padding:0px;"><span
                                            class="mm">တင်ပို့မည့်နိုင်ငံ</span><span class="en">Export
                                            Country</span></label>
                                    <select class="selectpicker form-control countrySelect" multiple
                                        data-live-search="true" name="Pcountry[]" style="background:red;">
                                        @foreach ($countries as $country)
                                            <option id="productCountry{{ $country->id }}" value="{{ $country->id }}">
                                                {{ $country->CountryName }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                    <input type="text" class="form-control Punit" name="Punit" required
                                        min="0" step="any">
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                    <input type="number" class="form-control Pqty" name="Pqty" required
                                        min="0" step="any">
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                                    <input type="number" class="form-control PunitPrice" name="PunitPrice" required
                                        min="0" step="any">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="en">Total
                                            Price</span></label>
                                    <input type="number" class="form-control PTotal" name="PTotal" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span
                                            class="mm">ရောင်းချမှုစနစ်</span><span class="en">Sale
                                            System</span></label>
                                    <select class="form-control exportType" name="exportType" autocomplete="off">
                                        <option value="">Select</option>
                                        @foreach ($export_types as $val)
                                            <option value="{{ $val->id }}" class="en export{{ $val->id }}">
                                                {{ $val->ExportTypeEN }}</option>
                                            <option value="{{ $val->id }}" class="mm export{{ $val->id }}">
                                                {{ $val->ExportTypeMM }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2">

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success btnSaveProduct">Save</button>
                            <button type="button" class="btn btn-success btnUpdateProduct">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="BalanceHistoryModal" tabindex="-1" role="dialog"
            aria-labelledby="ProductModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #00ab46;">
                        <h5 class="modal-title-product" id="exampleModalLabel">
                            <i class="fa fa-user-o" aria-hidden="true"></i><span
                                class="mm">ယခင်သုံးနှစ်စာတင်သွင်းခဲ့သည့်စာရင်း</span><span class="en"> Annual Raw
                                Balance History (Last 3 years) </span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row container">
                        <input type="hidden" name="id" id="product_id">
                        <ul id="errorHistory">

                        </ul>
                        <div class="row mt-2">
                            <div class="col-12">
                                <label class="required"><span class="en">Budget Year </span><span
                                        class="mm">ဘဏ္ဍာနှစ် </span></label>
                                <input type="text" name="BudgetYear" class="form-control BudgetYear mt-1"
                                    placeholder="၂၀၁၈-၂၀၁၉">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <label><span class="en">Approved by MIC</span><span class="mm">ကော်မရှင်မှ
                                    မူလတင်သွင်းခွင့်ပြုထားမှု</span></label>
                            <div class="col-6">
                                <label class="required"><span class="en">Qty </span><span class="mm">ပမာဏ </span></label>
                                <input type="number" step="any" name="ApprovedQty"
                                    class="form-control ApprovedQty mt-1">
                            </div>
                            <div class="col-6">
                                <label class="required"><span class="en">Amount </span><span class="mm">တန်ဖိုး </span></label>
                                <input type="number" step="any" name="ApprovedAmt"
                                    class="form-control ApprovedAmt mt-1">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <label><span class="en">Approve for importation by MIC</span><span
                                    class="mm">ကော်မရှင်မှ တင်သွင်းခွင့်ပြုခဲ့မှု</span></label>
                            <div class="col-6">
                                <label class="required"><span class="en">Qty </span><span class="mm">ပမာဏ </span></label>
                                <input type="number" step="any" name="ApprovedImportQty"
                                    class="form-control ApprovedImportQty mt-1">
                            </div>
                            <div class="col-6">
                                <label class="required"><span class="en">Amount </span><span class="mm">တန်ဖိုး </span></label>
                                <input type="number" step="any" name="ApprovedImportAmt"
                                    class="form-control ApprovedImportAmt mt-1">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <label><span class="en">Import Licence</span><span
                                    class="mm">သွင်းကုန်လိုင်စင်လျှောက်ထားခဲ့မှု </span></label>
                            <div class="col-6">
                                <label class="required"><span class="en">Qty </span><span class="mm">ပမာဏ </span></label>
                                <input type="number" step="any" name="ImportLicenceQty"
                                    class="form-control ImportLicenceQty mt-1">
                            </div>
                            <div class="col-6">
                                <label class="required"><span class="en">Amount </span><span class="mm">တန်ဖိုး </span></label>
                                <input type="number" step="any" name="ImportLicenceAmt"
                                    class="form-control ImportLicenceAmt mt-1">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <label><span class="en">Actually Imported</span><span
                                    class="mm">အမှန်တင်သွင်းခဲ့မှု</span></label>
                            <div class="col-6">
                                <label class="required"><span class="en">Qty </span><span class="mm">ပမာဏ </span></label>
                                <input type="number" step="any" name="ActualImportQty"
                                    class="form-control ActualImportQty mt-1">
                            </div>
                            <div class="col-6">
                                <label class="required"><span class="en">Amount </span><span class="mm">တန်ဖိုး </span></label>
                                <input type="number" step="any" name="ActualImportAmt"
                                    class="form-control ActualImportAmt mt-1">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <label><span class="en">Actually Manufactured</span><span
                                    class="mm">ထုတ်လုပ်ပြီးစီးမှု</span></label>
                            <div class="col-6">
                                <label class="required"><span class="en">Qty </span><span class="mm">ပမာဏ </span></label>
                                <input type="number" step="any" name="ActualManufactureQty"
                                    class="form-control ActualManufactureQty mt-1">
                            </div>
                            <div class="col-6">
                                <label class="required"><span class="en">Amount</span><span class="mm">တန်ဖိုး</span></label>
                                <input type="number" step="any" name="ActualManufactureAmt"
                                    class="form-control ActualManufactureAmt mt-1">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success" id="historySave">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $('#rawQty','#rawImportQty').change(checkRawImportQty);
        function checkRawImportQty() {
            if (parseFloat($('#rawImportQty').val()) > parseFloat($('#rawQty').val())) {
                $('.btnSave').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSave').removeAttr('disabled');
                $('.qtyAlert').addClass('d-none');
            }
        }
    </script>
    <script type="text/javascript">
        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";

        var updateRawForm6 = "{{ URL::route('updateRawForm6') }}";
        var addRawForm6 = "{{ URL::route('addRawForm6') }}";
        var fetchRawForm6 = "{{ URL::route('fetchRawForm6') }}";
        var deleteRawForm6 = "{{ URL::route('deleteRawForm6') }}";

        var fetchSpecificProduct = "{{ route('fetchSpecificProduct') }}";
        var editSpecificProduct = "{{ route('editSpecificProduct') }}";
        var updateSpecificProduct = "{{ route('updateSpecificProduct') }}";
        var addSpecificProduct = "{{ URL::route('addSpecificProduct') }}";
        var deleteSpecificProduct = "{{ URL::route('deleteSpecificProduct') }}";

        var fetchRawHistory = "{{ route('fetchRawHistory') }}";
        var addRawHistory = "{{ route('addRawHistory') }}";
        var deleteRawHistory = "{{ route('deleteRawHistory') }}";
    </script>
    <script type="text/javascript">
        $("input[name='IsChanged']").click(function() {
            if ($("#changeYes").is(":checked")) {
                $("#changeDiv").show(600);
            } else {
                $("#changeDiv").hide(600);
            }
        });
    </script>
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />

        <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
    </div>
    `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
    </script>
    <script type="text/javascript" src="{{ asset('js/multiselect-dropdown.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/item/rawForm6.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/item/specificProduct.js') }}"></script>
@endsection
