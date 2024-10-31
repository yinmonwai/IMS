@extends('proposal')
@section('form')
<div id="profile" class="tabcontent">
    <div class="container">
        <div class="mt-3">
            <h3 class="my-4 text-center">
                <span class="mm">ရင်းနှီးမြှုပ်နှံသူ/ ကမကထပြုသူ သတင်းအချက်အလက် (အဆိုပြုချက်ပါ)</span>
                <span class="en">Investor/ Promoter Information (As per proposal)</span>
            </h3>
            <div class="row">
                <div class="col-md-6">
                    <label for="" class="my-2 required">
                        <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span>
                        <span class="en">Investor Type</span>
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
                    <input id="investorLocal" class="form-check-input" type="radio" name="investorRadio"
                        value="1" checked @if ($profile->investorType == 'local') checked @endif
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                    <label class="form-check-label" for="investorLocal">
                        <span class="en">Myanmar Citizen</span>
                        <span class="mm">မြန်မာနိုင်ငံသား</span>
                    </label>
                </div>
                <div class="form-check form-check-inline mt-3">
                    <input id="investorForeign" class="form-check-input" type="radio" name="investorRadio"
                        value="0" @if ($profile->investorType == 'foreign') checked @endif
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                    <label class="form-check-label" for="investorForeign">
                        <span class="en">Foreign</span>
                        <span class="mm">နိုင်ငံခြားသား</span>
                    </label>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ရင်းနှီးမြှုပ်နံသူ/ ကမကထပြုသူ အမည်</span>
                                <span class="en">Investor/ Promoter Name</span>
                            </label>
                            <input id="individual_field" class="form-control" name="comInvestorName"
                                value="{{ $profile->InvestorName }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်</span>
                                <span class="en">NRC No</span>
                            </label>
                            <input id="individual_field" class="form-control" name="localInvestorNRC"
                                value="{{ $profile->NRC }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖက်စ်</span>
                                <span class="en">Fax</span>
                            </label>
                            <input id="individual_field" class="form-control" name="investor_individual_local_fax"
                                value="{{ $profile->investor_individual_local_fax }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                <span class="en">Email Address</span>
                            </label>
                            <input id="individual_field" class="form-control" name="emailLocal"
                                value="{{ $profile->emailAddress }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဖုန်းနံပါတ်</span>
                                <span class="en">Phone No</span>
                            </label>
                            <input id="individual_field" class="form-control" name="phoneNoLocal"
                                value="{{ $profile->phoneNo }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                </div>
                <div class="foreignInvestor @if ($profile->investorType == 'local' || $profile->investorType == null) d-none @endif">
                    <div class="row">
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ပါ့စပိုစ်နံပတ်</span>
                                    <span class="en">Passport No</span>
                                </label>
                                <input id="individual_field" class="form-control" name="investorPassport"
                                    value="{{ $profile->InvestorPassport }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">နိုင်ငံသား</span>
                                    <span class="en">Nationality</span>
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
                                    <span class="en">Fax</span>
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
                                    <span class="en">Email Address</span>
                                </label>
                                <input id="individual_field" class="form-control" name="emailForeign"
                                    value="{{ $profile->emailAddress }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဖုန်းနံပါတ်</span>
                                    <span class="en">Phone No</span>
                                </label>
                                <input id="individual_field" class="form-control" name="phoneNoForeign"
                                    value="{{ $profile->phoneNo }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ပြည်ပလိပ်စာ</span>
                                <span class="en"> Address in Foreign</span>
                            </label>
                            <br />
                            <textarea id="individual_field" class="form-control" name="comIncorporateAddress"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->ForeignAddress }}</textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="col-12 mt-3">
                    <fieldset class="form-group">
                        <label class="required">
                            <span class="mm">ပြည်တွင်းလိပ်စာ</span>
                            <span class="en"> Address in Local</span>
                        </label>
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
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီအမည်</span>
                                <span class="en">Company Name</span>
                            </label>
                            <input id="company_field" class="form-control" name="investor_company_name"
                                value="{{ $profile->investor_company_name }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                <span class="en">Company Registration No</span>
                            </label>
                            <input id="company_field" class="form-control" name="investor_company_registration_no"
                                value="{{ $profile->investor_company_registration_no }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                <span class="en">Company Registration Date</span>
                            </label>
                            <input id="company_field" type="date" class="form-control"
                                name="investor_company_registration_date"
                                value="{{ $profile->investor_company_registration_date }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">နိုင်ငံ</span>
                                <span class="en">Country</span>
                            </label>
                            <select name="investor_company_country_id" class="form-control company_field search"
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
                            <label class="required">
                                <span class="mm">ဖုန်း</span>
                                <span class="en">Phone</span>
                            </label>
                            <input id="company_field" class="form-control" name="investor_company_phone"
                                value="{{ $profile->investor_company_phone }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖက်စ်</span>
                                <span class="en">Fax</span>
                            </label>
                            <input id="company_field" class="form-control" name="investor_company_fax"
                                value="{{ $profile->investor_company_fax }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">အီးမေးလ်</span>
                                <span class="en">Email</span>
                            </label>
                            <input id="company_field" class="form-control" name="investor_company_email"
                                value="{{ $profile->investor_company_email }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                <span class="en">Company Address</span>
                            </label>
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
                            <label class="required">
                                <span class="mm">အစိုးရဌာနအမည်</span>
                                <span class="en">Government Department Name</span>
                            </label>
                            <input id="government_field" class="form-control" name="investor_gov_department_name"
                                value="{{ $profile->investor_gov_department_name }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                <span class="en">Ministry Name</span>
                            </label>
                            <input id="government_field" class="form-control" name="investor_gov_ministry_name"
                                value="{{ $profile->investor_gov_ministry_name }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဖုန်း</span>
                                <span class="en">Phone</span>
                            </label>
                            <input id="government_field" class="form-control" name="investor_gov_phone"
                                value="{{ $profile->investor_gov_phone }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖက်စ်</span>
                                <span class="en">Fax</span>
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
                                <span class="en">Email</span>
                            </label>
                            <input id="government_field" class="form-control" name="investor_gov_email"
                                value="{{ $profile->investor_gov_email }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">အစိုးရဌာနလိပ်စာ</span>
                                <span class="en">Government Department Address</span>
                            </label>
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
                <span class="mm">အဆင့်အမြင့်ဆုံးအဖွဲ့အစည်း</span>
                <span class="en">Ultimate Organization</span>
            </p>

            <div class="form-check form-check-inline">
                <input id="ultimateYes" class="form-check-input" type="radio" name="ultimateRadio" value="1"
                    {{ $profile->ultimate_organization_type != 0 || $profile->ultimate_organization_type == null ? 'checked' : '' }}
                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                <label class="form-check-label" for="ultimateYes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
                <input id="ultimateNo" class="form-check-input" type="radio" name="ultimateRadio" value="0"
                    {{ $profile->ultimate_organization_type == 0 ? 'checked' : '' }}
                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                <label class="form-check-label" for="ultimateNo">No</label>
            </div>
            <div class="ultimateInfo {{ $profile->ultimate_organization_type == 0 ? 'd-none' : '' }} my-3">
                <div class="row">
                    <div class="col-6 ultimateTypeSelect">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
                                <span class="en">Organization Type</span>
                            </label>
                            <select class="form-control ultimateType" name="ultimateType"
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
                                <label class="required">
                                    <span class="mm">ကုမ္ပဏီအမည်</span>
                                    <span class="en">Company Name</span>
                                </label>
                                <input id="ultimateCompanyName" class="form-control" name="ultimateCompanyName"
                                    value="{{ $profile->ultimate_company_name }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                    <span class="en">Company Registration No</span>
                                </label>
                                <input id="ultimateRegistrationNo" class="form-control" name="ultimateRegistrationNo"
                                    value="{{ $profile->ultimate_company_registration_no }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                    <span class="en">Company Registration Date</span>
                                </label>
                                <input id="ultimateCompanyRegistrationDate" type="date" class="form-control"
                                    name="ultimate_company_registration_date"
                                    value="{{ $profile->ultimate_company_registration_date }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">နိုင်ငံ</span>
                                    <span class="en">Country</span>
                                </label>
                                <select name="ultimateCountry"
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
                                <label class="required">
                                    <span class="mm">ဖုန်း</span>
                                    <span class="en">Phone</span>
                                </label>
                                <input id="ultimateCompanyPhone" class="form-control" name="ultimate_company_phone"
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
                                <input id="ultimateCompanyFax" class="form-control" name="ultimate_company_fax"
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
                                <input id="ultimateCompanyEmail" class="form-control" name="ultimate_company_email"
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
                                <label class="required">
                                    <span class="mm">အစိုးရဌာနအမည်</span>
                                    <span class="en">Government Department Name</span>
                                </label>
                                <input id="ultimateGovName" class="form-control" name="ultimateGovName"
                                    value="{{ $profile->ultimate_gov_name }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                    <span class="en">Ministry Name</span>
                                </label>
                                <input id="ultimateMinistryName" class="form-control" name="ultimate_gov_ministry_name"
                                    value="{{ $profile->ultimate_gov_ministry_name }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဖုန်း</span>
                                    <span class="en">Phone</span>
                                </label>
                                <input id="ultimateGovPhone" class="form-control" name="ultimate_gov_phone"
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
                                <input id="ultimateGovFax" class="form-control" name="ultimate_gov_fax"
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
                                <input id="ultimateGovEmail" class="form-control" name="ultimate_gov_email"
                                    value="{{ $profile->ultimate_gov_email }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                    <span class="mm ulti_address_mm"></span>
                                    <span class="en ulti_address_en"></span>
                            </label>
                            <br />
                            <textarea class="form-control" name="ultimateAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->ultimate_address }}</textarea>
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
                <input id="parentYes" class="form-check-input" type="radio" name="parentRadio" value="1"
                    {{ $profile->ParentOrganizationType != 0 || $profile->ParentOrganizationType == null ? 'checked' : '' }}
                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                <label class="form-check-label" for="parentYes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
                <input id="parentNo" class="form-check-input" type="radio" name="parentRadio" value="0"
                    {{ $profile->ParentOrganizationType == 0 ? 'checked' : '' }}
                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                <label class="form-check-label" for="parentNo">No</label>
            </div>
            <div class="parentInfo {{ $profile->ParentOrganizationType == 0 ? 'd-none' : '' }} my-3">
                <div class="row">
                    <div class="col-6 parentTypeSelect">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ပင်မအဖွဲ့အစည်း အမျိုးအစား</span>
                                <span class="en">Principal Organization Type</span>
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
                                <label class="required">
                                    <span class="mm">ပင်မကုမ္ပဏီအမည်</span>
                                    <span class="en">Principal Company Name</span>
                                </label>
                                <input id="parentCompanyName" class="form-control" name="parentCompanyName"
                                    value="{{ $profile->ParentCompanyName }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ပင်မကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                    <span class="en">Principal Company Registration No</span>
                                </label>
                                <input id="parentRegistrationNo" class="form-control" name="ParentRegistrationNo"
                                    value="{{ $profile->ParentRegistrationNo }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ပင်မကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                    <span class="en">Principal Company Registration Date</span>
                                </label>
                                <input id="parentCompanyRegistrationDate" type="date" class="form-control"
                                    name="parent_company_registration_date"
                                    value="{{ $profile->parent_company_registration_date }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">နိုင်ငံ</span>
                                    <span class="en">Country</span>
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
                                <label class="required">
                                    <span class="mm">ဖုန်း</span>
                                    <span class="en">Phone</span>
                                </label>
                                <input id="parentCompanyPhone" class="form-control" name="parent_company_phone"
                                    value="{{ $profile->parent_company_phone }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">ဖက်စ်</span>
                                    <span class="en">Fax</span>
                                </label>
                                <input id="parentCompanyFax" class="form-control" name="parent_company_fax"
                                    value="{{ $profile->parent_company_fax }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">အီးမေးလ်</span>
                                    <span class="en">Email</span>
                                </label>
                                <input id="parentCompanyEmail" class="form-control" name="parent_company_email"
                                    value="{{ $profile->parent_company_email }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div id="government_company1" class="parentGov">
                    <div class="row mt-3">
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">အစိုးရဌာနအမည်</span>
                                    <span class="en">Government Department Name</span>
                                </label>
                                <input id="parentGovName" class="form-control" name="parentGovName"
                                    value="{{ $profile->ParentGovName }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                    <span class="en">Ministry Name</span>
                                </label>
                                <input id="parentMinistryName" class="form-control" name="parent_gov_ministry_name"
                                    value="{{ $profile->parent_gov_ministry_name }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဖုန်း</span>
                                    <span class="en">Phone</span>
                                </label>
                                <input id="parentGovPhone" class="form-control" name="parent_gov_phone"
                                    value="{{ $profile->parent_gov_phone }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">ဖက်စ်</span>
                                    <span class="en">Fax</span>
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
                                    <span class="en">Email</span>
                                </label>
                                <input id="parentGovEmail" class="form-control" name="parent_gov_email"
                                    value="{{ $profile->parent_gov_email }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm parent_address_mm"></span>
                                <span class="en parent_address_en"></span>
                            </label>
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
                </span><span class="en">(Fellow/ Affiliate Investing company’s)
                </span>
                <br>
                <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-3"
                    data-bs-toggle="modal" data-bs-target="#fellowInvestCom"><i class="fa fa-plus-circle"></i> <span
                        class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></a>
                <div class="form-group">
                    <div class="col-md-12">
                        <div id="DirectorTbl_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="DirectorTbl" class="table-bordered nowrap table text-center"
                                        style="width: 100%; overflow-x: scroll;">
                                        <thead>
                                            <tr>

                                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                    rowspan="1" colspan="1" style="width: 133px;">
                                                    <span class="mm">ကုမ္ပဏီအမည်</span> <span
                                                        class="en">Company Name</span>
                                                </th>
                                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                    rowspan="1" colspan="1" style="width: 133px;">
                                                    <span class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ</span>
                                                    <span class="en">Incorporated Country</span>
                                                </th>

                                                <th width="10%"
                                                    class="sorting sorting_asc {{ $profile->status == 2 ? 'd-none' : '' }}"
                                                    tabindex="0" aria-controls="DirectorTbl" rowspan="1"
                                                    colspan="1" aria-sort="ascending" style="width: 48px;">
                                                    <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                        class="en">Action</span>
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
                        <label for="" class="my-2 required">
                            <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span>
                            <span class="en">Investor Type</span>
                        </label>
                        <select id="current_investor_type" class="form-select" name="current_main_investor_type"
                            {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                <div id="current_inv_individual">
                    <div class="form-check form-check-inline mt-3">
                        <input id="current_investorLocal" class="form-check-input" type="radio" name="current_investorRadio"
                            value="1" checked @if ($profile->current_investorType == 'local') checked @endif
                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                        <label class="form-check-label" for="current_investorLocal">
                            <span class="en">Myanmar Citizen</span>
                            <span class="mm">မြန်မာနိုင်ငံသား</span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline mt-3">
                        <input id="current_investorForeign" class="form-check-input" type="radio" name="current_investorRadio"
                            value="0" @if ($profile->current_investorType == 'foreign') checked @endif
                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                        <label class="form-check-label" for="current_investorForeign">
                            <span class="en">Foreign</span>
                            <span class="mm">နိုင်ငံခြားသား</span>
                        </label>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ရင်းနှီးမြှုပ်နံသူ/ ကမကထပြုသူ အမည်</span>
                                    <span class="en">Investor/ Promoter Name</span>
                                </label>
                                <input id="current_individual_field" class="form-control" name="current_comInvestorName"
                                    value="{{ $profile->current_InvestorName }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်</span>
                                    <span class="en">NRC No</span>
                                </label>
                                <input id="current_individual_field" class="form-control" name="current_localInvestorNRC"
                                    value="{{ $profile->current_NRC }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">ဖက်စ်</span>
                                    <span class="en">Fax</span>
                                </label>
                                <input id="current_individual_field" class="form-control" name="current_investor_individual_local_fax"
                                    value="{{ $profile->current_investor_individual_local_fax }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                    <span class="en">Email Address</span>
                                </label>
                                <input id="current_individual_field" class="form-control" name="current_emailLocal"
                                    value="{{ $profile->current_emailAddress }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 current_localInvestor @if ($profile->current_investorType == 'foreign') d-none @endif mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဖုန်းနံပါတ်</span>
                                    <span class="en">Phone No</span>
                                </label>
                                <input id="current_individual_field" class="form-control" name="current_phoneNoLocal"
                                    value="{{ $profile->current_phoneNo }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                    <div class="current_foreignInvestor @if ($profile->current_investorType == 'local' || $profile->current_investorType == null) d-none @endif">
                        <div class="row">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ပါ့စပိုစ်နံပတ်</span>
                                        <span class="en">Passport No</span>
                                    </label>
                                    <input id="current_individual_field" class="form-control" name="current_investorPassport"
                                        value="{{ $profile->current_InvestorPassport }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">နိုင်ငံသား</span>
                                        <span class="en">Nationality</span>
                                    </label>
                                    <select id="current_individual_field" name="current_investorNationality"
                                        class="form-control search current_individual_field"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                    <input id="current_individual_field" class="form-control"
                                        name="current_investor_individual_foreign_fax"
                                        value="{{ $profile->current_investor_individual_foreign_fax }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                        <span class="en">Email Address</span>
                                    </label>
                                    <input id="current_individual_field" class="form-control" name="current_emailForeign"
                                        value="{{ $profile->current_emailAddress }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ဖုန်းနံပါတ်</span>
                                        <span class="en">Phone No</span>
                                    </label>
                                    <input id="current_individual_field" class="form-control" name="current_phoneNoForeign"
                                        value="{{ $profile->current_phoneNo }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ပြည်ပလိပ်စာ</span>
                                    <span class="en"> Address in Foreign</span>
                                </label>
                                <br />
                                <textarea id="current_individual_field" class="form-control" name="current_comIncorporateAddress"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->current_ForeignAddress }}</textarea>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ပြည်တွင်းလိပ်စာ</span>
                                <span class="en"> Address in Local</span>
                            </label>
                            <br />
                            <textarea id="current_individual_field" class="form-control" name="current_comLocalAddress"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->current_LocalAddress }}</textarea>
                        </fieldset>
                    </div>
                </div>
                <div id="current_inv_company">
                    <div class="row mt-3">
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ကုမ္ပဏီအမည်</span>
                                    <span class="en">Company Name</span>
                                </label>
                                <input id="current_company_field" class="form-control" name="current_investor_company_name"
                                    value="{{ $profile->current_investor_company_name }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                    <span class="en">Company Registration No</span>
                                </label>
                                <input id="current_company_field" class="form-control" name="current_investor_company_registration_no"
                                    value="{{ $profile->current_investor_company_registration_no }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                    <span class="en">Company Registration Date</span>
                                </label>
                                <input id="current_company_field" type="date" class="form-control"
                                    name="current_investor_company_registration_date"
                                    value="{{ $profile->current_investor_company_registration_date }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">နိုင်ငံ</span>
                                    <span class="en">Country</span>
                                </label>
                                <select name="current_investor_company_country_id" class="form-control company_field search"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                <label class="required">
                                    <span class="mm">ဖုန်း</span>
                                    <span class="en">Phone</span>
                                </label>
                                <input id="current_company_field" class="form-control" name="current_investor_company_phone"
                                    value="{{ $profile->current_investor_company_phone }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">ဖက်စ်</span>
                                    <span class="en">Fax</span>
                                </label>
                                <input id="current_company_field" class="form-control" name="current_investor_company_fax"
                                    value="{{ $profile->current_investor_company_fax }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">အီးမေးလ်</span>
                                    <span class="en">Email</span>
                                </label>
                                <input id="current_company_field" class="form-control" name="current_investor_company_email"
                                    value="{{ $profile->current_investor_company_email }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ကုမ္ပဏီလိပ်စာ</span>
                                    <span class="en">Company Address</span>
                                </label>
                                <br />
                                <textarea id="current_company_field" class="form-control" name="current_investor_company_address"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->current_investor_company_address }}</textarea>
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div id="current_inv_government">
                    <div class="row mt-3">
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">အစိုးရဌာနအမည်</span>
                                    <span class="en">Government Department Name</span>
                                </label>
                                <input id="current_government_field" class="form-control" name="current_investor_gov_department_name"
                                    value="{{ $profile->current_investor_gov_department_name }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                    <span class="en">Ministry Name</span>
                                </label>
                                <input id="current_government_field" class="form-control" name="current_investor_gov_ministry_name"
                                    value="{{ $profile->current_investor_gov_ministry_name }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဖုန်း</span>
                                    <span class="en">Phone</span>
                                </label>
                                <input id="current_government_field" class="form-control" name="current_investor_gov_phone"
                                    value="{{ $profile->current_investor_gov_phone }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">ဖက်စ်</span>
                                    <span class="en">Fax</span>
                                </label>
                                <input id="current_government_field" class="form-control" name="current_investor_gov_fax"
                                    value="{{ $profile->current_investor_gov_fax }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">အီးမေးလ်</span>
                                    <span class="en">Email</span>
                                </label>
                                <input id="current_government_field" class="form-control" name="current_investor_gov_email"
                                    value="{{ $profile->current_investor_gov_email }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">အစိုးရဌာနလိပ်စာ</span>
                                    <span class="en">Government Department Address</span>
                                </label>
                                <br />
                                <textarea id="current_government_field" class="form-control" name="current_investor_gov_address"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->current_investor_gov_address }}</textarea>
                            </fieldset>
                        </div>
                    </div>
                </div>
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
                        <div class="col-6 current_ultimateTypeSelect">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
                                    <span class="en">Organization Type</span>
                                </label>
                                <select class="form-control current_ultimateType" name="current_ultimateType"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                    <div id="current_ultimate_company" class="current_ultimateCom">
                        <div class="row mt-3">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ကုမ္ပဏီအမည်</span>
                                        <span class="en">Company Name</span>
                                    </label>
                                    <input id="current_ultimateCompanyName" class="form-control" name="current_ultimateCompanyName"
                                        value="{{ $profile->current_ultimate_company_name }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                        <span class="en">Company Registration No</span>
                                    </label>
                                    <input id="current_ultimateRegistrationNo" class="form-control" name="current_ultimateRegistrationNo"
                                        value="{{ $profile->current_ultimate_company_registration_no }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                        <span class="en">Company Registration Date</span>
                                    </label>
                                    <input id="current_ultimateCompanyRegistrationDate" type="date" class="form-control"
                                        name="current_ultimate_company_registration_date"
                                        value="{{ $profile->current_ultimate_company_registration_date }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">နိုင်ငံ</span>
                                        <span class="en">Country</span>
                                    </label>
                                    <select name="current_ultimateCountry"
                                        class="form-control current_ultimate_company_country current_ultimateCountry search"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                    <label class="required">
                                        <span class="mm">ဖုန်း</span>
                                        <span class="en">Phone</span>
                                    </label>
                                    <input id="current_ultimateCompanyPhone" class="form-control" name="current_ultimate_company_phone"
                                        value="{{ $profile->current_ultimate_company_phone }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">ဖက်စ်</span>
                                        <span class="en">Fax</span>
                                    </label>
                                    <input id="current_ultimateCompanyFax" class="form-control" name="current_ultimate_company_fax"
                                        value="{{ $profile->current_ultimate_company_fax }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">အီးမေးလ်</span>
                                        <span class="en">Email</span>
                                    </label>
                                    <input id="current_ultimateCompanyEmail" class="form-control" name="current_ultimate_company_email"
                                        value="{{ $profile->current_ultimate_company_email }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div id="current_government_company" class="current_ultimateGov">
                        <div class="row mt-3">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">အစိုးရဌာနအမည်</span>
                                        <span class="en">Government Department Name</span>
                                    </label>
                                    <input id="current_ultimateGovName" class="form-control" name="current_ultimateGovName"
                                        value="{{ $profile->current_ultimate_gov_name }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                        <span class="en">Ministry Name</span>
                                    </label>
                                    <input id="current_ultimateMinistryName" class="form-control" name="current_ultimate_gov_ministry_name"
                                        value="{{ $profile->current_ultimate_gov_ministry_name }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ဖုန်း</span>
                                        <span class="en">Phone</span>
                                    </label>
                                    <input id="current_ultimateGovPhone" class="form-control" name="current_ultimate_gov_phone"
                                        value="{{ $profile->current_ultimate_gov_phone }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">ဖက်စ်</span>
                                        <span class="en">Fax</span>
                                    </label>
                                    <input id="current_ultimateGovFax" class="form-control" name="current_ultimate_gov_fax"
                                        value="{{ $profile->current_ultimate_gov_fax }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">အီးမေးလ်</span>
                                        <span class="en">Email</span>
                                    </label>
                                    <input id="current_ultimateGovEmail" class="form-control" name="current_ultimate_gov_email"
                                        value="{{ $profile->current_ultimate_gov_email }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                        <span class="mm current_ulti_address_mm"></span>
                                        <span class="en current_ulti_address_en"></span>
                                </label>
                                <br />
                                <textarea class="form-control" name="current_ultimateAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->current_ultimate_address }}</textarea>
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
                                <label class="required">
                                    <span class="mm">ပင်မအဖွဲ့အစည်း အမျိုးအစား</span>
                                    <span class="en">Principal Organization Type</span>
                                </label>
                                <select class="form-control current_parentType" name="current_parentType"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                    <div id="current_parent_company" class="current_parentCom">
                        <div class="row mt-3">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ပင်မကုမ္ပဏီအမည်</span>
                                        <span class="en">Principal Company Name</span>
                                    </label>
                                    <input id="current_parentCompanyName" class="form-control" name="current_parentCompanyName"
                                        value="{{ $profile->current_ParentCompanyName }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ပင်မကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                        <span class="en">Principal Company Registration No</span>
                                    </label>
                                    <input id="current_parentRegistrationNo" class="form-control" name="current_ParentRegistrationNo"
                                        value="{{ $profile->current_ParentRegistrationNo }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ပင်မကုမ္ပဏီမှတ်ပုံတင်ထားသည့်ရက်စွဲ</span>
                                        <span class="en">Principal Company Registration Date</span>
                                    </label>
                                    <input id="current_parentCompanyRegistrationDate" type="date" class="form-control"
                                        name="current_parent_company_registration_date"
                                        value="{{ $profile->current_parent_company_registration_date }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">နိုင်ငံ</span>
                                        <span class="en">Country</span>
                                    </label>
                                    <select name="current_parentCountry"
                                        class="form-control current_parent_company_country current_parentCountry search"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                                    <label class="required">
                                        <span class="mm">ဖုန်း</span>
                                        <span class="en">Phone</span>
                                    </label>
                                    <input id="current_parentCompanyPhone" class="form-control" name="current_parent_company_phone"
                                        value="{{ $profile->current_parent_company_phone }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">ဖက်စ်</span>
                                        <span class="en">Fax</span>
                                    </label>
                                    <input id="current_parentCompanyFax" class="form-control" name="current_parent_company_fax"
                                        value="{{ $profile->current_parent_company_fax }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">အီးမေးလ်</span>
                                        <span class="en">Email</span>
                                    </label>
                                    <input id="current_parentCompanyEmail" class="form-control" name="current_parent_company_email"
                                        value="{{ $profile->current_parent_company_email }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div id="current_government_company1" class="current_parentGov">
                        <div class="row mt-3">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">အစိုးရဌာနအမည်</span>
                                        <span class="en">Government Department Name</span>
                                    </label>
                                    <input id="current_parentGovName" class="form-control" name="current_parentGovName"
                                        value="{{ $profile->current_ParentGovName }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                        <span class="en">Ministry Name</span>
                                    </label>
                                    <input id="current_parentMinistryName" class="form-control" name="current_parent_gov_ministry_name"
                                        value="{{ $profile->current_parent_gov_ministry_name }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ဖုန်း</span>
                                        <span class="en">Phone</span>
                                    </label>
                                    <input id="current_parentGovPhone" class="form-control" name="current_parent_gov_phone"
                                        value="{{ $profile->current_parent_gov_phone }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">ဖက်စ်</span>
                                        <span class="en">Fax</span>
                                    </label>
                                    <input id="current_parentGovFax" class="form-control" name="current_parent_gov_fax"
                                        value="{{ $profile->current_parent_gov_fax }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label>
                                        <span class="mm">အီးမေးလ်</span>
                                        <span class="en">Email</span>
                                    </label>
                                    <input id="current_parentGovEmail" class="form-control" name="current_parent_gov_email"
                                        value="{{ $profile->current_parent_gov_email }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm current_parent_address_mm"></span>
                                    <span class="en current_parent_address_en"></span>
                                </label>
                                <br />
                                <textarea class="form-control" name="current_parentAddress" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->current_parentAddress }}</textarea>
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
        <div class="container mt-3" hidden id="investor_passport_copy_alert_div">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong id="del_investor_passport_copy_msg"></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
        </div>
        @php
            $investor_passport_copy = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 37)->first();
        @endphp
        <div class="row mt-2" id="investor_passport_copy">
            <x-file class="col" :item="$files->pull('investor_passport_copy')" />
        </div>
        @if ($investor_passport_copy && !$profile->freezed)
            <button class="btn btn-danger mt-2" id="investor_passport_copy_attach_del" type="button" onclick="delete_investor_att({{auth()->user()->profile->id}}, 'investor_passport_copy', 'investor_passport_copy_attach_del')">Delete</button>
        @endif
    </div>
