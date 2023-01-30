{{-- copied from comment --}}
<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="LandModal" tabindex="-1" role="dialog"
    aria-labelledby="LandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 class="modal-title-machine" id="exampleModalLabel">
                    <i class="fa fa-user-o" aria-hidden="true"></i>
                    <span class="mm">မြေဧရိယာနှင့်မြေငှားသက်တမ်းကာလ</span>
                    <span class="eng">Land rights authorization period and Land
                        Area</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row container">
                <ul id="errorLandRightAndArea">
                </ul>
                <div class="row mt-3">
                    <h5><span class="mm">မြေငှားသက်တမ်းကာလ</span><span class="eng">Land rights authorization
                            period</span>
                    </h5>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                </span><span class="eng">Land rights authorization
                                    period Start Date </span></label>
                            <input type="date" class="form-control mt-2" name="landRentFrom" id="landRentFrom"
                                onchange="calculateLandLeasePeriod()">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                </span><span class="eng">Land rights authorization
                                    period End Date</span></label>
                            <input type="date" class="form-control mt-2" name="landRentTo" id="landRentTo" readonly>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">နှစ်
                                </span><span class="eng">Land rights authorization
                                    period</span></label>
                            <input class="form-control mt-2" name="leasePeriod_year" id="leasePeriod_year"
                                onchange="calculateLandLeasePeriod()">
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">လ
                                </span><span class="eng">Land rights authorization
                                    period</span></label>
                            <input class="form-control mt-2" name="leasePeriod_month" id="leasePeriod_month"
                                onchange="calculateLandLeasePeriod()">
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">ရက်
                                </span><span class="eng">Land rights authorization
                                    period</span></label>
                            <input class="form-control mt-2" name="leasePeriod_date" id="leasePeriod_date"
                                onchange="calculateLandLeasePeriod()">
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <h5><span class="mm">တည်နေရာ</span><span class="eng">Land/Building Location</span></h5>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ပြည်နယ်/
                                    တိုင်းဒေသကြီး</span><span class="eng">Region/State</span></label>
                            <select name="landRegion" class="form-control abc" id="regionLandSelect" data-val="1">
                                <option disabled selected value>Select Region/State</option>
                                @foreach ($region as $result)
                                    <option value="{{ $result->id }}">
                                        {{ $result->RegionName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ခရိုင် </span><span class="eng">District </span></label>
                            <select name="landDistrict" class="form-control" id="districtLandSelect">
                                <option disabled selected value>Select District</option>
                                @foreach ($district as $result)
                                    <option value="{{ $result->id }}">{{ $result->DistrictName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label><span class="mm">မြို့နယ်</span><span class="eng">Township</span></label>
                            <select name="landTownship" class="form-control" id="townshipLandSelect">
                                <option disabled selected value>Select Township</option> --}}
                                @foreach ($township as $result)
                                    <option value="{{ $result->id }}">{{ $result->TownshipName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3 ">
                        <fieldset class="form-group">
                            <label><span class="mm">ရပ်ကွက်
                                </span><span class="eng">Ward</span></label>
                            <input class="form-control mt-2" name="landWard" id="landWard">
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">လိပ်စာအသေးစိတ်</span><span class="eng"> Address in Detail
                                </span></label>
                            <b class="text-danger">*</b>
                            <br />
                            <textarea class="form-control" name="landAddress" id="landAddress"></textarea>
                        </fieldset>
                    </div>
                </div>
                <br>
                <h6 class="mt-3"><span class="mm ">တည်နေရာသည် သက်ဆိုင်ရာ
                        ဇုန်အတွင်း ရှိ၊ မရှိ ဖော်ပြပါ။</span><br>
                    <div class="form-check form-check-inline my-2">
                        <input class="form-check-input checkZone" type="radio" name="checkZone" id="zoneYes"
                            value="1">
                        <label class="form-check-label" for="zoneYes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline my-2">
                        <input class="form-check-input checkZone" type="radio" name="checkZone" id="zoneNo"
                            checked value="0">
                        <label class="form-check-label" for="zoneNo">No</label>
                    </div>
                    <div class="row mt-1 d-none" id="zoneDiv">
                        <div class="col-6 mt-2 ">
                            <fieldset class="form-group">
                                <label><span class="mm">ပြည်နယ်/
                                        တိုင်းဒေသကြီး</span><span class="eng">Region/State</span></label>
                                <select name="businessRegion" class="form-control mt-2 businessRegion">
                                    <option value="">Select</option>
                                    @foreach ($region as $result)
                                        <option value="{{ $result->id }}">
                                            {{ $result->RegionName }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-2 BZone">
                            <fieldset class="form-group">
                                <label><span class="mm">စီးပွားရေး
                                        ဇုန်</span><span class="eng">Zoning
                                        Area</span></label>
                                <select name="businessZone" class="form-control mt-2 businessZone" disabled
                                    id="businessZone">

                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <br>
                    <div class="row mt-3">
                        <h5><span class="mm"> မြေဧရိယာ</span><span class="eng">Land Area</span></h5>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span
                                        class="eng"> Land Area(In Acres)
                                    </span></label> <b class="text-danger">*</b>
                                <input class="form-control mt-2" name="landArea" id="landArea">
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">မြေအမျိုးအစား</span><span class="eng"> Type of Land
                                    </span></label>
                                <b class="text-danger">*</b>
                                <input id="landType" type="text" class="form-control mt-2" name="landType">
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-5">
                            <fieldset class="form-group">
                                <label><span class="mm">မြေငှားရမ်းခနှုန်းထား</span><span class="eng">
                                        Land/Building Lease Rate (Per
                                        Year)</span></label> <b class="text-danger">*</b>
                                <input class="form-control mt-2" name="landLeasePriceYear" id="landLeasePriceYear">
                            </fieldset>
                        </div>
                        <div class="col-2">
                            <label></label>
                            <select class="form-select mt-2" name="paymentType" id="paymentType">
                                <option value="1">Per Year</option>
                                <option value="2">Per Month</option>
                            </select>
                        </div>
                        <div class="col-2">
                            <label></label>
                            <select class="form-control form-select mt-2" id="currency">
                                @foreach ($currencies as $val)
                                    <option value="{{ $val->id }}">
                                        {{ $val->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success addlandRightAndArea">Save</button>
                <button type="button" class="btn btn-success landRightAndAreaUpdate d-none">Update</button>
            </div>
        </div>
    </div>
</div>
