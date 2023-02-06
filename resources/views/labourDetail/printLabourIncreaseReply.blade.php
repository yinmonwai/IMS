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
                    <b>ဝန်ထမ်းတိုးမြှင့်ခွင့်ပြုကြောင်း အကြောင်းကြားခြင်း</b>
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
                        <td style="width: 200px;">(ဃ) လုပ်ငန်းတည်နေရာ</td>
                        <td>{{ $application_head->profile->LocalAddress }}</td>
                    </tr>
                    <tr>
                        <td style="width: 200px;">(င) လုပ်ငန်းအမျိုးအစား</td>
                        <td>{{ $application_head->profile->businessActivity->nameMM }}</td>
                    </tr>
                </table>
            @endif

            <!-- <p>
                <span style="margin-left: 30px;">၂။</span>
                <span style="margin-left: 20px; text-align: justify; text-justify: inter-word;"> ကုမ္ပဏီက
                    ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ၅၁(က)နှင့်အညီ
                    အောက်ပါနိုင်ငံခြားသားများကို ခန့်အပ်ခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်
                    အကြောင်းကြားပါသည်-
                </span></p> -->
            <br>
            <p style="padding-left:30px;">
                <span>၂၊၊</span><span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">ကုမ္ပဏီက
                    ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်း ဝန်ထမ်းတိုးမြှင့်
                    ခွင့်ပြုကြောင်းအကြောင်းကြားပါသည်-</span>
            </p>




            <table style="margin-left: 90px; text-align:left;">
                <tr>
                    <th style="width: 120px;">စဉ်</th>
                    <th style="width: 120px;">ဝန်ထမ်း</th>
                    <th style="width: 120px;">မူလ</th>
                    <th style="width: 120px;">ယခင်တိုးမြှင့်</th>
                    <th style="width: 120px;">ယခုတိုးမြှင့် </th>
                    <th style="width: 120px;">စုစုပေါင်း(ဦး)</th>
                </tr>
                <tr>
                    <td style="width: 120px;">(က)</td>
                    <td style="width: 120px;">ပြည်တွင်း</td>
                    <td style="width: 120px;" id="localProposal"></td>
                    <td style="width: 120px;" id="localPreviouseIncrease"></td>
                    <td style="width: 120px;" id="localIncrease"></td>
                    <td style="width: 120px;" id="localTotal"></td>
                </tr>
                <tr>
                    <td style="width: 120px;">( ခ )</td>
                    <td style="width: 120px;">ပြည်ပ</td>
                    <td style="width: 120px;" id="foreignProposal"></td>
                    <td style="width: 120px;" id="foreignPreviouseIncrease"></td>
                    <td style="width: 120px;" id="foreignIncrease"></td>
                    <td style="width: 120px;" id="foreignTotal"></td>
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
                <span class="margin_left">ရုံးလက်ခံ</span><br>
                <span class="margin_left">မျှောစာတွဲ</span><br>

            </div>
    </page>
    <script>
        $(document).ready(function() {
            $('#foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
            $('#foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $foreignIncreaseNow }}) + ' ဦး');
            $('#foreignPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeignInc }}) +
                ' ဦး');
            $('#foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');

            $('#localPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocalInc }}) +
                ' ဦး');
            $('#localIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $localIncreaseNow }}) + ' ဦး');
            $('#localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');
            $('#localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');

        });
    </script>
</body>

</html>
