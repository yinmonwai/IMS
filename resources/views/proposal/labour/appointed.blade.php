<div id="emp_list" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h4 id="exampleModalLabel" class="modal-title">
                    <i class="fa fa-user-o" aria-hidden="true"></i><span class="mm">ဝန်ထမ်းအချက်အလက်</span><span
                        class="en"> Employee Information </span>

                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div id="error"></div>
                <div class="row">
                <div class="form-group col-md-12">
                    <div class="col-md-12">
                        <label class="modallabel required">
                            <span class="en">Positions</span> <span class="mm">ရာထူး </span>
                        </label>
                        <input type="hidden" name="id" />
                        <select id="employeeposition" class="form-control position" name="position">
                            <option value="">---select---</option>
                            @foreach ($position as $result)
                                <option value="{{ $result->id }}">{{ $result->PositionName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12 mt-3">
                        <b><span class="mm">မြန်မာနိုင်ငံသား</span><span class="en">Myanmar
                                citizens</span></b>
                    </div>
                </div>

                <div class="form-group col-md-3 mt-1">
                    <label class="modallabel"><span class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                        <span class="en">MIC Approved Quantity</span> </label>
                    <input type="number" placeholder="0" class="form-control mmQty" name="mmQty" min="0">
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">တိုးမြှင့်အရေအတွက်
                            </span>
                            <span class="en">Increased Employees </span></label>

                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number" placeholder="0" class="form-control mmIncList" name="mmIncreaseList"
                                min="0">
                        </div>

                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">လစာနှုန်း
                                ထား (MMK) </span>
                            <span class="en">Rate of Salary (MMK)</span></label>

                        <div class="col-md-3 mt-1" style="padding-right:0;padding-left:0;">
                            <select class="form-control mmCurrency" name="mmCurrency" disabled>
                                <option value="2" selected>MMK</option>
                            </select>
                        </div>
                        <div class="col-md-9 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number" placeholder="0" class="form-control mmAmount" name="mmAmount"
                                min="0">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">ခန့်ထားပြီး
                            </span>
                            <span class="en">Appointed Employees </span></label>

                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number" placeholder="0" class="form-control mmPermitList" name="mmPermitList"
                                min="0">
                        </div>

                    </div>
                </div>
                <div class="form-group mt-3">
                    <div class="col-md-12">
                        <b>
                            <span class="mm">နိုင်ငံခြားသား</span><span class="en">Foreigner</span>
                        </b>
                    </div>
                </div>
                <div class="form-group col-md-3 mt-1">
                    <label class="modallabel"><span class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                        <span class="en">MIC Approved Quantity </span> </label>
                    <input type="number" placeholder="0" class="form-control forQty" name="forQty" min="0">
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12" style="padding:0px;"><span
                                class="mm">တိုးမြှင့်အရေအတွက်
                            </span>
                            <span class="en">Increased Employees </span></label>

                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number" placeholder="0" class="form-control forIncList"
                                name="forIncreaseList" min="0">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 form-group mt-1">
                    <div class="row">
                        <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">လစာနှုန်း
                                ထား (USD) </span>
                            <span class="en">Rate of Salary (USD)</span> </label>

                        <div class="col-md-3" style="padding-right:0;padding-left:0;">
                            <select class="form-control forCurrency" name="forCurrency" disabled>
                                <option value="1" selected>USD</option>
                            </select>
                        </div>
                        <div class="col-md-9" style="padding-left:3px;padding-right:0px;">
                            <input type="number" placeholder="0" class="form-control forAmount" name="forAmount"
                                min="0">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">ခန့်ထားပြီး
                            </span>
                            <span class="en">Appointed Employees </span></label>
                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number" placeholder="0" class="form-control forPermitList"
                                name="forPermitList" min="0">
                        </div>

                    </div>
                </div>
            </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary addProposalEmp">Save Changes</button>
            </div>
        </form>
    </div>
</div>
