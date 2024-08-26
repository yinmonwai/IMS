@extends('proposal')
@section('form')
    <div id="companyProfile" class="tabcontent">
        <h3 class="text-center my-3"><span class="mm">ကုမ္ပဏီအချက်အလက်</span><span class="en">COMPANY
                PROFILE‌</span></h3>
        <div class="row">
            <div class="col-4">
                <fieldset class="form-group">
                    <label class="required">
                        <span class="mm">ကုမ္ပဏီအမည်(အင်္ဂလိပ်)</span>
                        <span class="en">Company Name</span>
                    </label>
                    <input class="form-control" value="{{ $profile->CompanyName ?? $user->company_name }}"
                        name="CompanyName" {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label class="required">
                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                        <span class="en">Registeration No</span>
                    </label>
                    <input id="registeration_no" class="form-control" value="{{ $profile->CompanyRegistrationNo ?? $user->registration_no }}"
                        name="comRegisterNo" {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span><span class="en">
                            Registered Date</span></label>
                    <input type="date" class="form-control" value="{{ $profile->CompanyRegistrationDate }}"
                        name="comRegisterDate" {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
        </div>
        {{-- CommercialDate --}}
        <div class="row mt-3">
            <x-yes-no class="col-12" name="commenced" :yes="$profile->commercialChecked === 1" data-yes-target="commencement_date_yes"
                :no="$profile->commercialChecked === 0" data-no-target="commencement_date_no">
                <x-slot name="title" class="required">
                    <span class="mm">စီးပွားဖြစ်စတင်သည့်ရက်စွဲ ရှိပါသလား?</span>
                    <span class="en">Commercial Date </span>
                </x-slot>
            </x-yes-no>
        </div>
        <div id="commencement_date_yes" @class(['row mt-3', 'd-none' => !($profile->commercialChecked === 1)])>
            <div class="col-6">
                <label class="form-label required">
                    <span class="mm">စီးပွားဖြစ်စတင်သည့်ရက်စွဲ</span>
                    <span class="en">Commercial Date</span>
                </label>
                <input type="date" class="form-control" value="{{ $profile->CommercialDate }}" name="comCommercialdate"
                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                <select name="income_tax_free_period_id" class="form-control" {{ $profile->status == 2 ? 'disabled' : '' }}>
                    <option value="">Select</option>
                    @foreach ($incomeTaxFreePeriods as $income)
                        <option value="{{ $income->id }}"
                            {{ $income->id == $profile->income_tax_free_period_id ? 'selected' : '' }}>
                            {{ $income->period }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-file class="col-6" :item="$files->pull('commencement_date_attach')" />
        </div>
        <div id="commencement_date_no" @class(['row mt-3', 'd-none' => !($profile->commercialChecked === 0)])>
            <div class="col-6">
                <label class="form-label required">
                    <span class="mm">စီးပွားဖြစ်စတင်သည့်ခန့်မှန်း ရက်စွဲ</span>
                    <span class="en">Expected Commercial Date</span>
                </label>
                <input type="date" class="form-control" value="{{ $profile->CommercialDatePre }}"
                    name="CommercialDatePre" {{ $profile->status == 2 ? 'disabled' : '' }}>
            </div>
            <x-file class="col-6" :item="$files->pull('clarification_no_commencement_attach')" />
        </div>
        <div class="row mt-3">
            <div class="col-6">
                <fieldset class="form-group">
                    <label class="required"><span class="mm">ကုမ္ပဏီအမျိုးအစား</span><span class="en">Company
                            Type</span></label>
                    <select name="comType" class="form-control" {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                    <label class="required"><span class="mm">ကုမ္ပဏီအခြေအနေ</span><span class="en">Company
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
            <div class="col-2">
                <fieldset class="form-group">
                    <label class="required"><span class="mm">နိုင်ငံခြားကုမ္ပဏီ</span><span class="en">Foregin
                            Company</span></label>
                    <select name="comForeign" class="form-control" {{ $profile->status == 2 ? 'disabled' : '' }}>
                        <option value="No" {{ 'No' == $profile->ForeginCompany ? 'selected' : '' }}>No
                        </option>
                        <option value="Yes" {{ 'Yes' == $profile->ForeginCompany ? 'selected' : '' }}>Yes
                        </option>

                    </select>
                </fieldset>
            </div>
            <div class="col-2">
                <fieldset class="form-group">
                    <label class="required">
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
                    <label class="required"><span class="mm">ရုံးခန်းလိပ်စာ</span><span class="en">Office
                            Address</span></label>
                    <br />
                    <textarea class="form-control" name="comOffAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->OfficeAddress }}</textarea>
                </fieldset>
                <div class="row gap-2 mt-2">
                    <x-file class="col" :item="$files->pull('company_registration_attach')" :requiredClass="'required'" />
                    <x-file class="col" :item="$files->pull('company_extract_attach')" :requiredClass="'required'" />
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <h5><span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာအချက်အလက်များ(လက်ရှိ) <span class="en"> Investment
                        Information</span></h5>
            <br>
        </div>
        <div class="row mt-3">
            <p class="mm text-danger">တိုင်းဒေသကြီး/ပြည်နယ် ရင်းနှီးမြှုပ်နှံမှုကော်မတီများမှ
                အတည်ပြုမိန့်ရရှိထားပြီးဖြစ်ပါက နံပါတ်ရှေ့တွင်ပါဝင်သော အတိုကောက်စကားလုံးကိုပါဖြည့်သွင်းရန်
                (ဥပမာ-<br>ရန်ကုန်တိုင်း-ရကတ)</p>
        </div>
        <div class="row mt-3">
            <div class="col-6">
                <fieldset class="form-group">
                    <label class="required">
                        <span class="mm">ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်အမှတ်
                            (မြန်မာဘာသာဖြင့်ထည့်သွင်းရန်)</span>
                        <span class="en">Permit / Endorsement No. (Please Fill with Myanmar Language) </span>
                    </label>
                    <input id="permit_endorsement_no" type="text" class="form-control"
                        value="{{ $profile->PermitNo ?? $user->permit_no }}" name="comPermitno"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div class="col-6">
                <fieldset class="form-group">
                    <label class="required"><span class="mm">ခွင့်ပြုမိန့် (သို့မဟုတ်) အတည်ပြုမိန့်ရက်စွဲ
                        </span><span class="en">Permit / Endorsement Date</span></label>
                    <input type="date" class="form-control" value="{{ $profile->PermitDate }}" name="comPermitdate"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-6">
                <fieldset class="form-group">
                    <label class="required">
                        <span class="mm">ခွင့်ပြုမိန့် /အတည်ပြုမိန့်အမျိုးအစား </span>
                        <span class="en"> Permit/Endorsement Type</span>
                    </label>
                    <select name="comInvestmentType" class="form-control" {{ $profile->status == 2 ? 'disabled' : '' }}>
                        <option value="">Select</option>
                        @foreach ($permitType as $result)
                            <option value="{{ $result->id }}"
                                {{ $result->id == ($profile->formOfInvestment ?? $user->permit_type) ? 'selected' : '' }}
                                data-lang_en="{{ $result->nameENG }}" data-lang_mm="{{ $result->nameMM }}">
                                {{ $result->nameENG }}
                            </option>
                        @endforeach
                    </select>
                </fieldset>
            </div>
            <div class="col-6">
                <fieldset class="form-group">
                    <label class="required">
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
                    <input type="number" name="romc" class="form-control romcInput" value="{{ $profile->romc }}"
                        min="0" max="100" step="any" {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
            <div id="RofiDiv" class="col-6 mt-3">
                <fieldset class="form-group">
                    <label><span class="mm">နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုရာခိုင်နှုန်း</span><span
                            class="en">Ratio Of Foreign Investment</span></label>
                    <input type="number" name="rofi" class="form-control rofiInput" value="{{ $profile->rofi }}"
                        min="0" max="100" step="any" {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/imask"></script>
    <script>
        $(document).ready(function() {
            let investmentFormValueO = $('#investmentForm').val()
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
                var local = parseFloat($(this).val());
                var precision = 10 ** 10;
                var totalInteger = total * precision;
                var localInteger = local * precision;
                var resultInteger = totalInteger - localInteger;
                var result = resultInteger / precision;
                $(".rofiInput").val(result);
            });


            $(".rofiInput").on("input", function() {
                var total = 100;
                var foreign = parseFloat($(this).val());
                var precision = 10 ** 10;
                var totalInteger = total * precision;
                var foreignInteger = foreign * precision;
                var resultInteger = totalInteger - foreignInteger;
                var result = resultInteger / precision;
                $(".romcInput").val(result);
            });

            $('#investmentForm').on('change', function() {
                $('.romcInput').val('');
                $('.rofiInput').val('');
                let investmentFormValue = $('#investmentForm').val()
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

        var i_mask_settings = [
            {
                element : 'registeration_no',
                option : {
                    overwrite: true,
                    mask: /^[\w\-!@#$%^&*()_+={}\[\]|;:'",.\/<>?`~\s]*$/,
                }
            },
            {
                element : 'permit_endorsement_no',
                option : {
                    mask: /^[\u1000-\u109F\u2000-\u206F\u2190-\u21FF\s!@#$%&*(),.:"-\/]*$/,
                }
            },
        ];

        i_mask_settings.forEach(setting => {
            IMask(document.getElementById(setting.element), setting.option);
        });
    </script>
@endpush
