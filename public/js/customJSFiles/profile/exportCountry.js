$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchExportCountry();
    function fetchExportCountry() {
        $.ajax({
            type: "get",
            url: route('getExportCountry'),
            dataType: "json",
            success: function (response) {
                if (response.exportCountry.length !== 0) {
                    $("#exportTable").html("");
                    // console.log(response.exportCountry);
                    $.each(response.exportCountry, function (key, item) {
                        $("#exportTable").append(
                            "<tr>\
									<td>" +
                                item.CountryName +
                                '</td>\
									<td><button class="btn btn-danger delete_exportCountry btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>'
                        );
                    });
                } else {
                    $("#exportTable").html(noDataHTML);
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    }
    $(document).on("click", ".delete_exportCountry", function (e) {
        e.preventDefault();
        var country = $(this).val();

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
                url: route('deleteExportCountry'),
                data: { country: country },
                success: function (response) {
                    alert(response.message);
                    fetchExportCountry();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    $(".addExportCountry").click(function (e) {
        e.preventDefault();
        var data = {
            country: $(".exportCountry").val(),
        };
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(data);
        $.ajax({
            type: "post",
            url: route('addExportCountry'),
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#errorExport").html("");
                    $("#errorExport").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorExport").append("<li>" + err_values + "</li>");
                    });
                } else {
                    $("#errorExport").html("");
                    $("#export_country").modal("hide");
                    alert(response.message);
                    $("#export_country").find("select").val("");
                    fetchExportCountry();
                }
            },
        });
    });
});
