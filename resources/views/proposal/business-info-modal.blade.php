{{-- commented --}}
{{-- business information --}}
<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="business_info" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><span class="mm">လုပ်ငန်းနှင့်ပတ်သက်သည့်အချက်အလက်များ
                    </span><span class="en">Business Information </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body ">
                <ul id="errorBusiness">

                </ul>
                <div class="row">
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">ထုတ်ကုန် အမျိုးအစား</span><span class="en">HS Code
                                </span></label>
                            <select class="form-control businessHS">
                                <option value="">select</option>
                                @foreach ($hsCode as $code)
                                    <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                        {{ $code->code }} | {{ $code->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-6 form-group ">
                        <fieldset class="form-group">
                            <label><span class="mm">ပစ္စည်းအမျိုးအစား</span><span class="en">Brand Name
                                </span></label>
                            <input class="form-control businessBrand">
                        </fieldset>
                    </div>
                </div>

                <h6 class="mt-2"><b> ရောင်းချမှုစနစ်နှင့်အချိုး </b></h6>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="businessLocalCheck">
                    <label class="form-check-label" for="inlineCheckbox1">Local</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="businessForeignCheck">
                    <label class="form-check-label" for="inlineCheckbox2">Foreign</label>
                </div>
                <div class="row mt-2">
                    <div class="col-4  d-none" id="businessLocal">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span
                                class="mm">ပြည်တွင်းရောင်းချမှုအချိုး</span><span
                                class="en">ပြည်တွင်းရောင်းချမှုအချိုး </span></label>
                        <input type="number" class="form-control mt-2 localBusinessRatio">
                    </div>

                    <div class="col-4  d-none" id="businessForeign">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span
                                class="mm">ပြည်ပရောင်းချမှုအချိုး</span><span class="en">ပြည်ပရောင်းချမှုအချိုး
                            </span></label>
                        <input type="number" name="" class="form-control mt-2 foreignBusinessRatio">
                    </div>
                    <div class="col-4 d-none" id="businessForeignCountry">
                        <label class="modallabel col-md-12 " style="padding:0px;"><span
                                class="mm">တင်ပို့သည့်နိုင်ငံ</span><span class="en">Export
                                Country</span></label>
                        <select class="form-control businessCountry mt-2">
                            <option value="">Select</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}"> {{ $country->CountryName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary addBusinessInfo">Save Changes</button>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function() {
        $('#businessLocalCheck').change(function() {
            if (this.checked) {
                $("#businessLocal").removeClass('d-none');
            } else {
                $("#businessLocal").addClass('d-none');
                $("#businessLocal").find('input').val('');
            }
        });
        $('#businessForeignCheck').change(function() {
            if (this.checked) {
                $("#businessForeign").removeClass('d-none');
                $("#businessForeignCountry").removeClass('d-none');
            } else {
                $("#businessForeign").addClass('d-none');
                $("#businessForeignCountry").addClass('d-none');
                $("#businessForeign").find('input').val('');
                $("#businessForeignCountry").find('select').val('');
            }
        });

    });
</script>
@endpush
