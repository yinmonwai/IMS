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
                        <div class="col-md-6">
                            <label class="required"><span class="mm">ဝန်ဆောင်မှုအချက်အလက်
                                </span><span class="en">Information of Service </span>
                            </label>
                            <select id="serviceinfoselect" class="form-control mt-2" name="serviceinfotype">
                                <option value="">Select</option>
                                <option data-lang_en="As Per Proposal" data-lang_mm="မူလ" value="0">As Per Proposal
                                </option>
                                <option data-lang_en="Another Extension" data-lang_mm="ထပ်တိုး" value="1">Another
                                    Extension</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel mb-2 required" style="padding:0px;"><span
                                    class="mm">ခန့်မှန်းဝင်ငွေ</span><span class="en">Expected Income</span></label>
                            <input min="0" type="number" step="0.001" class="form-control expected_income1" name="expected_income" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="mb-2">
                                <span class="en">HS Code</span>
                                <span class="mm">HS ကုတ်နံပါတ်</span>
                            </label>
                            <select class="form-control service_proposalHsCode_id product_service"
                                name="proposalHsCode_id" autocomplete="off">
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option id="Scode{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->code }} | {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="modallabel required">
                                <span id="s_label_eng" class="en"></span>
                                <span id="s_label_mm" class="mm"></span>
                            </label>
                            <input class="form-control Service_Description mt-2" required>
                        </div>

                        @foreach (range(1, 10) as $year)
                            <div class="row mt-5">
                                <span style="font-size:20px;font-weight:bold;color:gray" class="py-1">
                                    {{ ucfirst(num_to_word($year)) }} Year
                                </span>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                                    <input type="number" class="form-control s-{{ $year }}-qty"
                                        name="product[qty][]" required min="0" step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                                    <input class="form-control s-{{ $year }}-unit" name="product[unit][]"
                                        min="0" step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="en">Unit
                                            Price</span></label>
                                    <input type="number" class="form-control s-{{ $year }}-price"
                                        name="product[price][]" required min="0" step="any">
                                </div>

                                <div class="col">
                                    <label class="modallabel col-md-12" style="padding:0px;"><span
                                            class="mm">ငွေကြေးပုံစံ</span><span
                                            class="en">Currency</span></label>

                                    <input id="service_currency" class="form-control" disabled>
                                </div>
                                <div class="col">
                                    <label class="modallabel col-md-6" style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="en">Total
                                            Price</span></label>
                                    <input type="number" class="form-control s-{{ $year }}-total"
                                        name="PTotal" readonly>
                                </div>
                            </div>
                        @endforeach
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
