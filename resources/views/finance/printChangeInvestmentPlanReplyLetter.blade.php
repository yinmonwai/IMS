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

        .investmentPlan {
            text-align: center;
            border: 1px solid;
            width: 100%;
            border-collapse: collapse;
        }

        .investmentPlan th,
        .investmentPlan td {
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
                <div style="margin-left: 30px;">
                    {!! $receiver->Description !!}
                </div>
            @else
                <table style="margin-left: 30px; ">
                    <tr>
                        <td><span>၂၊၊</span>
                            <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">
                                ကုမ္ပဏီက စုစုပေါင်းမတည်ငွေရင်းပမာဏ ပြောင်းလဲခြင်းမရှိပဲ
                                ရင်းနှီးမြှုပ်နှံထည့်ဝင်သည့်ပုံစံ ပြင်ဆင်ခွင့်ပြုပါရန် ရည်ညွှန်းပါစာဖြင့်
                                တင်ပြလာသည့်ကိစ္စနှင့်စပ်လျဉ်း၍ ရင်းနှီးမြှုပ်နှံမှုကိုအောက်ပါအတိုင်း
                                ပြင်ဆင်ခွင့်ပြုလိုက်သည်-
                            </span>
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
                    <span class="margin_left">မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်</span><br>
                    <span class="margin_left">ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ(၁)၊
                        ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span><br>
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
                <table class="investmentPlan">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 20%">
                                <span class="">အမျိုးအစား</span>
                            <th rowspan="1" colspan="3" style="width: 40%">
                                <span class="">မူလထည့်ဝင်မှုပုံစံ</span>
                            <th rowspan="1" colspan="3" style="width: 40%">
                                <span class="">ပြင်ဆင်မည့်ထည့်ဝင်မှုပုံစံ</span>
                            </th>

                        </tr>
                        <tr>
                            <th colspan="1">
                                <span class="">မြန်မာကျပ်ငွေပမာဏ </span>
                            </th>
                            <th colspan="1">
                                <span class="">အမေရိကန်ဒေါ်လာပမာဏ</span>
                            </th>
                            <th colspan="1">
                                <span class="">စုစုပေါင်းပမာဏ
                                    {{ $capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span>
                            </th>
                            <th colspan="1">
                                <span class="">မြန်မာကျပ်ငွေပမာဏ </span>
                            </th>
                            <th colspan="1">
                                <span class="">အမေရိကန်ဒေါ်လာပမာဏ </span>
                            </th>
                            <th colspan="1">
                                <span class="">စုစုပေါင်းပမာဏ
                                    {{ $capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> <span class="">ငွေသား </span> </td>
                            <td>{{ $capitalHistory->cashMMK }}</td>
                            <td>{{ $capitalHistory->cashUSD }}</td>
                            <td>{{ $capitalHistory->cashTotal }}</td>
                            <td>{{ $capital->cashMMK }}</td>
                            <td>{{ $capital->cashUSD }}</td>
                            <td>{{ $capital->cashTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> </td>
                            <td>{{ $capitalHistory->machineMMK }}</td>
                            <td>{{ $capitalHistory->machineUSD }}</td>
                            <td>{{ $capitalHistory->machineTotal }}</td>
                            <td>{{ $capital->machineMMK }}</td>
                            <td>{{ $capital->machineMMK }}</td>
                            <td>{{ $capital->machineTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="">ကုန်ကြမ်းပစ္စည်းများ</span></td>
                            <td>{{ $capitalHistory->rawMMK }}</td>
                            <td>{{ $capitalHistory->rawUSD }}</td>
                            <td>{{ $capitalHistory->rawTotal }}</td>
                            <td>{{ $capital->rawMMK }}</td>
                            <td>{{ $capital->rawUSD }}</td>
                            <td>{{ $capital->rawTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> </td>
                            <td>{{ $capitalHistory->constructionMMK }}</td>
                            <td>{{ $capitalHistory->constructionUSD }}</td>
                            <td>{{ $capitalHistory->constructionTotal }}</td>
                            <td>{{ $capital->constructionMMK }}</td>
                            <td>{{ $capital->constructionUSD }}</td>
                            <td>{{ $capital->constructionTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="">စက်တပ်ယာဉ်များ</span> </td>
                            <td>{{ $capitalHistory->vehicleMMK }}</td>
                            <td>{{ $capitalHistory->vehicleUSD }}</td>
                            <td>{{ $capitalHistory->vehicleTotal }}</td>
                            <td>{{ $capital->vehicleMMK }}</td>
                            <td>{{ $capital->vehicleUSD }}</td>
                            <td>{{ $capital->vehicleTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span> </td>
                            <td>{{ $capitalHistory->buildingMMK }}</td>
                            <td>{{ $capitalHistory->buildingUSD }}</td>
                            <td>{{ $capitalHistory->buildingTotal }}</td>
                            <td>{{ $capital->buildingMMK }}</td>
                            <td>{{ $capital->buildingUSD }}</td>
                            <td>{{ $capital->buildingTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> </td>
                            <td>{{ $capitalHistory->furnitureMMK }}</td>
                            <td>{{ $capitalHistory->furnitureUSD }}</td>
                            <td>{{ $capitalHistory->furnitureTotal }}</td>
                            <td>{{ $capital->furnitureMMK }}</td>
                            <td>{{ $capital->furnitureUSD }}</td>
                            <td>{{ $capital->furnitureTotal }}</td>
                        </tr>
                        <tr>
                            <td> <span class="">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                    မူပိုင်ခွင့်
                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> </td>
                            <td>{{ $capitalHistory->intellectualUSD }}</td>
                            <td>{{ $capitalHistory->intellectualMMK }}</td>
                            <td>{{ $capitalHistory->intellectualTotal }}</td>
                            <td>{{ $capital->intellectualMMK }}</td>
                            <td>{{ $capital->intellectualUSD }}</td>
                            <td>{{ $capital->intellectualTotal }}</td>
                        </tr>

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
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
    </page>

</body>

</html>
