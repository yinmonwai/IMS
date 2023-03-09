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
            if (Request::route()->getName() === 'applyMachineWithInvoice') {
                $thead1 = 'ပြည်ပမှအခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းမည့် စက်ပစ္စည်း/လုပ်ငန်းသုံးပစ္စည်းစာရင်း';
                $thead1_en ='List of equipment/business equipment to be imported with tax exemption from overseas';

                $thead2 = 'ပြည်ပမှအခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း';
                $thead2_en ='List of construction materials to be imported with tax exemption from overseas';

                $tmp1 = 'tax exemption';
                $tmp = 'အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့်';
            } else {
                $thead1 = 'ပြည်ပမှအခွန်ပေးဆောင်၍ တင်သွင်းမည့် စက်ပစ္စည်း/လုပ်ငန်းသုံးပစ္စည်းစာရင်း';
                $thead1_en = 'List of equipment/business equipment to be imported with tax paid from abroad';

                $thead2 = 'ပြည်ပမှအခွန်ပေးဆောင်၍ တင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း';
                $thead2_en = 'List of construction materials to be imported by paying taxes from abroad';

                $tmp1 = 'tax';
                $tmp = 'အခွန်ပေးဆောင်၍';
            }
        @endphp
        <div class="ms-5">
            <div class="row">
                <div class="col-6">
                    <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="fw-bold text-end mt-5 me-5">BO7</p>
                </div>
            </div>
            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Machinery for {{ $tmp1 }} with Invoice</b></span>
                <span class="mm"><b>စက်ပစ္စည်း/ လုပ်ငန်းသုံးပစ္စည်း၊ ဆောက်လုပ်ရေးသုံးပစ္စည်းများအား {{ $tmp }}
                        တင်သွင်းခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
            </p>
        </div>
        @if (session()->has('error'))
            <div class="alert alert-danger ms-5 me-5">
                {{ session()->get('error') }}
            </div>
        @endif
        <br>
        <form action="{{ route('submitMachineInvoice') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="appType_id" value="{{ $application_type }}">
            {{-- <input type="hidden" name="RejectHead_id" value="{{$isRejectHead_id}}"> --}}

            <div class="tabcontent">
                <h5 class="my-4 text-center"><u>
                    <span class="mm">{{ $thead1 }}</span>
                    <span class="en">{{ $thead1_en }}</span>
                </u></h5>
                <table class="hover cell-border text-center compact" id="myTable">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2"><span class="en">Item Name <br> HS Code</span><span
                                    class="mm">ပစ္စည်းအမျိုးအမည်<br>HS ကုတ်</span></th>
                            <th colspan="3"><span class="en">Proposal</span><span
                                    class="mm">မူလအဆိုပြချက်ပါ</span></th>
                            <th colspan="2"><span class="en">Approved</span><span class="mm">ခွင့်ပြုပြီး</span>
                            </th>
                            <th colspan="2"><span class="en">Returned</span><span
                                    class="mm">ပြန်လည်အပ်နှံပြီး</span></th>
                            <th colspan="2"><span class="en">Appying</span><span class="mm">လျှောက်ထားဆဲ</span>
                            </th>
                            <th colspan="2"><span class="en">Remain</span><span class="mm">လက်ကျန်</span></th>
                            <th colspan="7"><span class="en">Current Apply</span><span
                                    class="mm">ယခုလျှောက်</span></th>
                        </tr>
                        <tr>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit<br>Price</span><span class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span>
                            </th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit<br>Price</span><span class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span>
                            </th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Letter No</span><span class="mm">စာနံပါတ်</span></th>
                            <th><span class="en">Invoice No</span><span class="mm">ကုန်ပို့လွှာ <br> အမှတ်</span>
                            </th>
                            <th><span class="en">Serial No</span><span class="mm">အမှတ်စဉ်</span></th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                            $appliedAmtTotal = 0;
                            $returnedAmtTotal = 0;
                            $applyingAmtTotal = 0;
                            $remainAmt = 0;
                        @endphp
                        @foreach ($machineItems as $val)
                            @php
                                $qty = $val->Qty;
                                $subTotal = $val->TotalPrice;

                                $appliedQty = 0;
                                $appliedAmount = 0;
                                $applyingQty = 0;
                                $applyingAmount = 0;
                                $returnedQty = 0;
                                $returnedAmt = 0;

                                // ခွင့်ပြုပြီး
                                $applied = DB::table('application_detail_machines as ad')
                                    ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                                    ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                    ->where(function ($query) {
                                        $query->where('ah.status_id', 9)->orWhere('ah.reRegisterStatus', 1);
                                    })
                                    ->where('ad.proposal_machine_id', '=', $val->id)
                                    ->where('ad.user_id', Auth::user()->id)
                                    ->groupBy('ad.proposal_machine_id')
                                    ->get();
                                // ပြန်အပ်ပြီး
                                $isReturn = DB::table('application_detail_return_machines as ar')
                                    ->select(DB::raw('SUM(ReturnQty) AS qty, SUM(ReturnAmount) as amount'))
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ah.status_id', 9)
                                    ->where('ar.proposal_machine_id', $val->id)
                                    ->groupBy('ar.proposal_machine_id')
                                    ->get();
                                // လျှောက်ထားဆဲ
                                $applying = DB::table('application_detail_machines as ad')
                                    ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                                    ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                    ->where('ah.status_id', '!=', 9)
                                    ->where('ah.status_id', '!=', 8)
                                    ->where('ad.proposal_machine_id', '=', $val->id)
                                    ->where('ad.user_id', Auth::user()->id)
                                    ->groupBy('ad.proposal_machine_id')
                                    ->get();

                                if ($applied->count() != 0) {
                                    $appliedQty = $applied[0]->qty;
                                    $appliedAmount = $applied[0]->amount;
                                }

                                // check imported qty for registered users
                                // if($val->ImportQty != 0){
                                //   $appliedQty = $appliedQty + $val->ImportQty;
                                //   $appliedAmount = $appliedAmount + $val->ImportAmount;
                                // }

                                if ($isReturn->count() != 0) {
                                    $returnedQty = $isReturn[0]->qty;
                                    $returnedAmt = $isReturn[0]->amount;
                                }

                                if ($applying->count() != 0) {
                                    $applyingQty = $applying[0]->qty;
                                    $applyingAmount = $applying[0]->amount;
                                }

                                // for balance qty and amount
                                $balanceQty = $val->Qty - ($appliedQty + $applyingQty) + $returnedQty;

                                if ($balanceQty == 0) {
                                    $balanceAmt = 0;
                                } else {
                                    $balanceAmt = $val->TotalPrice - ($appliedAmount + $applyingAmount) + $returnedAmt;
                                }

                                // total
                                $total += $subTotal;
                                $appliedAmtTotal += $appliedAmount;
                                $returnedAmtTotal += $returnedAmt;
                                $applyingAmtTotal += $applyingAmount;
                                $remainAmt += $balanceAmt;
                            @endphp

                            {{-- hide completely applied item ($balanceQty is 0) --}}
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $subTotal }} $</td>
                                <td>{{ $appliedQty }}</td>
                                <td>{{ $appliedAmount }} $</td>
                                <td>{{ $returnedQty }}</td>
                                <td>{{ $returnedAmt }} $</td>
                                <td>{{ $applyingQty }}</td>
                                <td>{{ $applyingAmount }} $</td>
                                <td>{{ $balanceQty }}</td>
                                <td>{{ $balanceAmt }} $</td>
                                <td>
                                    <input type="number" class="addQty" id="qty{{ $val->id }}"
                                        name="qty[{{ $val->id }}]" disabled style="width: 120px;" min="0"
                                        max="{{ $balanceQty }}" step="any">
                                </td>
                                <td>
                                    <input type="number" class="addPrice" id="unitPrice{{ $val->id }}"
                                        name="unitPrice[{{ $val->id }}]" disabled style="width: 120px;" min="0"
                                        step="any">
                                </td>
                                <td>
                                    <input type="number" class="addAmt" id="amount{{ $val->id }}"
                                        name="amount[{{ $val->id }}]" disabled style="width: 120px;" min="0"
                                        step="any">
                                </td>
                                <td>
                                    <input type="text" class="letterNo" id="letterNo{{ $val->id }}"
                                        name="letterNo[{{ $val->id }}]" disabled style="width: 120px;"
                                        value="{{ en2mmNumber($val->ApprovedLetterNo) }}">
                                </td>
                                <td>
                                    <input type="text" class="invoiceId" id="invoiceId{{ $val->id }}"
                                        name="invoiceId[{{ $val->id }}]" disabled style="width: 120px;"
                                        step="any">
                                </td>
                                <td>
                                    <input type="text" class="serialNo" id="serialNo{{ $val->id }}"
                                        name="serialNo[{{ $val->id }}]" disabled style="width: 120px;"
                                        step="any">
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
                                                $('#letterNo' + id + '').removeAttr('disabled');
                                                $('#invoiceId' + id + '').removeAttr('disabled');
                                                $('#serialNo' + id + '').removeAttr('disabled');
                                                $('#qty' + id + '').prop('required', true);
                                                $('#unitPrice' + id + '').prop('required', true);
                                                $('#letterNo' + id + '').prop('required', true);
                                                $('#invoiceId' + id + '').prop('required', true);
                                                $('#serialNo' + id + '').prop('required', true);
                                            } else {
                                                $('#qty' + id + '').attr('disabled', 'disabled');
                                                $('#unitPrice' + id + '').attr('disabled', 'disabled');
                                                $('#letterNo' + id + '').attr('disabled', 'disabled');
                                                $('#invoiceId' + id + '').attr('disabled', 'disabled');
                                                $('#serialNo' + id + '').attr('disabled', 'disabled');
                                                $('#qty' + id + '').removeAttr('required');
                                                $('#unitPrice' + id + '').removeAttr('required');
                                                $('#letterNo' + id + '').removeAttr('required');
                                                $('#invoiceId' + id + '').removeAttr('required');
                                                $('#serialNo' + id + '').removeAttr('required');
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
                                            $('.totalImportAmt').val(sumAmt);
                                        });
                                        $('.addPrice').on('input', function() {
                                            var sum = 0;
                                            $('.addAmt').each(function() {
                                                sum += Number($(this).val());
                                            });
                                            $('#totalAllAmt').html(sum);
                                            $('.totalImportAmt').val(sum);
                                        });
                                    });
                                </script>
                            </tr>
                        @endforeach
                    </tbody>
                    <tr>
                    <tr>
                        <td colspan="2" class="text-center">
                            <span class="mm">စုစုပေါင်း</span>
                            <span class="en">Total</span>
                        </td>
                        <td></td>
                        <td></td>
                        <td>{{ $total }} $</td>
                        <td></td>
                        <td>{{ $appliedAmtTotal }} $</td>
                        <td></td>
                        <td>{{ $returnedAmtTotal }} $</td>
                        <td></td>
                        <td>{{ $applyingAmtTotal }} $</td>
                        <td></td>
                        <td>{{ $remainAmt }} $</td>
                        <td colspan="2"></td>
                        <td><span id="totalAllAmt"></span> $</td>
                        <input type="hidden" name="" class="totalImportAmt">
                        <td colspan="3"></td>
                    </tr>
                    </tr>
                </table>
                <h5 class="my-4 text-center"><u>
                    <span class="mm"> {{ $thead2 }}</span>
                    <span class="en">{{ $thead2_en }}</span>
                    </u></h5>
                <table class="hover cell-border text-center compact" id="myTable1">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2"><span class="en">Item Name <br> HS Code</span><span
                                    class="mm">ပစ္စည်းအမျိုးအမည်<br>HS ကုတ်</span></th>
                            <th colspan="3"><span class="en">Proposal</span><span
                                    class="mm">မူလခွင့်ပြု</span></th>
                            <th colspan="2"><span class="en">Imported</span><span
                                    class="mm">ခွင့်ပြုပြီး</span></th>
                            <th colspan="2"><span class="en">Returned</span><span
                                    class="mm">ပြန်လည်အပ်နှံပြီး</span></th>
                            <th colspan="2"><span class="en">Appying</span><span
                                    class="mm">လျှောက်ထားဆဲ</span></th>
                            <th colspan="2"><span class="en">Remain</span><span class="mm">လက်ကျန်</span></th>
                            <th colspan="7"><span class="en">Current Apply</span><span
                                    class="mm">ယခုလျှောက်</span></th>
                        </tr>
                        <tr>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit<br>Price</span><span class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span>
                            </th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit<br>Price</span><span class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span>
                            </th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Letter No</span><span class="mm">စာနံပါတ်</span></th>
                            <th><span class="en">Invoice No</span><span class="mm">ကုန်ပို့လွှာ <br> အမှတ်</span>
                            </th>
                            <th><span class="en">Serial No</span><span class="mm">နံပါတ်စဉ်</span></th>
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
                        @foreach ($buildingItems as $val)
                            @php
                                $qty = $val->Qty;
                                $subTotal = $val->TotalPrice;

                                $appliedQty = 0;
                                $appliedAmount = 0;
                                $returnedQtyTotal = 0;
                                $returnedAmtTotal = 0;
                                $applyingQty = 0;
                                $applyingAmount = 0;
                                $returnedQty = 0;
                                $returnedAmt = 0;
                                // ခွင့်ပြုပြီး
                                $applied = DB::table('application_detail_machines as ad')
                                    ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                                    ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                    ->where(function ($query) {
                                        $query->where('ah.status_id', 9)->orWhere('ah.reRegisterStatus', 1);
                                    })
                                    ->where('ad.proposal_machine_id', '=', $val->id)
                                    ->where('ad.user_id', Auth::user()->id)
                                    ->groupBy('ad.proposal_machine_id')
                                    ->get();
                                // ပြန်အပ်ပြီး
                                $isReturn = DB::table('application_detail_return_machines as ar')
                                    ->select(DB::raw('SUM(ReturnQty) AS qty, SUM(ReturnAmount) as amount'))
                                    ->join('application_heads as ah', 'ah.id', 'ar.applicationHead_id')
                                    ->where('ah.status_id', 9)
                                    ->where('ar.proposal_machine_id', $val->id)
                                    ->groupBy('ar.proposal_machine_id')
                                    ->get();
                                // လျှောက်ထားဆဲ
                                $applying = DB::table('application_detail_machines as ad')
                                    ->select(DB::raw('SUM(ImportQty) AS qty, SUM(ImportAmount) AS amount'))
                                    ->join('application_heads as ah', 'ad.applicationHead_id', '=', 'ah.id')
                                    ->where('ah.status_id', '!=', 9)
                                    ->where('ah.status_id', '!=', 8)
                                    ->where('ad.proposal_machine_id', '=', $val->id)
                                    ->where('ad.user_id', Auth::user()->id)
                                    ->groupBy('ad.proposal_machine_id')
                                    ->get();

                                if ($applied->count() != 0) {
                                    $appliedQty = $applied[0]->qty;
                                    $appliedAmount = $applied[0]->amount;
                                }

                                if ($isReturn->count() != 0) {
                                    $returnedQty = $isReturn[0]->qty;
                                    $returnedAmt = $isReturn[0]->amount;
                                }

                                if ($applying->count() != 0) {
                                    $applyingQty = $applying[0]->qty;
                                    $applyingAmount = $applying[0]->amount;
                                }

                                // for balance qty and amount
                                $balanceQty = $val->Qty - ($appliedQty + $applyingQty) + $returnedQty;

                                if ($balanceQty == 0) {
                                    $balanceAmt = 0;
                                } else {
                                    $balanceAmt = $val->TotalPrice - ($appliedAmount + $applyingAmount) + $returnedAmt;
                                }

                                // total
                                $total += $subTotal;
                                $appliedAmtTotal += $appliedAmount;
                                $returnedAmtTotal += $returnedAmt;
                                $applyingAmtTotal += $applyingAmount;
                                $remainAmt += $balanceAmt;
                            @endphp

                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $subTotal }} $</td>
                                <td>{{ $appliedQty }}</td>
                                <td>{{ $appliedAmount }} $</td>
                                <td>{{ $returnedQty }}</td>
                                <td>{{ $returnedAmt }} $</td>
                                <td>{{ $applyingQty }}</td>
                                <td>{{ $applyingAmount }} $</td>
                                <td>{{ $balanceQty }}</td>
                                <td>{{ $balanceAmt }} $</td>
                                <td>
                                    <input type="number" class="addQtyB" id="qty{{ $val->id }}"
                                        name="qty[{{ $val->id }}]" disabled style="width: 120px;" min="0"
                                        max="{{ $balanceQty }}" step="any">
                                </td>
                                <td>
                                    <input type="number" class="addPriceB" id="unitPrice{{ $val->id }}"
                                        name="unitPrice[{{ $val->id }}]" disabled style="width: 120px;"
                                        min="0" step="any">
                                </td>
                                <td>
                                    <input type="number" class="addAmtB" id="amount{{ $val->id }}"
                                        name="amount[{{ $val->id }}]" disabled style="width: 120px;" min="0"
                                        step="any">
                                </td>
                                <td>
                                    <input type="text" class="letterNo" id="letterNo{{ $val->id }}"
                                        name="letterNo[{{ $val->id }}]" disabled style="width: 120px;"
                                        min="0" step="any" value="{{ en2mmNumber($val->ApprovedLetterNo) }}">
                                </td>
                                <td>
                                    <input type="text" class="invoiceId" id="invoiceId{{ $val->id }}"
                                        name="invoiceId[{{ $val->id }}]" disabled style="width: 120px;"
                                        step="any">
                                </td>
                                <td>
                                    <input type="text" class="serialNo" id="serialNo{{ $val->id }}"
                                        name="serialNo[{{ $val->id }}]" disabled style="width: 120px;"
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
                                                $('#letterNo' + id + '').removeAttr('disabled');
                                                $('#invoiceId' + id + '').removeAttr('disabled');
                                                $('#serialNo' + id + '').removeAttr('disabled');
                                                $('#qty' + id + '').prop('required', true);
                                                $('#unitPrice' + id + '').prop('required', true);
                                                $('#letterNo' + id + '').prop('required', true);
                                                $('#invoiceId' + id + '').prop('required', true);
                                                $('#serialNo' + id + '').prop('required', true);
                                            } else {
                                                $('#qty' + id + '').attr('disabled', 'disabled');
                                                $('#unitPrice' + id + '').attr('disabled', 'disabled');
                                                $('#letterNo' + id + '').attr('disabled', 'disabled');
                                                $('#invoiceId' + id + '').attr('disabled', 'disabled');
                                                $('#serialNo' + id + '').attr('disabled', 'disabled');
                                                $('#qty' + id + '').removeAttr('required');
                                                $('#unitPrice' + id + '').removeAttr('required');
                                                $('#letterNo' + id + '').removeAttr('required');
                                                $('#invoiceId' + id + '').removeAttr('required');
                                                $('#serialNo' + id + '').removeAttr('required');
                                            }
                                        });

                                        // auto calculate total amount
                                        $('#qty' + id + ', #unitPrice' + id + '').on('input', function() {
                                            var qty = parseFloat($('#qty' + id + '').val());
                                            var price = parseFloat($('#unitPrice' + id + '').val());
                                            $('#amount' + id + '').val((qty * price ? qty * price : 0).toFixed(4));

                                        });
                                        // auto sum qty
                                        $('.addQtyB').on('input', function() {
                                            var sum = 0;
                                            var sumAmt = 0;
                                            $('.addQtyB').each(function() {
                                                sum += Number($(this).val());
                                            });
                                            $('#totalAllQtyB').html(sum);

                                            $('.addAmtB').each(function() {
                                                sumAmt += Number($(this).val());
                                            });
                                            $('#totalAllAmtB').html(sumAmt);
                                            $('.totalImportAmtB').val(sumAmt);
                                        });
                                        $('.addPriceB').on('input', function() {
                                            var sum = 0;
                                            $('.addAmtB').each(function() {
                                                sum += Number($(this).val());
                                            });
                                            $('#totalAllAmtB').html(sum);
                                            $('.totalImportAmtB').val(sum);
                                        });
                                    });
                                </script>
                            </tr>
                        @endforeach
                    </tbody>
                    <tr>
                    <tr>
                        <td colspan="2" class="text-center">
                            <span class="mm"> စုစုပေါင်း</span>
                            <span class="en">Total</span>
                        </td>
                        <td></td>
                        <td></td>
                        <td>{{ $total }} $</td>
                        <td></td>
                        <td>{{ $appliedAmtTotal }} $</td>
                        <td></td>
                        <td>{{ $returnedAmtTotal }} $</td>
                        <td></td>
                        <td>{{ $applyingAmtTotal }} $</td>
                        <td></td>
                        <td>{{ $remainAmt }} $</td>
                        <td colspan="2"></td>
                        <td><span id="totalAllAmtB"></span> $</td>
                        <input type="hidden" name="" class="totalImportAmtB">
                        <td colspan="3"></td>
                    </tr>
                    </tr>
                </table>
                <div class="row mt-2">
                    <div class="my-5">

                        <div class="border ms-2 mr-4">
                            @php
                                $i = 0;
                            @endphp
                            <div id="dynamic-attach-area3" class="mt-3 px-2" value="{{ $i }}">
                                <p class="text-danger my-3">
                                    <span class="mm">** မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ တင်သွင်းခွင့်ပြုခဲ့သည့် ရည်ညွှန်းစာ *</span>
                                    <span class="en">** Reference letter approved by the Myanmar Investment Commission *</span>
                                    </p>
                                <div class="row mt-3">
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="permitno">
                                            <span class="mm"> စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span>
                                            <span class="en">Letter number (Enter in Burmese) </span>
                                        </label>
                                        <input required id="permitno" type="text" class="form-control mt-1"
                                            name="permitNo[]">
                                        <small class="text-danger">
                                            <span class="mm">ဥပမာ။</span>
                                            <span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="permitdate">
                                            <span class="mm"> စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span>
                                            <span class="en">Date of issuance of letter number </span>
                                        </label>
                                        <input required id="permitdate" type="date" class="form-control mt-1"
                                            name="permitDate[]">
                                    </div>
                                    <div class="col-md-4 p-6">
                                        <label for="permit">
                                            <span class="mm">MIC အတည်ပြုပေးစာ <span
                                                    class="text-danger">(*.pdf)</span></span>
                                            <span class="en">
                                                MIC Approve Letter <span
                                                    class="text-danger">(*.pdf)</span>
                                            </span>
                                                </label>
                                        <input required id="permit" type="file" class="form-control mt-1" name="permit[]"
                                            accept=".pdf">
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach3()"
                                        id="dynamic-attach-add-more-btn3" class="btn btn-outline-green mb-3">+ Add
                                        More</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ------------------------------------------------------------------------------------------- -->
                    {{-- Dynamic Attachments --}}
                    <div class="mb-5">

                        <div class="border ms-2 mr-4">
                            @php
                                $i = 0;
                            @endphp
                            <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                                <p class="text-danger my-3">
                                    <span class="mm">** ယခုတင်သွင်းရန် တင်ပြထားသည့် ပစ္စည်းအမျိုးအမည်၊ အရေအတွက်၊
                                    တန်ဖိုးများနှင့် ပူးတွဲတင်ပြထားသည့် Invoice ပါ အချက်အလက်များ ကိုက်ညီမှုရှိကြောင်း
                                    ဝန်ခံဂတိပြုပါသည်။</span>
                                    <span class="en">** The type of item submitted for import. quantity I agree that the values ​​and the information in the attached invoice are consistent.</span>
                                </p>
                                <div class="row mt-3">
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="invoiceNo"><span class="en">Invoice No </span><span
                                                class="mm">ကုန်ပို့လွှာအမှတ် </span></label>
                                        <input id="invoiceNo" type="text" class="form-control mt-1"
                                            name="invoiceNo[]" required>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span
                                                class="mm">ကုန်ပို့လွှာရက်စွဲ </span></label>
                                        <input id="invoiceDate" type="date" class="form-control mt-1"
                                            name="invoiceDate[]" required>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="amount"><span class="en">Amount </span><span
                                                class="mm">တင်သွင်းမည့်တန်ဖိုး </span></label>
                                        <input required id="amount" type="number" step="any" min="0"
                                            class="form-control mt-1 invoiceAmt" name="amount[]"
                                            onchange="checkInvoiceAmt()">
                                    </div>
                                </div>
                                <div class="row my-3">
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="termOfPayment"><span class="en">Terms of Payment </span><span
                                                class="mm">ငွေပေးချေမည့်စနစ် </span></label>
                                        <input id="termOfPayment" type="text" class="form-control mt-1"
                                            name="termOfPayment[]" required>
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="invoice"><span class="en">Sale Contract </span><span
                                                class="mm">အရောင်းစာချုပ် </span></label>
                                        <input id="invoice" type="file" class="form-control mt-1"
                                            name="saleContract[]" required accept=".pdf">
                                    </div>
                                    <div class="col-md-4 px-4">
                                        <label class="required" for="invoice"><span class="en">Invoice </span><span
                                                class="mm">ကုန်ပို့လွှာ </span></label>
                                        <input id="invoice" type="file" class="form-control mt-1" name="invoice[]"
                                            required accept=".pdf">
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
                    <div class="border ms-2 mr-4 mt-4">
                        <div class="row my-4 ms-1">
                            <div class="col-6">
                                <label><span class="en">Cover Letter</span><span class="mm">ကုမ္ပဏီတင်ပြစာ</span>
                                    <span class="text-danger">(*.pdf)</span></label>
                                <div class="d-flex">
                                    <input type="file" class="form-control mt-1" accept="application/pdf"
                                        name="coverLetter" required />
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6 p-3">
                                <div id="dynamic-attach-area2" class="px-2">
                                    <label><span class="en">Recommendation Letter</span> <span
                                            class="mm">သက်ဆိုင်ရာအသင်းအဖွဲ့ကော်မတီထောက်ခံစာ</span> <span
                                            class="text-danger">(*.pdf)</span></label>
                                    <div class="d-flex">
                                        <input required type="file" class="form-control mt-1" accept="application/pdf"
                                            name="addatt[]" />
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach2()"
                                        id="dynamic-attach-add-more-btn" class="btn btn-outline-green">+ Add
                                        More</button>
                                </div>
                            </div>
                            <div class="col-md-6 p-3">
                                <div id="dynamic-attach-area4" class="px-2">
                                    <label><span class="en">Other Approve Letter</span><span
                                            class="mm">အခြားခွင့်ပြုစာ</span> <span
                                            class="text-danger">(*.pdf)</span></label>
                                    <div class="d-flex">
                                        <input type="file" class="form-control mt-1" accept="application/pdf"
                                            name="otheratt[]" />

                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-center">
                                    <button type="button" onclick="addDynamicAttach4()"
                                        id="dynamic-attach-add-more-btn4" class="btn btn-outline-green">+ Add
                                        More</button>
                                </div>
                            </div>
                        </div>
                    </div> <!-- Border -->
                </div>
                <div class="d-flex justify-content-end my-4">
                    <button class="btn btn-green me-2" id="btnSubmit">Submit</button>
                    <a href="" class="btn btn-outline-danger" onclick="history.back();">Cancel</a>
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
                "scrollX": true,
                "scrollY": '60vh',
                "scrollCollapse": true,
                "paging": false,
            });
            $('#myTable1').DataTable({
                "scrollX": true,
                "scrollY": '60vh',
                "scrollCollapse": true,
                "paging": false,
            });

            $('#btnSubmit').click(function(event) {
                checkInvoiceAmt();
            });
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
                    <label class="required" for="invoiceNo"><span class="en">Invoice No</span><span class="mm">ကုန်ပို့လွှာအမှတ်</span></label>
                    <input id="invoiceNo" type="text" class="form-control mt-1" name="invoiceNo[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="invoiceDate"><span class="en">Invoice Date </span><span class="mm">ကုန်ပို့လွှာရက်စွဲ </span></label>
                    <input id="invoiceDate" type="date" class="form-control mt-1" name="invoiceDate[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="amount"><span class="en">Amount </span><span class="mm">တင်သွင်းမည့်တန်ဖိုး </span></label>
                    <input id="amount" required type="number" step="any" min="0" class="form-control mt-1 invoiceAmt" name="amount[]" onchange="checkInvoiceAmt()">
                  </div>
              </div>

              <div class="row my-3">
                  <div class="col-md-4 px-4">
                    <label class="required" for="termOfPayment"><span class="en">Terms of Payment </span><span class="mm">ငွေပေးချေမည့်စနစ် </span></label>
                    <input id="termOfPayment" type="text" class="form-control mt-1" name="termOfPayment[]" required>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="invoice"><span class="en">Sale Contract </span><span class="mm">အရောင်းစာချုပ် </span></label>
                    <input id="invoice" type="file" class="form-control mt-1" name="saleContract[]" required accept=".pdf">
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="invoice"><span class="en">Invoice </span><span class="mm">ကုန်ပို့လွှာ </span></label>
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
        // Dynamic Attachment Form 1
        var i = 0;
        const dynamicAttachArea3 = document.getElementById("dynamic-attach-area3");
        const dynamicAttachAddMoreBtn3 = document.getElementById("dynamic-attach-add-more-btn3");

        function addDynamicAttach3() {
            dynamicAttachArea3.insertAdjacentHTML("beforeend",
                `

    <div class="mt-3" id='dynamic-attach-input-${i}'>
    <hr>

              <div class="row mt-3">
                  <div class="col-md-4 px-4">
                    <label class="required" for="permitno"><span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span><span class="en">Letter number (Enter in Burmese) </span></label>
                    <input required id="permitno" type="text" class="form-control mt-1" name="permitNo[]" >
                    <small class="text-danger"><span class="mm">ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="permitdate"><span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span><span class="en">Date of issuance of letter number </span></label>
                    <input required id="permitdate" type="date" class="form-control mt-1" name="permitDate[]">
                  </div>
                  <div class="col-md-4 p-6">
                    <label for="permit"><span class="mm">MIC အတည်ပြုပေးစာ </span><span class="en">MIC Approve Letter </span><span class="text-danger">(*.pdf)</span></label>
                    <input required id="permit" type="file" class="form-control mt-1" name="permit[]"  accept=".pdf" >
                  </div>
              </div>

               <div class="my-3 d-flex justify-content-center">
               <button type='button' onclick="deleteDyanmicAttach3('dynamic-attach-input-${i}')" class="ms-2 btn btn-danger mb-3" style="text-align:center;">Delete</button>
              </div>
        </div>
    `);
            i++;
            dynamicAttachAddMoreBtn3.scrollIntoView();
        }

        function deleteDyanmicAttach3(id) {
            dynamicAttachArea3.removeChild(document.getElementById(id));
        }
    </script>
    <script type="text/javascript">
        function checkInvoiceAmt() {
            var invoiceAmt = 0;
            var val1 = 0;
            var val2 = 0;
            if ($('.totalImportAmt').val()) {
                val1 = parseFloat($('.totalImportAmt').val());
            }
            if ($('.totalImportAmtB').val()) {
                val2 = parseFloat($('.totalImportAmtB').val());
            }
            var importVal = val1 + val2;
            $(".invoiceAmt").each(function(index) {
                invoiceAmt += parseFloat($(this).val());
            });
            console.log(val1);
            console.log(val2);
            console.log(invoiceAmt);
            console.log(importVal);
            if (invoiceAmt != importVal) {
                $('#btnSubmit').attr('disabled', 'disabled');
                alert('Invoice ပါ တန်ဖိုးနှင့် ယခုတင်သွင်းမည့်တန်ဖိုးမှာ ကွဲလွဲနေပါသည်။');
            } else {
                $('#btnSubmit').removeAttr('disabled');
            }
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
        <input required type="file" class="form-control" accept="application/pdf" name="addatt[]" />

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
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
    <!-- ----------------------------------------------------------------------------------------------------------------------- -->
@endsection

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
