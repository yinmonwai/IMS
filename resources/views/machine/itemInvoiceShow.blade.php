@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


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

    <div class="container-fluid">

        <div class="tabcontent mb-5">
            @php
                $total_all = 0;
                if (Request::route()->getName() === 'machineInvoiceShow') {
                    $item1 = $machineItems;
                    $item2 = $buildingItems;
                
                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း/ လုပ်ငန်းသုံး ပစ္စည်းစာရင်း';
                    $thead2 = 'ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း';
                
                    $title = 'စက်ပစ္စည်းများအား အခွန်အကောက်ကင်းလွင့်ခွင့်ဖြင့် တင်သွင်းခြင်း';
                } elseif (Request::route()->getName() === 'rawInvoiceShow') {
                    $item1 = $raws;
                
                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း';
                
                    $title = 'ကုန်ကြမ်းပစ္စည်းများအား အခွန်အကောက်ကင်းလွင့်ခွင့်ဖြင့် တင်သွင်းခြင်း';
                } else {
                    $item1 = $raws;
                
                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း';
                
                    $title = 'ကုန်ကြမ်းပစ္စည်းများအား အခွန်ပေးဆောင်ဖြင့် တင်သွင်းခြင်း';
                }
            @endphp
            <h5 class="my-4 text-center"><u>{{ $thead1 }}</u></h5>
            <table class="table table-bordered hover cell-border text-center" id="myTable">
                <thead style="vertical-align:middle; text-align:center;">

                    <tr>
                        <th colspan="6">မူလခွင့်ပြု</th>
                        <th colspan="4">ယခုလျှောက်</th>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Description/ HS Code</th>
                        <th>Unit</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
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
                        $importTotal = 0;
                    @endphp
                    @foreach ($item1 as $val)
                        @php
                            $qty = $val->Qty;
                            $unitPrice = $val->UnitPrice;
                            $total += $val->TotalPrice;
                            $importTotal += $val->ImportAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $val->UnitPrice }} $</td>
                            <td>{{ $val->TotalPrice }} $</td>
                            <td>{{ $val->ImportQty }}</td>
                            <td>{{ $val->ImportPrice }} $</td>
                            <td>{{ $val->ImportAmount }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $importTotal;
                    @endphp
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-center">စုစုပေါင်း</td>
                        <td colspan="1">{{ $total }} $</td>
                        <td colspan="2"></td>
                        <td colspan="1">{{ $importTotal }} $</td>
                    </tr>
                </tfoot>
            </table>
            @if (Request::route()->getName() === 'machineInvoiceShow' && $item2->count() != 0)
                <h5 class="my-4 text-center"><u>{{ $thead2 }}</u></h5>
                <table class="table table-bordered hover cell-border" id="myTable1">
                    <thead style="vertical-align:middle; text-align:center;">

                        <tr>
                            <th colspan="6">မူလခွင့်ပြု</th>
                            <th colspan="4">ယခုလျှောက်</th>
                        </tr>
                        <tr>
                            <th>No</th>
                            <th>Description/ HS Code</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Amount</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                            $importTotal = 0;
                        @endphp
                        @foreach ($item2 as $val)
                            @php
                                $qty = $val->Qty;
                                $unitPrice = $val->UnitPrice;
                                $total += $val->TotalPrice;
                                $importTotal += $val->ImportAmount;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->TotalPrice }} $</td>
                                <td>{{ $val->ImportQty }}</td>
                                <td>{{ $val->ImportPrice }} $</td>
                                <td>{{ $val->ImportAmount }} $</td>
                            </tr>
                        @endforeach
                        @php
                            $total_all += $importTotal;
                        @endphp
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-center">စုစုပေါင်း</td>
                            <td colspan="1">{{ $total }} $</td>
                            <td colspan="2"></td>
                            <td colspan="1">{{ $importTotal }} $</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
            <span class="badge bg-primary p-2 my-3" style="font-size: 16px;">Total Value - {{ $total_all }} $</span>
            <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                <div class="m-4">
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
                                <p>Invoice : {{ $val->InvoiceNo }}/ {{ $val->InvoiceDate }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-green">View</a>
                            </div>
                            <div class="col">
                                <p><span class="eng">Sale Contract</span><span class="mm">အရောင်းစာချုပ်</span></p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($val->SaleContractAttach) }}" class="btn btn-outline-green">View</a>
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
        </div>

    </div>

    <!-- ------------------------------------------------------------------------------------------------ -->

    <!-- ------------------------------------------------------------------------- -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable({
                //   fnInitComplete : function() {
                //    // hide datatable when nodata
                //    if ($(this).find('tbody tr').length<=1) {
                //       $(this).parent().hide();
                //    }
                // } 
            });
            $('#myTable1').DataTable();
            $('#myTable2').DataTable();
        });
    </script>
@endsection
