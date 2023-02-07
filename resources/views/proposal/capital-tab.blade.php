<div id="capital" class="tabcontent">
    <div class="container mb-5">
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
                            </span><span class="en">Foreign Capital Amount (In Million)</span>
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
                            </span><span class="en">Local Capital Amount (In Million)</span>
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
                <h6> <b> <span class="mm">မတည်ငွေရင်းထည့်ဝင်မှုအသေးစိတ်ဇယားများ </span> <span class="en">Detail
                            list of Capital to be contributed (Cash) </span>
                    </b>
                </h6>
                <table class="table-bordered mt-3 table text-center">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 20%">

                            </th>
                            <th rowspan="1" colspan="1" style="width: 40%">
                                <span class="mm">ပြည်တွင်း ထည့်ဝင်မှု</span> <span class="en">Local
                                    Capital </span>
                            </th>
                            <th rowspan="1" colspan="1" style="width: 40%">
                                <span class="mm">ပြည်ပ ထည့်ဝင်မှု</span> <span class="en">Foreign
                                    Capital</span>
                            </th>

                        </tr>
                        <tr>
                            <th colspan="1">
                                <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span class="en">Amount (In
                                    Millions)</span>
                            </th>
                            <th colspan="1">
                                <span class="mm">ပမာဏ (သန်းပေါင်း)</span> <span class="en">Amount (In
                                    Millions)</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> <span class="mm">ငွေသား </span> <span class="en">Cash</span>
                            </td>
                            <td class="d-flex">
                                <input name="cashLocal" class="form-control mmK2" step="any" min="0"
                                    value="{{ $profile->capital->cashLocal }}"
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
                                    <input name="cashForeign" class="form-control usdT2" step="any" min="0"
                                        id="cashForeign" value="{{ $profile->capital->cashForeign }}"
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
                            <td> <span class="mm">ချေးငွေ</span> <span class="en">Loan</span>
                            </td>
                            <td class="d-flex">
                                <input name="loanLocal" class="form-control mmK2" step="any" min="0"
                                    value="{{ $profile->capital->loanLocal }}"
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
                                    <input name="loanForeign" class="form-control usdT2" step="any"
                                        min="0" value="{{ $profile->capital->loanForeign }}"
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
                            <td> <span class="mm">စုစုပေါင်းတန်ဖိုး</span> <span class="en">Total
                                    Value</span>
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
                            class="en">Investment Amount as approved by MIC </span> </b> </h6>
                <table class="table-bordered mt-3 table text-center">
                    <thead>
                        <tr>
                            <th style="width: 50%">
                                <span class="mm">အမျိုးအစား</span> <span class="en">Categories</span>
                            </th>
                            <th style="width: 25%">
                                <span class="mm">မြန်မာကျပ်ငွေပမာဏ(ကျပ်သန်း) </span> <span class="en">Total
                                    Amount in Myanmar Kyat</span>
                            </th>
                            <th style="width: 25%">
                                <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ(ဒေါ်လာသန်း)</span> <span class="en">Total
                                    USD Amount</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="otherCapital">
                        <tr>
                            <td> <span class="mm">ငွေသား </span> <span class="en">Cash and
                                    Equivalents</span> </td>
                            <td><input class="form-control mmk" min="0" name="cashMMK"
                                    value="{{ $profile->capital->cashMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input class="form-control usd" min="0" name="cashUSD"
                                    value="{{ $profile->capital->cashUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span class="en">
                                    Machinery and Equipment</span></td>
                            <td><input class="form-control mmk" min="0" name="machineMMK"
                                    value="{{ $profile->capital->machineMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input class="form-control usd" min="0" name="machineUSD"
                                    value="{{ $profile->capital->machineUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="en"> Raw
                                    Materials</span></td>
                            <td><input class="form-control mmk" min="0" name="rawMMK"
                                    value="{{ $profile->capital->rawMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input class="form-control usd" min="0" name="rawUSD"
                                    value="{{ $profile->capital->rawUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                    class="en">Construction Materials</span> </td>
                            <td><input class="form-control mmk" min="0" name="constructionMMK"
                                    value="{{ $profile->capital->constructionMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input class="form-control usd" min="0" name="constructionUSD"
                                    value="{{ $profile->capital->constructionUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="en">Vehicles</span> </td>
                            <td><input class="form-control mmk" min="0" name="vehicleMMK"
                                    value="{{ $profile->capital->vehicleMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input class="form-control usd" min="0" name="vehicleUSD"
                                    value="{{ $profile->capital->vehicleUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr>
                            <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span>
                                <span class="en">Land and Building</span>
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
                                <span class="en">Furniture and Fixtures</span>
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
                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span class="en">Value of
                                    license, intellectual property,
                                    industrial design, trade make, patent, technical know-how and
                                    etc.</span>
                            </td>
                            <td><input class="form-control mmk" min="0" name="intellectualUSD"
                                    value="{{ $profile->capital->intellectualUSD }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                            <td><input class="form-control usd" min="0" name="intellectualMMK"
                                    value="{{ $profile->capital->intellectualMMK }}"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                        </tr>
                        <tr id="other_items">
                            <td>
                                <span class="mm">အခြား</span> <span class="en">Other
                                    items</span>
                                <button type="button"
                                    class="btn btn-sm btn-success ms-3 {{ $profile->status == 2 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#other_item_modal"><i
                                        class="fa fa-plus-circle"></i>
                                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></button>
                            </td>
                            <td colspan="2">

                            </td>
                        </tr>
                        @if ($profile->other_capital != null)
                            @foreach ($profile->other_capital as $result)
                                <tr class="othercapitaltb">
                                    <td>{{ $result->description }} </td>
                                    <td><input class="form-control mmk" min="0"
                                            value="{{ $result->otherMMK }}"
                                            name="otherCapitalMMK{{ $result->id }}"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                                    <td class="d-flex"><input class="form-control usd" min="0"
                                            value="{{ $result->otherUSD }}"
                                            name="otherCapitalUSD{{ $result->id }}"
                                            {{ $profile->status == 2 ? 'disabled' : '' }}>
                                        <button type="button" onclick="othercapitaldeletebtn({{ $result->id }})"
                                            class="ms-2 btn btn-sm btn-danger {{ $profile->status == 2 ? 'd-none' : '' }}"><i
                                                class="mt-1 far fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        <tr>
                            <td> <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                                <span class="en">Total Value</span>
                            </td>
                            <td><input class="form-control totalMMK" min="0" name="totalMMK" disabled></td>
                            <td><input class="form-control totalUSD" min="0" name="totalUSD" disabled></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @push('modal')
            <div id="other_item_modal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-green text-white">
                            <h5 class="modal-title"><span class="mm">အခြားပစ္စည်း
                                </span><span class="en">Other item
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
                                            </span><span class="en">Item name</span>
                                        </label>
                                        <input id="other_item_dscp" class="form-control mt-2" required>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <fieldset class="form-group">
                                        <label><span class="mm">မြန်မာကျပ်ငွေ(သန်း)
                                            </span><span class="en">Myanmar Kyats(In Million)</span>
                                        </label>
                                        <input type="number" min="0" id="other_item_mmk"
                                            class="form-control mt-2" required>
                                    </fieldset>
                                </div>
                                <div class="col-6">
                                    <fieldset class="form-group">
                                        <label><span class="mm">အမေရိကန်ဒေါ်လာ(သန်း)
                                            </span><span class="en">Total USD(In Million)</span>
                                        </label>
                                        <input type="number" min="0" id="other_item_usd"
                                            class="form-control mt-2" required>
                                    </fieldset>
                                </div>
                            </div>
                        </form>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                </span><span class="en">Loan Information<span class="text-danger">(*Must fill if
                        you get loan)</span>
                </span>
                <br>
                <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}" data-bs-toggle="modal"
                    data-bs-target="#loan_info"><i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></a>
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
                                            <span class="mm">ချေးငွေပမာဏ</span> <span class="en">Loan
                                                Amount</span>
                                        </th>
                                        <th>
                                            <span class="mm">အတိုးနှုန်း</span> <span class="en">Interest Rate
                                                per annum</span>
                                        </th>
                                        <th>
                                            <span class="mm">ငွေကြေး</span><span class="en">currency</span>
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
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></a>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table-bordered table text-center">
                                <thead>
                                    <tr>
                                        <th>
                                            <span class="mm">အကြောင်းအရာ</span><span
                                                class="en">Information</span>
                                        </th>
                                        <th>
                                            <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ
                                                (မှ)
                                            </span><span class="en">Foreign capital to be
                                                brought(From)</span>
                                        </th>
                                        <th>
                                            <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ
                                                (ထိ)
                                            </span><span class="en">Foreign capital to be
                                                brought(To)</span>
                                        </th>
                                        <th>
                                            <span
                                                    class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်သက်တမ်း
                                                </span>
                                                <span class="en">Foreign capital to be brought
                                                    period</span>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="row">
        <div class="col-md-12 mt-3">
            <b><span class="mm">ပေးပို့သူအချက်အလက်
                </span><span class="en"> Transfer Information
                </span></b>
            <br>
            <a class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} mt-2"
                data-bs-toggle="modal" data-bs-target="#transfer_info"><i
                    class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span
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
                <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
            </button>
            <table class="table-bordered table text-center">
                <thead>
                    <tr>
                        <th><span class="en">Budget Year</span><span class="mm">အမြတ်ငွေရရှိခဲ့သည့်
                                ဘဏ္ဍာနှစ်</span></th>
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
                        <th><span class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
                    </tr>
                </thead>
                <tbody id="reinvestTbody">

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
            <button type="button" class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                data-bs-toggle="modal" data-bs-target="#transferModal">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
            </button>
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th><span class="mm">လွှဲပြောင်းခဲ့သည့် ဘဏ္ဍာနှစ်</span><span class="en">Fiscal year transferred</span></th>
                        <th><span class="mm">လွှဲပြောင်းခဲ့သည့် ပမာဏ</span><span class="en">Amount transferred</span></th>
                        <th><span class="mm">ငွေအမျိုးအစား</span><span class="en">Currency type</span></th>
                        <th><span class="mm">လွှဲပြောင်းလက်ခံသူ အမည်</span><span class="en">Name of transferee</span></th>
                        <th><span class="mm">လွှဲပြောင်းလက်ခံသည့် နိုင်ငံ</span><span class="en">Transfer receiving country</span></th>
                        <th><span class="mm">လုပ်ဆောင်ချက်</span><span class="en">Action</span></th>
                    </tr>
                </thead>
                <tbody id="tranferBody">

                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <script>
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
                $('#otherItemError').html('<ul class="alert alert-danger alert-dismissible"></ul>');
                $('#otherItemError ul').append(
                    '<li>Item name is required.</li> <li>Myanmar kyat is required.</li><li>USD is required.</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" ></button>'
                );
            } else if (itemName == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger alert-dismissible"></ul>');
                $('#otherItemError ul').append(
                    '<li>Item name is required.</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                );
            } else if (usd == '' && mmk == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger alert-dismissible"></ul>');
                $('#otherItemError ul').append(
                    '<li>USD is required.</li><li>Myanmar kyat is required.</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                );
            } else {
                $('#otherItemError').html('');
                $('#other_item_modal').modal('hide');
                $('#other_items').after(
                    `<tr id='dynamic-attach-input-${i}'>
                    <td><input class="form-control text-center" name="otherDescription[]"  value="${document.getElementById('other_item_dscp').value}"> </td>
                    <td><input class="form-control mmk" value="${document.getElementById('other_item_mmk').value}" min="0" value="33" name="otherMMK[]" ></td>
                    <td class="d-flex">
                        <input class="form-control usd" value="${document.getElementById('other_item_usd').value}" min="0" value="22" name="otherUSD[]">
                        <button type='button' onclick="deleteDyanmicAttach2('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger"><i class="far fa-trash-alt"></i></button>
                    </td>
                </tr>`);

                i++;
            }
            calcTotalMMK()
            calcTotalUSD()
        }

        $(document).on('input', '.mmk', calcTotalMMK)
        $(document).on('input', '.usd', calcTotalUSD)

        function calcTotalUSD() {
            var totalUSD = 0;
            $('.usd').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalUSD += parseFloat(value);
                }
            })
            $('.totalUSD').val(totalUSD);
        }

        function calcTotalMMK() {
            var totalMMK = 0;
            $('.mmk').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalMMK += parseFloat(value);
                }
            })
            $('.totalMMK').val(totalMMK);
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
        function othercapitaldeletebtn(capitalId) {
            if (confirm("Are you sure you want to delete this?") == true) {
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                });
                $.ajax({
                    type: "delete",
                    url: route('otherCapitalDelete', {
                        capitalId
                    }),
                    success: function(response) {
                        alert(response.message);
                        getothercapital();
                    },
                    error: function(response) {
                        console.log(response);
                    },
                });
            }
        }

        function getothercapital() {
            $.ajax({
                url: route('fetchothercapital'),
                type: "GET",
                dataType: "json",
                success: function(response) {
                    $(".othercapitaltb").remove();
                    let profileStatus = response.profile.status;
                    let otherdata = '';
                    $.each(response.otherCapital, function(key, item) {
                        let othercapitaldata =
                            `<tr class="othercapitaltb">
                        <td><input class="form-control text-center" name="otherDescription[]"  value="${item.description}"> </td>
                        <td><input class="form-control mmk" value="${item.otherMMK}" min="0" name="otherMMK[]" ></td>
                        <td class="d-flex">
                            <input class="form-control usd" value="${item.otherUSD}" min="0" name="otherUSD[]">
                            <button type='button' onclick="othercapitaldeletebtn(${item.id})" class="ms-2 btn btn-sm btn-danger"><i class="far fa-trash-alt"></i></button>
                        </td>
                    </tr>`
                        otherdata += othercapitaldata;
                    });
                    $('#other_items').after(otherdata);
                    calcTotalMMK()
                    calcTotalUSD()
                },
                error: function(response) {
                    console.log(response);
                },
            });
        }
    </script>
@endpush
