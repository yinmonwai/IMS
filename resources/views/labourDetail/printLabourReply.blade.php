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

            {{-- <input type="text" hidden id="approveLetterNo" value="{{ $letter_head }}" />
            <input type="text" hidden id="approveLetterNo_sourceID"
                value="{{ $application_head->ApprovedLetterNo }}" />

            <input type="text" hidden id="approveDate_Y"
                value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
            <input type="text" hidden id="approveDate_M"
                value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
            <input type="text" hidden id="approveDate_D"
                value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" /> --}}

            {{-- <input type="text" hidden id="permit_Y"
                value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
            <input type="text" hidden id="permit_M"
                value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
            <input type="text" hidden id="permit_D"
                value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" /> --}}

            {{-- <input type="text" hidden id="applicantCount" value="{{ $application_details->count() }}" /> --}}

            {{-- <input type="text" hidden id="final_Y"
                value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('Y') }}" />
            <input type="text" hidden id="final_M"
                value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('m') }}" />
            <input type="text" hidden id="final_D"
                value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('d') }}" /> --}}

            {{-- <script type="text/javascript">
                $(document).ready(function() {
                    var count = document.getElementById("applicantCount").value;
                    document.getElementById("count").innerHTML = uniConvert(count);
                });
            </script> --}}

            <table class="" id="pad_left">

                <tr class=" ">
                    <td style="width: 500px;padding-left:20px;">တယ်လီဖုန်း&nbsp;-{{ $micInfo->phone }}</td>
                    <!-- <p style="margin-right:50px;">စာအမှတ်၊ <span id="ApproveLetterNo"></span></p> -->

                    <td style="width: 500px;text-align:right;">စာအမှတ်၊ <span id="ApproveLetterNo"
                            style="padding-right:40px;">{{$letter_head}}{{en2mm($application_head->ApprovedLetterNo) }}</span></td>
                </tr>
                <tr class=" ">
                    <td style="width: 500px;padding-left:20px;">
                        ဖက်(စ်)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-{{ $micInfo->fax }}</td>
                    <td style="width: 500px;text-align:right;">
                        {{-- <span id="ApproveDate" style="padding-right:44px;">ရက်စွဲ၊</span> --}}
                        @php
                            $year = en2mm(\Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y'));
                            $month = formatMonth(\Carbon\Carbon::parse($application_head->ApprovedDate)->format('m'));
                            $day = en2mm(\Carbon\Carbon::parse($application_head->ApprovedDate)->format('d'));
                        @endphp
                        <span style="padding-right:44px;">{{ $application_head->ApprovedDate ? $year.' ခုနှစ်၊ '.$month.' '.$day.'ရက်' : '' }}</span>
                    </td>
                    {{-- <td style="text-align: right;padding-right:40px;">ရက်စွဲ၊ <span id="ApproveDate">{{ formatDateMM($application_head->ApprovedDate) }}</span></td> --}}
                </tr>
            </table>
            <p style="margin-left: 30px;margin-bottom: 0px;">သို့</p>
            <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;">တာဝန်ခံအရာရှိ</p>
            <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;"> လူဝင်မှုကြီးကြပ်ရေးဦးစီးဌာန</p>
            <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;">တာဝန်ခံအရာရှိ</p>
            <p style="margin-left: 93px;margin-top: 0px;margin-bottom: 0px;"> အလုပ်သမားညွှန်ကြားရေးဦးစီးဌာန</p>
            <br>
            <p>
                <span style="margin-left: 30px;">အကြောင်းအရာ။</span>
                <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                    <b>နိုင်ငံခြားသားကျွမ်းကျင်သူ <span id="count">{{ en2mm($application_details->count()) }}</span> ဦး ခန့်အပ်ခွင့်ပြုကြောင်း
                        အကြောင်းကြားခြင်း</b>
                </span>
            </p>

            <p>
                <span style="margin-left: 30px;">ရည် ညွှန်း ချက် ။ </span>
                <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                    ကုမ္ပဏီ၏ <span class="finalApplyDate"></span> ရက်စွဲပါစာအမှတ် {{ en2mm($application_head->ReferenceID) }}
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
                        <td>{{ en2mm($application_head->PermitNo) }} <span id="PermitDate">(
                            {{formatDateMM($application_head->PermitDate)}} )</span></td>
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
                        <td>{{ $application_head->status_id == 9 ? $application_head->profile->BusinessTypeDes : '' }}</td>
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
                        <td>{{ en2mm($application_head->profile->PermitNo) }}
                            <span>
                                {{$application_head->profile->PermitDate ? '( '.formatPeriodMM(DateTime::createFromFormat('Y-m-d',  $application_head->profile->PermitDate)->format('d-m-Y')).')' : ''}}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</td>
                        <td>{{ $application_head->profile->investment_type->descriptionNameMM }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(ဃ) လုပ်ငန်းတည်နေရာ</td>
                        {{-- <td>{{ $application_head->profile->LocalAddress }}</td> --}}
                        <td>{{ $application_head->profile->permit_land->LandName }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(င) လုပ်ငန်းအမျိုးအစား</td>
                        <td>{{ $application_head->profile->BusinessTypeDes }}</td>
                    </tr>
                </table>
            @endif
            <br>
            <table style="margin-left: 30px; ">
                <tr>
                    {{-- @if ($application_head->application_detail_labours->count() == 1)
                        @foreach ($application_head->application_detail_labours as $ad)
                            <td><span>၂၊၊</span><span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် {{$ad->nationality->NationalityName}} နိုင်ငံသား၊ {{$ad->LabourName}} (P.P No - {{$ad->PassportNo}})၊ {{$ad->position->PositionName}} ကို မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၁၊ ပုဒ်မခွဲ(က) နှင့်အညီ {{$application_head->stay_extension != null ? $application_head->stay_extension->StayExtensionMM : ' '}}ခန့်အပ်ခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန် အကြောင်းကြားပါသည်။</span></td>
                        @endforeach
                    @else --}}
                    <td><span>၂၊၊</span><span
                            style="margin-left: 40px; text-align: justify; text-justify: inter-word;">ကုမ္ပဏီက
                            ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၁၊
                            ပုဒ်မခွဲ(က) နှင့်အညီ အောက်ပါနိုင်ငံခြားသားများကို
                            {{ $application_head->stay_extension != null ? $application_head->stay_extension->StayExtensionMM : ' ' }}
                            ခန့်အပ်ခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန် အကြောင်းကြားပါသည်-</span>
                    </td>
                    {{-- @endif --}}
                </tr>
            </table>

            <table style="margin-left: 70px; text-align:left;" class="list_table">
                <tr class="list_table">
                    <th style="width: 50px;" class="list_table">စဉ်</th>
                    <th style="width: 120px;" class="list_table">နိုင်ငံခြားသားအမည်</th>
                    <th style="width: 120px;" class="list_table">နိုင်ငံသား</th>
                    <th style="width: 120px;" class="list_table">နိုင်ငံကူး လက်မှတ် </th>
                    <th style="width: 120px;" class="list_table">ရာထူး</th>
                    <th style="width: 120px;" class="list_table">ခန့်ထားမည့်ကာလ</th>
                </tr>
                @php
                    $i = 1;
                @endphp
                @foreach ($application_details as $ad)
                    <tr class="list_table">
                        <td style="width: 50px;" id="no{{ $i }}">(က)</td>
                        <td style="width: 120px;" class="list_table">{{ $ad->LabourName }}</td>
                        <td style="width: 120px;" class="list_table">{{ $ad->nationality->NationalityName }}</td>
                        <td style="width: 120px;" class="list_table">{{ $ad->PassportNo }}</td>
                        <td style="width: 120px;" class="list_table">{{ $ad->position->PositionName }}</td>
                        {{-- @if ($application_head->status_id == 9) --}}
                            <td style="width: 120px;" class="list_table">
                                {{ $ad->application_head->stay_extension?->StayExtensionMM }}</td>
                        {{-- @endif --}}
                        <script type="text/javascript">
                            var i = <?php echo $i; ?>;
                            $('#no' + i + '').text(MMWord(i));

                            function MMWord(n) {
                                switch (n) {
                                    case 1:
                                        return "(က)"
                                        break;
                                    case 2:
                                        return "(ခ)"
                                        break;
                                    case 3:
                                        return "(ဂ)"
                                        break;
                                    case 4:
                                        return "(ဃ)"
                                        break;
                                    case 5:
                                        return "(င)"
                                        break;

                                }
                            }
                        </script>
                    </tr>
                @endforeach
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
                @if ($application_head->status_id != 9)
                    <span class="margin_left">{{ $application_head->profile->CompanyName }}</span><br>
                @else
                    <span class="margin_left">{{ $application_head->CompanyName }}</span><br>
                @endif
                <span class="margin_left">ရုံးလက်ခံ</span><br>
                <span class="margin_left">မျှောစာတွဲ</span><br>

            </div>
    </page>


</body>

</html>
