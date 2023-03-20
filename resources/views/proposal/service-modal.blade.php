<div id="ProposalServiceModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    role="dialog" aria-labelledby="ProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 90%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 id="exampleModalLabel" class="modal-title-product">
                    <i class="fa fa-user-o" aria-hidden="true"></i>
                    <span id="s_title_mm" class="mm"></span>
                    <span id="s_title_eng" class="en"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="foreign_serviceForm" method="post">
                @csrf
                <div class="modal-body row container-fluid m-0">
                    <input id="product_id" type="hidden" name="product_id">
                    <input id="service_type" type="hidden" name="service_type">
                    <input id="service_currency_id" type="hidden" name="service_currency_id">
                    <div id="errorService"></div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label class="required"><span class="mm">ဝန်ဆောင်မှုနှင့်ပတ်သက်သည့်အချက်အလက်
                                </span><span class="en">Information of Service </span>
                            </label>
                            <select class="form-control mt-2" id="serviceinfoselect" name="serviceinfotype">
                                <option value="">Select</option>
                                <option data-lang_en="As Per Proposal" data-lang_mm="မူလ" value="0">As Per Proposal</option>
                                <option data-lang_en="Another Extension" data-lang_mm="ထပ်တိုး" value="1">Another Extension</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="required mb-2">
                                <span class="en">HS Code</span>
                                <span class="mm">HS ကုတ်နံပါတ်</span>
                            </label>
                            <select class="form-control service_proposalHsCode_id product_service" name="proposalHsCode_id"
                                required autocomplete="off">
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option id="Scode{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->code }} | {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel required">
                                <span id="s_label_eng" class="en"></span>
                                <span id="s_label_mm" class="mm"></span>
                            </label>
                            <input class="form-control Service_Description mt-2" required>
                        </div>
                        <!--Start------ First Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">First
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-1-qty" name="product[qty][]" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-1-unit" name="product[unit][]" min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-1-price" name="product[price][]" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-1-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ First Year Product Foreign ---------------------------------->

                        <!--Start------ Second Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Second
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-2-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-2-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-2-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-2-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Second Year Product Foreign ---------------------------------->

                        <!--Start------ Third Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Third
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-3-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-3-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-3-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-3-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Third Year Product Foreign ---------------------------------->

                        <!--Start------ Fourth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Fourth
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-4-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-4-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-4-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-4-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Fourth Year Product Foreign ---------------------------------->

                        <!--Start------ Fifth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Fifth
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-5-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-5-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-5-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-5-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Fifth Year Product Foreign ---------------------------------->

                        <!--Start------ Sixth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Sixth
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-6-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-6-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-6-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-6-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Sixth Year Product Foreign ---------------------------------->

                        <!--Start------ Seventh Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Seventh
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-7-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-7-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-7-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-7-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Seventh Year Product Foreign ---------------------------------->

                        <!--Start------ Eighth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Eighth
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-8-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-8-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-8-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-8-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Eighth Year Product Foreign ---------------------------------->

                        <!--Start------ Ninth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Ninth
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-9-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-9-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-9-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-9-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Ninth Year Product Foreign ---------------------------------->

                        <!--Start------ Tenth Year Product Foreign ---------------------------------->
                        <div class="row mt-5">
                            <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">Tenth
                                Year</span>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                <input class="form-control s-10-qty" name="Pqty" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                <input class="form-control s-10-unit" name="Punit" min="0" step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                        Price</span></label>
                                <input class="form-control s-10-price" name="PunitPrice" required min="0"
                                    step="any">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12" style="padding:0px;"><span
                                        class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                                <input id="service_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6" style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total
                                        Price</span></label>
                                <input class="form-control s-10-total" name="PTotal" readonly>
                            </div>

                        </div>
                        <!--End------ Tenth Year Product Foreign ---------------------------------->

                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">မှတ်ချက်</span><span class="en">Remark</span></label>
                            <textarea id="" name="remark" cols="30" rows="1" class="form-control Remark"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btnSaveService">Save</button>
                    <button type="button" class="btn btn-success btnUpdateService">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
