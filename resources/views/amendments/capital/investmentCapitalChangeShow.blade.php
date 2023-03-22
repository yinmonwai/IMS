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
                        <span class="mm">ရက်စွဲ : {{formatDateMM(now())}}</span>
                        <span class="en">Date : {{formatDateEN(now())}}</span>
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
                    <p>
                        <span class="mm">အကြောင်းအရာ ။</span>
                        <span class="en">Content -</span>
                    </p>
                </div>
                <div class="col-md-10">
                    <span style="line-height:200%;">
                        <strong>
                            <span class="mm">{{ $application_head->profile->CompanyName }} ၏ {{ $application_head->subject }}</span>
                                @if ($application_head->subject == 'နိုင်ငံခြားမတည်ငွေရင်းပမာဏတိုးမြှင့်ခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ')
                                    <span class="en">{{ $application_head->profile->CompanyName }}'s proposal to increase the amount of foreign capital</span>
                                @else
                                    <span class="en">{{ $application_head->profile->CompanyName }}'s proposal to reduce the amount of foreign capital</span>
                                @endif
                        </strong>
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
                    <label>
                        <span class="mm">ပြင်ဆင်သည့်အကြောင်းအရာ</span>
                        <span class="en">Amended Information</span>
                    </label>
                </div>

            </div>

            <div class="row mt-3 ">
                <table class="table table-bordered table-responsive text-center" id="TableHeader">
                    <thead>
                        <tr>
                            <th>
                                <span class="en">Information</span>
                                <span class="mm">အကြောင်းအရာ</span>
                            </th>
                            <th>
                                <span class="en">Foreign Capital Amount (In Million)</span>
                                <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းပမာဏ (သန်း)</span>

                            </th>
                            <th>
                                <span class="mm">ပြည်တွင်းမတည်ငွေရင်းပမာဏ (သန်း)</span>
                                <span class="en">Local Capital Amount (In Million)</span>
                            </th>
                            <th>
                                <span class="en">Exchange Rate</span>
                                <span class="mm">ငွေလဲလှယ်နှုန်းထား</span>
                            </th>
                            <th>
                                <span class="en">Total Investment Amount (In Million)</span>
                                <span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ (သန်း)</span>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="mm">မူလထည့်ဝင်မှုပမာဏ</span>
                                <span class="en">Original contribution amount</span></td>
                            <td>{{ $investmentCapitalHistory->ApproveInvestAmountUSD . ' USD' }} </td>
                            <td>{{  $investmentCapitalHistory->ApproveInvestAmountMMK . ' MMK' }} </td>
                            <td>{{$investmentCapitalHistory->ExchangeRate}}</td>
                            <td>{{$investmentCapitalHistory->TotalApproveAmount }} {{ $investmentCapitalHistory->currency->type}}</td>
                        </tr>
                        <tr>
                            @if ($investmentCapital->amend_type == 'increase')
                                <td>
                                    <span class="mm">တိုးမြှင့်သည့်ပမာဏ</span>
                                    <span class="en">Amount of increase</span>
                                </td>
                            @else
                                <td>
                                    <span class="mm">လျှော့ချသည့်ပမာဏ</span>
                                    <span class="en">Amount of decrease</span>
                                </td>
                            @endif
                            <td>{{ $investmentCapital->investAmountUSD . ' USD' }}</td>
                            <td>{{ $investmentCapital->investAmountMMK. ' MMK' }}</td>
                            <td>{{ $investmentCapital->ExchangeRate }}</td>
                            <td>{{ $investmentCapital->TotalApproveAmount }} {{ $investmentCapital->currency->type }}</td>
                        </tr>
                        <tr>
                            <td>
                                <span class="en">Total Amount</span>
                                <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                            </td>
                            @if ($investmentCapital->amend_type == 'increase')
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountUSD + $investmentCapital->investAmountUSD. ' USD' }}
                                </td>
                            @else
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountUSD - $investmentCapital->investAmountUSD. ' USD' }}
                                </td>
                            @endif
                            @if ($investmentCapital->amend_type == 'increase')
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountMMK + $investmentCapital->investAmountMMK . ' MMK' }}
                                </td>
                            @else
                                <td>{{ $investmentCapitalHistory->ApproveInvestAmountMMK - $investmentCapital->investAmountMMK . ' MMK' }}
                                </td>
                            @endif
                            <td> - </td>
                            @if ($investmentCapital->amend_type == 'increase')
                                <td>{{ $investmentCapitalHistory->TotalApproveAmount + $investmentCapital->TotalApproveAmount }} {{ $investmentCapital->currency->type }}
                                </td>
                            @else
                                <td>{{ $investmentCapitalHistory->TotalApproveAmount - $investmentCapital->TotalApproveAmount }} {{ $investmentCapital->currency->type }}
                                </td>
                            @endif
                        </tr>
                    </tbody>
                </table>
                <h6> <b> <span class="mm">ခွင့်ပြုမိန့်ပါငွေသားရင်းနှီးမြှုပ်နှံမှုပမာဏ</span> <span
                            class="en">Investment Amount as approved by MIC </span> </b> </h6>
                <table class="table table-bordered text-center mt-3 ">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 20%">
                                <span class="mm">အမျိုးအစား</span> <span class="en">Categories</span>
                            </th>
                            <th rowspan="1" colspan="2" style="width: 40%">
                                <span class="mm">မူလထည့်ဝင်မှုပုံစံ</span> <span class="en">Original Investment
                                    Plan</span>
                            </th>
                            <th rowspan="1" colspan="2" style="width: 40%">
                                <span class="mm">တိုးမြှင့်/လျော့ချလိုသည့်ပုံစံ</span> <span class="en">Investment
                                    Plan to be Change</span>
                            </th>

                        </tr>
                        <tr>
                            <th colspan="1">
                                <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="en">Total Amount in MMK
                                </span>
                            </th>
                            <th colspan="1">
                                <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ</span> <span class="en">Total Amount in
                                    USD</span>
                            </th>
                            <th colspan="1">
                                <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="en">Total Amount in
                                    Myanmar</span>
                            </th>
                            <th colspan="1">
                                <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ </span> <span class="en">Total Amount in
                                    Myanmar</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <td> <span class="mm">ငွေသား </span> <span class="en">Cash and Equivalents</span> </td>
                            <td>{{ $investmentCapitalHistory->cashMMK }}</td>
                            <td>{{ $investmentCapitalHistory->cashUSD }}</td>
                            <td>{{ $investmentCapital->cashMMK }}</td>
                            <td>{{ $investmentCapital->cashUSD }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span class="en">
                                    Machinery and Equipment</span></td>
                            <td>{{ $investmentCapitalHistory->machineMMK }}</td>
                            <td>{{ $investmentCapitalHistory->machineUSD }}</td>
                            <td>{{ $investmentCapital->machineMMK }}</td>
                            <td>{{ $investmentCapital->machineMMK }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="en"> Raw Materials</span>
                            </td>
                            <td>{{ $investmentCapitalHistory->rawMMK }}</td>
                            <td>{{ $investmentCapitalHistory->rawUSD }}</td>
                            <td>{{ $investmentCapital->rawMMK }}</td>
                            <td>{{ $investmentCapital->rawUSD }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span class="en">Construction
                                    Materials</span> </td>
                            <td>{{ $investmentCapitalHistory->constructionMMK }}</td>
                            <td>{{ $investmentCapitalHistory->constructionUSD }}</td>
                            <td>{{ $investmentCapital->constructionMMK }}</td>
                            <td>{{ $investmentCapital->constructionUSD }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="en">Vehicles</span> </td>
                            <td>{{ $investmentCapitalHistory->vehicleMMK }}</td>
                            <td>{{ $investmentCapitalHistory->vehicleUSD }}</td>
                            <td>{{ $investmentCapital->vehicleMMK }}</td>
                            <td>{{ $investmentCapital->vehicleUSD }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span> <span
                                    class="en">Land and Building</span></td>
                            <td>{{ $investmentCapitalHistory->buildingMMK }}</td>
                            <td>{{ $investmentCapitalHistory->buildingUSD }}</td>
                            <td>{{ $investmentCapital->buildingMMK }}</td>
                            <td>{{ $investmentCapital->buildingUSD }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> <span
                                    class="en">Furniture and Fixtures</span> </td>
                            <td>{{ $investmentCapitalHistory->furnitureMMK }}</td>
                            <td>{{ $investmentCapitalHistory->furnitureUSD }}</td>
                            <td>{{ $investmentCapital->furnitureMMK }}</td>
                            <td>{{ $investmentCapital->furnitureUSD }}</td>
                        </tr>
                        <tr>
                            <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                    မူပိုင်ခွင့်
                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span class="en">Itellectual
                                    property rights under any laws</span> </td>
                            <td>{{ $investmentCapitalHistory->intellectualUSD }}</td>
                            <td>{{ $investmentCapitalHistory->intellectualMMK }}</td>
                            <td>{{ $investmentCapital->intellectualMMK }}</td>
                            <td>{{ $investmentCapital->intellectualUSD }}</td>
                        </tr>
                        @foreach ($otherCapitalHistory as $otherCapHistory)
                            @foreach ($otherCapital as $otherCap)
                                @if ($otherCapHistory->other_proposal_capital_id === $otherCap->other_proposal_capital_id)
                                    <tr>
                                        <td>{{ $otherCapHistory->other_capital->description }} </td>
                                        <td>{{ $otherCapHistory->otherMMK }}</td>
                                        <td>{{ $otherCapHistory->otherUSD }}</td>
                                        <td>{{ $otherCap->otherMMK }}</td>
                                        <td>{{ $otherCap->otherUSD }}</td>
                                    </tr>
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
                                </tr>
                            @endif
                        @endforeach
                        <tr>

                            <td> <b><span class="mm">စုစုပေါင်း </span> <span class="en">Total</span></b></td>
                            <td> <b> {{ $investmentCapitalHistory->totalMMK }}</b></td>
                            <td> <b> {{ $investmentCapitalHistory->totalUSD }}</b></td>
                            <td> <b> {{ $investmentCapital->totalMMK }}</b></td>
                            <td> <b> {{ $investmentCapital->totalUSD }}</b></td>
                        </tr>
                    </tbody>
                </table>
                <div class="mx-2">
                    <h4 class="mb-4">
                        <span class="mm">ဖိုင်တွဲများ</span>
                        <span class="en">Attachments</span>
                    </h4>
                    @foreach ($attaches as $attach)
                        <div class="row">
                            <div class="col">
                                <p>
                                    <span class="en">{{ $attach->attach_description->name }}</span>
                                    <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                </p>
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
                <div class="mb-2">
                    <a href="{{url()->previous()}}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
