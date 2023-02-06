<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    </script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <title></title>
    <script type="text/javascript">
        window.print();
    </script>
    <style type="text/css">
        body {
            background: rgb(204, 204, 204);
        }

        page {
            background: white;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5cm;
            /*box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);*/
        }

        page[size="A4"] {
            /*width: 21cm;
  height: 29.7cm;*/
            width: 210mm;
            height: 297mm;
        }

        <blade media|%20print%20%7B%0D>body,
        page {
            margin: 0;
            box-shadow: 0;
        }
        }


        .row {
            display: flex;
            flex-direction: row;
        }

        .column {
            flex: 1 1 0px;
            border: 1px solid black;
        }

        /* #tb {
            padding-top: 1 0px;
            padding-left: 4px;

        } */

        body {
            font-family: "Arial", sans-serif;
            font-size: 15px;
        }



        .list_table {
            border-collapse: collapse;
            padding: 4px;
            margin-left: 10px;
            margin-top: 20px;
        }

        .margin_l_2 {
            margin-left: 70%;
            text-align: center;
            margin-top: 30px;
        }

        .margin_l_1 {
            margin-left: 5%;
        }

        .margin_left {
            margin-left: 6%;
        }
    </style>
</head>

<body>
    <script type="text/javascript"></script>
    <page size="A4">

        <div class="pad_left" style="position: relative; ">
            <table id="tb">
                <tr>
                    <th>
                        <img src="{{ asset('images/MIC-Logo.png') }}"
                            style="height:100px; width:130px; margin-left:40px;margin-bottom:20px;">
                    </th>
                    <th>
                        <p style="margin-left:70px;font-size:17px;">
                            {{ $micInfo->government }}
                            <br>
                            {{ $micInfo->minestry }}
                            <br>
                            {{ $micInfo->address }}
                        </p>
                    </th>
                </tr>
            </table>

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

            <table class="" id="pad_left">

                <tr class=" ">
                    <td style="width: 500px;padding-left:30px;">တယ်လီဖုန်း&nbsp;-{{ $micInfo->phone }}</td>
                    <!-- <p style="margin-right:50px;">စာအမှတ်၊ <span id="ApproveLetterNo"></span></p> -->

                    <td style="width: 500px;text-align:right;">စာအမှတ်၊ <span id="ApproveLetterNo"
                            style="padding-right:40px;"></span></td>
                </tr>

                <tr class=" ">
                    <td style="width: 500px;padding-left:30px;">
                        ဖက်(စ်)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-{{ $micInfo->fax }}</td>
                    <td style="text-align: right;padding-right:40px;">ရက်စွဲ၊ <span id="ApproveDate"></span></td>
                </tr>
            </table>
            <p style="margin-left: 30px;margin-bottom: 0px;">သို့</p>
            <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;">မန်နေဂျင်းဒါရိုက်တာ</p>
            @if ($application_head->status_id == 9)
                <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;"> {{ $application_head->CompanyName }}
                </p>
            @else
                <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;">
                    {{ $application_head->profile->CompanyName }}</p>
            @endif
            <br>
            <p>
                <span style="margin-left: 30px;">အကြောင်းအရာ။</span>
                <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                    <b>{{ $application_head->subject }}</b>
                </span>
            </p>

            <p>
                <span style="margin-left: 30px;">ရည် ညွှန်း ချက် ။ </span>
                <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                    ကုမ္ပဏီ၏ <span class="finalApplyDate"></span> ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}
                </span>
            </p>

            <p>
                <span style="margin-left: 30px;">၁။</span>
                <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">
                    ကုမ္ပဏီ၏ အချက်အလက်များမှာ အောက်ပါအတိုင်းဖြစ်ပါသည်-
                </span>
            </p>
            <table style="margin-left: 85px;line-height:30px;">
                <tr>
                    <td style="width: 200px;">(က) ကုမ္ပဏီအမည်</td>
                    <td>{{ $application_head->CompanyName }}</td>
                </tr>
                <tr>
                    <td style="width: 200px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့်
                        <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်နှင့် ရက်စွဲ
                    </td>
                    <td>{{ $application_head->PermitNo }} <span id="PermitDate"></span></td>
                </tr>
                <tr>
                    <td style="width: 200px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</td>
                    <td>{{ $application_head->InvestmentType }}</td>
                </tr>
                <tr>
                    <td style="width: 200px;">(ဃ) လုပ်ငန်းတည်နေရာ</td>
                    <td>{{ $application_head->LocalAddress }}</td>
                </tr>
                <tr>
                    <td style="width: 200px;">(င) လုပ်ငန်းအမျိုးအစား</td>
                    <td>{{ $application_head->business_activity->nameMM }}</td>
                </tr>
            </table>

            <br>
            <table style="margin-left: 30px; border-spacing: 10px;margin-right: 10px;">
                <tr>
                    <td><span>၂၊၊</span>
                        <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">
                            ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်း ကိစ္စနှင့်စပ်လျဉ်း၍
                            မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဥပဒေ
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
                            ပြောင်းလဲခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်
                            အကြောင်းကြားပါသည်။
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><span>၃၊၊</span>
                        <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">
                            သို့ဖြစ်ပါ၍ တည်ဆောက်ရေးကာလ တိုးမြှင့်ခြင်းအတွက် ကော်မရှင် @if ($profile->formOfInvestment == 'Permit')
                                ခွင့်ပြုမိန့်
                            @else
                                အတည်ပြုမိန့်
                                @endif တွင်ပြင်ဆင်ရန် ဝန်ဆောင်ခ ကျပ် @if ($profile->formOfInvestment == 'Permit')
                                    ၅၀,၀၀၀(ကျပ်ငါးသောင်းတိတိ)
                                @else
                                    ၂၅,၀၀၀(ကျပ်နှစ်သောင်းခွဲတိတိ)
                                @endif အားရင်းနှီးမြှုပ်နှံမှု နှင့်ကုမ္ပဏီများ
                                ညွှန်ကြားမှုဦးစီးဌာနသို့ ပေးသွင်းထားသည့် ငွေသွင်းချလန်(မူရင်း)နှင့်
                                ကော်မရှင်ခွင့်ပြုမိန့်(မိတ္ထူ)ကိုပေးပို့ရန်နှင့် ခွင့်ပြုမိန့်တွင်တစ်လအတွင်း
                                ပြင်ဆင်ရန်အကြောင်းကြားပါသည်။
                        </span>
                    </td>
                </tr>

            </table>
            <div class="margin_l_2">
                <span>
                    {{ $micInfo->adminPosition }}
                    <br>
                    ({{ $micInfo->adminName }})
                </span>
            </div>
            <div class="margin_l_1">
                <span>မိတ္တူကို</span><br>
                <span class="margin_left">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်
                    ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span><br>
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ပြည်တွင်းအခွန်များဉီးစီးဌာန</span><br>
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊အကောက်ခွန်ဉီးစီးဌာန</span><br>
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ကုန်သွယ်ရေးဉီးစီးဌာန</span><br>
                <span class="margin_left">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</span><br>
                <span class="margin_left">ရုံးလက်ခံ</span><br>
                <span class="margin_left">မျှောစာတွဲ</span><br>
            </div>
    </page>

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
</body>

</html>
