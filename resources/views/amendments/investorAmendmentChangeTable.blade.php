<table class="table table-bordered table-responsive text-center{{ $changeLocofInv? 'd-none':'' }} ">
    <thead>
        <tr>
            <th>ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</th>
            <th colspan="3">မူလ</th>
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
            $origin_investor_type;

            $origin_investor_label;
            $origin_registration_label;
            $origin_registration_date_label;
            $origin_phone_label = "ဖုန်း";
            $origin_fax_label = "ဖက်စ်";
            $origin_email_label = "အီးမေးလ်";
            $origin_address_label;
            $origin_foreign_address_label="ပြည်ပလိပ်စာ";
            // $origin_nationality_label ="နိုင်ငံသား";
            $origin_nationality_label;


            $origin_investor_name;
            $origin_registration_no;
            $origin_registration_date;
            $origin_phone;
            $origin_fax;
            $origin_email;
            $origin_address;
            $origin_foreign_address;
            $origin_nationality;

        //new investor data
            $new_investor_type;

            $new_investor_label;
            $new_registration_label;
            $new_registration_date_label;
            $new_phone_label = "ဖုန်း";
            $new_fax_label = "ဖက်စ်";
            $new_email_label = "အီးမေးလ်";
            $new_address_label;
            $new_foreign_address_label="ပြည်ပလိပ်စာ";
            // $new_nationality_label ="နိုင်ငံသား";
            $new_nationality_label;

            $new_investor_name;
            $new_registration_no;
            $new_registration_date;
            $new_phone;
            $new_fax;
            $new_email;
            $new_address;
            $new_foreign_address;
            $new_nationality;


        @endphp

        @if ($investorAmendHistory->main_investor_type==1)
            @php
                $origin_investor_type = "Individual";
                $origin_investor_label= "ရင်းနှီးမြှုပ်နှံသူအမည်";
                $origin_address_label = "ပြည်တွင်းလိပ်စာ";

                $origin_investor_name = $investorAmendHistory->InvestorName;
                $origin_phone = $investorAmendHistory->phoneNo;
                $origin_email = $investorAmendHistory->emailAddress;
                $origin_address = $investorAmendHistory->LocalAddress;

            @endphp
            {{-- မြန်မာနိုင်ငံသား --}}
            @if($investorAmendHistory->investorType=="1")
                @php
                $origin_registration_label = "မှတ်ပုံတင်အမှတ်";
                    $origin_registration_no = $investorAmendHistory->NRC;
                    $origin_fax = $investorAmendHistory->investor_individual_local_fax;

                @endphp
            {{-- နိုင်ငံခြားသား --}}
            @elseif ($investorAmendHistory->investorType=="0")
                @php
                    $origin_registration_label = "နိုင်ငံကူးလက်မှတ်အမှတ်";
                    $origin_nationality_label ="နိုင်ငံသား";

                    $origin_registration_no = $investorAmendHistory->InvestorPassport;
                    $origin_fax = $investorAmendHistory->investor_individual_foreign_fax;
                    $origin_foreign_address = $investorAmendHistory->ForeignAddress;
                    // $origin_nationality = $investorAmendHistory->InvestorNationality_id;

                @endphp
            @endif
        @elseif ($investorAmendHistory->main_investor_type == 2)
        @php
            $origin_investor_type = "Company";
            $origin_investor_label = "ကုမ္ပဏီအမည်";
            $origin_registration_label = "ကုမ္ပဏီမှတ်ပုံတင်အမှတ်";
            $origin_registration_date_label = "ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ";
            $origin_address_label = "ကုမ္ပဏီလိပ်စာ";
            $origin_nationality_label ="နိုင်ငံ";

            $origin_investor_name = $investorAmendHistory->investor_company_name;
            $origin_registration_no = $investorAmendHistory->investor_company_registration_no;
            $origin_registration_date = $investorAmendHistory->investor_company_registration_date;
            $origin_phone = $investorAmendHistory->investor_company_phone;
            $origin_fax = $investorAmendHistory->investor_company_fax;
            $origin_email = $investorAmendHistory->investor_company_email;
            $origin_address = $investorAmendHistory->investor_company_address;


        @endphp
        @elseif ($investorAmendHistory->main_investor_type==3)
        @php
            $origin_investor_type = "Government";
            $origin_investor_label = "အစိုးရဌာနအမည်";
            $origin_registration_label = "ဝန်ကြီးဌာနအမည်";
            $origin_address_label = "လိပ်စာ";

            $origin_investor_name=$investorAmendHistory->investor_gov_department_name;
            $origin_registration_no = $investorAmendHistory->investor_gov_ministry_name;
            $origin_phone = $investorAmendHistory->investor_gov_phone;
            $origin_fax = $investorAmendHistory->investor_gov_fax;
            $origin_email = $investorAmendHistory->investor_gov_email;
            $origin_address = $investorAmendHistory->investor_gov_address;

        @endphp
        @endif

        @if ($investorAmend->main_investor_type==1)
            @php
                $new_investor_type = "Individual";
                $new_investor_label= "ရင်းနှီးမြှုပ်နှံသူအမည်";
                $new_address_label = "ပြည်တွင်းလိပ်စာ";

                $new_investor_name = $investorAmend->InvestorName;
                $new_phone = $investorAmend->phoneNo;
                $new_email = $investorAmend->emailAddress;
                $new_address = $investorAmend->LocalAddress;

            @endphp
            @if($investorAmend->investorType=="1")
                @php
                    $new_registration_label = "မှတ်ပုံတင်အမှတ်";

                    $new_registration_no = $investorAmend->NRC;
                    $new_fax = $investorAmend->investor_individual_local_fax;

                @endphp
            @elseif ($investorAmend->investorType=="0")
                @php
                    $new_registration_label = "နိုင်ငံကူးလက်မှတ်အမှတ်";
                    $new_nationality_label = "နိုင်ငံသား";

                    $new_registration_no = $investorAmend->InvestorPassport;
                    $new_fax = $investorAmend->investor_individual_foreign_fax;
                    $new_foreign_address = $investorAmend->ForeignAddress;
                    $new_nationality = $investorAmend->InvestorNationality_id;

                @endphp
            @endif
        @elseif ($investorAmend->main_investor_type == 2)
            @php
                $new_investor_type = "Company";
                $new_investor_label = "ကုမ္ပဏီအမည်";
                $new_registration_label = "ကုမ္ပဏီမှတ်ပုံတင်အမှတ်";
                $new_registration_date_label = "ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ";
                $new_address_label = "ကုမ္ပဏီလိပ်စာ";
                $new_nationality_label = "နိုင်ငံ";


                $new_investor_name = $investorAmend->investor_company_name;
                $new_nationality = $investorAmend->investor_company_country_id;
                $new_registration_no = $investorAmend->investor_company_registration_no;
                $new_registration_date = $investorAmend->investor_company_registration_date;
                $new_phone = $investorAmend->investor_company_phone;
                $new_fax = $investorAmend->investor_company_fax;
                $new_email = $investorAmend->investor_company_email;
                $new_address = $investorAmend->investor_company_address;


            @endphp
        @elseif ($investorAmend->main_investor_type==3)
            @php
                $new_investor_type = "Government";
                $new_investor_label = "အစိုးရဌာနအမည်";
                $new_registration_label = "ဝန်ကြီးဌာနအမည်";
                $new_address_label = "လိပ်စာ";

                $new_investor_name=$investorAmend->investor_gov_department_name;
                $new_registration_no = $investorAmend->investor_gov_ministry_name;
                $new_phone = $investorAmend->investor_gov_phone;
                $new_fax = $investorAmend->investor_gov_fax;
                $new_email = $investorAmend->investor_gov_email;
                $new_address = $investorAmend->investor_gov_address;

            @endphp
        @endif

        @if ($isInvestor)
            <tr>
                <td>
                    {{ $origin_investor_type }}
                </td>
                <td>
                    {{ $origin_investor_label }}
                </td>
                <td>
                    {{ $origin_investor_name }}
                </td>
            </tr>
            <tr>
                <tr>
                    <td></td>
                    <td>
                        {{-- မှတ်ပုံတင်အမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ် --}}
                        {{ $origin_registration_label }}
                    </td>
                    <td>{{ $origin_registration_no }}</td>
                    {{-- <td>
                        @if ($investorAmendHistory->InvestorNationality_id == 119)
                            {{ $investorAmendHistory->NRC }}
                        @else
                            {{ $investorAmendHistory->InvestorPassport }}
                        @endif
                    </td> --}}
                    {{-- <td>
                        @if ($investorAmend->InvestorNationality_id == 119)
                            {{ $investorAmend->NRC }}
                        @else
                            {{ $investorAmend->InvestorPassport }}
                        @endif
                    </td> --}}
                </tr>
                @if ($investorAmendHistory->main_investor_type == 2)
                    <tr>
                        <td></td>
                        <td>{{ $origin_registration_date_label }}</td>
                        <td>{{ $origin_registration_date }}</td>
                    </tr>
                @endif
                <tr>
                    <td></td>
                    <td>{{ $origin_phone_label }}</td>
                    <td>{{ $origin_phone }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>{{ $origin_fax_label }}</td>
                    <td>{{ $origin_fax }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>{{ $origin_email_label}}</td>
                    <td>{{ $origin_email }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>{{ $origin_address_label }}</td>
                    <td>{{ $origin_address }}</td>
                </tr>
                @if ($investorAmendHistory->main_investor_type == 2)
                    <tr>
                        <td></td>
                        <td>{{ $origin_nationality_label }}</td>
                        @foreach ($country as $result)
                            @if ($result->id == $investorAmendHistory->investor_company_country_id)
                                @php
                                    $origin_nationality = $result->CountryName;
                                @endphp
                            @endif
                        @endforeach
                        <td>{{ $origin_nationality }}</td>
                    </tr>
                @endif
                @if ($investorAmendHistory->investorType == "0")
                    <tr>
                        <td></td>
                        <td>{{ $origin_foreign_address_label }}</td>
                        <td>{{ $origin_foreign_address }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>{{ $origin_nationality_label }}</td>
                        @foreach ($nationality as $result)
                            @if ($result->id == $investorAmendHistory->InvestorNationality_id)
                                @php
                                    $origin_nationality = $result->NationalityName;
                                @endphp
                            @endif
                        @endforeach
                        <td>{{ $origin_nationality }}</td>
                    </tr>
                @endif
                {{-- <td></td>
                <td>
                    နိုင်ငံသား
                </td>
                <td>
                    {{ $investorAmendHistory?->nationality?->NationalityName }}
                </td>
                <td>
                    {{ $investorAmend->nationality?->NationalityName }}
                </td> --}}
            </tr>
            <tr>
                <th>ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</th>
                <th colspan="3">ယခုပြင်ဆင်ချက်</th>
            </tr>
            <tr>
                <td>
                    {{ $new_investor_type }}
                </td>
                <td>
                    {{ $new_investor_label }}
                </td>
                <td>
                    {{ $new_investor_name }}
                </td>
            </tr>
            <tr>
                <tr>
                    <td></td>
                    <td>
                        {{ $new_registration_label }}
                    </td>
                    <td>{{ $new_registration_no }}</td>
                </tr>
                @if ($investorAmend->main_investor_type == 2)
                    <tr>
                        <td></td>
                        <td>{{ $new_registration_date_label }}</td>
                        <td>{{ $new_registration_date }}</td>
                    </tr>
                @endif
                <tr>
                    <td></td>
                    <td>{{ $new_phone_label }}</td>
                    <td>{{ $new_phone }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>{{ $new_fax_label }}</td>
                    <td>{{ $new_fax }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>{{ $new_email_label}}</td>
                    <td>{{ $new_email }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>{{ $new_address_label }}</td>
                    <td>{{ $new_address }}</td>
                </tr>
                @if ($investorAmend->main_investor_type == 2)
                    <tr>
                        <td></td>
                        <td>{{ $new_nationality_label }}</td>
                        @foreach ($country as $result)
                            @if ($result->id == $investorAmend->investor_company_country_id)
                                @php
                                    $new_nationality = $result->CountryName;
                                @endphp
                            @endif
                        @endforeach
                        <td>{{ $new_nationality }}</td>
                    </tr>
                @endif
                @if ($investorAmend->investorType == "0")
                    <tr>
                        <td></td>
                        <td>{{ $new_foreign_address_label }}</td>
                        <td>{{ $new_foreign_address }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>{{ $new_nationality_label }}</td>
                        @foreach ($nationality as $result)
                            @if ($result->id == $investorAmend->InvestorNationality_id)
                                @php
                                    $new_nationality = $result->NationalityName;
                                @endphp
                            @endif
                        @endforeach
                        <td>{{ $new_nationality }}</td>
                    </tr>
                @endif
            </tr>
            {{-- @if ($investorAmend->InvestorNationality_id == 119)
                <tr>
                <td></td>
                    <td>
                        လိပ်စာ
                    </td>
                    <td>
                        {{ $investorAmendHistory->LocalAddress }}
                    </td>
                    <td>
                        {{ $investorAmend->LocalAddress }}
                    </td>
                </tr>
            @else
                <tr>
                    <td></td>
                    <td>
                        ပြည်တွင်းလိပ်စာ
                    </td>
                    <td>
                        {{ $investorAmendHistory->LocalAddress }}
                    </td>
                    <td>
                        {{ $investorAmend->LocalAddress }}
                    </td>
                </tr>
                <tr>
                <td></td>

                    <td>
                        ပြည်ပလိပ်စာ
                    </td>
                    <td>
                        {{ $investorAmendHistory->ForeignAddress }}
                    </td>
                    <td>
                        {{ $investorAmend->ForeignAddress }}
                    </td>
                </tr>
            @endif --}}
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
