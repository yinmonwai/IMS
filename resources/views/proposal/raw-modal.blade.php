<form id="RawModal" data-backdrop="static" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" role="dialog" aria-labelledby="RawModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 id="exampleModalLabel" class="modal-title-raw">
                    <i class="fa fa-user-o" aria-hidden="true"></i><span class="mm">ကုန်ကြမ်းအချက်အလက်</span><span
                        class="en">New Raw Information </span>

                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input id="rawTable_id" type="hidden" name="">
                <input id="raw_id" type="hidden" name="id">

                <input id="fcode" type="hidden">
                <input id="scode" type="hidden">
                <div id="errorRaw">
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label class="modallabel required">
                            <span class="en">Raw Name</span> <span class="mm">ကုန်ကြမ်းအမည် </span>
                        </label>
                        <input class="form-control description1" name="description1" required>
                    </div>

                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">HS
                                ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                        <select id="hscode1" class="form-control hsCode_id1 raw_search" name="hsCode_id1" required
                            autocomplete="off">
                            <option value="">Select</option>
                            @foreach ($hsCode as $code)
                                <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                    {{ $code->code }} | {{ $code->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-12" style="padding:0px;"><span class="mm">HS
                                ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                        <select id="hscode2" class="form-control first_hsCode_id1" name="first_hsCode_id1" required
                            disabled autocomplete="off">
                            <option value="">Select</option>
                        </select>
                    </div>
                    {{-- <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                            <select class="form-control sec_hsCode_id1" name="sec_hsCode_id1" required disabled
                                autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div> --}}
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel required">
                            <span class="en">Unit</span> <span class="mm">ယူနစ် </span>
                        </label>
                        <input class="form-control unit1" name="unit1">
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                        <input type="number" class="form-control unitPrice1" name="unitPrice1" required min="0" step="any">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency </span></label>
                        <select class="form-control currency_id1" name="currency_id1" required>
                            <option class="currency1" value="1">USD</option>
                            <option class="currency2" value="2">MMK</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">ငွေလဲလှယ်နှုန်း</span><span class="en">Exchange Rate
                            </span></label>
                        <input type="number" name="exchangeRate1" disabled class="form-control exchangeRate1">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                class="mm">အရေအတွက်</span><span class="en">Quantity</span></label>
                        <input type="number" id="rawQty" class="form-control qty1" name="qty1" required min="0"
                            step="any" >
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-6" style="padding:0px;"><span
                                class="mm">စုစုပေါင်း</span><span class="en">Total Price</span></label>
                        <input type="number" class="form-control totalPrice1" name="totalPrice1" disabled>
                    </div>
                </div>
                <div class="row mt-2">
                    <div id="r_type_container" class="col">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">အခွန်ကင်းလွတ်(သို့မဟုတ်)အခွန်ပေးဆောင်</span><span class="en">Tax
                                incentive or Tax</span></label>
                        <select class="form-control isTaxExempt" name="isTaxExempt">
                            <option data-lang_en="Tax incentive" data-lang_mm="အခွန်ကင်းလွတ်" class="isTaxExempt1"
                                value="1">Tax incentive</option>
                            <option data-lang_en="Tax" data-lang_mm="အခွန်ပေးဆောင်" class="isTaxExempt2"
                                value="0">Tax</option>
                        </select>
                    </div>
                    <div id="exportCtryContainer" class="col">
                        <label id="country_label1" class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="en">Country of
                                Origin</span></label>
                        <select id="exportCountries" class="form-control country_id1" multiple name="country_id1[]"
                            multiselect-search="true" multiselect-max-items="4" multiselect-hide-x="false">
                            @foreach ($countries as $country)
                                <option id="rawCountry{{ $country->id }}" value="{{ $country->id }}">
                                    {{ $country->CountryName }}</option>
                            @endforeach
                        </select>

                        {{-- <select class="selectpicker form-control country_id" multiple data-live-search="true"
								name="country_id[]" id="importCountries">
								@foreach ($countries as $country)
									<option id="importCountry{{ $country->id }}" value="{{ $country->id }}">
										{{ $country->CountryName }} </option>
								@endforeach
							</select> --}}
                    </div>
                </div>
                <div class="row mt-2">
                    <label class="text-danger my-2">
                        <span class="en">If there are imported raw items, fill in the current imported list</span>
                        <span class="mm">တင်သွင်းပြီးကုန်ကြမ်းပစ္စည်းများရှိပါက လက်ရှိတင်သွင်းပြီးစာရင်းအား
                            ဖြည့်သွင်းပါရန်</span>
                    </label>
                    <div class="col-md-4">
                        <label class="modallabel" style="padding:0px;"><span
                                class="mm">တင်သွင်းပြီးအရေအတွက်</span><span class="en">Imported
                                Quantity</span></label>
                        <input type="number" id="rawImportQty" class="form-control importQty1" name="importQty" required
                            min="0" step="any" >
                        <small class="text-danger d-none qtyAlert">တင်သွင်းပြီးအရေအတွက်သည် ခွင့်ပြုထားသည့် အရေအတွက်ထက်
                            ကျော်လွန်၍မရပါ။</small>
                    </div>
                    <div class="col-md-4">
                        <label class="modallabel" style="padding:0px;"><span
                                class="mm">တစ်ခုချင်းတန်ဖိုး</span><span class="en">Imported
                                Price</span></label>
                        <input type="number" class="form-control importPrice1" name="importPrice" required min="0"
                            step="any">
                    </div>
                    <div class="col-md-4">
                        <label class="modallabel" style="padding:0px;"><span
                                class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Imported
                                Amount</span></label>
                        <input type="number" type="number" class="form-control importAmt1" name="importAmt" required
                            min="0" step="any" readonly>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success btnSaveRaw">Save</button>
                <button type="button" class="btn btn-success btnUpdateRaw">Update</button>
            </div>
        </div>
    </div>
</form>
