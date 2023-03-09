<h4 style="font-size: 20px;"><span class="en">Old Information</span><span
    class="mm">အချက်အလက်အဟောင်း</span></h4>
<div id="" class="" style="display: block;">
    <div class="container">
        <div class="mt-3">
            <div class="row">
                <div class="col-md-6">
                    <label for="" class="my-2">
                        <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span>
                        <span class="en">Investor Type</span>
                    </label>
                    <select id="old_investor_type" class="form-select" name="old_main_investor_type"
                        disabled
                        >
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
            <div id="old_inv_individual">
                <div class="form-check form-check-inline mt-3">
                    <input id="old_investorLocal" class="form-check-input" type="radio" name="old_investorRadio"
                        value="1" checked @if ($profile->investorType == 'local') checked @endif
                        disabled
                        >
                    <label class="form-check-label" for="old_investorLocal">
                        <span class="en">Myanmar Citizen</span>
                        <span class="mm">မြန်မာနိုင်ငံသား</span>
                    </label>
                </div>
                <div class="form-check form-check-inline mt-3">
                    <input id="old_investorForeign" class="form-check-input" type="radio" name="old_investorRadio"
                        value="0" @if ($profile->investorType == 'foreign') checked @endif
                        disabled
                        >
                    <label class="form-check-label" for="old_investorForeign">
                        <span class="en">Foreign</span>
                        <span class="mm">နိုင်ငံခြားသား</span>
                    </label>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ရင်းနှီးမြှုပ်နံသူ/ ကမကထပြုသူ အမည်</span>
                                <span class="en">Investor/ Promoter Name</span>
                            </label>
                            <input id="old_individual_field" class="form-control" name="old_comInvestorName"
                                value="{{ $profile->InvestorName }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 old_localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်</span>
                                <span class="en">NRC No</span>
                            </label>
                            <input id="old_individual_field" class="form-control" name="old_localInvestorNRC"
                                value="{{ $profile->NRC }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 old_localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖက်စ်</span>
                                <span class="en">Fax</span>
                            </label>
                            <input id="old_individual_field" class="form-control" name="old_investor_individual_local_fax"
                                value="{{ $profile->investor_individual_local_fax }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 old_localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                <span class="en">Email Address</span>
                            </label>
                            <input id="old_individual_field" class="form-control" name="old_emailLocal"
                                value="{{ $profile->emailAddress }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 old_localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖုန်းနံပါတ်</span>
                                <span class="en">Phone No</span>
                            </label>
                            <input id="old_individual_field" class="form-control" name="old_phoneNoLocal"
                                value="{{ $profile->phoneNo }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                </div>
                <div class="old_foreignInvestor @if ($profile->investorType == 'local' || $profile->investorType == null) d-none @endif">
                    <div class="row">
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">ပါ့စပိုစ်နံပတ်</span>
                                    <span class="en">Passport No</span>
                                </label>
                                <input id="old_individual_field" class="form-control" name="old_investorPassport"
                                    value="{{ $profile->InvestorPassport }}"
                                    disabled
                                    >
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">နိုင်ငံသား</span>
                                    <span class="en">Nationality</span>
                                </label>
                                <select id="old_individual_field" name="old_investorNationality"
                                    class="form-control search old_individual_field"
                                    disabled
                                    >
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
                                <input id="old_individual_field" class="form-control"
                                    name="old_investor_individual_foreign_fax"
                                    value="{{ $profile->investor_individual_foreign_fax }}"
                                    disabled
                                    >
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">အီးမေးလ်လိပ်စာ</span>
                                    <span class="en">Emial Address</span>
                                </label>
                                <input id="old_individual_field" class="form-control" name="old_emailForeign"
                                    value="{{ $profile->emailAddress }}"
                                    disabled
                                    >
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label>
                                    <span class="mm">ဖုန်းနံပါတ်</span>
                                    <span class="en">Phone No</span>
                                </label>
                                <input id="old_individual_field" class="form-control" name="old_phoneNoForeign"
                                    value="{{ $profile->phoneNo }}"
                                    disabled
                                    >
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
                            <textarea id="old_individual_field" class="form-control" name="old_comIncorporateAddress"
                                disabled
                                >{{ $profile->ForeignAddress }}</textarea>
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
                        <textarea id="old_individual_field" class="form-control" name="old_comLocalAddress"
                            disabled
                            >{{ $profile->LocalAddress }}</textarea>
                    </fieldset>
                </div>
            </div>
            <div id="old_inv_company">
                <div class="row mt-3">
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ကုမ္ပဏီအမည်</span>
                                <span class="en">Company Name</span>
                            </label>
                            <input id="old_company_field" class="form-control" name="old_investor_company_name"
                                value="{{ $profile->investor_company_name }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                <span class="en">Company Registration No</span>
                            </label>
                            <input id="old_company_field" class="form-control" name="old_investor_company_registration_no"
                                value="{{ $profile->investor_company_registration_no }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ</span>
                                <span class="en">Company Registration Date</span>
                            </label>
                            <input id="old_company_field" type="date" class="form-control"
                                name="old_investor_company_registration_date"
                                value="{{ $profile->investor_company_registration_date }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">နိုင်ငံ</span>
                                <span class="en">Country</span>
                            </label>
                            <select name="old_investor_company_country_id" class="form-control old_company_field search"
                                disabled
                                >
                                <option value="">Select</option>
                                @foreach ($country as $result)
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
                                <span class="en">Phone</span>
                            </label>
                            <input id="old_company_field" class="form-control" name="old_investor_company_phone"
                                value="{{ $profile->investor_company_phone }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖက်စ်</span>
                                <span class="en">Fax</span>
                            </label>
                            <input id="old_company_field" class="form-control" name="old_investor_company_fax"
                                value="{{ $profile->investor_company_fax }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">အီးမေးလ်</span>
                                <span class="en">Email</span>
                            </label>
                            <input id="old_company_field" class="form-control" name="old_investor_company_email"
                                value="{{ $profile->investor_company_email }}"
                                disabled
                                >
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
                            <textarea id="old_company_field" class="form-control" name="old_investor_company_address"
                                disabled
                                >{{ $profile->investor_company_address }}</textarea>
                        </fieldset>
                    </div>
                </div>
            </div>
            <div id="old_inv_government">
                <div class="row mt-3">
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">အစိုးရဌာနအမည်</span>
                                <span class="en">Government Department Name</span>
                            </label>
                            <input id="old_government_field" class="form-control" name="old_investor_gov_department_name"
                                value="{{ $profile->investor_gov_department_name }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဝန်ကြီးဌာနအမည်</span>
                                <span class="en">Ministry Name</span>
                            </label>
                            <input id="old_government_field" class="form-control" name="old_investor_gov_ministry_name"
                                value="{{ $profile->investor_gov_ministry_name }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖုန်း</span>
                                <span class="en">Phone</span>
                            </label>
                            <input id="old_government_field" class="form-control" name="old_investor_gov_phone"
                                value="{{ $profile->investor_gov_phone }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">ဖက်စ်</span>
                                <span class="en">Fax</span>
                            </label>
                            <input id="old_government_field" class="form-control" name="old_investor_gov_fax"
                                value="{{ $profile->investor_gov_fax }}"
                                disabled
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">အီးမေးလ်</span>
                                <span class="en">Email</span>
                            </label>
                            <input id="old_government_field" class="form-control" name="old_investor_gov_email"
                                value="{{ $profile->investor_gov_email }}"
                                disabled
                                >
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
                            <textarea id="old_government_field" class="form-control" name="old_investor_gov_address"
                                disabled
                                >{{ $profile->investor_gov_address }}</textarea>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div id="nameBox">
    <h4 style="font-size: 20px;"><span class="en">New Information</span><span
        class="mm">အချက်အလက်အသစ်</span></h4>
