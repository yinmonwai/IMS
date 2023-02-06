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

        /* price table */
        .tb_price {
            width: 100%;
            margin-left: 30px;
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

        .approveTable {
            width: 100%;
            margin-left: 30px;
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid black;
            border-collapse: collapse;
        }

        .approveTable th,
        .approveTable td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
    </style>
</head>

<body>
    <script type="text/javascript"></script>
    <page size="A4">

        <div class="pad_left" style="position: relative; ">
            <table id="tb">
                <tr>
                    <td>
                        <img src="{{ asset('images/MIC-Logo.png') }}"
                            style="height:100px; width:130px; margin-left:40px;margin-bottom:20px;">
                    </td>
                    <td>
                        <p style="margin-left:70px;font-size:17px; text-align: center;">
                            {{ $micInfo->government }}
                            <br>
                            <b>{{ $micInfo->minestry }}</b>
                            <br>
                            {{ $micInfo->address }}
                        </p>
                    </td>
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

            <p style="margin-left: 20px;margin-bottom: 0px;">သို့</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">ပြည်ထောင်စုဝန်ကြီးရုံး</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">စီမံကိန်းနှင့်ဘဏ္ဍာရေးဝန်ကြီးဌာန</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">ပြည်ထောင်စုဝန်ကြီးရုံး</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">
                စီးပွားရေးနှင့်ကူးသန်းရောင်းဝယ်ရေးဝန်ကြီးဌာန</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">တာဝန်ခံအရာရှိ</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">ပြည်တွင်းအခွန်များဦးစီးဌာန</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">တာဝန်ခံအရာရှိ</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">အကောက်ခွန်ဦးစီးဌာန</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">တာဝန်ခံအရာရှိ</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">ကုန်သွယ်ရေးဦးစီးဌာန</p>
            <p style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
            <br>
            <p>
                <span style="margin-left: 30px;">အကြောင်းအရာ။</span>
                <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                    <b>ကုန်ချောပစ္စည်းများ ပြန်လည်တင်ပို့ခွင့် ပြုပါရန် တင်ပြ လာခြင်း ကိစ္စ</b>
                </span>
            </p>
            <p>
                <span style="margin-left: 30px;">ရည် ညွှန်း ချက် ။ </span>
                <span style="margin-left: 30px; text-align: justify; text-justify: inter-word;">
                    <span style="margin-right: 15px;">(၁)</span>မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ <span
                        id="Form6PermitDate"></span> ရက်စွဲပါစာအမှတ်၊ {{ $item_data->PermitNo }}<br>
                </span>
                <span style="margin-left: 164px; text-align: justify; text-justify: inter-word;">
                    <span style="margin-right: 15px;">(၂)</span>ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                    ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}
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
                        <td>{{ $application_head->InvestmentType }}</td>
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
                        <td>{{ $application_head->profile->InvestmentType }}</td>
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
            <p>
                <span style="margin-left: 30px;">၂။</span>
                <span style="margin-left: 20px; text-align: justify; text-justify: inter-word;">
                    ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းကိစ္စနှင့် စပ်လျဉ်း၍ ကုန်ချောပစ္စည်း များအား
                    သက်ဆိုင်ရာဌာနများ၏ လုပ်ထုံးလုပ်နည်းများနှင့်အညီ အောက်ပါအတိုင်း ပြည်ပသို့
                    ပြန်လည်တင်ပို့ခွင့်ပြုပါသည်-
                </span>
            </p>

            <table class="approveTable" style="width:95%;">
                <tr>
                    <th>Invoice No and Date</th>
                    <th>အမေရိကန်ဒေါ်လာ</th>
                </tr>
                @foreach ($invoices as $val)
                    <tr>
                        <td>{{ $val->InvoiceNo }}/ {{ $val->InvoiceDate }}</td>
                        <td>{{ $val->Amount }} $</td>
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
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန</span><br>
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ အကောက်ခွန်ဦးစီးဌာန</span><br>
                <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ ကုန်သွယ်ရေးဦးစီးဌာန</span><br>
                <span class="margin_left">ရုံးလက်ခံ၊မျှောစာတွဲ</span><br>
            </div>

            <table class="tb_price {{ $products->count() == 0 ? 'd-none' : '' }}"
                style="margin-top: 60em;width:95%;">
                <tr>
                    <th colspan="8">ပြည်ပသို့တင်ပို့မည့် ကုန်ချောပစ္စည်း</th>
                </tr>
                <tr>
                    <th>No</th>
                    <th>Description</th>
                    <th>HS Code</th>
                    <th>Unit</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Amount</th>
                </tr>
                @php
                    $i = 1;
                    $total = 0;
                @endphp
                @foreach ($products as $val)
                    @php
                        $total += $val->ExportAmount;
                    @endphp
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $val->Description }}</td>
                        <td>{{ $val->code }}</td>
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->ExportQty }}</td>
                        <td>{{ $val->ExportPrice }} $</td>
                        <td>{{ $val->ExportAmount }} $</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="6" class="text-center">စုစုပေါင်း</td>
                    <td colspan="1">{{ $total }} $</td>
                </tr>
            </table>
    </page>
</body>

</html>
