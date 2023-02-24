<div id="fellowInvestCom" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm"> အဆိုပြု
                        ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းဆောင်ရွက်ရာတွင် တိုက်ရိုက်ပါဝင်သည့် လက်အောက်ခံကုမ္ပဏီများရှိလျှင်
                        အဆိုပါ ကုမ္ပဏီများ၏ အမည်ကိုဖော်ပြရန် </span><span class="en"> (Fellow/ Affiliate Investing
                        company’s)</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="errorAffiliate">

                </div>
                <div class="row">
                    <input type="text" hidden id="com_id" name="com_id" />
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အမည်</span><span class="en">Name </span></label>
                            <input class="form-control affiliateName mt-2" name="affiliateName">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label class="mb-2 required"><span class="mm"> ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ </span><span
                                    class="en"> Incorporated Country </span></label>
                            <select class="form-control affiliateCountry fellow_search" name="affiliateCountry">
                                <option value="">Select</option>
                                @foreach ($countries as $result)
                                    <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                @endforeach
                            </select>

                        </fieldset>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary add_affiliate">Save changes</button>
            </div>
        </div>
    </div>
</div>
