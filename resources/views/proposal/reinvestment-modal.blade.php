<form id="ReinvestModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="ReinvestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="errorReinvest">

                </div>
                <input type="hidden" name="reinvestId" id="reinvestId">
                <div class="row">
                    <div class="col-6">
                        <label class="required"><span class="en">Budget Year</span><span class="mm">အမြတ်ငွေရရှိခဲ့သည့်
                                ဘဏ္ဍာနှစ်</span></label>
                        <input name="budgetYear" class="form-control budgetYear mt-1" placeholder="2018-2019">
                    </div>
                    <div class="col-6">
                        <label class="required"><span class="en">Reinvestment Budget Year</span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် ဘဏ္ဍာနှစ်</span></label>
                        <input name="reinvestYear" class="form-control reinvestYear mt-1" placeholder="2019-2020">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <label class="required"><span class="en">Reinvestment Period(From)</span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့်ဘဏ္ဍာနှစ်(မှ)</span></label>
                        <input type="month" name="fromDate" class="form-control fromDate mt-1">
                    </div>
                    <div class="col-6">
                        <label class="required"><span class="en">Reinvestment Period(To)</span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့်ဘဏ္ဍာနှစ်(အထိ)</span></label>
                        <input type="month" name="toDate" class="form-control toDate mt-1">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <label class="required"><span class="en">Reinvestment Profit</span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့သည့် အမြတ်ငွေ</span></label>
                        <input step="0.001" type="number" name="profit" class="form-control profit mt-1" step="any">
                    </div>
                    <div class="col-2">
                        <label class="required"><span class="en">Currency</span><span
                            class="mm">ငွေကြေး</span></label>
                        <select id="reinvest_currency" class="form-control form-select mt-1">
                            @foreach ($currencies as $val)
                                <option value="{{ $val->id }}">{{ $val->type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="text-danger mb-2">
                        <span class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့ခြင်းမှဝင်ငွေခွန်ကင်းလွတ်ခွင့်(သို့မဟုတ်) သက်သာခွင့်ခံစားခဲ့ခြင်းရှိပါသလား။</span>
                        <span class="en">Have you ever got a benefit of an income tax exemption (or) income relief from the reinvestment?</span>
                    </label><br>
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
                <div class="row mt-3 taxExemptDiv" id="taxExemptDiv" style="display: none">
                    <div class="col-4">
                        <label class="required"><span class="en">Approved budget year</span><span class="mm">ခွင့်ပြုခဲ့သည့်
                                ဘဏ္ဍာနှစ်</span></label>
                        <input name="approvedYear" class="form-control approvedYear mt-1" placeholder="2018-2019">
                    </div>
                    <div class="col-4">
                        <label class="required"><span class="en">Approved Budget year(From)</span><span
                                class="mm">ခွင့်ပြုခဲ့သည့်ဘဏ္ဍာနှစ်(မှ)</span></label>
                        <input type="month" name="approvedYearFrom" class="form-control approvedYearFrom mt-1">
                    </div>
                    <div class="col-4">
                        <label class="required"><span class="en">Approved Budget year(To)</span><span
                                class="mm">ခွင့်ပြုခဲ့သည့်ဘဏ္ဍာနှစ်(အထိ)</span></label>
                        <input type="month" name="approvedYearTo" class="form-control approvedYearTo mt-1">
                    </div>
                    <div class="col-4 mt-3">
                        <label class="required"><span class="en">Tax-incentive budget year</span><span
                                class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်</span></label>
                        <input name="taxIncentiveYear" class="form-control taxIncentiveYear mt-1"
                            placeholder="2018-2019">
                    </div>
                    <div class="col-4 mt-2">
                        <label class="required"><span class="en">Tax-incentive year(From)</span><span
                                class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်(မှ)</span></label>
                        <input type="month" name="taxYearFrom" class="form-control taxYearFrom mt-2">
                    </div>
                    <div class="col-4 mt-2">
                        <label class="required"><span class="en">Tax-incentive year(To)</span><span
                                class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့် ဘဏ္ဍာနှစ်(အထိ)</span></label>
                        <input type="month" name="taxYearTo" class="form-control taxYearTo mt-2">
                    </div>
                    <div class="col-6 mt-2">
                        <label class="required"><span class="en">Reinvestment Profit</span><span
                                class="mm">ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ရရှိခဲ့သည့်အမြတ်ငွေ</span></label>
                        <input step="0.001" type="number" name="taxIncentiveProfit" class="form-control taxIncentiveProfit mt-1"
                            step="any">
                    </div>
                    <div class="col-2 mt-2">
                        <label class="required"><span class="en">Currency</span><span
                            class="mm">ငွေကြေး</span></label>
                        <select class="form-control mt-1 form-select" id="taxCurrency">
                            @foreach ($currencies as $val)
                                <option value="{{ $val->id }}">{{ $val->type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button id="reinvestSave" type="button" class="btn btn-success">Save</button>
            </div>
        </div>
    </div>
</form>
