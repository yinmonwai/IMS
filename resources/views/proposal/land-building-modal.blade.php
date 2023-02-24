<div id="building_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">အဆောက်အအုံများ၏
                        အချက်အလက်များ</span><span class="en">Building Information </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <input type="hidden" name="buildingId" id="buildingId">
            <div class="modal-body row">
                <div id="errorBuilding">
                </div>
                <div class="col-6 form-group">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">အဆောက်အဦးအရေအတွက်</span><span class="en">Building
                                Quantity</span></label>
                        <input type="number" min="1" step="any" class="form-control buildingInfoQty">
                    </fieldset>
                </div>
                <div class="col-6 form-group">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">အတိုင်းအတာ(အလွှာ)</span><span class="en">Dimensions
                                (layers)</span></label>
                        <input type="number" min="0" class="form-control buildingInfoFloor">
                    </fieldset>
                </div>
                <div class="col-6 form-group mt-3">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">တိုင်းတာပုံယူနစ်</span><span class="en">Unit</span></label>
                        <select class="form-control form-select buildingUnit">
                            <option data-lang_en="Square Feet" data-lang_mm="စတုရန်းပေ" value="feet">Square Feet</option>
                                <option data-lang_en="Square Meter" data-lang_mm="စတုရန်းမီတာ" value="meter">Square Meter</option>
                        </select>
                    </fieldset>
                </div>
                <div class="col-6 form-group mt-3">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ဧရိယာ</span><span class="en">Area</span></label>
                        <input step="any" class="form-control buildingArea">
                    </fieldset>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success addBuildingInfo">Save Changes</button>
            </div>
        </div>
    </div>
</div>
