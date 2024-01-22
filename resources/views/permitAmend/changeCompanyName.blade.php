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
                    <p class="my-5 fw-bold text-end">IA8</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Applying for permission to change company name </b></span>
                <span class="mm"><b>ကုမ္ပဏီအမည်ပြောင်းလဲခွင့်ပြုပါရန် လျှောက်ထားခြင်း </b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('company.amendment.store') }}" id="myForm" class="formborder" method="post"
            enctype="multipart/form-data">
            @csrf
                <p class="text-danger">
                    <span class="mm">*ဝန်ကြီးဌာနနှင့်ဖက်ဆက်ဆောင်ရွက်နေသည်ဖြစ်ပါက သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့်
                    မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင် သို့တင်ပြရမည်ဖြစ်ပါသည်။</span>
                    <span class="en">If faxing with the ministry, it must be submitted to the Myanmar Investment Commission through the relevant ministry.
                    </span>
                </p>
            <br>

            <div class="row">
                <div class="col-md-6">
                    <label for=""><span class="en">Old Company Name </span><span
                            class="mm">ကုမ္ပဏီဟောင်းအမည်</span></label>
                    <input type="text" class="form-control mt-1" value="{{ $profile->CompanyName }}" disabled>

                </div>
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">New Company Name </span><span
                            class="mm">ကုမ္ပဏီသစ်အမည် </span></label>
                    <input type="text" class="form-control mt-1" name="comName" required>
                </div>
            </div>
            <div class="mt-2">
                <label style="font-size: 16px;" class="mt-3"> <b><span
                            class="en">Is there a change in shares due to changing investors
                            ?</span><span
                            class="mm">ရင်းနှီးမြှုပ်နှံသူပြောင်းလဲခြင်းကြောင့်အစုရှယ်ယာပြောင်းလဲမှုရှိပါသလား
                            ?</span></b></label>
                <input type="radio" id="shareYes" name="shareChange" value="1" style="width: 15px; height:15px;">
                <label for="shareYes" style="margin-right: 20px;"><span class="en">Yes </span><span
                        class="mm">Yes</span></label>

                <input type="radio" id="shareNo" name="shareChange" value="0" style="width: 15px; height:15px;"
                    checked>
                <label for="shareNo"><span class="en">No </span><span class="mm">No</span></label>
            </div>
            <div class="row mt-3">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Amend Reason
                            </span></label>
                        <br />
                        <textarea required class="form-control" name="amendReason"></textarea>
                    </fieldset>
                </div>
            </div>


            <h4 style="font-size: 15px;" class="mt-3"><span class="en">Attachments</span><span
                    class="mm">ဖိုင်တွဲများ</span></h4>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Cover Letter (Reason Details) </span><span
                            class="mm">ကုမ္ပဏီတင်ပြစာ (အကြောင်းပြချက်ပြည့်စုံစွာဖြင့်တင်ပြရန်) </span></label>
                    <input accept="application/pdf" type="file" class="form-control mt-1" name="coverLetter" required>
                    @error('coverLetter')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Company Registration Certificate </span><span
                            class="mm">ကုမ္ပဏီမှတ်ပုံတင်လက်မှတ်
                        </span></label>
                    <input accept="application/pdf" type="file" class="form-control mt-1" name="comRegAtt" required>
                    @error('comRegAtt')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <small class="form-text required" style="color: red;"><span class="en">(Attach Company Registration
                            Certificate
                            which already
                            changed in MyCo)</span><span class="mm">MyCo တွင်ပြောင်းလဲထားပြီးဖြစ်သည့်
                            ကုမ္ပဏီမှတ်ပုံတင်လက်မှတ်တင်ပြရန် </span></small>
                </div>
                <div class="col-md-6 mt-2">
                    <label class="required" for=""><span class="en">Board of Direcotrs' resolution </span><span
                            class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                    <input accept="application/pdf" type="file" class="form-control mt-1" name="bod" required>
                    @error('bod')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6 mt-2">
                    <label for=""><span class="en">MYCO Extract Form</span><span class="mm">MYCO Extract
                            Form</span></label>
                    <input accept="application/pdf" type="file" class="form-control mt-1" name="mycoExtract">
                    @error('mycoExtract')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6 mt-3">
                    <label class="required" for="">Company Extract </label>
                    <input accept="application/pdf" type="file" class="form-control mt-1" name="companyExtract" required>
                    @error('companyExtract')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6 mt-3">
                    <label for=""><span class="mm">ယခင်ကုမ္ပဏီအမည် ပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span
                            class="en">Previous Company Name Amend Attachment</span></label>
                    <input accept="application/pdf" type="file" class="form-control mt-1" name="preAmend">
                    @error('preAmend')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <small style="color: red;"><span
                            class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span class="en">If
                            no previous company name amend (No need to attach a file)</span></small>
                </div>

                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2" id="btnSubmit">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $("#shareAtt").hide();
            $("input[name='shareType']").click(function() {
                if ($("#shareYes").is(":checked")) {
                    $("#shareAtt").show();
                } else {
                    $("#shareAtt").hide();
                    $("#shareAtt").find("input").val("");
                }
            });
        });
    </script>
@endsection
