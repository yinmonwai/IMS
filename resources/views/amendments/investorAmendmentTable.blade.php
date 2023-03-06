<table class="table table-bordered table-responsive text-center{{ $changeLocofInv? 'd-none':'' }} ">
    <thead>
        <tr>
            <th colspan="2">
                <span class="mm">{{ $header_mm }}</span>
                <span class="en">{{ $header }}</span>
            </th>
        </tr>
        {{-- <tr><th>ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</th>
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
            $phone_label_mm = "ဖုန်း";
            $phone_label = "Phone";

            $fax_label_mm = "ဖက်စ်";
            $fax_label = "Fax";

            $email_label_mm = "အီးမေးလ်";
            $email_label = "Email";

            $foreign_address_label_mm = "ပြည်ပလိပ်စာ";
            $foreign_address_label = "Foreign Address";
        @endphp

        @if($header=="Original")
            @if ($isInvestor)
                @if($investorAmendHistory->main_investor_type==1)
                    @include('amendments.investorIndividual',[
                        'investor'=>$investorAmendHistory
                    ])
                @elseif($investorAmendHistory->main_investor_type==2)
                    @foreach ($country as $result)
                        @if ($result->id == $investorAmendHistory->investor_company_country_id)
                            @php
                                $nationality = $result->CountryName;
                            @endphp
                        @endif
                    @endforeach
                    @include('amendments.investorCompany',[
                        'label'=>"Company Name",
                        'label_mm'=>"ကုမ္ပဏီအမည်",

                        'registration_label'=>"Company Registration No",
                        'registration_label_mm'=>"ကုမ္ပဏီမှတ်ပုံတင်အမှတ်",

                        'registration_date_label'=>"Company Registration Date",
                        'registration_date_label_mm'=>"ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ",

                        'address_label'=>"Company Address",
                        'address_label_mm'=>"ကုမ္ပဏီလိပ်စာ",

                        'nationality_label'=>"Country",
                        'nationality_label_mm'=>"နိုင်ငံ",

                        'name'=>$investorAmendHistory->investor_company_name,
                        'registration_no'=>$investorAmendHistory->investor_company_registration_no,
                        'registration_date'=>$investorAmendHistory->investor_company_registration_date,
                        'phone'=>$investorAmendHistory->investor_company_phone,
                        'fax'=>$investorAmendHistory->investor_company_fax,
                        'email'=>$investorAmendHistory->investor_company_email,
                        'address'=>$investorAmendHistory->investor_company_address,
                        'nationality'=>$nationality
                    ])
                @elseif($investorAmendHistory->main_investor_type==3)
                    @include('amendments.investorGovernment',[
                        'label1'=>"Government Department Name",
                        'label1_mm'=>"အစိုးရဌာနအမည်",

                        'label2'=>"Ministry Name",
                        'label2_mm'=>"ဝန်ကြီးဌာနအမည်",

                        'name'=>$investorAmendHistory->investor_gov_department_name,
                        'registration_no'=>$investorAmendHistory->investor_gov_ministry_name,
                        'phone'=>$investorAmendHistory->investor_gov_phone,
                        'fax'=>$investorAmendHistory->investor_gov_fax,
                        'email'=>$investorAmendHistory->investor_gov_email,
                        'address'=>$investorAmendHistory->investor_gov_address,
                    ])
                @endif
            @elseif ($isParent)
                {{-- Is company or government? --}}
                @if ($parentComAmendHistory->ParentOrganizationType =="Company")
                    @foreach ($country as $result)
                        @if ($result->id == $parentComAmendHistory->parentEstablishCountry)
                            @php
                                $nationality = $result->CountryName;
                            @endphp
                        @endif
                    @endforeach
                    @include('amendments.investorCompany',[
                        'label'=>"Principal Company Name",
                        'label_mm'=>"ပင်မကုမ္ပဏီအမည်",

                        'registration_label'=>"Principal Company Registration Number",
                        'registration_label_mm'=>"ပင်မကုမ္ပဏီ၏ မှတ်ပုံတင်အမှတ်",

                        'registration_date_label'=>"Principal Company Registration Date",
                        'registration_date_label_mm'=>"ပင်မကုမ္ပဏီ၏ မှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ",

                        'address_label'=>"Principal Organization Address",
                        'address_label_mm'=>"ကုမ္ပဏီလိပ်စာ",

                        'nationality_label'=>"Place of corporation",
                        'nationality_label_mm'=>"ဖွဲ့စည်းရာအရပ်",

                        'name'=>$parentComAmendHistory->ParentCompanyName,
                        'registration_no'=>$parentComAmendHistory->ParentRegistrationNo,
                        'registration_date'=>$parentComAmendHistory->parentRegistrationDate,
                        'phone'=>$parentComAmendHistory->phone,
                        'fax'=>$parentComAmendHistory->fax,
                        'email'=>$parentComAmendHistory->email,
                        'address'=>$parentComAmendHistory->parentAddress,
                        'nationality'=>$nationality
                    ])
                @else
                    @include('amendments.investorGovernment',[
                        'label1'=>"Principal Government Department Name",
                        'label1_mm'=>"ပင်မအစိုးရဌာနအမည်",

                        'label2'=>"Principal Ministry Name",
                        'label2_mm'=>"ပင်မဝန်ကြီးဌာနအမည်",

                        'name'=>$parentComAmendHistory->parentGovName,
                        'registration_no'=>$parentComAmendHistory->parentMinistryName,
                        'phone'=>$parentComAmendHistory->phone,
                        'fax'=>$parentComAmendHistory->fax,
                        'email'=>$parentComAmendHistory->email,
                        'address'=>$parentComAmendHistory->parentAddress,
                    ])
                @endif
            @endif
        @endif

        @if($header=="Amendment")
            @if ($isInvestor)
                @if($investorAmend->main_investor_type==1)
                    @include('amendments.investorIndividual',[
                        'investor'=>$investorAmend
                    ])
                @elseif($investorAmend->main_investor_type==2)
                    @foreach ($country as $result)
                        @if ($result->id == $investorAmend->investor_company_country_id)
                            @php
                                $nationality1 = $result->CountryName;
                            @endphp
                        @endif
                    @endforeach
                    @include('amendments.investorCompany',[
                        'label'=>"Company Name",
                        'label_mm'=>"ကုမ္ပဏီအမည်",

                        'registration_label'=>"Company Registration No",
                        'registration_label_mm'=>"ကုမ္ပဏီမှတ်ပုံတင်အမှတ်",

                        'registration_date_label'=>"Company Registration Date",
                        'registration_date_label_mm'=>"ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ",

                        'address_label'=>"Company Address",
                        'address_label_mm'=>"ကုမ္ပဏီလိပ်စာ",

                        'nationality_label'=>"Country",
                        'nationality_label_mm'=>"နိုင်ငံ",

                        'name'=>$investorAmend->investor_company_name,
                        'registration_no'=>$investorAmend->investor_company_registration_no,
                        'registration_date'=>$investorAmend->investor_company_registration_date,
                        'phone'=>$investorAmend->investor_company_phone,
                        'fax'=>$investorAmend->investor_company_fax,
                        'email'=>$investorAmend->investor_company_email,
                        'address'=>$investorAmend->investor_company_address,
                        'nationality'=>$nationality1
                    ])
                @elseif($investorAmend->main_investor_type==3)
                    @include('amendments.investorGovernment',[
                        'label1'=>"Government Department Name",
                        'label1_mm'=>"အစိုးရဌာနအမည်",

                        'label2'=>"Ministry Name",
                        'label2_mm'=>"ဝန်ကြီးဌာနအမည်",

                        'name'=>$investorAmend->investor_gov_department_name,
                        'registration_no'=>$investorAmend->investor_gov_ministry_name,
                        'phone'=>$investorAmend->investor_gov_phone,
                        'fax'=>$investorAmend->investor_gov_fax,
                        'email'=>$investorAmend->investor_gov_email,
                        'address'=>$investorAmend->investor_gov_address,
                    ])
                @endif
            @elseif ($isParent)
                @if ($parentComAmend->ParentOrganizationType =="Company")
                    @foreach ($country as $result)
                        @if ($result->id == $parentComAmend->parentEstablishCountry)
                            @php
                                $nationality = $result->CountryName;
                            @endphp
                        @endif
                    @endforeach
                    @include('amendments.investorCompany',[
                        'label'=>"Principal Company Name",
                        'label_mm'=>"ပင်မကုမ္ပဏီအမည်",

                        'registration_label'=>"Principal Company Registration Number",
                        'registration_label_mm'=>"ပင်မကုမ္ပဏီ၏ မှတ်ပုံတင်အမှတ်",

                        'registration_date_label'=>"Principal Company Registration Date",
                        'registration_date_label_mm'=>"ပင်မကုမ္ပဏီ၏ မှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ",

                        'address_label'=>"Principal Organization Address",
                        'address_label_mm'=>"ကုမ္ပဏီလိပ်စာ",

                        'nationality_label'=>"Place of corporation",
                        'nationality_label_mm'=>"ဖွဲ့စည်းရာအရပ်",

                        'name'=>$parentComAmend->ParentCompanyName,
                        'registration_no'=>$parentComAmend->ParentRegistrationNo,
                        'registration_date'=>$parentComAmend->parentRegistrationDate,
                        'phone'=>$parentComAmend->phone,
                        'fax'=>$parentComAmend->fax,
                        'email'=>$parentComAmend->email,
                        'address'=>$parentComAmend->parentAddress,
                        'nationality'=>$nationality
                    ])
                @else
                    @include('amendments.investorGovernment',[
                        'label1'=>"Principal Government Department Name",
                        'label1_mm'=>"ပင်မအစိုးရဌာနအမည်",

                        'label2'=>"Principal Ministry Name",
                        'label2_mm'=>"ပင်မဝန်ကြီးဌာနအမည်",

                        'name'=>$parentComAmend->parentGovName,
                        'registration_no'=>$parentComAmend->parentMinistryName,
                        'phone'=>$parentComAmend->phone,
                        'fax'=>$parentComAmend->fax,
                        'email'=>$parentComAmend->email,
                        'address'=>$parentComAmend->parentAddress,
                    ])
                @endif
            @endif
        @endif
    </tbody>
</table>