</div>
@endsection
@push('modal')
    @include('proposal.fellow-modal')
@endpush
@push('scripts')
<script src="{{ mix('js/customJSFiles/profile/affiliateCompany.js') }}"></script>
<script>
    $.ajaxSetup({
        headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    function delete_investor_att(id, attach, ele){
        $.ajax({
            method: 'DELETE',
            url: 'investor_passport_copy_del/',
            data: {profile_id : id, tag_name: attach},
            success: function (res){
                $('#investor_passport_copy_alert_div').removeAttr('hidden');
                $('#del_investor_passport_copy_msg').html(res.message);
                $(`#${ele}`).attr('hidden', true);
                $(`#${attach}`).find('a').attr('hidden', true);
            },
            error: function(error){
                console.log(error);
            }
        });
    }
    $(document).ready(function() {
        let investor_type = "{{ $profile->main_investor_type }}";
            // console.log(investor_type);
            if (investor_type == 1) {
                $('#inv_individual').show();
                $('#inv_company').hide();
                $('#inv_government').hide();
            } else if (investor_type == 2) {
                $('#inv_company').show();
                $('#inv_individual').hide();
                $('#inv_government').hide();
            } else if (investor_type == 3) {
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
                $('.parent_company_country').val(null).trigger('change');

            } else {
                $(".parentInfo").hide();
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
            $('.ultimateType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Company') {
                    $('.ulti_address_mm').html("ကုမ္ပဏီလိပ်စာ");
                    $('.ulti_address_en').html("Company Address");
                } else if (select == 'Government') {
                    $('.ulti_address_mm').html("အစိုးရဌာနလိပ်စာ");
                    $('.ulti_address_en').html("Government Department Address");
                }
            }).change();

            $('.parentType').change(function(e){
                var select = $(this).val();
                if (select == 'Company') {
                    $('.parent_address_mm').html("ပင်မကုမ္ပဏီလိပ်စာ");
                    $('.parent_address_en').html("Principal Company Address");
                } else if (select == 'Government') {
                    $('.parent_address_mm').html("အစိုးရဌာနလိပ်စာ");
                    $('.parent_address_en').html("Government Department Address");
                }
            }).change();

            $('.current_ultimateType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Company') {
                    $('.current_ulti_address_mm').html("ကုမ္ပဏီလိပ်စာ");
                    $('.current_ulti_address_en').html("Company Address");
                } else if (select == 'Government') {
                    $('.current_ulti_address_mm').html("အစိုးရဌာနလိပ်စာ");
                    $('.current_ulti_address_en').html("Government Department Address");
                }
            }).change();

            $('.current_parentType').change(function(e){
                var select = $(this).val();
                if (select == 'Company') {
                    $('.current_parent_address_mm').html("ပင်မကုမ္ပဏီလိပ်စာ");
                    $('.current_parent_address_en').html("Principal Company Address");
                } else if (select == 'Government') {
                    $('.current_parent_address_mm').html("အစိုးရဌာနလိပ်စာ");
                    $('.current_parent_address_en').html("Government Department Address");
                }
            }).change();

            let current_investor_type = "{{ $profile->current_main_investor_type }}";
            if (current_investor_type == 1) {
                $('#current_inv_individual').show();
                $('#current_inv_company').hide();
                $('#current_inv_government').hide();
            } else if (current_investor_type == 2) {
                $('#current_inv_company').show();
                $('#current_inv_individual').hide();
                $('#current_inv_government').hide();
            } else if (current_investor_type == 3) {
                $('#current_inv_government').show();
                $('#current_inv_individual').hide();
                $('#current_inv_company').hide();
            } else {
                $('#current_inv_government').hide();
                $('#current_inv_individual').hide();
                $('#current_inv_company').hide();
            }
            $('#current_investor_type').on('change', function() {
                let current_inv_type = $(this).val();
                let current_individual = document.querySelectorAll('#current_individual_field');
                let current_company = document.querySelectorAll('#current_company_field');
                let current_government = document.querySelectorAll('#current_government_field');

                current_individual.forEach(ind => {
                    ind.value = '';
                });
                $('.current_individual_field').val(null).trigger('change');

                current_company.forEach(com => {
                    com.value = '';
                });
                $('.current_company_field').val(null).trigger('change');

                current_government.forEach(gov => {
                    gov.value = '';
                });


                if (current_inv_type == 1) {
                    $('#current_inv_individual').show();
                    $('#current_inv_company').hide();
                    $('#current_inv_government').hide();
                } else if (current_inv_type == 2) {
                    console.log("com")
                    $('#current_inv_company').show();
                    $('#current_inv_individual').hide();
                    $('#current_inv_government').hide();
                } else if (current_inv_type == 3) {
                    console.log("gov")
                    $('#current_inv_government').show();
                    $('#current_inv_individual').hide();
                    $('#current_inv_company').hide();
                } else {
                    $('#current_inv_government').hide();
                    $('#current_inv_individual').hide();
                    $('#current_inv_company').hide();
                }
            });
            /**
         * Choose Individual Type (radio)
         */
        $("input[name='current_investorRadio']").click(function() {
            let current_individual = document.querySelectorAll('#current_individual_field');
            current_individual.forEach(ind => {
                ind.value = '';
            });
            $('.current_individual_field').val(null).trigger('change');

            if ($("#current_investorForeign").is(":checked")) {
                $('.current_foreignInvestor').removeClass('d-none');
                $(".current_foreignInvestor").show();
                $(".current_localInvestor").hide();
            } else {
                $('.current_localInvestor').removeClass('d-none');
                $(".current_foreignInvestor").hide();
                $(".current_localInvestor").show();
            }
        });

            /**
                * Choose Parent Organization Type (select)
            */
            let current_parent_type = "{{ $profile->current_ParentOrganizationType }}";
            if (current_parent_type == 'Company') {
                $('.current_parentCom').show();
                $('.current_parentGov').hide();
            } else if (current_parent_type == 'Government') {
                $('.current_parentGov').show();
                $('.current_parentCom').hide();
            }
            $('.current_parentType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Company') {
                    $('.current_parentCom').show();
                    $(".current_parentGov").hide();
                    $('.current_parentGov').find("input").val("");
                    $('.current_parentGov').find("textarea").val("");
                } else if (select == 'Government') {
                    $('.current_parentGov').show();
                    $('.current_parentCom').hide();
                    $('.current_parentCom').find("input").val("");
                    $('.current_parentCom').find("textarea").val("");
                    $('.current_parent_company_country').val(null).trigger('change');
                }
            }).change();

            /**
                * Choose ultimate Organization Type (select)
            */
            let current_ultimate_type = "{{ $profile->current_ultimate_organization_type }}";
            if (current_ultimate_type == 'Company') {
                $('.current_ultimateCom').show();
                $('.current_ultimateGov').hide();
            } else if (current_ultimate_type == 'Government') {
                $('.current_ultimateGov').show();
                $('.current_ultimateCom').hide();
            }
            $('.current_ultimateType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Company') {
                    $('.current_ultimateCom').show();
                    $(".current_ultimateGov").hide();
                    $('.current_ultimateGov').find("input").val("");
                    $('.current_ultimateGov').find("textarea").val("");
                } else if (select == 'Government') {
                    $('.current_ultimateGov').show();
                    $('.current_ultimateCom').hide();
                    $('.current_ultimateCom').find("input").val("");
                    $('.current_ultimateCom').find("textarea").val("");
                    $('.current_ultimate_company_country').val(null).trigger('change');
                }
            }).change();
        });
</script>
@endpush
