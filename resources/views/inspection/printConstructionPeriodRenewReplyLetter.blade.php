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
    <script src="{{ asset('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>
    <script>
        $(document).ready(function() {
            var year = document.getElementById("year").value;
            var month = document.getElementById("month").value;
            var day = document.getElementById("day").value;
            $('.year').text(myanmarNumToWord.convertToBurmeseNumber(year));
            $('.month').text(myanmarNumToWord.convertToBurmeseNumber(month));
            $('.day').text(myanmarNumToWord.convertToBurmeseNumber(day));

            var constructStartYear = document.getElementById("constructionStartDate_Y").value;
            var constructStartMonth = document.getElementById("constructionStartDate_M").value;
            constructStartMonth = constructStartMonth.replace(/^0+/, '');
            var constructStartDay = document.getElementById("constructionStartDate_D").value;
            constructStartDay = constructStartDay.replace(/^0+/, '');
            var constructEndYear = document.getElementById("constructionEndDate_Y").value;
            var constructEndMonth = document.getElementById("constructionEndDate_M").value;
            constructEndMonth = constructEndMonth.replace(/^0+/, '');
            var constructEndDay = document.getElementById("constructionEndDate_D").value;
            constructEndDay = constructEndDay.replace(/^0+/, '');
            document.getElementById("constractDateFrom").innerHTML = uniConvert(constructStartDay) + "-" +
                uniConvert(constructStartMonth) + "-" + uniConvert(constructStartYear);
            document.getElementById("constractDateTo").innerHTML = uniConvert(constructEndDay) + "-" + uniConvert(
                constructEndMonth) + "-" + uniConvert(constructEndYear);
        });
    </script>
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

        .line_high {
            line-height: 30px;
        }

        .fSize {
            font-size: 16px;
        }
    </style>
</head>

<body>
    <script type="text/javascript"></script>
    <page size="A4">

        <div class="pad_left" style="position: relative; ">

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
            <input type="text" hidden id="constructionStartDate_Y"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_from)->format('Y') }}" />
            <input type="text" hidden id="constructionStartDate_M"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_from)->format('m') }}" />
            <input type="text" hidden id="constructionStartDate_D"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_from)->format('d') }}" />

            <input type="text" hidden id="constructionEndDate_Y"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_to)->format('Y') }}" />
            <input type="text" hidden id="constructionEndDate_M"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_to)->format('m') }}" />
            <input type="text" hidden id="constructionEndDate_D"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_to)->format('d') }}" />
            @php
                $year = 0;
                $month = 0;
                $day = 0;
                if ($constructionPeriod->ConstructionYear != null) {
                    $year = $constructionPeriod->ConstructionYear;
                }
                if ($constructionPeriod->ConstructionYear != null) {
                    $month = $constructionPeriod->ConstructionMonth;
                }
                if ($constructionPeriod->ConstructionYear != null) {
                    $day = $constructionPeriod->ConstructionDay;
                }
            @endphp
            <input type="text" hidden id="year" value="{{ $year }}" />
            <input type="text" hidden id="month" value="{{ $month }}" />
            <input type="text" hidden id="day" value="{{ $day }}" />

            <img src="{{ asset('images/mm.png') }}"
                style="height:100px; width:130px; margin-left:40%;margin-bottom:0px;">
            <div style="font-size:18px;">
                <p style="text-align:center;">{{ $micInfo->government }}</p>

                <p style="text-align:center;"><b>{{ $micInfo->minestry }}</b></p>

                <p style="text-align:center;"><b><span id="permitDate"></span>ပါ အတည်ပြုမိန့်အမှတ်
                        {{ $application_head->PermitNo }} တွင်
                        ပြင်ဆင်ချက်</b></p>

                <p style="text-align:center;"><b>
                        {{ $profile->CompanyName }}

                    </b>
                </p>
            </div>
            <br>
            <table style="margin-left: 30px;line-height:35px;" class="fSize">
                <tr>
                    <td style="vertical-align: top;width:50px;">
                        <span>၁။</span>
                    </td>
                    <td>
                        <span>ကုမ္ပဏီအချက်အလက်ကို အောက်ပါအတိုင်း ပြောင်းလဲပြင်ဆင်လိုက်သည်-</span>
                        <br>
                        <table>

                            <tr>
                                <td style="width: 10px; vertical-align:top;"><b>(ဋ)</b></td>
                                <td style="width: 250px;"><span><b> တည်ဆောက်မှု/ပြင်ဆင်မှုကာလ</b></span></td>
                                <td style="vertical-align:top;">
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
                                    (<span id="constractDateFrom"></span> မှ<span id="constractDateTo"></span> ထိ)
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <tr>
                    <td style="vertical-align: top;width:50px;">
                        <span>၂။</span>
                    </td>
                    <td>
                        <span>ကုမ္ပဏီအနေဖြင့် မူလကော်မရှင်ဆုံးဖြတ်ချက်တွင် ဖော်ပြထားသည့်
                            စည်းကမ်းသတ်မှတ်ချက်များနှင့်အညီလိုက် နာဆောင်‌ရွက်ရမည်။ </span>
                        <br>

                        <span><b>မှတ်ချက်။</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;({{ $application_head->meetingTimes }})
                            ကြိမ်မြောက်မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်အစည်းအဝေးဆုံးဖြတ်ချက်<br>
                            <span style="margin-left: 86px;" id="meetingDate"> ။</span>
                        </span>

                    </td>
                </tr>
            </table>

            <div class="margin_l_2 fSize">
                <span>
                    {{ $micInfo->adminPosition }}
                    <br>
                    ({{ $micInfo->adminName }})
                </span>
            </div>
            <div class="margin_l_1 fSize">
                <span class="margin_left">ရက်စွဲ၊ <span id="approveDate"></span> <br>
                    <span class="margin_left">နေရာ၊ ရန်ကုန်မြို့
                    </span><br>

            </div>
    </page>

</body>

</html>