</div>
{{-- id="profile" class="tabcontent" --}}
<div id="" class="" style="display: block;">
    <div class="container">
        <div class="mt-3">
            <div class="row">
                <div class="col-md-6">
                    <label for="" class="my-2 required">
                        <span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား </span>
                        <span class="en">Investor Type </span>
                    </label>
                    <select id="investor_type" class="form-select" name="main_investor_type"
                        >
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
                        >
                    <label class="form-check-label" for="investorLocal">
                        <span class="en">Myanmar Citizen</span>
                        <span class="mm">မြန်မာနိုင်ငံသား</span>
                    </label>
                </div>
                <div class="form-check form-check-inline mt-3">
                    <input id="investorForeign" class="form-check-input" type="radio" name="investorRadio"
                        value="0" @if ($profile->investorType == 'foreign') checked @endif
                        >
                    <label class="form-check-label" for="investorForeign">
                        <span class="en">Foreign</span>
                        <span class="mm">နိုင်ငံခြားသား</span>
                    </label>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ရင်းနှီးမြှုပ်နံသူ/ ကမကထပြုသူ အမည် </span>
                                <span class="en">Investor/ Promoter Name </span>
                            </label>
                            <input id="individual_field" class="form-control inv_name" name="InvestorName"
                                value="">
                        </fieldset>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ် </span>
                                <span class="en">NRC No </span>
                            </label>
                            <input id="individual_field" class="form-control local_inv" name="localInvestorNRC"
                                value="">
                        </fieldset>
                    </div>
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဖက်စ် </span>
                                <span class="en">Fax </span>
                            </label>
                            <input id="individual_field" class="form-control local_inv" name="investor_individual_local_fax"
                                value="">
                        </fieldset>
                    </div>
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">အီးမေးလ်လိပ်စာ </span>
                                <span class="en">Email Address </span>
                            </label>
                            <input id="individual_field" class="form-control local_inv" name="emailLocal"
                                value="">
                        </fieldset>
                    </div>
                    <div class="col-6 localInvestor @if ($profile->investorType == 'foreign') d-none @endif mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဖုန်းနံပါတ် </span>
                                <span class="en">Phone No </span>
                            </label>
                            <input id="individual_field" class="form-control local_inv" name="phoneNoLocal"
                                value="">
                        </fieldset>
                    </div>
                </div>
                <div class="foreignInvestor @if ($profile->investorType == 'local' || $profile->investorType == null) d-none @endif">
                    <div class="row">
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ပါ့စပိုစ်နံပတ် </span>
                                    <span class="en">Passport No </span>
                                </label>
                                <input id="individual_field" class="form-control foreign_inv" name="investorPassport"
                                    value=""
                                    >
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">နိုင်ငံသား </span>
                                    <span class="en">Nationality </span>
                                </label>
                                <select id="individual_field" name="investorNationality"
                                    class="form-control search individual_field foreign_inv"
                                    >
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
                                <label class="required">
                                    <span class="mm">ဖက်စ် </span>
                                    <span class="en">Fax </span>
                                </label>
                                <input id="individual_field" class="form-control foreign_inv"
                                    name="investor_individual_foreign_fax"
                                    value=""
                                    >
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">အီးမေးလ်လိပ်စာ </span>
                                    <span class="en">Emial Address </span>
                                </label>
                                <input id="individual_field" class="form-control foreign_inv" name="emailForeign"
                                    value=""
                                    >
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ဖုန်းနံပါတ် </span>
                                    <span class="en">Phone No </span>
                                </label>
                                {{--  phoneNoForeign--}}
                                <input id="individual_field" class="form-control foreign_inv" name="phoneNoForeign"
                                    value="" >
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ပြည်ပလိပ်စာ </span>
                                <span class="en"> Address in Foreign </span>
                            </label>
                            <b class="text-danger">*</b>
                            <br />
                            <textarea id="individual_field" class="form-control foreign_inv" name="comIncorporateAddress"
                                ></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="col-12 mt-3">
                    <fieldset class="form-group">
                        <label class="required">
                            <span class="mm">ပြည်တွင်းလိပ်စာ </span>
                            <span class="en"> Address in Local </span>
                        </label>
                        <br />
                        <textarea id="individual_field" class="form-control inv_address" name="comLocalAddress"
                            ></textarea>
                    </fieldset>
                </div>
            </div>
            <div id="inv_company">
                <div class="row mt-3">
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီအမည် </span>
                                <span class="en">Company Name </span>
                            </label>
                            <input id="company_field" class="form-control company_inv" name="investor_company_name"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ် </span>
                                <span class="en">Company Registration No </span>
                            </label>
                            <input id="company_field" class="form-control company_inv" name="investor_company_registration_no"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ </span>
                                <span class="en">Company Registration Date </span>
                            </label>
                            <input id="company_field" type="date" class="form-control company_inv"
                                name="investor_company_registration_date"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">နိုင်ငံ </span>
                                <span class="en">Country </span>
                            </label>
                            <select name="investor_company_country_id" class="form-control company_inv company_field search"
                                >
                                <option value="">Select</option>
                                {{-- @foreach ($nationality as $result)
                                    <option value="{{ $result->id }}"
                                        {{ $result->id == $profile->InvestorNationality_id ? 'selected' : '' }}>
                                        {{ $result->NationalityName }}
                                    </option>
                                @endforeach --}}
                                @foreach ($country as $result)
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
                                <span class="mm">ဖုန်း </span>
                                <span class="en">Phone </span>
                            </label>
                            <input id="company_field" class="form-control company_inv" name="investor_company_phone"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဖက်စ် </span>
                                <span class="en">Fax </span>
                            </label>
                            <input id="company_field" class="form-control company_inv" name="investor_company_fax"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">အီးမေးလ် </span>
                                <span class="en">Email </span>
                            </label>
                            <input id="company_field" class="form-control company_inv" name="investor_company_email"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ကုမ္ပဏီလိပ်စာ </span>
                                <span class="en">Company Address </span>
                            </label>
                            <br />
                            <textarea id="company_field" class="form-control company_inv" name="investor_company_address"></textarea>
                        </fieldset>
                    </div>
                </div>
            </div>
            <div id="inv_government">
                <div class="row mt-3">
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">အစိုးရဌာနအမည် </span>
                                <span class="en">Government Department Name </span>
                            </label>
                            <input id="government_field" class="form-control gov_inv" name="investor_gov_department_name"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဝန်ကြီးဌာနအမည် </span>
                                <span class="en">Ministry Name </span>
                            </label>
                            <input id="government_field" class="form-control gov_inv" name="investor_gov_ministry_name"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဖုန်း </span>
                                <span class="en">Phone </span>
                            </label>
                            <input id="government_field" class="form-control gov_inv" name="investor_gov_phone"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">ဖက်စ် </span>
                                <span class="en">Fax </span>
                            </label>
                            <input id="government_field" class="form-control gov_inv" name="investor_gov_fax"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-4 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">အီးမေးလ် </span>
                                <span class="en">Email </span>
                            </label>
                            <input id="government_field" class="form-control gov_inv" name="investor_gov_email"
                                value=""
                                >
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">လိပ်စာ </span>
                                <span class="en">Address </span>
                            </label>
                            <br />
                            <textarea id="government_field" class="form-control gov_inv" name="investor_gov_address"
                                ></textarea>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
