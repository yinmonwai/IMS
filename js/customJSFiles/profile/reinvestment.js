$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    fetchReinvestAmount();

    $("#reinvestSave").click(function (e) {
        e.preventDefault();
        var data = {
            budgetYear: $(".budgetYear").val(),
            reinvestYear: $(".reinvestYear").val(),
            fromDate: $(".fromDate").val(),
            toDate: $(".toDate").val(),
            profit: $(".profit").val(),
            reinvestCurrency: $("#reinvest_currency").val(),
            approvedYear: $(".approvedYear").val(),
            approvedYearFrom: $(".approvedYearFrom").val(),
            approvedYearTo: $(".approvedYearTo").val(),
            taxIncentiveYear: $(".taxIncentiveYear").val(),
            taxYearFrom: $(".taxYearFrom").val(),
            taxYearTo: $(".taxYearTo").val(),
            taxIncentiveProfit: $(".taxIncentiveProfit").val(),
            taxCurrency: $("#taxCurrency").val(),
            reinvestTaxExempt: $(
                'input[name="reinvestTaxExempt"]:checked'
            ).val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: addReinvest,
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger">';
                    $.each(
                        response.errors,
                        (key, err_values) =>
                            (value += "<li>" + err_values + "</li>")
                    );
                    value +=
                        '<span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span></ul>';
                    $("#errorReinvest").html(value);
                } else {
                    $("#errorReinvest").html("");
                    $("#ReinvestModal").modal("hide");
                    $("#ReinvestModal").find("input").val("");
                    fetchReinvestAmount();
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });

    function fetchReinvestAmount() {
        $.ajax({
            type: "get",
            url: fetchReinvest,
            dataType: "json",
            success: function (response) {
                $("#reinvestTbody").html("");
                if (response.data.length !== 0) {
                    let profileStatus = response.profile[0].status;
                    $.each(response.data, function (key, item) {
                        var approvedYear = "-";
                        var taxIncentiveYear = "-";
                        var taxIncentiveProfit = "-";
                        var Rcurrency = "";
                        var Tcurrency = "";
                        if (item.ReinvestCurrency == 1) Rcurrency = " $";
                        else Rcurrency = " MMK";

                        if (item.TaxCurrency == 1) Tcurrency = " $";
                        else Tcurrency = " MMK";
                        if (item.ApprovedYear != null) {
                            approvedYear =
                                item.ApprovedYear +
                                "(" +
                                item.ApprovedYearFrom +
                                " မှ " +
                                item.ApprovedYearTo +
                                " အထိ)";
                            taxIncentiveYear =
                                item.TaxIncentiveYear +
                                "(" +
                                item.TaxYearFrom +
                                " မှ " +
                                item.TaxYearTo +
                                " အထိ)";
                            taxIncentiveProfit =
                                item.TaxIncentiveProfit + Tcurrency;
                        }
                        reinvestData =
                            "<tr>\
                        <td>" +
                            item.BudgetYear +
                            "</td>\
                        <td>" +
                            item.ReinvestBudgetYear +
                            "(" +
                            item.FromDate +
                            " မှ " +
                            item.ToDate +
                            " အထိ)</td>\
                        <td>" +
                            item.Profit +
                            Rcurrency +
                            "</td>";
                        if (profileStatus != 2) {
                            reinvestData +=
                                '<td><button class="btn btn-danger delete_reinvest btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td> </tr>';
                        } else {
                            reinvestData += "</tr>";
                        }

                        $("#reinvestTbody").append(reinvestData);
                    });
                } else {
                    $("#reinvestTbody").append(noDataHTML);
                }
            },
        });
    }
    $(document).on("click", ".delete_reinvest", function (e) {
        e.preventDefault();
        var id = $(this).val();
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
                url: deleteReinvest,
                data: { id: id },
                success: function (response) {
                    alert(response.message);
                    fetchReinvestAmount();
                },
            });
        }
    });
});
