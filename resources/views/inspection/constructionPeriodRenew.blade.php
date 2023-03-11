@extends('layouts.customLayout')
@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 16px 22px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
        }

        <blade media|%20screen%20and%20(min-width%3A%20676px)%20%7B%0D>.modal-dialog {
            max-width: 700px;
            /* New width for default modal */
        }
        }
    </style>

    <div class="container ">
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 text-end fw-bold">BO20</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Renewal of Construction Period</b></span>
                <span class="mm"><b>တည်ဆောက်ရေးကာလ ပြန်လည်သတ်မှတ်ပေးပါရန် တင်ပြခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to Renewal of Construction Period.</p>
            <p class="mt-3 fst-italic mm">တည်ဆောက်ရေးကာလ ပြန်လည်သတ်မှတ်ပေးပါရန် တင်ပြအပ်ပါသည်။</p>
        </div>

        <form action="{{ route('constructionPeriodRenewStore') }}" enctype="multipart/form-data" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="mb-5 tabcontent">
                <h4>
                    <span class="mm">တည်ဆောက်ရေးကာလ ပြန်လည်သတ်မှတ်ပေးပါရန် တင်ပြခြင်း</span>
                    <span class="en">Construction Period Renewal</span>
                </h4>
                <hr>
                <h5></h5>
                <label><b> <span class="mm">ယခင်တည်ဆောက်ရေးကာလအချက်အလက်</span> <span class="en">Previous
                            Construction Period Information</span> </b> </label>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label for=""> <span class="en">Construction Date (From)</span><span
                                class="mm">တည်ဆောက်ရေးကာလ (မှ)</span></label>
                        <input type="date" class="form-control mt-1"
                            value="{{ $constructionPeriod->construction_date_from }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label for=""> <span class="en">Construction Date (To)</span><span
                                class="mm">တည်ဆောက်ရေးကာလ (အထိ)</span></label>
                        <input type="date" class="form-control mt-1"
                            value="{{ $constructionPeriod->construction_date_to }}" disabled>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label for=""> <span class="en"> Construction Period (In Year)</span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်း (နှစ်)</span></label>
                        <input type="number" class="form-control mt-1" value="{{ $constructionPeriod->ConstructionYear }}"
                            disabled>
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="en"> Construction Period (In Month) </span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်း (လ)</span></label>
                        <input type="number" class="form-control mt-1" value="{{ $constructionPeriod->ConstructionMonth }}"
                            disabled>
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="en">Construction Period (In Day) </span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်း(ရက်)</span></label>
                        <input type="number" class="form-control mt-1" value="{{ $constructionPeriod->ConstructionDay }}"
                            disabled>
                    </div>
                </div>
                <br>

                <label> <b> <span class="mm">တည်ဆောက်ရေးကာလပြန်လည်သတ်မှတ်ခြင်း</span> <span class="en">Construction
                            Period Renewal</span> </b> </label>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">New Construction Period Date (From) </span>
                            <span class="mm">ပြန်လည်သတ်မှတ်မည့်တည်ဆောက်ရေးကာလ (မှ) </span>
                        </label>
                        <input type="date" class="form-control mt-1" name="constDateFrom" id="constDateFrom"
                            onchange="calculate()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">New Construction Period Date (To) </span>
                            <span class="mm">ပြန်လည်သတ်မှတ်မည့်တည်ဆောက်ရေးကာလ (အထိ) </span>
                        </label>
                        <input type="date" class="form-control mt-1" name="constDateTo" id="constDateTo"
                            onchange="calculate()" required>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label for=""> <span class="en">New Construction Period (In Year)</span><span
                                class="mm">ပြန်လည်သတ်မှတ်မည့်တည်ဆောက်ရေးကာလ (နှစ်)</span></label>
                        <input style="background-color:var(--bs-form-control-disabled-bg); opacity: 1" readonly type="number" class="form-control mt-1" name="constructYear" id="year" readonly>
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="en">New Construction Period (In Month) </span><span
                                class="mm">ပြန်လည်သတ်မှတ်မည့်တည်ဆောက်ရေးကာလ (လ)</span></label>
                        <input style="background-color:var(--bs-form-control-disabled-bg); opacity: 1" readonly type="number" class="form-control mt-1" name="constructMonth" id="month" readonly>
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="en">New Construction Period (In Day) </span><span
                                class="mm">ပြန်လည်သတ်မှတ်မည့်တည်ဆောက်ရေးကာလ (ရက်)</span></label>
                        <input style="background-color:var(--bs-form-control-disabled-bg); opacity: 1" readonly type="number" class="form-control mt-1" name="constructDay" id="day" readonly>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12 ">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">တည်ဆောက်ရေးကာလပြောင်းလဲရသည့်အကြောင်းအရင်း </span>
                                <span class="en">Construction Period Renewal Reasons </span>
                            </label>
                            <br />
                            <textarea class="form-control" name="amendReason" required></textarea>
                        </fieldset>
                    </div>
                </div>
                <hr>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Cover letter (describe the specific reasons) </span>
                            <span class="mm">ကုမ္ပဏီ၏ တင်ပြစာ (ခိုင်လုံသည့် အကြောင်းအရင်းဖော်ပြချက်) </span>
                        </label>
                        <input type="file" class="form-control mt-1" name="coverLetter" required>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Construction Permit </span>
                            <span class="mm">တည်ဆောက်ခွင့်ပြုချက် ရရှိသည့် အထောက်အထား စာရွက်စာတမ်းများ </span>
                        </label>
                        <input type="file" class="form-control mt-1" name="permitAtt" required>
                        <small style="color:red;">
                            <span class="en">(Construction permit obtained by the relevant government department or government organization) *</span>
                            <span class="mm">(သက်ဆိုင်ရာ အစိုးရဌာန သို့မဟုတ် အစိုးရအဖွဲ့အစည်းထံမှ တည်ဆောက်ခွင့်ပြုချက် ) *</span>
                        </small>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Board Of Director Resolution </span>
                            <span class="mm"> ဒါရိုက်တာအဖွဲအစည်းအဝေးဆုံးဖြတ်ချက် </span>
                        </label>
                        <input type="file" class="form-control mt-1" name="bod" required>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back()" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>
        <br>
    </div>
