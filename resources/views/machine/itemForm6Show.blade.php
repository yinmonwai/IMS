@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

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
    <div class="container" style="margin-top: 50px;">
        <div class="mb-5 tabcontent">
            @php
                $total_all = 0;
                if (Request::route()->getName() === 'machineForm6Show') {
                    $item1 = $machineItems;
                    $item2 = $buildingItems;

                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း/ လုပ်ငန်းသုံးပစ္စည်းစာရင်း';
                    $thead2 = 'ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံးပစ္စည်းစာရင်း';
                } elseif (Request::route()->getName() === 'rawForm6Show') {
                    $item1 = $raws;

                    $thead1 = 'ပြည်ပမှ အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းမည့် တစ်နှစ်စာ ကုန်ကြမ်းပစ္စည်းစာရင်း';
                } elseif (Request::route()->getName() === 'annualRawTaxShow') {
                    $item1 = $raws;

                    $thead1 = 'ပြည်ပမှ အခွန်ပေးဆောင်၍ တင်သွင်းမည့် တစ်နှစ်စာ ကုန်ကြမ်းပစ္စည်းစာရင်း';
                }
            @endphp
            @if ($item1->count() != 0)
                <table class="table table-bordered display hover cell-border text-center" id="myTable">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="8"><b>{{ $thead1 }}</b></th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Item Name</span><span class="mm">ပစ္စည်းအမျိုးအမည်</span> </th>
                            <th><span class="en">HS Code</span><span class="mm">HS ကုတ်</span></th>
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
                        @foreach ($item1 as $val)
                            @php
                                $qty = $val->Qty;
                                $unitPrice = $val->UnitPrice;
                                $subTotal = $val->TotalPrice;
                                $total += $subTotal;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->sec_hs_code->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $subTotal }} $</td>
                                <td>{{ $val->country->CountryName }}</td>

                            </tr>
                        @endforeach
                        @php
                            $total_all += $total;
                        @endphp
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-center">Total Value</td>
                            <td colspan="2">{{ $total }} $</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
            <br><br>
            @if (Request::route()->getName() === 'machineForm6Show')
                <table class="table table-bordered display hover cell-border text-center" id="myTable1">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="8"><b>{{ $thead2 }}</b></th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Item Name</span><span class="mm">ပစ္စည်းအမျိုးအမည်</span> </th>
                            <th><span class="en">HS Code</span><span class="mm">HS ကုတ်</span></th>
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
                        @foreach ($item2 as $val)
                            @php
                                $qty = $val->Qty;
                                $unitPrice = $val->UnitPrice;
                                $subTotal = $val->TotalPrice;
                                $total += $subTotal;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->sec_hs_code->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $subTotal }} $</td>
                                <td>{{ $val->country->CountryName }}</td>
                            </tr>
                        @endforeach
                        @php
                            $total_all += $total;
                        @endphp
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-center">Total Value</td>
                            <td colspan="2">{{ $total }} $</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
            <span class="badge bg-primary p-2 my-3" style="font-size: 16px;">Total Value - {{ $total_all }} $</span>
            @if (Request::route()->getName() === 'rawForm6Show' || Request::route()->getName() === 'annualRawTaxShow')
                <table class="table table-bordered display hover cell-border data-table text-center" id="myTableProduct"
                    width="100%">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th colspan="7"><b>ထုတ်ကုန်ပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th width="40%"><span class="en">Description</span><span
                                    class="mm">အကြောင်းအရာ</span></th>
                            <th><span class="en">HS Code</span><span class="mm">HS ကုတ်</span></th>
                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($products as $p)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $p->Description }}</td>
                                <td>{{ $p->hs_code->code }}</td>
                                <td>{{ $p->Unit }}</td>
                                <td>{{ $p->Qty }}</td>
                                <td>{{ $p->UnitPrice }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
            <div class="m-3">
                <p class="mt-4" style="font-weight: bold;"><u>ဖိုင်တွဲများနှင့် တင်ပြချက်များ</u></p>
                @if (Request::route()->getName() === 'rawForm6Show')
                    <div class="row p-2">
                        <div class="col text-primary">
                            ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းမှ ရရှိမည့် တစ်နှစ်စာမျှော်မှန်းဝင်ငွေ -
                            {{ $item_data->InvestmentIncome }}
                        </div>
                        <div class="col text-primary">
                            ပို့ကုန်များမှ ရရှိသောတစ်နှစ်စာ နိုင်ငံခြားဝင်ငွေ - {{ $item_data->ExportIncome }}
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endif
                @foreach ($item_attaches as $attach)
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <p>{{ $attach->attach_description->name }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
            </div>
        </div>
    </div>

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
            $('#myTableProduct').DataTable({
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
        });
    </script>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
