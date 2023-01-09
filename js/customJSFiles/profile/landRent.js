$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    fetchLandRent();
    $(".addlandRent").click(function (e) {
        $(".addlandRent").attr("disabled", true);
        e.preventDefault();
        var data = {
            leaseStartDate: $("#landRentFrom").val(),
            leaseEndDate: $("#landRentTo").val(),
            leasePeriod: [
                $("#leasePeriod_year").val(),
                $("#leasePeriod_month").val(),
                $("#leasePeriod_date").val(),
            ],
            information: $("#landRentInformation").val(),
            proposal_land_id: $("#land_land_id").val(),
            // 'region_id':$('#regionLandSelect').val(),
            // 'district_id':$('#districtLandSelect').val(),
            // 'township_id':$('#townshipLandSelect').val(),
            // 'DetailAddress':$('#landAddress').val(),
            // 'businessZone_id':$('#businessZone').val(),
            // 'landAreaAcres':$('#landArea').val(),
            // 'landType':$('#landType').val(),
            // 'paymentType':$('#paymentType').val(),
            // 'leasePriceOneYear':$('#landLeasePriceYear').val(),
            // 'currency_id':$('#currency_id').val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: landRentAdd,
            data: data,
            dataType: "json",
            success: function (response) {
                $(".addlandRent").attr("disabled", null);
                console.log("this is addLandRent", response);
                if (response.status == 400) {
                    $("#errorLandRent").html(
                        "<ul class='alert alert-danger'></ul>"
                    );
                    if (response.err_values != undefined) {
                        $.each(response.errors, function (key, err_values) {
                            console.log(err_values);
                            $("#errorLandRent ul").append(
                                "<li>" + err_values + "</li>"
                            );
                        });
                        $("errorLandRent ul").append(
                            '<span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    } else {
                        $("#errorLandRent ul").append(
                            '<li> Duplicate Original Land Lease </li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    }
                } else {
                    $("#errorLandRent").html("");
                    alert(response.message);
                    $("#LandRentModal").modal("hide");
                    $("#LandRentModal").find("input").val("");
                    $("#landRentInformation").val("");
                    fetchLandRent();
                }
            },
            error: function (response) {
                $(".addlandRent").attr("disabled", null);
                console.log(response);
            },
        });
    });

    function fetchLandRent() {
        $.ajax({
            type: "get",
            url: landRentGet,
            dataType: "json",
            success: function (response) {
                console.log("This is land rents : ", response.landRents);
                let profileStatus = response.profile[0].status;
                $("#LandRentTable").html("");
                if (response.landRents.length !== 0) {
                    $.each(response.landRents, function (key, item) {
                        console.log("land rend id ", item.id);
                        if (item.proposal_land_id == $("#land_land_id").val()) {
                            let landInform = "<tr>";
                            let periodArr = item.leasePeriod.split(",");
                            let period = `${periodArr[0] || 0}နှစ် ${
                                periodArr[1] || 0
                            }လ ${periodArr[2] || 0}ရက်`;

                            switch (item.information) {
                                case 0:
                                    landInform +=
                                        '<td><span class="mm">မူလ</span><span class="en d-none">As Per Proposal</span></td>';
                                    break;

                                case 1:
                                    landInform +=
                                        '<td><span class="mm">ပထမအကြိမ်</span><span class="en d-none">First Time Extenstion</span></td>';
                                    break;

                                case 2:
                                    landInform +=
                                        '<td><span class="mm">ဒုတိယအကြိမ်</span><span class="en d-none">Second Times Extenstion</span></td>';
                                    break;

                                case 3:
                                    landInform +=
                                        '<td><span class="mm">ထပ်တိုး</span><span class="en d-none">Another Extension</span></td>';
                                    break;
                            }

                            let landRentData =
                                landInform +
                                "<td>" +
                                item.leaseStartDate +
                                "</td>\
                                                <td>" +
                                item.leaseEndDate +
                                "</td>\
                                                <td>" +
                                period +
                                "</td>";
                            if (profileStatus != 2) {
                                landRentData +=
                                    '<td><button class="btn btn-danger delete_landRent btn-sm" type="button" value="' +
                                    item.id +
                                    '" >\
                                <i class="far fa-trash-alt"></i></button></td></tr>';
                            } else {
                                landRentData += "</tr>";
                            }

                            $("#LandRentTable").append(landRentData);
                        }
                    });
                } else {
                    $("#LandRentTable").append(noDataHTML);
                }
            },
        });
    }
    $(document).on("click", ".delete_landRent", function (e) {
        e.preventDefault();
        var toDelLandRent = $(this).val();
        if (confirm("Are you sure you want to delete")) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });
            $.ajax({
                type: "delete",
                url: landRentDel,
                data: { toDelLandRent: toDelLandRent },
                success: function (response) {
                    alert(response.message);
                    fetchLandRent();
                },
            });
        }
    });
});
