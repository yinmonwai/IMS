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

        <h4 class="text-center my-5"><u>ကုန်ချောပစ္စည်းများ ပြည်ပသို့တင်ပို့ခွင့်ပြုပါရန် တင်ပြခြင်း</u></h4>
        <div class="tabcontent">
            <table class="table table-bordered hover cell-border text-center" id="myTable">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th rowspan="2">#</th>
                        <th rowspan="2">ကုန်ချောအမျိုးအမည်<br>HS Code</th>
                        <th colspan="2">တင်ပို့ပြီး</th>
                        <th colspan="2">လျှောက်ထားဆဲ</th>
                        <th colspan="2">လက်ကျန်</th>
                        <th colspan="3">တင်ပို့မည့်</th>
                    </tr>
                    <tr>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $i = 1;
                        $total = 0;
                        $appliedAmtTotal = 0;
                        $applyingAmtTotal = 0;
                        $remainAmt = 0;
                    @endphp
                    @foreach ($products as $val)
                        @php
                            $subtotal = 0;
                            $appliedQty = 0;
                            $appliedAmount = 0;
                            $applyingQty = 0;
                            $applyingAmount = 0;
                            
                            $applied = DB::table('application_detail_finished_goods as ad')
                                ->select(DB::raw('SUM(ExportQty) AS qty, SUM(ExportAmount) AS amount'))
                                ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                ->where('ah.status_id', '=', 9)
                                ->where('ah.Year', $val->Year)
                                ->where('ad.product_id', '=', $val->product_id)
                                ->where('ad.user_id', Auth::user()->id)
                                ->groupBy('ad.product_id')
                                ->get();
                            
                            $applying = DB::table('application_detail_finished_goods as ad')
                                ->select(DB::raw('SUM(ExportQty) AS qty, SUM(ExportQty) AS amount'))
                                ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                ->where('ah.status_id', '!=', 9)
                                ->where('ah.status_id', '!=', 8)
                                ->where('ah.Year', $val->Year)
                                ->where('ad.product_id', '=', $val->product_id)
                                ->where('ad.user_id', Auth::user()->id)
                                ->groupBy('ad.product_id')
                                ->get();
                            
                            $subtotal = $val->Qty * $val->UnitPrice;
                            $total += $subtotal;
                            
                            if ($applied->count() != 0) {
                                $appliedQty = $applied[0]->qty;
                                $appliedAmount = $applied[0]->amount;
                            }
                            
                            if ($applying->count() != 0) {
                                $applyingQty = $applying[0]->qty;
                                $applyingAmount = $applying[0]->amount;
                            }
                            
                            // for balance qty and amount
                            $balanceQty = $val->Qty - ($appliedQty + $applyingQty);
                            
                            if ($balanceQty == 0) {
                                $balanceAmt = 0;
                            } else {
                                $balanceAmt = $val->Qty * $val->UnitPrice - ($appliedAmount + $applyingAmount);
                            }
                        @endphp

                        {{-- hide completely applied item ($balanceQty is 0) --}}
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                            <td>{{ $appliedQty }}</td>
                            <td>{{ $appliedAmount }} $</td>
                            <td>{{ $applyingQty }}</td>
                            <td>{{ $applyingAmount }}</td>
                            <td>{{ $balanceQty }}</td>
                            <td>{{ $balanceAmt }}</td>
                            <td>{{ $val->ExportQty }}</td>
                            <td>{{ $val->ExportPrice }}</td>
                            <td>{{ $val->ExportAmount }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                <div class="m-4">
                    <h4>Attachments</h4>
                    <div class="row p-1 {{ $item_data->PermitNo == null ? 'd-none' : '' }}">
                        <div class="col">
                            <span class="text-primary">MIC Approve Letter No - မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏
                                {{ $item_data->PermitNo }}</span>
                        </div>
                        <div class="col">
                            <span class="text-primary">MIC Approve Letter Date -
                                {{ Carbon\Carbon::parse($item_data->PermitDate)->format('d-m-Y') }}</span>
                        </div>
                    </div>
                    <div class="row p-2 bg-light my-2 {{ $item_data->Reason == null ? 'd-none' : '' }}">
                        <div class="col">
                            <span class="text-primary"><span class="eng">Reason</span><span
                                    class="mm">အကြောင်းအရာ</span> - {{ $item_data->Reason }}</span>
                        </div>
                    </div>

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
            <br><br>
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
