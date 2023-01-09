{{-- Education Form --}}
<div class="px-3 py-4 rounded mt-4" id="education-form-{{ $id }}" style="background-color: rgb(241, 241, 241);">
    <div class="col-md-12 mt-3">
        <label for="eduBackground"><span class="eng">Educational Background</span><span
                class="mm">ပညာအရည်အချင်း</span></label>
        <input required type="text" name="eduBackground[]" class="mt-3 form-control" value="{{ $eduBackground }}">
    </div>

    <div class="col-md-12 mt-4">
        <label for="institutionName"><span class="eng">Institution Name</span><span
                class="mm">အဖွဲ့အစည်းအမည်</span></label>
        <input required type="text" name="institutionName[]" class="mt-3 form-control"
            value="{{ $institutionName }}">
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <label for="courseStartDate"><span class="eng">Start Date</span><span
                    class="mm">တက်ရောက်ခဲ့သည့်ကာလ(မှ)</span></label>
            <input required type="date" class="mt-3 form-control" id="impeduFrom" onchange="impEduLastDate()"
                name="courseStartDate[]" value="{{ $startDate }}">
        </div>

        <div class="col-md-6">
            <label for="courseEndDate"><span class="eng">End Date</span><span
                    class="mm">တက်ရောက်ခဲ့သည့်ကာလ(အထိ)</span></label>
            <input required type="date" class="mt-3 form-control" id="impeduTo" readonly name="courseEndDate[]"
                value="{{ $endDate }}">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">နှစ်</span><span class="eng">Year</span></label>
            <input type="number" class="mt-1 form-control" onchange="impEduLastDate()" name="impeduYear"
                id="impeduYear">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">လ</span><span class="eng">Month</span></label>
            <input type="number" class="mt-1 form-control" onchange="impEduLastDate()" name="impeduMonth"
                id="impeduMonth">
        </div>
        <div class="col-md-4 mt-3">
            <label><span class="mm">ရက်</span><span class="eng">Day</span></label>
            <input type="number" class="mt-1 form-control" onchange="impEduLastDate()" name="impeduDay" id="impeduDay">
        </div>
    </div>

    {{-- <div class="row mt-4">
        <label for="institutionAddress"><span class="eng">Institution Address</span><span class="mm">အဖွဲ့အစည်းလိပ်စာ</span></label>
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
        $('#impeduYear').val(0);
        $('#impeduMonth').val(0);
        $('#impeduDay').val(0);

        function impEduLastDate() {
            var year = parseInt(document.getElementById('impeduYear').value);
            var month = parseInt(document.getElementById('impeduMonth').value);
            var day = parseInt(document.getElementById('impeduDay').value);
            var noOfmonths = (year * 12) + month;
            dt = new Date(document.getElementById('impeduFrom').value);
            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1)
            $('#impeduTo').val(dt.toISOString().split('T')[0]);
        }
    </script>
</div>
