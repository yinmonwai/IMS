@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            margin-left: 25px;
            width: 96%;
            padding: 10px;
            border: 1px solid #eae5e5;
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
            background: #f4f6f9;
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
        <div class="ms-4">
            <div class="row">
                <div class="col-6">
                    <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="mt-5 fw-bold text-end">BO14</p>
                </div>
            </div>
            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Repair & Return/ Repair and Replacement</b></span>
                <span class="mm"><b>ကော်မရှင်မှ တင်သွင်းခွင့်ပြုပြီး စက်ပစ္စည်များအနက်မှ Repair and Return စနစ်ဖြင့်
                        တင်ပို့ခွင့်နှင့် ပြန်လည်တင်သွင်းခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
            </p>
        </div>
        <form action="{{ route('submitRepairAndReturn') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="appType_id" value="{{ $application_type }}">
            {{-- <input type="hidden" name="RejectHead_id" value="{{$isRejectHead_id}}"> --}}

            @if (session()->has('error'))
                <div class="alert alert-danger ms-5 me-5">
                    {{ session()->get('error') }}
                </div>
            @endif

            <div class="tabcontent mt-4">
                <table class="table table-bordered hover cell-border text-center" id="myTable">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="2"></th>
                            <th colspan="3">
                                <span class="mm">မူလအဆိုပြချက်ပါ</span>
                                <span class="en">The original proposal</span>
                            </th>
                            <th>
                                <span class="mm">ခွင့်ပြုပြီး</span>
                                <span class="en">Allowed</span>
                            </th>
                            <th colspan="3">
                                <span class="mm">ပြန်လည်တင်ပို့မည့်</span>
                                <span class="en">Will be re-shipped</span>
                            </th>
                        </tr>
                        <tr>
                            <th>
                                <span class="mm">နံပါတ်</span>
                                <span class="en">No</span>
                            </th>
                            <th>
                                <span class="mm">လျှောက်ထားသည့်ရက်စွဲ</span>
                                <span class="en">Applied Date</span>
                            </th>
                            <th>
                                <span class="mm">ဖော်ပြချက်</span>
                                <span class="en">Description</span>
                            </th>
                            <th>
                                <span class="mm">HS ကုဒ်</span>
                                <span class="en">HS Code</span>
                            </th>
                            <th width="10%">
                                <span class="mm">အရေအတွက်</span>
                                <span class="en">Qty</span>
                            </th>
                            <th width="10%">
                                <span class="mm">အရေအတွက်</span>
                                <span class="en">Qty</span>
                            </th>
                            <th width="10%">
                                <span class="mm">အရေအတွက်</span>
                                <span class="en">Qty</span>
                            </th>
                            <th width="10%">
                                <span class="mm">စျေးနှုန်း</span>
                                <span class="en">Price</span>
                            </th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($machines as $val)
                            @php
                                $returnedQty = 0;
                                $reexportQty = 0;
                                // ပြန်လည်အပ်နှံပြီး
                                $isReturn = DB::table('application_detail_return_machines as ad')
                                    ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                    ->where('ah.status_id', '=', 9)
                                    ->select(DB::raw('SUM(ReturnQty) AS qty'))
                                    ->where('invoice_machine_id', $val->id)
                                    ->groupBy('invoice_machine_id')
                                    ->get();
                                $isExport = DB::table('application_detail_reexport_machines as ad')
                                    ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                    ->where('ah.status_id', '=', 9)
                                    ->select(DB::raw('SUM(ReExportQty) AS qty'))
                                    ->where('invoice_machine_id', $val->id)
                                    ->groupBy('invoice_machine_id')
                                    ->get();
                                $id = $val->id;

                                if ($isReturn->count() != 0) {
                                    $returnedQty = $isReturn[0]->qty;
                                }

                                if ($isExport->count() != 0) {
                                    $reexportQty = $isExport[0]->qty;
                                }
                                $remain = $val->ImportQty - ($returnedQty + $reexportQty);
                            @endphp
                            @if ($remain != 0)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $val->ApprovedDate }}</td>
                                    <td>{{ $val->Description }}</td>
                                    <td>{{ $val->code }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $remain }}</td>
                                    <td><input type="number" id="returnQty{{ $id }}"
                                            name="returnQty[{{ $id }}]" step="any" disabled min="0"
                                            max="{{ $remain }}" size="12px"></td>
                                    <td>{{ $val->ImportPrice }} $</td>
                                    <td><input type="checkbox" id="checkbox{{ $id }}"
                                            name="checkbox{{ $id }}"></td>

                                    <script type="text/javascript">
                                        $(document).ready(function() {
                                            var id = <?php echo $id; ?>;

                                            $("#checkbox" + id + "").change(function() {
                                                if (this.checked) {
                                                    $('#returnQty' + id + '').removeAttr('disabled');
                                                } else {
                                                    $('#returnQty' + id + '').attr('disabled', 'disabled');
                                                }
                                            });
                                        });
                                    </script>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                <div class="row mt-2">
                    <div class="my-5">

                        <div class="border ms-2 mr-4">
                            @php
                                $i = 0;
                            @endphp
                            <div id="dynamic-attach-area3" class="mt-3 px-2" value="{{ $i }}">
                                <p class="text-danger my-3">
                                    <span class="mm">** မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ တင်သွင်းခွင့်ပြုခဲ့သည့် ရည်ညွှန်းစာ *</span>
                                    <span class="en">** Reference letter approved by the Myanmar Investment Commission *</span>
                                </p>
                                <div class="row mt-3">
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="permitno">
                                            <span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span>
                                            <span class="en">Letter number (Enter in Burmese) </span>
                                        </label>
                                        <input required id="permitno" type="text" class="form-control mt-1" name="permitNo[]">
                                        <small class="text-danger"><span class="mm">ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="permitdate">
                                            <span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span>
                                            <span class="en">Date of issuance of letter number </span>
                                        </label>
                                        <input required id="permitdate" type="date" class="form-control mt-1" name="permitDate[]">
                                    </div>
                                    <div class="col-md-4 p-6">
                                        <label class="required" for="permit">
                                            <span class="mm">MIC အတည်ပြုပေးစာ <span class="text-danger">(*.pdf) </span></span>
                                            <span class="en">MIC Approve Letter <span class="text-danger">(*.pdf) </span></span>
                                        </label>
                                        <input required id="permit" type="file" class="form-control mt-1" name="permit[]"
                                            accept=".pdf">
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach3()" id="dynamic-attach-add-more-btn3"
                                        class="btn btn-outline-green mb-3">+ Add More</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ------------------------------------------------------------------------------------------- -->
                    {{-- Dynamic Attachments --}}
                    <div class="mb-5">

                        <div class="border ms-2 mr-4">
                            @php
                                $i = 0;
                            @endphp
                            <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                                <p class="text-danger my-3">
                                    <span class="mm">** ယခုတင်သွင်းရန် တင်ပြထားသည့် ပစ္စည်းအမျိုးအမည်၊ အရေအတွက်၊
                                        တန်ဖိုးများနှင့် ပူးတွဲတင်ပြထားသည့် Invoice ပါ အချက်အလက်များ ကိုက်ညီမှုရှိကြောင်း
                                        ဝန်ခံဂတိပြုပါသည်။
                                    </span>
                                    <span class="en">** The type of item submitted for import. quantity I agree that the values ​​and the information in the attached invoice are consistent.</span>
                                </p>
                                <div class="row mt-3">
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="invoiceNo"><span class="en">Invoice No </span><span
                                                class="mm">ကုန်ပို့လွှာအမှတ် </span></label>
                                        <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]"
                                            required>
                                    </div>
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span
                                                class="mm">ကုန်ပို့လွှာရက်စွဲ </span></label>
                                        <input id="invoiceDate" type="date" class="form-control mt-1"
                                            name="invoiceDate[]" required>
                                    </div>
                                </div>
                                <div class="row my-3">
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="amount"><span class="en">Amount </span><span
                                                class="mm">တင်သွင်းမည့်တန်ဖိုး </span></label>
                                        <input required id="amount" type="number" step="any" min="0"
                                            class="form-control mt-1 invoiceAmt" name="amount[]"
                                            onchange="checkInvoiceAmt()">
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

                </div>
                <!-- --------------------------------------------------------------------------------------------------------- -->
                <div>
                    <div class="border ms-2 mr-">
                        <div class="row my-4 ms-1">
                            <div class="col-6">
                                <label class="required"><span class="en">Cover Letter</span><span class="mm">ကုမ္ပဏီတင်ပြစာ</span>
                                    <span class="text-danger">(*.pdf) </span></label>
                                <div class="d-flex">
                                    <input required type="file" class="form-control mt-1" accept="application/pdf"
                                        name="coverLetter" />
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6 p-3">
                                <div id="dynamic-attach-area2" class="px-2">
                                    <label class="required"><span class="en">Recommendation Letter</span> <span
                                            class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထောက်ခံစာ</span> <span
                                            class="text-danger">(*.pdf) </span></label>
                                    <div class="d-flex">
                                        <input required type="file" class="form-control mt-1" accept="application/pdf"
                                            name="addatt[]" />
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach2()"
                                        id="dynamic-attach-add-more-btn2" class="btn btn-sm btn-outline-green">+ Add
                                        More</button>
                                </div>
                            </div>
                            <div class="col-md-6 p-3">
                                <div id="dynamic-attach-area4" class="px-2">
                                    <label><span class="en">Other Approve Letter</span><span
                                            class="mm">အခြားခွင့်ပြုစာ</span> <span
                                            class="text-danger">(*.pdf)</span></label>
                                    <div class="d-flex">
                                        <input type="file" class="form-control mt-1" accept="application/pdf"
                                            name="otheratt[]" />

                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach4()"
                                        id="dynamic-attach-add-more-btn4" class="btn btn-sm btn-outline-green">+ Add
                                        More</button>
                                </div>
                            </div>
                        </div>
                    </div> <!-- Border -->
                </div>
                <div class="d-flex justify-content-end my-4">
                    <button class="btn btn-green me-2" id="btnSubmit">Submit</button>
                    <button onclick="history.back()" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
    </div>
    </form>
    <br><br>
    </div>

    <!-- ------------------------------------------------------------------------------------------------ -->

    <!-- ------------------------------------------------------------------------- -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable({
                "scrollY": '60vh',
                "scrollCollapse": true,
                "paging": false,
            });
        });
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
                  <div class="col-md-6 px-4">
                    <label class="required" for="invoiceNo"><span class="en">Invoice No </span><span class="mm">ကုန်ပို့လွှာအမှတ် </span></label>
                    <input required id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]" required>
                  </div>
                  <div class="col-md-6 px-4">
                    <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span class="mm">ကုန်ပို့လွှာရက်စွဲ </span></label>
                    <input required id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]" required>
                  </div>
              </div>

              <div class="row my-3">
                  <div class="col-md-6 px-4">
                    <label class="required" for="amount"><span class="en">Amount </span><span class="mm">တင်သွင်းမည့်တန်ဖိုး </span></label>
                    <input required id="amount" type="number" step="any" min="0" class="form-control mt-1 invoiceAmt" name="amount[]" onchange="checkInvoiceAmt()">
                  </div>
                  <div class="col-md-6 px-4">
                    <label class="required" for="invoice"><span class="en">Invoice </span><span class="mm">ကုန်ပို့လွှာ </span></label>
                    <input required id="invoice" type="file" class="form-control mt-1" name="invoice[]" required accept=".pdf">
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
                    <label class="required" for="permitno"><span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span><span class="en">Letter number (Enter in Burmese) </span></label>
                    <input required id="permitno" type="text" class="form-control mt-1" name="permitNo[]" >
                    <small class="text-danger"><span class="mm">ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="permitdate"><span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span><span class="en">Date of issuance of letter number </span></label>
                    <input required id="permitdate" type="date" class="form-control mt-1" name="permitDate[]">
                  </div>
                  <div class="col-md-4 p-6">
                    <label class="required" for="permit"><span class="mm">MIC အတည်ပြုပေးစာ <span class="text-danger">(*.pdf) </span></span><span class="en">MIC Approve Letter <span class="text-danger">(*.pdf) </span></span></label>
                    <input required id="permit" type="file" class="form-control mt-1" name="permit[]"  accept=".pdf" >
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
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea2 = document.getElementById("dynamic-attach-area2");
        const dynamicAttachAddMoreBtn2 = document.getElementById("dynamic-attach-add-more-btn2");

        function addDynamicAttach2() {
            dynamicAttachArea2.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input required type="file" class="form-control" accept="application/pdf" name="addatt[]" />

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
@endsection

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
