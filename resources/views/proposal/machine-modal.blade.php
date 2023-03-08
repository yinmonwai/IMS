<form id="MachineModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog"
    aria-labelledby="MachineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <h5 class="modal-title modal-title-machine">
                    <i class="fa fa-user-o" aria-hidden="true"></i>
                    <span class="mm">ပစ္စည်းအချက်အလက်</span>
                    <span class="en">New Machine Information</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input name="table_id" type="hidden">
                <input name="id" type="hidden">
                <div id="errorMachine"></div>
                <div class="row mt-2">
                    <div class="col">
                        <label class="modallabel required">
                            <span class="en">Item Name</span>
                            <span class="mm">ပစ္စည်းအမည်</span>
                        </label>
                        <input class="form-control" name="Description" required>
                    </div>
                    <div class="col">
                        <label class="required">
                            <span class="en">Item Information</span>
                            <span class="mm">ပစ္စည်းနှင့်ပတ်သက်သည့်အချက်အလက်</span>
                        </label>
                        <select class="form-control mt-2" name="apply_times">
                            <option value="">Select</option>
                            <option {{-- data-lang_en="As Per Proposal" data-lang_mm="မူလ" --}} value="0">As Per Proposal
                            </option>
                            @foreach (range(1, 10) as $time)
                                <option {{-- data-lang_en="{{ ucfirst(num_to_word($time)) }} Amend"
                                    data-lang_mm="{{ num_to_word_mm($time) }}အကြိမ်ပြင်ဆင်ခြင်း" --}} value="{{ $time }}">
                                    {{ ucfirst(num_to_word($time)) }} Amend
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required">
                            <span class="mm">HS ကုတ်နံပါတ်</span>
                            <span class="en">HS Code</span>
                            (4 digits)
                        </label>
                        <select class="form-control machine_search" name="proposalHsCode_id" required
                            autocomplete="off">
                            <option value="">Select</option>
                            @foreach ($hsCode as $code)
                                <option value="{{ $code->id }}">
                                    {{ $code->code }} | {{ $code->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-12">
                            <span class="mm">HS ကုတ်နံပါတ်</span>
                            <span class="en">HS Code</span>
                            (10 digits)
                        </label>
                        <select class="form-control" name="firstHsCode_id" required disabled autocomplete="off">
                            <option value="">Select</option>
                        </select>
                    </div>
                    {{-- <div class="col-md-4">
                            <label class="modallabel col-md-12 ">
                                <span class="mm">HS ကုတ်နံပါတ်</span>
                                    <span class="en">HS Code</span>
                                </label>
                            <select class="form-control sec_hsCode_id" name="sec_hsCode_id" required disabled
                                autocomplete="off">
                                <option value="">Select</option>
                            </select>
                        </div> --}}
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel required">
                            <span class="en">Unit</span>
                            <span class="mm">ယူနစ်</span>
                        </label>
                        <input class="form-control" name="Unit" required>
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-6 required">
                            <span class="mm">ဈေးနှုန်း</span>
                            <span class="en">Unit Price</span>
                        </label>
                        <input type="number" class="form-control" name="UnitPrice" required min="0"
                            step="any">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required">
                            <span class="mm">ငွေကြေးပုံစံ</span>
                            <span class="en">Currency</span>
                        </label>
                        <select class="form-control" name="currency_id" required>
                            <option class="currency1" value="1">USD</option>
                            <option class="currency2" value="2">MMK</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-12 required">
                            <span class="mm">ငွေလဲလှယ်နှုန်း</span>
                            <span class="en">Exchange Rate</span>
                        </label>
                        <input type="number" name="ExchangeRate" disabled class="form-control">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="modallabel col-md-6 required">
                            <span class="mm">အရေအတွက်</span>
                            <span class="en">Quantity</span>
                        </label>
                        <input type="number" class="form-control" name="Qty" required min="0"
                            step="any">
                    </div>
                    <div class="col-md-6">
                        <label class="modallabel col-md-6">
                            <span class="mm">စုစုပေါင်း</span>
                            <span class="en">Total Price</span>
                        </label>
                        <input type="number" class="form-control" name="TotalPrice" disabled>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col">
                        <label class="modallabel col-md-12 required">
                            <span class="mm">ပစ္စည်းအမျိုးအစား</span>
                            <span class="en">Type of Machine</span>
                        </label>
                        <select class="form-control" name="machineType_id" required>
                            <option value="">Select</option>
                            @foreach ($machine_types as $type)
                                <option data-lang_mm="{{ $type->name_mm }}" data-lang_en="{{ $type->name }}"
                                    value="{{ $type->id }}">
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div id="importCtryContainer" class="col">
                        <label class="modallabel col-md-12 required">
                            <span class="mm">တင်သွင်းသည့်နိုင်ငံ</span>
                            <span class="en">Country of Origin</span>
                        </label>

                        {{-- new --}}
                        <select id="importCountries" class="form-control" multiple name="countries_id[]"
                            multiselect-search="true" multiselect-max-items="4" multiselect-hide-x="false">
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}">
                                    {{ $country->CountryName }}
                                </option>
                            @endforeach
                        </select>
                        {{--  --}}

                    </div>
                </div>
                <div class="row mt-2 gap-1">
                    <h5 class="col-12">
                        <span class="mm">ပြင်ဆင်ချက်များ</span>
                        <span class="en">Amendments</span>
                    </h5>

                    <div id="qty_amends" class="container">
                        <div id="qty_amends_header" class="row mt-2">
                            <div class="col"><label class="form-label"><span class="en">Amended Time</span><span class="mm">ပြင်ဆင်သည့်အကြိမ်</span></label></div>
                            <div class="col"></div>
                            <div class="col"><label class="form-label"><span class="en">Amended Quantity</span><span class="mm">ပြင်ဆင်သည့်အရေအတွက်</span></label></div>
                        </div>
                    </div>
                    <button id="add_qty_amend" type="button" class="col-auto m-2 ms-auto btn btn-green">Add
                        New</button>
                </div>
                <div class="row mt-2">
                    <label class="text-danger my-2">
                        <span class="mm">
                            တင်သွင်းပြီးပစ္စည်းများရှိပါက လက်ရှိတင်သွင်းပြီးစာရင်းအားဖြည့်သွင်းပါရန်
                        </span>
                        <span class="en">
                            If there are imported machine items, fill in the current imported list
                        </span>
                    </label>
                    <div class="col-md-4">
                        <label class="modallabel">
                            <span class="mm">တင်သွင်းပြီးအရေအတွက်</span>
                            <span class="en">Imported Quantity</span>
                        </label>
                        <input type="number" class="form-control" name="ImportQty" required min="0"
                            step="any">
                        <small class="text-danger d-none qtyAlert">တင်သွင်းပြီးအရေအတွက်သည် ခွင့်ပြုထားသည့် အရေအတွက်ထက်
                            ကျော်လွန်၍မရပါ။</small>
                    </div>

                    <div class="col-md-4">
                        <label class="modallabel">
                            <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                            <span class="en">Imported Amount</span>
                        </label>
                        <input type="number" class="form-control" name="ImportAmount" required min="0"
                            step="any">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success btnSave">Save</button>
            </div>
        </div>
    </div>
</form>

<script>
    const getQtyAmendTemplate = ({id, time = 0, qty = 0}) => `\
<div class="row mt-2 qty_amend">
    <div class="col">
        <select class="form-control" name="time[]">
            <option value="">Select</option>
            @foreach (range(1, 10) as $time)
                <option value="{{ $time }}" ${time == {{$time}} ? 'selected' : '' }>
                    {{ ucfirst(num_to_word($time)) }} Amend
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto d-flex">
        <div class="mt-auto" aria-label="Action"">
            <select class="form-control step" name="step[]">
                <option ${qty > 0 ? 'selected' : ''} value="1">Increased</option>
                <option ${qty < 0 ? 'selected' : ''} value="-1">Decreased</option>
            </select>
        </div>
    </div>
    <div class="col">
        <input type="number" class="form-control amend_qty" value="${Math.abs(qty)}" name="amend_qty[]">
    </div>
    <div class="col-auto d-flex">
        <button type="button" class="btn btn-danger delete_qty_amend">
            <i class="fa fa-trash"></i>
        </button>
    </div>
</div>
`;
</script>
