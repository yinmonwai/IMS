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
            if (Request::route()->getName() === 'returnMachineShow') {
                $item1 = $machines;
            } else {
                $item1 = $raws;
            }
        @endphp

        <div class="tabcontent">
            <table class="table table-bordered hover cell-border text-center" id="myTable">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="2"></th>
                        <th colspan="2">မူလအဆိုပြချက်ပါ</th>
                        <th>ခွင့်ပြုပြီး</th>
                        <th>ပြန်လည်အပ်နှံပြီး</th>
                        <th>လျှောက်ထားဆဲ</th>
                        <th>လက်ကျန်</th>
                        <th colspan="2">ပြန်လည်အပ်နှံမည့်</th>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Applied Date</th>
                        <th>Description/ HS Code</th>
                        <th width="13%">Qty</th>
                        <th width="13%">Qty</th>
                        <th width="13%">Qty</th>
                        <th width="13%">Qty</th>
                        <th width="13%">Qty</th>
                        <th width="13%">Qty</th>
                        <th width="13%">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($item1 as $val)
                        @php
                            $returnedQty = 0;
                            $appliedQty = 0;
                            $returningQty = 0;
                            // ပြန်လည်အပ်နှံပြီး
                            if (Request::route()->getName() === 'returnMachineShow') {
                                $isReturned = DB::table('application_detail_return_machines as ar')
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ar.applicationHead_id', '!=', $id)
                                    ->where('ah.status_id', 9)
                                    ->select(DB::raw('SUM(ReturnQty) as qty'))
                                    ->where('ar.invoice_machine_id', $val->invoice_machine_id)
                                    ->groupBy('ar.invoice_machine_id')
                                    ->get();
                                // အပ်နှံခွင့် လျှောက်ထားဆဲ
                                $isReturning = DB::table('application_detail_return_machines as ar')
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ar.applicationHead_id', '!=', $id)
                                    ->where('ah.status_id', '!=', 9)
                                    ->where('ah.status_id', '!=', 8)
                                    ->select(DB::raw('SUM(ReturnQty) as qty'))
                                    ->where('ar.invoice_machine_id', $val->invoice_machine_id)
                                    ->groupBy('ar.invoice_machine_id')
                                    ->get();
                            } else {
                                $isReturned = DB::table('application_detail_return_raws as ar')
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ar.applicationHead_id', '!=', $id)
                                    ->where('ah.status_id', 9)
                                    ->select(DB::raw('SUM(ReturnQty) as qty'))
                                    ->where('ar.invoice_raw_id', $val->invoice_raw_id)
                                    ->groupBy('ar.invoice_raw_id')
                                    ->get();
                                $isReturning = DB::table('application_detail_return_raws as ar')
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ar.applicationHead_id', '!=', $id)
                                    ->where('ah.status_id', '!=', 9)
                                    ->where('ah.status_id', '!=', 8)
                                    ->select(DB::raw('SUM(ReturnQty) as qty'))
                                    ->where('ar.invoice_raw_id', $val->invoice_raw_id)
                                    ->groupBy('ar.invoice_raw_id')
                                    ->get();
                            }
                            if ($isReturned->count() != 0) {
                                $returnedQty = $isReturned[0]->qty;
                            }
                            if ($isReturning->count() != 0) {
                                $returningQty = $isReturning[0]->qty;
                            }
                            $appliedQty = $val->ImportQty;
                            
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
                            <td>{{ $val->ReturnQty }}</td>
                            <td>{{ $val->ReturnAmount }} $</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                <div class="m-4">
                    <h4>Attachments</h4>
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
                </div>
            </div>
        </div>
        <br><br>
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
