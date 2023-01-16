@extends('layouts.customLayout')

@section('script')
    <script type="text/javascript" src="{{ asset('js/multiselect-dropdown.js') }}"></script>
@endsection

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
    <!-- Styles -->

    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <style>
        .profile-attach {
            margin-top: 1rem;
            margin-bottom: 1rem;
        }

        .attach-section {
            margin-top: 3rem;
            margin-bottom: 3rem;
        }

        .btn-danger:hover {
            background: red;
        }

        .selectpicker {
            width: 300px !important;
        }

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

        .modal-dialog {
            max-width: 1000px;
            /* New width for default modal */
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

        .modal-header {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: space-between;
            padding: 6px 6px;
            border-bottom: 1px solid #00ab46;
            border-top-left-radius: calc(.3rem - 1px);
            border-top-right-radius: calc(.3rem - 1px);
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

        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }

            to {
                transform: rotate(1turn);
            }
        }
    </style>
    <script>
        function validateFileSize(input) {
            const fileSize = input.files[0].size
            if (fileSize > 3145728) {
                alert('Attach File Size Must Be Lower Than 3 MB');
                input.value = '';
            }
        }
    </script>

    {{-- {{ dd($profile->profile_attaches, $profile->profile_additional_attaches) }} --}}

    <div class="container">
        @if ($profile->status == 1)
            <div style="margin-top: 100px;!important">
                <h4 class="text-danger mt-4 text-center">Company Profile
                    အားကော်မရှင်သို့တင်ပြထားဆဲဖြစ်ပါသည်။ကော်မရှင်ခွင့်ပြုချက်ကိုစောင့်ဆိုင်းပါ။</h4>
            </div>
        @else
            <div class="tab">
                <button id="defaultOpen" class="tablinksHead companyProfile btn btn-primary active"
                    onclick="openCityTag(event, 'companyProfile')" style="opacity: 0.8; border-radius:0;">
                    <span class="eng">Company Profile</span>
                    <span class="mm">ကုမ္ပဏီ အချက်အလက်</span>
                </button>
                <button class="tablinksHead remark btn btn-primary {{ $profile->remark == null ? 'd-none' : '' }}"
                    onclick="openCityTag(event, 'remark')" style="opacity: 0.8; border-radius:0; margin-left:-6px;">
                    <span class="eng">Remark</span>
                    <span class="mm">မှတ်ချက်</span>
                </button>
            </div>
            <div id="companyProfile" class="bordercontent tabcontentHead mb-5">
                    @if (session()->has('error'))
                        <div class="alert alert-danger m-2">
                            {{ session()->get('error') }}
                        </div>
                    @endif
                    {{-- File Error --}}

                    @if ($errors->all())
                        <ul class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                            <span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>
                        </ul>
                    @endif
                <h3 class="mt-4 text-center"><span class="mm">ကုမ္ပဏီအချက်အလက်</span><span class="eng">COMPANY
                        PROFILE‌</span></h3>
                <hr>
                <form id="myForm" class="form-inline" method="POST" action="{{ route('profile.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <!-- --------------------------Profile Start------------------------------------------ -->
                    <div class="row">
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီအမည်(အင်္ဂလိပ်)</span><span class="eng">Company
                                        Name</span></label>
                                <input class="form-control" value="{{ $profile->CompanyName }}" name="CompanyName"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span><span class="eng"> Registeration
                                        No</span></label>
                                <input class="form-control" value="{{ $profile->CompanyRegistrationNo }}"
                                    name="comRegisterNo" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span><span class="eng">
                                        Registered Date</span></label>
                                <input type="date" class="form-control" value="{{ $profile->CompanyRegistrationDate }}"
                                    name="comRegisterDate" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                    {{-- CommercialDate --}}
                    <div class="row mt-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label class="text-danger"><span class="mm">*စီးပွားဖြစ်စတင်သည့်ရက်စွဲ ရှိ့ပါသလား? </span><span class="eng">Commercial Date </span></label>
                                <label><input type="radio" class="form-check-input ml-3" name="commercialChecked" value="1" {{ $profile->commercialChecked == '1'? 'checked':'' }}><span class="text-dark"> Yes</span></label>
                                <label><input type="radio" class="form-check-input" name="commercialChecked" value="2" {{ $profile->commercialChecked == '2' ? 'checked' : '' }}><span class="text-dark"> No</span></label>
                                <div class="row mt-2" id="commercialDT">
                                    <div class="col-4">
                                        <label><span class="mm">စီးပွားဖြစ်စတင်သည့်ရက်စွဲ :</span><span class="eng">Commercia Date :</span></label>
                                    </div>
                                    <div class="col-8">
                                        <input type="date" class="form-control" value="{{ $profile->CommercialDate }}"
                                            name="comCommercialdate" {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    </div>
                                </div>
                                <div class="row mt-2" id="commercialDT2">
                                    <div class="col-5">
                                        <label><span class="mm">စီးပွားဖြစ်စတင်သည့်ခန့်မှန်း ရက်စွဲ :</span><span class="eng">Commercia Date :</span></label>
                                    </div>
                                    <div class="col-7">
                                        <input type="date" class="form-control" value="{{ $profile->CommercialDatePre }}"
                                            name="CommercialDatePre" {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီအမျိုးအစား</span><span class="eng">Company
                                        Type</span></label>
                                <select name="comType" class="form-control mt-2" {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <option value="">Select</option>
                                    @foreach ($companyType as $result)
                                        <option value="{{ $result->id }}"
                                            {{ $result->id == $profile->companyType_id ? 'selected' : '' }}>
                                            {{ $result->name }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီအခြေအနေ</span><span class="eng">Company
                                        Status</span></label>
                                <select name="comStatus" class="form-control"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                <label><span class="mm">နိုင်ငံခြားကုမ္ပဏီ</span><span class="eng">Foregin
                                        Company</span></label>
                                <select name="comForeign" class="form-control"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <option value="No" {{ 'No' == $profile->ForeginCompany ? 'selected' : '' }}>No
                                    </option>
                                    <option value="Yes" {{ 'Yes' == $profile->ForeginCompany ? 'selected' : '' }}>Yes
                                    </option>

                                </select>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">အသေးစား ကုမ္ပဏီ</span>
                                    <span class="eng">Small Company</span>
                                </label>
                                <select name="comSmall" class="form-control" {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <option value="No" {{ 'No' == $profile->SmallCompany ? 'selected' : '' }}>No
                                    </option>
                                    <option value="Yes" {{ 'Yes' == $profile->SmallCompany ? 'selected' : '' }}>Yes
                                    </option>
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        {{-- <div class="col-4">
					<fieldset class="form-group">
						<label ><span class="mm">ပြည်နယ်/ တိုင်းဒေသကြီး</span><span class="eng">Region/State</span></label>
						<select name="officeRegion" class="form-control abc" id="office-region" data-val="1" disabled>
							<option value="" >Select</option>
							@foreach ($region as $result)
							<option value="{{$result->id}}" {{$profile->office_region_id == $result->id ? 'selected':''}} >{{$result->RegionName}}</option>
							@endforeach
						</select>
					</fieldset>
				</div>
				<div class="col-4">
					<fieldset class="form-group">
						<label ><span class="mm">ခရိုင် </span><span class="eng">District </span></label>
						<select disabled name="officeDistrict" class="form-control" id="office-district" disabled >
							<option value="">Select</option>
							@foreach ($district as $result)
							<option value="{{$result->id}}" {{$profile->office_district_id == $result->id ? 'selected':''}}>{{$result->DistrictName}}</option>
							@endforeach
						</select>
					</fieldset>
				</div>
				<div class="col-4">
					<fieldset class="form-group">
						<label ><span class="mm">မြို့နယ်</span><span class="eng">Township</span></label>
						<select disabled name="officeTownship" class="form-control" id="office-township" disabled>
							<option value="">Select</option>
							@foreach ($township as $result)
							<option value="{{$result->id}}" {{$profile->office_township_id == $result->id ? 'selected':''}}>{{$result->TownshipName}}</option>
							@endforeach
						</select>
					</fieldset>
				</div> --}}
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">ရုံးခန်းလိပ်စာ</span><span class="eng">Office
                                        Address</span></label> <b class="text-danger">*</b>
                                <br />
                                <textarea class="form-control" name="comOffAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->OfficeAddress }}</textarea>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <h5><span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာအချက်အလက်များ <span class="eng"> Investment
                                    Information</span></h5>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်အမှတ်</span><span
                                        class="eng">Permit / Endorsement No.</span></label>
                                <input class="form-control" value="{{ $profile->PermitNo }}" name="comPermitno"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်ရက်စွဲ</span><span
                                        class="eng">Permit / Endorsement Date</span></label>
                                <input type="date" class="form-control" value="{{ $profile->PermitDate }}"
                                    name="comPermitdate" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ခွင့်ပြုမိန့် /အတည်ပြုမိန့် </span><span class="eng">
                                        Permit/Endorsement Type</span></label>
                                <select name="comInvestmentType" class="form-control"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                <label><span class="mm">ရင်းနှီးမြှုပ်နံမှုပုံစံ</span><span class="eng">Form of
                                        Investment</span></label>
                                <select id="investmentForm" name="comFormOfInvest" class="form-control comFormOfInvest"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <option value="0">Select</option>
                                    @foreach ($formOfInvest as $result)
                                        <option value="{{ $result->id }}"
                                            {{ $result->id == $profile->InvestmentType ? 'selected' : '' }}>
                                            {{ $result->descriptionNameMM }} ( {{ $result->descriptionNameENG }})
                                        </option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>

                        <div id="RomcDiv" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နံမှုရာခိုင်နှုန်း</span>
                                    <span class="eng">Ratio Of Myanmar Citizen</span></label>
                                <input type="number" name="romc" class="form-control romcInput"
                                    value="{{ $profile->romc }}" min="1" max="100"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div id="RofiDiv" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုရာခိုင်နှုန်း</span><span
                                        class="eng">Ratio Of Foreign Investment</span></label>
                                <input type="number" name="rofi" class="form-control rofiInput"
                                    value="{{ $profile->rofi }}" min="1" max="100"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                    <!-- ---------------------------Profile End----------------------------------------------------- -->
                    <hr>
                    <!-- Tabs Start------------------------------------------------------------------------------------- -->
                    <div class="tab row">
                        <div class="col-md-12 col-sm-6" style="padding-left: 0px;">
                            <button id="Mytab0" class="tablinks active profile tabButton" type="button"
                                onclick="openCity(event, 'profile')">
                                <span class="eng">Investor Info</span>
                                <span class="mm">ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
                            </button>
                            <button id="Mytab3" class="tablinks businessData tabButton" type="button"
                                onclick="openCity(event, 'businessData')">
                                <span class="eng">Business Data</span>
                                <span class="mm">စီးပွားရေး အချက်အလက်</span>
                            </button>
                            <button id="Mytab3" class="tablinks land tabButton" type="button"
                                onclick="openCity(event, 'land')">
                                <span class="eng">Investment Location</span>
                                <span class="mm">ရင်းနှီးမြှုပ်နှံသည့် အရပ်ဒေသ</span>
                            </button>
                            <button id="Mytab3" class="tablinks capital tabButton" type="button"
                                onclick="openCity(event, 'capital')">
                                <span class="eng">Capital</span>
                                <span class="mm">ငွေကြေးအရင်းအနှီး</span>
                            </button>
                            <button id="Mytab1" class="tablinks Labour tabButton" type="button"
                                onclick="openCity(event, 'Labour')">
                                <span class="eng">Labour</span>
                                <span class="mm">အလုပ်သမား</span>
                            </button>
                            <button id="Mytab2" class="tablinks machine tabButton" type="button"
                                onclick="openCity(event, 'machine')">
                                <span class="eng">Machine</span>
                                <span class="mm">စက်ပစ္စည်း</span>
                            </button>
                            <button id="Mytab2" class="tablinks raw tabButton" type="button"
                                onclick="openCity(event, 'raw')">
                                <span class="eng">Raw</span>
                                <span class="mm">ကုန်ကြမ်း</span>
                            </button>
                            <button id="Mytab2" class="tablinks production tabButton" type="button"
                                onclick="openCity(event, 'production')">
                                <span class="eng">Production/Service</span>
                                <span class="mm">ထုတ်ကုန်/ဝန်ဆောင်မှု</span>
                            </button>
                            <button id="Mytab2" class="tablinks attachment tabButton" type="button"
                                onclick="openCity(event, 'attachment')">
                                <span class="eng">Attachment</span>
                                <span class="mm">ဖိုင်တွဲများ</span>
                            </button>
                        </div>
                    </div>
                    <!-- Tabs End --------------------------------------------------------------------------------------------------- -->
                    <hr>
                    <!-- Profile Tab Info Start ---------------------------------------------------------------------------------- -->
                    {{-- {{ $profile }} --}}
                    <div id="profile" class="tabcontent" style="display: block;">
                        <div class="container">
                            <div class="mt-3">
                                <h3 class="my-4 text-center">
                                    <span class="mm">ရင်းနှီးမြှုပ်နှံသူ/ ကမကထပြုသူ သတင်းအချက်အလက်</span>
                                    <span class="eng">Investor/ Promoter Information</span>
                                </h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="" class="my-2">
                                            <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span>
                                            <span class="eng">Investor Type</span>
                                        </label>
                                        <select id="investor_type" class="form-select" name="main_investor_type"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            <option selected value="">Choose Investor Type</option>
                                            <option value="1" @if ($profile->main_investor_type == 1) selected @endif>
                                                Individual</option>
                                            <option value="2" @if ($profile->main_investor_type == 2) selected @endif>
                                                Company</option>
                                            <option value="3" @if ($profile->main_investor_type == 3) selected @endif>
                                                Government</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="inv_individual">
                                    <div class="form-check form-check-inline mt-3">
                                        <input id="investorLocal" class="form-check-input" type="radio"
                                            name="investorRadio" value="1" checked
                                            @if ($profile->investorType == 'local') checked @endif
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="investorLocal">
                                            <span class="eng">Myanmar Citizen</span>
                                            <span class="mm">မြန်မာနိုင်ငံသား</span>
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline mt-3">
                                        <input id="investorForeign" class="form-check-input" type="radio"
                                            name="investorRadio" value="0"
                                            @if ($profile->investorType == 'foreign') checked @endif
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="investorForeign">
                                            <span class="eng">Foreign</span>
                                            <span class="mm">နိုင်ငံခြားသား</span>
                                        </label>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ရင်းနှီးမြှုပ်နံသူ/ ကမကထပြုသူ အမည်</span>
                                                    <span class="eng">Investor/ Promoter Name</span>
                                                </label>
                                                <input id="individual_field" class="form-control" name="comInvestorName"
                                                    value="{{ $profile->InvestorName }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div
                                            class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">မှတ်ပုံတင်နံပတ်</span>
                                                    <span class="eng">NRC No</span>
                                                </label>
                                                <input id="individual_field" class="form-control" name="localInvestorNRC"
                                                    value="{{ $profile->NRC }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div
                                            class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="eng">Fax</span>
                                                </label>
                                                <input id="individual_field" class="form-control"
                                                    name="investor_individual_local_fax"
                                                    value="{{ $profile->investor_individual_local_fax }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div
                                            class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                    <span class="eng">Email Address</span>
                                                </label>
                                                <input id="individual_field" class="form-control" name="emailLocal"
                                                    value="{{ $profile->emailAddress }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div
                                            class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်းနံပါတ်</span>
                                                    <span class="eng">Phone No</span>
                                                </label>
                                                <input id="individual_field" class="form-control" name="phoneNoLocal"
                                                    value="{{ $profile->phoneNo }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="foreignInvestor @if ($profile->investorType == 'local' || $profile->investorType == null) d-none @endif">
                                        <div class="row">
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ပါ့စပိုစ်နံပတ်</span>
                                                        <span class="eng">Passport No</span>
                                                    </label>
                                                    <input id="individual_field" class="form-control"
                                                        name="investorPassport" value="{{ $profile->InvestorPassport }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">နိုင်ငံသား</span>
                                                        <span class="eng">Nationality</span>
                                                    </label>
                                                    <select id="individual_field" name="investorNationality"
                                                        class="form-control search individual_field"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                        <span class="eng">Fax</span>
                                                    </label>
                                                    <input id="individual_field" class="form-control"
                                                        name="investor_individual_foreign_fax"
                                                        value="{{ $profile->investor_individual_foreign_fax }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                                        <span class="eng">Emial Address</span>
                                                    </label>
                                                    <input id="individual_field" class="form-control" name="emailForeign"
                                                        value="{{ $profile->emailAddress }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖုန်းနံပါတ်</span>
                                                        <span class="eng">Phone No</span>
                                                    </label>
                                                    <input id="individual_field" class="form-control"
                                                        name="phoneNoForeign" value="{{ $profile->phoneNo }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ပြည်ပလိပ်စာ</span>
                                                    <span class="eng"> Address in Foreign</span>
                                                </label>
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea id="individual_field" class="form-control" name="comIncorporateAddress"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->ForeignAddress }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">ပြည်တွင်းလိပ်စာ</span>
                                                <span class="eng"> Address in Local</span>
                                            </label>
                                            <b class="text-danger">*</b>
                                            <br />
                                            <textarea id="individual_field" class="form-control" name="comLocalAddress"
                                                {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->LocalAddress }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                                <div id="inv_company">
                                    <div class="row mt-3">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီအမည်</span>
                                                    <span class="eng">Company Name</span>
                                                </label>
                                                <input id="company_field" class="form-control"
                                                    name="investor_company_name"
                                                    value="{{ $profile->investor_company_name }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                    <span class="eng">Company Registration No</span>
                                                </label>
                                                <input id="company_field" class="form-control"
                                                    name="investor_company_registration_no"
                                                    value="{{ $profile->investor_company_registration_no }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ</span>
                                                    <span class="eng">Company Registration Date</span>
                                                </label>
                                                <input id="company_field" type="date" class="form-control"
                                                    name="investor_company_registration_date"
                                                    value="{{ $profile->investor_company_registration_date }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">နိုင်ငံ</span>
                                                    <span class="eng">Country</span>
                                                </label>
                                                <select name="investor_company_country_id"
                                                    class="form-control company_field search"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                    <span class="eng">Phone</span>
                                                </label>
                                                <input id="company_field" class="form-control"
                                                    name="investor_company_phone"
                                                    value="{{ $profile->investor_company_phone }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="eng">Fax</span>
                                                </label>
                                                <input id="company_field" class="form-control"
                                                    name="investor_company_fax"
                                                    value="{{ $profile->investor_company_fax }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်</span>
                                                    <span class="eng">Email</span>
                                                </label>
                                                <input id="company_field" class="form-control"
                                                    name="investor_company_email"
                                                    value="{{ $profile->investor_company_email }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                                    <span class="eng">Company Address</span>
                                                </label>
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea id="company_field" class="form-control" name="investor_company_address"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->investor_company_address }}</textarea>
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
                                                    <span class="eng">Government Department Name</span>
                                                </label>
                                                <input id="government_field" class="form-control"
                                                    name="investor_gov_department_name"
                                                    value="{{ $profile->investor_gov_department_name }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                    <span class="eng">Ministry Name</span>
                                                </label>
                                                <input id="government_field" class="form-control"
                                                    name="investor_gov_ministry_name"
                                                    value="{{ $profile->investor_gov_ministry_name }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖုန်း</span>
                                                    <span class="eng">Phone</span>
                                                </label>
                                                <input id="government_field" class="form-control"
                                                    name="investor_gov_phone" value="{{ $profile->investor_gov_phone }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">ဖက်စ်</span>
                                                    <span class="eng">Fax</span>
                                                </label>
                                                <input id="government_field" class="form-control" name="investor_gov_fax"
                                                    value="{{ $profile->investor_gov_fax }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အီးမေးလ်</span>
                                                    <span class="eng">Email</span>
                                                </label>
                                                <input id="government_field" class="form-control"
                                                    name="investor_gov_email" value="{{ $profile->investor_gov_email }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </fieldset>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">လိပ်စာ</span>
                                                    <span class="eng">Address</span>
                                                </label>
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea id="government_field" class="form-control" name="investor_gov_address"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->investor_gov_address }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <p class="mb-1">
                                    <span class="mm">ပင်မအဖွဲ့အစည်း</span>
                                    <span class="eng">Priciple Organization</span>
                                </p>

                                <div class="form-check form-check-inline">
                                    <input id="parentYes" class="form-check-input" type="radio" name="parentRadio"
                                        value="1"
                                        {{ $profile->ParentOrganizationType != 0 || $profile->ParentOrganizationType == null ? 'checked' : '' }}
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="parentYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input id="parentNo" class="form-check-input" type="radio" name="parentRadio"
                                        value="0" {{ $profile->ParentOrganizationType == 0 ? 'checked' : '' }}
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="parentNo">No</label>
                                </div>
                                <div class="parentInfo {{ $profile->ParentOrganizationType == 0 ? 'd-none' : '' }} my-3">
                                    <div class="row">
                                        <div class="col-6 parentTypeSelect">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
                                                    <span class="eng">Organization Type</span>
                                                </label>
                                                <select class="form-control parentType" name="parentType"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                        <span class="eng">Company Name</span>
                                                    </label>
                                                    <input id="parentCompanyName" class="form-control"
                                                        name="parentCompanyName"
                                                        value="{{ $profile->ParentCompanyName }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                        <span class="eng">Company Registration No</span>
                                                    </label>
                                                    <input id="parentRegistrationNo" class="form-control"
                                                        name="ParentRegistrationNo"
                                                        value="{{ $profile->ParentRegistrationNo }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ</span>
                                                        <span class="eng">Company Registration Date</span>
                                                    </label>
                                                    <input id="parentCompanyRegistrationDate" type="date"
                                                        class="form-control" name="parent_company_registration_date"
                                                        value="{{ $profile->parent_company_registration_date }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">နိုင်ငံ</span>
                                                        <span class="eng">Country</span>
                                                    </label>
                                                    <select name="parentCountry"
                                                        class="form-control parent_company_country parentCountry search"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                        <span class="eng">Phone</span>
                                                    </label>
                                                    <input id="parentCompanyPhone" class="form-control"
                                                        name="parent_company_phone"
                                                        value="{{ $profile->parent_company_phone }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖက်စ်</span>
                                                        <span class="eng">Fax</span>
                                                    </label>
                                                    <input id="parentCompanyFax" class="form-control"
                                                        name="parent_company_fax"
                                                        value="{{ $profile->parent_company_fax }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်</span>
                                                        <span class="eng">Email</span>
                                                    </label>
                                                    <input id="parentCompanyEmail" class="form-control"
                                                        name="parent_company_email"
                                                        value="{{ $profile->parent_company_email }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                                        <span class="eng">Government Department Name</span>
                                                    </label>
                                                    <input id="parentGovName" class="form-control" name="parentGovName"
                                                        value="{{ $profile->ParentGovName }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                                        <span class="eng">Ministry Name</span>
                                                    </label>
                                                    <input id="parentMinistryName" class="form-control"
                                                        name="parent_gov_ministry_name"
                                                        value="{{ $profile->parent_gov_ministry_name }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖုန်း</span>
                                                        <span class="eng">Phone/span>
                                                    </label>
                                                    <input id="parentGovPhone" class="form-control"
                                                        name="parent_gov_phone" value="{{ $profile->parent_gov_phone }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">ဖက်စ်</span>
                                                        <span class="eng">Fax</span>
                                                    </label>
                                                    <input id="parentGovFax" class="form-control" name="parent_gov_fax"
                                                        value="{{ $profile->parent_gov_fax }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                </fieldset>
                                            </div>
                                            <div class="col-4 mt-3">
                                                <fieldset class="form-group">
                                                    <label>
                                                        <span class="mm">အီးမေးလ်</span>
                                                        <span class="eng">Email</span>
                                                    </label>
                                                    <input id="parentGovEmail" class="form-control"
                                                        name="parent_gov_email" value="{{ $profile->parent_gov_email }}"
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
                                                    <span class="eng">Company Address</span>
                                                </label>
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea class="form-control" name="parentAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->parentAddress }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12 mt-3">
                                    <span class="mm">အဆိုပြု ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းဆောင်ရွက်ရာတွင်
                                        တိုက်ရိုက်ပါဝင်သည့် လက်အောက်ခံကုမ္ပဏီများရှိလျှင် အဆိုပါ ကုမ္ပဏီများ၏
                                        အမည်ကိုဖော်ပြရန် -
                                    </span><span class="eng">(Fellow/ Affiliate Investing company’s)
                                    </span>
                                    <br>
                                    <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-3"
                                        data-bs-toggle="modal" data-bs-target="#fellowInvestCom"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></a>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <div id="DirectorTbl_wrapper"
                                                class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <table id="DirectorTbl"
                                                            class="table-bordered nowrap table text-center"
                                                            style="width: 100%; overflow-x: scroll;">
                                                            <thead>
                                                                <tr>

                                                                    <th class="sorting" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" style="width: 133px;">
                                                                        <span class="mm">ကုမ္ပဏီအမည်</span> <span
                                                                            class="eng">Company Name</span>
                                                                    </th>
                                                                    <th class="sorting" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" style="width: 133px;">
                                                                        <span
                                                                            class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ</span>
                                                                        <span class="eng">Incorporated Country</span>
                                                                    </th>

                                                                    <th width="10%"
                                                                        class="sorting sorting_asc {{ $profile->status == 2 ? 'd-none' : '' }}"
                                                                        tabindex="0" aria-controls="DirectorTbl"
                                                                        rowspan="1" colspan="1"
                                                                        aria-sort="ascending" style="width: 48px;">
                                                                        <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                            class="eng">Action</span>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="affiliateComList">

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
                            <h3 class="mt-4 text-center"><span class="mm">စီးပွားရေးဆိုင်ရာအချက်အလက်များ</span><span
                                    class="eng">Business Data</span></h3>
                            <div class="row">
                                <div class="col-9">
                                </div>
                                <div class="col-3 mt-2 text-center" style=" width:260px ;">
                                    <a href="{{ url('/IsicDownload') }}" class="fw-bold mt-2"
                                        style="font-size:1.2rem;">Download ICSC code pdf</a>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-12 mt-3">
                                    <fieldset class="form-group">
                                        <label><span class="mm">လုပ်ငန်းဆောင်ရွက်မှု အမျိုးအစား*</span><span
                                                class="eng">Type of Business</span></label> <br>
                                        <select name="comBusinessType" class="form-select search"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            <option value="">Select</option>
                                            @foreach ($businessType as $result)
                                                <option value="{{ $result->id }}"
                                                    @if ($result->id == $profile->businessActivity_id) selected @endif>
                                                    {{ $result->code }}-{{ $result->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="" class="modallabel col-md-12 mt-3"><span
                                                class="eng">Business System</span><span
                                                class="mm">လုပ်ငန်းဆောင်ရွက်မှုစနစ်</span></label>
                                        <select name="businessSystem" class="form-select mt-1"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            <option value="">Select</option>
                                            @foreach ($businessSystem as $val)
                                                <option value="{{ $val->id }}"
                                                    {{ $val->id == $profile->BusinessSystem ? 'selected' : '' }}>
                                                    {{ $val->name }}</option>
                                            @endforeach
                                        </select>

                                        <label class="modallabel col-md-12 mt-3" style="padding:0px;"><span
                                                class="mm">လုပ်ငန်းအမျိုးအစား (အသေးစိတ်)</span><span class="eng">
                                                Bushiness Type (Detail) </span></label>
                                        <input name="businessTypeDes" class="form-control mt-2"
                                            value="{{ $profile->BusinessTypeDes }}"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    </fieldset>
                                </div>
                                <div class="col-6 mt-3">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ပြည်တွင်းရောင်းချမှု/ ဝန်ဆောင်မှူအချိုး</span><span
                                            class="eng"> Domestic
                                            market sales / Total sales (%) </span></label>
                                    <input type="number" class="form-control localBusinessRatio mt-2"
                                        name="localBusinessRatio" value="{{ $profile->local_sale_ratio }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </div>
                                <div class="col-6 mt-3">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ပြည်ပရောင်းချမှု/ ဝန်ဆောင်မှုအချိုး</span><span class="eng">
                                            Export
                                            market sales / Total sales (%) </span></label>
                                    <input type="number" name="foreignBusinessRatio"
                                        class="form-control foreignBusinessRatio mt-2"
                                        value="{{ $profile->foreign_sale_ratio }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </div>

                                {{-- <div class="col-6 mt-3">
								<fieldset class="form-group">
									<label ><span class="mm">ရင်းနှီးမြှုပ်နှံမှုကဏ္ဍ
										</span><span class="eng">Investment Sector</span>
									</label>

									<select name="isicSector" id="isicSector" class="form-control mt-2" disabled>
										@if ($profile)<option value="" selected> {{$profile->capital->business_sector->sector->name}}</option> @endif
									</select>
								</fieldset>
							</div> --}}
                                <div class="col-md-12 mt-3">
                                    <span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း <span
                                            class="text-danger">(*သက်တမ်းတိုးခဲ့ပါကတိုးခဲ့သည်များကိုပါထည့်သွင်းရန်)</span>
                                    </span>
                                    <span class="eng">Investment Period<span class="text-danger">(*Including previous
                                            investment period)</span>
                                    </span>
                                    <br>
                                    <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-1"
                                        data-bs-toggle="modal" data-bs-target="#invPeriod_info"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></a>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table-bordered table text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ
                                                                    (မှ)</span><span class="eng">Investment Start
                                                                    Date</span>
                                                            </th>
                                                            <th>
                                                                <span
                                                                    class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)</span><span
                                                                    class="eng">Investment End Date</span>
                                                            </th>
                                                            <th>
                                                                <span
                                                                    class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span><span
                                                                    class="eng">Validity of Permit/Endorsement</span>
                                                            </th>
                                                            <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                    class="eng">Action</span>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="invPeriodTable">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <span class="mm">တည်ဆောက်ရေးကာလ <span
                                            class="text-danger">(*သက်တမ်းတိုးခဲ့ပါကတိုးခဲ့သည်များကိုပါထည့်သွင်းရန်)</span>
                                    </span>
                                    <span class="eng">Construction Period<span class="text-danger">(*Including previous
                                            construction extend)</span>
                                    </span>
                                    <br>
                                    <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#construction_info"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></a>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table-bordered table text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <span class="mm">အကြောင်းအရာ</span> <span
                                                                    class="eng">Information</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">တည်ဆောက်ရေးကာလ(မှ)</span> <span
                                                                    class="eng">Construction Period Date(From)</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">တည်ဆောက်ရေးကာလ(အထိ)</span> <span
                                                                    class="eng">Construction Period Date(To)</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">တည်ဆောက်ရေးကာလသက်တမ်း </span> <span
                                                                    class="eng">Construction Period</span>
                                                            </th>
                                                            <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                    class="eng">Action</span>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="constructionTable">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <b><span class="mm">ဒါရိုက်တာစာရင်း</span><span class="eng"> Director
                                            List</span></b>
                                    <br>
                                    <button type="button"
                                        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#director_list"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></button>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table id="DirectorTbl" class="table-bordered table text-center">
                                                    <thead>
                                                        <tr>

                                                            <th class="sorting">
                                                                <span class="mm">အမည်</span> <span
                                                                    class="eng">Name</span>
                                                            </th>
                                                            <th class="sorting">
                                                                <span class="mm">ဖုန်းနံပါတ်</span> <span
                                                                    class="eng">Phone number</span>
                                                            </th>
                                                            <th class="sorting">
                                                                <span class="mm">အီးမေးလ်လိပ်စာ</span> <span
                                                                    class="eng">Email</span>
                                                            </th>
                                                            <th class="sorting">
                                                                <span class="mm">နိုင်ငံသား</span><span
                                                                    class="eng">Nationality</span>
                                                            </th>
                                                            <th class="sorting">
                                                                <span class="mm">မှတ်ပုံတင်နံပတ်/ပတ်စ်ပို့</span><span
                                                                    class="eng">NRC/Passport</span>
                                                            </th>
                                                            <th class="sorting">
                                                                <span class="mm">ပြည်တွင်း/ပြည်ပလိပ်စာ</span> <span
                                                                    class="eng">Local/Foreign Address In
                                                                    Details</span>
                                                            </th>
                                                            <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                    class="eng">Action</span>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="directorList">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <b><span class="mm">အစုရှယ်ယာရှင်
                                        </span><span class="eng">Shareholder
                                        </span></b>
                                    <br>
                                    <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#shareholder_info"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></a>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table-bordered table text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <span class="mm">ရင်းနှီးမြှုပ်နံသူအမျိုးအစား:</span>
                                                                <span class="eng">Shareholder Type</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ရှယ်ယာရှင်အမည်</span>
                                                                <span class="eng">Shareholder Name</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">အရေအတွက်</span>
                                                                <span class="eng">Quantity</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">တစ်စုနှုန်းထား</span>
                                                                <span class="eng">Share issued price</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ရှယ်ယာအချိုး</span>
                                                                <span class="eng">Share Ratio </span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                                                                <span class="eng">Total Amount </span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ငွေကြေးပုံစံ</span>
                                                                <span class="eng">Currency </span>
                                                            </th>
                                                            <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                                                <span class="mm">လုပ်ဆောင်ချက်</span>
                                                                <span class="eng">Action</span>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="shareHolderTable">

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
                        <div class="container mb-5">
                            <h3 class="text-center">
                                <span class="mm">ငွေကြေးဆိုင်ရာအချက်အလက်</span>
                                <span class="eng">Capital</span>
                            </h3>
                            <h5 class="my-4">
                                <span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ</span>
                                <span class="eng">Capital Contribution</span>
                            </h5>
                            <div class="row mt-3">
                                <div class="col-6 row">
                                    <div class="col-10">
                                        <fieldset class="form-group">
                                            <label><span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ (သန်း)
                                                </span><span class="eng">Total Investment Amount (In Million)</span>
                                            </label>

                                            <input class="form-control mt-2" min="0" name="TotalInvestmentAmount"
                                                value="{{ $profile->capital->TotalInvestmentAmount }}"
                                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-2 align-self-end">
                                        <select class="form-control mt-2" name="total_currency_id"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency->id }}"
                                                    {{ $profile->capital->total_currency_id == $currency->id ? 'selected' : '' }}>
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
                                                </span><span class="eng">Foreign Capital Amount (In Million)</span>
                                            </label>

                                            <input class="form-control mt-2" min="0" name="ForeignCapitalAmount"
                                                value="{{ $profile->capital->ForeignCapitalAmount }}"
                                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-2 align-self-end">
                                        <select class="form-control mt-2" name="foreign_currency_id"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency->id }}"
                                                    {{ $profile->capital->foreign_currency_id == $currency->id ? 'selected' : '' }}>
                                                    {{ $currency->type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-6 row">
                                    <div class="col-10">
                                        <fieldset class="form-group">
                                            <label><span class="mm">ပြည်တွင်းမတည်ငွေရင်းပမာဏ (သန်း)
                                                </span><span class="eng">Local Capital Amount (In Million)</span>
                                            </label>

                                            <input class="form-control mt-2" min="0" name="LocalCapitalAmount"
                                                value="{{ $profile->capital->LocalCapitalAmount }}"
                                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                                        </fieldset>
                                    </div>
                                    <div class="col-2 align-self-end">
                                        <select class="form-control mt-2" name="local_currency_id"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency->id }}"
                                                    {{ $profile->capital->local_currency_id == $currency->id ? 'selected' : '' }}>
                                                    {{ $currency->type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h6> <b> <span class="mm">မတည်ငွေရင်းထည့်ဝင်မှုအသေးစိတ်ဇယားများ </span> <span
                                                class="eng">Detail list of Capital to be contributed (Cash) </span>
                                        </b>
                                    </h6>
                                    <table class="table-bordered mt-3 table text-center">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" style="width: 20%">

                                                </th>
                                                <th rowspan="1" colspan="1" style="width: 40%">
                                                    <span class="mm">ပြည်တွင်း ထည့်ဝင်မှု</span> <span
                                                        class="eng">Local Capital </span>
                                                </th>
                                                <th rowspan="1" colspan="1" style="width: 40%">
                                                    <span class="mm">ပြည်ပ ထည့်ဝင်မှု</span> <span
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
                                                    <input name="cashLocal" class="form-control mmK2" step="any"
                                                        min="0"  value="{{ $profile->capital->cashLocal }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                    <select class="form-control" style="width: 30%"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}"
                                                                {{ 2 == $currency->id ? 'selected' : '' }}>
                                                                {{ $currency->type }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <input name="cashForeign" class="form-control usdT2"
                                                            step="any" min="0"
                                                            id="cashForeign"
                                                            value="{{ $profile->capital->cashForeign }}"
                                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                        <select class="form-control" style="width: 30%"
                                                            {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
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
                                                    <input name="loanLocal" class="form-control mmK2" step="any"
                                                        min="0" value="{{ $profile->capital->loanLocal }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                    <select class="form-control" style="width: 30%"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}"
                                                                {{ 2 == $currency->id ? 'selected' : '' }}>
                                                                {{ $currency->type }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <input name="loanForeign" class="form-control usdT2"
                                                            step="any" min="0"
                                                            value="{{ $profile->capital->loanForeign }}"
                                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                        <select class="form-control" style="width: 30%"
                                                            {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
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
                                                <td> <span class="mm">စုစုပေါင်းတန်ဖိုး</span> <span class="eng">Total Value</span>
                                                </td>
                                                <td class="d-flex">
                                                    <input type="text" class="form-control" value="" id="totalMMK2" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" id="totalUSDT2" readonly>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h6> <b> <span class="mm">ခွင့်ပြုမိန့်ပါ ရင်းနှီးမြှုပ်နှံမှုပုံစံ</span> <span
                                                class="eng">Investment Amount as approved by MIC </span> </b> </h6>
                                    <table class="table-bordered mt-3 table text-center">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%">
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
                                            </tr>
                                        </thead>
                                        <tbody id="otherCapital">
                                            <tr>
                                                <td> <span class="mm">ငွေသား </span> <span class="eng">Cash and
                                                        Equivalents</span> </td>
                                                <td><input class="form-control mmk" min="0" name="cashMMK"
                                                        value="{{ $profile->capital->cashMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0" name="cashUSD"
                                                        value="{{ $profile->capital->cashUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr>
                                                <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span
                                                        class="eng"> Machinery and Equipment</span></td>
                                                <td><input class="form-control mmk" min="0" name="machineMMK"
                                                        value="{{ $profile->capital->machineMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0" name="machineUSD"
                                                        value="{{ $profile->capital->machineUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr>
                                                <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span
                                                        class="eng"> Raw Materials</span></td>
                                                <td><input class="form-control mmk" min="0" name="rawMMK"
                                                        value="{{ $profile->capital->rawMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0" name="rawUSD"
                                                        value="{{ $profile->capital->rawUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr>
                                                <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                                        class="eng">Construction Materials</span> </td>
                                                <td><input class="form-control mmk" min="0"
                                                        name="constructionMMK"
                                                        value="{{ $profile->capital->constructionMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0"
                                                        name="constructionUSD"
                                                        value="{{ $profile->capital->constructionUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr>
                                                <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span
                                                        class="eng">Vehicles</span> </td>
                                                <td><input class="form-control mmk" min="0" name="vehicleMMK"
                                                        value="{{ $profile->capital->vehicleMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0" name="vehicleUSD"
                                                        value="{{ $profile->capital->vehicleUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr>
                                                <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span>
                                                    <span class="eng">Land and Building</span>
                                                </td>
                                                <td><input class="form-control mmk" min="0" name="buildingMMK"
                                                        value="{{ $profile->capital->buildingMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0" name="buildingUSD"
                                                        value="{{ $profile->capital->buildingUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr>
                                                <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span>
                                                    <span class="eng">Furniture and Fixtures</span>
                                                </td>
                                                <td><input class="form-control mmk" min="0" name="furnitureMMK"
                                                        value="{{ $profile->capital->furnitureMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0" name="furnitureUSD"
                                                        value="{{ $profile->capital->furnitureUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr>
                                                <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊
                                                        ကုန်အမှတ်တံဆိပ်၊ မူပိုင်ခွင့်
                                                        စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                                        (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span
                                                        class="eng">Value of license, intellectual property,
                                                        industrial design, trade make, patent, technical know-how and
                                                        etc.</span>
                                                </td>
                                                <td><input class="form-control mmk" min="0"
                                                        name="intellectualUSD"
                                                        value="{{ $profile->capital->intellectualUSD }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                <td><input class="form-control usd" min="0"
                                                        name="intellectualMMK"
                                                        value="{{ $profile->capital->intellectualMMK }}"
                                                        {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                            </tr>
                                            <tr id="other_items">
                                                <td>
                                                    <span class="mm">အခြား</span> <span class="eng">Other
                                                        items</span>
                                                    <button type="button"
                                                        class="btn btn-sm btn-success ms-3 {{ $profile->status == 2 ? 'd-none' : '' }}"
                                                        data-bs-toggle="modal" data-bs-target="#other_item_modal"><i
                                                            class="fa fa-plus-circle"></i>
                                                        <span class="mm">အသစ်ထည့်ပါ</span><span
                                                            class="eng">Add</span></button>
                                                </td>
                                                <td colspan="2">

                                                </td>
                                            </tr>
                                            @if ($profile->other_capital != null)
                                                @foreach ($profile->other_capital as $result)
                                                    <tr>
                                                        <td>{{ $result->description }} </td>
                                                        <td><input class="form-control mmk" min="0"
                                                                value="{{ $result->otherMMK }}"
                                                                name="otherCapitalMMK{{ $result->id }}"
                                                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                                        <td class="d-flex"><input class="form-control usd"
                                                                min="0" value="{{ $result->otherUSD }}"
                                                                name="otherCapitalUSD{{ $result->id }}"
                                                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                            <a href="{{ route('otherCapitalDelete', $result->id) }}"
                                                                onclick="return confirm('Are you sure you want to delete?')"
                                                                class="ms-2 btn btn-sm btn-danger {{ $profile->status == 2 ? 'd-none' : '' }}">Delete</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                            <tr>
                                                <td> <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                                                    <span class="eng">Total Value</span>
                                                </td>
                                                <td><input class="form-control totalMMK" min="0"
                                                        name="totalMMK" readonly></td>
                                                <td><input class="form-control totalUSD" min="0"
                                                        name="totalUSD" readonly></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @push('modal')
                                <div id="other_item_modal" class="modal fade" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-green text-white">
                                                <h5 class="modal-title"><span class="mm">အခြားပစ္စည်း
                                                    </span><span class="eng">Other item
                                                    </span></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form class="modal-body">
                                                <div id="otherItemError">

                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-12">
                                                        <fieldset class="form-group">
                                                            <label><span class="mm">ပစ္စည်းအမည်
                                                                </span><span class="eng">Item name</span>
                                                            </label>
                                                            <input id="other_item_dscp" class="form-control mt-2" required>
                                                        </fieldset>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-6">
                                                        <fieldset class="form-group">
                                                            <label><span class="mm">မြန်မာကျပ်ငွေ
                                                                </span><span class="eng">Myanmar Kyats</span>
                                                            </label>
                                                            <input id="other_item_mmk" class="form-control mmk mt-2"
                                                                required>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-6">
                                                        <fieldset class="form-group">
                                                            <label><span class="mm">အမေရိကန်ဒေါ်လာ
                                                                </span><span class="eng">Total USD</span>
                                                            </label>
                                                            <input id="other_item_usd" class="form-control usd mt-2"
                                                                required>
                                                        </fieldset>
                                                    </div>
                                                </div>
                                            </form>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button id="saveItemBtn" type="button" class="btn btn-primary"
                                                    onclick="addCapitalOther()">Save</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endpush
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <span class="mm">ချေးငွေဆိုင်ရာအချက်အလက်<span
                                            class="text-danger">(*ချေးငွေများယူထားခြင်းများရှိပါကဖြည့်သွင်းရန်လိုပါသည်)</span>
                                    </span><span class="eng">Loan Information<span class="text-danger">(*Must fill if
                                            you get loan)</span>
                                    </span>
                                    <br>
                                    <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#loan_info"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></a>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table-bordered table text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <span class="mm">ချေးငွေအမျိုးအစား</span> <span
                                                                    class="eng">Loan Type</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ပြည်တွင်း/ပြည်ပချေးငွေ</span> <span
                                                                    class="eng">Foreign /Local Loan</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ချေးယူမည့်အဖွဲ့အစည်း</span> <span
                                                                    class="eng">Name of Lender</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ချေးငွေပမာဏ</span> <span
                                                                    class="eng">Loan Amount</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">အတိုးနှုန်း</span> <span
                                                                    class="eng">Interest Rate per annum</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ငွေကြေး</span><span
                                                                    class="eng">currency</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm">ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်ပါဝင်သည့်
                                                                    ချေးငွေစာချုပ်</span> <span class="eng">Loan
                                                                    Agreement including Repayment schedule</span>
                                                            </th>
                                                            <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                    class="eng">Action</span>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="loanInfoTable">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <b><span class="mm"> နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</span>
                                        <span class="eng">Period for foreign capital to be brought in</span></b>
                                    <br>
                                    <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-2"
                                        data-bs-toggle="modal" data-bs-target="#foreignCapital_info"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></a>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table-bordered table text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <span class="mm">အကြောင်းအရာ</span><span
                                                                    class="eng">Information</span>
                                                            </th>
                                                            <th>
                                                                <span
                                                                    class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ
                                                                    (မှ)
                                                                </span><span class="eng">Foreign capital to be
                                                                    brought(From)</span>
                                                            </th>
                                                            <th>
                                                                <span
                                                                    class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ
                                                                    (ထိ)
                                                                </span><span class="eng">Foreign capital to be
                                                                    brought(To)</span>
                                                            </th>
                                                            <th>
                                                                <span class="mm"><span
                                                                        class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်သက်တမ်း
                                                                    </span>
                                                                    <span class="eng">Foreign capital to be brought
                                                                        period</span></span>
                                                            </th>
                                                            <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                    class="eng">Action</span>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="foreignCapitalTable">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="row">
                                <div class="col-md-12 mt-3">
                                    <b><span class="mm">ပေးပို့သူအချက်အလက်
                                        </span><span class="eng"> Transfer Information
                                        </span></b>
                                    <br>
                                    <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-2"
                                        data-bs-toggle="modal" data-bs-target="#transfer_info"><i
                                            class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                            class="eng">Add</span></a>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered ">
                                                    <thead>
                                                        <tr>
                                                            <th class="sorting">
                                                                <span class="mm">ပေးပို့သူအမျိုးအစား</span> <span
                                                                    class="eng">Type of Transferee</span>
                                                            </th>
                                                            <th class="sorting">
                                                                <span class="mm">အမည်</span> <span
                                                                    class="eng">Name</span>
                                                            </th>
                                                            <th class="sorting">
                                                                <span class="mm">ပမာဏ(အမေရိကန်ဒေါ်လာ)</span> <span
                                                                    class="eng">Amount (In USD)</span>
                                                            </th>
                                                            <th class="sorting sorting_asc">
                                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                    class="eng">Action</span>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="transferInfoTable">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div>
                                <p class="text-danger">
                                    <span class="eng">Have you ever invested before?</span>
                                    <span class="mm">ယခင်ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့ဖူးခြင်းရှိပါသလား။</span>
                                </p>
                                <div class="form-check form-check-inline ms-2">
                                    <input id="reinvestYes" class="form-check-input" type="radio" name="reinvest"
                                        value="1" {{ $profile->status == 2 ? 'disabled' : '' }} {{ $reinvest != 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="reinvestYes">
                                        Yes
                                    </label>
                                </div>
                                <div class="form-check form-check-inline ms-2">
                                    <input id="reinvestNo" class="form-check-input" type="radio" name="reinvest"
                                        value="0" {{ $profile->status == 2 ? 'disabled' : '' }} {{ $reinvest == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="reinvestNo">
                                        No
                                    </label>
                                </div>
                            </div>

                            <div id="reinvestDiv" class="{{ $reinvest != 0 ? '' : 'd-none' }} mt-2">
                                <button type="button"
                                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                    data-bs-toggle="modal" data-bs-target="#ReinvestModal">
                                    <i class="fa fa-plus-circle"></i>
                                    <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                </button>
                                <table class="table-bordered table text-center">
                                    <thead>
                                        <tr>
                                            <th><span class="eng">Budget Year</span><span
                                                    class="mm">အမြတ်ငွေရရှိခဲ့သည့် ဘဏ္ဍာနှစ်</span></th>
                                            <th><span class="eng">Reinvestment Budget Year</span><span
                                                    class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် ဘဏ္ဍာနှစ်</span></th>
                                            <th><span class="eng">Reinvestment Profit</span><span
                                                    class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် အမြတ်ငွေ</span></th>
                                            {{-- <th><span class="eng">Tax-incentive approved budget year</span><span
                                                    class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ခွင့်ပြုခဲ့သည့် ဘဏ္ဍာနှစ်</span>
                                            </th>
                                            <th><span class="eng">Tax-incentive budget year</span><span
                                                    class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ</span></th>
                                            <th><span class="eng">Tax-incentive Profit</span><span
                                                    class="mm">ရရှိခဲ့သည့်အမြတ်ငွေ</span></th> --}}
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="reinvestTbody">

                                    </tbody>
                                </table>
                            </div>
                            {{-- Tranfer Currency --}}
                            <div>
                                <p class="text-danger">
                                    <span class="eng">Have you transferred foreign currency?</span>
                                    <span class="mm">နိုင်ငံခြားငွေ လွှဲပြောင်းခဲ့ခြင်း ရှိပါသလား။</span>
                                </p>
                                <div class="form-check form-check-inline ms-2">
                                    <input id="tranferYes" class="form-check-input" type="radio" name="tranferCur"
                                        value="1" {{ $transfer != 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tranferYes">
                                        Yes
                                    </label>
                                </div>
                                <div class="form-check form-check-inline ms-2">
                                    <input id="tranferNo" class="form-check-input" type="radio" name="tranferCur"
                                        value="0" {{ $transfer == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tranferNo">
                                        No
                                    </label>
                                </div>
                            </div>
                            <div id="transferDiv" class="mt-2 {{ $transfer != 0 ? '' : 'd-none' }}">
                                <button type="button"
                                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                    data-bs-toggle="modal" data-bs-target="#transferModal">
                                    <i class="fa fa-plus-circle"></i>
                                    <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                </button>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>လွှဲပြောင်းခဲ့သည့် ဘဏ္ဍာနှစ်</th>
                                            <th>လွှဲပြောင်းခဲ့သည့် ပမာဏ</th>
                                            <th>ငွေအမျိုးအစား</th>
                                            <th>လွှဲပြောင်းလက်ခံ သူအမည်</th>
                                            <th>လွှဲပြောင်း လက်ခံသည့် နိုင်ငံ</th>
                                            <th>လုပ် ဆောင်ချက်</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tranferBody">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div id="land" class="tabcontent">
                        <div class="container mb-5">
                            <h3 class="my-4 text-center"><span
                                    class="mm">ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ(လုပ်ငန်းတည်နေရာ)</span><span
                                    class="eng">Land Data</span></h3>

                            <button id="btnAdd" type="button"
                                class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mb-1"><i
                                    class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
                                    class="eng">Add</span></button>
                            <table id="landTable" class="table-bordered nowrap table text-center"
                                style="width: 100%; overflow-x: scroll">
                                <thead>
                                    <tr>
                                        <td width="10%" rowspan="2" style="text-align:center;font-weight:bold;">
                                            <span class="mm">လုပ်ဆောင်ချက်</span>
                                            <span class="eng">Action</span>
                                        </td>
                                        <td colspan="2" style="text-align:center;font-weight:bold">
                                            <span class="eng">Period of land grant validity</span>
                                            <span class="mm">မြေငှားခွင့်ပြုသည့်ကာလ</span>
                                        </td>
                                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                                            <span class="eng">Detail Address</span>
                                            <span class="mm">လိပ်စာအသေးစိတ်</span>
                                        </td>
                                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                                            <span class="eng">Land Area(Acres)</span>
                                            <span class="mm">မြေဧရိယာ</span>
                                        </td>
                                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                                            <span class="eng">Lease Price per one year</span>
                                            <span class="mm">တစ်နှစ်စာငှားရမ်းမည့်တန်ဖိုး</span>
                                        </td>
                                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                                            <span class="eng">Lease Price per one month</span>
                                            <span class="mm">တစ်လစာငှားရမ်းမည့်တန်ဖိုး</span>
                                        </td>
                                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                                            <span class="eng">Currency</span>
                                            <span class="mm">ငွေကြေးပုံစံ</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;font-weight:bold;width:20%">
                                            <span class="mm">စတင်သောနေ့</span>
                                            <span class="eng">Start Date</span>
                                        </td>
                                        <td style="text-align:center;font-weight:bold;width:20%">
                                            <span class="mm">ပြီးဆုံးသောနေ့</span>
                                            <span class="eng">End Date</span>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody id="landInfo">

                                </tbody>
                            </table>
                            <div id="landDiv">
                                <div class="bg-green">
                                    <span class="p-2 text-white">New Location</span>
                                    <button id="cancelBtn" type="button" class="btn p-2" value=""
                                        style="margin-left: 55em;"><i class="fa fa-times"></i> </button>
                                </div>
                                <div class="p-4" style="border: 1px solid green;">
                                    <ul id="landError">
                                    </ul>
                                    <div class="row">
                                        <h5><span class="mm">မြေပိုင်ရှင်</span><span class="eng">Owner of
                                                Land</span></h5>
                                        <div class="col-12">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ပိုင်ရှင်အမျိုးအစား
                                                    </span><span class="eng">Owner of Land</span></label>
                                                <select id="landOwnerType" class="form-control landOwnerType mt-2"
                                                    name="landOwnerType"
                                                    @if ($profile->status == 2) disabled @endif>
                                                    @foreach ($ownerTypes as $val)
                                                        <option value="{{ $val->id }}">{{ $val->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div id="LandInd" class="row landIndividaul mt-3">
                                        <div class="col-12">
                                            <fieldset class="form-group">
                                                <label><span class="mm">မြေပိုင်ရှင်အမည်
                                                    </span><span class="eng">Name of current administrator of
                                                        land/building</span></label>
                                                <input id="landIndName" class="form-control mt-2" name="landIndName">
                                        </div>
                                    </div>
                                    <div class="row landCompany mt-3">
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ကုမ္ပဏီအမည်
                                                    </span><span class="eng">Company Name</span></label>
                                                <input id="landComName" class="form-control mt-2" name="landComName">
                                            </fieldset>
                                        </div>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                                    </span><span class="eng">Company Registration No</span></label>
                                                <input id="landComReg" class="form-control mt-2" name="landComReg">
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="row landGov mt-3">
                                        <div class="col-12">
                                            <fieldset class="form-group">
                                                <label><span class="mm">အစိုးရဌာနအမည်
                                                    </span><span class="eng">Government Name</span></label>
                                                <input id="landGovName" class="form-control mt-2" name="landGovName">
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="row landContact mt-3">
                                        <h6><span class="mm">မြေ/အဆောက်အအုံနှင့်စပ်လျဉ်း၍ ဆက်သွယ်ရမည့်
                                                ပုဂ္ဂိုလ်</span><span class="eng">Contact Information</span></h6>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span class="mm">အမည်
                                                    </span><span class="eng">Name</span></label>
                                                <input id="landContactName" class="form-control mt-2"
                                                    name="landContactName">
                                            </fieldset>
                                        </div>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span class="mm">အလုပ်အကိုင်
                                                    </span><span class="eng">Job</span></label>
                                                <input id="landContactPosition" class="form-control mt-2"
                                                    name="landContactPosition">
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ဖုန်းနံပါတ်
                                                    </span><span class="eng">Phone Number</span></label>
                                                <input id="landContactPhone" class="form-control mt-2"
                                                    name="landContactPhone">
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <fieldset class="form-group">
                                                <label><span class="mm">အီးမေးလ်လိပ်စာ
                                                    </span><span class="eng">Email</span></label>
                                                <input id="landContactEmail" class="form-control mt-2"
                                                    name="landContactEmail">
                                            </fieldset>
                                        </div>
                                    </div>
                                    {{-- finance error 2 --}}
                                    {{-- modal start --}}
                                    {{-- <div class="modal fade" id="LandModal" tabindex="-1" role="dialog"
                                        aria-labelledby="LandModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document"
                                            style="min-width: 70%;">
                                            <div class="modal-content">
                                                <div class="modal-header text-white" style="background-color: #00ab46;">
                                                    <h5 class="modal-title-machine" id="exampleModalLabel">
                                                        <i class="fa fa-user-o" aria-hidden="true"></i>
                                                        <span class="mm">မြေဧရိယာနှင့်မြေငှားသက်တမ်းကာလ</span>
                                                        <span class="eng">Land rights authorization period and Land
                                                            Area</span>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body row container">
                                                    <ul id="errorLandRightAndArea">
                                                    </ul>
                                                    <div class="row mt-3">
                                                        <h5><span class="mm">မြေငှားသက်တမ်းကာလ</span><span
                                                                class="eng">Land rights authorization period</span>
                                                        </h5>
                                                        <div class="col-6">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                                                    </span><span class="eng">Land rights authorization
                                                                        period Start Date </span></label>
                                                                <input type="date" class="form-control mt-2"
                                                                    name="landRentFrom" id="landRentFrom"
                                                                    onchange="calculateLandLeasePeriod()">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-6">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                                                    </span><span class="eng">Land rights authorization
                                                                        period End Date</span></label>
                                                                <input type="date" class="form-control mt-2"
                                                                    name="landRentTo" id="landRentTo" readonly>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-4">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">နှစ်
                                                                    </span><span class="eng">Land rights authorization
                                                                        period</span></label>
                                                                <input class="form-control mt-2"
                                                                    name="leasePeriod_year" id="leasePeriod_year"
                                                                    onchange="calculateLandLeasePeriod()">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-4">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">လ
                                                                    </span><span class="eng">Land rights authorization
                                                                        period</span></label>
                                                                <input class="form-control mt-2"
                                                                    name="leasePeriod_month" id="leasePeriod_month"
                                                                    onchange="calculateLandLeasePeriod()">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-4">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">ရက်
                                                                    </span><span class="eng">Land rights authorization
                                                                        period</span></label>
                                                                <input class="form-control mt-2"
                                                                    name="leasePeriod_date" id="leasePeriod_date"
                                                                    onchange="calculateLandLeasePeriod()">
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <h5><span class="mm">တည်နေရာ</span><span
                                                                class="eng">Land/Building Location</span></h5>
                                                        <div class="col-3">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">ပြည်နယ်/
                                                                        တိုင်းဒေသကြီး</span><span
                                                                        class="eng">Region/State</span></label>
                                                                <select name="landRegion" class="form-control abc"
                                                                    id="regionLandSelect" data-val="1">
                                                                    <option disabled selected>Select Region/State</option>
                                                                    @foreach ($region as $result)
                                                                        <option value="{{ $result->id }}">
                                                                            {{ $result->RegionName }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-3">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">ခရိုင် </span><span
                                                                        class="eng">District </span></label>
                                                                <select name="landDistrict" class="form-control"
                                                                    id="districtLandSelect" required>
                                                                    <option disabled selected>Select District</option>
                                                                    {{-- @foreach ($district as $result)
															<option value="{{$result->id}}">{{$result->DistrictName}}</option>
															@endforeach --}}
                                    {{-- </select>
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-3">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">မြို့နယ်</span><span
                                                                        class="eng">Township</span></label>
                                                                <select name="landTownship" class="form-control"
                                                                    id="townshipLandSelect" required>
                                                                    <option disabled selected>Select Township</option> --}}
                                    {{-- @foreach ($township as $result)
															<option value="{{$result->id}}">{{$result->TownshipName}}</option>
															@endforeach --}}
                                    {{-- </select>
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-3 ">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">ရပ်ကွက်
                                                                    </span><span class="eng">Ward</span></label>
                                                                <input class="form-control mt-2"
                                                                    name="landWard" id="landWard">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">လိပ်စာအသေးစိတ်</span><span
                                                                        class="eng"> Address in Detail </span></label>
                                                                <b class="text-danger">*</b>
                                                                <br />
                                                                <textarea class="form-control" name="landAddress" id="landAddress"></textarea>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <h6 class="mt-3"><span class="mm ">တည်နေရာသည် သက်ဆိုင်ရာ
                                                            ဇုန်အတွင်း ရှိ၊ မရှိ ဖော်ပြပါ။</span><br>
                                                        <div class="form-check form-check-inline my-2">
                                                            <input class="form-check-input checkZone" type="radio"
                                                                name="checkZone" id="zoneYes" value="1">
                                                            <label class="form-check-label" for="zoneYes">Yes</label>
                                                        </div>
                                                        <div class="form-check form-check-inline my-2">
                                                            <input class="form-check-input checkZone" type="radio"
                                                                name="checkZone" id="zoneNo" checked
                                                                value="0">
                                                            <label class="form-check-label" for="zoneNo">No</label>
                                                        </div>
                                                        <div class="row mt-1 d-none" id="zoneDiv">
                                                            <div class="col-6 mt-2 ">
                                                                <fieldset class="form-group">
                                                                    <label><span class="mm">ပြည်နယ်/
                                                                            တိုင်းဒေသကြီး</span><span
                                                                            class="eng">Region/State</span></label>
                                                                    <select name="businessRegion"
                                                                        class="form-control mt-2 businessRegion">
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
                                                                    <label><span class="mm">စီးပွားရေး
                                                                            ဇုန်</span><span class="eng">Zoning
                                                                            Area</span></label>
                                                                    <select name="businessZone"
                                                                        class="form-control mt-2 businessZone" disabled
                                                                        id="businessZone">

                                                                    </select>
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div class="row mt-3">
                                                            <h5><span class="mm"> မြေဧရိယာ</span><span
                                                                    class="eng">Land Area</span></h5>
                                                            <div class="col-6">
                                                                <fieldset class="form-group">
                                                                    <label><span
                                                                            class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span
                                                                            class="eng"> Land Area(In Acres)
                                                                        </span></label> <b class="text-danger">*</b>
                                                                    <input class="form-control mt-2"
                                                                        name="landArea" id="landArea">
                                                                </fieldset>
                                                            </div>
                                                            <div class="col-6">
                                                                <fieldset class="form-group">
                                                                    <label><span class="mm">မြေအမျိုးအစား</span><span
                                                                            class="eng"> Type of Land </span></label>
                                                                    <b class="text-danger">*</b>
                                                                    <input id="landType" type="text" class="form-control mt-2"
                                                                    name="landType">
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-3">
                                                            <div class="col-5">
                                                                <fieldset class="form-group">
                                                                    <label><span
                                                                            class="mm">မြေငှားရမ်းခနှုန်းထား</span><span
                                                                            class="eng"> Land/Building Lease Rate (Per
                                                                            Year)</span></label> <b
                                                                        class="text-danger">*</b>
                                                                    <input class="form-control mt-2"
                                                                        name="landLeasePriceYear"
                                                                        id="landLeasePriceYear">
                                                                </fieldset>
                                                            </div>
                                                            <div class="col-2">
                                                                <label></label>
                                                                <select class="form-select mt-2" name="paymentType"
                                                                    id="paymentType">
                                                                    <option value="1">Per Year</option>
                                                                    <option value="2">Per Month</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-2">
                                                                <label></label>
                                                                <select class="form-control form-select mt-2"
                                                                                        id="currency">
                                                                    @foreach ($currencies as $val)
                                                                        <option value="{{ $val->id }}">
                                                                            {{ $val->type }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="button"
                                                        class="btn btn-success addlandRightAndArea">Save</button>
                                                    <button type="button"
                                                        class="btn btn-success landRightAndAreaUpdate d-none">Update</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
======= --}}

                                    <div class="col-md-12 mt-3">
                                        <span class="mm">မြေငှားသက်တမ်းကာလ
                                            <span
                                                class="text-danger">(*သက်တမ်းတိုးခဲ့ပါကတိုးခဲ့သည်များကိုပါထည့်သွင်းရန်)</span>
                                        </span>
                                        <span class="eng">Land rent period<span class="text-danger">(*Including
                                                previous
                                                land rent period)</span>
                                        </span>
                                        <br>
                                        <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-1"
                                            data-bs-toggle="modal" data-bs-target="#LandRentModal"><i
                                                class="fa fa-plus-circle"></i> <span
                                                class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span></a>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <table class="table-bordered table text-center">
                                                        <thead>
                                                            <tr>
                                                                <th>
                                                                    <span class="mm">အကြောင်းအရာ</span>
                                                                    <span class="eng">Information</span>
                                                                </th>
                                                                <th>
                                                                    <span class="mm">မြေငှားသက်တမ်း(စတင်)</span>
                                                                    <span class="eng">Land rent period Start
                                                                        Date</span>
                                                                </th>
                                                                <th>
                                                                    <span class="mm">မြေငှားသက်တမ်း(အထိ)</span>
                                                                    <span class="eng">Land rent period End Date</span>
                                                                </th>
                                                                <th>
                                                                    <span class="mm">မြေငှားသက်တမ်းကာလ</span>
                                                                    <span class="eng">Land rent period</span>
                                                                </th>
                                                                <th>
                                                                    <span class="mm">လုပ်ဆောင်ချက်</span>
                                                                    <span class="eng">Action</span>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="LandRentTable">

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="LandRentModal" class="modal fade" tabindex="-1" role="dialog"
                                        aria-labelledby="LandModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document"
                                            style="min-width: 70%;">
                                            <div class="modal-content">
                                                <div class="modal-header text-white" style="background-color: #00ab46;">
                                                    <h5 id="exampleModalLabel" class="modal-title-machine">
                                                        <i class="fa fa-user-o" aria-hidden="true"></i>
                                                        <span class="mm">မြေငှားသက်တမ်းကာလ</span>
                                                        <span class="eng">Land rent period</span>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body row container">
                                                    <div id="errorLandRent">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <h5>
                                                                <span class="mm">မြေငှားသက်တမ်းကာလ</span>
                                                                <span class="eng">Land rights period</span>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-12">
                                                            <fieldset class="form-group">
                                                                <label><span
                                                                        class="mm">မြေငှားသက်တမ်းကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                                                    </span><span class="eng">Information of Land rights
                                                                        period</span>
                                                                </label>
                                                                <select id="landRentInformation" class="form-control"
                                                                    name="landRentInformation">
                                                                    <option value="">Select</option>
                                                                    <option class="eng" value="0">As Per
                                                                        Proposal</option>
                                                                    <option class="mm" value="0">မူလ</option>
                                                                    <option class="eng" value="1">First Time
                                                                        Extenstion</option>
                                                                    <option class="mm" value="1">ပထမအကြိမ်
                                                                    </option>
                                                                    <option class="eng" value="2">Second Times
                                                                        Extenstion</option>
                                                                    <option class="mm" value="2">ဒုတိယအကြိမ်
                                                                    </option>
                                                                    <option class="eng" value="3">Another
                                                                        Extension</option>
                                                                    <option class="mm" value="3">ထပ်တိုး
                                                                    </option>
                                                                </select>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-6">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                                                    </span><span class="eng">Land rent period Start
                                                                        Date </span></label>
                                                                <input id="landRentFrom" type="date"
                                                                    class="form-control mt-2" name="landRentFrom">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-6">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                                                    </span><span class="eng">Land rent period End
                                                                        Date</span></label>
                                                                <input id="landRentTo" type="date"
                                                                    class="form-control mt-2" name="landRentTo"
                                                                    readonly>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-4">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">နှစ်
                                                                    </span><span class="eng">Year</span></label>
                                                                <input id="leasePeriod_year" type="number"
                                                                    min="0" class="form-control mt-2"
                                                                    name="leasePeriod_year"
                                                                    onchange="calculateLandLeasePeriod()">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-4">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">လ
                                                                    </span><span class="eng">Month</span></label>
                                                                <input id="leasePeriod_month" type="number"
                                                                    min="0" class="form-control mt-2"
                                                                    name="leasePeriod_month"
                                                                    onchange="calculateLandLeasePeriod()">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-4">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">ရက်
                                                                    </span><span class="eng">Day</span></label>
                                                                <input id="leasePeriod_date" type="number"
                                                                    min="0" class="form-control mt-2"
                                                                    name="leasePeriod_date"
                                                                    onchange="calculateLandLeasePeriod()">
                                                                <input id="land_rent_land_id" type="hidden"
                                                                    name="land_rent_land_id" class="land_id"
                                                                    value="">
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-success addlandRent"
                                                        onclick="calculateLandLeasePeriod()">Save</button>
                                                    <button type="button"
                                                        class="btn btn-success landRightAndAreaUpdate d-none">Update</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="row mt-3">
										<h5><span class="mm">မြေငှားသက်တမ်းကာလ</span><span
												class="eng">Land rights authorization period</span>
										</h5>
										<div class="col-6">
											<fieldset class="form-group">
												<label><span class="mm">မြေငှားသက်တမ်း(စတင်)
													</span><span class="eng">Land rights authorization
														period Start Date </span></label>
												<input type="date" class="form-control mt-2"
													name="landRentFrom" id="landRentFrom"
													onchange="calculateLandLeasePeriod()">
											</fieldset>
										</div>
										<div class="col-6">
											<fieldset class="form-group">
												<label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
													</span><span class="eng">Land rights authorization
														period End Date</span></label>
												<input type="date" class="form-control mt-2"
													name="landRentTo" id="landRentTo" readonly>
											</fieldset>
										</div>
									</div>
									<div class="row mt-3">
										<div class="col-4">
											<fieldset class="form-group">
												<label><span class="mm">နှစ်
													</span><span class="eng">Land rights authorization
														period</span></label>
												<input class="form-control mt-2"
													name="leasePeriod_year" id="leasePeriod_year"
													onchange="calculateLandLeasePeriod()">
											</fieldset>
										</div>
										<div class="col-4">
											<fieldset class="form-group">
												<label><span class="mm">လ
													</span><span class="eng">Land rights authorization
														period</span></label>
												<input class="form-control mt-2"
													name="leasePeriod_month" id="leasePeriod_month"
													onchange="calculateLandLeasePeriod()">
											</fieldset>
										</div>
										<div class="col-4">
											<fieldset class="form-group">
												<label><span class="mm">ရက်
													</span><span class="eng">Land rights authorization
														period</span></label>
												<input class="form-control mt-2"
													name="leasePeriod_date" id="leasePeriod_date"
													onchange="calculateLandLeasePeriod()">
											</fieldset>
										</div>
									</div> --}}
                                    <div class="row mt-3">
                                        <h5><span class="mm">တည်နေရာ</span><span class="eng">Land/Building
                                                Location</span></h5>
                                        <div class="col-3">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ပြည်နယ်/
                                                        တိုင်းဒေသကြီး</span><span
                                                        class="eng">Region/State</span></label>
                                                <select id="regionLandSelect" name="landRegion"
                                                    class="form-control abc" data-val="1">
                                                    <option disabled selected>Select Region/State</option>
                                                    @foreach ($region as $result)
                                                        <option value="{{ $result->id }}">
                                                            {{ $result->RegionName }}</option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-3">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ခရိုင် </span><span class="eng">District
                                                    </span></label>
                                                <select id="districtLandSelect" name="landDistrict"
                                                    class="form-control" required>
                                                    <option disabled selected>Select District</option>
                                                    {{-- @foreach ($district as $result)
											<option value="{{$result->id}}">{{$result->DistrictName}}</option>
											@endforeach --}}
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-3">
                                            <fieldset class="form-group">
                                                <label><span class="mm">မြို့နယ်</span><span
                                                        class="eng">Township</span></label>
                                                <select id="townshipLandSelect" name="landTownship"
                                                    class="form-control" required>
                                                    <option disabled selected>Select Township</option>
                                                    {{-- @foreach ($township as $result)
											<option value="{{$result->id}}">{{$result->TownshipName}}</option>
											@endforeach --}}
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-3">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ရပ်ကွက်
                                                    </span><span class="eng">Ward</span></label>
                                                <input id="landWard" class="form-control" name="landWard">
                                            </fieldset>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label><span class="mm">လိပ်စာအသေးစိတ်</span><span class="eng">
                                                        Address in Detail </span></label>
                                                <b class="text-danger">*</b>
                                                <br />
                                                <textarea id="landAddress" class="form-control" name="landAddress"></textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <br>
                                    <h6 class="mt-3">
                                        <span class="mm">တည်နေရာသည် သက်ဆိုင်ရာ
                                            ဇုန်အတွင်း ရှိ၊ မရှိ ဖော်ပြပါ။</span>
                                        <span class="eng">Is location located in specific zone?</span>
                                    </h6>

                                    <br>
                                    <div class="form-check form-check-inline mb-2">
                                        <input id="zoneYes" class="form-check-input checkZone" type="radio"
                                            name="checkZone" value="1">
                                        <label class="form-check-label" for="zoneYes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-2">
                                        <input id="zoneNo" class="form-check-input checkZone" type="radio"
                                            name="checkZone" checked value="0">
                                        <label class="form-check-label" for="zoneNo">No</label>
                                    </div>
                                    <div id="zoneDiv" class="row d-none mt-1">
                                        <div class="col-6 mt-2">
                                            <fieldset class="form-group">
                                                <label><span class="mm">ပြည်နယ်/
                                                        တိုင်းဒေသကြီး</span><span
                                                        class="eng">Region/State</span></label>
                                                <select name="businessRegion" class="form-control businessRegion mt-2">
                                                    <option value="">Select</option>
                                                    @foreach ($region as $result)
                                                        <option value="{{ $result->id }}">
                                                            {{ $result->RegionName }}</option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 BZone mt-2">
                                            <fieldset class="form-group">
                                                <label><span class="mm">စီးပွားရေး
                                                        ဇုန်</span><span class="eng">Zoning
                                                        Area</span></label>
                                                <select id="businessZone" name="businessZone"
                                                    class="form-control businessZone mt-2" disabled>

                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <br>
                                    <div id="LandAreaModal" class="modal fade" tabindex="-1" role="dialog"
                                        aria-labelledby="LandModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document"
                                            style="min-width: 70%;">
                                            <div class="modal-content">
                                                <div class="modal-header text-white" style="background-color: #00ab46;">
                                                    <h5 id="exampleModalLabel" class="modal-title-machine">
                                                        <i class="fa fa-user-o" aria-hidden="true"></i>
                                                        <span class="mm">မြေဧရိယာ</span>
                                                        <span class="eng">Land Aera</span>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body row container">
                                                    <div id="errorLandArea">

                                                    </div>
                                                    <div class="row">
                                                        <h5><span class="mm">မြေဧရိယာ</span><span
                                                                class="eng">Land Area</span></h5>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-12">
                                                            <fieldset class="form-group">
                                                                <label><span
                                                                        class="mm">မြေငှားသက်တမ်းကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                                                    </span><span class="eng">Information of Land rights
                                                                        period</span>
                                                                </label>
                                                                <select id="landAeraInformation" class="form-control"
                                                                    name="landAreaInformation">
                                                                    <option value=" ">Select</option>
                                                                    <option class="eng" value="0">As Per
                                                                        Proposal</option>
                                                                    <option class="mm" value="0">မူလ</option>
                                                                    <option class="eng" value="1">First Time
                                                                        Extenstion</option>
                                                                    <option class="mm" value="1">ပထမအကြိမ်
                                                                    </option>
                                                                    <option class="eng" value="2">Second Times
                                                                        Extenstion</option>
                                                                    <option class="mm" value="2">ဒုတိယအကြိမ်
                                                                    </option>
                                                                    <option class="eng" value="3">Another
                                                                        Extension</option>
                                                                    <option class="mm" value="3">ထပ်တိုး
                                                                    </option>
                                                                </select>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-6">
                                                            <fieldset class="form-group">
                                                                <label><span
                                                                        class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span
                                                                        class="eng"> Land Area(In Acres)
                                                                    </span></label> <b class="text-danger">*</b>
                                                                <input id="landArea" class="form-control mt-2"
                                                                    name="landArea">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-6">
                                                            <fieldset class="form-group">
                                                                <label><span class="mm">မြေအမျိုးအစား</span><span
                                                                        class="eng"> Type of Land </span></label>
                                                                <b class="text-danger">*</b>
                                                                <input id="landType" type="text" class="form-control mt-2"
                                                                name="landType">
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-6">
                                                            <fieldset class="form-group">
                                                                <label><span
                                                                        class="mm">မြေငှားရမ်းခနှုန်းထား</span><span
                                                                        class="eng"> Land/Building Lease Rate (Per
                                                                        Year)</span></label> <b class="text-danger">*</b>
                                                                <input id="landLeasePrice" type="number"
                                                                    min="0" class="form-control mt-2"
                                                                    name="landLeasePrice">
                                                            </fieldset>
                                                        </div>
                                                        <div class="col-3">
                                                            <label><span
                                                                            class="mm">မြေငှားရမ်းခပေးချေမှု</span><span
                                                                            class="eng"> Payment Type</span></label>
                                                            <select id="paymentType" class="form-select mt-2"
                                                                name="paymentType">
                                                                <option value="1">Per Year</option>
                                                                <option value="2">Per Month</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-3">
                                                            <label><span
                                                                            class="mm">ငွေကြေး</span><span
                                                                            class="eng"> Currency</span></label>
                                                            <select id="currency_id"
                                                                class="form-control form-select mt-2">
                                                                @foreach ($currencies as $val)
                                                                    <option value="{{ $val->id }}">
                                                                        {{ $val->type }}</option>
                                                                @endforeach
                                                            </select>
                                                            <input id="land_area_land_id" type="hidden"
                                                                name="land_area_land_id" class="land_id"
                                                                value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="button"
                                                        class="btn btn-success addLandArea">Save</button>
                                                    <button type="button"
                                                        class="btn btn-success addLandAreaUpdate d-none">Update</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- end modal --}}
                                    <div id="LandAeraTable" class="row">
                                        <div class="col-md-12 mt-3">
                                            <h5>
                                                <span class="mm">
                                                    မြေဧရိယာ
                                                    <span class="text-danger">(*မြေဧရိယာတိုးချဲ့ခဲ့ပါက ဖော်ပြရန်)</span>
                                                </span>
                                                <span class="eng">
                                                    Land Area
                                                    <span class="text-danger">(*Including previous land aera
                                                        extend)</span>
                                                </span>
                                            </h5>
                                            <button id="landNewBtn" type="button"
                                                class="btn btn-sm btn-success {{ $profile->status != 0 ? 'd-none' : '' }} my-1"
                                                data-bs-toggle="modal" data-bs-target="#LandAreaModal"><i
                                                    class="fa fa-plus-circle"></i> <span
                                                    class="mm">အသစ်ထည့်ပါ</span><span
                                                    class="eng">Add</span></button>
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <table class="table-bordered table text-center">
                                                            <thead class="align-middle">
                                                                <tr>
                                                                    <th class="sorting">
                                                                        <span class="mm">အကြောင်းအရာ</span> <span
                                                                            class="eng">Information</span>
                                                                    </th>
                                                                    <th class="sorting" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1">
                                                                        <span class="mm">အကျယ်အဝန်း(ဧက)</span> <span
                                                                            class="eng">Area(In Acres)</span>
                                                                    </th>
                                                                    <th class="sorting">
                                                                        <span class="mm">မြေအမျိုးအစား</span> <span
                                                                            class="eng">Type of Land</span>
                                                                    </th>
                                                                    <th id="buildingActionCol"
                                                                        class="sorting sorting_asc" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" aria-sort="ascending">
                                                                        <span class="mm">မြေငှားရမ်းခနှုန်းထား</span>
                                                                        <span class="eng">Land/Building Lease Rate (Per
                                                                            Year) </span>
                                                                    </th>
                                                                    {{-- <th class="sorting sorting_asc"
                                                                        tabindex="0" aria-controls="DirectorTbl"
                                                                        rowspan="1" colspan="1"
                                                                        aria-sort="ascending"
                                                                        id="buildingActionCol">
                                                                        <span class="mm">ငှားရမ်းမည့်တန်ဖိုး</span>
                                                                        <span class="eng">Lease Price</span>
                                                                    </th> --}}
                                                                    <th id="buildingActionCol"
                                                                        class="sorting sorting_asc" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" aria-sort="ascending">
                                                                        <span class="mm">မြေငှားရမ်းခပေးချေမှု</span>
                                                                        <span class="eng">Payment Type</span>
                                                                    </th>
                                                                    <th id="buildingActionCol"
                                                                        class="sorting sorting_asc" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" aria-sort="ascending">
                                                                        <span class="mm">ငွေကြေး</span> <span
                                                                            class="eng">Currency</span>
                                                                    </th>

                                                                    <th id="buildingActionCol"
                                                                        class="sorting sorting_asc" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" aria-sort="ascending">
                                                                        <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                            class="eng">Action</span>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="landAreaTable">
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row d-none mt-3">
                                        <label class="mb-2"><span class="mm">ငှားရမ်းမည့် ပစ္စည်း </span><span
                                                class="eng"> Rent Types </span></label>
                                        <div class="col-12">
                                            {{-- <div class="form-check">
                                                <input class="form-check-input" type="radio" value="1" id="landCheck" name="rentTypeCheck">
                                                <label class="form-check-label" for="landCheck">
                                                    <span class="eng">Land</span><span class="mm">မြေ</span>
                                                </label>
                                            </div> --}}
                                            <div class="form-check">
                                                <input id="buildingCheck" class="form-check-input" type="radio"
                                                    value="2" name="rentTypeCheck" checked>
                                                <label class="form-check-label" for="buildingCheck">
                                                    <span class="eng">Land and Building</span><span
                                                        class="mm">မြေနှင့်အဆောက်အဦး</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <label class="text-danger mt-2"> <span class="eng">Others</span><span
                                            class="mm">အခြားငှားရမ်းပစ္စည်းများရှိပါသလား</span></label><br>
                                    <div class="form-check form-check-inline my-2">
                                        <input id="otherYes" class="form-check-input" type="radio"
                                            name="otherCheck">
                                        <label class="form-check-label" for="otherYes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline my-2">
                                        <input id="otherNo" class="form-check-input" type="radio"
                                            name="otherCheck" checked>
                                        <label class="form-check-label" for="otherNo">No</label>
                                    </div><br>
                                    <div id="otherRental" class="row d-none">
                                        <label class="mb-2">အခြားငှားရမ်းပစ္စည်း</label>
                                        <input id="others" class="form-control mb-2" name="otherRental">
                                        <input id="land_land_id" type="hidden" name="land_land_id" class="land_id"
                                            value="">
                                    </div>
                                    <!-- finance error no1 -->
                                    <div id="buildingTable" class="row">
                                        <div class="col-md-12 mt-3">
                                            <h5><span class="mm"> အဆောက်အဦးအချက်အလက်</span><span
                                                    class="eng">Building Information</span></h5>
                                            <button id="buildingNewBtn" type="button"
                                                class="btn btn-sm btn-success {{ $profile->status != 0 ? 'd-none' : '' }} my-1"
                                                data-bs-toggle="modal" data-bs-target="#building_info"><i
                                                    class="fa fa-plus-circle"></i> <span
                                                    class="mm">အသစ်ထည့်ပါ</span><span
                                                    class="eng">Add</span></button>
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <table class="table-bordered table text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th class="sorting">
                                                                        <span class="mm">အရေအတွက်</span> <span
                                                                            class="eng">Quantity</span>
                                                                    </th>
                                                                    <th class="sorting" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" style="width: 134px;">
                                                                        <span class="mm">အတိုင်းအတာ</span> <span
                                                                            class="eng">Dimension</span>
                                                                    </th>
                                                                    <th class="sorting" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" style="width: 134px;">
                                                                        <span class="mm">ဧရိယာ</span> <span
                                                                            class="eng">Area</span>
                                                                    </th>
                                                                    <th class="sorting">
                                                                        <span class="mm">အလွှာ</span> <span
                                                                            class="eng">Floor</span>
                                                                    </th>
                                                                    <th id="buildingActionCol" width="10%"
                                                                        class="sorting sorting_asc" tabindex="0"
                                                                        aria-controls="DirectorTbl" rowspan="1"
                                                                        colspan="1" aria-sort="ascending"
                                                                        style="width: 48px;">
                                                                        <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                            class="eng">Action</span>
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
                                    <div class="row">
                                        <div class="col-md-9"></div>
                                        <div class="col-md-3 text-end">
                                            <button id="landSave" type="button"
                                                class="btn btn-success mt-2">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="permitLandDiv" class="row p-3">
                                <label>
                                    <span class="mm">
                                        Permit တွင်ဖြည့်စွက်မည့် မြေနေရာ အသေးစိတ်
                                        <small class="text-danger">
                                            ** မြေကွက်တစ်ကွက်ထက်ပိုပါက မြေကွက်အမှတ်အား အစဉ်လိုက် ပေါင်းရေးပေးပါရန် **
                                        </small>
                                    </span>
                                    <span class="eng">
                                        Detail Information of Place(s) of Investment Project that will be doscribed on the
                                        Permit/ Endorsement
                                        <small class="text-danger">
                                            ** If the place(s) of Investment project is carried out on more than one plot,
                                            please describe all the plot numbers in order **
                                        </small>
                                    </span>
                                </label>
                                <textarea name="permitLand" class="form-control mt-1" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->permit_land->LandName }}</textarea>
                                <span class="mm">
                                    <small class="text-danger">
                                        ဥပမာ။ အမှတ် ၁၅၀၊ ၁၅၄၊ ၁၅၆ မြောင်းတကာစက်မှုဇုန်၊ မှော်ဘီမြို့နယ်၊
                                        ရန်ကုန်တိုင်းဒေသကြီး
                                    </small>
                                </span>
                                <span class="eng">
                                    <small class="text-danger">
                                        Example။ No. 150, 154, 156 Myaung Ta Kar Industrial Zone, Hmawbi Township, Yangon
                                        Region
                                    </small>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div id="Labour" class="tabcontent">
                        <h4 class="mt-2 text-center" style="text-transform: uppercase;"><span
                                class="mm">ဆောင်ရွက်မည့် ရင်းနှီးမြှုပ်နှံမှု ၏ ပထမ (၁၀) နှစ် တွင် ခန့်အပ်ရန်
                                စီစဉ်ထားသောဝန်ထမ်းအင်အား</span>
                            <span class="eng"> Employment plan for the first initial 10 years of investment</span>
                        </h4>
                        <br />
                        <div class="row">
                            <div class="col-md-12">
                                <button id="btnemp" type="button"
                                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#emp_list">
                                    <i class="fa fa-plus-circle"></i>
                                    <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                </button>
                            </div>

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
                            <div class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                <a class="btn btn-success btn-sm {{ $profile->status != 2 || $permittedList <= $appointed ? 'd-none' : '' }}"
                                    style="float: right" href="{{ route('applyOpeningLabour') }}">Add Appointed
                                    Employee</a>
                            </div>
                            <div class="col-md-12" style="overflow-x:scroll;">
                                <div class="dataTables_wrapper form-inline dt-bootstrap">
                                    <table id="InitEmpTbl" class="table-bordered nowrap table"
                                        style="width: 100%; overflow-x: scroll;">
                                        <thead>
                                            <tr>
                                                <th rowspan="3"
                                                    class="sorting sorting_asc {{ $profile->status == 2 ? 'd-none' : '' }}">
                                                    <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                        class="eng">Action</span>
                                                </th>
                                                <th rowspan="3" class="sorting" colspan="1">
                                                    <span class="mm">စဉ်</span> <span class="eng">No</span>
                                                </th>
                                                <th rowspan="3" class="sorting" tabindex="0"
                                                    aria-controls="InitEmpTbl" colspan="1">
                                                    <span class="mm">ဝန်ထမ်းအမျိုးအစား <br> (according to
                                                        ISCO-08)</span> <span class="eng">Employment Classification
                                                        <br>(according to ISCO-08)</span>
                                                </th>
                                                <th colspan="8" style="text-align:center;" rowspan="1"><span
                                                        class="eng">Maximum Employees in 10 Years </span> <span
                                                        class="mm">၁၀နှစ်အတွင်းအများဆုံးခန့်ထားမည့်
                                                        စုစုပေါင်းဝန်ထမ်း</span></th>
                                            </tr>
                                            <tr>
                                                <th colspan="4" style="text-align:center;" rowspan="1">
                                                    <span class="eng">Local Staff </span> <span
                                                        class="mm">မြန်မာနိုင်ငံသား</span>
                                                </th>
                                                <th colspan="4" style="text-align:center;" rowspan="1">
                                                    <span class="eng">Expatriates</span> <span
                                                        class="mm">နိုင်ငံခြားသား</span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="width: 50px;text-align:center;">
                                                    <span class="eng">MIC Approved Quantity </span> <span
                                                        class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                                                </th>
                                                <th style="width: 100px;text-align:center;">
                                                    <span class="eng">Rate of Salary Per Month <br>(MMK)</span> <span
                                                        class="mm">ပျမ်းမျှလစာနှုန်းထား <br>(MMK) </span>
                                                </th>
                                                <th style="width: 50px;text-align:center;">
                                                    <span class="eng">Appointed Employees </span> <span
                                                        class="mm">ခန့်ထားပြီး၀န်ထမ်းအရေအတွက် </span>
                                                </th>
                                                <th style="width: 100px;text-align:center;">
                                                    <span class="eng">Increased Employees </span> <span
                                                        class="mm">တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက် </span>
                                                </th>
                                                <th style="width: 50px;text-align:center;">
                                                    <span class="eng">MIC Approved Quantity </span> <span
                                                        class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                                                </th>
                                                <th style="width: 100px;text-align:center;">
                                                    <span class="eng">Rate of Salary Per Month <br>(USD)</span> <span
                                                        class="mm">ပျမ်းမျှလစာနှုန်းထား <br>(USD) </span>
                                                </th>
                                                <th style="width: 50px;text-align:center;">
                                                    <span class="eng">Appointed Employees </span> <span
                                                        class="mm">ခန့်ထားပြီး၀န်ထမ်းအရေအတွက် </span>
                                                </th>
                                                <th style="width: 100px;text-align:center;">
                                                    <span class="eng">Increased Employees </span> <span
                                                        class="mm">တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက် </span>
                                                </th>

                                            </tr>
                                        </thead>
                                        <tbody class="empTable">

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3" rowspan="1" class="text-center">
                                                    <span class="mm">
                                                        စုစုပေါင်း
                                                    </span> <span class="eng">Total </span>
                                                </th>
                                                <th rowspan="1" colspan="2" class="mmtotal"></th>
                                                <th rowspan="1" colspan="1" class="mmPermit"></th>
                                                <th rowspan="1" colspan="1" class="mmIncrease"></th>

                                                <th rowspan="1" colspan="2" class="forTotal"></th>
                                                <th rowspan="1" colspan="1" class="forPermit"></th>
                                                <th rowspan="1" colspan="1" class="forIncrease"></th>

                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12 pt-3">
                                <h6 class="mt-2"> <span class="mm">မူလအဆိုပြုချက်နှင့်ခန့်ထားပြီးစာရင်း</span>
                                    <span class="eng">MIC Approve List and Appointed List</span> <b> </b>
                                </h6>
                                <table class="table-bordered nowrap mt-3 table">
                                    <thead>
                                        <tr>
                                            <th> <span class="mm">စဉ်</span> <span class="eng">No</span> </th>
                                            <th><span class="mm">ဝန်ထမ်း</span> <span
                                                    class="eng">Employees</span></th>
                                            <th><span class="mm">မူလအဆိုပြု</span> <span class="eng">MIC
                                                    Approved</span></th>
                                            <th><span class="mm">ယခင်တိုးမြှင့်</span> <span class="eng">Previous
                                                    Increased</span></th>
                                            <th><span class="mm">စုစုပေါင်း</span> <span class="eng">Total</span>
                                            </th>
                                            <th><span class="mm">ခန့်ထား</span> <span
                                                    class="eng">Appointed</span></th>
                                            <th><span class="mm">ခန့်ရန်ကျန်</span> <span class="eng">Appointed
                                                    Left</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span class="mm"> (က)</span> <span class="eng">1</span></td>
                                            <td><span class="mm">ပြည်တွင်း</span> <span class="eng">Local</span>
                                            </td>
                                            <td class="mmtotal"></td>

                                            <td class="mmIncrease"></td>
                                            <td class="mmOverallTotal"></td>
                                            <td class="mmPermit"></td>
                                            <td class="mmPermitLeft"></td>
                                        </tr>
                                        <tr>
                                            <td><span class="mm">(ခ)</span> <span class="eng">2</span></td>
                                            <td><span class="mm">ပြည်ပ</span> <span
                                                    class="eng">Expatriates</span> </td>
                                            <td class="forTotal"></td>
                                            <td class="forIncrease"></td>
                                            <td class="forOverallTotal"></td>
                                            <td class="forPermit"></td>
                                            <td class="forPermitLeft"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <input id="localTotal" type="number" hidden>
                        <input id="foreignTotal" type="number" hidden>
                        <div class="errorMsg">
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="mt-2">
                                    <b>
                                        <span class="mm">၁၀နှစ်အတွင်းနှစ်အလိုက်ခန့်ထားမည့်လူဦးရေစာရင်း</span>
                                        <span class="eng">10 years Employment Plan</span>
                                    </b>
                                </h6>
                                <table id="EmpTbl" class="table-bordered nowrap mt-3 table" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">
                                                <span class="mm">နှစ်</span><span class="eng">Year</span>
                                            </th>
                                            <th style="text-align:center;"><span
                                                    class="mm">မြန်မာနိုင်ငံသား</span><span class="eng">Myanmar
                                                    citizens</span></th>
                                            <th style="text-align:center;">
                                                <span class="mm">နိုင်ငံခြားသား</span><span
                                                    class="eng">Foreigners</span>
                                            </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">ပထမနှစ်</span> <span class="eng">
                                                    1<sup>st</sup> Year </span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM1" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear1 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor1" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear1 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">ဒုတိယနှစ် </span> <span class="eng">

                                                    2<sup>nd</sup> Year
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM2" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear2 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor2" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear2 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">တတိယနှစ် </span> <span class="eng">
                                                    3<sup>rd</sup> Year </span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM3" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear3 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor3" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear3 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">စတုထ္ထနှစ် </span> <span class="eng">
                                                    4<sup>th</sup> Year </span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM4" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear4 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor4" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear4 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">ပဥ္စမနှစ် </span> <span class="eng">
                                                    5<sup>th</sup> Year</span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM5" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear5 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor5" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear5 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">ဆဌမနှစ်</span> <span class="eng">
                                                    6<sup>th</sup> Year</span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM6" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear6 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor6" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear6 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">သတ္တမနှစ် </span> <span class="eng">
                                                    7<sup>th</sup> Year</span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM7" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear7 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor7" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear7 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">အဋ္ဌမနှစ် </span> <span class="eng">
                                                    8<sup>th</sup> Year</span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM8" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear8 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor8" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear8 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}> </td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">နဝမနှစ်</span> <span class="eng">
                                                    9<sup>th</sup> Year </span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM9" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear9 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                            </td>
                                            <td><input class="form-control foreign" name="yearFor9" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear9 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                        </tr>
                                        <tr>
                                            <input value="2" type="hidden">
                                            <td>
                                                <span class="mm">ဒသမနှစ်</span> <span class="eng">
                                                    10<sup>th</sup> Year </span>
                                            </td>
                                            <td>
                                                <input class="form-control local" name="yearMM10" tabindex="40"
                                                    type="number" value="{{ $profile->proposal_plans->localYear10 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                {{-- <input class="form-control" name="yearMM10" tabindex="40"
                                                    type="number" id="yearMM10"
                                                    value="{{ $profile->proposal_plans->localYear10 }}"> --}}
                                            </td>
                                            <td>
                                                <input class="form-control foreign" name="yearFor10" tabindex="43"
                                                    type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear10 }}"
                                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                                {{-- <input class="form-control" name="yearFor10" id="yearFor10"
                                                    tabindex="43" type="number"
                                                    value="{{ $profile->proposal_plans->foreignYear10 }}"> --}}
                                            </td>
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

                                            <input value="2" type="hidden">
                                            <td>
                                                <b>
                                                    <span class="mm">ပျမ်းမျှဝန်ထမ်း</span> <span class="eng">
                                                        Average Total Employment </span>
                                                </b>
                                            </td>
                                            <td>
                                                <input id="avgLocal" class="form-control" tabindex="40"
                                                    type="number" value="{{ $avgLocal / 10 }}" disabled>
                                            </td>
                                            <td><input id="avgForeign" class="form-control" tabindex="43"
                                                    type="number" value="{{ $avgForeign / 10 }}" disabled></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="mt-2">
                                    <b>
                                        <span class="mm">လက်ရှိခန့်ထားပြီးနိုင်ငံခြားသားဝန်ထမ်းများ</span>
                                        <span class="eng">Appointed Expatriates</span>
                                    </b>
                                </h6>
                                <button id="btnemp" type="button"
                                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} empCreate"
                                    value="0" data-bs-toggle="modal" data-bs-target="#appointed_list">
                                    <i class="fa fa-plus-circle"></i>
                                    <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                </button>
                                <table class="table-bordered nowrap mt-2 table" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th><label for="" class="mm">စဉ်</label><label for=""
                                                    class="eng">No</label> </th>
                                            <th><label for="" class="mm">အမည်</label><label for=""
                                                    class="eng">Name</label></th>
                                            <th>
                                                <span class="mm">ဝန်ထမ်းရာထူး</span>
                                                <span class="eng">Labour Position</span>
                                            </th>
                                            <th>
                                                <span class="mm">အလုပ်လုပ်ခွင့်ကာလ</span>
                                                <span class="eng">Work Permit</span>
                                            </th>

                                            <th><label for=""
                                                    class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</label><label for=""
                                                    class="eng">Passport No</label></th>
                                            <th><label for="" class="mm">နိုင်ငံသား</label><label
                                                    for="" class="eng">Nationality</label></th>
                                            <th class="{{ $profile->status == 2 ? 'd-none' : '' }}"><label
                                                    for="" class="mm">လုပ်ဆောင်ချက်</label><label
                                                    for="" class="eng">Action</label></th>
                                        </tr>
                                    </thead>
                                    <tbody id="appointedListTable">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div id="production" class="tabcontent">
                        <div class="container">
                            <h3 class="text-center"><span class="mm">ထုတ်ကုန်အချက်အလက်</span><span
                                    class="eng">Production</span></h3>
                            <div class="row mt-5">
                                <div class="col-md-3">
                                    <label for="" class="modallabel col-md-12 mb-1" style="padding:0px;"><span
                                            class="mm">တင်ပို့မည့်နိုင်ငံ</span><span class="eng">Export
                                            Country</span></label>
                                    <select id="productCountries" class="form-control" multiple name="Pcountry[]"
                                        multiselect-search="true" multiselect-max-items="4"
                                        multiselect-hide-x="false">
                                        @foreach ($countries as $country)
                                            <option id="productCountry{{ $country->id }}"
                                                value="{{ $country->id }}">
                                                {{ $country->CountryName }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="modallabel col-md-12 mb-1" style="padding:0px;"><span
                                            class="mm">တင်ပို့မည့်ပုံစံ</span><span class="eng">Export
                                            Type</span></label>
                                    <select class="eng form-control PexportType" name="PexportType" autocomplete="off"
                                        onchange="ShowHideForm(this)">
                                        <option value="">Select</option>
                                        @foreach ($formOfInvest as $val)
                                            <option value="{{ $val->id }}" class="export{{ $val->id }}"
                                                @if ($product) @if ($product->ExportType == $val->id) selected @endif
                                                @endif>
                                                {{ $val->ExportTypeEN }}</option>
                                        @endforeach
                                    </select>

                                    <select class="mm form-control PexportType" name="PexportType" autocomplete="off"
                                        onchange="ShowHideForm(this)">
                                        <option value="">Select</option>
                                        @foreach ($formOfInvest as $val)
                                            <option value="{{ $val->id }}" class="export{{ $val->id }}"
                                                @if ($product) @if ($product->ExportType == $val->id) selected @endif
                                                @endif>
                                                {{ $val->ExportTypeMM }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <hr style="color:black;height:5px;">
                            <!-- -----------------------ပြည်ပထုတ်ကုန်ပစ္စည်းစာရင်း------------------------------------------ -->
                            <div id="foreignForm" class="row d-none">
                                <div class="col-md-12">
                                    <button id="addForeignProduct" type="button"
                                        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                        data-bs-toggle="modal" data-bs-target="#ProposalProductModal">
                                        <i class="fa fa-plus-circle"></i>
                                        <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                    </button>
                                    <div class="table-responsive">
                                        <table id="ForeignProductTable"
                                            class="table-bordered display hover cell-border data-table table text-center"
                                            width="100%">
                                            <thead style="vertical-align:middle; text-align:center;">
                                                <tr class="tr">
                                                    <th colspan="54" style="text-align:left"><span
                                                            class="eng">Foreign Product list</span><span
                                                            class="mm">အဆိုပြုချက်ပါထုတ်ကုန်စာရင်း(ပြည်ပတင်ပို့)</span></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th width="10%"></th>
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
                                                    @unless($profile->status == 2)
                                                        <th width="10%"><span class="eng">Action</span><span
                                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                                    @endunless
                                                    <th><span class="eng">Product Name/ HS Code</span><span
                                                            class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                                    <th><span class="eng">Brand</span><span
                                                            class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                                                    <!-- First Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- First End -->

                                                    <!-- Second Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Second End -->

                                                    <!-- Third Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Third End -->

                                                    <!-- Fourth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Fourth End -->

                                                    <!-- Fifth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Fifth End -->

                                                    <!-- Sixth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Sixth End -->

                                                    <!-- Seventh Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Seventh End -->

                                                    <!-- Eighth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Eighth End -->

                                                    <!-- Ninth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Ninth End -->

                                                    <!-- Tenth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Tenth End -->

                                                </tr>
                                            </thead>
                                            <tbody id="foreign_exportProduct"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">

                                    <button id="addActualForeignProduct" type="button" data-currency_id="1"
                                        data-export_type="foreign"
                                        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                        data-bs-toggle="modal" data-bs-target="#ActualProposalProductModal">
                                        <i class="fa fa-plus-circle"></i>
                                        <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                    </button>

                                    <div class="table-responsive">
                                        <table
                                            class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                                            width="100%">
                                            <thead style="vertical-align:middle; text-align:center;">
                                                <tr class="tr">
                                                    <th colspan="54" style="text-align:left;"><span
                                                            class="eng">Foreign Product List</span><span
                                                            class="mm">တင်ပို့ပြီးထုတ်ကုန်စာရင်း(ပြည်ပ)</span></th>
                                                </tr>
                                                <tr>
                                                    <th>#</th>
                                                    @unless($profile->status == 2)
                                                        <th width="10%"><span class="eng">Action</span><span
                                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                                    @endunless
                                                    <th><span class="eng">Product Name/ HS Code</span><span
                                                            class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                                    <th><span class="eng">Brand</span><span
                                                            class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                </tr>
                                            </thead>
                                            <tbody id="actual_foreign_exportProduct"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- ----------------------------------------------------------------- -->

                            <!-- -------------------------ပြည်တွင်းထုတ်ကုန်ပစ္စည်းစာရင်း---------------------------------------- -->
                            <div id="localForm" class="row d-none">
                                <div class="col-md-12">

                                    <button id="addLocalProduct" type="button"
                                        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                        data-bs-toggle="modal" data-bs-target="#ProposalProductModal">
                                        <i class="fa fa-plus-circle"></i>
                                        <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                    </button>

                                    <div class="table-responsive">
                                        <table id="LocalProductTable"
                                            class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                                            width="100%">
                                            <thead style="vertical-align:middle; text-align:center;">
                                                <tr class="tr">
                                                    <th colspan="54" style="text-align:left;"><span
                                                            class="eng">Local Products</span><span
                                                            class="mm">အဆိုပြုချက်ပါထုတ်ကုန်စာရင်း(ပြည်တွင်းရောင်းချ)</span>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th width="10%"></th>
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
                                                    @unless($profile->status == 2)
                                                        <th width="10%"><span class="eng">Action</span><span
                                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                                    @endunless
                                                    <th><span class="eng">Product Name/ HS Code</span><span
                                                            class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                                    <th><span class="eng">Brand</span><span
                                                            class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                                    <!-- First Year Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- First Year End -->

                                                    <!-- Second Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Second End -->

                                                    <!-- Third Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Third End -->

                                                    <!-- Fourth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Fourth End -->

                                                    <!-- Fifth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Fifth End -->

                                                    <!-- Sixth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Sixth End -->

                                                    <!-- Seventh Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Seventh End -->

                                                    <!-- Eighth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Eighth End -->

                                                    <!-- Ninth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Ninth End -->

                                                    <!-- Tenth Start -->
                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Unit Price</span><span
                                                            class="mm">ဈေးနှုန်း</span></th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                    <!-- Tenth End -->

                                                </tr>
                                            </thead>
                                            <tbody id="local_exportProduct"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-md-12">

                                    <button id="addActualLocalProduct" type="button" data-currency_id="2"
                                        data-export_type="local"
                                        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                        data-bs-toggle="modal" data-bs-target="#ActualProposalProductModal">
                                        <i class="fa fa-plus-circle"></i>
                                        <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                    </button>

                                    <div class="table-responsive">
                                        <table
                                            class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                                            width="100%">
                                            <thead style="vertical-align:middle; text-align:center;">
                                                <tr class="tr">
                                                    <th colspan="54" style="text-align:left;"><span
                                                            class="eng">Sold Products(Local)</span><span
                                                            class="mm">ရောင်းချပြီးထုတ်ကုန်စာရင်း(ပြည်တွင်း)</span>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th>#</th>
                                                    @unless($profile->status == 2)
                                                        <th width="10%"><span class="eng">Action</span><span
                                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                                    @endunless
                                                    <th><span class="eng">Product Name/ HS Code</span><span
                                                            class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                                    <th><span class="eng">Brand</span><span
                                                            class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                                    <th><span class="eng">Unit</span><span
                                                            class="mm">ရေတွက်ပုံ</span></th>
                                                    <th><span class="eng">Qty</span><span
                                                            class="mm">အရေအတွက်</span>
                                                    </th>
                                                    <th><span class="eng">Total Price</span><span
                                                            class="mm">တန်ဖိုး</span></th>
                                                    <th><span class="eng">Currency</span><span
                                                            class="mm">ငွေကြေးပုံစံ</span></th>
                                                </tr>
                                            </thead>
                                            <tbody id="actual_local_exportProduct"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- ----------------------------------------------------------------- -->

                            <!-- ဝန်ဆောင်မှု Start------------------------------------------------------------------------------------------------ -->

                            <div class="container">
                                <h3 class="text-center"><span class="mm">ဝန်ဆောင်မှု</span><span
                                        class="eng">Service</span></h3>
                                <div class="row mt-5">
                                    <div class="col-md-3">

                                        <label for="" class="modallabel col-md-12 mb-1"
                                            style="padding:0px;"><span
                                                class="mm">ဝန်ဆောင်မှုပေးမည့်နိုင်ငံ</span><span
                                                class="eng">Service Country</span></label>

                                        <select id="serviceCountries" class="form-control" multiple name="Scountry[]"
                                            multiselect-search="true" multiselect-max-items="4"
                                            multiselect-hide-x="false">
                                            @foreach ($countries as $country)
                                                <option id="serviceCountry{{ $country->id }}"
                                                    value="{{ $country->id }}">
                                                    {{ $country->CountryName }} </option>
                                            @endforeach
                                        </select>

                                    </div>

                                    <div class="col-md-3">

                                        <label class="modallabel col-md-12 mb-1" style="padding:0px;"><span
                                                class="mm">ဝန်ဆောင်မှုပေးမည့်ပုံစံ</span><span
                                                class="eng">Service Type</span></label>

                                        <select class="eng form-control SexportType" name="SexportType"
                                            autocomplete="off" onchange="ShowHideServiceForm(this)">
                                            <option value="">Select</option>
                                            @foreach ($formOfInvest as $val)
                                                <option value="{{ $val->id }}"
                                                    class="export{{ $val->id }}"
                                                    @if ($service) @if ($service->ExportType == $val->id) selected @endif
                                                    @endif>
                                                    {{ $val->ExportTypeEN }}</option>
                                            @endforeach
                                        </select>
                                        <select class="mm form-control SexportType" name="SexportType"
                                            autocomplete="off" onchange="ShowHideServiceForm(this)">
                                            <option value="">Select</option>
                                            @foreach ($formOfInvest as $val)
                                                <option value="{{ $val->id }}"
                                                    class="export{{ $val->id }}"
                                                    @if ($service) @if ($service->ExportType == $val->id) selected @endif
                                                    @endif>
                                                    {{ $val->ExportTypeMM }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <!--Start ---------------------------------ပြည်ပဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း-------------------------------------------- -->
                                <div id="foreignServiceForm" class="row d-none">
                                    <div class="col-md-12">

                                        <button id="addForeignService" type="button"
                                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                            data-bs-toggle="modal" data-bs-target="#ProposalServiceModal">
                                            <i class="fa fa-plus-circle"></i>
                                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                        </button>

                                        <div class="table-responsive">
                                            <table id="ForeignServiceTable"
                                                class="table-bordered display hover cell-border table text-center"
                                                width="100%">
                                                <thead style="vertical-align:middle; text-align:center;">
                                                    <tr class="tr" style="text-align:left;">
                                                        <th colspan="54">
                                                            <span class="eng">Foreign Services</span>
                                                            <span
                                                                class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုပမာဏ(ပြည်ပရောင်းချ)</span>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th></th>
                                                        <th width="10%"></th>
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
                                                        @unless($profile->status == 2)
                                                            <th width="10%"><span class="eng">Action</span><span
                                                                    class="mm">လုပ်ဆောင်ချက်</span></th>
                                                        @endunless
                                                        <th><span class="eng">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                                class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                                        <!-- First Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- First Year End -->

                                                        <!-- Second Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Second Year End -->

                                                        <!-- Third Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Third Year End -->

                                                        <!-- Fourth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Fourth Year End -->

                                                        <!-- Fifth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Fifth Year End -->

                                                        <!-- Sixth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Sixth Year End -->

                                                        <!-- Seventh Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Seventh Year End -->

                                                        <!-- Eighth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Eighth Year End -->

                                                        <!-- Ninth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Ninth Year End -->

                                                        <!-- Tenth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Tenth Year End -->

                                                        <th><span class="eng">မှတ်ချက်</span><span
                                                                class="mm">မှတ်ချက်</span></th>

                                                    </tr>
                                                </thead>
                                                <tbody id="foreign_exportService"></tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-md-12">

                                        <button id="addActualForeignService" type="button" data-currency_id="1"
                                            data-export_type="foreign"
                                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                            data-bs-toggle="modal" data-bs-target="#ActualProposalServiceModal">
                                            <i class="fa fa-plus-circle"></i>
                                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                        </button>

                                        <div class="table-responsive">
                                            <table class="table-bordered display hover cell-border table text-center"
                                                width="100%">
                                                <thead style="vertical-align:middle; text-align:center;">
                                                    <tr class="tr" style="text-align:left;">
                                                        <th colspan="54"><span class="eng">Sold
                                                                Services(Foreign)</span><span
                                                                class="mm">ရောင်းချပြီးဝန်ဆောင်မှုပမာဏ(ပြည်ပ)</span>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th>#</th>
                                                        @unless($profile->status == 2)
                                                            <th width="10%"><span class="eng">Action</span><span
                                                                    class="mm">လုပ်ဆောင်ချက်</span></th>
                                                        @endunless
                                                        <th><span class="eng">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                                class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>


                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>

                                                        <th><span class="eng">မှတ်ချက်</span><span
                                                                class="mm">မှတ်ချက်</span></th>

                                                    </tr>
                                                </thead>
                                                <tbody id="actual_foreign_exportService"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- End---------------------------------ပြည်ပဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း------------------------------------------------ -->

                                <!-- Start-------------------------------ပြည်တွင်းဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း---------------------------------------- -->
                                <div id="localServiceForm" class="row d-none">

                                    <div class="col-md-12">

                                        <button id="addLocalService" type="button"
                                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                            data-bs-toggle="modal" data-bs-target="#ProposalServiceModal">
                                            <i class="fa fa-plus-circle"></i>
                                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                        </button>

                                        <div class="table-responsive">
                                            <table id="LocalServiceTable"
                                                class="table-bordered display hover cell-border data-table table text-center"
                                                width="100%">
                                                <thead style="vertical-align:middle; text-align:center;">
                                                    <tr class="tr" style="text-align:left;">
                                                        <th colspan="54">
                                                            <span class="eng">Local Services</span>
                                                            <span
                                                                class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုပမာဏ(ပြည်တွင်းရောင်းချ)</span>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th></th>
                                                        <th width="10%"></th>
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
                                                        @unless($profile->status == 2)
                                                            <th width="10%"><span class="eng">Action</span><span
                                                                    class="mm">လုပ်ဆောင်ချက်</span></th>
                                                        @endunless
                                                        <th><span
                                                                class="eng">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                                class="mm">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span>
                                                        </th>

                                                        <!-- First Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- First Year End -->

                                                        <!-- Second Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Second Year End -->

                                                        <!-- Third Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Third Year End -->

                                                        <!-- Fourth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Fourth Year End -->

                                                        <!-- Fifth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Fifth Year End -->

                                                        <!-- Sixth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Sixth Year End -->

                                                        <!-- Seventh Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Seventh Year End -->

                                                        <!-- Eighth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Eighth Year End -->

                                                        <!-- Ninth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Ninth Year End -->

                                                        <!-- Tenth Year Start -->
                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>

                                                        <th><span class="eng">Unit Price</span><span
                                                                class="mm">ဈေးနှုန်း</span></th>

                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>
                                                        <!-- Tenth Year End -->

                                                        <th><span class="eng">မှတ်ချက်</span><span
                                                                class="mm">မှတ်ချက်</span></th>

                                                    </tr>
                                                </thead>
                                                <tbody id="local_exportService"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-12">

                                        <button id="addActualLocalService" type="button" data-currency_id="2"
                                            data-export_type="local"
                                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                                            data-bs-toggle="modal" data-bs-target="#ActualProposalServiceModal">
                                            <i class="fa fa-plus-circle"></i>
                                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                                        </button>

                                        <div class="table-responsive">
                                            <table class="table-bordered display hover cell-border table text-center"
                                                width="100%">
                                                <thead style="vertical-align:middle; text-align:center;">
                                                    <tr class="tr" style="text-align:left;">
                                                        <th colspan="54">
                                                            <span class="eng">Sold Services(Local)</span>
                                                            <span
                                                                class="mm">ရောင်းချပြီးဝန်ဆောင်မှုပမာဏ(ပြည်တွင်း)</span>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th>#</th>
                                                        @unless($profile->status == 2)
                                                            <th width="10%"><span class="eng">Action</span><span
                                                                    class="mm">လုပ်ဆောင်ချက်</span></th>
                                                        @endunless
                                                        <th><span class="eng">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span><span
                                                                class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                                        <th><span class="eng">အရေအတွက်</span><span
                                                                class="mm">အရေအတွက်</span></th>

                                                        <th><span class="eng">Unit</span><span
                                                                class="mm">ရေတွက်ပုံ</span></th>


                                                        <th><span class="eng">Total Price</span><span
                                                                class="mm">တန်ဖိုး</span></th>

                                                        <th><span class="eng">Currency</span><span
                                                                class="mm">ငွေကြေးပုံစံ</span></th>

                                                        <th><span class="eng">မှတ်ချက်</span><span
                                                                class="mm">မှတ်ချက်</span></th>

                                                    </tr>
                                                </thead>
                                                <tbody id="actual_local_exportService"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <!-- End-------------------------------------ပြည်တွင်းဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း-------------------------------------- -->

                            </div>

                            <!-- ဝန်ဆောင်မှု End---------------------------------------------------------------------------------------------------- -->

                        </div>
                    </div>
                    <div id="attachment" class="tabcontent">
                        <div class="container">
                            <h3 class="text-center">
                                <span class="mm">ပူးတွဲတင်ပြရမည့်စာရွက်စာတမ်းများ</span>
                                <span class="eng">Attachments</span>
                            </h3>
                        </div>

                        {{-- <div class="row mt-2 {{ $profile->status == 2 ? 'd-none' : '' }}">
                            <div class="col-6 form-group ">
                                <fieldset class="form-group">
                                    <label><span class="mm">MIC ထောက်ခံချက် <span class="text-danger"
                                                style="font-size: 13px;">(*ယခင်ကပါမစ်ပြင်ဆင်ခဲ့သောစာရွက်စာတမ်းများကိုပါပူးတွဲတင်ပြရန်)</span>
                                        </span><span class="eng">MIC Permit Attach <strong
                                                class="text-danger">(*Including Previous Permit Amend Attach)</strong>
                                        </span></label>
                                    <input type="file" class="form-control mt-2" name="MICPermitAttach"
                                        accept="application/pdf">
                                </fieldset>
                            </div>
                            <div class="col-6 form-group ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ကုမ္ပဏီလိုဂို </span><span class="eng">Company Logo
                                        </span></label>
                                    <input type="file" accept="image/*" class="form-control mt-2" name="comLogo">
                                </fieldset>
                            </div>
                            <div class="col-6 form-group mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ဆုံးဖြတ်ချက်စာရွက်စာတမ်း</span><span
                                            class="eng">Decision Attach </span></label>
                                    <input type="file" class="form-control mt-2" name="decisionAttach"
                                        accept="application/pdf">
                                </fieldset>
                            </div>
                            <div class="col-6 form-group mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေငှားစာချုပ် </span><span class="eng">Land Lease
                                            Agreement </span></label>
                                    <input type="file" accept="application/pdf" class="form-control mt-2"
                                        name="leaseAttach">
                                </fieldset>
                            </div>
                            <div class="col-6 form-group mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေပိုင်ဆိုင်မှုအထောက်အထား </span><span
                                            class="eng">Evidence of Owner of Land</span></label>
                                    <input type="file" accept="application/pdf" class="form-control mt-2"
                                        name="landOwnerEvidence">
                                </fieldset>
                            </div>
                            <div class="col-6 form-group mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ကော်မရှင်ခွင့်ပြုခဲ့သည့် မူလအဆိုပြုချက်ပါ
                                            စက်ပစ္စည်းစာရင်း</span><span class="eng">Proposal Machine</span></label>
                                    <input type="file" accept="application/pdf" class="form-control mt-2"
                                        name="proposalMachine">
                                </fieldset>
                            </div>
                            <div class="col-6 form-group mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ကော်မရှင်ခွင့်ပြုခဲ့သည့်
                                            နောက်ဆုံးစက်ပစ္စည်းစာရင်း</span><span class="eng">Updated proposal
                                            machine</span></label>
                                    <input type="file" accept="application/pdf" class="form-control mt-2"
                                        name="updatedMachine">
                                </fieldset>
                            </div>
                        </div> --}}
                        <div class="{{ $profile->status == 2 ? 'd-none' : '' }} container my-5">
                            {{-- 23 att Start --}}
                            <div class="row profile-attach">
                                @foreach ($attachFile as $attch)
                                    <div class="col-12 form-group mt-3">
                                        <fieldset class="form-group">
                                            <label>
                                                <span class="mm">{{ $attch->nameMM }}</span>
                                                <span class="eng">{{ $attch->name }}</span>
                                            </label>
                                            <input type="file" accept="application/pdf" class="form-control mt-2"
                                                name="{{ $attch->tag_name }}">
                                        </fieldset>
                                    </div>
                                @endforeach
                            </div>
                            {{-- 23 att end --}}

                            {{-- License Attachments --}}
                            <div class="attach-section">
                                <div id="license-dynamic-attach-area" class="profile-attach">
                                    <p class="fw-bold mb-1">
                                        <span class="mm">သက်ဆိုင်ရာဝန်ကြီးဌာနများမှ ထုတ်ပေးသည့် ခွင့်ပြုမိန့်များ၊
                                            လိုင်စင်များ</span>
                                        <span class="eng">Licenses/permit issued by relevant ministries</span>
                                    </p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input class="form-control" placeholder="Description"
                                                name="addLicenseAtt[][desc]">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="file" class="form-control" accept="application/pdf"
                                                name="addLicenseAtt[][attach]" />
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <button id="dynamic-attach-add-more-btn" type="button"
                                        onclick="addDynamicAttach('license-dynamic-attach-area', 'license')"
                                        class="btn btn-outline-green">+ Add More</button>
                                </div>
                            </div>

                            {{-- Contract Attachments --}}
                            <div class="attach-section">
                                <p class="fw-bold">
                                    <span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာ စာချုပ်များ</span>
                                    <span class="eng">Agreements concerning with Investment Project</span>
                                </p>
                                {{-- att 5 start --}}
                                <div class="row profile-attach">
                                    @foreach ($attachFileOne as $attchOne)
                                        <div class="col-12 form-group mt-3">
                                            <fieldset class="form-group">
                                                <label>
                                                    <span class="mm">{{ $attchOne->nameMM }}</span>
                                                    <span class="eng">{{ $attchOne->name }}</span>
                                                </label>
                                                <input type="file" accept="application/pdf"
                                                    class="form-control mt-2" name="{{ $attchOne->tag_name }}">
                                            </fieldset>
                                        </div>
                                    @endforeach
                                </div>
                                {{-- att 5 end --}}

                                <div id="contract-dynamic-attach-area" class="profile-attach">
                                    <p class="fw-bold mb-1">
                                        <span class="mm">အခြားစာချုပ်များ</span>
                                        <span class="eng">Other Contracts</span>
                                    </p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input class="form-control" placeholder="Description"
                                                name="addContractAtt[][desc]">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="file" class="form-control" accept="application/pdf"
                                                name="addContractAtt[][attach]" />
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <button id="dynamic-attach-add-more-btn" type="button"
                                        onclick="addDynamicAttach('contract-dynamic-attach-area', 'contract')"
                                        class="btn btn-outline-green">+ Add More</button>
                                </div>
                            </div>

                            {{-- Other Attachments --}}
                            <div class="attach-section">
                                <div id="other-dynamic-attach-area" class="profile-attach">
                                    <p class="fw-bold mb-1">
                                        <span class="mm">အခြားဖိုင်တွဲများ</span>
                                        <span class="eng">Other Attachments</span>
                                    </p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input class="form-control" placeholder="Description"
                                                name="addOtherAtt[][desc]">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="file" class="form-control" accept="application/pdf"
                                                name="addOtherAtt[][attach]" />
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <button id="dynamic-attach-add-more-btn" type="button"
                                        onclick="addDynamicAttach('other-dynamic-attach-area', 'other')"
                                        class="btn btn-outline-green">+ Add More</button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="attach_show_area row mt-2">
                            @if (count($profile->profile_attaches))
                                @foreach ($profile->profile_attaches as $val)
                                    <div class="col-6 my-2">
                                        <div class="row mt-3">
                                            <div class="col-md-9">
                                                <label for="">
                                                    <span
                                                        class="eng">{{ $val->profile_attach_description->name }}</span>
                                                    <span
                                                        class="mm">{{ $val->profile_attach_description->nameMM }}</span>
                                                </label>
                                            </div>
                                            <div class="col-md-3">
                                                <a href="{{ asset('public/' . $val->FilePath) }}" target="__blank"
                                                    class="btn btn-primary">View</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        {{-- Show Uploaded Attachments --}}
                        @if (count($profile->profile_additional_attaches))
                            <div class="additional_attaches">
                                @if (count($additional_license_attaches))
                                    <div class="row license mt-4 mb-3">
                                        <p class="fw-bold m-0">
                                            <span class="mm">
                                                သက်ဆိုင်ရာဝန်ကြီးဌာနများမှ ထုတ်ပေးသည့် ခွင့်ပြုမိန့်များ၊ လိုင်စင်များ
                                            </span>
                                            <span class="eng">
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
                                                        <a class="btn btn-danger @if ($profile->status == 2) d-none @endif"
                                                            href="{{ route('deleteProfileAtt', $val->id) }}">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if (count($additional_contract_attaches))
                                    <div class="row contract mt-4 mb-3">
                                        <p class="fw-bold m-0">
                                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာ အခြားစာချုပ်များ</span>
                                            <span class="eng">Other Agreements concerning with Investment
                                                Project</span>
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
                                                            <a class="btn btn-danger @if ($profile->status == 2) d-none @endif"
                                                                href="{{ route('deleteProfileAtt', $val->id) }}">Delete</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                                @if (count($additional_other_attaches))
                                    <div class="row other mt-4 mb-3">
                                        <p class="fw-bold m-0">
                                            <span class="mm">အခြားဖိုင်တွဲများ</span>
                                            <span class="eng">Other Attachments</span>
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
                                                            <a class="btn btn-danger @if ($profile->status == 2) d-none @endif"
                                                                href="{{ route('deleteProfileAtt', $val->id) }}">Delete</a>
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
                    <div id="machine" class="tabcontent">
                        <h3 class="text-center">
                            <span class="eng">Detail Value of Machinery & Equipment</span>
                            <span class="mm">စက်ပစ္စည်းနှင့် စက်ကိရိယာများ၏ အသေးစိတ်စာရင်း</span>
                        </h3>
                        <p class="text-danger my-2 text-center">
                            <span class="eng">** Enter the machine list which are from the current proposal</span>
                            <span class="mm">** ယခုလက်ရှိ အဆိုပြုချက်ပါ စက်ပစ္စည်းစာရင်းအား ထည့်သွင်းရပါမည်။</span>
                        </p>
                        <!-- <div class="valueValidate mt-2 mb-2">
                            <input class="form-control w-25">
                        </div> -->
                        <h4 class="text-secondary">
                            <span class="eng">Foreign Purchase</span>
                            <span class="mm">ပြည်ပဝယ်ယူမှု</span>
                        </h4>
                        <h5 class="text-secondary">
                            <span class="eng">List of machines and equipment to be imported under tax exemption and
                                relief</span>
                            <span class="mm">အခွန်ကင်းလွတ်ခွင့် သက်သာခွင့်ဖြင့် တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့်
                                စက်ကိရိယာများစာရင်း</span>
                        </h5>
                        <button id="table1" type="button"
                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                            data-bs-toggle="modal" data-bs-target="#MachineModal">
                            <i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                        </button>
                        @foreach ($machine_types as $type)
                            <section class="mt-3">
                                <h5 class="text-center">{{ $type->name }}</h5>
                                @include('proposal.machine-table', ['id' => 'exempt-machine-' . $type->id, 'class' => 'exempted'])
                            </section>
                        @endforeach
                        <span class="badge bg-info my-3 p-2 text-white" style="font-size: 16px;">
                            <span class="eng">Exempted Machines Total</span><span class="mm">စုစုပေါင်းတန်ဖိုး(အခွန်ကင်းလွတ်)</span> - <span
                                id="exemptMachineTotal"></span> $
                        </span>
                        <hr/>
                        <h4 class="text-secondary"><span class="eng">Foreign Purchase</span><span
                                class="mm">ပြည်ပဝယ်ယူမှု</span></h4>
                        <h5 class="text-secondary"><span class="eng">List of machines and equipment to be imported
                                with tax </span><span class="mm">အခွန်ပေးဆောင်၍ တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့်
                                စက်ကိရိယာများစာရင်း </span></h5>
                        <button id="table2" type="button"
                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                            data-bs-toggle="modal" data-bs-target="#MachineModal">
                            <i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                        </button>
                        @include('proposal.machine-table', ['id' => 'myTable2', 'bid' => 'taxMachine'])
                        <hr/>
                        <h4 class="text-secondary"><span class="eng">Local Purchase</span><span
                                class="mm">ပြည်တွင်းဝယ်ယူမှု</span></h4>
                        <button id="table3" type="button"
                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                            data-bs-toggle="modal" data-bs-target="#MachineModal">
                            <i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                        </button>
                        @include('proposal.machine-table', ['id' => 'myTable3', 'bid' => 'localMachine'])

                        {{-- <br>
                        <span class="badge bg-info my-3 p-2 text-white" style="font-size: 16px;">
                            <span class="eng">Total Value</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span> - <span
                                id="machineTotal"></span> $
                        </span> --}}
                    </div>
                    {{-- Raw Proposal --}}
                    <div id="raw" class="tabcontent">
                        <p class="text-danger my-2 text-center">
                            <span class="eng">** Enter the current raw list which are from the current proposal</span>
                            <span class="mm">** ယခုလက်ရှိ အဆိုပြုချက်ပါ ကုန်ကြမ်းပစ္စည်းစာရင်းအား
                                ထည့်သွင်းရပါမည်။</span>
                        </p>
                        <label style="font-weight: bold;"><span class="eng">Detail Value of Raw Materials</span><span
                                class="mm">ကုန်ကြမ်းပစ္စည်းများ၏ အသေးစိတ်စာရင်း</span></label><br>
                        <label class="text-secondary"><span class="eng">Foreign Purchase</span><span
                                class="mm">ပြည်ပဝယ်ယူမှု</span></label><br><br>
                        <button id="rawTable1" type="button"
                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                            data-bs-toggle="modal" data-bs-target="#RawModal">
                            <i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                        </button>
                        <table id="myRawTable1"
                            class="table-bordered display hover cell-border data-table table text-center"
                            width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr>
                                    <th><span class="eng">No</span><span class="mm">စဉ်</span></th>
                                    <th><span class="eng">Raw Material Name/HS Code</span><span
                                            class="mm">ကုန်ကြမ်းအမည်/HSကုတ်</span></th>
                                    <th><span class="eng">Unit</span><span class="mm"> ရေတွက်ပုံ</span></th>
                                    <th><span class="eng">Qty</span><span class="mm"> အရေအတွက်</span></th>
                                    <th><span class="eng">Unit Price in USD</span><span class="mm">
                                            တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span></th>
                                    <th><span class="eng">Total Amount</span><span class="mm">
                                            စုစုပေါင်းတန်ဖိုး</span></th>
                                    <th><span class="eng">Country of Origin</span><span class="mm">
                                            တင်သွင်းသည့်နိုင်ငံ</span></th>
                                    <th><span class="eng">Tax incentive or Tax</span><span class="mm">
                                            အခွန်ကင်းလွတ် (သို့) အခွန်ပေးဆောင်</span></th>
                                    <th><span class="eng">Import Qty</span><span class="mm">
                                            တင်သွင်းပြီးအရေအတွက်</span></th>
                                    <th><span class="eng">Import Amount</span><span class="mm">
                                            တင်သွင်းပြီးတန်ဖိုး</span></th>
                                    <th width="8%" class="{{ $profile->status == 2 ? 'd-none' : '' }}"><span
                                            class="eng">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
                                </tr>
                            </thead>

                            <tbody id="rawForeign"></tbody>

                        </table>
                        <br>
                        <label class="text-secondary"><span class="eng">Local Purchase</span><span
                                class="mm">ပြည်တွင်းဝယ်ယူမှု</span></label><br><br>
                        <button id="rawTable2" type="button"
                            class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                            data-bs-toggle="modal" data-bs-target="#RawModal">
                            <i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
                        </button>
                        <table id="myRawTable2"
                            class="table-bordered display hover cell-border data-table table text-center"
                            width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr>
                                    <th><span class="eng">No</span><span class="mm">စဉ်</span></th>
                                    <th><span class="eng">Raw Material Name/HS Code</span><span
                                            class="mm">ကုန်ကြမ်းအမည်/HSကုတ်</span></th>
                                    <th><span class="eng">Unit</span><span class="mm"> ရေတွက်ပုံ</span></th>
                                    <th><span class="eng">Qty</span><span class="mm"> အရေအတွက်</span></th>
                                    <th><span class="eng">Unit Price in USD</span><span class="mm">
                                            တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span></th>
                                    <th><span class="eng">Total Amount</span><span class="mm">
                                            စုစုပေါင်းတန်ဖိုး</span></th>
                                    <th><span class="eng">Country of Origin</span><span class="mm">
                                            တင်သွင်းသည့်နိုင်ငံ</span></th>
                                    <th><span class="eng">Tax incentive or Tax</span><span class="mm">
                                            အခွန်ကင်းလွတ် (သို့) အခွန်ပေးဆောင်</span></th>
                                    <th><span class="eng">Import Qty</span><span class="mm">
                                            တင်သွင်းပြီးအရေအတွက်</span></th>
                                    <th><span class="eng">Import Amount</span><span class="mm">
                                            တင်သွင်းပြီးတန်ဖိုး</span></th>
                                    <th width="8%" class="{{ $profile->status == 2 ? 'd-none' : '' }}"><span
                                            class="eng">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
                                </tr>
                            </thead>

                            <tbody id="rawLocal"></tbody>

                        </table>
                        <br>
                        <span class="badge bg-info my-3 p-2 text-white" style="font-size: 16px;">
                            <span class="eng">Total Value</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span> - <span
                                id="rawTotal"></span> $
                        </span>
                        <!-- Raw Modal -->
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button
                            class="bg-secondary {{ $profile->status == 0 ? '' : 'd-none' }} btn btn-green button btnDraft"
                            name="btnDraft" value="1" type="submit"
                            style="margin-right: 10px;height:40px;!important">Save Draft</button>
                        <button id="btnSubmit"
                            class="bg-success {{ $profile->status == 0 ? '' : 'd-none' }} btn btn-green button"
                            type="button" style="margin-right: 30px;height:40px;!important" data-bs-toggle="modal"
                            data-bs-target="#submit">Submit</button>
                    </div>
                    <br><br><br>
                    <div id="submit" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false"
                        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="width: 478px;height: 370px!important">
                            <div class="modal-content">
                                <div class="modal-body text-center">

                                    <img src="{{ asset('images/warning.png') }}" alt="" width="100px"
                                        height="100px"><br>
                                    <label style="font-size: 25px;"> <b>Are you sure ?</b> </label> <br>
                                    <span class="mt-4">လျှောက်ထားသူမှပေးအပ်သည့် ဖြည်သွင်းထားသော အချက်အလက်အားလုံးသည်
                                        မှန်ကန်မှုရှိကြောင်းအာမခံပါသလား Submit လုပ်ပီးပါက ပြင်ဆင်၍ မရတော့ပါ ။</span><br>
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-secondary btn-lg me-3"
                                            data-bs-dismiss="modal">Cancle</button>
                                        <button type="submit" name="btnApprove" value="1" class="btn btn-lg"
                                            style="color: white;background-color:  orangered">Yes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Remark Start -->
            <div id="remark" class="bordercontent tabcontentHead mb-5">
                <h3 class="mt-4 text-center">Remarks</span></h3>
                <div class="container">
                    <div class="container mb-5">
                        <hr>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label> <b>Admin Comments:</b> </label>
                            </div>
                            <div class="col-md-9">
                                {{ $profile->remark }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Remark End -->
        @endif
        {{-- form end --}}
        {{-- Machine Proposal --}}

    </div>

    {{-- Modal Only --}}
    <div id="MachineModal" class="modal fade" role="dialog" aria-labelledby="MachineModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 id="exampleModalLabel" class="modal-title-machine">
                        <i class="fa fa-user-o" aria-hidden="true"></i><span
                            class="mm">ပစ္စည်းအချက်အလက်</span><span class="eng">New Machine Information</span>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="modal-body row container">
                    <input id="table_id" type="hidden" name="">
                    <input id="id" type="hidden" name="id">
                    <input id="fcode" type="hidden">
                    <input id="scode" type="hidden">
                    <div id="errorMachine">
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="eng">Item Name</span> <span class="mm"> ပစ္စည်းအမည်</span>
                            </label>
                            <input class="form-control description" name="description" required>

                        </div>

                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                            <select id="hscodeid" class="form-control hsCode_id machine_search" name="hsCode_id"
                                required autocomplete="off">
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                            <select id="secondhscodeid" class="form-control first_hsCode_id" name="first_hsCode_id"
                                required disabled autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div>
                        {{-- <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                            <select class="form-control sec_hsCode_id" name="sec_hsCode_id" required disabled
                                autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div> --}}
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel">
                                <span class="eng">Unit</span> <span class="mm">ယူနစ် </span>
                            </label>
                            <input class="form-control unit" name="unit" required>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                            <input class="form-control unitPrice" name="unitPrice" required min="0"
                                step="any">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency </span></label>
                            <select class="form-control currency_id" name="currency_id_two" required>
                                <option class="currency1" value="1">USD</option>
                                <option class="currency2" value="2">MMK</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">ငွေလဲလှယ်နှုန်း</span><span class="eng">Exchange Rate
                                </span></label>
                            <input type="number" name="exchangeRate" disabled class="form-control exchangeRate">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">အရေအတွက်</span><span class="eng">Quantity</span></label>
                            <input id="mQty" class="form-control qty" name="qty" required min="0"
                                step="any" onchange="checkImportQty()">
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">စုစုပေါင်း</span><span class="eng">Total Price</span></label>
                            <input class="form-control totalPrice" name="totalPrice" disabled>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div id="m_type_container" class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">ပစ္စည်းအမျိုးအစား</span><span class="eng">Type of Machine
                                </span></label>
                            <select class="form-control machineType_id" name="machineType_id" required>
                                <option value="">Select</option>
                                @foreach ($machine_types as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="importCtryContainer" class="col-md-6">
                            <label id="country_label" class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="eng">Country of
                                    Origin</span></label>

                            {{-- new --}}
                            <select id="importCountries" class="form-control country_id" multiple name="country_id[]"
                                multiselect-search="true" multiselect-max-items="4" multiselect-hide-x="false">
                                @foreach ($countries as $country)
                                    <option id="importCountry{{ $country->id }}" value="{{ $country->id }}">
                                        {{ $country->CountryName }} </option>
                                @endforeach
                            </select>
                            {{--  --}}

                        </div>
                    </div>
                    <div class="row mt-2">
                        <label class="text-danger my-2">
                            <span class="mm">တင်သွင်းပြီးပစ္စည်းများရှိပါက လက်ရှိတင်သွင်းပြီးစာရင်းအား
                                ဖြည့်သွင်းပါရန်</span>
                            <span class="eng">If there are imported machine items, fill in the current imported
                                list</span>
                        </label>
                        <div class="col-md-4">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">တင်သွင်းပြီးအရေအတွက်</span><span class="eng">Imported
                                    Quantity</span></label>
                            <input id="mImportQty" class="form-control importQty" name="importQty" required
                                min="0" step="any" onchange="checkImportQty()">
                            <small class="text-danger d-none qtyAlert">တင်သွင်းပြီးအရေအတွက်သည် ခွင့်ပြုထားသည့် အရေအတွက်ထက်
                                ကျော်လွန်၍မရပါ။</small>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">တစ်ခုချင်းတန်ဖိုး</span><span class="eng">Imported
                                    Price</span></label>
                            <input class="form-control importPrice" name="importPrice" required min="0"
                                step="any">
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="eng">Imported
                                    Amount</span></label>
                            <input class="form-control importAmt" name="importAmt" required min="0"
                                step="any" readonly>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btnSave">Save</button>
                    <button type="button" class="btn btn-success btnUpdate">Update</button>
                </div>
            </div>
        </div>
    </div>
    <div id="RawModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="RawModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 id="exampleModalLabel" class="modal-title-raw">
                        <i class="fa fa-user-o" aria-hidden="true"></i><span
                            class="mm">ကုန်ကြမ်းအချက်အလက်</span><span class="eng">New Raw Information </span>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <input id="rawTable_id" type="hidden" name="">
                    <input id="raw_id" type="hidden" name="id">

                    <input id="fcode" type="hidden">
                    <input id="scode" type="hidden">
                    <div id="errorRaw">
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="eng">Raw Name</span> <span class="mm">ကုန်ကြမ်းအမည် </span>
                            </label>
                            <input class="form-control description1" name="description1" required>
                        </div>

                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                            <select id="hscode1" class="form-control hsCode_id1 raw_search" name="hsCode_id1" required
                                autocomplete="off">
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                            <select id="hscode2" class="form-control first_hsCode_id1" name="first_hsCode_id1" required disabled
                                autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div>
                        {{-- <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                            <select class="form-control sec_hsCode_id1" name="sec_hsCode_id1" required disabled
                                autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div> --}}
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel">
                                <span class="eng">Unit</span> <span class="mm">ယူနစ် </span>
                            </label>
                            <input class="form-control unit1" name="unit1">
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                            <input class="form-control unitPrice1" name="unitPrice1" required min="0"
                                step="any">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency </span></label>
                            <select class="form-control currency_id1" name="currency_id1" required>
                                <option class="currency1" value="1">USD</option>
                                <option class="currency2" value="2">MMK</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">ငွေလဲလှယ်နှုန်း</span><span class="eng">Exchange Rate
                                </span></label>
                            <input type="number" name="exchangeRate1" disabled class="form-control exchangeRate1">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">အရေအတွက်</span><span class="eng">Quantity</span></label>
                            <input id="rawQty" class="form-control qty1" name="qty1" required min="0"
                                step="any" onchange="checkRawImportQty()">
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">စုစုပေါင်း</span><span class="eng">Total Price</span></label>
                            <input class="form-control totalPrice1" name="totalPrice1" disabled>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div id="r_type_container" class="col-md-6">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">အခွန်ကင်းလွတ်(သို့မဟုတ်)အခွန်ပေးဆောင်</span><span class="eng">Tax
                                    incentive or Tax</span></label>
                            <select class="form-control isTaxExempt" name="isTaxExempt">
                                <option class="isTaxExempt1" value="1">အခွန်ကင်းလွတ်</option>
                                <option class="isTaxExempt2" value="0">အခွန်ပေးဆောင်</option>
                            </select>
                        </div>
                        <div id="exportCtryContainer" class="col-md-6">
                            <label id="country_label1" class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="eng">Country of
                                    Origin</span></label>
                            <select id="exportCountries" class="form-control country_id1" multiple
                                name="country_id1[]" multiselect-search="true" multiselect-max-items="4"
                                multiselect-hide-x="false">
                                @foreach ($countries as $country)
                                    <option id="rawCountry{{ $country->id }}" value="{{ $country->id }}">
                                        {{ $country->CountryName }}</option>
                                @endforeach
                            </select>

                            {{-- <select class="selectpicker form-control country_id" multiple data-live-search="true"
								name="country_id[]" id="importCountries">
								@foreach ($countries as $country)
									<option id="importCountry{{ $country->id }}" value="{{ $country->id }}">
										{{ $country->CountryName }} </option>
								@endforeach
							</select> --}}
                        </div>
                    </div>
                    <div class="row mt-2">
                        <label class="text-danger my-2">
                            <span class="eng">If there are imported raw items, fill in the current imported list</span>
                            <span class="mm">တင်သွင်းပြီးကုန်ကြမ်းပစ္စည်းများရှိပါက လက်ရှိတင်သွင်းပြီးစာရင်းအား
                                ဖြည့်သွင်းပါရန်</span>
                        </label>
                        <div class="col-md-4">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">တင်သွင်းပြီးအရေအတွက်</span><span class="eng">Imported
                                    Quantity</span></label>
                            <input id="rawImportQty" class="form-control importQty1" name="importQty" required
                                min="0" step="any" onchange="checkRawImportQty()">
                            <small class="text-danger d-none qtyAlert">တင်သွင်းပြီးအရေအတွက်သည် ခွင့်ပြုထားသည့် အရေအတွက်ထက်
                                ကျော်လွန်၍မရပါ။</small>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">တစ်ခုချင်းတန်ဖိုး</span><span class="eng">Imported
                                    Price</span></label>
                            <input class="form-control importPrice1" name="importPrice" required min="0"
                                step="any">
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="eng">Imported
                                    Amount</span></label>
                            <input type="number" class="form-control importAmt1" name="importAmt" required
                                min="0" step="any" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btnSaveRaw">Save</button>
                    <button type="button" class="btn btn-success btnUpdateRaw">Update</button>
                </div>
            </div>
        </div>
    </div>
    {{-- fellow company --}}
    <div id="fellowInvestCom" class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm"> အဆိုပြု
                            ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းဆောင်ရွက်ရာတွင် တိုက်ရိုက်ပါဝင်သည့် လက်အောက်ခံကုမ္ပဏီများရှိလျှင်
                            အဆိုပါ ကုမ္ပဏီများ၏ အမည်ကိုဖော်ပြရန် </span><span class="eng"> (Fellow/ Affiliate Investing
                            company’s)</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="errorAffiliate">

                    </div>
                    <div class="row">
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm">အမည်</span><span class="eng">Name </span></label>
                                <input class="form-control affiliateName mt-2" name="affiliateName">
                            </fieldset>
                        </div>
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label class="mb-2"><span class="mm"> ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ </span><span
                                        class="eng"> Incorporated Country </span></label>
                                <select class="form-control affiliateCountry fellow_search" name="affiliateCountry">
                                    <option value="">Select</option>
                                    @foreach ($countries as $result)
                                        <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                    @endforeach
                                </select>

                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary add_affiliate">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    {{-- appointed labours --}}
    <div id="emp_list" class="modal fade" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <form class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h4 id="exampleModalLabel" class="modal-title">
                        <i class="fa fa-user-o" aria-hidden="true"></i><span
                            class="mm">ဝန်ထမ်းအချက်အလက်</span><span class="eng"> Employee Information </span>

                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <div id="error"></div>
                    <div class="form-group col-md-12">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="eng">Positions</span> <span class="mm">ရာထူး </span>
                            </label>
                            <select id="employeeposition" class="form-control position" name="position" required>
                                <option value="">---select---</option>
                                @foreach ($position as $result)
                                    <option value="{{ $result->id }}">{{ $result->PositionName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-12 mt-3">
                            <b><span class="mm">မြန်မာနိုင်ငံသား</span><span class="eng">Myanmar
                                    citizens</span></b>
                        </div>
                    </div>

                    <div class="form-group col-md-3 mt-1">
                        <label class="modallabel"><span class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                            <span class="eng">MIC Approved Quantity</span> </label>
                        <input type="number" class="form-control mmQty" name="mmQty" min="0" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <div class="row">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">တိုးမြှင့်အရေအတွက်
                                </span>
                                <span class="eng">Increased Employees </span></label>

                            <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                                <input type="number" class="form-control mmIncList" name="mmIncreaseList"
                                    min="0">
                            </div>

                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <div class="row">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">လစာနှုန်း
                                    ထား (MMK) </span>
                                <span class="eng">Rate of Salary (MMK)</span></label>

                            <div class="col-md-3 mt-1" style="padding-right:0;padding-left:0;">
                                <select class="form-control mmCurrency" name="mmCurrency" disabled>
                                    <option value="2" selected>MMK</option>
                                </select>
                            </div>
                            <div class="col-md-9 mt-1" style="padding-left:3px;padding-right:0px;">
                                <input type="number" class="form-control mmAmount" name="mmAmount" min="0"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <div class="row">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">ခန့်ထားပြီး
                                </span>
                                <span class="eng">Appointed Employees </span></label>

                            <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                                <input type="number" class="form-control mmPermitList" name="mmPermitList"
                                    min="0">
                            </div>

                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <div class="col-md-12">
                            <b>
                                <span class="mm">နိုင်ငံခြားသား</span><span class="eng">Foreigner</span>
                            </b>
                        </div>
                    </div>
                    <div class="form-group col-md-3 mt-1">
                        <label class="modallabel"><span class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                            <span class="eng">MIC Approved Quantity </span> </label>
                        <input type="number" class="form-control forQty" name="forQty" min="0" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <div class="row">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">တိုးမြှင့်အရေအတွက်
                                </span>
                                <span class="eng">Increased Employees </span></label>

                            <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                                <input type="number" class="form-control forIncList" name="forIncreaseList"
                                    min="0">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 form-group mt-1">
                        <div class="row">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">လစာနှုန်း
                                    ထား (USD) </span>
                                <span class="eng">Rate of Salary (USD)</span> </label>

                            <div class="col-md-3" style="padding-right:0;padding-left:0;">
                                <select class="form-control forCurrency" name="forCurrency" disabled>
                                    <option value="1" selected>USD</option>
                                </select>
                            </div>
                            <div class="col-md-9" style="padding-left:3px;padding-right:0px;">
                                <input type="number" class="form-control forAmount" name="forAmount" min="0"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <div class="row">
                            <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">ခန့်ထားပြီး
                                </span>
                                <span class="eng">Appointed Employees </span></label>
                            <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                                <input type="number" class="form-control forPermitList" name="forPermitList"
                                    min="0">
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary addProposalEmp">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    {{-- share holder information --}}
    <div id="shareholder_info" class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="eng"> Shareholder Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="errorShareholder"></div>

                    <div class="row">
                        <div class="col form-group">
                            <fieldset class="form-group">
                                <label><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span><span class="eng">
                                        Organization Type </span></label>
                                <select id="InCoGo" class="form-control shareHolderType" name="shareHolderType">
                                    <option value="Individual">Individual</option>
                                    <option value="Company">Company</option>
                                    <option value="Government">Government</option>
                                </select>

                            </fieldset>
                        </div>
                        <div id="individualName" class="col form-group">
                            <fieldset class="form-group">
                                <label><span class="mm">အမည်</span><span class="eng">Name </span></label>
                                <input class="form-control shareHolderName" name="shareHolderName">
                            </fieldset>
                        </div>

                        <div id="shareComName" class="col form-group d-none">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီအမည်</span><span class="eng">Company Name
                                    </span></label>
                                <input class="form-control shareCompanyName" name="shareCompanyName">
                            </fieldset>
                        </div>

                        <div id="shareGovName" class="col form-group d-none">
                            <fieldset class="form-group">
                                <label><span class="mm">အစိုးရဌာနအမည်</span><span class="eng">Government
                                        Department/Organization</span></label>
                                <input class="form-control shareGovernmentName" name="shareGovernmentName">
                            </fieldset>
                        </div>
                    </div>
                    <div id="shareIndividual" class="row mt-3">
                        <div id="nationlityDiv" class="col-6 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm"> နိုင်ငံသား </span><span class="eng">
                                        Nationality</span></label>
                                <select class="form-control shareNationality" name="shareNationality">
                                    <option value="">Select</option>
                                    @foreach ($nationality as $result)
                                        <option value="{{ $result->id }}">{{ $result->NationalityName }}</option>
                                    @endforeach
                                </select>

                            </fieldset>
                        </div>
                        {{-- <div class="col form-group " id="countryNaing">
						<fieldset class="form-group">
							<label ><span class="mm"> နိုင်ငံ </span><span class="eng"> Country</span></label>
							<select class="form-control country1" id="country1" name="country1" >
								<option value="">Select</option>
								@foreach ($countries as $result)
								<option value="{{$result->id}}">{{$result->CountryName}}</option>
								@endforeach
							</select>

						</fieldset>
					</div> --}}
                        <div id="nrcDiv" class="col-6 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm"> နိုင်ငံသားမှတ်ပုံတင်အမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ်</span><span
                                        class="eng">NRC No./Passport No.</span></label>
                                <input class="form-control sharePassport" name="sharePassport">
                            </fieldset>
                        </div>
                    </div>
                    <div id="shareComRegNo" class="row d-none mt-3">
                        <div class="col-4 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span><span class="eng">Company
                                        Registration Number </span></label>
                                <input class="form-control shareCompanyRegNo" name="shareCompanyRegNo">
                            </fieldset>
                        </div>
                        <div class="col-4 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span><span
                                        class="eng">Company Registration Date </span></label>
                                <input type="date" class="form-control shareCompanyRegDate"
                                    name="shareCompanyRegDate">
                            </fieldset>
                        </div>
                        <div class="col-4 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm"> နိုင်ငံ </span><span class="eng"> Country</span></label>
                                <select id="country2" class="form-control country2" name="country2">
                                    <option value="">Select</option>
                                    @foreach ($countries as $result)
                                        <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div id="shareGov" class="row d-none mt-3">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊
                                        နိုင်ငံ)</span><span class="eng"> Detail Address</span></label> <b
                                    class="text-danger">*</b>
                                <br />
                                <textarea class="form-control shareGovAddress" name="shareGovAddress"></textarea>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">အရေအတွက်</span><span class="eng">Number of
                                        Share</span></label>
                                <input class="form-control shareQty mt-2" name="shareQty">
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ရှယ်ယာအချိုး</span><span class="eng">Share Ratio
                                    </span></label>
                                <input class="form-control shareRatio mt-2" name="shareRatio">
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">တစ်စုနှုန်းထား</span><span class="eng">Share issued
                                        price</span></label>
                                <input class="form-control shareRate mt-2" name="shareRate">
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="eng">Total
                                        Amount</span></label>
                                <input class="form-control shareTotal mt-2" name="shareTotal">
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency
                                    </span></label>
                                <select id="currency1" class="form-control currency mt-2" name="currency">
                                    <option value="">Select</option>
                                    @foreach ($currencies as $result)
                                        <option value="{{ $result->id }}">{{ $result->type }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>

                        <div class = "row mt-3">
                            <div class = "col-12 mt-3">
                                <fieldset class="form-group">
                                        <h5>
                                            <span class="mm">အစုရှယ်ယာရှင်၏ ရင်းနှီးမြှုပ်နှံမှု ထည့်ဝင်မှု စာရင်း</span>
                                            <span class="eng">List of shareholder's investment contributions</span>
                                        </h5>
                                        <hr style="color: green;"/>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေသားထည့်ဝင်မှု</span><span class="eng">In
                                            Cash</span></label>
                                    <input id="incash" class="form-control amout" name="incash">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="eng">In
                                            Kind</span></label>
                                    <input id="inkind" class="form-control amout" name="inkind">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                            class="eng">Loan</span></label>
                                    <input id="loan" class="form-control amout" name="loan">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                            class="eng">Total Currency</span></label>
                                    <input id="ckltotal" class="form-control total" readonly name="ckltotal">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency
                                        </span></label>
                                    <select id="currency2_id" class="form-control currency mt-2" name="currency">
                                        <option value="">Select</option>
                                        @foreach ($currencies as $result)
                                            <option value="{{ $result->id }}">{{ $result->type }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​မှု(%)</span><span
                                            class="eng">Total %</span></label>
                                    <input id="totalpercent" oninput="Percentvalidate()" class="form-control total" name="totalpercent">
                                </fieldset>
                            </div>
                            <div class="mt-2">
                                <p id="overText" class="float-end text-danger" style="font-size: 0.8rem;"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="button100" type="button" class="btn btn-primary add_shareHolder">Save
                        changes</button>
                </div>
            </div>
        </div>
    </div>
    {{-- share holder information show --}}
    <div id="shareholderDetail" class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="eng"> Shareholder Information</span></h5>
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
                                <label><span class="mm">အရေအတွက်</span><span class="eng">Number of
                                        Share</span></label>
                                <input id="shareQty" type="number" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>

                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ရှယ်ယာအချိုး</span><span class="eng">Share Ratio
                                    </span></label>
                                <input id="shareRatio" type="number" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">

                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">တစ်စုနှုန်းထား</span><span class="eng">Share issued
                                        price</span></label>
                                <input id="shareRate" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="eng">Total
                                        Amount</span></label>
                                <input id="shareTotal" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency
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

    {{-- director list --}}
    <div id="director_list" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm">ရင်းနှီးမြှုပ်နှံသူ ဒါရိုက်တာ၏
                            အချက်အလက်</span><span class="eng">Director's Information </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row">
                    <div id="errorDirector"></div>
                    <div class="col-4 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">အမည်</span><span class="eng">Name </span></label>
                            <input class="form-control directorName" name="directorName">
                        </fieldset>
                    </div>
                    <div class="col-4 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">ဖုန်း</span><span class="eng">Phone Number </span></label>
                            <input class="form-control directorPhone" name="directorPhone">
                        </fieldset>
                    </div>
                    <div class="col-4 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">အီးမေး</span><span class="eng">Email </span></label>
                            <input type="email" class="form-control directorEmail" name="directorEmail">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-2">
                        <fieldset class="form-group">
                            <label><span class="mm">နိုင်ငံသား</span><span class="eng">Nationality</span></label>
                            <select id="dirnationality" class="form-control directorNationality" name="directorNationality">
                                <option value="">Select</option>
                                @foreach ($nationality as $result)
                                    <option value="{{ $result->NationalityName }}">{{ $result->NationalityName }}
                                    </option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-2">
                        <fieldset class="form-group">
                            <label><span class="mm">မှတ်ပုံတင်နံပတ်/ပတ်စ်ပို့</span><span
                                    class="eng">NRC/Passport</span></label>
                            <input type="email" class="form-control directorNrcandPass" name="directorNrcandPass">
                        </fieldset>
                    </div>
                    <div class="col-12 form-group mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ပြည်တွင်း/ပြည်ပလိပ်စာအပြည့်အစုံ</span><span class="eng">
                                    Address In Details </span></label>
                            <textarea class="form-control directorAddress" name="‌address"></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary addDirector">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    {{-- building information --}}
    <div id="building_info" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm">အဆောက်အအုံများ၏
                            အချက်အလက်များ</span><span class="eng">Building Information </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row">
                    <div id="errorBuilding">
                    </div>
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">အဆောက်အဦးအရေအတွက်</span><span class="eng">Building
                                    Quantity</span></label>
                            <input type="number" min="1" step="any"
                                class="form-control buildingInfoQty">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">အတိုင်းအတာ(အလွှာ)</span><span class="eng">Dimensions
                                    (layers)</span></label>
                            <input type="number" min="0" class="form-control buildingInfoFloor">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">တိုင်းတာပုံယူနစ်</span><span class="eng">Unit</span></label>
                            <select class="form-control form-select buildingUnit">
                                <option value="feet">စတုရန်းပေ</option>
                                <option value="meter">စတုရန်းမီတာ</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ဧရိယာ</span><span class="eng">Area</span></label>
                            <input step="any" class="form-control buildingArea">
                        </fieldset>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary addBuildingInfo">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    {{-- business information --}}
    {{-- <div class="modal fade" id="business_info" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel"><span class="mm">လုပ်ငန်းနှင့်ပတ်သက်သည့်အချက်အလက်များ
                            </span><span class="eng">Business Information </span></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body ">
						<ul id="errorBusiness">

						</ul>
                        <div class="row">
                            <div class="col-6 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ထုတ်ကုန် အမျိုးအစား</span><span class="eng">HS Code </span></label>
									<select class="form-control businessHS"  >
										<option value="">select</option>
										@foreach ($hsCode as $result)
										<option  value="{{ $result->id }}"> {{ $result->name }}</option>
										@endforeach
									</select>
                                </fieldset>
                            </div>
                            <div class="col-6 form-group ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပစ္စည်းအမျိုးအစား</span><span class="eng">Brand Name </span></label>
                                    <input class="form-control businessBrand" >
                                </fieldset>
                            </div>
                        </div>

                            <h6 class="mt-2"><b> ရောင်းချမှုစနစ်နှင့်အချိုး </b></h6>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="businessLocalCheck"  >
                                <label class="form-check-label" for="inlineCheckbox1">Local</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="businessForeignCheck" >
                                <label class="form-check-label" for="inlineCheckbox2">Foreign</label>
                            </div>
                            <div class="row mt-2">
                                <div class="col-4  d-none" id="businessLocal">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">ပြည်တွင်းရောင်းချမှုအချိုး</span><span class="eng">ပြည်တွင်းရောင်းချမှုအချိုး </span></label>
                                    <input type="number"  class="form-control mt-2 localBusinessRatio" >
                                </div>

                                <div class="col-4  d-none" id="businessForeign">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">ပြည်ပရောင်းချမှုအချိုး</span><span class="eng">ပြည်ပရောင်းချမှုအချိုး </span></label>
                                    <input type="number" name="" class="form-control mt-2 foreignBusinessRatio" >
                                </div>
                                <div class="col-4 d-none" id="businessForeignCountry">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">တင်ပို့သည့်နိုင်ငံ</span><span class="eng">Export Country</span></label>
                                    <select class="form-control businessCountry mt-2" >
                                        <option value="">Select</option>
                                        @foreach ($countries as $country)
                                        <option  value="{{ $country->id }}"> {{ $country->CountryName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="button" class="btn btn-primary addBusinessInfo">Save Changes</button>
					</div>
				</div>
			</div>
		</div> --}}
    {{-- export country --}}
    <div id="export_country" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span class="mm">တင်ပို့မည့်နိုင်ငံ (များ)
                        </span><span class="eng"> Export to Country </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="errorExport">

                    </ul>
                    <div class="row mt-2">
                        <div class="col-12">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">တင်ပို့သည့်နိုင်ငံ</span><span class="eng">Export Country
                                </span></label>
                            <select class="form-control exportCountry mt-2">
                                <option value="">Select</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}"> {{ $country->CountryName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary addExportCountry">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    {{-- transfer information --}}
    <div id="transfer_info" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm">နိုင်ငံခြား
                            မတည်ငွေရင်းပေးပို့သည်အချက်အလက်
                        </span><span class="eng">Foreign Capital Transfer Information </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addCapitalinfo" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <ul id="errorTransfer">

                        </ul>
                        <div class="row">
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပေးပို့သူအမျိုးအစား</span> <span class="eng">Type of
                                            Transferee</span></label>
                                    <select class="form-control" name="TransfereeType">
                                        <option value="">Select</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Company">Company</option>
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပေးပို့သူအမည်</span> <span class="eng"> Transferee
                                            Name</span></label>
                                    <input class="form-control" name="TransfereeName">
                                </fieldset>
                            </div>
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပမာဏ(အမေရိကန်ဒေါ်လာ)</span> <span class="eng">Amount
                                            (In USD)</span></label>
                                    <input class="form-control" name="amount">
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- loan information --}}
    <div id="loan_info" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm">ချေးငွေဆိုင်ရာအချက်အလက်
                        </span><span class="eng">Loan Information </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addTransferInfo" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div id="errorLoan">

                        </div>
                        <div class="row">
                            <div class="col-6 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ချေးငွေအမျိုးအစား</span> <span class="eng">Loan
                                            Type</span></label>
                                    <select class="form-control" name="loanType">
                                        <option value="">Select</option>
                                        @foreach ($loanType as $result)
                                            <option value="{{ $result->id }}">{{ $result->name }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-6 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပြည်တွင်း/ပြည်ပချေးငွေ</span> <span
                                            class="eng">Foreign/Local Loan</span></label>
                                    <select class="form-control" name="loanInfo">
                                        <option value="">Select</option>
                                        <option value="Local">Local</option>
                                        <option value="Foreign">Foreign</option>
                                    </select>
                                </fieldset>
                            </div>

                        </div>
                        <div class="row mt-3">
                            <div class="col-3 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ချေးယူမည့်အဖွဲ့အစည်း</span> <span class="eng">Name of
                                            Lender</span></label>
                                    <input class="form-control" name="loanOrg">
                                </fieldset>
                            </div>

                            <div class="col-3 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">အတိုးနှုန်း</span> <span class="eng">Interest Rate
                                            per annum</span></label>
                                    <input type="number" class="form-control" name="loanInterest">
                                </fieldset>
                            </div>
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">ချေးငွေပမာဏ</span> <span class="eng">Loan
                                            Amount</span></label>
                                    <input type="number" class="form-control" name="loanAmount">
                                </fieldset>
                            </div>
                            <div class="col-2 form-group">
                                <label><span class="mm">ငွေကြေး</span><span class="eng">Currency</span></label>
                                <select id="reinvestCurrency" class="form-control form-select" name="loneCurrency">
                                    <option value="">Select</option>
                                    @foreach ($currencies as $val)
                                        <option value="{{ $val->type }}">{{ $val->type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div id="radiobuttonloan" class="mt-3">
                            <h6><span class="mm">ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်ပါဝင်သည့် ချေးငွေစာချုပ် ရှိ/မရှိ</span>
                                <span class="eng">Have Loan Agreement including Repayment schedule ?(Yes/No)</span>
                            </h6>
                            <div class="form-check form-check-inline">
                                <input id="loanYes" class="form-check-input" type="radio" name="loanRadio"
                                    value="option1">
                                <label class="form-check-label" for="loanYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="loanNo" class="form-check-input" type="radio" name="loanRadio"
                                    value="option2" checked>
                                <label class="form-check-label" for="loanNo">No</label>
                            </div>
                            <div class="row loanAttach">
                                <div class="col-12 form-group">
                                    <fieldset class="form-group">
                                        <label><span class="mm">ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်ပါဝင်သည့်
                                                ချေးငွေစာချုပ်</span> <span class="eng">Loan Agreement including
                                                Repayment schedule</span></label>
                                        <input id="file" type="file" class="form-control" name="loanAtt">
                                    </fieldset>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button id="loanInformationButton" type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- foreign capital brought information --}}
    <div id="foreignCapital_info" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm">
                            နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</span>
                        <span class="eng">Period for foreign capital to be brought Information</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addForeignCapitalBrought" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <ul id="errorCapitalBrought"></ul>
                        <div class="row">
                            <div class="col-md-12">
                                <label><span
                                        class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                    </span><span class="eng">Information of foreign capital to be brought </span>
                                </label>
                                <select class="form-control mt-2" id="foreigncapitalselect" name="foreignCapitalType">
                                    <option value="">Select</option>
                                    <option class="eng" value="0">As Per Proposal</option>
                                    <option class="mm" value="0">မူလ</option>
                                    <option class="eng" value="1">Another Extension</option>
                                    <option class="mm" value="1">ထပ်တိုး</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (မှ)
                                        </span><span class="eng">Foreign capital to be brought(From)</span>
                                    </label>
                                    <input id="capitalFrom" type="date" class="form-control mt-2"
                                        onchange="calculate()" name="capitalFrom"
                                        value="{{ $profile->capital->CapitalBroughtDateFrom }}">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (ထိ)
                                        </span><span class="eng">Foreign capital to be brought(To)</span>
                                    </label>
                                    <input id="capitalTo" type="date" class="form-control mt-2" name="capitalTo"
                                        value="{{ $profile->capital->CapitalBroughtDateTo }}" readonly>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">နှစ်
                                        </span><span class="eng">Year</span>
                                    </label>
                                    <input id="year" type="number" class="form-control mt-2"
                                        onchange="calculate()" name="capitalYear"
                                        value="{{ $profile->capital->capital_brought_year }}">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">လ
                                        </span><span class="eng">Month</span>
                                    </label>
                                    <input id="month" class="form-control mt-2" onchange="calculate()"
                                        type="number" name="capitalMonth"
                                        value="{{ $profile->capital->capital_brought_month }}">
                                </fieldset>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button id="foreignCapitalButton" type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!----Start----------------------Local Product Modal------------------------------------------------------------------- -->

    <!----End----------------------Local Product Modal------------------------------------------------------------------- -->

    <!-- Start-----------------------Proposal Product Model--------------------------------------------------------------- -->
    <div id="ProposalProductModal" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="ProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 90%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 id="exampleModalLabel" class="modal-title-product">
                        <span id="p_title_mm" class="mm"></span>
                        <span id="p_title_eng" class="eng"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="foreign_productForm" method="post">
                    @csrf
                    <div class="modal-body row container-fluid m-0">
                        <input id="product_id" type="hidden" name="product_id">
                        <input id="product_type" type="hidden" name="product_type">
                        <input id="product_currency_id" type="hidden" name="product_currency_id">
                        <div id="errorProduct">

                        </div>
                        <input type="hidden" class="profile_id" value='{{ $profile->id }}'>
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="modallabel">
                                    <span id="p_label_eng" class="eng"></span>
                                    <span id="p_label_mm" class="mm"></span>
                                </label>
                                <input class="form-control Description" name="Description">
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                                <select class="form-control proposalHsCode_id product_search" name="proposalHsCode_id"
                                    required autocomplete="off">
                                    <option value="">Select</option>
                                    @foreach ($hsCode as $code)
                                        <option id="Pcode{{ $code->id }}" value="{{ $code->id }}">
                                            {{ $code->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ထုတ်ကုန်တံဆိပ်</span><span class="eng">Brands</span></label>
                                <input class="form-control Brand" name="Brand" required min="0"
                                    step="any">
                            </div>
                        </div>

                        <!--Start------ First Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">First Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-1-qty" name="product[qty][]" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-1-unit" name="product[unit][]" min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-1-price" name="product[price][]" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-1-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ First Year Product Foreign ---------------------------------->

                        <!--Start------ Second Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Second Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-2-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-2-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-2-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-2-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Second Year Product Foreign ---------------------------------->

                        <!--Start------ Third Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Third Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-3-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-3-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-3-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-3-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Third Year Product Foreign ---------------------------------->

                        <!--Start------ Fourth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Fourth Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-4-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-4-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-4-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-4-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Fourth Year Product Foreign ---------------------------------->

                        <!--Start------ Fifth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Fifth Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-5-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-5-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-5-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-5-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Fifth Year Product Foreign ---------------------------------->

                        <!--Start------ Sixth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Sixth Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-6-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-6-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-6-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-6-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Sixth Year Product Foreign ---------------------------------->

                        <!--Start------ Seventh Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Seventh Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-7-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-7-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-7-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-7-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Seventh Year Product Foreign ---------------------------------->

                        <!--Start------ Eighth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Eighth Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-8-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-8-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-8-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-8-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Eighth Year Product Foreign ---------------------------------->

                        <!--Start------ Ninth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Ninth Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-9-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-9-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-9-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-9-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Ninth Year Product Foreign ---------------------------------->

                        <!--Start------ Tenth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Tenth Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input class="form-control p-10-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control p-10-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input class="form-control p-10-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input class="form-control p-10-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Tenth Year Product Foreign ---------------------------------->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success btnSaveProduct">Save</button>
                        <button type="button" class="btn btn-success btnUpdateProduct">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End-----------------------Proposal Product Model--------------------------------------------------------------- -->

    <!-- Start-----------------------Actual Proposal Product Model--------------------------------------------------------------- -->
    <div id="ActualProposalProductModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 90%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 class="modal-title">
                        <span class="mm p_title"></span>
                        <span class="eng p_title"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post">
                    @csrf
                    <input type="hidden" name="export_type" />
                    <div class="modal-body row container-fluid m-0">
                        <div id="errorProduct"></div>
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="modallabel">
                                    <span class="eng p_label"></span>
                                    <span class="mm p_label"></span>
                                </label>
                                <input class="form-control" name="desc" required>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                                <select class="form-control" name="hs_code_id" autocomplete="off" required>
                                    <option value="">Select</option>
                                    @foreach ($hsCode as $code)
                                        <option value="{{ $code->id }}">{{ $code->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ထုတ်ကုန်တံဆိပ်</span><span class="eng">Brands</span></label>
                                <input class="form-control" name="brand" required>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input type="number" class="form-control" name="qty" min="0"
                                    step="any" required>
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control" name="unit" required>
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <select name="currency_id" class="form-control" disabled>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->type }}</option>
                                    @endforeach
                                </select>
                                <input name="currency_id" type="hidden">
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input type="number" class="form-control" name="total" step="0.01" required>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success save">Save</button>
                        <button type="button" class="btn btn-success update">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End-----------------------Actual Proposal Product Model--------------------------------------------------------------- -->

    <!-- Start---------------------------------------Proposal Service Model-------------------------------------------- -->
    <div id="ProposalServiceModal" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="ProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 90%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 id="exampleModalLabel" class="modal-title-product">
                        <i class="fa fa-user-o" aria-hidden="true"></i>
                        <span id="s_title_mm" class="mm"></span>
                        <span id="s_title_eng" class="eng"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="foreign_serviceForm" method="post">
                    @csrf
                    <div class="modal-body row container-fluid m-0">
                        <input id="product_id" type="hidden" name="product_id">
                        <input id="service_type" type="hidden" name="service_type">
                        <input id="service_currency_id" type="hidden" name="service_currency_id">
                        <div id="errorService"></div>
                        <div class="row mt-2">

                            <div class="col-md-6">
                                <label class="modallabel">
                                    <span id="s_label_eng" class="eng"></span>
                                    <span id="s_label_mm" class="mm"></span>
                                </label>
                                <input class="form-control Service_Description" required>
                            </div>

                            <!--Start------ First Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">First
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-1-qty" name="product[qty][]" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-1-unit" name="product[unit][]" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-1-price" name="product[price][]" required
                                        min="0" step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-1-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ First Year Product Foreign ---------------------------------->

                            <!--Start------ Second Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Second
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-2-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-2-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-2-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-2-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Second Year Product Foreign ---------------------------------->

                            <!--Start------ Third Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Third
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-3-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-3-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-3-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-3-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Third Year Product Foreign ---------------------------------->

                            <!--Start------ Fourth Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Fourth
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-4-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-4-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-4-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-4-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Fourth Year Product Foreign ---------------------------------->

                            <!--Start------ Fifth Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Fifth
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-5-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-5-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-5-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-5-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Fifth Year Product Foreign ---------------------------------->

                            <!--Start------ Sixth Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Sixth
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-6-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-6-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-6-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-6-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Sixth Year Product Foreign ---------------------------------->

                            <!--Start------ Seventh Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Seventh
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-7-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-7-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-7-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-7-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Seventh Year Product Foreign ---------------------------------->

                            <!--Start------ Eighth Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Eighth
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-8-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-8-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-8-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-8-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Eighth Year Product Foreign ---------------------------------->

                            <!--Start------ Ninth Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Ninth
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-9-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-9-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-9-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-9-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Ninth Year Product Foreign ---------------------------------->

                            <!--Start------ Tenth Year Product Foreign ---------------------------------->
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Tenth
                                    Year</span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                    <input class="form-control s-10-qty" name="Pqty" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                    <input class="form-control s-10-unit" name="Punit" min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="eng">Unit
                                            Price</span></label>
                                    <input class="form-control s-10-price" name="PunitPrice" required min="0"
                                        step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="eng">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="eng">Total
                                            Price</span></label>
                                    <input class="form-control s-10-total" name="PTotal" readonly>
                                </div>

                            </div>
                            <!--End------ Tenth Year Product Foreign ---------------------------------->

                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">မှတ်ချက်</span><span class="eng">Remark</span></label>
                                <textarea id="" name="remark" cols="30" rows="1" class="form-control Remark"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success btnSaveService">Save</button>
                        <button type="button" class="btn btn-success btnUpdateService">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- End---------------------------------------Proposal Service -------------------------------------------- -->

    <!-- Start-----------------------Actual Proposal Service Model--------------------------------------------------------------- -->
    <div id="ActualProposalServiceModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 90%;">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <h5 class="modal-title">
                        <span class="mm p_title"></span>
                        <span class="eng p_title"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post">
                    @csrf
                    <input type="hidden" name="export_type" />
                    <div class="modal-body row container-fluid m-0">
                        <div id="errorService"></div>
                        <div class="row mt-2">
                            <div class="col">
                                <label class="modallabel">
                                    <span class="eng p_label"></span>
                                    <span class="mm p_label"></span>
                                </label>
                                <input class="form-control" name="desc" required>
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Qty</span></label>
                                <input type="number" class="form-control" name="qty" min="0" required>
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="eng">Unit</span></label>
                                <input class="form-control" name="unit" required>
                            </div>

                        </div>

                        <div class="row mt-2">
                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency</span></label>

                                <select name="currency_id" class="form-control" disabled>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->type }}</option>
                                    @endforeach
                                </select>
                                <input name="currency_id" type="hidden">
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total
                                        Price</span></label>
                                <input type="number" step="0.01" class="form-control" name="total"
                                    step="0.01" required>
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">မှတ်ချက်</span><span class="eng">Remark</span></label>
                                <textarea id="" name="remark" cols="30" rows="1" class="form-control"></textarea>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success save">Save</button>
                        <button type="button" class="btn btn-success update">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End-----------------------Actual Proposal Product Model--------------------------------------------------------------- -->

    {{-- Investment period --}}
    <div id="invPeriod_info" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း
                        </span><span class="eng">Investment Period
                        </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div id="errorInvPeriod"></div>
                        <div class="row">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ (မှ)
                                        </span><span class="eng">Investment Start Date</span>
                                    </label>
                                    <input id="investmentStartDate" type="date" class="form-control mt-2"
                                        min="0" max="100" name="investmentStartDate"
                                        onchange="calculateInvLastDate()">
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)
                                        </span><span class="eng">Investment End Date</span>
                                    </label>
                                    <input id="investmentEndDate" type="date" class="form-control mt-2"
                                        min="0" max="100" name="investmentEndDate" readonly>
                                </fieldset>
                            </div>
                            <p class="mt-3"><span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span><span
                                    class="eng">Validity of Permit/Endorsement</span></p>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label><span class="mm">နှစ်</span><span class="eng">Year</span>
                                    </label>
                                    <input id="invYear" type="number" class="form-control mt-2" name="invYear"
                                        onchange="calculateInvLastDate()">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label><span class="mm">လ</span><span class="eng">Month</span>
                                    </label>
                                    <input id="invMonth" type="number" class="form-control mt-2" name="invMonth"
                                        onchange="calculateInvLastDate()">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label><span class="mm">ရက်</span><span class="eng">Day</span>
                                    </label>
                                    <input id="invDay" type="number" class="form-control mt-2" name="invDay"
                                        onchange="calculateInvLastDate()">
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer mt-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button id="btnSaveInvPeriod" type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- construction period modal  --}}
    <div id="construction_info" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span class="mm">တည်ဆောက်ရေးကာလ
                        </span><span class="eng">Construction Period
                        </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addConstructionInfo" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div id="errorConstruction">

                        </div>
                        <div class="row">
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">တည်ဆောက်ရေးကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                        </span><span class="eng">Information of Construction Period </span>
                                    </label>
                                    <select class="form-control" name="constructionType">
                                        <option value="">Select</option>
                                        <option class="eng" value="0">As Per Proposal</option>
                                        <option class="mm" value="0">မူလ</option>
                                        <option class="eng" value="1">First Time Extenstion</option>
                                        <option class="mm" value="1">ပထမအကြိမ်</option>
                                        <option class="eng" value="2">Second Times Extenstion</option>
                                        <option class="mm" value="2">ဒုတိယအကြိမ်</option>
                                        <option class="eng" value="3">Another Extension</option>
                                        <option class="mm" value="3">ထပ်တိုး</option>
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">တည်ဆောက်ရေးကာလ (စတင်)
                                        </span><span class="eng">Construction Period (Start Date)</span>
                                    </label>
                                    <input id="conStartDate" type="date" class="form-control mt-2"
                                        name="conStartDate" onchange="calculateConLastDate()">
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">တည်ဆောက်ရေးကာလ (ပြီဆုံး)
                                        </span><span class="eng">Construction Period (End Date)</span>
                                    </label>
                                    <input id="conEndDate" type="date" class="form-control mt-2" readonly
                                        name="conEndDate">
                                </fieldset>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">တည်ဆောက်ရေးကာလ (နှစ်)
                                        </span><span class="eng">Construction Period (In Year)</span>
                                    </label>
                                    <input id="conYear" type="number" class="form-control mt-2" min="0"
                                        max="100" name="conYear" onchange="calculateConLastDate()">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">တည်ဆောက်ရေးကာလ (လ)
                                        </span><span class="eng">Construction Period (In Month)</span>
                                    </label>
                                    <input id="conMonth" type="number" class="form-control mt-2" min="0"
                                        max="12" name="conMonth" onchange="calculateConLastDate()">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">တည်ဆောက်ရေးကာလ (ရက်)
                                        </span><span class="eng">Construction Period (In Days)</span>
                                    </label>
                                    <input id="conDay" type="number" class="form-control mt-2" min="0"
                                        max="31" name="conDay" onchange="calculateConLastDate()">
                                </fieldset>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button id="constructionPeriodButton" type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- appointed list  modal  --}}
    <div id="appointed_list" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title"><span
                            class="mm">ခန့်ထားပြီးနိုင်ငံခြားသားဝန်ထမ်း
                        </span><span class="eng">Appointed Labour
                        </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addAppointedLabour" method="POST" enctype="multipart/form-data">
                    <div class="modal-body" style="height: 500px;overflow-y: auto;">
                        <div id="errorAppointedLabour"></div>
                        <div class="row mx-auto">
                            <div class="col-md-6">
                                <label for="empName" class="eng">Name</label> <label for="empName"
                                    class="mm">အမည်</label>
                                <input required id="empName" type="text " class="form-control" name="name">
                            </div>
                            <div class="col-md-6">
                                <label for="phoneNo" class="eng"> Phone No. </label> <label for="phoneNo"
                                    class="mm"> ဖုန်းနံပါတ် </label>
                                <input required id="phoneNo" class="form-control" name="phone">
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empEmail" class="eng">Email</label> <label for="empEmail"
                                    class="mm"> အီးမေးလ် </label>
                                <input required id="empEmail" type="email " class="form-control" name="email">
                            </div>
                            <div class="col-md-6">
                                <label for="empPassport" class="eng"> Passport No </label> <label for="empPassport"
                                    class="mm"> နိုင်ငံကူးလက်မှတ်အမှတ် </label>
                                <input required id="empPassport" class="form-control" name="passportNo">
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empDob" class="eng"> Date of Birth </label> <label for="empDob"
                                    class="mm"> မွေးသက္ကရာဇ် (လရက်နှစ်) </label>
                                <input required id="empDob" type="date" class="form-control" name="dateOfBirth">
                            </div>
                            <div class="col-md-6">
                                <label for="empGender" class="eng"> Gender </label> <label for="empGender"
                                    class="mm"> ကျား/မ </label>
                                <select required id="empGender" class="form-control" name="gender">
                                    <option value="">Choose</option>
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empNationality" class="eng mb-2"> Nationality </label> <label
                                    for="empNationality" class="mm mb-2"> နိုင်ငံသား </label>
                                <select required id="empNationality" class="form-control" name="nationality_id">
                                    <option value="">Choose</option>
                                    @foreach ($nationality as $n)
                                        <option value="{{ $n->id }}">{{ $n->NationalityName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="empWorkPermit" class="eng"> Work Permit </label> <label
                                    for="empWorkPermit" class="mm"> အလုပ်လုပ်ခွင့်ကာလ </label>
                                <select required id="empWorkPermit" onchange="workDurationApproveDate()"
                                    class="form-control mt-2" name="workPermit">
                                    <option value="">Choose</option>
                                    @foreach ($work_permit_durations as $duration)
                                        <option value="{{ $duration->id }}">{{ $duration->duration }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empMicFrom" class="eng"> MIC Aprrove Duration (From) </label> <label
                                    for="empMicFrom" class="mm"> ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ) </label>
                                <input required id="empMicFrom" type="date" onchange="workDurationApproveDate()"
                                    class="form-control" name="startWorkingDate">
                            </div>
                            <div class="col-md-6">
                                <label for="empMicTo" class="eng"> MIC Aprrove Duration (To) </label> <label
                                    for="empMicTo" class="mm"> ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(အထိ) </label>
                                <input required id="empMicTo" type="date" class="form-control" name="endWorkingDate"
                                    readonly>
                            </div>
                        </div>

                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empMarital" class="eng"> Marital Status </label> <label
                                    for="empMarital" class="mm"> အိမ်ထောင် ရှိ/မရှိ </label>
                                <select required id="empMarital" class="form-control mt-2" name="maritalStatus">
                                    <option value="">Choose</option>
                                    <option value="1">Married</option>
                                    <option value="2">Unmarried</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="empCountry" class="eng mb-2"> Country of Passport Issue </label> <label
                                    for="empCountry" class="mm mb-2"> နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ </label>
                                <select required id="empCountry" class="form-control empCountry" name="passport_country_id">
                                    <option value="">Choose</option>
                                    @foreach ($countries as $c)
                                        <option value="{{ $c->id }}">{{ $c->CountryName }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empPosition" class="eng mb-2"> Labour Position </label> <label
                                    for="empPosition" class="mm mb-2"> ဝန်ထမ်းရာထူး </label>
                                <select required id="empPosition" class="form-control" name="position_id">
                                    <option value="">Choose</option>
                                    @foreach ($position as $p)
                                        <option value="{{ $p->id }}">{{ $p->PositionName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="empSalary" class="eng"> Current Salary </label> <label for="empSalary"
                                    class="mm"> လက်ရှိလစာ </label>
                                <div class="row mt-2">
                                    <div class="col-9">
                                        <input required type="number" id="empSalary" class="form-control" name="currentSalary"
                                            min="0">
                                    </div>
                                    <div class="col-3">
                                        <select required id="empCurrency" class="form-control"
                                            name="currency_id">
                                            <option value="1">USD</option>
                                            <option value="2">MMK</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label class="mb-2"><span class="mm">ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ</span><span
                                        class="eng"> Address in Local</span></label>
                                <br />
                                <textarea id="empLocalAddress" class="form-control" name="localAddress"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="mb-2"><span class="mm">ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ</span><span
                                        class="eng"> Address in Foreign</span></label>
                                <br />
                                <textarea id="empForeignAddress" class="form-control" name="foreignAddress"></textarea>
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empApprovalLetter"><span class="eng"> MIC Approval Letter No.
                                    </span><span class="mm"> ကော်မရှင်ခွင့်ပြုစာ အမှတ် </span></label>
                                <input required id="empApprovalLetter" class="form-control mt-2" name="approveLetterNo">
                            </div>
                            <div class="col-md-6">
                                <label for="comission-approval-date"><span class="eng">MIC Approval
                                        Date</span><span class="mm">ကော်မရှင်ခွင့်ပြု ရက်</span></label>
                                <input required id="comission-approval-date" type="date"
                                    onchange="workDurationApproveDate()" class="form-control mt-2" name="approveDate">
                            </div>
                        </div>
                        <div class="row mx-auto mt-2">
                            <div class="col-md-6">
                                <label for="empStayExtension"><span class="eng"> Stay Extension Times </span><span
                                        class="mm"> နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ </span></label>
                                <input required id="empStayExtension" type="number" class="form-control mt-2" min="0"
                                    name="stayExtentionTime">
                            </div>
                        </div>
                        <hr class="my-3">
                        <div id="labourAttachment" class="row mx-auto mt-2">

                        </div>
                        <div class="row mx-auto mt-2">
                            {{-- Attachments Section --}}
                            <h5 class="text-secondary"><span class="eng">Labour's Attachments</span><span
                                    class="mm">ဝန်ထမ်း၏ပူးတွဲဖိုင်များ</span></h5>
                            <div class="col-md-6">
                                <label for="appointed-letter-attach"><span class="eng">Appointed Letter (MIC Permit)
                                    </span><span class="mm"> MIC မှ ခန့်အပ်စာ </span></label>
                                <input required id="appointed-letter-attach" type="file" accept="application/pdf"
                                    class="form-control mt-2" name="appointed_letter" required>
                            </div>
                            <div class="col-md-6">
                                <label for="labour-notry-attach"><span class="eng"> Labour's Photo </span><span
                                        class="mm"> ဝန်ထမ်းဓာတ်ပုံ </span></label>
                                <input required id="labour-notry-attach" type="file" type="file" accept="image/*"
                                    class="form-control mt-2" name="labourPhoto_attach" required>
                            </div>
                            <div class="col-md-12 my-2">
                                <label for="passportAtt"><span class="eng"> Passport Copy (Including Final Arrival
                                        Date) </span><span class="mm"> နိုင်ငံကူးလက်မှတ် မိတ္တူ
                                        (နောက်ဆုံးရောက်ရှိသည့်နေ့ ကိုပါပူးတွဲတင်ပြရမည်) </span></label>
                                <input required id="passportAtt" type="file" accept="application/pdf"
                                    class="form-control mt-2" name="passport_attach" required>
                            </div>
                            <div class="col-md-12">
                                <label for="pledge-allegiance-attach"><span class="eng">Pledge of
                                        Allegiance</span><span class="mm">ကတိဝန်ခံချက်</span></label>
                                <input required type="file" id="pledge-allegiance-attach" accept="application/pdf""
                                    class="form-control mt-2" name="PledgeAllegianceAttach" required>
                            </div>
                            <input id="labourId" name="labourId" class="form-control mt-2" hidden>
                            <div id="more-attach" class="mt-3">
                                <div id="more-attach-append-area">
                                    <p class="fs-5">Additional Attachments</p>
                                </div>
                                <div id="add-more-attachs-btn" class="d-flex justify-content-center mt-3">
                                    <button type="button" onclick="addMoreAttachment()"
                                        class="btn btn-outline-green btn-sm">+ Add New Attachment</button>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button id="empSubmit" type="submit" class="btn btn-primary" name="empSubmit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- reinvestment modal --}}
    <div id="ReinvestModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="ReinvestModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <div id="errorReinvest">

                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label><span class="eng">Budget Year</span><span class="mm">အမြတ်ငွေရရှိခဲ့သည့်
                                    ဘဏ္ဍာနှစ်</span></label>
                            <input name="budgetYear" class="form-control budgetYear mt-1" placeholder="၂၀၁၈-၂၀၁၉">
                        </div>
                        <div class="col-6">
                            <label><span class="eng">Reinvestment Budget Year</span><span
                                    class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် ဘဏ္ဍာနှစ်</span></label>
                            <input name="reinvestYear" class="form-control reinvestYear mt-1" placeholder="၂၀၁၉-၂၀၂၀">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <label><span class="eng">Reinvestment Period(From)</span><span
                                    class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့်ဘဏ္ဍာနှစ်(မှ)</span></label>
                            <input type="month" name="fromDate" class="form-control fromDate mt-1">
                        </div>
                        <div class="col-6">
                            <label><span class="eng">Reinvestment Period(To)</span><span
                                    class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့်ဘဏ္ဍာနှစ်(အထိ)</span></label>
                            <input type="month" name="toDate" class="form-control toDate mt-1">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <label><span class="eng">Reinvestment Profit</span><span
                                    class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် အမြတ်ငွေ</span></label>
                            <input type="number" name="profit" class="form-control profit mt-1" step="any">
                        </div>
                        <div class="col-2">
                            <label></label>
                            <select id="reinvest_currency" class="form-control form-select mt-1">
                                @foreach ($currencies as $val)
                                    <option value="{{ $val->id }}">{{ $val->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="text-danger mb-2">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့ခြင်းမှ
                            ဝင်ငွေခွန်ကင်းလွတ်ခွင့်(သို့မဟုတ်) သက်သာခွင့်ခံစားခဲ့ခြင်းရှိပါသလား။</label><br>
                        <div class="form-check form-check-inline ms-2">
                            <input id="taxYes" class="form-check-input" type="radio" name="reinvestTaxExempt"
                                value="1">
                            <label class="form-check-label" for="taxYes"> Yes </label>
                        </div>
                        <div class="form-check form-check-inline ms-2">
                            <input id="taxNo" class="form-check-input" type="radio" name="reinvestTaxExempt"
                                value="0" checked>
                            <label class="form-check-label" for="taxNo"> No </label>
                        </div>

                    </div>
                    {{-- <div class="row mt-3 d-none" id="taxExemptDiv">
                        <div class="col-4">
                            <label><span class="eng">Approved budget year</span><span class="mm">ခွင့်ပြုခဲ့သည့်
                                    ဘဏ္ဍာနှစ်</span></label>
                            <input name="approvedYear" class="form-control approvedYear mt-1"
                                placeholder="၂၀၁၈-၂၀၁၉">
                        </div>
                        <div class="col-4">
                            <label><span class="eng">Approved Budget year(From)</span><span
                                    class="mm">ခွင့်ပြုခဲ့သည့်ဘဏ္ဍာနှစ်(မှ)</span></label>
                            <input type="month" name="approvedYearFrom" class="form-control approvedYearFrom mt-1">
                        </div>
                        <div class="col-4">
                            <label><span class="eng">Approved Budget year(To)</span><span
                                    class="mm">ခွင့်ပြုခဲ့သည့်ဘဏ္ဍာနှစ်(အထိ)</span></label>
                            <input type="month" name="approvedYearTo" class="form-control approvedYearTo mt-1">
                        </div>
                        <div class="col-4 mt-3">
                            <label><span class="eng">Tax-incentive budget year</span><span
                                    class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်</span></label>
                            <input name="taxIncentiveYear" class="form-control taxIncentiveYear mt-1"
                                placeholder="၂၀၁၈-၂၀၁၉">
                        </div>
                        <div class="col-4 mt-2">
                            <label><span class="eng">Tax-incentive year(From)</span><span
                                    class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်(မှ)</span></label>
                            <input type="month" name="taxYearFrom" class="form-control taxYearFrom mt-1">
                        </div>
                        <div class="col-4 mt-2">
                            <label><span class="eng">Tax-incentive year(To)</span><span
                                    class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်(အထိ)</span></label>
                            <input type="month" name="taxYearTo" class="form-control taxYearTo mt-1">
                        </div>
                        <div class="col-6 mt-2">
                            <label><span class="eng">Reinvestment Profit</span><span
                                    class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့်အမြတ်ငွေ</span></label>
                            <input type="number" name="taxIncentiveProfit"
                                class="form-control taxIncentiveProfit mt-1" step="any">
                        </div>
                        <div class="col-2 mt-2">
                            <label></label>
                            <select class="form-control mt-2 form-select" id="taxCurrency">
                                @foreach ($currencies as $val)
                                    <option value="{{ $val->id }}">{{ $val->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div> --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="reinvestSave" type="button" class="btn btn-success">Save</button>
                </div>
            </div>
        </div>
    </div>
    {{-- Transfer Currency Modal --}}
    <div id="transferModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" id="profitForm">
                <div class="modal-header text-white" style="background-color: #00ab46;">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row container">
                    <div id="profitTransfererror"></div>
                    <div class="row">
                        <div class="col-4">
                            <label><span class="eng">Fiscal year transferred</span><span class="mm">လွှဲပြောင်းခဲ့သည့် ဘဏ္ဍာနှစ်</span></label>
                            <input name="transferYear" id="transferYear" class="form-control mt-1" placeholder="၂၀၁၈-၂၀၁၉">
                        </div>
                        <div class="col-4">
                            <label><span class="eng">Amount transferred</span><span
                                    class="mm">လွှဲပြောင်းခဲ့သည့် ပမာဏ</span></label>
                            <input name="transferAmount" id="transferAmount" class="form-control mt-1" >
                        </div>
                        <div class="col-4">
                            <label><span class="eng">Currency</span><span
                                    class="mm">ငွေကြေး</span></label>
                            <select name="transferCurrency" id="transferCurrency" class="form-control mt-1">
                                @foreach ($currencies as $val)
                                    <option value="{{ $val->id }}">{{ $val->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <label for=""> <span class="eng">Name of transferee</span> <span class="mm">လွှဲပြောင်းလက်ခံ သူအမည်</span> </label>
                            <input type="text" name="transfereeName" id="transfereeName" class="form-control">
                        </div>
                        <div class="col-6">
                            <label for=""> <span class="eng">Transfer receiving country</span> <span class="mm">လွှဲပြောင်း လက်ခံသည့် နိုင်ငံ</span> </label>
                            <select class="form-control" name="transferCountry" id="transferCountry">
                                <option value="">Select</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">
                                        {{ $country->CountryName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success " id="saveProfitTransfer">Save</button>
                </div>
            </div>
        </div>
    </div>
    @stack('modal')
    {{-- modal end --}}
    <br>

    <script>
        $.fn.modal.Constructor.prototype.enforceFocus = function() {};

        if ("{{ $product }}") {
            /**
             * Show Specific Tables Based on Selected Export Type Value (Product & Service)
             */
            var PexportType = "{{ $productExportType }}";
            if (PexportType == "1") {
                $('#foreignForm').removeClass('d-none')
            } else if (PexportType == "2") {
                $('#localForm').removeClass('d-none')
            } else if (PexportType == "3") {
                $('#foreignForm').removeClass('d-none')
            } else if (PexportType == "4") {
                $('#foreignForm').removeClass('d-none')
                $('#localForm').removeClass('d-none')
            }

            /**
             * Show Selected Multiple Countires Value (Product)
             */
            @json($PECountryId).forEach((id) => {
                self[`productCountry${id}`].selected = true;
            });

        } else {
            console.log("there is no product");
        }

        if ("{{ $service }}") {
            var SexportType = "{{ $serviceExportType }}";
            if (SexportType == "1") {
                $('#foreignServiceForm').removeClass('d-none')
            } else if (SexportType == "2") {
                $('#localServiceForm').removeClass('d-none')
            } else if (SexportType == "3") {
                $('#foreignServiceForm').removeClass('d-none')
            } else if (SexportType == "4") {
                $('#foreignServiceForm').removeClass('d-none')
                $('#localServiceForm').removeClass('d-none')
            }
            /**
             * Show Selected Multiple Countires Value (Service)
             */
            @json($SECountryId).forEach((id) => {
                self[`serviceCountry${id}`].selected = true;
            });
        } else {
            console.log("there is no service");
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
                    <input class="form-control" placeholder="Description" name="add${upperPrefix}Att[][desc]">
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
        $(document).ready(function() {
            let investor_type = "{{ $profile->main_investor_type }}";
            // console.log(investor_type);
            if (investor_type == 1) {
                $('#inv_individual').show(800);
                $('#inv_company').hide(1000);
                $('#inv_government').hide(1000);
            } else if (investor_type == 2) {
                $('#inv_company').show(800);
                $('#inv_individual').hide(1000);
                $('#inv_government').hide(1000);
            } else if (investor_type == 3) {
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
        })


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
                $('.parent_company_country').val(null).trigger('change');

            } else {
                $(".parentInfo").hide(1000);
                $(".parentInfo").find("input").val("");
                $(".parentInfo").find("textarea").val("");
                $(".parentTypeSelect").find("select").val("Company");
                $('.parent_company_country').val(null).trigger('change');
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
         * Appointed Labour's MIC Approve Date From To Base on Work Permit
         */
        $('#empWorkPermit').on('change', function() {
            let work_permit_id = $(this).val();
            if (work_permit_id == 1) {
                $('#empMicTo').attr('readonly', true);
            } else if (work_permit_id == 2) {
                $('#empMicTo').attr('readonly', true);
            } else if (work_permit_id == 3) {
                $('#empMicTo').attr('readonly', true);
            } else if (work_permit_id == 4) {
                $('#empMicTo').attr('readonly', true);
            } else {
                $('#empMicTo').val('');
                $('#empMicTo').attr('readonly', false);
            }
        })

        function workDurationApproveDate() {
            let work_permit_id = $('#empWorkPermit').val();
            let duration;
            if (work_permit_id == 1) {
                m = 6;
                d = 0;
                duration = m + d;
            } else if (work_permit_id == 2) {
                m = 12;
                d = 0;
                duration = m + d;
            } else if (work_permit_id == 3) {
                m = 18;
                d = 0;
                duration = m + d;
            } else if (work_permit_id == 4) {
                m = 24;
                d = 0;
                duration = m + d;
            }

            if (duration) {
                var month = parseInt(m);
                var day = parseInt(d);
                dt = new Date(document.getElementById('empMicFrom').value);
                dt.setMonth(dt.getMonth() + month);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);
                $('#empMicTo').val(dt.toISOString().split('T')[0]);
            }

            /**
             * Check MIC Approve Date and Comission Approve Date equal or not
             */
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


        /**
         * Dynamic Add Other Investment Items
         */
        var i = 1;
        const otherCapital = document.getElementById("otherCapital");

        function addCapitalOther() {

            let itemName = $('#other_item_dscp').val();
            let mmk = $('#other_item_mmk').val();
            let usd = $('#other_item_usd').val();
            if (itemName == '' && mmk == '' && usd == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger"></ul>');
                $('#otherItemError ul').append(
                    '<li>Item name is required.</li> <li>Myanmar kyat is required.</li><li>USD is required.</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                );
            } else if (itemName == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger"></ul>');
                $('#otherItemError ul').append(
                    '<li>Item name is required.</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                );
            } else if (mmk == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger"></ul>');
                $('#otherItemError ul').append(
                    '<li>Myanmar kyat is required.</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                );
            } else if (usd == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger"></ul>');
                $('#otherItemError ul').append(
                    '<li>USD is required.</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                );
            } else {
                $('#otherItemError').html('');
                $('#other_item_modal').modal('hide');
                $('#other_items').after(
                    `<tr id='dynamic-attach-input-${i}'>
                    <td><input class="form-control text-center" readonly name="otherDescription[]"  value="${document.getElementById('other_item_dscp').value}"> </td>
                    <td><input class="form-control" readonly value="${document.getElementById('other_item_mmk').value}" min="0" value="33" name="otherMMK[]" ></td>
                    <td class="d-flex">
                        <input class="form-control" readonly value="${document.getElementById('other_item_usd').value}" min="0" value="22" name="otherUSD[]">
                        <button type='button' onclick="deleteDyanmicAttach2('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
                    </td>
                </tr>`);

                i++;


                // Auto Add Investment Item Value When User Click Other Button and Enter Value (Investment Capital)
                $('.mmk').on('input', function() {
                    var totalMMK = 0;
                    $('.mmk').each(function() {
                        var value = $(this).val();
                        if ($.isNumeric(value)) {
                            totalMMK += parseFloat(value);
                        }
                    })
                    $('.totalMMK').val(totalMMK);
                })

                $('.usd').on('input', function() {
                    var totalUSD = 0;
                    $('.usd').each(function() {
                        var value = $(this).val();
                        if ($.isNumeric(value)) {
                            totalUSD += parseFloat(value);
                        }
                    })
                    $('.totalUSD').val(totalUSD);
                })
            }

        }

        function deleteDyanmicAttach2(id) {
            var childItem = document.getElementById(id);
            var totalMMK = document.querySelector('.totalMMK').value;
            var totalUSD = document.querySelector('.totalUSD').value;

            var deletedItemMMKValue = childItem.childNodes[3].children[0].value;
            var deletedItemUSDValue = childItem.childNodes[5].children[0].value;

            var actualTotalMMK = totalMMK - deletedItemMMKValue;
            var actualTotalUSD = totalUSD - deletedItemUSDValue;

            document.querySelector('.totalMMK').value = actualTotalMMK;
            document.querySelector('.totalUSD').value = actualTotalUSD;

            otherCapital.removeChild(childItem);
        }
        other_item_modal.addEventListener('hidden.bs.modal', function() {
            this.querySelector('form').reset()
        })

        /**
         * Auto Add Investment Item Total Value When Page Load (Investment Capital)
         */
        var totalMMK = 0;
        $('.mmk').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalMMK += parseFloat(value);
            }
        })
        $('.totalMMK').val(totalMMK);

        var totalUSD = 0;
        $('.usd').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalUSD += parseFloat(value);
            }
        })
        $('.totalUSD').val(totalUSD);


        /**
         * Auto Add Investment Item Value When User Enter Value (Investment Capital)
         */
        $('.mmk').on('input', function() {
            var totalMMK = 0;
            $('.mmk').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalMMK += parseFloat(value);
                }
            })
            $('.totalMMK').val(totalMMK);
        })

        $('.usd').on('input', function() {
            var totalUSD = 0;
            $('.usd').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalUSD += parseFloat(value);
                }
            })
            $('.totalUSD').val(totalUSD);
        })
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

@section('scripts')
    <script>
        function hideMachineCountry() {
            document.getElementById('importCtryContainer').classList.add('d-none');
            // document.getElementsByClassName('country_id')[0].classList.add('d-none');
            document.getElementById('m_type_container').classList.replace('col-md-6', 'col-md-12');
        }

        function showMachineCountry() {
            document.getElementById('importCtryContainer').classList.remove('d-none');
            // document.getElementsByClassName('country_id')[0].classList.remove('d-none');
            document.getElementById('m_type_container').classList.replace('col-md-12', 'col-md-6');
        }

        function hideRawCountry() {
            document.getElementById('exportCtryContainer').classList.add('d-none');
            // document.getElementsByClassName('country_id1')[0].classList.add('d-none');
            document.getElementById('r_type_container').classList.replace('col-md-6', 'col-md-12');
        }

        function showRawCountry() {
            document.getElementById('exportCtryContainer').classList.remove('d-none');
            // document.getElementsByClassName('country_id1')[0].classList.remove('d-none');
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
        var fetchLocalProduct = "{{ URL::route('proposal.fetchLocalProduct') }}"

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

        var landRentAdd = "{{ URL::route('addLandRent') }}";
        var landRentGet = "{{ URL::route('getLandRent') }}";
        var landRentDel = "{{ URL::route('deleteLandRent') }}";

        var landAreaAdd = "{{ URL::route('addLandArea') }}";
        var landAreaGet = "{{ URL::route('getLandArea') }}";
        var landAreaDel = "{{ URL::route('deleteLandArea') }}";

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
            var year = parseInt(document.getElementById('year').value) || 0;
            var month = parseInt(document.getElementById('month').value) || 0;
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

            var year = parseInt($('#leasePeriod_year').val()) || 0;
            var month = parseInt($('#leasePeriod_month').val()) || 0;
            var day = parseInt($('#leasePeriod_date').val()) || 0;

            var noOfmonths = (year * 12) + month;

            dt = new Date($('#landRentFrom').val());
            console.log(dt.getDate(), dt.getMonth(), dt.getFullYear());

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
            var year = parseInt(document.getElementById('invYear').value) || 0;
            var month = parseInt(document.getElementById('invMonth').value) || 0;
            var day = parseInt(document.getElementById('invDay').value) || 0;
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
            var year = parseInt($('#conYear').val()) || 0;
            var month = parseInt($('#conMonth').val()) || 0;
            var day = parseInt($('#conDay').val()) || 0;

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

    <script src="{{ asset('js/customJSFiles/profile/reinvestment.js') }}"></script>
    {{-- Transfer Currency Js --}}
    <script src="{{ asset('js/customJSFiles/profile/transferCurrency.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/AppointedList.js') }}"></script>

    <script src="{{ asset('js/customJSFiles/profile/constructionPeriod.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/jointVenture.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/director.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/affiliateCompany.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/capitalTransferInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/shareholder.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/loanInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/businessInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/buildingInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/land.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/landRent.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/landAera.js') }}"></script>
    <script src="{{ url('js/customJSFiles/proposal/item/proposalMachine.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/ProposalRaw.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/InvPeriod.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/foreignCapitalBrought.js') }}"></script>

    <!-- Data Tables -->
    <script src="{{ asset('js/customJSFiles/proposal/item/ProposalProduct.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/ProposalService.js') }}"></script>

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
            $('#landDiv').hide();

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
                $('#LandRentTable').html("");
                $('#landAreaTable').html("")

                $.ajax({
                    type: 'get',
                    url: '{{ URL::route('initialLandInfo') }}',
                    dataType: "json",
                    success: function(response) {
                        for (let land_id of document.getElementsByClassName('land_id')) {
                            console.log(response.newLand.id);
                            land_id.value = response.newLand.id;
                        }
                        $('#cancelBtn').val(response.newLand.id);
                    }
                })
            });
            $('#cancelBtn').click(function() {
                $.ajax({
                    type: 'post',
                    url: '{{ URL::route('cancleLandInfo') }}',
                    data: {
                        id: $('#cancelBtn').val()
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log(response);
                    }
                })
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
            $('.machine_search').select2({
                theme: "bootstrap-5",
                dropdownParent: $('#MachineModal')
            });
            $('.raw_search').select2({
                theme: "bootstrap-5",
                dropdownParent: $('#RawModal')
            });
            // $('.product_search').select2({
            //     theme: "bootstrap-5",
            //     dropdownParent: $('#ProposalProductModal')
            // });
            $('.fellow_search').select2({
                theme: "bootstrap-5",
                dropdownParent: $('#fellowInvestCom')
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
                    `<span class="text-danger ms-3">* ၁၀နှစ်အတွင်းခန့်ထားသည့် ပြည်တွင်းလူအရေအတွက်ထက်များနေပါသည် ။</span>`;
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
                    `<span class="text-danger ms-3"> * ၁၀နှစ်အတွင်းခန့်ထားသည့် ပြည်ပလူအ‌ရေအတွက်ထက်များနေပါသည် ။</span>`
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

        $('input[name="reinvest"]').click(function() {
            if ($("#reinvestYes").is(":checked")) {
                $('#reinvestDiv').removeClass('d-none');
            } else {
                $('#reinvestDiv').addClass('d-none');
            }
        });

        $('input[name="reinvestTaxExempt"]').click(function() {
            if ($("#taxYes").is(":checked")) {
                $('#taxExemptDiv').removeClass('d-none');
            } else {
                $('#taxExemptDiv').addClass('d-none');
            }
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
            // console.log(investmentFormValueO);
            if (investmentFormValueO == 3 || investmentFormValueO == 4) {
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
                $('.romcInput').val('');
                $('.rofiInput').val('');
                let investmentFormValue = $('#investmentForm').val()
                console.log(investmentFormValue);

                if (investmentFormValue == 1) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 2) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 0) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 3) {
                    $("#RomcDiv").show(500);
                    $("#RofiDiv").show(500);
                }
                if (investmentFormValue == 4) {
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
            $('#ckltotal').val(totalSum);
            let totalValue = $('#ckltotal').val();
                $('#overText').html('');
                $('#button100').prop('disabled', false);
        });
    </script>

<script>
        function Percentvalidate() {
            $('#totalpercent').val();
            let totalValue = $('#totalpercent').val();
            let Over100 = "* Total value of In Cash, In Kind and Loan must not exceed 100%"
            if (totalValue > 100) {
                $('#overText').html(Over100);
                $('#button100').prop('disabled', true);
            } else {
                console.log("Lower the 100");
                $('#overText').html('');
                $('#button100').prop('disabled', false);
            }
        };
    </script>

    <!--  Domestic and foreign products table show hide function -->
    <script>
        function ShowHideForm(status) {
            document.querySelectorAll('.PexportType').forEach(v => v.value = status.value)
            if (status.value == "0") {
                document.querySelector("#localForm").classList.add("d-none");
                document.querySelector("#foreignForm").classList.add("d-none");
            } else if (status.value == "1") {
                document.querySelector("#localForm").classList.add("d-none");
                document.querySelector("#foreignForm").classList.remove("d-none");
            } else if (status.value == "2") {
                document.querySelector("#localForm").classList.remove("d-none");
                document.querySelector("#foreignForm").classList.add("d-none");
            } else if (status.value == "3") {
                document.querySelector("#localForm").classList.add("d-none");
                document.querySelector("#foreignForm").classList.remove("d-none");
            } else if (status.value == "4") {
                document.querySelector("#localForm").classList.remove("d-none");
                document.querySelector("#foreignForm").classList.remove("d-none");
            }
        };
    </script>

    <!--  Domestic and foreign Service products table show hide function -->
    <script>
        function ShowHideServiceForm(status) {
            document.querySelectorAll('.SexportType').forEach(v => v.value = status.value)
            if (status.value == "0") {
                document.querySelector("#localServiceForm").classList.add("d-none");
                document.querySelector("#foreignServiceForm").classList.add("d-none");
            } else if (status.value == "1") {
                document.querySelector("#localServiceForm").classList.add("d-none");
                document.querySelector("#foreignServiceForm").classList.remove("d-none");
            } else if (status.value == "2") {
                document.querySelector("#localServiceForm").classList.remove("d-none");
                document.querySelector("#foreignServiceForm").classList.add("d-none");
            } else if (status.value == "3") {
                document.querySelector("#localServiceForm").classList.add("d-none");
                document.querySelector("#foreignServiceForm").classList.remove("d-none");
            } else if (status.value == "4") {
                document.querySelector("#localServiceForm").classList.remove("d-none");
                document.querySelector("#foreignServiceForm").classList.remove("d-none");
            }
        };
    </script>
    <script>
        var i = 2;
        const moreAttach = document.getElementById("more-attach");
        const moreAttachAppendArea = document.getElementById("more-attach-append-area");

        function addMoreAttachment(id= '', name = '', href = '') {
            let required = name ? '' : ' required';
            let readonly = name ? ' readonly': '';
            let view = name ? `<a href="${href}" class='ms-2 btn btn-primary' target="_blank">View</a>` : '';
            moreAttachAppendArea.insertAdjacentHTML("beforeend", `
            <div id='more-attach-div-${i}' class="d-flex px-1 mt-3">
                <input placeholder="description" class="form-control" name='descAttach[${id}]' value="${name}"${required}>
                <input class="ms-2 form-control" type="file" name='addAttach[${id}]'${required}>
                ${view}
                <button onclick='deleteAttach(${i})' class='ms-2 btn btn-outline-danger'><i class="fas fa-trash"></i></button>
            </div>`);
            i++;
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }
    </script>
    <script>
        const canEdit = @js($profile->status != 2);
    </script>

    {{-- Local Capital // Foreign Capital // Total --}}
    <script>
        /**
         * When Page Load (Investment Capital)
         */
        var totalMMK2 = 0;
        $('.mmK2').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalMMK2 += parseFloat(value);
            }
        })
        $('#totalMMK2').val(totalMMK2);

        var totalUSDT2 = 0;
        $('.usdT2').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalUSDT2 += parseFloat(value);
            }
        })
        $('#totalUSDT2').val(totalUSDT2);

        /**
         * When User Enter Value (Investment Capital)
         */
        $('.mmK2').on('input', function() {
                var totalMMK2 = 0;
                $('.mmK2').each(function() {
                    var value = $(this).val();
                    if ($.isNumeric(value)) {
                        totalMMK2 += parseFloat(value);
                    }
                })
                $('#totalMMK2').val(totalMMK2);
            });
        $('.usdT2').on('input', function(){
            var totalUSDT2 = 0;
            $('.usdT2').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalUSDT2 += parseFloat(value);
                }
            })
            $('#totalUSDT2').val(totalUSDT2);
        })
    </script>

    <script>
       $('input[name="tranferCur"]').click(function() {
            var checkVal = $(this).val();
            if (checkVal == 1) {
                $('#transferDiv').removeClass('d-none');
            }
            if (checkVal == 0) {
                $('#transferDiv').addClass('d-none');
            }
        });
    </script>

    <script>
        $(document).ready(function () {
            var checkVal = $("input[name='commercialChecked']:checked").val();
            if (checkVal == null) {
                $('#commercialDT').hide(500);
                $('#commercialDT2').hide(500);
            }
            if (checkVal == 1) {
                $('#commercialDT').show(500);
                $('#commercialDT2').hide(500);
            }
            if (checkVal == 2) {
                $('#commercialDT2').show(500);
                $('#commercialDT').hide(500);
            }
        });
        ($("input[name='commercialChecked']")).click(function () {
            if ( $(this).val() == 1) {
                $('#commercialDT').show(500);
                $('#commercialDT2').hide(500);
            }

            if($(this).val() == 2) {
                $('#commercialDT').hide(500);
                $('#commercialDT2').show(500);
            }
        });
    </script>
@endsection
