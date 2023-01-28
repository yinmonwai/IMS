$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    fetchReinvestAmount();
    $("#ReinvestModal").on("hidden.bs.modal",function(){
        $("#errorReinvest").html("");
        this.reset();
        $(this).find('input').trigger('change');
    });

    $('input[name="reinvest"]').click(function() {
        if ($("#reinvestYes").is(":checked")) {
            $('#reinvestDiv').removeClass('d-none');
        } else {
            $('#reinvestDiv').addClass('d-none');
        }
    });

    $('input[name="reinvestTaxExempt"]').click(function() {
        if ($("#taxYes").is(":checked")) {
            $('#taxExemptDiv').removeClass('d-none');
        } else {
            $('#taxExemptDiv').addClass('d-none');
        }
    });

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
                    let value =
                        '<ul class="alert alert-danger alert-dismissible">';
                    $.each(
                        response.errors,
                        (key, err_values) =>
                            (value += "<li>" + err_values + "</li>")
                    );
                    value +=
                        '<button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"/></ul>';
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
                        const action =
                            profileStatus != 2
                                ? `<button class="btn btn-danger delete_reinvest btn-sm" type="button" value="${item.id}"><i class="far fa-trash-alt"></i></button>`
                                : "";

                        reinvestData = `<tr>
                            <td>${item.BudgetYear}</td>
                            <td>${formatBudgetYear(
                                item.ReinvestBudgetYear,
                                item.FromDate,
                                item.ToDate
                            )}</td>
                            <td>${formatCur(
                                item.Profit,
                                item.reinvest_cur
                            )}</td>
                            <td>${formatBudgetYear(
                                item.ApprovedYear,
                                item.ApprovedYearFrom,
                                item.ApprovedYearTo
                            )}</td>
                            <td>${formatBudgetYear(
                                item.TaxIncentiveYear,
                                item.TaxYearFrom,
                                item.TaxYearTo
                            )}</td>
                            <td>${formatCur(
                                item.TaxIncentiveProfit,
                                item.tax_cur
                            )}</td>
                            <td>${action}</td>
                        </tr>`;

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

function formatCur(amount, cur) {
    if (!amount) return "-";
    return `${amount} ${cur.type}`;
}

function formatBudgetYear(year, from, to) {
    if (!year) return "-";
    return (
        `<span class="mm">${year} (${from} မှ ${to} အထိ)</span>` +
        `<span class="eng">${year} (From ${from} To ${to})</span>`
    );
}
