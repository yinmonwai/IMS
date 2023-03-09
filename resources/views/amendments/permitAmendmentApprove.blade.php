@php
    $isCompany = Request::route()->getName() === 'company.amendment.approve';
    $isInvestor = Request::route()->getName() === 'investor.amendment.approve';
    $isParent = Request::route()->getName() === 'parentCom.amendment.approve';
    $isFormofInvest = Request::route()->getName() === 'formofInvest.amendment.approve';
    $increaseInvPeriod = Request::route()->getName() === 'increaseInvPeriodRpLetter';
    $changeBusinessShow = Request::route()->getName() === 'changeBusinessRpLetter';
    $changeLocofInv = Request::route()->getName() === 'changeLocationOfInvRpLetter';
    $foreignCapitalBrought = Request::route()->getName() === 'foreignCapitalExtendApprove';
    $investmentCapitalChange = Request::route()->getName() === 'investmentCapitalApprove';
@endphp

@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>
    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
        }

        .headfont {
            font-size: 17px;
        }

        p,
        span {
            font-size: 16px;
        }



        .marginL {
            margin-left: 60px;
        }
    </style>
    <div class="container" style="margin-top: 100px;width: 70%;">

        <div id="ReplyLetter" class="tabcontent mb-5" style="">

            <div class="container" style="line-height: 30px;">
                <div style="display: flex;justify-content: center;">
                    <img src="{{ asset('images/mm.png') }}" height="170">
                </div>
                <input type="text" hidden id="permit_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
                <input type="text" hidden id="permit_M"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
                <input type="text" hidden id="permit_D"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" />

                <input type="text" hidden id="approve_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
                <input type="text" hidden id="approve_M"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
                <input type="text" hidden id="approve_D"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" />


                @if ($increaseInvPeriod)
                    <input type="text" hidden id="meeting_Y"
                        value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('Y') }}" />
                    <input type="text" hidden id="meeting_M"
                        value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('m') }}" />
                    <input type="text" hidden id="meeting_D"
                        value="{{ \Carbon\Carbon::parse($amend->meetingDate)->format('d') }}" />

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
                @elseif($foreignCapitalBrought)
                    <input type="text" hidden id="meeting_Y"
                        value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
                    <input type="text" hidden id="meeting_M"
                        value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
                    <input type="text" hidden id="meeting_D"
                        value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />
                    @php
                        $extendYear = 0;
                        $extendMonth = 0;
                        if ($foreignCapital->capital_brought_year != 0) {
                            $extendYear = $foreignCapital->capital_brought_year;
                        }
                        if ($foreignCapital->capital_brought_month != 0) {
                            $extendMonth = $foreignCapital->capital_brought_month;
                        }

                    @endphp
                    <input type="text" hidden id="extendYear" value="{{ $extendYear }}" />
                    <input type="text" hidden id="extendMonth" value="{{ $extendMonth }}" />
                    <script>
                        $(document).ready(function() {
                            var extendYear = document.getElementById("extendYear").value;
                            var extendMonth = document.getElementById("extendMonth").value;
                            $('.extendYear').text(myanmarNumToWord.convertToBurmeseNumber(extendYear));
                            $('.extendMonth').text(myanmarNumToWord.convertToBurmeseNumber(extendMonth));
                        });
                    </script>
                @else
                    <input type="text" hidden id="meeting_Y"
                        value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
                    <input type="text" hidden id="meeting_M"
                        value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
                    <input type="text" hidden id="meeting_D"
                        value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />
                @endif

                <div class="text-center mb-5">
                    <p class="headfont">{{ $micInfo->government }}</p>
                    <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                    <p style="headfont"><b><span id="permitDate"></span>ပါ @if ($profile->formOfInvestment == 'Permit')
                                ခွင့်ပြုမိန့်အမှတ် (
                            @else
                                အတည်ပြုမိန့်အမှတ် (
                            @endif {{ $application_head->PermitNo }} ) တွင်
                            ပြင်ဆင်ချက်</b></p>
                    <p class="headfont"><b>
                            @if ($isCompany)
                                @if ($application_head->company_amendment_history != null)
                                    {{ $application_head->company_amendment_history->CompanyName }}
                                @else
                                    {{ $profile->CompanyName }}
                                @endif
                            @else
                                {{ $application_head->CompanyName }}
                            @endif
                        </b>
                    </p>
                </div>


                <div class="marginL">
                    <!-- <p style="display: inline-block;">၁။</p> -->
                    <p style="display: inline-block;"><span>၁။</span><span class="ms-4">ကုမ္ပဏီအချက်အလက်အား အောက်ပါအတိုင်း
                            ပြောင်းလဲပြင်ဆင်လိုက်သည်-</span></p>
                </div>
                <div>
                    <table style="margin-left:100px;line-height:40px;">
                        @if ($isCompany)
                            <tr>
                                <td><span><b>(ဎ) မြန်မာနိုင်ငံတွင် ဖွဲ့စည်းမည့် ကုမ္ပဏီအမည်</b></span></td>

                                <td><span style="padding-left:20px;">{{ $companyAmend->CompanyName }}</span></td>

                            </tr>
                        @elseif($isInvestor)
                            @if ($investorAmend->InvestorName != null)
                                <tr>
                                    <td style="width: 250px; vertical-align:top;"> <span><b>(က)
                                                ရင်းနှီးမြှုပ်နှံသူအမည်</b></span> </td>
                                    <td> <span> {{ $investorAmend->InvestorName }}</span></td>
                                </tr>
                            @endif
                            @if ($investorAmend->InvestorNationality_id != null)
                                <tr>
                                    <td style="width: 250px; vertical-align:top;"> <span><b>(ခ) နိုင်ငံသား</b></span> </td>
                                    <td> <span> {{ $investorAmend->nationality->NationalityName }}</span></td>
                                </tr>
                            @endif
                            @if ($investorAmend->InvestorNationality_id == 119)
                                <tr>
                                    <td style="width: 250px; vertical-align:top;"> <span><b>(ဂ) နေရပ်လိပ်စာ</b></span> </td>
                                    <td><span> {{ $investorAmend->LocalAddress }}</span></td>
                                </tr>
                            @else
                                <tr>
                                    <td style="width: 250px; vertical-align:top;"> <span><b>(ဂ) နေရပ်လိပ်စာ</b></span> </td>
                                    <td> <span>{{ $investorAmend->ForeignAddress }}</span></td>
                                </tr>
                            @endif
                        @elseif($isParent)
                            @if ($parentComAmend->ParentCompanyName != null && $parentComAmend->parentAddress != null)
                                <tr>
                                    <td style="width: 250px; vertical-align:top;"> <span><b>(ဃ)
                                                ပင်မအဖွဲ့အစည်းအမည်နှင့်လိပ်စာ</b></span> </td>
                                    <td> <span>
                                            {{ $parentComAmend->ParentCompanyName }}/{{ $parentComAmend->parentAddress }}</span>
                                    </td>
                                </tr>
                            @endif
                            @if ($parentComAmend->parentEstablishCountry != null)
                                <tr>
                                    <td style="width: 250px; vertical-align:top;"> <span><b>(င) ဖွဲ့စည်းရာအရပ်</b></span>
                                    </td>
                                    <td> <span>{{ $parentComAmend->country->CountryName }}</span></td>
                                </tr>
                            @endif
                        @elseif($isFormofInvest)
                            <tr>
                                <td style="width: 250px; vertical-align:top;"> <span><b>(ဍ)
                                            ရင်းနှီးမြှုပ်နှံမှုပုံစံ</b></span> </td>
                                <td> <span>{{ $investForm->InvestmentType }}</span></td>
                            </tr>
                        @elseif($increaseInvPeriod)
                            <tr>
                                <td style="width: 250px; vertical-align:top;"> <span><b>(ဌ)
                                            ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</b></span> </td>
                                <td> <b>{{ ($history->InvestmentPeriod) }} + {{ $amend->InvestmentPeriod }}
                                    (<span id="newStart"></span> မှ <span id="newEnd"></span> ထိ)</b></td>
                            </tr>
                            <script type="text/javascript">
                                var y = document.getElementById("newStartDate_Y").value;
                                var m = document.getElementById("newStartDate_M").value;
                                var m = m.replace(/^0+/, '');
                                var d = document.getElementById("newStartDate_D").value;
                                var d = d.replace(/^0+/, '');
                                document.getElementById("newStart").innerHTML = uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);

                                var y = document.getElementById("newEndDate_Y").value;
                                var m = document.getElementById("newEndDate_M").value;
                                var m = m.replace(/^0+/, '');
                                var d = document.getElementById("newEndDate_D").value;
                                var d = d.replace(/^0+/, '');
                                document.getElementById("newEnd").innerHTML = uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);
                            </script>
                        @elseif($changeBusinessShow)
                            <tr>
                                <td style="width: 300px; vertical-align:top;"> <span><b>(စ)
                                            ရင်းနှီးမြှုပ်နှံသည့်လုပ်ငန်းအမျိုးအစား</b></span> </td>
                                <td> <b>{{ $amend->BusinessTypeDes }}</b></td>
                            </tr>
                        @elseif($changeLocofInv)
                            <tr>
                                <td style="width: 300px; vertical-align:top;"> <span><b>(ဆ)
                                            ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ</b></span> </td>
                                <td> <b>{{ $amend->LandName }}</b></td>
                            </tr>
                        @elseif($foreignCapitalBrought)
                            <tr>
                                <td style="width: 400px; vertical-align:top;">
                                    <span><b>(ဈ)နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</b></span>
                                </td>
                                <td> <b>
                                        {{ $permit }} +
                                        @if ($extendYear != 0 && $extendMonth != 0)
                                            <span class="extendYear"></span> နှစ် <span class="extendMonth"> </span>လ
                                        @elseif($extendYear != 0 && $extendMonth == 0)
                                            <span class="extendYear"></span> နှစ်
                                        @elseif($extendYear == 0 && $extendMonth != 0)
                                            <span class="extendMonth"> </span> လ
                                        @endif
                                        (
                                        {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateFrom)->format('d-m-Y')) }}
                                        မှ
                                        {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateTo)->format('d-m-Y')) }}
                                        အထိ )
                                    </b></td>
                            </tr>
                        @elseif($investmentCapitalChange)
                            <tr>
                                <td style="width: 300px;vertical-align: top; vertical-align:top;"> <span><b>(ည)
                                            စုစုပေါင်းမတည်ငွေရင်းပမာဏ(ကျပ်)</b></span> </td>
                                <td> <b>
                                        {{ $investmentCapital->permit_label }}
                                    </b></td>
                            </tr>
                        @endif
                    </table>
                </div>
                <?php
                function en2mmNumber($content)
                {
                    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                    $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

                    return str_replace($en, $my, (string) $content);
                }
                ?>


                <div class="marginL">
                    <!-- <p style="display: inline-block;">၂။</p> -->
                    <p style="display: inline-block;"><span>၂။</span><span class="ms-4">ကုမ္ပဏီအနေဖြင့်
                            မူလကော်မရှင်ဆုံးဖြတ်ချက်တွင် ဖော်ပြထားသည့် စည်းကမ်းသတ်မှတ်ချက်များနှင့်အညီ
                            လိုက်နာဆောင်‌ရွက်ရမည်။ </span></p>
                </div>

                <div class="marginL">
                    <p style="margin-left:40px;">
                        <span><b>မှတ်ချက်။</b></span><span style="margin-left: 30px;">
                            ({{ $application_head->meetingTimes }}) ကြိမ်မြောက် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်
                            အစည်းအဝေးဆုံးဖြတ်ချက်</span><br><span id="meetingDate"
                            style="margin-left:100px;"></span>။</span>
                    </p>
                </div>

                <div class="my-5 text-center marginL" style="line-height:40px;">
                    <div class="row mt-3">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <img src="#" width="100">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <span>{{ $micInfo->adminPosition }}</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <span>({{ $micInfo->adminName }})</span>
                        </div>
                    </div>
                </div>
                <div class="my-2 marginL">
                    <div class="row ">
                        <div class="col">

                            <p class="ms-5">ရက်စွဲ၊ <span id="approveDate"></span> </p>
                            <p class="ms-5">နေရာ၊ ရန်ကုန်မြို့ </p>

                        </div>

                    </div>
                </div>
            </div>
            <div>
                <a href="@if ($isInvestor) {{ route('investor.amend.print', $application_head->id) }}
            @elseif($isCompany){{ route('company.amend.print', $application_head->id) }}
            @elseif($isParent){{ route('parent.amend.print', $application_head->id) }}
            @elseif($isFormofInvest){{ route('formffInvest.amend.print', $application_head->id) }}
            @elseif($increaseInvPeriod){{ route('printIncreaseInvPeriod', $application_head->id) }}
            @elseif($changeBusinessShow){{ route('printChangeTypeOfBusiness', $application_head->id) }}
            @elseif($changeLocofInv){{ route('printChangeLocOfInvAmend', $application_head->id) }}
            @elseif($foreignCapitalBrought){{ route('printForeignCapitalExtend', $application_head->id) }}
            @elseif($investmentCapitalChange){{ route('printInvestmentCapital', $application_head->id) }} @endif"
                    class="btn btn-primary my-5" style="margin-left:60px;" target="blank">Print</a>
                <a href="{{url()->previous()}}" class="btn btn-outline-danger">Cancel</a>
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
@section('scripts')
@endsection
