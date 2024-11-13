<div id="businessData" class="tabcontent">
    <div class="container mb-5">
        <h3 class="text-center mt-4">စီးပွားရေးဆိုင်ရာအချက်အလက်များ(လက်ရှိ)</h3>
        <div class="row">

            <div class="col-12 mt-3">
                <fieldset class="form-group">
                    <label for=""
                    class="modallabel col-md-12 mt-3 mb-2">လုပ်ငန်းကဏ္ဍ</label>
                    <input class="form-control mb-3" disabled value="{{ $profile->businessSector?->name }}">
                    <label class="mb-2" >ISIC Codeအရလုပ်ငန်းအမျိုးအစား</label> <br>
                    <select name="comBusinessType" class="form-select investmentDiv" disabled>
                        <option value="">Select</option>
                        @foreach ($businessType as $result)
                            <option value="{{ $result->id }}"
                                @if ($result->id == $profile->businessActivity_id) selected @endif>
                                {{ $result->code }}-{{ $result->name }}</option>
                        @endforeach
                    </select>
                    <label for=""
                        class="modallabel col-md-12 mt-3 mb-2">လုပ်ငန်းဆောင်ရွက်မှုစနစ်</label>
                    <input class="form-control" disabled value="{{ $profile->business_system?->name }}">
                    <label class="modallabel col-md-12 mt-3" style="padding:0px;">ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပါ လုပ်ငန်းအမျိုးအစား (လက်ရှိ)</label>
                    <textarea name="businessTypeDes" class="form-control mt-2" disabled>{{ $profile->BusinessTypeDes }}</textarea>
                    <div class="row mt-3">
                        <x-yes-no class="col-12" name="is_business_type_amend" :yes="$profile->is_business_type_amend === 1" data-yes-target="amended_business_type_yes"
                            :no="$profile->is_business_type_amend === 0" data-no-target="amended_business_type_no">
                            <x-slot name="title" class="required">
                                <span class="en">Have you ever Amend Business Type?</span>
                                <span class="mm">လုပ်ငန်းအမျိုးအစားကို ပြောင်းလဲဖူးပါသလား။</span>
                            </x-slot>
                        </x-yes-no>
                    </div>
                    <div id="amended_business_type_yes" @class(['row mt-3', 'd-none' => !($profile->is_business_type_amend === 1)])>
                        <div class="col-6">
                            <label class="modallabel col-md-12 mt-3 required" style="padding:0px;">
                                <span class="mm">မူလ ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပါလုပ်ငန်းအမျိုးအစား</span>
                                <span class="en">Amended Business Type (Last)</span>
                            </label>
                            <textarea name="amend_business_type" class="form-control mt-2" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->amend_business_type }}</textarea>
                        </div>
                        <x-file class="col-6" :item="$files->pull('last_amend_business_type_attach')" />
                    </div>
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
                                        <th>အကြောင်းအရာ</th>
                                        <th>ရင်းနှီးမြှုပ်နှံမှုကာလ (မှ)</th>
                                        <th>ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)</th>
                                        <th>ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($investPeriod as $result)
                                        @php
                                            if ($result->ApplyTimes == 0) {
                                                $information = "မူလ";
                                            }else if ($result->ApplyTimes == 1) {
                                                $information = "ပထမအကြိမ်";
                                            }else if ($result->ApplyTimes == 2) {
                                                $information = "ဒုတိယအကြိမ်";
                                            }else {
                                                $information = "ထပ်တိုး";
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{ $information }}</td>
                                            <td>{{ formatDateMM($result->InvestmentStartDate) }}</td>
                                            <td>{{ formatDateMM($result->InvestmentEndDate) }}</td>
                                            <td>{{ formatPeriodMM($result->InvYear, $result->InvMonth, $result->InvDay) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <x-yes-no-file multiple name="investment_extension">
                    <span class="en">Have you ever increased Investment Period?</span>
                    <span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်းတိုးမြှင့်ခဲ့ခြင်းရှိပါသလား</span>
                </x-yes-no-file>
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
                                            <td>{{ formatDateMM($result->construction_date_from) }}</td>
                                            <td>{{ formatDateMM($result->construction_date_to) }}</td>
                                            <td>{{ formatPeriodMM($result->ConstructionYear, $result->ConstructionMonth, $result->ConstructionDay) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <x-yes-no-file multiple name="construction_extension">
                    <span class="en">Have you ever increased Construction Period?</span>
                    <span class="mm">တည်ဆောက်ရေးကာလတိုးမြှင့်ခဲ့ခြင်းရှိပါသလား</span>
                </x-yes-no-file>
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
                                            နိုင်ငံသား
                                        </th>
                                        <th>
                                            နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်/ပတ်စ်ပို့
                                        </th>
                                        <th>
                                            ပြည်တွင်းနှင့် ပြည်ပလိပ်စာ
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($directors as $result)
                                        <tr>
                                            <td>{{ $result->name }}</td>
                                            <td>{{ $result->phone ?? '-' }}</td>
                                            <td>{{ $result->email ?? '-' }}</td>
                                            <td>{{ $result->nationality?->NationalityName }}</td>
                                            <td>{{ $result->nrcandpassport }}</td>
                                            <td>{{ $result->address ?? '-' }}</td>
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
                                            တစ်စုနှုန်းထား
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
                                            <td>{{ $result->rate }}</td>
                                            <td>{{ $result->ratio }}</td>
                                            <td>{{ $result->total }}</td>
                                            <td>{{ $result->currency?->type }}</td>
                                            <td><button type="button"
                                                    class="btn btn-success show_shareHolder ms-1 btn-sm me-2"
                                                    value="{{ $result->id }}" data-bs-toggle="modal"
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
