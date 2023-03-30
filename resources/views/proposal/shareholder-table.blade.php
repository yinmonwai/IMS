<table class="table-bordered table text-center">
    <thead>
        <tr>
            <th>
                <span class="mm">ရင်းနှီးမြှုပ်နံသူအမျိုးအစား</span>
                <span class="en">Shareholder Type</span>
            </th>
            <th>
                <span class="mm">ရှယ်ယာရှင်အမည်</span>
                <span class="en">Shareholder Name</span>
            </th>
            <th>
                <span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည်</span>
                <span class="en">Ultimate Investor Name</span>
            </th>
            <th>
                <span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ</span>
                <span class="en">Ultmate Investor Country</span>
            </th>
            <th>
                <span class="mm">ရှယ်ယာအရေအတွက်</span>
                <span class="en">Number of Share</span>
            </th>
            <th>
                <span class="mm">တစ်စုနှုန်းထား</span>
                <span class="en">Share issued price</span>
            </th>
            <th>
                <span class="mm">ရှယ်ယာအချိုး</span>
                <span class="en">Share Ratio </span>
            </th>
            <th>
                <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
                <span class="en">Total Amount </span>
            </th>
            <th>
                <span class="mm">ငွေကြေးပုံစံ</span>
                <span class="en">Currency </span>
            </th>
            <th class="{{ $profile->status == 2 || $actionOrNot == 0 ? 'd-none' : '' }}">
                <span class="mm">လုပ်ဆောင်ချက်</span>
                <span class="en">Action</span>
            </th>
        </tr>
    </thead>
    {{-- <tbody class="shareHolderTable">
    </tbody> --}}
    <input type="hidden" id="{{ $class }}" value="{{ $class ?? '' }}">
    <tbody class="{{ $class ?? '' }}">
    </tbody>
</table>
<script>
    $(document).ready(function(){
        const noDataHTML = '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="15">No Data Added</td>';
        //show shareholder origin from apply form
        fetchShareholder();
        let show_id = $('#show_id').val();
        let origin =$('#shareHolderTableShowOrigin').val();
        let Amend = $('#shareHolderTableShowAmend').val();
        //show shareholder from show button after submit
        showShareholder(origin);//show shareholder orign table
        showShareholder(Amend);//show shareholder amend table
        function fetchShareholder() {
            $.ajax({
                type: "get",
                url: route('getShareholder'),
                dataType: "json",
                success: function (response) {
                    $(".shareHolderTable1").html("");
                    if (response.shareholder.length !== 0) {
                        var shareName = "";
                        let profileStatus = response.profile[0].status;
                        $.each(response.shareholder, function (key, item) {
                            if (item.type == "Individual") {
                                shareName = item.name;
                            } else if (item.type == "Company") {
                                shareName = item.CompanyName;
                            } else {
                                shareName = item.GovernmentName;
                            }
                            let sharedata =
                                "<tr>\
                                    <td>" +
                                item.type +
                                "</td>\
                                    <td>" +
                                shareName +
                                "</td>\
                                    <td>" +
                                item.ultiInvest +
                                "</td>\
                                    <td>" +
                                item.ulticountry?.CountryName +
                                "</td>\
                                    <td>" +
                                item.qty +
                                "</td>\
                                    <td>" +
                                item.rate +
                                "</td>\
                                    <td>" +
                                item.ratio +
                                "</td>\
                                    <td>" +
                                item.total +
                                "</td>\
                                    <td>" +
                                item.currency +
                                "</td></tr>";
                            $(".shareHolderTable1").append(sharedata);
                        });
                    } else {
                        $(".shareHolderTable1").append(noDataHTML);
                    }
                },
            });
        }
        function showShareholder(originOrAmend) {
            $.ajax({
                type: "get",
                url: route('showShareholder'),
                data:{
                    show_id: show_id,
                    originOrAmend:originOrAmend
                },
                dataType: "json",
                success: function (response) {
                    $("."+originOrAmend).html("");
                    if (response.shareholder.length !== 0) {
                        var shareName = "";
                        let profileStatus = response.profile[0].status;
                        $.each(response.shareholder, function (key, item) {
                            if (item.type == "Individual") {
                                shareName = item.name;
                            } else if (item.type == "Company") {
                                shareName = item.CompanyName;
                            } else {
                                shareName = item.GovernmentName;
                            }
                            let sharedata =
                                "<tr>\
                                    <td>" +
                                item.type +
                                "</td>\
                                    <td>" +
                                shareName +
                                "</td>\
                                    <td>" +
                                item.ultiInvest +
                                "</td>\
                                    <td>" +
                                item.ulticountry.CountryName +
                                "</td>\
                                    <td>" +
                                item.qty +
                                "</td>\
                                    <td>" +
                                item.rate +
                                "</td>\
                                    <td>" +
                                item.ratio +
                                "</td>\
                                    <td>" +
                                item.total +
                                "</td>\
                                    <td>" +
                                item.currency.type +
                                "</td></tr>";
                            $("."+originOrAmend).append(sharedata);
                        });
                    } else {
                        $("."+originOrAmend).append(noDataHTML);
                    }
                },
            });
        }
    });
</script>

