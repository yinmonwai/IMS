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
                    <p class="my-5 text-end fw-bold">BO21</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Construction Period Extend</b></span>
                <span class="mm"><b>တည်ဆောက်ရေးကာလတိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to extend construction period.</p>
            <p class="mt-3 fst-italic mm">တည်ဆောက်ရေးကာလတိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p>
        </div>
        <form action="{{ route('storeConstructionPeriod') }}" enctype="multipart/form-data" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="mb-5 tabcontent">
                <h4>
                    <span class="mm">တည်ဆောက်ရေးကာလတိုးမြှင့်ခြင်း</span>
                    <span class="en">Construction Period Extension</span></h4>
                <hr>
                <h5></h5>
                <label><b> <span class="mm">ယခင်တည်ဆောက်ရေးကာလအချက်အလက်</span> <span class="en">Previous
                            Construction Period Information</span> </b> </label>
                <div class="row mt-2">
                    <div class="col-sm-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>
                                        <span class="mm">အကြောင်းအရာ</span> <span class="en">Information</span>
                                    </th>
                                    <th>
                                        <span class="mm">တည်ဆောက်ရေးကာလ </span> <span class="en">Construction Period
                                            Date</span>
                                    </th>
                                    <th>
                                        <span class="mm">တည်ဆောက်ရေးကာလသက်တမ်း </span> <span class="en">Construction
                                            Period</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($profile->construction_period as $result)
                                    <tr>
                                        @if ($result->ApplyTimes == 0)
                                            <td>
                                                <span class="mm">မူလ</span>
                                                <span class="en">As Per Proposal</span>
                                            </td>
                                        @elseif($result->ApplyTimes == 1)
                                            <td>
                                                <span class="mm">ပထမအကြိမ်</span>
                                                <span class="en">First Time Extension</span>
                                            </td>
                                        @elseif($result->ApplyTimes == 2)
                                            <td>
                                                <span class="mm">ဒုတိယအကြိမ်</span>
                                                <span class="en">Second Time Extension</span>
                                            </td>
                                        @elseif($result->ApplyTimes == 3)
                                            <td>
                                                <span class="mm">ထပ်တိုး</span>
                                                <span class="en">Another Extension</span>
                                            </td>
                                        @endif
                                        <td>
                                            <span class="en">From {{ formatDateEN($result->construction_date_from) }} To {{ formatDateEN($result->construction_date_to) }}</span>
                                            <span class="mm">{{ formatDateMM($result->construction_date_from) }} မှ {{ formatDateMM($result->construction_date_to) }} ထိ </span>
                                        </td>
                                        <td>
                                            <span class="mm">{{formatPeriodMM($result->ConstructionYear,$result->ConstructionMonth,$result->ConstructionDay)}}</span>
                                            <span class="en">{{formatPeriodEN($result->ConstructionYear,$result->ConstructionMonth,$result->ConstructionDay)}}</span>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <label> <b> <span class="mm">ယခုတိုးမြှင့်ခြင်း</span> <span class="en">Construction Period
                            Extend</span> </b> </label>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">New Extention Date (From) </span>
                            <span class="mm">သက်တမ်းတိုးရက်စွဲ (မှ) </span>
                        </label>
                        <input onchange="calculate()" type="date" class="form-control mt-1" id="extendDateFrom" name="extendDateFrom" required>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">New Extention Date (To) </span>
                            <span class="mm">သက်တမ်းတိုးရက်စွဲ (အထိ) </span>
                        </label>
                        <input onchange="calculate()" type="date" class="form-control mt-1" id="extendDateTo" name="extendDateTo" required>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label for=""> <span class="en">Extend Construction Period (In Year)</span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုး (နှစ်)</span></label>
                        <input readonly style="background-color: var(--bs-form-control-disabled-bg); opacity:1;" type="number" id="year" class="form-control mt-1" name="constructYear">
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="en">Extend Construction Period (In Month) </span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုး (လ)</span></label>
                        <input readonly style="background-color: var(--bs-form-control-disabled-bg); opacity:1;" type="number" id="month" class="form-control mt-1" name="constructMonth">
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="en">Extend Construction Period (In Day) </span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုး (ရက်)</span></label>
                        <input readonly style="background-color: var(--bs-form-control-disabled-bg); opacity:1;" type="number" id="day" class="form-control mt-1" name="constructDay">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12 ">
                        <fieldset class="form-group">
                            <label class="required">
                                <span class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုးရသည့်အကြောင်းအရင်း </span>
                                <span class="en">Construction Extend Reasons </span>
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
                            <span class="en">Progress in Construction or Renovation with percentage and Photos </span>
                            <span class="mm">စက်ရုံတည်ဆောက်ဆဲ ဓါတ်ပုံအထောက်အထားများနှင့် တည်ဆောက်ပြီစီးမှု ရာခိုင်နှုန်းဖော်ပြချက် </span>
                        </label>
                        <input type="file" class="form-control mt-1" name="ConstructionAttach" required>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Imported Machinery List and Balance </span>
                            <span class="mm">တင်သွင်းခွင့်ပြုစာရင်းနှင့် တင်သွင်းရန်ကျန်စာရင်းများ </span>
                        </label>
                        <input type="file" class="form-control mt-1" name="machineAttach" required>
                        <small style="color:red;">
                            <span class="en">( mention with MIC approval Letter No.) *</span>
                            <span class="mm">( ကော်မရှင် ခွင့်ပြုစာအမှတ် ) *</span>
                        </small>
                    </div>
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
            var fromDate = document.getElementById('extendDateFrom').value;
            var toDate = document.getElementById('extendDateTo').value;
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
                $("#extendDateTo, #month, #day, #year").val("");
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
