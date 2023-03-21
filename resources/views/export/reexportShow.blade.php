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
        @php
            if (Request::route()->getName() === 'reexportRawShow') {
                $item1 = $raws;
            } else {
                $item1 = $machines;
            }
        @endphp
        <div class="tabcontent my-5">
            <table class="table table-bordered hover cell-border text-center" id="myTable">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="2"></th>
                        <th colspan="2"><span class="en">As Par Proposal</span><span class="mm">မူလအဆိုပြချက်ပါ</span></th>
                        <th><span class="en">Approved</span><span class="mm">ခွင့်ပြုပြီး</span></th>
                        <th colspan="1"><span class="en">Reexport</span><span class="mm">ပြန်လည်တင်ပို့ပြီး</span></th>
                        <th colspan="1"><span class="en">Remain</span><span>လက်ကျန်</span></th>
                        <th colspan="2"><span class="en">Reexported</span><span class="mm">ပြန်လည်တင်ပို့မည့်</span></th>
                    </tr>
                    <tr>
                        <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                        <th><span class="en">Applied Date</span><span class="mm">ခွင့် ပြု ပြီးရက်စွဲ</span></th>
                        <th>Description/ HS Code <span class="mm">ကုန်ကြမ်းအမည်/HSကုဒ်</span></th>
                        <th width="10%"><span class="mm">အရေအတွက်</span><span class="en">Qty</span></th>
                        <th width="10%"><span class="mm">အရေအတွက်</span><span class="en">Qty</span></th>
                        <th width="10%"><span class="mm">အရေအတွက်</span><span class="en">Qty</span></th>
                        <th width="10%"><span class="mm">အရေအတွက်</span><span class="en">Qty</span></th>
                        <th width="10%"><span class="mm">အရေအတွက်</span><span class="en">Qty</span></th>
                        <th width="10%"><span class="en">Amount</span> <span class="mm">ပမာဏ</span></th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($item1 as $val)
                        @php
                            $invoiceQty = 0;
                            $appliedQty = 0;
                            $reexportedQty = 0;
                            // ပြန်လည်တင်ပို့ပြီး
                            if (Request::route()->getName() === 'reexportMachineShow') {
                                $isReexport = DB::table('application_detail_reexport_machines as ar')
                                    ->join('application_heads as ah', 'ah.id', '=', 'ar.applicationHead_id')
                                    ->where('ah.status_id', '=', 9)
                                    ->select(DB::raw('SUM(ReExportQty) AS qty'))
                                    ->where('invoice_machine_id', $val->invoice_machine_id)
                                    ->groupBy('invoice_machine_id')
                                    ->get();
                                // ပြန်အပ်ပြီး
                                $isReturn = DB::table('application_detail_return_machines as ar')
                                    ->select(DB::raw('SUM(ReturnQty) as qty'))
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ah.status_id', 9)
                                    ->where('ar.invoice_machine_id', $val->invoice_machine_id)
                                    ->groupBy('ar.invoice_machine_id')
                                    ->get();
                                $id = $val->id;
                            } else {
                                $isReexport = DB::table('application_detail_reexport_raws as ad')
                                    ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                    ->where('ah.status_id', '=', 9)
                                    ->select(DB::raw('SUM(ReExportQty) AS qty'))
                                    ->where('invoice_raw_id', $val->invoice_raw_id)
                                    ->groupBy('invoice_raw_id')
                                    ->get();
                                // ပြန်အပ်ပြီး
                                $isReturn = DB::table('application_detail_return_raws as ar')
                                    ->select(DB::raw('SUM(ReturnQty) as qty'))
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ah.status_id', 9)
                                    ->where('ar.invoice_raw_id', $val->invoice_raw_id)
                                    ->groupBy('ar.invoice_raw_id')
                                    ->get();
                                $id = $val->id;
                            }
                            if ($isReexport->count() != 0) {
                                $reexportedQty = $isReexport[0]->qty;
                            }
                            
                            if ($isReturn->count() != 0) {
                                $appliedQty = $val->ImportQty - $isReturn[0]->qty;
                            } else {
                                $appliedQty = $val->ImportQty;
                            }
                            
                            $remain = $appliedQty - $reexportedQty;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->ApprovedDate }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $appliedQty }}</td>
                            <td>{{ $reexportedQty }}</td>
                            <td>{{ $remain }}</td>
                            <td>{{ $val->ReExportQty }}</td>
                            <td>{{ $val->ReExportAmount }} $</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                <div class="m-4">
                    <div class="row p-2 bg-light my-2 {{ $application_head->reason == null ? 'd-none' : '' }}">
                        <div class="col">
                            <span class="text-primary"><span class="en">Reason</span><span
                                    class="mm">အကြောင်းအရာ</span> - {{ $application_head->reason }}</span>
                        </div>
                    </div>
                    <h4>Attachments</h4>
                    @foreach ($micLetters as $val)
                        <div class="row p-1 ">
                            <div class="col">
                                <span class="text-primary">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏
                                    {{ $val->LetterDate }} ရက်စွဲပါစာအမှတ်၊ {{ $val->LetterNo }}</span>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($val->LetterAttach) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                    @foreach ($invoices as $val)
                        <div class="row p-1 ">
                            <div class="col">
                                <p>Invoice No: {{ $val->InvoiceNo }}/ {{ $val->InvoiceDate }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                    @foreach ($item_attaches as $attach)
                        <div class="row p-1 ">
                            <div class="col">
                                <p>{{ $attach->attach_description->name }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                </div>
            </div>
            <div class="ms-1 mt-2">
                <a href="{{ url()->previous() }}" class="btn btn-outline-success px-4 py-2">Back</a>
            </div>
        </div>

        <!-- ------------------------------------------------------------------------------------------------ -->

        <!-- ------------------------------------------------------------------------- -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('#myTable').DataTable({
                    "scrollY": '60vh',
                    "scrollCollapse": true,
                });
                $('#myTable1').DataTable({
                    "scrollY": '60vh',
                    "scrollCollapse": true,
                });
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
    @endsection

    @section('scripts')
        <script src="js/customJSFiles/machinery/machineryForm.js"></script>
    @endsection
