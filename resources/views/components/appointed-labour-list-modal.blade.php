<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="modal-appointed" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
    <div class="modal-dialog modal-xl ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">ခန့်ထားပြီးနိုင်ငံခြားသားကျွမ်းကျင်သူဆိုင်ရာအချက်အလက်များ
                </h5>
                <button id="foreignLabourExport" class="btn btn-success ms-2"><i class="fa fa-solid fa-download"></i>  Export Excel</button>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th scope="col">စဉ်</th>
                            <th scope="col">ခန့်အပ်ပြီး၀န်ထမ်းအမည်</th>
                            <th scope="col">နိုင်ငံသား</th>
                            <th scope="col">ခန့်အပ်ထားသည့်ရာထူး</th>
                            <th scope="col">ခန့်အပ်ထားသည့်ကာလ/နေထိုင်ခွင့်သက်တမ်းတိုး</th>
                            <th scope="col">ကော်မရှင်ခွင့်ပြုစာအမှတ်/ရက်စွဲ</th>
                        </tr>
                    </thead>
                    <tbody class="appointed">

                    </tbody>
                    <tbody class="headAppoint">

                    </tbody>
                    @php
                        $approve = $appointedLabourOpening->count();
                        $head = $applicationHead->count();

                        $appointedList = $appointedLabourOpening;
                        $headAppointList = $applicationHead;
                    @endphp


                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        let headLabour = {{ $head }};
        let appLabour = {{ $approve }};
        let appointed = @json($appointedList);
        let headAppointed = @json($headAppointList);

        // console.log(appointed);
        var i = 1;
        if (appLabour > 0) {
            var appList = ``;
            $.each(appointed, function(key, result) {
                appList += `<tr>
                        <td>` + uniConvert(i++) + `။</td>
                        <td> ${appointed[key]['LabourName']}</td>
                        <td> ${appointed[key]['NationalityName']}</td>
                        <td> ${appointed[key]['PositionName']}</td>
                       <td>
                            ` + uniConvert(formatDate(appointed[key]['StartWorkingDate'])) + ' မှ ' +
                            uniConvert(formatDate(appointed[key]['EndWorkingDate'])) + ' အထိ / (' +
                            uniConvert(appointed[key]['StayExtensionMM']) + ')' +
                        `</td>

                        <td> ` + uniConvert(appointed[key]['ApproveLetterNo']) + ' / ' + uniConvert(formatDate(appointed[key][
                    'ApproveDate'
                ])) + `</td>
                        </tr>`;
            });
            // console.log(appList);

            $(".appointed").html(appList);
        }
        if (headLabour > 0) {
            var headList = ``;
            $.each(headAppointed, function(key, result) {
                // console.log(headAppointed[key]['LabourName']);
                headList += `<tr>
                        <td>` + uniConvert(i++) + `။</td>
                        <td> ${headAppointed[key]['LabourName']}</td>
                        <td> ${headAppointed[key]['NationalityName']}</td>
                        <td> ${headAppointed[key]['PositionName']}</td>
                        <td> ` + uniConvert(headAppointed[key]['StartWorkingDate']) + ' မှ ' + uniConvert(
                    headAppointed[key]['EndWorkingDate']) + ' အထိ / </br>(' + uniConvert(
                    headAppointed[key]['StayExtensionMM']) + ')' + `</td>
                        <td> ` + uniConvert(headAppointed[key]['ApproveLetterNo']) + ' / ' + uniConvert(headAppointed[
                    key]['ApproveDate']) + `</td>
                        </tr>`;
            });
            $(".headAppoint").html(headList);
        }

        $(document).on('click','#foreignLabourExport', function(e){
            let inputData = null;
            inputData = {
                'appointed': appointed,
                'headAppointed': headAppointed,
            };

            $.ajax({
                method: 'GET',
                url: '/foreign_labour_export',
                data: inputData,
                xhrFields: {
                    responseType: 'blob'
                },
                success: function (blob) {
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'foreign_labour_export.xlsx';
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                },
            });
        });
    });
</script>
