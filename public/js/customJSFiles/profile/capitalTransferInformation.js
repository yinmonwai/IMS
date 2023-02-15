$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchCapitalInfo();
    // // console.log(directorGet);
    function fetchCapitalInfo() {
        let transferInfoTable = "";
        $.ajax({
            type: "get",
            url: route('getCapitalInfo'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.capitalInfo.length !== 0) {
                    $("#transferInfoTable").html("");

                    $.each(response.capitalInfo, function (key, item) {
                        transferInfoTable += `<tr>
                                            <td>${item.TransfereeType}</td>
                                            <td>${item.TransfereeName}</td>
                                            <td>${item.AmountUSD}</td>
                                            <td><button class="btn btn-danger delete_capital btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>
								                </tr>`;
                        $("#transferInfoTable").html(transferInfoTable);
                    });
                } else {
                    transferInfoTable = noDataHTML;
                    $("#transferInfoTable").html(transferInfoTable);
                }
            },
        });
    }
    $(document).on("click", ".delete_capital", function (e) {
        e.preventDefault();
        var capital_id = $(this).val();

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
                url: route('deleteCapitalInfo'),
                data: { deleteCapital: capital_id },
                success: function (response) {
                    fetchCapitalInfo();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // capital add
    $(document).on("submit", "#addCapitalinfo", function (e) {
        e.preventDefault();
        let formData = new FormData($("#addCapitalinfo")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        console.log(formData);
        $.ajax({
            type: "post",
            url: route('addCapitalInfo'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorTransfer").html("");
                    $("#errorTransfer").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorTransfer").append(
                            "<li>" + err_values + "</li>"
                        );
                    });
                } else {
                    $("#errorTransfer").html("");
                    $("#errorTransfer").removeClass("alert alert-danger");
                    $("#transfer_info").modal("hide");
                    fetchCapitalInfo();
                    alert(response.message);
                    $("#transfer_info").find("input").val("");
                    $("#transfer_info").find("select").val("");
                }
            },
        });
    });
});
