@php
    $isCompany = Request::route()->getName() === 'company.amend.print';
    $isInvestor = Request::route()->getName() === 'investor.amend.print';
    $isParent = Request::route()->getName() === 'parent.amend.print';
    $isFormofInvest = Request::route()->getName() === 'formffInvest.amend.print';
    $increaseInvPeriod = Request::route()->getName() === 'printIncreaseInvPeriod';
    $foreignCapitalBrought = Request::route()->getName() === 'printForeignCapitalExtend';
    $investmentCapitalChange = Request::route()->getName() === 'printInvestmentCapital';
    $changeBusinessShow = Request::route()->getName() === 'printChangeTypeOfBusiness';
    $changeLocofInv = Request::route()->getName() === 'printChangeLocOfInvAmend';
@endphp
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

            @if ($increaseInvPeriod)
                <input type="text" hidden id="meeting_Y"
                    value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('Y') }}" />
                <input type="text" hidden id="meeting_M"
                    value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('m') }}" />
                <input type="text" hidden id="meeting_D"
                    value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('d') }}" />
                <input type="text" hidden id="newStartDate_Y"
                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('Y') }}" />
                <input type="text" hidden id="newStartDate_M"
                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('m') }}" />
                <input type="text" hidden id="newStartDate_D"
                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('d') }}" />

                <input type="text" hidden id="newEndDate_Y"
                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('Y') }}" />
                <input type="text" hidden id="newEndDate_M"
                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('m') }}" />
                <input type="text" hidden id="newEndDate_D"
                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('d') }}" />
            @elseif($foreignCapitalBrought)
                <input type="text" hidden id="meeting_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
                <input type="text" hidden id="meeting_M"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
                <input type="text" hidden id="meeting_D"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />
            @elseif($changeBusinessShow)
                <input type="text" hidden id="meeting_Y"
                    value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('Y') }}" />
                <input type="text" hidden id="meeting_M"
                    value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('m') }}" />
                <input type="text" hidden id="meeting_D"
                    value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('d') }}" />
            @else
                <input type="text" hidden id="meeting_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
                <input type="text" hidden id="meeting_M"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
                <input type="text" hidden id="meeting_D"
                    value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />
            @endif

            <img src="{{ asset('images/mm.png') }}"
                style="height:100px; width:130px; margin-left:40%;margin-bottom:0px;">

            <div style="font-size:18px;">
                <p style="text-align:center;">{{ $micInfo->government }}</p>

                <p style="text-align:center;"><b>{{ $micInfo->minestry }}</b></p>
                <p style="text-align:center;"><b><span id="permitDate"></span>ပါ @if ($profile->formOfInvestment == 'Permit')
                            ခွင့်ပြုမိန့်အမှတ် (
                        @else
                            အတည်ပြုမိန့်အမှတ် (
                        @endif
                        {{ $application_head->status_id == 9 ? $application_head->PermitNo : $application_head->profile->PermitNo }}
                        ) တွင်
                        ပြင်ဆင်ချက်</b></p>

                <p style="text-align:center;"><b>
                        @if ($isCompany)
                            @if ($application_head->company_amendment_history != null)
                                {{ $application_head->company_amendment_history->CompanyName }}
                            @else
                                {{ $profile->CompanyName }}
                            @endif
                        @elseif($isInvestor || $isParent)
                            {{ $application_head->CompanyName }}
                        @endif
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
                        <span>
                            @if ($increaseInvPeriod)
                                ရင်းနှီးမြှုပ်နှံမှုသက်တမ်းကို
                            @elseif($changeBusinessShow)
                                ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းအမျိုးအစားကို
                            @elseif($changeLocofInv)
                                ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသကို
                            @else
                                ကုမ္ပဏီအချက်အလက်ကို
                            @endif အောက်ပါအတိုင်း ပြောင်းလဲပြင်ဆင်လိုက်သည်-
                        </span>
                        <br>
                        <table>
                            @if ($isCompany)
                                <tr>
                                    <td style="width: 10px; vertical-align:top;">(ဎ)</td>
                                    <td style="width: 300px;"><span><b>မြန်မာနိုင်ငံတွင် ဖွဲ့စည်းမည့်
                                                ကုမ္ပဏီအမည်</b></span></td>
                                    <td style=" vertical-align:top;"><span> {{ $companyAmend->CompanyName }}</span>
                                    </td>
                                </tr>
                            @elseif($isInvestor)
                                <tr>
                                    <td style="width: 10px; vertical-align:top;">(က)</td>
                                    <td style="width: 200px;"><span><b>ရင်းနှီးမြှုပ်နှံသူအမည်</b></span></td>
                                    <td style=" vertical-align:top;"><span> {{ $investorAmend->InvestorName }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 10px; vertical-align:top;">(ခ)</td>
                                    <td style="width: 200px;"><span><b>နိုင်ငံသား</b></span></td>
                                    <td style=" vertical-align:top;"><span>
                                            {{ $investorAmend->nationality->NationalityName }}</span></td>
                                </tr>
                                @if ($investorAmend->InvestorNationality_id == 119)
                                    <tr>
                                        <td style="width: 10px; vertical-align:top;">(ဂ)</td>
                                        <td style="width: 200px;"><span><b>နေရပ်လိပ်စာ</b></span></td>
                                        <td style=" vertical-align:top;">
                                            <span>{{ $investorAmend->LocalAddress }}</span>
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td style="width: 10px; vertical-align:top;">(ဂ)</td>
                                        <td style="width: 200px;"><span><b>နေရပ်လိပ်စာ</b></span></td>
                                        <td style=" vertical-align:top;"><span>
                                                {{ $investorAmend->ForeignAddress }}</span></td>
                                    </tr>
                                @endif
                            @elseif($isParent)
                                <tr>
                                    <td style="width: 10px; vertical-align:top;">(ဃ)</td>
                                    <td style="width: 250px;"><span><b> ပင်မအဖွဲ့အစည်းအမည်နှင့်လိပ်စာ</b></span></td>
                                    <td style=" vertical-align:top;"><span>
                                            {{ $parentComAmend->ParentCompanyName }},{{ $parentComAmend->parentAddress }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 10px; vertical-align:top;">(င)</td>
                                    <td style="width: 250px;"><span><b> ဖွဲ့စည်းရာအရပ်</b></span></td>
                                    <td style=" vertical-align:top;"><span>
                                            {{ $parentComAmend->country->CountryName }}</span></td>
                                </tr>
                            @elseif($isFormofInvest)
                                <tr>
                                    <td style="width: 10px; vertical-align:top;">(ဍ)</td>
                                    <td style="width: 200px;"><span><b> ရင်းနှီးမြှုပ်နှံမှုပုံစံ</b></span></td>
                                    <td style=" vertical-align:top;"><span> {{ $investForm->InvestmentType }}</span>
                                    </td>
                                </tr>
                            @elseif($increaseInvPeriod)
                                <tr>
                                    <td style="width: 250px;vertical-align: top; vertical-align:top;"> <span><b>(ဌ)
                                                ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</b></span> </td>
                                    <td> <b> {{ $history->InvestmentPeriod }} + {{ $amend->InvestmentPeriod }} (<span
                                                id="newStart"></span> မှ <span id="newEnd"></span> အထိ)
                                        </b></td>
                                </tr>
                                <script type="text/javascript">
                                    var y = document.getElementById("newStartDate_Y").value;
                                    var m = document.getElementById("newStartDate_M").value;
                                    var m = m.replace(/^0+/, '');
                                    var d = document.getElementById("newStartDate_D").value;
                                    var d = d.replace(/^0+/, '');
                                    document.getElementById("newStart").innerHTML = uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);

                                    var y = document.getElementById("newEndDate_Y").value;
                                    var m = document.getElementById("newEndDate_M").value;
                                    var m = m.replace(/^0+/, '');
                                    var d = document.getElementById("newEndDate_D").value;
                                    var d = d.replace(/^0+/, '');
                                    document.getElementById("newEnd").innerHTML = uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);
                                </script>
                            @elseif($foreignCapitalBrought)
                                <tr>
                                    <td style="width: 340px;vertical-align: top; vertical-align:top;"> <span><b>(ဈ)
                                                နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</b></span> </td>
                                    <td style="padding-left: 50px;"> <b> {{ $permit }} +
                                            @if ($foreignCapital->capital_brought_year != 0 && $foreignCapital->capital_brought_month != 0)
                                                {{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ်
                                                {{ en2mmNumber($foreignCapital->capital_brought_month) }}လ
                                            @elseif($foreignCapital->capital_brought_year != 0 && $foreignCapital->capital_brought_month == 0)
                                                {{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ်
                                            @elseif($foreignCapital->capital_brought_year == 0 && $foreignCapital->capital_brought_month != 0)
                                                {{ en2mmNumber($foreignCapital->capital_brought_month) }}လ
                                            @endif
                                            (
                                            {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateFrom)->format('d-m-Y')) }}
                                            မှ
                                            {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateTo)->format('d-m-Y')) }}
                                            အထိ )
                                        </b></td>
                                </tr>
                            @elseif($investmentCapitalChange)
                                <tr>
                                    <td style="width: 320px;vertical-align: top; vertical-align:top;"> <span><b>(ည)
                                                စုစုပေါင်းမတည်ငွေရင်းပမာဏ(ကျပ်)</b></span> </td>
                                    <td> <b> {{ $investmentCapital->permit_label }}
                                        </b></td>
                                </tr>
                            @elseif($changeBusinessShow)
                                <tr>
                                    <td style="width: 320px;vertical-align: top; vertical-align:top;"> <span><b>(စ)
                                                ရင်းနှီးမြှုပ်နှံသည့်လုပ်ငန်းအမျိုးအစား</b></span> </td>
                                    <td> <b> {{ $amend->BusinessTypeDes }}
                                        </b></td>
                                </tr>
                            @elseif($changeLocofInv)
                                <tr>
                                    <td style="width: 280px;vertical-align: top; vertical-align:top;"> <span><b>(ဆ)
                                                ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ</b></span> </td>
                                    <td> <b> {{ $amend->LandName }}
                                        </b></td>
                                </tr>
                            @endif
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="vertical-align: top;width:50px;">
                        <span>၂။</span>
                    </td>
                    <td>
                        <span>ကုမ္ပဏီအနေဖြင့် မူလကော်မရှင်ဆုံးဖြတ်ချက်တွင် ဖော်ပြထားသည့် စည်းကမ်းသတ်မှတ်ချက်များနှင့်အညီ
                            လိုက်နာဆောင်‌ရွက်ရမည်။ </span>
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

                    <span class="margin_left">နေရာ၊ ရန်ကုန်မြို့ </span><br>

            </div>
    </page>
</body>
<?php
function en2mmNumber($content)
{
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

    return str_replace($en, $my, (string) $content);
}
?>

</html>
