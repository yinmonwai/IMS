@extends('layouts.adminLayout')


@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <style>
        /* Style the tab */
        .tab {
            overflow: hidden;
            /*border: 1px solid #ccc;*/
            /*background-color: #f1f1f1;*/
        }

        /* Style the buttons inside the tab */
        .tabButton {
            background-color: #9894e5;
            color: white;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 14px 16px;
            transition: 0.3s;
            font-size: 15px;
        }

        /* Change background color of buttons on hover */
        #defaultOpen:hover,
        #remark_btn:hover {
            background-color: #7a7acf;
        }

        /* Create an active/current tablink class */
        #defaultOpen:active,
        #remark_btn:active {
            background-color: #524bef;
        }

        #filing_btn:active {
            background-color: #524bef;
        }

        .tablinks:hover {
            background-color: #7a7acf;
        }

        /* Style the tab content */
        .tabcontent {
            margin-top: 1em;
            display: none;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
        }

        .tabcontentHead {
            display: none;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
        }

        .bordercontent {

            padding: 6px 12px;
            border: 1px solid green;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
        }

        .accordion-button:hover {
            background-color: none;
        }

        /* Fade in tabs */
        @-webkit-keyframes fadeEffect {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeEffect {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .mybutton {
            /* background-color: #4CAF50 !important; */
            background-color: #4CAF50;
            /* Green */
            border: none;
            color: white;

            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }

        /* ---------------------------------------------------------------------------------------------- */
        .button {
            position: relative;
            padding: 8px 16px;
            background: #009579;
            border: none;
            outline: none;
            border-radius: 2px;
            cursor: pointer;
        }

        .button:active {
            background: #007a63;
        }

        .button__text {
            transition: all 0.2s;
        }

        .button--loading .button__text {
            visibility: hidden;
            opacity: 0;
        }

        .button--loading::after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            border: 4px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: button-loading-spinner 1s ease infinite;
        }

        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }

            to {
                transform: rotate(1turn);
            }
        }
    </style>


    <div>

        <div class="tab">
            <button id="defaultOpen" class="tablinksHead companyProfile btn btn-primary active"
                onclick="openCityTag(event, 'companyProfile', null)" style="opacity: 0.8; border-radius:0;">Company Profile</button>
            @if (
                // $profile->status != 2 &&
                ($profile->remark != null || $profile->profile_remark()->count() || $profile->profile_remark_history()->count())
            )
                <button id="remark_btn"
                    class="tablinksHead remark btn btn-primary"
                    onclick="openCityTag(event, 'remark', null)"
                    style="opacity: 0.8; border-radius:0; margin-left:-6px;">
                    Remark
                </button>

                <button id="filing_btn"
                    class="tablinksHead filing btn btn-primary"
                    onclick="openCityTag(event, 'filing', {{$profile->id}})"
                    style="opacity: 0.8; border-radius:0 ;margin-left:-6px;">
                    Filing History
                </button>
            @endif
            @if (session('message'))
                <div class="alert alert-primary mt-2 alert-dismissible" role="alert">
                    {{session('message')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
        <div id="companyProfile" class=" mb-5 bordercontent tabcontentHead">
            <h3 class="text-center mt-4 ">Company Profile</span></h3>
            <hr>
            <form id="myForm" class="form-inline " method="POST" action="" enctype="multipart/form-data">
                @csrf
                <!-- --------------------------Profile Start------------------------------------------ -->

                <div class="row">
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label>ကုမ္ပဏီအမည်(အင်္ဂလိပ်)</label>
                            <input type="text" class="form-control" value="{{ $profile->CompanyName }}"
                                name="CompanyName"disabled>
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label>ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</label>
                            <input type="text" class="form-control" value="{{ $profile->CompanyRegistrationNo }}"
                                name="comRegisterNo" disabled>
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label>ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</label>
                            <input type="date" class="form-control" value="{{ $profile->CompanyRegistrationDate }}"
                                name="comRegisterDate"disabled>
                        </fieldset>
                    </div>
                </div>

                <div class="row mt-3">
                    <x-yes-no class="col-12" name="commenced" :yes="$profile->commercialChecked === 1" data-yes-target="commencement_date_yes"
                        :no="$profile->commercialChecked === 0" data-no-target="commencement_date_no">
                        <x-slot name="title">
                            <span class="mm">စီးပွားဖြစ်စတင်သည့်ရက်စွဲ ရှိပါသလား? *</span>
                            <span class="en">Commercial Date </span>
                        </x-slot>
                    </x-yes-no>
                </div>
                <div id="commencement_date_yes" @class(['row mt-3', 'd-none' => !($profile->commercialChecked === 1)])>
                    <div class="col-6">
                        <label class="form-label">
                            <span class="mm">စီးပွားဖြစ်စတင်သည့်ရက်စွဲ</span>
                            <span class="en">Commercial Date</span>
                        </label>
                        <input type="date" class="form-control" value="{{ $profile->CommercialDate }}"
                            name="comCommercialdate" @disabled($profile->freezed)>
                    </div>
                    <x-yes-no class="col-3" name="tax_exempt_check" :yes="$profile->tax_exempt_check === 1" data-yes-target="tax_exempt_check_yes"
                        :no="$profile->tax_exempt_check === 0" data-no-target="tax_exempt_check_no">
                        <x-slot name="title">
                            <span class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိထားပါသလား?</span>
                            <span class="en">Have Year Of Income Tax Exemption? </span>
                        </x-slot>
                    </x-yes-no>
                    <div id="tax_exempt_check_yes" @class(['col-3', 'd-none' => !($profile->tax_exempt_check === 1)])>
                        <label class="form-label required">
                            <span class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့် ရရှိသည့် ကာလ</span>
                            <span class="en">Year Of Income Tax Exemption</span>
                        </label>
                        <select name="income_tax_free_period_id" class="form-control" @disabled($profile->freezed)>
                            <option value="">Select</option>
                            @foreach ($incomeTaxFreePeriods as $income)
                                <option value="{{ $income->id }}" {{ $income->id == $profile->income_tax_free_period_id ? 'selected' : '' }}>
                                    {{ $income->period }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <x-file class="col-6" :item="$files->pull('commencement_date_attach')" />
                </div>
                <div id="commencement_date_no" @class(['row mt-3', 'd-none' => !($profile->commercialChecked === 0)])>
                    <div class="col-6">
                        <label class="form-label">
                            <span class="mm">စီးပွားဖြစ်စတင်သည့်ခန့်မှန်း ရက်စွဲ</span>
                            <span class="en">Expected Commercial Date</span>
                        </label>
                        <input type="date" class="form-control" value="{{ $profile->CommercialDatePre }}"
                            name="CommercialDatePre" @disabled($profile->freezed)>
                    </div>
                    <x-file class="col-6" :item="$files->pull('clarification_no_commencement_attach')" />
                </div>

                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">ကုမ္ပဏီအမျိုးအစား</span><span class="en">Company
                                    Type</span></label>
                            <select name="comType" class="form-control" @disabled($profile->freezed)>
                                <option value="">Select</option>
                                @foreach ($companyType as $result)
                                    <option value="{{ $result->id }}"
                                        {{ $result->id == $profile->companyType_id ? 'selected' : '' }}>
                                        {{ $result->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-2">
                        <fieldset class="form-group">
                            <label><span class="mm">ကုမ္ပဏီအခြေအနေ</span><span class="en">Company
                                    Status</span></label>
                            <select name="comStatus" class="form-control" @disabled($profile->freezed)>
                                <option value="">Select</option>
                                @foreach ($companyStatus as $result)
                                    <option value="{{ $result->id }}"
                                        {{ $result->id == $profile->companyStatus_id ? 'selected' : '' }}>
                                        {{ $result->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-2">
                        <fieldset class="form-group">
                            <label><span class="mm">နိုင်ငံခြားကုမ္ပဏီ</span><span class="en">Foregin
                                    Company</span></label>
                            <select name="comForeign" class="form-control" @disabled($profile->freezed)>
                                <option value="No" {{ 'No' == $profile->ForeginCompany ? 'selected' : '' }}>No
                                </option>
                                <option value="Yes" {{ 'Yes' == $profile->ForeginCompany ? 'selected' : '' }}>Yes
                                </option>

                            </select>
                        </fieldset>
                    </div>
                    <div class="col-2">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">အသေးစား ကုမ္ပဏီ</span>
                                <span class="en">Small Company</span>
                            </label>
                            <select name="comSmall" class="form-control" @disabled($profile->freezed)>
                                <option value="No" {{ 'No' == $profile->SmallCompany ? 'selected' : '' }}>No
                                </option>
                                <option value="Yes" {{ 'Yes' == $profile->SmallCompany ? 'selected' : '' }}>Yes
                                </option>
                            </select>
                        </fieldset>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label>ရုံးခန်းလိပ်စာ</label>
                            <br />
                            <textarea class="form-control" name="comOffAddress" disabled>{{ $profile->OfficeAddress }}</textarea>
                        </fieldset>
                    </div>
                    <div class="row gap-2 mt-2">
                        <x-file class="col" :item="$files->pull('company_extract_attach')" />
                        <x-file class="col" :item="$files->pull('company_registration_attach')" />
                    </div>
                </div>

                <div class="row mt-3">
                    <h5>ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာအချက်အလက်များ </h5>
                </div>

                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label>ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်အမှတ် (မြန်မာဘာသာဖြင့်ထည့်သွင်းရန်)</label>
                            <input type="text" class="form-control" value="{{ $profile->PermitNo }}"
                                name="comPermitno" disabled>
                        </fieldset>
                    </div>

                    <div class="col-6">
                        <fieldset class="form-group">
                            <label>ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်ရက်စွဲ</label>
                            <input type="date" class="form-control" value="{{ $profile->PermitDate }}"
                                name="comPermitdate" disabled>
                        </fieldset>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label>ခွင့်ပြုမိန့် /အတည်ပြုမိန့်အမျိုးအစား </label>
                            <select name="comInvestmentType" class="form-control " disabled>
                                <option value="">Select</option>
                                @foreach ($permitType as $result)
                                    <option class="" value="{{ $result->id }}"
                                        {{ $result->id == $profile->formOfInvestment ? 'selected' : '' }}>
                                        {{ $result->nameMM }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    <div class="col-6">
                        <fieldset class="form-group">
                            <label>ရင်းနှီးမြှုပ်နံမှုပုံစံ</label>
                            <select id="comFormOfInvest" name="comFormOfInvest" class="form-control comFormOfInvest"
                                disabled>
                                <option value="">Select</option>
                                @foreach ($formOfInvest as $result)
                                    <option value="{{ $result->id }}"
                                        {{ $result->id == $profile->InvestmentType ? 'selected' : '' }}>
                                        {{ $result->descriptionNameMM }} </option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    @if ($profile->romc)
                        <div id="RomcDiv" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label>မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နံမှုရာခိုင်နှုန်း</label>
                                <input type="number" name="romc" class="form-control romcInput"
                                    value="{{ $profile->romc }}" min="1" max="100" disabled
                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    @endif

                    @if ($profile->rofi)
                        <div id="RofiDiv" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label>နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုရာခိုင်နှုန်း</label>
                                <input type="number" name="rofi" class="form-control rofiInput"
                                    value="{{ $profile->rofi }}" min="1" max="100" disabled
                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    @endif
                </div>



                <!-- ---------------------------Profile End----------------------------------------------------- -->
                <hr>
                <x-tablinks-admin />


                <div id="profile" class="tabcontent">
                    <div class="container">

                        <div class="mt-3">
                            <h3 class="text-center my-4">
                                <span class="mm">ရင်းနှီးမြှုပ်နှံသူ သတင်းအချက်အလက် (အဆိုပြုချက်ပါ)</span>
                                <span class="en">Investor Information (As per proposal)</span>
                            </h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="" class="my-2">
                                        <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span>
                                        <span class="en">Investor Type</span>
                                    </label>
                                    <select id="investor_type" class="form-select" name="main_investor_type" disabled>
                                        <option selected value="">Choose Investor Type</option>
                                        <option value="1" @if ($profile->main_investor_type == 1) selected @endif disabled>
                                            Individual</option>
                                        <option value="2" @if ($profile->main_investor_type == 2) selected @endif disabled>
                                            Company</option>
                                        <option value="3" @if ($profile->main_investor_type == 3) selected @endif disabled>
                                            Government</option>
                                    </select>
                                </div>
                            </div>
                            <div id="inv_individual">
                                <div class="form-check form-check-inline mt-3">
                                    <input id="investorLocal" class="form-check-input" type="radio"
                                        name="investorRadio" disabled value="1" checked
                                        @if ($profile->investorType == 'local') checked @endif
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="investorLocal">
                                        <span class="en">Myanmar Citizen</span>
                                        <span class="mm">မြန်မာနိုင်ငံသား</span>
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mt-3">
                                    <input id="investorForeign" class="form-check-input" type="radio"
                                        name="investorRadio" disabled value="0"
                                        @if ($profile->investorType == 'foreign') checked @endif
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="investorForeign">
                                        <span class="en">Foreign</span>
                                        <span class="mm">နိုင်ငံခြားသား</span>
                                    </label>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ရင်းနှီးမြှုပ်နံသူအမည်</span>
                                                <span class="en">Investor Name</span>
                                            </label>
                                            <input id="individual_field" type="text" class="form-control" disabled
                                                name="comInvestorName" value="{{ $profile->InvestorName }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 mt-3 localInvestor @if ($profile->investorType == 'foreign') d-none @endif">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">မှတ်ပုံတင်နံပတ်</span>
                                                <span class="en">NRC No</span>
                                            </label>
                                            <input id="individual_field" type="text" class="form-control"
                                                name="localInvestorNRC" value="{{ $profile->NRC }}" disabled
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-6 mt-3 localInvestor @if ($profile->investorType == 'foreign') d-none @endif">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ဖက်စ်</span>
                                                <span class="en">Fax</span>
                                            </label>
                                            <input id="individual_field" type="text" class="form-control"
                                                name="investor_individual_local_fax" disabled
                                                value="{{ $profile->investor_individual_local_fax }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-6 mt-3 localInvestor @if ($profile->investorType == 'foreign') d-none @endif">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                <span class="en">Email Address</span>
                                            </label>
                                            <input id="individual_field" type="text" class="form-control" disabled
                                                name="emailLocal" value="{{ $profile->emailAddress }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-6 mt-3 localInvestor  @if ($profile->investorType == 'foreign') d-none @endif">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ဖုန်းနံပါတ်</span>
                                                <span class="en">Phone No</span>
                                            </label>
                                            <input id="individual_field" type="text" class="form-control"
                                                name="phoneNoLocal" value="{{ $profile->phoneNo }}" disabled
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="foreignInvestor  @if ($profile->investorType == 'local' || $profile->investorType == null) d-none @endif">
                                    <div class="row ">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ပါ့စပိုစ်နံပတ်</span>
                                                    <span class="en">Passport No</span>
                                                </label>
                                                <input id="individual_field" type="text" class="form-control"
                                                    name="investorPassport" value="{{ $profile->InvestorPassport }}"
                                                    disabled {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group ">
                                                <label>
                                                    <span class="mm">နိုင်ငံသား</span>
                                                    <span class="en">Nationality</span>
                                                </label>
                                                <select id="individual_field" name="investorNationality"
                                                    class="form-control search individual_field" disabled
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                                    <option value="">Select</option>
                                                    @foreach ($nationality as $result)
                                                        <option value="{{ $result->id }}"
                                                            {{ $result->id == $profile->InvestorNationality_id ? 'selected' : '' }}>
                                                            {{ $result->NationalityName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="en">Fax</span>
                                                </label>
                                                <input id="individual_field" type="text" class="form-control"
                                                    name="investor_individual_foreign_fax" disabled
                                                    value="{{ $profile->investor_individual_foreign_fax }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                    <span class="en">Email Address</span>
                                                </label>
                                                <input id="individual_field" type="text" class="form-control"
                                                    name="emailForeign" value="{{ $profile->emailAddress }}" disabled
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်းနံပါတ်</span>
                                                    <span class="en">Phone No</span>
                                                </label>
                                                <input id="individual_field" type="text" class="form-control"
                                                    name="phoneNoForeign" value="{{ $profile->phoneNo }}" disabled
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ပြည်ပလိပ်စာ</span>
                                                <span class="en"> Address in Foreign</span>
                                            </label>

                                            <br />
                                            <textarea id="individual_field" class="form-control" name="comIncorporateAddress" disabled
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>{{ $profile->ForeignAddress }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="col-12 mt-3">
                                    <fieldset class="form-group">
                                        <label>
                                            <span class="mm">ပြည်တွင်းလိပ်စာ</span>
                                            <span class="en"> Address in Local</span>
                                        </label>

                                        <br />
                                        <textarea id="individual_field" class="form-control" name="comLocalAddress" disabled
                                            {{ $profile->status == 1 ? 'disabled' : '' }}>{{ $profile->LocalAddress }}</textarea>
                                    </fieldset>
                                </div>
                            </div>
                            <div id="inv_company">
                                <div class="row mt-3">
                                    <div class="col-6 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ကုမ္ပဏီအမည်</span>
                                                <span class="en">Company Name</span>
                                            </label>
                                            <input id="company_field" type="text" class="form-control" disabled
                                                name="investor_company_name"
                                                value="{{ $profile->investor_company_name }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-6 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                <span class="en">Company Registration No</span>
                                            </label>
                                            <input id="company_field" type="text" class="form-control" disabled
                                                name="investor_company_registration_no"
                                                value="{{ $profile->investor_company_registration_no }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-6 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                                <span class="en">Company Registration Date</span>
                                            </label>
                                            <input id="company_field" type="date" class="form-control" disabled
                                                name="investor_company_registration_date"
                                                value="{{ $profile->investor_company_registration_date }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-6 mt-3">
                                        <fieldset class="form-group ">
                                            <label>
                                                <span class="mm">နိုင်ငံ</span>
                                                <span class="en">Country</span>
                                            </label>
                                            <select name="investor_company_country_id" disabled
                                                class="form-control company_field search"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                                <option value="">Select</option>
                                                @foreach ($countries as $result)
                                                    <option value="{{ $result->id }}"
                                                        {{ $result->id == $profile->investor_company_country_id ? 'selected' : '' }}>
                                                        {{ $result->CountryName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>
                                    <div class="col-4 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ဖုန်း</span>
                                                <span class="en">Phone/span>
                                            </label>
                                            <input id="company_field" type="text" class="form-control" disabled
                                                name="investor_company_phone"
                                                value="{{ $profile->investor_company_phone }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-4 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ဖက်စ်</span>
                                                <span class="en">Fax</span>
                                            </label>
                                            <input id="company_field" type="text" class="form-control" disabled
                                                name="investor_company_fax" value="{{ $profile->investor_company_fax }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-4 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">အီးမေးလ်</span>
                                                <span class="en">Email</span>
                                            </label>
                                            <input id="company_field" type="text" class="form-control" disabled
                                                name="investor_company_email"
                                                value="{{ $profile->investor_company_email }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                                <span class="en">Company Address</span>
                                            </label>

                                            <br />
                                            <textarea id="company_field" class="form-control" name="investor_company_address" disabled
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>{{ $profile->investor_company_address }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>
                            <div id="inv_government">
                                <div class="row mt-3">
                                    <div class="col-6 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">အစိုးရဌာနအမည်</span>
                                                <span class="en">Government Department Name</span>
                                            </label>
                                            <input id="government_field" type="text" class="form-control"
                                                name="investor_gov_department_name" disabled
                                                value="{{ $profile->investor_gov_department_name }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-6 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                <span class="en">Ministry Name</span>
                                            </label>
                                            <input id="government_field" type="text" class="form-control"
                                                name="investor_gov_ministry_name" disabled
                                                value="{{ $profile->investor_gov_ministry_name }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-4 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ဖုန်း</span>
                                                <span class="en">Phone/span>
                                            </label>
                                            <input id="government_field" type="text" class="form-control" disabled
                                                name="investor_gov_phone" value="{{ $profile->investor_gov_phone }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-4 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ဖက်စ်</span>
                                                <span class="en">Fax</span>
                                            </label>
                                            <input id="government_field" type="text" class="form-control" disabled
                                                name="investor_gov_fax" value="{{ $profile->investor_gov_fax }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-4 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">အီးမေးလ်</span>
                                                <span class="en">Email</span>
                                            </label>
                                            <input id="government_field" type="text" class="form-control" disabled
                                                name="investor_gov_email" value="{{ $profile->investor_gov_email }}"
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">လိပ်စာ</span>
                                                <span class="en">Address</span>
                                            </label>

                                            <br />
                                            <textarea id="government_field" class="form-control" name="investor_gov_address" disabled
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>{{ $profile->investor_gov_address }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="mb-1">
                                <span class="mm">အဆင့်အမြင့်ဆုံးအဖွဲ့အစည်း</span>
                                <span class="en">Ultimate Organization</span>
                            </p>

                            <div class="form-check form-check-inline">
                                <input id="ultimateYes" class="form-check-input" type="radio" name="ultimateRadio"
                                    value="1" disabled
                                    {{ $profile->ultimate_organization_type != 0 || $profile->ultimate_organization_type == null ? 'checked' : '' }}
                                    @disabled($profile->freezed)>
                                <label class="form-check-label" for="ultimateYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="ultimateNo" class="form-check-input" type="radio" name="ultimateRadio"
                                    value="0" disabled
                                    {{ $profile->ultimate_organization_type == 0 ? 'checked' : '' }}
                                    @disabled($profile->freezed)>
                                <label class="form-check-label" for="ultimateNo">No</label>
                            </div>
                            <div
                                class="ultimateInfo {{ $profile->ultimate_organization_type == 0 ? 'd-none' : '' }} my-3">
                                <div class="row">
                                    <div class="col-6 ultimateTypeSelect">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
                                                <span class="en">Organization Type</span>
                                            </label>
                                            <select disabled class="form-control ultimateType" name="ultimateType"
                                                @disabled($profile->freezed)>
                                                <option value="Company"
                                                    {{ $profile->ultimate_organization_type == 'Company' ? 'selected' : '' }}>
                                                    Company
                                                </option>
                                                <option value="Government"
                                                    {{ $profile->ultimate_organization_type == 'Government' ? 'selected' : '' }}>
                                                    Government
                                                </option>
                                            </select>
                                        </fieldset>
                                    </div>
                                </div>
                                <div id="ultimate_company" class="ultimateCom">
                                    <div class="row mt-3">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီအမည်</span>
                                                    <span class="en">Company Name</span>
                                                </label>
                                                <input id="ultimateCompanyName" disabled class="form-control"
                                                    name="ultimateCompanyName"
                                                    value="{{ $profile->ultimate_company_name }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                    <span class="en">Company Registration No</span>
                                                </label>
                                                <input id="ultimateRegistrationNo" disabled class="form-control"
                                                    name="ultimateRegistrationNo"
                                                    value="{{ $profile->ultimate_company_registration_no }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                                    <span class="en">Company Registration Date</span>
                                                </label>
                                                <input id="ultimateCompanyRegistrationDate" disabled type="date"
                                                    class="form-control" name="ultimate_company_registration_date"
                                                    value="{{ $profile->ultimate_company_registration_date }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">နိုင်ငံ</span>
                                                    <span class="en">Country</span>
                                                </label>
                                                <select disabled name="ultimateCountry"
                                                    class="form-control ultimate_company_country ultimateCountry search"
                                                    @disabled($profile->freezed)>
                                                    <option value="">Select</option>
                                                    @foreach ($countries as $result)
                                                        <option value="{{ $result->id }}"
                                                            {{ $result->id == $profile->ultimate_established_country ? 'selected' : '' }}>
                                                            {{ $result->CountryName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်း</span>
                                                    <span class="en">Phone</span>
                                                </label>
                                                <input id="ultimateCompanyPhone" disabled class="form-control"
                                                    name="ultimate_company_phone"
                                                    value="{{ $profile->ultimate_company_phone }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="en">Fax</span>
                                                </label>
                                                <input id="ultimateCompanyFax" disabled class="form-control"
                                                    name="ultimate_company_fax"
                                                    value="{{ $profile->ultimate_company_fax }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်</span>
                                                    <span class="en">Email</span>
                                                </label>
                                                <input id="ultimateCompanyEmail" disabled class="form-control"
                                                    name="ultimate_company_email"
                                                    value="{{ $profile->ultimate_company_email }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                                <div id="government_company" class="ultimateGov">
                                    <div class="row mt-3">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အစိုးရဌာနအမည်</span>
                                                    <span class="en">Government Department Name</span>
                                                </label>
                                                <input id="ultimateGovName" disabled class="form-control"
                                                    name="ultimateGovName" value="{{ $profile->ultimate_gov_name }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                    <span class="en">Ministry Name</span>
                                                </label>
                                                <input id="ultimateMinistryName" disabled class="form-control"
                                                    name="ultimate_gov_ministry_name"
                                                    value="{{ $profile->ultimate_gov_ministry_name }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်း</span>
                                                    <span class="en">Phone/span>
                                                </label>
                                                <input id="ultimateGovPhone" disabled class="form-control"
                                                    name="ultimate_gov_phone" value="{{ $profile->ultimate_gov_phone }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="en">Fax</span>
                                                </label>
                                                <input id="ultimateGovFax" disabled class="form-control"
                                                    name="ultimate_gov_fax" value="{{ $profile->ultimate_gov_fax }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်</span>
                                                    <span class="en">Email</span>
                                                </label>
                                                <input id="ultimateGovEmail" disabled class="form-control"
                                                    name="ultimate_gov_email" value="{{ $profile->ultimate_gov_email }}"
                                                    @disabled($profile->freezed)>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                @if ($profile->ultimate_organization_type == 'Company')
                                                    <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                                    <span class="en">Company Address</span>
                                                @else
                                                    <span class="mm">အစိုးရဌာနလိပ်စာ</span>
                                                    <span class="en">Government Department Address</span>
                                                @endif
                                            </label>

                                            <br />
                                            <textarea disabled class="form-control" name="ultimateAddress" @disabled($profile->freezed)>{{ $profile->ultimate_address }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="mb-1">
                                <span class="mm">ပင်မအဖွဲ့အစည်း</span>
                                <span class="en">Principal Organization</span>
                            </p>

                            <div class="form-check form-check-inline">
                                <input id="parentYes" class="form-check-input" type="radio" name="parentRadio"
                                    disabled value="1"
                                    {{ $profile->ParentOrganizationType != 0 || $profile->ParentOrganizationType == null ? 'checked' : '' }}
                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                <label class="form-check-label" for="parentYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="parentNo" class="form-check-input" type="radio" name="parentRadio"
                                    disabled value="0" {{ $profile->ParentOrganizationType == 0 ? 'checked' : '' }}
                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                <label class="form-check-label" for="parentNo">No</label>
                            </div>
                            <div class="parentInfo my-3 {{ $profile->ParentOrganizationType == 0 ? 'd-none' : '' }}">
                                <div class="row">
                                    <div class="col-6 parentTypeSelect">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ပင်မအဖွဲ့အစည်း အမျိုးအစား</span>
                                                <span class="en">Organization Type</span>
                                            </label>
                                            <select class="form-control parentType" name="parentType" disabled
                                                {{ $profile->status == 1 ? 'disabled' : '' }}>
                                                <option value="Company"
                                                    {{ $profile->ParentOrganizationType == 'Company' ? 'selected' : '' }}>
                                                    Company
                                                </option>
                                                <option value="Government"
                                                    {{ $profile->ParentOrganizationType == 'Government' ? 'selected' : '' }}>
                                                    Government
                                                </option>
                                            </select>
                                        </fieldset>
                                    </div>
                                </div>
                                <div id="parent_company" class="parentCom">
                                    <div class="row mt-3">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ပင်မကုမ္ပဏီအမည်</span>
                                                    <span class="en">Company Name</span>
                                                </label>
                                                <input id="parentCompanyName" type="text" class="form-control"
                                                    disabled name="parentCompanyName"
                                                    value="{{ $profile->ParentCompanyName }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                    <span class="en">Company Registration No</span>
                                                </label>
                                                <input id="ParentRegistrationNo" type="text" class="form-control"
                                                    name="ParentRegistrationNo" disabled
                                                    value="{{ $profile->ParentRegistrationNo }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                                    <span class="en">Company Registration Date</span>
                                                </label>
                                                <input id="company_field" type="date" class="form-control"
                                                    name="parent_company_registration_date" disabled
                                                    value="{{ $profile->parent_company_registration_date }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group ">
                                                <label>
                                                    <span class="mm">နိုင်ငံ</span>
                                                    <span class="en">Country</span>
                                                </label>
                                                <select name="parentCountry" disabled
                                                    class="form-control parent_company_country parentCountry search"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                                    <option value="">Select</option>
                                                    @foreach ($countries as $result)
                                                        <option value="{{ $result->id }}"
                                                            {{ $result->id == $profile->parentEstablishCountry ? 'selected' : '' }}>
                                                            {{ $result->CountryName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်း</span>
                                                    <span class="en">Phone/span>
                                                </label>
                                                <input id="company_field" type="text" class="form-control"
                                                    name="parent_company_phone" disabled
                                                    value="{{ $profile->parent_company_phone }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="en">Fax</span>
                                                </label>
                                                <input id="company_field" type="text" class="form-control"
                                                    name="parent_company_fax" disabled
                                                    value="{{ $profile->parent_company_fax }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်</span>
                                                    <span class="en">Email</span>
                                                </label>
                                                <input id="company_field" type="text" class="form-control"
                                                    name="parent_company_email" disabled
                                                    value="{{ $profile->parent_company_email }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                                <div id="government_company" class="parentGov">
                                    <div class="row mt-3">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အစိုးရဌာနအမည်</span>
                                                    <span class="en">Government Department Name</span>
                                                </label>
                                                <input id="parentGovName" type="text" class="form-control"
                                                    name="parentGovName" value="{{ $profile->ParentGovName }}" disabled
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                    <span class="en">Ministry Name</span>
                                                </label>
                                                <input id="government_field" type="text" class="form-control"
                                                    name="parent_gov_ministry_name" disabled
                                                    value="{{ $profile->parent_gov_ministry_name }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်း</span>
                                                    <span class="en">Phone/span>
                                                </label>
                                                <input id="government_field" type="text" class="form-control" disabled
                                                    name="parent_gov_phone" value="{{ $profile->parent_gov_phone }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="en">Fax</span>
                                                </label>
                                                <input id="government_field" type="text" class="form-control" disabled
                                                    name="parent_gov_fax" value="{{ $profile->parent_gov_fax }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်</span>
                                                    <span class="en">Email</span>
                                                </label>
                                                <input id="government_field" type="text" class="form-control" disabled
                                                    name="parent_gov_email" value="{{ $profile->parent_gov_email }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                @if ($profile->ParentOrganizationType == 'Company')
                                                    <span class="mm">ပင်မ ကုမ္ပဏီလိပ်စာ</span>
                                                    <span class="en">Company Address</span>
                                                @else
                                                    <span class="mm">အစိုးရဌာနလိပ်စာ</span>
                                                    <span class="en">Government Department Address</span>
                                                @endif
                                            </label>

                                            <br />
                                            <textarea class="form-control" disabled name="parentAddress" {{ $profile->status == 1 ? 'disabled' : '' }}>{{ $profile->parentAddress }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12 mt-3">
                                အဆိုပြု ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းဆောင်ရွက်ရာတွင် တိုက်ရိုက်ပါဝင်သည့်
                                လက်အောက်ခံကုမ္ပဏီများရှိလျှင် အဆိုပါ ကုမ္ပဏီများ၏ အမည်ကိုဖော်ပြရန် -
                                </span>
                                <br>
                                <div class="form-group mt-3">
                                    <div class="col-md-12">
                                        <div id="DirectorTbl_wrapper" class=" form-inline dt-bootstrap no-footer">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <table class="table table-bordered text-center "
                                                        style="width: 100%; overflow-x: scroll;">
                                                        <thead>
                                                            <tr>
                                                                <th class="sorting" style="width: 133px;">
                                                                    ကုမ္ပဏီအမည်
                                                                </th>
                                                                <th class="sorting" style="width: 133px;">
                                                                    ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($affiliate as $result)
                                                                <tr>
                                                                    <td>{{ $result->name }}</td>
                                                                    <td>{{ $result->country?->CountryName }}</td>
                                                                </tr>
                                                            @endforeach

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <x-yes-no class="col-12" name="currentRadio" :value="$profile->hasCurrentInvestor">
                            <x-slot name="title">
                                <span class="mm">အဆိုပြုချက်ပါ ရင်းနှီးမြှုပ်နှံသူ အချက်အလက် ပြောင်းလဲထားခြင်းရှိပါသလား။</span>
                                <span class="en">Do you have Present Investor Information? </span>
                            </x-slot>
                        </x-yes-no>
                        <div id="currentRadio" @class(['d-none' => !$profile->hasCurrentInvestor]) >
                            <div class="mt-3">
                                <h3 class="my-4 text-center">
                                    <span class="mm">ရင်းနှီးမြှုပ်နှံသူ/ ကမကထပြုသူ သတင်းအချက်အလက် (လက်ရှိ)</span>
                                    <span class="en">Investor/ Promoter Information (Present)</span>
                                </h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="" class="my-2 ">
                                            <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span>
                                            <span class="en">Investor Type</span>
                                        </label>
                                        <select class="form-select" disabled>
                                            <option selected value="">Choose Investor Type</option>
                                            <option value="1" @if ($profile->current_main_investor_type == 1) selected @endif>
                                                Individual</option>
                                            <option value="2" @if ($profile->current_main_investor_type == 2) selected @endif>
                                                Company</option>
                                            <option value="3" @if ($profile->current_main_investor_type == 3) selected @endif>
                                                Government</option>
                                        </select>
                                    </div>
                                </div>
                                @if ($profile->current_main_investor_type == 1)
                                    <div id="current_inv_individual">
                                        <div class="form-check form-check-inline mt-3">
                                            <input class="form-check-input" type="radio" disabled
                                                value="1" @if ($profile->current_investorType == 'local') checked @endif>
                                            <label class="form-check-label" for="current_investorLocal">
                                                <span class="en">Myanmar Citizen</span>
                                                <span class="mm">မြန်မာနိုင်ငံသား</span>
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline mt-3">
                                            <input disabled class="form-check-input" type="radio"
                                                value="0" @if ($profile->current_investorType == 'foreign') checked @endif>
                                            <label class="form-check-label" for="current_investorForeign">
                                                <span class="en">Foreign</span>
                                                <span class="mm">နိုင်ငံခြားသား</span>
                                            </label>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ရင်းနှီးမြှုပ်နံသူ/ ကမကထပြုသူ အမည်</span>
                                                        <span class="en">Investor/ Promoter Name</span>
                                                    </label>
                                                    <input disabled class="form-control"
                                                        value="{{ $profile->current_InvestorName }}">
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်</span>
                                                        <span class="en">NRC No</span>
                                                    </label>
                                                    <input disabled class="form-control"
                                                        value="{{ $profile->current_NRC }}">
                                                </fieldset>
                                            </div>
                                            <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖက်စ်</span>
                                                        <span class="en">Fax</span>
                                                    </label>
                                                    <input disabled class="form-control"
                                                        value="{{ $profile->current_investor_individual_local_fax }}">
                                                </fieldset>
                                            </div>
                                            <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                        <span class="en">Email Address</span>
                                                    </label>
                                                    <input disabled class="form-control"
                                                        value="{{ $profile->current_emailAddress }}">
                                                </fieldset>
                                            </div>
                                            <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ဖုန်းနံပါတ်</span>
                                                        <span class="en">Phone No</span>
                                                    </label>
                                                    <input disabled class="form-control"
                                                        value="{{ $profile->current_phoneNo }}">
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="current_foreignInvestor @if ($profile->current_investorType == 'local' || $profile->current_investorType == null) d-none @endif">
                                            <div class="row">
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ပါ့စပိုစ်နံပတ်</span>
                                                            <span class="en">Passport No</span>
                                                        </label>
                                                        <input disabled class="form-control"
                                                            value="{{ $profile->current_InvestorPassport }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">နိုင်ငံသား</span>
                                                            <span class="en">Nationality</span>
                                                        </label>
                                                        <select disabled
                                                            class="form-control search current_individual_field"
                                                        >
                                                            <option value="">Select</option>
                                                            @foreach ($nationality as $result)
                                                                <option value="{{ $result->id }}"
                                                                    {{ $result->id == $profile->current_InvestorNationality_id ? 'selected' : '' }}>
                                                                    {{ $result->NationalityName }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">ဖက်စ်</span>
                                                            <span class="en">Fax</span>
                                                        </label>
                                                        <input disabled class="form-control"

                                                            value="{{ $profile->current_investor_individual_foreign_fax }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                            <span class="en">Email Address</span>
                                                        </label>
                                                        <input disabled class="form-control"
                                                            value="{{ $profile->current_emailAddress }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ဖုန်းနံပါတ်</span>
                                                            <span class="en">Phone No</span>
                                                        </label>
                                                        <input disabled class="form-control"
                                                            value="{{ $profile->current_phoneNo }}">
                                                    </fieldset>
                                                </div>
                                            </div>
                                            <div class="col-12 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ပြည်ပလိပ်စာ</span>
                                                        <span class="en"> Address in Foreign</span>
                                                    </label>
                                                    <br />
                                                    <textarea class="form-control" disabled
                                                    >{{ $profile->current_ForeignAddress }}</textarea>
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label class="">
                                                    <span class="mm">ပြည်တွင်းလိပ်စာ</span>
                                                    <span class="en"> Address in Local</span>
                                                </label>
                                                <br />
                                                <textarea disabled class="form-control"
                                                >{{ $profile->current_LocalAddress }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                @elseif ($profile->current_main_investor_type == 2)
                                    <div id="current_inv_company">
                                        <div class="row mt-3">
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ကုမ္ပဏီအမည်</span>
                                                        <span class="en">Company Name</span>
                                                    </label>
                                                    <input disabled id="current_company_field" class="form-control"
                                                        value="{{ $profile->current_investor_company_name }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                        <span class="en">Company Registration No</span>
                                                    </label>
                                                    <input disabled id="current_company_field" class="form-control"
                                                        value="{{ $profile->current_investor_company_registration_no }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                                        <span class="en">Company Registration Date</span>
                                                    </label>
                                                    <input disabled id="current_company_field" type="date" class="form-control"

                                                        value="{{ $profile->current_investor_company_registration_date }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">နိုင်ငံ</span>
                                                        <span class="en">Country</span>
                                                    </label>
                                                    <select disabled class="form-control"
                                                    >
                                                        <option value="">Select</option>
                                                        @foreach ($countries as $result)
                                                            <option value="{{ $result->id }}"
                                                                {{ $result->id == $profile->current_investor_company_country_id ? 'selected' : '' }}>
                                                                {{ $result->CountryName }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ဖုန်း</span>
                                                        <span class="en">Phone</span>
                                                    </label>
                                                    <input disabled id="current_company_field" class="form-control"
                                                        value="{{ $profile->current_investor_company_phone }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖက်စ်</span>
                                                        <span class="en">Fax</span>
                                                    </label>
                                                    <input disabled id="current_company_field" class="form-control"
                                                        value="{{ $profile->current_investor_company_fax }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်</span>
                                                        <span class="en">Email</span>
                                                    </label>
                                                    <input disabled id="current_company_field" class="form-control"
                                                        value="{{ $profile->current_investor_company_email }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-12 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                                        <span class="en">Company Address</span>
                                                    </label>
                                                    <br />
                                                    <textarea disabled id="current_company_field" class="form-control"
                                                    >{{ $profile->current_investor_company_address }}</textarea>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($profile->current_main_investor_type == 3)
                                    <div id="current_inv_government">
                                        <div class="row mt-3">
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">အစိုးရဌာနအမည်</span>
                                                        <span class="en">Government Department Name</span>
                                                    </label>
                                                    <input disabled id="current_government_field" class="form-control"
                                                        value="{{ $profile->current_investor_gov_department_name }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                        <span class="en">Ministry Name</span>
                                                    </label>
                                                    <input disabled id="current_government_field" class="form-control"
                                                        value="{{ $profile->current_investor_gov_ministry_name }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">ဖုန်း</span>
                                                        <span class="en">Phone</span>
                                                    </label>
                                                    <input disabled id="current_government_field" class="form-control"
                                                        value="{{ $profile->current_investor_gov_phone }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖက်စ်</span>
                                                        <span class="en">Fax</span>
                                                    </label>
                                                    <input disabled id="current_government_field" class="form-control"
                                                        value="{{ $profile->current_investor_gov_fax }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်</span>
                                                        <span class="en">Email</span>
                                                    </label>
                                                    <input disabled id="current_government_field" class="form-control"
                                                        value="{{ $profile->current_investor_gov_email }}"
                                                    >
                                                </fieldset>
                                            </div>
                                            <div class="col-12 mt-3">
                                                <fieldset class="form-group">
                                                    <label class="">
                                                        <span class="mm">အစိုးရဌာနလိပ်စာ</span>
                                                        <span class="en">Government Department Address</span>
                                                    </label>
                                                    <br />
                                                    <textarea disabled id="current_government_field" class="form-control"
                                                    >{{ $profile->current_investor_gov_address }}</textarea>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="mt-4">
                                <x-yes-no class="col-12" name="current_ultimateInfo"
                                    :value="$profile->current_ultimate_organization_type != 0">
                                    <x-slot name="title">
                                        <span class="mm">အဆင့်အမြင့်ဆုံးအဖွဲ့အစည်း</span>
                                        <span class="en">Ultimate Organization</span>
                                    </x-slot>
                                </x-yes-no>
                                <div id="current_ultimateInfo" @class(['d-none' => $profile->current_ultimate_organization_type == 0, "my-3"])>
                                    <div class="row">
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label class="">
                                                    <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
                                                    <span class="en">Organization Type</span>
                                                </label>
                                                <select disabled class="form-control">
                                                    <option value="Company"
                                                        {{ $profile->current_ultimate_organization_type == 'Company' ? 'selected' : '' }}>
                                                        Company
                                                    </option>
                                                    <option value="Government"
                                                        {{ $profile->current_ultimate_organization_type == 'Government' ? 'selected' : '' }}>
                                                        Government
                                                    </option>
                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>
                                    @if ($profile->current_ultimate_organization_type == 'Company')
                                        <div id="current_ultimate_company" class="current_ultimateCom">
                                            <div class="row mt-3">
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ကုမ္ပဏီအမည်</span>
                                                            <span class="en">Company Name</span>
                                                        </label>
                                                        <input disabled id="current_ultimateCompanyName" class="form-control"
                                                            value="{{ $profile->current_ultimate_company_name }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                            <span class="en">Company Registration No</span>
                                                        </label>
                                                        <input disabled id="current_ultimateRegistrationNo" class="form-control"
                                                            value="{{ $profile->current_ultimate_company_registration_no }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                                            <span class="en">Company Registration Date</span>
                                                        </label>
                                                        <input disabled id="current_ultimateCompanyRegistrationDate" type="date" class="form-control"

                                                            value="{{ $profile->current_ultimate_company_registration_date }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">နိုင်ငံ</span>
                                                            <span class="en">Country</span>
                                                        </label>
                                                        <select disabled
                                                            class="form-control"
                                                        >
                                                            <option value="">Select</option>
                                                            @foreach ($countries as $result)
                                                                <option value="{{ $result->id }}"
                                                                    {{ $result->id == $profile->current_ultimate_established_country ? 'selected' : '' }}>
                                                                    {{ $result->CountryName }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ဖုန်း</span>
                                                            <span class="en">Phone</span>
                                                        </label>
                                                        <input disabled id="current_ultimateCompanyPhone" class="form-control"
                                                            value="{{ $profile->current_ultimate_company_phone }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">ဖက်စ်</span>
                                                            <span class="en">Fax</span>
                                                        </label>
                                                        <input disabled id="current_ultimateCompanyFax" class="form-control"
                                                            value="{{ $profile->current_ultimate_company_fax }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">အီးမေးလ်</span>
                                                            <span class="en">Email</span>
                                                        </label>
                                                        <input disabled id="current_ultimateCompanyEmail" class="form-control"
                                                            value="{{ $profile->current_ultimate_company_email }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($profile->current_ultimate_organization_type == 'Government')
                                        <div id="current_government_company" class="current_ultimateGov">
                                            <div class="row mt-3">
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">အစိုးရဌာနအမည်</span>
                                                            <span class="en">Government Department Name</span>
                                                        </label>
                                                        <input disabled id="current_ultimateGovName" class="form-control"
                                                            value="{{ $profile->current_ultimate_gov_name }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                            <span class="en">Ministry Name</span>
                                                        </label>
                                                        <input disabled id="current_ultimateMinistryName" class="form-control"
                                                            value="{{ $profile->current_ultimate_gov_ministry_name }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ဖုန်း</span>
                                                            <span class="en">Phone</span>
                                                        </label>
                                                        <input disabled id="current_ultimateGovPhone" class="form-control"
                                                            value="{{ $profile->current_ultimate_gov_phone }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">ဖက်စ်</span>
                                                            <span class="en">Fax</span>
                                                        </label>
                                                        <input disabled id="current_ultimateGovFax" class="form-control"
                                                            value="{{ $profile->current_ultimate_gov_fax }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">အီးမေးလ်</span>
                                                            <span class="en">Email</span>
                                                        </label>
                                                        <input disabled id="current_ultimateGovEmail" class="form-control"
                                                            value="{{ $profile->current_ultimate_gov_email }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label class="">
                                                    @if ($profile->current_ultimate_organization_type == 'Company')
                                                        <span class="mm"> ကုမ္ပဏီလိပ်စာ </span>
                                                        <span class="en"> ကုမ္ပဏီလိပ်စာ </span>
                                                    @else
                                                        <span class="mm"> အစိုးရဌာနလိပ်စာ </span>
                                                        <span class="en"> အစိုးရဌာနလိပ်စာ </span>
                                                    @endif
                                                </label>
                                                <br />
                                                <textarea disabled class="form-control">{{ $profile->current_ultimate_address }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <x-yes-no class="col-12" name="current_parentInfo"
                                    :value="$profile->current_ParentOrganizationType != 0">
                                    <x-slot name="title">
                                        <span class="mm">ပင်မအဖွဲ့အစည်း</span>
                                        <span class="en">Principal Organization</span>
                                    </x-slot>
                                </x-yes-no>
                                <div id="current_parentInfo" @class(['d-none' => $profile->current_ParentOrganizationType == 0, "my-3"])>
                                    <div class="row">
                                        <div class="col-6 current_parentTypeSelect">
                                            <fieldset class="form-group">
                                                <label class="">
                                                    <span class="mm">ပင်မအဖွဲ့အစည်း အမျိုးအစား</span>
                                                    <span class="en">Organization Type</span>
                                                </label>
                                                <select disabled class="form-control" name="current_parentType"
                                                >
                                                    <option value="Company"
                                                        {{ $profile->current_ParentOrganizationType == 'Company' ? 'selected' : '' }}>
                                                        Company
                                                    </option>
                                                    <option value="Government"
                                                        {{ $profile->current_ParentOrganizationType == 'Government' ? 'selected' : '' }}>
                                                        Government
                                                    </option>
                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>
                                    @if ($profile->current_ParentOrganizationType == 'Company')
                                        <div id="current_parent_company" class="current_parentCom">
                                            <div class="row mt-3">
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ကုမ္ပဏီအမည်</span>
                                                            <span class="en">Company Name</span>
                                                        </label>
                                                        <input disabled id="current_parentCompanyName" class="form-control" name="current_parentCompanyName"
                                                            value="{{ $profile->current_ParentCompanyName }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                            <span class="en">Company Registration No</span>
                                                        </label>
                                                        <input disabled id="current_parentRegistrationNo" class="form-control" name="current_ParentRegistrationNo"
                                                            value="{{ $profile->current_ParentRegistrationNo }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                                            <span class="en">Company Registration Date</span>
                                                        </label>
                                                        <input disabled id="current_parentCompanyRegistrationDate" type="date" class="form-control"
                                                            name="current_parent_company_registration_date"
                                                            value="{{ $profile->current_parent_company_registration_date }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">နိုင်ငံ</span>
                                                            <span class="en">Country</span>
                                                        </label>
                                                        <select disabled name="current_parentCountry"
                                                            class="form-control current_parent_company_country current_parentCountry search"
                                                        >
                                                            <option value="">Select</option>
                                                            @foreach ($countries as $result)
                                                                <option value="{{ $result->id }}"
                                                                    {{ $result->id == $profile->current_parentEstablishCountry ? 'selected' : '' }}>
                                                                    {{ $result->CountryName }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ဖုန်း</span>
                                                            <span class="en">Phone</span>
                                                        </label>
                                                        <input disabled id="current_parentCompanyPhone" class="form-control" name="current_parent_company_phone"
                                                            value="{{ $profile->current_parent_company_phone }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">ဖက်စ်</span>
                                                            <span class="en">Fax</span>
                                                        </label>
                                                        <input disabled id="current_parentCompanyFax" class="form-control" name="current_parent_company_fax"
                                                            value="{{ $profile->current_parent_company_fax }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">အီးမေးလ်</span>
                                                            <span class="en">Email</span>
                                                        </label>
                                                        <input disabled id="current_parentCompanyEmail" class="form-control" name="current_parent_company_email"
                                                            value="{{ $profile->current_parent_company_email }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($profile->current_ParentOrganizationType == 'Government')
                                        <div id="current_government_company1" class="current_parentGov">
                                            <div class="row mt-3">
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">အစိုးရဌာနအမည်</span>
                                                            <span class="en">Government Department Name</span>
                                                        </label>
                                                        <input disabled id="current_parentGovName" class="form-control" name="current_parentGovName"
                                                            value="{{ $profile->current_ParentGovName }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                            <span class="en">Ministry Name</span>
                                                        </label>
                                                        <input disabled id="current_parentMinistryName" class="form-control" name="current_parent_gov_ministry_name"
                                                            value="{{ $profile->current_parent_gov_ministry_name }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label class="">
                                                            <span class="mm">ဖုန်း</span>
                                                            <span class="en">Phone</span>
                                                        </label>
                                                        <input disabled id="current_parentGovPhone" class="form-control" name="current_parent_gov_phone"
                                                            value="{{ $profile->current_parent_gov_phone }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">ဖက်စ်</span>
                                                            <span class="en">Fax</span>
                                                        </label>
                                                        <input disabled id="current_parentGovFax" class="form-control" name="current_parent_gov_fax"
                                                            value="{{ $profile->current_parent_gov_fax }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <fieldset class="form-group">
                                                        <label>
                                                            <span class="mm">အီးမေးလ်</span>
                                                            <span class="en">Email</span>
                                                        </label>
                                                        <input disabled id="current_parentGovEmail" class="form-control" name="current_parent_gov_email"
                                                            value="{{ $profile->current_parent_gov_email }}"
                                                        >
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label class="">
                                                    @if ($profile->current_ParentOrganizationType == 'Company')
                                                        <span class="mm">ပင်မ ကုမ္ပဏီလိပ်စာ </span>
                                                        <span class="en">ပင်မ ကုမ္ပဏီလိပ်စာ </span>
                                                    @else
                                                        <span class="mm"> အစိုးရဌာနလိပ်စာ </span>
                                                        <span class="en"> အစိုးရဌာနလိပ်စာ </span>
                                                    @endif
                                                </label>
                                                <br />
                                                <textarea disabled class="form-control">{{ $profile->current_parentAddress }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                @php
                                    $item = $files->pull('commission_approve_attach');
                                    $file ??= $attach($item?->tag_name);
                                    $parts = ['file', $item->tag_name];
                                    $file && array_push($parts, $file->id);
                                    $input_id = implode('_', $parts);
                                    $name = $item->tag_name . ($file?->id ? "[$file->id]" : '');
                                @endphp
                                <div class="col">
                                    <label for="{{ $input_id }}" class="form-label">
                                        <span class="mm">ရင်းနှီးမြှုပ်နှံသူ အမည်ပြောင်းခွင့်ပြုစာ</span>
                                        <span class="en">Investor Name change approve letter</span>
                                    </label>
                                    <div class="d-flex gap-2">
                                        @unless($profile->freezed)
                                            <input type="hidden" name="{{ $item->tag_name }}_id[]" value="{{ $file?->id }}" />
                                            <input id="{{ $input_id }}" type="file" accept="application/pdf" class="form-control"
                                                name="{{ $item->tag_name }}[]">
                                        @endunless
                                        <x-attach :file="$file" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <x-file class="col" :item="$files->pull('investor_passport_copy')" />
                        </div>
                    </div>
                </div>

                @include('admin.business-tab-admin')

                <div id="capital" class="tabcontent">
                    <div class=" mb-5">
                        <h3 class="text-center">
                            <span class="mm">ငွေကြေးဆိုင်ရာအချက်အလက်(လက်ရှိ)</span>
                            <span class="en">Capital</span>
                        </h3>
                        <h5 class="my-4">
                            <span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ (ကျပ်)</span>
                            <span class="en">Capital Contribution</span>
                        </h5>
                        <div class="row mt-3">
                            <div class="col-6 row">
                                <div class="col-10">
                                    <fieldset class="form-group">
                                        <label class="required" for="TotalInvestmentAmount">
                                            <span class="mm">စုစုပါင်းရင်းနှီးမြှုပ်နှံမှုပမာဏ(စာသားဖြင့်ဖြည့်စွက်ရန်)</span>
                                            <span class="en">Proposal Total Investment Amount (In Million)</span>
                                        </label>
                                        <input type="text" class="form-control mt-2" id="TotalProposalInvestmentAmount" disabled
                                            name="TotalProposalInvestmentAmount" value="{{ $profile->capital->TotalProposalInvestmentAmount }}"
                                            {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    </fieldset>
                                </div>
                                {{-- <div class="col-2 align-self-end">
                                    <select class="form-control mt-2" name="total_proposal_currency_id" disabled
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ $profile->capital->total_proposal_currency_id == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6 row">
                                <div class="col-10">
                                    <fieldset class="form-group">
                                        <label><span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ (သန်း)
                                            </span><span class="en">Total Investment Amount (In Million)</span>
                                        </label>

                                        <input type="text" class="form-control mt-2" min="0" disabled
                                            name="TotalInvestmentAmount"
                                            value="{{ $profile->capital?->TotalInvestmentAmount }}"
                                            {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    </fieldset>
                                </div>
                                <div class="col-2 align-self-end">
                                    <select class="form-control mt-2" name="total_currency_id" disabled
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ $profile->capital?->total_currency_id == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 row">
                                <fieldset class="">
                                    <label for="exchange_rate" class="form-label">
                                        <span class="mm">ငွေလဲလှယ်မှုနှုန်း (မူလ)</span>
                                        <span class="en">Exchange Rate (As Per Proposal)</span>
                                    </label>
                                    <input type="text" min="0" class="form-control" disabled
                                        value="{{ $profile->capital?->exchange_rate }}"
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6 row">
                                <div class="col-10">
                                    <fieldset class="form-group">
                                        <label><span class="mm">နိုင်ငံခြားမတည် <br> ငွေရင်းပမာဏ (သန်း)
                                            </span><span class="en">Foreign Capital Amount <br> (In Million)</span>
                                        </label>

                                        <input type="text" class="form-control mt-2" min="0" disabled
                                            name="ForeignCapitalAmount"
                                            value="{{ $profile->capital?->ForeignCapitalAmount }}"
                                            {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    </fieldset>
                                </div>
                                <div class="col-2 align-self-end">
                                    <select class="form-control mt-2" name="foreign_currency_id" disabled
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ $profile->capital?->foreign_currency_id == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 row">
                                <div class="col-4">
                                    <fieldset class="form-group">
                                        <label><span class="mm">ပြည်တွင်းမတည်ငွေရင်းပမာဏ (သန်း)
                                            </span><span class="en">Local Capital Amount (In Million)</span>
                                        </label>

                                        <input type="text" class="form-control mt-2" min="0" disabled
                                            name="LocalCapitalAmount"
                                            value="{{ $profile->capital?->LocalCapitalAmount }}"
                                            {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    </fieldset>
                                </div>
                                <div class="col-2 align-self-end">
                                    <select class="form-control mt-2" name="local_currency_id" disabled
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ $profile->capital?->local_currency_id == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <fieldset class="form-group">
                                        <label for="LocalCapitalAmount" class="text-danger"><span class="mm">ဒေါ်လာပါဝင်ပါက ဖြည့်စွက်ရန်
                                            </span>
                                            <span class="en">If with USD,</span>
                                        </label>

                                        <input step="0.001" type="number" min="0" class="form-control mt-2" min="0"
                                            id="localCapitalUSD" name="localCapitalUSD"
                                            value="{{ $profile->capital->localCapitalUSD }}"
                                            {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    </fieldset>
                                </div>
                                <div class="col-2 align-self-end">
                                    {{-- USD --}}
                                    <select class="form-control mt-2" disabled>
                                        <option>
                                            USD
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h6> <b> <span class="mm">မတည်ငွေရင်းထည့်ဝင်မှုအသေးစိတ်ဇယား </span> <span
                                            class="en">Detail list of Capital to be contributed (Cash) </span> </b>
                                </h6>
                                <table class="table table-bordered text-center mt-3">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 20%">

                                            </th>
                                            <th rowspan="1" colspan="1" style="width: 40%">
                                                <span class="mm">ပြည်တွင်း ထည့်ဝင်မှု</span> <span
                                                    class="en">Local Capital </span>
                                            </th>
                                            <th rowspan="1" colspan="1" style="width: 40%">
                                                <span class="mm">ပြည်ပ ထည့်ဝင်မှု</span> <span class="en">Foreign
                                                    Capital</span>
                                            </th>

                                        </tr>
                                        <tr>
                                            <th colspan="1">
                                                <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span class="en">Amount
                                                    (In Millions)</span>
                                            </th>
                                            <th colspan="1">
                                                <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span class="en">Amount
                                                    (In Millions)</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td> <span class="mm">Equity </span> <span class="en">Equity</span>
                                            </td>
                                            <td class="d-flex gap-2">
                                                <input type="number" name="cashLocal" class="form-control me-2"
                                                    step="any" min="0"
                                                    value="{{ $profile->capital?->cashLocal }}" disabled>
                                                <select class="form-control currencyCapital" style="width: 30%"disabled>
                                                    @foreach ($currencies as $currency)
                                                        <option value="{{ $currency->id }}"
                                                            {{ 2 == $currency->id ? 'selected' : '' }}>
                                                            {{ $currency->type }}</option>
                                                    @endforeach
                                                </select>

                                                <input step="0.001" type="number" min="0" name="localEquityUSD" class="form-control local_usd2" value="{{ $profile->capital->localEquityUSD }}" disabled>
                                                <select class="form-control" style="width: 30%" {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                                    <option>USD</option>
                                                </select>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <input type="number" name="cashForeign" class="form-control me-2"
                                                        step="any" min="0"
                                                        value="{{ $profile->capital?->cashForeign }}" disabled>
                                                    <select class="form-control currencyCapital" style="width: 30%"
                                                        disabled>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}"
                                                                {{ 1 == $currency->id ? 'selected' : '' }}>
                                                                {{ $currency->type }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> <span class="mm">ချေးငွေ</span> <span class="en">Loan</span>
                                            </td>
                                            <td class="d-flex gap-2">
                                                <input type="number" name="loanLocal" class="form-control me-2"
                                                    step="any" min="0"
                                                    value="{{ $profile->capital?->loanLocal }}" disabled>
                                                <select class="form-control currencyCapital" style="width: 30%" disabled>
                                                    @foreach ($currencies as $currency)
                                                        <option value="{{ $currency->id }}"
                                                            {{ 2 == $currency->id ? 'selected' : '' }}>
                                                            {{ $currency->type }}</option>
                                                    @endforeach
                                                </select>
                                                <input step="0.001" type="number" min="0" name="localLoanUSD" class="form-control local_usd2" value="{{ $profile->capital->localLoanUSD }}" disabled>
                                                <select class="form-control" style="width: 30%" {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                                    <option>USD</option>
                                                </select>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <input type="number" name="loanForeign" class="form-control me-2"
                                                        step="any" min="0"
                                                        value="{{ $profile->capital?->loanForeign }}" disabled>
                                                    <select class="form-control currencyCapital" style="width: 30%"
                                                        disabled>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}"
                                                                {{ 1 == $currency->id ? 'selected' : '' }}>
                                                                {{ $currency->type }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                                                <span class="en">Total Value</span>
                                            </td>
                                            <td class="d-flex gap-2">
                                                <input type="text" class="form-control"
                                                    value="{{ $profile->capital?->loanLocal + $profile->capital?->cashLocal }}"
                                                    disabled>
                                                <input step="0.001" type="number" min="0" class="form-control" value="{{ $profile->capital?->localEquityUSD + $profile->capital?->localLoanUSD }}"
                                                id="localtotalUSD2" disabled>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    value="{{ $profile->capital?->loanForeign + $profile->capital?->cashForeign }}"
                                                    disabled>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h6> <b> ခွင့်ပြုမိန့်ပါ ရင်းနှီးမြှုပ်နှံမှုပမာဏ</b> </h6>
                                <table class="table table-bordered text-center mt-3">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 50%">
                                                <span class="mm">အမျိုးအစား</span> <span
                                                    class="en">Categories</span>
                                            </th>
                                            <th colspan="2" style="width: 25%">
                                                <span class="mm">ပြည်တွင်း ထည့်ဝင်မှု (သန်း) </span> <span
                                                    class="en">Local Capital (In Millions)</span>
                                            </th>
                                            <th rowspan="2" style="width: 25%">
                                                <span class="mm">ပြည်ပ ထည့်ဝင်မှု (ဒေါ်လာသန်း)</span> <span
                                                    class="en">Foreign Capital (In Millions)</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th style="width: 12.5%">
                                                <span class="mm">မြန်မာကျပ်နှင့်</span> <span class="en">MMK</span>
                                            </th>
                                            <th style="width: 12.5%">
                                                <span class="mm">ဒေါ်လာနှင့်</span> <span class="en">USD</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td> ငွေသား </td>
                                            <td>{{ $profile->capital?->cashMMK }}</td>
                                            <td>{{ $profile->capital?->localCashUSD }}</td>
                                            <td>{{ $profile->capital?->cashUSD }}</td>
                                        </tr>
                                        <tr>
                                            <td> စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</td>
                                            <td>{{ $profile->capital?->machineMMK }}</td>
                                            <td>{{ $profile->capital?->localMachineUSD }}</td>
                                            <td>{{ $profile->capital?->machineUSD }}</td>
                                        </tr>
                                        <tr>
                                            <td> ကုန်ကြမ်းပစ္စည်းများ</td>
                                            <td>{{ $profile->capital?->rawMMK }}</td>
                                            <td>{{ $profile->capital?->localRawUSD }}</td>
                                            <td>{{ $profile->capital?->rawUSD }}</td>
                                        </tr>
                                        <tr>
                                            <td> ဆောက်လုပ်ရေးသုံးပစ္စည်းများ </td>
                                            <td>{{ $profile->capital?->constructionMMK }}</td>
                                            <td>{{ $profile->capital?->localConstructionUSD }}</td>
                                            <td>{{ $profile->capital?->constructionUSD }}</td>
                                        </tr>
                                        <tr>
                                            <td> စက်တပ်ယာဉ်များ </td>
                                            <td>{{ $profile->capital?->vehicleMMK }}</td>
                                            <td>{{ $profile->capital?->localVehicleUSD  }}</td>
                                            <td>{{ $profile->capital?->vehicleUSD }}</td>
                                        </tr>
                                        <tr>
                                            <td> မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</td>
                                            <td>{{ $profile->capital?->buildingMMK }}</td>
                                            <td>{{ $profile->capital?->localBuildingUSD }}</td>
                                            <td>{{ $profile->capital?->buildingUSD }}</td>
                                        </tr>
                                        <tr>
                                            <td> ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ </td>
                                            <td>{{ $profile->capital?->furnitureMMK }}</td>
                                            <td>{{ $profile->capital->localFurnitureUSD }}</td>
                                            <td>{{ $profile->capital?->furnitureUSD }}</td>
                                        </tr>
                                        <tr>
                                            <td> တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                                မူပိုင်ခွင့်
                                                စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                                (intellectual property rights) ၏ တန်ဖိုးပမာဏ </td>
                                            <td>{{ $profile->capital?->intellectualMMK }}</td>
                                            <td>{{ $profile->capital->localIntellectualUSD }}</td>
                                            <td>{{ $profile->capital?->intellectualUSD }}</td>
                                            </td>
                                        </tr>
                                        @if ($profile->other_capital != null)
                                            @foreach ($profile->other_capital as $result)
                                                <tr>
                                                    <td>{{ $result->description }} </td>
                                                    <td>{{ $result->otherMMK }}</td>
                                                    <td>{{ $result->localOtherUSD }}</td>
                                                    <td>{{ $result->otherUSD }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                        <tr>
                                            <td>စုစုပေါင်းတန်ဖိုး</td>
                                            <td>{{ $profile->capital?->totalMMK }}</td>
                                            <td>{{ $profile->capital?->localtotalUSD }}</td>
                                            <td>{{ $profile->capital?->totalUSD }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mt-3">
                                <b> ချေးငွေဆိုင်ရာအချက်အလက်</b>
                                <br>
                                <div class="form-group mt-3">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table class="table table-bordered text-center">
                                                <thead>
                                                    <tr>
                                                        <th>
                                                            ချေးငွေအမျိုးအစား
                                                        </th>
                                                        <th>
                                                            ပြည်တွင်း/ပြည်ပချေးငွေ
                                                        </th>
                                                        <th>
                                                            ချေးယူမည့်အဖွဲ့အစည်း
                                                        </th>
                                                        <th>
                                                            ချေးယူသည့် နိုင်ငံ
                                                        </th>
                                                        <th>
                                                            အကြွေးရှင်နှင့် ဆက်နွယ်မှု
                                                        </th>
                                                        <th>
                                                            ချေးယူသည့် ကာလအမျိုး အစား
                                                        </th>
                                                        <th>
                                                            ချေးငွေပမာဏ
                                                        </th>
                                                        <th>
                                                            အတိုးနှုန်း
                                                        </th>
                                                        <th>
                                                            ငွေကြေး
                                                        </th>
                                                        <th>
                                                            ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်ပါဝင်သည့် ချေးငွေစာချုပ်
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($profile->loan as $result)
                                                        <tr>
                                                            <td>{{ $result->loan_type?->name }}</td>
                                                            <td>{{ $result->LoanInfo }}</td>
                                                            <td>{{ $result->LoanOrganization }}</td>
                                                            <td>{{ $result->country?->CountryName ?? '-'}}</td>
                                                            <td>{{ $result->creditor_relation?->creditor_relation_en ?? '-'}}</td>
                                                            <td>{{ $result->term_range?->termrange_en ?? '-'}}</td>
                                                            <td>{{ $result->LoanAmount }}</td>
                                                            <td>{{ $result->interest }}</td>
                                                            <td>{{ $result->currency?->type ?? '-' }} </td>

                                                            <td>
                                                                @if ($result->LoanAttah != null)
                                                                    <a href="{{route('file', $result->LoanAttah) }}" target="_blank"
                                                                        class="btn btn-info btn-info">View</a>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <x-file class="col" :item="$files->pull('loan_permission_attach')" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mt-3">
                                <b><span class=""> နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</span></b>
                                <br>
                                <div class="form-group">
                                    <div class="row mt-2">
                                        <div class="col-sm-12">
                                            <table class="table table-bordered text-center">
                                                <thead>
                                                    <tr>
                                                        <th>
                                                            အကြောင်းအရာ
                                                        </th>
                                                        <th>
                                                            နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (မှ)
                                                        </th>
                                                        <th>
                                                            နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (ထိ)

                                                        </th>
                                                        <th>
                                                            နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်သက်တမ်း
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($profile->capital_brought as $result)
                                                        <tr>
                                                            <td>
                                                                @if ($result->type == 0)
                                                                    မူလ
                                                                @else
                                                                    ထပ်တိုး
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ formatDateMM($result->CapitalBroughtDateFrom) }}
                                                            </td>
                                                            <td>
                                                                {{ formatDateMM($result->CapitalBroughtDateTo) }}
                                                            </td>
                                                            <td>
                                                                {{ formatPeriodMM($result->capital_brought_year, $result->capital_brought_month, $result->capital_brought_day) }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <x-file class="col mb-3" :item="$files->pull('capital_increase_decrease_attach')" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="row">
                            <div class="col-md-12 mt-3">
                                <b>ပေးပို့သူအချက်အလက်</b>
                                <br>
                                <div class="form-group mt-3">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table class="table table-bordered text-center"  >
                                                <thead>
                                                    <tr>
                                                        <th class="sorting" >
                                                            ပေးပို့သူအမျိုးအစား
                                                        </th>
                                                        <th class="sorting" >
                                                            အမည်
                                                        </th>
                                                        <th class="sorting" >
                                                            ပမာဏ(အမေရိကန်ဒေါ်လာ)
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody >
                                                    @foreach ($capitalTransfer as $result)
                                                        <tr>
                                                            <td>{{$result->TransfereeType}}</td>
                                                            <td>{{$result->TransfereeName}}</td>
                                                            <td>{{$result->AmountUSD}}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <div>
                            <p class="text-danger">
                                <span class="en">Have you ever invested before?</span>
                                <span class="mm">ယခင်ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့ဖူးခြင်းရှိပါသလား။</span>
                            </p>
                            <div class="form-check form-check-inline ms-2">
                                <input id="reinvestYes" class="form-check-input" type="radio" name="reinvest"
                                    value="1" {{ $reinvest != 0 ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="reinvestYes">
                                    Yes
                                </label>
                            </div>
                            <div class="form-check form-check-inline ms-2">
                                <input id="reinvestNo" class="form-check-input" type="radio" name="reinvest"
                                    value="0" {{ $reinvest == 0 ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="reinvestNo">
                                    No
                                </label>
                            </div>
                        </div>

                        <div id="reinvestDiv" class="mt-2 {{ $reinvest != 0 ? '' : 'd-none' }}">

                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th><span class="en">Budget Year</span><span
                                                class="mm">အမြတ်ငွေရရှိခဲ့သည့် ဘဏ္ဍာနှစ်</span></th>
                                        <th><span class="en">Reinvestment Budget Year</span><span
                                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် ဘဏ္ဍာနှစ်</span></th>
                                        <th><span class="en">Reinvestment Profit</span><span
                                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် အမြတ်ငွေ</span></th>
                                        <th><span class="en">Tax-incentive approved budget year</span><span
                                                class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ခွင့်ပြုခဲ့သည့် ဘဏ္ဍာနှစ်</span>
                                        </th>
                                        <th><span class="en">Tax-incentive budget year</span><span
                                                class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်</span></th>
                                        <th><span class="en">Tax-incentive Profit</span><span
                                                class="mm">ရရှိခဲ့သည့်အမြတ်ငွေ</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reinvests as $val)
                                        <tr>
                                            <td>{{ $val->BudgetYear }}</td>
                                            <td>{{ $val->ReinvestBudgetYear }} ( {{ $val->FromDate }} မှ
                                                {{ $val->ToDate }} အထိ )</td>
                                            <td>{{ $val->Profit }} {{ $val->reinvestCur?->type }}</td>
                                            <td>
                                                @if ($val->ApprovedYear)
                                                    {{ $val->ApprovedYear }} ( {{ $val->ApprovedYearFrom }} မှ
                                                    {{ $val->ApprovedYearTo }} အထိ
                                                    )
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($val->TaxIncentiveYear)
                                                    {{ $val->TaxIncentiveYear }} ( {{ $val->TaxYearFrom }} မှ
                                                    {{ $val->TaxYearTo }} အထိ )
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($val->TaxIncentiveProfit)
                                                    {{ $val->TaxIncentiveProfit }} {{ $val->taxCur?->type }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <x-file class="col mb-3" :item="$files->pull('reinvest_permission_attach')"/>
                        </div>

                        {{-- Tranfer Currency --}}
                        <div>
                            <p class="text-danger">
                                <span class="en">Have you transferred foreign currency?</span>
                                <span class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၆ အရ နိုင်ငံခြားငွေ လွှဲပြောင်းခဲ့ခြင်း ရှိပါသလား။</span>
                            </p>
                            <div class="form-check form-check-inline ms-2">
                                <input id="tranferYes" class="form-check-input" type="radio" name="tranferCur"
                                    value="1" disabled {{ $transfer != 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="tranferYes">
                                    Yes
                                </label>
                            </div>
                            <div class="form-check form-check-inline ms-2">
                                <input id="tranferNo" class="form-check-input" type="radio" name="tranferCur"
                                    value="0" disabled {{ $transfer == 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="tranferNo">
                                    No
                                </label>
                            </div>
                        </div>
                        <div id="transferDiv" class="mt-2 {{ $transfer != 0 ? '' : 'd-none' }}">
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>လွှဲပြောင်းခဲ့သည့် ဘဏ္ဍာနှစ်</th>
                                        <th>လွှဲပြောင်းခဲ့သည့် ပမာဏ</th>
                                        <th>ငွေအမျိုးအစား</th>
                                        <th>လွှဲပြောင်းလက်ခံ သူအမည်</th>
                                        <th>လွှဲပြောင်း လက်ခံသည့် နိုင်ငံ</th>
                                    </tr>
                                </thead>
                                <tbody id="tranferBody">
                                    @foreach ($transfers as $transfer)
                                        <tr>
                                            <td>{{ $transfer->transfer_year }}</td>
                                            <td>{{ $transfer->transfer_amount }}</td>
                                            <td>{{ $transfer->currency?->type }}</td>
                                            <td>{{ $transfer->transfree_name }}</td>
                                            <td>{{ $transfer->country?->CountryName }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <x-file class="col mb-3" :item="$files->pull('transferred_foreign_currency_permission_attach')"/>
                        </div>
                        <div class="row mt-2">
                            <x-file class="col" :item="$files->pull('investment_plan_attach')" />
                            <x-file class="col" :item="$files->pull('investment_plan_approved_attach')" />
                        </div>
                    </div>
                </div>

                @include('admin.investment-location')

                <div id="Labour" class="tabcontent">
                    <h4 class="text-center mt-2" style="text-transform: uppercase;">ဆောင်ရွက်မည့် ရင်းနှီးမြှုပ်နှံမှု ၏
                        ပထမ (၁၀) နှစ် တွင် ခန့်အပ်ရန် စီစဉ်ထားသောဝန်ထမ်းအင်အား</h4>
                    <br />

                    <div class="row">
                        <div class="col-12">
                            @php
                                $permittedList = DB::table('proposal_employees')
                                    ->where('user_id', Auth::user()->id)
                                    ->where('labourType_id', 1)
                                    ->sum('PermittedList');

                                $appointed = DB::table('appointed_labour_openings')
                                    ->where('user_id', Auth::user()->id)
                                    ->where('finish', 'yes')
                                    ->count();
                            @endphp
                            <div class="form-group">
                                <div class="col-md-12" style="overflow-x:scroll;">
                                    <div id="" class=" form-inline dt-bootstrap">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table id="" class="table table-bordered nowrap  text-center "
                                                    style="width: 100%; overflow-x: scroll;">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="3" class="sorting" tabindex="0"
                                                                aria-controls="" colspan="1">
                                                                စဉ်
                                                            </th>
                                                            <th rowspan="3" class="sorting" tabindex="0"
                                                                aria-controls="" colspan="1">
                                                                ဝန်ထမ်းအမျိုးအစား <br> (according to ISCO-08)
                                                            </th>
                                                            <th colspan="6" style="text-align:center;"
                                                                rowspan="1"> ၁၀နှစ်အတွင်းအများဆုံးခန့်ထားမည့်
                                                                စုစုပေါင်းဝန်ထမ်း</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" style="text-align:center;"
                                                                rowspan="1">
                                                                မြန်မာနိုင်ငံသား
                                                            </th>
                                                            <th colspan="3" style="text-align:center;"
                                                                rowspan="1">
                                                                နိုင်ငံခြားသား
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th style="width: 50px;text-align:center;">
                                                                အဆိုပြုချက်ပါအရေအတွက်
                                                            </th>

                                                            <th style="width: 50px;text-align:center;">
                                                                ခန့်ထားပြီး၀န်ထမ်းအရေအတွက်
                                                            </th>
                                                            <th style="width: 100px;text-align:center;">
                                                                တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက်
                                                            </th>
                                                            <th style="width: 50px;text-align:center;">
                                                                အဆိုပြုချက်ပါအရေအတွက်
                                                            </th>

                                                            <th style="width: 50px;text-align:center;">
                                                                ခန့်ထားပြီး၀န်ထမ်းအရေအတွက်
                                                            </th>
                                                            <th style="width: 100px;text-align:center;">
                                                                တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက်
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @php
                                                            $i = 1;
                                                            $mmTotal = 0;
                                                            $mmSalary = 0;
                                                            $mmPermit = 0;
                                                            $mmIncrease = 0;

                                                            $forTotal = 0;
                                                            $forSalary = 0;
                                                            $forPermit = 0;
                                                            $forIncrease = 0;
                                                        @endphp
                                                        @foreach ($foreignEmp as $foreign)
                                                            @foreach ($localEmp as $local)
                                                                @foreach ($foreignIncrease as $foreignInc)
                                                                    @foreach ($localIncrease as $localInc)
                                                                        @if (
                                                                                $local->position_id == $foreign->position_id &&
                                                                                $local->position_id == $localInc->position_id &&
                                                                                $local->position_id == $foreignInc->position_id)
                                                                            <tr>
                                                                                <td>{{ $i++ }}</td>
                                                                                <td>{{ $foreign->position?->PositionName }}
                                                                                </td>
                                                                                <td colspan="1">
                                                                                    {{ $local->quantity }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $local->PermittedList }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $localInc->quantity }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $foreign->quantity }}</td>
                                                                                <td colspan="1">
                                                                                    @php
                                                                                        $approvedLabour = $BO16_approved_labours_count->firstWhere('position_id', $foreign->position_id);
                                                                                        $approvedTotal = $approvedLabour ? $approvedLabour->total : 0; // Get total if found, otherwise 0

                                                                                        $appointedLabour = $appointedEmployeeCount->firstWhere('position_id', $foreign->position_id);
                                                                                        $appointedTotal = $appointedLabour ? $appointedLabour->total : 0;
                                                                                    @endphp
                                                                                    {{ ($foreign->PermittedList + $approvedTotal) - $appointedTotal }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $foreignInc->quantity }}</td>
                                                                            </tr>
                                                                            @php
                                                                                $mmTotal += intval($local->quantity);
                                                                                $mmSalary += intval($local->amount);
                                                                                $mmPermit += intval($local->PermittedList);
                                                                                $mmIncrease += intval($localInc->quantity);

                                                                                $forTotal += intval($foreign->quantity);
                                                                                $forSalary += intval($foreign->amount);
                                                                                $forPermit += intval(($foreign->PermittedList + $approvedTotal) - $appointedTotal);
                                                                                $forIncrease += intval($foreignInc->quantity);
                                                                            @endphp
                                                                        @endif
                                                                    @endforeach
                                                                @endforeach
                                                            @endforeach
                                                        @endforeach
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="2" rowspan="1" class="text-center">
                                                                စုစုပေါင်း
                                                            </th>
                                                            <th rowspan="1" colspan="1"
                                                                style="border-color: white;" class=" ">
                                                                {{ $mmTotal }}</th>
                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $mmPermit }}</th>
                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $mmIncrease }}</th>

                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $forTotal }}</th>
                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $forPermit }}</th>
                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $forIncrease }}</th>

                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 pt-3">
                                    <h6 class="mt-2">မူလအဆိုပြုချက်နှင့်ခန့်ထားပြီးစာရင်း</h6>
                                    <table class="table table-bordered nowrap mt-3 text-center">
                                        <thead>
                                            <tr>
                                                <th> စဉ် </th>
                                                <th>ဝန်ထမ်း</th>
                                                <th>မူလအဆိုပြု</th>
                                                <th>ယခင်တိုးမြှင့်</th>
                                                <th>စုစုပေါင်း</th>
                                                <th>ခန့်ထား</th>
                                                <th>ခန့်ရန်ကျန်</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td> (က)</td>
                                                <td>ပြည်တွင်း</td>
                                                <td class="mmtotal">{{ $mmTotal }}</td>
                                                <td class="mmIncrease">{{ $mmIncrease }}</td>
                                                <td class="mmOverallTotal">{{ $mmTotal + $mmIncrease }}</td>
                                                <td class="mmPermit">{{ $mmPermit }}</td>
                                                <td class="mmPermitLeft">{{ $mmTotal + $mmIncrease - $mmPermit }}</td>
                                            </tr>
                                            <tr>
                                                <td>(ခ)</td>
                                                <td>ပြည်ပ </td>
                                                <td class="forTotal">{{ $forTotal }}</td>
                                                <td class="forIncrease">{{ $forIncrease }}</td>
                                                <td class="forOverallTotal">{{ $forTotal + $forIncrease }}</td>
                                                <td class="forPermit">{{ $forPermit }}</td>
                                                <td class="forPermitLeft">{{ $forTotal + $forIncrease - $forPermit }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <div class="col-md-12">
                                <h6 class="mt-2"><b> ၁၀နှစ်အတွင်းနှစ်အလိုက်ခန့်ထားမည့်လူဦးရေစာရင်း</b></h6>
                                <table id="EmpTbl" class="table table-bordered nowrap mt-3 text-center"
                                    style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                နှစ်
                                            </th>
                                            <th>
                                                မြန်မာနိုင်ငံသား
                                            </th>
                                            <th>
                                                နိုင်ငံခြားသား
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>ပထမနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear1 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear1 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ဒုတိယနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear2 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear2 }}</td>
                                        </tr>
                                        <tr>
                                            <td>တတိယနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear3 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear3 }}</td>
                                        </tr>
                                        <tr>
                                            <td>စတုထ္ထနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear4 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear4 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ပဥ္စမနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear5 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear5 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ဆဌမနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear6 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear6 }}</td>
                                        </tr>
                                        <tr>
                                            <td>သတ္တမနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear7 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear7 }}</td>
                                        </tr>
                                        <tr>
                                            <td>အဋ္ဌမနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear8 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear8 }}</td>
                                        </tr>
                                        <tr>
                                            <td>နဝမနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear9 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear9 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ဒသမနှစ်</td>
                                            <td>{{ $profile->proposal_plans?->localYear10 }}</td>
                                            <td>{{ $profile->proposal_plans?->foreignYear10 }}</td>
                                        </tr>
                                        <tr>
                                            @php
                                                $avgLocal = 0;
                                                $avgForeign = 0;
                                                for ($i = 1; $i < 11; $i++) {
                                                    $local = 'localYear' . $i;
                                                    $foreign = 'foreignYear' . $i;
                                                    $avgLocal += (int) $profile->proposal_plans?->$local;
                                                    $avgForeign += (int) $profile->proposal_plans?->$foreign;
                                                }
                                            @endphp
                                            <td><b>ပျမ်းမျှဝန်ထမ်း</b></td>
                                            <td>{{ $avgLocal / 10 }}</td>
                                            <td>{{ $avgForeign / 10 }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="mt-2"><b>လက်ရှိခန့်ထားပြီးနိုင်ငံခြားသားဝန်ထမ်းများ</b></h6>
                            <a href="{{route('profile_foreign_labour_export_admin', $profile->id)}}" class="btn btn-success">
                                <i class="fa fa-solid fa-download"></i> Export Excel
                            </a>
                            <!-- Wrapper for the table with scrolling and sticky header -->
                            <div style="overflow-x: auto; max-height: 600px;">
                                <!-- Main table -->
                                <table class="table table-bordered mt-2 text-center" style="width: 100%;">
                                    <thead style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">
                                        <tr>
                                            <th>စဉ်</th>
                                            <th>အမည်</th>
                                            <th>ဖုန်းနံပါတ်</th>
                                            <th>အီးမေးလ်</th>
                                            <th>နိုင်ငံကူးလက်မှတ်အမှတ်</th>
                                            <th>မွေးသက္ကရာဇ် (လရက်နှစ်)</th>
                                            <th>ကျား/မ</th>
                                            <th>နိုင်ငံသား</th>
                                            <th>အလုပ်လုပ်ခွင့်ကာလ</th>
                                            <th>ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ)</th>
                                            <th>ကော်မရှင့်ခွင့်ပြုသည့်ကာလ (အထိ)</th>
                                            <th>အိမ်ထောင် ရှိ/မရှိ</th>
                                            <th>နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ</th>
                                            <th>ဝန်ထမ်းရာထူး</th>
                                            <th>လက်ရှိလစာ</th>
                                            <th>ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ</th>
                                            <th>ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ</th>
                                            <th>ကော်မရှင်ခွင့်ပြုစာ အမှတ်</th>
                                            <th>ကော်မရှင်ခွင့်ပြု ရက်</th>
                                            <th>နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ</th>
                                            <th>Resign</th>
                                            <th>MIC မှ ခန့်အပ်စာ</th>
                                            <th>ဝန်ထမ်းဓာတ်ပုံ</th>
                                            <th>နိုင်ငံကူးလက်မှတ် မိတ္တူ</th>
                                            <th>ကတိဝန်ခံချက်</th>
                                            <th>အလုပ်သမားမှတ်ပုံတင်ကဒ်</th>
                                            <th>Additional Attachments</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tbody>
                                            @php $i=1; @endphp
                                            @foreach ($appointedEmployee as $result)
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $result->LabourName }}</td>
                                                    <td>{{ $result->phone }}</td>
                                                    <td>{{ $result->email }}</td>
                                                    <td>{{ $result->PassportNo }}</td>
                                                    <td>{{ formatDateMM($result->DateOfBirth) }}</td>
                                                    <td>{{ $result->gender == 1 ? 'ကျား' : 'မ' }}</td>
                                                    <td>{{ $result->nationality?->NationalityName }}</td>
                                                    <td>{{ $result->stay_extension?->StayExtensionMM }}</td>
                                                    <td>{{ formatDateMM($result->StartWorkingDate) }}</td>
                                                    <td>{{ formatDateMM($result->EndWorkingDate) }}</td>
                                                    <td>{{ $result->MartialStatus == 1 ? 'အိမ်ထောင်ရှိ' : 'အိမ်ထောင်မရှိ' }}</td>
                                                    <td>{{ $result->country?->CountryName }}</td>
                                                    <td>{{ $result->position?->PositionName }}</td>
                                                    <td>{{ $result->CurrentSalary }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}
                                                    </td>
                                                    <td>{{ $result->LocalAddress }}</td>
                                                    <td>{{ $result->ForeignAddress }}</td>
                                                    <td>{{ $result->ApproveLetterNo }}</td>
                                                    <td>{{ formatDateMM($result->ApproveDate) }}</td>
                                                    <td>{{ $result->StayExtensionTime }}</td>
                                                    <td>{{ $result->ResignStatus }}</td>
                                                    <td><a href="{{ route('file', $result->MICPermitAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a></td>
                                                    <td><a href="{{ route('file', $result->LabourPhotoAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a></td>
                                                    <td><a href="{{ route('file', $result->PassportCopyAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a></td>
                                                    <td><a href="{{ route('file', $result->PledgeAllegianceAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a></td>
                                                    <td>
                                                    @if ($result->LabourCardAttach)
                                                        <a href="{{ route('file', $result->LabourCardAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a>
                                                    @else
                                                        -
                                                    @endif
                                                    </td>
                                                    <td>
                                                        @forelse ($result->media as $m)
                                                            <a href="{{ route('file', str_replace('/storage', '', $m->getUrl())) }}" target="_blank"
                                                                class="btn btn-primary m-1"> {{ $m->name }} </a>
                                                        @empty
                                                            -
                                                        @endforelse
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @foreach ($BO16_approved_labours as $result)
                                                <tr>
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $result->LabourName }}</td>
                                                    <td>{{ $result->phone }}</td>
                                                    <td>{{ $result->email }}</td>
                                                    <td>{{ $result->PassportNo }}</td>
                                                    <td>{{ formatDateMM($result->DateOfBirth) }}</td>
                                                    <td>{{ $result->gender == 1 ? 'ကျား' : 'မ' }}</td>
                                                    <td>{{ $result->nationality?->NationalityName }}</td>
                                                    <td>{{ $result->application_head->stay_extension ? $result->application_head->stay_extension->StayExtensionMM : '' }}</td>
                                                    <td>{{ formatDateMM($result->StartWorkingDate) }}</td>
                                                    <td>{{ formatDateMM($result->EndWorkingDate) }}</td>
                                                    <td>{{ $result->MartialStatus == 1 ? 'အိမ်ထောင်ရှိ' : 'အိမ်ထောင်မရှိ' }}</td>
                                                    <td>{{ $result->country?->CountryName }}</td>
                                                    <td>{{ $result->position?->PositionName }}</td>
                                                    <td>{{ $result->CurrentSalary }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}
                                                    </td>
                                                    <td>{{ $result->LocalAddress }}</td>
                                                    <td>{{ $result->ForeignAddress }}</td>
                                                    <td> - </td>
                                                    <td>{{ formatDateMM($result->ApproveDate) }}</td>
                                                    <td>{{ $result->StayExtensionTime ? $result->stayExtensionTime : 0 }}</td>
                                                    <td>{{ $result->ResignStatus }}</td>
                                                    <td>
                                                        @if ($result->MICPermitAttach)
                                                            <a href="{{ route('file', $result->MICPermitAttach) }}" target="_blank"
                                                                class="btn btn-primary ">View</a>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('file', $result->LabourPhotoAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('file', $result->PassportCopyAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('file', $result->PledgeAllegianceAttach) }}" target="_blank"
                                                            class="btn btn-primary ">View</a></td>
                                                    <td>
                                                        -
                                                    </td>
                                                    <td>
                                                        @forelse ($result->other_attachment as $m)
                                                            <a href="{{ route('file', $m->attachment) }}" target="_blank"
                                                                class="btn btn-primary m-1"> {{ $m->title }} </a>
                                                        @empty
                                                            -
                                                        @endforelse
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <x-file class="col" :item="$files->pull('employment_list_attach')" />
                    </div>
                    <div class="row mt-2">
                        <x-files class="col" :item="$files->pull('appointed_employment_list_attach')" />
                        <x-files class="col" :item="$files->pull('increased_employment_list_attach')" />
                    </div>
                </div>

                <div id="production" class="tabcontent">
                    <div>
                        <h3 class="text-center ">ထုတ်ကုန်အချက်အလက်</span></h3>
                        <table class="table table-bordered mt-5">
                            <tr>
                                <th>တင်ပို့/ရောင်းချသည့်နိုင်ငံများ</th>
                                <th>တင်ပို့သည့်ပုံစံ</th>
                            </tr>
                            <tr>
                                <td>
                                    @foreach ($product_countries as $country)
                                        <span class="badge bg-primary">{{ $country->CountryName }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $profile->product_export_type?->ExportTypeMM }}</td>
                            </tr>
                        </table>
                        <!----Start---------------------------- ပြည်ပထုတ်ကုန် ---------------------------->
                        <div id="foreignForm" class="row">
                            @foreach ($product_foreign->groupBy('type') as $type => $products)
                                <div class="col-md-12 ">
                                    <table id="myTableProduct"
                                        class="table table-bordered display hover cell-border data-table text-center mt-3"
                                        width="100%" style="display: block;overflow-x: auto; overflow-y: hidden;">
                                        <thead style="vertical-align:middle; text-align:center;">
                                            <tr class="tr">
                                                <th colspan="54" style="text-align:left"><span
                                                        class="en">Foreign
                                                        Products</span><span
                                                        class="mm">အဆိုပြုချက်ပါ{{ $type == 1 ? 'ထပ်တိုး' : 'မူလ' }}ထုတ်ကုန်စာရင်း(ပြည်ပတင်ပို့)</span>
                                                </th>
                                            </tr>
                                            <tr>


                                                <th width="10%"></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <!-- <th><span class="en">Export Country</span><span
    class="mm">တင်ပို့မည့်နိုင်ငံ</span></th> -->
                                                <th colspan="5">First Year</th>
                                                <th colspan="5">Second Year</th>
                                                <th colspan="5">Third Year</th>
                                                <th colspan="5">Fourth Year</th>
                                                <th colspan="5">Fifth Year</th>
                                                <th colspan="5">Sixth Year</th>
                                                <th colspan="5">Seventh Year</th>
                                                <th colspan="5">Eighth Year</th>
                                                <th colspan="5">Ninth Year</th>
                                                <th colspan="5">Tenth Year</th>

                                            </tr>
                                            <tr>
                                                <th>#</th>
                                                <th>အကြောင်းအရာ</th>
                                                <th><span class="en">Product Name/ HS Code</span><span
                                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုဒ်နံပါတ်</span></th>
                                                <th><span class="en">Brand</span><span
                                                        class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                                                <!-- <th><span class="en">Export Country</span><span
    class="mm">တင်ပို့မည့်နိုင်ငံ</span></th> -->

                                                <!-- First Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- First End -->

                                                <!-- Second Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Second End -->

                                                <!-- Third Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Third End -->

                                                <!-- Fourth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fourth End -->

                                                <!-- Fifth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fifth End -->

                                                <!-- Sixth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Sixth End -->

                                                <!-- Seventh Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Seventh End -->

                                                <!-- Eighth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Eighth End -->

                                                <!-- Ninth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Ninth End -->

                                                <!-- Tenth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Tenth End -->


                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($products as $product_foreigner)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $product_foreigner->type == 1 ? 'ထပ်တိုး' : 'မူလ' }}</td>
                                                    <td>{{ $product_foreigner->Description }}/{{ $product_foreigner->hscode?->code }}
                                                    </td>
                                                    <td>{{ $product_foreigner->Brand }}</td>
                                                    @foreach ($yearlyProducts as $yearlyProduct)
                                                        @if ($yearlyProduct->product_id == $product_foreigner->id)
                                                            <td>{{ $yearlyProduct->unit ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                            <br>

                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table
                                        class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                                        width="100%">
                                        <thead style="vertical-align:middle; text-align:center;">
                                            <tr class="tr">
                                                <th colspan="54" style="text-align:left;"><span
                                                        class="en">Exported Products(Foreign)</span><span
                                                        class="mm">တင်ပို့ပြီးထုတ်ကုန်စာရင်း(ပြည်ပ)</span></th>
                                            </tr>
                                            <tr>
                                                <th>#</th>
                                                <th><span class="en">Product Name/ HS Code</span><span
                                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုဒ်နံပါတ်</span></th>
                                                <th><span class="en">Brand</span><span
                                                        class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span></th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($actual_products['foreign'] ?? [] as $item)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $item->desc }} / {{ $item->hs_code?->code }}</td>
                                                    <td>{{ $item->brand }}</td>
                                                    <td>{{ $item->unit }}</td>
                                                    <td>{{ $item->qty }}</td>
                                                    <td>{{ $item->total }}</td>
                                                    <td>{{ $item->currency?->type }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!----End---------------------------- ပြည်ပထုတ်ကုန် ---------------------------->

                        <!----Start---------------------------- ပြည်တွင်းထုတ်ကုန် ---------------------------->

                        <div id="localForm" class="row mt-5">
                            @foreach ($product_local->groupBy('type') as $type => $products)
                                <div class="col-md-12 ">


                                    <table id="myLocalTableProduct"
                                        class="table table-bordered display hover cell-border data-table text-center scrollableTable"
                                        width="100%" style="display: block;overflow-x: auto; overflow-y: hidden;">
                                        <thead style="vertical-align:middle; text-align:center;">
                                            <tr class="tr">
                                                <th colspan="54" style="text-align:left;"><span class="en">Local
                                                        Products</span><span
                                                        class="mm">အဆိုပြုချက်ပါ{{ $type == 1 ? 'ထပ်တိုး' : 'မူလ' }}ထုတ်ကုန်စာရင်း(ပြည်တွင်းရောင်းချ)</span>
                                                </th>
                                            </tr>
                                            <tr>

                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th colspan="5">First Year</th>
                                                <th colspan="5">Second Year</th>
                                                <th colspan="5">Third Year</th>
                                                <th colspan="5">Fourth Year</th>
                                                <th colspan="5">Fifth Year</th>
                                                <th colspan="5">Sixth Year</th>
                                                <th colspan="5">Seventh Year</th>
                                                <th colspan="5">Eighth Year</th>
                                                <th colspan="5">Ninth Year</th>
                                                <th colspan="5">Tenth Year</th>

                                            </tr>
                                            <tr>
                                                <th>#</th>
                                                <th>အကြောင်းအရာ</th>
                                                <th><span class="en">Product Name/ HS Code</span><span
                                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုဒ်နံပါတ်</span></th>
                                                <th><span class="en">Brand</span><span
                                                        class="mm">ထုတ်ကုန်တံဆိပ်</span></th>


                                                <!-- First Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- First Year End -->

                                                <!-- Second Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Second End -->

                                                <!-- Third Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Third End -->

                                                <!-- Fourth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fourth End -->

                                                <!-- Fifth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fifth End -->

                                                <!-- Sixth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Sixth End -->

                                                <!-- Seventh Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Seventh End -->

                                                <!-- Eighth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Eighth End -->

                                                <!-- Ninth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Ninth End -->

                                                <!-- Tenth Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Tenth End -->

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($products as $product_locate)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $product_locate->type == 1 ? 'ထပ်တိုး' : 'မူလ' }}</td>
                                                    <td>{{ $product_locate->Description }}/{{ $product_locate->hscode?->code }}
                                                    </td>
                                                    <td>{{ $product_locate->Brand }}</td>
                                                    @foreach ($yearlyProducts as $yearlyProduct)
                                                        @if ($yearlyProduct->product_id == $product_locate->id)
                                                            <td>{{ $yearlyProduct->unit ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                            <br>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table
                                        class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                                        width="100%">
                                        <thead style="vertical-align:middle; text-align:center;">
                                            <tr class="tr">
                                                <th colspan="54" style="text-align:left;"><span class="en">Sold
                                                        Products(Local)</span><span
                                                        class="mm">ရောင်းချပြီးထုတ်ကုန်စာရင်း(ပြည်တွင်း)</span></th>
                                            </tr>
                                            <tr>
                                                <th>#</th>
                                                <th><span class="en">Product Name/ HS Code</span><span
                                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုဒ်နံပါတ်</span></th>
                                                <th><span class="en">Brand</span><span
                                                        class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span></th>
                                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                                </th>
                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>
                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($actual_products['local'] ?? [] as $item)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $item->desc }} / {{ $item->hs_code?->code }}</td>
                                                    <td>{{ $item->brand }}</td>
                                                    <td>{{ $item->unit }}</td>
                                                    <td>{{ $item->qty }}</td>
                                                    <td>{{ $item->total }}</td>
                                                    <td>{{ $item->currency?->type }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-----End----------------- ပြည်တွင်းထုတ်ကုန်--------------------------------------->
                    </div>
                    <div>
                        <div class="mt-5">
                            <h3 class="text-center ">ဝန်ဆောင်မှုအချက်အလက်</span></h3>
                            <table class="table table-bordered mt-5">
                                <tr>
                                    <th>တင်ပို့/ရောင်းချသည့်နိုင်ငံများ</th>
                                    <th>တင်ပို့သည့်ပုံစံ</th>
                                </tr>
                                <tr>
                                    <td>
                                        @foreach ($service_countries as $country)
                                            <span class="badge bg-primary">{{ $country->CountryName }}</span>
                                        @endforeach
                                    </td>
                                    <td>{{ $profile->service_export_type?->ExportTypeMM }}</td>
                                </tr>
                            </table>
                            <div id="foreignServiceForm" class="table-responsive">
                                @foreach ($service_foreign->groupBy('type') as $type => $service)
                                    <table class="table table-bordered mt-5 text-center">
                                        <thead class="text-center">
                                            <tr class="text-start" style="background-color: #F1F1F1">
                                                <th colspan="52">
                                                    <span class="en">Foreign Services</span>
                                                    <span
                                                        class="mm">အဆိုပြုချက်ပါ{{ $type == 1 ? 'ထပ်တိုး' : 'မူလ' }}ဝန်ဆောင်မှုပမာဏ(ပြည်ပ)</span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th colspan="5">First Year</th>
                                                <th colspan="5">Second Year</th>
                                                <th colspan="5">Third Year</th>
                                                <th colspan="5">Fourth Year</th>
                                                <th colspan="5">Fifth Year</th>
                                                <th colspan="5">Sixth Year</th>
                                                <th colspan="5">Seventh Year</th>
                                                <th colspan="5">Eighth Year</th>
                                                <th colspan="5">Ninth Year</th>
                                                <th colspan="5">Tenth Year</th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <th>#</th>
                                                <th>အကြောင်းအရာ</th>
                                                <th><span class="en">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                        class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>
                                                <th>
                                                    <span class="en">ခန့်မှန်းဝင်ငွေ</span>
                                                    <span class="mm">ခန့်မှန်းဝင်ငွေ</span>
                                                </th>
                                                <th><span class="en">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span>
                                                    <span class="mm">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span></th>
                                                <!-- First Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- First Year End -->

                                                <!-- Second Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Second Year End -->

                                                <!-- Third Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Third Year End -->

                                                <!-- Fourth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fourth Year End -->

                                                <!-- Fifth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fifth Year End -->

                                                <!-- Sixth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Sixth Year End -->

                                                <!-- Seventh Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Seventh Year End -->

                                                <!-- Eighth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Eighth Year End -->

                                                <!-- Ninth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Ninth Year End -->

                                                <!-- Tenth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Tenth Year End -->
                                                <th>မှတ်ချက်</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($service as $service_foreigner)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $service_foreigner->type == 1 ? 'ထပ်တိုး' : 'မူလ' }}</td>
                                                    <td>{{ $service_foreigner->Description }}</td>
                                                    <td>{{ $service_foreigner->expected_income }}</td>
                                                    <td>{{ $service_foreigner->Description .' / '}}{{ $service_foreigner->hscode?->code ?? '-'}}</td>

                                                    @foreach ($yearlyProducts as $yearlyProduct)
                                                        @if ($yearlyProduct->product_id == $service_foreigner->id)
                                                            <td>{{ $yearlyProduct->unit ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                    <td>{{ $service_foreigner->Remark ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endforeach
                            </div>
                            <br>
                            <div class="table-responsive">
                                <table class="table-bordered display hover cell-border table text-center"
                                    width="100%">
                                    <thead style="vertical-align:middle; text-align:center;">
                                        <tr class="tr" style="text-align:left;">
                                            <th colspan="54">
                                                <span class="en">Sold Services(Foreign)</span>
                                                <span class="mm">ရောင်းချပြီးဝန်ဆောင်မှုပမာဏ(ပြည်ပ)</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>#</th>
                                            <th><span class="en">Service Type</span><span
                                                    class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>
                                            <th>
                                                <span class="en">ခန့်မှန်းဝင်ငွေ</span>
                                                <span class="mm">ခန့်မှန်းဝင်ငွေ</span>
                                            </th>
                                            <th><span class="en">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span><span
                                                    class="mm">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span></th>
                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>

                                            <th><span class="en">မှတ်ချက်</span><span class="mm">မှတ်ချက်</span>
                                            </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($actual_services['foreign'] ?? [] as $item)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $item->desc }}</td>
                                                <td>{{ $item->expected_income }}</td>
                                                <td>{{ $item->desc.' / ' }}{{ $item->hs_code?->code ?? '-' }}</td>
                                                <td>{{ $item->unit }}</td>
                                                <td>{{ $item->qty }}</td>
                                                <td>{{ $item->total }}</td>
                                                <td>{{ $item->currency?->type }}</td>
                                                <td>{{ $item->remark ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div id="localServiceForm" class="table-responsive">
                                @foreach ($service_local->groupBy('type') as $type => $services)
                                    <table class="table table-bordered mt-5 text-center">
                                        <thead class="text-center">
                                            <tr class="text-start" style="background-color: #F1F1F1">
                                                <th colspan="52">
                                                    <span class="en">Local Services</span>
                                                    <span
                                                        class="mm">အဆိုပြုချက်ပါ{{ $type == 1 ? 'ထပ်တိုး' : 'မူလ' }}ဝန်ဆောင်မှုပမာဏ(ပြည်တွင်း)</span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th colspan="5">First Year</th>
                                                <th colspan="5">Second Year</th>
                                                <th colspan="5">Third Year</th>
                                                <th colspan="5">Fourth Year</th>
                                                <th colspan="5">Fifth Year</th>
                                                <th colspan="5">Sixth Year</th>
                                                <th colspan="5">Seventh Year</th>
                                                <th colspan="5">Eighth Year</th>
                                                <th colspan="5">Ninth Year</th>
                                                <th colspan="5">Tenth Year</th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <th>#</th>
                                                <th>အကြောင်းအရာ</th>
                                                <th><span class="en">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                        class="mm">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span></th>
                                                <th>
                                                    <span class="en">ခန့်မှန်းဝင်ငွေ</span>
                                                    <span class="mm">ခန့်မှန်းဝင်ငွေ</span>
                                                </th>
                                                <th><span class="en">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span><span
                                                    class="mm">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span></th>
                                                <!-- First Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- First Year End -->

                                                <!-- Second Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>
                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Second Year End -->

                                                <!-- Third Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Third Year End -->

                                                <!-- Fourth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fourth Year End -->

                                                <!-- Fifth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Fifth Year End -->

                                                <!-- Sixth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>


                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Sixth Year End -->

                                                <!-- Seventh Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Seventh Year End -->

                                                <!-- Eighth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Eighth Year End -->

                                                <!-- Ninth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Ninth Year End -->

                                                <!-- Tenth Year Start -->
                                                <th><span class="en">Unit</span><span
                                                        class="mm">ရေတွက်ပုံ</span>
                                                </th>

                                                <th><span class="en">အရေအတွက်</span><span
                                                        class="mm">အရေအတွက်</span>
                                                </th>

                                                <th><span class="en">Unit Price</span><span
                                                        class="mm">ဈေးနှုန်း</span></th>

                                                <th><span class="en">Total Price</span><span
                                                        class="mm">တန်ဖိုး</span></th>

                                                <th><span class="en">Currency</span><span
                                                        class="mm">ငွေကြေးပုံစံ</span></th>
                                                <!-- Tenth Year End -->
                                                <th>မှတ်ချက်</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($services as $service_localer)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $service_localer->type == 1 ? 'ထပ်တိုး' : 'မူလ' }}</td>
                                                    <td>{{ $service_localer->Description }}</td>
                                                    <td>{{ $service_localer->expected_income }}</td>
                                                    <td>{{ $service_localer->Description.' / ' }}{{ $service_localer->hscode?->code ?? '-' }}</td>

                                                    @foreach ($yearlyProducts as $yearlyProduct)
                                                        @if ($yearlyProduct->product_id == $service_localer->id)
                                                            <td>{{ $yearlyProduct->unit ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                            <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                    <td>{{ $service_localer->Remark ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endforeach
                            </div>
                            <br>

                            <div class="table-responsive">
                                <table class="table-bordered display hover cell-border table text-center"
                                    width="100%">
                                    <thead style="vertical-align:middle; text-align:center;">
                                        <tr class="tr" style="text-align:left;">
                                            <th colspan="54">
                                                <span class="en">Sold Services(Local)</span>
                                                <span class="mm">ရောင်းချပြီးဝန်ဆောင်မှုပမာဏ(ပြည်တွင်း)</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>#</th>
                                            <th><span class="en">Service Type</span><span
                                                    class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>
                                            <th>
                                                <span class="en">ခန့်မှန်းဝင်ငွေ</span>
                                                <span class="mm">ခန့်မှန်းဝင်ငွေ</span>
                                            </th>
                                            <th><span class="en">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span><span
                                                    class="mm">ဝန်ဆောင်မှုအမည်/HS ကုတ်နံပါတ်</span></th>
                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>


                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>

                                            <th><span class="en">မှတ်ချက်</span><span class="mm">မှတ်ချက်</span>
                                            </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($actual_services['local'] ?? [] as $item)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $item->desc }}</td>
                                                <td>{{ $item->expected_income}}</td>
                                                <td>{{ $item->desc.' / ' }}{{ $item->hs_code?->code ?? '-' }}</td>
                                                <td>{{ $item->unit }}</td>
                                                <td>{{ $item->qty }}</td>
                                                <td>{{ $item->total }}</td>
                                                <td>{{ $item->currency?->type }}</td>
                                                <td>{{ $item->remark ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="container">
                        <x-yes-no-file class="mt-3" name="amend_production_list">
                            <span class="en">Have you ever amended Production List?</span>
                            <span class="mm">ထုတ်ကုန်စာရင်းအားပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
                        </x-yes-no-file>

                        <div class="row mt-2">
                            <x-file class="col" :item="$files->pull('production_list_attach')" />
                        </div>

                        <div class="row mt-2">
                            <x-file class="col" :item="$files->pull('service_list_attach')" />
                        </div>
                    </div>
                </div>

                @include('proposal.attachment')
                <div id="machine" class="tabcontent">
                    <label style="font-weight: bold;">စက်ပစ္စည်းနှင့် စက်ကိရိယာများ၏ အသေးစိတ်စာရင်း</label><br>
                    <label class="text-secondary">ပြည်ပဝယ်ယူမှု</label><br>
                    <label class="text-secondary">အခွန်ကင်းလွတ်ခွင့် သက်သာခွင့်ဖြင့် တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့်
                        စက်ကိရိယာများစာရင်း</label><br>
                    @foreach ($machineTaxExempts->groupBy('machineType_id') as $type => $machines)
                        <h6 class="fs-5 text-center">{{ $machine_types->find($type)->name_mm }}</h6>
                        @component('proposal.machine-table-admin', ['items' => $machines])
                            @foreach ($machines as $val)
                                @include('admin.machine-row', ['val' => $val])
                            @endforeach
                        @endcomponent
                    @endforeach
                    <br>
                    <label class="text-secondary">ပြည်ပဝယ်ယူမှု</label><br>
                    <label class="text-secondary">အခွန်ပေးဆောင်၍ တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့် စက်ကိရိယာများစာရင်း </label><br>
                    @component('proposal.machine-table-admin', ['items' => $machineTax])
                        @foreach ($machineTax as $val)
                            @include('admin.machine-row', ['val' => $val])
                        @endforeach
                    @endcomponent
                    <br>
                    <label class="text-secondary"><span class="en">Local Purchase</span>ပြည်တွင်းဝယ်ယူမှု</span></label><br>
                    @component('proposal.machine-table-admin', ['items' => $localMachines])
                        @foreach ($localMachines as $val)
                            @include('admin.machine-row', ['val' => $val])
                        @endforeach
                    @endcomponent
                    <br>
                    <span class="badge bg-info p-2 my-3" style="font-size: 16px;">Machine Total - {{ $machineTaxExempts->merge($machineTax)->merge($localMachines)->sum('proposal_total') }} $</span>
                    <span class="badge bg-info p-2 my-3" style="font-size: 16px;">Tax Exempt Machine Total - {{ $machineTaxExempts->sum('   proposal_total') }} $</span>

                    <x-yes-no-file class="mt-3" name="updated_machinery_list">
                        <span class="en">Have you ever amended Machinery List?</span>
                        <span class="mm">စက်ပစ္စည်းစာရင်းအား ပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
                    </x-yes-no-file>

                    {{-- <x-yes-no-file class="mt-3" name="updated_machinery_list">
                        <span class="en">Have you ever updated Machinery List?</span>
                        <span class="mm">နောက်ဆုံးပြင်ဆင်ခွင့်ပြုခဲ့သည့် စက်ပစ္စည်းစာရင်းရှိပါသလား</span>
                    </x-yes-no-file> --}}

                    <div class="row mt-2">
                        <x-file class="col" :item="$files->pull('machinery_list_attach')" />
                    </div>

                    <div class="row mt-2">
                        <x-file class="col" :item="$files->pull('balance_machinery_list_attach')" />
                    </div>

                    <br>

                    <x-yes-no-file class="mt-3" name="updated_construction_list">
                        <span class="en">Have you ever amended Construction Material List?</span>
                        <span class="mm">ဆောက်လုပ်ရေးပစ္စည်းစာရင်းအား ပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
                    </x-yes-no-file>

                    {{-- <x-yes-no-file class="mt-3" name="updated_construction_list">
                        <span class="en">Have you ever updated Construction Material List?</span>
                        <span class="mm">နောက်ဆုံးပြင်ဆင်ခွင့်ပြုခဲ့သည့် ဆောက်လုပ်ရေးပစ္စည်းစာရင်းရှိပါသလား</span>
                    </x-yes-no-file> --}}

                    <div class="row mt-2">
                        <x-file class="col" :item="$files->pull('construction_list_attach')" />
                    </div>
                    <div class="row mt-2">
                        <x-file class="col" :item="$files->pull('balance_construction_list_attach')" />
                    </div>
                </div>
                {{-- Raw Proposal --}}

                <div id="raw" class="tabcontent">
                    <label style="font-weight: bold;"><span class="en">Detail Value of Raw Materials</span>ကုန်ကြမ်းပစ္စည်းများ၏
                        အသေးစိတ်စာရင်း</span></label><br>
                    <label class="text-secondary"><span class="en">Foreign Purchase</span>ပြည်ပဝယ်ယူမှု</span></label><br>

                    @component('proposal.raw-table-admin', ['items' => $foreignRaws])
                        @foreach ($foreignRaws as $val)
                            @include('admin.raw-row', ['val' => $val])
                        @endforeach
                    @endcomponent

                    <br>
                    <label class="text-secondary">ပြည်တွင်းဝယ်ယူမှု</label><br>
                    @component('proposal.raw-table-admin', ['items' => $localRaws])
                        @foreach ($localRaws as $val)
                            @include('admin.raw-row', ['val' => $val])
                        @endforeach
                    @endcomponent
                    <br>
                    <span class="badge bg-info p-2 my-3" style="font-size: 16px;">Raw Total - {{ $localRaws->merge($foreignRaws)->sum('proposal_total') }} $</span>
                    <!-- Raw Modal -->
                    <x-yes-no-file class="mt-3" name="amend_raw_list">
                        <span class="en">Have you ever amended Raw Material List?</span>
                        <span class="mm">ကုန်ကြမ်းပစ္စည်းစာရင်းအား ပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
                    </x-yes-no-file>

                    <x-yes-no-file class="mt-3" name="updated_raw_list">
                        <span class="en">Have you ever updated Raw Material List?</span>
                        <span class="mm">နောက်ဆုံးပြင်ဆင်ခွင့်ပြုခဲ့သည့် ကုန်ကြမ်းပစ္စည်းစာရင်းရှိပါသလား</span>
                    </x-yes-no-file>

                    <div class="row mt-2">
                        <x-file class="col" :item="$files->pull('raw_list_attach')" />
                        <x-file class="col" :item="$files->pull('balance_raw_list_attach')" />
                    </div>
                </div>
        </div>
    </div>

    </div>


    <div class="mt-3 d-flex justify-content-left ms-4 mb-4 gap-2">
        {{-- $profile->remarked(admin()) --}}
        @if (!admin()->can('approve') && $profile->status == 1 && $profile->profile_remark->isEmpty() && $profile->assignby_id != admin()->id && (admin()->rank->id == 4 || admin()->rank->id == 5))
            <button class="btn btn-outline-success" type="button" data-bs-toggle="modal"
                data-bs-target="#assignModal">Assign</button>
        @endif

        @if ($profile->approvable() && admin()->can('approve') && $profile->status == 5)
            @if($profile->status != 2)
                <a class="btn btn-success" href="{{ route('companyProfileApprove', $profile->id) }}"
                    onclick="return confirm('Are you sure you want to approve ?')">
                    Approve
                </a>
            @endif
            <button class="btn btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#sendbackModal">
                Send Back
            </button>
            <button class="btn btn-info" type="button" data-bs-toggle="modal" data-bs-target="#turndownModal">
                Turn Down
            </button>
            <button class="btn btn-danger" type="button" data-bs-toggle="modal" data-bs-target="#rejectModal">
                Reject
            </button>
        @endif
        @if (!admin()->can('approve') && ($profile->status == 4 || $profile->status == 6 || $profile->status == 7) && $profile->assign_id == admin()->id)
            <button class="btn btn-outline-success" type="button" data-bs-toggle="modal"
                data-bs-target="#submitModal">Save Draft</button>
        @endif
        @if (!admin()->can('approve') && $profile->status == 8 && $profile->assign_id == admin()->id)
            <button class="btn btn-outline-success" type="button" data-bs-toggle="modal"
                data-bs-target="#saveModal">Save</button>
        @endif
        @if ($profile->status == 1 && $profile->profile_remark->isNotEmpty() && $profile->assign_id != admin()->id && !admin()->can('approve'))
            <button class="btn btn-outline-success" type="button" data-bs-toggle="modal"
            data-bs-target="#submitModal">Remark</button>
        @endif
        @if ($profile->status == 1 &&  $profile->profile_remark->isNotEmpty() && $profile->assign_id == admin()->id)
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal"
            data-bs-target="#confirmModal">Submit</button>
        @endif
        @if (($profile->status == 1 || ($profile->status == 2 && admin()->id == 6)) && $profile->profile_remark->isNotEmpty() && ($profile->assign_id == admin()->id || ($profile->status == 2 && admin()->id == 6)))
            <button class="btn btn-outline-warning" type="button" data-bs-toggle="modal"
            data-bs-target="#sendbackModal">Send Back</button>
        @endif
        <a class="btn btn-outline-danger" href="{{ URL::previous() }}">Back</a>
    </div>
    </div>
    </form>
    </div>
    <div id="remark" class=" mb-5 tabcontentHead">
        @if (count($profile->profile_remark) > 0 || $profile->profile_condition_remark->isNotEmpty())
            <div class="bordercontent">
                {{-- @if ((count($profile->profile_condition_remark) > 0 && $profile->status == 2) || (count($profile->profile_condition_remark) > 0 && $profile->status == 3))
                    <div class="bordercontent mt-4">
                        <h3 class="text-center mt-4 ">
                            Director History Remarks
                        </h3>
                        <div class="container">
                            <div class="container mb-5">
                                @foreach ($profile->profile_condition_remark as $remark)
                                    <hr>
                                    <div class="row mt-2">
                                        <div class="col-md-3">
                                            <label>Status:</label>
                                        </div>
                                        <div class="col-md-6">
                                            @if ($remark->status == 0)
                                                <span class="badge bg-success">Send Back</span>
                                            @else
                                                <span class="badge bg-danger">Reject</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-3">
                                            <label>Remark:</label>
                                        </div>
                                        <div class="col-md-6">
                                            {{ $remark->remark }}
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-10">
                                            <small style="color: blue;">Submitted Date :
                                                {{ Carbon\Carbon::parse($remark->created_at)->format('d M Y H:i:s') }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif --}}
                @if ($profile->profile_condition_remark->isNotEmpty())
                    <h3 class="text-center mt-4 ">
                        Director Remarks
                    </h3>
                    <div class="container">
                        <div class="container mb-5">
                            @foreach ($profile->profile_condition_remark->sortByDesc('created_at') as $remark)
                                <hr>
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Director Name:</label>
                                    </div>
                                    <div class="col-md-6">
                                        {{ $remark->director_name ? $remark->director_name->UserName : 'Director' }}
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <label>Status:</label>
                                    </div>
                                    <div class="col-md-6">
                                        @if ($remark->status == 1)
                                            <span class="badge bg-success">Approve</span>
                                        @elseif ($remark->status == 3)
                                            <span class="badge bg-danger">Reject</span>
                                        @elseif ($remark->status == 6)
                                            <span class="badge bg-info">Turn Down</span>
                                        @else
                                            <span class="badge bg-warning">Send Back</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <label>Remark:</label>
                                    </div>
                                    <div class="col-md-6 overflow-auto">
                                        {{ $remark->remark }}
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-10">
                                        <small style="color: blue;">Submitted Date :
                                            {{ Carbon\Carbon::parse($remark->created_at)->format('d M Y H:i:s') }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if (count($profile->profile_remark) > 0)
                    <h3 class="text-center mt-4 ">
                        Officer Remarks
                    </h3>
                    <div class="container">
                        <div class="container mb-5">
                            <x-remarks :profile="$profile" :remarks="$profile->profile_remark->sortByDesc('created_at')"/>
                        </div>
                    </div>
                @endif
            </div>
        @endif
        {{-- @endif --}}
        @if (count($profile->profile_remark_history) > 0)
            <div class="bordercontent mt-4">
                <h3 class="text-center mt-4 ">
                    Remarks History
                </h3>
                <div class="container">
                    <div class="container mb-5">
                        <x-remarks :remarks="$profile->profile_remark_history->sortByDesc('created_at')"/>
                    </div>
                </div>
            </div>
        @endif
    </div>

      <!-- filing history start -->
    <div id="filing" class=" mb-5 tabcontentHead text-center">
        <table class="table w-100 table-bordered" id="filing_table">
            <thead class="text-center">
                    <tr class="bg-light">
                        <th scope="col">No</th>
                        <th scope="col">Reference ID</th>
                        <th scope="col">Company Name</th>
                        <th scope="col">First Applied Date</th>
                        <th scope="col" class="">Case Assign by</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Status</th>
                        <th scope="col">Section</th>
                    </tr>
                </thead>

                <tbody id="filing_tbody">
                </tbody>
         </table>
    </div>
    <!-- filing history end  -->
    {{-- form end --}}
    </div>
    <div id="assignModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="assignModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="assignModalLabel" class="modal-title">တာဝန်ပေးအပ်ရန်လူတစ်ဦးကို ‌ရွေးချယ်ပါ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('assignProfile') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body ">
                        <input type="text" hidden value="{{ $profile->id }}" name="profileId">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label>အရာရှိများ</label>
                                <br />
                                <select name="assign_id" class="form-control mt-2">
                                    <option value="">Choose officer to assign</option>
                                    @foreach ($admins as $admin)
                                        <option value="{{$admin->id}}">{{$admin->UserName}} ({{$admin->profiles_count}})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success ">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="submitModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"> အချက်အလက်များဖြည့်သွင်းပါ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('profileRemarkStore') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body ">
                        <input type="text" hidden value="{{ $profile->id }}" name="profileId">
                        <input type="text" hidden name="remarkId" id="remarkId">
                        <div class="form-check form-check-inline">
                            <input id="inlineRadio1" class="form-check-input" type="radio" name="confirm"
                                value="1" checked>
                            <label class="form-check-label" for="inlineRadio1">Approve</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input id="inlineRadio2" class="form-check-input" type="radio" name="confirm"
                                value="0">
                            <label class="form-check-label" for="inlineRadio2">Reject</label>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label>မှတ်ချက်</label>
                                <br />
                                <textarea class="form-control mt-2" id="remark_input_area" name="remark" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...."
                                    ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success ">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="sendbackModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"> မှတ်ချက်ရေးသွင်းရန်</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('companyProfileSendback', $profile->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body ">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label>မှတ်ချက်</label>
                                <br />
                                <textarea class="form-control mt-2" name="remark" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...."
                                    ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success ">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="turndownModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"> မှတ်ချက်ရေးသွင်းရန်</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('companyProfileTurnDown', $profile->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body ">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label>မှတ်ချက်</label>
                                <br />
                                <textarea class="form-control mt-2" name="remark" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...."
                                    ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success ">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="rejectModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"> မှတ်ချက်ရေးသွင်းရန်</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('companyProfileReject', $profile->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body ">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label>မှတ်ချက်</label>
                                <br />
                                <textarea class="form-control mt-2" name="remark" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...."
                                    ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success ">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="confirmModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"> အထက်သို့ပေးပို့ရန် သေချာပြီလား</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('confirmState', ['status' => 'submitted']) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-footer">
                        <input type="text" hidden value="{{ $profile->id }}" name="profileId">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <button type="submit" class="btn btn-success ">Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="saveModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"> Are you sure you want to save this?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('confirmState', ['status' => 'save']) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-footer">
                        <input type="text" hidden value="{{ $profile->id }}" name="profileId">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <button type="submit" class="btn btn-success ">Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- share holder information show --}}
    <div id="shareholderDetail" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row first_shareHolder">

                    </div>
                    <div class="row second_shareHolder mt-3">

                    </div>
                    <div class="row third_shareHolder mt-3">

                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ရှယ်ယာအရေအတွက်</span><span class="en">Number of
                                        Share</span></label>
                                <input id="shareQty" type="number" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>

                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ရှယ်ယာအချိုး</span><span class="en">Share Ratio
                                    </span></label>
                                <input id="shareRatio" type="number" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">

                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">တစ်စုနှုန်းထား</span><span class="en">Share issued
                                        price</span></label>
                                <input id="shareRate" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total
                                        Amount</span></label>
                                <input id="shareTotal" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency
                                    </span></label>
                                <input id="currency_idu" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                    </div>
                    <x-yes-no dynamic class="mt-2" name="hasUltimateShareholderAdmin" data-target="ultimate_shareholder_admin">
                        <x-slot name="title">
                            <span class="en">Has Ultimate Investor?</span>
                            <span class="mm">အဆင့်အမြင့်ဆုံး ရင်းနှီးမြုပ်နှံသူ ရှိပါသလား?</span>
                        </x-slot>
                    </x-yes-no>
                    <div id="ultimate_shareholder_admin" class="row mt-3 d-none">
                        <div class="row mt-3">
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <h5>
                                        <span class="mm">အဆင့်အမြင့်ဆုံး ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
                                        <span class="en">Ultimate Investor's Information</span>
                                    </h5>
                                    <hr style="color: green;" />
                                </fieldset>
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည်</span><span class="en">Ultimate Investor Name</span></label>
                                <input id="ultiInvest" type="text" class="form-control ultiInvest" name="ultiInvest" disabled>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ</span><span class="en">Ultmate Investor Country</span></label>
                                <select id="ultiCounty" class="form-control ultiCountry" name="ultiCountry" disabled>
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="ifshare">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Product Modal -->
    <div id="ProductModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        role="dialog" aria-labelledby="ProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 id="exampleModalLabel" class="modal-title-product">
                        <i class="fa fa-user-o" aria-hidden="true"></i>ထုတ်ကုန်ပစ္စည်းစာရင်းThe specific product(s) of
                        the investment </span>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <input id="product_id" type="hidden" name="id">
                    <ul id="errorProduct">

                    </ul>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="en">Product Name</span> ထုတ်ကုန်ပစ္စည်း </span>
                            </label>
                            <input type="text" class="form-control Pdescription" name="Pdescription" >
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-12 " style="padding:0px;">HS ကုတ်နံပါတ်HS Code
                                </span></label>
                            <select class="form-control PhsCode_id" name="PhsCode_id"  autocomplete="off">
                                <option value="">Select</option>

                                <option>1</option>

                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel">
                                ယူနစ် </span>
                            </label>
                            <input type="text" class="form-control PUnit" name="PUnit" >
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 " style="padding:0px;">ဈေးနှုန်းUnit Price</span></label>
                            <input type="number" class="form-control PunitPrice" name="PunitPrice"
                                min="0" step="any">
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 " style="padding:0px;">အရေအတွက်Qty</span></label>
                            <input type="number" class="form-control Pqty" name="Pqty"  min="0"
                                step="any">
                        </div>
                    </div>
                </div>
                <div class="modal-footer"> q
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btnSaveProduct">Save</button>
                    <button type="button" class="btn btn-success btnUpdateProduct">Update</button>
                </div>
            </div>
        </div>
    </div>

    {{-- modal end --}}
    <br>


    <script>
        $('#edit_remark').on('click', function(){
            let remark_id = $(this).val();
            $('#remarkId').val(remark_id);
            $.ajax({
                method: 'GET',
                url: route('fetch_remark'),
                data: {'id': remark_id},
                success: function(res){
                    if (res.remark.status == '1') {
                        $('input[name="confirm"][value="1"]').prop('checked', true);
                    } else if (res.remark.status == '0') {
                        $('input[name="confirm"][value="0"]').prop('checked', true);
                    }
                    $('#remark_input_area').html(res.remark.remark);
                },
                error: function(error){
                    console.log(error);
                }
            })
        });

        var PexportType = @json($product_foreign->first()?->ExportType);
        if (PexportType == 1) {
            $('#localForm').addClass('d-none')
        } else if (PexportType == 2) {
            $('#foreignForm').addClass('d-none')
        } else if (PexportType == 3) {
            $('#localForm').addClass('d-none')
        }

        var SexportType = @json($service_foreign->first()?->ExportType);
        if (SexportType == 1) {
            $('#localServiceForm').addClass('d-none')
        } else if (SexportType == 2) {
            $('#foreignServiceForm').addClass('d-none')
        } else if (SexportType == 3) {
            $('#localServiceForm').addClass('d-none')
        }
        /**
         * Investment Location Region (select)
         */
        $('#regionLandSelect').change(function(e) {
            e.preventDefault();

            var data = {
                region_id: this.value
            }

            $.ajax({
                type: "GET",
                url: "getDistrict",
                data: data,
                dataType: "JSON",
                success: function(response) {
                    // console.log(response)
                    let output = '<option disabled selected>Select District</option>';
                    $.each(response, function(index, value) {
                        output += `
							<option value=${value.id}>${value.DistrictName}</option>
						`;
                    });
                    $('#districtLandSelect').html(output);
                }
            });
        });


        /**
         * Investmen Location District (select)
         */
        $('#districtLandSelect').change(function(e) {
            e.preventDefault();
            var data = {
                district_id: this.value
            }

            $.ajax({
                type: "GET",
                url: "getTownship",
                data: data,
                dataType: "JSON",
                success: function(response) {
                    console.log(response)
                    let output = '<option disabled selected>Select Township</option>';
                    $.each(response, function(index, value) {
                        console.log(value)
                        output += `
							<option value=${value.id}>${value.TownshipName}</option>
						`;
                    });
                    $('#townshipLandSelect').html(output);
                }
            });
        });


        /**
         * Dynamic Add More Attachments Feature (button)
         */
        var i = 0;
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach(area, prefix) {
            const dynamicAttachArea = document.getElementById(area);
            const upperPrefix = prefix.charAt(0).toUpperCase() + prefix.slice(1);
            console.log(upperPrefix)

            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `
            <div class="row my-3" id='${prefix}-dynamic-attach-input-${i}'>
                <div class="col-md-5">
                    <input type="text" class="form-control" placeholder="Description" name="add${upperPrefix}Att[][desc]">
                </div>
                <div class="col-md-5">
                    <input type="file" class="form-control" accept="application/pdf" name="add${upperPrefix}Att[][attach]" />
                </div>
                <div class="col-md-2">
                    <button type='button' onclick="deleteDyanmicAttach('${area}', '${prefix}-dynamic-attach-input-${i}')" class="btn btn-danger">Delete</button>
                </div>
            </div>
            `);

            i++;
            // dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(area, id) {
            const dynamicAttachArea = document.getElementById(area);
            dynamicAttachArea.removeChild(document.getElementById(id));
        }


        /**
         * Choose Investor Type (select)
         */
        let investor_type = "{{ $profile->main_investor_type }}";
        if (investor_type == 1) {
            console.log("indi")
            $('#inv_individual').show();
            $('#inv_company').hide();
            $('#inv_government').hide();
        } else if (investor_type == 2) {
            console.log("com")
            $('#inv_company').show();
            $('#inv_individual').hide();
            $('#inv_government').hide();
        } else if (investor_type == 3) {
            console.log("gov")
            $('#inv_government').show();
            $('#inv_individual').hide();
            $('#inv_company').hide();
        } else {
            $('#inv_government').hide();
            $('#inv_individual').hide();
            $('#inv_company').hide();
        }
        $('#investor_type').on('change', function() {
            let inv_type = $(this).val();
            let individual = document.querySelectorAll('#individual_field');
            let company = document.querySelectorAll('#company_field');
            let government = document.querySelectorAll('#government_field');

            individual.forEach(ind => {
                ind.value = '';
            });
            $('.individual_field').val(null).trigger('change');

            company.forEach(com => {
                com.value = '';
            });
            $('.company_field').val(null).trigger('change');

            government.forEach(gov => {
                gov.value = '';
            });


            if (inv_type == 1) {
                console.log("indi")
                $('#inv_individual').show();
                $('#inv_company').hide();
                $('#inv_government').hide();
            } else if (inv_type == 2) {
                console.log("com")
                $('#inv_company').show();
                $('#inv_individual').hide();
                $('#inv_government').hide();
            } else if (inv_type == 3) {
                console.log("gov")
                $('#inv_government').show();
                $('#inv_individual').hide();
                $('#inv_company').hide();
            } else {
                $('#inv_government').hide();
                $('#inv_individual').hide();
                $('#inv_company').hide();
            }
        });


        /**
         * Choose Individual Type (radio)
         */
        $("input[name='investorRadio']").click(function() {
            let individual = document.querySelectorAll('#individual_field');
            individual.forEach(ind => {
                ind.value = '';
            });
            $('.individual_field').val(null).trigger('change');

            if ($("#investorForeign").is(":checked")) {
                $('.foreignInvestor').removeClass('d-none');
                $(".foreignInvestor").show();
                $(".localInvestor").hide();
            } else {
                $('.localInvestor').removeClass('d-none');
                $(".foreignInvestor").hide();
                $(".localInvestor").show();
            }
        });


        /**
         * Choose Parent Organization (radio)
         */
        $("input[name='parentRadio']").click(function() {
            if ($("#parentYes").is(":checked")) {
                $(".parentInfo").removeClass('d-none');
                $(".parentInfo").show();
                $('.parentCom').show();
                $('.parentGov').hide();
                $(".parentTypeSelect").find("select").val("Company");
                $('.parent_company_country ').val(null).trigger('change');

            } else {
                $(".parentInfo").hide();
                $(".parentInfo").find("input").val("");
                $(".parentInfo").find("textarea").val("");
                $(".parentTypeSelect").find("select").val("Company");
                $('.parent_company_country ').val(null).trigger('change');
            }
        });


        /**
         * Choose Parent Organization Type (select)
         */
        let parent_type = "{{ $profile->ParentOrganizationType }}";
        if (parent_type == 'Company') {
            $('.parentCom').show();
            $('.parentGov').hide();
        } else if (parent_type == 'Government') {
            $('.parentGov').show();
            $('.parentCom').hide();
        }
        $('.parentType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Company') {
                $('.parentCom').show();
                $(".parentGov").hide();
                $('.parentGov').find("input").val("");
                $('.parentGov').find("textarea").val("");
            } else if (select == 'Government') {
                $('.parentGov').show();
                $('.parentCom').hide();
                $('.parentCom').find("input").val("");
                $('.parentCom').find("textarea").val("");
                $('.parent_company_country').val(null).trigger('change');
            }
        });
        /**
         * Choose Ultimate Organization (radio)
         */
        $("input[name='ultimateRadio']").click(function() {
            if ($("#ultimateYes").is(":checked")) {
                $(".ultimateInfo").removeClass('d-none');
                $(".ultimateInfo").show();
                $('.ultimateCom').show();
                $('.ultimateGov').hide();
                $(".ultimateTypeSelect").find("select").val("Company");
                $('.ultimate_company_country').val(null).trigger('change');

            } else {
                $(".ultimateInfo").hide();
                $(".ultimateInfo").find("input").val("");
                $(".ultimateInfo").find("textarea").val("");
                $(".ultimateTypeSelect").find("select").val("Company");
                $('.ultimate_company_country').val(null).trigger('change');
            }
        });


        /**
         * Choose ultimate Organization Type (select)
         */
        let ultimate_type = "{{ $profile->ultimate_organization_type }}";
        if (ultimate_type == 'Company') {
            $('.ultimateCom').show();
            $('.ultimateGov').hide();
        } else if (ultimate_type == 'Government') {
            $('.ultimateGov').show();
            $('.ultimateCom').hide();
        }
        $('.ultimateType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Company') {
                $('.ultimateCom').show();
                $(".ultimateGov").hide();
                $('.ultimateGov').find("input").val("");
                $('.ultimateGov').find("textarea").val("");
            } else if (select == 'Government') {
                $('.ultimateGov').show();
                $('.ultimateCom').hide();
                $('.ultimateCom').find("input").val("");
                $('.ultimateCom').find("textarea").val("");
                $('.ultimate_company_country').val(null).trigger('change');
            }
        });
        //citytag
        function openCityTag(evt, cityNameHead, profile_id) {

            if(cityNameHead == "filing"){
                let filingTable= "";

                $.ajax({
                    type: 'GET',
                    url: route('filingHistoryProfile'),
                    data: {profile_id : profile_id},
                    success: function(res){
                        // console.log(res.application_heads.length);
                       if(res.application_heads.length !== 0){
                            $('#filing_tbody').html("");
                            var i=1;
                            $.each(res.application_heads, function(key, item){
                                filingTable +=
                                `<tr>
                                    <td>${i++}</td>
                                    <td>${item.ReferenceID}</td>
                                    <td>${item.CompanyName}</td>
                                    <td>${item.FirstApplyDate}</td>
                                    <td>
                                        ${(!item.caseAssignOfficer && !item.caseofficer) ? '-' : item.caseAssignOfficer + '-' + item.caseofficer}
                                    </td>
                                    <td>${item.subject}</td>
                                    <td><span class="badge bg-info text-dark text-uppercase">${item.name}</span></td>
                                    <td>${item.SectionName}</td>`

                                filingTable += `</tr>`;
                                $("#filing_tbody").html(filingTable);
                                $('#filing_table').dataTable();
                        })
                    }
                        //  console.log(res.application_heads);
                    }
                })
            }

            var i, tabcontentHead, tablinksHead;
            tabcontentHead = document.getElementsByClassName("tabcontentHead");
            for (i = 0; i < tabcontentHead.length; i++) {
                tabcontentHead[i].style.display = "none";
            }
            tablinksHead = document.getElementsByClassName("tablinksHead");
            for (i = 0; i < tablinksHead.length; i++) {
                tablinksHead[i].className = tablinksHead[i].className.replace(" active", "");
            }
            document.getElementById(cityNameHead).style.display = "block";
            evt.currentTarget.className += " active";
        }

        document.getElementById("defaultOpen").click();
    </script>
@endsection

@section('scriptsAdmin')
    <script>
        function hideMachineCountry() {
            document.getElementById('country_label').classList.add('d-none');
            document.getElementsByClassName('country_id')[0].classList.add('d-none');
            document.getElementById('m_type_container').classList.replace('col-md-6', 'col-md-12');
        }

        function showMachineCountry() {
            document.getElementById('country_label').classList.remove('d-none');
            document.getElementsByClassName('country_id')[0].classList.remove('d-none');
            document.getElementById('m_type_container').classList.replace('col-md-12', 'col-md-6');
        }

        function hideRawCountry() {
            document.getElementById('country_label1').classList.add('d-none');
            document.getElementsByClassName('country_id1')[0].classList.add('d-none');
            document.getElementById('r_type_container').classList.replace('col-md-6', 'col-md-12');
        }

        function showRawCountry() {
            document.getElementById('country_label1').classList.remove('d-none');
            document.getElementsByClassName('country_id1')[0].classList.remove('d-none');
            document.getElementById('r_type_container').classList.replace('col-md-12', 'col-md-6');
        }

        $('#table3').click(() => {
            hideMachineCountry();
        });

        $('#table2').click(() => {
            showMachineCountry();
        });

        $('#table1').click(() => {
            showMachineCountry();
        });

        $('#rawTable1').click(() => {
            showRawCountry();
        });

        $('#rawTable2').click(() => {
            hideRawCountry();
        });

        $('#regionLandSelect').change(function(e) {
            e.preventDefault();

            var data = {
                region_id: this.value
            }

            $.ajax({
                type: "GET",
                url: "getDistrict",
                data: data,
                dataType: "JSON",
                success: function(response) {
                    // console.log(response)
                    let output = '<option disabled selected>Select District</option>';
                    $.each(response, function(index, value) {
                        // console.log(value)
                        output += `
							<option value=${value.id}>${value.DistrictName}</option>
						`;
                    });
                    $('#districtLandSelect').html(output);
                }
            });
        });

        $('#districtLandSelect').change(function(e) {
            e.preventDefault();
            var data = {
                district_id: this.value
            }

            $.ajax({
                type: "GET",
                url: "getTownship",
                data: data,
                dataType: "JSON",
                success: function(response) {
                    console.log(response)
                    let output = '<option disabled selected>Select Township</option>';
                    $.each(response, function(index, value) {
                        console.log(value)
                        output += `
							<option value=${value.id}>${value.TownshipName}</option>
						`;
                    });
                    $('#townshipLandSelect').html(output);
                }
            });
        });
    </script>
    <script>
        $(".empCreate").click(function() {
            $("#empSubmit").html('Save');
            $('#appointed_list').find("input").val("");
            $('#appointed_list').find("select").val("");
            $('#labourAttachment').addClass('d-none');
        })
    </script>
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
    </script>
    <script>
        $('#wrkyear').val(0);
        $('#wrkmonth').val(0);
        $('#wrkday').val(0);

        function workDurationApproveDate() {

            var year = parseInt(document.getElementById('wrkyear').value);
            var month = parseInt(document.getElementById('wrkmonth').value);
            var day = parseInt(document.getElementById('wrkday').value);
            var noOfmonths = (year * 12) + month;
            dt = new Date(document.getElementById('empMicFrom').value);
            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1)
            $('#empMicTo').val(dt.toISOString().split('T')[0]);

            let comApprove = $('#comission-approval-date').val();
            let workDurationFrom = $('#empMicFrom').val();
            var btn = document.getElementById('empSubmit');
            if (comApprove != workDurationFrom) {
                $('#Alert').empty();
                btn.disabled = true;
                btn.style.background = 'darkgrey';
                document.getElementById('comission-approval-date').insertAdjacentHTML(
                    "afterend",
                    "<span class='text-danger' id='Alert'>Commision Approve date must equal to Work Permit Duration (From) </span>"
                );
            } else {
                btn.disabled = false;
                btn.style.background = '#00ab46';
                $('#Alert').empty();
            }
        }

        function checkImportQty() {
            if (parseFloat($('#mImportQty').val()) > parseFloat($('#mQty').val())) {
                $('.btnSave').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSave').removeAttr('disabled');
                $('.qtyAlert').addClass('d-none');
            }
        }

        function checkRawImportQty() {
            if (parseFloat($('#rawImportQty').val()) > parseFloat($('#rawQty').val())) {
                $('.btnSave').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSave').removeAttr('disabled');
                $('.qtyAlert').addClass('d-none');
            }
        }

        function permitDateInvestDate() {
            let permitDate = $('.comPermitdate').val();
            let investmentStartDate = $('#investmentStartDate').val();
            var btn = document.getElementById('btnSubmit');
            if (permitDate != investmentStartDate) {
                $('#Alert').empty();
                btn.disabled = true;
                btn.style.background = 'darkgrey';
                document.getElementById('investmentStartDate').insertAdjacentHTML(
                    "afterend",
                    "<span class='text-danger' id='Alert'>Investment Start date must be equal to Work Permit Date </span>"
                );
            } else {
                $('#Alert').empty();
            }
        }
    </script>

    <script>
        $('#year').val(0);
        $('#month').val(0);

        function calculate() {
            var year = parseInt(document.getElementById('year').value);
            var month = parseInt(document.getElementById('month').value);
            var noOfmonths = (year * 12) + month;
            dt = new Date(document.getElementById('capitalFrom').value);
            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() - 1)
            console.log(dt);
            $('#capitalTo').val(dt.toISOString().split('T')[0]);
        }

        function calculateLandLeasePeriod() {

            // var year = parseInt(document.getElementById('leasePeriod_year').value);
            // var month = parseInt(document.getElementById('leasePeriod_month').value);
            // var noOfmonths = (year*12) + month;
            // dt = new Date(document.getElementById('capitalFrom').value);
            // dt.setMonth( dt.getMonth() + noOfmonths);
            // dt.setDate(dt.getDate() - 1)
            // console.log(dt);
            // $('#capitalTo').val(dt.toISOString().split('T')[0]);

            var year = parseInt($('#leasePeriod_year').val());
            var month = parseInt($('#leasePeriod_month').val());
            var day = parseInt($('#leasePeriod_date').val());

            var noOfmonths = (year * 12) + month;

            dt = new Date($('#landRentFrom').val());

            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1);
            // console.log(dt.toISOString().split('T')[0])
            $('#landRentTo').val(dt.toISOString().split('T')[0]);

            // var fromDate = document.getElementById('landRentFrom').value;
            // var toDate = document.getElementById('landRentTo').value;

            // try {
            // 	var result = getDateDifference(new Date(fromDate), new Date(toDate));
            // 	var period = '';
            // 	if(result.years != 0){
            // 		period = period.concat(uniConvert(result.years)+'နှစ် ');
            // 	}
            // 	if(result.months != 0){
            // 		period = period.concat(uniConvert(result.months)+'လ ');
            // 	}
            // 	$("#leasePeriod").val(period);

            // } catch (e) {
            // 	console.error(e);
            // }
        }
        // function calculateInvPeriod() {

        // 	var fromDate = document.getElementById('investmentStartDate').value;
        // 	var toDate = document.getElementById('investmentEndDate').value;

        // 	try {
        // 		var result = getDateDifference(new Date(fromDate), new Date(toDate));
        // 		var period = '';
        // 		if(result.years != 0){
        // 			period = period.concat(uniConvert(result.years)+'နှစ် ');
        // 		}
        // 		if(result.months != 0){
        // 			period = period.concat(uniConvert(result.months)+'လ ');
        // 		}
        // 		if(result.days != 0){
        // 			period = period.concat(uniConvert(result.days)+'ရက်');
        // 		}
        // 		$("#invPeriod").val(period);

        // 	} catch (e) {
        // 		console.error(e);
        // 	}
        // }
        $('#invYear').val(0);
        $('#invMonth').val(0);
        $('#invDay').val(0);

        function calculateInvLastDate() {
            var year = parseInt(document.getElementById('invYear').value);
            var month = parseInt(document.getElementById('invMonth').value);
            var day = parseInt(document.getElementById('invDay').value);
            var noOfmonths = (year * 12) + month;
            dt = new Date(document.getElementById('investmentStartDate').value);
            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1)
            $('#investmentEndDate').val(dt.toISOString().split('T')[0]);
        }

        $('#conYear').val(0);
        $('#conMonth').val(0);
        $('#conDay').val(0);

        function calculateConLastDate() {
            var year = parseInt($('#conYear').val());
            var month = parseInt($('#conMonth').val());
            var day = parseInt($('#conDay').val());

            var noOfmonths = (year * 12) + month;

            dt = new Date($('#conStartDate').val());

            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1);
            // console.log(dt.toISOString().split('T')[0])
            $('#conEndDate').val(dt.toISOString().split('T')[0]);
        }

        function getDateDifference(startDate, endDate) {
            if (startDate > endDate) {
                console.log('Start date must be before end date');
                return null;
            }
            var startYear = startDate.getFullYear();
            var startMonth = startDate.getMonth();
            var startDay = startDate.getDate();

            var endYear = endDate.getFullYear();
            var endMonth = endDate.getMonth();
            var endDay = endDate.getDate();

            // We calculate February based on end year as it might be a leep year which might influence the number of days.
            var february = (endYear % 4 == 0 && endYear % 100 != 0) || endYear % 400 == 0 ? 29 : 28;
            var daysOfMonth = [31, february, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

            var startDateNotPassedInEndYear = (endMonth < startMonth) || endMonth == startMonth && endDay < startDay;
            var years = endYear - startYear - (startDateNotPassedInEndYear ? 1 : 0);

            var months = (12 + endMonth - startMonth - (endDay < startDay ? 1 : 0)) % 12;

            // (12 + ...) % 12 makes sure index is always between 0 and 11
            var days = startDay <= endDay ? endDay - startDay : daysOfMonth[(12 + endMonth - 1) % 12] - startDay + endDay;

            return {
                years: years,
                months: months,
                days: days
            };
        }
    </script>
    <!--employee-->
    <script src="{{ mix('js/customJSFiles/proposal/employee.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/exportCountry.js') }}"></script>

    <script src="{{ mix('js/customJSFiles/profile/AppointedList.js') }}"></script>

    <script src="{{ mix('js/customJSFiles/profile/constructionPeriod.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/director.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/affiliateCompany.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/capitalTransferInformation.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/shareholder_show.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/loanInformation.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/businessInformation.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/land.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/proposal/item/proposalMachine.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/proposal/item/ProposalProduct.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/InvPeriod.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/foreignCapitalBrought.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/proposal/item/ForeignService.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/proposal/item/LocalService.js') }}"></script>

    <script>
        $(document).ready(function() {
            // $('.comFormOfInvest').change(function (e) {
            // 	e.preventDefault();
            // 		var select=$(this).val();
            // 	if(select == '1'){
            // 		$('#contributionMMK').removeAttr('readonly');
            // 		$('#contributionUSD').attr('readonly', true);
            // 	}
            //     else if( select == "2"){
            // 		$('#contributionUSD').removeAttr('readonly');
            // 		$('#contributionMMK' ).attr('readonly', true);
            //         }
            // 	else if(select == '3'){
            // 		$('#contributionUSD,#contributionMMK').removeAttr('readonly');
            //         }
            // 	else{
            // 		$('#contributionMMK,#contributionUSD').attr('readonly', true);
            // 	}
            // });
            // $('#landDiv').hide();

            $("input[name='governmentRadio']").click(function() {
                if ($("#govYes").is(":checked")) {
                    $(".governmentInfo").show();
                } else {
                    $(".governmentInfo").hide();
                    $(".governmentInfo").find("input").val("");
                }
            });

            $("input[name='loanRadio']").click(function() {
                if ($("#loanYes").is(":checked")) {
                    $(".loanAttach").show();
                } else {
                    $(".loanAttach").hide();
                    $(".loanAttach").find("input").val("");
                }
            });

            $('#btnAdd').click(function() {
                $('#landDiv input[type="text"],#landDiv input[type="date"],#landDiv input[type="number"]')
                    .val('');
                $('#landOwnerType').val('1');
                $('#LandInd').show();
                $('.landGov').hide();
                $('.landCompany').hide();
                $('#buildingInfo').empty();
                $('#landSave').removeClass('d-none');
                $('#buildingNewBtn').removeClass('d-none');
                $('#buildingActionCol').removeClass('d-none');
                $('#landTable').hide();
                $('#permitLandDiv').hide();
                $('#landDiv').show();
                // finance error 1
                // $('#buildingTable').addClass('d-none');
                $('#otherRental').addClass('d-none');
                $("#otherNo").prop('checked', true);
                $('#zoneNo').prop('checked', true);
                $('#zoneDiv').addClass('d-none');
                $('#region-land').val("");
                $('#district-land').val("");
                $('#township-land').val("");
                $('#landAddress').val("");
                $('.businessRegion').val("");
                $('.businessZone').val("");
                $('#landType').val("");
                $('#landCheck').prop('checked', true);
                $('#otherNo').prop('checked', true);
            });
            $('#cancelBtn').click(function() {
                $('#landDiv').hide();
                $('#landTable').show();
                $('#permitLandDiv').show();
            });
            $('input[name="otherCheck"]').click(function(event) {
                if ($("#otherYes").is(":checked")) {
                    $('#otherRental').removeClass('d-none');
                } else {
                    $('#others').val("");
                    $('#otherRental').addClass('d-none');
                }
            });
            $('input[name="rentTypeCheck"]').click(function() {
                if ($("#buildingCheck").is(":checked")) {
                    $('#buildingTable').removeClass('d-none');
                } else {
                    $('#buildingTable').addClass('d-none');
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".localBusinessRatio").on("input", function() {
                var total = 100;
                var local = parseInt($(this).val());

                $(".foreignBusinessRatio").val(total - local);

            });

            $(".foreignBusinessRatio").on("input", function() {
                var total = 100;
                var foreign = parseInt($(this).val());
                $(".localBusinessRatio").val(total - foreign);
            });

            $('.search').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
            });
            $('#empNationality').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                dropdownParent: "#appointed_list"
            });
            $('#empCountry').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                dropdownParent: "#appointed_list"
            });



        });
    </script>
    <script></script>
    <script>
        $(".local").on("input", function() {
            var sum = 0;
            var error = '';
            var local = parseInt($('#localTotal').val());
            var localArr = [];
            $('.local').each(function() {
                sum += Number($(this).val());
                localArr.push(Number($(this).val()));
                maxTotalLocal = Math.max.apply(Math, localArr);
            });
            // console.log(maxTotalLocal);
            if (local < maxTotalLocal) {
                error =
                    `<span class="text-danger ms-3">* ၁၀နှစ်မှာခန့်ထားသည့် ပြည်တွင်းလူအရေအတွက်ထက်များနေပါသည် ။</span>`;
                $('.errorMsg').removeClass('d-none');
                $('.errorMsg').addClass('alert alert-danger');
                $('.errorMsg').html(error);
                $('#btnSubmit').attr('disabled', 'disabled');
                $('.btnDraft').attr('disabled', 'disabled');
            } else if (local == maxTotalLocal || local > maxTotalLocal) {
                $('.errorMsg').addClass('d-none');
                $('#btnSubmit').removeAttr('disabled');
                $('.btnDraft').removeAttr('disabled');
            }
            $("#avgLocal").val(sum / 10);
        });

        $(".foreign").on("input", function() {
            var sum = 0;
            var foreign = parseInt($('#foreignTotal').val());
            console.log(foreign);
            var foreignArr = [];
            $('.foreign').each(function() {
                sum += Number($(this).val());
                foreignArr.push(Number($(this).val()));
                maxTotalForeign = Math.max.apply(Math, foreignArr);
            });
            if (foreign < maxTotalForeign) {
                $('.errorMsg').removeClass('d-none');
                $('.errorMsg').addClass('alert alert-danger');
                $('.errorMsg').html(
                    `<span class="text-danger ms-3"> * ၁၀နှစ်မှာခန့်ထားသည့် ပြည်ပလူအ‌ရေအတွက်ထက်များနေပါသည် ။</span>`
                );
                $('#btnSubmit').attr('disabled', 'disabled');
                $('.btnDraft').attr('disabled', 'disabled');

            } else if (foreign == maxTotalForeign || foreign > maxTotalForeign) {
                $('.errorMsg').addClass('d-none');
                $('#btnSubmit').removeAttr('disabled');
                $('.btnDraft').removeAttr('disabled');
            }
            $("#avgForeign").val(sum / 10);
        });

        $('.capitalCurrency').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            console.log(select);
            if (select == '1') {
                $(".currencyCapital").val("1").change();
            } else if (select == "2") {
                $(".currencyCapital").val("2").change();
            } else {
                $(".currencyCapital").val("").change();
            }
        });
    </script>

    {{-- <script>
		$(document).ready(function () {
			$('.investmentDiv').change(function (e) {
				e.preventDefault();
				if($(this).val()!= ''){
					var select=$(this).val();
					$.ajax({
						type: "get",
						url: "{{route('investmentDivision')}}",
						data: {select :select },
						dataType: "json",
						success: function (response) {

								abc ="<option class='selectBox' value='1'>" + response.data.name + "</option>";
								$("#investDiv").html(abc);
						}
					});
				}
			});
		});
	</script> --}}
    <script>
        $(document).ready(function() {
            $('.businessRegion').change(function(e) {
                e.preventDefault();
                if ($(this).val() != '') {
                    var select = $(this).val();
                    var businessZone = '';
                    $.ajax({
                        type: "get",
                        url: route('fetchBusinessZone'),
                        data: {
                            select: select
                        },
                        dataType: "json",
                        success: function(response) {
                            // console.log(response.businessZone);
                            if (response.businessZone.length !== 0) {
                                $.each(response.businessZone, function(key, item) {
                                    businessZone +=
                                        `<option value="${item.id}"> ${item.name}</option>`
                                });
                                $('.businessZone').removeAttr('disabled');
                                $('.businessZone').html(businessZone);
                            } else {
                                businessZone = `<option value=""> ဇုန်မရှိသေးပါ</option>`;
                                $('.businessZone').html(businessZone);
                                $(".businessZone").attr('disabled', 'true');
                            }
                        }
                    })
                } else {
                    businessZone = `<option value=""> </option>`;
                    $('.businessZone').html(businessZone);
                    $(".businessZone").attr('disabled', 'true');
                }
            });

            $('#isicBtype').change(function(e) {
                e.preventDefault();

                if ($(this).find(':selected').attr('data-id') != '') {
                    var select = $(this).find(':selected').attr('data-id');
                    $.ajax({
                        type: "get",
                        url: route('fetchbusinessSector'),
                        data: {
                            id: select
                        },
                        dataType: "json",
                        success: function(response) {
                            businessSector =
                                `<option value="${response.businessSector.id}" selected> ${response.businessSector.name}</option>`
                            $('#isicSector').html(businessSector);
                        }
                    });
                } else {
                    businessSector = `<option value="">Select</option>`
                    $('#isicSector').html(businessSector);
                }
            });

        });
    </script>
    <script>
        // Dynamic Attachment Form
        var i = 1;
        const otherCapital = document.getElementById("otherCapital");

        function addCapitalOther() {
            otherCapital.insertAdjacentHTML("beforeend",
                `
			<tr id='dynamic-attach-input-${i}'>
				<td><input type="text" class="form-control "  name="otherDescription[]" > </td>
				<td><input type="text" class="form-control " min="0" name="otherMMK[]" ></td>
				<td><input type="text" class="form-control " min="0" name="otherUSD[]" ></td>
				<td class="d-flex">
					<input type="text" class="form-control " min="0" name="otherTotal[]" >
				<button type='button' onclick="deleteDyanmicAttach2('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button></td>
			</tr>
			`);

            i++;
        }

        function deleteDyanmicAttach2(id) {
            otherCapital.removeChild(document.getElementById(id));
        }
    </script>
    <script>
        $(document).ready(function() {
            // $(".loanAttach").hide();
            // $('.landCompany').hide();
            // $('.landGov').hide();
            // $('.landContact').show();
            // $('.shareHolderType').change(function(e) {
            //     e.preventDefault();
            //     var select = $(this).val();
            //     if (select == 'Individual') {
            //         $("#shareGovName,#shareComName,#shareGov,#shareComRegNo").addClass('d-none');
            //         $('#shareGovName,#shareComName,#shareComRegNo').find("input").val("");
            //         $('#shareComRegNo').find("select").val("");
            //         $('#shareGov').find("textarea").val("");
            //         $("#shareIndividual,#individualName").removeClass('d-none');
            //     } else if (select == 'Company') {
            //         $("#shareIndividual,#individualName,#shareGovName,#shareGov").addClass('d-none');
            //         $('#shareIndividual,#shareGovName,#individualName').find("input").val("");
            //         $('#shareIndividual').find("select").val("");
            //         $('#shareGov').find("textarea").val("");
            //         $("#shareComName,#shareComRegNo").removeClass('d-none');
            //     } else {
            //         $("#shareComName,#shareComRegNo,#shareIndividual,#individualName").addClass('d-none');
            //         $('#shareIndividual').find("select").val("");
            //         $("#shareGovName,#shareGov").removeClass('d-none');
            //         $('#shareIndividual,#shareComName,#individualName,shareComRegNo').find("input").val("");
            //         $('#shareComRegNo').find("select").val("");
            //     }

            // });
            //land data
        });
    </script>
    <script>
        $('#btn').on('click', function(e) {
            e.preventDefault();
            swal({
                title: "Are you sure?",
                text: "လျှောက်ထားသူမှပေးအပ်သည့်ဖြည်သွင်းထားသောအချက်အလက်အားလုံးသည်မှန်ကန်မှုရှိကြောင်းအာမခံပါသလား Submit လုပ်ပီးပါက ပြင်ဆင်၍ မရတော့ပါ",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $('#myForm').submit();
                } else {
                    btn.classList.remove("button--loading");
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#businessLocalCheck').change(function() {
                if (this.checked) {
                    $("#businessLocal").removeClass('d-none');
                } else {
                    $("#businessLocal").addClass('d-none');
                    $("#businessLocal").find('input').val('');
                }
            });
            $('#businessForeignCheck').change(function() {
                if (this.checked) {
                    $("#businessForeign").removeClass('d-none');
                    $("#businessForeignCountry").removeClass('d-none');
                } else {
                    $("#businessForeign").addClass('d-none');
                    $("#businessForeignCountry").addClass('d-none');
                    $("#businessForeign").find('input').val('');
                    $("#businessForeignCountry").find('select').val('');
                }
            });

        });
    </script>
    <script>
        const btn = document.querySelector(".button");
        btn.classList.add("button--loading");
        btn.classList.remove("button--loading");
    </script>

    <!--Select 2 query -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.countrySelect').selectpicker();
            $('.countrySelect').style.color = 'red';
        });
    </script>
    <script>
        // 	$('#InCoGo').on('change', function() {
        // 		let InCoGoVal = $('#InCoGo').val();
        // 		if (InCoGoVal === 'Individual') {
        // 			console.log('this Individual');
        // 			$("#countryNaing").css({ display: "none" });
        // 			$('#nationlityDiv').toggleClass("col-6");
        // 			$('#nrcDiv').toggleClass('col-6');
        // 		}
        // 		if (InCoGoVal === 'Company') {
        // 			console.log('this company');
        // 			$("#countryNaing").css({ display: "block" });
        // 		}
        // 		if (InCoGoVal === 'Government') {
        // 			console.log('this company');
        // 			$("#countryNaing").css({ display: "block" });
        // 		}
        // 	});
        //
    </script>
    <script>
        $(document).ready(function() {
            let investmentFormValueO = $('#comFormOfInvest').val()
            // console.log(investmentFormValueO);
            if (investmentFormValueO == 3 || investmentFormValueO == 4) {
                $("#RomcDiv").show();
                $("#RofiDiv").show();
            } else {
                $("#RomcDiv").hide();
                $("#RofiDiv").hide();
            }
            $(".romcInput").on("input", function() {
                var total = 100;
                var local = parseInt($(this).val());
                $(".rofiInput").val(total - local);

            });

            $(".rofiInput").on("input", function() {
                var total = 100;
                var foreign = parseInt($(this).val());
                $(".romcInput").val(total - foreign);
            });

            $('#comFormOfInvest').on('change', function() {
                $('.romcInput').val('');
                $('.rofiInput').val('');
                let investmentFormValue = $('#comFormOfInvest').val()
                console.log(investmentFormValue);

                if (investmentFormValue == 1) {
                    $("#RomcDiv").hide();
                    $("#RofiDiv").hide();
                }
                if (investmentFormValue == 2) {
                    $("#RomcDiv").hide();
                    $("#RofiDiv").hide();
                }
                if (investmentFormValue == 0) {
                    $("#RomcDiv").hide();
                    $("#RofiDiv").hide();
                }
                if (investmentFormValue == 3) {
                    $("#RomcDiv").show();
                    $("#RofiDiv").show();
                }
                if (investmentFormValue == 4) {
                    $("#RomcDiv").show();
                    $("#RofiDiv").show();
                }
            });
        });
    </script>
    <script>
        $('.totalForm').on('input', '.amout', function() {
            var totalSum = 0;
            $('.totalForm .amout').each(function() {
                var inputValue = $(this).val();
                if ($.isNumeric(inputValue)) {
                    totalSum += parseFloat(inputValue);
                }
            });
            $('#ckltotal').val(totalSum + '%');
            let totalValue = $('#ckltotal').val();
            let str = totalValue.replace("%", "");
            let Over100 = "* Total value of In Cash, In Kind and Loan must not exceed 100%"
            if (str > 100) {
                $('#overText').html(Over100);
                $('#button100').prop('disabled', true);
            } else {
                console.log("Lower the 100");
                $('#overText').html('');
                $('#button100').prop('disabled', false);
            }
        });
    </script>
    <script>
        $(() => {
            const tables = $('.raw.table, .machine.table');
            Array.from(tables).forEach(makeMachineDataTable)
        })
    </script>
@endsection
