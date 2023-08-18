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

            <input type="text" hidden id="count1" value="{{ $taxexempted[0]->count }}" />
            <input type="text" hidden id="count2" value="{{ $tax[0]->count }}" />
            <input type="text" hidden id="amount1" value="{{ $taxexempted[0]->amount }}" />
            <input type="text" hidden id="amount2" value="{{ $tax[0]->amount }}" />

            <script type="text/javascript">
                $(document).ready(function() {
                    var count1 = document.getElementById("count1").value;
                    document.getElementById("taxExemptedCount").innerHTML = uniConvert(count1);

                    var count2 = document.getElementById("count2").value;
                    document.getElementById("taxCount").innerHTML = uniConvert(count2);

                    var amount1 = document.getElementById("amount1").value;
                    document.getElementById("taxExemptedAmount").innerHTML = uniConvert(amount1);

                    var amount2 = document.getElementById("amount2").value;
                    document.getElementById("taxAmount").innerHTML = uniConvert(amount2);
                });
            </script>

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
            {{-- <div style="margin-left: 50px;margin-top: 0px;margin-bottom: 0px;">
                @if ($receiver != null)
                    {!! $receiver->SendTo !!}
                @endif
            </div>  --}}
            <p style="margin-left: 20px;margin-bottom: 0px;">သို့</p>
            @if ($receiver != null && $receiver->SendTo != null)
                {!! $receiver->SendTo !!}
            @else
                <p style="margin-left: 70px;margin-top: 0px;margin-bottom: 0px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                <p style="margin-left: 70px;margin-top: 0px;margin-bottom: 0px;">
                    @if ($application_head->status_id == 9)
                        {{ $application_head->CompanyName }}
                    @else
                        {{ $application_head->profile->CompanyName }}
                    @endif
                </p>
            @endif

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
            <p>
                @if ($receiver != null && $receiver->Description != null)
                    <p style="line-height: 2; margin-left: 30px;">{!! $receiver->Description !!}</p>
                @else
                    <span style="margin-left: 30px;">၂။</span>
                    <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">ကုမ္ပဏီက
                        ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်းခွင့်ပြုကြောင်း အကြောင်းကြားပါသည်-
                    </span>
                @endif
            </p>

            <table class="approveTable" style="width:95%;">
                <tr>
                    <th>စဉ်</th>
                    <th>ပစ္စည်းအရေအတွက်</th>
                    <th>တန်ဖိုး</th>
                    <th>မှတ်ချက်</th>
                </tr>
                <tr>
                    <td>(က)</td>
                    <td><span id="taxExemptedCount"></span> မျိုး</td>
                    <td><span id="taxExemptedAmount"></span> $</td>
                    <td>မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ပုဒ်မ ၇၇
                        ({{ Request::route()->getName() === 'machineForm6ReplyLetter' ? 'က' : 'ခ' }}) အရ အခွန်အကောက်
                        ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့် ပြုသည်။</td>
                </tr>
                <tr style="display: {{ $tax[0]->count == 0 ? 'none' : '' }};">
                    <td>(ခ)</td>
                    <td><span id="taxCount"></span> မျိုး</td>
                    <td><span id="taxAmount"></span> $</td>
                    <td>အခွန်အကောက်ပေးဆောင်တင်သွင်းရန်။</td>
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
                @if ($receiver != null && $receiver->CopyTo != null)
                    {!! $receiver->CopyTo !!}
                @else
                    <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန</span><br>
                    <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ အကောက်ခွန်ဦးစီးဌာန</span><br>
                    <span class="margin_left">ညွှန်ကြားရေးမှူးချုပ်၊ ကုန်သွယ်ရေးဦးစီးဌာန</span><br>
                    <span class="margin_left">ရုံးလက်ခံ၊မျှောစာတွဲ</span><br>
                @endif
            </div>

            @php
                if (Request::route()->getName() === 'machineForm6.print') {
                    $item1 = $machineItems;
                    $item2 = $buildingItems;

                    $item1Tax = $machineItemTax;
                    $item2Tax = $buildingItemTax;

                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း/လုပ်ငန်းသုံး ပစ္စည်းစာရင်း';
                    $thead2 = 'ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း';

                    $des = 'ပြည်ပမှ အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းမည့် စက်ပစ္စည်း၊ လုပ်ငန်းသုံးပစ္စည်း၊ ဆောက်လုပ်ရေးသုံးပစ္စည်း စာရင်း';
                    $desTax = 'ပြည်ပမှ အခွန်ပေးဆောင်၍ တင်သွင်းမည့် စက်ပစ္စည်း၊ လုပ်ငန်းသုံးပစ္စည်း၊ ဆောက်လုပ်ရေးသုံးပစ္စည်း စာရင်း';
                } else {
                    $item1 = $raws;

                    $item1Tax = $rawTax;

                    $thead1 = 'ကုန်ကြမ်းပစ္စည်း စာရင်း';

                    $des = 'ပြည်ပမှ အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်း စာရင်း';
                    $desTax = 'ပြည်ပမှ အခွန်ပေးဆောင်၍ တင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်း စာရင်း';
                }
            @endphp

            <p style="margin-top: 80em;">
                <span style="margin-left: 35px;">၃။ </span>
                <span style="margin-left: 40px; text-align: justify; text-justify: inter-word;">{{ $des }}
                </span>
            </p>

            <table class="tb_price " style="display: {{ $item1->count() == 0 ? 'none' : '' }}; width:95%;">
                <tr>
                    <th colspan="7">
                        {{ $thead1 }}
                    </th>
                </tr>
                <tr>
                    <th>No</th>
                    <th>Description/ HS Code</th>
                    <th>Unit</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total Price</th>
                    <th>Country of <br> Origin</th>
                </tr>
                @php
                    $i = 1;
                    $total = 0;
                    $total_all = 0;

                @endphp
                @foreach ($item1 as $val)
                    @php
                        $qty = $val->Qty;
                        $unitPrice = $val->UnitPrice;
                        $subTotal = $qty * $unitPrice;
                        $total += $subTotal;
                    @endphp
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->Qty }}</td>
                        <td>{{ $val->UnitPrice }} $</td>
                        <td>{{ $subTotal }} $</td>
                        <td>{{ $val->country->CountryName }}</td>
                    </tr>
                @endforeach
                @php
                    $total_all += $total;
                @endphp
                <tr>
                    <td colspan="5" style="text-align: center;">Total value</td>
                    <td colspan="1">{{ $total }} $</td>
                    <td></td>
                </tr>
            </table>
            @if (Request::route()->getName() === 'machineForm6.print')
                <table class="tb_price" style="display: {{ $item2->count() == 0 ? 'none' : '' }}; width:95%;">
                    <tr>
                        <th colspan="7">
                            {{ $thead2 }}
                        </th>
                    </tr>
                    <tr class="tb_price_subhead">
                        <th>No</th>
                        <th>Description/ HS Code</th>
                        <th>Unit</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total Price</th>
                        <th>Country of <br> Origin</th>
                    </tr>
                    @php
                        $i = 1;
                        $total = 0;
                        $total_all = 0;
                    @endphp
                    @foreach ($item2 as $val)
                        @php
                            $qty = $val->Qty;
                            $unitPrice = $val->UnitPrice;
                            $subTotal = $qty * $unitPrice;
                            $total += $subTotal;
                            $total_all += $total;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $val->UnitPrice }} $</td>
                            <td>{{ $subTotal }} $</td>
                            <td>{{ $val->country->CountryName }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="5" style="text-align: center;">Total value</td>
                        <td colspan="1">{{ $total }} $</td>
                        <td></td>
                    </tr>
                </table>
            @endif
    </page>
</body>

</html>
