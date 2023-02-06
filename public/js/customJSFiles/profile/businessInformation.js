$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    function fetchBusinessInfo() {
        $.ajax({
            type: "get",
            url: businessInfoGet,
            dataType: "json",
            success: function (response) {
                if (response.businessInfo.length !== 0) {
                    $("#businessInfoTable").html("");
                    let localratio = "";
                    let foreignratio = "";
                    let exportCountry = "";

                    $.each(response.businessInfo, function (key, item) {
                        if (item.localRatio == null) {
                            localratio = "-";
                        } else {
                            localratio = item.localRatio;
                        }

                        if (item.foreignRatio == null) {
                            foreignratio = "-";
                            exportCountry = "-";
                        } else {
                            foreignratio = item.foreignRatio;
                            exportCountry = item.CountryName;
                        }

                        $("#businessInfoTable").append(
                            "<tr>\
									<td>" +
                                item.name +
                                "</td>\
									<td>" +
                                item.Brand +
                                "</td>\
									<td>" +
                                localratio +
                                "</td>\
									<td>" +
                                foreignratio +
                                "</td>\
									<td>" +
                                exportCountry +
                                '</td>\
									<td><button class="btn btn-danger delete_businessInfo btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>'
                        );
                    });
                } else {
                    $("#businessInfoTable").append(noDataHTML);
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    }
    $(document).on("click", ".delete_businessInfo", function (e) {
        e.preventDefault();
        var business_id = $(this).val();

        if (confirm("Are you sure you want to delete") == true) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });
            $.ajax({
                type: "delete",
                url: businessInfoDel,
                data: { business_id: business_id },
                success: function (response) {
                    alert(response.message);
                    fetchBusinessInfo();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    $(".addBusinessInfo").click(function (e) {
        e.preventDefault();
        var data = {
            hscode: $(".businessHS").val(),
            brand: $(".businessBrand").val(),
            localratio: $(".localBusinessRatio").val(),
            foreignratio: $(".foreignBusinessRatio").val(),
            exportCountry: $(".businessCountry").val(),
        };
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        console.log(data);
        $.ajax({
            type: "post",
            url: businessInfoAdd,
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#errorBusiness").html("");
                    $("#errorBusiness").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorBusiness").append(
                            "<li>" + err_values + "</li>"
                        );
                    });
                } else {
                    $("#errorBusiness").html("");
                    $("#business_info").modal("hide");
                    alert(response.message);
                    $("#business_info").find("input").val("");
                    $("#business_info").find("select").val("");
                    fetchBusinessInfo();
                }
            },
        });
    });
});
