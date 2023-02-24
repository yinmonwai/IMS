<div id="foreignCapital_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">
                        နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</span>
                    <span class="en">Period for foreign capital to be brought Information</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addForeignCapitalBrought" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="errors"></div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="required"><span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                </span><span class="en">Information of foreign capital to be brought </span>
                            </label>
                            <input type="hidden" id="foreignCapitalId" name="foreignCapitalId">
                            <select class="form-control mt-2" id="foreigncapitalselect" name="foreignCapitalType">
                                <option value="">Select</option>
                                <option data-lang_mm="မူလ" data-lang_en="As Per Proposal" value="0">As Per Proposal</option>
                                <option data-lang_mm="ထပ်တိုး" data-lang_en="Another Extension" value="1">Another Extension</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (မှ)
                                    </span><span class="en">Foreign capital to be brought(From)</span>
                                </label>
                                <input id="capitalFrom" type="date" class="form-control mt-2" oninput="calculate()"
                                    name="capitalFrom" value="{{ $profile->capital->CapitalBroughtDateFrom }}">
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (ထိ)
                                    </span><span class="en">Foreign capital to be brought(To)</span>
                                </label>
                                <input id="capitalTo" type="date" class="form-control mt-2" name="capitalTo"
                                    value="{{ $profile->capital->CapitalBroughtDateTo }}" disabled>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">နှစ်
                                    </span><span class="en">Year</span>
                                </label>
                                <input id="year" type="number" class="form-control mt-2" oninput="calculate()"
                                    name="capitalYear" value="{{ $profile->capital->capital_brought_year }}">
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">လ
                                    </span><span class="en">Month</span>
                                </label>
                                <input id="month" class="form-control mt-2" oninput="calculate()" type="number"
                                    name="capitalMonth" value="{{ $profile->capital->capital_brought_month}}">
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
