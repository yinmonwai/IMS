<div id="ActualProposalServiceModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 90%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 class="modal-title">
                    <span class="mm p_title"></span>
                    <span class="en p_title"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                @csrf
                <input type="hidden" name="export_type" />
                <div class="modal-body row container-fluid m-0">
                    <div id="errorService"></div>
                    <div class="row mt-2">
                        <div class="col">
                            <label class="modallabel required">
                                <span class="en p_label"></span>
                                <span class="mm p_label"></span>
                            </label>
                            <input class="form-control" name="desc" required>
                        </div>

                        <div class="col">
                            <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                    class="mm">အရေအတွက်</span><span class="en">Qty</span></label>
                            <input type="number" class="form-control" name="qty" min="0" required>
                        </div>
                        <div class="col">
                            <label class="">
                                <span class="en">HS Code</span>
                                <span class="mm">HS ကုတ်နံပါတ်</span>
                            </label>
                            <select class="form-control proposalHsCode_id service_search" name="hs_code_id"
                                autocomplete="off">
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option id="Pcode{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->code }} | {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                    class="mm">ရေတွက်ပုံ</span><span class="en">Unit</span></label>
                            <input class="form-control" name="unit" required>
                        </div>

                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                    class="mm">ခန့်မှန်းဝင်ငွေ</span><span class="en">Expected Income</span></label>
                            <input min="0" type="number" step="0.001" class="form-control" name="expected_income" required>
                        </div>
                        <div class="col">
                            <label class="modallabel col-md-12" style="padding:0px;"><span
                                    class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></label>

                            <select name="currency_id" class="form-control" disabled>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->type }}</option>
                                @endforeach
                            </select>
                            <input name="currency_id" type="hidden">
                        </div>
                        <div class="col">
                            <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                    class="mm">စုစုပေါင်း</span><span class="en">Total
                                    Price</span></label>
                            <input type="number" step="0.01" class="form-control" name="total" step="0.01"
                                required>
                        </div>

                        <div class="col">
                            <label class="modallabel col-md-6" style="padding:0px;"><span
                                    class="mm">မှတ်ချက်</span><span class="en">Remark</span></label>
                            <textarea id="" name="remark" cols="30" rows="1" class="form-control"></textarea>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success save">Save</button>
                    <button type="button" class="btn btn-success update">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
