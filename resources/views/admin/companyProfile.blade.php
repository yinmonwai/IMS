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
        .tab button:hover {
            background-color: #7a7acf;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            background-color: #524bef;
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
                onclick="openCityTag(event, 'remark')"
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
                            <label>စီးပွားဖြစ်စတင်သည့်ရက်စွဲ</label>
                            <input type="date" class="form-control" value="{{ $profile->CommercialDate }}"
                                name="comCommercialdate"disabled>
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

                    <div id="profile" class="tabcontent" style="display: block;">
                        <div class="container">

                            <div class="mt-3">
                                <h5 class="">ရင်းနှီးမြှုပ်နှံသူ သတင်းအချက်အလက်</h5>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="investorRadio"
                                        id="investorLocal" value="1" checked
                                        @if ($profile->investorType == 'local') checked @endif disabled>
                                    <label class="form-check-label" for="inlineRadio1">မြန်မာနိုင်ငံသား </label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="investorRadio"
                                        id="investorForeign" value="0"
                                        @if ($profile->investorType == 'foreign') checked @endif disabled>
                                    <label class="form-check-label" for="inlineRadio2">နိုင်ငံခြားသား</label>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-6">
                                        <fieldset class="form-group">
                                            <label>ရင်းနှီးမြှုပ်နံသူအမည်</label>
                                            <input type="text" class="form-control" name="comInvestorName"
                                                value="{{ $profile->InvestorName }}" disabled>
                                        </fieldset>
                                    </div>

                                    <div class="col-6 ">
                                        <fieldset class="form-group ">
                                            <label>နိုင်ငံသား</label>
                                            <select name="investorNationality" class="form-control " disabled>
                                                <option value="">Select</option>
                                                @foreach ($nationality as $result)
                                                    <option value="{{ $result->id }}"
                                                        {{ $result->id == $profile->InvestorNationality_id ? 'selected' : '' }}>
                                                        {{ $result->NationalityName }}</option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>

                                    <div class="col-6 localInvestor mt-2 @if ($profile->investorType == 'foreign') d-none @endif">
                                        <fieldset class="form-group">
                                            <label>မှတ်ပုံတင်နံပတ်</label>
                                            <input type="text" class="form-control" name="localInvestorNRC"
                                                value="{{ $profile->NRC }}" disabled>
                                        </fieldset>
                                    </div>

                                    <div class="col-6 localInvestor mt-2  @if ($profile->investorType == 'foreign') d-none @endif">
                                        <fieldset class="form-group">
                                            <label>ဖုန်းနံပါတ်</label>
                                            <input type="text" class="form-control" name="phoneNoLocal"
                                                value="{{ $profile->phoneNo }}" disabled>
                                        </fieldset>
                                    </div>

                                </div>

                                <div class="foreignInvestor  @if ($profile->investorType == 'local' || $profile->investorType == null) d-none @endif">

                                    <div class="row ">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>ပါ့စပိုစ်နံပတ်</label>
                                                <input type="text" class="form-control" name="investorPassport"
                                                    value="{{ $profile->InvestorPassport }}" disabled>
                                            </fieldset>
                                        </div>

                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>ဖုန်းနံပါတ်</label>
                                                <input type="text" class="form-control" name="phoneNoForeign"
                                                    value="{{ $profile->phoneNo }}" disabled>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label>ပြည်ပလိပ်စာ </label>
                                            <br />
                                            <textarea class="form-control" name="comIncorporateAddress" disabled>{{ $profile->ForeignAddress }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">

                                <div class="col-12 mt-3">
                                    <fieldset class="form-group">
                                        <label>ပြည်တွင်းလိပ်စာ</label>
                                        <br />
                                        <textarea class="form-control" name="comLocalAddress" disabled>{{ $profile->LocalAddress }}</textarea>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="mt-3">
                                <h5>ပင်မအဖွဲ့အစည်း</h5>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="parentRadio" id="parentYes"
                                        value="1" disabled
                                        {{ $profile->ParentOrganizationType != 0 || $profile->ParentOrganizationType == null ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inlineRadio1">Yes</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="parentRadio" id="parentNo"
                                        value="0" disabled
                                        {{ $profile->ParentOrganizationType == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inlineRadio2">No</label>
                                </div>

                                <div class="parentInfo {{ $profile->ParentOrganizationType == 0 ? 'd-none' : '' }}">

                                    <div class="row">

                                        <div class="col parentTypeSelect">
                                            <fieldset class="form-group">
                                                <label> အဖွဲ့အစည်း အမျိုးအစား </label>
                                                <select class="form-control parentType" name="parentType" disabled>
                                                    <option value="Company"
                                                        {{ $profile->ParentOrganizationType == 'Company' ? 'selected' : '' }}>
                                                        Company</option>
                                                    <option value="Government"
                                                        {{ $profile->ParentOrganizationType == 'Government' ? 'selected' : '' }}>
                                                        Govermment</option>
                                                </select>

                                            </fieldset>
                                        </div>

                                        <div
                                            class="col parentCom {{ $profile->ParentOrganizationType == 'Government' ? 'd-none' : '' }}">
                                            <fieldset class="form-group">
                                                <label>ကုမ္ပဏီအမည်</label>
                                                <input type="text" class="form-control" name="parentCompanyName"
                                                    value="{{ $profile->ParentCompanyName }}" disabled>
                                            </fieldset>
                                        </div>

                                        <div
                                            class="col parentGov {{ $profile->ParentOrganizationType == 'Company' || $profile->ParentOrganizationType == null || $profile->ParentOrganizationType == 0 ? 'd-none' : '' }}">
                                            <fieldset class="form-group">
                                                <label>အစိုးရဌာနအမည်</label>
                                                <input type="text" class="form-control parentGovName"
                                                    name="parentGovName" value="{{ $profile->ParentGovName }}" disabled>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div
                                        class="row mt-3 parentCom  {{ $profile->ParentOrganizationType == 'Government' ? 'd-none' : '' }}">
                                        <div class="col">
                                            <fieldset class="form-group">
                                                <label>မှတ်ပုံတင်လက်မှတ်အမှတ်</label>
                                                <input type="text" class="form-control" name="ParentRegistrationNo"
                                                    value="{{ $profile->ParentRegistrationNo }}" disabled>
                                            </fieldset>
                                        </div>
                                        <div class="col">
                                            <fieldset class="form-group">
                                                <label>ဖွဲ့စည်းရာအရပ်</label>
                                                <select name="parentCountry" class="form-control parentCountry" disabled>
                                                    <option value="">Select</option>
                                                    @foreach ($countries as $result)
                                                        <option value="{{ $result->id }}"
                                                            {{ $result->id == $profile->parentEstablishCountry ? 'selected' : '' }}>
                                                            {{ $result->CountryName }}</option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div class="row ">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label class="">လိပ်စာ </label>
                                                <br />
                                                <textarea class="form-control" name="parentAddress" disabled>{{ $profile->parentAddress }}</textarea>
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
                                                                        <td>{{ $result->country->CountryName }}</td>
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
                                                                        {{ en2mmNumber($result->ConstructionDay) }}ရက်</td>
                                                                @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                                                    <td>{{ en2mmNumber($result->ConstructionYear) }}နှစ်
                                                                        {{ en2mmNumber($result->ConstructionMonth) }}လ
                                                                    </td>
                                                                @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                                                    <td>{{ en2mmNumber($result->InvYConstructionYear) }}နှစ်
                                                                        {{ en2mmNumber($result->ConstructionDay) }}ရက်</td>
                                                                @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                                                    <td> {{ en2mmNumber($result->ConstructionYear) }}လ
                                                                        {{ en2mmNumber($result->ConstructionDay) }}ရက်</td>
                                                                @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                                                    <td>{{ en2mmNumber($result->ConstructionYear) }}နှစ်
                                                                    </td>
                                                                @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                                                    <td>{{ en2mmNumber($result->ConstructionYear) }}လ </td>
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
                                                                စုစုပေါင်းတန်ဖိုး(အမေရိကန်ဒေါ်လာ)
                                                            </th>
                                                            <th>
                                                                စုစုပေါင်းတန်ဖိုး(ကျပ်)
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
                                                                <td>{{ $result->rateMMK }}</td>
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
                            <h3 class="text-center ">ငွေကြေးဆိုင်ရာအချက်အလက်</h3>

                            <div class="row mt-3">
                                <h5> <span class="mm">ခွင့်ပြုမိန့်ပါငွေသားရင်းနှီးမြှုပ်နှံမှု</span> <span
                                        class="eng">Capital Contribution</span> </h5>
                                <div class="col-4 ">
                                    <fieldset class="form-group">
                                        <label><span class="mm">ခွင့်ပြုမိန့်ပါရင်းနှီးမြှုပ်နှံမှုပမာဏ(ဒေါ်လာသန်း)
                                            </span><span class="eng">Total Approved Investment Amount <br> (USD in
                                                million)</span>
                                        </label>
                                        <input type="number" class="form-control mt-2" id="contributionUSD"
                                            min="0" name="contributionUSD"
                                            value="{{ $profile->capital->ApproveInvestAmountUSD }}" disabled>
                                    </fieldset>
                                </div>
                                <div class="col-4 ">
                                    <fieldset class="form-group">
                                        <label><span class="mm">ခွင့်ပြုမိန့်ပါရင်းနှီးမြှုပ်နှံမှုပမာဏ (ကျပ်သန်း)
                                            </span><span class="eng">Total Approved Investment Amount <br>(MMK in
                                                million)</span>
                                        </label>
                                        <input type="number" class="form-control mt-2" id="contributionMMK"
                                            min="0" name="contributionMMK"
                                            value="{{ $profile->capital->ApproveInvestAmountMMK }}" disabled>
                                    </fieldset>
                                </div>
                                <div class="col-4 ">
                                    <fieldset class="form-group">
                                        <label><span class="mm">နိုင်ငံခြားမတည်ငွေရင်းပမာဏ (ဒေါ်လာသန်း)
                                            </span><span class="eng">Foreign Capital Amount <br>(USD in million)</span>
                                        </label>
                                        <input type="number" class="form-control mt-2" id="" min="0"
                                            name="ForeignCapitalAmount"
                                            value="{{ $profile->capital->ForeignCapitalAmount }}" disabled>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-6 ">
                                    <fieldset class="form-group">
                                        <label><span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ
                                            </span><span class="eng">Total Investment Amount</span>
                                        </label>

                                        <input type="number" class="form-control mt-2" min="0"
                                            name="approveAmount" value="{{ $profile->capital->TotalApproveAmount }}"
                                            disabled>
                                    </fieldset>
                                </div>
                                <div class="col-6">
                                    <label><span class="mm">ငွေကြေးပုံစံ
                                        </span><span class="eng">Currency</span>
                                    </label>

                                    <select class="form-control mt-2 capitalCurrency" name="currencyCapital" disabled>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ $profile->capital->currency_id == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h6> <b> <span class="mm">မတည်ငွေရင်းထည့်ဝင်မှုအသေးစိတ်ဇယား </span> <span
                                                class="eng">Detail list of Capital to be contributed (Cash) </span> </b>
                                    </h6>
                                    <table class="table table-bordered text-center mt-3">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" style="width: 20%">

                                                </th>
                                                <th rowspan="1" colspan="1" style="width: 40%">
                                                    <span class="mm">ပြည်တွင်း ငွေကြေးထည့်ဝင်မှု</span> <span
                                                        class="eng">Local Capital </span>
                                                </th>
                                                <th rowspan="1" colspan="1" style="width: 40%">
                                                    <span class="mm">ပြည်ပ ငွေကြေးထည့်ဝင်မှု</span> <span
                                                        class="eng">Foreign Capital</span>
                                                </th>

                                            </tr>
                                            <tr>
                                                <th colspan="1">
                                                    <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span
                                                        class="eng">Amount (In Millions)</span>
                                                </th>
                                                <th colspan="1">
                                                    <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span
                                                        class="eng">Amount (In Millions)</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td> <span class="mm">ငွေသား </span> <span class="eng">Cash</span>
                                                </td>
                                                <td class="d-flex">
                                                    <input type="number" name="cashLocal" class="form-control me-2"
                                                        step="any" min="0"
                                                        value="{{ $profile->capital->cashLocal }}" disabled>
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
                                                            value="{{ $profile->capital->cashForeign }}" disabled>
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
                                                <td> <span class="mm">ချေးငွေ</span> <span class="eng">Loan</span>
                                                </td>
                                                <td class="d-flex">
                                                    <input type="number" name="loanLocal" class="form-control me-2"
                                                        step="any" min="0"
                                                        value="{{ $profile->capital->loanLocal }}" disabled>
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
                                                            value="{{ $profile->capital->loanForeign }}" disabled>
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
                                                <th style="width: 20%">
                                                    <span class="mm">အမျိုးအစား</span> <span
                                                        class="eng">Categories</span>
                                                </th>
                                                <th style="width: 25%">
                                                    <span class="mm">မြန်မာကျပ်ငွေပမာဏ(ကျပ်သန်း) </span> <span
                                                        class="eng">Total Amount in Myanmar Kyat</span>
                                                </th>
                                                <th style="width: 25%">
                                                    <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ(ဒေါ်လာသန်း)</span> <span
                                                        class="eng">Total USD Amount</span>
                                                </th>
                                                <th style="width: 25%">
                                                    <span class="mm">စုစုပေါင်းပမာဏ</span> <span class="eng">Total
                                                        Amount</span>
                                                </th>
                                                <th style="width: 5%">
                                                    <span class="mm">ငွေကြေးပုံစံ</span> <span
                                                        class="eng">Currency</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td> ငွေသား </td>
                                                <td>{{ $profile->capital->cashMMK }}</td>
                                                <td>{{ $profile->capital->cashUSD }}</td>
                                                <td>{{ $profile->capital->cashTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</td>
                                                <td>{{ $profile->capital->machineMMK }}</td>
                                                <td>{{ $profile->capital->machineUSD }}</td>
                                                <td>{{ $profile->capital->machineTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> ကုန်ကြမ်းပစ္စည်းများ</td>
                                                <td>{{ $profile->capital->rawMMK }}</td>
                                                <td>{{ $profile->capital->rawUSD }}</td>
                                                <td>{{ $profile->capital->rawTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> ဆောက်လုပ်ရေးသုံးပစ္စည်းများ </td>
                                                <td>{{ $profile->capital->constructionMMK }}</td>
                                                <td>{{ $profile->capital->constructionUSD }}</td>
                                                <td>{{ $profile->capital->constructionTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> စက်တပ်ယာဉ်များ </td>
                                                <td>{{ $profile->capital->vehicleMMK }}</td>
                                                <td>{{ $profile->capital->vehicleUSD }}</td>
                                                <td>{{ $profile->capital->vehicleTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</td>
                                                <td>{{ $profile->capital->buildingMMK }}</td>
                                                <td>{{ $profile->capital->buildingUSD }}</td>
                                                <td>{{ $profile->capital->buildingTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ </td>
                                                <td>{{ $profile->capital->furnitureMMK }}</td>
                                                <td>{{ $profile->capital->furnitureUSD }}</td>
                                                <td>{{ $profile->capital->furnitureTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                                    မူပိုင်ခွင့်
                                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ </td>
                                                <td>{{ $profile->capital->intellectualUSD }}</td>
                                                <td>{{ $profile->capital->intellectualMMK }}</td>
                                                <td>{{ $profile->capital->intellectualTotal }}</td>
                                                <td>
                                                    @if ($profile->capital->currency_id == 1)
                                                        USD
                                                    @else
                                                        MMK
                                                    @endif
                                                </td>
                                            </tr>
                                            @if ($profile->other_capital != null)
                                                @foreach ($profile->other_capital as $result)
                                                    <tr>
                                                        <td>{{ $result->description }} </td>
                                                        <td>{{ $result->otherMMK }}</td>
                                                        <td>{{ $result->otherUSD }}</td>
                                                        <td>
                                                            {{ $result->otherTotal }}
                                                        </td>
                                                        <td>
                                                            @if ($profile->capital->currency_id == 1)
                                                                USD
                                                            @else
                                                                MMK
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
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
                                                                <td>{{ $result->loan_type->name }}</td>
                                                                <td>{{ $result->LoanInfo }}</td>
                                                                <td>{{ $result->LoanOrganization }}</td>
                                                                <td>{{ $result->LoanAmount }}</td>
                                                                <td>{{ $result->interest }}</td>

                                                                <td>
                                                                    @if ($result->LoanAttah != null)
                                                                        <a href="{{ $result->LoanAttah }}"
                                                                            class="btn btn-info btn-info">View</a>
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

                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <b>ပေးပို့သူအချက်အလက်</b>
                                    <br>
                                    <div class="form-group mt-3">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered text-center">
                                                    <thead>
                                                        <tr>
                                                            <th class="sorting">
                                                                ပေးပို့သူအမျိုးအစား
                                                            </th>
                                                            <th class="sorting">
                                                                အမည်
                                                            </th>
                                                            <th class="sorting">
                                                                ပမာဏ(အမေရိကန်ဒေါ်လာ)
                                                            </th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($capitalTransfer as $result)
                                                            <tr>
                                                                <td>{{ $result->TransfereeType }}</td>
                                                                <td>{{ $result->TransfereeName }}</td>
                                                                <td>{{ $result->AmountUSD }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <p class="text-danger">တစ်နှစ်အတွင်းပြန်လည်ရင်းနှီးမြှုပ်နှံမှုများရှိပါသလား။</p>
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
                                            <th>အမြတ်ငွေရရှိခဲ့သည့် ဘဏ္ဍာနှစ်</th>
                                            <th>ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် ဘဏ္ဍာနှစ်</th>
                                            <th>ဘဏ္ဍာနှစ် (မှ-အထိ)</th>
                                            <th>ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် အမြတ်ငွေ</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reinvests as $val)
                                            <tr>
                                                <td>{{ $val->BudgetYear }}</td>
                                                <td>{{ $val->ReinvestBudgetYear }}</td>
                                                <td>{{ $val->FromDate }} - {{ $val->ToDate }}</td>
                                                <td>{{ $val->Profit }} $</td>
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
                            <table class="table table-bordered nowrap text-center" id="landTable"
                                style="width: 100%; overflow-x: scroll">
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
                                                <button class="btn btn-info btn-sm" type="button"
                                                    value="{{ $val->id }}" id="viewLandBtn"><i
                                                        class="fas fa-clipboard"></i></button>
                                            </td>
                                            <td>{{ Carbon\Carbon::parse($val->leaseStartDate)->format('d M Y') }}</td>
                                            <td>{{ Carbon\Carbon::parse($val->leaseEndDate)->format('d M Y') }}</td>
                                            <td>{{ $val->DetailAddress }}</td>
                                            <td>{{ $val->landAreaAcres }}</td>
                                            <td>{{ $val->leasePriceOneYear }}{{ $val->leasePriceOneMonth }}{{ $val->leasePriceOneYear ? 'per one year' : 'per one month' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="row p-3" id="permitLandDiv">
                                <label>Permit တွင်ဖြည့်စွက်မည့် မြေနေရာ အသေးစိတ် <small class="text-danger">**
                                        မြေကွက်တစ်ကွက်ထက်ပိုပါက မြေကွက်အမှတ်အား အစဉ်လိုက် ပေါင်းရေးပေးပါရန်
                                        **</small></label>
                                <textarea name="permitLand" class="form-control mt-1" disabled>{{ $profile->permit_land->LandName }}</textarea>
                                <small class="text-danger">ဥပမာ။ အမှတ် ၁၅၀၊ ၁၅၄၊ ၁၅၆ မြောင်းတကာစက်မှုဇုန်၊ မှော်ဘီမြို့နယ်၊
                                    ရန်ကုန်တိုင်းဒေသကြီး</small>
                            </div>

                            <div id="landDiv">
                                <div class="bg-green">
                                    <span class="p-3 text-white">ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသဆိုင်ရာ
                                        အသေးစိတ်အချက်အလက်</span>
                                    <button type="button" id="cancelBtn" class="btn p-3" style="margin-left: 52%;"><i
                                            class="fa fa-times"></i> </button>
                                </div>

                                <div class="p-4" style="border: 1px solid green;">
                                    <ul id="landError">

                                    </ul>

                                    <div class="row">
                                        <h5>မြေပိုင်ရှင်</h5>
                                        <div class="col-12">
                                            <fieldset class="form-group">
                                                <label>ပိုင်ရှင်အမျိုးအစား </label>
                                                <select class="form-control landOwnerType mt-2" name="landOwnerType"
                                                    @if ($profile->status == 2) disabled @endif id="landOwnerType"
                                                    disabled>
                                                    @foreach ($ownerTypes as $val)
                                                        <option value="{{ $val->id }}">{{ $val->name }}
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
                                                <input type="text" class="form-control mt-2" name="landIndName"
                                                    id="landIndName" disabled>
                                        </div>
                                    </div>

                                    <div class="row landCompany mt-3">
                                        <div class="col-6 ">
                                            <fieldset class="form-group">
                                                <label>ကုမ္ပဏီအမည်</label>
                                                <input type="text" class="form-control mt-2" name="landComName"
                                                    id="landComName" disabled>
                                            </fieldset>
                                        </div>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label>ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</label>
                                                <input type="text" class="form-control mt-2" name="landComReg"
                                                    id="landComReg" disabled>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div class="row landGov mt-3">
                                        <div class="col-12">
                                            <fieldset class="form-group">
                                                <label>အစိုးရဌာနအမည်</label>
                                                <input type="text" class="form-control mt-2" name="landGovName"
                                                    id="landGovName" disabled>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label>နေရပ်လိပ်စာအသေးစိတ် Detail Address</span></label>
                                                <br />
                                                <textarea class="form-control mt-2" name="landAddress" id="landIndAddress" disabled></textarea>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div class="row landContact mt-3">
                                        <h6><span class="mm ">မြေ/အဆောက်အအုံနှင့်စပ်လျဉ်း၍ ဆက်သွယ်ရမည့် ပုဂ္ဂိုလ်</h6>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label>အမည်</label>
                                                <input type="text" class="form-control mt-2" name="landContactName"
                                                    id="landContactName" disabled>
                                            </fieldset>
                                        </div>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label>ရာထူး</label>
                                                <input type="text" class="form-control mt-2"
                                                    name="landContactPosition" id="landContactPosition" disabled>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <fieldset class="form-group">
                                                <label>ဖုန်းနံပါတ်</label>
                                                <input type="text" class="form-control mt-2" name="landContactPhone"
                                                    id="landContactPhone" disabled>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <fieldset class="form-group">
                                                <label>အီးမေးလ်လိပ်စာ</label>
                                                <input type="text" class="form-control mt-2" name="landContactEmail"
                                                    id="landContactEmail" disabled>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <h5>မြေငှားသက်တမ်းကာလ</h5>
                                        <div class="col-4">
                                            <fieldset class="form-group">
                                                <label>မြေငှားသက်တမ်း(စတင်)</label>
                                                <input type="date" class="form-control mt-2" name="landRentFrom"
                                                    id="landRentFrom" disabled>
                                            </fieldset>
                                        </div>
                                        <div class="col-4">
                                            <fieldset class="form-group">
                                                <label>မြေငှားသက်တမ်း(ကုန်ဆုံး)</label>
                                                <input type="date" class="form-control mt-2" name="landRentTo"
                                                    id="landRentTo" disabled>
                                            </fieldset>
                                        </div>
                                        <div class="col-4">
                                            <fieldset class="form-group">
                                                <label>မြေငှားသက်တမ်းကာလ</label>
                                                <input type="text" class="form-control mt-2" name="leasePeriod"
                                                    id="leasePeriod" disabled>
                                            </fieldset>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <h5>တည်နေရာ</h5>

                                        <div class="col-3">
                                            <fieldset class="form-group">
                                                <label>ပြည်နယ်/ တိုင်းဒေသကြီး</label>
                                                <select name="landRegion" class="form-control abc" id="regionLandSelect"
                                                    data-val="1" disabled>
                                                    <option value="">Select</option>
                                                    @foreach ($region as $result)
                                                        <option value="{{ $result->id }}">{{ $result->RegionName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>

                                        <div class="col-3">
                                            <fieldset class="form-group">
                                                <label>ခရိုင်</label>
                                                <select disabled name="landDistrict" class="form-control"
                                                    id="districtLandSelect" disabled>
                                                    <option value="">Select</option>
                                                    @foreach ($district as $result)
                                                        <option value="{{ $result->id }}">{{ $result->DistrictName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>

                                        <div class="col-3">
                                            <fieldset class="form-group">
                                                <label>မြို့နယ်</label>
                                                <select disabled name="landTownship" class="form-control"
                                                    id="townshipLandSelect" disabled>
                                                    <option value="">Select</option>
                                                    @foreach ($township as $result)
                                                        <option value="{{ $result->id }}">{{ $result->TownshipName }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-3 ">
                                            <fieldset class="form-group">
                                                <label>ရပ်ကွက်</label>
                                                <input type="text" class="form-control mt-2" name="landWard"
                                                    id="landWard" disabled>
                                            </fieldset>
                                        </div>

                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label>လိပ်စာအသေးစိပ် </label> <b class="text-danger">*</b>
                                                <br />
                                                <textarea class="form-control" name="landAddress" id="landAddress" disabled></textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <h6 class="mt-3"><span class="mm ">တည်နေရာသည် သက်ဆိုင်ရာ ဇုန်အတွင်း ရှိ၊ မရှိ
                                            ဖော်ပြပါ။</span>
                                        <div class="row mt-1">
                                            <div class="col-6 mt-2 ">
                                                <fieldset class="form-group">
                                                    <label>ပြည်နယ်/ တိုင်းဒေသကြီး</label>
                                                    <select name="businessRegion" class="form-control mt-2 businessRegion"
                                                        disabled>
                                                        <option value="">Select</option>
                                                        @foreach ($region as $result)
                                                            <option value="{{ $result->id }}">
                                                                {{ $result->RegionName }}</option>
                                                        @endforeach
                                                    </select>
                                                </fieldset>
                                            </div>

                                            <div class="col-6 mt-2 BZone">
                                                <fieldset class="form-group">
                                                    <label>စီးပွားရေး ဇုန်</label>
                                                    <select name="businessZone" class="form-control mt-2 businessZone"
                                                        disabled id="businessZone">
                                                    </select>
                                                </fieldset>
                                            </div>

                                        </div>

                                        <div class="row mt-2">
                                            <h5> မြေဧရိယာ</h5>
                                            <div class="col-6">
                                                <fieldset class="form-group">
                                                    <label>ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်) </label> <b
                                                        class="text-danger">*</b>
                                                    <input type="text" class="form-control mt-2" name="landArea"
                                                        id="landArea" disabled>
                                                </fieldset>
                                            </div>
                                            <div class="col-6">
                                                <fieldset class="form-group">
                                                    <label>မြေအမျိုးအစား </label> <b class="text-danger">*</b>
                                                    <select name="landType" class="form-control mt-2" required
                                                        id="landType" disabled>
                                                        <option value="">Select</option>
                                                    </select>
                                                </fieldset>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-6">
                                                <fieldset class="form-group">
                                                    <label>မြေငှားရမ်းခနှုန်းထား (တစ်နှစ်စာ) </label> <b
                                                        class="text-danger">*</b>
                                                    <input type="number" class="form-control mt-2"
                                                        name="landLeasePriceYear" id="landLeasePriceYear" disabled>
                                                </fieldset>
                                            </div>
                                            <div class="col-6">
                                                <fieldset class="form-group">
                                                    <label>မြေငှားရမ်းခနှုန်းထား (တစ်လစာ)</label> <b
                                                        class="text-danger">*</b>
                                                    <input type="number" class="form-control mt-2"
                                                        name="landLeasePriceMonth" id="landLeasePriceMonth" disabled>
                                                </fieldset>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <fieldset class="form-group">
                                                    <label>ငှားရမ်းမည့် ပစ္စည်း </label> <b class="text-danger">*</b>
                                                    <input type="text" class="form-control mt-2" name="rentTypes"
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
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="sorting" tabindex="0" rowspan="1"
                                                                            colspan="1" style="width: 133px;">
                                                                            အရေအတွက်
                                                                        </th>
                                                                        <th class="sorting" tabindex="0" rowspan="1"
                                                                            colspan="1" style="width: 134px;">
                                                                            ပေ
                                                                        </th>
                                                                        <th class="sorting" tabindex="0" rowspan="1"
                                                                            colspan="1" style="width: 134px;">
                                                                            မီတာ
                                                                        </th>
                                                                        <th class="sorting" tabindex="0" rowspan="1"
                                                                            colspan="1" style="width: 133px;">
                                                                            အလွှာ
                                                                        </th>

                                                                    </tr>
                                                                </thead>
                                                                <tbody id="buildingInfo">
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

                    <div id="Labour" class="tabcontent">
                        <h4 class="text-center mt-2" style="text-transform: uppercase;">ဆောင်ရွက်မည့် ရင်းနှီးမြှုပ်နှံမှု
                            ၏ ပထမ (၁၀) နှစ် တွင် ခန့်အပ်ရန် စီစဉ်ထားသောဝန်ထမ်းအင်အား</h4>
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
                                                    <table class="table table-bordered nowrap " id=""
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

                                                            @php$i = 1;
                                                                                                                                $mmTotal = 0;
                                                                                                                                $mmSalary = 0;
                                                                                                                                $mmPermit = 0;
                                                                                                                                $mmIncrease = 0;
                                                                                                                                
                                                                                                                                $forTotal = 0;
                                                                                                                                $forSalary = 0;
                                                                                                                                $forPermit = 0;
                                                                                                                                $forIncrease = 0;
                                                                                                                        @endphp ?>
                                                            @foreach ($foreignEmp as $foreign)
                                                                @foreach ($localEmp as $local)
                                                                    @foreach ($foreignIncrease as $foreignInc)
                                                                        @foreach ($localIncrease as $localInc)
                                                                            @if ($local->position_id == $foreign->position_id &&
                                                                                $local->position_id == $localInc->position_id &&
                                                                                $local->position_id == $foreignInc->position_id)
                                                                                <tr>
                                                                                    <td>{{ $i++ }}</td>
                                                                                    <td>{{ $foreign->position->PositionName }}
                                                                                    </td>
                                                                                    <td colspan="1">
                                                                                        {{ $local->quantity }}</td>
                                                                                    <td colspan="1">
                                                                                        {{ $local->amount }}</td>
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
                                                                <th rowspan="1" colspan="2" class=" ">
                                                                    {{ $mmSalary }}</th>
                                                                <th rowspan="1" colspan="1" class="">
                                                                    {{ $mmPermit }}</th>
                                                                <th rowspan="1" colspan="1" class="">
                                                                    {{ $mmIncrease }}</th>

                                                                <th rowspan="1" colspan="2" class="">
                                                                    {{ $forSalary }}</th>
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
                                        <table class="table table-bordered nowrap mt-3">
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
                                                    <td class="mmPermitLeft">{{ $mmTotal + $mmIncrease - $mmPermit }}
                                                    </td>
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
                                <h6 class="mt-2"><b> လက်ရှိခန့်ထားသည့်နိုင်ငံခြားသားဝန်ထမ်းများ</b></h6>
                                <table class="table table-bordered nowrap mt-2" style="width: 100%">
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
                                                <td>{{ $result->nationality->NationalityName }}</td>
                                                <td>{{ $result->stay_extension->StayExtensionMM }}</td>
                                                <td>{{ $result->StartWorkingDate }}</td>
                                                <td>{{ $result->EndWorkingDate }}</td>
                                                <td>{{ $result->MartialStatus == 1 ? 'Married' : 'Unmarried' }}</td>
                                                <td>{{ $result->country->CountryName }}</td>
                                                <td>{{ $result->position->PositionName }}</td>
                                                <td>{{ $result->CurrentSalary }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}
                                                </td>
                                                <td>{{ $result->LocalAddress }}</td>
                                                <td>{{ $result->ForeignAddress }}</td>
                                                <td>{{ $result->ApproveLetterNo }}</td>
                                                <td>{{ $result->ApproveDate }}</td>
                                                <td>{{ $result->StayExtensionTime }}</td>
                                                <td><a href="{{ asset('public/' . $result->MICPermitAttach) }}"
                                                        class="btn btn-primary ">View</a></td>
                                                <td><a href="{{ asset('public/' . $result->LabourPhotoAttach) }}"
                                                        class="btn btn-primary ">View</a></td>
                                                <td><a href="{{ asset('public/' . $result->PassportCopyAttach) }}"
                                                        class="btn btn-primary ">View</a></td>
                                                <td><a href="{{ asset('public/' . $result->PledgeAllegianceAttach) }}"
                                                        class="btn btn-primary ">View</a></td>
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
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <b>တင်ပို့မည့်နိုင်ငံ (များ) </b>
                                    <br>
                                    <div class="form-group">
                                        <div class="row mt-3">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered text-center">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 134px;">
                                                                တင်ပို့သည့်နိုင်ငံ
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($exportCountry as $result)
                                                            <tr>
                                                                <td>{{ $result->country->CountryName }}</td>
                                                            </tr>
                                                        @endforeach

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 col-md-12 ">
                                    <h3 class="text-center">ထုတ်ကုန်ပစ္စည်းစာရင်း</h3>
                                    <table class="table table-bordered display hover cell-border data-table text-center"
                                        id="myTableProduct" width="100%">
                                        <thead style="vertical-align:middle; text-align:center;">
                                            <tr>
                                                <th>#</th>
                                                <th width="40%">ထုတ်ကုန်အမည်</th>
                                                <th>HS ကုတ်နံပါတ်</th>
                                                <th>ရေတွက်ပုံ</th>
                                                <th>အရေအတွက်</th>
                                                <th>တစ်ခုချင်းတန်ဖိုး</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $i = 1; @endphp
                                            <tr>
                                                @foreach ($products as $val)
                                                    <td>{{ $i++ }}</td>
                                                    <td>{{ $val->Description }}</td>
                                                    <td>{{ $val->hscode->code }}</td>
                                                    <td>{{ $val->Unit }}</td>
                                                    <td>{{ $val->Qty }}</td>
                                                    <td>{{ $val->UnitPrice }} $</td>
                                                @endforeach
                                            </tr>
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
                        <div class="row mt-2">
                            @if ($profile->profile_attaches)
                                @foreach ($profile->profile_attaches as $val)
                                    <div class="col-6">
                                        <div class="row mt-3">
                                            <div class="col-md-9">
                                                <label for="">
                                                    {{-- <span class="eng">{{$val->attach_description->nameMM}}</span> --}}
                                                    {{-- <span class="mm">{{$val->attach_description->nameMM}}</span> --}}
                                                </label>
                                            </div>
                                            <div class="col-md-3">
                                                <a href="{{ asset('public/' . $val->FilePath) }}"
                                                    class="btn btn-primary ">View</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <br>
                    </div>

                    @php $machineTotal = 0; @endphp
                    <div id="machine" class="tabcontent">
                        <p class="text-danger my-2 text-center">** ယခုလက်ရှိ အဆိုပြုချက်ပါ စက်ပစ္စည်းစာရင်းအား
                            ထည့်သွင်းရပါမည်။</p>
                        <label style="font-weight: bold;">စက်ပစ္စည်းနှင့် စက်ကိရိယာများ၏ အသေးစိတ်စာရင်း</label><br>
                        <label class="text-secondary">ပြည်ပဝယ်ယူမှု</label><br>
                        <label class="text-secondary">အခွန်ကင်းလွတ်ခွင့် သက်သာခွင့်ဖြင့် တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့်
                            စက်ကိရိယာများစာရင်း</label><br>
                        <table class="table table-bordered hover cell-border data-table text-center" id="myTable1"
                            width="100%">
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
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                                        <td>{{ $val->Unit }}</td>
                                        <td>{{ $val->Qty }}</td>
                                        <td>{{ $val->UnitPrice }} $</td>
                                        <td>{{ $val->TotalPrice }} $</td>
                                        <td>{{ $val->country->CountryName }}</td>
                                        <td>{{ $val->machine_type->name }}</td>
                                        <td>{{ $val->ImportQty }}</td>
                                        <td>{{ $val->ImportAmount }} $</td>
                                    </tr>
                                    @php	$machineTotal += $val->TotalPrice; @endphp
                                @endforeach
                            </tbody>

                        </table>
                        <br>
                        <label class="text-secondary">ပြည်ပဝယ်ယူမှု</label><br>
                        <label class="text-secondary">အခွန်ပေးဆောင်၍ တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့် စက်ကိရိယာများစာရင်း
                        </label><br>

                        <table class="table table-bordered hover cell-border data-table text-center" id="myTable2"
                            width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr>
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
                                        <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                                        <td>{{ $val->Unit }}</td>
                                        <td>{{ $val->Qty }}</td>
                                        <td>{{ $val->UnitPrice }} $</td>
                                        <td>{{ $val->TotalPrice }} $</td>
                                        <td>{{ $val->country->CountryName }}</td>
                                        <td>{{ $val->machine_type->name }}</td>
                                        <td>{{ $val->ImportQty }}</td>
                                        <td>{{ $val->ImportAmount }} $</td>
                                    </tr>
                                    @php $machineTotal += $val->TotalPrice; @endphp
                                @endforeach
                            </tbody>

                        </table>
                        <br>
                        <label class="text-secondary"><span class="eng">Local
                                Purchase</span>ပြည်တွင်းဝယ်ယူမှု</span></label><br>
                        <table class="table table-bordered hover cell-border data-table text-center" id="myTable3"
                            width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr>
                                    <th>ပစ္စည်းအမည်</th>
                                    <th> ရေတွက်ပုံ</th>
                                    <th> အရေအတွက်</th>
                                    <th> တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</th>
                                    <th> စုစုပေါင်းတန်ဖိုး</th>
                                    <th>တင်သွင်းသည့်နိုင်ငံ</th>
                                    <th> စက်ပစ္စည်းအမျိုးအစား</th>
                                    <th> တင်သွင်းပြီးအရေအတွက်</th>
                                    <th> တင်သွင်းပြီးတန်ဖိုး</th>
                                    <th width="8%">လုပ်ဆောင်ချက်</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp
                                @foreach ($localMachines as $val)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                                        <td>{{ $val->Unit }}</td>
                                        <td>{{ $val->Qty }}</td>
                                        <td>{{ $val->UnitPrice }} $</td>
                                        <td>{{ $val->TotalPrice }} $</td>
                                        <td>{{ $val->country->CountryName }}</td>
                                        <td>{{ $val->machine_type->name }}</td>
                                        <td>{{ $val->ImportQty }}</td>
                                        <td>{{ $val->ImportAmount }} $</td>
                                    </tr>
                                    @php $machineTotal += $val->TotalPrice; @endphp
                                @endforeach
                            </tbody>

                        </table>
                        <br>
                        <span class="badge bg-info p-2 my-3" style="font-size: 16px;">Total Value - {{ $machineTotal }}
                            $</span>
                    </div>
                    {{-- Raw Proposal --}}
                    @php $rawTotal = 0; @endphp
                    <div id="raw" class="tabcontent">
                        <p class="text-danger my-2 text-center">** ယခုလက်ရှိ အဆိုပြုချက်ပါ ကုန်ကြမ်းပစ္စည်းစာရင်းအား
                            ထည့်သွင်းရပါမည်။</p>
                        <label style="font-weight: bold;"><span class="eng">Detail Value of Raw
                                Materials</span>ကုန်ကြမ်းပစ္စည်းများ၏ အသေးစိတ်စာရင်း</span></label><br>
                        <label class="text-secondary"><span class="eng">Foreign
                                Purchase</span>ပြည်ပဝယ်ယူမှု</span></label><br>

                        <table class="table table-bordered display hover cell-border data-table text-center"
                            id="myRawTable1" width="100%">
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
                                        <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                                        <td>{{ $val->Unit }}</td>
                                        <td>{{ $val->Qty }}</td>
                                        <td>{{ $val->UnitPrice }} $</td>
                                        <td>{{ $val->TotalPrice }} $</td>
                                        <td>{{ $val->country->CountryName }}</td>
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
                        <table class="table table-bordered display hover cell-border data-table text-center"
                            id="myRawTable2" width="100%">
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
                                        <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                                        <td>{{ $val->Unit }}</td>
                                        <td>{{ $val->Qty }}</td>
                                        <td>{{ $val->UnitPrice }} $</td>
                                        <td>{{ $val->TotalPrice }} $</td>
                                        <td>{{ $val->country->CountryName }}</td>
                                        <td>{{ $val->ImportQty }}</td>
                                        <td>{{ $val->ImportAmount }} $</td>
                                    </tr>
                                    @php $rawTotal += $val->TotalPrice; @endphp
                                @endforeach
                            </tbody>
                        </table>

                        <br>
                        <span class="badge bg-info p-2 my-3" style="font-size: 16px;">Total Value - {{ $rawTotal }}
                            $</span>
                    </div>

                    <div class="mt-3 d-flex justify-content-left ms-4 mb-4">
                        <button class="bg-success  btn btn-green button @if (Auth::user()->sections->isEmpty()) d-none @endif"
                            type="button" style="margin-right: 10px;" data-bs-toggle="modal"
                            data-bs-target="#submitModal">Submit</button>
                        <a class="btn btn-success @if (!Auth::user()->sections->isEmpty()) d-none @endif"
                            href="{{ route('companyProfileApprove', $profile->id) }}" style="margin-right: 10px;"
                            onclick="return confirm('Are you sure you want to approve ?')">Approve</a>
                        <a class="btn btn-warning @if (!Auth::user()->sections->isEmpty()) d-none @endif" href=""
                            style="margin-right: 10px;" data-bs-toggle="modal" data-bs-target="#sendbackModal">Send
                            Back</a>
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
                                    {{ $result->caseOfficer_name->UserName }}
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
                                        {{ $result->section->SectionName }}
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
                                    {{ $result->caseOfficer_name->UserName }}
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
                                        {{ $result->section->SectionName }}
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

    <div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="exampleModalLabel"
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
    <div class="modal fade" id="sendbackModal" tabindex="-1" aria-labelledby="exampleModalLabel"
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
    <div class="modal fade" id="shareholderDetail" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> အစုရှယ်ယာရှင် ၏ အချက်အလက်များ</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ">
                    <div class="row first_shareHolder">

                    </div>
                    <div class="row second_shareHolder  mt-3">

                    </div>
                    <div class="row third_shareHolder  mt-3">

                    </div>
                    <div class="row mt-3">
                        <div class="col-3">
                            <fieldset class="form-group">
                                <label>အရေအတွက်</label>
                                <input type="number" id="shareQty" class="form-control  mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-3">
                            <fieldset class="form-group">
                                <label>တစ်စုနှုန်းထား(အမေရိကန်ဒေါ်လာ)</label>
                                <input type="text" id="shareRate" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-3">
                            <fieldset class="form-group">
                                <label>တစ်စုနှုန်းထား(မြန်မာကျပ်ငွေ)</label>
                                <input type="text" id="shareRateMMK" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-3">
                            <fieldset class="form-group">
                                <label>ရှယ်ယာအချိုး</label>
                                <input type="number" id="shareRatio" class="form-control   mt-2" disabled>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label>စုစုပေါင်းတန်ဖိုး(အမေရိကန်ဒေါ်လာ)</span></label>
                                <input type="text" id="shareTotalUSD" class="form-control  mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label>စုစုပေါင်းတန်ဖိုး(ကျပ်) </span></label>
                                <input type="text" id="shareTotalMMK" class="form-control  mt-2" disabled>
                            </fieldset>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Product Modal -->
    <div class="modal fade" id="ProductModal" tabindex="-1" role="dialog" aria-labelledby="ProductModalLabel"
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
                                <span class="eng">Product Name</span> ထုတ်ကုန်ပစ္စည်း </span>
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
                <div class="modal-footer">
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
    <script type="text/javascript">
        function changeAttachmentLabel(id1, id2) {
            var t = document.getElementById(id1).value;
            var l = document.getElementById(id2);
            switch (t) {
                case "1":
                    l.innerHTML = "Passport, Company Registration Card, Extract Form";
                    break;
                case "2":
                    l.innerHTML = "Passport, Company Registration Card, Extract Form";
                    break;
                case "3":
                    l.innerHTML = "Passport, MIC Approved Letter, Labour Card (if any)";
                    break;
                case "4":
                    l.innerHTML =
                        "Passport, Evidence (eg. Marriage Contract, Birth Certificate), MIC Approved Letter and Technician/Skill Labour's Passport (if Relation with Technician/Skill Labour)";
                    break;
            }
        }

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


        // Need Fix 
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

        // function openCity(evt, cityName) {
        // 	var i, tabcontentHead, tablinksHead;
        // 	tabcontentHead = document.getElementsByClassName("tabcontentHead");
        // 	for (i = 0; i < tabcontentHead.length; i++) {
        // 	tabcontentHead[i].style.display = "none";
        // 	}
        // 	tablinksHead = document.getElementsByClassName("tablinksHead");
        // 	for (i = 0; i < tablinksHead.length; i++) {
        // 	tablinksHead[i].className = tablinksHead[i].className.replace(" active", "");
        // 	}
        // 	document.getElementById(cityName).style.display = "block";
        // 	evt.currentTarget.className += " active";
        // }

        document.getElementById("defaultOpen").click();
    </script>
@endsection


@section('scriptsAdmin')
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
        var shareholderDetail = "{{ URL::route('detailShareholder') }}";

        var fetchLandAdmin = "{{ URL::route('fetchLandAdmin') }}";

        $(document).ready(function() {
            $('#myTable1').DataTable();
            $('#myTable2').DataTable();
            $('#myTable3').DataTable();
            $('#myRawTable1').DataTable();
            $('#myRawTable2').DataTable();
        });
    </script>

    <script>
        $(document).ready(function() {
            $(document).on('click', '.show_shareHolder', function(e) {
                e.preventDefault();
                var shareholder_id = $(this).val();
                console.log(shareholder_id);
                $.ajax({
                    type: "GET",
                    url: shareholderDetail,
                    data: {
                        sharholderID: shareholder_id
                    },
                    dataType: "json",
                    success: function(response) {
                        let first_shareHolder = "";
                        let second_shareHolder = "";
                        let third_shareHolder = "";
                        if (response.status == 404) {
                            $('#success_message').html("");
                            $('#success_message').addClass('alert alert-danger');
                            $('#success_message').text(response.message);
                        } else {
                            $("#shareQty").val(response.shareholder.qty);
                            $("#shareRate").val(response.shareholder.rate);
                            $("#shareRateMMK").val(response.shareholder.rateMMK);
                            $("#shareRatio").val(response.shareholder.ratio);
                            $("#shareTotalUSD").val(response.shareholder.totalUSD);
                            $("#shareTotalMMK").val(response.shareholder.totalMMK);
                            var nationName = '';
                            for (var i = 0; i < nationality.length; i++) {
                                if (response.shareholder.nationality_id == nationality[i][
                                        'id'
                                    ]) {
                                    nationName = nationality[i]['NationalityName'];
                                    break;
                                }
                            }
                            var countryName = '';
                            for (var i = 0; i < country.length; i++) {
                                if (response.shareholder.country_id == country[i]['id']) {
                                    countryName = country[i]['CountryName'];
                                    break;
                                }
                            }
                            first_shareHolder += ` <div class="col form-group">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span></label>
                                                            <select class="form-control " disabled>	 
                                                                <option >${response.shareholder.type}</option>
                                                            </select>                                                           
                                                        </fieldset>
                                                </div>`;
                            if (response.shareholder.name != null) {
                                first_shareHolder += ` <div class="col-6 form-group" >
                                                    <fieldset class="form-group">
                                                        <label ><span class="mm">အမည်</span></label>
                                                        <input type="text" disabled  class="form-control" value="${response.shareholder.name}">
                                                    </fieldset>
                                                </div>`;
                            } else if (response.shareholder.CompanyName != null) {
                                first_shareHolder += `    <div class="col-6 form-group " >
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm">ကုမ္ပဏီအမည်</span></label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyName}">
                                                        </fieldset>
                                                    </div>
                                                    `;

                                third_shareHolder += `<div class="col-6 form-group " >
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span></label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyRegistrationNo}">
                                                        </fieldset>
                                                </div>
                                                <div class="col-6 form-group ">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံ</span></label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${countryName}</option>            
                                                            </select> 
                                                        </fieldset>
                                                </div>`;
                            } else if (response.shareholder.GovernmentName != null) {
                                first_shareHolder += `<div class="col-6 form-group ">
                                                            <fieldset class="form-group">
                                                                <label ><span class="mm">အစိုးရဌာနအမည်</span></label>
                                                                <input type="text" disabled  class="form-control" value="${response.shareholder.GovernmentName}">
                                                            </fieldset>
                                                 </div>`;
                            }

                            if (response.shareholder.name != null) {
                                second_shareHolder = `<div class="col-4 form-group ">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံသား </span></label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${nationName}</option>            
                                                            </select> 
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-4 form-group ">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံ</span></label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${countryName}</option>            
                                                            </select> 
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-4 form-group">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံကူးလက်မှတ်အမှတ်</span></label>
                                                            <input type="text" disabled  class="form-control" value="${response.shareholder.passport}">
                                                        </fieldset>
                                                    </div>`;
                            } else if (response.shareholder.GovernmentName != null) {
                                second_shareHolder = ` <div class="col-12 mt-3">
                                                            <fieldset class="form-group">
                                                                <label ><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊ နိုင်ငံ)</span></label> <b class="text-danger">*</b>
                                                                <br/>
                                                                <textarea class="form-control" disabled >${response.shareholder.GovernmentAddress}</textarea>
                                                            </fieldset>
                                                        </div>`;
                            }


                            $('.first_shareHolder').html(first_shareHolder);
                            $('.second_shareHolder').html(second_shareHolder);
                            $('.third_shareHolder').html(third_shareHolder);
                        }
                    }
                });
            });
        });
    </script>
    <script src="{{ asset('js/customJSFiles/profile/landRegionDistrictTownship.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/officeAddress.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/LandAdmin.js') }}"></script>
@endsection
