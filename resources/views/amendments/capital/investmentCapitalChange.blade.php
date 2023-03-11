@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
            border-color: #eae5e5;
        }

        .headfont {
            font-size: 20px;
        }

        p {
            font-size: 16px;
        }

        .marginL {
            margin-left: 60px;
        }
    </style>
    <div class="container" style="width: 90%;margin-bottom:100px;">
        <div class="mb-5">
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">BO22</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Investment Amount Changes</b></span>
                <span class="mm"><b>ရင်းနှီးမြှုပ်နှံမှု ပမာဏ တိုးမြှင့် / လျှော့ချ ခွင့်ပြုပါရန် တင်ပြခြင်း။</b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <div class="tabcontent mb-5" style="margin-bottom:100px;">
            <p class="text-danger"> *ဝန်ကြီးဌာနနှင့်ဖက်ဆက်ဆောင်ရွက်နေသည်ဖြစ်ပါက ဝန်ကြီးဌာနမှတစ်ဆင့် Commission
                သို့တင်ပြရမည်ဖြစ်ပါသည်။ </p>
            {{-- <p class="mt-4 fst-italic ">We hereby apply for approval to amend the investment approved by the Myanmar Investment Commission by providing the following particulars:</p> --}}
            {{-- <p class="mt-4 fst-italic mm">ကျွန်တော်/ကျွန်မသည် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၅၁ (က) နှင့် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဥပဒေ ၂၀၆ တို့အရ နိုင်ငံခြားသားကျွမ်းကျင်သူ အလုပ်လုပ်ခွင့်ကို အောက်ပါအချက်
                အလက်များကို ဖော်ပြ၍ လျှောက်ထားအပ်ပါသည်-</p> --}}
            <br>
            <h4>Investment Capital Change</h4>
            <hr>
            <form action="{{ route('investmentCapitalStore') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label class="mt-3 pe-4 required">
                    <span class="en">Choose Investment Capital Amount Increase or Decrease ? </span>
                    <span class="mm"> မတည်ငွေရင်းပမာဏတိုးမည်လား/လျော့ချမည်လားကိုရွေးချယ်ပါ။ </span>
                </label>

                <input type="radio" id="increaseCaptial" name="capitalChange" value="1" required
                    style="width: 15px; height:15px;">
                <label for="increaseCaptial" style="margin-right: 20px;">
                    <span class="en"> Increase </span>
                    <span class="mm">တိုးမည်လား </span>
                </label>
                <input type="radio" id="decreaseCaptial" name="capitalChange" value="0" required
                    style="width: 15px; height:15px;">
                <label for="decreaseCaptial">
                    <span class="en"> Decrease </span>
                    <span class="mm">လျှော့ချမည်လား</span>
                </label>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <label for=""><span class="mm">ခွင့်ပြုထားသည့်မတည်ငွေရင်းပမာဏ(USD) </span><span
                                class="en">Investment capital Approved By MIC (USD)</span></label>
                        <input type="text" class="form-control mt-2 "
                            value="{{ $profile->capital->ApproveInvestAmountUSD }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="mm">ခွင့်ပြုထားသည့်မတည်ငွေရင်းပမာဏ(MMK) </span><span
                                class="en">Investment capital Approved By MIC (MMK)</span></label>
                        <input type="text" class="form-control mt-2 "
                            value="{{ $profile->capital->ApproveInvestAmountMMK }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="mm">ခွင့်ပြုထားသည့်မတည်ငွေရင်းစုစုပေါင်းပမာဏ </span><span
                                class="en">Total Investment capital Approved By MIC</span></label>
                        <div class="d-flex mt-2">
                            <input type="text" class="form-control   me-2"
                                value="{{ $profile->capital->TotalApproveAmount }}" readonly>
                            <select class="form-control  capitalCurrency" style="width: 75px;" name="currencyCapital"
                                disabled>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}"
                                        {{ $profile->capital->currency_id == $currency->id ? 'selected' : '' }}>
                                        {{ $currency->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row mt-3 increaseAmt d-none">
                    <div class="col-md-4">
                        <label class="required" for=""><span class="mm">တိုးမြှင့်မည့်ပမာဏ(USD) </span><span
                                class="en">Investment capital Approved By MIC (USD) </span></label>
                        <input type="text" class="form-control mt-2 inv_cap_inc investmentCapital" name="increaseUSD">
                    </div>
                    <div class="col-md-4">
                        <label class="required" for=""><span class="mm">တိုးမြှင့်မည့်ပမာဏ(MMK) </span><span
                                class="en">Investment capital Approved By MIC (MMK) </span></label>
                        <input type="text" class="form-control mt-2 inv_cap_inc investmentCapital" name="increaseMMK">
                    </div>
                    <div class="col-md-4">
                        <label class="required" for=""><span class="mm">စုစုပေါင်းတိုးမြှင့်မည့်ပမာဏ </span><span
                                class="en">Total Investment capital Approved By MIC </span></label>
                        <div class="d-flex mt-2">
                            <input type="text" class="form-control inv_cap_inc investmentCapital me-2" name="increaseTotal">
                            <select class="form-control  capitalCurrency" style="width: 75px;" name="currency">
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row mt-3 d-none decreaseAmt ">
                    <div class="col-md-4">
                        <label class="required" for=""><span class="mm">လျော့ချမည့်ပမာဏ(USD) </span><span
                                class="en">Investment capital Approved By MIC (USD) </span></label>
                        <input type="text" class="form-control mt-2 inv_cap_dec investmentCapital" name="decreaseUSD">
                    </div>
                    <div class="col-md-4">
                        <label class="required" for=""><span class="mm">လျော့ချမည့်ပမာဏ(MMK) </span><span
                                class="en">Investment capital Approved By MIC (MMK) </span></label>
                        <input type="text" class="form-control mt-2 inv_cap_dec investmentCapital" name="decreaseMMK">
                    </div>
                    <div class="col-md-4">
                        <label class="required" for=""><span class="mm">စုစုပေါင်းလျော့ချမည့်ပမာဏ </span><span
                                class="en">Total Investment capital Approved By MIC </span></label>
                        <div class="d-flex mt-2">
                            <input type="text" class="form-control inv_cap_dec investmentCapital me-2" name="decreaseTotal">
                            <select class="form-control  capitalCurrency" style="width: 75px;" name="currencyCapital">
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6> <b> <span class="mm">ခွင့်ပြုမိန့်ပါငွေသားရင်းနှီးမြှုပ်နှံမှုပမာဏ</span> <span
                                    class="en">Investment Amount as approved by MIC </span> </b> </h6>
                        <table class="table table-bordered text-center mt-3">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="width: 20%">
                                        <span class="mm">အမျိုးအစား</span> <span class="en">Categories</span>
                                    </th>
                                    <th rowspan="1" colspan="3" style="width: 30%">
                                        <span class="mm">မူလထည့်ဝင်မှုပုံစံ</span> <span class="en">Original
                                            Investment Plan</span>
                                    </th>
                                    <th rowspan="1" colspan="3" style="width: 30%">
                                        <span class="mm">တိုးမြှင့်/လျှော့ချ ထည့်ဝင်မှုပုံစံ</span> <span
                                            class="en">Investment Capital Increase/Decrease Amount</span>
                                    </th>
                                    {{-- <th rowspan="2" style="width: 20%">
                                <span class="mm">စုစုပေါင်းပမာဏ {{$profile->capital->currency_id == 1 ? '(ဒေါ်လာ)': '(မြန်မာကျပ်)'}} </span> <span class="en">Total Amount {{$profile->capital->currency_id == 1 ? '(In USD)': '(In MMK)'}} </span>
                            </th>									 --}}
                                </tr>
                                <tr>
                                    <th colspan="1">
                                        <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="en">Total Amount
                                            in MMK </span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ</span> <span class="en">Total Amount
                                            in USD</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">စုစုပေါင်းပမာဏ
                                            {{ $profile->capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span>
                                        <span class="en">Total Amount
                                            {{ $profile->capital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="en">Total Amount
                                            in Myanmar</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ </span> <span class="en">Total Amount
                                            in Myanmar</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">စုစုပေါင်းပမာဏ
                                            {{ $profile->capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span>
                                        <span class="en">Total Amount
                                            {{ $profile->capital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="otherCapital">
                                <tr>
                                    <td> <span class="mm">ငွေသား </span> <span class="en">Cash and
                                            Equivalents</span> </td>
                                    <td>{{ $profile->capital->cashMMK }}</td>
                                    <td>{{ $profile->capital->cashUSD }}</td>
                                    <td>{{ $profile->capital->cashTotal }}</td>
                                    <td><input type="number" class="form-control " min="0" name="cashMMK"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="cashUSD"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="cashTotal"
                                            value="0"></td>

                                </tr>
                                <tr>
                                    <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span
                                            class="en"> Machinery and Equipment</span></td>
                                    <td>{{ $profile->capital->machineMMK }}</td>
                                    <td>{{ $profile->capital->machineUSD }}</td>
                                    <td>{{ $profile->capital->machineTotal }}</td>
                                    <td><input type="number" class="form-control " min="0" name="machineMMK"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="machineUSD"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="machineTotal"
                                            value="0"></td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="en"> Raw
                                            Materials</span></td>
                                    <td>{{ $profile->capital->rawMMK }}</td>
                                    <td>{{ $profile->capital->rawUSD }}</td>
                                    <td>{{ $profile->capital->rawTotal }}</td>
                                    <td><input type="number" class="form-control " min="0" name="rawMMK"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="rawUSD"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="rawTotal"
                                            value="0"></td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                            class="en">Construction Materials</span> </td>
                                    <td>{{ $profile->capital->constructionMMK }}</td>
                                    <td>{{ $profile->capital->constructionUSD }}</td>
                                    <td>{{ $profile->capital->constructionTotal }}</td>
                                    <td><input type="number" class="form-control " min="0"
                                            name="constructionMMK" value="0"></td>
                                    <td><input type="number" class="form-control " min="0"
                                            name="constructionUSD" value="0"></td>
                                    <td><input type="number" class="form-control " min="0"
                                            name="constructionTotal" value="0"></td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="en">Vehicles</span>
                                    </td>
                                    <td>{{ $profile->capital->vehicleMMK }}</td>
                                    <td>{{ $profile->capital->vehicleUSD }}</td>
                                    <td>{{ $profile->capital->vehicleTotal }}</td>
                                    <td><input type="number" class="form-control " min="0" name="vehicleMMK"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="vehicleUSD"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="vehicleTotal"
                                            value="0"></td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span> <span
                                            class="en">Land and Building</span></td>
                                    <td>{{ $profile->capital->buildingMMK }}</td>
                                    <td>{{ $profile->capital->buildingUSD }}</td>
                                    <td>{{ $profile->capital->buildingTotal }}</td>
                                    <td><input type="number" class="form-control " min="0" name="buildingMMK"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="buildingUSD"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="buildingTotal"
                                            value="0"></td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> <span
                                            class="en">Furniture and Fixtures</span> </td>
                                    <td>{{ $profile->capital->furnitureMMK }}</td>
                                    <td>{{ $profile->capital->furnitureUSD }}</td>
                                    <td>{{ $profile->capital->furnitureTotal }}</td>
                                    <td><input type="number" class="form-control " min="0" name="furnitureMMK"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="furnitureUSD"
                                            value="0"></td>
                                    <td><input type="number" class="form-control " min="0" name="furnitureTotal"
                                            value="0"></td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                            မူပိုင်ခွင့်
                                            စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                            (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span
                                            class="en">Itellectual property rights under any laws</span> </td>
                                    <td>{{ $profile->capital->intellectualUSD }}</td>
                                    <td>{{ $profile->capital->intellectualMMK }}</td>
                                    <td>{{ $profile->capital->intellectualTotal }}</td>
                                    <td><input type="number" class="form-control " min="0"
                                            name="intellectualMMK" value="0"></td>
                                    <td><input type="number" class="form-control " min="0"
                                            name="intellectualUSD" value="0"></td>
                                    <td><input type="number" class="form-control " min="0"
                                            name="intellectualTotal" value="0"></td>
                                </tr>
                                @foreach ($otherCapital as $result)
                                    <tr>
                                        <td>{{ $result->description }} </td>
                                        <td>{{ $result->otherMMK }}</td>
                                        <td>{{ $result->otherUSD }}</td>
                                        <td>{{ $result->otherTotal }}</td>
                                        <td><input type="number" class="form-control " min="0"
                                                name="otherMMK{{ $result->id }}" value="0"></td>
                                        <td><input type="number" class="form-control " min="0"
                                                name="otherUSD{{ $result->id }}" value="0"></td>
                                        <td><input type="number" class="form-control " min="0"
                                                name="otherTotal{{ $result->id }}" value="0"></td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4">
                                        <span class="mm">အခြား</span> <span class="en">Other items</span>
                                        <button type="button" class="btn btn-sm btn-success ms-3 "
                                            onclick="addCapitalOther()"><i class="fa fa-plus-circle"></i> <span
                                                class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></button>
                                    </td>
                                    <td colspan="3">

                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for=""><span class="mm">ငွေလဲလှယ်နှုန်းထား </span><span
                                class="en">Exchange Rate</span></label>
                        <input type="text" class="form-control mt-2 " name="exchangeRate">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label class="required" for="">
                            <span class="mm">အကြောင်းအရင်း</span>
                            <span class="en">Reasons</span>
                        </label>
                        <textarea name="amendReason" id="" cols="30" rows="3" class="form-control mt-2" required></textarea>
                    </div>
                </div>
                <hr>
                <div id="machineIncrease" class="d-none">
                    <label class="mt-3 pe-4"><span class="en"> Do you want to import machineries and equipment when
                            increase investment amount? </span><span class="mm">
                            ရင်းနှီးမြှုပ်နှံမှုတိုးမြှင့်ရာတွင်စက်ကိရိယာများတင်သွင်းလိုပါသလား ?</span></label>
                    <input type="radio" id="machineYes" name="machinery" value="1"
                        style="width: 15px; height:15px;">
                    <label for="machineYes" style="margin-right: 20px;"><span class="en"> Yes </span><span
                            class="mm">Yes </span></label>
                    <input type="radio" id="machineNo" name="machinery" value="0"
                        style="width: 15px; height:15px;" checked>
                    <label for="machineNo"><span class="en"> No </span><span class="mm">No </span></label>
                </div>
                <div class="row d-none mt-3" id="machineList">
                    <label class="text-danger">မတည်ငွေရင်း တိုးချဲ့ခြင်းကြောင့် စက်ကိရိယာများပါတိုးမြှင့်တင်သွင်းလိုပါက
                        Form 6 ပြန်လည်လျှောက်ထားရမည်။ </label>
                    <div class="col-md-12 mt-2">
                        <label for=""><span class="mm">တင်သွင်းမည့်စက်ပစ္စည်းများစာရင်း</span><span
                                class="en">Import Machineries and Equipment List</span></label>
                        <input type="file" class="form-control mt-1 machine" name="increaseMachine">
                    </div>
                </div>
                <div id="loanIncrease" class="d-none">
                    <label class="mt-3 pe-4"><span class="en"> Do you want to increase investment with loan?
                        </span><span class="mm"> ရင်းနှီးမြှုပ်နှံမှုကိုချေးငွေနှင့် တိုးမြှင့်လိုပါသလား
                            ?</span></label>
                    <input type="radio" id="loanYes" name="loan" value="1"
                        style="width: 15px; height:15px;">
                    <label for="loanYes" style="margin-right: 20px;"><span class="en"> Yes </span><span
                            class="mm">Yes </span></label>
                    <input type="radio" id="loanNo" name="loan" value="0"
                        style="width: 15px; height:15px;" checked>
                    <label for="loanNo"><span class="en"> No </span><span class="mm">No </span></label>
                </div>

                <div class="row d-none mt-3" id="loanInfo">
                    <label class="text-danger">မတည်ငွေရင်း တိုးချဲ့ခြင်းကြောင့် ချေးငွေတိုးမြှင့်လိုပါက
                        ချေးငွေပမာဏတိုးမြှင့်ခြင်းကို ပြန်လည်လျှောက်ထားရမည်။ </label>
                    <div class="col-md-12 mt-2">
                        <label for=""><span class="mm">ချေးငွေသဘောတူညီချက်စာချုပ်မူကြမ်း</span><span
                                class="en">Copy of loan agreement draft with repayment schedule</span></label>
                        <input type="file" class="form-control mt-1 loan" name="increaseLoan">
                    </div>
                </div>
                <hr>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Cover Letter (Reason Details) </span><span
                                class="mm">ကုမ္ပဏီတင်ပြစာ (အကြောင်းပြချက်ပြည့်စုံစွာဖြင့်တင်ပြရန်) </span></label>
                        <input type="file" class="form-control mt-1" name="coverLetter" required>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">ဒါရိုက်တာအဖွဲ့ဆုံးဖြတ်ချက် (မူရင်း) </span><span
                                class="en">Board of Directors’ Resolution (Original) </span></label>
                        <input type="file" class="form-control mt-1" name="bod" required>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">ရင်းနှီးမြှုပ်နံမှုပုံစံ (ပြင်ဆင်ချက်) </span><span
                                class="en">Investment Plan to be attached (Revised) </span></label>
                        <input type="file" class="form-control mt-1" name="formOfInvest" required>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span
                                class="mm">ထည့်ဝင်ပြီးရင်းနှီးမြုပ်နှံမှုပုံစံ(ဇယားဖြင့်) </span><span
                                class="en">Amount of Capital that hase already invested(with table) </span></label>
                        <input type="file" class="form-control mt-1" name="investedCapital" required>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6 d-none" id="machineDecrease">
                        <label class="required" for="">
                            <span class="mm">မူလနှင့်တင်သွင်းပြီး၊ကျန်ရှိသည့်စက်ပစ္စည်းစာရင်း </span>
                            <span class="en">Balance Of Machinery List </span>
                        </label>
                        <input type="file" class="form-control mt-1 decreaseMachineList" name="balanceMachine">
                    </div>
                </div>
                <hr>
                <div class="mt-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back()" class="btn btn-outline-danger">Cancel</button>
                </div>
            </form>
        </div>
        <br>
    </div>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
@section('scripts')
    <script>
        // Dynamic Attachment Form
        var i = 1;
        const otherCapital = document.getElementById("otherCapital");

        function addCapitalOther() {
            otherCapital.insertAdjacentHTML("beforeend",
                `
        <tr id='dynamic-attach-input-${i}'>
            <td colspan="4"><input type="text" class="form-control "  name="otherDescription[]" required> </td>
            <td><input type="number" class="form-control " min="0" name="otherCapitalMMK[]" ></td>
            <td><input type="number" class="form-control " min="0" name="otherCapitalUSD[]" ></td>
            <td class="d-flex">
                <input type="number" class="form-control " min="0" name="otherCapitalTotal[]" required>
            <button type='button' onclick="deleteDyanmicAttach2('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button></td>
        </tr>
        `);

            i++;
        }

        function deleteDyanmicAttach2(id) {
            otherCapital.removeChild(document.getElementById(id));
        }
    </script>
    <script>
        $(document).ready(function() {
            $("input[name='capitalChange']").click(function() {
                if ($("#increaseCaptial").is(":checked")) {
                    $(".increaseAmt,#machineIncrease,#loanIncrease").removeClass('d-none');
                    $("#machineDecrease,.decreaseAmt").addClass('d-none');
                    $('.decreaseAmt').find("input").val("");
                    $('.decreaseMachineList,#decrease').removeAttr('required');
                    $('#increase').attr('required', true);
                    $('#total').val("");
                    //add and remove required for increase and decrease
                        $('.inv_cap_inc').attr('required','true');
                        $('.inv_cap_dec').removeAttr('required');
                } else {
                    $("#loanInfo,#machineList,#loanIncrease,.increaseAmt,#machineIncrease").addClass(
                        'd-none');
                    $(".decreaseAmt,#machineDecrease").removeClass('d-none');
                    $('.increaseAmt').find("input").val("");
                    $('.decreaseMachineList,#decrease').attr('required', true);
                    $('#increase').removeAttr('required');
                    $('#total').val("");
                    //add and remove required for increase and decrease
                        $('.inv_cap_dec').attr('required','true');
                        $('.inv_cap_inc').removeAttr('required');
                }
            });
            $("input[name='machinery']").click(function() {
                if ($("#machineYes").is(":checked")) {
                    $("#machineList").removeClass('d-none');
                    $('.machine').attr('required', true);

                } else {
                    $('.machine').removeAttr('required');
                    $("#machineList").addClass('d-none');
                    $('#machineList').find("input").val("");
                }
            });
            $("input[name='loan']").click(function() {
                if ($("#loanYes").is(":checked")) {
                    $("#loanInfo").removeClass('d-none');
                    $('.loan').attr('required', true);
                } else {
                    $('.loan').removeAttr('required');
                    $("#loanInfo").addClass('d-none');
                    $('#loanInfo').find("input").val("");
                }
            });

        });
    </script>
@endsection
