@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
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
        tr:nth-of-type(odd) {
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
            if ($appType_id == 21) {
                $tmp = 'ကော်မရှင်ခွင့်ပြုပြီး';
                $BO = 'BO11';
            } elseif ($appType_id == 51) {
                $tmp = 'မူလအဆိုပြုချက်ပါ';
                $BO = 'BO12';
            }
        @endphp
        <div class="row">
            <div class="col-6">
                <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br /> &nbsp;
                        &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman </span> <br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment Commission</span><span
                            class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            </div>
            <div class="col-6">
                <p class="text-end fw-bold mt-5">{{ $BO }}</p>
            </div>
        </div>
        <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="en"><b>Apply Raw List Amend</b></span>
            <span class="mm"><b>{{ $tmp }} ကုန်ကြမ်းစာရင်းအား ပြင်ဆင်၊ဖြည့်စွက်ခွင့်တင်ပြလာခြင်း</b></span>
        </p>
        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session()->get('error') }}
            </div>
        @endif
        @if ($yearCount != 0)
            <div class="row my-5 bg-light">
                <div class="col-6 p-4 pb-2">
                    <p class="text-danger">ပြင်ဆင်/တိုးမြှင့်မည့် နှစ်အလိုက် တစ်နှစ်စာကုန်ကြမ်းအား ရွေးချယ်တင်ပြပါ။</p>
                    <label>Year</label>
                    <select class="form-control" name="year" id="yearSelect">
                        <option value="">Select</option>
                        @foreach ($years as $y)
                            <option value="{{ $y->Year }}">Year {{ $y->Year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 p-4">
                    <button class="ms-2 btn btn-primary" id="btnSearch" style="margin-top: 62px;">Search</button>
                </div>
            </div>
        @endif
        <input type="hidden" name="" id="yearCount" value="{{ $yearCount }}">
        <form action="{{ route('submitRawAmend') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="appType_id" name="appType_id" value="{{ $appType_id }}">
            <div class="mb-5 tabcontent d-none" id="rawDiv">
                <button type="button" class="btn btn-sm btn-success mt-3" data-bs-toggle="modal" data-bs-target="#RawModal"
                    id="rawTable1">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
                <table class="hover cell-border text-center compact" id="myTableRaw">
                    <thead>
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2"><span class="en">Raw Name <br> HS Code</span><span
                                    class="mm">ကုန်ကြမ်းအမည်<br>HS ကုတ်</span></th>
                            <th colspan="3"><span class="en">Proposal</span><span class="mm">မူလခွင့်ပြု</span>
                            </th>
                            <th colspan="2"><span class="en">Imported</span><span class="mm">ခွင့်ပြုပြီး</span>
                            </th>
                            <th colspan="2"><span class="en">Returned</span><span
                                    class="mm">ပြန်လည်အပ်နှံပြီး</span></th>
                            <th colspan="2"><span class="en">Appying</span><span class="mm">လျှောက်ထားဆဲ</span>
                            </th>
                            <th colspan="2"><span class="en">Remain</span><span class="mm">လက်ကျန်</span></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit<br>Price</span><span class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span>
                            </th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="rawBalanceTable"></tbody>
                </table>
                <div class="border ms-2 mr-4">
                    @php
                        $i = 0;
                    @endphp
                    <div id="dynamic-attach-area3" class="mt-3 px-2" value="{{ $i }}">
                        <p class="text-danger my-3">** မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ တင်သွင်းခွင့်ပြုခဲ့သည့်
                            ရည်ညွှန်းစာ *</p>
                        <div class="row mt-3">
                            <div class="col-md-4 px-4">
                                <label for="permitno">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ)</label>
                                <input id="permitno" type="text" class="form-control mt-1" name="permitNo[]">
                                <small class="text-danger">ဥပမာ။ မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                            </div>
                            <div class="col-md-4 px-4">
                                <label for="permitdate">စာနံပါတ်ထုတ်ပေးသည့်နေစွဲ</label>
                                <input id="permitdate" type="date" class="form-control mt-1" name="permitDate[]">
                            </div>
                            <div class="col-md-4 p-6">
                                <label for="permit">MIC Approve Letter <span class="text-danger">(*.pdf)</span></label>
                                <input id="permit" type="file" class="form-control mt-1" name="permit[]"
                                    accept=".pdf">
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach3()" id="dynamic-attach-add-more-btn3"
                                class="btn btn-outline-green mb-3">+ Add More</button>
                        </div>
                    </div>
                </div>
                <div class="border ms-2 mr-4 mt-4">
                    <div class="row m-2 mb-4">
                        <div class="col-md-6">
                            <label class="mb-2"><span class="en">Cover Letter</span><span
                                    class="mm">ကုမ္ပဏီတင်ပြစာ</span></label>
                            <input type="file" class="form-control mt-1" name="coverLetter" accept=".pdf">
                        </div>
                        <div class="col-md-6 p-2">
                            <label><span class="en">Raw Materials (Norm)</span><span
                                    class="mm">ကုန်ကြမ်းအသုံးပြုမှုစံနှုန်း</span></label>
                            <input type="file" class="form-control mt-1" name="norm" accept=".pdf" required>
                        </div>
                        <div class="col-md-6 p-2">
                            <label><span class="en">Imported Product Lists</span><span
                                    class="mm">ထုတ်လုပ်မည့်ကုန်ချောစာရင်း</span></label>
                            <input type="file" class="form-control mt-1" name="importProduct" accept=".pdf"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="mb-2"><span class="en">Sale Plan of Production</span><span
                                    class="mm">ကုန်ချောထုတ်လုပ်ရောင်းချမှုအစီအစဉ်</span></label>
                            <input type="file" class="form-control mt-1" name="productPlan" accept=".pdf" required>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>

        <br>
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="RawModal" tabindex="-1" role="dialog" aria-labelledby="RawModalLabel"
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
                        <ul id="errorRaw"></ul>
                        <input type="hidden" name="" id="raw_id">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="modallabel">
                                    <span class="en">Raw Name</span> <span class="mm">ကုန်ကြမ်းအမည် </span>
                                </label>
                                <input type="text" class="form-control description1" name="description1" required>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control hsCode_id1" name="hsCode_id1" required autocomplete="off">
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
                                <select class="form-control first_hsCode_id1" name="first_hsCode_id1" required disabled
                                    autocomplete="off">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control sec_hsCode_id1" name="sec_hsCode_id1" required disabled
                                    autocomplete="off">
                                    <option value="">Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel">
                                    <span class="en">Unit</span> <span class="mm">ယူနစ် </span>
                                </label>
                                <input type="text" class="form-control unit1" name="unit1">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Quantity</span></label>
                                <input type="number" class="form-control qty1" name="qty1" required min="0"
                                    step="any" id="rawQty">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                                <input type="number" class="form-control unitPrice1" name="unitPrice1" required
                                    min="0" step="any">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total Price</span></label>
                                <input type="text" class="form-control totalPrice1" name="totalPrice1" disabled>
                            </div>
                            <div class="col-md-4 d-none applyDiv">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">ခွင့်ပြုပြီး</span><span class="en">Approved
                                        Quantity</span></label>
                                <input type="number" class="form-control applyQty" name="applyQty" min="0"
                                    step="any">
                            </div>
                            <div class="col-md-4 d-none remainDiv">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">လက်ကျန်</span><span class="en">Balance Quantity</span></label>
                                <input type="number" class="form-control remainQty" name="remainQty" min="0"
                                    step="any">
                            </div>
                            <div class="col-md-4 d-none remainAmtDiv">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">လက်ကျန်တန်ဖိုး</span><span class="en">Balance
                                        Amount</span></label>
                                <input type="number" class="form-control remainAmt" name="remainAmt" min="0"
                                    step="any">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">အခွန်ကင်းလွတ်(သို့မဟုတ်)အခွန်ပေးဆောင်</span><span
                                        class="en">Tax incentive or Tax</span></label>
                                <select class="form-control isTaxExempt" name="isTaxExempt">
                                    <option class="isTaxExempt1" value="1">အခွန်ကင်းလွတ်</option>
                                    <option class="isTaxExempt2" value="0">အခွန်ပေးဆောင်</option>
                                </select>
                            </div>
                            <div class="col-md-6" id="countryCol">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="en">Country of
                                        Origin</span></label>
                                <select class="form-control country_id1" name="country_id1">
                                    <option value="">Select</option>
                                    @foreach ($countries as $country)
                                        <option class="rawCountry{{ $country->id }}" value="{{ $country->id }}">
                                            {{ $country->CountryName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="" id="applyAmt">
                        <input type="hidden" name="" id="applyingAmt">
                        <input type="hidden" name="" id="returnAmt">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success btnSaveRaw">Save</button>
                        <button type="button" class="btn btn-success btnUpdateRaw">Update</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script type="text/javascript">
        var searchRawBalance = "{{ URL::route('searchRawBalance') }}";
        var addRawBalance = "{{ URL::route('addRawBalance') }}";
        var editRawBalance = "{{ URL::route('editRawBalance') }}";
        var updateRawBalance = "{{ URL::route('updateRawBalance') }}";
        var deleteRawBalance = "{{ URL::route('deleteRawBalance') }}";
        var fetchRawBalance = "{{ URL::route('fetchRawBalance') }}";

        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";
    </script>
    <script>
        // Dynamic Attachment Form 1
        var i = 0;
        const dynamicAttachArea3 = document.getElementById("dynamic-attach-area3");
        const dynamicAttachAddMoreBtn3 = document.getElementById("dynamic-attach-add-more-btn3");

        function addDynamicAttach3() {
            dynamicAttachArea3.insertAdjacentHTML("beforeend",
                `

    <div class="mt-3" id='dynamic-attach-input-${i}'>
    <hr>

              <div class="row mt-3">
                  <div class="col-md-4 px-4">
                    <label for="permitno">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ)</label>
                    <input id="permitno" type="text" class="form-control mt-1" name="permitNo[]" >
                    <small class="text-danger">ဥပမာ။ မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                  </div>
                  <div class="col-md-4 px-4">
                    <label for="permitdate">စာနံပါတ်ထုတ်ပေးသည့်နေစွဲ</label>
                    <input id="permitdate" type="date" class="form-control mt-1" name="permitDate[]">
                  </div>
                  <div class="col-md-4 p-6">
                    <label for="permit">MIC Approve Letter <span class="text-danger">(*.pdf)</span></label>
                    <input id="permit" type="file" class="form-control mt-1" name="permit[]"  accept=".pdf" >
                  </div>
              </div>

               <div class="my-3 d-flex justify-content-center">
               <button type='button' onclick="deleteDyanmicAttach3('dynamic-attach-input-${i}')" class="ms-2 btn btn-danger mb-3" style="text-align:center;">Delete</button>
              </div>
        </div>
    `);
            i++;
            dynamicAttachAddMoreBtn3.scrollIntoView();
        }

        function deleteDyanmicAttach3(id) {
            dynamicAttachArea3.removeChild(document.getElementById(id));
        }
    </script>
    <script src="{{ asset('js/customJSFiles/item/rawAmend.js') }}"></script>
@endsection
