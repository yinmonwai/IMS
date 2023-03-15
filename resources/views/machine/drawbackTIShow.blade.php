@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection
@php
    $isImportDrawback = Request::route()->getName() === 'drawbackTIShow';
    $isExportDrawback = Request::route()->getName() === 'exportDrawbackTIShow';
@endphp

@section('content')
    <style>
        .tabcontent {
            padding: 50px 60px;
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
        <div class="tabcontent mb-5">
            @if ($isImportDrawback)
                <table class="table table-bordered hover cell-border text-center" id="myTable1">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="9">
                                <span class="mm">ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း</span>
                                <span class="en">Equipment to be imported from abroad</span>
                            </th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Item Name/ HS Code</span><span class="mm">ပစ္စည်းအမျိုးအမည်/ HS
                                    ကုတ်</span> </th>
                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                            <th><span class="en">Total Price</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>
                            <th><span class="en">Country of <br> Origin</span><span class="mm">တင်သွင်းသည့် <br>
                                    နိုင်ငံ</span></th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                        @endphp
                        @foreach ($drawback as $val)
                            @php
                                $total += $val->TotalPrice;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                                <td>{{ $val->country->CountryName }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-center">
                                <span class="mm">စုစုပေါင်း</span>
                                <span class="en">Total</span>
                            </td>
                            <td colspan="1">{{ $total }} $</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            @elseif($isExportDrawback)
                <table class="table table-bordered hover cell-border text-center" id="myTable1">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="1"></th>
                            <th colspan="3">ခွင့်ပြုပြီး</th>
                            <th colspan="1">ပြန်လည်တင်ပို့ပြီး</th>
                            <th colspan="1">လက်ကျန်</th>
                            <th colspan="3">ပြန်လည်တင်ပို့မည့်</th>
                        </tr>
                        <tr>
                            <th>No</th>
                            <th>Description/ HS Code</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Qty</th>
                            <th>Qty</th>
                        </tr>

                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($exportDrawback as $result)
                            @php
                                $exportPre = 0;
                                $exportLeft = 0;
                                $exportNow = DB::table('drawback_t_i_exports as ad')
                                    ->join('application_heads as ah', 'ah.id', '=', 'ad.applicationHead_id')
                                    ->where('ah.status_id', '=', 9)
                                    ->select(DB::raw('SUM(ad.Qty) AS qty'))
                                    ->where('ad.user_id', Auth::user()->id)
                                    ->where('ad.drawback_id', $result->drawback->id)
                                    ->groupBy('ad.drawback_id')
                                    ->get();
                                if ($exportNow->count() != 0) {
                                    $exportPre = $exportNow[0]->qty;
                                    $exportLeft = $result->drawback->Qty - $exportPre;
                                } else {
                                    $exportPre = 0;
                                    $exportLeft = $result->drawback->Qty;
                                }
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $result->drawback->Description }} <br> {{ $result->drawback->code }} </td>
                                <td>{{ $result->drawback->Qty }}</td>
                                <td>{{ $result->drawback->UnitPrice }}</td>
                                <td>{{ $exportPre }}</td>
                                <td>{{ $exportLeft }}</td>
                                <td>
                                    {{ $result->Qty }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            @endif
            <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                <div class="m-4">
                    <h4 class="mb-3">
                        <span class="mm">ဖိုင်တွဲများ</span>
                        <span class="en">Attachments</span>
                    </h4>
                    {{-- <div>{{ $attaches }}</div> --}}
                    @foreach ($attaches as $att)
                        <div class="row p-1 ">
                            <div class="col">
                                <p>{{ $att->attach_description->name }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($att->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                    @endforeach
                    @foreach ($invoices as $val)
                        <div class="row p-1 ">
                            <div class="col">
                                <p>
                                    <span class="mm">ကုန်ပို့လွှာ - </span>
                                    <span class="en">Invoice : </span>
                                    {{ $val->InvoiceNo }}/ {{ $val->InvoiceDate }}</p>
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
                                <p>
                                    <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                    <span class="en">{{ $attach->attach_description->name }}</span>
                                </p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                </div>
            </div><br><br>
            <a href="{{ URL::previous() }}" class="btn btn-outline-dark">Back</a>
        </div>

    </div>

    <!-- ------------------------------------------------------------------------------------------------ -->

    <!-- ------------------------------------------------------------------------- -->
    <script type="text/javascript">
        $(document).ready(function() {

            $('#myTable1').DataTable();

        });
    </script>
@endsection