@endsection

@section('scripts')
    <script>
        function calculate() {
            var fromDate = document.getElementById('constDateFrom').value;
            var toDate = document.getElementById('constDateTo').value;
            console.log(fromDate);
            try {
                var result = getDateDifference(new Date(fromDate), new Date(toDate));
                $("#year").val(result.years);
                $("#month").val(result.months);
                $("#day").val(result.days);

            } catch (e) {
                console.error(e);
            }
        }

        function getDateDifference(startDate, endDate) {
            if (startDate > endDate) {
                alert('Start date must be before end date');
                console.log('Start date must be before end date');
                $("#constDateTo, #month, #day, #year").val("");
                return null;
            }
            var startYear = startDate.getFullYear();
            var startMonth = startDate.getMonth();
            var startDay = startDate.getDate();

            var endYear = endDate.getFullYear();
            var endMonth = endDate.getMonth();
            var endDay = endDate.getDate();

            // We calculate February based on end year as it might be a leep year which might influence the number of days.
            var february = (endYear % 4 == 0 && endYear % 100 != 0) || endYear % 400 == 0 ? 29 : 28;
            var daysOfMonth = [31, february, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

            var startDateNotPassedInEndYear = (endMonth < startMonth) || endMonth == startMonth && endDay < startDay;
            var years = endYear - startYear - (startDateNotPassedInEndYear ? 1 : 0);

            var months = (12 + endMonth - startMonth - (endDay < startDay ? 1 : 0)) % 12;

            // (12 + ...) % 12 makes sure index is always between 0 and 11
            var days = startDay <= endDay ? endDay - startDay : daysOfMonth[(12 + endMonth - 1) % 12] - startDay + endDay;

            return {
                years: years,
                months: months,
                days: days
            };
        }
    </script>
@endsection
