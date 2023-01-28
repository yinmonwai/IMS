<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="emp_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h4 class="modal-title" id="exampleModalLabel">
                    <i class="fa fa-user-o" aria-hidden="true"></i><span class="mm">ဝန်ထမ်းအချက်အလက်</span><span
                        class="eng"> Employee Information </span>

                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row container">
                <div>
                    <ul id="error">

                    </ul>

                </div>
                <div class="form-group col-md-12">
                    <div class="col-md-12">
                        <label class="modallabel">
                            <span class="eng">Employee Type</span> <span class="mm">ဝန်ထမ်းအမျိုးအစား </span>
                        </label>
                        <select class="form-control  position" name="position">
                            <option value="">---select---</option>
                            @foreach ($position as $result)
                                <option value="{{ $result->id }}">{{ $result->PositionName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12 mt-3">
                        <b><span class="mm">မြန်မာနိုင်ငံသား</span><span class="eng">Myanmar citizens</span></b>
                    </div>
                </div>

                <div class="form-group col-md-2 mt-1">
                    <label class="modallabel"><span class="mm">အရေအတွက် </span>
                        <span class="eng">Quantity</span> </label>
                    <input class="form-control mmQty" type="number" name="mmQty">

                </div>
                <div class="col-md-4 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">လစာနှုန်း ထား
                                (MMK) </span>
                            <span class="eng">Rate of Salary (MMK)</span></label>

                        <div class="col-md-3 mt-1" style="padding-right:0;padding-left:0;">
                            <select class="form-control mmCurrency" name="mmCurrency" disabled>
                                <option value="2">MMK</option>
                            </select>
                        </div>
                        <div class="col-md-9 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number " class="form-control mmAmount" name="mmAmount">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span
                                class="mm">ခန့်ထားသည့်လူအရေအတွက်
                            </span>
                            <span class="eng">Permitted List </span></label>

                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number " class="form-control mmPermitList" name="mmPermitList">
                        </div>

                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span
                                class="mm">တိုးခဲ့သည့်လူအရေအတွက် </span>
                            <span class="eng">Increase List </span></label>

                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number " class="form-control mmIncreaseList" name="mmIncreaseList">
                        </div>

                    </div>
                </div>


                <div class="form-group mt-3">
                    <div class="col-md-12">
                        <b>
                            <span class="mm">နိုင်ငံခြားသား</span><span class="eng">Foreigner</span>
                        </b>
                    </div>
                </div>
                <div class="form-group col-md-2 mt-1">
                    <label class="modallabel"><span class="mm">အရေအတွက် </span>
                        <span class="eng">Quantity</span> </label>
                    <input class="form-control forQty" type="number" name="forQty">

                </div>
                <div class="col-md-4 form-group mt-1">
                    <div class="row">
                        <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">လစာနှုန်း ထား
                                (USD) </span>
                            <span class="eng">Rate of Salary (USD)</span> </label>

                        <div class="col-md-3" style="padding-right:0;padding-left:0;">
                            <select class="form-control forCurrency" name="forCurrency" disabled>
                                <option value="1">USD</option>
                            </select>
                        </div>
                        <div class="col-md-9" style="padding-left:3px;padding-right:0px;">
                            <input class="form-control forAmount" type="number" name="forAmount">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span
                                class="mm">ခန့်ထားသည့်လူအရေအတွက် </span>
                            <span class="eng">Permitted List </span></label>

                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number " class="form-control forPermitList" name="forPermitList">
                        </div>

                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <div class="row">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span
                                class="mm">တိုးခဲ့သည့်လူအရေအတွက်</span>
                            <span class="eng">Increase List </span></label>

                        <div class="col-md-12 mt-1" style="padding-left:3px;padding-right:0px;">
                            <input type="number" class="form-control forIncreaseList" name="forIncreaseList">
                        </div>

                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary addProposalEmp">Save Changes</button>
            </div>
        </div>

    </div>
</div>
