@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 15px 10px;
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
                    <p class="mt-5 fw-bold text-end">BO4</p>
                </div>
            </div>
            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Initial Raw Materials with Form 6</b></span>
                <span class="mm"><b>ကနဦး ကုန်ကြမ်းပစ္စည်းများအား အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန်
                        ပုံစံ (၆) ဖြင့် တင်ပြခြင်း</b></span>
            </p>
        </div>
        <form action="{{ route('submitInitialRawForm6') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="appType_id" value="{{ $appType_id }}">
            <div class="my-5 tabcontent mx-2">
                <table class="table table-border mt-2 hover cell-border text-center compact" id="myTableRaw">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th colspan="10"><span class="mm"><b>ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်း ပစ္စည်း</b></span>
                            <span class="en"><b>Raw materials to be imported from abroad</b></span></th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Raw Name/ <br> HS Code</span><span class="mm">ကုန်ကြမ်းအမျိုးအမည်/
                                    <br> HS ကုတ်</span> </th>
                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                            <th><span class="en">Total Price</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>
                            <th><span class="en">Country of <br> Origin</span><span class="mm">တင်သွင်းသည့် <br>
                                    နိုင်ငံ</span></th>
                            <th><span class="en">Original Import Qty</span><span class="mm">မူလတင်သွင်းမည့် <br> အရေအတွက်</span></th>
                            <th><span class="en">Amend Import Qty</span><span class="mm">ယခုတင်သွင်းမည့် <br> အရေအတွက်</span></th>
                            {{-- <th></th> --}}
                            {{-- <th></th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($raws as $raw)
                            @php
                                $qty = (($raw->Qty)/12)*2;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $raw->Description }}<br>{{ $raw->hs_code->code }}</td>
                                <td>{{ $raw->Unit }}</td>
                                <td>{{ $raw->Qty }}</td>
                                <td>{{ $raw->UnitPrice }}</td>
                                <td>{{ $raw->TotalPrice }}</td>
                                <td><x-countries :countries="$countries" :val="$raw" /></td>
                                <td><input class="text-center" type="number" value="{{ number_format($qty,2) }}" disabled></td>
                                <td><input class="text-center" name="qty{{ $raw->id }}" max="{{ number_format($qty,2) }}" step="0.01" type="number"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <input type="hidden" id="totalAmount">
                <div class="my-5">
                    <div class="border ms-2 mr-4">
                        @php
                            $i = 0;
                        @endphp
                        <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                            <p class="text-danger mt-3">
                                <span class="mm">** ယခုတင်သွင်းရန် တင်ပြထားသည့် ပစ္စည်းအမျိုးအမည်၊ အရေအတွက်၊
                                တန်ဖိုးများနှင့် ပူးတွဲတင်ပြထားသည့် Invoice ပါ အချက်အလက်များ ကိုက်ညီမှုရှိကြောင်း
                                ဝန်ခံဂတိပြုပါသည်။</span>
                                <span class="en">** The type, quantity, and quantity of items submitted for import I agree to confirm that the values and the information in the attached invoice are consistent.</span></p>
                            <div class="row mt-3">
                                <div class="col-md-4 px-4">
                                    <label for="invoiceNo"><span class="en">Invoice No</span><span
                                            class="mm">ကုန်ပို့လွှာနံပါတ်</span></label>
                                    <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]"
                                        required>
                                </div>
                                <div class="col-md-4 px-4">
                                    <label for="invoiceDate"><span class="en">Invoice Date</span><span
                                            class="mm">ကုန်ပို့လွှာရက်စွဲ</span></label>
                                    <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]"
                                        required>
                                </div>
                                <div class="col-md-4 px-4">
                                    <label for="amount"><span class="en">Amount</span><span
                                            class="mm">တင်သွင်းမည့်တန်ဖိုး</span></label>
                                    <input id="amount" type="number" step="any" min="0"
                                        class="form-control mt-1 invoiceAmt" name="amount[]">
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-md-6 px-4">
                                    <label for="termOfPayment"><span class="en">Terms of Payment</span><span
                                            class="mm">ငွေပေးချေမည့်စနစ်</span></label>
                                    <input id="termOfPayment" type="text" class="form-control mt-1"
                                        name="termOfPayment[]" required>
                                </div>
                                <div class="col-md-6 px-4">
                                    <label for="invoice"><span class="en text-danger">Please attach Invoice with .pdf format. *</span><span
                                            class="mm text-danger">Invoice အား .pdf format ဖြင့်ဖိုင်တွဲပါ။ * </span></label>
                                    <input id="invoice" type="file" class="form-control mt-1" name="invoice[]" required
                                        accept=".pdf">
                                </div>
                            </div>
                            <div class="mt-3 d-flex justify-content-center">
                                <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                    class="btn btn-outline-green mb-3">+ Add More</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row ms-2">
                    <h5 class="my-2"><span class="en">Attachments</span><span class="mm">ဖိုင်တွဲရန်</span>
                    </h5>
                    <div class="row">
                        <div class="col-6 mt-2">
                            <label class="required"><span class="en">Cover Letter </span><span
                                    class="mm">ကုမ္ပဏီတင်ပြစာ </span></label>
                            <div class="d-flex">
                                <input type="file" class="form-control mt-1" accept="application/pdf"
                                    name="coverLetter" required />
                            </div>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="required"><span class="en">Progress photo of factory </span><span
                                    class="mm">စက်ရုံတည်ဆောက်ပြီးစီးမှုနှင့်
                                    စက်တပ်ဆင်ပြီးစီးမှုအခြေအနေမှတ်တမ်းဓါတ်ပုံ </span></label>
                            <input type="file" class="form-control mt-1" name="progressImg" accept=".pdf" required>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="required"><span class="en">Evidence of completed investment capital </span><span
                                    class="mm">မတည်ငွေရင်းထည့်ဝင်ပြီးစီးမှု(ငွေသား/ပစ္စည်း) </span></label>
                            <div class="d-flex">
                                <input type="file" class="form-control mt-1" accept="application/pdf"
                                    name="investment" required />
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="required"><span class="en">Credit advise for investment capital </span><span
                                    class="mm">မတည်ငွေရင်း(ငွေသား)ထည့်ဝင်ပြီးစီးမှုအတွက် Credit advise </span></label>
                            <div class="d-flex">
                                <input type="file" class="form-control mt-1" accept="application/pdf"
                                    name="creditAdvise" required />
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <p class="text-danger my-2">
                                <span class="en">If there is an endorsement from the relevant association committee, attach the file</span>
                                <span class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထံမှ ထောက်ခံချက်ရှိပါက ဖိုင်တွဲရန်</span>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="text-danger my-2">
                                <span class="en">Apart from commission reference letters, if there are any other approval letters, attach the file</span>
                                <span class="mm">ကော်မရှင်ရည်ညွှန်းစာများအပြင် အခြားခွင့်ပြုစာများရှိပါက ဖိုင်တွဲရန်</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <div id="dynamic-attach-area2" class="px-2">
                                <label><span class="en">Recommendation Letter</span> <span
                                        class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထောက်ခံစာ</span> <span
                                        class="text-danger">(.pdf)</span></label>
                                <div class="d-flex">
                                    <input type="file" class="form-control mt-1" accept="application/pdf"
                                        name="addatt[]" />
                                </div>
                            </div>
                            <div class="mt-3 d-flex justify-content-center">
                                <button type="button" onclick="addDynamicAttach2()" id="dynamic-attach-add-more-btn2"
                                    class="btn btn-outline-green">+ Add More</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div id="dynamic-attach-area4" class="px-2">
                                <label><span class="en">Other Approve Letter</span><span
                                        class="mm">အခြားခွင့်ပြုစာ</span> <span
                                        class="text-danger">(.pdf)</span></label>
                                <div class="d-flex">
                                    <input type="file" class="form-control mt-1" accept="application/pdf"
                                        name="otheratt[]" />

                                </div>
                            </div>
                            <div class="mt-3 d-flex justify-content-center">
                                <button type="button" onclick="addDynamicAttach4()" id="dynamic-attach-add-more-btn4"
                                    class="btn btn-outline-green">+ Add More</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button class="btn btn-outline-danger" onclick="history.back();">Cancel</button>
                </div>
            </div>
    </div>
    </form>
    <br>
    <!-- Machine/ Raw Modal -->
    @include('proposal.raw-modal')
    {{-- <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="RawModal" tabindex="-1" role="dialog" aria-labelledby="RawModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 class="modal-title-machine" id="exampleModalLabel">
                        <i class="fa fa-user-o" aria-hidden="true"></i><span class="mm">ကုန်ကြမ်းပစ္စည်းအချက်အလက်
                            ပြင်ဆင်ဖြည့်စွက်ရန်</span><span class="en">Update Raw Information </span>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <input type="hidden" name="raw_id" id="raw_id">

                    <input type="hidden" id="fcode">
                    <input type="hidden" id="scode">
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="en">Description</span> <span class="mm">အကြောင်းအရာ </span>
                            </label>
                            <input type="text" class="form-control description" name="description" required>

                        </div>

                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                            <select class="form-control hsCode_id" name="hsCode_id" required disabled>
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
                            <select class="form-control first_hsCode_id" name="first_hsCode_id" required disabled>
                                <option value="">Select</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                            <select class="form-control sec_hsCode_id" name="sec_hsCode_id" required disabled>
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-2">
                        <p class="text-danger" style="font-size: 14px;">
                            မူလအဆိုပြုချက်ပါ အချက်အလက်များကို ပြန်လည်ပြင်ဆင်လိုပါသလား *
                        </p>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="IsChanged" id="changeYes"
                                value="option1">
                            <label class="form-check-label" for="changeYes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="IsChanged" id="changeNo"
                                value="option2" checked>
                            <label class="form-check-label" for="changeNo">No</label>
                        </div>
                    </div>
                    <div id="changeDiv">
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel">
                                    <span class="en">Unit</span> <span class="mm">ယူနစ် </span>
                                </label>
                                <input type="text" class="form-control unit" name="unit" required>
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                                <input type="number" class="form-control unitPrice" name="unitPrice" required
                                    min="0" step="any">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Quantity</span></label>
                                <input type="number" class="form-control qty" name="qty" required min="0"
                                    step="any" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total Price</span></label>
                                <input type="text" class="form-control totalPrice" name="totalPrice" disabled>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="en">Imported Country
                                    </span></label>
                                <select class="form-control country_id" name="country_id">
                                    <option value="">Select</option>
                                    @foreach ($countries as $country)
                                        <option class="country{{ $country->id }}" value="{{ $country->id }}">
                                            {{ $country->CountryName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btnUpdate">Save Changes</button>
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
                            class="mm">ထုတ်ကုန်ပစ္စည်းစာရင်း</span><span class="en">The specific product(s) of the
                            investment </span>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <input type="hidden" name="id" id="product_id">
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="en">Description</span> <span class="mm">အကြောင်းအရာ </span>
                            </label>
                            <input type="text" class="form-control Pdescription" name="Pdescription" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                            <select class="form-control PhsCode_id" name="PhsCode_id" required autocomplete="off"
                                disabled>
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->code }} | {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 " style="padding:0px;"><span
                                    class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                            <input type="number" class="form-control PunitPrice" name="PunitPrice" required
                                min="0" step="any">
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 " style="padding:0px;"><span
                                    class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                            <input type="number" class="form-control Pqty" name="Pqty" required min="0"
                                step="any">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btnUpdateProduct">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script type="text/javascript" src="{{ asset('js/multiselect-dropdown.js') }}"></script>
    <script>
        $('#rawImportQty, #rawQty').change(checkRawImportQty);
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

        var editInitailRaw = "{{ URL::route('editInitailRaw') }}";
        var updateInitailRawForm6 = "{{ URL::route('updateInitailRawForm6') }}";
        var fetchInitialRaw = "{{ URL::route('fetchInitialRaw') }}";
    </script>
    <script type="text/javascript">
        $("input[name='IsChanged']").click(function() {
            if ($("#changeYes").is(":checked")) {
                $("#changeDiv").show();
            } else {
                $("#changeDiv").hide();
            }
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
                    <label for="invoiceNo"><span class="en">Invoice No</span><span class="mm">ကုန်ပို့လွှာနံပါတ်</span></label>
                    <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label for="invoiceDate"><span class="en">Invoice Date</span><span class="mm">ကုန်ပို့လွှာရက်စွဲ</span></label>
                    <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label for="amount"><span class="en">Amount</span><span class="mm">တင်သွင်းမည့်တန်ဖိုး</span></label>
                    <input id="amount" type="number" step="any" min="0" class="form-control mt-1 invoiceAmt" name="amount[]">
                  </div>
              </div>

              <div class="row my-3">
                  <div class="col-md-6 px-4">
                    <label for="termOfPayment"><span class="en">Terms of Payment</span><span class="mm">ငွေပေးချေမည့်စနစ်</span></label>
                    <input id="termOfPayment" type="text" class="form-control mt-1" name="termOfPayment[]" required>
                  </div>
                  <div class="col-md-6 px-4">
                    <label for="invoice"><span class="text-danger mm">Invoice အား .pdf format ဖြင့်ဖိုင်တွဲပါ။ *</span><span class="text-danger en">Please attach Invoice with .pdf format. * </span></label>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTableRaw').DataTable({
                paging: false,
                scrollX: true,
                scrollY: "60vh",
                scrollCollapse: true,
            });
        });
    </script>
    <script src="{{ asset('js/customJSFiles/item/initialRawForm6.js') }}"></script>
@endsection
