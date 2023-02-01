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
                    <p class="my-5 "><span class="mm">သို့/</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">IA7</p>
                </div>
            </div>
            <p class="mt-4 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Applying for permission to change the name of Principal Organization,address and
                        Place of corporation </b></span>
                <span class="mm"><b>ပင်မအဖွှဲ့အစည်းအမည် ၊ လိပ်စာနှင့် ဖွဲ့စည်းရာအရပ်ပြောင်းလဲခွင့်ပြုပါရန်
                        လျှောက်ထားခြင်း </b></span>
            </p>
            {{-- <p class="mt-3 fst-italic eng">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('parentCom.amendment.store') }}" class="formborder" method="POST"
            enctype="multipart/form-data">
            @csrf
            <p class="text-danger"> *ဝန်ကြီးဌာနနှင့်ဖက်ဆက်ဆောင်ရွက်နေသည်ဖြစ်ပါက သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့်
                မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင် သို့တင်ပြရမည်ဖြစ်ပါသည်။ </p>
            <br>
            <label style="font-size: 20px;"><b> <span class="en">Old Information</span> <span
                        class="mm">ယခင်အချက်အလက်</span></b> </label>
            <div class="row mt-2">
                <div class="col-md-4">
                    <label for=""><span class="en"> Principal Organization Name (old)</span><span
                            class="mm">ပင်မအဖွှဲ့အစည်းအမည်</span></label>
                    <input type="text" class="form-control mt-1" value="{{ $profile->ParentCompanyName }}" disabled>

                </div>
                <div class="col-md-4">
                    <label for=""><span class="en"> Principal Organization Registration Number (old)
                        </span><span class="mm">ပင်မအဖွှဲ့အစည်း၏ ယခင်မှတ်ပုံတင်အမှတ်</span></label>
                    <input type="text" class="form-control mt-1" value="{{ $profile->ParentRegistrationNo }}" disabled>
                </div>
                <div class="col-md-4">
                    <label for=""><span class="en"> Place of corporation (old) </span><span
                            class="mm">ဖွဲ့စည်းရာအရပ်</span></label>
                    <select class="form-control" disabled>
                        @foreach ($country as $result)
                            <option value="{{ $result->id }}"
                                {{ $profile->parentEstablishCountry == $result->id ? 'selected' : '' }}>
                                {{ $result->CountryName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12 mt-3">
                    <label for=""><span class="en"> Principal Organization Address(old)</span><span
                            class="mm">လိပ်စာ</span></label>
                    <br />
                    <textarea class="form-control" style="height: 80px;" disabled>{{ $profile->parentAddress }}</textarea>

                </div>
            </div>
            <label class="mt-3" style="font-size: 20px;"><b> <span class="en">New Information</span> <span
                        class="mm">ပြောင်းလဲမည့်အချက်အလက်</span></b> </label>
            <div class="row mt-3">
                <div class="col-md-4">
                    <label for=""><span class="en"> Principal Organization Name</span><span
                            class="mm">ပင်မအဖွှဲ့အစည်းအမည်</span></label>
                    <input type="text" class="form-control mt-1" name="newParentName" required>
                </div>
                <div class="col-md-4">
                    <label for=""><span class="en"> Principal Organization Registration Number </span><span
                            class="mm">ပင်မအဖွှဲ့အစည်း၏ ယခုမှတ်ပုံတင်အမှတ်</span></label>
                    <input type="text" class="form-control mt-1" name="newRegNo" required>
                </div>
                <div class="col-md-4">
                    <label for=""><span class="en"> Place of corporation</span><span
                            class="mm">ဖွဲ့စည်းရာအရပ်</span></label>
                    <select class="form-control search" name="newParentCountry" required>
                        <option value="">Select</option>
                        @foreach ($country as $result)
                            <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 mt-3">
                    <label for=""><span class="en"> Principal Organization Address</span><span
                            class="mm">လိပ်စာ</span></label>
                    <br />
                    <textarea class="form-control" name="newParentAddress" style="height: 80px;" required></textarea>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း</span><span class="en">Amend Reason
                            </span></label>
                        <br />
                        <textarea class="form-control" name="amendReason" required></textarea>
                    </fieldset>
                </div>
            </div>

            <div class="mt-3">
                <label for=""><b>ပင်မအဖွှဲ့အစည်းအမည် ၊ လိပ်စာနှင့်
                        ဖွဲ့စည်းရာအရပ်ပြောင်းလဲခြင်းကြောင့်ရှယ်ယာပြောင်းလဲမှုရှိပါသလား?</b> </label>
                <input type="radio" id="shareYes" name="share" value="1" style="width: 15px; height:15px;">
                <label for="bodyes" style="margin-right: 20px;"><span class="en">Yes </span><span
                        class="mm">Yes</span></label>

                <input type="radio" id="shareNo" name="share" value="0" style="width: 15px; height:15px;"
                    checked>
                <label for="bodno"><span class="en">No </span><span class="mm">No</span></label>
            </div>
            <div class="row d-none mt-2" id="shareChange">
                <div class="col-6">
                    <label for="">MYCO Extract</label>
                    <input type="file" class="form-control mt-1" name="mycoExtract">
                </div>
                <div class="col-6">
                    <label for=""><span class="en">Share Transfer Evidence</span><span
                            class="mm">ရှယ်ယာပြောင်းအထောက်အထား</span></label>
                    <input type="file" class="form-control mt-1" name="shareChanges">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label for=""><span class="en">Cover Letter(In Details)</span><span
                            class="mm">ကုမ္ပဏီတင်ပြစာ
                            (အကြောင်းပြချက်ပြည့်စုံစွာဖြင့်တင်ပြရန်)</span></label>
                    <input type="file" class="form-control mt-1" name="CVAttach" required>
                </div>
                <div class="col-md-6">
                    <label for=""><span class="en"> Principal Organization Company Registration
                            Attach</span><span class="mm">ပင်မအဖွှဲ့အစည်း၏ကုမ္ပဏီမှတ်ပုံတင်လက်မှတ်</span></label>
                    <input type="file" class="form-control mt-1" name="comReg" required>
                </div>
                <div class="col-md-6 mt-3">
                    <label for=""><span class="en">Board of Directors' resolution</span><span
                            class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက်</span></label>
                    <input type="file" class="form-control mt-1" name="bod" required>
                </div>
                <div class="col-md-6 mt-3">
                    <label for="">Company Extract</label>
                    <input type="file" class="form-control mt-1" name="companyExtract" required>
                </div>
                <div class="col-md-6 mt-3">
                    <label for=""><span class="mm">ယခင် ပင်မအဖွှဲ့အစည်းအမည် ၊ လိပ်စာနှင့်
                            ဖွဲ့စည်းရာအရပ်ပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span class="en">Previous Principal
                            Organization Amend </span></label>
                    <input type="file" class="form-control mt-1" name="preAmend">
                    <small style="color: red;"><span
                            class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span class="en">If
                            no previous Principal Organization amend (No need to attach a file)</span></small>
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
            $('.search').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
            });
        });
    </script>
    <script>
        $("input[name='share']").click(function() {
            if ($("#shareYes").is(":checked")) {
                $("#shareChange").removeClass('d-none');
                $("#shareChange").show(1000);
                $("#shareChange").find("input").attr("required", 'true');
            } else {
                $("#shareChange").hide(1000);
                $("#shareChange").find("input").val("");
                $("#shareChange").find("input").removeAttr("required", 'true');
            }
        });
    </script>
@endsection
