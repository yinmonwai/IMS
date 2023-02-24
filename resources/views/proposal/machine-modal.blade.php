<div id="MachineModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog"
    aria-labelledby="MachineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 id="exampleModalLabel" class="modal-title-machine">
                    <i class="fa fa-user-o" aria-hidden="true"></i><span class="mm">ပစ္စည်းအချက်အလက်</span><span
                        class="en">New Machine Information</span>

                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="modal-body">
                <input id="table_id" type="hidden" name="">
                <input id="id" type="hidden" name="id">
                <input id="fcode" type="hidden">
                <input id="scode" type="hidden">
                <div id="errorMachine">
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label class="modallabel required">
                            <span class="en">Item Name</span> <span class="mm"> ပစ္စည်းအမည်</span>
                        </label>
                        <input class="form-control description" name="description" required>

                    </div>

                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span class="mm">HS
                                ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                        <select id="hscodeid" class="form-control hsCode_id machine_search" name="hsCode_id" required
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
                        <select id="secondhscodeid" class="form-control first_hsCode_id" name="first_hsCode_id" required
                            disabled autocomplete="off">
                            <option value="">Select</option>
                        </select>
                    </div>
                    {{-- <div class="col-md-4">
                            <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                    ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                            <select class="form-control sec_hsCode_id" name="sec_hsCode_id" required disabled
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
                        <input class="form-control unit" name="unit" required>
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                        <input type="number" class="form-control unitPrice" name="unitPrice" required min="0" step="any">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency </span></label>
                        <select class="form-control currency_id" name="currency_id_two" required>
                            <option class="currency1" value="1">USD</option>
                            <option class="currency2" value="2">MMK</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">ငွေလဲလှယ်နှုန်း</span><span class="en">Exchange Rate
                            </span></label>
                        <input type="number" name="exchangeRate" disabled class="form-control exchangeRate">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-6 required" style="padding:0px;"><span
                                class="mm">အရေအတွက်</span><span class="en">Quantity</span></label>
                        <input id="mQty" class="form-control qty" name="qty" required min="0"
                            step="any" >
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-6" style="padding:0px;"><span
                                class="mm">စုစုပေါင်း</span><span class="en">Total Price</span></label>
                        <input type="number" class="form-control totalPrice" name="totalPrice" disabled>
                    </div>
                </div>
                <div class="row mt-2">
                    <div id="m_type_container" class="col">
                        <label class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">ပစ္စည်းအမျိုးအစား</span><span class="en">Type of Machine
                            </span></label>
                        <select class="form-control machineType_id" name="machineType_id" required>
                            <option value="">Select</option>
                            @foreach ($machine_types as $type)
                                <option data-lang_mm="{{$type->name_mm}}" data-lang_en="{{ $type->name }}" value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="importCtryContainer" class="col">
                        <label id="country_label" class="modallabel col-md-12 required" style="padding:0px;"><span
                                class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="en">Country of
                                Origin</span></label>

                        {{-- new --}}
                        <select id="importCountries" class="form-control country_id" multiple name="country_id[]"
                            multiselect-search="true" multiselect-max-items="4" multiselect-hide-x="false">
                            @foreach ($countries as $country)
                                <option id="importCountry{{ $country->id }}" value="{{ $country->id }}">
                                    {{ $country->CountryName }} </option>
                            @endforeach
                        </select>
                        {{--  --}}

                    </div>
                </div>
                <div class="row mt-2">
                    <label class="text-danger my-2">
                        <span class="mm">တင်သွင်းပြီးပစ္စည်းများရှိပါက လက်ရှိတင်သွင်းပြီးစာရင်းအား
                            ဖြည့်သွင်းပါရန်</span>
                        <span class="en">If there are imported machine items, fill in the current imported
                            list</span>
                    </label>
                    <div class="col-md-4">
                        <label class="modallabel" style="padding:0px;"><span
                                class="mm">တင်သွင်းပြီးအရေအတွက်</span><span class="en">Imported
                                Quantity</span></label>
                        <input id="mImportQty" class="form-control importQty" name="importQty" required
                            min="0" step="any" >
                        <small class="text-danger d-none qtyAlert">တင်သွင်းပြီးအရေအတွက်သည် ခွင့်ပြုထားသည့် အရေအတွက်ထက်
                            ကျော်လွန်၍မရပါ။</small>
                    </div>
                    <div class="col-md-4">
                        <label class="modallabel" style="padding:0px;"><span
                                class="mm">တစ်ခုချင်းတန်ဖိုး</span><span class="en">Imported
                                Price</span></label>
                        <input type="number" class="form-control importPrice" name="importPrice" required min="0"
                            step="any">
                    </div>
                    <div class="col-md-4">
                        <label class="modallabel" style="padding:0px;"><span
                                class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Imported
                                Amount</span></label>
                        <input type="number" class="form-control importAmt" name="importAmt" required min="0"
                            step="any" readonly>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success btnSave">Save</button>
                <button type="button" class="btn btn-success btnUpdate">Update</button>
            </div>
        </div>
    </div>
</div>
