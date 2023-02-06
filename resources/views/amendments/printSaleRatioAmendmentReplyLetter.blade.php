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
            {!! $receiver->SendTo !!}
            <br>
            <p>
                <span style="margin-left: 30px;">အကြောင်းအရာ။</span>
                <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                    <b>ကော်မရှင်ခွင့်ပြုမိန့်ပါ ရောင်းချမှုရာခိုင်နှုန်း ပြောင်းလဲခွင့်ပြုကြောင်းအကြောင်းကြားခြင်း</b>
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
            <div style="margin-left: 38px;">
                {!! $receiver->Description !!}
            </div>



            <div class="margin_l_2">
                <span>
                    {{ $micInfo->adminPosition }}
                    <br>
                    ({{ $micInfo->adminName }})
                </span>
            </div>
            <div class="margin_l_1">
                <span>မိတ္တူကို</span><br>
                {!! $receiver->CopyTo !!}
            </div>
    </page>

</body>
@php
    $localSale = 0;
    $foreignSale = 0;
    if ($saleRatioAmend->local_sale_ratio != null) {
        $localSale = $saleRatioAmend->local_sale_ratio;
    }
    if ($saleRatioAmend->foreign_sale_ratio != null) {
        $foreignSale = $saleRatioAmend->foreign_sale_ratio;
    }
@endphp
<script>
    $(document).ready(function() {

        let localSale = {{ $localSale }};
        let foreignSale = {{ $foreignSale }};
        if (localSale != 0) {
            $('.localReplySale').text('ပြည်တွင်း' + myanmarNumToWord.convertToBurmeseNumber(localSale) + '% ');
        }
        if (foreignSale != 0) {
            $('.foreignReplySale').text('ပြည်ပ' + myanmarNumToWord.convertToBurmeseNumber(foreignSale) + '% ');
        }
    });
</script>

</html>
