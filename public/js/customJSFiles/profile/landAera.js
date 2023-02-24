$(document).ready(function () {
    const noDataHTML =
        '<tr><td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="7">No Data Added</td></tr>';

    fetchLandArea();
    $(".addLandArea").click(function (e) {
        $(".addLandArea").attr("disabled", true);
        e.preventDefault();
        var data = {
            landAreaId: $('#landAreaId').val(),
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
            url: route('addLandArea'),
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#errorLandArea").html(
                        "<ul class='alert alert-danger alert-dismissible'></ul>"
                    );
                        $.each(response.errors, function (key, err_values) {
                            $("#errorLandArea ul").append(
                                "<li>" +
                                    err_values +
                                    '</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" ></button>'
                            );
                        });
                } else {
                    alert(response.message);
                    $("#LandAreaModal").modal("hide");
                    fetchLandArea();
                }
            },
            complete() {
                $(".addLandArea").attr("disabled", null);
            },
            error: function (response) {
                console.log(response);
            },
        });
    });

    $("#LandAreaModal").on('hidden.bs.modal', function () {
        $("#errorLandArea").html("");
        $('.addLandArea').html('Save');
        this.reset()
    })

    function fetchLandArea() {
        $.ajax({
            type: "get",
            url: route('getLandArea'),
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
                                        '<td><span class="mm">မူလ</span><span class="en">As Per Proposal</span></td>';
                                    break;

                                case 1:
                                    landInform =
                                        '<td><span class="mm">ပထမအကြိမ်</span><span class="en">First Time Extenstion</span></td>';
                                    break;

                                case 2:
                                    landInform =
                                        '<td><span class="mm">ဒုတိယအကြိမ်</span><span class="en">Second Times Extenstion</span></td>';
                                    break;

                                case 3:
                                    landInform =
                                        '<td><span class="mm">ထပ်တိုး</span><span class="en">Another Extension</span></td>';
                                    break;
                            }
                            console.log("this is land inform ", landInform);



                            let landAreaData =
                                "<tr>" +
                                landInform +
                                "<td>" +
                                item.landAreaAcres +
                                "</td>" +
                                `<td>${item.landType}</td>` +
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
                                    '<td><button id="edit_landArea" data-show-modal="LandAreaModal" class="btn btn-warning edit_landArea btn-sm" type="button" value="' +
                                    item.id +
                                    '" ><i class="fas fa-edit"></i></button>&nbsp;&nbsp;<button class="btn btn-danger delete_landArea btn-sm" type="button" value="' +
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
                url: route('deleteLandArea'),
                data: { toDelLandArea: toDelLandArea },
                success: function (response) {
                    alert(response.message);
                    fetchLandArea();
                },
            });
        }
    });
    $(document).on('click','#edit_landArea',function(e){
        e.preventDefault();
        $('.addLandArea').html('Update');
        $('#landAreaId').val($(this).val());
        var data = {
            id: $(this).val()
        };
        $.ajax({
            type: "get",
            url: route("viewLandAreaInfo"),
            data: data,
            dataType: "json",
            success: function (res) {
                console.log(res.landAreaInfo);
                $('#landAeraInformation').val(res.landAreaInfo.information);
                $('#landArea').val(res.landAreaInfo.landAreaAcres);
                $('#landType').val(res.landAreaInfo.landType);
                // var leasePrice = res.landAreaInfo.leasePriceOneMonth?
                $('#landLeasePrice').val(res.landLeasePrice);
                $('#paymentType').val(res.landAreaInfo.paymentType);
                $('#currency_id').val(res.landAreaInfo.currency_id);


            }
        });

    });
});
