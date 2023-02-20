<table class="table table-bordered table-responsive text-center{{ $changeLocofInv? 'd-none':'' }} ">
    <thead>
        <tr>
            <th colspan="2">{{ $header }}</th>
        </tr>
        {{-- <tr>
            <th>ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</th>
            <th></th>
            <th>မူလ</th>
            @if ($increaseInvPeriod)
                <th>ယခုတိုးမြှင့်</th>
            @endif
            <th>ယခုပြင်ဆင်ချက်</th>
        </tr> --}}
    </thead>
    <tbody>
        @php
            // origin investor data

            $phone_label = "ဖုန်း";
            $fax_label = "ဖက်စ်";
            $email_label = "အီးမေးလ်";
            $foreign_address_label="ပြည်ပလိပ်စာ";

            // $new_phone_label;
        @endphp

        @if($isInvestor)
            @if($header=="မူလ")
                @if($investorAmendHistory->main_investor_type==1)
                    @include('amendments.investorIndividual',[
                        'investor'=>$investorAmendHistory
                    ])
                @elseif($investorAmendHistory->main_investor_type==2)
                    @include('amendments.investorCompany',[
                        'investor'=>$investorAmendHistory
                    ])
                @elseif($investorAmendHistory->main_investor_type==3)
                    @include('amendments.investorGovernment',[
                        'investor'=>$investorAmendHistory
                    ])
                @endif
            @endif

            @if($header=="ယခု ပြင်ဆင်ချက်")
                @if($investorAmend->main_investor_type==1)
                    @include('amendments.investorIndividual',[
                        'investor'=>$investorAmend
                    ])
                @elseif($investorAmend->main_investor_type==2)
                    @include('amendments.investorCompany',[
                        'investor'=>$investorAmend
                    ])
                @elseif($investorAmend->main_investor_type==3)
                    @include('amendments.investorGovernment',[
                        'investor'=>$investorAmend
                    ])
                @endif
            @endif
        @elseif($isCompany)
            <tr>
                <td></td>
                <td>
                    ကုမ္ပဏီအမည်
                </td>
                <td>
                    {{ $companyAmendHistory->CompanyName }}
                </td>
                <td>
                    {{ $companyAmend->CompanyName }}
                </td>
            </tr>
        @elseif($isParent)
            <tr>
                <td>
                    ပင်မအဖွဲ့အစည်းအမည်
                </td>
                <td>
                    {{ $parentComAmendHistory->ParentCompanyName }}
                </td>
                <td>
                    {{ $parentComAmend->ParentCompanyName }}
                </td>
            </tr>
            <tr>
                <td>
                    လိပ်စာ
                </td>
                <td>
                    {{ $parentComAmendHistory->parentAddress }}
                </td>
                <td>
                    {{ $parentComAmend->parentAddress }}
                </td>
            </tr>
            <tr>
                <td>
                    ဖွဲ့စည်းရာအရပ်
                </td>
                <td>
                    {{ $parentComAmendHistory->country->CountryName }}
                </td>
                <td>
                    {{ $parentComAmend->country->CountryName }}
                </td>
            </tr>
            <tr>
                <td>
                    ပင်မအဖွဲ့အစည်း၏ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                </td>
                <td>
                    {{ $parentComAmendHistory->ParentRegistrationNo }}
                </td>
                <td>
                    {{ $parentComAmend->ParentRegistrationNo }}
                </td>
            </tr>
        @elseif($isFormofInvest)
            <tr>
                <td>
                    ရင်းနှီးမြှုပ်နှံမှုပုံစံ
                </td>
                <td>
                    {{ $investFormHistory->InvestmentType }}
                </td>
                <td>
                    {{ $investForm->InvestmentType }}
                </td>
            </tr>
        @endif
        @if ($increaseInvPeriod)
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
                <td>
                    ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း
                </td>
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
        @endif
        @if ($changeBusinessShow)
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
