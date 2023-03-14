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

    <div class="container-fluid">
        @php
            if (Request::route()->getName() === 'applyFinishedGood') {
                $thead1 = 'ကုန်ချောပစ္စည်း';
                $title = 'Apply Annual Raw Materials for tax exemption with Invoice';
                $title1 = 'ကုန်ချောပစ္စည်းများ ပြည်ပသို့တင်ပို့ခွင့်ပြုပါရန် တင်ပြခြင်း';
                $des = 'ကော်မရှင်မှ တင်ပို့ခွင့်ပြုပြီး ကုန်ချောပစ္စည်များအနက်မှ အောက်ပါကုန်ချောပစ္စည်းများအား ပြည်ပသို့ တင်ပို့ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။';
                $route = 'submitFinishedGood';
                $search = 'applyFinishedGood';
            } else {
                $thead1 = 'ပြည်ပမှ အခွန်ပေးဆောင်၍ တင်သွင်းမည့်  ကုန်ကြမ်းပစ္စည်း';
                $title = 'Apply Annual Raw Materials for tax Invoice';
                $title1 = 'ကုန်ကြမ်းပစ္စည်းများအား အခွန်အကောက်ပေးဆောင်၍ တင်သွင်းခွင့်ပြုပါရန် တင်ပြခြင်း';
                $route = 'submitRawInvoiceTax';
                $des = 'ကော်မရှင်မှ တင်သွင်းခွင့်ပြုပြီး ကုန်ကြမ်းပစ္စည်များအနက်မှ အောက်ပါကုန်ကြမ်းပစ္စည်းများအား အခွန်အကောက်ပေးဆောင်၍ တင်သွင်းခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။';
                $route = 'submitRawInvoiceTax';
                $search = 'applyRawWithInvoiceTax';
            }
        @endphp

        <div class="ms-5">
            <div class="row">
                <div class="col-6">
                    <p class="mt-5"><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="mt-5 fw-bold text-end me-5">BO13</p>
                </div>
            </div>
            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>{{ $title }}</b></span>
                <span class="mm"><b>{{ $title1 }}</b></span>
            </p>
            <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to export finished goods with invoice.</p>
            <p class="mt-3 fst-italic mm">{{ $des }}</p>
        </div>

        @if (session()->has('error'))
            <div class="alert alert-danger ms-5 me-5">
                {{ session()->get('error') }}
            </div>
        @endif
        <form action="{{ route($search) }}" method="GET">
            <div class="row my-5 bg-light" style="margin-left: 34px; margin-right: 40px;">
                <div class="col-4 p-4 pb-2">
                    <p class="text-danger">
                        <span class="mm">လျှောက်ထားမည့် နှစ်အား ရွေးချယ်တင်ပြပါ။</span>
                        <span class="en">Please select the year to apply.</span>
                    </p>
                    <label class="required"><span class="mm">နှစ် </span><span class="en">Year </span></label>
                    <select class="form-control" name="year" required>
                        <option value="">Select</option>
                        @foreach ($years as $y)
                            <option value="{{ $y->Year }}">Year {{ $y->Year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 p-4">
                    <button type="submit" class="ms-2 btn btn-primary" style="margin-top: 62px;">Search</button>
                </div>
            </div>
        </form>
        <form action="{{ route($route) }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="application_type" value="{{ $application_type }}">
            <input type="hidden" name="year" value="{{ $year }}">

            <div class="tabcontent">
                @if ($products != '')
                    <table class="table table-bordered hover cell-border" id="myTable">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr>
                                <th rowspan="2">#</th>
                                <th rowspan="2">ကုန်ချောအမျိုးအမည်<br>HS Code</th>
                                <th colspan="2">ခွင့်ပြုပြီး</th>
                                <th colspan="2">တင်ပို့ပြီး</th>
                                <th colspan="2">လျှောက်ထားဆဲ</th>
                                <th colspan="2">လက်ကျန်</th>
                                <th colspan="4">ယခုလျှောက်</th>
                            </tr>
                            <tr>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Amount</th>
                                <th></th>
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
                                        ->where('ad.product_id', '=', $val->id)
                                        ->where('ad.user_id', Auth::user()->id)
                                        ->groupBy('ad.product_id')
                                        ->get();

                                    $applying = DB::table('application_detail_finished_goods as ad')
                                        ->select(DB::raw('SUM(ExportQty) AS qty, SUM(ExportQty) AS amount'))
                                        ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                        ->join('status', 'status.id', '=', 'ah.status_id')
                                        ->where('ah.status_id', '!=', 9)
                                        ->where('ah.status_id', '!=', 8)
                                        ->where('ah.Year', $val->Year)
                                        ->where('ad.product_id', '=', $val->id)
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

                                    // total
                                    $appliedAmtTotal += $appliedAmount;
                                    $applyingAmtTotal += $applyingAmount;
                                    $remainAmt += $balanceAmt;
                                @endphp

                                {{-- hide completely applied item ($balanceQty is 0) --}}
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        <input type="hidden" name="description[{{ $val->id }}]" id="" value="{{ $val->Description }}">
                                        <input type="hidden" name="code[{{ $val->id }}]" id="" value="{{ $val->code }}">
                                        {{ $val->Description }} <br> {{ $val->code }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $total }} $</td>
                                    <td>{{ $appliedQty }}</td>
                                    <td>{{ $appliedAmount }} $</td>
                                    <td>{{ $applyingQty }}</td>
                                    <td>{{ $applyingAmount }}</td>
                                    <td>{{ $balanceQty }}</td>
                                    <td>{{ $balanceAmt }}</td>
                                    <td>
                                        <input type="number" class="addQty" id="qty{{ $val->id }}"
                                            name="qty[{{ $val->id }}]" disabled style="width: 120px;" min="0"
                                            max="{{ $balanceQty }}" step="any">
                                    </td>
                                    <td>
                                        <input type="number" class="addPrice" id="unitPrice{{ $val->id }}"
                                            name="unitPrice[{{ $val->id }}]" disabled style="width: 120px;"
                                            min="0" step="any">
                                    </td>
                                    <td>
                                        <input type="number" class="addAmt" id="amount{{ $val->id }}"
                                            name="amount[{{ $val->id }}]" disabled style="width: 120px;"
                                            min="0" step="any">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="checkbox{{ $val->id }}"
                                            id="checkbox{{ $val->id }}" {{ $balanceQty == 0 ? 'disabled' : '' }}>
                                    </td>
                                    <script type="text/javascript">
                                        $(document).ready(function() {

                                            var id = <?php echo $val->id; ?>;
                                            var oldQty = <?php echo $val->Qty; ?>;
                                            var total_all = 0;

                                            $("#checkbox" + id + "").change(function() {
                                                if (this.checked) {
                                                    $('#qty' + id + '').removeAttr('disabled');
                                                    $('#unitPrice' + id + '').removeAttr('disabled');
                                                } else {
                                                    $('#qty' + id + '').attr('disabled', 'disabled');
                                                    $('#unitPrice' + id + '').attr('disabled', 'disabled');
                                                }
                                            });

                                            // auto calculate total amount
                                            $('#qty' + id + ', #unitPrice' + id + '').on('input', function() {
                                                var qty = parseFloat($('#qty' + id + '').val());
                                                var price = parseFloat($('#unitPrice' + id + '').val());
                                                $('#amount' + id + '').val((qty * price ? qty * price : 0).toFixed(4));

                                            });
                                            // auto sum qty
                                            $('.addQty').on('input', function() {
                                                var sum = 0;
                                                var sumAmt = 0;
                                                $('.addQty').each(function() {
                                                    sum += Number($(this).val());
                                                });
                                                $('#totalAllQty').html(sum);

                                                $('.addAmt').each(function() {
                                                    sumAmt += Number($(this).val());
                                                });
                                                $('#totalAllAmt').html(sumAmt);
                                            });
                                            $('.addPrice').on('input', function() {
                                                var sum = 0;
                                                $('.addAmt').each(function() {
                                                    sum += Number($(this).val());
                                                });
                                                $('#totalAllAmt').html(sum);
                                            });
                                        });
                                    </script>
                                </tr>
                            @endforeach
                        </tbody>
                        <tr>
                        <tr>
                            <td colspan="2" class="text-center">စုစုပေါင်း</td>
                            <td></td>
                            <td>{{ $total }} $</td>
                            <td></td>
                            <td>{{ $appliedAmtTotal }} $</td>
                            <td></td>
                            <td>{{ $applyingAmtTotal }} $</td>
                            <td></td>
                            <td>{{ $remainAmt }} $</td>
                            <td colspan="2" id="totalAllQty"></td>
                            <td colspan="2"><span id="totalAllAmt"></span> $</td>
                        </tr>
                        </tr>
                    </table>
                @endif
                <br><br>
                @if ($productTax != '')
                    <table class="table table-bordered hover cell-border" id="myTable1">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr>
                                <th rowspan="2">#</th>
                                <th rowspan="2">ကုန်ချောအမျိုးအမည်<br>HS Code</th>
                                <th colspan="2">ခွင့်ပြုပြီး</th>
                                <th colspan="2">တင်ပို့ပြီး</th>
                                <th colspan="2">လျှောက်ထားဆဲ</th>
                                <th colspan="2">လက်ကျန်</th>
                                <th colspan="4">ယခုလျှောက်</th>
                            </tr>
                            <tr>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Amount</th>
                                <th></th>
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
                            @foreach ($productTax as $val)
                                @php
                                    $total = 0;
                                    $appliedQty = 0;
                                    $appliedAmount = 0;
                                    $applyingQty = 0;
                                    $applyingAmount = 0;

                                    $applied = DB::table('application_detail_finished_goods as ad')
                                        ->select(DB::raw('SUM(ExportQty) AS qty, SUM(ExportAmount) AS amount'))
                                        ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                        ->where('ah.status_id', '=', 9)
                                        ->where('ah.Year', $val->Year)
                                        ->where('ad.product_id', '=', $val->id)
                                        ->where('ad.user_id', Auth::user()->id)
                                        ->groupBy('ad.product_id')
                                        ->get();

                                    $applying = DB::table('application_detail_finished_goods as ad')
                                        ->select(DB::raw('SUM(ExportQty) AS qty, SUM(ExportQty) AS amount'))
                                        ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                        ->join('status', 'status.id', '=', 'ah.status_id')
                                        ->where('ah.status_id', '!=', 9)
                                        ->where('ah.status_id', '!=', 8)
                                        ->where('ah.Year', $val->Year)
                                        ->where('ad.product_id', '=', $val->id)
                                        ->where('ad.user_id', Auth::user()->id)
                                        ->groupBy('ad.product_id')
                                        ->get();

                                    $total = $val->Qty * $val->UnitPrice;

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

                                    // total
                                    $appliedAmtTotal += $appliedAmount;
                                    $applyingAmtTotal += $applyingAmount;
                                    $remainAmt += $balanceAmt;
                                @endphp

                                {{-- hide completely applied item ($balanceQty is 0) --}}
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        <input type="hidden" name="description[{{ $val->id }}]" value="{{ $val->Description }}" id="">
                                        <input type="hidden" name="code[{{ $val->id }}]" value="{{ $val->code }}" id="">
                                        {{ $val->Description }} <br> {{ $val->code }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $total }} $</td>
                                    <td>{{ $appliedQty }}</td>
                                    <td>{{ $appliedAmount }} $</td>
                                    <td>{{ $applyingQty }}</td>
                                    <td>{{ $applyingAmount }}</td>
                                    <td>{{ $balanceQty }}</td>
                                    <td>{{ $balanceAmt }}</td>
                                    <td>
                                        <input type="number" class="addQty" id="qty{{ $val->id }}"
                                            name="qty[{{ $val->id }}]" disabled style="width: 120px;" min="0"
                                            max="{{ $balanceQty }}" step="any">
                                    </td>
                                    <td>
                                        <input type="number" class="addPrice" id="unitPrice{{ $val->id }}"
                                            name="unitPrice[{{ $val->id }}]" disabled style="width: 120px;"
                                            min="0" step="any">
                                    </td>
                                    <td>
                                        <input type="number" class="addAmt" id="amount{{ $val->id }}"
                                            name="amount[{{ $val->id }}]" disabled style="width: 120px;"
                                            min="0" step="any">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="checkbox{{ $val->id }}"
                                            id="checkbox{{ $val->id }}" {{ $balanceQty == 0 ? 'disabled' : '' }}>
                                    </td>
                                    <script type="text/javascript">
                                        $(document).ready(function() {

                                            var id = <?php echo $val->id; ?>;
                                            var oldQty = <?php echo $val->Qty; ?>;
                                            var total_all = 0;

                                            $("#checkbox" + id + "").change(function() {
                                                if (this.checked) {
                                                    $('#qty' + id + '').removeAttr('disabled');
                                                    $('#unitPrice' + id + '').removeAttr('disabled');
                                                } else {
                                                    $('#qty' + id + '').attr('disabled', 'disabled');
                                                    $('#unitPrice' + id + '').attr('disabled', 'disabled');
                                                }
                                            });

                                            // auto calculate total amount
                                            $('#qty' + id + ', #unitPrice' + id + '').on('input', function() {
                                                var qty = parseFloat($('#qty' + id + '').val());
                                                var price = parseFloat($('#unitPrice' + id + '').val());
                                                $('#amount' + id + '').val((qty * price ? qty * price : 0).toFixed(4));

                                            });
                                            // auto sum qty
                                            $('.addQty').on('input', function() {
                                                var sum = 0;
                                                var sumAmt = 0;
                                                $('.addQty').each(function() {
                                                    sum += Number($(this).val());
                                                });
                                                $('#totalAllQty').html(sum);

                                                $('.addAmt').each(function() {
                                                    sumAmt += Number($(this).val());
                                                });
                                                $('#totalAllAmt').html(sumAmt);
                                            });
                                            $('.addPrice').on('input', function() {
                                                var sum = 0;
                                                $('.addAmt').each(function() {
                                                    sum += Number($(this).val());
                                                });
                                                $('#totalAllAmt').html(sum);
                                            });
                                        });
                                    </script>
                                </tr>
                            @endforeach
                        </tbody>
                        <tr>
                        <tr>
                            <td colspan="2" class="text-center">စုစုပေါင်း</td>
                            <td></td>
                            <td></td>
                            <td>{{ $appliedAmtTotal }} $</td>
                            <td></td>
                            <td>{{ $applyingAmtTotal }} $</td>
                            <td></td>
                            <td>{{ $remainAmt }} $</td>
                            <td colspan="2" id="totalAllQty"></td>
                            <td colspan="2"><span id="totalAllAmt"></span> $</td>
                        </tr>
                        </tr>
                    </table>
                @endif
                <div class="row m-1 mt-4">
                    <h5 class="p-4">
                        <u>
                            <span class="mm">အချက်အလက်များ ပြည့်စုံစွာဖြည့်ပါ။</span>
                            <span class="en">Fill in the information completely.</span>
                        </u>
                    </h5>
                    <div class="row mt-4">
                        <small class="text-danger ms-3 mb-3">
                            <span class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ တင်သွင်းခွင့်ပြုစာ *</span>
                            <span class="en">Myanmar Investment Commission's Import Permit *</span>
                        </small>
                        <div class="col-md-4 px-4">
                            <label class="required" for="permitno">
                                <span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span>
                                <span class="en">Letter number (Enter in Burmese) </span>
                                </label>
                            <input id="permitno" type="text" class="form-control mt-1" name="permitNo" required>
                            <small class="text-danger"><span class="mm">ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                        </div>
                        <div class="col-md-4 px-4">
                            <label class="required" for="permitdate">
                                <span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span>
                                <span class="en">Date of issuance of letter number </span>
                            </label>
                            <input id="permitdate" type="date" class="form-control mt-1" name="permitDate" required>
                        </div>
                        <div class="col-md-4 p-6">
                            <label for="permit">
                                <span class="mm">MIC အတည်ပြုပေးစာ<span class="text-danger">(*.pdf)</span></span>
                                <span class="en">MIC Approve Letter <span class="text-danger">(*.pdf)</span></span>
                            </label>
                            <input id="permit" type="file" class="form-control mt-1" name="permit"
                                accept=".pdf" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 p-4">
                            <label for="product">
                                <span class="mm">အဆိုပြုချက်ပါ ထုတ်ကုန်စာရင်း<span
                                    class="text-danger">(*.pdf)</span></span>
                                <span class="en">List of proposed products<span class="text-danger">(*.pdf)</span></span>
                            </label>
                            <input id="product" type="file" class="form-control mt-1" name="product"
                                accept=".pdf" required>
                        </div>
                    </div>



                    <!-- ------------------------------------------------------------------------------------------- -->
                    {{-- Dynamic Attachments --}}
                    <div class="my-5">

                        <div class="border ms-2 mr-4">
                            @php
                                $i = 0;
                            @endphp
                            <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                                <p class="text-danger mt-3">
                                    <span class="mm">** Invoice ပါ အချက်အလက်များ ဖြည့်ပါ။</span>
                                    <span class="en">** Fill in the information on the invoice.</span>
                                </p>
                                <div class="row mt-3">
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="invoiceNo">
                                            <span class="mm">ကုန်ပို့လွှာအမှတ် </span>
                                            <span class="en">Invoice No </span>
                                        </label>
                                        <input id="invoiceNo" type="text" class="form-control mt-1"
                                            name="invoiceNo[]" required>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="invoiceDate">
                                            <span class="mm">ကုန်ပို့လွှာရက်စွဲ </span>
                                            <span class="en">Invoice Date </span>
                                        </label>
                                        <input id="invoiceDate" type="date" class="form-control mt-1"
                                            name="invoiceDate[]" required>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="amount">
                                            <span class="mm">တင်သွင်းမည့်တန်ဖိုး </span>
                                            <span class="en">Amount </span>
                                        </label>
                                        <input id="amount" type="number" step="any" min="0"
                                            class="form-control mt-1" name="amount[]" required>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="port">
                                            <span class="mm">Port of Loading </span>
                                            <span class="en">Port of Loading </span>
                                        </label>
                                        <input id="port" type="text" class="form-control mt-1" name="port[]"
                                            required>
                                    </div>
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="country">
                                            <span class="mm">မူရင်းထုတ်လုပ်သည့်နိုင်ငံ </span>
                                            <span class="en">Country of Origin </span>
                                        </label>
                                        <input id="country" type="text" class="form-control mt-1" name="country[]"
                                            required>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="destination">
                                            <span class="mm">ဆိပ်ကမ်း </span>
                                            <span class="en">Port of Destination </span>
                                        </label>
                                        <input id="destination" type="text" class="form-control mt-1"
                                            name="destination[]" required>
                                    </div>
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="transport">
                                            <span class="mm">သယ်ယူပို့ဆောင်ရေးပုံစံ </span>
                                            <span class="en">Mode of Transport </span>
                                        </label>
                                        <input id="transport" type="text" class="form-control mt-1"
                                            name="transport[]" required>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="buyer">
                                            <span class="mm">ဝယ်သူ </span>
                                            <span class="en">Buyer </span>
                                        </label>
                                        <input id="buyer" type="text" class="form-control mt-1" name="buyer"
                                            required>
                                    </div>
                                    <div class="col-md-6 px-4">
                                        <label class="required" for="seller">
                                            <span class="mm">ရောင်းသူ </span>
                                            <span class="en">Seller </span>
                                        </label>
                                        <input id="seller" type="text" class="form-control mt-1" name="seller"
                                            required>
                                    </div>
                                </div>
                                <div class="row my-3">
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="termOfPayment">
                                            <span class="mm">ငွေပေးချေမည့်စနစ် </span>
                                            <span class="en">Terms of Payment </span>
                                        </label>
                                        <input id="termOfPayment" type="text" class="form-control mt-1"
                                            name="termOfPayment[]" required>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="shipment">
                                            <span class="mm">တင်ပို့ခြင်း </span>
                                            <span class="en">Shipment </span>
                                        </label>
                                        <input id="shipment" type="text" class="form-control mt-1"
                                            name="shipment[]" required>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="invoice">
                                            <span class="mm text-danger">Invoice အား .pdf format ဖြင့်ဖိုင်တွဲပါ။ </span>
                                            <span class="en text-danger">Attach the invoice in .pdf format </span>
                                        </label>
                                        <input id="invoice" type="file" class="form-control mt-1" name="invoice[]"
                                            required accept=".pdf" required>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                        class="btn btn-outline-green mb-3">+ Add More</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- --------------------------------------------------------------------------------------------------------- -->
                <div>
                    <div class="border ms-2 mr-4">
                        <div class="row">
                            <small class="text-danger my-2 ms-3">
                                <span class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထံမှ ထောက်ခံချက်ရှိပါက ဖိုင်တွဲရန်</span>
                                <span class="en">If there is an endorsement from the relevant association committee, please attach the file</span>
                            </small>
                            <div class="col-md-6 p-3">
                                <div id="dynamic-attach-area2" class="px-2">
                                    <label>
                                        <span class="mm">ထောက်ခံစာ<span class="text-danger">(.pdf)</span></span>
                                        <span class="en">Recommendation Letter <span class="text-danger">(*.pdf)</span></span>
                                    </label>
                                    <div class="d-flex">
                                        <input type="file" class="form-control mt-1" accept="application/pdf"
                                            name="addatt[]"/>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach2()"
                                        id="dynamic-attach-add-more-btn2" class="btn btn-outline-green">+ Add
                                        More</button>
                                </div>
                            </div>
                        </div>
                    </div> <!-- Border -->

                </div>
                <div
                    class="d-flex justify-content-end my-4 {{ $products == null && $productTax == null ? 'd-none' : '' }}">
                    <button class="btn btn-green me-2">Submit</button>
                    <button class="btn btn-outline-danger">Cancel</button>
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
                "fixedColumns": true,
                "fixedHeader": true,
                "scrollX": true,
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
            $('#myTable1').DataTable({
                "fixedColumns": true,
                "fixedHeader": true,
                "scrollX": true,
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
            var products = @json($products);
            var productTax = @json($productTax);

            if (products.length == 0) {
                $('#myTable').parents('div.dataTables_wrapper').first().hide();
            } else if (productTax.length == 0) {
                $('#myTable1').parents('div.dataTables_wrapper').first().hide();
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
                  <div class="col-md-4 px-4">
                    <label class="required" for="invoiceNo"><span class="mm">ကုန်ပို့လွှာအမှတ် </span><span class="en">Invoice No </span></label>
                    <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="invoiceDate"><span class="mm">ကုန်ပို့လွှာရက်စွဲ </span><span class="en">Invoice Date </span></label>
                    <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="amount"><span class="mm"">တင်သွင်းမည့်တန်ဖိုး </span><span class="en">Amount </span></label>
                    <input id="amount" type="number" step="any" min="0" class="form-control mt-1" name="amount[]" required>
                  </div>
              </div>

              <div class="row mt-3">
                  <div class="col-md-6 px-4">
                      <label class="required" for="port"><span class="mm">Port of Loading </span><span class="en">Port of Loading </span></label>
                      <input id="port" type="text" class="form-control mt-1" name="port[]" required>
                  </div>
                  <div class="col-md-6 px-4">
                    <label class="required" for="country"><span class="mm">မူရင်းထုတ်လုပ်သည့်နိုင်ငံ </span><span class="en">Country of Origin </span></label>
                    <input id="country" type="text" class="form-control mt-1" name="country[]" required>
                  </div>
              </div>

              <div class="row mt-3">
                  <div class="col-md-6 px-4">
                    <label class="required" for="destination"><span class="mm">ဆိပ်ကမ်း </span><span class="en">Port of Destination </span></label>
                    <input id="destination" type="text" class="form-control mt-1" name="destination[]" required>
                  </div>
                  <div class="col-md-6 px-4">
                      <label class="required" for="transport"><span class="mm">သယ်ယူပို့ဆောင်ရေးပုံစံ </span><span class="en">Mode of Transport </span></label>
                      <input id="transport" type="text" class="form-control mt-1" name="transport[]" required>
                  </div>
              </div>

              <div class="row mt-3">
                  <div class="col-md-6 px-4">
                    <label class="required" for="buyer"><span class="mm">ဝယ်သူ </span><span class="en">Buyer </span></label>
                    <input id="buyer" type="text" class="form-control mt-1" name="buyer" required>
                  </div>
                  <div class="col-md-6 px-4">
                    <label class="required" for="receiver"><span class="mm">လက်ခံသူ </span><span class="en">Receiver </span></label>
                    <input id="receiver" type="text" class="form-control mt-1" name="receiver" required>
                  </div>
              </div>

              <div class="row my-3">
                  <div class="col-md-4 px-4">
                    <label class="required" for="termOfPayment"><span class="mm">ငွေပေးချေမည့်စနစ် </span><span class="en">Terms of Payment </span></label>
                    <input id="termOfPayment" type="text" class="form-control mt-1" name="termOfPayment[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="shipment"><span class="mm">တင်ပို့ခြင်း </span><span class="en">Shipment </span></label>
                    <input id="shipment" type="text" class="form-control mt-1" name="shipment[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="invoice"><span class="text-danger"><span class="mm text-danger">Invoice အား .pdf format ဖြင့်ဖိုင်တွဲပါ။ </span><span class="en text-danger">Attach the invoice in .pdf format </span></span></label>
                    <input id="invoice" type="file" class="form-control mt-1" name="invoice[]" accept=".pdf" required>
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

    <!-- -------------------------------------Add More 2 ------------------------------------------------------------------------- -->
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea2 = document.getElementById("dynamic-attach-area2");
        const dynamicAttachAddMoreBtn2 = document.getElementById("dynamic-attach-add-more-btn2");

        function addDynamicAttach2() {
            dynamicAttachArea2.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input type="file" class="form-control" accept="application/pdf" name="addatt[]" required />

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


    <!-- ----------------------------------------------------------------------------------------------------------------------- -->

@endsection

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
