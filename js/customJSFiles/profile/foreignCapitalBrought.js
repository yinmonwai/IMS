$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchForeignCapital();
    // // console.log(directorGet);
    function fetchForeignCapital() {
        let foreignCapitalInfoTable = "";
        $.ajax({
            type: "get",
            url: getForeignCapitalBrought,
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.foreignCapital.length !== 0) {
                    let profileStatus = response.profile[0].status;
                    $("#foreignCapitalTable").html("");

                    $.each(response.foreignCapital, function (key, item) {
                        foreignCapitalInfoTable += `<tr>`;
                        if (item.type == "0") {
                            foreignCapitalInfoTable += `<td>မူလ</td>`;
                        } else {
                            foreignCapitalInfoTable += `<td>ထပ်တိုး</td>`;
                        }
                        foreignCapitalInfoTable += `<td>${item.CapitalBroughtDateFrom}</td>
                                            			<td>${item.CapitalBroughtDateTo}</td>`;
                        if (
                            item.capital_brought_year != 0 &&
                            item.capital_brought_month != 0
                        ) {
                            foreignCapitalInfoTable += `<td>${item.capital_brought_year}နှစ် ${item.capital_brought_month}လ</td>`;
                        } else if (
                            item.capital_brought_year == 0 &&
                            item.capital_brought_month != 0
                        ) {
                            foreignCapitalInfoTable += `<td>${item.capital_brought_month}လ</td>`;
                        } else {
                            foreignCapitalInfoTable += `<td>${item.capital_brought_year}နှစ်</td>`;
                        }

                        if (profileStatus != 2) {
                            foreignCapitalInfoTable += `<td><button class="btn btn-danger delete_foreignCapital btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>\
										</tr>`;
                        }

                        $("#foreignCapitalTable").html(foreignCapitalInfoTable);
                    });
                } else {
                    foreignCapitalInfoTable = noDataHTML;
                    $("#foreignCapitalTable").html(foreignCapitalInfoTable);
                }
            },
        });
    }
    $(document).on("click", ".delete_foreignCapital", function (e) {
        e.preventDefault();
        var foreignCapital_id = $(this).val();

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
                url: delForeignCapitalBrought,
                data: { foreignCapital_id: foreignCapital_id },
                success: function (response) {
                    fetchForeignCapital();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // foreign capital brought period add
    $(document).on("submit", "#addForeignCapitalBrought", function (e) {
        $("#foreignCapitalButton").attr("disabled", true);
        e.preventDefault();
        let formData = new FormData($("#addForeignCapitalBrought")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: addForeignCapitalBrought,
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $("#foreignCapitalButton").attr("disabled", null);
                if (response.status == 400) {
                    $("#errorCapitalBrought").html("");
                    $("#errorCapitalBrought").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorCapitalBrought").append(
                            "<li>" +
                                err_values +
                                '</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else {
                    $("#errorCapitalBrought").html("");
                    $("#errorCapitalBrought").removeClass("alert alert-danger");
                    $("#foreignCapital_info").modal("hide");
                    fetchForeignCapital();
                    alert(response.message);
                    $("#foreignCapital_info").find("input").val("");
                    $("#foreigncapitalselect").val("");
                }
            },
            error: function (response) {
                $("#foreignCapitalButton").attr("disabled", null);
                console.log(response);
            },
        });
    });
});
