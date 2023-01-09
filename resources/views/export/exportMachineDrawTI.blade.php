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
                <p class="mt-5 "><span class="mm">သို့</span><span class="eng">To </span> <strong> <br /><br /> &nbsp;
                        &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="eng">Chairman </span> <br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="eng"> Myanmar Investment Commission</span><span
                            class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            </div>
            <div class="col-6">
                <p class="mt-5 text-end fw-bold">BO34</p>
            </div>
        </div>
        <p class="mt-5 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="eng"><b>Apply Machinery Import with Drawback/TI System</b></span>
            <span class="mm"><b>စက်ပစ္စည်းများ Draw Back/TI စနစ်ဖြင့် ပြန်လည်တင်ပို့ခွင့်တင်ပြခြင်း </b></span>
        </p>

        @if ($importDrawBack->count() != 0)
            <form action="{{ route('exportDrawbackTI.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="appType_id" value="{{ $appType_id }}">
                <div class="my-5 tabcontent">
                    <table class="hover cell-border text-center compact" id="drawbackTable">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr>
                                <th colspan="1"></th>
                                <th colspan="3"><span class="eng">Approved</span><span
                                        class="mm">ခွင့်ပြုပြီး</span></th>
                                <th colspan="1"><span class="eng">Reexported</span><span
                                        class="mm">ပြန်လည်တင်ပို့ပြီး</span></th>
                                <th colspan="1"><span class="eng">Remain</span><span class="mm">လက်ကျန်</span>
                                </th>
                                <th colspan="3"><span class="eng">Reexprot</span><span
                                        class="mm">ပြန်လည်တင်ပို့မည့်</span></th>
                            </tr>
                            <tr>
                                <th><span class="eng">No</span><span class="mm">စဉ်</span></th>
                                <th><span class="eng">Description/ HS Code</span><span class="mm">စက်ပစ္စည်းအမည်/
                                        <br> HS ကုတ်</span></th>
                                <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="eng">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                                <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($importDrawBack as $result)
                                @php
                                    $exportPre = 0;
                                    $exportLeft = 0;
                                    $exportNow = DB::table('drawback_t_i_exports as ad')
                                        ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                        ->select(DB::raw('SUM(ad.Qty) AS qty'))
                                        ->where('ah.status_id', 9)
                                        ->where('ad.user_id', Auth::user()->id)
                                        ->where('ad.drawback_id', $result->id)
                                        ->groupBy('ad.drawback_id')
                                        ->get();
                                    
                                    if ($exportNow->count() != 0) {
                                        $exportPre = $exportNow[0]->qty;
                                        $exportLeft = $result->Qty - $exportPre;
                                    } else {
                                        $exportPre = 0;
                                        $exportLeft = $result->Qty;
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $result->Description }} <br> {{ $result->code }} </td>
                                    <td>{{ $result->Qty }}</td>
                                    <td>{{ $result->UnitPrice }}</td>
                                    <td>{{ $exportPre }}</td>
                                    <td>{{ $exportLeft }}</td>
                                    <td>
                                        <input type="number" id="qty{{ $result->id }}" name="qty[{{ $result->id }}]"
                                            disabled style="width: 120px;" min="0" max="{{ $exportLeft }}"
                                            step="any">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="checkbox{{ $result->id }}"
                                            id="checkbox{{ $result->id }}">
                                    </td>
                                </tr>
                                <script type="text/javascript">
                                    $(document).ready(function() {
                                        var id = <?php echo $result->id; ?>;
                                        $("#checkbox" + id + "").change(function() {
                                            if (this.checked) {
                                                $('#qty' + id + '').removeAttr('disabled');
                                            } else {
                                                $('#qty' + id + '').attr('disabled', 'disabled');
                                            }
                                        });
                                    });
                                </script>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                        <div class="row mt-4">
                            <small class="text-danger ms-3 mb-3">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏
                                တင်သွင်းခွင့်ပြုစာ *</small>
                            <div class="col-md-4 px-4">
                                <label for="permitno">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ)</label>
                                <input id="permitno" type="text" class="form-control mt-1" name="permitNo">
                                <small class="text-danger">ဥပမာ။ မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                            </div>
                            <div class="col-md-4 px-4">
                                <label for="permitdate">စာနံပါတ်ထုတ်ပေးသည့်နေစွဲ</label>
                                <input id="permitdate" type="date" class="form-control mt-1" name="permitDate">
                            </div>
                            <div class="col-md-4 p-6">
                                <label for="permit">MIC Approve Letter <span class="text-danger">(*.pdf)</span></label>
                                <input id="permit" type="file" class="form-control mt-1" name="permit"
                                    accept=".pdf">
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="border ms-2 mr-4">
                                @php
                                    $i = 0;
                                @endphp
                                <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                                    <p class="text-danger mt-3">** Drawback/TI စနစ်ဖြင့် ပြန်လည်တင်ပို့ရန် တင်ပြထားသည့်
                                        ပစ္စည်းအမျိုးအမည်၊ အရေအတွက်၊ တန်ဖိုးများနှင့် ပူးတွဲတင်ပြထားသည့် Invoice ပါ
                                        အချက်အလက်များ ကိုက်ညီမှုရှိကြောင်း ဝန်ခံဂတိပြုပါသည်။</p>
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
                                            <label for="amount"><span class="eng">Amount</span><span
                                                    class="mm">တင်သွင်းမည့်တန်ဖိုး</span></label>
                                            <input id="amount" type="number" step="any" min="0"
                                                class="form-control mt-1" name="amount[]">
                                        </div>
                                        <div class="col-md-6 px-4">
                                            <label for="invoice"><span class="eng">Invoice</span><span
                                                    class="mm">ကုန်ပို့လွှာ</span></label>
                                            <input id="invoice" type="file" class="form-control mt-1"
                                                name="invoice[]" required accept=".pdf">
                                        </div>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-center">
                                        <button type="button" onclick="addDynamicAttach()"
                                            id="dynamic-attach-add-more-btn" class="btn btn-outline-green mb-3">+ Add
                                            More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="mb-2"><span class="eng">Cover Letter</span><span
                                        class="mm">ကုမ္ပဏီတင်ပြစာ</span></label>
                                <input type="file" class="form-control mt-1" name="comAppLetter" accept=".pdf">
                            </div>
                            <div class="col-md-6">
                                <label class="mb-1"><span class="eng">Import Declaration</span><span
                                        class="mm">သွင်းကုန်ကြေညာလွှာ</span></label>
                                <input type="file" class="form-control mt-1" name="importDeclaration" accept=".pdf">
                                <small class="text-danger">ယခင်နှစ်တင်သွင်းခဲ့သည့် အထောက်အထားများ တင်ပြရန်</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 p-3">
                                <div id="dynamic-attach-area2" class="px-2">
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
                            <div class="col-md-6 p-3">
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
                    <div class="d-flex justify-content-end my-4">
                        <button class="btn btn-green me-2">Submit</button>
                        <button class="btn btn-outline-danger">Cancel</button>
                    </div>

                </div>
            </form>
        @else
            <h5 class="text-danger text-center">ခွင့်ပြုပြီးစက်ပစ္စည်းများ မရှိသေးပါ။</h5>
        @endif

    </div>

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
                <div class="row my-2">
                    <div class="col-md-6 px-4">
                      <label for="amount">Amount</label>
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
        $(document).ready(function() {
            $('#drawbackTable').DataTable({
                "scrollX": true,
                "scrollY": '60vh',
                "scrollCollapse": true,
                "paging": false,
            });
        });
    </script>



@endsection
