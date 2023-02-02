<div id="companyProfile" class="border border-2 tabcontentHead pb-5 mb-5">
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
            <span type="button" class="close" data-bs-dismiss="alert" aria-label="Close"
                style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>
        </ul>
    @endif
    <h3 class="text-center my-3"><span class="mm">ကုမ္ပဏီအချက်အလက်</span><span class="en">COMPANY
            PROFILE‌</span></h3>
    <hr>
    <form id="myForm" class="form-inline container" method="POST" action="{{ route('profile.store') }}"
        enctype="multipart/form-data">
        @csrf
        <!-- --------------------------Profile Start------------------------------------------ -->
        <div class="row">
            <div class="col-4">
                <fieldset class="form-group">
                    <label>
                        <span class="mm">ကုမ္ပဏီအမည်(အင်္ဂလိပ်)</span>
                        <span class="en">Company Name</span>
                    </label>
                    <input class="form-control" value="{{ $profile->CompanyName }}" name="CompanyName"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label>
                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                        <span class="en">Registeration No</span>
                    </label>
                    <input class="form-control" value="{{ $profile->CompanyRegistrationNo }}" name="comRegisterNo"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span><span class="en">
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
                    <label class="text-danger"><span class="mm">*စီးပွားဖြစ်စတင်သည့်ရက်စွဲ ရှိပါသလား? </span><span
                            class="en">Commercial Date </span></label>
                    <label><input type="radio" class="form-check-input ml-3" name="commercialChecked" value="1"
                            {{ $profile->commercialChecked == '1' ? 'checked' : '' }}><span class="text-dark">
                            Yes</span></label>
                    <label><input type="radio" class="form-check-input" name="commercialChecked" value="2"
                            {{ $profile->commercialChecked == '2' ? 'checked' : '' }}><span class="text-dark">
                            No</span></label>
                    <div class="row mt-2" id="commercialDT">
                        <div class="col-4">
                            <label><span class="mm">စီးပွားဖြစ်စတင်သည့်ရက်စွဲ :</span><span class="en">Commercia
                                    Date :</span></label>
                        </div>
                        <div class="col-8">
                            <input type="date" class="form-control" value="{{ $profile->CommercialDate }}"
                                name="comCommercialdate" {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </div>
                    </div>
                    <div class="row mt-2" id="commercialDT2">
                        <div class="col-5">
                            <label><span class="mm">စီးပွားဖြစ်စတင်သည့်ခန့်မှန်း ရက်စွဲ :</span><span
                                    class="en">Commercia Date :</span></label>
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
                    <label><span class="mm">ကုမ္ပဏီအမျိုးအစား</span><span class="en">Company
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
                    <label><span class="mm">ကုမ္ပဏီအခြေအနေ</span><span class="en">Company
                            Status</span></label>
                    <select name="comStatus" class="form-control" {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                    <label><span class="mm">နိုင်ငံခြားကုမ္ပဏီ</span><span class="en">Foregin
                            Company</span></label>
                    <select name="comForeign" class="form-control" {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                        <span class="en">Small Company</span>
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
                    <label><span class="mm">ပြည်နယ်/ တိုင်းဒေသကြီး</span><span class="en">Region/State</span></label>
                    <select name="officeRegion" class="form-control abc" id="office-region" data-val="1" disabled>
                        <option value="">Select</option>
                        @foreach ($region as $result)
                            <option value="{{ $result->id }}" {{ $profile->office_region_id == $result->id ? 'selected' : '' }}>
                                {{ $result->RegionName }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div> --}}
            {{-- <div class="col-4">
                <fieldset class="form-group">
                    <label><span class="mm">ခရိုင် </span><span class="en">District </span></label>
                    <select disabled name="officeDistrict" class="form-control" id="office-district" disabled>
                        <option value="">Select</option>
                        @foreach ($district as $result)
                            <option value="{{ $result->id }}" {{ $profile->office_district_id == $result->id ? 'selected' : '' }}>
                                {{ $result->DistrictName }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div> --}}
            {{-- <div class="col-4">
                <fieldset class="form-group">
                    <label><span class="mm">မြို့နယ်</span><span class="en">Township</span></label>
                    <select disabled name="officeTownship" class="form-control" id="office-township" disabled>
                        <option value="">Select</option>
                        @foreach ($township as $result)
                            <option value="{{ $result->id }}" {{ $profile->office_township_id == $result->id ? 'selected' : '' }}>
                                {{ $result->TownshipName }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div> --}}
            <div class="col-12 mt-3">
                <fieldset class="form-group">
                    <label><span class="mm">ရုံးခန်းလိပ်စာ</span><span class="en">Office
                            Address</span></label> <b class="text-danger">*</b>
                    <br />
                    <textarea class="form-control" name="comOffAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->OfficeAddress }}</textarea>
                </fieldset>
            </div>
        </div>
        <div class="row mt-3">
            <h5><span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာအချက်အလက်များ <span class="en"> Investment
                        Information</span></h5>
        </div>
        <div class="row mt-3">
            <div class="col-6">
                <fieldset class="form-group">
                    <label>
                        <span class="mm">ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်အမှတ်</span>
                        <span class="en">Permit / Endorsement No.</span>
                    </label>
                    <input class="form-control" value="{{ $profile->PermitNo }}" name="comPermitno"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div class="col-6">
                <fieldset class="form-group">
                    <label><span class="mm">ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်ရက်စွဲ</span><span
                            class="en">Permit / Endorsement Date</span></label>
                    <input type="date" class="form-control" value="{{ $profile->PermitDate }}"
                        name="comPermitdate" {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-6">
                <fieldset class="form-group">
                    <label>
                        <span class="mm">ခွင့်ပြုမိန့် /အတည်ပြုမိန့် </span>
                        <span class="en"> Permit/Endorsement Type</span>
                    </label>
                    <select name="comInvestmentType" class="form-control"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                        <option value="">Select</option>
                        @foreach ($permitType as $result)
                            <option value="{{ $result->id }}"
                                {{ $result->id == $profile->formOfInvestment ? 'selected' : '' }}
                                data-lang_en="{{ $result->nameENG }}" data-lang_mm="{{ $result->nameMM }}">
                                {{ $result->nameENG }}
                            </option>
                        @endforeach
                    </select>
                </fieldset>
            </div>
            <div class="col-6">
                <fieldset class="form-group">
                    <label>
                        <span class="mm">ရင်းနှီးမြှုပ်နံမှုပုံစံ</span>
                        <span class="en">Form of Investment</span>
                    </label>
                    <select id="investmentForm" name="comFormOfInvest" class="form-control comFormOfInvest"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                        <option value="0">Select</option>
                        @foreach ($formOfInvest as $result)
                            <option value="{{ $result->id }}"
                                {{ $result->id == $profile->InvestmentType ? 'selected' : '' }}
                                data-lang_en="{{ $result->descriptionNameENG }}"
                                data-lang_mm="{{ $result->descriptionNameMM }}">
                                {{ $result->descriptionNameENG }}
                            </option>
                        @endforeach
                    </select>
                </fieldset>
            </div>

            <div id="RomcDiv" class="col-6 mt-3">
                <fieldset class="form-group">
                    <label><span class="mm">မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နံမှုရာခိုင်နှုန်း</span>
                        <span class="en">Ratio Of Myanmar Citizen</span></label>
                    <input type="number" name="romc" class="form-control romcInput"
                        value="{{ $profile->romc }}" min="1" max="100"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div id="RofiDiv" class="col-6 mt-3">
                <fieldset class="form-group">
                    <label><span class="mm">နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုရာခိုင်နှုန်း</span><span
                            class="en">Ratio Of Foreign Investment</span></label>
                    <input type="number" name="rofi" class="form-control rofiInput"
                        value="{{ $profile->rofi }}" min="1" max="100"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
        </div>
        <!-- ---------------------------Profile End----------------------------------------------------- -->
        <hr class="row mt-3">
        <!-- Tabs Start------------------------------------------------------------------------------------- -->
        <div class="tab row">
            <div class="col-md-12 col-sm-6" style="padding-left: 0px;">
                <button id="Mytab0" class="tablinks active profile tabButton" type="button"
                    onclick="openCity(event, 'profile')">
                    <span class="en">Investor Info</span>
                    <span class="mm">ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
                </button>
                <button id="Mytab3" class="tablinks businessData tabButton" type="button"
                    onclick="openCity(event, 'businessData')">
                    <span class="en">Business Data</span>
                    <span class="mm">စီးပွားရေး အချက်အလက်</span>
                </button>
                <button id="Mytab3" class="tablinks land tabButton" type="button"
                    onclick="openCity(event, 'land')">
                    <span class="en">Investment Location</span>
                    <span class="mm">ရင်းနှီးမြှုပ်နှံသည့် အရပ်ဒေသ</span>
                </button>
                <button id="Mytab3" class="tablinks capital tabButton" type="button"
                    onclick="openCity(event, 'capital')">
                    <span class="en">Capital</span>
                    <span class="mm">ငွေကြေးအရင်းအနှီး</span>
                </button>
                <button id="Mytab1" class="tablinks Labour tabButton" type="button"
                    onclick="openCity(event, 'Labour')">
                    <span class="en">Labour</span>
                    <span class="mm">အလုပ်သမား</span>
                </button>
                <button id="Mytab2" class="tablinks machine tabButton" type="button"
                    onclick="openCity(event, 'machine')">
                    <span class="en">Machine</span>
                    <span class="mm">စက်ပစ္စည်း</span>
                </button>
                <button id="Mytab2" class="tablinks raw tabButton" type="button"
                    onclick="openCity(event, 'raw')">
                    <span class="en">Raw</span>
                    <span class="mm">ကုန်ကြမ်း</span>
                </button>
                <button id="Mytab2" class="tablinks production tabButton" type="button"
                    onclick="openCity(event, 'production')">
                    <span class="en">Production/Service</span>
                    <span class="mm">ထုတ်ကုန်/ဝန်ဆောင်မှု</span>
                </button>
                <button id="Mytab2" class="tablinks attachment tabButton" type="button"
                    onclick="openCity(event, 'attachment')">
                    <span class="en">Attachment</span>
                    <span class="mm">ဖိုင်တွဲများ</span>
                </button>
            </div>
            <hr>
        </div>
        <!-- Tabs End --------------------------------------------------------------------------------------------------- -->
        <!-- Profile Tab Info Start ---------------------------------------------------------------------------------- -->
        {{-- {{ $profile }} --}}
        @include('proposal.profile-tab')
        @include('proposal.business-tab')
        @include('proposal.capital-tab')
        @include('proposal.land-tab')
        @push('modal')
            @include('proposal.land-modal')
            @include('proposal.land-rent-modal')
            @include('proposal.land-area-modal')
            @include('proposal.land-building-modal')
        @endpush
        @include('proposal.labour-tab')
        @include('proposal.production-tab')
        @include('proposal.attachment-tab')
        @include('proposal.machine-tab')
        @include('proposal.raw-tab')
        @if ($profile->status == 0)
            <div class="d-flex justify-content-end mt-3">
                <button class="bg-secondary btn btn-green button btnDraft" name="btnDraft" value="1"
                    type="submit" style="margin-right: 10px;height:40px;!important">Save Draft</button>
                <button id="btnSubmit" class="bg-success btn btn-green button" type="button"
                    style="margin-right: 30px;height:40px;!important" data-bs-toggle="modal"
                    data-bs-target="#submit">Submit</button>
            </div>
        @endif
        @push('modal')
            @include('proposal.submit-modal')
        @endpush
    </form>
</div>
