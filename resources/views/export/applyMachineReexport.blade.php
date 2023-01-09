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
                    <p class="mt-5 "><span class="mm">သို့</span><span class="eng">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="eng">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="eng"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="text-end mt-5 fw-bold">BO31</p>
                </div>
            </div>
            <p class="mt-5 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="eng"><b>Apply Reexport Machinery</b></span>
                <span class="mm"><b>ခွင့်ပြုပြီး စက်ပစ္စည်းများ ပြည်ပသို့ ပြန်လည်တင်ပို့ခွင့်တင်ပြခြင်း</b></span>
            </p>
        </div>
        <form action="{{ route('submitReexportMachine') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="appType_id" value="{{ $application_type }}">
            {{-- <input type="hidden" name="RejectHead_id" value="{{$isRejectHead_id}}"> --}}

            @if (session()->has('error'))
                <div class="alert alert-danger ms-5 me-5">
                    {{ session()->get('error') }}
                </div>
            @endif
            @if ($machines->count() == 0)
                <h5 class="text-danger text-center">ခွင့်ပြုပြီးစက်ပစ္စည်းများ မရှိသေးပါ။</h5>
            @endif
            <div class="tabcontent {{ $machines->count() == 0 ? 'd-none' : '' }} mt-4">
                <table class="hover cell-border text-center compact" id="myTable">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="2"></th>
                            <th colspan="2"><span class="eng">Proposal</span><span
                                    class="mm">မူလအဆိုပြချက်ပါ</span></th>
                            <th><span class="eng">Approved</span><span class="mm">ခွင့်ပြုပြီး</span></th>
                            <th><span class="eng">Returned</span><span class="mm">ပြန်လည်အပ်နှံပြီး</span></th>
                            <th colspan="1"><span class="eng">Returned</span><span
                                    class="mm">ပြန်လည်တင်ပို့ပြီး</span></th>
                            <th colspan="1"><span class="eng">Remain</span><span class="mm">လက်ကျန်</span></th>
                            <th colspan="6"><span class="eng">Current Apply</span><span
                                    class="mm">ပြန်လည်တင်ပို့မည့်</span></th>
                        </tr>
                        <tr>
                            <th><span class="eng">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="eng">Approved Date</span><span class="mm">ခွင့်ပြုရက်စွဲ</span></th>
                            <th><span class="eng">Description/ HS Code</span><span class="mm">စက်ပစ္စည်းအမည်/HS
                                    ကုတ်နံပါတ်</span></th>
                            <th width="10%"><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th width="10%"><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th width="10%"><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th width="10%"><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th width="10%"><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th width="10%"><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th width="10%"><span class="eng">Unit<br>Price</span><span
                                    class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span></th>
                            <th><span class="eng">Letter No</span><span class="mm">စာနံပါတ်</span></th>
                            <th><span class="eng">Invoice No</span><span class="mm">ကုန်ပို့လွှာ <br> အမှတ်</span>
                            </th>
                            <th><span class="eng">Serial No</span><span class="mm">နံပါတ်စဉ်</span></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($machines as $val)
                            @php
                                $appliedQty = 0;
                                $reexportedQty = 0;
                                $returnedQty = 0;
                                $isReexport = DB::table('application_detail_reexport_machines as ad')
                                    ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                    ->where('ah.status_id', '=', 9)
                                    ->select(DB::raw('SUM(ReExportQty) AS qty'))
                                    ->where('invoice_machine_id', $val->id)
                                    ->groupBy('invoice_machine_id')
                                    ->get();
                                // ပြန်အပ်ပြီး
                                $isReturn = DB::table('application_detail_return_machines as ar')
                                    ->select(DB::raw('SUM(ReturnQty) as qty'))
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ah.status_id', 9)
                                    ->where('ar.invoice_machine_id', $val->id)
                                    ->groupBy('ar.invoice_machine_id')
                                    ->get();
                                $id = $val->id;
                                
                                if ($isReexport->count() != 0) {
                                    $reexportedQty = $isReexport[0]->qty;
                                }
                                // add to balance for return
                                if ($isReturn->count() != 0) {
                                    $returnedQty = $isReturn[0]->qty;
                                }
                                
                                $remain = $val->ImportQty - $returnedQty - $reexportedQty;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->ApprovedDate }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->ImportQty }}</td>
                                <td>{{ $returnedQty }}</td>
                                <td>{{ $reexportedQty }}</td>
                                <td>{{ $remain }}</td>
                                <td><input type="number" id="reexportQty{{ $id }}"
                                        name="reexportQty[{{ $id }}]" step="any" disabled min="0"
                                        max="{{ $remain }}" size="12px"></td>
                                <td>
                                    <input type="number" id="reexportPrice{{ $id }}"
                                        name="reexportPrice[{{ $id }}]" disabled style="width: 120px;"
                                        min="0" step="any" value="{{ $val->ImportPrice }}">
                                </td>
                                <td>
                                    <input type="text" class="letterNo" id="letterNo{{ $id }}"
                                        name="letterNo[{{ $id }}]" disabled style="width: 120px;" min="0"
                                        step="any" value="{{ en2mmNumber($val->ApprovedLetterNo) }}">
                                </td>
                                <td>
                                    <input type="text" class="invoiceId" id="invoiceId{{ $val->id }}"
                                        name="invoiceId[{{ $val->id }}]" disabled style="width: 120px;"
                                        step="any">
                                </td>
                                <td>
                                    <input type="text" class="serialNo" id="serialNo{{ $id }}"
                                        name="serialNo[{{ $id }}]" disabled style="width: 120px;"
                                        min="0" step="any">
                                </td>
                                <td><input type="checkbox" id="checkbox{{ $id }}"
                                        name="checkbox{{ $id }}" {{ $remain == 0 ? 'disabled' : '' }}></td>

                                <script type="text/javascript">
                                    $(document).ready(function() {
                                        var id = <?php echo $id; ?>;

                                        $("#checkbox" + id + "").change(function() {
                                            if (this.checked) {
                                                $('#reexportQty' + id + '').removeAttr('disabled');
                                                $('#reexportPrice' + id + '').removeAttr('disabled');
                                                $('#letterNo' + id + '').removeAttr('disabled');
                                                $('#invoiceId' + id + '').removeAttr('disabled');
                                                $('#serialNo' + id + '').removeAttr('disabled');
                                                $('#reexportQty' + id + '').prop('required', true);
                                                $('#reexportPrice' + id + '').prop('required', true);
                                                $('#letterNo' + id + '').prop('required', true);
                                                $('#invoiceId' + id + '').prop('required', true);
                                                $('#serialNo' + id + '').prop('required', true);
                                            } else {
                                                $('#reexportQty' + id + '').attr('disabled', 'disabled');
                                                $('#reexportPrice' + id + '').attr('disabled', 'disabled');
                                                $('#letterNo' + id + '').attr('disabled', 'disabled');
                                                $('#invoiceId' + id + '').attr('disabled', 'disabled');
                                                $('#serialNo' + id + '').attr('disabled', 'disabled');
                                                $('#reexportQty' + id + '').removeAttr('required');
                                                $('#reexportPrice' + id + '').removeAttr('required');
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
                <div class="mt-4">
                    <p class="text-danger ms-3 mb-3">မတည်ငွေရင်းထည့်ဝင်မှုပုံစံ ပြောင်းလဲမှုရှိပါသလား။</p>
                    <div class="form-check form-check-inline ms-3">
                        <input class="form-check-input" type="radio" name="IsChanged" id="changeYes" value="option1">
                        <label class="form-check-label" for="changeYes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="IsChanged" id="changeNo" value="option2"
                            checked>
                        <label class="form-check-label" for="changeNo">No</label>
                    </div>
                    <p id="alerttext" class="ms-3 mt-2 text-primary">** မတည်ငွေရင်းပြောင်းလဲခွင့်အတွက် ကော်မရှင်သို့
                        သီးသန့်လျှောက်ထားရမည် ဖြစ်ပါမည်။<a href="{{ route('investmentCapital') }}">[Link]</a></p>
                </div>
                <div class="row m-1 mt-4">
                    <div class="mb-5">
                        <div class="border">
                            @php
                                $i = 0;
                            @endphp
                            <div id="dynamic-attach-area3" class="mt-3 px-2" value="{{ $i }}">
                                <p class="text-danger my-3">** မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏
                                    တင်သွင်းခွင့်ပြုခဲ့သည့် ရည်ညွှန်းစာ *</p>
                                <div class="row mt-3">
                                    <div class="col-md-4 px-4">
                                        <label for="permitno">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ)</label>
                                        <input id="permitno" type="text" class="form-control mt-1"
                                            name="permitNo[]">
                                        <small class="text-danger">ဥပမာ။ မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label for="permitdate">စာနံပါတ်ထုတ်ပေးသည့်နေစွဲ</label>
                                        <input id="permitdate" type="date" class="form-control mt-1"
                                            name="permitDate[]">
                                    </div>
                                    <div class="col-md-4 p-6">
                                        <label for="permit">MIC Approve Letter <span
                                                class="text-danger">(*.pdf)</span></label>
                                        <input id="permit" type="file" class="form-control mt-1" name="permit[]"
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
                    <div class="my-2">
                        <div class="border">
                            @php
                                $i = 0;
                            @endphp
                            <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                                <p class="text-danger mt-3">** ** ယခုပြန်လည်တင်ပို့ရန် တင်ပြထားသည့် ပစ္စည်းအမျိုးအမည်၊
                                    အရေအတွက်၊ တန်ဖိုးများနှင့် ပူးတွဲတင်ပြထားသည့် Invoice ပါ အချက်အလက်များ
                                    ကိုက်ညီမှုရှိကြောင်း ဝန်ခံဂတိပြုပါသည်။</p>
                                <div class="row mt-3">
                                    <div class="col-md-6 px-4">
                                        <label for="invoiceNo"><span class="eng">Invoice No</span><span
                                                class="mm">ကုန်ပို့လွှာနံပါတ်</span></label>
                                        <input id="invoiceNo" type="text" class="form-control mt-1"
                                            name="invoiceNo[]" required>
                                    </div>
                                    <div class="col-md-6 px-4">
                                        <label for="invoiceDate"><span class="eng">Invoice Date</span><span
                                                class="mm">ကုန်ပို့လွှာရက်စွဲ</span></label>
                                        <input id="invoiceDate" type="date" class="form-control mt-1"
                                            name="invoiceDate[]" required>
                                    </div>
                                </div>
                                <div class="row my-3">
                                    <div class="col-md-6 px-4">
                                        <label for="amount"><span class="eng">Reexport Amount</span><span
                                                class="mm">ပြန်လည်တင်ပို့မည့်တန်ဖိုး</span></label>
                                        <input id="amount" type="number" step="any" min="0"
                                            class="form-control mt-1" name="amount[]">
                                    </div>
                                    <div class="col-md-6 px-4">
                                        <label for="invoice"><span class="eng">Invoice</span><span
                                                class="mm">ကုန်ပို့လွှာ</span></label>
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
                    <div class="my-3 px-2">
                        <h5 class="my-3"><span class="eng">Attachment</span><span class="mm">ဖိုင်တွဲများ</span>
                        </h5>
                        <div class="row mt-2">
                            <div class="col-6">
                                <label><span class="eng">Cover Letter</span><span class="mm">ကုမ္ပဏီတင်ပြစာ</span>
                                </label>
                                <div class="d-flex">
                                    <input type="file" class="form-control mt-1" accept="application/pdf"
                                        name="coverLetter" />
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6">
                                <p class="text-danger my-2 ms-2">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထံမှ ထောက်ခံချက်ရှိပါက
                                    ဖိုင်တွဲရန် *</p>
                            </div>
                            <div class="col-6">
                                <p class="text-danger my-2 ms-2">ကော်မရှင်ရည်ညွှန်းစာများအပြင် အခြားခွင့်ပြုစာများရှိပါက
                                    ဖိုင်တွဲရန် *</p>
                            </div>
                            <div class="col-md-6 p-2">
                                <div id="dynamic-attach-area2" class="px-">
                                    <label><span class="eng">Recommendation Letter</span> <span
                                            class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထောက်ခံစာ</span> <span
                                            class="text-danger">(*.pdf)</span></label>
                                    <div class="d-flex">
                                        <input type="file" class="form-control mt-1" accept="application/pdf"
                                            name="addatt[]" />
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach2()"
                                        id="dynamic-attach-add-more-btn2" class="btn-sm btn-outline-green">+ Add
                                        More</button>
                                </div>
                            </div>
                            <div class="col-md-6 p-2">
                                <div id="dynamic-attach-area4" class="px-2">
                                    <label><span class="eng">Other Approve Letter</span><span
                                            class="mm">အခြားခွင့်ပြုစာ</span> <span
                                            class="text-danger">(*.pdf)</span></label>
                                    <div class="d-flex">
                                        <input type="file" class="form-control mt-1" accept="application/pdf"
                                            name="otheratt[]" />

                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach4()"
                                        id="dynamic-attach-add-more-btn4" class="btn-sm btn-outline-green">+ Add
                                        More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end my-4">
                        <button class="btn btn-green me-2">Submit</button>
                        <button class="btn btn-outline-danger">Cancel</button>
                    </div>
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
                "scrollX": true,
                "scrollY": '60vh',
                "scrollCollapse": true,
                "paging": false,
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#alerttext").hide(600);
            $("input[name='IsChanged']").click(function() {
                if ($("#changeYes").is(":checked")) {
                    $("#alerttext").show(600);
                } else {
                    $("#alerttext").hide(600);
                }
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
                    <label for="invoiceNo">Invoice No</label>
                    <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]" required>
                  </div>
                  <div class="col-md-6 px-4">
                    <label for="invoiceDate">Invoice Date</label>
                    <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]" required>
                  </div>
                  
              </div>

              <div class="row my-3">
                  <div class="col-md-6 px-4">
                    <label for="amount">Reexport Amount</label>
                    <input id="amount" type="number" step="any" min="0" class="form-control mt-1" name="amount[]" >
                  </div>
                  <div class="col-md-6 px-4">
                    <label for="invoice"><span class="text-danger">Invoice အား .pdf format ဖြင့်ဖိုင်တွဲပါ။ </span></label>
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
