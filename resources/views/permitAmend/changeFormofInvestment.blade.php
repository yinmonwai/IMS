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
        <div class="mb-5 row">
            <div class="col-6">
                <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br /> &nbsp;
                        &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman </span> <br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment Commission</span><span
                            class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            </div>
            <div class="col-6">
                <p class="my-5 fw-bold text-end">IA4</p>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Change Form Of Investment</b></span>
                <span class="mm"><b>ရင်းနှီးမြှုပ်နှံမှုပုံစံပြောင်းလဲခွင့်ပြုပါရန်တင်ပြခြင်း ။</b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('formOfInvest.amendment.store') }}" class="formborder" method="post"
            enctype="multipart/form-data">
            @csrf
            <p class="text-danger">
                <span class="en">*If faxing with the ministry, it must be submitted to the Myanmar Investment Commission through the relevant ministry.</span>
                <span class="mm">
                    *ဝန်ကြီးဌာနနှင့်ဖက်ဆက်ဆောင်ရွက်နေသည်ဖြစ်ပါက သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့်
                    မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင် သို့တင်ပြရမည်ဖြစ်ပါသည်။
                </span>
            </p>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label for=""><span class="en">Proposal Per Form Of Investment </span><span
                            class="mm">အဆိုပြုချက်ပါ ရင်းနှီးမြှုပ်နှံမှုပုံစံ</span></label>
                    <input type="text" class="form-control mt-1 mm" value="{{ $profile->investment_type?->descriptionNameMM }}" disabled>
                    <input type="text" class="form-control mt-1 en" value="{{ $profile->investment_type?->descriptionNameENG }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Form Of Investment </span><span class="mm">ပြောင်းလဲမည့်
                            ရင်းနှီးမြှုပ်နှံမှုပုံစံ </span></label>
                    <select name="comFormOfInvest" id="comFormOfInvest" class="form-control comFormOfInvest" required>
                        <option value="">Select</option>
                        @foreach ($formOfInvestment as $result)
                            <option data-lang_mm="{{ $result->descriptionNameMM }}" data-lang_en="{{ $result->descriptionNameENG }}" value="{{ $result->id }}">{{ $result->descriptionNameMM }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <div class="row @if (!$profile->romc)
                        d-none
                        @endif">
                        <div id="RomcDiv0" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နံမှုရာခိုင်နှုန်း</span>
                                    <span class="en">Ratio Of Myanmar Citizen</span></label>
                                <input type="number" name="romc0" class="form-control romcInput0" disabled
                                    value="{{ $profile->romc }}" min="1" max="99">
                            </fieldset>
                        </div>
                        <div id="RofiDiv0" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုရာခိုင်နှုန်း</span><span
                                        class="en">Ratio Of Foreign Investment</span></label>
                                <input type="number" name="rofi0" class="form-control rofiInput0" disabled
                                    value="{{ $profile->rofi }}" min="1" max="99">
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div id="RomcDiv" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နံမှုရာခိုင်နှုန်း</span>
                                    <span class="en">Ratio Of Myanmar Citizen</span></label>
                                <input type="number" name="romc" class="form-control inv_ratio romcInput"
                                    value="{{ $profile->romc }}" min="1" max="99"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                        <div id="RofiDiv" class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုရာခိုင်နှုန်း</span><span
                                        class="en">Ratio Of Foreign Investment</span></label>
                                <input type="number" name="rofi" class="form-control inv_ratio rofiInput"
                                    value="{{ $profile->rofi }}" min="1" max="99"
                                    {{ $profile->status == 2 ? 'disabled' : '' }}>
                            </fieldset>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Amend Reason
                            </span></label>
                        <br />
                        <textarea required class="form-control" name="amendReason"></textarea>
                    </fieldset>
                </div>
            </div>
            <div class=" mt-3">
                <div class="row">
                    <div class="col-md-4">
                        <label class="required" for=""><span class="en">Cover Letter </span><span
                                class="mm">ကုမ္ပဏီမှလျှောက်ထားသည့်စာ
                            </span></label>
                        <input required type="file" class="form-control mt-1" name="CVAttach">
                    </div>
                    <div class="col-md-4">
                        <label class="required" for=""><span class="en">Board of Directors' resolution </span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input required type="file" class="form-control mt-1" name="bod">
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="en">Amendment of JV agreement (Draft is acceptable)
                            </span><span class="mm">ဖက်စပ်သဘောတူစာချုပ်ပြင်ဆင်ချက် (မူကြမ်း) </span></label>
                        <input type="file" class="form-control mt-1" name="jointVenture">
                        <small style="color: red;">
                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှုအမျိုးအစားကို ရာခိုင်နှုန်းပြည့်နိုင်ငံခြား/ မြန်မာနိုင်ငံသားမှ ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှုသို့ ပြောင်းလဲခြင်း ဖြစ်ပါက</span>
                            <span class="en">If type of investment change from Wholly Foreign/Myanmar change to JV</span>
                        </small>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <label for=""><span
                                class="mm">ယခင်ရင်းနှီးမြှုပ်နှံမှုပုံစံပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span
                                class="en">Previous Form of Investment Amend </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend">
                        <small style="color: red;">
                            <span class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span>
                            <span class="en">If no previous form of investment amend (No need to attach a file)</span>
                        </small>
                    </div>

                    <div class="col-md-4">
                        <label for=""><span class="en">Documents required for share transfer process (Draft is
                                acceptable) </span><span class="mm">အစုရှယ်ယာလွှဲပြောင်းခြင်းဆိုင်ရာ လိုအပ်သည့်
                                စာရွက်စာတမ်းများ </span></label>
                        <input type="file" class="form-control mt-1" name="shareTransfer">
                        <small style="color: red;">
                            <span class="mm">အစုရှယ်ယာ လွှဲပြောင်းခြင်းကြောင့် ရင်းနှီးမြှုပ်နှံမှုပုံစံပြင်ဆင်ခြင်းဖြစ်ပါက</span>
                            <span class="en">If Share transfer process is involved in the change of type of investment</span>
                        </small>
                    </div>

                    <div class="col-md-4 mt-3">
                        <label for=""><span class="en">Recommendation letter for the clearance of taxes
                            </span><span class="mm">အခွန်ကင်းရှင်းကြောင်းထောက်ခံချက်
                            </span></label>
                        <input type="file" class="form-control mt-1" name="taxFree">
                        <small class="form-text" style="color: red;">
                            <span class="en">including commitment letter for capital gain tax if necessary</span>
                            <span class="mm">လိုအပ်ပါကအခြေပစ္စည်းလွှဲပြောင်းရောင်းချ ခြင်း၊ လဲလှယ်ခြင်းမှ ရရှိသည့်
                                မြတ်စွန်းငွေအပေါ် ပေးဆောင်ရသည့် အခွန်ကို ပေး ဆောင်မည်ဖြစ်ကြောင်း ကတိခံဝန်ချက်
                            </span>
                        </small>
                    </div>

                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {

            $(".parentCom").hide();
            $("input[name='shareType']").click(function() {
                if ($("#shareYes").is(":checked")) {
                    $(".parentCom").show(1000);
                    $('.comFormOfInvest').attr('required', '');
                } else {
                    $(".parentCom").hide(1000);
                    $(".parentCom").find("select").val("");
                }
            });


            let investmentFormValueO = $('#comFormOfInvest').val()
            // console.log(investmentFormValueO);
            if (investmentFormValueO == 3 || investmentFormValueO == 4) {
                $("#RomcDiv").show(500);
                $("#RofiDiv").show(500);
                //add required for investor ratio
                    // $('.inv_ratio').attr('required','true');

            } else {
                $("#RomcDiv").hide(500);
                $("#RofiDiv").hide(500);

                //remove required for investor ratio
                    // $('.inv_ratio').removeAttr('required');
            }
            $(".romcInput").on("input", function() {
                var total = 100;
                var local = parseInt($(this).val());
                $(".rofiInput").val(total - local);

            });

            $(".rofiInput").on("input", function() {
                var total = 100;
                var foreign = parseInt($(this).val());
                $(".romcInput").val(total - foreign);
            });

            $('#comFormOfInvest').on('change', function() {
                $('.romcInput').val('');
                $('.rofiInput').val('');
                let investmentFormValue = $('#comFormOfInvest').val()
                console.log(investmentFormValue);

                if (investmentFormValue == 1) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                    //remove required for investor ratio
                        $('.inv_ratio').removeAttr('required');
                }
                if (investmentFormValue == 2) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                    //remove required for investor ratio
                        $('.inv_ratio').removeAttr('required');
                }
                if (investmentFormValue == 0) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);

                    //remove required for investor ratio
                        $('.inv_ratio').removeAttr('required');
                }
                if (investmentFormValue == 3) {
                    $("#RomcDiv").show(500);
                    $("#RofiDiv").show(500);
                    //add required for investor ratio
                        $('.inv_ratio').attr('required','true');
                }
                if (investmentFormValue == 4) {
                    $("#RomcDiv").show(500);
                    $("#RofiDiv").show(500);
                    //add required for investor ratio
                        $('.inv_ratio').attr('required','true');
                }
            });
        });
    </script>
@endsection
