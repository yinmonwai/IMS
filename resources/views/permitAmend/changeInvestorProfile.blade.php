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

    <div class="container ">
        <div class="mb-5">
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="eng">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="eng">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="eng"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">IA6</p>
                </div>
            </div>
            <p class="mt-4 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="eng"><b>Change Name of Investor and Address </b></span>
                <span class="mm"><b>ကော်မရှင် ခွင့်ပြုမိန့်ပါ ရင်းနှီးမြှုပ်နှံသူအမည် ၊ နိုင်ငံသား ၊
                        နေရပ်လိပ်စာပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြခြင်း ။ </b></span>
            </p>
            {{-- <p class="mt-3 fst-italic eng">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <div class="formborder">

            <p class="text-danger"> *ဝန်ကြီးဌာနနှင့်ဖက်ဆက်ဆောင်ရွက်နေသည်ဖြစ်ပါက သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့်
                မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင် သို့တင်ပြရမည်ဖြစ်ပါသည်။ </p>

            <form action="{{ route('investor.amendment.store') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <h4 style="font-size: 20px;"><span class="eng">Old Information</span><span
                        class="mm">အချက်အလက်အဟောင်း</span></h4>

                <div class="row">
                    <div class="col-md-6">
                        <label for=""><span class="eng"> Name of Investor</span><span
                                class="mm">ရင်းနှီးမြှုပ်နှံသူအမည်</span></label>
                        <input type="text" class="form-control mt-1" value="{{ $profile->InvestorName }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng"> Nationality</span><span class="mm">နိုင်ငံသား
                            </span></label>
                        <input type="text" class="form-control mt-1" value="{{ $profile->nationality->NationalityName }}"
                            disabled>
                    </div>
                    @if ($profile->InvestorPassport != null)
                        <div class="col-md-6 mt-3">
                            <label for=""><span class="eng"> Passport</span><span
                                    class="mm">နိုင်ငံသားကူးလက်မှတ် </span></label>
                            <input type="text" class="form-control mt-1" value="{{ $profile->InvestorPassport }}"
                                disabled>
                        </div>
                    @else
                        <div class="col-md-6 mt-3">
                            <label for=""><span class="eng">NRC </span><span class="mm">နိုင်ငံသားစိစစ်ရေးကတ်
                                </span></label>
                            <input type="text" class="form-control mt-1" value="{{ $profile->NRC }}" disabled>
                        </div>
                    @endif
                    <div class="col-md-6 mt-3">
                        <label for=""><span class="eng">Phone Number </span><span
                                class="mm">ဖုန်းနံပါတ်</span></label>
                        <input type="text" class="form-control mt-1" value="{{ $profile->phoneNo }}" disabled>
                    </div>
                </div>
                <div class="row">
                    @if ($profile->investorType == 'foreign')
                        <div class="row mt-2">
                            <div class="col-12 ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပြည်ပလိပ်စာ</span><span class="eng">Detail Address in
                                            Foreign </span></label> <b class="text-danger">*</b>
                                    <br />
                                    <textarea class="form-control" disabled>{{ $profile->ForeignAddress }}</textarea>
                                </fieldset>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="row mt-3">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="eng"> Address in
                                    Local</span></label> <b class="text-danger">*</b>
                            <br />
                            <textarea class="form-control" disabled>{{ $profile->LocalAddress }}</textarea>
                        </fieldset>
                    </div>
                </div>
                <!-- Name -->
                <div id="nameBox">
                    <div class="row my-3">
                        <h4 style="font-size: 20px;"><span class="eng">New Information</span><span
                                class="mm">အချက်အလက်အသစ်</span></h4>
                        <div class="col " id="investorName">
                            <label for=""><span class="eng">Investor Name</span><span
                                    class="mm">အမည်</span></label>
                            <input type="text" class="form-control mt-1" name="newName">
                        </div>
                        <div class="col" id="nationality">
                            <label for=""><span class="eng">Nationality</span><span class="mm">နိုင်ငံသား
                                </span></label>
                            <select name="nationality" class="form-control nationality search" required>
                                <option value="">Select</option>
                                @foreach ($nationality as $result)
                                    <option value="{{ $result->id }}">{{ $result->NationalityName }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label for=""><span class="eng">Phone Number</span><span
                                    class="mm">ဖုန်းနံပါတ်</span></label>
                            <input type="text" class="form-control mt-1" name="phoneNo">
                        </div>
                        <div class="col-6 passport">
                            <label for=""><span class="eng">Passport</span><span
                                    class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></label>
                            <input type="text" class="form-control mt-1" name="passport">
                        </div>
                        <div class="col-6 nrc">
                            <label for=""><span class="eng">NRC</span><span
                                    class="mm">နိုင်ငံသားစိစစ်ရေးကတ်</span></label>
                            <input type="text" class="form-control mt-1" name="nrc">
                        </div>
                    </div>

                </div>

                <!-- Address -->
                <div class="mt-3">
                    <div class="row mt-2" id="addressBox">
                        <div class="col-12 ">
                            <fieldset class="form-group">
                                <label><span class="mm">ပြည်ပလိပ်စာ</span><span class="eng">Detail Address in
                                        Foreign </span></label> <b class="text-danger">*</b>
                                <br />
                                <textarea class="form-control" name="newForeignAddress"></textarea>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3 " id="address">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group" id="local">
                                <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="eng"> Detail Address in
                                        Local </span></label> <b class="text-danger">*</b>
                                <br />
                                <textarea class="form-control" name="newLocalAddress"></textarea>
                            </fieldset>
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12 ">
                        <fieldset class="form-group">
                            <label><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း</span><span class="eng">Amend
                                    Reason </span></label>
                            <br />
                            <textarea class="form-control" name="amendReason"></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="mt-3">
                    <label for=""><b> ပြောင်းလဲမှုနှင့်ပတ်သက်ပြီး BOD အစည်းအဝေးမှသဘောတူညီမှုရှိပါသလား ?
                        </b></label>
                    <input type="radio" id="bodyes" name="bod" value="1"
                        style="width: 15px; height:15px;" checked>
                    <label for="bodyes" style="margin-right: 20px;"><span class="eng">Yes </span><span
                            class="mm">Yes</span></label>

                    <input type="radio" id="bodno" name="bod" value="1"
                        style="width: 15px; height:15px;">
                    <label for="bodno"><span class="eng">No </span><span class="mm">No</span></label>
                </div>
                <div>

                    <label style="font-size: 16px;" class="mt-3"> <b><span
                                class="eng">ရင်းနှီးမြှုပ်နှံသူပြောင်းလဲခြင်းကြောင့်အစုရှယ်ယာပြောင်းလဲမှုရှိပါသလား
                                ?</span><span
                                class="mm">ရင်းနှီးမြှုပ်နှံသူပြောင်းလဲခြင်းကြောင့်အစုရှယ်ယာပြောင်းလဲမှုရှိပါသလား
                                ?</span></b></label>
                    <input type="radio" id="shareYes" name="shareType" value="1"
                        style="width: 15px; height:15px;">
                    <label for="shareYes" style="margin-right: 20px;"><span class="eng">Yes </span><span
                            class="mm">Yes</span></label>

                    <input type="radio" id="shareNo" name="shareType" value="1"
                        style="width: 15px; height:15px;" checked>
                    <label for="shareNo"><span class="eng">No </span><span class="mm">No</span></label>
                </div>

                <div class="row mt-2" id="shareAtt">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Share Transfer Attachment</span><span
                                class="mm">Share Transfer Attachment</span></label>
                        <input type="file" class="form-control mt-1" name="shareTransfer">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">MYCO Extract Form</span><span class="mm">MYCO
                                Extract Form</span></label>
                        <input type="file" class="form-control mt-1" name="mycoExtract">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Cover Letter (Reason Details)</span><span
                                class="mm">ကုမ္ပဏီတင်ပြစာ (အကြောင်းပြချက်ပြည့်စုံစွာဖြင့်တင်ပြရန်)</span></label>
                        <input type="file" class="form-control mt-1" name="coverLetter" required>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Board of Directors' resolution</span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက်</span></label>
                        <input type="file" class="form-control mt-1" name="bod" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for=""><span class="eng">Passport Copy or NRC Card</span><span
                                class="mm">နိုင်ငံသားကူးလက်မှတ် သို့မဟုတ် မှတ်ပုံတင်ကဒ်</span></label>
                        <input type="file" class="form-control mt-1" name="passportAtt" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for="">Company Extract</label>
                        <input type="file" class="form-control mt-1" name="companyExtract" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for=""><span class="eng">Company Registration Certificate</span><span
                                class="mm">ကုမ္ပဏီမှတ်ပုံတင်လက်မှတ်</span></label>
                        <input type="file" class="form-control mt-1" name="comReg" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for=""><span class="mm">ယခင် ရင်းနှီးမြှုပ်နှံသူအမည် ၊ နိုင်ငံသား ၊ နေရပ်လိပ်စာ
                                ပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span class="eng">Previous Investor Amendment
                                Attachment </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend">
                        <small style="color: red;"><span
                                class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span
                                class="eng">If no previous Investor Amendment (No need to attach a file)</span></small>
                    </div>
                </div>

                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2">Submit</button>
                    <button class="btn btn-outline-danger">Cancel</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/customJSFiles/employees/labourAmendment.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.search').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".passport").hide();
            $(".nrc").hide();
            $("#shareAtt").hide();
            $('.nationality').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 119) {
                    $(".passport").hide();
                    $(".nrc").show(1000);
                    $(".passport").find("input").val("");
                    $("#addressBox").hide();
                } else {
                    $(".nrc").hide();
                    $(".passport").show(1000);
                    $(".nrc").find("input").val("");
                    $("#addressBox").show();
                }

            });
            $("input[name='shareType']").click(function() {
                if ($("#shareYes").is(":checked")) {
                    $("#shareAtt").show(1000);
                } else {
                    $("#shareAtt").hide(1000);
                    $("#shareAtt").find("input").val("");
                }
            });

        });
    </script>
@endsection
