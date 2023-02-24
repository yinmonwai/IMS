<div id="LandRentModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="LandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 id="exampleModalLabel" class="modal-title">
                    <i class="fa fa-user-o" aria-hidden="true"></i>
                    <span class="mm">မြေငှားသက်တမ်းကာလ</span>
                    <span class="en">Land rent period</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="errorLandRent">
                </div>
                <div class="row">
                    <div class="col-12">
                        <h5>
                            <span class="mm">မြေငှားသက်တမ်းကာလ</span>
                            <span class="en">Land rights period</span>
                        </h5>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြေငှားသက်တမ်းကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                </span><span class="en">Information of Land rights
                                    period</span>
                            </label>
                            <select id="landRentInformation" class="form-control" name="landRentInformation">
                                <option value="">Select</option>
                                <option class="en" value="0">As Per
                                    Proposal</option>
                                <option class="mm" value="0">မူလ</option>
                                <option class="en" value="1">First Time
                                    Extenstion</option>
                                <option class="mm" value="1">ပထမအကြိမ်
                                </option>
                                <option class="en" value="2">Second Times
                                    Extenstion</option>
                                <option class="mm" value="2">ဒုတိယအကြိမ်
                                </option>
                                <option class="en" value="3">Another
                                    Extension</option>
                                <option class="mm" value="3">ထပ်တိုး
                                </option>
                            </select>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                </span><span class="en">Land rent period Start
                                    Date </span></label>
                            <input id="landRentFrom" type="date" oninput="calculateLandLeasePeriod()" class="form-control mt-2" name="landRentFrom">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                </span><span class="en">Land rent period End
                                    Date</span></label>
                            <input disabled id="landRentTo" type="date" class="form-control mt-2" name="landRentTo" readonly>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">နှစ်
                                </span><span class="en">Year</span></label>
                            <input id="leasePeriod_year" type="number" min="0" class="form-control mt-2"
                                name="leasePeriod_year" oninput="calculateLandLeasePeriod()">
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">လ
                                </span><span class="en">Month</span></label>
                            <input id="leasePeriod_month" type="number" min="0" class="form-control mt-2"
                                name="leasePeriod_month" oninput="calculateLandLeasePeriod()">
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">ရက်
                                </span><span class="en">Day</span></label>
                            <input id="leasePeriod_date" type="number" min="0" class="form-control mt-2"
                                name="leasePeriod_date" oninput="calculateLandLeasePeriod()">
                            <input id="land_rent_land_id" type="hidden" name="land_rent_land_id" class="land_id"
                                value="">
                        </fieldset>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success addlandRent"
                    onclick="calculateLandLeasePeriod()">Save</button>
                <button type="button" class="btn btn-success landRightAndAreaUpdate d-none">Update</button>
            </div>
        </div>
    </div>
</div>
