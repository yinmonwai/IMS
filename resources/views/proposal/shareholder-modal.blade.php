<div id="shareholder_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm"> အစုရှယ်ယာရှင် ၏
                        အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="errorShareholder"></div>

                <div class="row">
                    <input id="share_id" type="text" hidden name="share_id">
                    <div class="col form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span><span
                                    class="en">
                                    Organization Type </span></label>
                            <select id="InCoGo" class="form-control shareHolderType" name="shareHolderType">
                                <option value="Individual">Individual</option>
                                <option value="Company">Company</option>
                                <option value="Government">Government</option>
                            </select>

                        </fieldset>
                    </div>
                    <div id="individualName" class="col form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အမည် </span><span class="en">Name
                                </span></label>
                            <input class="form-control shareHolderName" name="shareHolderName">
                        </fieldset>
                    </div>

                    <div id="shareComName" class="col form-group d-none">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ကုမ္ပဏီအမည် </span><span class="en">Company
                                    Name
                                </span></label>
                            <input class="form-control shareCompanyName" name="shareCompanyName">
                        </fieldset>
                    </div>

                    <div id="shareGovName" class="col form-group d-none">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အစိုးရဌာနအမည် </span><span
                                    class="en">Government
                                    Department/Organization </span></label>
                            <input class="form-control shareGovernmentName" name="shareGovernmentName">
                        </fieldset>
                    </div>
                </div>
                <div id="shareIndividual" class="row mt-3">
                    <div id="nationlityDiv" class="col-6 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm"> နိုင်ငံသား </span><span class="en">
                                    Nationality </span></label>
                            <select id="shareNationality" class="form-control shareNationality" name="shareNationality">
                                <option value="">Select</option>
                                @foreach ($nationality as $result)
                                    <option value="{{ $result->id }}">{{ $result->NationalityName }}</option>
                                @endforeach
                            </select>

                        </fieldset>
                    </div>
                    {{-- <div class="col form-group " id="countryNaing">
						<fieldset class="form-group">
							<label ><span class="mm"> နိုင်ငံ </span><span class="en"> Country</span></label>
							<select class="form-control country1" id="country1" name="country1" >
								<option value="">Select</option>
								@foreach ($countries as $result)
								<option value="{{$result->id}}">{{$result->CountryName}}</option>
								@endforeach
							</select>

						</fieldset>
					</div> --}}
                    <div id="nrcDiv" class="col-6 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">
                                    နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ် </span><span
                                    class="en">NRC No./Passport No. </span></label>
                            <input class="form-control sharePassport" name="sharePassport">
                        </fieldset>
                    </div>
                </div>
                <div id="shareComRegNo" class="row d-none mt-3">
                    <div class="col-4 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ် </span><span
                                    class="en">Company
                                    Registration Number </span></label>
                            <input class="form-control shareCompanyRegNo" name="shareCompanyRegNo">
                        </fieldset>
                    </div>
                    <div class="col-4 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်သည့်ရက်စွဲ </span><span
                                    class="en">Company
                                    Registration Date </span></label>
                            <input type="date" class="form-control shareCompanyRegDate" name="shareCompanyRegDate">
                        </fieldset>
                    </div>
                    <div class="col-4 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm"> နိုင်ငံ </span><span class="en"> Country
                                </span></label>
                            <select id="country2" class="form-control country2" name="country2">
                                <option value="">Select</option>
                                @foreach ($countries as $result)
                                    <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div>
                <div id="shareGov" class="row d-none mt-3">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊
                                    မြို့နယ်၊ မြို့၊
                                    နိုင်ငံ) </span><span class="en"> Detail Address </span></label>
                            <br />
                            <textarea class="form-control shareGovAddress" name="shareGovAddress"></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ရှယ်ယာအရေအတွက် </span><span
                                    class="en">Number of
                                    Share </span></label>
                            <input class="form-control shareQty mt-2" type="number" name="shareQty" required>
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ရှယ်ယာအချိုး </span><span
                                    class="en">Share Ratio
                                </span></label>
                            <input type="number" class="form-control shareRatio mt-2" name="shareRatio" step="any" required>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">တစ်စုနှုန်းထား </span><span
                                    class="en">Share issued
                                    price </span></label>
                            <input class="form-control shareRate mt-2" type="number" name="shareRate" required>
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">စုစုပေါင်းတန်ဖိုး </span><span
                                    class="en">Total
                                    Amount </span></label>
                            <input class="form-control shareTotal mt-2" type="number" name="shareTotal" required readonly>
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ငွေကြေးပုံစံ </span><span
                                    class="en">Currency
                                </span></label>
                            <select id="currency1" class="form-control currency mt-2" name="currency" required>
                                <option value="">Select</option>
                                @foreach ($currencies as $result)
                                    <option value="{{ $result->id }}">{{ $result->type }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <x-yes-no class="mt-2" name="hasUltimateShareholder" data-yes-target="ultimate_shareholder">
                        <x-slot name="title">
                            <span class="en">Has Ultimate Investor?</span>
                            <span class="mm">အဆင့်အမြင့်ဆုံး ရင်းနှီးမြုပ်နှံသူ ရှိပါသလား?</span>
                        </x-slot>
                    </x-yes-no>
                    <div id="ultimate_shareholder" class="d-none">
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
                                    <label class="required"><span
                                            class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည် </span><span
                                            class="en">Ultimate Investor Name </span></label>
                                    <input id="ultiInvest" type="text" class="form-control ultiInvest"
                                        name="ultiInvest">
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required"><span
                                            class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ </span><span
                                            class="en">Ultmate Investor Country </span></label>
                                    <select id="ultiC" class="form-control ultiCountry" name="ultiCountry">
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
                                <input id="incash" type="number" class="form-control amout" name="incash">
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group totalForm">
                                <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="en">In
                                        Kind</span></label>
                                <input id="inkind" type="number" class="form-control amout" name="inkind">
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group totalForm">
                                <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                        class="en">Loan</span></label>
                                <input id="loan" type="number" class="form-control amout" name="loan">
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                        class="en">Total Currency</span></label>
                                <input id="ckltotal" class="form-control total" disabled Number of Share
                                    type="number" name="ckltotal">
                            </fieldset>
                        </div>
                        <div class="col-4 mt-2">
                            <fieldset class="form-group">
                                <label><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency
                                    </span></label>
                                <select id="currency2_id" class="form-control currency mt-2" name="currency">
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
                                <input id="totalpercent" type="number" oninput="Percentvalidate()" step="any"
                                    class="form-control total" name="totalpercent">
                            </fieldset>
                        </div>
                        <div class="mt-2">
                            <p id="overText" class="float-end text-danger" style="font-size: 0.8rem;"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button id="button100" type="button" class="btn btn-primary add_shareHolder">Save
                    Changes</button>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $('.totalForm').on('input', '.amout', function() {
            var totalSum = 0;
            $('.totalForm .amout').each(function() {
                var inputValue = $(this).val();
                if ($.isNumeric(inputValue)) {
                    totalSum += parseFloat(inputValue);
                }
            });
            $('#ckltotal').val(totalSum);
            let totalValue = $('#ckltotal').val();
            $('#overText').html('');
            $('#button100').prop('disabled', false);
        });

        function Percentvalidate() {
            $('#totalpercent').val();
            let totalValue = $('#totalpercent').val();
            let Over100 = "* Total value of In Cash, In Kind and Loan must not exceed 100%"
            if (totalValue > 100) {
                $('#overText').html(Over100);
                $('#button100').prop('disabled', true);
            } else {
                console.log("Lower the 100");
                $('#overText').html('');
                $('#button100').prop('disabled', false);
            }
        };

        $('.shareQty, .shareRate').on('input', function() {
            var qtyValue = $('.shareQty').val();
            var rateValue = $('.shareRate').val();

            if (qtyValue !== '' && rateValue !== '') {
                var result = parseFloat(qtyValue) * parseFloat(rateValue);
                $('.shareTotal').val(result);
            }
        });


    </script>
@endpush
