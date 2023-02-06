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

            <table id="tb">
                <tr>
                    <th>
                        <img src="{{ asset('images/MIC-Logo.png') }}"
                            style="height:100px; width:130px; margin-left:40px; margin-top: 8px;">
                    </th>
                    <th>

                        <p style="margin-left:70px;font-size:18px; margin-top: 30px;">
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


            <table class="list_table" id="pad_left" style="margin-left:40px;font-size:1.1em;">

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
                    <td class="list_table alignLeft" style="width: 200px;">ခွင့်ပြုမိန့်/အတည်ပြုမိန့်
                        အမှတ် နှင့်ရက်စွဲ</td>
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
            <p style="font-size: 1.1em;">
                <span style="margin-left: 45px;">၈။</span>
                <span style="margin-left: 38px; text-align: justify; text-justify: inter-word;">အောက်ပါအတိုင်း
                    ဝန်ထမ်းတိုးမြှင့်ခွင့်ပြုကြောင်း အကြောင်းကြားပါသည်။
                </span>
            </p>


            <table class="list_table" id="pad_left" style="text-align: center; margin-left: 70px;">

                <tr class="list_table" style="text-align: center;">
                    <th class="list_table" style="width:80px;">စဉ်</th>
                    <th class="list_table alignLeft" style="width:70px;">ဝန်ထမ်း</th>
                    <th class="list_table" style="width:180px;">မူလအဆိုပြု</th>
                    <th class="list_table" style="width:100px;">ယခင်တိုးမြှင့်</th>
                    <th class="list_table" style="width:100px;">ယခုတိုးမြှင့်</th>
                    <th class="list_table" style="width:100px;">စုစုပေါင်း</th>
                </tr>
                <tr>
                    <td>(က)</td>
                    <td>ပြည်ပ</td>
                    <td id="foreignProposal"></td>
                    <td id="foreignPreviouseIncrease"></td>
                    <td id="foreignIncrease"></td>
                    <td id="foreignTotal"></td>
                </tr>
                <tr>
                    <td>(ခ)</td>
                    <td>ပြည်တွင်း</td>
                    <td id="localProposal"></td>
                    <td id="localPreviouseIncrease"></td>
                    <td id="localIncrease"></td>
                    <td id="localTotal"></td>
                </tr>


            </table>

            <br><br><br><br>

            <div class="margin_l_2">
                <span style="font-size:15px;">
                    ဥက္ကဋ္ဌ(ကိုယ်စား)
                    <br>
                    (အမည် အတွင်းရေးမှူး)
                </span>
            </div>

            <div class="margin_l_1">
                <span>မိတ္တူကို</span><br>
                <span class="margin_left">ရုံးလက်ခံ</span><br>
                <span class="margin_left">မျှောစာတွဲ</span><br>

            </div>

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
