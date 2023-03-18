<form id="landDiv" class="modal fade" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-fullscreen-lg-down">
        <div class="modal-content">
            <div class="modal-header bg-green text-white">
                <h5 class="modal-title title">New Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div id="landError">
                </div>
                <div class="row">
                    <h5><span class="mm">မြေပိုင်ရှင်</span><span class="en">Owner of
                            Land</span></h5>
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ပိုင်ရှင်အမျိုးအစား
                                </span><span class="en">Owner of Land</span></label>
                            <select id="landOwnerType" class="form-control landOwnerType mt-2" name="landOwnerType"
                                @if ($profile->status == 2) disabled @endif>
                                @foreach ($ownerTypes as $val)
                                    <option value="{{ $val->id }}">{{ $val->name }}
                                    </option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div>
                <div id="LandInd" class="row landIndividaul mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြေပိုင်ရှင်အမည်
                                </span><span class="en">Name of current administrator of
                                    land/building</span></label>
                            <input id="landIndName" class="form-control mt-2" name="landIndName">
                    </div>
                </div>
                <div class="row landCompany mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ကုမ္ပဏီအမည်
                                </span><span class="en">Company Name</span></label>
                            <input id="landComName" class="form-control mt-2" name="landComName">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                </span><span class="en">Company Registration No</span></label>
                            <input id="landComReg" class="form-control mt-2" name="landComReg">
                        </fieldset>
                    </div>
                </div>
                <div class="row landGov mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အစိုးရဌာနအမည်
                                </span><span class="en">Government Name</span></label>
                            <input id="landGovName" class="form-control mt-2" name="landGovName">
                        </fieldset>
                    </div>
                </div>
                <div class="row landContact mt-3">
                    <h6><span class="mm">မြေ/အဆောက်အအုံနှင့်စပ်လျဉ်း၍ ဆက်သွယ်ရမည့်
                            ပုဂ္ဂိုလ်</span><span class="en">Contact Information</span></h6>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အမည်
                                </span><span class="en">Name</span></label>
                            <input id="landContactName" class="form-control mt-2" name="landContactName">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အလုပ်အကိုင်
                                </span><span class="en">Job</span></label>
                            <input id="landContactPosition" class="form-control mt-2" name="landContactPosition">
                        </fieldset>
                    </div>
                    <div class="col-6 mt-2">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ဖုန်းနံပါတ်
                                </span><span class="en">Phone Number</span></label>
                            <input id="landContactPhone" class="form-control mt-2" name="landContactPhone">
                        </fieldset>
                    </div>
                    <div class="col-6 mt-2">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အီးမေးလ်လိပ်စာ
                                </span><span class="en">Email</span></label>
                            <input id="landContactEmail" class="form-control mt-2" name="landContactEmail">
                        </fieldset>
                    </div>
                </div>

                <div class="col-md-12 mt-3">
                    <span class="mm">မြေငှားသက်တမ်းကာလ
                        <span class="text-danger">(*သက်တမ်းတိုးခဲ့ပါကတိုးခဲ့သည်များကိုပါထည့်သွင်းရန်)</span>
                    </span>
                    <span class="en">Land rent period<span class="text-danger">(*Including
                            previous
                            land rent period)</span>
                    </span>
                    <br>
                    @unless($profile->status == 2)
                        <button type="button" class="btn btn-sm btn-success mt-1" data-show-modal="LandRentModal">
                            <i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span>
                            <span class="en">Add</span>
                        </button>
                    @endunless
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table-bordered table text-center">
                                    <thead>
                                        <tr>
                                            <th>
                                                <span class="mm">အကြောင်းအရာ</span>
                                                <span class="en">Information</span>
                                            </th>
                                            <th>
                                                <span class="mm">မြေငှားသက်တမ်း(စတင်)</span>
                                                <span class="en">Land rent period Start
                                                    Date</span>
                                            </th>
                                            <th>
                                                <span class="mm">မြေငှားသက်တမ်း(အထိ)</span>
                                                <span class="en">Land rent period End Date</span>
                                            </th>
                                            <th>
                                                <span class="mm">မြေငှားသက်တမ်းကာလ</span>
                                                <span class="en">Land rent period</span>
                                            </th>
                                            <th>
                                                <span class="mm">လုပ်ဆောင်ချက်</span>
                                                <span class="en">Action</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="LandRentTable">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="row mt-3">
            <h5><span class="mm">မြေငှားသက်တမ်းကာလ</span><span
                    class="en">Land rights authorization period</span>
            </h5>
            <div class="col-6">
                <fieldset class="form-group">
                    <label><span class="mm">မြေငှားသက်တမ်း(စတင်)
                        </span><span class="en">Land rights authorization
                            period Start Date </span></label>
                    <input type="date" class="form-control mt-2"
                        name="landRentFrom" id="landRentFrom"
                        onchange="calculateLandLeasePeriod()">
                </fieldset>
            </div>
            <div class="col-6">
                <fieldset class="form-group">
                    <label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                        </span><span class="en">Land rights authorization
                            period End Date</span></label>
                    <input type="date" class="form-control mt-2"
                        name="landRentTo" id="landRentTo" readonly>
                </fieldset>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-4">
                <fieldset class="form-group">
                    <label><span class="mm">နှစ်
                        </span><span class="en">Land rights authorization
                            period</span></label>
                    <input class="form-control mt-2"
                        name="leasePeriod_year" id="leasePeriod_year"
                        onchange="calculateLandLeasePeriod()">
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label><span class="mm">လ
                        </span><span class="en">Land rights authorization
                            period</span></label>
                    <input class="form-control mt-2"
                        name="leasePeriod_month" id="leasePeriod_month"
                        onchange="calculateLandLeasePeriod()">
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label><span class="mm">ရက်
                        </span><span class="en">Land rights authorization
                            period</span></label>
                    <input class="form-control mt-2"
                        name="leasePeriod_date" id="leasePeriod_date"
                        onchange="calculateLandLeasePeriod()">
                </fieldset>
            </div>
        </div> --}}
                <div class="row mt-3">
                    <h5><span class="mm">တည်နေရာ</span><span class="en">Land/Building
                            Location</span></h5>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ပြည်နယ်/
                                    တိုင်းဒေသကြီး</span><span class="en">Region/State</span></label>
                            <select id="regionLandSelect" name="landRegion" class="form-control regionselect" data-val="1">
                                <option value>Select Region/State</option>
                                @foreach ($region as $result)
                                    <option data-lang_en="{{ $result->RegionName }}"
                                        data-lang_mm="{{ $result->RegionNameMM }}" value="{{ $result->id }}">
                                        {{ $result->RegionName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ခရိုင် </span><span class="en">District
                                </span></label>
                            <select id="districtLandSelect" disabled name="landDistrict" class="form-control districtselect">
                                <option value>Select District</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြို့နယ်</span><span class="en">Township</span></label>
                            <select id="townshipLandSelect" disabled name="landTownship" class="form-control townshipselect">
                                <option value>Select Township</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3" id="subtownshipWrapper" style="display: none">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">မြို့နယ်ခွဲ</span><span
                                    class="en">Subtownship</span></label>
                            <select id="subtownshipSelect" disabled name="landSubtownship" class="form-control subtownshipselect">
                                <option value>Select Subtownship</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ရပ်ကွက်
                                </span><span class="en">Ward</span></label>
                            <input id="landWard" class="form-control" name="landWard">
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">လိပ်စာအသေးစိတ်</span><span class="en">
                                    Address in Detail </span></label>
                            <br />
                            <textarea id="landAddress" class="form-control" name="landAddress"></textarea>
                        </fieldset>
                    </div>
                </div>
                <br>
                <h6 class="mt-3">
                    <span class="mm">တည်နေရာသည် သက်ဆိုင်ရာ
                        ဇုန်အတွင်း ရှိ၊ မရှိ ဖော်ပြပါ။</span>
                    <span class="en">Is location located in specific zone?</span>
                </h6>
                <div class="form-check form-check-inline mb-2">
                    <input id="zoneYes" class="form-check-input checkZone" type="radio" name="checkZone"
                        value="1">
                    <label class="form-check-label" for="zoneYes">Yes</label>
                </div>
                <div class="form-check form-check-inline mb-2">
                    <input id="zoneNo" class="form-check-input checkZone" type="radio" name="checkZone" checked
                        value="0">
                    <label class="form-check-label" for="zoneNo">No</label>
                </div>
                <div id="zoneDiv" class="row d-none mt-1">
                    <div class="col-6 mt-2">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ပြည်နယ်/
                                    တိုင်းဒေသကြီး</span><span class="en">Region/State</span></label>
                            <select name="businessRegion" class="form-control businessRegion mt-2">
                                <option value="">Select</option>
                                @foreach ($region as $result)
                                    <option data-lang_en="{{ $result->RegionName }}"
                                        data-lang_mm="{{ $result->RegionNameMM }}" value="{{ $result->id }}">
                                        {{ $result->RegionName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-6 BZone mt-2">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">စီးပွားရေး
                                    ဇုန်</span><span class="en">Zoning
                                    Area</span></label>
                            <select id="businessZone" name="businessZone" class="form-control businessZone mt-2"
                                disabled>

                            </select>
                        </fieldset>
                    </div>
                </div>
                <br>
                {{-- end modal --}}
                <div id="LandAeraTable" class="row">
                    <div class="col-md-12 mt-3">
                        <h5>
                            <span class="mm">
                                မြေဧရိယာ
                                <span class="text-danger">(*မြေဧရိယာတိုးချဲ့ခဲ့ပါက ဖော်ပြရန်)</span>
                            </span>
                            <span class="en">
                                Land Area
                                <span class="text-danger">(*Including previous land aera
                                    extend)</span>
                            </span>
                        </h5>
                        @unless($profile->status == 2)
                            <button id="landNewBtn" type="button" class="btn btn-sm btn-success my-1"
                                data-show-modal="LandAreaModal">
                                <i class="fa fa-plus-circle"></i>
                                <span class="mm">အသစ်ထည့်ပါ</span>
                                <span class="en">Add</span>
                            </button>
                        @endunless
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table-bordered table text-center">
                                        <thead class="align-middle">
                                            <tr>
                                                <th class="sorting">
                                                    <span class="mm">အကြောင်းအရာ</span> <span
                                                        class="en">Information</span>
                                                </th>
                                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                    rowspan="1" colspan="1">
                                                    <span class="mm">အကျယ်အဝန်း(ဧက)</span> <span
                                                        class="en">Area(In
                                                        Acres)</span>
                                                </th>
                                                <th class="sorting">
                                                    <span class="mm">မြေအမျိုးအစား</span> <span
                                                        class="en">Type of
                                                        Land</span>
                                                </th>
                                                <th id="buildingActionCol" class="sorting sorting_asc" tabindex="0"
                                                    aria-controls="DirectorTbl" rowspan="1" colspan="1"
                                                    aria-sort="ascending">
                                                    <span class="mm">မြေငှားရမ်းခနှုန်းထား</span>
                                                    <span class="en">Land/Building Lease Rate (Per
                                                        Year) </span>
                                                </th>
                                                {{-- <th class="sorting sorting_asc"
                                            tabindex="0" aria-controls="DirectorTbl"
                                            rowspan="1" colspan="1"
                                            aria-sort="ascending"
                                            id="buildingActionCol">
                                            <span class="mm">ငှားရမ်းမည့်တန်ဖိုး</span>
                                            <span class="en">Lease Price</span>
                                        </th> --}}
                                                <th id="buildingActionCol" class="sorting sorting_asc" tabindex="0"
                                                    aria-controls="DirectorTbl" rowspan="1" colspan="1"
                                                    aria-sort="ascending">
                                                    <span class="mm">မြေငှားရမ်းခပေးချေမှု</span>
                                                    <span class="en">Payment Type</span>
                                                </th>
                                                <th id="buildingActionCol" class="sorting sorting_asc" tabindex="0"
                                                    aria-controls="DirectorTbl" rowspan="1" colspan="1"
                                                    aria-sort="ascending">
                                                    <span class="mm">ငွေကြေး</span> <span
                                                        class="en">Currency</span>
                                                </th>

                                                <th id="buildingActionCol" class="sorting sorting_asc" tabindex="0"
                                                    aria-controls="DirectorTbl" rowspan="1" colspan="1"
                                                    aria-sort="ascending">
                                                    <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                        class="en">Action</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="landAreaTable">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row d-none mt-3">
                    <label class="mb-2"><span class="mm">ငှားရမ်းမည့် ပစ္စည်း </span><span class="en"> Rent
                            Types
                        </span></label>
                    <div class="col-12">
                        {{-- <div class="form-check">
                    <input class="form-check-input" type="radio" value="1" id="landCheck" name="rentTypeCheck">
                    <label class="form-check-label" for="landCheck">
                        <span class="en">Land</span><span class="mm">မြေ</span>
                    </label>
                </div> --}}
                        <div class="form-check">
                            <input id="buildingCheck" class="form-check-input" type="radio" value="2"
                                name="rentTypeCheck" checked>
                            <label class="form-check-label" for="buildingCheck">
                                <span class="en">Land and Building</span><span
                                    class="mm">မြေနှင့်အဆောက်အဦး</span>
                            </label>
                        </div>
                    </div>
                </div>
                <label class="text-danger mt-2"> <span class="en">Others</span><span
                        class="mm">အခြားငှားရမ်းပစ္စည်းများရှိပါသလား?</span></label><br>
                <div class="form-check form-check-inline my-2">
                    <input id="otherYes" class="form-check-input" type="radio" name="otherCheck">
                    <label class="form-check-label" for="otherYes">Yes</label>
                </div>
                <div class="form-check form-check-inline my-2">
                    <input id="otherNo" class="form-check-input" type="radio" name="otherCheck" checked>
                    <label class="form-check-label" for="otherNo">No</label>
                </div><br>
                <div id="otherRental" class="d-none">
                    <label class="mb-2 required"><span class="mm">အခြားငှားရမ်းပစ္စည်း</span><span class="en">Other
                            Rental Item</span></label>
                    <textarea id="others" name="otherRental" class="form-control"></textarea>
                    <input id="land_land_id" type="hidden" name="land_land_id" class="land_id" value="">
                </div>
                <!-- finance error no1 -->
                <div id="buildingTable" class="row">
                    <div class="col-md-12 mt-3">
                        <h5><span class="mm"> အဆောက်အဦးအချက်အလက်</span><span class="en">Building
                                Information</span>
                        </h5>
                        @unless($profile->status == 2)
                            <button id="buildingNewBtn" type="button" class="btn btn-sm btn-success my-1"
                                data-show-modal="building_info">
                                <i class="fa fa-plus-circle"></i>
                                <span class="mm">အသစ်ထည့်ပါ</span>
                                <span class="en">Add</span>
                            </button>
                        @endunless
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table-bordered table text-center">
                                        <thead>
                                            <tr>
                                                <th class="sorting">
                                                    <span class="mm">အရေအတွက်</span> <span
                                                        class="en">Quantity</span>
                                                </th>
                                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                    rowspan="1" colspan="1" style="width: 134px;">
                                                    <span class="mm">အတိုင်းအတာ</span> <span
                                                        class="en">Dimension</span>
                                                </th>
                                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                    rowspan="1" colspan="1" style="width: 134px;">
                                                    <span class="mm">ဧရိယာ</span> <span class="en">Area</span>
                                                </th>
                                                <th class="sorting">
                                                    <span class="mm">အလွှာ</span> <span
                                                        class="en">Floor</span>
                                                </th>
                                                <th id="buildingActionCol" width="10%" class="sorting sorting_asc"
                                                    tabindex="0" aria-controls="DirectorTbl" rowspan="1"
                                                    colspan="1" aria-sort="ascending" style="width: 48px;">
                                                    <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                        class="en">Action</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="buildingInfo">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button id="landSave" type="button" class="btn btn-success">Save</button>
            </div>
        </div>
    </div>
</form>
