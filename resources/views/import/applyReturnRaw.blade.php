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
                    <p class="mt-5 fw-bold text-end">BO30</p>
                </div>
            </div>
            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Return to balance of Raw Material</b></span>
                <span class="mm"><b>ခွင့်ပြုပြီးကုန်ကြမ်းပစ္စည်းများ ပြန်လည်အပ်နှံခွင့်တင်ပြခြင်း</b></span>
            </p>
        </div>
        <form action="{{ route('applyReturnRaw') }}" method="GET">
            <div class="row bg-light" style="margin-left: 20px; margin-right: 35px;">
                <div class="col-4 p-4 pb-2">
                    <p class="text-danger required">
                        <span class="mm">လျှောက်ထားမည့် နှစ်အား ရွေးချယ်တင်ပြပါ။ </span>
                        <span class="en">Please select the year to apply. </span>
                    </p>
                    <label class="required"><span class="en">Year </span><span class="mm">နှစ် </span></label>
                    <select class="form-control" name="year" required>
                        <option value="">Select</option>
                        @foreach ($years as $y)
                            <option value="{{ $y->Year }}">Year {{ $y->Year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 p-4">
                    <button type="submit" class="ms-2 btn btn-primary" style="margin-top: 62px;">Search</button>
                </div>
            </div>
        </form>
        <br><br>
        @if ($raws != '')
            <form action="{{ route('submitReturnRaw') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="appType_id" value="{{ $application_type }}">
                <input type="hidden" name="year" value="{{ $year }}">

                @if (session()->has('error'))
                    <div class="alert alert-danger ms-5 me-5">
                        {{ session()->get('error') }}
                    </div>
                @endif

                <div class="tabcontent p-3 mb-5">
                    <table class="table table-bordered hover cell-border text-center compact" id="myTable">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr>
                                <th colspan="2"></th>
                                <th colspan="2"><span class="en">Proposal</span><span
                                        class="mm">မူလအဆိုပြချက်ပါ</span></th>
                                <th><span class="en">Approved</span><span class="mm">ခွင့်ပြုပြီး</span></th>
                                <th><span class="en">Returned</span><span class="mm">ပြန်လည်အပ်နှံပြီး</span></th>
                                <th><span class="en">Appying</span><span class="mm">လျှောက်ထားဆဲ</span></th>
                                <th><span class="en">Remain</span><span class="mm">လက်ကျန်</span></th>
                                <th colspan="6"><span class="en">Current Return</span><span
                                        class="mm">ပြန်လည်အပ်နှံမည့်</span></th>
                            </tr>
                            <tr>
                                <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                                <th><span class="en">Approved Date</span><span class="mm">ခွင့်ပြုရက်စွဲ</span></th>
                                <th><span class="en">Description/ HS Code</span><span class="mm">စက်ပစ္စည်းအမည်/
                                        <br> HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span>
                                </th>
                                <th><span class="en">Letter No</span><span class="mm">စာနံပါတ်</span></th>
                                <th><span class="en">Invoice No</span><span class="mm">ကုန်ပို့လွှာ <br>
                                        အမှတ်</span></th>
                                <th><span class="en">Serial No</span><span class="mm">အမှတ်စဉ်</span></th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($raws as $val)
                                @php
                                    $returnedQty = 0;
                                    $returningQty = 0;

                                    // ပြန်လည်အပ်နှံပြီး
                                    $isReturn = DB::table('application_detail_return_raws as ad')
                                        ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                        ->where('ah.status_id', '=', 9)
                                        ->select(DB::raw('SUM(ReturnQty) AS qty'))
                                        ->where('invoice_raw_id', $val->id)
                                        ->groupBy('invoice_raw_id')
                                        ->get();
                                    // အပ်နှံခွင့် လျှောက်ထားဆဲ
                                    $isReturning = DB::table('application_detail_return_raws as ad')
                                        ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                        ->where('ah.status_id', '!=', 9)
                                        ->where('ah.status_id', '!=', 8)
                                        ->select(DB::raw('SUM(ReturnQty) AS qty'))
                                        ->where('invoice_raw_id', $val->id)
                                        ->groupBy('invoice_raw_id')
                                        ->get();
                                    $id = $val->id;

                                    if ($isReturn->count() != 0) {
                                        $returnedQty = $isReturn[0]->qty;
                                    }

                                    if ($isReturning->count() != 0) {
                                        $returningQty = $isReturning[0]->qty;
                                    }

                                    $appliedQty = $val->ImportQty;
                                    // check imported qty for registered users
                                    // if($i ==  1 && $val->reRegisterQty != 0){
                                    //   $appliedQty = $appliedQty + $val->reRegisterQty;
                                    // }
                                    $remain = $appliedQty - ($returnedQty + $returningQty);
                                @endphp
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $val->ApprovedDate }}</td>
                                    <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $appliedQty }}</td>
                                    <td>{{ $returnedQty }}</td>
                                    <td>{{ $returningQty }}</td>
                                    <td>{{ $remain }}</td>
                                    <td><input type="number" id="returnQty{{ $id }}"
                                            name="returnQty[{{ $id }}]" step="any" disabled min="0"
                                            max="{{ $remain }}" size="12px"></td>
                                    <td>{{ $val->ImportPrice }} $</td>
                                    <td>
                                        <input type="text" class="letterNo" id="letterNo{{ $val->id }}"
                                            name="letterNo[{{ $val->id }}]" disabled style="width: 120px;"
                                            value="{{ en2mmNumber($val->ApprovedLetterNo) }}">
                                    </td>
                                    <td>
                                        <input type="text" class="invoiceId" id="invoiceId{{ $val->id }}"
                                            name="invoiceId[{{ $val->id }}]" disabled style="width: 120px;"
                                            step="any">
                                    </td>
                                    <td>
                                        <input type="text" class="serialNo" id="serialNo{{ $val->id }}"
                                            name="serialNo[{{ $val->id }}]" disabled style="width: 120px;"
                                            step="any">
                                    </td>
                                    <td><input type="checkbox" id="checkbox{{ $id }}"
                                            name="checkbox{{ $id }}" {{ $remain == 0 ? 'disabled' : '' }}></td>

                                    <script type="text/javascript">
                                        $(document).ready(function() {
                                            var id = <?php echo $id; ?>;

                                            $("#checkbox" + id + "").change(function() {
                                                if (this.checked) {
                                                    $('#returnQty' + id + '').removeAttr('disabled');
                                                    $('#letterNo' + id + '').removeAttr('disabled');
                                                    $('#invoiceId' + id + '').removeAttr('disabled');
                                                    $('#serialNo' + id + '').removeAttr('disabled');
                                                    $('#returnQty' + id + '').prop('required', true);
                                                    $('#letterNo' + id + '').prop('required', true);
                                                    $('#invoiceId' + id + '').prop('required', true);
                                                    $('#serialNo' + id + '').prop('required', true);
                                                } else {
                                                    $('#returnQty' + id + '').attr('disabled', 'disabled');
                                                    $('#letterNo' + id + '').attr('disabled', 'disabled');
                                                    $('#invoiceId' + id + '').attr('disabled', 'disabled');
                                                    $('#serialNo' + id + '').attr('disabled', 'disabled');
                                                    $('#returnQty' + id + '').removeAttr('required');
                                                    $('#letterNo' + id + '').removeAttr('required');
                                                    $('#invoiceId' + id + '').removeAttr('required');
                                                    $('#serialNo' + id + '').removeAttr('required');
                                                }
                                            });
                                        });
                                    </script>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
                                        <input id="permitno" type="text" class="form-control mt-1" required
                                            name="permitNo[]">
                                        <small class="text-danger"><span class="mm">ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="permitdate">
                                            <span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span>
                                            <span class="en">Date of issue of letter number </span>
                                        </label>
                                        <input id="permitdate" type="date" class="form-control mt-1"
                                            name="permitDate[]" required>
                                    </div>
                                    <div class="col-md-4 p-6">
                                        <label class="required" for="permit">
                                            <span class="mm">MIC အတည်ပြုပေးစာ</span>
                                            <span class="en">MIC Approve Letter</span>
                                            <span
                                                class="text-danger">(*.pdf) </span></label>
                                        <input id="permit" type="file" class="form-control mt-1" name="permit[]" required
                                            accept=".pdf">
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach3()"
                                        id="dynamic-attach-add-more-btn3" class="btn btn-outline-green mb-3">+ Add
                                        More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="dynamic-attach-area" class="my-3 px-2 border" value="{{ $i }}">
                        <p class="text-danger my-3">
                            <span class="mm">** ယခုပြန်လည်အပ်နှံရန် တင်ပြထားသည့် ပစ္စည်းအမျိုးအမည်၊ အရေအတွက်၊
                                တန်ဖိုးများနှင့် ပူးတွဲတင်ပြထားသည့် Invoice ပါ အချက်အလက်များ ကိုက်ညီမှုရှိကြောင်း
                                ဝန်ခံဂတိပြုပါသည်။
                            </span>
                            <span class="en">** I promise to admit that the type, quantity,
                                and value of the items submitted for return are consistent with the information on the attached invoice. *
                            </span>
                        </p>
                        <div class="row mt-3">
                            <div class="col-md-6 px-4">
                                <label class="required" for="invoiceNo"><span class="en">Invoice No </span><span
                                        class="mm">ကုန်ပို့လွှာနံပါတ် </span></label>
                                <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]"
                                    required>
                            </div>
                            <div class="col-md-6 px-4">
                                <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span
                                        class="mm">ကုန်ပို့လွှာရက်စွဲ </span></label>
                                <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]"
                                    required>
                            </div>
                        </div>
                        <div class="row my-3">
                            <div class="col-md-6 px-4">
                                <label class="required" for="amount"><span class="en">Return Amount </span><span
                                        class="mm">ပြန်လည်အပ်နှံမည့်တန်ဖိုး </span></label>
                                <input id="amount" type="number" step="any" min="0" required
                                    class="form-control mt-1" name="amount[]">
                            </div>
                            <div class="col-md-6 px-4">
                                <label class="required" for="invoice"><span class="en">Invoice </span><span
                                        class="mm">ကုန်ပို့လွှာ </span></label>
                                <input id="invoice" type="file" class="form-control mt-1" name="invoice[]" required
                                    accept=".pdf">
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                class="btn btn-outline-green mb-3">+ Add More</button>
                        </div>
                    </div>
                    <div>
                        <div class="border mr-4 mt-4 px-3">
                            <h5 class="my-3"><span class="en">Attachments</span><span
                                    class="mm">ဖိုင်တွဲများ</span></h5>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <label class="required"><span class="en">Cover Letter</span><span
                                            class="mm">ကုမ္ပဏီတင်ပြစာ</span> <span
                                            class="text-danger">(*.pdf) </span></label>
                                    <div class="d-flex">
                                        <input type="file" class="form-control mt-1" accept="application/pdf" required
                                            name="coverLetter" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="required"><span class="en">Import Declaration </span><span class="mm">
                                            သွင်းကုန်ကြေညာလွှာ
                                        </span></label>
                                    <input type="file" class="form-control mt-1" name="importDeclaration" required
                                        accept="application/pdf">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="required"><span class="en">Custom Balance </span><span class="mm">
                                            အကောက်ခွန်ဦးစီးဌာန၏ တင်သွင်းခွင့်ပြု ပြီးစီးမှုလက်ကျန်
                                        </span></label>
                                    <input type="file" class="form-control mt-1" name="customBalance" required
                                        accept="application/pdf">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="required"><span class="en">Budget Tax </span><span class="mm">
                                            ဘဏ္ဍာအခွန်လက်ကျန် မိတ္တူမှန်
                                        </span></label>
                                    <input type="file" class="form-control mt-1" name="budgetTax" required
                                        accept="application/pdf">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="required"><span class="en">Evidence of returned import licence </span><span
                                            class="mm">
                                            သွင်းကုန်လိုင်စင်ပြန်လည်အပ်နှံထားသည့် အထောက်အထား
                                        </span></label>
                                    <input type="file" class="form-control mt-1" name="importLicence" required
                                        accept="application/pdf">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <p class="text-danger my-2 ms-2">
                                        <span class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထံမှ ထောက်ခံချက်ရှိပါက ဖိုင်တွဲရန်</span>
                                        <span class="en">If there is an endorsement from the relevant association committee, attach the file</span>
                                    </p>
                                </div>
                                <div class="col-6">
                                    <p class="text-danger my-2 ms-2">
                                        <span class="mm">ကော်မရှင်ရည်ညွှန်းစာများအပြင် အခြားခွင့်ပြုစာများရှိပါက ဖိုင်တွဲရန်</span>
                                        <span class="en">Attach commission reference letters as well as other approval letters, if any</span>
                                    </p>
                                </div>
                                <div class="col-md-6 p-2">
                                    <div id="dynamic-attach-area2" class="px-">
                                        <label><span class="en">Recommendation Letter</span> <span
                                                class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထောက်ခံစာ</span> <span
                                                class="text-danger">(*.pdf)</span></label>
                                        <div class="d-flex">
                                            <input type="file" class="form-control mt-1" accept="application/pdf"
                                                name="addatt[]" />
                                        </div>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-center">
                                        <button type="button" onclick="addDynamicAttach2()"
                                            id="dynamic-attach-add-more-btn2" class="btn btn-sm btn-outline-green">+ Add
                                            More</button>
                                    </div>
                                </div>
                                <div class="col-md-6 p-2">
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
                    <hr>
                    <div class="d-flex justify-content-end my-4">
                        <button class="btn btn-green me-2">Submit</button>
                        <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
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
                "scrollX": true,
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
                    <label class="required" for="invoiceNo"><span class="en">Invoice No </span><span class="mm">ကုန်ပို့လွှာ နံပါတ် </span></label>
                    <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]" required>
                  </div>
                  <div class="col-md-6 px-4">
                    <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span class="mm">ကုန်ပို့လွှာ ရက်စွဲ </span></label>
                    <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]" required>
                  </div>

              </div>

              <div class="row my-3">
                  <div class="col-md-6 px-4">
                    <label class="required" for="amount"><span class="en">Reexport Amount </span><span class="mm">ပြန်လည်အပ်နှံမည့် တန်ဖိုး </span></label>
                    <input id="amount" type="number" step="any" min="0" class="form-control mt-1" name="amount[]" required>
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
                    <input id="permitno" type="text" class="form-control mt-1" name="permitNo[]" required>
                    <small class="text-danger"><span class="mm">ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="permitdate"><span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span><span class="en">Date of issue of letter number </span></label>
                    <input id="permitdate" type="date" class="form-control mt-1" name="permitDate[]" required>
                  </div>
                  <div class="col-md-4 p-6">
                    <label class="required" for="permit"><span class="en">MIC Approve Letter</span><span class="mm">MIC အတည်ပြုပေးစာ </span> <span class="text-danger">(*.pdf) </span></label>
                    <input id="permit" type="file" class="form-control mt-1" name="permit[]"  accept=".pdf" required>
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
    @endif
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
@endsection

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
