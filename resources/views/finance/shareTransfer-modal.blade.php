    {{-- share holder information --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="investment_company" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addInvestCom" method="POST">
                    @csrf
                    <div class="modal-body ">
                        <div id="errorInvest">
                        </div>
                        <input type="hidden" id="id" name="id" value="">
                        <div class="row">
                            <div class="col form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span><span class="en">
                                            Organization Type </span></label>
                                    <select class="form-control shareHolderType" name="type">
                                        <option value="Individual">Individual</option>
                                        <option value="Company">Company</option>
                                        <option value="Government">Government</option>
                                    </select>

                                </fieldset>
                            </div>
                            <div class="col form-group" id="individualName">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အမည် </span><span class="en">Name </span></label>
                                    <input type="text" class="form-control shareHolderName" id="shareHolderName" name="shareHolderName">
                                </fieldset>
                            </div>

                            <div class="col form-group d-none" id="shareComName">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီအမည်</span><span class="en">Company Name
                                        </span></label>
                                    <input type="text" class="form-control" id="shareCompanyName" name="shareCompanyName">
                                </fieldset>
                            </div>

                            <div class="col form-group d-none" id="shareGovName">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အစိုးရဌာနအမည်</span><span class="en">Government
                                            Department/Organization</span></label>
                                    <input type="text" class="form-control" id="shareGovernmentName" name="shareGovernmentName">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3 " id="shareIndividual">
                            <div class="col-6 form-group ">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm"> နိုင်ငံသား </span><span class="en">
                                            Nationality</span></label>
                                    <select class="form-control shareNationality" id="shareNationality" name="shareNationality">
                                        <option value="">Select</option>
                                        @foreach ($nationality as $result)
                                            <option value="{{ $result->id }}">{{ $result->NationalityName }}</option>
                                        @endforeach
                                    </select>

                                </fieldset>
                            </div>
                            <div class="col-6 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">
                                            နိုင်ငံသားမှတ်ပုံတင်အမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ်</span><span class="en">NRC
                                            No./Passport No.</span></label>
                                    <input type="text" class="form-control" id="sharePassport" name="sharePassport">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row d-none mt-3" id="shareComRegNo">
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span><span
                                            class="en">Registration Number </span></label>
                                    <input type="text" class="form-control" id="shareCompanyRegNo" name="shareCompanyRegNo">
                                </fieldset>
                            </div>
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span><span
                                            class="en">Company Registration Date </span></label>
                                    <input type="date" class="form-control" id="shareCompanyRegDate" name="shareCompanyRegDate">
                                </fieldset>
                            </div>
                            <div class="col-4 form-group ">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm"> နိုင်ငံ </span><span class="en">
                                            Country</span></label>
                                    <select class="form-control Country2" id="country2" name="country2">
                                        <option value="">Select</option>
                                        @foreach ($countries as $result)
                                            <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                        @endforeach
                                    </select>

                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3 d-none" id="shareGov">
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊
                                            နိုင်ငံ)</span><span class="en"> Detail Address</span></label> <b
                                        class="text-danger">*</b>
                                    <br />
                                    <textarea class="form-control" id="shareGovAddress" name="shareGovAddress"></textarea>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အရေအတွက်</span><span class="en">Number of
                                            Share</span></label>
                                    <input type="number" min="0" step="0.01" class="form-control shareqty mt-2" id="shareQty" name="shareQty" required>
                                </fieldset>
                            </div>

                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ရှယ်ယာအချိုး</span><span class="en">Share Ratio
                                        </span></label>
                                    <input type="number" min="0" step="0.01" class="form-control shareratio mt-2" id="shareRatio" name="shareRatio" required>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">တစ်စုနှုန်းထား</span><span class="en">Share issued
                                            price</span></label>
                                    <input type="number" min="0" step="0.01" class="form-control sharerate  mt-2" id="shareRate" name="shareRate" required>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total
                                            Amount</span></label>
                                    <input type="number" min="0" step="0.01" class="form-control sharetotal mt-2" id="shareTotal" name="shareTotal" required>
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <label class="required"><span class="mm"> ငွေကြေးပုံစံ </span><span class="en">
                                        Currency</span></label>
                                <select class="form-control currency mt-2" id="currency" name="currency" required>
                                    <option value="">Select</option>
                                    @foreach ($currencies as $result)
                                        <option value="{{ $result->id }}">{{ $result->type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div id="ultimate_shareholder">
                            <div class="row mt-3">
                                <div class="col-12 mt-3">
                                    <fieldset class="form-group">
                                        <h5>
                                            <span class="mm">အဆင့်အမြင့်ဆုံး ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
                                            <span class="en">Ultimate Investor's Information</span>
                                        </h5>
                                        <hr style="color: green;" />
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6 mt-3">
                                    <fieldset class="form-group">
                                        <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည် </span><span class="en">Ultimate Investor Name </span></label>
                                        <input type="text" class="form-control ultiInvest" id="ultiInvest" name="ultiInvest" required>
                                    </fieldset>
                                </div>
                                <div class="col-6 mt-3">
                                    <fieldset class="form-group">
                                        <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ</span><span class="en">Ultmate Investor Country</span></label>
                                        <select class="form-control ultiCountry" id="ultiCountry" name="ultiCountry" required>
                                            <option value="">Select</option>
                                            @foreach ($countries as $result)
                                                <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <h5>
                                        <span class="mm">အစုရှယ်ယာရှင်၏ ရင်းနှီးမြှုပ်နှံမှု ထည့်ဝင်မှု စာရင်း</span>
                                        <span class="en">List of shareholder's investment contributions</span>
                                    </h5>
                                    <hr style="color: green;" />
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေသားထည့်ဝင်မှု</span><span class="en">In
                                            Cash</span></label>
                                    <input type="number" class="form-control amout" id="incash" name="incash">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="en">In
                                            Kind</span></label>
                                    <input type="number" class="form-control amout" id="inkind" name="inkind">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                            class="en">Loan</span></label>
                                    <input type="number" class="form-control amout" id="loan" name="loan">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                            class="en">Total Currency</span></label>
                                    <input class="form-control total" disabled type="number" id="ckltotal" name="ckltotal">
                                    <input class="total" type="hidden" id="ckltotal1" name="ckltotal1">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency
                                        </span></label>
                                    <select class="form-control currency2 mt-2" id="currency2_id" name="currency2_id">
                                        <option value="">Select</option>
                                        @foreach ($currencies as $result)
                                            <option value="{{ $result->id }}">{{ $result->type }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​မှု(%)</span><span
                                            class="en">Total %</span></label>
                                    <input type="number" oninput="Percentvalidate()" class="form-control total" id="totalpercent" name="totalpercent">
                                </fieldset>
                            </div>
                            <div class="mt-2">
                                <p id="overText" class="float-end text-danger" style="font-size: 0.8rem;"></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary add_shareTransfer">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
