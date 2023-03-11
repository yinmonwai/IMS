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
        <div class="row">
            <div class="col-6">
                <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br /> &nbsp;
                        &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman </span> <br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment Commission</span><span
                            class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            </div>
            <div class="col-6">
                <p class="mt-5 fw-bold text-end">BO33</p>
            </div>
        </div>
        <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="en"><b>Apply Machinery Import with Drawback/TI System</b></span>
            <span class="mm"><b>စက်ပစ္စည်းများ Draw Back/TI စနစ်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် တင်ပြ လာခြင်း </b></span>
        </p>

        <form action="{{ route('MachineDrawbackTI') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="appType_id" value="{{ $appType_id }}">
            <div class="my-5 tabcontent">
                <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#RawModal"
                    style="float: right;" id="rawTable1">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
                <table class="table table-bordered display hover cell-border data-table text-center" id="drawbackTable"
                    width="100%">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th colspan="10"><b>စက်ပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Item Name</span><span class="mm">ပစ္စည်းအမျိုးအမည်</span> </th>
                            <th><span class="en">HS Code</span><span class="mm">HS ကုတ်</span></th>
                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                            <th><span class="en">Total Price</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>
                            <th><span class="en">Country of <br> Origin</span><span class="mm">တင်သွင်းသည့် <br>
                                    နိုင်ငံ</span></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
                <br>
                <div class="mb-5">
                    <div class="border ms-2 mr-4">
                        @php
                            $i = 0;
                        @endphp
                        <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                            <p class="text-danger mt-3">
                                <span class="mm">** ယခုတင်သွင်းရန် တင်ပြထားသည့် ပစ္စည်းအမျိုးအမည်၊ အရေအတွက်၊
                                    တန်ဖိုးများနှင့် ပူးတွဲတင်ပြထားသည့် Invoice ပါ အချက်အလက်များ ကိုက်ညီမှုရှိကြောင်း
                                    ဝန်ခံဂတိပြုပါသည်။</span>
                                <span class="en">** I hereby certify that the type, quantity, and value of the items submitted
                                    for import are consistent with the information on the attached invoice.
                                </span>
                            </p>
                            <div class="row mt-3">
                                <div class="col-md-4 px-4">
                                    <label class="required" for="invoiceNo"><span class="en">Invoice No </span><span
                                            class="mm">ကုန်ပို့လွှာနံပါတ် </span></label>
                                    <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]"
                                        required>
                                </div>
                                <div class="col-md-4 px-4">
                                    <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span
                                            class="mm">ကုန်ပို့လွှာရက်စွဲ </span></label>
                                    <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]"
                                        required>
                                </div>
                                <div class="col-md-4 px-4">
                                    <label class="required" for="amount"><span class="en">Amount </span><span
                                            class="mm">တင်သွင်းမည့်တန်ဖိုး </span></label>
                                    <input id="amount" type="number" step="any" min="0" required
                                        class="form-control mt-1" name="amount[]">
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-md-6 px-4">
                                    <label class="required" for="termOfPayment"><span class="en">Terms of Payment </span><span
                                            class="mm">ငွေပေးချေမည့်စနစ် </span></label>
                                    <input id="termOfPayment" type="text" class="form-control mt-1"
                                        name="termOfPayment[]" required>
                                </div>
                                <div class="col-md-6 px-4">
                                    <label class="required" for="invoice"><span class="en">Invoice </span><span
                                            class="mm">ကုန်ပို့လွှာ </span></label>
                                    <input id="invoice" type="file" class="form-control mt-1" name="invoice[]"
                                        required accept=".pdf">
                                </div>
                            </div>
                            <div class="mt-3 d-flex justify-content-center">
                                <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                    class="btn btn-outline-green mb-3">+ Add More</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row m-1">
                    <div class="col-6">
                        <label class="required"><span class="en">Cover Letter</span><span class="mm">ကုမ္ပဏီတင်ပြစာ</span> <span
                                class="text-danger">(*.pdf) </span></label>
                        <div class="d-flex">
                            <input type="file" class="form-control mt-1" accept="application/pdf" required
                                name="coverLetter" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-danger mb-2"></small>
                        <label class="required"><span class="en">MIC Approve Letter</span><span
                                class="mm">မူလအဆိုပြုချက်ပါတွင်တင်သွင်းခွင့်တင်ပြခဲ့ပါက ကော်မရှင်ခ္ငင့်ပြုစာ</span>
                            <span class="text-danger">(*.pdf) </span></label>
                        <input type="file" class="form-control mt-1" name="comAppLetter" accept=".pdf" required>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6 p-3">
                        <div id="dynamic-attach-area2" class="px-2">
                            <label><span class="en">Recommendation Letter</span> <span
                                    class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထောက်ခံစာ</span> <span
                                    class="text-danger">(*.pdf)</span></label>
                            <div class="d-flex">
                                <input type="file" class="form-control mt-1" accept="application/pdf"
                                    name="addatt[]" />
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach2()" id="dynamic-attach-add-more-btn2"
                                class="btn btn-sm btn-outline-green">+ Add More</button>
                        </div>
                    </div>
                    <div class="col-md-6 p-3">
                        <div id="dynamic-attach-area4" class="px-2">
                            <label><span class="en">Other Approve Letter</span><span
                                    class="mm">အခြားခွင့်ပြုစာ</span> <span class="text-danger">(*.pdf)</span></label>
                            <div class="d-flex">
                                <input type="file" class="form-control mt-1" accept="application/pdf"
                                    name="otheratt[]" />

                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach4()" id="dynamic-attach-add-more-btn4"
                                class="btn btn-sm btn-outline-green">+ Add More</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end my-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                </div>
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
                            class="mm">စက်ပစ္စည်းအချက်အလက်</span><span class="en">Machine Information</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">

                    <input type="hidden" id="fcode">
                    <input type="hidden" id="scode">
                    <input type="hidden" id="raw_id">

                    <ul id="errorDrawback">
                    </ul>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="en">Item Name</span> <span class="mm">စက်ပစ္စည်းအမည် </span>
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
                                <span class="en">Unit</span> <span class="mm">ယူနစ် </span>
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
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span
                                    class="mm">တင်သွင်းသည့်ပုံစံ</span><span class="en">Import From
                                </span></label>
                            <select class="form-control importType_id" name="importType_id">
                                <option class="rawImport1" value="1">Foreign</option>
                                <option class="rawImport2" value="2">Local</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span
                                    class="mm">ပစ္စည်းအမျိုးအစား</span><span class="en">Machine
                                    Type</span></label>
                            <select class="form-control machineType_id" name="machineType_id">
                                <option value="151">Select</option>
                                @foreach ($machineType as $result)
                                    <option class="machineType{{ $result->id }}" value="{{ $result->id }}">
                                        {{ $result->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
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
                    <button type="button" class="btn btn-success btnSaveDrawback">Save</button>
                    <button type="button" class="btn btn-success btnUpdateDrawback">Update</button>
                </div>
            </div>
        </div>
    </div>

    </div>
    <script type="text/javascript">
        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";

        var updateMachineDrawback = "{{ URL::route('updateMachineDrawback') }}";
        var addMachineDrawback = "{{ URL::route('addMachineDrawback') }}";
        var fetchMachineDrawback = "{{ URL::route('fetchMachineDrawback') }}";
        var deleteMachineDrawback = "{{ URL::route('deleteMachineDrawback') }}";
    </script>
    <script>
        // Dynamic Attachment Form 1
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `

      <div class="mt-3" id='dynamic-attach-input-${i}'>
      <hr>

                <div class="row mt-3">
                    <div class="col-md-4 px-4">
                      <label class="required" for="invoiceNo"><span class="en">Invoice No </span><span class="mm">ကုန်ပို့လွှာနံပါတ် </span></label>
                      <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]" required>
                    </div>
                    <div class="col-md-4 px-4">
                      <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span class="mm">ကုန်ပို့လွှာရက်စွဲ </span></label>
                      <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]" required>
                    </div>
                    <div class="col-md-4 px-4">
                      <label class="required" for="amount"><span class="en">Amount </span><span class="mm">တင်သွင်းမည့်တန်ဖိုး </span></label>
                      <input id="amount" type="number" step="any" min="0" class="form-control mt-1" name="amount[]" required>
                    </div>
                </div>

                <div class="row my-3">
                    <div class="col-md-6 px-4">
                      <label class="required" for="termOfPayment"><span class="en">Terms of Payment </span><span class="mm">ငွေပေးချေမည့်စနစ် </span></label>
                      <input id="termOfPayment" type="text" class="form-control mt-1" name="termOfPayment[]" required>
                    </div>
                    <div class="col-md-6 px-4">
                      <label class="required" for="invoice"><span class="mm">ကုန်ပို့လွှာ </span><span class="en">Invoice </span></label>
                      <input id="invoice" type="file" class="form-control mt-1" name="invoice[]" required accept=".pdf">
                    </div>

                 </div>

                 <div class="my-3 d-flex justify-content-center">
                 <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-danger mb-3" style="text-align:center;">Delete</button>
                </div>

          </div>

      `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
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
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea4 = document.getElementById("dynamic-attach-area4");
        const dynamicAttachAddMoreBtn4 = document.getElementById("dynamic-attach-add-more-btn4");

        function addDynamicAttach4() {
            dynamicAttachArea4.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />

        <button type='button' onclick="deleteDyanmicAttach4('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
    </div>
    `);

            i++;
            dynamicAttachAddMoreBtn4.scrollIntoView();
        }

        function deleteDyanmicAttach4(id) {
            dynamicAttachArea4.removeChild(document.getElementById(id));
        }
    </script>
    <script src="{{ asset('js/customJSFiles/item/drawbackTIForm.js') }}"></script>
@endsection
