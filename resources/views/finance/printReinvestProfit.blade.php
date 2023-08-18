<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    </script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/replyLetter.js') }}"></script>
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



        /* price table */
        .tb_price {
            margin-left: 80px;
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid black;
            border-collapse: collapse;
        }

        .tb_price th,
        .tb_price td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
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

            <input type="text" hidden id="fromDate_Y"
                value="{{ \Carbon\Carbon::parse($reinvest->FromDate)->format('Y') }}" />
            <input type="text" hidden id="fromDate_M"
                value="{{ \Carbon\Carbon::parse($reinvest->FromDate)->format('m') }}" />

            <input type="text" hidden id="toDate_Y"
                value="{{ \Carbon\Carbon::parse($reinvest->ToDate)->format('Y') }}" />
            <input type="text" hidden id="toDate_M"
                value="{{ \Carbon\Carbon::parse($reinvest->ToDate)->format('m') }}" />

            <input type="hidden" id="reinvestProfit" value="{{ $reinvest->Profit }}">

            <table class="" id="pad_left">
                <tr class=" ">
                    <td style="width: 500px;padding-left:20px;">တယ်လီဖုန်း &nbsp;-{{ $micInfo->phone }}</td>
                    <td style="width: 500px;text-align:right;">စာအမှတ်၊ <span id="ApproveLetterNo"
                            style="padding-right:40px;"></span></td>
                </tr>

                <tr class=" ">
                    <td style="width: 500px;padding-left:20px;">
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
                <span style="margin-left: 30px;">ရည်ညွှန်းချက် ။ </span>
                <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">
                    ကုမ္ပဏီ၏ <span class="finalApplyDate"></span> ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}
                </span>
            </p>


            <p>
                <span style="margin-left: 30px;">၁။</span>
                <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">
                    ကုမ္ပဏီ၏ အချက်အလက်များမှာ အောက်ပါအတိုင်းဖြစ်ပါသည်-
                </span>
            </p>
            @if ($application_head->status_id == 9)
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
                        <td>{{ $application_head->investment_type->descriptionNameMM }}</td>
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
            @else
                <table style="margin-left: 85px;line-height:30px;">
                    <tr>
                        <td style="width: 200px;">(က) ကုမ္ပဏီအမည်</td>
                        <td>{{ $application_head->profile->CompanyName }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့်
                            <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်နှင့် ရက်စွဲ
                        </td>
                        <td>{{ $application_head->profile->PermitNo }} <span id="PermitDate"></span></td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</td>
                        <td>{{ $application_head->profile->investment_type->descriptionNameMM }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(ဃ) ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ</td>
                        <td>{{ $application_head->permit_land->LandName }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(င) လုပ်ငန်းအမျိုးအစား</td>
                        <td>{{ $application_head->profile->businessActivity->nameMM }}</td>
                    </tr>
                </table>
            @endif
            <br>
            @if ($receiver != null && $receiver->Description != null)
                <p style="line-height: 2; margin-left: 30px;">{!! $receiver->Description !!}</p>
            @else
                <p style="padding-left:30px; line-height: 2;">
                    <span>၂၊၊</span><span
                        style="margin-left: 40px; text-align: justify; text-justify: inter-word;">{{ $application_head->profile->CompanyName }}
                        က {{ $reinvest->BudgetYear }} ဘဏ္ဍာနှစ်အတွက် လုပ်ငန်းမှရရှိသည့် အမြတ်ငွေကို
                        {{ $reinvest->ReinvestBudgetYear }} ဘဏ္ဍာနှစ်တွင် ပြန်လည်ရင်းနှီးမြှုပ်နှံခွင့်ပြုပါရန်
                        {{ $isTaxIncentive != 0 ? 'နှင့် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ဥပဒေပုဒ်မ ၇၈(က)အရ ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန်' : '' }}
                        ရည်ညွှန်းပါစာဖြင့် တင်ပြလာသည့် ကိစ္စနှင့်စပ်လျဉ်း၍ {{ $reinvest->BudgetYear }} ဘဏ္ဍာနှစ်အတွက်
                        လုပ်ငန်းမှ ရရှိသည့် အမြတ်ငွေ အမေရိကန်ဒေါ်လာ <span id="profit"></span> ကို
                        {{ $reinvest->ReinvestBudgetYear }} ဘဏ္ဍာနှစ် (<span id="fromDate"></span> မှ <span
                            id="toDate"></span> အထိ) တွင် ပြန်လည်ရင်းနှီးမြှုပ်နှံခွင့်ပြုပါသည်။</span>
                </p>

                @if ($isTaxIncentive != 0)
                    <p style="padding-left:30px; line-height: 2;">
                        <span>၃၊၊</span><span
                            style="margin-left: 40px; text-align: justify; text-justify: inter-word;">ကုမ္ပဏီအနေဖြင့်
                            မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ဥပဒေပုဒ်မ ၇၈(က) အရ ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းမှ ရရှိသည့်
                            အမြတ်ငွေကို တစ်နှစ်အတွင်း ပြန်လည်ရင်းနှီးမြှုပ်နှံပါက ထိုအမြတ်ငွေအပေါ်တွင်
                            ဝင်ငွေခွန်ကင်းလွတ်ခွင့် ရရှိမည်ဖြစ်ပြီး ပြန်လည်ရင်းနှီးမြှုပ်နှံမှုအတွက်
                            ဝင်ငွေခွန်ကင်းလွတ်ခွင့်နှင့်စပ်လျဉ်း၍ စီမံကိန်းနှင့်ဘဏ္ဍာရေးဝန်ကြီးဌာန၊
                            ပြည်တွင်းအခွန်များဦးစီးဌာန၏ လိုက်နာကျင့်သုံးရန် သတ်မှတ်ချက်အမှတ် (၁/၂၀၂၁)နှင့်အညီ
                            လိုက်နာဆောင်ရွက်ရမည်ဖြစ်ကြောင်း အကြောင်းကြားပါသည်။</span>
                    </p>
                @endif
            @endif
            <div class="margin_l_2">
                <span>
                    {{ $micInfo->adminPosition }}
                    <br>
                    ({{ $micInfo->adminName }})
                </span>
            </div>
            <div class="margin_l_1">
                <span>မိတ္တူကို</span><br>
                @if ($receiver != null && $receiver->CopyTo != null)
                    {!! $receiver->CopyTo !!}
                @else
                    <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန</span><br>
                    <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန</span><br>
                    <span class="margin_left">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊
                        ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span><br>
                    <span class="margin_left">ရုံးလက်ခံ၊မျှောစာတွဲ</span><br>
                @endif
            </div>
    </page>
</body>

</html>
<script src="{{ mix('js/customJSFiles/admins/reinvest.js') }}"></script>
