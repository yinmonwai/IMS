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

        .shareHolder {
            text-align: center;
            border: 1px solid;
            width: 100%;
            border-collapse: collapse;
        }

        .shareHolder th,
        .shareHolder td {
            border: 1px solid;
            border-collapse: collapse;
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

            <input type="text" hidden id="meeting_Y"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
            <input type="text" hidden id="meeting_M"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
            <input type="text" hidden id="meeting_D"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />

            <table class="" id="pad_left">

                <tr class=" ">
                    <td style="width: 500px;padding-left:30px;">တယ်လီဖုန်း&nbsp;{{ $micInfo->phone }}</td>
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
            @if ($receiver != null && $receiver->SendTo != null)
                {!! $receiver->SendTo !!}
            @else
                <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;">မန်နေဂျင်းဒါရိုက်တာ</p>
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
                @if ($receiver != null && $receiver->ApproveLetter != null)
                    <span
                        style="text-align: justify; text-justify: inter-word;margin-left: 23px;">{!! $receiver->ApproveLetter !!}</span>
                @else
                    <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                        ကုမ္ပဏီ၏ <span class="finalApplyDate"></span> ရက်စွဲပါစာအမှတ်
                        {{ $application_head->ReferenceID }}
                    </span>
                @endif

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
                        <td> {{ $application_head->profile->investment_type->descriptionNameMM }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(ဃ) လုပ်ငန်းတည်နေရာ</td>
                        <td>{{ $application_head->profile->LocalAddress }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(င) လုပ်ငန်းအမျိုးအစား</td>
                        <td>{{ $application_head->profile->businessActivity->nameMM }}</td>
                    </tr>
                </table>
            @endif
            <br>
            @if ($receiver != null && $receiver->Description != null)
                <table style="margin-left: 30px; ">

                    <tr>
                        <td> {!! $receiver->Description !!}
                        </td>
                    </tr>
                </table>
            @else
                <table style="margin-left: 30px; ">

                    <tr>
                        <td><span>၂၊၊</span>
                            <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">
                                ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်း ကိစ္စနှင့်စပ်လျဉ်း၍ <span
                                    id="meetingDate"></span> နေ့တွင်ကျင်းပသော
                                မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ ({{ $application_head->meetingTimes }})
                                ကြိမ်မြောက် အစည်းအဝေးမှ အောက်ပါအတိုင်းဆုံးဖြတ်ခဲ့ပါသည်-</span>
                        </td>
                    </tr>
                </table>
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
                    <p class="ms-5">{!! $receiver->CopyTo !!} </p>
                @else
                    <span class="margin_left">ပြည်ထောင်စုဝန်ကြီးရုံး၊စီမံကိန်းနှင့်ဘဏ္ဍာရေးဝန်ကြီးဌာန</span><br>
                    <span class="margin_left">ညွန်ကြားရေးမှူးချုပ်၊ပြည်တွင်းအခွန်များဦးစီးဌာန</span><br>
                    <span class="margin_left">ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ(၃)၊ရင်းနှီးမြှုပ်နှံမှုနှင့်
                        ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span><br>
                    <span class="margin_left">ကုမ္ပဏီရေးရာဌာနခွဲ၊ရင်းနှီးမြှုပ်နှံမှုနှင့်
                        ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span><br>
                    <span class="margin_left">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်
                        ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span><br>
                    <span class="margin_left">ရုံးလက်ခံ</span><br>
                    <span class="margin_left">မျှောစာတွဲ</span><br>
                @endif
            </div>
            <div style="margin-top: 1300px;">
                <span class="finalApplyDate"></span> ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}
            </div>
            <div style="margin-top: 50px;">

                <table class="shareHolder">
                    <thead>
                        <tr>
                            <th><span class="">အမည်</span></th>
                            <th><span class="">နိုင်ငံ/နိုင်ငံသား</span></th>
                            <th><span class="">ရှယ်ယာအရေအတွက်</span></th>
                            <th><span class="">တစ်စုနှုန်းထား</span></th>
                            <th><span class="">ရှယ်ယာစုစုပေါင်းတန်ဖိုး</span></th>
                            <th><span class="">ရှယ်ယာပိုင်ဆိုင်မှုရာခိုင်နှုန်း</span> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($shareTransfer as $result)
                            <tr>
                                @if ($result->name != null)
                                    <td>{{ $result->name }}</td>
                                @elseif($result->CompanyName != null)
                                    <td>{{ $result->CompanyName }}</td>
                                @elseif($result->GovernmentName != null)
                                    <td> {{ $result->GovernmentName }}
                                    </td>
                                @endif
                                <td>{{ $result->country->CountryName }}</td>
                                <td>{{ $result->qty }}</td>
                                <td>{{ $result->rate }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}</td>
                                <td>{{ $result->total }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}</td>
                                <td>{{ $result->ratio }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </page>

</body>
<script>
    var yy = document.getElementById("meeting_Y").value;
    var mm = document.getElementById("meeting_M").value;
    var dd = document.getElementById("meeting_D").value;
    var dd = dd.replace(/^0+/, '');
    if (yy % 10 == 0) {
        var decade = " ပြည့်နှစ်၊ ";
    } else {
        var decade = " ခုနှစ်၊ ";
    }
    document.getElementById("meetingDate").innerHTML = uniConvert(yy) + decade + MonthNameMM(mm) + " " + uniConvert(
        dd) + " ရက်";
</script>

</html>
