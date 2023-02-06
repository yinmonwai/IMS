@php
    $isSaleRatio = Request::route()->getName() === 'showSaleRatioAmend';
@endphp

@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>

    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
        }

        .button1 {
            background-color: blue;
            color: white;
        }

        .button2 {
            background-color: green;
            color: white;
        }

        .button3 {
            background-color: purple;
            color: white;
        }

        .deletebutton {
            width: 100px;
            background-color: red;
            color: white;
            border: none;
            margin-bottom: 5px;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        @if ($application_head->status_id == 11 || $application_head->status_id == 12)
            <div id="NoteSheet" class="tabcontent mb-5">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3 col-sm-2">
                            <img src="{{ asset('images/MIC-Logo.png') }}" height="170">
                        </div>
                        <div class="col-md-6 text-center col-sm-7 mt-5" style="font-size:18px;">
                            <p class="headfont">{{ $micInfo->government }}</p>
                            <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                            <p class="headfont">{{ $micInfo->address }}</p>
                        </div>
                    </div>
                    <input type="text" hidden id="approveLetterNo" value="{{ $letter_head }}" />
                    <input type="text" hidden id="approveLetterNo_sourceID"
                        value="{{ $application_head->ApprovedLetterNo }}" />

                    <input type="text" hidden id="approveDate_Y"
                        value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
                    <input type="text" hidden id="approveDate_M"
                        value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
                    <input type="text" hidden id="approveDate_D"
                        value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" />

                    <input type="text" hidden id="permit_Y"
                        value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
                    <input type="text" hidden id="permit_M"
                        value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
                    <input type="text" hidden id="permit_D"
                        value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" />


                    <input type="text" hidden id="final_Y"
                        value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('Y') }}" />
                    <input type="text" hidden id="final_M"
                        value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('m') }}" />
                    <input type="text" hidden id="final_D"
                        value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('d') }}" />

                    <input type="text" hidden id="constructionStartDate_Y"
                        value="{{ \Carbon\Carbon::parse($dateFrom->construction_date_from)->format('Y') }}" />
                    <input type="text" hidden id="constructionStartDate_M"
                        value="{{ \Carbon\Carbon::parse($dateFrom->construction_date_from)->format('m') }}" />
                    <input type="text" hidden id="constructionStartDate_D"
                        value="{{ \Carbon\Carbon::parse($dateFrom->construction_date_from)->format('d') }}" />

                    <input type="text" hidden id="constructionEndDate_Y"
                        value="{{ \Carbon\Carbon::parse($dateTo->construction_date_to)->format('Y') }}" />
                    <input type="text" hidden id="constructionEndDate_M"
                        value="{{ \Carbon\Carbon::parse($dateTo->construction_date_to)->format('m') }}" />
                    <input type="text" hidden id="constructionEndDate_D"
                        value="{{ \Carbon\Carbon::parse($dateTo->construction_date_to)->format('d') }}" />
                    @php
                        $year = 0;
                        $month = 0;
                        $day = 0;
                        foreach ($constructionPeriodAdmin as $result) {
                            $year += $result->ConstructionYear;
                            $month += $result->ConstructionMonth;
                            $day += $result->ConstructionDay;
                        }
                        if ($month > 12) {
                            $month = $month - 12;
                            $year = $year + 1;
                        } elseif ($month == 12) {
                            $year = $year + 1;
                        }
                    @endphp
                    <input type="text" hidden id="year" value="{{ $year }}" />
                    <input type="text" hidden id="month" value="{{ $month }}" />
                    <input type="text" hidden id="day" value="{{ $day }}" />

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p>တယ်လီဖုန်း&nbsp;- {{ $micInfo->phone }}</p>
                        </div>
                        <div class="col-md-6" style="text-align: right;">
                            <!-- <p style="margin-right:50px;" id="ApproveLetterNo"></p> -->
                            <p>စာအမှတ်၊ <span id="ApproveLetterNo"></span></p>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p>ဖက်(စ်)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- {{ $micInfo->fax }}</p>
                        </div>
                        <div class="col-md-6" style="text-align: right;">
                            <p>ရက်စွဲ၊ <span id="ApproveDate"></span></p>
                        </div>
                    </div>

                    <br>
                    <p>သို့</p>
                    <p style="margin-left:73px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                    <p style="margin-left:73px;">{{ $profile->CompanyName }}</p>

                    <div class="row">
                        <!-- <div class="col" style="width: 100px;">
                        </div> -->
                        <div class="col-md-12">
                            <p style="display:inline-block;">အကြောင်းအရာ။</p>
                            <p style="display:inline-block;margin-left:35px;"><b>{{ $application_head->subject }}</b></p>
                        </div>
                    </div>

                    <div class="row">
                        <!-- <div class="col-md-2">
                        </div> -->
                        <div class="col-md-12">
                            <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>

                            <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                                ရက်စွဲပါစာ {{ $application_head->ReferenceID }}</p>
                        </div>
                    </div>

                    <p style="display: inline-block;">၁။</p>
                    <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ
                            အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>

                    <div class="row" style="margin-left: 28px;">
                        <div class="col-md-3">
                            <p style="margin-left:24px;">(က) ကုမ္ပဏီအမည်</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->CompanyName }} </p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:24px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့်
                                <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ် နှင့် ရက်စွဲ
                            </p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->PermitNo }} <span id="PermitDate"></span></p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:24px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->InvestmentType }}</p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:24px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->LocalAddress }}</p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:24px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->status_id == 11 || $application_head->status_id == 12 ? $application_head->business_activity->nameMM : '' }}
                            </p>
                        </div>
                    </div>
                    <br>

                    <p style="display: inline;">၂၊၊</p>
                    <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့်
                            တင်ပြလာခြင်း ကိစ္စနှင့်စပ်လျဉ်း၍ မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဥပဒေ
                            @if ($constructionPeriodAdmin->count() == 2)
                                @foreach ($constructionPeriodAdmin as $result)
                                    @if ($result->ApplyTimes == 1)
                                        ၁၄၁
                                        နှင့်
                                    @endif
                                    @if ($result->ApplyTimes == 2)
                                        ၁၄၂
                                    @elseif($result->ApplyTimes == 3)
                                        ၁၄၂
                                    @endif
                                @endforeach
                                တို့
                            @else
                                @foreach ($constructionPeriodAdmin as $result)
                                    @if ($result->ApplyTimes == 1)
                                        ၁၄၁
                                    @elseif($result->ApplyTimes == 2)
                                        ၁၄၂
                                    @elseif($result->ApplyTimes == 3)
                                        ၁၄၂
                                    @endif
                                @endforeach
                            @endif
                            နှင့် အညီတည်ဆောက်ရေးကာလကို
                            @if ($constructionPeriodAdmin->count() == 2)
                                @foreach ($constructionPeriodAdmin as $result)
                                    @if ($result->ApplyTimes == 1)
                                        ပထမအကြိမ်
                                        နှင့်
                                    @endif
                                    @if ($result->ApplyTimes == 2)
                                        ဒုတိယအကြိမ်
                                    @endif
                                    @if ($result->ApplyTimes == 3)
                                        နှင့် တတိယအကြိမ်
                                    @endif
                                @endforeach
                                သက်တမ်းတိုးမြှင့်ခွင့်ကို
                            @else
                                @foreach ($constructionPeriodAdmin as $result)
                                    @if ($result->ApplyTimes == 1)
                                        ပထမအကြိမ် အဖြစ်
                                    @elseif($result->ApplyTimes == 2)
                                        ဒုတိယအကြိမ်အဖြစ်
                                    @elseif($result->ApplyTimes == 3)
                                        ထပ်တိုးအဖြစ်
                                    @endif
                                @endforeach
                            @endif

                            <span id="constructionDateFrom"></span> မှ <span id="constructionDateTo"></span> အထိ
                            @if ($year != 0 && $month != 0 && $day != 0)
                                <span class="year"></span> နှစ် <span class="month"> </span>လ <span class="day">
                                </span>ရက်
                            @elseif($year != 0 && $month != 0 && $day == 0)
                                <span class="year"></span> နှစ် <span class="month"> </span>လ
                            @elseif($year != 0 && $month == 0 && $day != 0)
                                <span class="year"></span> နှစ် <span class="day"> </span>ရက်
                            @elseif($year == 0 && $month != 0 && $day != 0)
                                <span class="month"> </span>လ <span class="day"> </span>ရက်
                            @elseif($year == 0 && $month != 0 && $day == 0)
                                <span class="month"> </span>လ
                            @elseif($year != 0 && $month == 0 && $day == 0)
                                <span class="year"></span> နှစ်
                            @endif
                            ပြောင်းလဲခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်
                            အကြောင်းကြားပါသည်။
                        </span>
                    </p>
                    <br>
                    <br>

                    <p style="display: inline;">၃၊၊</p>
                    <p style="display: inline; margin-left:30px;">
                        <span class="ms-2">သို့ဖြစ်ပါ၍ တည်ဆောက်ရေးကာလ တိုးမြှင့်ခြင်းအတွက် ကော်မရှင် @if ($profile->formOfInvestment == 'Permit')
                                ခွင့်ပြုမိန့်
                            @else
                                အတည်ပြုမိန့်
                                @endif တွင်ပြင်ဆင်ရန် ဝန်ဆောင်ခ ကျပ် @if ($profile->formOfInvestment == 'Permit')
                                    ၅၀,၀၀၀(ကျပ်ငါးသောင်းတိတိ)
                                @else
                                    ၂၅,၀၀၀(ကျပ်နှစ်သောင်းခွဲတိတိ)
                                @endif အားရင်းနှီးမြှုပ်နှံမှု နှင့်ကုမ္ပဏီများ
                                ညွှန်ကြားမှုဦးစီးဌာနသို့
                                ပေးသွင်းထားသည့်ငွေသွင်းချလန်(မူရင်း)နှင်ကော်မရှင်ခွင့်ပြုမိန့်(မိတ္ထူ)ကိုပေးပို့ရန်နှင့်ခွင့်ပြုမိန့်တွင်တစ်လအတွင်းပြင်ဆင်ရန်အကြောင်းကြားပါသည်။
                        </span>
                    </p>

                    <div class="my-5 text-center" style="line-height:40px;">
                        <div class="row mt-3">
                            <div class="col">

                            </div>
                            <div class="col-md-3">
                                <img src="#" width="100">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">

                            </div>
                            <div class="col-md-3">
                                <span>{{ $micInfo->adminPosition }}</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">

                            </div>
                            <div class="col-md-3">
                                <span>({{ $micInfo->adminName }})</span>
                            </div>
                        </div>
                    </div>
                    <div class="my-5">
                        <div class="row mt-3 ms-2">
                            <div class="col">
                                <p>မိတ္တူကို</p>
                                <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ပြည်တွင်းအခွန်များဉီးစီးဌာန</p>
                                <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊အကောက်ခွန်ဉီးစီးဌာန</p>
                                <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ကုန်သွယ်ရေးဉီးစီးဌာန</p>
                                <p class="ms-5">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
                                <p class="ms-5">ရုံးလက်ခံ</p>
                                <p class="ms-5">မျှောစာတွဲ</p>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('constructionExtend.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
                <a
                    href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success @if ($application_head->status_id == 12) d-none @endif">Make
                    A Payment</a>
            </div>
    </div>
@else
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

                <input type="text" hidden id="date_sourceID"
                    value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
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
            <br>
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
                            <th>တည်ဆောက်ရေးကာလ</th>
                            <th>တည်ဆောက်ရေးကာလသက်တမ်း</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($application_head->construction_extend_history as $result)
                            @if ($result->ApplyTimes == 0)
                                <tr>
                                    <td>မူလ</td>
                                    <td>{{ $result->construction_date_from }} - {{ $result->construction_date_to }}</td>
                                    @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ </td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် </td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionMonth }}လ </td>
                                    @endif
                                </tr>
                            @endif
                            @if ($result->ApplyTimes == 1)
                                <tr>
                                    <td>ပထမအကြိမ်</td>
                                    <td>{{ $result->construction_date_from }} - {{ $result->construction_date_to }}</td>
                                    @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ </td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် </td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionMonth }}လ </td>
                                    @endif
                                </tr>
                            @endif
                            @if ($result->ApplyTimes == 2)
                                <tr>
                                    <td>ဒုတိယအကြိမ်</td>
                                    <td>{{ $result->construction_date_from }} - {{ $result->construction_date_to }}</td>
                                    @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ </td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် </td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionMonth }}လ </td>
                                    @endif
                                </tr>
                            @endif
                            @if ($result->ApplyTimes == 3)
                                <tr>
                                    <td>ထပ်တိုး</td>
                                    <td>{{ $result->construction_date_from }} - {{ $result->construction_date_to }}</td>
                                    @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ </td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                        <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                        <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                    @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionYear }}နှစ် </td>
                                    @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                        <td>{{ $result->ConstructionMonth }}လ </td>
                                    @endif
                                </tr>
                            @endif
                        @endforeach
                        <tr>
                            <td>ယခု</td>
                            <td>{{ $constructionPeriod->construction_date_from }} -
                                {{ $constructionPeriod->construction_date_to }}</td>
                            @if ($constructionPeriod->ConstructionYear != null && $constructionPeriod->ConstructionMonth != null)
                                <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                    {{ $constructionPeriod->ConstructionMonth }}လ</td>
                            @elseif($constructionPeriod->ConstructionYear == null)
                                <td>{{ $constructionPeriod->ConstructionMonth }}လ</td>
                            @elseif($constructionPeriod->ConstructionMonth == null)
                                <td>{{ $constructionPeriod->ConstructionYear }}နှစ်</td>
                            @endif
                        </tr>

                    </tbody>
                    <table>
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
            </div>
        </div>
    </div>
    @endif
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
    <script>
        var year = document.getElementById("year").value;
        var month = document.getElementById("month").value;
        var day = document.getElementById("day").value;


        $('.year').text(myanmarNumToWord.convertToBurmeseNumber(year));
        $('.month').text(myanmarNumToWord.convertToBurmeseNumber(month));
        $('.day').text(myanmarNumToWord.convertToBurmeseNumber(day));
        var constructStartYear = document.getElementById("constructionStartDate_Y").value;
        var constructStartMonth = document.getElementById("constructionStartDate_M").value;
        var constructStartDay = document.getElementById("constructionStartDate_D").value;
        constructStartDay = constructStartDay.replace(/^0+/, '');

        var constructEndYear = document.getElementById("constructionEndDate_Y").value;
        var constructEndMonth = document.getElementById("constructionEndDate_M").value;
        var constructEndDay = document.getElementById("constructionEndDate_D").value;
        constructEndDay = constructEndDay.replace(/^0+/, '');
        document.getElementById("constructionDateFrom").innerHTML = uniConvert(constructStartYear) + " ခုနှစ်၊ " +
            MonthNameMM(constructStartMonth) + " " + uniConvert(constructStartDay) + " ရက်နေ့";
        document.getElementById("constructionDateTo").innerHTML = uniConvert(constructEndYear) + " ခုနှစ်၊ " + MonthNameMM(
            constructEndMonth) + " " + uniConvert(constructEndDay) + " ရက်နေ့";
    </script>
@endsection
