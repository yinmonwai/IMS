<div id="businessData" class="tabcontent">
    <div class="container mb-5">
        <h3 class="mt-4 text-center"><span class="mm">စီးပွားရေးဆိုင်ရာအချက်အလက်များ</span><span
                class="en">Business Data</span></h3>
        <div class="row">

            <div class="col-12 mt-3">
                <fieldset class="form-group">
                    <label class="required"><span class="mm">လုပ်ငန်းဆောင်ရွက်မှု အမျိုးအစား </span><span class="en">Type of
                            Business</span></label> <br>
                    <select name="comBusinessType" class="form-select search"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                        <option value="">Select</option>
                        @foreach ($businessType as $result)
                            <option value="{{ $result->id }}" @if ($result->id == $profile->businessActivity_id) selected @endif>
                                {{ $result->code }}-{{ $result->name }}</option>
                        @endforeach
                    </select>
                    <div class="row">
                        <div class="col">
                            <label for="" class="modallabel col-md-12 mt-3 required"><span class="en">Business
                                    System</span><span class="mm">လုပ်ငန်းဆောင်ရွက်မှုစနစ်</span></label>
                            <select name="businessSystem" class="form-select mt-1 businessSystem"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                                <option value="">Select</option>
                                @foreach ($businessSystems as $val)
                                    <option data-profile="{{ $val->profile_id }}" value="{{ $val->id }}"
                                        data-lang_en="{{ $val->name }}" data-lang_mm="{{ $val->nameMM }}"
                                        {{ $val->id == $profile->business_system_id ? 'selected' : '' }}>
                                        {{ $val->name }}
                                    </option>
                                @endforeach
                                <option data-other value="{{ $profile->other_business_system?->id ?? -1 }}"
                                    {{ $profile->other_business_system && $profile->other_business_system->id == $profile->business_system_id ? 'selected' : '' }}>
                                    Other
                                </option>
                            </select>
                        </div>
                        <div class="col" id="otherBS">
                            <label class="modallabel col-md-12 mt-3 required" style="padding:0px;"><span
                                    class="mm">အခြားလုပ်ငန်းဆောင်ရွက်မှုစနစ်</span><span class="en">
                                    Other Business System </span></label>
                            <input name="otherBusinessSystem" value="{{ $profile->other_business_system?->name }}"
                                class="form-control mt-1" {{ $profile->status == 2 ? 'disabled' : '' }} />
                        </div>
                    </div>
                    <label class="modallabel col-md-12 mt-3 required" style="padding:0px;"><span
                            class="mm">လုပ်ငန်းအမျိုးအစား (အသေးစိတ်) </span><span class="en">
                            Bushiness Type (Detail) </span></label>
                    <textarea name="businessTypeDes" class="form-control mt-2" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->BusinessTypeDes }}</textarea>
                </fieldset>
            </div>
            <div class="col-6 mt-3">
                <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">ပြည်တွင်းရောင်းချမှု/
                        ဝန်ဆောင်မှူအချိုး</span><span class="en">
                        Domestic
                        market sales / Total sales (%) </span></label>
                <input type="number" class="form-control localBusinessRatio mt-2" name="localBusinessRatio"
                    value="{{ $profile->local_sale_ratio }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
            </div>
            <div class="col-6 mt-3">
                <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">ပြည်ပရောင်းချမှု/
                        ဝန်ဆောင်မှုအချိုး</span><span class="en">
                        Export
                        market sales / Total sales (%) </span></label>
                <input type="number" name="foreignBusinessRatio" class="form-control foreignBusinessRatio mt-2"
                    value="{{ $profile->foreign_sale_ratio }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
            </div>

            {{-- <div class="col-6 mt-3">
        <fieldset class="form-group">
            <label ><span class="mm">ရင်းနှီးမြှုပ်နှံမှုကဏ္ဍ
                </span><span class="en">Investment Sector</span>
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
                <span class="en">Investment Period<span class="text-danger">(*Including previous
                        investment period)</span>
                </span>
                <br>
                <a class="mb-2 btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-1"
                    data-bs-toggle="modal" data-bs-target="#invPeriod_info"><i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></a>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table-bordered table text-center">
                                <thead>
                                    <tr>
                                        <th>
                                            <span class="mm">အကြောင်းအရာ</span>
                                            <span class="en">Information</span>
                                        </th>
                                        <th>
                                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ
                                                (မှ)</span><span class="en">Investment Start
                                                Date</span>
                                        </th>
                                        <th>
                                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)</span><span
                                                class="en">Investment End Date</span>
                                        </th>
                                        <th>
                                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span><span
                                                class="en">Validity of Permit/Endorsement</span>
                                        </th>
                                        <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                            <span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span>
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

            <x-yes-no-file multiple name="investment_extension">
                <span class="en">Have you ever increased Investment Period?</span>
                <span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်းတိုးမြှင့်ခဲ့ခြင်းရှိပါသလား</span>
            </x-yes-no-file>

            <div class="col-md-12 mt-4">
                <span class="mm">တည်ဆောက်ရေးကာလ <span
                        class="text-danger">(*သက်တမ်းတိုးခဲ့ပါကတိုးခဲ့သည်များကိုပါထည့်သွင်းရန်)</span>
                </span>
                <span class="en">Construction Period<span class="text-danger">(*Including previous
                        construction extend)</span>
                </span>
                <br>
                <x-yes-no class="mt-2" name="is_phase_construction" :value="profile()->is_phase_construction">
                    <x-slot name="title">
                        <div class="mm"><strong>Phase</strong> ဖြင့်တည်ဆောက်ခြင်းဖြစ်ပါသလား</div>
                        <div class="en">Are constructions with <strong>Phase</strong>?</div>
                    </x-slot>
                </x-yes-no>
                <a class="mb-2 btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}" data-bs-toggle="modal"
                    data-bs-target="#construction_info"><i class="fa fa-plus-circle"></i> <span
                        class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></a>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table-bordered table text-center">
                                <thead>
                                    <tr>
                                        <th class="phase-info">
                                            <span class="mm">တည်ဆောက်ရေးကာလအဆင့်</span>
                                            <span class="en">Construction Phase</span>
                                        </th>
                                        <th>
                                            <span class="mm">အကြောင်းအရာ</span> <span
                                                class="en">Information</span>
                                        </th>
                                        <th>
                                            <span class="mm">တည်ဆောက်ရေးကာလ(မှ)</span> <span
                                                class="en">Construction Period Date(From)</span>
                                        </th>
                                        <th>
                                            <span class="mm">တည်ဆောက်ရေးကာလ(အထိ)</span> <span
                                                class="en">Construction Period Date(To)</span>
                                        </th>
                                        <th>
                                            <span class="mm">တည်ဆောက်ရေးကာလသက်တမ်း </span> <span
                                                class="en">Construction Period</span>
                                        </th>
                                        <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                            <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                class="en">Action</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="constructionTable">

                                </tbody>
                            </table>

                            {{-- todo --}}
                            <p @class(["phase_construction_period alert alert-danger", 'd-none' => !profile()->phaseMissing])>
                                <strong class="mm">တည်ဆောက်ရေးကာလများအားလုံးတွင် Phase လိုအပ်ပါသည်</strong>
                                <strong class="en">Construction Phase is required for all construction periods</strong>
                            </p>

                            {{-- todo --}}
                            <p @class(["duplicated_construction_period alert alert-danger", 'd-none' => !profile()->hasDuplicatedConstruction])>
                                <strong class="mm">(မူလ, ပထမအကြိမ်, ဒုတိယအကြိမ်)တည်ဆောက်ရေးကာလများသည် တစ်ခုထက်ပို၍မရပါ</strong>
                                <strong class="en">Duplicated construction periods</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <x-yes-no-file multiple name="construction_extension">
                <span class="en">Have you ever increased Construction Period?</span>
                <span class="mm">တည်ဆောက်ရေးကာလတိုးမြှင့်ခဲ့ခြင်းရှိပါသလား</span>
            </x-yes-no-file>

            <div class="col-md-12 mt-3">
                <b><span class="mm">ဒါရိုက်တာစာရင်း</span><span class="en"> Director
                        List</span></b>
                <br>
                <button type="button" class="mb-2 btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}"
                    data-bs-toggle="modal" data-bs-target="#director_list"><i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></button>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-12">
                            <table id="DirectorTbl" class="table-bordered table text-center">
                                <thead>
                                    <tr>

                                        <th class="sorting">
                                            <span class="mm">အမည်</span> <span class="en">Name</span>
                                        </th>
                                        <th class="sorting">
                                            <span class="mm">ဖုန်းနံပါတ်</span> <span class="en">Phone
                                                number</span>
                                        </th>
                                        <th class="sorting">
                                            <span class="mm">အီးမေးလ်လိပ်စာ</span> <span
                                                class="en">Email</span>
                                        </th>
                                        <th class="sorting">
                                            <span class="mm">နိုင်ငံသား</span><span
                                                class="en">Nationality</span>
                                        </th>
                                        <th class="sorting">
                                            <span class="mm">နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်/ပတ်စ်ပို့</span><span
                                                class="en">NRC/Passport</span>
                                        </th>
                                        <th class="sorting">
                                            <span class="mm">ပြည်တွင်း/ပြည်ပလိပ်စာ</span> <span
                                                class="en">Local/Foreign Address In
                                                Details</span>
                                        </th>
                                        <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                            <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                class="en">Action</span>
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
                    </span><span class="en">Shareholder
                    </span></b>
                <br>
                <a class="mb-2 btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}" data-bs-toggle="modal"
                    data-bs-target="#shareholder_info"><i class="fa fa-plus-circle"></i> <span
                        class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></a>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table-bordered table text-center">
                                <thead>
                                    <tr>
                                        <th>
                                            <span class="mm">ရင်းနှီးမြှုပ်နံသူအမျိုးအစား</span>
                                            <span class="en">Shareholder Type</span>
                                        </th>
                                        <th>
                                            <span class="mm">ရှယ်ယာရှင်အမည်</span>
                                            <span class="en">Shareholder Name</span>
                                        </th>
                                        <th>
                                            <span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည်</span>
                                            <span class="en">Ultimate Investor Name</span>
                                        </th>
                                        <th>
                                            <span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ</span>
                                            <span class="en">Ultmate Investor Country</span>
                                        </th>
                                        <th>
                                            <span class="mm">အရေအတွက်</span>
                                            <span class="en">Quantity</span>
                                        </th>
                                        <th>
                                            <span class="mm">တစ်စုနှုန်းထား</span>
                                            <span class="en">Share issued price</span>
                                        </th>
                                        <th>
                                            <span class="mm">ရှယ်ယာအချိုး</span>
                                            <span class="en">Share Ratio </span>
                                        </th>
                                        <th>
                                            <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                                            <span class="en">Total Amount </span>
                                        </th>
                                        <th>
                                            <span class="mm">ငွေကြေးပုံစံ</span>
                                            <span class="en">Currency </span>
                                        </th>
                                        <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                            <span class="mm">လုပ်ဆောင်ချက်</span>
                                            <span class="en">Action</span>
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
<script>
    $(document).ready(function() {
        $(".businessSystem").change(function() {
            'other' in this.selectedOptions[0].dataset ?
                $('#otherBS').show() :
                $('#otherBS').hide();
        }).change();

    });
</script>
