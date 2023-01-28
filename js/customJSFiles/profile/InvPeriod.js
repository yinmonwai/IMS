$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchdata();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $("#btnSaveInvPeriod").click(function (event) {
        $("#btnSaveInvPeriod").attr("disabled", true);
        event.preventDefault();
        var data = {
            investmentStartDate: $("#investmentStartDate").val(),
            investmentEndDate: $("#investmentEndDate").val(),
            invYear: $("#invYear").val(),
            invMonth: $("#invMonth").val(),
            invDay: $("#invDay").val(),
        };

        $.ajax({
            url: addInvPeriod,
            type: "POST",
            dataType: "json",
            data: data,
            success: function (res) {
                $("#btnSaveInvPeriod").attr("disabled", null);
                if (res.status == 400) {
                    $("#errorInvPeriod").html(
                        "<ul class='alert alert-danger alert-dismissible'></ul>"
                    );
                    $.each(res.errors, function (key, err_values) {
                        $("#errorInvPeriod ul").append(
                            "<li>" + err_values + "</li>"
                        );

                        $("#errorInvPeriod ul").append(
                            '<button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>'
                        );
                    });
                } else {
                    $("#errorInvPeriod").html("");
                    alert(res.message);
                    $("#invPeriod_info").modal("hide");
                    $("#invPeriod_info").find("input").val("");
                    $("#investmentStartDate").val("");
                    $("#investmentEndDate").val("");

                    fetchdata();
                }
            },
            error: function (res) {
                $("#btnSaveInvPeriod").attr("disabled", null);
                console.log(res);
            },
        });
    });
    $("#invPeriod_info").on("hidden.bs.modal",function(){
        $("#errorInvPeriod").html("");
        $("#invPeriod_info").find("input").val("");
        $("#investmentStartDate").val("");
        $("#investmentEndDate").val("");
        fetchdata();
    })

    $(document).on("click", ".deleteInvPeriod", function (event) {
        event.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                url: deleteInvPeriod,
                type: "delete",
                data: { id: $(this).val() },
                success: function (res) {
                    alert(res.message);
                    fetchdata();
                },
                error: function (res) {
                    console.log(res);
                },
            });
        }
    });

    function fetchdata() {
        $.ajax({
            url: fetchInvPeriod,
            type: "GET",
            success: function (res) {
                if (res.data.length !== 0) {
                    let profileStatus = res.profile[0].status;
                    $("#invPeriodTable").html("");

                    $.each(res.data, function (key, val) {
                        const date = [];
                        if (val.InvYear) date.push(val.InvYear + " နှစ်");
                        if (val.InvMonth) date.push(val.InvMonth + " လ");
                        if (val.InvDay) date.push(val.InvDay + " ရက်");

                        var period = date.join("၊ ");
                        let perData =
                            "<tr>\
					<td>" +
                            val.InvestmentStartDate +
                            "</td>\
					<td>" +
                            val.InvestmentEndDate +
                            "</td>\
					<td>" +
                            period +
                            "</td>";
                        if (profileStatus != 2) {
                            perData +=
                                '<td><button class="btn btn-danger deleteInvPeriod btn-sm" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td> </tr>';
                        } else {
                            perData += "</tr>";
                        }

                        $("#invPeriodTable").append(perData);
                    });
                } else {
                    $("#invPeriodTable").html(noDataHTML);
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
