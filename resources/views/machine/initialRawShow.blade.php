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
        .content {
            padding-left: 5%;
            width: 80%;
            padding-bottom: 3%;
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
    <div class="container tabcontent" style="margin-top: 50px;">
        <table class="table table-bordered display hover cell-border text-center" id="myTable">
            <thead style="vertical-align:middle; text-align:center;">
                <tr>
                    <th colspan="8">
                        <b class="mm">ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း</b>
                        <b class="en">Raw Materials to be imported from abroad</b>
                    </th>
                </tr>
                <tr>
                    <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                    <th><span class="en">Raw Name/ <br> HS Code</span><span class="mm">ကုန်ကြမ်းအမျိုးအမည် <br> HS
                            ကုတ်</span> </th>
                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                    <th><span class="en">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                    <th><span class="en">Total Price</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>
                    <th><span class="en">Country of <br> Origin</span><span class="mm">တင်သွင်းသည့် <br>
                            နိုင်ငံ</span></th>
                    <th><span class="en">Original Import Qty</span><span class="mm">မူလ တင်သွင်းမည့် <br> အရေအတွက်</span></th>
                    <th><span class="en">Amend Import Qty</span><span class="mm">ယခု တင်သွင်းမည့် <br> အရေအတွက်</span></th>
                </tr>
            </thead>

            <tbody>
                @php
                    $i = 1;
                    $total = 0;
                @endphp
                @foreach ($raws as $val)
                    @php
                        $qty = $val->Qty;
                        $unitPrice = $val->UnitPrice;
                        $subTotal = $val->TotalPrice;
                        $total += $subTotal;
                        $original_imp_qty = ((($val->Qty)/12) * 2);
                    @endphp
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $val->Description }} <br> {{ $val->hs_code->code }}</td>
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->Qty }}</td>
                        <td>{{ $val->UnitPrice }} $</td>
                        <td>{{ $subTotal }}</td>
                        {{-- <td>{{ $val->country != null ? $val->country->CountryName : '-' }}</td> --}}
                        <td><x-countries :val="$val" :countries="$countries" /></td>
                        <td>{{ number_format($original_imp_qty,2) }}</td>
                        <td>{{ number_format($val->ImportQty,2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-center">Total Value</td>
                    <td colspan="2">{{ $total }} $</td>
                </tr>
            </tfoot>
        </table>
        <br><br>
        <div>
            <h5>
                <span class="en"> Attachments</span>
                <span class="mm">ဖိုင်တွဲများ</span>
            </h5>
        </div>
        <div class="mb-5">
            @foreach ($item_attaches as $attach)
                <div class="row border-bottom p-2">
                    <div class="col">
                        <p class="en">{{ $attach->attach_description->name }}</p>
                        <p class="mm">{{ $attach->attach_description->nameMM }}</p>
                    </div>
                    <div class="col">
                        <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                    </div>
                </div>
            @endforeach
            @foreach ($invoices as $val)
                <div class="row border-bottom p-2">
                    <div class="col">
                        <p>Invoice: {{ $val->InvoiceNo }}/ {{ $val->InvoiceDate }}</p>
                    </div>
                    <div class="col">
                        <a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-green">View</a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
    <div class=" d-flex justify-content-start mt-3 content">
        <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
    </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable({
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
        });
    </script>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
