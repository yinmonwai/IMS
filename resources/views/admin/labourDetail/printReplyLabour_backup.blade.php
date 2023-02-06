<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title></title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    </script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>

    <script type="text/javascript">
        window.print();
    </script>

    <style type="text/css">
        body {
            background: rgb(204, 204, 204);
        }

        #main-window[chromehidden*="toolbar"] #nav-bar {
            visibility: collapse;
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
            font-size: 13px;
        }



        .pad_left {
            padding-left: 15px;
        }




        .list_table {

            border-collapse: collapse;
            padding: 4px;

            margin-left: 10px;
            margin-top: 20px;
            height: 40px;

        }

        .list_table_head {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 4px;
            text-align: center;
            font-size: 12px;
        }



        .alignLeft {

            text-align: left;
        }


        .margin_l {
            margin-left: 82%;
        }

        .margin_l_2 {
            margin-left: 70%;
            text-align: center;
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

    <page size="A4">

        <div class="pad_left" style="position: relative;">
            <p
                style="position:absolute; top:3px; right:1px; width:150px; font-size: 1.15rem; text-align:center;  padding:8px;">
                <b>Work Permit</b>
            </p>

            <table id="tb">
                <tr>
                    <th>
                        <img src="{{ asset('images/MIC-Logo.png') }}"
                            style="height:100px; width:130px; margin-left:40px; margin-top: 6px;">
                    </th>
                    <th>

                        <p style="margin-left:60px;font-size:18px; margin-top: 25px;">
                            ပြည်ထောင်စုသမ္မတမြန်မာနိုင်ငံတော်
                            <br>
                            မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်
                            <br>
                            အမှတ်(၁)၊သစ္စာလမ်း၊ရန်ကင်းမြို့နယ်၊ရန်ကုန်မြို့
                        </p>
                    </th>
                </tr>
            </table>

            <input type="text" hidden id="approveLetterNo_sourceID"
                value="{{ $application_head->ApprovedLetterNo }}" />
            <input type="hidden" id="approveLetterNo" value="{{ $letter_head }}">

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

            <table class="list_table" id="pad_left" style="margin-left:30px;font-size:1.1em;">

                <tr class="list_table top">
                    <td class="list_table" style="width: 50px;">၁။</td>
                    <td class="list_table alignLeft" style="width: 200px;">ခွင့်ပြုစာအမှတ်</td>
                    <td class="list_table" style="width: 470px;" id="ApproveLetterNo"></td>
                </tr>

                <tr class="list_table top">
                    <td class="list_table" style="width: 50px;">၂။</td>
                    <td class="list_table alignLeft" style="width: 200px;"> ခွင့်ပြုရက်စွဲ</td>
                    <td class="list_table" style="width: 470px;" id="ApproveDate"></td>
                </tr>

                <tr class="list_table">
                    <td class="list_table" style="width: 50px;">၃။</td>
                    <td class="list_table alignLeft" style="width: 200px;">ကုမ္ပဏီအမည်</td>
                    <td class="list_table" style="width: 470px;">{{ $application_head->CompanyName }}</td>
                </tr>

                <tr class="list_table">
                    <td class="list_table" style="width: 50px;">၄။</td>
                    <td class="list_table alignLeft" style="width: 200px;">ခွင့်ပြုမိန့်/အတည်ပြုမိန့် အမှတ် နှင့်ရက်စွဲ
                    </td>
                    <td class="list_table" style="width: 470px;">{{ $application_head->PermitNo }} <span
                            id="PermitDate">
                    </td>
                </tr>

                <tr class="list_table">
                    <td class="list_table" style="width: 50px;">၅။</td>
                    <td class="list_table alignLeft" style="width: 200px;">ရင်းနှီးမြှုပ်နှံမှုပုံစံ</td>
                    <td class="list_table" style="width: 470px;">{{ $application_head->InvestmentType }}</td>
                </tr>

                <tr class="list_table">
                    <td class="list_table" style="width: 50px;">၆။</td>
                    <td class="list_table alignLeft" style="width: 200px;">လုပ်ငန်းတည်နေရာ</td>
                    <td class="list_table" style="width: 470px;">{{ $application_head->LocalAddress }}</td>
                </tr>

                <tr class="list_table">
                    <td class="list_table" style="width: 50px;">၇။</td>
                    <td class="list_table alignLeft" style="width: 200px;"> လုပ်ငန်းအမျိုးအစား</td>
                    <td class="list_table" style="width: 470px;">{{ $application_head->business_activity->nameMM }}
                    </td>
                </tr>


            </table>

            <p>
                <span style="margin-left: 35px;">၈။</span>
                <span
                    style="margin-left: 40px; text-align: justify; text-justify: inter-word;">နိုင်ငံခြားသားကျွမ်းကျင်သူ၏အချက်အလက်များ
                    -
                </span>
            </p>

            <table class="list_table" id="pad_left" style="text-align: center; margin-left:75px;">

                <tr class="list_table" style="text-align: center;">
                    <th class="list_table" style="width:60px;">စဉ်</th>
                    <th class="list_table alignLeft" style="width:150px;">အမည်</th>
                    <th class="list_table" style="width:180px;">နိုင်ငံကူးလက်မှတ်အမှတ်စဉ်</th>
                    <th class="list_table" style="width:100px;">နိုင်ငံသား</th>
                    <th class="list_table" style="width:100px;">ရာထူး</th>
                    <th class="list_table" style="width:100px;">ခန့်ထားမည့်ကာလ</th>
                </tr>
                @php
                    $i = 1;
                @endphp

                @foreach ($application_details as $ad)
                    <tr>

                        <td class="" style="width:60px;" id="no{{ $i }}"></td>
                        <td class=" alignLeft" style="width:150px;">{{ $ad->LabourName }}</td>
                        <td class="" style="width:180px;">{{ $ad->PassportNo }}</td>
                        <td class="" style="width:180px;">{{ $ad->nationality->NationalityName }}</td>
                        <td class="" style="width:180px;">{{ $ad->position->PositionName }}</td>
                        <td class="" style="width:180px;">
                            {{ $application_head->stay_extension->StayExtensionMM }}</td>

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

            <br><br>


            <span style="margin-left: 35px; fontsize:1.1em;">၉။</span>
            <span
                style="margin-left: 40px; text-align: justify; text-justify: inter-word;">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ
                ၅၁(က)နှင့်အညီ ခန့်ထားခွင့်ပြုပါသည်။
            </span></p>
            <br><br><br><br>

            <div class="margin_l_2">
                <span style="font-size: 15px;">
                    ဥက္ကဋ္ဌ(ကိုယ်စား)
                    <br>
                    (အမည်၊ အတွင်းရေးမှူး)
                </span>
            </div>

            <div class="margin_l_1">
                <span>ဖြန့်ဝေခြင်း</span><br>
                <span class="margin_left">လူဝင်မှုကြီးကြပ်ရေးနှင့် ပြည်သူ့အင်အားဝန်ကြီးဌာန</span><br>
                <span class="margin_left">အလုပ်သမားဝန်ကြီးဌာန</span><br>
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ လူဝင်မှုကြီးကြပ်ရေးဦးစီးဌာန</span><br>
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ အလုပ်သမားညွှန်ကြားရေးဦးစီးဌာန</span><br>
                <span class="margin_left">ဌာနဆိုင်ရင်ပူးပေါင်းလုပ်ငန်းအဖွဲ့</span><br>
                <span class="margin_left">ရန်ကုန်တိုင်းဒေသကြီး ဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများ
                    ညွှန်ကြားမှုဦးစီးဌာန</span>
            </div>
            <div class="margin_l_1">
                <span>မိတ္တူကို</span><br>
                <span class="margin_left">ရုံးလက်ခံ</span><br>
                <span class="margin_left">မျှောစာတွဲ</span><br>

            </div>
        </div>
    </page>

</body>

</html>
