{{-- Validation For Edu --}}


{{-- Education Form --}}
<div class="px-3 py-4 rounded mt-4 education_group" id="education-form-{{ $id }}" style="background-color: rgb(241, 241, 241);">
    <div class="row">
        <div class="col-md-6 mt-4">
            <label class="required" for="eduBackground"><span class="en">Educational Background </span><span
                      class="mm">ပညာအရည်အချင်း </span></label>
        <select class="form-control mt-3" required name="eduBackground[]">
                <option value="">Select an option</option>
                @foreach ($edubackgrounds as $edubackground)
                    <option value="{{ $edubackground->id }}" @if ($edubg == $edubackground->id) selected @endif>
                        {{ $edubackground->edubackground }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mt-4">
            <label class="required" for="degreeName"><span class="en">Degree Name</span><span
                      class="mm">ဘွဲ့အမည်</span></label>
            <input class="mt-3 form-control" name="degreeName[]" type="text" value="{{ $degreeName }}" required>
        </div>
        <div class="col-md-6 mt-4">
            <label class="required" for="certificateNumber"><span class="en">Certificate Number</span><span
                      class="mm">ဘွဲ့လက်မှတ်အမှတ်စဉ်</span></label>
            <input class="mt-3 form-control" id="certificateNumber" name="certificateNumber[]" type="text"
                   value="{{ $certificateNum }}" required>
        </div>
        <div class="col-md-6 mt-4">
            <label class="required" for="major"><span class="en">Major</span><span
                      class="mm">အထူးပြုဘာသာရပ်</span></label>
            <input class="mt-3 form-control" name="major[]" type="text" value="{{ $major }}" required>
        </div>
        <div class="col-md-6 mt-4">
            <label for="certificateNo"><span class="en">Teacher Training Certificate (If it is an education service business)</span><span
                      class="mm">ဆရာအတတ်သင်လက်မှတ် (ပညာရေး၀န်ဆောင်မှုလုပ်ငန်းဖြစ်ပါက)</span></label>
            <input class="mt-3 form-control" name="certificateNo[]" type="text" value="{{ $certificateNo }}">
        </div>
        <div class="col-md-6 mt-4">
            <label class="required" for="institutionName"><span class="en">Institution Name </span><span
                      class="mm">တက္ကသိုလ်/အစိုးရအဖွဲ့အစည်းအမည် </span></label>
            <input class="mt-3 form-control" name="institutionName[]" type="text" value="{{ $institutionName }}"
                   required>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <label class="required" for="courseStartDate"><span class="en">Start Date (Fill the closest date) </span><span
                      class="mm">တက်ရောက်ခဲ့သည့်ကာလ(မှ) <span style="color: red;">(အနီးစပ်ဆုံးရွေးချယ်ဖြည့်သွင်းရန်)</span> </span></label>
            <input class="mt-3 form-control impeduFrom" id="impeduFrom" name="courseStartDate[]" type="date"
                   value="{{ $startDate }}" required>
        </div>

        <div class="col-md-6">
            <label class="required" for="courseEndDate"><span class="en">End Date </span><span
                      class="mm">တက်ရောက်ခဲ့သည့်ကာလ(အထိ) </span></label>
            <input class="mt-3 form-control impeduTo" id="impeduTo" name="courseEndDate[]" type="date"
                   value="{{ $endDate }}" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                   required readonly>
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">နှစ်</span><span class="en">Year</span></label>
            <input class="mt-1 form-control impeduYear" name="impeduYear" type="number">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">လ</span><span class="en">Month</span></label>
            <input class="mt-1 form-control impeduMonth" name="impeduMonth" type="number">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">ရက်</span><span class="en">Day</span></label>
            <input class="mt-1 form-control impeduDay" name="impeduDay" type="number">
        </div>
    </div>

    {{-- <div class="row mt-4">
        <label for="institutionAddress"><span class="en">Institution Address</span><span class="mm">အဖွဲ့အစည်းလိပ်စာ</span></label>
        <textarea required name="institutionAddress[]" class="mt-3 form-control" style="width: 97%; margin-left:15px;">{{$address}}</textarea>
    </div> --}}

    @if ($id !== 0)
        <div class="d-flex mt-3 pe-3 justify-content-end">
            <button class="btn btn-danger remove" data-id="{{ $id }}" type="button"><i
                    class="far fa-trash-alt text-white remove" data-id="{{ $id }}"></i></button></td>
            </tr>
        </div>
    @endif
    <script type="text/javascript">
        jQuery.browser = {};
        (function() {
            jQuery.browser.msie = false;
            jQuery.browser.version = 0;
            if (navigator.userAgent.match(/MSIE ([0-9]+)\./)) {
                jQuery.browser.msie = true;
                jQuery.browser.version = RegExp.$1;
            }
        })();
    </script>
    <script>
        $('.impeduYear, .impeduMonth, .impeduDay').on('input', function() {
            var container = $(this).closest('.education_group');
            var impeduFrom = container.find('.impeduFrom');
            var impeduTo = container.find('.impeduTo');
            var year = parseInt(container.find('.impeduYear').val()) || 0;
            var month = parseInt(container.find('.impeduMonth').val()) || 0;
            var day = parseInt(container.find('.impeduDay').val()) || 0;

            if (year || month || day) {
                var noOfmonths = (year * 12) + month;
                var dt = new Date(impeduFrom.val());
                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);
                impeduTo.val(dt.toISOString().split('T')[0]);
            } else {
                impeduTo.val("");
            }
        });
    </script>
</div>
