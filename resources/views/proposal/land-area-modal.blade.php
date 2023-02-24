<form id="LandAreaModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="LandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 id="exampleModalLabel" class="modal-title-machine">
                    <i class="fa fa-user-o" aria-hidden="true"></i>
                    <span class="mm">မြေဧရိယာ</span>
                    <span class="en">Land Aera</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="errorLandArea">

                </div>
                <div class="row">
                    <h5><span class="mm">မြေဧရိယာ</span><span class="en">Land Area</span></h5>
                </div>
                <input type="hidden" name="landAreaId" id="landAreaId">
                <div class="row mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြေငှားသက်တမ်းကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                </span><span class="en">Information of Land rights
                                    period</span>
                            </label>
                            <select id="landAeraInformation" class="form-control" name="landAreaInformation">
                                <option value="">Select</option>
                                <option data-lang_en="As Per Proposal" data-lang_mm="မူလ" value="0">As Per
                                    Proposal</option>
                                <option data-lang_en="First Time
                                Extenstion" data-lang_mm="ပထမအကြိမ်" value="1">First Time
                                    Extenstion</option>
                                <option data-lang_mm="ဒုတိယအကြိမ်" data-lang_en="Second Times
                                Extenstion" value="2">Second Times
                                    Extenstion</option>
                                <option data-lang_mm="ထပ်တိုး" data-lang_en="Another
                                Extension" value="3">Another
                                    Extension</option>
                            </select>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span class="en">
                                    Land Area(In Acres)
                                </span></label>
                            <input id="landArea" class="form-control mt-2" name="landArea">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြေအမျိုးအစား</span><span class="en"> Type
                                    of
                                    Land
                                </span></label>
                            <input id="landType" type="text" class="form-control mt-2" name="landType">
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြေငှားရမ်းခနှုန်းထား</span><span class="en">
                                    Land/Building Lease Rate (Per
                                    Year)</span></label>
                            <input id="landLeasePrice" type="number" min="0" class="form-control mt-2"
                                name="landLeasePrice">
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <label class="required"><span class="mm">မြေငှားရမ်းခပေးချေမှု</span><span class="en">
                                Payment
                                Type</span></label>
                        <select id="paymentType" class="form-select mt-2" name="paymentType">
                            <option data-lang_en="Per Year" data-lang_mm="နှစ်စဉ်" value="1">Per Year</option>
                            <option data-lang_en="Per Month" data-lang_mm="လစဉ်" value="2">Per Month</option>
                        </select>
                    </div>
                    <div class="col-3">
                        <label class="required"><span class="mm">ငွေကြေး</span><span class="en">
                                Currency</span></label>
                        <select id="currency_id" class="form-control form-select mt-2">
                            @foreach ($currencies as $val)
                                <option value="{{ $val->id }}">
                                    {{ $val->type }}</option>
                            @endforeach
                        </select>
                        <input id="land_area_land_id" type="hidden" name="land_area_land_id" class="land_id"
                            value="">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success addLandArea">Save</button>
                <button type="button" class="btn btn-success addLandAreaUpdate d-none">Update</button>
            </div>
        </div>
    </div>
</form>
