<div id="production" class="tabcontent">
    <div class="container">
        <h3 class="text-center"><span class="mm">ထုတ်ကုန်အချက်အလက်</span><span class="en">Production</span></h3>
        <div class="row mt-5">
            <div class="col-md-3">
                <label for="" class="modallabel col-md-12 mb-1" style="padding:0px;"><span
                        class="mm">တင်ပို့မည့်နိုင်ငံ</span><span class="en">Export
                        Country</span></label>
                <select id="productCountries" class="form-control" multiple name="Pcountry[]" multiselect-search="true"
                    multiselect-max-items="4" multiselect-hide-x="false">
                    @foreach ($countries as $country)
                        <option id="productCountry{{ $country->id }}" value="{{ $country->id }}">
                            {{ $country->CountryName }} </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="modallabel col-md-12 mb-1" style="padding:0px;"><span
                        class="mm">တင်ပို့မည့်ပုံစံ</span><span class="en">Export
                        Type</span></label>
                <select class="en form-control PexportType" name="PexportType" autocomplete="off"
                    onchange="ShowHideForm(this)">
                    <option value="">Select</option>
                    @foreach ($formOfInvest as $val)
                        <option value="{{ $val->id }}" class="export{{ $val->id }}"
                            @if ($product) @if ($product->ExportType == $val->id) selected @endif
                            @endif>
                            {{ $val->ExportTypeEN }}</option>
                    @endforeach
                </select>

                <select class="mm form-control PexportType" name="PexportType" autocomplete="off"
                    onchange="ShowHideForm(this)">
                    <option value="">Select</option>
                    @foreach ($formOfInvest as $val)
                        <option value="{{ $val->id }}" class="export{{ $val->id }}"
                            @if ($product) @if ($product->ExportType == $val->id) selected @endif
                            @endif>
                            {{ $val->ExportTypeMM }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <hr style="color:black;height:5px;">
        <!-- -----------------------ပြည်ပထုတ်ကုန်ပစ္စည်းစာရင်း------------------------------------------ -->
        <div id="foreignForm" class="row d-none">
            <div class="col-md-12">
                <button id="addForeignProduct" type="button"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ProposalProductModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
                <div class="table-responsive">
                    <table id="ForeignProductTable"
                        class="table-bordered display hover cell-border data-table table text-center" width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="55" style="text-align:left"><span class="en">Foreign
                                        Product list(Foreign Export)</span><span
                                        class="mm">အဆိုပြုချက်ပါမူလထုတ်ကုန်စာရင်း(ပြည်ပတင်ပို့)</span></th>
                            </tr>
                            <tr>
                                <th></th>
                                <th width="10%"></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th colspan="5">First Year</th>
                                <th colspan="5">Second Year</th>
                                <th colspan="5">Third Year</th>
                                <th colspan="5">Fourth Year</th>
                                <th colspan="5">Fifth Year</th>
                                <th colspan="5">Sixth Year</th>
                                <th colspan="5">Seventh Year</th>
                                <th colspan="5">Eighth Year</th>
                                <th colspan="5">Ninth Year</th>
                                <th colspan="5">Tenth Year</th>

                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Information</span><span class="mm">အကြောင်းအရာ</span></th>
                                <th><span class="en">Product Name/ HS Code</span><span class="mm">ထုတ်ကုန်အမည်/
                                        HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                                <!-- First Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- First End -->

                                <!-- Second Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Second End -->

                                <!-- Third Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Third End -->

                                <!-- Fourth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fourth End -->

                                <!-- Fifth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fifth End -->

                                <!-- Sixth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Sixth End -->

                                <!-- Seventh Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Seventh End -->

                                <!-- Eighth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Eighth End -->

                                <!-- Ninth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Ninth End -->

                                <!-- Tenth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Tenth End -->

                            </tr>
                        </thead>
                        <tbody id="foreign_exportProduct"></tbody>
                    </table>
                </div>
                <br>
                <div class="table-responsive">
                    <table id="ForeignProductTable"
                        class="table-bordered display hover cell-border data-table table text-center" width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="55" style="text-align:left"><span class="en">Foreign
                                        Product list(Foreign Export)</span><span
                                        class="mm">အဆိုပြုချက်ပါထပ်တိုးထုတ်ကုန်စာရင်း(ပြည်ပတင်ပို့)</span></th>
                            </tr>
                            <tr>
                                <th></th>
                                <th width="10%"></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th colspan="5">First Year</th>
                                <th colspan="5">Second Year</th>
                                <th colspan="5">Third Year</th>
                                <th colspan="5">Fourth Year</th>
                                <th colspan="5">Fifth Year</th>
                                <th colspan="5">Sixth Year</th>
                                <th colspan="5">Seventh Year</th>
                                <th colspan="5">Eighth Year</th>
                                <th colspan="5">Ninth Year</th>
                                <th colspan="5">Tenth Year</th>

                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Information</span><span class="mm">အကြောင်းအရာ</span></th>
                                <th><span class="en">Product Name/ HS Code</span><span class="mm">ထုတ်ကုန်အမည်/
                                        HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                                <!-- First Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- First End -->

                                <!-- Second Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Second End -->

                                <!-- Third Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Third End -->

                                <!-- Fourth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fourth End -->

                                <!-- Fifth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fifth End -->

                                <!-- Sixth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Sixth End -->

                                <!-- Seventh Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Seventh End -->

                                <!-- Eighth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Eighth End -->

                                <!-- Ninth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Ninth End -->

                                <!-- Tenth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Tenth End -->

                            </tr>
                        </thead>
                        <tbody id="foreign_exportProduct1"></tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-12">

                <button id="addActualForeignProduct" type="button" data-currency_id="1" data-export_type="foreign"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ActualProposalProductModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>

                <div class="table-responsive">
                    <table
                        class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                        width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="55" style="text-align:left;"><span class="en">Exported
                                        products(Foreign)</span><span
                                        class="mm">တင်ပို့ပြီးထုတ်ကုန်စာရင်း(ပြည်ပ)</span>
                                </th>
                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Product Name/ HS Code</span><span
                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                            </tr>
                        </thead>
                        <tbody id="actual_foreign_exportProduct"></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- ----------------------------------------------------------------- -->

        <!-- -------------------------ပြည်တွင်းထုတ်ကုန်ပစ္စည်းစာရင်း---------------------------------------- -->
        <div id="localForm" class="row d-none">
            <div class="col-md-12">

                <button id="addLocalProduct" type="button"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ProposalProductModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>

                <div class="table-responsive">
                    <table id="LocalProductTable"
                        class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                        width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="55" style="text-align:left;"><span class="en">Local
                                        Products(Local Sell)</span><span
                                        class="mm">အဆိုပြုချက်ပါမူလထုတ်ကုန်စာရင်း(ပြည်တွင်းရောင်းချ)</span>
                                </th>
                            </tr>
                            <tr>
                                <th></th>
                                <th width="10%"></th>
                                <th></th>
                                <th></th>
                                <td>
                                <th colspan="5">First Year</th>
                                <th colspan="5">Second Year</th>
                                <th colspan="5">Third Year</th>
                                <th colspan="5">Fourth Year</th>
                                <th colspan="5">Fifth Year</th>
                                <th colspan="5">Sixth Year</th>
                                <th colspan="5">Seventh Year</th>
                                <th colspan="5">Eighth Year</th>
                                <th colspan="5">Ninth Year</th>
                                <th colspan="5">Tenth Year</th>

                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Information</span><span class="mm">အကြောင်းအရာ</span>
                                </th>
                                <th><span class="en">Product Name/ HS Code</span><span
                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                <!-- First Year Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- First Year End -->

                                <!-- Second Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Second End -->

                                <!-- Third Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Third End -->

                                <!-- Fourth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fourth End -->

                                <!-- Fifth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fifth End -->

                                <!-- Sixth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Sixth End -->

                                <!-- Seventh Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Seventh End -->

                                <!-- Eighth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Eighth End -->

                                <!-- Ninth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Ninth End -->

                                <!-- Tenth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Tenth End -->

                            </tr>
                        </thead>
                        <tbody id="local_exportProduct"></tbody>
                    </table>
                </div>
                <br>
                <div class="table-responsive">
                    <table id="LocalProductTable"
                        class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                        width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="55" style="text-align:left;"><span class="en">Local
                                        Products(Local Sell)</span><span
                                        class="mm">အဆိုပြုချက်ပါထပ်တိုးထုတ်ကုန်စာရင်း(ပြည်တွင်းရောင်းချ)</span>
                                </th>
                            </tr>
                            <tr>
                                <th></th>
                                <th width="10%"></th>
                                <th></th>
                                <th></th>
                                <td>
                                <th colspan="5">First Year</th>
                                <th colspan="5">Second Year</th>
                                <th colspan="5">Third Year</th>
                                <th colspan="5">Fourth Year</th>
                                <th colspan="5">Fifth Year</th>
                                <th colspan="5">Sixth Year</th>
                                <th colspan="5">Seventh Year</th>
                                <th colspan="5">Eighth Year</th>
                                <th colspan="5">Ninth Year</th>
                                <th colspan="5">Tenth Year</th>

                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Information</span><span
                                    class="mm">အကြောင်းအရာ</span></th>
                                <th><span class="en">Product Name/ HS Code</span><span
                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                <!-- First Year Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- First Year End -->

                                <!-- Second Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Second End -->

                                <!-- Third Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Third End -->

                                <!-- Fourth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fourth End -->

                                <!-- Fifth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fifth End -->

                                <!-- Sixth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Sixth End -->

                                <!-- Seventh Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Seventh End -->

                                <!-- Eighth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Eighth End -->

                                <!-- Ninth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Ninth End -->

                                <!-- Tenth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Tenth End -->

                            </tr>
                        </thead>
                        <tbody id="local_exportProduct1"></tbody>
                    </table>
                </div>
                <br>
                <div class="table-responsive">
                    <table id="LocalProductTable"
                        class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                        width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="55" style="text-align:left;"><span class="en">Local
                                        Products(Local Sell)</span><span
                                        class="mm">အဆိုပြုချက်ပါထပ်တိုးထုတ်ကုန်စာရင်း(ပြည်တွင်းရောင်းချ)</span>
                                </th>
                            </tr>
                            <tr>
                                <th></th>
                                <th width="10%"></th>
                                <th></th>
                                <th></th>
                                <td>
                                <th colspan="5">First Year</th>
                                <th colspan="5">Second Year</th>
                                <th colspan="5">Third Year</th>
                                <th colspan="5">Fourth Year</th>
                                <th colspan="5">Fifth Year</th>
                                <th colspan="5">Sixth Year</th>
                                <th colspan="5">Seventh Year</th>
                                <th colspan="5">Eighth Year</th>
                                <th colspan="5">Ninth Year</th>
                                <th colspan="5">Tenth Year</th>

                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Information</span><span
                                    class="mm">အကြောင်းအရာ</span></th>
                                <th><span class="en">Product Name/ HS Code</span><span
                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                <!-- First Year Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- First Year End -->

                                <!-- Second Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Second End -->

                                <!-- Third Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Third End -->

                                <!-- Fourth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fourth End -->

                                <!-- Fifth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Fifth End -->

                                <!-- Sixth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Sixth End -->

                                <!-- Seventh Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Seventh End -->

                                <!-- Eighth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Eighth End -->

                                <!-- Ninth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Ninth End -->

                                <!-- Tenth Start -->
                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span></th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                                <!-- Tenth End -->

                            </tr>
                        </thead>
                        <tbody id="local_exportProduct1"></tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-12">

                <button id="addActualLocalProduct" type="button" data-currency_id="2" data-export_type="local"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ActualProposalProductModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>

                <div class="table-responsive">
                    <table
                        class="table-bordered display hover cell-border data-table scrollableTable table text-center"
                        width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="55" style="text-align:left;"><span class="en">Sold
                                        Products(Local)</span><span
                                        class="mm">ရောင်းချပြီးထုတ်ကုန်စာရင်း(ပြည်တွင်း)</span>
                                </th>
                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Product Name/ HS Code</span><span
                                        class="mm">ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</span></th>
                                <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span>
                                </th>
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span>
                                </th>
                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span></th>
                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span></th>
                            </tr>
                        </thead>
                        <tbody id="actual_local_exportProduct"></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- ----------------------------------------------------------------- -->
    </div>

    <div class="container">
        <h3 class="text-center"><span class="mm">ဝန်ဆောင်မှု</span><span class="en">Service</span></h3>
        <div class="row mt-5">
            <div class="col-md-3">

                <label for="" class="modallabel col-md-12 mb-1" style="padding:0px;"><span
                        class="mm">ဝန်ဆောင်မှုပေးမည့်နိုင်ငံ</span><span class="en">Service
                        Country</span></label>

                <select id="serviceCountries" class="form-control" multiple name="Scountry[]"
                    multiselect-search="true" multiselect-max-items="4" multiselect-hide-x="false">
                    @foreach ($countries as $country)
                        <option id="serviceCountry{{ $country->id }}" value="{{ $country->id }}">
                            {{ $country->CountryName }} </option>
                    @endforeach
                </select>

            </div>

            <div class="col-md-3">

                <label class="modallabel col-md-12 mb-1" style="padding:0px;"><span
                        class="mm">ဝန်ဆောင်မှုပေးမည့်ပုံစံ</span><span class="en">Service
                        Type</span></label>

                <select class="en form-control SexportType" name="SexportType" autocomplete="off"
                    onchange="ShowHideServiceForm(this)">
                    <option value="">Select</option>
                    @foreach ($formOfInvest as $val)
                        <option value="{{ $val->id }}" class="export{{ $val->id }}"
                            @if ($service) @if ($service->ExportType == $val->id) selected @endif
                            @endif>
                            {{ $val->ExportTypeEN }}</option>
                    @endforeach
                </select>
                <select class="mm form-control SexportType" name="SexportType" autocomplete="off"
                    onchange="ShowHideServiceForm(this)">
                    <option value="">Select</option>
                    @foreach ($formOfInvest as $val)
                        <option value="{{ $val->id }}" class="export{{ $val->id }}"
                            @if ($service) @if ($service->ExportType == $val->id) selected @endif
                            @endif>
                            {{ $val->ExportTypeMM }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <!--Start ---------------------------------ပြည်ပဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း-------------------------------------------- -->
        <div id="foreignServiceForm" class="row d-none">
            <div class="col-md-12">

                <button id="addForeignService" type="button"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ProposalServiceModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>

                    <div class="table-responsive">
                        <table id="ForeignServiceTable"
                            class="table-bordered display hover cell-border table text-center" width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr class="tr" style="text-align:left;">
                                    <th colspan="55">
                                        <span class="en">Foreign Services</span>
                                        <span class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုမူလပမာဏ(ပြည်ပ)</span>
                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th width="10%"></th>
                                    <th></th>
                                    <td>
                                    <th colspan="5">First Year</th>
                                    <th colspan="5">Second Year</th>
                                    <th colspan="5">Third Year</th>
                                    <th colspan="5">Fourth Year</th>
                                    <th colspan="5">Fifth Year</th>
                                    <th colspan="5">Sixth Year</th>
                                    <th colspan="5">Seventh Year</th>
                                    <th colspan="5">Eighth Year</th>
                                    <th colspan="5">Ninth Year</th>
                                    <th colspan="5">Tenth Year</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    @unless($profile->status == 2)
                                        <th width="10%"><span class="en">Action</span><span
                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                    @endunless
                                    <th><span class="en">Information</span><span
                                        class="mm">အကြောင်းအရာ</span></th>
                                    <th><span class="en">Foreign Service Type</span><span
                                            class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                <!-- First Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- First Year End -->

                                <!-- Second Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Second Year End -->

                                <!-- Third Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Third Year End -->

                                <!-- Fourth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Fourth Year End -->

                                <!-- Fifth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Fifth Year End -->

                                <!-- Sixth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Sixth Year End -->

                                <!-- Seventh Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Seventh Year End -->

                                <!-- Eighth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Eighth Year End -->

                                <!-- Ninth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Ninth Year End -->

                                <!-- Tenth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Tenth Year End -->

                                <th><span class="en">Remark</span><span class="mm">မှတ်ချက်</span></th>

                                </tr>
                            </thead>
                            <tbody id="foreign_exportService"></tbody>
                        </table>
                    </div>
                    <br>
                    <div class="table-responsive">
                        <table id="ForeignServiceTable"
                            class="table-bordered display hover cell-border table text-center" width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr class="tr" style="text-align:left;">
                                    <th colspan="55">
                                        <span class="en">Foreign Services</span>
                                        <span class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုထပ်တိုးပမာဏ(ပြည်ပ)</span>
                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th width="10%"></th>
                                    <th></th>
                                    <td>
                                    <th colspan="5">First Year</th>
                                    <th colspan="5">Second Year</th>
                                    <th colspan="5">Third Year</th>
                                    <th colspan="5">Fourth Year</th>
                                    <th colspan="5">Fifth Year</th>
                                    <th colspan="5">Sixth Year</th>
                                    <th colspan="5">Seventh Year</th>
                                    <th colspan="5">Eighth Year</th>
                                    <th colspan="5">Ninth Year</th>
                                    <th colspan="5">Tenth Year</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    @unless($profile->status == 2)
                                        <th width="10%"><span class="en">Action</span><span
                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                    @endunless
                                    <th><span class="en">Information</span><span
                                        class="mm">အကြောင်းအရာ</span></th>
                                    <th><span class="en">Foreign Service Type</span><span
                                            class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                    <!-- First Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- First Year End -->

                                    <!-- Second Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Second Year End -->

                                    <!-- Third Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Third Year End -->

                                    <!-- Fourth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Fourth Year End -->

                                    <!-- Fifth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Fifth Year End -->

                                    <!-- Sixth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Sixth Year End -->

                                    <!-- Seventh Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Seventh Year End -->

                                    <!-- Eighth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Eighth Year End -->

                                    <!-- Ninth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Ninth Year End -->

                                    <!-- Tenth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Tenth Year End -->

                                    <th><span class="en">Remark</span><span class="mm">မှတ်ချက်</span></th>

                                </tr>
                            </thead>
                            <tbody id="foreign_exportService1"></tbody>
                        </table>
                    </div>
                </div>

            <div class="col-md-12">

                <button id="addActualForeignService" type="button" data-currency_id="1" data-export_type="foreign"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ActualProposalServiceModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>

                <div class="table-responsive">
                    <table class="table-bordered display hover cell-border table text-center" width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr" style="text-align:left;">
                                <th colspan="55"><span class="en">Sold
                                        Services(Foreign)</span><span
                                        class="mm">ရောင်းချပြီးဝန်ဆောင်မှုပမာဏ(ပြည်ပ)</span>
                                </th>
                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Foreign Service Type</span><span
                                        class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>


                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>

                                <th><span class="en">Remark</span><span class="mm">မှတ်ချက်</span></th>

                            </tr>
                        </thead>
                        <tbody id="actual_foreign_exportService"></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- End---------------------------------ပြည်ပဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း------------------------------------------------ -->

        <!-- Start-------------------------------ပြည်တွင်းဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း---------------------------------------- -->
        <div id="localServiceForm" class="row d-none">

            <div class="col-md-12">

                <button id="addLocalService" type="button"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ProposalServiceModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>

                    <div class="table-responsive">
                        <table id="LocalServiceTable"
                            class="table-bordered display hover cell-border data-table table text-center"
                            width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr class="tr" style="text-align:left;">
                                    <th colspan="55">
                                        <span class="en">Local Services</span>
                                        <span class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုမူလပမာဏ(ပြည်တွင်း)</span>
                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th width="10%"></th>
                                    <th></th>
                                    <td>
                                    <th colspan="5">First Year</th>
                                    <th colspan="5">Second Year</th>
                                    <th colspan="5">Third Year</th>
                                    <th colspan="5">Fourth Year</th>
                                    <th colspan="5">Fifth Year</th>
                                    <th colspan="5">Sixth Year</th>
                                    <th colspan="5">Seventh Year</th>
                                    <th colspan="5">Eighth Year</th>
                                    <th colspan="5">Ninth Year</th>
                                    <th colspan="5">Tenth Year</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    @unless($profile->status == 2)
                                        <th width="10%"><span class="en">Action</span><span
                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                    @endunless
                                    <th><span class="en">Information</span><span
                                        class="mm">အကြောင်းအရာ</span>
                                    </th>
                                    <th><span class="en">Local Service Type</span><span
                                            class="mm">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span>
                                    </th>

                                <!-- First Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- First Year End -->

                                <!-- Second Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Second Year End -->

                                <!-- Third Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Third Year End -->

                                <!-- Fourth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Fourth Year End -->

                                <!-- Fifth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Fifth Year End -->

                                <!-- Sixth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Sixth Year End -->

                                <!-- Seventh Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Seventh Year End -->

                                <!-- Eighth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Eighth Year End -->

                                <!-- Ninth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Ninth Year End -->

                                <!-- Tenth Year Start -->
                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                </th>

                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>
                                <!-- Tenth Year End -->

                                <th><span class="en">Remark</span><span class="mm">မှတ်ချက်</span></th>

                                </tr>
                            </thead>
                            <tbody id="local_exportService"></tbody>
                        </table>
                    </div>
                    <div class="table-responsive">
                        <table id="LocalServiceTable"
                            class="table-bordered display hover cell-border data-table table text-center"
                            width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr class="tr" style="text-align:left;">
                                    <th colspan="55">
                                        <span class="en">Local Services</span>
                                        <span class="mm">အဆိုပြုချက်ပါဝန်ဆောင်မှုထပ်တိုးပမာဏ(ပြည်တွင်း)</span>
                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th width="10%"></th>
                                    <th></th>
                                    <td>
                                    <th colspan="5">First Year</th>
                                    <th colspan="5">Second Year</th>
                                    <th colspan="5">Third Year</th>
                                    <th colspan="5">Fourth Year</th>
                                    <th colspan="5">Fifth Year</th>
                                    <th colspan="5">Sixth Year</th>
                                    <th colspan="5">Seventh Year</th>
                                    <th colspan="5">Eighth Year</th>
                                    <th colspan="5">Ninth Year</th>
                                    <th colspan="5">Tenth Year</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    @unless($profile->status == 2)
                                        <th width="10%"><span class="en">Action</span><span
                                                class="mm">လုပ်ဆောင်ချက်</span></th>
                                    @endunless
                                    <th><span class="en">Information</span><span
                                        class="mm">အကြောင်းအရာ</span>
                                    </th>
                                    <th><span class="en">Local Service Type</span><span
                                            class="mm">ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအစား</span>
                                    </th>

                                    <!-- First Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- First Year End -->

                                    <!-- Second Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Second Year End -->

                                    <!-- Third Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Third Year End -->

                                    <!-- Fourth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Fourth Year End -->

                                    <!-- Fifth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Fifth Year End -->

                                    <!-- Sixth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Sixth Year End -->

                                    <!-- Seventh Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Seventh Year End -->

                                    <!-- Eighth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Eighth Year End -->

                                    <!-- Ninth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Ninth Year End -->

                                    <!-- Tenth Year Start -->
                                    <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                    <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>

                                    <th><span class="en">Unit Price</span><span class="mm">ဈေးနှုန်း</span>
                                    </th>

                                    <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                    </th>

                                    <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                    </th>
                                    <!-- Tenth Year End -->

                                    <th><span class="en">Remark</span><span class="mm">မှတ်ချက်</span></th>

                                </tr>
                            </thead>
                            <tbody id="local_exportService1"></tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-12">

                <button id="addActualLocalService" type="button" data-currency_id="2" data-export_type="local"
                    class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3"
                    data-bs-toggle="modal" data-bs-target="#ActualProposalServiceModal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>

                <div class="table-responsive">
                    <table class="table-bordered display hover cell-border table text-center" width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr" style="text-align:left;">
                                <th colspan="55">
                                    <span class="en">Sold Services(Local)</span>
                                    <span class="mm">ရောင်းချပြီးဝန်ဆောင်မှုပမာဏ(ပြည်တွင်း)</span>
                                </th>
                            </tr>
                            <tr>
                                <th>#</th>
                                @unless($profile->status == 2)
                                    <th width="10%"><span class="en">Action</span><span
                                            class="mm">လုပ်ဆောင်ချက်</span></th>
                                @endunless
                                <th><span class="en">Foreign Service Type</span><span
                                        class="mm">ပြည်ပဝန်ဆောင်မှုအမျိုးအစား</span></th>

                                <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>

                                <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>


                                <th><span class="en">Total Price</span><span class="mm">တန်ဖိုး</span>
                                </th>

                                <th><span class="en">Currency</span><span class="mm">ငွေကြေးပုံစံ</span>
                                </th>

                                <th><span class="en">Remark</span><span class="mm">မှတ်ချက်</span></th>

                            </tr>
                        </thead>
                        <tbody id="actual_local_exportService"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <hr>

        <!-- End-------------------------------------ပြည်တွင်းဝန်ဆောင်မှုကုန်ပစ္စည်းစာရင်း-------------------------------------- -->

    </div>

    <div class="container">
        <x-yes-no-file class="mt-3" name="amend_production_list">
            <span class="en">Have you ever amended Production List?</span>
            <span class="mm">ထုတ်ကုန်စာရင်းအားပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
        </x-yes-no-file>

        <div class="row mt-2">
            <x-file class="col" :item="$files->pull('production_list_attach')" />
        </div>

        <div class="row mt-2">
            <x-file class="col" :item="$files->pull('service_list_attach')" />
        </div>
    </div>
</div>
