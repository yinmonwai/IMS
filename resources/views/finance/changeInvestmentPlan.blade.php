@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .border {
            padding: 10px 12px;
            border: 1px solid #7a7a52 !important;
        }

        .formborder {
            padding: 10px 25px;
            border: 1px solid #7a7a52 !important;
        }
    </style>

    <div class="container">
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
                    <p class="my-5 fw-bold text-end">BO24</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Investment Plan Change</b></span>
                <span class="mm"><b>ရင်နှီးမြှုပ်နှံမှုထည့်ဝင်မှုပုံစံပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြခြင်း ။</b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('investmentPlanChangeStore') }}" class="formborder" method="post"
            enctype="multipart/form-data">
            @csrf
            <br>

            <div class="row mt-3">
                @error('total')
                    <div class="error mb-4">
                        <ul class="alert alert-danger alert-dismissible">
                            <li>{{ $message }}</li>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </ul>

                    </div>
                @enderror
                <div class="col-md-12 table-responsive">
                    <h6> <b> <span class="mm">ခွင့်ပြုမိန့်ပါရင်းနှီးမြှုပ်နှံမှုပမာဏ</span> <span
                                class="en">Investment Amount as approved by MIC </span> </b> </h6>
                                <table class="table table-bordered text-center mt-3">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 20%">
                                                <span class="mm">အမျိုးအစား</span> <span class="en">Categories</span>
                                            </th>
                                            <th rowspan="1" colspan="2" style="width: 30%">
                                                <span class="mm">မူလထည့်ဝင်မှုပုံစံ</span> <span class="en">Original
                                                    Investment Plan</span>
                                            </th>
                                            <th rowspan="1" colspan="2" style="width: 30%">
                                                <span class="mm">ပြင်ဆင်မည့်ထည့်ဝင်မှုပုံစံ</span> <span
                                                    class="en">IInvestment Plan to be Change</span>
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
                                                <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="en">Total Amount
                                                    in Myanmar</span>
                                            </th>
                                            <th colspan="1">
                                                <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ </span> <span class="en">Total Amount
                                                    in Myanmar</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="otherCapital">
                                        <tr>
                                            <td> <span class="mm">ငွေသား </span> <span class="en">Cash and
                                                    Equivalents</span> </td>
                                            <td>{{ $profile->capital->cashMMK }}</td>
                                            <td>{{ $profile->capital->cashUSD }}</td>

                                            <td><input type="number" class="form-control mmk" min="0" name="cashMMK" value={{old('cashMMK')}}
                                                    step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0" name="cashUSD" value={{old('cashUSD')}}
                                                    step="0.001"></td>


                                        </tr>
                                        <tr>
                                            <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span
                                                    class="en"> Machinery and Equipment</span></td>
                                            <td>{{ $profile->capital->machineMMK }}</td>
                                            <td>{{ $profile->capital->machineUSD }}</td>

                                            <td><input type="number" class="form-control mmk" min="0" name="machineMMK" value={{old('machineMMK')}}
                                                    step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0" name="machineUSD" value={{old('machineUSD')}}
                                                    step="0.001"></td>

                                        </tr>
                                        <tr>
                                            <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="en"> Raw
                                                    Materials</span></td>
                                            <td>{{ $profile->capital->rawMMK }}</td>
                                            <td>{{ $profile->capital->rawUSD }}</td>

                                            <td><input type="number" class="form-control mmk" min="0" name="rawMMK" value={{old('rawMMK')}}
                                                    step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0" name="rawUSD" value={{old('rawUSD')}}
                                                    step="0.001"></td>

                                        </tr>
                                        <tr>
                                            <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                                    class="en">Construction Materials</span> </td>
                                            <td>{{ $profile->capital->constructionMMK }}</td>
                                            <td>{{ $profile->capital->constructionUSD }}</td>

                                            <td><input type="number" class="form-control mmk" min="0"
                                                    name="constructionMMK" value={{old('constructionMMK')}} step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0"
                                                    name="constructionUSD" value={{old('constructionUSD')}} step="0.001"></td>

                                        </tr>
                                        <tr>
                                            <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="en">Vehicles</span>
                                            </td>
                                            <td>{{ $profile->capital->vehicleMMK }}</td>
                                            <td>{{ $profile->capital->vehicleUSD }}</td>

                                            <td><input type="number" class="form-control mmk" min="0" name="vehicleMMK" value={{old('vehicleMMK')}}
                                                    step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0" name="vehicleUSD" value={{old('vehicleUSD')}}
                                                    step="0.001"></td>

                                        </tr>
                                        <tr>
                                            <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span> <span
                                                    class="en">Land and Building</span></td>
                                            <td>{{ $profile->capital->buildingMMK }}</td>
                                            <td>{{ $profile->capital->buildingUSD }}</td>
                                            <td><input type="number" class="form-control mmk" min="0" name="buildingMMK" value={{old('buildingMMK')}}
                                                    step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0" name="buildingUSD" value={{old('buildingUSD')}}
                                                    step="0.001"></td>

                                        </tr>
                                        <tr>
                                            <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> <span
                                                    class="en">Furniture and Fixtures</span> </td>
                                            <td>{{ $profile->capital->furnitureMMK }}</td>
                                            <td>{{ $profile->capital->furnitureUSD }}</td>
                                            <td><input type="number" class="form-control mmk" min="0" name="furnitureMMK" value={{old('furnitureMMK')}}
                                                    step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0" name="furnitureUSD" value={{old('furnitureUSD')}}
                                                    step="0.001"></td>

                                        </tr>
                                        <tr>
                                            <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                                    မူပိုင်ခွင့်
                                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span
                                                    class="en">Itellectual property rights under any laws</span> </td>
                                            <td>{{ $profile->capital->intellectualUSD }}</td>
                                            <td>{{ $profile->capital->intellectualMMK }}</td>
                                            <td><input type="number" class="form-control mmk" min="0"
                                                    name="intellectualMMK" value={{old('intellectualMMK')}} step="0.001"></td>
                                            <td><input type="number" class="form-control usd" min="0"
                                                    name="intellectualUSD" value={{old('intellectualUSD')}} step="0.001"></td>
                                        </tr>
                                        @foreach ($otherCapital as $result)
                                            <tr>
                                                <td>{{ $result->description }} </td>
                                                <td>{{ $result->otherMMK }}</td>
                                                <td>{{ $result->otherUSD }}</td>

                                                <td><input type="number" class="form-control mmk" min="0"
                                                        value="{{old('otherMMK' . $result->id)}}" name="otherMMK{{ $result->id }}" step="0.001"></td>
                                                <td><input type="number" class="form-control usd" min="0"
                                                        value="{{old('otherUSD' . $result->id)}}" name="otherUSD{{ $result->id }}" step="0.001"></td>

                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td>
                                                <span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total Value</span>
                                            </td>
                                            @php
                                                $othercapital = $otherCapital->sum('otherMMK');
                                                $othercapital1 = $otherCapital->sum('otherUSD');

                                                $cash = $profile->capital->cashMMK;
                                                $machine = $profile->capital->machineMMK;
                                                $raw = $profile->capital->rawMMK;
                                                $construction = $profile->capital->constructionMMK;
                                                $vehicle = $profile->capital->vehicleMMK;
                                                $building = $profile->capital->buildingMMK;
                                                $furniture = $profile->capital->furnitureMMK;
                                                $intellectual = $profile->capital->intellectualMMK;

                                                $cash1 = $profile->capital->cashUSD;
                                                $machine1 = $profile->capital->machineUSD;
                                                $raw1 = $profile->capital->rawUSD;
                                                $construction1 = $profile->capital->constructionUSD;
                                                $vehicle1 = $profile->capital->vehicleUSD;
                                                $building1 = $profile->capital->buildingUSD;
                                                $furniture1 = $profile->capital->furnitureUSD;
                                                $intellectual1 = $profile->capital->intellectualUSD;

                                                $totalMMK = 0;
                                                $totalUSD = 0;
                                                $totalUSD += $cash1 + $machine1 + $raw1 + $construction1 + $vehicle1 + $building1 + $furniture1 + $intellectual1 + $othercapital1;
                                                $totalMMK += $cash + $machine + $raw + $construction + $vehicle + $building + $furniture + $intellectual + $othercapital;
                                            @endphp
                                            <td>
                                                <input step="0.001" type="number" min="0" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                                                class="form-control text-center" name="totalMMK" value="{{$totalMMK}}" readonly>
                                            </td>
                                            <td>
                                                <input step="0.001" type="number" min="0" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                                                class="form-control text-center" name="totalUSD" value="{{$totalUSD}}" readonly>
                                            </td>
                                            <td>
                                                <input step="0.001" type="number" min="0" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                                                class="form-control totalMMK" name="totalMMK1" readonly>
                                            </td>
                                            <td>
                                                <input step="0.001" type="number" min="0" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                                                class="form-control totalUSD" name="totalUSD1" readonly>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td colspan="4">
                                                <span class="mm">အခြား</span> <span class="en">Other items</span>
                                                <button type="button" class="btn btn-sm btn-success ms-3 "
                                                    onclick="addCapitalOther()"><i class="fa fa-plus-circle"></i> <span
                                                        class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></button>
                                            </td>
                                            <td colspan="3">

                                            </td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Amend Reason
                            </span></label>
                        <br />
                        <textarea class="form-control" name="amendReason" required>{{old('amendReason')}}</textarea>
                    </fieldset>
                </div>
            </div>

            <div class=" mt-3">
                <div class="row">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Cover Letter </span>
                            <span class="mm">ကုမ္ပဏီမှလျှောက်ထားသည့်စာ </span>
                        </label>
                        <input type="file" class="form-control mt-1" name="CVAttach" required
                            accept="application/pdf">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Board of Directors' resolution </span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input type="file" class="form-control mt-1" name="bod" required
                            accept="application/pdf">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for=""><span
                                class="mm">ယခင်ရင်နှီးမြှုပ်နှံမှုထည့်ဝင်မှုပုံစံပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span
                                class="en">Previous Investment Plan Amend </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend" accept="application/pdf">
                        <small style="color: red;"><span
                                class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span
                                class="en">If no previous Investment Plan Amend (No need to attach a
                                file)</span></small>
                    </div>
                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>
    </div>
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
        $(document).on('input', '.mmk', calcTotalMMK)
            $(document).on('input', '.usd', calcTotalUSD)
            calcTotalMMK()
            calcTotalUSD()
            function calcTotalUSD() {
                var totalUSD = 0;
                $('.usd').each(function() {
                    var value = $(this).val();
                    if ($.isNumeric(value)) {
                        totalUSD += parseFloat(value);
                    }
                })
                $('.totalUSD').val(totalUSD);
            }

            function calcTotalMMK() {
                var totalMMK = 0;
                $('.mmk').each(function() {
                    var value = $(this).val();
                    if ($.isNumeric(value)) {
                        totalMMK += parseFloat(value);
                    }
                })
                $('.totalMMK').val(totalMMK);
            }

    </script>
@endsection
