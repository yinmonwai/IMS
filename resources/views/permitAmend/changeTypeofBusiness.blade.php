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
        .border {
            padding: 10px 12px;
            border: 1px solid #7a7a52 !important;
        }

        .formborder {
            padding: 10px 25px;
            border: 1px solid #7a7a52 !important;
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

    <div class="container">
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="mt-5 text-end fw-bold">BO26</p>
                </div>
            </div>

            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Applying for the right to change the type of investment business or expand
                        it</b></span>
                <span class="mm"><b>ရင်းနှီးမြှုပ်နှံသည့်လုပ်ငန်းအမျိုးအစား ပြောင်းလဲခွင့် သို့မဟုတ်
                        တိုးချဲ့ခွင့်ပြုပါရန် လျှောက်ထားခြင်း </b></span>
            </p>
        </div>
        <form action="{{ route('submitChangeTypeofBusiness') }}" id="myForm" class="formborder mt-5" method="post"
            enctype="multipart/form-data">
            @csrf
            <p class="text-danger">
                <span class="mm">* ဝန်ကြီးဌာနနှင့်ဖက်ဆက်ဆောင်ရွက်နေသည်ဖြစ်ပါက သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့်
                    မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင် သို့တင်ပြရမည်ဖြစ်ပါသည်။
                </span>
                <span class="en">* If faxing with the ministry, it must be submitted to the
                    Myanmar Investment Commission through the relevant ministry.
                </span>
            </p>
            <div class="bg-light p-3 my-3">
                <div class="form-check mt-2">
                    <input class="form-check-input isChangeIncrease" type="radio" name="isChangeIncrease" id="isIncrease"
                        value="increase" checked>
                    <label class="form-check-label" for="isIncrease">
                        <span class="mm">တိုးချဲ့မည်လား</span>
                        <span class="en">Extend?</span>
                    </label>
                </div>
                <div class="form-check mt-2">
                    <input class="form-check-input isChangeIncrease" type="radio" name="isChangeIncrease" id="isChange"
                        value="change">
                    <label class="form-check-label" for="isChange">
                        <span class="mm">ပြောင်းလဲဆောင်ရွက်မည်လား</span>
                        <span class="en">Change?</span>
                    </label>
                </div>
            </div>
            <p class="text-danger">
                <span class="mm">မူလလုပ်ငန်းအမျိုးအစားသည် ရင်းနှီးမြှုပ်နှံမှုမြှင့်တင်ခြင်းကဏ္ဍတွင် ပါဝင်ခြင်းရှိ/မရှိ</span>
                <span class="en">Whether or not the primary type of business is in the investment promotion sector</span>
            </p>
            <div class="form-check form-check-inline my-2">
                <input class="form-check-input" type="radio" name="checkOrigin" id="originYes" value="1">
                <label class="form-check-label" for="originYes">Yes</label>
            </div>
            <div class="form-check form-check-inline my-2">
                <input class="form-check-input" type="radio" name="checkOrigin" id="originNo" checked value="0">
                <label class="form-check-label" for="originNo">No</label>
            </div>
            <div class="mt-2">
                <p class="text-danger"><span class="isIncreaseAlert">တိုးမြှင့်</span><span class="isChangeAlert"
                        class="d-none">ပြောင်းလဲဆောင်ရွက်မည့်</span>လုပ်ငန်းအမျိုးအစားသည်
                    ရင်းနှီးမြှုပ်နှံမှုမြှင့်တင်ခြင်းကဏ္ဍတွင် ပါဝင်ခြင်းရှိ/မရှိ</p>
                <div class="form-check form-check-inline my-2">
                    <input class="form-check-input" type="radio" name="checkIncrease" id="increaseYes" value="1">
                    <label class="form-check-label" for="increaseYes">Yes</label>
                </div>
                <div class="form-check form-check-inline my-2">
                    <input class="form-check-input" type="radio" name="checkIncrease" id="increaseNo" checked
                        value="0">
                    <label class="form-check-label" for="increaseNo">No</label>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <label for=""><span class="en">Type of Business in Proposal</span><span
                            class="mm">မူလလုပ်ငန်းဆောင်ရွက်မှု အမျိုးအစား</span></label>
                    <input type="text" class="form-control mt-1"
                        value="{{ $profile->businessActivity->code }} | {{ $profile->businessActivity->nameMM }}" disabled>
                </div>

            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <p class="text-danger"><span class="en">Is it same ISIC code of original business and extend or
                            amend business? </span><span class="mm">မူလနှင့် <span
                                class="isIncreaseAlert">တိုးမြှင့်</span><span
                                class="isChangeAlert d-none">ပြောင်းလဲဆောင်ရွက်မည့်</span> လုပ်ငန်း၏ ISIC Code
                            တူညီမှုရှိပါသလား။</span></p>
                    <input type="radio" name="checkISIC" id="sameYes" value="1" checked
                        class="form-check-input"> <label for="sameYes">Yes</label>
                    <input type="radio" name="checkISIC" id="sameNo" class="ms-3 form-check-input" value="0">
                    <label for="sameNo">No</label>
                </div>
            </div>
            <div class="row d-none mt-3" id="isicDiv">
                <div class="col-md-12">
                    <label class="required" for="" class="mb-1"><span class="en">Type of Business Amendment </span><span
                            class="mm">ယခုပြင်ဆင်မည့် လုပ်ငန်းဆောင်ရွက်မှု အမျိုးအစားကို ရွေးချယ်ပါ။ </span></label>
                    <select name="businessType_id" class="form-control form-select select2 businessDiv" required>
                        <option value="">Select</option>
                        @foreach ($businessTypes as $val)
                            <option value="{{ $val->id }}">{{ $val->code }}|{{ $val->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <label for=""><span class="en">Type of Business(Detail)</span><span
                            class="mm">မူလလုပ်ငန်းဆောင်ရွက်မှု အမျိုးအစား (အသေးစိတ်)</span></label>
                    <input type="text" value="{{ $profile->BusinessTypeDes }}" class="form-control" disabled>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <label class="required" for=""><span class="en">Type of Business(Detail) </span><span
                            class="mm">ပြန်လည်ပြင်ဆင်လိုသည့် လုပ်ငန်းအမျိုးအစား (အသေးစိတ်) </span></label>
                    <input type="text" class="form-control mt-1" name="businessType" required>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Reason
                            </span></label>
                        <br />
                        <textarea class="form-control mt-1" name="reason" rows="4" required></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <p class="mb-3 text-danger">
                        <span class="mm">လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့် ရင်းနှီးမြှုပ်နှံမှုပြောင်းလဲခြင်းရှိ/ မရှိ?</span>
                        <span class="en">Is there a change in investment due to a change in business type?</span>
                    </p>
                    <input type="radio" name="isChangeInv" id="changeYes" value="1" class="form-check-input">
                    <label for="changeYes">Yes</label>
                    <input type="radio" name="isChangeInv" id="changeNo" class="ms-3 form-check-input" checked
                        value="0"> <label for="changeNo">No</label>
                    <p id="changeInvDiv" class="d-none mt-2 text-primary">
                        <span class="mm">ရင်းနှီးမြှုပ်နှံမှုပြောင်းလဲခြင်းရှိပါက မတည်းတိုးချဲ့သည့် လျှောက်လွှာအား ထပ်မံလျှောက်ထားရမည် ဖြစ်ပါသည်။ </span>
                        <span class="en">If there is a change in investment, the extension application must be applied again.</span>
                        <a href="{{ route('investmentCapital') }}">[Link]</a>
                    </p>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <p class="mb-3 text-danger">
                        <span class="mm">လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့် လုပ်သားအင်အားပြောင်းလဲခြင်းရှိ/ မရှိ?</span>
                        <span class="en">Has the workforce changed due to a change in business type?</span>
                    </p>
                    <input type="radio" name="isChangeEmp" id="empYes" value="1" class="form-check-input">
                    <label for="empYes">Yes</label>
                    <input type="radio" name="isChangeEmp" id="empNo" class="ms-3 form-check-input" checked
                        value="0"> <label for="empNo">No</label>
                    <p id="changeEmpDiv" class="d-none mt-2 text-primary">
                        <span class="mm">လုပ်သားအင်အားပြောင်းလဲခြင်းရှိပါက ဝန်ထမ်းတိုးချဲ့သည့် လျှောက်လွှာအား ထပ်မံလျှောက်ထားရမည် ဖြစ်ပါသည်။ </span>
                        <span class="en">If there is a change in the workforce, the employee expansion application must be applied again.</span>
                        <a href="{{ route('increaseLabour.index') }}">[Link]</a>
                    </p>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-danger mb-3">
                    <span class="mm"> လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့် စက်ပစ္စည်းများ တိုးမြှင့်တင်သွင်းရန် အစီအစဉ်ရှိပါသလား။ </span>
                    <span class="en">Do you plan to import more equipment due to a change in business type? </span>
                </p>
                <input type="radio" name="changeMachine" id="machineYes" value="1" class="form-check-input">
                <label for="machineYes">Yes</label>
                <input type="radio" name="changeMachine" id="machineNo" class="ms-3 form-check-input" checked
                    value="0"> <label for="machineNo">No</label>
                <br>
                <p class="text-primary d-none" id="machineChangeAlert">
                    <span class="mm">စက်ပစ္စည်းများ ထပ်မံတိုးချဲ့လိုပါက မတည်တိုးလျှောက်လွှာတွင် တိုးချဲ့မည့် စက်ပစ္စည်းများကိုပါ လျှောက်ထားရမည်ဖြစ်ပါသည်။ </span>
                    <span class="en">If you want to expand the equipment, you must apply for the equipment to be expanded in the extension application.</span>
                    <a href="{{ route('investmentCapital') }}">[Link]</a></p>
                <p class="text-danger my-3">
                    <span class="mm">လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့် ထုတ်ကုန်ပစ္စည်းနှင့်ကုန်ကြမ်းများပါ ပြောင်းလဲမှုရှိပါသလား။ </span>
                    <span class="en">Is there a change in products and raw materials due to the change in business type? </span>
                </p>
                <input type="radio" name="productChange" id="productYes" value="1" class="form-check-input">
                <label for="productYes">Yes</label>
                <input type="radio" name="productChange" id="productNo" class="ms-3 form-check-input" checked
                    value="0"> <label for="productNo">No</label>
                <br>
            </div>
            <div id="productChangeDiv" class="d-none">
                <div class="bg-light p-3 my-3">
                    <div class="form-check mt-2">
                        <input class="form-check-input changeType" type="checkbox" name="increase" id="increase"
                            value="increase" checked>
                        <label class="form-check-label" for="increase">
                            ထုတ်ကုန်အမျိုးအစားတိုးမြှင့်ခြင်း
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input changeType" type="checkbox" name="increaseQty" id="increaseQty"
                            value="increaseQty">
                        <label class="form-check-label" for="increaseQty">
                            ထုတ်ကုန်အရေအတွက်တိုးမြှင့်ခြင်း
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input changeType" type="checkbox" name="amend" id="amend"
                            value="amend">
                        <label class="form-check-label" for="amend">
                            ထုတ်ကုန်အမျိုးအစားပြောင်းလဲ၊ပြင်ဆင်ခြင်း
                        </label>
                    </div>
                </div>
                <table>
                    <tr>
                        <td width="40%">
                            <button type="button" class="btn btn-sm btn-success my-3" id="tableProduct">
                                <i class="fa fa-plus-circle"></i>
                                <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                            </button>
                        </td>
                        <td>
                            <span id="productTitle1" class="d-block"><b>တိုးမြှင့်ထုတ်ကုန်ပစ္စည်းစာရင်း</b></span>
                            <span id="productTitle2" class="d-none d-block"><b>ပြင်ဆင်မည့်ထုတ်ကုန်ပစ္စည်းစာရင်း</b></span>
                        </td>
                    </tr>
                </table>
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
                            <th><span class="en">Export Type</span><span class="mm">ရောင်းချမှုစနစ်</span></th>
                            <th width="10%"><span class="en">Action</span><span
                                    class="mm">လုပ်ဆောင်ချက်</span></th>
                        </tr>
                    </thead>
                    <tbody id="productBody">

                    </tbody>
                </table>
                <h6 class="mt-2 text-danger">ပြင်ဆင်/ထပ်မံတင်သွင်းလိုသည့် ကုန်ကြမ်းစာရင်းရှိပါသလား။</h6>
                <div class="form-check form-check-inline my-2">
                    <input class="form-check-input changeRaw" type="radio" name="changeRaw" id="rawYes"
                        value="1">
                    <label class="form-check-label" for="rawYes">Yes</label>
                </div>
                <div class="form-check form-check-inline my-2">
                    <input class="form-check-input changeRaw" type="radio" name="changeRaw" id="rawNo" checked
                        value="0">
                    <label class="form-check-label" for="rawNo">No</label>
                </div>
                <div id="changeRawDiv" class="d-none">
                    <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal"
                        data-bs-target="#RawModal" id="rawTable1">
                        <i class="fa fa-plus-circle"></i>
                        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                    </button>
                    <table class="table table-bordered hover cell-border text-center" id="myTableRaw" width="100%">
                        <thead>
                            <tr class="tr">
                                <th colspan="8"><span class="en">Increase Raw List</span><span
                                        class="mm">ပြင်ဆင်/ထပ်မံတင်သွင်းလိုသည့် ကုန်ကြမ်းစာရင်း</span></th>
                            </tr>
                            <tr>
                                <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                                <th><span class="en">Raw Material Name/HS Code</span><span
                                        class="mm">ကုန်ကြမ်းအမည်/HSကုတ်</span></th>
                                <th><span class="en">Unit</span><span class="mm"> ရေတွက်ပုံ</span></th>
                                <th><span class="en">Qty</span><span class="mm"> အရေအတွက်</span></th>
                                <th><span class="en">Unit Price in USD</span><span class="mm"> တစ်ခုချင်းတန်ဖိုး
                                        (ဒေါ်လာ)</span></th>
                                <th><span class="en">Total Amount</span><span class="mm"> စုစုပေါင်းတန်ဖိုး</span>
                                </th>
                                <th><span class="en">Country of Origin</span><span class="mm">
                                        တင်သွင်းသည့်နိုင်ငံ</span></th>
                                <th><span class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
                            </tr>
                        </thead>
                        <tbody id="rawTable"></tbody>
                    </table>
                </div>
            </div>
            {{-- To check product list amend update in specific product --}}
            <div id="productChangeAlert" class="d-none">
                <p class="text-primary">
                    <span class="mm">ထုတ်ကုန်ပစ္စည်းနှင့် ကုန်ကြမ်းတိုးမြှင့်သည့်လျှောက်လွှာအား
                        လျှောက်ထားဆဲဖြစ်နေပါသဖြင့် ကော်မရှင်ခွင့်ပြုပြီးမှ ထပ်မံလျှောက်ထားရမည်ဖြစ်ပါသည်။
                    </span>
                    <span class="en">The application for increasing product and raw materials is still being applied for, and
                        will have to be applied again after the commission approves.
                    </span>
                </p>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Cover Letter (Reason Details) </span><span
                            class="mm">ကုမ္ပဏီတင်ပြစာ </span></label>
                    <input type="file" class="form-control mt-1" name="coverLetter" required accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Board of Direcotrs' resolution </span><span
                            class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                    <input type="file" class="form-control mt-1" name="bod" required accept=".pdf">
                </div>
                <div class="col-md-6 d-none mt-2" id="increaseInv">
                    <label for=""><span class="en">Increase investment plan</span><span
                            class="mm">မတည်တိုးမြှင့်မည့်အစီအစဉ်</span></label>
                    <input type="file" class="form-control mt-1" name="invPlan" accept=".pdf">
                </div>
                {{-- <div class="col-md-6 d-none mt-2" id="productDiv">
                <label for=""><span class="en">List of Amended Product</span><span class="mm">ပြောင်းလဲမည့်ထုတ်ကုန်ပစ္စည်းများ၏စာရင်း</span></label>
                <input type="file" class="form-control mt-1" name="productList" id="productList" accept=".pdf">
            </div>
            <div class="col-md-6 mt-2 amendRawDiv">
                <label for=""><span class="en">List of Amended Raw Materials by yearly</span><span class="mm">ပြောင်းလဲတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း</span></label>
                <input type="file" class="form-control mt-1" name="yearlyRaw" id="yearlyRaw" accept=".pdf">
            </div> --}}
                <div class="col-md-6 amendRawDiv mt-3">
                    <label for=""><span class="en">Raw Materials(Norm)</span><span
                            class="mm">ကုန်ကြမ်းအသုံးပြုမှုစံနှုန်း</span></label>
                    <input type="file" class="form-control mt-1" name="norm" accept=".pdf">
                </div>
                <div class="col-md-6 mt-3 d-none mt-3" id="isicAtt">
                    <label for=""><span class="en">Document of ISIC Code for origin and changed business
                            type</span><span class="mm">မူလလုပ်ငန်းအမျိုးအစားနှင့် ပြင်ဆင်မည့်လုပ်ငန်းအမျိုးအစား၏ ISIC
                            Code တူညီကြောင်းအထောက်အထား(Document ဖိုင်တွဲရန်)</span></label>
                    <input type="file" class="form-control mt-1" name="isicCode" accept=".pdf">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6 mt-3">
                    <label for=""><span class="en">MIC Permit</span><span
                            class="mm">ကော်မရှင်ခွင့်ပြုမိန့်(သို့)အတည်ပြုမိန့်</span></label>
                    <input type="file" class="form-control mt-1" name="permit" accept=".pdf">
                </div>
                <div class="col-md-6 p-3">
                    <div id="dynamic-attach-area2">
                        <label><span class="en">MIC Approve Letter</span><span class="mm">ယခင်ကော်မရှင်ခွင့်ပြုစာ
                                (ယခင်ပြင်ဆင်၊ ဖြည့်စွက်သည့်စာရှိပါက)</span></label>
                        <div class="d-flex">
                            <input type="file" class="form-control mt-1" accept="application/pdf" name="addatt[]" />
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                        <button type="button" onclick="addDynamicAttach2()" id="dynamic-attach-add-more-btn2"
                            class="btn btn-sm btn-outline-green">+ Add More</button>
                    </div>
                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2" id="btnSubmit"
                        {{ $profile->land->OwnerType == 'Government' ? 'disabled' : '' }} disabled>Submit</button>
                    <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>
        <br><br>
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
    </div>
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
                    </div>
                    <div class="row mt-2">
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
@endsection

@section('scripts')
    <script type="text/javascript">
        var addProductAmend = "{{ URL::route('addProductAmend') }}";
        var editProductAmend = "{{ URL::route('editProductAmend') }}";
        var updateProductAmend = "{{ URL::route('updateProductAmend') }}";
        var deleteProductAmend = "{{ URL::route('deleteProductAmend') }}";
        var fetchProductAmend = "{{ URL::route('fetchProductAmend') }}";

        var addIncreaseRaw = "{{ URL::route('addIncreaseRaw') }}";
        var editIncreaseRaw = "{{ URL::route('editIncreaseRaw') }}";
        var updateIncreaseRaw = "{{ URL::route('updateIncreaseRaw') }}";
        var deleteIncreaseRaw = "{{ URL::route('deleteIncreaseRaw') }}";
        var fetchIncreaseRaw = "{{ URL::route('fetchIncreaseRaw') }}";

        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";
    </script>
    <script>
        $(document).ready(function() {
            $('input[name="isChangeInv"]').click(function(event) {
                if ($('#changeYes').prop('checked')) {
                    $('#changeInvDiv').removeClass('d-none');
                    $('#increaseInv').removeClass('d-none');
                } else {
                    $('#changeInvDiv').addClass('d-none');
                    $('#increaseInv').addClass('d-none');
                }
            });
            $('input[name="isChangeEmp"]').click(function(event) {
                if ($('#empYes').is(':checked')) {
                    $('#changeEmpDiv').removeClass('d-none');
                } else {
                    $('#changeEmpDiv').addClass('d-none');
                }
            });
            $('input[name="changeMachine"]').click(function(event) {
                if ($('#machineYes').is(':checked')) {
                    $('#machineChangeAlert').removeClass('d-none');
                } else {
                    $('#machineChangeAlert').addClass('d-none');
                }
            });
            $('input[name="checkISIC"]').click(function(event) {
                if ($('#sameYes').is(':checked')) {
                    $('#isicDiv').addClass('d-none');
                    $('#isicAtt').removeClass('d-none');
                } else {
                    $('#isicDiv').removeClass('d-none');
                }
            });
            $('input[name="productChange"]').click(function(event) {
                var count = <?php echo $application_head; ?>;
                if ($('#productYes').is(':checked')) {
                    if (count == 0) {
                        $('#productDiv').removeClass('d-none');
                        $('#productList').prop('required', true);
                        $('#productChangeDiv').removeClass('d-none');
                    } else {
                        $('#productChangeAlert').removeClass('d-none');
                    }
                } else {
                    $('#productDiv').addClass('d-none');
                    $('#productList').prop('required', false);
                    $('#productChangeDiv').addClass('d-none');
                    $('#productChangeAlert').addClass('d-none');
                }
            });
            $('input[name="changeRaw"]').click(function() {
                if ($("#rawYes").is(":checked")) {
                    $('.amendRawDiv').removeClass('d-none');
                    $('#changeRawDiv').removeClass('d-none');
                    $('#yearlyRaw').prop('required', true);
                } else {
                    $('.amendRawDiv').addClass('d-none');
                    $('#changeRawDiv').addClass('d-none');
                    $('#yearlyRaw').prop('required', false);
                }
            });
            $('.changeType').click(function(event) {
                if ($('#increase').prop('checked') || $('#increaseQty').prop('checked')) {
                    $('#productTitle1').removeClass('d-none');
                    $('#productTitle2').addClass('d-none');
                } else if ($('#amend').prop('checked')) {
                    $('#productTitle1').addClass('d-none');
                    $('#productTitle2').removeClass('d-none');
                }
            });
            $('input[name="isChangeIncrease"]').click(function(event) {
                if ($('#isIncrease').is(':checked')) {
                    $('.isIncreaseAlert').removeClass('d-none');
                    $('.isChangeAlert').addClass('d-none');
                } else {
                    $('.isIncreaseAlert').addClass('d-none');
                    $('.isChangeAlert').removeClass('d-none');
                }
            });
            $('input[name="checkOrigin"]').click(function(event) {
                if ($('#originYes').is(':checked') && $('#increaseYes').is(':checked')) {
                    $('#btnSubmit').removeAttr('disabled');
                } else {
                    $('#btnSubmit').attr('disabled', true);
                }
            });
            $('input[name="checkIncrease"]').click(function(event) {
                if ($('#originYes').is(':checked') && $('#increaseYes').is(':checked')) {
                    $('#btnSubmit').removeAttr('disabled');
                } else {
                    $('#btnSubmit').attr('disabled', true);
                }
            });
        });
    </script>
    <script>
        $('.businessDiv').select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
        });
    </script>
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea2 = document.getElementById("dynamic-attach-area2");
        const dynamicAttachAddMoreBtn2 = document.getElementById("dynamic-attach-add-more-btn2");

        function addDynamicAttach2() {
            dynamicAttachArea2.insertAdjacentHTML("beforeend",
                `
      <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
          <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />

          <button type='button' onclick="deleteDyanmicAttach2('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
      </div>
      `);

            i++;
            dynamicAttachAddMoreBtn2.scrollIntoView();
        }

        function deleteDyanmicAttach2(id) {
            dynamicAttachArea2.removeChild(document.getElementById(id));
        }
    </script>
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
    <script src="{{ asset('js/customJSFiles/amend/productAmend.js') }}"></script>
@endsection
