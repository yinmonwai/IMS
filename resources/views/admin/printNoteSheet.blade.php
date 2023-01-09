<!DOCTYPE html>
<html>
@php
    $isMachineForm6 = Request::route()->getName() === 'printMachineForm6NS';
    $isRawForm6 = Request::route()->getName() === 'printRawForm6NS';
@endphp

<head>
    <meta charset="utf-8">
    <script type="text/javascript" src="{{ asset('https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/notesheet.js') }}"></script>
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

        .line_high {
            line-height: 30px;
        }

        /* price table */
        .tb_price {
            width: 95%;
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

        .requestTable {
            text-align: center;
            border: 1px solid;
            width: 85%;
            border-collapse: collapse;
        }

        .requestTable th,
        .requestTable td {
            border: 1px solid;
            border-collapse: collapse;
        }
    </style>
</head>

<body>
    <script type="text/javascript"></script>
    <page size="A4">

        <div class="pad_left" style="position: relative; ">

            <div style="margin-left:30px;padding-top:20px;">
                <p>(ရုံးအတွင်းစာအကျဉ်းချုပ် </p>
                <p>(သို့မဟုတ်) စာကြမ်းရေးရန်အတွက်)</p>
            </div>

            <input type="text" hidden id="date_Y" value="{{ \Carbon\Carbon::parse(now())->format('Y') }}" />
            <input type="text" hidden id="date_M" value="{{ \Carbon\Carbon::parse(now())->format('m') }}" />
            <input type="text" hidden id="date_D" value="{{ \Carbon\Carbon::parse(now())->format('d') }}" />

            <input type="text" hidden id="permit_Y"
                value="{{ \Carbon\Carbon::parse($application_head->profile->PermitDate)->format('Y') }}" />
            <input type="text" hidden id="permit_M"
                value="{{ \Carbon\Carbon::parse($application_head->profile->PermitDate)->format('m') }}" />
            <input type="text" hidden id="permit_D"
                value="{{ \Carbon\Carbon::parse($application_head->profile->PermitDate)->format('d') }}" />

            <input type="text" hidden id="construct_from_Y"
                value="{{ \Carbon\Carbon::parse($date->construction_date_from)->format('Y') }}" />
            <input type="text" hidden id="construct_from_M"
                value="{{ \Carbon\Carbon::parse($date->construction_date_from)->format('m') }}" />
            <input type="text" hidden id="construct_from_D"
                value="{{ \Carbon\Carbon::parse($date->construction_date_from)->format('d') }}" />

            <input type="text" hidden id="construct_to_Y"
                value="{{ \Carbon\Carbon::parse($date->construction_date_to)->format('Y') }}" />
            <input type="text" hidden id="construct_to_M"
                value="{{ \Carbon\Carbon::parse($date->construction_date_to)->format('m') }}" />
            <input type="text" hidden id="construct_to_D"
                value="{{ \Carbon\Carbon::parse($date->construction_date_to)->format('d') }}" />

            <input type="text" hidden id="inv_from_Y"
                value="{{ \Carbon\Carbon::parse($invPeriodDateFrom->InvestmentStartDate)->format('Y') }}" />
            <input type="text" hidden id="inv_from_M"
                value="{{ \Carbon\Carbon::parse($invPeriodDateFrom->InvestmentStartDate)->format('m') }}" />
            <input type="text" hidden id="inv_from_D"
                value="{{ \Carbon\Carbon::parse($invPeriodDateFrom->InvestmentStartDate)->format('d') }}" />

            <input type="text" hidden id="inv_to_Y"
                value="{{ \Carbon\Carbon::parse($invPeriodDateTo->InvestmentEndDate)->format('Y') }}" />
            <input type="text" hidden id="inv_to_M"
                value="{{ \Carbon\Carbon::parse($invPeriodDateTo->InvestmentEndDate)->format('m') }}" />
            <input type="text" hidden id="inv_to_D"
                value="{{ \Carbon\Carbon::parse($invPeriodDateTo->InvestmentEndDate)->format('d') }}" />


            <input type="text" hidden id="commercial_to_Y"
                value="{{ \Carbon\Carbon::parse($application_head->profile->CommercialDate)->format('Y') }}" />
            <input type="text" hidden id="commercial_to_M"
                value="{{ \Carbon\Carbon::parse($application_head->profile->CommercialDate)->format('m') }}" />
            <input type="text" hidden id="commercial_to_D"
                value="{{ \Carbon\Carbon::parse($application_head->profile->CommercialDate)->format('d') }}" />

            <p style="width: 97%;text-align:right;">ရက်စွဲ၊ <span id="dateYmd"></span></p>

            <table>
                <tr>
                    <td style="width:200px;vertical-align:top;">
                        <span style="margin-left:30px;">အကြောင်းအရာ။</span>
                    </td>

                    <td><span>{{ $application_head->profile->CompanyName }}က {{ $application_head->subject }} ကိစ္စ
                            ။</span></td>
                </tr>
            </table>

            <table style="margin-left: 30px;line-height:35px;">
                <tr>
                    <td style="width: 40px; vertical-align:top">၁။</td>
                    <td style="width: 250px; vertical-align:top">ကုမ္ပဏီအမည် -</td>

                    <td style="width:500px;">{{ $application_head->profile->CompanyName }} <br>
                        {{ $application_head->profile->investment_type->descriptionNameMM }} <br>
                        @foreach ($application_head->profile->share_holder as $result)
                            @if ($result->type == 'Individual')
                                {{ $result->name }} ({{ $result->country->CountryName }}) ( {{ $result->ratio }}%)
                            @elseif($result->type == 'Company')
                                {{ $result->CompanyName }} ({{ $result->country->CountryName }})
                                ({{ $result->ratio }}%)
                            @else
                                {{ $result->GovernmentName }} ({{ $result->country->CountryName }})
                                ({{ $result->ratio }}%)
                            @endif
                            <br>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၂။</td>
                    <td style="width: 250px; vertical-align:top">လုပ်ငန်းအမျိုးအစား -</td>
                    <td>{{ $application_head->profile->businessActivity->nameMM }}</td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၃။</td>
                    <td style="width: 250px; vertical-align:top">အတည်ပြုမိန့်အမှတ် -</td>
                    <td>({{ $application_head->profile->PermitNo }} ) <span id="PermitDate"></span></td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၄။</td>
                    <td style="width: 250px; vertical-align:top">တည်နေရာ -</td>
                    <td>{{ $application_head->permit_land->LandName }}</td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၅။</td>
                    <td style="width: 250px; vertical-align:top">စုစုပေါင်းမတည်ငွေရင်းပမာဏ -</td>
                    <td>အမေရိကန်ဒေါ်လာ ၀.၃၉၇ သန်းအပါအဝင်ကျပ်သန်းပေါင်း၅၆၇၁</td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၆။</td>
                    <td style="width: 250px; vertical-align:top">တည်ဆောက်ရေးကာလ -</td>
                    @php
                        $construction = '';
                        $i = 0;
                        $count = $constructionPeriod->count();
                        foreach ($constructionPeriod as $result) {
                            if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null) {
                                if (++$i == $count) {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်' . en2mmNumber($result->ConstructionMonth) . 'လ' . en2mmNumber($result->ConstructionDay) . 'ရက်';
                                } else {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်' . en2mmNumber($result->ConstructionMonth) . 'လ' . en2mmNumber($result->ConstructionDay) . 'ရက် +';
                                }
                            } elseif ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null) {
                                if (++$i == $count) {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်' . en2mmNumber($result->ConstructionMonth) . 'လ';
                                } else {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်' . en2mmNumber($result->ConstructionMonth) . 'လ+';
                                }
                            } elseif ($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null) {
                                if (++$i == $count) {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်' . en2mmNumber($result->ConstructionDay) . 'ရက်';
                                } else {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်' . en2mmNumber($result->ConstructionDay) . 'ရက်+';
                                }
                            } elseif ($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null) {
                                if (++$i == $count) {
                                    $construction .= en2mmNumber($result->ConstructionMonth) . 'လ' . en2mmNumber($result->ConstructionDay) . 'ရက်';
                                } else {
                                    $construction .= en2mmNumber($result->ConstructionMonth) . 'လ' . en2mmNumber($result->ConstructionDay) . 'ရက်+';
                                }
                            } elseif ($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null) {
                                if (++$i == $count) {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်';
                                } else {
                                    $construction .= en2mmNumber($result->ConstructionYear) . 'နှစ်+';
                                }
                            } elseif ($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null) {
                                if (++$i == $count) {
                                    $construction .= $result->ConstructionMonth . 'လ';
                                } else {
                                    $construction .= $result->ConstructionMonth . 'လ+';
                                }
                            }
                        }
                    @endphp
                    <td>{{ $construction }} ( <span id="fromDate"></span> မှ <span id="toDate"></span>အထိ)</td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၇။</td>
                    <td style="width: 250px; vertical-align:top">ရင်းနှီးမြှုပ်နှံမှုခွင့်ပြုသည့်သက်တမ်း </td>
                    @php
                        $investmentPeriod = '';
                        $i = 0;
                        $count = $invPeriod->count();
                        foreach ($invPeriod as $result) {
                            if ($result->InvYear != null && $result->InvMonth != null && $result->InvDay != null) {
                                if (++$i == $count) {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်' . en2mmNumber($result->InvMonth) . 'လ' . en2mmNumber($result->InvDay) . 'ရက်';
                                } else {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်' . en2mmNumber($result->InvMonth) . 'လ' . en2mmNumber($result->InvDay) . 'ရက် +';
                                }
                            } elseif ($result->InvYear != null && $result->InvMonth != null && $result->InvDay == null) {
                                if (++$i == $count) {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်' . en2mmNumber($result->InvMonth) . 'လ';
                                } else {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်' . en2mmNumber($result->InvMonth) . 'လ+';
                                }
                            } elseif ($result->InvYear != null && $result->InvMonth == null && $result->InvDay != null) {
                                if (++$i == $count) {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်' . en2mmNumber($result->InvDay) . 'ရက်';
                                } else {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်' . en2mmNumber($result->InvDay) . 'ရက်+';
                                }
                            } elseif ($result->InvYear == null && $result->InvMonth != null && $result->InvDay != null) {
                                if (++$i == $count) {
                                    $investmentPeriod .= en2mmNumber($result->InvMonth) . 'လ' . en2mmNumber($result->InvDay) . 'ရက်';
                                } else {
                                    $investmentPeriod .= en2mmNumber($result->InvMonth) . 'လ' . en2mmNumber($result->InvDay) . 'ရက်+';
                                }
                            } elseif ($result->InvYear != null && $result->InvMonth == null && $result->InvDay == null) {
                                if (++$i == $count) {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်';
                                } else {
                                    $investmentPeriod .= en2mmNumber($result->InvYear) . 'နှစ်+';
                                }
                            } elseif ($result->InvYear == null && $result->InvMonth != null && $result->InvDay == null) {
                                if (++$i == $count) {
                                    $investmentPeriod .= $result->InvMonth . 'လ';
                                } else {
                                    $investmentPeriod .= $result->InvMonth . 'လ+';
                                }
                            }
                        }
                    @endphp

                    <td>{{ $investmentPeriod }} ( <span id="invFromDate"></span> မှ <span id="invToDate"></span>အထိ)
                    </td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၈။</td>
                    <td style="width: 250px; vertical-align:top">စီးပွားဖြစ်စတင်သောနေ့ -</td>
                    <td>
                        @if ($application_head->profile->CommercialDate == null)
                        <span>စီးပွားဖြစ်စတင်နိုင်ခြင်းမရှိသေးပါ </span> @else<span id="commercialDate"></span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="width: 50px; vertical-align:top">၉။</td>
                    <td style="width: 250px; vertical-align:top">သုံးလပတ်တင်ပြနိုင်ခြင်း ရှိ/မရှိ -</td>
                    <td>ရှိ (၂၀၂၁ခုနှစ်၊ ဇူလိုင်မှ စက်တင်ဘာလ အထိ)</td>
                </tr>

            </table>

            <br>
            <p style="margin-left:30px;"><b>ကုမ္ပဏီတင်ပြချက်</b></p>
            @if ($application_head->applicationType_id == 5 ||
                $application_head->applicationType_id == 9 ||
                $application_head->applicationType_id == 3 ||
                $application_head->applicationType_id == 50 ||
                $application_head->applicationType_id == 4 ||
                $application_head->applicationType_id == 49 ||
                $application_head->applicationType_id == 6 ||
                $application_head->applicationType_id == 10 ||
                $application_head->applicationType_id == 15 ||
                $application_head->applicationType_id == 16 ||
                $application_head->applicationType_id == 12 ||
                $application_head->applicationType_id == 13 ||
                $application_head->applicationType_id == 11 ||
                $application_head->applicationType_id == 23 ||
                $application_head->applicationType_id == 27 ||
                $application_head->applicationType_id == 25 ||
                $application_head->applicationType_id == 21 ||
                $application_head->applicationType_id == 51 ||
                $application_head->applicationType_id == 20 ||
                $application_head->applicationType_id == 52)
                <table>
                    <tr>
                        <td style="width:80px;vertical-align:top;">
                            <span style="margin-left:30px;">၁၀။</span>
                        </td>
                        <td><span>ကုမ္ပဏီကပူးတွဲပါအတိုင်း ခွင့်ပြုပေးပါရန်တင်ပြလာပါသည်။</span></td>
                    </tr>
                </table>
            @elseif($application_head->applicationType_id == 24)
                @foreach ($amends as $amend)
                    <table class="tb_price mt-4" style="width:95%;">
                        <tbody>
                            <tr>
                                <th width="35%">အကြောင်းအရာ</th>
                                <th width="35%"><b>မူလ</b></th>
                                <th width="35%"><b>ယခုပြင်ဆင်ချက်</b></th>
                            </tr>
                            @php
                                foreach ($histories as $val) {
                                    if ($val->invoice_id == $amend->invoice_id) {
                                        $history = $val;
                                    }
                                }
                            @endphp
                            @if ($amend->InvoiceNo != null)
                                <tr>
                                    <td>ကုန်ပို့လွှာအမှတ်</td>
                                    <td>{{ $history->InvoiceNo }}</td>
                                    <td>{{ $amend->InvoiceNo }}</td>
                                </tr>
                            @endif
                            @if ($amend->InvoiceDate != null)
                                <tr>
                                    <td>ကုန်ပို့လွှာရက်စွဲ</td>
                                    <td>{{ $history->InvoiceDate }}</td>
                                    <td>{{ $amend->InvoiceDate }}</td>
                                </tr>
                            @endif
                            @if ($amend->PortOfLoading != null)
                                <tr>
                                    <td>Port of Loading</td>
                                    <td>{{ $history->PortOfLoading }}</td>
                                    <td>{{ $amend->PortOfLoading }}</td>
                                </tr>
                            @endif
                            @if ($amend->CountryOfOrigin != null)
                                <tr>
                                    <td>Country</td>
                                    <td>{{ $history->CountryOfOrigin }}</td>
                                    <td>{{ $amend->CountryOfOrigin }}</td>
                                </tr>
                            @endif
                            @if ($amend->PortOfDestination != null)
                                <tr>
                                    <td>Prot of destination</td>
                                    <td>{{ $history->PortOfDestination }}</td>
                                    <td>{{ $amend->PortOfDestination }}</td>
                                </tr>
                            @endif
                            @if ($amend->ModeOfTransoport != null)
                                <tr>
                                    <td>Mode of transport</td>
                                    <td>{{ $history->ModeOfTransoport }}</td>
                                    <td>{{ $amend->ModeOfTransoport }}</td>
                                </tr>
                            @endif
                            @if ($amend->TermOfPayment != null)
                                <tr>
                                    <td>Term of payment</td>
                                    <td>{{ $history->TermOfPayment }}</td>
                                    <td>{{ $amend->TermOfPayment }}</td>
                                </tr>
                            @endif
                            @if ($amend->Buyer != null)
                                <tr>
                                    <td>Buyer</td>
                                    <td>{{ $history->Buyer }}</td>
                                    <td>{{ $amend->Buyer }}</td>
                                </tr>
                            @endif
                            @if ($amend->Seller != null)
                                <tr>
                                    <td>Seller</td>
                                    <td>{{ $history->Seller }}</td>
                                    <td>{{ $amend->Seller }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                @endforeach
            @else
                <table>
                    <tr>
                        <td style="width:80px;vertical-align:top;">
                            <span style="margin-left:30px;">၁၀။</span>
                        </td>
                        <td>
                            <span>
                                ကုမ္ပဏီကအောက်ပါအတိုင်း
                                @if ($application_head->applicationType_id == 2)
                                    တိုးမြှင့်
                                @else
                                    ပြောင်းလဲ
                                @endif ခွင့်ပြုရန်တင်ပြလာပါသည်။
                            </span>
                        </td>
                    </tr>
                </table>
            @endif
            <table style="margin-left: 80px;margin-top:20px; @if ($application_head->applicationType_id == 28 ||
                $application_head->applicationType_id == 2 ||
                $application_head->applicationType_id == 38 ||
                $application_head->applicationType_id == 43 ||
                $application_head->applicationType_id == 31 ||
                $application_head->applicationType_id == 5 ||
                $application_head->applicationType_id == 9 ||
                $application_head->applicationType_id == 3 ||
                $application_head->applicationType_id == 50 ||
                $application_head->applicationType_id == 4 ||
                $application_head->applicationType_id == 49 ||
                $application_head->applicationType_id == 6 ||
                $application_head->applicationType_id == 10 ||
                $application_head->applicationType_id == 15 ||
                $application_head->applicationType_id == 16 ||
                $application_head->applicationType_id == 12 ||
                $application_head->applicationType_id == 13 ||
                $application_head->applicationType_id == 11 ||
                $application_head->applicationType_id == 23 ||
                $application_head->applicationType_id == 27 ||
                $application_head->applicationType_id == 25 ||
                $application_head->applicationType_id == 21 ||
                $application_head->applicationType_id == 51 ||
                $application_head->applicationType_id == 20 ||
                $application_head->applicationType_id == 52 ||
                $application_head->applicationType_id == 24) display: none; @endif"
                class="requestTable">
                <thead>
                    <th style="width: 35%;!important">အကြောင်းအရာ</th>

                    @if ($application_head->applicationType_id == 29)
                        <th style="width: 25%;!important">မူလ + ယခင်တိုးမြှင့်</th>
                        <th style="width: 25%;!important">ယခုတိုးမြှင့်</th>
                    @else
                        <th style="width: 35%;!important">မူလ</th>
                    @endif
                    @if ($application_head->applicationType_id == 8 ||
                        $application_head->applicationType_id == 7 ||
                        $application_head->applicationType_id == 14)
                        <th style="width: 35%;!important">ယခင်ပြင်ဆင်ချက်</th>
                    @endif

                    <th>ယခုပြင်ဆင်ချက်</th>
                </thead>
                <tbody>
                    @if ($application_head->applicationType_id == 7)
                        <tr>
                            <td style="width: 200px;">
                                ရင်းနှီးမြှုပ်နှံသူအမည်
                            </td>
                            @if ($originalInvestor)
                                <td>
                                    {{ $originalInvestor->InvestorName }}
                                </td>
                                <td>
                                    {{ $investorAmendHistory->InvestorName }}
                                </td>
                            @else
                                <td>
                                    {{ $investorAmendHistory->InvestorName }}
                                </td>
                                <td>-</td>
                            @endif
                            <td>
                                {{ $investorAmend->InvestorName }}
                            </td>
                        </tr>
                        <tr>
                        <tr>
                            <td>
                                မှတ်ပုံတင်အမှတ်/ <br> နိုင်ငံကူးလက်မှတ်အမှတ်
                            </td>
                            @if ($originalInvestor)
                                <td>
                                    @if ($originalInvestor->InvestorNationality_id == 119)
                                        {{ $originalInvestor->NRC }}
                                    @else
                                        {{ $originalInvestor->InvestorPassport }}
                                    @endif
                                </td>
                                <td>
                                    @if ($investorAmendHistory->InvestorNationality_id == 119)
                                        {{ $investorAmendHistory->NRC }}
                                    @else
                                        {{ $investorAmendHistory->InvestorPassport }}
                                    @endif
                                </td>
                            @else
                                <td>
                                    @if ($investorAmendHistory->InvestorNationality_id == 119)
                                        {{ $investorAmendHistory->NRC }}
                                    @else
                                        {{ $investorAmendHistory->InvestorPassport }}
                                    @endif
                                </td>
                                <td>-</td>
                            @endif

                            <td>
                                @if ($investorAmend->InvestorNationality_id == 119)
                                    {{ $investorAmend->NRC }}
                                @else
                                    {{ $investorAmend->InvestorPassport }}
                                @endif
                            </td>
                        </tr>
                        <td>
                            နိုင်ငံသား
                        </td>
                        @if ($originalInvestor)
                            <td>
                                {{ $originalInvestor->NationalityName }}
                            </td>
                            <td>
                                {{ $investorAmendHistory->nationality->NationalityName }}
                            </td>
                        @else
                            <td>
                                {{ $investorAmendHistory->nationality->NationalityName }}
                            </td>
                            <td>-</td>
                        @endif
                        <td>
                            {{ $investorAmend->nationality->NationalityName }}
                        </td>
                        </tr>
                        @if ($investorAmend->InvestorNationality_id == 119)
                            <tr>
                                <td>
                                    လိပ်စာ
                                </td>
                                @if ($originalInvestor)
                                    <td>
                                        {{ $originalInvestor->LocalAddress }}
                                    </td>
                                    <td>
                                        {{ $investorAmendHistory->LocalAddress }}
                                    </td>
                                @else
                                    <td>
                                        {{ $investorAmendHistory->LocalAddress }}
                                    </td>
                                    <td>-</td>
                                @endif
                                <td>
                                    {{ $investorAmend->LocalAddress }}
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td>
                                    ပြည်တွင်းလိပ်စာ
                                </td>
                                @if ($originalInvestor)
                                    <td>
                                        {{ $originalInvestor->LocalAddress }}
                                    </td>
                                    <td>
                                        {{ $investorAmendHistory->LocalAddress }}
                                    </td>
                                @else
                                    <td>
                                        {{ $investorAmendHistory->LocalAddress }}
                                    </td>
                                    <td>-</td>
                                @endif
                                <td>
                                    {{ $investorAmend->LocalAddress }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    ပြည်ပလိပ်စာ
                                </td>
                                @if ($originalInvestor)
                                    <td>
                                        {{ $originalInvestor->ForeignAddress }}
                                    </td>
                                    <td>
                                        {{ $investorAmendHistory->ForeignAddress }}
                                    </td>
                                @else
                                    <td>
                                        {{ $investorAmendHistory->ForeignAddress }}
                                    </td>
                                    <td>-</td>
                                @endif
                                <td>
                                    {{ $investorAmend->ForeignAddress }}
                                </td>
                            </tr>

                        @endif
                    @elseif($application_head->applicationType_id == 8)
                        <tr>
                            <td>
                                ကုမ္ပဏီအမည်
                            </td>
                            @if ($originalCompanyName)
                                <td>
                                    {{ $originalCompanyName->CompanyName }}
                                </td>
                                <td>
                                    {{ $companyAmendHistory->CompanyName }}
                                </td>
                            @else
                                <td>
                                    {{ $companyAmendHistory->CompanyName }}
                                </td>
                                <td> -</td>
                            @endif

                            <td>
                                {{ $companyAmend->CompanyName }}
                            </td>
                        </tr>
                    @elseif($application_head->applicationType_id == 14)
                        <tr>
                            <td style="width: 200px;">
                                ပင်မအဖွဲ့အစည်းအမည်
                            </td>
                            @if ($originalParentCom)
                                <td>
                                    {{ $originalParentCom->ParentCompanyName }}
                                </td>
                                <td>
                                    {{ $parentComAmendHistory->ParentCompanyName }}
                                </td>
                            @else
                                <td>
                                    {{ $parentComAmendHistory->ParentCompanyName }}
                                </td>
                                <td>-</td>
                            @endif
                            <td>
                                {{ $parentComAmend->ParentCompanyName }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                လိပ်စာ
                            </td>
                            @if ($originalParentCom)
                                <td>
                                    {{ $originalParentCom->parentAddress }}
                                </td>
                                <td>
                                    {{ $parentComAmendHistory->parentAddress }}
                                </td>
                            @else
                                <td>
                                    {{ $parentComAmendHistory->parentAddress }}
                                </td>
                                <td>-</td>
                            @endif
                            <td>
                                {{ $parentComAmend->parentAddress }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                ဖွဲ့စည်းရာအရပ်
                            </td>
                            @if ($originalParentCom)
                                <td>
                                    {{ $originalParentCom->CountryName }}
                                </td>
                                <td>
                                    {{ $parentComAmendHistory->country->CountryName }}
                                </td>
                            @else
                                <td>
                                    {{ $parentComAmendHistory->country->CountryName }}
                                </td>
                                <td>-</td>
                            @endif

                            <td>
                                {{ $parentComAmend->country->CountryName }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                ပင်မအဖွဲ့အစည်း၏ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                            </td>
                            @if ($originalParentCom)
                                <td> {{ $originalParentCom->ParentRegistrationNo }}</td>
                                <td>
                                    {{ $parentComAmendHistory->ParentRegistrationNo }}
                                </td>
                            @else
                                <td>
                                    {{ $parentComAmendHistory->ParentRegistrationNo }}
                                </td>
                                <td>-</td>
                            @endif
                            <td>
                                {{ $parentComAmend->ParentRegistrationNo }}
                            </td>
                        </tr>
                    @elseif($application_head->applicationType_id == 34)
                        <tr>
                            <td style="width: 200px;">နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်ကာလ</td>
                            <td>{{ $capitalDate }}</td>
                            <td>{{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateFrom)->format('d-m-Y')) }}
                                မှ
                                {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateTo)->format('d-m-Y')) }}
                                အထိ</td>
                        </tr>
                        <tr>
                            <td style="width: 200px;">နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်သက်တမ်း</td>
                            <td>{{ $year }}</td>

                            @if ($foreignCapital->capital_brought_year != null && $foreignCapital->capital_brought_month != null)
                                <td>{{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ်
                                    {{ en2mmNumber($foreignCapital->capital_brought_month) }}လ </td>
                            @elseif($foreignCapital->capital_brought_year != null && $foreignCapital->capital_brought_month == null)
                                <td>{{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ် </td>
                            @elseif($foreignCapital->capital_brought_year == null && $foreignCapital->capital_brought_month != null)
                                <td>{{ en2mmNumber($foreignCapital->capital_brought_month) }}လ</td>
                            @endif
                        </tr>
                        <tr>
                            <td style="width: 200px;">နိုင်ငံခြားမတည်ငွေရင်းပမာဏ</td>
                            <td>{{ en2mmNumber($foreignCapital->ApproveInvestAmountUSD) }} $</td>
                            <td>{{ en2mmNumber($foreignCapital->investAmountUSD) }}$ <span
                                    class="text-danger">({{ en2mmNumber($foreignCapital->ApproveInvestAmountUSD - $foreignCapital->investAmountUSD) }}$
                                    ထည့်ရန်ကျန်) </span> </td>
                        </tr>
                    @elseif($application_head->applicationType_id == 29)
                        <input type="text" hidden id="oldStartDate_Y"
                            value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate)->format('Y') }}" />
                        <input type="text" hidden id="oldStartDate_M"
                            value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate_M)->format('m') }}" />
                        <input type="text" hidden id="oldStartDate_D"
                            value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate_D)->format('d') }}" />

                        <input type="text" hidden id="oldEndDate_Y"
                            value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('Y') }}" />
                        <input type="text" hidden id="oldEndDate_M"
                            value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('m') }}" />
                        <input type="text" hidden id="oldEndDate_D"
                            value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('d') }}" />

                        <input type="text" hidden id="newStartDate_Y"
                            value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('Y') }}" />
                        <input type="text" hidden id="newStartDate_M"
                            value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('m') }}" />
                        <input type="text" hidden id="newStartDate_D"
                            value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('d') }}" />

                        <input type="text" hidden id="newEndDate_Y"
                            value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('Y') }}" />
                        <input type="text" hidden id="newEndDate_M"
                            value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('m') }}" />
                        <input type="text" hidden id="newEndDate_D"
                            value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('d') }}" />
                        <tr>
                            <td style="width: 200px;">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</td>
                            <td>
                                {{ $history->InvestmentPeriod }} (<span id="oldStart"></span> မှ <span
                                    id="oldEnd"></span> အထိ)
                            </td>
                            <td>
                                {{ $amend->InvestmentPeriod }}
                            </td>
                            <td>
                                @php
                                    $year = $history->InvYear + $amend->InvYear;
                                    $month = $history->InvMonth + $amend->InvMonth;
                                    $day = $history->InvDay + $amend->InvDay;
                                    
                                @endphp
                                @if ($year != 0 && $month != 0 && $day != 0)
                                    {{ en2mmNumber($year) }}နှစ် {{ en2mmNumber($month) }}လ
                                    {{ en2mmNumber($day) }}ရက်
                                @elseif($year != 0 && $month != 0 && $day == 0)
                                    {{ en2mmNumber($year) }}နှစ် {{ en2mmNumber($month) }}လ
                                @elseif($year != 0 && $month == 0 && $day != 0)
                                    {{ en2mmNumber($year) }}နှစ် {{ en2mmNumber($day) }}ရက်
                                @elseif($year == 0 && $month != 0 && $day != 0)
                                    {{ en2mmNumber($month) }}လ {{ en2mmNumber($day) }}ရက်
                                @elseif($year != 0 && $month == 0 && $day == 0)
                                    {{ en2mmNumber($year) }}နှစ်
                                @elseif($year == 0 && $month != 0 && $day == 0)
                                    {{ en2mmNumber($month) }}လ
                                @endif
                                (<span id="newStart"></span> မှ <span id="newEnd"></span> အထိ)
                            </td>
                        </tr>
                    @elseif($application_head->applicationType_id == 30)
                        @if ($amend->ChangeType == 0)
                            <tr>
                                <td>လုပ်ငန်းအမျိုးအစား(ISIC Code)</td>
                                <td>{{ $history->businessActivity->code }}|{{ $history->businessActivity->name }}
                                </td>
                                <td>{{ $amend->businessActivity->code }}|{{ $amend->businessActivity->name }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td>လုပ်ငန်းအမျိုးအစား (အသေးစိတ်)</td>
                            <td>{{ $history->BusinessTypeDes }}</td>
                            <td>{{ $amend->BusinessTypeDes }}</td>
                        </tr>
                    @elseif($application_head->applicationType_id == 41)
                        <tr>
                            <td>ထုတ်ကုန်အမျိုးအစား</td>
                            <td>{{ en2mmNumber($historyCount) }} မျိုး</td>
                            <td>{{ en2mmNumber($amendCount) }} မျိုး</td>
                        </tr>
                    @elseif($application_head->applicationType_id == 42)
                        <tr>
                            <td>လုပ်ငန်းအမျိုးအစား (ဆောင်ရွက်မှုစနစ်)</td>
                            <td>{{ $application_head->profile->BusinessTypeDes }} <br>
                                {{ $history->businessSystem->name }}</td>
                            <td>{{ $application_head->profile->BusinessTypeDes }} <br>
                                {{ $amend->businessSystem->name }}</td>
                        </tr>
                    @elseif($application_head->applicationType_id == 42)
                        @if ($amend->ChangeType == 0)
                            <tr>
                                <td>လုပ်ငန်းအမျိုးအစား(ISIC Code)</td>
                                <td>{{ $history->businessActivity->code }}|{{ $history->businessActivity->name }}
                                </td>
                                <td>{{ $amend->businessActivity->code }}|{{ $amend->businessActivity->name }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td>လုပ်ငန်းအမျိုးအစား (အသေးစိတ်)</td>
                            <td>{{ $history->BusinessTypeDes }}</td>
                            <td>{{ $amend->BusinessTypeDes }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            @if ($application_head->applicationType_id == 28)
                <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                    <thead>
                        <tr>
                            <th colspan="2">မူလ</th>
                            <th colspan="2">ယခုပြင်ဆင်ချက်</th>
                        </tr>
                        <tr>
                            <th colspan="1">ပြည်တွင်း</th>
                            <th colspan="1">ပြည်ပ</th>
                            <th colspan="1">ပြည်တွင်း</th>
                            <th colspan="1">ပြည်ပ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $saleRatioHistory->local_sale_ratio != null ? en2mmNumber($saleRatioHistory->local_sale_ratio) . '%' : '-' }}
                            </td>
                            <td>{{ $saleRatioHistory->foreign_sale_ratio != null ? en2mmNumber($saleRatioHistory->foreign_sale_ratio) . '%' : '-' }}
                            </td>
                            <td>{{ $saleRatioAmend->local_sale_ratio != null ? en2mmNumber($saleRatioAmend->local_sale_ratio) . '%' : '-' }}
                            </td>
                            <td>{{ $saleRatioAmend->foreign_sale_ratio != null ? en2mmNumber($saleRatioAmend->foreign_sale_ratio) . '%' : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            @endif
            @if ($application_head->applicationType_id == 2)
                <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                    <thead>
                        <tr>
                        <tr>
                            <th class="mm" rowspan="2">စဉ်</th>
                            <th class="mm" rowspan="2">ရာထူး</th>
                            <th class="mm" rowspan="1" colspan="2">အရေအတွက် </th>
                            <th class="mm" rowspan="2">စုစုပေါင်း</th>
                        </tr>
                        <tr>
                            <th colspan="1" rowspan="1">ပြည်တွင်း </th>
                            <th colspan="1" rowspan="1">ပြည်ပ</th>
                        </tr>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                            $tmpPosition = 0;
                            $totalForeignIncrease = 0;
                            $totalLocalIncrease = 0;
                            $total = 0;
                        @endphp
                        @foreach ($application_head->app_detail_labour_increases as $result)
                            @php
                                
                                if ($tmpPosition != $result->position_id) {
                                    $appIncrease = DB::table('application_detail_labour_increases')
                                        ->select('application_detail_labour_increases.*')
                                        ->where('applicationHead_id', $application_head->id)
                                        ->whereIn('position_id', [$result->position_id])
                                        ->where('labourType_id', '1')
                                        ->first();
                                
                                    $appIncreaseLocal = DB::table('application_detail_labour_increases')
                                        ->select('application_detail_labour_increases.*')
                                        ->where('applicationHead_id', $application_head->id)
                                        ->whereIn('position_id', [$result->position_id])
                                        ->where('labourType_id', '2')
                                        ->first();
                                
                                    $appIncreaseLocal = $appIncreaseLocal == null ? 0 : $appIncreaseLocal->quantity;
                                    $appIncrease = $appIncrease == null ? 0 : $appIncrease->quantity;
                                    $tmpPosition = $result->position_id;
                                } else {
                                    continue;
                                }
                                
                                $totalForeignIncrease += $appIncrease;
                                $totalLocalIncrease += $appIncreaseLocal;
                                $total += $appIncrease + $appIncreaseLocal;
                            @endphp
                            <tr>
                                <td>( {{ en2mmWord($i++) }} )</td>
                                <td>{{ $result->position->PositionName }}</td>
                                <td>{{ $appIncreaseLocal == 0 ? '-' : en2mmNumber($appIncreaseLocal) }}</td>
                                <td>{{ $appIncrease == 0 ? '' : en2mmNumber($appIncrease) }}</td>
                                <td>{{ en2mmNumber($appIncreaseLocal + $appIncrease) }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2">စုစုပေါင်း</td>
                            <td>{{ en2mmNumber($totalLocalIncrease) }}</td>
                            <td>{{ en2mmNumber($totalForeignIncrease) }}</td>
                            <td>{{ en2mmNumber($total) }}</td>
                        </tr>
                    </tbody>
                </table>
            @endif

            @if ($application_head->applicationType_id == 2)
                <table style="margin-left: 30px;margin-top:25px; ">
                    <tr>
                        <td style="width: 50px; vertical-align:top">၁၁။</td>
                        <td style="width: 400px; vertical-align:top">ဝန်ထမ်းခန့်ထားပြီးစီးမှုအခြေအနေမှာ
                            အောက်ပါအတိုင်းဖြစ်ပါသည်။</td>
                    </tr>
                </table>
                <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                    <thead>
                        <tr>
                            <th>စဉ်</th>
                            <th>ဝန်ထမ်း</th>
                            <th>မူလအဆိုပြု</th>
                            <th>တိုးမြှင့်ခွင့်ပြုပြီး</th>
                            <th>ယခုတိုးမြှင့်</th>
                            <th>စုစုပေါင်း</th>
                            <th>ခန့်ထားပြီး</th>
                            <th>ခန့်ရန်ကျန်</th>
                            <th>ခန့်ထားမှုအချိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = $finishLabour + $permitList;
                            
                            $forRatio = round(($permitList / $total) * 100);
                            
                            $localRatio = round(($finishLabour / $total) * 100);
                        @endphp
                        <tr>
                            <td>(က)</td>
                            <td>ပြည်ပ</td>
                            <td>{{ en2mmNumber($proposalForeign) }}</td>
                            <td>{{ en2mmNumber($totalForeignInc == 0 ? '-' : $totalForeignInc) }}</td>
                            <td>{{ en2mmNumber($foreignIncreaseNow == 0 ? '-' : $foreignIncreaseNow) }}</td>
                            <td>{{ en2mmNumber($totalForeign == 0 ? '-' : $totalForeign) }}</td>
                            <td>{{ en2mmNumber($finishLabour == 0 ? '-' : $finishLabour) }}</td>
                            <td>{{ en2mmNumber($totalForeign - $finishLabour) }}</td>
                            <td>{{ en2mmNumber($forRatio) }}%</td>
                        </tr>
                        <tr>
                            <td>(ခ)</td>
                            <td>ပြည်တွင်း</td>
                            <td>{{ en2mmNumber($proposalLocal) }}</td>
                            <td>{{ en2mmNumber($totalLocalInc == 0 ? '-' : $totalLocalInc) }}</td>
                            <td>{{ en2mmNumber($localIncreaseNow == 0 ? '-' : $localIncreaseNow) }}</td>
                            <td>{{ en2mmNumber($totalLocal == 0 ? '-' : $totalLocal) }}</td>
                            <td>{{ en2mmNumber($permitList == 0 ? '-' : $permitList) }}</td>
                            <td>{{ en2mmNumber($totalLocal - $permitList) }}</td>
                            <td>{{ en2mmNumber($localRatio) }}%</td>
                        </tr>
                    </tbody>
                </table>
            @endif
            @if ($application_head->applicationType_id == 31)
                <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th>အကြောင်းအရာ</th>
                            <th>မူလ</th>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <th>တိုးချဲ့မည့်မြေနေရာ</th>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <th>လျှော့ချမည့်မြေနေရာ</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $oldCount = count($oldLands);
                            $newCount = count($newLands);
                            $deleteCount = count($deletedLands);
                            $unEditCount = count($unEditedLands);
                        @endphp
                        <tr>
                            <td>ငှားရမ်းမည့်မြေနေရာ</td>
                            <td>{{ $oldPermitLand->LandName }}</td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->DetailAddress }}
                                        @else
                                            {{ $val->DetailAddress }}/
                                        @endif
                                    @endforeach
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @if (++$i === $deleteCount)
                                            {{ $val->DetailAddress }}
                                        @else
                                            {{ $val->DetailAddress }}/
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>ငှားရမ်းမည့်ပစ္စည်း</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($oldLands as $val)
                                    @if (++$i === $oldCount)
                                        {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                    @else
                                        {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                    @endif
                                @endforeach
                            </td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                        @else
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                        @endif
                                    @endforeach
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @if (++$i === $deleteCount)
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                        @else
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>မြေငှားကာလ</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($oldLands as $val)
                                    @if (++$i === $oldCount)
                                        {{ $val->leasePeriod }}
                                    @else
                                        {{ $val->leasePeriod }}/
                                    @endif
                                @endforeach
                            </td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->leasePeriod }}
                                        @else
                                            {{ $val->leasePeriod }}/
                                        @endif
                                    @endforeach
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @if (++$i === $deleteCount)
                                            {{ $val->leasePeriod }}
                                        @else
                                            {{ $val->leasePeriod }}/
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>မြေဧရိယာ အကျယ်အဝန်း</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($oldLands as $val)
                                    @if (++$i === $oldCount)
                                        <?php echo en2mmNumber($val->landAreaAcres); ?>
                                    @else
                                        <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                    @endif
                                @endforeach
                                ဧက
                            </td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>
                                        @else
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                        @endif
                                    @endforeach
                                    ဧက
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @if (++$i === $deleteCount)
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>
                                        @else
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                        @endif
                                    @endforeach
                                    ဧက
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>မြေငှားရမ်းခ(တစ်နှစ်)</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($oldLands as $val)
                                    @php
                                        $currency = '';
                                        if ($val->currency_id == 1) {
                                            $currency = '$';
                                        } else {
                                            $currency = 'ကျပ်';
                                        }
                                    @endphp
                                    @if (++$i === $oldCount)
                                        <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                    @else
                                        <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                    @endif
                                @endforeach
                            </td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @php
                                            $currency = '';
                                            if ($val->currency_id == 1) {
                                                $currency = '$';
                                            } else {
                                                $currency = 'ကျပ်';
                                            }
                                        @endphp
                                        @if (++$i === $newCount)
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                        @else
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                        @endif
                                    @endforeach
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @php
                                            $currency = '';
                                            if ($val->currency_id == 1) {
                                                $currency = '$';
                                            } else {
                                                $currency = 'ကျပ်';
                                            }
                                        @endphp
                                        @if (++$i === $newCount)
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                        @else
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>မြေအမျိုးအစား</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($oldLands as $val)
                                    @if (++$i === $oldCount)
                                        <span class="eng">{{ $val->land_type->name }}</span>
                                        <span class="mm">{{ $val->land_type->nameMM }}</span>
                                    @else
                                        <span class="eng">{{ $val->land_type->name }}</span>/
                                        <span class="mm">{{ $val->land_type->nameMM }}</span>/
                                    @endif
                                @endforeach
                            </td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            <span class="eng">{{ $val->land_type->name }}</span>
                                            <span class="mm">{{ $val->land_type->nameMM }}</span>
                                        @else
                                            <span class="eng">{{ $val->land_type->name }}/ </span>
                                            <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                        @endif
                                    @endforeach
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @if (++$i === $deleteCount)
                                            <span class="eng">{{ $val->land_type->name }}</span>
                                            <span class="mm">{{ $val->land_type->nameMM }}</span>
                                        @else
                                            <span class="eng">{{ $val->land_type->name }}/ </span>
                                            <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>မြေပိုင်ဆိုင်မှု အမျိုးအစား</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($oldLands as $val)
                                    @if (++$i === $oldCount)
                                        {{ $val->owner_type->nameMM }}
                                    @else
                                        {{ $val->owner_type->nameMM }}/
                                    @endif
                                @endforeach
                            </td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->owner_type->nameMM }}
                                        @else
                                            {{ $val->owner_type->nameMM }}/
                                        @endif
                                    @endforeach
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @if (++$i === $deleteCount)
                                            {{ $val->owner_type->nameMM }}
                                        @else
                                            {{ $val->owner_type->nameMM }}/
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>အမည်</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($oldLands as $val)
                                    @if (++$i === $oldCount)
                                        {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                    @else
                                        {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                    @endif
                                @endforeach
                            </td>
                            @if ($application_head->AmmendType == 'locIncrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                        @else
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                        @endif
                                    @endforeach
                                </td>
                            @elseif($application_head->AmmendType == 'locDecrease')
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($deletedLands as $val)
                                        @if (++$i === $deleteCount)
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                        @else
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                    </tbody>
                </table>
                <br>
                <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th>အကြောင်းအရာ</th>
                            <th>ယခု ပြင်ဆင်ချက်</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $oldCount = count($oldLands);
                            $newCount = count($newLands);
                            $unEditCount = count($unEditedLands);
                        @endphp
                        <tr>
                            <td>ငှားရမ်းမည့်မြေနေရာ</td>
                            <td>
                                {{ $newPermitLand->LandName }}
                            </td>
                        </tr>
                        <tr>
                            <td>ငှားရမ်းမည့်ပစ္စည်း</td>
                            <td>
                                @foreach ($unEditedLands as $val)
                                    {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                @endforeach
                                @php $i = 0; @endphp
                                @foreach ($newLands as $val)
                                    @if (++$i === $newCount)
                                        {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                    @else
                                        {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>မြေငှားကာလ</td>
                            <td>
                                @foreach ($unEditedLands as $val)
                                    {{ $val->leasePeriod }}/
                                @endforeach
                                @php $i = 0; @endphp
                                @foreach ($newLands as $val)
                                    @if (++$i === $newCount)
                                        {{ $val->leasePeriod }}
                                    @else
                                        {{ $val->leasePeriod }}/
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>မြေဧရိယာ အကျယ်အဝန်း</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($unEditedLands as $val)
                                    <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                @endforeach
                                @php $i = 0; @endphp
                                @foreach ($newLands as $val)
                                    @if (++$i === $newCount)
                                        <?php echo en2mmNumber($val->landAreaAcres); ?>
                                    @else
                                        <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                    @endif
                                @endforeach
                                ဧက
                            </td>
                        </tr>
                        <tr>
                            <td>မြေငှားရမ်းခ(တစ်နှစ်)</td>
                            <td>
                                @php $i = 0; @endphp
                                @foreach ($unEditedLands as $val)
                                    @php
                                        $currency = '';
                                        if ($val->currency_id == 1) {
                                            $currency = '$';
                                        } else {
                                            $currency = 'ကျပ်';
                                        }
                                    @endphp
                                    <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?> /
                                @endforeach
                                @php $i = 0; @endphp
                                @foreach ($newLands as $val)
                                    @php
                                        $currency = '';
                                        if ($val->currency_id == 1) {
                                            $currency = '$';
                                        } else {
                                            $currency = 'ကျပ်';
                                        }
                                    @endphp
                                    @if (++$i === $newCount)
                                        <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                    @else
                                        <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>မြေအမျိုးအစား</td>
                            <td>
                                @foreach ($unEditedLands as $val)
                                    <span class="eng">{{ $val->land_type->name }}/ </span>
                                    <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                @endforeach
                                @php $i = 0; @endphp
                                @foreach ($newLands as $val)
                                    @if (++$i === $newCount)
                                        <span class="eng">{{ $val->land_type->name }}</span>
                                        <span class="mm">{{ $val->land_type->nameMM }}</span>
                                    @else
                                        <span class="eng">{{ $val->land_type->name }}/ </span>
                                        <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>မြေပိုင်ဆိုင်မှု အမျိုးအစား</td>
                            <td>
                                @foreach ($unEditedLands as $val)
                                    {{ $val->owner_type->nameMM }}/
                                @endforeach
                                @php $i = 0; @endphp
                                @foreach ($newLands as $val)
                                    @if (++$i === $newCount)
                                        {{ $val->owner_type->nameMM }}
                                    @else
                                        {{ $val->owner_type->nameMM }}/
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>အမည်</td>
                            <td>
                                @foreach ($unEditedLands as $val)
                                    {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                @endforeach
                                @php $i = 0; @endphp
                                @foreach ($newLands as $val)
                                    @if (++$i === $newCount)
                                        {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                    @else
                                        {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                </table>
            @endif
            @if ($application_head->applicationType_id == 38)
                @if ($loanApproval->check_loan_remove != 1)
                    <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                        <thead>
                            <tr>
                                <th>
                                    <span class="">အဖွဲ့အစည်းအမည်</span>
                                    {{-- <span class="eng">Name of Lender</span> --}}
                                </th>
                                <th>
                                    <span class="">ချေးငွေအမျိုးအစား</span>
                                    {{-- <span class="eng">Name of Lender</span> --}}
                                </th>
                                <th>
                                    <span class="">ချေးငွေပမာဏ(USD)</span>
                                    {{-- <span class="eng">Loan Amount(USD)</span> --}}
                                </th>
                                <th>
                                    <span class="">အတိုးနှုန်း</span>
                                    {{-- <span class="eng">Interest Rate per annum</span> --}}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $loanApproval->LoanOrganization }}</td>
                                <td>{{ $loanApproval->loan_type->name }}</td>
                                <td>{{ $loanApproval->LoanAmount }}</td>
                                <td>{{ $loanApproval->interest }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <label style="margin-left: 80px;margin-top:20px;">-
                        {{ $loanApproval->LoanOrganization }}ထံမှချေးငွေယူချင်းကိုပယ်ဖျက်လိုပါသည်။</label>
                @endif
            @endif
            @if ($application_head->applicationType_id == 43)
                <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                    <thead>
                        <tr>
                            <th><span class="">အမည်</span> </th>
                            <th><span class="">နိုင်ငံ</span> </th>
                            <th><span class="">ရှယ်ယာပိုင်ဆိုင်မှုအရေအတွက်</span> </th>
                            <th><span class="">တစ်စုနှုန်းထား</span> </th>
                            <th><span class="">ရှယ်ယာစုစုပေါင်းတန်ဖိုး</span> </th>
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
            @endif

            <table style="margin-left: 30px;margin-top:25px; ">
                <tr>
                    <td style=" width: 50px;vertical-align:top">
                        @if ($application_head->applicationType_id == 2)
                            ၁၂။
                        @else
                            ၁၁။
                        @endif
                    </td>
                    <td style="width: 900px; vertical-align:top">ပြောင်းလဲခွင့်နှင့်စပ်လျဉ်း၍ ဒါရိုက်တာအဖွဲ့အစည်းအဝေးမှ
                        သဘောတူညီပါကြောင်း ဆုံးဖြတ်ထားပြီးဖြစ်ပါသည်။</td>
                </tr>
            </table>
            @if ($application_head->applicationType_id == 8)
                <table style="margin-left: 30px;margin-top:20px; ">
                    <tr>
                        <td style=" width: 50px;vertical-align:top">၁၂။</td>
                        <td style="width: 900px; vertical-align:top">MyCO တွင်အမည်တူမရှိကြောင်း စိစစ်ထားပြီးဖြစ်ပါသည်။
                        </td>
                    </tr>
                </table>
                <table style="margin-left: 30px;margin-top:20px; ">
                    <tr>
                        <td style=" width: 50px;vertical-align:top">၁၃။</td>
                        <td style="width: 900px; vertical-align:top">
                            @if ($question->IsChangeShare == 1)
                                အစုရှယ်ယာ ပြောင်းလဲမှုရှိကြောင်း တင်ပြအပ်ပါသည်။
                            @else
                                အစုရှယ်ယာ ပြောင်းလဲခြင်းမရှိကြောင်း တင်ပြအပ်ပါသည်။
                            @endif
                        </td>
                    </tr>
                </table>
            @endif
            @if ($application_head->applicationType_id == 14)
                <table style="margin-left: 30px;margin-top:20px; ">
                    <tr>
                        <td style=" width: 50px;vertical-align:top">၁၂။</td>
                        <td style="width: 900px; vertical-align:top">
                            @if ($question->IsChangeShare == 1)
                                အစုရှယ်ယာ ပြောင်းလဲမှုရှိကြောင်း တင်ပြအပ်ပါသည်။
                            @else
                                အစုရှယ်ယာ ပြောင်းလဲခြင်းမရှိကြောင်း တင်ပြအပ်ပါသည်။
                            @endif
                        </td>
                    </tr>
                </table>
            @endif
            <p style="margin-left:30px;margin-top:30px;"><b>စိစစ်တင်ပြချက်</b></p>
            <table style="margin-left: 30px;margin-top:25px; ">
                <tr>
                    <td style="width: 50px; vertical-align:top">
                        @if ($application_head->applicationType_id == 8)
                            ၁၄။
                        @elseif($application_head->applicationType_id == 14 || $application_head->applicationType_id == 2)
                            ၁၃။
                        @else
                            ၁၂။
                        @endif
                    </td>
                    <td style="width: 250px; vertical-align:top">အောက်ပါအတိုင်းစိစစ်တင်ပြအပ်ပါသည်။</td>
                </tr>
            </table>
            @if ($application_head->applicationType_id == 38)
                @if ($loanApprovalHistory->count() != 0)
                    <label style="margin-left: 80px;margin-top:20px;">ယခင်ယူခဲ့သည့်ချေးငွေအချက်အလက်</label>
                    <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                        <thead>
                            <tr>
                                <th>
                                    <span class="">အဖွဲ့အစည်းအမည်</span>
                                </th>
                                <th>
                                    <span class="">ချေးငွေအမျိုးအစား</span>
                                </th>
                                <th>
                                    <span class="">ချေးငွေပမာဏ(USD)</span>
                                </th>
                                <th>
                                    <span class="">အတိုးနှုန်း</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loanApprovalHistory as $result)
                                <tr>
                                    <td>{{ $result->LoanOrganization }}</td>
                                    <td>{{ $result->loan_type->name }}</td>
                                    <td>{{ $result->LoanAmount }}</td>
                                    <td>{{ $result->interest }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endif
            @if ($application_head->applicationType_id == 43)
                <label style="margin-left: 80px;margin-top:20px;">မူလရှယ်ယာရှင်အချက်အလက်</label>
                <table class="requestTable" style="margin-left: 80px;margin-top:20px;">
                    <thead>
                        <tr>
                            <th><span class="">အမည်</span> </th>
                            <th><span class="">နိုင်ငံ/နိုင်ငံသား</span> </th>
                            <th><span class="">ရှယ်ယာပိုင်ဆိုင်မှုအရေအတွက်</span> </th>
                            <th><span class="">တစ်စုနှုန်းထား</span> </th>
                            <th><span class="">ရှယ်ယာစုစုပေါင်းတန်ဖိုး</span> </th>
                            <th><span class="">ရှယ်ယာပိုင်ဆိုင်မှုရာခိုင်နှုန်း</span> </th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($shareTransferHistory as $result)
                            <tr>
                                @if ($result->name != null)
                                    <td>{{ $result->name }}></td>
                                @elseif($result->CompanyName != null)
                                    <td>{{ $result->CompanyName }}></td>
                                @elseif($result->GovernmentName != null)
                                    <td> {{ $result->GovernmentName }}>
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

            @endif
            <div style="margin-left:85px;margin-right: 15px;">
                <p>{!! $comment !!}</p>
            </div>

            <br>
            <table style="margin-left: 80px; text-align:left;">
                <thead>
                    <tr>
                        <th></th>
                        <th style="width: 33%;padding-left:80px;">ရေးသွင်းသူ</th>
                        <th style="width: 33%;padding-left:80px;">စီစစ်သူ</th>
                        <th style="width: 33%;padding-left:80px;">ကြီးကြပ်သူ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            အမည်
                        </td>
                        <td style="width: 33%;padding-left:80px;">
                            <span>{{ $notesheet->written_name->UserName }}</span>
                        </td>
                        <td style="width: 33%;padding-left:80px;">
                            <span>{{ $notesheet->check_name->UserName }}</span>
                        </td>
                        <td style="width: 33%;padding-left:80px;">
                            <span>{{ $notesheet->manage_name->UserName }}</span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            ရာထူး
                        </td>
                        <td style="width:33%;padding-left:80px;">

                            <span>{{ $notesheet->written_rank->RankNameMM }}</span>

                        </td>
                        <td style="width:33% ;padding-left:80px;">
                            <span>{{ $notesheet->check_rank->RankNameMM }}</span>
                        </td>
                        <td style="width: 33%;padding-left:80px;">
                            <span>{{ $notesheet->manage_rank->RankNameMM }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- <div class="container-fluid mt-5" style="border-bottom: 1px solid lightgrey;">

          @for ($i = 1; $i <= $application_head->InvestorApplyTimes; $i++)
          @php
              $remarks = DB::select( DB::raw("SELECT remarks.*, a1.UserName as a1_name,a2.UserName as a2_name, r1.RankNameMM as r1_name, r2.RankNameMM as r2_name FROM remarks left join admins as a1 on remarks.fromAdmin_id=a1.id left join admins as a2 on remarks.toAdmin_id=a2.id left join ranks as r1 on remarks.fromRank_id=r1.id left join ranks as r2 on remarks.toRank_id=r2.id  WHERE remarks.applicationHead_id = $application_head->id and remarks.ApplyTimes = $i"));
          @endphp
            @foreach ($remarks as $r)
              <table style="margin-left: 80px; text-align:left; margin-top: 15px;">
                <thead>
                  <tr>
                      <th></th>
                      <th style="width: 200px;padding-left:100px;">ရေးသွင်းသူ</th>
                      <th style="width: 200px;padding-left:100px;">ကြီးကြပ်သူ</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                        အမည်
                    </td>
                    <td style="width: 200px;padding-left:100px;">
                       <span>{{$r->a1_name}}</span>
                    </td>
                    <td style="width: 200px;padding-left:100px;">
                      <span>{{$r->a2_name}}</span>
                    </td>
                  </tr>

                  <tr>
                    <td >
                    ရာထူး
                    </td>
                    <td style="width: 200px;padding-left:100px;">

                    <span>{{$r->r1_name}}</span>

                    </td>
                    <td style="width: 200px;padding-left:100px;">
                     <span>{{$r->r1_name}}</span>
                    </td>
                  </tr>
                  <tr>
                    <td >
                    မှတ်ချက်
                    </td>
                    <td style="width: 200px;padding-left:100px;">

                    <span>{{$r->comment}}</span>
                  </tr>
                  <tr>
                    <td >
                    Sent -
                    </td>
                    <td style="width: 200px;padding-left:100px;">

                    <span>: {{Carbon\Carbon::parse($r->created_at)->format('d M Y H:i:s')}}</span>
                  </tr>
                </tbody>
              </table>

              @endforeach

              @php
              $sendback_history = DB::select( DB::raw("SELECT sb.*,admins.UserName FROM send_back_histories as sb join admins on admins.id=sb.sendbackAdmin_id WHERE sb.applicationHead_id = $application_head->id and sb.ApplyTimes = $i"));
              @endphp
                @foreach ($sendback_history as $sh)
                  <div style="background-color: lightgray; margin-top: 15px;">
                    <div style="padding: 8px; margin-left: 80px; text-align:left; ">
                      <p>Send Back by {{$sh->UserName}}</p>
                      <p>မှတ်ချက် - {{$sh->SendBackComment}}</p>
                    </div>
                  </div>
                @endforeach

            @endfor

        </div>  --}}
            {{-- product increase/ change type of business --}}
            @if ($application_head->applicationType_id == 41 || $application_head->applicationType_id == 30)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr>
                            <th colspan="6">မူလထုတ်ကုန်ပစ္စည်းစာရင်း</th>
                        </tr>
                        <tr>
                            <th>#</th>
                            <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>ဈေးနှုန်း</th>
                            <th>တန်ဖိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i=1; @endphp
                        @foreach ($historyProducts as $val)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <br>
                <table class="tb_price">
                    <thead>
                        <tr>
                            <th colspan="6">
                                {{ $question->ChangeType == 1 ? 'တိုးမြှင့်' : 'ပြင်ဆင်မည့်' }}ထုတ်ကုန်ပစ္စည်းစာရင်း
                            </th>
                        </tr>
                        <tr>
                            <th>#</th>
                            <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>ဈေးနှုန်း</th>
                            <th>တန်ဖိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i=1; @endphp
                        @foreach ($amendProducts as $val)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <br>
                <table class="tb_price">
                    <thead>
                        <tr>
                            <th colspan="9">မူလထုတ်ကုန်နှင့် ပြင်ဆင်မှု နှိုင်းယှဉ်ဖော်ပြချက်ဇယား</th>
                        </tr>
                        <tr>
                            <th colspan="5">မူလ</th>
                            <th colspan="4">ပြင်ဆင်ချက်</th>
                        </tr>
                        <tr>
                            <th>#</th>
                            <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                            <th>အရေအတွက်</th>
                            <th>ဈေးနှုန်း</th>
                            <th>တန်ဖိုး</th>
                            <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                            <th>အရေအတွက်</th>
                            <th>ဈေးနှုန်း</th>
                            <th>တန်ဖိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 1; @endphp
                        @foreach ($historyProducts as $val)
                            @php
                                $amend = DB::table('app_detail_product_amends as am')
                                    ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
                                    ->leftjoin('countries', 'countries.id', 'am.country_id')
                                    ->join('form_of_investments as f', 'f.id', 'am.ExportType')
                                    ->select('am.*', 'hs_codes.code', 'countries.CountryName', 'f.ExportTypeMM')
                                    ->where('applicationHead_id', $application_head->id)
                                    ->where('am.proposal_id', $val->proposal_id)
                                    ->first();
                            @endphp
                            <tr class="{{ $amend->IsEdit == 1 ? 'bg-light' : '' }}">
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                                {{-- delete raw --}}
                                @if ($amend->IsActive == 0)
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                @else
                                    <td>{{ $amend->Description }} <br> {{ $amend->code }}</td>
                                    <td>{{ $amend->Qty }}</td>
                                    <td>{{ $amend->UnitPrice }} $</td>
                                    <td>{{ $amend->TotalPrice }} $</td>
                                @endif

                            </tr>
                        @endforeach
                        @foreach ($addProducts as $val)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>

                                <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <br>
                <table class="tb_price">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr>
                            <th colspan="7">တိုးမြှင့်ထုတ်ကုန်အတွက်
                                ပြင်ဆင်/ထပ်မံတင်သွင်းလိုသည့်ကုန်ကြမ်းပစ္စည်းစာရင်း</th>
                        </tr>
                        <tr>
                            <th>#</th>
                            <th>ကုန်ကြမ်းအမည်</th>
                            <th>HS ကုတ်နံပါတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i=1; @endphp
                        @foreach ($amendRaws as $val)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->hscode->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- raw form6/ raw tax --}}
            @elseif($application_head->applicationType_id == 5 || $application_head->applicationType_id == 9)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="8"><b>ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း (Year
                                    {{ $application_head->Year }})</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>ကုန်ကြမ်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                            <th>တင်သွင်းသည့်<br> နိုင်ငံ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                            $total_all = 0;
                        @endphp
                        @foreach ($raws as $val)
                            @php
                                $subTotal = $val->TotalPrice;
                                $total += $subTotal;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->sec_hs_code->code }}</td>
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
                    </tbody>
                    <tfoot>
                        <tr class="tr">
                            <td colspan="6" class="text-center">စုစုပေါင်းတန်ဖိုး</td>
                            <td>{{ $total }} $</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                <br>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="6"><b>ထုတ်ကုန်ပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th width="40%">ထုတ်ကုန်အမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 1; @endphp
                        @foreach ($products as $val)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->hs_code->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                            </tr>
                        @endforeach
                </table>
                <br>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="11"><b>ယခင်နှစ်တင်သွင်းခဲ့သည့်စာရင်း </b></th>
                        </tr>
                        <tr>
                            <th rowspan="2">ဘဏ္ဍာနှစ်</th>
                            <th colspan="2">ကော်မရှင်မှ မူလတင်သွင်းခွင့်ပြုထားမှု</th>
                            <th colspan="2">ကော်မရှင်မှ တင်သွင်းခွင့်ပြုခဲ့မှု</th>
                            <th colspan="2">သွင်းကုန်လိုင်စင်လျှောက်ထားခဲ့မှု </th>
                            <th colspan="2">အမှန်တင်သွင်းခဲ့မှု</th>
                            <th colspan="2">ထုတ်လုပ်ပြီးစီးမှု</th>
                        </tr>
                        <tr>
                            <th>ပမာဏ</th>
                            <th>တန်ဖိုး</th>
                            <th>ပမာဏ</th>
                            <th>တန်ဖိုး</th>
                            <th>ပမာဏ</th>
                            <th>တန်ဖိုး</th>
                            <th>ပမာဏ</th>
                            <th>တန်ဖိုး</th>
                            <th>ပမာဏ</th>
                            <th>တန်ဖိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rawHistories as $val)
                            <tr>
                                <td>{{ $val->BudgetYear }}</td>
                                <td>{{ $val->ApprovedQty }}</td>
                                <td>{{ $val->ApprovedAmt }} $</td>
                                <td>{{ $val->ApprovedImportQty }}</td>
                                <td>{{ $val->ApprovedImportAmt }} $</td>
                                <td>{{ $val->ImportLicenceQty }}</td>
                                <td>{{ $val->ImportLicenceAmt }} $</td>
                                <td>{{ $val->ActualImportQty }}</td>
                                <td>{{ $val->ActualImportAmt }} $</td>
                                <td>{{ $val->ActualManufactureQty }}</td>
                                <td>{{ $val->ActualManufactureAmt }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <br>
                {{-- machine form6 --}}
            @elseif($application_head->applicationType_id == 3 || $application_head->applicationType_id == 50)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="8"><b>ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း/လုပ်ငန်းသုံးပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>စက်ပစ္စည်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                            <th>တင်သွင်းသည့်<br> နိုင်ငံ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                            $total_all = 0;
                        @endphp
                        @foreach ($machineItems as $val)
                            @php
                                $subTotal = $val->TotalPrice;
                                $total += $subTotal;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->sec_hs_code->code }}</td>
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
                    </tbody>
                    <tfoot>
                        <tr class="tr">
                            <td colspan="6" class="text-center">စုစုပေါင်းတန်ဖိုး</td>
                            <td>{{ $total }} $</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                <br>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="8"><b>ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>စက်ပစ္စည်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                            <th>တင်သွင်းသည့်<br> နိုင်ငံ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                            $total_all = 0;
                        @endphp
                        @foreach ($buildingItems as $val)
                            @php
                                $subTotal = $val->TotalPrice;
                                $total += $subTotal;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->sec_hs_code->code }}</td>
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
                    </tbody>
                    <tfoot>
                        <tr class="tr">
                            <td colspan="6" class="text-center">စုစုပေါင်းတန်ဖိုး</td>
                            <td>{{ $total }} $</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                <br>
            @elseif($application_head->applicationType_id == 4 || $application_head->applicationType_id == 49)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း/လုပ်ငန်းသုံးပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>စက်ပစ္စည်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                        $total_all = 0;
                    @endphp
                    @foreach ($machineItems as $val)
                        @php
                            $total += $val->ImportAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }}</td>
                            <td>{{ $val->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->ImportQty }}</td>
                            <td>{{ $val->ImportPrice }} $</td>
                            <td>{{ $val->ImportAmount }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $total;
                    @endphp
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>စက်ပစ္စည်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($buildingItems as $val)
                        @php
                            $total += $val->ImportAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }}</td>
                            <td>{{ $val->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->ImportQty }}</td>
                            <td>{{ $val->ImportPrice }} $</td>
                            <td>{{ $val->ImportAmount }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $total;
                    @endphp
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
            @elseif($application_head->applicationType_id == 6 || $application_head->applicationType_id == 10)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>ကုန်ကြမ်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                        $total_all = 0;
                    @endphp
                    @foreach ($raws as $val)
                        @php
                            $total += $val->ImportAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }}</td>
                            <td>{{ $val->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->ImportQty }}</td>
                            <td>{{ $val->ImportPrice }} $</td>
                            <td>{{ $val->ImportAmount }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $total;
                    @endphp
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
                {{-- return machine/raw --}}
            @elseif($application_head->applicationType_id == 15 || $application_head->applicationType_id == 16)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                @php
                    if ($application_head->applicationType_id == 15) {
                        $itemName = 'စက်ပစ္စည်း';
                    } else {
                        $itemName = 'ကုန်ကြမ်း';
                    }
                @endphp
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>ပြည်ပသို့ပြန်လည်အပ်နှံမည့် {{ $itemName }}စာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>{{ $itemName }}အမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                        $total_all = 0;
                    @endphp
                    @foreach ($items as $val)
                        @php
                            $total += $val->ReturnAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }}</td>
                            <td>{{ $val->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->ReturnQty }}</td>
                            <td>{{ $val->ReturnPrice }} $</td>
                            <td>{{ $val->ReturnAmount }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $total;
                    @endphp
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
                {{-- reexport machine/raw --}}
            @elseif($application_head->applicationType_id == 12 || $application_head->applicationType_id == 13)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                @php
                    if ($application_head->applicationType_id == 12) {
                        $itemName = 'စက်ပစ္စည်း';
                    } else {
                        $itemName = 'ကုန်ကြမ်း';
                    }
                @endphp
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>ပြည်ပသို့ပြန်လည်တင်ပို့မည့် {{ $itemName }}စာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>{{ $itemName }}အမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                        $total_all = 0;
                    @endphp
                    @foreach ($items as $val)
                        @php
                            $total += $val->ReExportAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }}</td>
                            <td>{{ $val->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->ReExportQty }}</td>
                            <td>{{ $val->ReExportPrice }} $</td>
                            <td>{{ $val->ReExportAmount }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $total;
                    @endphp
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
                {{-- reexport machine/raw --}}
            @elseif($application_head->applicationType_id == 11)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းစာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>ကုန်ကြမ်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                        $total_all = 0;
                    @endphp
                    @foreach ($raws as $val)
                        @php
                            $total += $val->TotalPrice;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }}</td>
                            <td>{{ $val->sec_hs_code->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $val->UnitPrice }} $</td>
                            <td>{{ $val->TotalPrice }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $total;
                    @endphp
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
                {{-- reexport machine/raw --}}
            @elseif($application_head->applicationType_id == 23 || $application_head->applicationType_id == 27)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                @php
                    if ($application_head->applicationType_id == 23) {
                        $titleName = 'Drawback/TI စနစ်ဖြင့် တင်သွင်းမည့် စက်ပစ္စည်း';
                    } else {
                        $titleName = 'Drawback/TI စနစ်ဖြင့် ပြန်လည်တင်ပို့မည့် စက်ပစ္စည်း';
                    }
                @endphp
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="8"><b>{{ $titleName }}</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>အမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                            <th>တင်သွင်းသည့်နိုင်ငံ</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @if ($application_head->applicationType_id == 23)
                        @foreach ($items as $val)
                            @php
                                $total += $val->TotalPrice;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->hsCode->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                                <td>{{ $val->country != null ? $val->country->CountryName : '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        @foreach ($items as $val)
                            @php
                                $total += $val->Qty * $val->drawback->UnitPrice;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->drawback->Description }}</td>
                                <td>{{ $val->drawback->hsCode->code }}</td>
                                <td>{{ $val->drawback->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->drawback->UnitPrice }} $</td>
                                <td>{{ $val->Qty * $val->drawback->UnitPrice }} $</td>
                                <td>{{ $val->country != null ? $val->country->CountryName : '-' }}</td>
                            </tr>
                        @endforeach
                    @endif
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                        <td></td>
                    </tr>
                </table>
                <br>
                {{-- repair and return --}}
            @elseif($application_head->applicationType_id == 25)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>Repair and return စနစ်ဖြင့်တင်ပို့/တင်သွင်းမည့်ပစ္စည်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>ပစ္စည်းအမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($machines as $val)
                        @php
                            $total += $val->ReturnAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->machine->Description }}</td>
                            <td>{{ $val->machine->sec_hs_code->code }}</td>
                            <td>{{ $val->machine->Unit }}</td>
                            <td>{{ $val->ReturnQty }}</td>
                            <td>{{ $val->ReturnPrice }} $</td>
                            <td>{{ $val->ReturnAmount }} $</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
                {{-- raw amend/ machine amend --}}
            @elseif($application_head->applicationType_id == 21 ||
                $application_head->applicationType_id == 51 ||
                $application_head->applicationType_id == 20 ||
                $application_head->applicationType_id == 52)
                <div style="margin-top: 80em;margin-bottom: 10px;">
                    <span style="margin-left:30px;">Ref: {{ $application_head->ReferenceID }}</span>
                    <span style="margin-left: 39em;">ပူးတွဲ</span>
                </div>
                <table class="tb_price">
                    <thead>
                        <tr class="tr">
                            <th colspan="7"><b>ပြင်ဆင်ထပ်မံတင်သွင်းလို့သည့် စာရင်း</b></th>
                        </tr>
                        <tr>
                            <th>စဉ်</th>
                            <th>အမည်</th>
                            <th>HS ကုတ်</th>
                            <th>ရေတွက်ပုံ</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းတန်ဖိုး</th>
                            <th>စုစုပေါင်းတန်ဖိုး</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                        @endphp
                        @foreach ($amends as $val)
                            @php
                                $total += $val->TotalPrice;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->hscode->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->TotalPrice }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tr>
                        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </table>
                <br>
            @endif
    </page>
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
    
        return str_replace($en, $my, (string) $content);
    }
    
    function en2mmWord($content)
    {
        $en = ['1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['က', 'ခ', 'ဂ', 'ဃ', 'င', 'စ', 'ဆ', 'ဇ', 'ဈ'];
    
        return str_replace($en, $my, (string) $content);
    }
    ?>
</body>
@if ($application_head->applicationType_id == 29)
    <script src="{{ asset('js/customJSFiles/amend/increaseInvPeriod.js') }}"></script>
@endif

</html>
