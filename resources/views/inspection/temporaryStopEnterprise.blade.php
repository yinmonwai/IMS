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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        tr:nth-of-type(odd) {
            background: #eee;
        }

        th {
            color: black;
            font-weight: bold;
        }

        table.dataTable thead th,
        table.dataTable thead td {
            padding: 10px 18px;
            border-bottom: 1px solid #eae5e5;
        }

        table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #eae5e5;
        }
    </style>

    <div class="container ">
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="my-5"><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">OI1</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Temporarily Stop Enterprise</b></span>
                <span class="mm"><b>လုပ်ငန်းယာယီရပ်ဆိုင်းခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to temporarily stop enterprise.</p>
            <p class="mt-3 fst-italic mm">လုပ်ငန်းယာယီရပ်ဆိုင်းခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p>
        </div>
        <form action="{{ route('submitTemporaryStop') }}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="my-5 tabcontent">
                <div class="row mb-2">
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">လုပ်ငန်းယာယီရပ်ဆိုင်းမည့်ရက်စွဲ(မှ)
                                </span><span class="en">Land rights authorization period Start Date </span></label>
                            <input required type="date" class="form-control mt-2" name="stopFrom" id="stopFrom"
                                oninput="calculatePeriod()">
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">လုပ်ငန်းယာယီရပ်ဆိုင်းမည့်ရက်စွဲ(ထိ)
                                </span><span class="en">Land rights authorization period End Date </span></label>
                            <input required type="date" class="form-control mt-2" name="stopTo" id="stopTo"
                                oninput="calculatePeriod()">
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">လုပ်ငန်းယာယီရပ်ဆိုင်းမည့် ကာလ
                                </span><span class="en">Land rights authorization period</span></label>
                            <input style="background-color:#e9ecef; opacity: 1;" type="text" class="form-control mt-2" name="period" id="period" readonly>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Cover letter (Completely written application
                                ) </span><span class="mm">ကုမ္ပဏီ၏တင်ပြစာ ( ပြည့်စုံစွာရေးသားဖော်ပြထားသော
                                လျှောက်လွှာ) </span></label>
                        <input accept="application/pdf" required type="file" class="form-control mt-1" name="coverLetter">
                        @error('coverLetter')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="mm">အလုပ်သမားများနှင့် စပ်လျဉ်း၍ ဆက်လက်ဆောင်ရွက်မည့် အစီအစဉ် </span>
                            <span class="en">Plan to continue with respect to workers </span>
                        </label>
                        <input accept="application/pdf" required type="file" class="form-control mt-1" name="labourPlan">
                        @error('labourPlan')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="mm">အခွန်ပေးဆောင်ပြီးစီးမှု အထောက်အထား/ အခွန်ပြေကြေကြောင်း အထောက်အထား </span>
                            <span class="en">Proof of completion of tax payment / proof of tax settlement </span>
                        </label>
                        <input accept="application/pdf" required type="file" class="form-control mt-1" name="taxExemptedWork">
                        @error('taxExemptedWork')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
        <br>
    </div>
    <script type="text/javascript">
        function calculatePeriod() {
            var fromDate = document.getElementById('stopFrom').value;
            var toDate = document.getElementById('stopTo').value;

            try {
                var result = getDateDifference(new Date(fromDate), new Date(toDate));
                var period = '';
                if (result.years != 0) {
                    period = period.concat(uniConvert(result.years || 0) + 'နှစ် ');
                }
                if (result.months != 0) {
                    period = period.concat(uniConvert(result.months || 0) + 'လ ');
                }
                if (result.days != 0) {
                    period = period.concat(uniConvert(result.days || 0) + 'ရက်');
                }
                $("#period").val(period);

            } catch (e) {
                console.error(e);
            }
        }

        function getDateDifference(startDate, endDate) {
            if (startDate > endDate) {
                alert('Start date must be before end date');
                $('#stopTo').val("");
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
