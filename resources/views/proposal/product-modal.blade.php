<div id="ProposalProductModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    role="dialog" aria-labelledby="ProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 90%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 id="exampleModalLabel" class="modal-title-product">
                    <span id="p_title_mm" class="mm"></span>
                    <span id="p_title_eng" class="en"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="foreign_productForm" method="post">
                @csrf
                <div class="modal-body row container-fluid m-0">
                    <input id="product_id" type="hidden" name="product_id">
                    <input id="product_type" type="hidden" name="product_type">
                    <input id="product_currency_id" type="hidden" name="product_currency_id">
                    <div id="errorProduct">

                    </div>
                    <input type="hidden" class="profile_id" value='{{ $profile->id }}'>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="modallabel required">
                                <span id="p_label_eng" class="en"></span>
                                <span id="p_label_mm" class="mm"></span>
                            </label>
                            <input required class="form-control Description mt-2" name="Description">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label class="required"><span class="mm">ထုတ်ကုန်နှင့်ပတ်သက်သည့်အချက်အလက်
                                </span>
                                <span class="en">Information of Product </span>
                            </label>
                            <select required class="form-control mt-2" id="productinfoselect" name="productinfotype">
                                <option value="">Select</option>
                                <option data-lang_en="As Per Proposal" data-lang_mm="မူလ" value="0">As Per Proposal
                                </option>
                                <option data-lang_en="Another Extension" data-lang_mm="ထပ်တိုး" value="1">Another
                                    Extension</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-12 required">
                                <span class="mm">HS
                                    ကုတ်နံပါတ်</span>
                                <span class="en">HS Code </span>
                            </label>
                            <select class="form-control proposalHsCode_id product_search mt-2" name="proposalHsCode_id"
                                required autocomplete="off">
                                <option value="">Select</option>
                                @foreach ($hsCode as $code)
                                    <option id="Pcode{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->code }} | {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel col-md-6 required">
                                <span class="mm">ထုတ်ကုန်တံဆိပ်</span>
                                <span class="en">Brands</span>
                            </label>
                            <input class="form-control Brand mt-2" name="Brand" required min="0">
                        </div>
                    </div>

                    @foreach (range(1, 10) as $year)
                        <div class="row mt-5">
                            <span class="fs-5 fw-bold mb-1 text-secondary">
                                {{ ucfirst(num_to_word($year)) }} Year
                            </span>
                            <div class="col">
                                <label class="modallabel col-md-6">
                                    <span class="mm">အရေအတွက်</span>
                                    <span class="en">Qty</span>
                                </label>
                                <input type="number" class="form-control p-{{ $year }}-qty"
                                    name="product[qty][]" required min="0">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6">
                                    <span class="mm">ရေတွက်ပုံ</span>
                                    <span class="en">Unit</span>
                                </label>
                                <input class="form-control p-{{ $year }}-unit" name="product[unit][]">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-6">
                                    <span class="mm">ဈေးနှုန်း</span>
                                    <span class="en">Unit Price</span>
                                </label>
                                <input type="number" class="form-control p-{{ $year }}-price"
                                    name="product[price][]" required min="0">
                            </div>

                            <div class="col">
                                <label class="modallabel col-md-12">
                                    <span class="mm">ငွေကြေးပုံစံ</span>
                                    <span class="en">Currency</span>
                                </label>
                                <input id="product_currency" class="form-control" disabled>
                            </div>
                            <div class="col">
                                <label class="modallabel col-md-6">
                                    <span class="mm">စုစုပေါင်း</span>
                                    <span class="en">Total Price</span>
                                </label>
                                <input type="number" class="form-control p-{{ $year }}-total" name="PTotal"
                                    readonly disabled>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btnSaveProduct">Save</button>
                    <button type="button" class="btn btn-success btnUpdateProduct">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
