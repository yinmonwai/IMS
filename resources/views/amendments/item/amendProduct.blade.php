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
        <div class="row">
            <div class="col-6">
                <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                        </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                            Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong>
                </p>
            </div>
            <div class="col-6">
                <p class="mt-5 fw-bold text-end">BO25</p>
            </div>
        </div>
        <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="en"><b>Applying for permission to change or expand product categories</b></span>
            <span class="mm"><b>ထုတ်ကုန်အမျိုးအစား ပြောင်းလဲခြင်း သို့မဟုတ် တို့းမြှင့်ခွင့်ပြုပါရန်
                    လျှောက်ထားခြင်း</b></span>
        </p>
        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session()->get('error') }}
            </div>
        @endif
        @if ($application_head != 0)
            <h5 class="text-danger text-center mt-5">ထုတ်ကုန်အမျိုးအစား ပြောင်းလဲခြင်း သို့မဟုတ် တို့းမြှင့်ခွင့်ပြုခြင်း
                လျှောက်လွှာအား လျှောက်ထားဆဲဖြစ်ပါသည်။</h5>
        @endif
        <form action="{{ route('submitAmendProduct') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="my-5 tabcontent {{ $application_head != 0 ? 'd-none' : '' }}">
                <div class="bg-light p-3 my-3">
                    <div class="form-check mt-2">
                        <input class="form-check-input changeType" type="checkbox" name="increase" id="increase"
                            value="increase" checked>
                        <label class="form-check-label" for="increase">
                            <span class="mm">ထုတ်ကုန်အမျိုးအစားတိုးမြှင့်ခြင်း</span>
                            <span class="en">Increasing Product Type</span>
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input changeType" type="checkbox" name="increaseQty" id="increaseQty"
                            value="increaseQty">
                        <label class="form-check-label" for="increaseQty">
                            <span class="mm">ထုတ်ကုန်အရေအတွက်တိုးမြှင့်ခြင်း</span>
                            <span class="en">Increasing the number of products</span>
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input changeType" type="checkbox" name="amend" id="amend"
                            value="amend">
                        <label class="form-check-label" for="amend">
                            <span class="mm">ထုတ်ကုန်အမျိုးအစားပြောင်းလဲ၊ပြင်ဆင်ခြင်း</span>
                            <span class="en">Product type change, preparation</span>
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
                            <span id="productTitle1" class="d-block">
                                <b class="mm">တိုးမြှင့်ထုတ်ကုန်ပစ္စည်းစာရင်း</b>
                                <b class="en">Increased product inventory</b>
                            </span>
                            <span id="productTitle2" class="d-none d-block">
                                <b class="mm">ပြင်ဆင်မည့်ထုတ်ကုန်ပစ္စည်းစာရင်း</b>
                                <b class="en">List of products to be prepared</b>
                            </span>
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
                            <th><span class="en">Sale System</span><span class="mm">ရောင်းချမှုစနစ်</span></th>
                            <th width="10%"><span class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="productBody">

                    </tbody>
                </table>
                <h6 class="mt-2 text-danger">
                    <span class="mm">ထုတ်ကုန်အသစ်သည် မူလလုပ်ငန်းအမျိုးအစားအောက်တွင် အကျုံးဝင်မှုရှိပါသလား။</span>
                    <span class="en">Does the new product fall under the original business category?</span>
                </h6>
                <div class="form-check form-check-inline my-2">
                    <input class="form-check-input checkISIC" type="radio" name="checkISIC" id="isicYes"
                        value="1">
                    <label class="form-check-label" for="isicYes">Yes</label>
                </div>
                <div class="form-check form-check-inline my-2">
                    <input class="form-check-input checkISIC" type="radio" name="checkISIC" id="isicNo" checked
                        value="0">
                    <label class="form-check-label" for="isicNo">No</label>
                </div>
                <h6 class="mt-2 text-danger">
                    <span class="mm">ပြင်ဆင်/ထပ်မံတင်သွင်းလိုသည့် ကုန်ကြမ်းစာရင်းရှိပါသလား။</span>
                    <span class="en">Do you have a list of raw materials that you would like to amend/submit again?</span>
                </h6>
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
                    {{-- <p class="mt-2 text-primary">တစ်နှစ်စာကုန်ကြမ်းစာရင်းသည် {{en2mmNumber($approvedDate->AnnualRawStartDate)}} မှ {{en2mmNumber($approvedDate->AnnualRawEndDate)}} အထိ တင်သွင်းခွင့်သက်တမ်းရှိပါသည်။ ယခုတိုးမြှင့်ကုန်ကြမ်းအား ဤတင်သွင်းဆဲ တစ်နှစ်စာကုန်ကြမ်းစာရင်းထဲသို့ ထည့်သွင်းမည်လား။</p>
        <div class="form-check form-check-inline">
          <input class="form-check-input isAddBalance" type="radio" name="isAddBalance" id="balanceYes" value="1">
          <label class="form-check-label" for="balanceYes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input isAddBalance" type="radio" name="isAddBalance" id="balanceNo" checked value="0">
          <label class="form-check-label" for="balanceNo">No</label>
        </div>
        <br> --}}
                    <p class="text-primary">
                        <span class="mm">ထုတ်ကုန်အတွက်လိုအပ်သည့် တိုးမြှင့်ကုန်ကြမ်းစာရင်းအား ဖြည့်ပါ။</span>
                        <span class="en">Fill in the incremental raw material inventory required for the product.</span>
                    </p>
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
                    {{-- <p class="mt-2 text-primary">တိုးမြှင့်ကုန်ကြမ်းအား အခွန်ကင်းလွတ်ခွင့် (သို့) သက်သာခွင့် လျှောက်ထားမည်လား။</p>
        <div class="form-check form-check-inline">
          <input class="form-check-input taxExemptAdd" type="radio" name="taxExemptAdd" id="taxExemptYes" value="1">
          <label class="form-check-label" for="taxExemptYes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input taxExemptAdd" type="radio" name="taxExemptAdd" id="taxExemptNo" checked value="0">
          <label class="form-check-label" for="taxExemptNo">No</label>
        </div>
        <br> --}}
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <p class="mb-3 text-danger">
                            <span class="mm">ထုတ်ကုန်တိုးမြှင့်ခြင်းကြောင့် ရင်းနှီးမြှုပ်နှံမှုပြောင်းလဲခြင်းရှိ/မရှိ?</span>
                            <span class="en">Is there a change in investment due to increased output or No?</span>
                        </p>
                        <input class="form-check-input" type="radio" name="isChangeInv" id="changeYes"
                            value="1"> <label for="changeYes">Yes</label>
                        <input type="radio" name="isChangeInv" id="changeNo" class="ms-3 form-check-input" checked
                            value="0"> <label for="changeNo">No</label>
                        <p id="changeInvDiv" class="d-none mt-2 text-primary">
                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှုပြောင်းလဲခြင်းရှိပါက မတည်းတိုးချဲ့သည့် လျှောက်လွှာအား သီးသန့်လျှောက်ထားရမည် ဖြစ်ပါသည်။ </span>
                            <span class="en">If there is a change in investment, the extension application must be applied separately.</span>
                            <a href="{{ route('investmentCapital') }}">[Link]</a>
                        </p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <p class="mb-3 text-danger">
                            <span class="mm">ထုတ်ကုန်တိုးမြှင့်ခြင်းကြောင့် လုပ်သားအင်အားပြောင်းလဲခြင်းရှိ/ မရှိ?</span>
                            <span class="en">Has the workforce changed due to increased output?</span>
                        </p>
                        <input class="form-check-input" type="radio" name="isChangeEmp" id="empYes"
                            value="1"> <label for="empYes">Yes</label>
                        <input type="radio" name="isChangeEmp" id="empNo" class="ms-3 form-check-input" checked
                            value="0"> <label for="empNo">No</label>
                        <p id="changeEmpDiv" class="d-none mt-2 text-primary">
                            <span class="mm">လုပ်သားအင်အားပြောင်းလဲခြင်းရှိပါက ဝန်ထမ်းတိုးချဲ့သည့် လျှောက်လွှာအား သီးသန့်လျှောက်ထားရမည် ဖြစ်ပါသည်။ </span>
                            <span class="en">If there is a change in the workforce, the employee expansion application must be applied separately.</span>
                            <a href="{{ route('increaseLabour.index') }}">[Link]</a>
                        </p>
                    </div>
                </div>
                <div class="mt-3">
                    <p for="changeMachine" class="text-danger mb-3">
                        <span class="mm">ထုတ်ကုန်တိုးမြှင့်ခြင်းကြောင့် စက်ပစ္စည်းများ တိုးမြှင့်တင်သွင်းရန် အစီအစဉ်ရှိ/ မရှိ?</span>
                        <span class="en">Do you plan to import more equipment due to increased production?</span>
                    </p>
                    <input class="form-check-input" type="radio" name="changeMachine" id="machineYes" value="1">
                    <label for="machineYes">Yes</label>
                    <input type="radio" name="changeMachine" id="machineNo" class="ms-3 form-check-input" checked
                        value="0"> <label for="machineNo">No</label>
                    <p class="text-primary d-none" id="machineChangeAlert">
                        <span class="mm">စက်ပစ္စည်းများ ထပ်မံတိုးချဲ့လိုပါက မတည်တိုးလျှောက်လွှာတွင် တိုးချဲ့မည့် စက်ပစ္စည်းများကိုပါ လျှောက်ထားရမည်ဖြစ်ပါသည်။ </span>
                        <span class="en">If you want to expand the equipment, you must apply for the equipment to be expanded in the extension application.</span>
                        <a href="{{ route('investmentCapital') }}">[Link]</a></p>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <label for="reason" class="required"><span class="en">Reason for Amendment </span> <span
                                class="mm">ပြင်ဆင်ဖြည့်စွက်ရသည့် အကြောင်းအရင်း </span></label>
                        <textarea id="reason" type="text" class="form-control mt-1" rows="4" name="reason" required></textarea>
                    </div>
                </div>
                <h4 class="my-3">
                    <span class="mm">ဖိုင်တွဲများ</span>
                    <span class="en">Attachments</span>
                </h4>
                <div class="row">
                    <div class="col-md-6">
                        <label for="" class="required"><span class="en">Cover Letter (Reason Details) </span><span
                                class="mm">ကုမ္ပဏီတင်ပြစာ(ပြောင်းလဲသည့်အကြောင်းအရင်းအပါအဝင်) </span></label>
                        <input type="file" class="form-control mt-1" name="coverLetter" required accept=".pdf">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Board of Direcotrs' resolution </span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input type="file" class="form-control mt-1" name="bod" required accept=".pdf">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for=""><span class="en">Raw Materials(Norm)</span><span
                                class="mm">ကုန်ကြမ်းအသုံးပြုမှုစံနှုန်း</span></label>
                        <input type="file" class="form-control mt-1" name="norm" accept=".pdf">
                    </div>
                    {{-- <div class="col-md-6">
            <label for=""><span class="en">Amend List of Raw Material<span class="text-danger">(If any*)</span></span><span class="mm">ပြင်ဆင်/ ထပ်မံတင်သွင်းလိုသည့် ကုန်ကြမ်းပစ္စည်းစာရင်း<span class="text-danger">(ရှိပါက*)</span></span></label>
            <input type="file" class="form-control mt-1" name="amendRaw" accept=".pdf">
        </div> --}}
                    {{-- <div class="col-md-6">
            <label for=""><span class="en">Updated Product List</span><span class="mm">တိုးမြှင့်ထုတ်ကုန်စာရင်း</span></label>
            <input type="file" class="form-control mt-1" name="productList" accept=".pdf">
        </div> --}}
                    <div class="col-md-6">
                        <label for=""><span class="en">Photo of increased product<span
                                    class="text-danger">(If any)</span></span><span
                                class="mm">ထုတ်ကုန်ပစ္စည်းနမူနာပုံစံ<span
                                    class="text-danger">(ရှိပါက)</span></span></label>
                        <input type="file" class="form-control mt-1" name="productPhoto" accept=".pdf">
                    </div>
                </div>
                <div class="row mt-3">
                    {{-- <div class="col-md-6">
          <label for=""><span class="en">Table of original and amend list<span class="text-danger">(If any*)</span></span><span class="mm">အခြားပြင်ဆင်ချက်များ၏ မူလနှင့် ပြင်ဆင်မှု နှိုင်းယှဉ်ဖော်ပြချက်ဇယား <span class="text-danger">(ရှိပါက*)</span></span></label>
          <input type="file" class="form-control mt-1" name="tableOfhistory" accept=".pdf">
        </div> --}}
                    <div class="col-md-6 d-none mt-3" id="increaseInv">
                        <label for="" class="required"><span class="en">Increase investment plan </span><span
                                class="mm">မတည်တိုးမြှင့်မည့်အစီအစဉ် </span></label>
                        <input type="file" class="form-control mt-1 increaseInv" name="invPlan" accept=".pdf">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="en">Contract (Draft)<span class="text-danger">(If
                                    any)</span></span><span class="mm">စာချုပ်ချုပ်ဆိုထားခြင်းရှိပါက စာချူပ်(မူကြမ်း)
                                <span class="text-danger">(ရှိပါက)</span></span></label>
                        <input type="file" class="form-control mt-1" name="draftContract" accept=".pdf">
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="required" for=""><span class="en">Document of ISIC Code for origin and increased
                                products </span><span class="mm">မူလထုန်ကုန်နှင့် တိုးမြှင့်ထုန်ကုန်၏ ISIC Code(Document
                                ဖိုင်တွဲရန်) </span></label>
                        <input type="file" class="form-control mt-1" name="isicCode" accept=".pdf" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for="" class="required"><span class="en">MIC Permit </span><span
                                class="mm">ကော်မရှင်ခွင့်ပြုမိန့်(သို့)အတည်ပြုမိန့် </span></label>
                        <input type="file" class="form-control mt-1" name="permit" accept=".pdf" required>
                    </div>
                    {{-- <div class="col-md-6 d-none mt-3" id="form6Div">
          <label for=""><span class="en">Form 6</span><span class="mm">ပုံစံ(၆)</span></label>
          <input type="file" class="form-control mt-1" name="form6" id="form6" accept=".pdf">
        </div> --}}
                </div>
                <hr>
                <div class="d-flex justify-content-end mt-4 submitDiv">
                    <button class="btn btn-green me-2" id="btnSubmit" disabled>Submit</button>
                    <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>
        <br>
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
                                    <label class="modallabel required">
                                        <span class="en">Product Name </span> <span class="mm">ထုတ်ကုန်ပစ္စည်းအမည်
                                        </span>
                                    </label>
                                    <input type="text" class="form-control Pdescription" name="Pdescription" required>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">HS
                                            ကုတ်နံပါတ် </span><span class="en">HS Code </span></label>
                                    <select class="form-select PhsCode_id" name="PhsCode_id" required autocomplete="off">
                                        <option value="">Select</option>
                                        @foreach ($hsCode as $code)
                                            <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                                {{ $code->code }} | {{ $code->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                            class="mm">ထုတ်ကုန်တံဆိပ် </span><span class="en">Brand </span></label>
                                    <input type="text" class="form-control PBrand" name="brand" required
                                        min="0" step="any">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label for="" class="modallabel col-md-12 required" style="padding:0px;"><span
                                            class="mm">တင်ပို့မည့်နိုင်ငံ </span><span class="en">Export
                                            Country </span></label>
                                    <select class="selectpicker form-control countrySelect" multiple
                                        data-live-search="true" name="Pcountry[]" style="background:red;">
                                        @foreach ($countries as $country)
                                            <option id="productCountry{{ $country->id }}" value="{{ $country->id }}">
                                                {{ $country->CountryName }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ </span><span class="en">Unit </span></label>
                                    <input type="text" class="form-control Punit" name="Punit" required
                                        min="0" step="any">
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                            class="mm">အရေအတွက် </span><span class="en">Qty </span></label>
                                    <input type="number" class="form-control Pqty" name="Pqty" required
                                        min="0" step="any">
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း </span><span class="en">Unit Price </span></label>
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
                                    <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                            class="mm">ရောင်းချမှုစနစ် </span><span class="en">Sale
                                            System </span></label>
                                    <select class="form-control exportType" name="exportType" autocomplete="off">
                                        <option value="">Select</option>
                                        @foreach ($formOfInvest as $val)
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
                            <label class="modallabel required">
                                <span class="en">Raw Name </span> <span class="mm">ကုန်ကြမ်းအမည် </span>
                            </label>
                            <input type="text" class="form-control description1" name="description1" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ် </span><span class="en">HS Code </span></label>
                            <select class="form-control hsCode_id1" name="hsCode_id1" required autocomplete="off">
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->code }} | {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ် </span><span class="en">HS Code </span></label>
                            <select class="form-control first_hsCode_id1" name="first_hsCode_id1" required disabled
                                autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ် </span><span class="en">HS Code </span></label>
                            <select class="form-control sec_hsCode_id1" name="sec_hsCode_id1" required disabled
                                autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel required">
                                <span class="en">Unit </span> <span class="mm">ယူနစ် </span>
                            </label>
                            <input type="text" class="form-control unit1" name="unit1">
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                    class="mm">အရေအတွက် </span><span class="en">Quantity </span></label>
                            <input type="number" class="form-control qty1" name="qty1" required min="0"
                                step="any" id="rawQty">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                    class="mm">ဈေးနှုန်း </span><span class="en">Unit Price </span></label>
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
                        {{-- <div class="col-md-6">
            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">အခွန်ကင်းလွတ်(သို့မဟုတ်)အခွန်ပေးဆောင်</span><span class="en">Tax incentive or Tax</span></label>
            <select class="form-control isTaxExempt" name="isTaxExempt">
              <option class="isTaxExempt1" value="1">အခွန်ကင်းလွတ်</option>
              <option class="isTaxExempt2" value="0">အခွန်ပေးဆောင်</option>
            </select>
          </div> --}}
                        <div class="col-md-6" id="countryCol">
                            <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                    class="mm">တင်သွင်းသည့်နိုင်ငံ </span><span class="en">Country of
                                    Origin </span></label>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTableProduct').DataTable();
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
        $('input[name="checkISIC"]').click(function(event) {
            if ($('#isicYes').prop('checked')) {
                $('#btnSubmit').removeAttr('disabled');
            } else {
                $('#btnSubmit').attr('disabled', true);
            }
        });
        $('input[name="changeRaw"]').click(function() {
            if ($("#rawYes").is(":checked")) {
                $('#changeRawDiv').removeClass('d-none');
            } else {
                $('#changeRawDiv').addClass('d-none');
            }
        });
        // $('input[name="taxExemptAdd"]').click(function(){
        //   if ($("#taxExemptYes").is(":checked")) {
        //     $('#form6Div').removeClass('d-none');
        //     $('#form6').attr('required', true);
        //   }else{
        //     $('#form6Div').addClass('d-none');
        //     $('#form6').removeAttr('required');
        //   }
        // });
        $('input[name="isChangeInv"]').click(function(event) {
            if ($('#changeYes').prop('checked')) {
                $('#changeInvDiv').removeClass('d-none');
                $('#increaseInv').removeClass('d-none');
                $('.increaseInv').attr('required','true');
            } else {
                $('#changeInvDiv').addClass('d-none');
                $('#increaseInv').addClass('d-none');
                $('.increaseInv').removeAttr('required');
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
    </script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.countrySelect').selectpicker();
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
