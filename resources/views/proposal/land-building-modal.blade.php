<div id="building_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">အဆောက်အအုံများ၏
                        အချက်အလက်များ</span><span class="eng">Building Information </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row">
                <div id="errorBuilding">
                </div>
                <div class="col-6 form-group">
                    <fieldset class="form-group">
                        <label><span class="mm">အဆောက်အဦးအရေအတွက်</span><span class="eng">Building
                                Quantity</span></label>
                        <input type="number" min="1" step="any" class="form-control buildingInfoQty">
                    </fieldset>
                </div>
                <div class="col-6 form-group">
                    <fieldset class="form-group">
                        <label><span class="mm">အတိုင်းအတာ(အလွှာ)</span><span class="eng">Dimensions
                                (layers)</span></label>
                        <input type="number" min="0" class="form-control buildingInfoFloor">
                    </fieldset>
                </div>
                <div class="col-6 form-group mt-3">
                    <fieldset class="form-group">
                        <label><span class="mm">တိုင်းတာပုံယူနစ်</span><span class="eng">Unit</span></label>
                        <select class="form-control form-select buildingUnit">
                            <option value="feet">စတုရန်းပေ</option>
                            <option value="meter">စတုရန်းမီတာ</option>
                        </select>
                    </fieldset>
                </div>
                <div class="col-6 form-group mt-3">
                    <fieldset class="form-group">
                        <label><span class="mm">ဧရိယာ</span><span class="eng">Area</span></label>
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
