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
    <script src="{{ asset('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/constructionPeriod.js') }}"></script>

    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
        }

        .headfont {
            font-size: 17px;
        }

        p,
        span {
            font-size: 16px;
        }



        .marginL {
            margin-left: 60px;
        }
    </style>
    <div class="container" style="margin-top: 100px;width: 70%;">

        <div id="ReplyLetter" class="tabcontent mb-5" style="">


            <div class="container" style="line-height: 30px;">
                <input type="text" hidden id="permit_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
                <input type="text" hidden id="permit_M"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
                <input type="text" hidden id="permit_D"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" />

                <input type="text" hidden id="approve_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
                <input type="text" hidden id="approve_M"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
                <input type="text" hidden id="approve_D"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" />
                <input type="text" hidden id="approve_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->AmendApproveDate)->format('Y') }}" />
                <input type="text" hidden id="approve_M"
                    value="{{ \Carbon\Carbon::parse($application_head->AmendApproveDate)->format('m') }}" />
                <input type="text" hidden id="approve_D"
                    value="{{ \Carbon\Carbon::parse($application_head->AmendApproveDate)->format('d') }}" />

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

                <input type="text" hidden id="meeting_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
                <input type="text" hidden id="meeting_M"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
                <input type="text" hidden id="meeting_D"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />
                @if ($dateFrom != null)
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
                @endif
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
                @php
                    $historyYear = $history->year;
                    $historyMonth = $history->month;
                    $historyDay = $history->day;
                    if ($historyMonth > 12) {
                        $historyMonth = $historyMonth - 12;
                        $historyYear = $historyYear + 1;
                    } elseif ($historyMonth == 12) {
                        $historyYear = $historyYear + 1;
                    }
                @endphp
                <input type="text" hidden id="historyYear" value="{{ $historyYear }}" />
                <input type="text" hidden id="historyMonth" value="{{ $historyMonth }}" />
                <input type="text" hidden id="historyDay" value="{{ $historyDay }}" />

                <input type="text" hidden id="year" value="{{ $year }}" />
                <input type="text" hidden id="month" value="{{ $month }}" />
                <input type="text" hidden id="day" value="{{ $day }}" />
                <div style="display: flex;justify-content: center;">
                    <img src="{{ asset('images/mm.png') }}" height="170">
                </div>


                <div class="text-center mb-5">
                    <p class="headfont">{{ $micInfo->government }}</p>
                    <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                    <p style="headfont"><b><span id="permitDate"></span>ပါ အတည်ပြုမိန့်အမှတ်
                            {{ $application_head->PermitNo }} တွင်
                            ပြင်ဆင်ချက်</b></p>
                    <p class="headfont"><b>
                            {{ $profile->CompanyName }}
                        </b>
                    </p>
                </div>


                <div class="marginL">
                    <!-- <p style="display: inline-block;">၁။</p> -->
                    <p style="display: inline-block;"><span>၁။</span><span class="ms-4">ကုမ္ပဏီအချက်အလက်ကို
                            အောက်ပါအတိုင်း ပြောင်းလဲပြင်ဆင်လိုက်သည်-</span></p>
                </div>
                <div>
                    <table style="margin-left:100px;line-height:40px;">
                        <tr>
                            <td style="width: 250px;"> <span><b>(ဋ) တည်ဆောက်မှု/ပြင်ဆင်မှုကာလ</b></span> </td>
                            <td> <b>
                                    @if ($historyYear != 0 && $historyMonth != 0 && $historyDay != 0)
                                        <span class="historyYear"></span> နှစ် <span class="historyMonth"> </span>လ <span
                                            class="historyDay"> </span>ရက်
                                    @elseif($historyYear != 0 && $historyMonth != 0 && $historyDay == 0)
                                        <span class="historyYear"></span> နှစ် <span class="historyMonth"> </span>လ
                                    @elseif($historyYear != 0 && $historyMonth == 0 && $historyDay != 0)
                                        <span class="historyYear"></span> နှစ် <span class="historyDay"> </span>ရက်
                                    @elseif($historyYear == 0 && $historyMonth != 0 && $historyDay != 0)
                                        <span class="historyMonth"> </span>လ <span class="historyDay"> </span>ရက်
                                    @elseif($historyYear == 0 && $historyMonth != 0 && $historyDay == 0)
                                        <span class="historyMonth"> </span>လ
                                    @elseif($historyYear != 0 && $historyMonth == 0 && $historyDay == 0)
                                        <span class="historyYear"></span> နှစ်
                                    @endif
                                    +
                                    @if ($year != 0 && $month != 0 && $day != 0)
                                        <span class="year"></span> နှစ် <span class="month"> </span>လ <span
                                            class="day"> </span>ရက်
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
                                    (<span id="extendDateFrom"></span> မှ<span id="extendDateTo"></span> ထိ)
                                </b></td>
                        </tr>
                    </table>
                </div>



                <div class="marginL">
                    <!-- <p style="display: inline-block;">၂။</p> -->
                    <p style="display: inline-block;"><span>၂။</span><span class="ms-4">ကုမ္ပဏီအနေဖြင့်
                            မူလကော်မရှင်ဆုံးဖြတ်ချက်တွင် ဖော်ပြထားသည့် စည်းကမ်းသတ်မှတ်ချက်များနှင့်အညီ
                            လိုက်နာဆောင်‌ရွက်ရမည်။ </span></p>
                </div>

                <div class="marginL">
                    <p style="margin-left:40px;">
                        <span><b>မှတ်ချက်။</b></span><span> ({{ $application_head->meetingTimes }}) ကြိမ်မြောက်
                            မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင် အစည်းအဝေးဆုံးဖြတ်ချက်</span><br><span
                            id="meetingDate" style="margin-left:70px;"></span>။</span>

                    </p>
                </div>

                <div class="my-5 text-center marginL" style="line-height:40px;">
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
                <div class="my-2 marginL">
                    <div class="row ">
                        <div class="col">

                            <p class="ms-5">ရက်စွဲ၊ <span id="approveDate"></span> </p>
                            <p class="ms-5">နေရာ၊ ရန်ကုန်မြို့ </p>

                        </div>

                    </div>
                </div>
            </div>
            <div>
                <a href="{{ route('constructionAmend.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
@section('scripts')
@endsection
