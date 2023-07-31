{{-- Validation For Edu --}}


{{-- Education Form --}}
<div class="px-3 py-4 rounded mt-4" id="education-form-{{ $id }}" style="background-color: rgb(241, 241, 241);">
    <div class="col-md-12 mt-3">
        <label class="required" for="eduBackground"><span class="en">Educational Background </span><span
                class="mm">ပညာအရည်အချင်း </span></label>
        <select class="form-control mt-3" required name="eduBackground[]">
            <option value="">Select an option</option>
            @foreach ($edubackgrounds as $edubackground)
                <option @if ($edubg == $edubackground->id) selected @endif value="{{$edubackground->id}}">{{$edubackground->edubackground}}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-12 mt-4">
        <label class="required" for="degreeName"><span class="en">Degree Name</span><span
                class="mm">ဘွဲ့အမည်</span></label>
        <input required type="text" name="degreeName[]" class="mt-3 form-control"
            value="{{ $degreeName }}">
    </div>
    <div class="col-md-12 mt-4">
        <label class="required" for="major"><span class="en">Major</span><span
                class="mm">အထူးပြုဘာသာရပ်</span></label>
        <input required type="text" name="major[]" class="mt-3 form-control"
            value="{{ $major }}">
    </div>
    <div class="col-md-12 mt-4">
        <label for="certificateNo"><span class="en">Certificate Number</span><span
                class="mm">ဆရာအတတ်သင်လက်မှတ်(ပညာရေး၀န်ဆောင်မှုလုပ်ငန်းဖြစ်ပါက)</span></label>
        <input type="text" name="certificateNo[]" class="mt-3 form-control"
            value="{{ $certificateNo }}">
    </div>
    <div class="col-md-12 mt-4">
        <label class="required" for="institutionName"><span class="en">Institution Name </span><span
                class="mm">ကျောင်း/အစိုးရအဖွဲ့အစည်းအမည် </span></label>
        <input required type="text" name="institutionName[]" class="mt-3 form-control"
            value="{{ $institutionName }}">
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <label class="required" for="courseStartDate"><span class="en">Start Date </span><span
                    class="mm">တက်ရောက်ခဲ့သည့်ကာလ(မှ) </span></label>
            <input required type="date" class="mt-3 form-control" id="impeduFrom" oninput="impEduLastDate()"
                name="courseStartDate[]" value="{{ $startDate }}">
        </div>

        <div class="col-md-6">
            <label class="required" for="courseEndDate"><span class="en">End Date </span><span
                    class="mm">တက်ရောက်ခဲ့သည့်ကာလ(အထိ) </span></label>
            <input style="background-color:var(--bs-form-control-disabled-bg); opacity:1;" required type="date" class="mt-3 form-control" id="impeduTo" readonly name="courseEndDate[]"
                value="{{ $endDate }}">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">နှစ်</span><span class="en">Year</span></label>
            <input type="number" class="mt-1 form-control" oninput="impEduLastDate()" name="impeduYear"
                id="impeduYear">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">လ</span><span class="en">Month</span></label>
            <input type="number" class="mt-1 form-control" oninput="impEduLastDate()" name="impeduMonth"
                id="impeduMonth">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">ရက်</span><span class="en">Day</span></label>
            <input type="number" class="mt-1 form-control" oninput="impEduLastDate()" name="impeduDay" id="impeduDay">
        </div>
    </div>

    {{-- <div class="row mt-4">
        <label for="institutionAddress"><span class="en">Institution Address</span><span class="mm">အဖွဲ့အစည်းလိပ်စာ</span></label>
        <textarea required name="institutionAddress[]" class="mt-3 form-control" style="width: 97%; margin-left:15px;">{{$address}}</textarea>
    </div> --}}

    @if ($id !== 0)
        <div class="d-flex mt-3 pe-3 justify-content-end">
            <button type="button" data-id="{{ $id }}" class="btn btn-danger remove"><i
                    data-id="{{ $id }}" class="far fa-trash-alt text-white remove"></i></button></td>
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
        function impEduLastDate() {
            var year = parseInt(document.getElementById('impeduYear').value) || 0;
            var month = parseInt(document.getElementById('impeduMonth').value) || 0;
            var day = parseInt(document.getElementById('impeduDay').value) || 0;
            if(year || month || day){
                var noOfmonths = (year * 12) + month;
                dt = new Date(document.getElementById('impeduFrom').value);
                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1)
                $('#impeduTo').val(dt.toISOString().split('T')[0]);
            }
            else{
                $('#impeduTo').val("");
            }
        }
    </script>
</div>
