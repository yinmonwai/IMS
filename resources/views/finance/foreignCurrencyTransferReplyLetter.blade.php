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
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
        }

        .headfont {
            font-size: 20px;
        }

        p {
            font-size: 18px;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        <div id="NoteSheet" class="tabcontent mb-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-2">
                        <img src="{{ asset('images/MIC-Logo.png') }}" height="170">
                    </div>
                    <div class="col-md-6 text-center col-sm-7 mt-5" style="font-size:18px;">
                        <p class="headfont">{{ $micInfo->government }}</p>
                        <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                        <p class="headfont">{{ $micInfo->address }}</p>
                    </div>
                </div>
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

                <div class="row mt-3">
                    <div class="col-md-6">
                        <p>တယ်လီဖုန်း&nbsp;- {{ $micInfo->phone }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <!-- <p style="margin-right:50px;" id="ApproveLetterNo"></p> -->
                        <p>စာအမှတ်၊ <span id="ApproveLetterNo"></span></p>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p>ဖက်(စ်)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- {{ $micInfo->fax }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <p>ရက်စွဲ၊ <span id="ApproveDate"></span></p>
                    </div>
                </div>

                <br>
                <p>သို့</p>
                <p style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                <p style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</p>



                <div class="row">
                    <!-- <div class="col" style="width: 100px;">
                      </div> -->
                    <div class="col-md-12">
                        <p style="display:inline-block;">အကြောင်းအရာ။</p>
                        <p style="display:inline-block;margin-left:40px;"><b>{{ $application_head->subject }}</b></p>
                    </div>
                </div>

                <div class="row">
                    <!-- <div class="col-md-2">
                      </div> -->
                    <div class="col-md-12">
                        <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>

                        <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                            ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                    </div>
                </div>

                <p style="display: inline-block;">၁။</p>
                <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ
                        အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>

                <div class="row" style="margin-left: 28px;">
                    <div class="col-md-3">
                        <p style="margin-left:20px;">(က) ကုမ္ပဏီအမည်</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->CompanyName }} </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်
                            နှင့် ရက်စွဲ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->PermitNo }} <span id="PermitDate"></span></p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->InvestmentType }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->LocalAddress }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->status_id == 9 ? $application_head->business_activity->nameMM : '' }}</p>
                    </div>
                </div>
                <br>

                <p style="display: inline;"></p>
                <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက @if ($budgetInfo->count() == 1)
                            {{ $budgetYearStart }} ဘဏ္ဍာနှစ်တွင်
                        @else
                            {{ $budgetYearStart }} ဘဏ္ဍာနှစ်မှ {{ $budgetYearEnd }} ဘဏ္ဍာနှစ်အထိ
                            @endif ရရှိခဲ့သော အမြတ်ငွေများထဲမှ @if ($foreignCurrency->currency_id == 1)
                                ဒေါ်လာ
                            @else
                                ကျပ်
                            @endif {{ en2mmNumber($fundTotal) }} သန်းကို ခွဲဝေလွှဲပြောင်းခွင့်ပြုပါရန်
                            တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်း ခွင့်ပြုပါသည်-</span>
                </p>
                <br>
                <div style="margin-left: 40px;">
                    <table style="font-size: 18px;border-collapse: separate;border-spacing: 1em;">
                        <tr>
                            <td style="width:50px;vertical-align: top; vertical-align:top;">({{ en2mmWord(1) }}) </td>
                            <td>
                                @if ($fundInfo->count() == 1)
                                    @foreach ($fundInfo as $result)
                                        အစုရှယ်ယာ {{ $result->ratio }}% ပိုင်ဆိုင်သော {{ $result->name }}
                                        ({{ $result->country->CountryName }})
                                        သို့ @if ($result->currency_id == 1)
                                            ဒေါ်လာ
                                        @else
                                            ကျပ်
                                        @endif {{ en2mmNumber($result->repatriateAmount) }}သန်းကို
                                    @endforeach
                                @else
                                    @php
                                        $count = $fundInfo->count();
                                        $i = 0;
                                    @endphp
                                    @foreach ($fundInfo as $result)
                                        @if (++$i === $count)
                                            အစုရှယ်ယာ {{ $result->ratio }}% ပိုင်ဆိုင်သော {{ $result->name }}
                                            ({{ $result->country->CountryName }})
                                            သို့ @if ($result->currency_id == 1)
                                                ဒေါ်လာ
                                            @else
                                                ကျပ်
                                            @endif
                                            {{ en2mmNumber($result->repatriateAmount) }}သန်းကိုလည်းကောင်း
                                        @else
                                            အစုရှယ်ယာ {{ $result->ratio }}% ပိုင်ဆိုင်သော {{ $result->name }}
                                            ({{ $result->country->CountryName }}) သို့ @if ($result->currency_id == 1)
                                                ဒေါ်လာ
                                            @else
                                                ကျပ်
                                            @endif
                                            {{ en2mmNumber($result->repatriateAmount) }}သန်းကိုလည်းကောင်း၊
                                        @endif
                                    @endforeach
                                    ခွဲဝေခွင့်ပြုရန်၊
                                @endif
                            </td>
                        </tr>
                        @php
                            $i = 2;
                        @endphp
                        @foreach ($fundInfo as $result)
                            @if ($result->country_id != 151)
                                <tr>
                                    <td style="width:50px;vertical-align: top; vertical-align:top;">
                                        ({{ en2mmWord($i++) }})
                                    </td>
                                    <td> {{ $result->name }} ({{ $result->country->CountryName }}) က ရရှိမည့် @if ($result->currency_id == 1)
                                            အမြတ်ငွေဒေါ်လာ {{ en2mmNumber($result->repatriateAmount) }}သန်းကို
                                        @else
                                            အမြတ်ငွေကျပ် {{ en2mmNumber($result->repatriateAmount) }}သန်း နှင့်ညီမျှသော
                                            အမေရိကန်ဒေါ်လာကို
                                        @endif {{ $result->transfer_bank }}. (Account No.
                                        {{ $result->bank_account_no }}) သို့ လွှဲပြောင်းခွင့်ပြုရန်။</td>
                                </tr>
                            @endif
                        @endforeach
                    </table>
                </div>

                <br>

                <p style="display: inline;">၃၊၊</p>
                <p style="display: inline; margin-left:30px;"><span class="ms-2">သို့ဖြစ်ပါ၍ ကော်မရှင်၏ ဆုံးဖြတ်ချက်ကို
                        သိရှိနိုင်ပါရန်နှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ပါရန် အကြောင်းကြားအပ်ပါသည်။</span>
                </p>
                <div class="my-5 text-center" style="line-height:40px;">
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
                <div class="my-5">
                    <div class="row mt-3 ms-2">
                        <div class="col">
                            <p>မိတ္တူကို</p>
                            <p class="ms-5">မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်</p>
                            <p class="ms-5">ပြည်ထောင်စုဝန်ကြီးရုံး၊ စီမံကိန်းနှင်းဘဏ္ဍာရေးဝန်ကြီးဌာန </p>
                            <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန </p>
                            <p class="ms-5">မွန်ပြည်နယ်ဦးစီးမှူးရုံး၊
                                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>
                        </div>

                    </div>
                </div>
            </div>
            <a href="{{ route('printForeignCurrencyTransfer', $application_head->id) }}" class="btn btn-primary my-5"
                style="margin-left:60px;" target="blank">Print</a>
            <button class="btn btn-outline-danger" onclick="history.back();" type="button">Cancel</button>
        </div>
    </div>
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }

    function en2mmWord($content)
    {
        $en = ['1', '2', '3', '4', '5', '6', '7', '8'];
        $my = ['က', 'ခ', 'ဂ', 'ဃ', 'င', 'စ', 'ဆ', 'ဇ'];

        return str_replace($en, $my, (string) $content);
    }
    ?>


    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
