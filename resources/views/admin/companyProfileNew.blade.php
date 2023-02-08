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

        .tablinks:hover {
            background-color: #7a7acf;
        }

        /* Style the tab content */
        .tabcontent {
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

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        .tr:nth-of-type(odd) {
            background: #eee;
        }

        th {
            color: black;
            font-weight: bold;
        }

        .data-table.dataTable thead th {
            padding: 10px 18px;
            border-bottom: 1px solid #222528;
            border-top: 1px solid #222528;
        }

        .data-table.dataTable thead tr {
            border-top: 1px solid #222528;
        }

        .data-table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #222528;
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
            <button class="tablinksHead companyProfile btn btn-primary active" onclick="openCityTag(event, 'companyProfile')"
                id="defaultOpen" style="opacity: 0.8; border-radius:0;">Company Profile</button>
            <button
                class="tablinksHead remark btn btn-primary @if (!Auth::user()->sections->isEmpty()) @if ($profile->profile_remark_history->isEmpty()) d-none @endif @endif"
                onclick="openCityTag(event, 'remark')" id="remark_btn"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">Remark</button>
        </div>
        <div class=" mb-5 bordercontent tabcontentHead" id="companyProfile">
            <h3 class="text-center mt-4 ">Company Profile</span></h3>
            <hr>
            <form class="form-inline " method="POST" id="myForm" action="" enctype="multipart/form-data">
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
                            <label>ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</label>
                            <input type="date" class="form-control" value="{{ $profile->CompanyRegistrationDate }}"
                                name="comRegisterDate"disabled>
                        </fieldset>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="text-danger"><span class="mm">*စီးပွားဖြစ်စတင်သည့်ရက်စွဲ ရှိ့ပါသလား? </span><span class="en">Commercial Date </span></label>
                            <label><input type="radio" disabled class="form-check-input ml-3" name="commercialChecked" value="1" {{ $profile->commercialChecked == '1'? 'checked':'' }}><span class="text-dark"> Yes</span></label>
                            <label><input type="radio" disabled class="form-check-input" name="commercialChecked" value="2" {{ $profile->commercialChecked == '2' ? 'checked' : '' }}><span class="text-dark"> No</span></label>
                            @if ($profile->commercialChecked == '1')
                            <div class="row mt-2" id="commercialDT">
                                <div class="col-4">
                                    <label>စီးပွားဖြစ်စတင်သည့်ရက်စွဲ :</label>
                                </div>
                                <div class="col-8">
                                    <input type="date" class="form-control" value="{{ $profile->CommercialDate }}"
                                        name="comCommercialdate" disabled>
                                </div>
                            </div>
                            @endif
                            @if ($profile->commercialChecked == '2')
                            <div class="row mt-2" id="commercialDT2">
                                <div class="col-5">
                                    <label>စီးပွားဖြစ်စတင်သည့်ခန့်မှန်း ရက်စွဲ :</label>
                                </div>
                                <div class="col-7">
                                    <input type="date" class="form-control" value="{{ $profile->CommercialDatePre }}"
                                        name="CommercialDatePre" disabled>
                                </div>
                            </div>
                            @endif
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label>ကုမ္ပဏီအမျိုးအစား</label>
                            <select name="comType" class="form-control" disabled>
                                <option value="">Select</option>
                                @foreach ($companyType as $result)
                                    <option value="{{ $result->id }}"
                                        {{ $result->id == $profile->companyType_id ? 'selected' : '' }}>{{ $result->name }}
                                    </option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label>ကုမ္ပဏီအခြေအနေ</label>
                            <select name="comStatus" class="form-control" disabled>
                                <option value="">Select</option>
                                @foreach ($companyStatus as $result)
                                    <option value="{{ $result->id }}"
                                        {{ $result->id == $profile->companyStatus_id ? 'selected' : '' }}>
                                        {{ $result->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    <div class="col-4">
                        <fieldset class="form-group">
                            <label>နိုင်ငံခြားကုမ္ပဏီ</label>
                            <select name="comForeign" class="form-control" disabled>
                                <option value="No" {{ 'No' == $profile->ForeginCompany ? 'selected' : '' }}>No</option>
                                <option value="Yes" {{ 'Yes' == $profile->ForeginCompany ? 'selected' : '' }}>Yes
                                </option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label>Small Company</label>
                            <select name="comSmall" class="form-control" disabled>
                                <option value="No" {{ 'No' == $profile->SmallCompany ? 'selected' : '' }}>No</option>
                                <option value="Yes" {{ 'Yes' == $profile->SmallCompany ? 'selected' : '' }}>Yes</option>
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
                </div>

                <div class="row mt-3">
                    <h5>ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာအချက်အလက်များ </h5>
                </div>

                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label>ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်အမှတ်</label>
                            <input type="text" class="form-control" value="{{ $profile->PermitNo }}" name="comPermitno"
                                disabled>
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
                            <label>ခွင့်ပြုမိန့် /အတည်ပြုမိန့် </label>
                            <select name="comInvestmentType" class="form-control " disabled>
                                <option value="">Select</option>
                                @foreach ($permitType as $result)
                                    <option class="" value="{{ $result->id }}"
                                        {{ $result->id == $profile->formOfInvestment ? 'selected' : '' }}>
                                        {{ $result->nameENG }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    <div class="col-6">
                        <fieldset class="form-group">
                            <label>ရင်းနှီးမြှုပ်နံမှုပုံစံ</label>
                            <select name="comFormOfInvest" class="form-control comFormOfInvest" disabled>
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
                        <div class="col-6 mt-3" id="RomcDiv">
                            <fieldset class="form-group">
                                <label>မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နံမှုရာခိုင်နှုန်း</label>
                                <input type="number" name="romc" class="form-control romcInput"
                                    value="{{ $profile->romc }}" min="1" max="100" disabled
                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    @endif

                    @if ($profile->rofi)
                        <div class="col-6 mt-3" id="RofiDiv">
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
                <!-- Tabs Start------------------------------------------------------------------------------------- -->
                <div class="tab row">
                    <div class="col-md-12 col-sm-6" style="padding-left: 0px;">
                        <button class="tablinks active profile tabButton" type="button" id="Mytab0"
                            onclick="openCity(event, 'profile')">Investor Info</button>
                        <button class="tablinks businessData tabButton" type="button" id="Mytab3"
                            onclick="openCity(event, 'businessData')">Business Data</button>
                        <button class="tablinks land tabButton" type="button" id="Mytab3"
                            onclick="openCity(event, 'land')">Investment Location </button>
                        <button class="tablinks capital tabButton" type="button" id="Mytab3"
                            onclick="openCity(event, 'capital')">Capital</button>
                        <button class="tablinks Labour tabButton" type="button" id="Mytab1"
                            onclick="openCity(event, 'Labour')">Labour</button>
                        <button class="tablinks machine tabButton" type="button" id="Mytab2"
                            onclick="openCity(event, 'machine')">Machine</button>
                        <button class="tablinks raw tabButton" type="button" id="Mytab2"
                            onclick="openCity(event, 'raw')">Raw</button>
                        <button class="tablinks production tabButton" type="button" id="Mytab2"
                            onclick="openCity(event, 'production')">Production</button>
                        <button class="tablinks attachment tabButton" type="button" id="Mytab2"
                            onclick="openCity(event, 'attachment')">Attachment</button>
                    </div>

                    <hr>
                </div>

                    <div id="profile" class="tabcontent" style="display: block;">
                        <div class="container">

                            <div class="mt-3">
                                <h3 class="text-center my-4">
                                    <span class="mm">ရင်းနှီးမြှုပ်နှံသူ သတင်းအချက်အလက်</span>
                                    <span class="en">Investor Information</span>
                                </h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="" class="my-2">
                                            <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span>
                                            <span class="en">Investor Type</span>
                                        </label>
                                        <select class="form-select" id="investor_type" name="main_investor_type"
                                            disabled>
                                            <option selected value="">Choose Investor Type</option>
                                            <option value="1" @if ($profile->main_investor_type == 1) selected @endif
                                                disabled>Individual</option>
                                            <option value="2" @if ($profile->main_investor_type == 2) selected @endif
                                                disabled>Company</option>
                                            <option value="3" @if ($profile->main_investor_type == 3) selected @endif
                                                disabled>Government</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="inv_individual">
                                    <div class="form-check form-check-inline mt-3">
                                        <input class="form-check-input" type="radio" name="investorRadio" disabled
                                            id="investorLocal" value="1" checked
                                            @if ($profile->investorType == 'local') checked @endif
                                            {{ $profile->status == 1 ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="investorLocal">
                                            <span class="en">Myanmar Citizen</span>
                                            <span class="mm">မြန်မာနိုင်ငံသား</span>
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline mt-3">
                                        <input class="form-check-input" type="radio" name="investorRadio" disabled
                                            id="investorForeign" value="0"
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
                                                <input type="text" class="form-control" id="individual_field" disabled
                                                    name="comInvestorName" value="{{ $profile->InvestorName }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div
                                            class="col-6 mt-3 localInvestor @if ($profile->investorType == 'foreign') d-none @endif">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">မှတ်ပုံတင်နံပတ်</span>
                                                    <span class="en">NRC No</span>
                                                </label>
                                                <input type="text" class="form-control" id="individual_field"
                                                    name="localInvestorNRC" value="{{ $profile->NRC }}" disabled
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div
                                            class="col-6 mt-3 localInvestor @if ($profile->investorType == 'foreign') d-none @endif">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="en">Fax</span>
                                                </label>
                                                <input type="text" class="form-control" id="individual_field"
                                                    name="investor_individual_local_fax" disabled
                                                    value="{{ $profile->investor_individual_local_fax }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div
                                            class="col-6 mt-3 localInvestor @if ($profile->investorType == 'foreign') d-none @endif">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                    <span class="en">Email Address</span>
                                                </label>
                                                <input type="text" class="form-control" id="individual_field" disabled
                                                    name="emailLocal" value="{{ $profile->emailAddress }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div
                                            class="col-6 mt-3 localInvestor  @if ($profile->investorType == 'foreign') d-none @endif">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်းနံပါတ်</span>
                                                    <span class="en">Phone No</span>
                                                </label>
                                                <input type="text" class="form-control" id="individual_field"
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
                                                    <input type="text" id="individual_field" class="form-control"
                                                        name="investorPassport" value="{{ $profile->InvestorPassport }}" disabled
                                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group ">
                                                    <label>
                                                        <span class="mm">နိုင်ငံသား</span>
                                                        <span class="en">Nationality</span>
                                                    </label>
                                                    <select name="investorNationality" id="individual_field"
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
                                                    <input type="text" id="individual_field" class="form-control"
                                                        name="investor_individual_foreign_fax" disabled
                                                        value="{{ $profile->investor_individual_foreign_fax }}"
                                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                        <span class="en">Emial Address</span>
                                                    </label>
                                                    <input type="text" id="individual_field" class="form-control"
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
                                                    <input type="text" id="individual_field" class="form-control"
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
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea class="form-control" id="individual_field" name="comIncorporateAddress" disabled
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
                                            <b class="text-danger">*</b>
                                            <br />
                                            <textarea class="form-control" id="individual_field" name="comLocalAddress" disabled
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
                                                <input type="text" id="company_field" class="form-control" disabled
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
                                                <input type="text" id="company_field" class="form-control" disabled
                                                    name="investor_company_registration_no"
                                                    value="{{ $profile->investor_company_registration_no }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ</span>
                                                    <span class="en">Company Registration Date</span>
                                                </label>
                                                <input type="date" id="company_field" class="form-control" disabled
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
                                                <input type="text" id="company_field" class="form-control" disabled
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
                                                <input type="text" id="company_field" class="form-control" disabled
                                                    name="investor_company_fax"
                                                    value="{{ $profile->investor_company_fax }}"
                                                    {{ $profile->status == 1 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်</span>
                                                    <span class="en">Email</span>
                                                </label>
                                                <input type="text" id="company_field" class="form-control" disabled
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
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea class="form-control" id="company_field" name="investor_company_address" disabled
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
                                                <input type="text" class="form-control" id="government_field"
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
                                                <input type="text" class="form-control" id="government_field"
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
                                                <input type="text" class="form-control" id="government_field" disabled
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
                                                <input type="text" class="form-control" id="government_field" disabled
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
                                                <input type="text" class="form-control" id="government_field" disabled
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
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea class="form-control" id="government_field" name="investor_gov_address" disabled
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
                                    <input id="ultimateYes" class="form-check-input" type="radio" name="ultimateRadio" value="1" disabled
                                        {{ $profile->ultimate_organization_type != 0 || $profile->ultimate_organization_type == null ? 'checked' : '' }}
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="ultimateYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input id="ultimateNo" class="form-check-input" type="radio" name="ultimateRadio" value="0" disabled
                                        {{ $profile->ultimate_organization_type == 0 ? 'checked' : '' }}
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="ultimateNo">No</label>
                                </div>
                                <div class="ultimateInfo {{ $profile->ultimate_organization_type == 0 ? 'd-none' : '' }} my-3">
                                    <div class="row">
                                        <div class="col-6 ultimateTypeSelect">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
                                                    <span class="en">Organization Type</span>
                                                </label>
                                                <select disabled class="form-control ultimateType" name="ultimateType"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                    <input disabled id="ultimateCompanyName" class="form-control" name="ultimateCompanyName"
                                                        value="{{ $profile->ultimate_company_name }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                        <span class="en">Company Registration No</span>
                                                    </label>
                                                    <input disabled id="ultimateRegistrationNo" class="form-control" name="ultimateRegistrationNo"
                                                        value="{{ $profile->ultimate_company_registration_no }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ</span>
                                                        <span class="en">Company Registration Date</span>
                                                    </label>
                                                    <input disabled id="ultimateCompanyRegistrationDate" type="date" class="form-control"
                                                        name="ultimate_company_registration_date"
                                                        value="{{ $profile->ultimate_company_registration_date }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                    <input disabled id="ultimateCompanyPhone" class="form-control" name="ultimate_company_phone"
                                                        value="{{ $profile->ultimate_company_phone }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖက်စ်</span>
                                                        <span class="en">Fax</span>
                                                    </label>
                                                    <input disabled id="ultimateCompanyFax" class="form-control" name="ultimate_company_fax"
                                                        value="{{ $profile->ultimate_company_fax }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်</span>
                                                        <span class="en">Email</span>
                                                    </label>
                                                    <input disabled id="ultimateCompanyEmail" class="form-control" name="ultimate_company_email"
                                                        value="{{ $profile->ultimate_company_email }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                    <input disabled id="ultimateGovName" class="form-control" name="ultimateGovName"
                                                        value="{{ $profile->ultimate_gov_name }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                        <span class="en">Ministry Name</span>
                                                    </label>
                                                    <input disabled id="ultimateMinistryName" class="form-control" name="ultimate_gov_ministry_name"
                                                        value="{{ $profile->ultimate_gov_ministry_name }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖုန်း</span>
                                                        <span class="en">Phone/span>
                                                    </label>
                                                    <input disabled id="ultimateGovPhone" class="form-control" name="ultimate_gov_phone"
                                                        value="{{ $profile->ultimate_gov_phone }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖက်စ်</span>
                                                        <span class="en">Fax</span>
                                                    </label>
                                                    <input disabled id="ultimateGovFax" class="form-control" name="ultimate_gov_fax"
                                                        value="{{ $profile->ultimate_gov_fax }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်</span>
                                                        <span class="en">Email</span>
                                                    </label>
                                                    <input disabled id="ultimateGovEmail" class="form-control" name="ultimate_gov_email"
                                                        value="{{ $profile->ultimate_gov_email }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                                    <span class="en">Company Address</span>
                                                </label>
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea disabled class="form-control" name="ultimateAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->ultimate_address }}</textarea>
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
                                    <input class="form-check-input" type="radio" name="parentRadio" id="parentYes" disabled
                                        value="1"
                                        {{ $profile->ParentOrganizationType != 0 || $profile->ParentOrganizationType == null ? 'checked' : '' }}
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="parentYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="parentRadio" id="parentNo" disabled
                                        value="0" {{ $profile->ParentOrganizationType == 0 ? 'checked' : '' }}
                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="parentNo">No</label>
                                </div>
                                <div class="parentInfo my-3 {{ $profile->ParentOrganizationType == 0 ? 'd-none' : '' }}">
                                    <div class="row">
                                        <div class="col-6 parentTypeSelect">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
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
                                                        <span class="mm">ကုမ္ပဏီအမည်</span>
                                                        <span class="en">Company Name</span>
                                                    </label>
                                                    <input type="text" id="parentCompanyName" class="form-control" disabled
                                                        name="parentCompanyName"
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
                                                    <input type="text" id="ParentRegistrationNo" class="form-control"
                                                        name="ParentRegistrationNo" disabled
                                                        value="{{ $profile->ParentRegistrationNo }}"
                                                        {{ $profile->status == 1 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ</span>
                                                        <span class="en">Company Registration Date</span>
                                                    </label>
                                                    <input type="date" id="company_field" class="form-control"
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
                                                    <input type="text" id="company_field" class="form-control"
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
                                                    <input type="text" id="company_field" class="form-control"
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
                                                    <input type="text" id="company_field" class="form-control"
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
                                                    <input type="text" class="form-control" id="parentGovName"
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
                                                    <input type="text" class="form-control" id="government_field"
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
                                                    <input type="text" class="form-control" id="government_field" disabled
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
                                                    <input type="text" class="form-control" id="government_field" disabled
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
                                                    <input type="text" class="form-control" id="government_field" disabled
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
                                                    <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                                    <span class="en">Company Address</span>
                                                </label>
                                                <b class="text-danger">*</b>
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
                        </div>
                    </div>

                    <div id="businessData" class="tabcontent">
                        <div class="container mb-5">
                            <h3 class="text-center mt-4">စီးပွားရေးဆိုင်ရာအချက်အလက်များ</h3>
                            <div class="row">

                                <div class="col-12 mt-3">
                                    <fieldset class="form-group">
                                        <label>လုပ်ငန်းဆောင်ရွက်မှု အမျိုးအစား</label> <br>
                                        <select name="comBusinessType" class="form-select investmentDiv" disabled>
                                            <option value="">Select</option>
                                            @foreach ($businessType as $result)
                                                <option value="{{ $result->id }}"
                                                    @if ($result->id == $profile->businessActivity_id) selected @endif>
                                                    {{ $result->code }}-{{ $result->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="" class="modallabel col-md-12 mt-3">Business System</label>
                                        <select name="businessSystem" class="form-select mt-1"disabled>
                                            @foreach ($businessSystem as $val)
                                                <option value="{{ $val->id }}"
                                                    {{ $val->id == $profile->BusinessSystem ? 'selected' : '' }}>
                                                    {{ $val->name }}</option>
                                            @endforeach
                                        </select>
                                        <label class="modallabel col-md-12 mt-3" style="padding:0px;">လုပ်ငန်းအမျိုးအစား
                                            (အသေးစိတ်)</label>
                                        <input type="text" name="businessTypeDes" class="form-control mt-2"
                                            value="{{ $profile->BusinessTypeDes }}" disabled>
                                    </fieldset>
                                </div>
                                <div class="col-6 mt-3">
                                    <label class="modallabel col-md-12 " style="padding:0px;">ပြည်တွင်းရောင်းချမှုအချိုး
                                        </span></label>
                                    <input type="number" class="form-control mt-2 localBusinessRatio"
                                        name="localBusinessRatio" value="{{ $profile->local_sale_ratio }}" disabled>
                                </div>
                                <div class="col-6 mt-3">
                                    <label class="modallabel col-md-12 " style="padding:0px;">ပြည်ပရောင်းချမှုအချိုး
                                        </span></label>
                                    <input type="number" name="foreignBusinessRatio"
                                        class="form-control mt-2 foreignBusinessRatio"
                                        value="{{ $profile->foreign_sale_ratio }}" disabled>
                                </div>
                                <div class="col-md-12 mt-3">
                                    ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း
                                    <br>
                                    <div class="form-group mt-3">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                ရင်းနှီးမြှုပ်နှံမှုကာလ (မှ)
                                                            </th>
                                                            <th>
                                                                ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)
                                                            </th>
                                                            <th>
                                                                ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($investPeriod as $result)
                                                            <tr>
                                                                <td>{{ en2mmNumber(\Carbon\Carbon::parse($result->InvestmentStartDate)->format('d-m-Y')) }}
                                                                </td>
                                                                <td>{{ en2mmNumber(\Carbon\Carbon::parse($result->InvestmentEndDate)->format('d-m-Y')) }}
                                                                </td>
                                                                @if ($result->InvYear != 0 && $result->InvMonth != 0 && $result->InvDay != 0)
                                                                    <td>{{ en2mmNumber($result->InvYear) }}နှစ်
                                                                        {{ en2mmNumber($result->InvMonth) }}လ
                                                                        {{ en2mmNumber($result->InvDay) }}ရက်</td>
                                                                @elseif($result->InvYear != 0 && $result->InvMonth != 0 && $result->InvDay == 0)
                                                                    <td>{{ en2mmNumber($result->InvYear) }}နှစ်
                                                                        {{ en2mmNumber($result->InvMonth) }}လ </td>
                                                                @elseif($result->InvYear != 0 && $result->InvMonth == 0 && $result->InvDay != 0)
                                                                    <td>{{ en2mmNumber($result->InvYear) }}နှစ်
                                                                        {{ en2mmNumber($result->InvDay) }}ရက်</td>
                                                                @elseif($result->InvYear == 0 && $result->InvMonth != 0 && $result->InvDay != 0)
                                                                    <td> {{ en2mmNumber($result->InvYear) }}လ
                                                                        {{ en2mmNumber($result->InvDay) }}ရက်</td>
                                                                @elseif($result->InvYear != 0 && $result->InvMonth == 0 && $result->InvDay == 0)
                                                                    <td>{{ en2mmNumber($result->InvYear) }}နှစ် </td>
                                                                @elseif($result->InvYear == 0 && $result->InvMonth != 0 && $result->InvDay == 0)
                                                                    <td>{{ en2mmNumber($result->InvYear) }}လ </td>
                                                                @endif
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <b>တည်ဆောက်ရေးကာလ</b>
                                    <br>
                                    <div class="form-group mt-3">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                အကြောင်းအရာ
                                                            </th>
                                                            <th>
                                                                တည်ဆောက်ရေးကာလ(မှ)
                                                            </th>
                                                            <th>
                                                                တည်ဆောက်ရေးကာလ(အထိ)
                                                            </th>
                                                            <th>
                                                                တည်ဆောက်ရေးကာလသက်တမ်း
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($constPeriod as $result)
                                                            <tr>
                                                                <td>
                                                                    @if ($result->ApplyTimes == 0)
                                                                        မူလ
                                                                    @elseif($result->ApplyTimes == 1)
                                                                        ပထမအကြိမ်
                                                                    @elseif($result->ApplyTimes == 2)
                                                                        ဒုတိယအကြိမ်
                                                                    @else
                                                                        ထပ်တိုး
                                                                    @endif
                                                                </td>
                                                                <td>{{ en2mmNumber(\Carbon\Carbon::parse($result->construction_date_from)->format('d-m-Y')) }}
                                                                </td>
                                                                <td>{{ en2mmNumber(\Carbon\Carbon::parse($result->construction_date_to)->format('d-m-Y')) }}
                                                                </td>
                                                                @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                                                    <td>{{ en2mmNumber($result->ConstructionYear) }}နှစ်
                                                                        {{ en2mmNumber($result->ConstructionMonth) }}လ
                                                                        {{ en2mmNumber($result->ConstructionDay) }}ရက်
                                                                    </td>
                                                                @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                                                    <td>{{ en2mmNumber($result->ConstructionYear) }}နှစ်
                                                                        {{ en2mmNumber($result->ConstructionMonth) }}လ
                                                                    </td>
                                                                @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                                                    <td>{{ en2mmNumber($result->InvYConstructionYear) }}နှစ်
                                                                        {{ en2mmNumber($result->ConstructionDay) }}ရက်
                                                                    </td>
                                                                @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                                                    <td> {{ en2mmNumber($result->ConstructionYear) }}လ
                                                                        {{ en2mmNumber($result->ConstructionDay) }}ရက်
                                                                    </td>
                                                                @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                                                    <td>{{ en2mmNumber($result->ConstructionYear) }}နှစ်
                                                                    </td>
                                                                @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                                                    <td>{{ en2mmNumber($result->ConstructionYear) }}လ
                                                                    </td>
                                                                @endif

                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <b>ဒါရိုက်တာစာရင်း</b>
                                    <br>
                                    <div class="form-group mt-3">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                အမည်
                                                            </th>
                                                            <th>
                                                                ဖုန်းနံပါတ်
                                                            </th>
                                                            <th>
                                                                အီးမေးလ်လိပ်စာ
                                                            </th>
                                                            <th>
                                                                ပြည်တွင်း/ပြည်ပလိပ်စာ
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($directors as $result)
                                                            <tr>
                                                                <td>{{ $result->name }}</td>
                                                                <td>{{ $result->phone }}</td>
                                                                <td>{{ $result->email }}</td>
                                                                <td>{{ $result->address }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <b>အစုရှယ်ယာရှင်</b>
                                    <br>
                                    <div class="form-group mt-3">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered  text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                ရင်းနှီးမြှုပ်နံသူအမျိုးအစား:
                                                            </th>
                                                            <th>
                                                                ရှယ်ယာရှင်အမည်
                                                            </th>
                                                            <th>
                                                                တစ်စုနှုန်းထားတစ်စုနှုန်းထား
                                                            </th>
                                                            <th>
                                                                ရှယ်ယာအချိုး
                                                            <th>
                                                                စုစုပေါင်းတန်ဖိုး
                                                            </th>
                                                            <th>
                                                                ငွေကြေးပုံစံ
                                                            </th>
                                                            <th>လုပ်ဆောင်ချက်</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="shareHolderTable">
                                                        @foreach ($shareHolders as $result)
                                                            <tr>
                                                                <td>{{ $result->type }}</td>
                                                                <td>
                                                                    @if ($result->type == 'Company')
                                                                        {{ $result->CompanyName }}
                                                                    @elseif($result->type == 'Individual')
                                                                        {{ $result->name }}
                                                                    @else
                                                                        {{ $result->GovernmentName }}
                                                                    @endif
                                                                </td>
                                                                <td>{{ $result->qty }}</td>
                                                                <td>{{ $result->ratio }}</td>
                                                                <td>{{ $result->rate }}</td>
                                                                <td>{{ $result->currency->type }}</td>
                                                                <td><button type="button"
                                                                        class="btn btn-success show_shareHolder ms-1 btn-sm me-2"
                                                                        value="{{ $result->id }}"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#shareholderDetail"><i
                                                                            class="fas fa-clipboard"></i></button></td>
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

                    <div id="capital" class="tabcontent">
                        <div class=" mb-5">
                            <h3 class="text-center">
                                <span class="mm">ငွေကြေးဆိုင်ရာအချက်အလက်</span>
                                <span class="en">Capital</span>
                            </h3>
                            <h5 class="my-4">
                                <span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ</span>
                                <span class="en">Capital Contribution</span>
                            </h5>
                            <div class="row mt-3">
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
                            </div>
                            <div class="row mt-2">
                                <div class="col-6 row">
                                    <div class="col-10">
                                        <fieldset class="form-group">
                                            <label><span class="mm">နိုင်ငံခြားမတည်ငွေရင်းပမာဏ (သန်း)
                                                </span><span class="en">Foreign Capital Amount (In Million)</span>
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
                                    <div class="col-10">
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
                                                    <span class="mm">ပြည်ပ ထည့်ဝင်မှု</span> <span
                                                        class="en">Foreign Capital</span>
                                                </th>

                                            </tr>
                                            <tr>
                                                <th colspan="1">
                                                    <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span
                                                        class="en">Amount (In Millions)</span>
                                                </th>
                                                <th colspan="1">
                                                    <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span
                                                        class="en">Amount (In Millions)</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td> <span class="mm">ငွေသား </span> <span class="en">Cash</span>
                                                </td>
                                                <td class="d-flex">
                                                    <input type="number" name="cashLocal" class="form-control me-2"
                                                        step="any" min="0"
                                                        value="{{ $profile->capital?->cashLocal }}" disabled>
                                                    <select class="form-control currencyCapital"
                                                        style="width: 30%"disabled>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}"
                                                                {{ 2 == $currency->id ? 'selected' : '' }}>
                                                                {{ $currency->type }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <input type="number" name="cashForeign"
                                                            class="form-control me-2" step="any" min="0"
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
                                                <td class="d-flex">
                                                    <input type="number" name="loanLocal" class="form-control me-2"
                                                        step="any" min="0"
                                                        value="{{ $profile->capital?->loanLocal }}" disabled>
                                                    <select class="form-control currencyCapital" style="width: 30%"
                                                        disabled>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}"
                                                                {{ 2 == $currency->id ? 'selected' : '' }}>
                                                                {{ $currency->type }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <input type="number" name="loanForeign"
                                                            class="form-control me-2" step="any" min="0"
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
                                                <td class="d-flex">
                                                    <input type="text" class="form-control" value="{{ $profile->capital?->loanLocal + $profile->capital?->cashLocal }}" disabled>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" value="{{ $profile->capital?->loanForeign + $profile->capital?->cashForeign }}" disabled>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h6> <b> ခွင့်ပြုမိန့်ပါငွေသားရင်းနှီးမြှုပ်နှံမှုပမာဏ</b> </h6>
                                    <table class="table table-bordered text-center mt-3">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%">
                                                    <span class="mm">အမျိုးအစား</span> <span
                                                        class="en">Categories</span>
                                                </th>
                                                <th style="width: 25%">
                                                    <span class="mm">မြန်မာကျပ်ငွေပမာဏ(ကျပ်သန်း) </span> <span
                                                        class="en">Total Amount in Myanmar Kyat</span>
                                                </th>
                                                <th style="width: 25%">
                                                    <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ(ဒေါ်လာသန်း)</span> <span
                                                        class="en">Total USD Amount</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td> ငွေသား </td>
                                                <td>{{ $profile->capital?->cashMMK }}</td>
                                                <td>{{ $profile->capital?->cashUSD }}</td>
                                            </tr>
                                            <tr>
                                                <td> စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</td>
                                                <td>{{ $profile->capital?->machineMMK }}</td>
                                                <td>{{ $profile->capital?->machineUSD }}</td>
                                            </tr>
                                            <tr>
                                                <td> ကုန်ကြမ်းပစ္စည်းများ</td>
                                                <td>{{ $profile->capital?->rawMMK }}</td>
                                                <td>{{ $profile->capital?->rawUSD }}</td>
                                            </tr>
                                            <tr>
                                                <td> ဆောက်လုပ်ရေးသုံးပစ္စည်းများ </td>
                                                <td>{{ $profile->capital?->constructionMMK }}</td>
                                                <td>{{ $profile->capital?->constructionUSD }}</td>
                                            </tr>
                                            <tr>
                                                <td> စက်တပ်ယာဉ်များ </td>
                                                <td>{{ $profile->capital?->vehicleMMK }}</td>
                                                <td>{{ $profile->capital?->vehicleUSD }}</td>
                                            </tr>
                                            <tr>
                                                <td> မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</td>
                                                <td>{{ $profile->capital?->buildingMMK }}</td>
                                                <td>{{ $profile->capital?->buildingUSD }}</td>
                                            </tr>
                                            <tr>
                                                <td> ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ </td>
                                                <td>{{ $profile->capital?->furnitureMMK }}</td>
                                                <td>{{ $profile->capital?->furnitureUSD }}</td>
                                            </tr>
                                            <tr>
                                                <td> တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                                    မူပိုင်ခွင့်
                                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ </td>
                                                <td>{{ $profile->capital?->intellectualUSD }}</td>
                                                <td>{{ $profile->capital?->intellectualMMK }}</td>
                                                </td>
                                            </tr>
                                            @if ($profile->other_capital != null)
                                                @foreach ($profile->other_capital as $result)
                                                    <tr>
                                                        <td>{{ $result->description }} </td>
                                                        <td>{{ $result->otherMMK }}</td>
                                                        <td>{{ $result->otherUSD }}</td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                            <tr>
                                                <td>စုစုပေါင်းတန်ဖိုး</td>
                                                <td>{{ $profile->capital?->totalMMK }}</td>
                                                <td>{{ $profile->capital?->totalUSD }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <b> ချေးငွေဆိုင်ရာအချက်အလက် </b>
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
                                                                ချေးငွေပမာဏ
                                                            </th>
                                                            <th>
                                                                အတိုးနှုန်း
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
                                                                <td>{{ $result->LoanAmount }}</td>
                                                                <td>{{ $result->interest }}</td>

                                                                <td>
                                                                    @if ($result->LoanAttah != null)
                                                                        <a href="{{ $result->LoanAttah }}"
                                                                            target="_blank" class="btn btn-info btn-info">View</a>
                                                                    @else
                                                                        -
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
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
                                                                    {{ \Carbon\Carbon::parse($result->CapitalBroughtDateFrom)->format('d-m-Y') }}
                                                                </td>
                                                                <td>
                                                                    {{ \Carbon\Carbon::parse($result->CapitalBroughtDateTo)->format('d-m-Y') }}
                                                                </td>
                                                                <td>
                                                                    @if ($result->capital_brought_year != 0 && $result->capital_brought_month != 0)
                                                                        {{ $result->capital_brought_year }}နှစ်
                                                                        {{ $result->capital_brought_month }}လ
                                                                    @elseif($result->capital_brought_year == 0 && $result->capital_brought_month != 0)
                                                                        {{ $result->capital_brought_month }}လ
                                                                    @else
                                                                        {{ $result->capital_brought_year }}နှစ်
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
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
                                    <input class="form-check-input" type="radio" name="reinvest" id="reinvestYes"
                                        value="1" {{ $reinvest != 0 ? 'checked' : '' }} disabled>
                                    <label class="form-check-label" for="reinvestYes">
                                        Yes
                                    </label>
                                </div>
                                <div class="form-check form-check-inline ms-2">
                                    <input class="form-check-input" type="radio" name="reinvest" id="reinvestNo"
                                        value="0" {{ $reinvest == 0 ? 'checked' : '' }} disabled>
                                    <label class="form-check-label" for="reinvestNo">
                                        No
                                    </label>
                                </div>
                            </div>

                            <div class="mt-2 {{ $reinvest != 0 ? '' : 'd-none' }}" id="reinvestDiv">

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
                                                <td>{{ $val->ReinvestBudgetYear }} ( {{ $val->FromDate }} မှ {{ $val->ToDate }} အထိ )</td>
                                                <td>{{ $val->Profit }} {{ $val->reinvestCur->type }}</td>
                                                <td>
                                                    @if ($val->ApprovedYear)
                                                        {{ $val->ApprovedYear }} ( {{ $val->ApprovedYearFrom }} မှ {{ $val->ApprovedYearTo }} အထိ
                                                        )
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($val->TaxIncentiveYear)
                                                        {{ $val->TaxIncentiveYear }} ( {{ $val->TaxYearFrom }} မှ {{ $val->TaxYearTo }} အထိ )
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($val->TaxIncentiveProfit)
                                                        {{ $val->TaxIncentiveProfit }} {{ $val->taxCur->type }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>

                            {{-- Tranfer Currency --}}
                            <div>
                                <p class="text-danger">
                                    <span class="en">Have you transferred foreign currency?</span>
                                    <span class="mm">နိုင်ငံခြားငွေ လွှဲပြောင်းခဲ့ခြင်း ရှိပါသလား။</span>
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
                                            <td>{{ $transfer->currency->type }}</td>
                                            <td>{{ $transfer->transfree_name }}</td>
                                            <td>{{ $transfer->country->CountryName }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div id="land" class="tabcontent">
                        <div class="mb-5">
                            <h3 class="text-center my-4">ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ(လုပ်ငန်းတည်နေရာ)</h3>
                            {{-- <table class="table table-bordered nowrap text-center" id="landTable" style="width: 100%; overflow-x: scroll">
                            <thead>
                                <tr>
                                    <td width="10%" rowspan="2" style="text-align:center;font-weight:bold;">
                                        Action
                                    </td>
                                    <td colspan="2" style="text-align:center;font-weight:bold">
                                        Period of land grant validity
                                    </td>
                                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                                        Detail Address
                                    </td>
                                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                                        Land Area(Acres)
                                    </td>
                                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                                        Lease Price
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align:center;font-weight:bold;width:20%">
                                        Start Date
                                    </td>
                                    <td style="text-align:center;font-weight:bold;width:20%">End Date</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($proposalLands as $val)
                                    <tr>
                                        <td>
                                            <button class="btn btn-info btn-sm" type="button" value="{{$val->id}}" id="viewLandBtn"><i class="fas fa-clipboard"></i></button>
                                        </td>
                                        <td>{{Carbon\Carbon::parse($val->leaseStartDate)->format('d M Y')}}</td>
                                        <td>{{Carbon\Carbon::parse($val->leaseEndDate)->format('d M Y')}}</td>
                                        <td>{{$val->DetailAddress}}</td>
                                        <td>{{$val->landAreaAcres}}</td>
                                        <td>{{$val->leasePriceOneYear}}{{$val->leasePriceOneMonth}}{{$val->leasePriceOneYear ? 'per one year':'per one month'}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table> --}}
                            <div class="row p-3 mb-4" id="permitLandDiv">
                                <label>Permit တွင်ဖြည့်စွက်မည့် မြေနေရာ အသေးစိတ်</label>
                                <textarea name="permitLand" class="form-control mt-1" disabled>{{ $profile->permit_land?->LandName }}</textarea>
                            </div>
                            <label class="mb-2">အသေးစိတ်ကြည့်ရှုရန်</label>
                            <div id="landDiv" class="accordion">
                                @php
                                    $mm_nums = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
                                    $eng_nums = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                                @endphp
                                @foreach ($lands as $key => $land)
                                    <div class="accordion-item">
                                        <div class="p-3 accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                aria-expanded="false" data-bs-target="#land{{ $key }}"
                                                aria-controls="collapse{{ $key }}">
                                                @php
                                                    $no = $key + 1;
                                                    $heading = (string) $no;
                                                    $chs = str_split($heading);
                                                    foreach ($chs as $ch) {
                                                        $heading = str_replace($eng_nums[(int) $ch], $mm_nums[(int) $ch], $heading);
                                                    }
                                                @endphp
                                                <span>ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသဆိုင်ရာ အသေးစိတ်အချက်အလက် -
                                                    {{ $heading }}</span>
                                            </button>
                                        </div>
                                        <div id="land{{ $key }}"
                                            class="accordion-collapse collapse"
                                            data-bs-parent="#landDiv" style="width: 100%;">
                                            <div class="container p-4">
                                                <div class="row">
                                                    <h5>မြေပိုင်ရှင်</h5>
                                                    <div class="col-12">
                                                        <fieldset class="form-group">
                                                            <label>ပိုင်ရှင်အမျိုးအစား </label>
                                                            <select class="form-control landOwnerType mt-2"
                                                                name="landOwnerType"
                                                                @if ($profile->status == 1) disabled @endif
                                                                id="landOwnerType" disabled>
                                                                @foreach ($ownerTypes as $val)
                                                                    <option @if ($val->id == $land->OwnerType) selected @endif
                                                                        value="{{ $val->id }}">{{ $val->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </fieldset>
                                                    </div>
                                                </div>
                                                <div class="row mt-3 landIndividaul" id="LandInd">
                                                    <div class="col-12 ">
                                                        <fieldset class="form-group">
                                                            <label>မြေပိုင်ရှင်အမည်</label>
                                                            <input type="text" value="{{ $land->Name }}"
                                                                class="form-control mt-2" name="landIndName" id="landIndName"
                                                                disabled>
                                                    </div>
                                                </div>

                                                <div class="row landCompany mt-3">
                                                    <div class="col-6 ">
                                                        <fieldset class="form-group">
                                                            <label>ကုမ္ပဏီအမည်</label>
                                                            <input type="text" value="{{ $land->CompanyName }}"
                                                                class="form-control mt-2" name="landComName" id="landComName"
                                                                disabled>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-6">
                                                        <fieldset class="form-group">
                                                            <label>ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</label>
                                                            <input type="text" value="{{ $land->CompanyRegistrationNo }}"
                                                                class="form-control mt-2" name="landComReg" id="landComReg"
                                                                disabled>
                                                        </fieldset>
                                                    </div>
                                                </div>

                                                <div class="row landGov mt-3">
                                                    <div class="col-12">
                                                        <fieldset class="form-group">
                                                            <label>အစိုးရဌာနအမည်</label>
                                                            <input type="text" value="{{ $land->GovernmentName }}"
                                                                class="form-control mt-2" name="landGovName" id="landGovName"
                                                                disabled>
                                                        </fieldset>
                                                    </div>
                                                </div>

                                                <div class="row landContact mt-3">
                                                    <h6><span class="mm ">မြေ/အဆောက်အအုံနှင့်စပ်လျဉ်း၍ ဆက်သွယ်ရမည့်
                                                            ပုဂ္ဂိုလ်</h6>
                                                    <div class="col-6">
                                                        <fieldset class="form-group">
                                                            <label>အမည်</label>
                                                            <input type="text" value="{{ $land->ContactName }}"
                                                                class="form-control mt-2" name="landContactName"
                                                                id="landContactName" disabled>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-6">
                                                        <fieldset class="form-group">
                                                            <label>ရာထူး</label>
                                                            <input type="text" value="{{ $land->ContactPosition }}"
                                                                class="form-control mt-2" name="landContactPosition"
                                                                id="landContactPosition" disabled>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-6 mt-2">
                                                        <fieldset class="form-group">
                                                            <label>ဖုန်းနံပါတ်</label>
                                                            <input type="text" value="{{ $land->ContactPhone }}"
                                                                class="form-control mt-2" name="landContactPhone"
                                                                id="landContactPhone" disabled>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-6 mt-2">
                                                        <fieldset class="form-group">
                                                            <label>အီးမေးလ်လိပ်စာ</label>
                                                            <input type="text" value="{{ $land->ContactEmail }}"
                                                                class="form-control mt-2" name="landContactEmail"
                                                                id="landContactEmail" disabled>
                                                        </fieldset>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-12 mt-3">
                                                        <label>မြေငှားသက်တမ်းကာလ
                                                        </label>
                                                        <br>
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <table class="table table-bordered text-center">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>
                                                                                    <label>အကြောင်းအရာ</label>
                                                                                </th>
                                                                                <th>
                                                                                    <label>မြေငှားသက်တမ်း(စတင်)</label>
                                                                                </th>
                                                                                <th>
                                                                                    <label>မြေငှားသက်တမ်း(အထိ)</label>
                                                                                </th>
                                                                                <th>
                                                                                    <label>မြေငှားသက်တမ်းကာလ</label>
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody id="LandRent">
                                                                            @foreach ($landRents as $landRent)
                                                                                @if ($landRent->proposal_land_id == $land->id)
                                                                                    <tr>
                                                                                        @switch($landRent->information)
                                                                                            @case(0)
                                                                                                <td> မူလ </td>
                                                                                            @break

                                                                                            @case(1)
                                                                                                <td> ပထမအကြိမ် </td>
                                                                                            @break

                                                                                            @case(2)
                                                                                                <td> ဒုတိယအကြိမ် </td>
                                                                                            @break

                                                                                            @case(3)
                                                                                                <td> ထပ်တိုး </td>
                                                                                            @break

                                                                                            @default
                                                                                                <td> - </td>
                                                                                            @break
                                                                                        @endswitch
                                                                                        <td>{{ $landRent->leaseStartDate }}
                                                                                        </td>
                                                                                        <td>{{ $landRent->leaseEndDate }}</td>
                                                                                        @php
                                                                                            $periodArr = explode(',', $landRent->leasePeriod);
                                                                                        @endphp
                                                                                        <td>{{ $periodArr[0] }}နှစ်၊
                                                                                            {{ $periodArr[1] }}လ၊
                                                                                            {{ $periodArr[2] }}ရက်</td>
                                                                                    </tr>
                                                                                @endif
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <h5>တည်နေရာ</h5>

                                                    <div class="col-3">
                                                        <fieldset class="form-group">
                                                            <label>ပြည်နယ်/ တိုင်းဒေသကြီး</label>
                                                            <select name="landRegion" class="form-control mt-2 abc"
                                                                id="regionLandSelect" data-val="1" disabled>
                                                                <option value="">Select</option>
                                                                @foreach ($region as $result)
                                                                    <option @if ($result->id == $land->region_id) selected @endif
                                                                        value="{{ $result->id }}">
                                                                        {{ $result->RegionName }}</option>
                                                                @endforeach
                                                            </select>
                                                        </fieldset>
                                                    </div>

                                                    <div class="col-3">
                                                        <fieldset class="form-group">
                                                            <label>ခရိုင်</label>
                                                            <select disabled name="landDistrict" class="form-control mt-2"
                                                                id="districtLandSelect" disabled>
                                                                <option value="">Select</option>
                                                                @foreach ($district as $result)
                                                                    <option @if ($result->id == $land->district_id) selected @endif
                                                                        value="{{ $result->id }}">
                                                                        {{ $result->DistrictName }}</option>
                                                                @endforeach
                                                            </select>
                                                        </fieldset>
                                                    </div>

                                                    <div class="col-3">
                                                        <fieldset class="form-group">
                                                            <label>မြို့နယ်</label>
                                                            <select disabled name="landTownship" class="form-control mt-2"
                                                                id="townshipLandSelect" disabled>
                                                                <option value="">Select</option>
                                                                @foreach ($township as $result)
                                                                    <option @if ($result->id == $land->township_id) selected @endif
                                                                        value="{{ $result->id }}">
                                                                        {{ $result->TownshipName }}</option>
                                                                @endforeach

                                                            </select>
                                                        </fieldset>
                                                    </div>
                                                    @isset($land->subtownship_id)
                                                        <div class="col-3" id="subtownshipWrapper">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">မြို့နယ်ခွဲ</span><span
                                                                        class="en">Subtownship</span></label>
                                                                <input value="{{ $land->subtownship->subtownship_name }}" disabled name="landSubtownship" class="form-control mt-2 en"/>
                                                                <input value="{{ $land->subtownship->subtownship_name_mm }}" disabled name="landSubtownship" class="form-control mt-2 mm"/>
                                                            </fieldset>
                                                        </div>
                                                    @endisset
                                                    <div class="col-3 ">
                                                        <fieldset class="form-group">
                                                            <label>ရပ်ကွက်</label>
                                                            <input type="text" value="{{ $land->ward }}"
                                                                class="form-control mt-2" name="landWard" id="landWard"
                                                                disabled>
                                                        </fieldset>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <fieldset class="form-group">
                                                            <label>လိပ်စာအသေးစိတ် </label> <b class="text-danger">*</b>
                                                            <br />
                                                            <textarea class="form-control" name="landAddress" id="landAddress" disabled>{{ $land->DetailAddress }}</textarea>
                                                        </fieldset>
                                                    </div>
                                                </div>

                                                <h6 class="mt-3"><span class="mm ">တည်နေရာသည် သက်ဆိုင်ရာ ဇုန်အတွင်း ရှိ၊
                                                        မရှိ ဖော်ပြပါ။</span>
                                                </h6>
                                                    <div class="row mt-1">
                                                        <div class="col-6 mt-2 ">
                                                            <fieldset class="form-group">
                                                                <label>ပြည်နယ်/ တိုင်းဒေသကြီး</label>
                                                                <select name="businessRegion"
                                                                    class="form-control mt-2 businessRegion" disabled>
                                                                    <option value="">Select</option>
                                                                    @foreach ($zones as $zone)
                                                                        @if ($zone->id == $land->businessZone_id)
                                                                            @foreach ($region as $result)
                                                                                <option
                                                                                    @if ($result->id == $zone->region_id) selected @endif
                                                                                    value="{{ $result->id }}">
                                                                                    {{ $result->RegionName }}</option>
                                                                            @endforeach
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                            </fieldset>
                                                        </div>

                                                        <div class="col-6 mt-2 BZone">
                                                            <fieldset class="form-group">
                                                                <label>စီးပွားရေး ဇုန်</label>
                                                                <select name="businessZone" id="businessZone"
                                                                    class="form-control mt-2 businessZone" disabled>
                                                                    @foreach ($zones as $zone)
                                                                        <option
                                                                            @if ($zone->id == $land->businessZone_id) selected @endif
                                                                            value="{{ $zone->id }}">{{ $zone->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </fieldset>
                                                        </div>

                                                    </div>

                                                    <div class="row mt-2">
                                                        <div class="row" id="LandAeraTable">
                                                            <div class="col-md-12 mt-3">
                                                                <h5>
                                                                    <label>
                                                                        မြေဧရိယာ
                                                                    </label>
                                                                </h5>
                                                                <div class="form-group">
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <table class="table table-bordered text-center">
                                                                                <thead class="align-middle">
                                                                                    <tr>
                                                                                        <th class="sorting">
                                                                                            <label>အကြောင်းအရာ</label>
                                                                                        </th>
                                                                                        <th class="sorting" tabindex="0"
                                                                                            aria-controls="DirectorTbl"
                                                                                            rowspan="1" colspan="1">
                                                                                            <label>အကျယ်အဝန်း(ဧက)</label>
                                                                                        </th>
                                                                                        <th class="sorting">
                                                                                            <label>မြေအမျိုးအစား</label>
                                                                                        </th>
                                                                                        <th class="sorting sorting_asc"
                                                                                            tabindex="0"
                                                                                            aria-controls="DirectorTbl"
                                                                                            rowspan="1" colspan="1"
                                                                                            aria-sort="ascending"
                                                                                            id="buildingActionCol">
                                                                                            <label>မြေငှားရမ်းခနှုန်းထား</label>
                                                                                        </th>
                                                                                        <th class="sorting sorting_asc"
                                                                                            tabindex="0"
                                                                                            aria-controls="DirectorTbl"
                                                                                            rowspan="1" colspan="1"
                                                                                            aria-sort="ascending"
                                                                                            id="buildingActionCol">
                                                                                            <label>မြေငှားရမ်းခပေးချေမှု</label>
                                                                                        </th>
                                                                                        <th class="sorting sorting_asc"
                                                                                            tabindex="0"
                                                                                            aria-controls="DirectorTbl"
                                                                                            rowspan="1" colspan="1"
                                                                                            aria-sort="ascending"
                                                                                            id="buildingActionCol">
                                                                                            <label>ငွေကြေးပုံစံ</label>
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody id="landArea">
                                                                                    @foreach ($landAreas as $landArea)
                                                                                        @if ($landArea->proposal_land_id == $land->id)
                                                                                            <tr>
                                                                                                @switch($landArea->information)
                                                                                                    @case(0)
                                                                                                        <td> မူလ </td>
                                                                                                    @break

                                                                                                    @case(1)
                                                                                                        <td> ပထမအကြိမ် </td>
                                                                                                    @break

                                                                                                    @case(2)
                                                                                                        <td> ဒုတိယအကြိမ် </td>
                                                                                                    @break

                                                                                                    @case(3)
                                                                                                        <td> ထပ်တိုး </td>
                                                                                                    @break

                                                                                                    @default
                                                                                                        <td> - </td>
                                                                                                    @break
                                                                                                @endswitch
                                                                                                <td>{{ $landArea->landAreaAcres }}
                                                                                                </td>
                                                                                                @foreach ($landTypes as $landType)
                                                                                                    @if ($landArea->landType == $landType->id)
                                                                                                        <td>{{ $landType->nameMM }}
                                                                                                        </td>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                <td>{{ $landArea->leasePriceOneYear ? $landArea->leasePriceOneYear : $landArea->leasePriceOneMonth }}
                                                                                                </td>
                                                                                                <td>{{ $landArea->paymentType == 1 ? 'Per Year' : 'Per Month' }}
                                                                                                </td>
                                                                                                <td>{{ $landArea->currency_id == 1 ? 'USD' : 'MMK' }}
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-3">
                                                        <div class="col-12">
                                                            <fieldset class="form-group">
                                                                <label>ငှားရမ်းမည့် ပစ္စည်း </label> <b
                                                                    class="text-danger">*</b>
                                                                <input value="{{ $land->otherRental }}" type="text"
                                                                    class="form-control mt-2" name="rentTypes"
                                                                    id="rentTypes" disabled>
                                                            </fieldset>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-12 mt-3">
                                                            အဆောက်အဦးအချက်အလက်</span>
                                                            <br>

                                                            <div class="form-group">
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <table class="table table-bordered text-center">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th class="sorting" tabindex="0"
                                                                                        rowspan="1" colspan="1"
                                                                                        style="width: 133px;">
                                                                                        အရေအတွက်
                                                                                    </th>
                                                                                    <th class="sorting" tabindex="0"
                                                                                        rowspan="1" colspan="1"
                                                                                        style="width: 134px;">
                                                                                        အတိုင်းအတာ
                                                                                    </th>
                                                                                    <th class="sorting" tabindex="0"
                                                                                        rowspan="1" colspan="1"
                                                                                        style="width: 134px;">
                                                                                        ဧရိယာ
                                                                                    </th>
                                                                                    <th class="sorting" tabindex="0"
                                                                                        rowspan="1" colspan="1"
                                                                                        style="width: 133px;">
                                                                                        အလွှာ
                                                                                    </th>

                                                                                </tr>
                                                                            </thead>
                                                                            <tbody id="buildingInfo">
                                                                                @foreach ($land->buildings as $building)
                                                                                    <tr>
                                                                                        <td>{{ $building->qty }}</td>
                                                                                        <td>{{ $building->unit }}</td>
                                                                                        <td>{{ $building->area }}</td>
                                                                                        <td>{{ $building->floor }}</td>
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
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>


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
                                                <table class="table table-bordered nowrap  text-center " id=""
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
                                                            <th colspan="8" style="text-align:center;"
                                                                rowspan="1"> ၁၀နှစ်မှာအများဆုံးခန့်ထားမည့်
                                                                စုစုပေါင်းဝန်ထမ်း</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="4" style="text-align:center;"
                                                                rowspan="1">
                                                                မြန်မာနိုင်ငံသား
                                                            </th>
                                                            <th colspan="4" style="text-align:center;"
                                                                rowspan="1">
                                                                နိုင်ငံခြားသား
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th style="width: 50px;text-align:center;">
                                                                အဆိုပြုချက်ပါအရေအတွက်
                                                            </th>
                                                            <th style="width: 100px;text-align:center;">
                                                                လစာနှုန်း ထား <br>(MMK)
                                                            </th>
                                                            <th style="width: 50px;text-align:center;">
                                                                ခန့်ထားပြီး၀န်ထမ်းအရေအတွက်
                                                            </th>
                                                            <th style="width: 100px;text-align:center;">
                                                                တိုးထားသည့်၀န်ထမ်းအရေအတွက်
                                                            </th>
                                                            <th style="width: 50px;text-align:center;">
                                                                အဆိုပြုချက်ပါအရေအတွက်
                                                            </th>
                                                            <th style="width: 100px;text-align:center;">
                                                                တစ်လ လစာနှုန်း ထား <br>(USD)
                                                            </th>
                                                            <th style="width: 50px;text-align:center;">
                                                                ခန့်ထားပြီး၀န်ထမ်းအရေအတွက်
                                                            </th>
                                                            <th style="width: 100px;text-align:center;">
                                                                တိုးထားသည့်၀န်ထမ်းအရေအတွက်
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
                                                                        @if ($local->position_id == $foreign->position_id &&
                                                                            $local->position_id == $localInc->position_id &&
                                                                            $local->position_id == $foreignInc->position_id)
                                                                            <tr>
                                                                                <td>{{ $i++ }}</td>
                                                                                <td>{{ $foreign->position?->PositionName }}
                                                                                </td>
                                                                                <td colspan="1">
                                                                                    {{ $local->quantity }}</td>
                                                                                <td colspan="1">{{ $local->amount }}
                                                                                </td>
                                                                                <td colspan="1">
                                                                                    {{ $local->PermittedList }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $localInc->quantity }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $foreign->quantity }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $foreign->amount }}</td>
                                                                                <td colspan="1">
                                                                                    {{ $foreign->PermittedList }}</td>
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
                                                                                $forPermit += intval($foreign->PermittedList);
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
                                                            <th rowspan="1" colspan="1" style="border-color: white;" class=" ">
                                                                {{ $mmTotal }}</th>
                                                            <th rowspan="1" colspan="1"></th>
                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $mmPermit }}</th>
                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $mmIncrease }}</th>

                                                            <th rowspan="1" colspan="1" class="">
                                                                {{ $forTotal }}</th>
                                                            <th rowspan="1" colspan="1"></th>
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
                                <table class="table table-bordered nowrap mt-3 text-center" id="EmpTbl"
                                    style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">
                                                နှစ်
                                            </th>
                                            <th style="text-align:center;">
                                                မြန်မာနိုင်ငံသား
                                            </th>
                                            <th style="text-align:center;">
                                                နိုင်ငံခြားသား
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>ပထမနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear1 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear1 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ဒုတိယနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear2 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear2 }}</td>
                                        </tr>
                                        <tr>
                                            <td>တတိယနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear3 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear3 }}</td>
                                        </tr>
                                        <tr>
                                            <td>စတုထ္ထနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear4 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear4 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ပဥ္စမနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear5 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear5 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ဆဌမနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear6 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear6 }}</td>
                                        </tr>
                                        <tr>
                                            <td>သတ္တမနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear7 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear7 }}</td>
                                        </tr>
                                        <tr>
                                            <td>အဋ္ဌမနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear8 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear8 }}</td>
                                        </tr>
                                        <tr>
                                            <td>နဝမနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear9 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear9 }}</td>
                                        </tr>
                                        <tr>
                                            <td>ဒသမနှစ်</td>
                                            <td>{{ $profile->proposal_plans->localYear10 }}</td>
                                            <td>{{ $profile->proposal_plans->foreignYear10 }}</td>
                                        </tr>
                                        <tr>
                                            @php
                                                $avgLocal = 0;
                                                $avgForeign = 0;
                                                for ($i = 1; $i < 11; $i++) {
                                                    $local = 'localYear' . $i;
                                                    $foreign = 'foreignYear' . $i;
                                                    $avgLocal += (int) $profile->proposal_plans->$local;
                                                    $avgForeign += (int) $profile->proposal_plans->$foreign;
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
                        <div class="col-md-12" style="overflow-x:scroll;">
                            <h6 class="mt-2"><b> လက်ရှိခန့်ထားပြီးနိုင်ငံခြားသားဝန်ထမ်းများ</b></h6>
                            <table class="table table-bordered nowrap mt-2 text-center" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>စဉ်</th>
                                        <th>အမည်</th>
                                        <th>ဖုန်းနံပါတ်</th>
                                        <th> အီးမေးလ် </th>
                                        <th> နိုင်ငံကူးလက်မှတ်အမှတ် </th>
                                        <th> မွေးသက္ကရာဇ် (လရက်နှစ်) </th>
                                        <th> ကျား/မ </th>
                                        <th> နိုင်ငံသား </th>
                                        <th> အလုပ်လုပ်ခွင့်ကာလ </th>
                                        <th>ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ) </th>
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
                                        <th>MIC မှ ခန့်အပ်စာ</th>
                                        <th>ဝန်ထမ်းဓာတ်ပုံ</th>
                                        <th>နိုင်ငံကူးလက်မှတ် မိတ္တူ</th>
                                        <th>ကတိဝန်ခံချက် </th>
                                        <th>Additional Attachments</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i=1; @endphp
                                    @foreach ($appointedEmployee as $result)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $result->LabourName }}</td>
                                            <td>{{ $result->phone }}</td>
                                            <td>{{ $result->email }}</td>
                                            <td>{{ $result->PassportNo }}</td>
                                            <td>{{ $result->DateOfBirth }}</td>
                                            <td>{{ $result->gender == 1 ? 'Male' : 'Female' }}</td>
                                            <td>{{ $result->nationality?->NationalityName }}</td>
                                            <td>{{ $result->stay_extension?->StayExtensionMM }}</td>
                                            <td>{{ $result->StartWorkingDate }}</td>
                                            <td>{{ $result->EndWorkingDate }}</td>
                                            <td>{{ $result->MartialStatus == 1 ? 'Married' : 'Unmarried' }}</td>
                                            <td>{{ $result->country?->CountryName }}</td>
                                            <td>{{ $result->position?->PositionName }}</td>
                                            <td>{{ $result->CurrentSalary }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}
                                            </td>
                                            <td>{{ $result->LocalAddress }}</td>
                                            <td>{{ $result->ForeignAddress }}</td>
                                            <td>{{ $result->ApproveLetterNo }}</td>
                                            <td>{{ $result->ApproveDate }}</td>
                                            <td>{{ $result->StayExtensionTime }}</td>
                                            <td><a href="{{ asset('public/' . $result->MICPermitAttach) }}"
                                                    target="_blank" class="btn btn-primary ">View</a></td>
                                            <td><a href="{{ asset('public/' . $result->LabourPhotoAttach) }}"
                                                    target="_blank" class="btn btn-primary ">View</a></td>
                                            <td><a href="{{ asset('public/' . $result->PassportCopyAttach) }}"
                                                    target="_blank" class="btn btn-primary ">View</a></td>
                                            <td><a href="{{ asset('public/' . $result->PledgeAllegianceAttach) }}"
                                                    target="_blank" class="btn btn-primary ">View</a></td>
                                            <td>
                                                @foreach ($result->media as $m)
                                                <a href="{{ $m->getFullUrl() }}"
                                                    target="_blank" class="btn btn-primary">{{$m->name}}</a>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="production" class="tabcontent">
                    <div>
                        <h3 class="text-center ">ထုတ်ကုန်အချက်အလက်</span></h3>
                        <table class="table table-bordered mt-5">
                            <tr>
                                <th>တင်ပို့သည့်နိုင်ငံများ</th>
                                <th>တင်ပို့သည့်ပုံစံ</th>
                            </tr>
                            <tr>
                                <td>
                                    @foreach ($product_countries as $country)
                                        <span class="badge bg-primary">{{ $country->CountryName }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $product_foreign->first()?->export?->ExportTypeMM }}</td>
                            </tr>
                        </table>
                        <!----Start---------------------------- ပြည်ပထုတ်ကုန် ---------------------------->
                        <div class="row" id="foreignForm">
                            <div class="col-md-12 ">
                                <table class="table table-bordered display hover cell-border data-table text-center mt-3"
                                    id="myTableProduct" width="100%"
                                    style="display: block;overflow-x: auto; overflow-y: hidden;">
                                    <thead style="vertical-align:middle; text-align:center;">
                                        <tr class="tr">
                                            <th colspan="54" style="text-align:left"><span class="en">Foreign
                                                    Products</span><span
                                                    class="mm">အဆိုပြုချက်ပါထုတ်ကုန်စာရင်း(ပြည်ပတင်ပို့)</span></th>
                                        </tr>
                                        <tr>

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
                                            <th><span class="en">Product Name/ HS Code</span><span
                                                    class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                            <th><span class="en">Brand</span><span
                                                    class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                                            <!-- <th><span class="en">Export Country</span><span
                                                                        class="mm">တင်ပို့မည့်နိုင်ငံ</span></th> -->

                                            <!-- First Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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

                                        @foreach ($product_foreign as $product_foreigner)
                                            <tr>
                                                <td>{{ $product_foreigner->Description }}/{{ $product_foreigner->hscode?->code }}
                                                </td>
                                                <td>{{ $product_foreigner->Brand }}</td>
                                                @foreach ($yearlyProducts as $yearlyProduct)
                                                    @if ($yearlyProduct->product_id == $product_foreigner->id)
                                                        <td>{{ $yearlyProduct->unit ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}</td>
                                                    @endif
                                                @endforeach
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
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
                                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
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
                                                    <td>{{ $item->desc  }} / {{ $item->hs_code?->code }}</td>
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

                        <div class="row mt-5" id="localForm">
                            <div class="col-md-12 ">


                                <table
                                    class="table table-bordered display hover cell-border data-table text-center scrollableTable"
                                    id="myLocalTableProduct" width="100%"
                                    style="display: block;overflow-x: auto; overflow-y: hidden;">
                                    <thead style="vertical-align:middle; text-align:center;">
                                        <tr class="tr">
                                            <th colspan="54" style="text-align:left;"><span class="en">Local
                                                    Products</span><span
                                                    class="mm">အဆိုပြုချက်ပါထုတ်ကုန်စာရင်း(ပြည်တွင်းရောင်းချ)</span></th>
                                        </tr>
                                        <tr>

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
                                            <th><span class="en">Product Name/ HS Code</span><span
                                                    class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                            <th><span class="en">Brand</span><span
                                                    class="mm">ထုတ်ကုန်တံဆိပ်</span></th>


                                            <!-- First Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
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
                                        @foreach ($product_local as $product_locate)
                                            <tr>
                                                <td>{{ $product_locate->Description }}/{{ $product_locate->hscode?->code }}
                                                </td>
                                                <td>{{ $product_locate->Brand }}</td>
                                                @foreach ($yearlyProducts as $yearlyProduct)
                                                    @if ($yearlyProduct->product_id == $product_locate->id)
                                                        <td>{{ $yearlyProduct->unit ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}</td>
                                                    @endif
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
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
                                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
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
                                    <th>တင်ပို့သည့်နိုင်ငံများ</th>
                                    <th>တင်ပို့သည့်ပုံစံ</th>
                                </tr>
                                <tr>
                                    <td>
                                        @foreach ($service_countries as $country)
                                            <span class="badge bg-primary">{{ $country->CountryName }}</span>
                                        @endforeach
                                    </td>
                                    <td>{{ $service_foreign->first()?->export?->ExportTypeMM }}</td>
                                </tr>
                            </table>
                            <div class="table-responsive" id="foreignServiceForm">
                                <table class="table table-bordered mt-5 text-center">
                                    <thead class="text-center">
                                        <tr class="text-start" style="background-color: #F1F1F1">
                                            <th colspan="52">
                                                <span class="en">Foreign Services</span>
                                                <span class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုပမာဏ(ပြည်ပ)</span>
                                            </th>
                                        </tr>
                                        <tr>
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
                                            <th><span class="en">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                    class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                            <!-- First Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- First Year End -->

                                            <!-- Second Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>
                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Second Year End -->

                                            <!-- Third Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Third Year End -->

                                            <!-- Fourth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Fourth Year End -->

                                            <!-- Fifth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Fifth Year End -->

                                            <!-- Sixth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Sixth Year End -->

                                            <!-- Seventh Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Seventh Year End -->

                                            <!-- Eighth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Eighth Year End -->

                                            <!-- Ninth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Ninth Year End -->

                                            <!-- Tenth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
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
                                        @foreach ($service_foreign as $service_foreigner)
                                            <tr>
                                                <td>{{ $service_foreigner->Description }}</td>

                                                @foreach ($yearlyProducts as $yearlyProduct)
                                                    @if ($yearlyProduct->product_id == $service_foreigner->id)
                                                        <td>{{ $yearlyProduct->unit ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}</td>
                                                    @endif
                                                @endforeach
                                                <td>{{ $service_foreigner->Remark ?? '-'}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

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

                            <div class="table-responsive" id="localServiceForm">
                                <table class="table table-bordered mt-5 text-center">
                                    <thead class="text-center">
                                        <tr class="text-start" style="background-color: #F1F1F1">
                                            <th colspan="52">
                                                <span class="en">Local Services</span>
                                                <span class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုပမာဏ(ပြည်တွင်း)</span>
                                            </th>
                                        </tr>
                                        <tr>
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
                                            <th><span class="en">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                    class="mm">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                            <!-- First Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- First Year End -->

                                            <!-- Second Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>
                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Second Year End -->

                                            <!-- Third Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Third Year End -->

                                            <!-- Fourth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Fourth Year End -->

                                            <!-- Fifth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Fifth Year End -->

                                            <!-- Sixth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>


                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Sixth Year End -->

                                            <!-- Seventh Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Seventh Year End -->

                                            <!-- Eighth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Eighth Year End -->

                                            <!-- Ninth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
                                            </th>

                                            <th><span class="en">Unit Price</span><span
                                                    class="mm">ဈေးနှုန်း</span></th>

                                            <th><span class="en">Total Price</span><span
                                                    class="mm">တန်ဖိုး</span></th>

                                            <th><span class="en">Currency</span><span
                                                    class="mm">ငွေကြေးပုံစံ</span></th>
                                            <!-- Ninth Year End -->

                                            <!-- Tenth Year Start -->
                                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                            </th>

                                            <th><span class="en">အရေအတွက်</span><span class="mm">အရေအတွက်</span>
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
                                        @foreach ($service_local as $service_localer)
                                            <tr>
                                                <td>{{ $service_localer->Description }}</td>

                                                @foreach ($yearlyProducts as $yearlyProduct)
                                                    @if ($yearlyProduct->product_id == $service_localer->id)
                                                        <td>{{ $yearlyProduct->unit ?? '-'}}</td>
                                                        <td>{{ $yearlyProduct->quantity ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->price ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->total ?? '-' }}</td>
                                                        <td>{{ $yearlyProduct->currency_id == 1 ? 'USD' : 'MMK' }}</td>
                                                    @endif
                                                @endforeach
                                                <td>{{ $service_localer->Remark ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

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
                </div>

                <div id="attachment" class="tabcontent">
                    <div class="container ">
                        <h3 class="text-center ">ပူးတွဲတင်ပြရမည့်စာရွက်စာတမ်းများ</h3>
                    </div>
                    @if (count($profile->profile_attaches))
                        @foreach ($profile->profile_attaches as $val)
                            <div class="col-6 my-2">
                                <div class="row mt-3">
                                    <div class="col-md-9">
                                        <label for="">
                                            <span class="en">{{ $val->profile_attach_description?->name }}</span>
                                            <span class="mm">{{ $val->profile_attach_description?->nameMM }}</span>
                                        </label>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="{{ asset('public/' . $val->FilePath) }}"
                                            target="_blank" class="btn btn-primary ">View</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    {{-- Show Uploaded Attachments --}}
                    @if (count($profile->profile_additional_attaches))
                        <div class="additional_attaches">
                            @if (count($additional_license_attaches))
                                <div class="row mt-4 mb-3 license">
                                    <p class="fw-bold m-0">
                                        <span class="mm">
                                            သက်ဆိုင်ရာဝန်ကြီးဌာနများမှ ထုတ်ပေးသည့် ခွင့်ပြုမိန့်များ၊ လိုင်စင်များ
                                        </span>
                                        <span class="en">
                                            Licenses/permit issued by relevant ministries
                                        </span>
                                    </p>
                                    @foreach ($additional_license_attaches as $val)
                                        <div class="col-6 mb-2">
                                            <div class="row mt-3">
                                                <div class="col-md-9">
                                                    <label for="">
                                                        <span>
                                                            {{ $val->description }}
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="col-md-3">
                                                    <a href="{{ asset('public/' . $val->file_path) }}"
                                                        target="__blank" class="btn btn-primary">View</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if (count($additional_contract_attaches))
                                <div class="row mt-4 mb-3 contract">
                                    <p class="fw-bold m-0">
                                        <span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာ အခြားစာချုပ်များ</span>
                                        <span class="en">Other Agreements concerning with Investment Project</span>
                                    </p>
                                    @foreach ($additional_contract_attaches as $val)
                                        @if ($val->group == 'contract')
                                            <div class="col-6 my-2">
                                                <div class="row mt-3">
                                                    <div class="col-md-9">
                                                        <label for="">
                                                            <span>
                                                                {{ $val->description }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <a href="{{ asset('public/' . $val->file_path) }}"
                                                            target="__blank" class="btn btn-primary">View</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            @if (count($additional_other_attaches))
                                <div class="row mt-4 mb-3 other">
                                    <p class="fw-bold m-0">
                                        <span class="mm">အခြားဖိုင်တွဲများ</span>
                                        <span class="en">Other Attachments</span>
                                    </p>
                                    @foreach ($additional_other_attaches as $val)
                                        @if ($val->group == 'other')
                                            <div class="col-6 my-2">
                                                <div class="row mt-3">
                                                    <div class="col-md-9">
                                                        <label for="">
                                                            <span>
                                                                {{ $val->description }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <a href="{{ asset('public/' . $val->file_path) }}"
                                                            target="__blank" class="btn btn-primary">View</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                    <br>
                </div>
        </div>
    </div>

    </div>

    @php $machineTotal = 0; @endphp
    <div id="machine" class="tabcontent">
        <p class="text-danger my-2 text-center">** ယခုလက်ရှိ အဆိုပြုချက်ပါ စက်ပစ္စည်းစာရင်းအား ထည့်သွင်းရပါမည်။</p>
        <label style="font-weight: bold;">စက်ပစ္စည်းနှင့် စက်ကိရိယာများ၏ အသေးစိတ်စာရင်း</label><br>
        <label class="text-secondary">ပြည်ပဝယ်ယူမှု</label><br>
        <label class="text-secondary">အခွန်ကင်းလွတ်ခွင့် သက်သာခွင့်ဖြင့် တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့်
            စက်ကိရိယာများစာရင်း</label><br>
        <table class="table table-bordered hover cell-border data-table text-center" id="myTable1" width="100%">
            <thead style="vertical-align:middle; text-align:center;">
                <tr>
                    <th>#</th>
                    <th>ပစ္စည်းအမည် <br> HS ကုတ်နံပါတ်</th>
                    <th> ရေတွက်ပုံ</th>
                    <th> အရေအတွက်</th>
                    <th> တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</th>
                    <th> စုစုပေါင်းတန်ဖိုး</th>
                    <th> တင်သွင်းသည့်နိုင်ငံ</th>
                    <th> စက်ပစ္စည်းအမျိုးအစား</th>
                    <th>တင်သွင်းပြီးအရေအတွက်</th>
                    <th> တင်သွင်းပြီးတန်ဖိုး</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach ($machineTaxExempts as $val)
                    {{-- {{ dd($val->machine_type?->name)}} --}}
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $val->Description }}</td>
                        {{-- <td>{{$val->Description}} <br> {{$val->sec_hs_code?->code}}</td> --}}
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->Qty }}</td>
                        <td>{{ $val->UnitPrice }} $</td>
                        <td>{{ $val->TotalPrice }} $</td>
                        {{-- <td>{{$val->country?->CountryName}}</td> --}}
                        {{-- <td>{{$val->machine_type?->name}}</td> --}}
                        <td>{{ $val->ImportQty }}</td>
                        <td>{{ $val->ImportAmount }} $</td>
                    </tr>
                    @php	$machineTotal += $val->TotalPrice; @endphp
                @endforeach
            </tbody>

        </table>
        <br>
        <label class="text-secondary">ပြည်ပဝယ်ယူမှု</label><br>
        <label class="text-secondary">အခွန်ပေးဆောင်၍ တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့် စက်ကိရိယာများစာရင်း </label><br>

        <table class="table table-bordered hover cell-border data-table text-center" id="myTable2" width="100%">
            <thead style="vertical-align:middle; text-align:center;">
                <tr>
                    <th>#</th>
                    <th>ပစ္စည်းအမည်</th>
                    <th> ရေတွက်ပုံ</th>
                    <th> အရေအတွက်</th>
                    <th>တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</th>
                    <th>စုစုပေါင်းတန်ဖိုး</th>
                    <th> တင်သွင်းသည့်နိုင်ငံ</th>
                    <th> စက်ပစ္စည်းအမျိုးအစား</th>
                    <th> တင်သွင်းပြီးအရေအတွက်</th>
                    <th> တင်သွင်းပြီးတန်ဖိုး</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach ($machineTax as $val)
                    <tr>
                        <td>{{ $i++ }}</td>
                        {{-- <td>{{$val->Description}} <br> {{$val->sec_hs_code?->code}}</td> --}}
                        <td>{{ $val->Description }}</td>
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->Qty }}</td>
                        <td>{{ $val->UnitPrice }} $</td>
                        <td>{{ $val->TotalPrice }} $</td>
                        {{-- <td>{{$val->country?->CountryName}}</td> --}}
                        <td>{{ $val->machine_type?->name }}</td>
                        <td>{{ $val->ImportQty }}</td>
                        <td>{{ $val->ImportAmount }} $</td>
                    </tr>
                    @php $machineTotal += $val->TotalPrice; @endphp
                @endforeach
            </tbody>

        </table>
        <br>
        <label class="text-secondary"><span class="en">Local Purchase</span>ပြည်တွင်းဝယ်ယူမှု</span></label><br>
        <table class="table table-bordered hover cell-border data-table text-center" id="myTable3" width="100%">
            <thead style="vertical-align:middle; text-align:center;">
                <tr>
                    <th>#</th>
                    <th>ပစ္စည်းအမည်</th>
                    <th> ရေတွက်ပုံ</th>
                    <th> အရေအတွက်</th>
                    <th> တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</th>
                    <th> စုစုပေါင်းတန်ဖိုး</th>
                    <th>တင်သွင်းသည့်နိုင်ငံ</th>
                    <th> စက်ပစ္စည်းအမျိုးအစား</th>
                    <th> တင်သွင်းပြီးအရေအတွက်</th>
                    <th> တင်သွင်းပြီးတန်ဖိုး</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach ($localMachines as $val)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $val->Description }}</td>
                        {{-- <td>{{$val->Description}} <br> {{$val->sec_hs_code?->code}}</td> --}}
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->Qty }}</td>
                        <td>{{ $val->UnitPrice }} $</td>
                        <td>{{ $val->TotalPrice }} $</td>
                        {{-- <td>{{$val->country?->CountryName}}</td> --}}
                        <td>{{ $val->machine_type?->name }}</td>
                        <td>{{ $val->ImportQty }}</td>
                        <td>{{ $val->ImportAmount }} $</td>
                    </tr>
                    @php $machineTotal += $val->TotalPrice; @endphp
                @endforeach
            </tbody>

        </table>
        <br>
        <span class="badge bg-info p-2 my-3" style="font-size: 16px;">Total Value - {{ $machineTotal }} $</span>
    </div>
    {{-- Raw Proposal --}}
    @php $rawTotal = 0; @endphp
    <div id="raw" class="tabcontent">
        <p class="text-danger my-2 text-center">** ယခုလက်ရှိ အဆိုပြုချက်ပါ ကုန်ကြမ်းပစ္စည်းစာရင်းအား ထည့်သွင်းရပါမည်။</p>
        <label style="font-weight: bold;"><span class="en">Detail Value of Raw Materials</span>ကုန်ကြမ်းပစ္စည်းများ၏
            အသေးစိတ်စာရင်း</span></label><br>
        <label class="text-secondary"><span class="en">Foreign Purchase</span>ပြည်ပဝယ်ယူမှု</span></label><br>

        <table class="table table-bordered display hover cell-border data-table text-center" id="myRawTable1"
            width="100%">
            <thead style="vertical-align:middle; text-align:center;">
                <tr>
                    <th>#</th>
                    <th>ကုန်ကြမ်းအမည်/HSကုတ်</th>
                    <th> ရေတွက်ပုံ</th>
                    <th> အရေအတွက်</th>
                    <th> တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</th>
                    <th> စုစုပေါင်းတန်ဖိုး</th>
                    <th> တင်သွင်းသည့်နိုင်ငံ</th>
                    <th> အခွန်ကင်းလွတ် (သို့) အခွန်ပေးဆောင်</th>
                    <th>တင်သွင်းပြီးအရေအတွက်</th>
                    <th> တင်သွင်းပြီးတန်ဖိုး</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach ($foreignRaws as $val)
                    <tr>
                        <td>{{ $i++ }}</td>
                        {{-- <td>{{$val->Description}}</td> --}}
                        <td>{{ $val->Description }} <br> {{ $val->hs_code?->code }}</td>
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->Qty }}</td>
                        <td>{{ $val->UnitPrice }} $</td>
                        <td>{{ $val->TotalPrice }} $</td>
                        <td>CountryName</td>
                        <td>{{ $val->IsTaxExempted == 1 ? 'အခွန်ကင်းလွတ်' : 'အခွန်ပေးဆောင်' }}</td>
                        <td>{{ $val->ImportQty }}</td>
                        <td>{{ $val->ImportAmount }} $</td>
                    </tr>
                    @php $rawTotal += $val->TotalPrice; @endphp
                @endforeach
            </tbody>
        </table>

        <br>
        <label class="text-secondary">ပြည်တွင်းဝယ်ယူမှု</label><br>
        <table class="table table-bordered display hover cell-border data-table text-center" id="myRawTable2"
            width="100%">
            <thead style="vertical-align:middle; text-align:center;">
                <tr>
                    <th>#</th>
                    <th>ကုန်ကြမ်းအမည်/HSကုတ်</th>
                    <th> ရေတွက်ပုံ</th>
                    <th> အရေအတွက်</th>
                    <th> တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</th>
                    <th> စုစုပေါင်းတန်ဖိုး</th>
                    <th> တင်သွင်းသည့်နိုင်ငံ</th>
                    <th> တင်သွင်းပြီးအရေအတွက်</th>
                    <th> တင်သွင်းပြီးတန်ဖိုး</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach ($localRaws as $val)
                    <tr>
                        <td>{{ $i++ }}</td>
                        {{-- <td>{{$val->Description}} <br> {{$val->sec_hs_code?->code}}</td> --}}
                        <td>{{ $val->Description }}</td>
                        <td>{{ $val->Unit }}</td>
                        <td>{{ $val->Qty }}</td>
                        <td>{{ $val->UnitPrice }} $</td>
                        <td>{{ $val->TotalPrice }} $</td>
                        <td>{{$val->country?->CountryName}}</td>
                        <td>{{ $val->ImportQty }}</td>
                        <td>{{ $val->ImportAmount }} $</td>
                    </tr>
                    @php $rawTotal += $val->TotalPrice; @endphp
                @endforeach
            </tbody>
        </table>

        <br>
        <span class="badge bg-info p-2 my-3" style="font-size: 16px;">Total Value - {{ $rawTotal }} $</span>
    </div>

    <div class="mt-3 d-flex justify-content-left ms-4 mb-4">
        <button class="bg-success  btn btn-green button @if (Auth::user()->sections->isEmpty()) d-none @endif"
            type="button" style="margin-right: 10px;" data-bs-toggle="modal"
            data-bs-target="#submitModal">Submit</button>
        <a class="btn btn-success @if (!Auth::user()->sections->isEmpty()) d-none @endif"
            href="{{ route('companyProfileApprove', $profile->id) }}" style="margin-right: 10px;"
            onclick="return confirm('Are you sure you want to approve ?')">Approve</a>
        <a class="btn btn-warning @if (!Auth::user()->sections->isEmpty()) d-none @endif" href=""
            style="margin-right: 10px;" data-bs-toggle="modal" data-bs-target="#sendbackModal">Send Back</a>
        <a class=" btn btn-outline-danger " href="{{ url()->previous() }}">Back</a>
    </div>
    </div>
    </form>
    </div>
    <div class=" mb-5 bordercontent tabcontentHead" id="remark">
        <h3 class="text-center mt-4 ">
            @if (Auth::user()->sections->isEmpty()) Remarks
            @else
                Remark History @endif
            </span>
        </h3>
        <div class="container">
            <div class="container mb-5">
                @if (Auth::user()->sections->isEmpty())
                    <!-- dd($profile->profile_remark); -->
                    @foreach ($profile->profile_remark as $result)
                        <hr>
                        <div class="row">
                            <div class="col-md-3">
                                <label>Case Officer Name:</label>
                            </div>
                            <div class="col-md-6">
                                {{ $result->caseOfficer_name?->UserName }}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label>Section :</label>
                            </div>
                            <div class="col-md-6">

                                <span
                                    class="badge @if ($result->submitted_section_id == 2) bg-light text-dark
											@elseif($result->submitted_section_id == 3) bg-primary
											@elseif($result->submitted_section_id == 4) bg-info text-dark
											@else bg-secondary text-light @endif  ">
                                    {{ $result->section?->SectionName }}
                                </span>

                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label>Status:</label>
                            </div>
                            <div class="col-md-6">
                                @if ($result->status == 1)
                                    <span class="badge bg-success">Approve</span>
                                @else
                                    <span class="badge bg-danger">Reject</span>
                                @endif
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label>Remark Comment:</label>
                            </div>
                            <div class="col-md-6">
                                {{ $result->remark }}
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-10">
                                <small style="color: blue;">Submitted Date :
                                    {{ Carbon\Carbon::parse($result->created_at)->format('d M Y H:i:s') }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    @foreach ($profile->profile_remark_history as $result)
                        <hr>
                        <div class="row">
                            <div class="col-md-3">
                                <label>Case Officer Name:</label>
                            </div>
                            <div class="col-md-6">
                                {{ $result->caseOfficer_name?->UserName }}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label>Section :</label>
                            </div>
                            <div class="col-md-6">

                                <span
                                    class="badge @if ($result->submitted_section_id == 2) bg-light text-dark
											@elseif($result->submitted_section_id == 3) bg-primary
											@elseif($result->submitted_section_id == 4) bg-info text-dark
											@else bg-secondary text-dark @endif  ">
                                    {{ $result->section?->SectionName }}
                                </span>

                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label>Status:</label>
                            </div>
                            <div class="col-md-6">
                                @if ($result->status == 1)
                                    <span class="badge bg-success">Approve</span>
                                @else
                                    <span class="badge bg-primary ">Reject</span>
                                @endif
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label>Remark Comment:</label>
                            </div>
                            <div class="col-md-6">
                                {{ $result->remark }}
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-10">
                                <small style="color: blue;">Submitted Date :
                                    {{ Carbon\Carbon::parse($result->created_at)->format('d M Y H:i:s') }}</small>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    {{-- form end --}}
    </div>

    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="submitModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> အချက်အလက်များဖြည့်သွင်းပါ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('profileRemarkStore') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body ">
                        <input type="text" hidden value="{{ $profile->id }}" name="profileId">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="confirm" id="inlineRadio1"
                                value="1" checked>
                            <label class="form-check-label" for="inlineRadio1">Approve</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="confirm" id="inlineRadio2"
                                value="0">
                            <label class="form-check-label" for="inlineRadio2">Reject</label>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label>မှတ်ချက်</label>
                                <br />
                                <textarea class="form-control mt-2" name="remark" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...."
                                    required></textarea>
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
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendbackModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> မှတ်ချက်ရေးသွင်းရန်</h5>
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
                                    required></textarea>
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

    {{-- share holder information show --}}
   <div id="shareholderDetail" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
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
                                <label><span class="mm">အရေအတွက်</span><span class="en">Number of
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
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="ProductModal" tabindex="-1" role="dialog" aria-labelledby="ProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 class="modal-title-product" id="exampleModalLabel">
                        <i class="fa fa-user-o" aria-hidden="true"></i>ထုတ်ကုန်ပစ္စည်းစာရင်းThe specific product(s) of
                        the investment </span>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <input type="hidden" name="id" id="product_id">
                    <ul id="errorProduct">

                    </ul>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="en">Product Name</span> ထုတ်ကုန်ပစ္စည်း </span>
                            </label>
                            <input type="text" class="form-control Pdescription" name="Pdescription" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-12 " style="padding:0px;">HS ကုတ်နံပါတ်HS Code
                                </span></label>
                            <select class="form-control PhsCode_id" name="PhsCode_id" required autocomplete="off">
                                <option value="">Select</option>

                                <option>1</option>

                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel">
                                ယူနစ် </span>
                            </label>
                            <input type="text" class="form-control PUnit" name="PUnit" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 " style="padding:0px;">ဈေးနှုန်းUnit Price</span></label>
                            <input type="number" class="form-control PunitPrice" name="PunitPrice" required
                                min="0" step="any">
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6 " style="padding:0px;">အရေအတွက်Qty</span></label>
                            <input type="number" class="form-control Pqty" name="Pqty" required min="0"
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
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
    <br>


    <script>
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
            $('#inv_individual').show(800);
            $('#inv_company').hide(1000);
            $('#inv_government').hide(1000);
        } else if (investor_type == 2) {
            console.log("com")
            $('#inv_company').show(800);
            $('#inv_individual').hide(1000);
            $('#inv_government').hide(1000);
        } else if (investor_type == 3) {
            console.log("gov")
            $('#inv_government').show(800);
            $('#inv_individual').hide(1000);
            $('#inv_company').hide(1000);
        } else {
            $('#inv_government').hide(1000);
            $('#inv_individual').hide(1000);
            $('#inv_company').hide(1000);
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
                $('#inv_individual').show(800);
                $('#inv_company').hide(1000);
                $('#inv_government').hide(1000);
            } else if (inv_type == 2) {
                console.log("com")
                $('#inv_company').show(800);
                $('#inv_individual').hide(1000);
                $('#inv_government').hide(1000);
            } else if (inv_type == 3) {
                console.log("gov")
                $('#inv_government').show(800);
                $('#inv_individual').hide(1000);
                $('#inv_company').hide(1000);
            } else {
                $('#inv_government').hide(1000);
                $('#inv_individual').hide(1000);
                $('#inv_company').hide(1000);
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
                $(".foreignInvestor").show(1000);
                $(".localInvestor").hide(1000);
            } else {
                $('.localInvestor').removeClass('d-none');
                $(".foreignInvestor").hide(1000);
                $(".localInvestor").show(1000);
            }
        });


        /**
         * Choose Parent Organization (radio)
         */
        $("input[name='parentRadio']").click(function() {
            if ($("#parentYes").is(":checked")) {
                $(".parentInfo").removeClass('d-none');
                $(".parentInfo").show(1000);
                $('.parentCom').show(800);
                $('.parentGov').hide(1000);
                $(".parentTypeSelect").find("select").val("Company");
                $('.parent_company_country ').val(null).trigger('change');

            } else {
                $(".parentInfo").hide(1000);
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
            $('.parentCom').show(800);
            $('.parentGov').hide(1000);
        } else if (parent_type == 'Government') {
            $('.parentGov').show(800);
            $('.parentCom').hide(1000);
        }
        $('.parentType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Company') {
                $('.parentCom').show(800);
                $(".parentGov").hide(1000);
                $('.parentGov').find("input").val("");
                $('.parentGov').find("textarea").val("");
            } else if (select == 'Government') {
                $('.parentGov').show(800);
                $('.parentCom').hide(1000);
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
                $(".ultimateInfo").show(1000);
                $('.ultimateCom').show(800);
                $('.ultimateGov').hide(1000);
                $(".ultimateTypeSelect").find("select").val("Company");
                $('.ultimate_company_country').val(null).trigger('change');

            } else {
                $(".ultimateInfo").hide(1000);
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
            $('.ultimateCom').show(800);
            $('.ultimateGov').hide(1000);
        } else if (ultimate_type == 'Government') {
            $('.ultimateGov').show(800);
            $('.ultimateCom').hide(1000);
        }
        $('.ultimateType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Company') {
                $('.ultimateCom').show(800);
                $(".ultimateGov").hide(1000);
                $('.ultimateGov').find("input").val("");
                $('.ultimateGov').find("textarea").val("");
            } else if (select == 'Government') {
                $('.ultimateGov').show(800);
                $('.ultimateCom').hide(1000);
                $('.ultimateCom').find("input").val("");
                $('.ultimateCom').find("textarea").val("");
                $('.ultimate_company_country').val(null).trigger('change');
            }
        });
    </script>

    <script type="text/javascript">
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        function openCityTag(evt, cityNameHead) {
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
        // Machine Route
        var addMachine = "{{ URL::route('proposal.addMachine') }}";
        var editMachine = "{{ URL::route('proposal.editMachine') }}";
        var updateMachine = "{{ URL::route('proposal.updateMachine') }}";
        var deleteProposalMachine = "{{ URL::route('proposal.deleteProposalMachine') }}";

        var fetchMachine = "{{ URL::route('proposal.fetchMachine') }}";

        // Raw Route
        var addRaw = "{{ URL::route('proposal.addRaw') }}";
        var editRaw = "{{ URL::route('proposal.editRaw') }}";
        var updateRaw = "{{ URL::route('proposal.updateRaw') }}";
        var deleteProposalRaw = "{{ URL::route('proposal.deleteProposalRaw') }}";

        var fetchRaw = "{{ URL::route('proposal.fetchRaw') }}";

        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";

        // Product Route
        var addProduct = "{{ URL::route('proposal.addProduct') }}";
        var editProposalProduct = "{{ URL::route('editProposalProduct') }}";
        var updateProduct = "{{ URL::route('updateProposalProduct') }}";
        var deleteProposalProduct = "{{ URL::route('proposal.deleteProduct') }}";
        var fetchProduct = "{{ URL::route('proposal.fetchProduct') }}";

        var addReinvest = "{{ URL::route('proposal.addReinvest') }}";
        var deleteReinvest = "{{ URL::route('proposal.deleteReinvest') }}";
        var fetchReinvest = "{{ URL::route('proposal.fetchReinvest') }}";

        var addInvPeriod = "{{ URL::route('addInvPeriod') }}";
        var deleteInvPeriod = "{{ URL::route('deleteInvPeriod') }}";
        var fetchInvPeriod = "{{ URL::route('fetchInvPeriod') }}";
    </script>
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
        var jointComAdd = "{{ route('addJointCompany') }}";
        var jointComGet = "{{ route('getJointCompany') }}";
        var jointComDel = "{{ route('deleteJointCompany') }}";
        var affiliateComAdd = "{{ route('addAffiliateCompany') }}";
        var affiliateComGet = "{{ route('getAffiliateCompany') }}";
        var affiliateComDel = "{{ route('deleteAffiliateCom') }}";

        var empAdd = "{{ URL::route('employee.add') }}";
        var empGet = "{{ URL::route('employee.get') }}";
        var empDel = "{{ URL::route('employee.delete') }}";

        var directorAdd = "{{ URL::route('addDirector') }}";
        var directorGet = "{{ URL::route('getDirector') }}";
        var directorDelete = "{{ URL::route('deleteDirector') }}";

        var shareholderAdd = "{{ URL::route('addShareholder') }}";
        var shareholderGet = "{{ URL::route('getShareholder') }}";
        var shareholderDel = "{{ URL::route('deleteShareholder') }}";
        var shareholderDetail = "{{ URL::route('detailShareholder') }}";
        var buildingInfoAdd = "{{ URL::route('addBuildingInfo') }}";
        var buildingInfoGet = "{{ URL::route('getBuildingInfo') }}";
        var buildingInfoDel = "{{ URL::route('deleteBuildingInfo') }}";

        var loanInfoAdd = "{{ URL::route('addLoanInfo') }}";
        var loanInfoGet = "{{ URL::route('getLoanInfo') }}";
        var loanInfoDel = "{{ URL::route('deleteLoanInfo') }}";

        var addForeignCapitalBrought = "{{ URL::route('addForeignCapitalBrought') }}";
        var getForeignCapitalBrought = "{{ URL::route('getForeignCapitalBrought') }}";
        var delForeignCapitalBrought = "{{ URL::route('delForeignCapitalBrought') }}";

        var exportCountryAdd = "{{ URL::route('addExportCountry') }}";
        var exportCountryGet = "{{ URL::route('getExportCountry') }}";
        var exportCountryDel = "{{ URL::route('deleteExportCountry') }}";

        var capitalInfoAdd = "{{ URL::route('addCapitalInfo') }}";
        var capitalInfoGet = "{{ URL::route('getCapitalInfo') }}";
        var capitalInfoDel = "{{ URL::route('deleteCapitalInfo') }}";

        var fetchBusinessZone = "{{ URL::route('fetchBusinessZone') }}";
        var fetchBusinessSector = "{{ URL::route('fetchbusinessSector') }}";

        var addLandInfo = "{{ URL::route('addLandInfo') }}";
        var fetchLandInfo = "{{ URL::route('fetchLandInfo') }}";
        var viewLandInfo = "{{ URL::route('viewLandInfo') }}";
        var deleteLandInfo = "{{ URL::route('deleteLandInfo') }}";

        var addConstructionInfo = "{{ URL::route('addConstructionInfo') }}";
        var fetchConstructionInfo = "{{ URL::route('fetchConstructionInfo') }}";
        var deleteConstructionInfo = "{{ URL::route('deleteConstructionInfo') }}";

        //appointed employee
        var addAppointedEmployee = "{{ URL::route('addAppointedEmployee') }}";
        var getAppointedEmployee = "{{ URL::route('getAppointedEmployee') }}";
        var deleteAppointedEmployee = "{{ URL::route('deleteAppointedEmployee') }}";
        var getIndividualEmployee = "{{ URL::route('getIndividualEmployee') }}";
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
    <script src="{{ asset('js/customJSFiles/proposal/employee.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/exportCountry.js') }}"></script>

    <script src="{{ asset('js/customJSFiles/profile/AppointedList.js') }}"></script>

    <script src="{{ asset('js/customJSFiles/profile/constructionPeriod.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/jointVenture.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/director.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/affiliateCompany.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/capitalTransferInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/shareholder_show.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/loanInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/businessInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/land.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/landRightAndArea.js') }}"></script>
    <script src="{{ url('js/customJSFiles/proposal/item/proposalMachine.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/ProposalProduct.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/InvPeriod.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/foreignCapitalBrought.js') }}"></script>


    <!-- Data Tables -->
    <script src="{{ asset('js/customJSFiles/proposal/item/ForeignProposalProduct.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/LocalProposalProduct.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/ForeignService.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/LocalService.js') }}"></script>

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
                    $(".governmentInfo").show(1000);
                } else {
                    $(".governmentInfo").hide(1000);
                    $(".governmentInfo").find("input").val("");
                }
            });

            $("input[name='loanRadio']").click(function() {
                if ($("#loanYes").is(":checked")) {
                    $(".loanAttach").show(1000);
                } else {
                    $(".loanAttach").hide(1000);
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
                $('#landTable').hide(200);
                $('#permitLandDiv').hide(200);
                $('#landDiv').show(600);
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
                $('#landDiv').hide(300);
                $('#landTable').show(600);
                $('#permitLandDiv').show(600);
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
            $('input[name="checkZone"]').click(function() {
                if ($('#zoneYes').is(":checked")) {
                    $('#zoneDiv').removeClass('d-none');
                } else {
                    $('#zoneDiv').addClass('d-none');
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
                        url: fetchBusinessZone,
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
                        url: fetchBusinessSector,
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
            $(".loanAttach").hide();
            $('.landCompany').hide();
            $('.landGov').hide();
            $('.landContact').show();
            $('.shareHolderType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Individual') {
                    $("#shareGovName,#shareComName,#shareGov,#shareComRegNo").addClass('d-none');
                    $('#shareGovName,#shareComName,#shareComRegNo').find("input").val("");
                    $('#shareComRegNo').find("select").val("");
                    $('#shareGov').find("textarea").val("");
                    $("#shareIndividual,#individualName").removeClass('d-none');
                } else if (select == 'Company') {
                    $("#shareIndividual,#individualName,#shareGovName,#shareGov").addClass('d-none');
                    $('#shareIndividual,#shareGovName,#individualName').find("input").val("");
                    $('#shareIndividual').find("select").val("");
                    $('#shareGov').find("textarea").val("");
                    $("#shareComName,#shareComRegNo").removeClass('d-none');
                } else {
                    $("#shareComName,#shareComRegNo,#shareIndividual,#individualName").addClass('d-none');
                    $('#shareIndividual').find("select").val("");
                    $("#shareGovName,#shareGov").removeClass('d-none');
                    $('#shareIndividual,#shareComName,#individualName,shareComRegNo').find("input").val("");
                    $('#shareComRegNo').find("select").val("");
                }

            });
            //land data
            $('.landOwnerType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == '1') {
                    $('.landCompany').hide();
                    $('.landCompany').find("input").val("");
                    $('.landGov').hide();
                    $('.landGov').find("input").val("");
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').show();
                } else if (select == '2') {
                    $('.landCompany').show();
                    $('.landGov').hide();
                    $('.landGov').find("input").val("");
                    $('.landIndividaul').find("input").val("");
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').hide();
                } else {
                    $('.landCompany').hide();
                    $('.landCompany').find("input").val("");
                    $('.landGov').show();
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').hide();
                    $('.landIndividaul').find("input").val("");
                }
            });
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
            let investmentFormValueO = $('#investmentForm').val()
            console.log(investmentFormValueO);
            if (investmentFormValueO == 8 || investmentFormValueO == 7) {
                $("#RomcDiv").show(500);
                $("#RofiDiv").show(500);
            } else {
                $("#RomcDiv").hide(500);
                $("#RofiDiv").hide(500);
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

            $('#investmentForm').on('change', function() {
                let investmentFormValue = $('#investmentForm').val()
                if (investmentFormValue == 4) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 6) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 'null') {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 7) {
                    $("#RomcDiv").show(500);
                    $("#RofiDiv").show(500);
                }
                if (investmentFormValue == 8) {
                    $("#RomcDiv").show(500);
                    $("#RofiDiv").show(500);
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
    <script></script>
@endsection
