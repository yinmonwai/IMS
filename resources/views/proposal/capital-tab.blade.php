@extends('proposal')
@section('form')
<div id="capital" class="tabcontent">
    <div class="container mb-5">
        <h3 class="text-center">
            <span class="mm">ငွေကြေးဆိုင်ရာအချက်အလက် (လက်ရှိ)</span>
            <span class="en">Capital</span>
        </h3>
        <h5 class="my-4">
            <span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ(ကျပ်)</span>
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
                        <input type="text" class="form-control mt-2" id="TotalProposalInvestmentAmount"
                            name="TotalProposalInvestmentAmount" value="{{ $profile->capital->TotalProposalInvestmentAmount }}"
                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                    </fieldset>
                </div>
                <div class="col-2 align-self-end d-none">
                    <select class="form-control mt-2" name="total_proposal_currency_id"
                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                        @foreach ($currencies as $currency)
                            <option value="{{ $currency->id }}"
                                {{ $profile->capital->total_proposal_currency_id == $currency->id ? 'selected' : '' }}>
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
                        <label class="required" for="TotalInvestmentAmount">
                            <span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နံမှုပမာဏ (သန်း) </span>
                            <span class="en">Total Investment Amount (In Million)</span>
                        </label>

                        <input step="0.001" type="number" min="0" class="form-control mt-2" id="TotalInvestmentAmount"
                            name="TotalInvestmentAmount" value="{{ $profile->capital->TotalInvestmentAmount }}"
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
            <div class="col-6 row">
                <fieldset class="">
                    <label for="exchange_rate" class="form-label">
                        <span class="mm">ငွေလဲလှယ်မှုနှုန်း (မူလ) </span>
                        <span class="en">Exchange Rate (As Per Proposal) </span>
                    </label>

                    <input type="number" min="0" step="any" id="exchange_rate" class="form-control" name="exchange_rate"
                        value="{{ $profile->capital->exchange_rate }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                </fieldset>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-6 row">
                <div class="col-10">
                    <fieldset class="form-group">
                        <label for="ForeignCapitalAmount"><span class="mm">နိုင်ငံခြားမတည် <br>ငွေရင်းပမာဏ (သန်း)
                            </span>
                            <span class="en">Foreign Capital Amount (In Million)</span>
                        </label>

                        <input step="0.001" type="number" min="0" class="form-control mt-2" id="ForeignCapitalAmount"
                            name="ForeignCapitalAmount" value="{{ $profile->capital->ForeignCapitalAmount }}"
                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                    </fieldset>
                </div>
                <div class="col-2 align-self-end">
                    {{-- USD --}}
                    <input type="hidden" name="foreign_currency_id" value="1" />
                    <select class="form-control mt-2" disabled>
                        @foreach ($currencies as $currency)
                            <option value="{{ $currency->id }}"
                                {{ $profile->capital->local_currency_id == 1 ? 'selected' : '' }}>
                                {{ $currency->type }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6 row">
                <div class="col-4">
                    <fieldset class="form-group">
                        <label for="LocalCapitalAmount"><span class="mm">ပြည်တွင်းမတည်ငွေရင်းပမာဏ (သန်း)
                            </span>
                            <span class="en">Local Capital Amount (In Million)</span>
                        </label>

                        <input step="0.001" type="number" min="0" class="form-control mt-2" min="0"
                            id="LocalCapitalAmount" name="LocalCapitalAmount"
                            value="{{ $profile->capital->LocalCapitalAmount }}"
                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                    </fieldset>
                </div>
                <div class="col-2 align-self-end">
                    {{-- MMK --}}
                    <input type="hidden" name="local_currency_id" value="2">
                    <select class="form-control mt-2" disabled>
                        @foreach ($currencies as $currency)
                            <option value="{{ $currency->id }}"
                                {{ $profile->capital->local_currency_id == 2 ? 'selected' : '' }}>
                                {{ $currency->type }}
                            </option>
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
                            {{ $profile->status == 2 ? 'disabled' : '' }}>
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
                <h6 class="required">
                    <span class="mm">မတည်ငွေရင်းထည့်ဝင်မှုအသေးစိတ်ဇယားများ </span>
                    <span class="en">Detail list of Capital to be contributed</span>
                </h6>
                <table class="table-bordered mt-3 table text-center">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 20%"></th>
                            <th rowspan="1" colspan="1" style="width: 40%">
                                <span class="mm">ပြည်တွင်း ထည့်ဝင်မှု</span>
                                <span class="en">Local Capital</span>
                            </th>
                            <th rowspan="1" colspan="1" style="width: 40%">
                                <span class="mm">ပြည်ပ ထည့်ဝင်မှု</span>
                                <span class="en">Foreign Capital</span>
                            </th>
                        </tr>
                        <tr>
                            <th colspan="1">
                                <span class="mm">ပမာဏ (သန်းပေါင်း)</span>
                                <span class="en">Amount (In Millions)</span>
                            </th>
                            <th colspan="1">
                                <span class="mm">ပမာဏ (သန်းပေါင်း)</span>
                                <span class="en">Amount (In Millions)</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="mm">Equity</span><span class="en">Equity</span></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <input step="0.001" type="number" min="0" name="cashLocal" class="form-control mmK2"
                                        value="{{ $profile->capital->cashLocal }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>

                                    <select class="form-control" style="width: 30%"
                                        {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ 2 == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <input step="0.001" type="number" min="0" name="localEquityUSD" class="form-control local_usd2" value="{{ $profile->capital->localEquityUSD }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <select class="form-control" style="width: 30%" {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                        <option>USD</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <input step="0.001" type="number" min="0" name="cashForeign"
                                        class="form-control usdT2" id="cashForeign"
                                        value="{{ $profile->capital->cashForeign }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <select class="form-control" style="width: 30%"
                                        {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ 1 == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="mm">ချေးငွေ</span><span class="en">Loan</span></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <input step="0.001" type="number" min="0" name="loanLocal" class="form-control mmK2"
                                        value="{{ $profile->capital->loanLocal }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <select class="form-control" style="width: 30%"
                                        {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ 2 == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <input step="0.001" type="number" min="0" name="localLoanUSD" class="form-control local_usd2" value="{{ $profile->capital->localLoanUSD }}" {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <select class="form-control" style="width: 30%" {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                        <option>USD</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <input step="0.001" type="number" min="0" name="loanForeign"
                                        class="form-control usdT2" value="{{ $profile->capital->loanForeign }}"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                    <select class="form-control" style="width: 30%"
                                        {{ $profile->status == 2 ? 'disabled' : '' }} disabled>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ 1 == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total Value</span>
                            </td>
                            <td class="d-flex gap-2">
                                <input step="0.001" type="number" min="0" class="form-control" value=""
                                    id="totalMMK2" disabled>
                                <input step="0.001" type="number" min="0" class="form-control" value=""
                                id="localtotalUSD2" disabled>
                            </td>
                            <td>
                                <input step="0.001" type="number" min="0" class="form-control" id="totalUSDT2" disabled>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="required"><span class="mm">ခွင့်ပြုမိန့်ပါ ရင်းနှီးမြှုပ်နှံမှုပုံစံ</span>
                    <span class="en">Investment Amount as approved by MIC </span>
                </h6>
                <table class="table-bordered mt-3 table">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 50%">
                                <span class="mm">အမျိုးအစား</span> <span class="en">Categories</span>
                            </th>
                            <th colspan="2" style="width: 25%">
                                <span class="mm">ပြည်တွင်း ထည့်ဝင်မှု (သန်း)</span> <span class="en">Local Capital (In Millions)</span>
                            </th>
                            <th rowspan="2" style="width: 25%">
                                <span class="mm">ပြည်ပ ထည့်ဝင်မှု (ဒေါ်လာသန်း)</span> <span class="en">Foreign Capital (In Millions)</span>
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
                            <td> <span class="mm">ငွေသား </span> <span class="en">Cash and
                                    Equivalents</span> </td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="cashMMK"
                                    value="{{ $profile->capital->cashMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localCashUSD"
                                value="{{ $profile->capital->localCashUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="cashUSD"
                                    value="{{ $profile->capital->cashUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span class="en">
                                    Machinery and Equipment</span></td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="machineMMK"
                                    value="{{ $profile->capital->machineMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localMachineUSD"
                                value="{{ $profile->capital->localMachineUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="machineUSD"
                                    value="{{ $profile->capital->machineUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="en"> Raw
                                    Materials</span></td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="rawMMK"
                                    value="{{ $profile->capital->rawMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localRawUSD"
                                value="{{ $profile->capital->localRawUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="rawUSD"
                                    value="{{ $profile->capital->rawUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                    class="en">Construction Materials</span> </td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="constructionMMK"
                                    value="{{ $profile->capital->constructionMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localConstructionUSD"
                                value="{{ $profile->capital->localConstructionUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="constructionUSD"
                                    value="{{ $profile->capital->constructionUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="en">Vehicles</span> </td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="vehicleMMK"
                                    value="{{ $profile->capital->vehicleMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localVehicleUSD"
                                value="{{ $profile->capital->localVehicleUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="vehicleUSD"
                                    value="{{ $profile->capital->vehicleUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span>
                                <span class="en">Land and Building</span>
                            </td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="buildingMMK"
                                    value="{{ $profile->capital->buildingMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localBuildingUSD"
                                value="{{ $profile->capital->localBuildingUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="buildingUSD"
                                    value="{{ $profile->capital->buildingUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span>
                                <span class="en">Furniture and Fixtures</span>
                            </td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="furnitureMMK"
                                    value="{{ $profile->capital->furnitureMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localFurnitureUSD"
                                value="{{ $profile->capital->localFurnitureUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="furnitureUSD"
                                    value="{{ $profile->capital->furnitureUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊
                                    ကုန်အမှတ်တံဆိပ်၊ မူပိုင်ခွင့်
                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span class="en">Value of
                                    license, intellectual property,
                                    industrial design, trade make, patent, technical know-how and
                                    etc.</span>
                            </td>
                            <td><input step="0.001" type="number" min="0" class="form-control mmk" name="intellectualMMK"
                                    value="{{ $profile->capital->intellectualMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control localusd" name="localIntellectualUSD"
                                value="{{ $profile->capital->localIntellectualUSD }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input step="0.001" type="number" min="0" class="form-control usd" name="intellectualUSD"
                                    value="{{ $profile->capital->intellectualUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        @foreach ($profile->other_capital as $result)
                            <tr>
                                <td>
                                    <input type="hidden" name="otherCapital[id][]" value="{{ $result->id }}">
                                    <input name="otherCapital[description][]" class="form-control"
                                        value="{{ $result->description }}">
                                </td>
                                <td><input step="0.001" type="number" min="0" class="form-control mmk"
                                        value="{{ $result->otherMMK }}" name="otherCapital[otherMMK][]"
                                        {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </td>
                                <td><input step="0.001" type="number" min="0" class="form-control localusd"
                                    value="{{ $result->localOtherUSD }}" name="otherCapital[localOtherUSD][]"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <input step="0.001" type="number" min="0" class="form-control usd"
                                            value="{{ $result->otherUSD }}" name="otherCapital[otherUSD][]"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                        <button type="button"
                                            onclick="deleteOtherCapital(this, {{ $result->id }})"
                                            class="ms-2 btn btn-sm btn-danger {{ $profile->status == 2 ? 'd-none' : '' }}"><i
                                                class="mt-1 far fa-trash-alt"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="other_items">
                            <td>
                                <span class="mm">အခြား</span> <span class="en">Other items</span>
                                @unless($profile->status == 2)
                                    <button type="button" class="btn btn-sm btn-success ms-3"
                                        onclick="addOtherCapital()"><i class="fa fa-plus-circle"></i>
                                        <span class="mm">အသစ်ထည့်ပါ</span>
                                        <span class="en">Add</span></button>
                                @endunless

                            </td>
                            <td></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                                <span class="en">Total Value</span>
                            </td>
                            <td><input step="0.001" type="number" min="0" value="{{ 0 }}"
                                    class="form-control totalMMK" name="totalMMK" disabled></td>
                            <td><input step="0.001" type="number" min="0" value="{{ 0 }}"
                                class="form-control localtotalUSD" name="localtotalUSD" disabled></td>
                            <td><input step="0.001" type="number" min="0" value="{{ 0 }}"
                                    class="form-control totalUSD" name="totalUSD" disabled></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 mt-3">
                <span class="mm">ချေးငွေဆိုင်ရာအချက်အလက် <span
                        class="text-danger">(*ချေးငွေများယူထားခြင်းများရှိပါကဖြည့်သွင်းရန်လိုပါသည်)</span>
                </span>
                <span class="en">Loan Information<span class="text-danger">(*Must fill if
                        you get loan)</span>
                </span>
                <br>
                <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}" data-bs-toggle="modal"
                    data-bs-target="#loan_info"><i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span>
                    <span class="en">Add</span></a>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table-bordered table text-center">
                                <thead>
                                    <tr>
                                        <th>
                                            <span class="mm">ချေးငွေအမျိုးအစား</span> <span class="en">Loan
                                                Type</span>
                                        </th>
                                        <th>
                                            <span class="mm">ပြည်တွင်း/ပြည်ပချေးငွေ</span> <span
                                                class="en">Foreign /Local Loan</span>
                                        </th>
                                        <th>
                                            <span class="mm">ချေးယူမည့်အဖွဲ့အစည်း</span> <span class="en">Name
                                                of Lender</span>
                                        </th>
                                        <th>
                                            <span class="mm">ချေးယူသည့် နိုင်ငံ</span>
                                            <span class="en">Creditor's Country</span>
                                        </th>
                                        <th>
                                            <span class="mm">အကြွေးရှင်နှင့် ဆက်နွယ်မှု</span>
                                            <span class="en">Relationship with Creditor</span>
                                        </th>
                                        <th>
                                            <span class="mm">ချေးယူသည့် ကာလအမျိုး အစား</span>
                                            <span class="en">Term Range</span>
                                        </th>
                                        <th>
                                            <span class="mm">ချေးငွေပမာဏ</span> <span class="en">Loan
                                                Amount</span>
                                        </th>
                                        <th>
                                            <span class="mm">အတိုးနှုန်း(%)</span> <span class="en">Interest Rate
                                                per annum</span>
                                        </th>
                                        <th>
                                            <span class="mm">ငွေကြေး</span>
                                            <span class="en">currency</span>
                                        </th>
                                        <th>
                                            <span class="mm">ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်ပါဝင်သည့်
                                                ချေးငွေစာချုပ်</span> <span class="en">Loan
                                                Agreement including Repayment schedule</span>
                                        </th>
                                        <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                            <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                class="en">Action</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="loanInfoTable">

                                </tbody>
                            </table>
                            <!-- Modal -->
                            <div class="modal fade" id="capitalAlertModal" tabindex="-1" aria-labelledby="capitalAlertModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="capitalAlertModalLabel">Alert</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <strong id="del_capital_msg"></strong>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php
                                $loan_permission_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 40)->first();
                                $capital_increase_decrease_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 39)->first();
                            @endphp
                            <div class="row gap-2 mt-2" id="loan_permission_attach">
                                <x-file class="col" :item="$files->pull('loan_permission_attach')" />
                            </div>
                            @if ($loan_permission_att && !$profile->freezed)
                                <button class="btn btn-danger mt-2" id="loan_permission_attach_del" type="button" onclick="delete_capital_att({{auth()->user()->profile->id}}, 'loan_permission_attach', 'loan_permission_attach_del')">Delete</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 mt-3">
                <b><span class="mm"> နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</span>
                    <span class="en">Period for foreign capital to be brought in</span></b>
                <br>
                <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-2"
                    data-bs-toggle="modal" data-bs-target="#foreignCapital_info"><i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span>
                    <span class="en">Add</span></a>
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
                                            <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ
                                                (မှ)
                                            </span>
                                            <span class="en">Foreign capital to be
                                                brought(From)</span>
                                        </th>
                                        <th>
                                            <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ
                                                (ထိ)
                                            </span>
                                            <span class="en">Foreign capital to be
                                                brought(To)</span>
                                        </th>
                                        <th>
                                            <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်သက်တမ်း</span>
                                            <span class="en">Foreign capital to be brought period</span>
                                        </th>
                                        <th class="{{ $profile->status == 2 ? 'd-none' : '' }}">
                                            <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                class="en">Action</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="foreignCapitalTable">

                                </tbody>
                            </table>
                            <div class="row gap-2 mt-2" id="capital_increase_decrease_attach">
                                <x-file class="col" :item="$files->pull('capital_increase_decrease_attach')" />
                            </div>
                            @if ($capital_increase_decrease_att && !$profile->freezed)
                                <button class="btn btn-danger mt-2" id="capital_increase_decrease_attach_del" type="button" onclick="delete_capital_att({{auth()->user()->profile->id}}, 'capital_increase_decrease_attach', 'capital_increase_decrease_attach_del')">Delete</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="row">
        <div class="col-md-12 mt-3">
            <b><span class="mm">ပေးပို့သူအချက်အလက်
                </span>
                <span class="en"> Transfer Information
                </span></b>
            <br>
            <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-2"
                data-bs-toggle="modal" data-bs-target="#transfer_info"><i
                    class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span>
                    <span
                    class="en">Add</span></a>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-bordered ">
                            <thead>
                                <tr>
                                    <th class="sorting">
                                        <span class="mm">ပေးပို့သူအမျိုးအစား</span> <span
                                            class="en">Type of Transferee</span>
                                    </th>
                                    <th class="sorting">
                                        <span class="mm">အမည်</span> <span
                                            class="en">Name</span>
                                    </th>
                                    <th class="sorting">
                                        <span class="mm">ပမာဏ(အမေရိကန်ဒေါ်လာ)</span> <span
                                            class="en">Amount (In USD)</span>
                                    </th>
                                    <th class="sorting sorting_asc">
                                        <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                            class="en">Action</span>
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
                <span class="en">Have you ever invested before?</span>
                <span class="mm">ယခင်ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့ဖူးခြင်းရှိပါသလား။</span>
            </p>
            <div class="form-check form-check-inline ms-2">
                <input id="reinvestYes" class="form-check-input" type="radio" name="reinvest" value="1"
                    {{ $profile->status == 2 ? 'disabled' : '' }} {{ $reinvest != 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="reinvestYes">
                    Yes
                </label>
            </div>
            <div class="form-check form-check-inline ms-2">
                <input id="reinvestNo" class="form-check-input" type="radio" name="reinvest" value="0"
                    {{ $profile->status == 2 ? 'disabled' : '' }} {{ $reinvest == 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="reinvestNo">
                    No
                </label>
            </div>
        </div>

        <div id="reinvestDiv" class="{{ $reinvest != 0 ? '' : 'd-none' }} mt-2">
            <button type="button" class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                data-bs-toggle="modal" data-bs-target="#ReinvestModal">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span>
                <span class="en">Add</span>
            </button>
            <table class="table-bordered table text-center">
                <thead>
                    <tr>
                        <th><span class="en">Budget Year</span>
                            <span class="mm">အမြတ်ငွေရရှိခဲ့သည့်
                                ဘဏ္ဍာနှစ်</span>
                        </th>
                        <th><span class="en">Reinvestment Budget Year</span>
                            <span class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် ဘဏ္ဍာနှစ်</span>
                        </th>
                        <th><span class="en">Reinvestment Profit</span>
                            <span class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် အမြတ်ငွေ</span>
                        </th>
                        <th><span class="en">Tax-incentive approved budget year</span>
                            <span class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ခွင့်ပြုခဲ့သည့် ဘဏ္ဍာနှစ်</span>
                        </th>
                        <th><span class="en">Tax-incentive budget year</span>
                            <span class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်</span>
                        </th>
                        <th><span class="en">Tax-incentive Profit</span>
                            <span class="mm">ရရှိခဲ့သည့်အမြတ်ငွေ</span>
                        </th>
                        <th><span class="en">Action</span>
                            <span class="mm">လုပ်ဆောင်ချက်</span>
                        </th>
                    </tr>
                </thead>
                <tbody id="reinvestTbody">

                </tbody>
            </table>
            @php
                $reinvest_permission_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 41)->first();
            @endphp
            <div class="row gap-2 mt-2" id="reinvest_permission_attach">
                <x-file class="col" :item="$files->pull('reinvest_permission_attach')" />
            </div>
            @if ($reinvest_permission_att && !$profile->freezed)
                <button class="btn btn-danger mt-2" id="reinvest_permission_attach_del" type="button" onclick="delete_capital_att({{auth()->user()->profile->id}}, 'reinvest_permission_attach', 'reinvest_permission_attach_del')">Delete</button>
            @endif
        </div>
        {{-- Tranfer Currency --}}
        <div>
            <p class="text-danger">
                <span class="en">Have you transferred foreign currency?</span>
                <span class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၆ အရ နိုင်ငံခြားငွေ လွှဲပြောင်းခဲ့ခြင်း ရှိပါသလား။</span>
            </p>
            <div class="form-check form-check-inline ms-2">
                <input id="tranferYes" class="form-check-input" type="radio" name="tranferCur" value="1"
                    {{ $profile->status == 2 ? 'disabled' : '' }} {{ $transfer != 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="tranferYes">
                    Yes
                </label>
            </div>
            <div class="form-check form-check-inline ms-2">
                <input id="tranferNo" class="form-check-input" type="radio" name="tranferCur" value="0"
                    {{ $profile->status == 2 ? 'disabled' : '' }} {{ $transfer == 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="tranferNo">
                    No
                </label>
            </div>
        </div>
        <div id="transferDiv" class="mt-2 {{ $transfer != 0 ? '' : 'd-none' }}">
            @unless($profile->freezed)
                <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal"
                    data-bs-target="#transferModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span>
                    <span class="en">Add</span>
                </button>
            @endunless
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th><span class="mm">လွှဲပြောင်းခဲ့သည့် ဘဏ္ဍာနှစ်</span>
                            <span class="en">Fiscal year transferred</span>
                        </th>
                        <th><span class="mm">လွှဲပြောင်းခဲ့သည့် ပမာဏ</span>
                            <span class="en">Amount transferred</span>
                        </th>
                        <th><span class="mm">ငွေအမျိုးအစား</span>
                            <span class="en">Currency type</span>
                        </th>
                        <th><span class="mm">လွှဲပြောင်းလက်ခံသူ အမည်</span>
                            <span class="en">Name of transferee</span>
                        </th>
                        <th><span class="mm">လွှဲပြောင်းလက်ခံသည့် နိုင်ငံ</span>
                            <span class="en">Transfer receiving country</span>
                        </th>
                        @unless($profile->freezed)
                            <th><span class="mm">လုပ်ဆောင်ချက်</span>
                                <span class="en">Action</span>
                            </th>
                        @endunless
                    </tr>
                </thead>
                <tbody id="tranferBody">

                </tbody>
            </table>
            @php
                $transferred_foreign_currency_permission_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 42)->first();
                $investment_plan_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 3)->first();
            @endphp
            <div class="row gap-2 mt-2" id="transferred_foreign_currency_permission_attach">
                <x-file class="col" :item="$files->pull('transferred_foreign_currency_permission_attach')" />
            </div>
            @if ($transferred_foreign_currency_permission_att && !$profile->freezed)
                <button class="btn btn-danger mt-2" id="transferred_foreign_currency_permission_attach_del" type="button" onclick="delete_capital_att({{auth()->user()->profile->id}}, 'transferred_foreign_currency_permission_attach', 'transferred_foreign_currency_permission_attach_del')">Delete</button>
            @endif
        </div>

        <div class="mt-2">
            <div class="row gap-2 mt-2" id="investment_plan_attach">
                <x-file class="col" :item="$files->pull('investment_plan_attach')" />
            </div>
            @if ($transferred_foreign_currency_permission_att && !$profile->freezed)
                <button class="btn btn-danger mt-2" id="investment_plan_attach_del" type="button" onclick="delete_capital_att({{auth()->user()->profile->id}}, 'investment_plan_attach', 'investment_plan_attach_del')">Delete</button>
            @endif
                <div class="mt-2 mb-2">
                    <p class="text-danger">
                        <span class="en">Do you have Revised Investment Plan approved by MIC?</span>
                        <span class="mm">နောက်ဆုံးပြင်ဆင်ထားသည့် ရင်းနှီးမြှုပ်နှံမှုပုံစံ (ကော်မရှင်ခွင့်ပြုပြီး) ရှိပါသလား။</span>
                    </p>
                    <div class="form-check form-check-inline ms-2">
                        <input {{ $profile->status == 2 ? 'disabled' : '' }} {{$revised == 0 ? '' : 'checked'}} id="revised_yes" class="form-check-input" type="radio" name="revised_iplan" value="1">
                        <label class="form-check-label" for="revised_yes">
                            Yes
                        </label>
                    </div>
                    <div class="form-check form-check-inline ms-2">
                        <input id="revised_no" class="form-check-input" type="radio" name="revised_iplan" value="0"
                            {{ $profile->status == 2 ? 'disabled' : '' }} {{$revised == 0 ? 'checked' : ''}}>
                        <label class="form-check-label" for="revised_no">
                            No
                        </label>
                    </div>
                </div>
                <div class="revised_attach">
                    <div class="container mt-3" hidden id="remove_alert_div">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                          <strong id="del_msg"></strong>
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                          </button>
                        </div>
                    </div>
                    <div id="invest_approved_att">
                        <x-file class="col" :item="$files->pull('investment_plan_approved_attach')" />
                    </div>
                    @if ($revised != 0 && !$profile->freezed)
                        <button class="btn btn-danger mt-2" id="investment_plan_del" type="button" value="{{auth()->user()->profile->id}}">Delete</button>
                    @endif
                </div>
        </div>
    </div>
</div>
@endsection
@push('modal')
    @include('proposal.transfer-info-modal')
    @include('proposal.loan-info-modal')
    @include('proposal.capital.capital-brought')
    @include('proposal.reinvestment-modal')
    @include('proposal.transfer-modal')
@endpush
@push('scripts')
    <script src="{{ mix('js/customJSFiles/profile/reinvestment.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/transferCurrency.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/capitalTransferInformation.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/loanInformation.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/foreignCapitalBrought.js') }}"></script>
    <script>
        function addOtherCapital() {
            const row = $(`<tr>
                <td>
                    <input name="otherCapital[description][]" class="form-control" data-focus>
                </td>
                <td><input step="0.001" type="number" min="0" class="form-control mmk" name="otherCapital[otherMMK][]"></td>
                <td><input step="0.001" type="number" min="0" class="form-control localusd" name="otherCapital[localOtherUSD][]"></td>
                <td>
                    <div class="d-flex gap-2">
                        <input step="0.001" type="number" min="0" class="form-control usd" name="otherCapital[otherUSD][]">
                        <button type="button" onclick="deleteOtherCapital(this)" class="ms-2 btn btn-sm btn-danger">
                            <i class="mt-1 far fa-trash-alt"></i>
                        </button>
                    </div>
                </td>
            </tr>`);
            $('#other_items').before(row);
            setTimeout(() => row.find('[data-focus]').focus());
        }
        var precision = 10 ** 10;
        $(document).on('input', '.mmk', calcTotalMMK)
        $(document).on('input', '.localusd', calcTotalLocalUSD)
        $(document).on('input', '.usd', calcTotalUSD)
        calcTotalMMK()
        calcTotalLocalUSD()
        calcTotalUSD()

        function calcTotalUSD() {
            var totalUSD = 0;
            $('.usd').each(function() {
                var value = parseFloat($(this).val());
                var p_value = Number((value * precision).toFixed(0));
                if ($.isNumeric(p_value)) {
                    totalUSD += p_value;
                }
            })
            totalUSD = totalUSD / precision;
            $('.totalUSD').val(totalUSD);
        }

        function calcTotalMMK() {
            var totalMMK = 0;
            $('.mmk').each(function() {
                var value = $(this).val();
                var p_value = Number((value * precision).toFixed(0));
                if ($.isNumeric(p_value)) {
                    totalMMK += p_value;
                }
            })
            totalMMK = totalMMK / precision;
            $('.totalMMK').val(totalMMK);
        }

        function calcTotalLocalUSD() {
            var totalLocalUSD = 0;
            $('.localusd').each(function() {
                var value = $(this).val();
                var p_value = Number((value * precision).toFixed(0));
                if ($.isNumeric(p_value)) {
                    totalLocalUSD += p_value;
                }
            })
            totalLocalUSD = totalLocalUSD / precision;
            $('.localtotalUSD').val(totalLocalUSD);
        }

        function deleteOtherCapital(ele, id) {
            if (!confirm('Are you sure you want to delete this item?')) return
            ele.closest('tr').remove()
            calcTotalMMK()
            calcTotalUSD()
        }

        var totalMMK2 = 0;
        $('.mmK2').each(function(i, v) {
            var value = parseFloat(v.value);
            var p_value = Number((value * precision).toFixed(0));
            if ($.isNumeric(p_value)) {
                totalMMK2 += p_value;
            }
        })
        totalMMK2 = totalMMK2 / precision;
        $('#totalMMK2').val(totalMMK2);

        var localTotalUSD2 = 0;
        $('.local_usd2').each(function(i, v) {
            var value = parseFloat(v.value);
            var p_value = Number((value * precision).toFixed(0));
            if ($.isNumeric(p_value)) {
                localTotalUSD2 += p_value;
            }
        })
        localTotalUSD2 = localTotalUSD2 / precision;
        $('#localtotalUSD2').val(localTotalUSD2);

        var totalUSDT2 = 0;
        $('.usdT2').each(function(i, v) {
            var value = v.value;
            var p_value = Number((value * precision).toFixed(0));
            if ($.isNumeric(p_value)) {
                totalUSDT2 += p_value;
            }
        })
        totalUSDT2 = totalUSDT2 / precision;
        $('#totalUSDT2').val(totalUSDT2);

        /**
         * When User Enter Value (Investment Capital)
         */
        $('.mmK2').on('input', function() {
            var totalMMK2 = 0;
            $('.mmK2').each(function() {
                var value = parseFloat($(this).val());
                var p_value = Number((value * precision).toFixed(0));
                if ($.isNumeric(p_value)) {
                    totalMMK2 += p_value;
                }
            })
            totalMMK2 = totalMMK2 / precision;
            $('#totalMMK2').val(totalMMK2);
        });

        $('.local_usd2').on('input', function() {
            var localTotalUSD2 = 0;
            $('.local_usd2').each(function(i, v) {
                var value = parseFloat(v.value);
                var p_value = Number((value * precision).toFixed(0));
                if ($.isNumeric(p_value)) {
                    localTotalUSD2 += p_value;
                }
            })
            localTotalUSD2 = localTotalUSD2 / precision;
            $('#localtotalUSD2').val(localTotalUSD2);
        });

        $('.usdT2').on('input', function() {
            var totalUSDT2 = 0;
            $('.usdT2').each(function() {
                var value = parseFloat($(this).val());
                var p_value = Number((value * precision).toFixed(0));
                if ($.isNumeric(value)) {
                    totalUSDT2 += p_value;
                }
            })
            totalUSDT2 = totalUSDT2 / precision;
            $('#totalUSDT2').val(totalUSDT2);
        })

        $('input[name="tranferCur"]').click(function() {
            var checkVal = $(this).val();
            if (checkVal == 1) {
                $('#transferDiv').removeClass('d-none');
            }
            if (checkVal == 0) {
                $('#transferDiv').addClass('d-none');
            }
        });

        $('input[name="revised_iplan"]').change(function() {
            if ($('#revised_yes').is(':checked')) {
                $('.revised_attach').removeClass('d-none');
            }else{
                $('.revised_attach').addClass('d-none');
            }
        }).trigger('change');

        $('#investment_plan_del').on('click', function(){
            let profile_id = $(this).val();
            $.ajax({
                method: 'DELETE',
                url: 'invest_plan_del/' + profile_id,
                success: function (res){
                    $('#remove_alert_div').removeAttr('hidden');
                    $('#del_msg').html(res.message);
                    $('#investment_plan_del').attr('hidden', true);
                    $('#invest_approved_att').find('a').attr('hidden', true);
                },
                error: function(error){
                    console.log(error);
                }
            });
        });

        function delete_capital_att(id, attach, ele) {
            $.ajax({
                method: 'DELETE',
                url: 'capital_attach_del/',
                data: { profile_id: id, tag_name: attach },
                success: function (res) {
                    $('#del_capital_msg').html(res.message);
                    var capitalAlertModal = new bootstrap.Modal(document.getElementById('capitalAlertModal'));
                    capitalAlertModal.show();
                    $(`#${ele}`).attr('hidden', true);
                    $(`#${attach}`).find('a').attr('hidden', true);
                },
                error: function (error) {
                    console.log(error);
                }
            });
        }

    </script>
@endpush
