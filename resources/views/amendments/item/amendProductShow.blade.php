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
        <div class="tabcontent mt-5">
            <br>
            <table class="table table-bordered hover cell-border data-table text-center" id="historyTable" width="100%">
                <thead>
                    <tr class="tr">
                        <th colspan="8"><span class="eng">Product list</span><span
                                class="mm">ထုတ်ကုန်ပစ္စည်းစာရင်း</span></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th><span class="eng">Product Name/ HS Code</span><span class="mm">ထုတ်ကုန်အမည်/ HS
                                ကုတ်နံပါတ်</span></th>
                        <th><span class="eng">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                        <th><span class="eng">Export Country</span><span class="mm">တင်ပို့မည့်နိုင်ငံ</span></th>
                        <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                        <th><span class="eng">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                        <th><span class="eng">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                        <th><span class="eng">Export Type</span><span class="mm">တင်ပို့မည့်ပုံစံ</span></th>
                    </tr>
                </thead>
                <tbody>
                    @php $i=1; @endphp
                    @foreach ($amend as $val)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                            <td>{{ $val->Brand }}</td>
                            <td>{{ $val->country != null ? $val->country->CountryName : '-' }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $val->UnitPrice }} $</td>
                            <td>{{ $val->TotalPrice }} $</td>
                            <td>{{ $val->ExportType }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            <table class="table table-bordered hover cell-border data-table text-center" id="amendTable" width="100%">
                <thead>
                    <tr>
                        <th colspan="7"><span class="eng">Increase Raw List</span><span
                                class="mm">ပြင်ဆင်/ထပ်မံတင်သွင်းလိုသည့် ကုန်ကြမ်းစာရင်း</span></th>
                    </tr>
                    <tr>
                        <th><span class="eng">No</span><span class="mm">စဉ်</span></th>
                        <th><span class="eng">Raw Material Name/HS Code</span><span
                                class="mm">ကုန်ကြမ်းအမည်/HSကုတ်</span></th>
                        <th><span class="eng">Unit</span><span class="mm"> ရေတွက်ပုံ</span></th>
                        <th><span class="eng">Qty</span><span class="mm"> အရေအတွက်</span></th>
                        <th><span class="eng">Unit Price in USD</span><span class="mm"> တစ်ခုချင်းတန်ဖိုး
                                (ဒေါ်လာ)</span></th>
                        <th><span class="eng">Total Amount</span><span class="mm"> စုစုပေါင်းတန်ဖိုး</span></th>
                        <th><span class="eng">Country of Origin</span><span class="mm"> တင်သွင်းသည့်နိုင်ငံ</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php $i=1; @endphp
                    @foreach ($increaseRaws as $val)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $val->UnitPrice }}</td>
                            <td>{{ $val->TotalPrice }} $</td>
                            <td>{{ $val->country->CountryName }} $</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            <div class="mx-2">
                <h4>Attachments</h4>
                @foreach ($attaches as $attach)
                    <div class="row">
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
        <br><br>
        <script type="text/javascript">
            $('#historyTable').DataTable();
            $('#amendTable').DataTable();
        </script>
    @endsection
