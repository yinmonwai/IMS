@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
            width: 85%;
            margin: auto;
        }
    </style>

    <div id="NoteSheet" class="tabcontent mb-5">

        <div class="container mt-3">
            <div class="row">
                <div class="col-md-10">

                </div>

                <div class="col-md-2">
                    <p>
                        ရက်စွဲ : <span id="date1"></span>
                    </p>
                </div>

                <input type="text" hidden id="date_sourceID" value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                <script>
                    $(document).ready(function() {
                        var dd = document.getElementById("date_sourceID").value;
                        document.getElementById("date1").innerHTML = uniConvert(dd);
                    });
                </script>
            </div>

            <div class="row mt-3">
                <div class="col-md-2">
                    <p>အကြောင်းအရာ ။</p>
                </div>
                <div class="col-md-10">
                    <span style="line-height:200%;">
                        <strong>{{ $application_head->profile->CompanyName }} ၏ {{ $application_head->subject }} </strong>
                    </span>
                </div>
            </div>
            <div class="row my-3">
                @if ($investmentCapital->check_machine_increase == 1)
                    <div class="col-md-12">
                        <span style="line-height:200%;" class="text-danger">
                            *မတည်ငွေရင်း တိုးချဲ့ခြင်းကြောင့် စက်ကိရိယာများပါတိုးမြှင့်တင်သွင်းလိုပါသည်။
                        </span>
                    </div>
                @endif
                @if ($investmentCapital->check_loan_increase == 1)
                    <div class="col-md-12">
                        <span style="line-height:200%;" class="text-danger">
                            *မတည်ငွေရင်း တိုးချဲ့ခြင်းကြောင့် ချေးငွေတိုးမြှင့်လိုပါသည်။
                    </div>
                @endif
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label>ပြင်ဆင်သည့်အကြောင်းအရာ</label>
                </div>

            </div>

            <div class="row mt-3 ">
                <table class="table table-bordered table-responsive text-center" id="TableHeader">
                    <thead>
                        <tr>
                            <th></th>
                            <th>မူလထည့်ဝင်မှုပမာဏ</th>
                            @if ($investmentCapital->amend_type == 'increase')
                                <th>တိုးမြှင့်သည့်ပမာဏ</th>
                            @else
                                <th>လျှော့ချသည့်ပမာဏ </th>
                            @endif
                            <th>စုစုပေါင်းထည့်ဝင်မှု</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>USD</td>
                            <td>{{ $investmentCapitalHistory->ApproveInvestAmountUSD }}</td>
                            <td>{{ $investmentCapital->investAmountUSD }}</td>
                            @if ($investmentCapital->amend_type == 'increase')
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountUSD + $investmentCapital->investAmountUSD }}
                                </td>
                            @else
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountUSD - $investmentCapital->investAmountUSD }}
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>MMK</td>
                            <td>{{ $investmentCapitalHistory->ApproveInvestAmountMMK }}</td>
                            <td>{{ $investmentCapital->investAmountMMK }}</td>
                            @if ($investmentCapital->amend_type == 'increase')
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountMMK + $investmentCapital->investAmountMMK }}
                                </td>
                            @else
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountMMK - $investmentCapital->investAmountMMK }}
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>Total Amount {{ $investmentCapital->currency_id == 1 ? '(In USD)' : '(In MMK)' }}</td>
                            <td>{{ $investmentCapitalHistory->TotalApproveAmount }}</td>
                            <td>{{ $investmentCapital->TotalApproveAmount }}</td>
                            @if ($investmentCapital->amend_type == 'increase')
                                <td>{{ $investmentCapitalHistory->TotalApproveAmount + $investmentCapital->TotalApproveAmount }}
                                </td>
                            @else
                                <td>{{ $investmentCapitalHistory->TotalApproveAmount - $investmentCapital->TotalApproveAmount }}
                                </td>
                            @endif
                        </tr>
                    </tbody>
                </table>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <span class="mm">ငွေလဲလှယ်နှုန်းထား </span><span class="eng">Exchange Rate</span> -
                        {{ $investmentCapital->ExchangeRate }}
                    </div>
                </div>
                <h6> <b> <span class="mm">ခွင့်ပြုမိန့်ပါငွေသားရင်းနှီးမြှုပ်နှံမှုပမာဏ</span> <span
                            class="eng">Investment Amount as approved by MIC </span> </b> </h6>
                <table class="table table-bordered text-center mt-3 ">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 20%">
                                <span class="mm">အမျိုးအစား</span> <span class="eng">Categories</span>
                            </th>
                            <th rowspan="1" colspan="3" style="width: 40%">
                                <span class="mm">မူလထည့်ဝင်မှုပုံစံ</span> <span class="eng">Original Investment
                                    Plan</span>
                            </th>
                            <th rowspan="1" colspan="3" style="width: 40%">
                                <span class="mm">တိုးမြှင့်/လျော့ချလိုသည့်ပုံစံ</span> <span class="eng">Investment
                                    Plan to be Change</span>
                            </th>

                        </tr>
                        <tr>
                            <th colspan="1">
                                <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="eng">Total Amount in MMK
                                </span>
                            </th>
                            <th colspan="1">
                                <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ</span> <span class="eng">Total Amount in
                                    USD</span>
                            </th>
                            <th colspan="1">
                                <span class="mm">စုစုပေါင်းပမာဏ
                                    {{ $investmentCapital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span> <span
                                    class="eng">Total Amount
                                    {{ $investmentCapital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                            </th>
                            <th colspan="1">
                                <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="eng">Total Amount in
                                    Myanmar</span>
                            </th>
                            <th colspan="1">
                                <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ </span> <span class="eng">Total Amount in
                                    Myanmar</span>
                            </th>
                            <th colspan="1">
                                <span class="mm">စုစုပေါင်းပမာဏ
                                    {{ $investmentCapital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span> <span
                                    class="eng">Total Amount
                                    {{ $investmentCapital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <td> <span class="mm">ငွေသား </span> <span class="eng">Cash and Equivalents</span> </td>
                            <td>{{ $investmentCapitalHistory->cashMMK }}</td>
                            <td>{{ $investmentCapitalHistory->cashUSD }}</td>
                            <td>{{ $investmentCapitalHistory->cashTotal }}</td>
                            <td>{{ $investmentCapital->cashMMK }}</td>
                            <td>{{ $investmentCapital->cashUSD }}</td>
                            <td>{{ $investmentCapital->cashTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span class="eng">
                                    Machinery and Equipment</span></td>
                            <td>{{ $investmentCapitalHistory->machineMMK }}</td>
                            <td>{{ $investmentCapitalHistory->machineUSD }}</td>
                            <td>{{ $investmentCapitalHistory->machineTotal }}</td>
                            <td>{{ $investmentCapital->machineMMK }}</td>
                            <td>{{ $investmentCapital->machineMMK }}</td>
                            <td>{{ $investmentCapital->machineTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="eng"> Raw Materials</span>
                            </td>
                            <td>{{ $investmentCapitalHistory->rawMMK }}</td>
                            <td>{{ $investmentCapitalHistory->rawUSD }}</td>
                            <td>{{ $investmentCapitalHistory->rawTotal }}</td>
                            <td>{{ $investmentCapital->rawMMK }}</td>
                            <td>{{ $investmentCapital->rawUSD }}</td>
                            <td>{{ $investmentCapital->rawTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span class="eng">Construction
                                    Materials</span> </td>
                            <td>{{ $investmentCapitalHistory->constructionMMK }}</td>
                            <td>{{ $investmentCapitalHistory->constructionUSD }}</td>
                            <td>{{ $investmentCapitalHistory->constructionTotal }}</td>
                            <td>{{ $investmentCapital->constructionMMK }}</td>
                            <td>{{ $investmentCapital->constructionUSD }}</td>
                            <td>{{ $investmentCapital->constructionTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="eng">Vehicles</span> </td>
                            <td>{{ $investmentCapitalHistory->vehicleMMK }}</td>
                            <td>{{ $investmentCapitalHistory->vehicleUSD }}</td>
                            <td>{{ $investmentCapitalHistory->vehicleTotal }}</td>
                            <td>{{ $investmentCapital->vehicleMMK }}</td>
                            <td>{{ $investmentCapital->vehicleUSD }}</td>
                            <td>{{ $investmentCapital->vehicleTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span> <span
                                    class="eng">Land and Building</span></td>
                            <td>{{ $investmentCapitalHistory->buildingMMK }}</td>
                            <td>{{ $investmentCapitalHistory->buildingUSD }}</td>
                            <td>{{ $investmentCapitalHistory->buildingTotal }}</td>
                            <td>{{ $investmentCapital->buildingMMK }}</td>
                            <td>{{ $investmentCapital->buildingUSD }}</td>
                            <td>{{ $investmentCapital->buildingTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> <span
                                    class="eng">Furniture and Fixtures</span> </td>
                            <td>{{ $investmentCapitalHistory->furnitureMMK }}</td>
                            <td>{{ $investmentCapitalHistory->furnitureUSD }}</td>
                            <td>{{ $investmentCapitalHistory->furnitureTotal }}</td>
                            <td>{{ $investmentCapital->furnitureMMK }}</td>
                            <td>{{ $investmentCapital->furnitureUSD }}</td>
                            <td>{{ $investmentCapital->furnitureTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                    မူပိုင်ခွင့်
                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span class="eng">Itellectual
                                    property rights under any laws</span> </td>
                            <td>{{ $investmentCapitalHistory->intellectualUSD }}</td>
                            <td>{{ $investmentCapitalHistory->intellectualMMK }}</td>
                            <td>{{ $investmentCapitalHistory->intellectualTotal }}</td>
                            <td>{{ $investmentCapital->intellectualMMK }}</td>
                            <td>{{ $investmentCapital->intellectualUSD }}</td>
                            <td>{{ $investmentCapital->intellectualTotal }}</td>
                        </tr>
                        @php
                            $otherCapitalHistoryTotalMMK = 0;
                            $otherCapitalHistoryTotalUSD = 0;
                            $otherCapitalHistoryTotal = 0;
                            $otherCapitalTotalMMK = 0;
                            $otherCapitalTotalUSD = 0;
                            $otherCapitalTotal = 0;
                        @endphp
                        @foreach ($otherCapitalHistory as $otherCapHistory)
                            @foreach ($otherCapital as $otherCap)
                                @if ($otherCapHistory->other_proposal_capital_id === $otherCap->other_proposal_capital_id)
                                    <tr>
                                        <td>{{ $otherCapHistory->other_capital->description }} </td>
                                        <td>{{ $otherCapHistory->otherMMK }}</td>
                                        <td>{{ $otherCapHistory->otherUSD }}</td>
                                        <td>{{ $otherCapHistory->otherTotal }}</td>
                                        <td>{{ $otherCap->otherMMK }}</td>
                                        <td>{{ $otherCap->otherUSD }}</td>
                                        <td>{{ $otherCap->otherTotal }}</td>
                                    </tr>
                                    @php
                                        $otherCapitalHistoryTotalMMK += $otherCapHistory->otherMMK;
                                        $otherCapitalHistoryTotalUSD += $otherCapHistory->otherUSD;
                                        $otherCapitalHistoryTotal += $otherCapHistory->otherTotal;
                                        $otherCapitalTotalMMK += $otherCap->otherMMK;
                                        $otherCapitalTotalUSD += $otherCap->otherUSD;
                                        $otherCapitalTotal += $otherCap->otherTotal;
                                    @endphp
                                @endif
                            @endforeach
                        @endforeach
                        @foreach ($otherCapital as $otherCap)
                            @if ($otherCap->description)
                                <tr>
                                    <td>{{ $otherCap->description }} </td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>{{ $otherCap->otherMMK }}</td>
                                    <td>{{ $otherCap->otherUSD }}</td>
                                    <td>{{ $otherCap->otherTotal }}</td>
                                </tr>
                                @php
                                    $otherCapitalTotalMMK += $otherCap->otherMMK;
                                    $otherCapitalTotalUSD += $otherCap->otherUSD;
                                    $otherCapitalTotal += $otherCap->otherTotal;
                                @endphp
                            @endif
                        @endforeach
                        @php
                            $totalApproveMMK = $investmentCapitalHistory->cashMMK + $investmentCapitalHistory->machineMMK + $investmentCapitalHistory->rawMMK + $investmentCapitalHistory->constructionMMK + $investmentCapitalHistory->vehicleMMK + $investmentCapitalHistory->buildingMMK + $investmentCapitalHistory->furnitureMMK + $investmentCapitalHistory->intellectualMMK + $otherCapitalHistoryTotalMMK;
                            $totalApproveUSD = $investmentCapitalHistory->cashUSD + $investmentCapitalHistory->machineUSD + $investmentCapitalHistory->rawUSD + $investmentCapitalHistory->constructionUSD + $investmentCapitalHistory->vehicleUSD + $investmentCapitalHistory->buildingUSD + $investmentCapitalHistory->furnitureUSD + $investmentCapitalHistory->intellectualUSD + $otherCapitalHistoryTotalUSD;
                            $totalApprove = $investmentCapitalHistory->cashTotal + $investmentCapitalHistory->machineTotal + $investmentCapitalHistory->rawTotal + $investmentCapitalHistory->constructionTotal + $investmentCapitalHistory->vehicleTotal + $investmentCapitalHistory->buildingTotal + $investmentCapitalHistory->furnitureTotal + $investmentCapitalHistory->intellectualTotal + $otherCapitalHistoryTotal;
                            
                            $totalMMK = $investmentCapital->cashMMK + $investmentCapital->machineMMK + $investmentCapital->rawMMK + $investmentCapital->constructionMMK + $investmentCapital->vehicleMMK + $investmentCapital->buildingMMK + $investmentCapital->furnitureMMK + $investmentCapital->intellectualMMK + $otherCapitalTotalMMK;
                            $totalUSD = $investmentCapital->cashUSD + $investmentCapital->machineUSD + $investmentCapital->rawUSD + $investmentCapital->constructionUSD + $investmentCapital->vehicleUSD + $investmentCapital->buildingUSD + $investmentCapital->furnitureUSD + $investmentCapital->intellectualUSD + $otherCapitalTotalUSD;
                            $total = $investmentCapital->cashTotal + $investmentCapital->machineTotal + $investmentCapital->rawTotal + $investmentCapital->constructionTotal + $investmentCapital->vehicleTotal + $investmentCapital->buildingTotal + $investmentCapital->furnitureTotal + $investmentCapital->intellectualTotal + $otherCapitalTotal;
                        @endphp
                        <tr>

                            <td> <b><span class="mm">စုစုပေါင်း </span> <span class="eng">Total</span></b></td>
                            <td> <b> {{ $totalApproveMMK }}</b></td>
                            <td> <b> {{ $totalApproveUSD }}</b></td>
                            <td><b>{{ $totalApprove }}</b></td>
                            <td> <b> {{ $totalMMK }}</b></td>
                            <td> <b> {{ $totalUSD }}</b></td>
                            <td><b>{{ $total }}</b></td>
                        </tr>
                    </tbody>
                </table>
                <div class="mx-2">
                    <h4 class="mb-4">Attachments</h4>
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
                <div class="col-md-6" style="align">
                    @if ($application_head->status_id == 11)
                        <a href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success">Make A
                            Payment</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
