$(document).ready(function () {
    const noDataHTML =
        '<tr><td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="7">No Data Added</td></tr>';

    fetchLandArea();
    $(".addLandArea").click(function (e) {
        $(".addLandArea").attr("disabled", true);
        e.preventDefault();
        var data = {
            information: $("#landAeraInformation").val(),
            landAreaAcres: $("#landArea").val(),
            landType: $("#landType").val(),
            landLeasePrice: $("#landLeasePrice").val(),
            paymentType: $("#paymentType").val(),
            currency_id: $("#currency_id").val(),
            proposal_land_id: $("#land_land_id").val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: landAreaAdd,
            data: data,
            dataType: "json",
            success: function (response) {
                $(".addLandArea").attr("disabled", null);
                if (response.status == 400) {
                    $("#errorLandArea").html(
                        "<ul class='alert alert-danger'></ul>"
                    );
                    if (response.err_values != undefined) {
                        $.each(response.errors, function (key, err_values) {
                            $("#errorLandArea ul").append(
                                "<li>" +
                                    err_values +
                                    '</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                            );
                        });
                    } else {
                        $("#errorLandArea ul").append(
                            '<li> Duplicate Original Land Area </li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    }
                } else {
                    $("#errorLandArea").html("");
                    alert(response.message);
                    $("#LandAreaModal").modal("hide");
                    $("#LandAreaModal").find("input").val("");
                    $("#landAeraInformation").val(" ");
                    $("#landType").val(" ");
                    fetchLandArea();
                }
            },
            error: function (response) {
                $(".addLandArea").attr("disabled", null);
                console.log(response);
            },
        });
    });

    function fetchLandArea() {
        $.ajax({
            type: "get",
            url: landAreaGet,
            dataType: "json",
            success: function (response) {
                // console.log("This is land rents : ", response.landAeras);
                let profileStatus = response.profile[0].status;
                $("#landAreaTable").html("");
                if (response.landAreas.length !== 0) {
                    $.each(response.landAreas, function (key, item) {
                        if (item.proposal_land_id == $("#land_land_id").val()) {
                            let landInform = "";
                            let landTypeText = "";
                            let currency =
                                item.currency_id == 1 ? "USD" : "MMK";
                            let payment =
                                item.paymentType == 1
                                    ? "Per Year"
                                    : "Per Month";
                            console.log(
                                "this is land inform data ",
                                item.information
                            );
                            switch (item.information) {
                                case 0:
                                    landInform =
                                        '<td><span class="mm">မူလ</span><span class="en d-none">As Per Proposal</span></td>';
                                    break;

                                case 1:
                                    landInform =
                                        '<td><span class="mm">ပထမအကြိမ်</span><span class="en d-none">First Time Extenstion</span></td>';
                                    break;

                                case 2:
                                    landInform =
                                        '<td><span class="mm">ဒုတိယအကြိမ်</span><span class="en d-none">Second Times Extenstion</span></td>';
                                    break;

                                case 3:
                                    landInform =
                                        '<td><span class="mm">ထပ်တိုး</span><span class="en d-none">Another Extension</span></td>';
                                    break;
                            }
                            console.log("this is land inform ", landInform);

                            $.each(response.landTypes, (key, landType) => {
                                if (landType.id == item.landType) {
                                    landTypeText = `<td><span class="mm">${landType.nameMM}</span>
                                                        <span class="en d-none">${landType.name}</span></td>`;
                                }
                            });

                            let landAreaData =
                                "<tr>" +
                                landInform +
                                "<td>" +
                                item.landAreaAcres +
                                "</td>" +
                                landTypeText +
                                "<td>" +
                                (item.leasePriceOneYear ||
                                    item.leasePriceOneMonth) +
                                "</td>\
                            <td>" +
                                payment +
                                "</td>\
                            <td>" +
                                currency +
                                "</td>";

                            if (profileStatus != 2) {
                                landAreaData +=
                                    '<td><button class="btn btn-danger delete_landArea btn-sm" type="button" value="' +
                                    item.id +
                                    '" >\
                                <i class="far fa-trash-alt"></i></button></td></tr>';
                            } else {
                                landAreaData += "</tr>";
                            }

                            $("#landAreaTable").append(landAreaData);
                        }
                    });
                } else {
                    $("#landAreaTable").append(noDataHTML);
                }
            },
        });
    }
    $(document).on("click", ".delete_landArea", function (e) {
        e.preventDefault();
        var toDelLandArea = $(this).val();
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
                url: landAreaDel,
                data: { toDelLandArea: toDelLandArea },
                success: function (response) {
                    alert(response.message);
                    fetchLandArea();
                },
            });
        }
    });
});
