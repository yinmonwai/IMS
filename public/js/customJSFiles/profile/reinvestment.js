$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    fetchReinvestAmount();
    $("#ReinvestModal").on("hidden.bs.modal",function(){
        $("#errorReinvest").html("");
        $('#reinvestSave').html("Save");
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
            reinvestId: $('#reinvestId').val(),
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
            url: route('proposal.addReinvest'),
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
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"/></ul>';
                    $("#errorReinvest").html(value);
                } else {
                    $("#ReinvestModal").modal("hide");
                    fetchReinvestAmount();
                    alert(response.message);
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
            url: route('proposal.fetchReinvest'),
            dataType: "json",
            success: function (response) {
                $("#reinvestTbody").html("");
                if (response.data.length !== 0) {
                    let profileStatus = response.profile[0].status;
                    $.each(response.data, function (key, item) {
                        const action =
                            profileStatus != 2
                                ? `<button id="edit_reinvest" data-show-modal="ReinvestModal" class="btn btn-warning edit_reinvest btn-sm" type="button" value="${item.id}"><i class="fas fa-edit"></i></button>&nbsp;&nbsp;<button class="btn btn-danger delete_reinvest btn-sm" type="button" value="${item.id}"><i class="far fa-trash-alt"></i></button>`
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
                url: route('proposal.deleteReinvest'),
                data: { id: id },
                success: function (response) {
                    alert(response.message);
                    fetchReinvestAmount();
                },
            });
        }
    });

    $(document).on('click','.edit_reinvest',function(e){
        e.preventDefault();
        $('#reinvestId').val($(this).val());
        $('#reinvestSave').html("Update");
        var data = {
            id: $(this).val()
        };
        $.ajax({
            type: "get",
            url: route("viewReInvestInfo"),
            data: data,
            dataType: "json",
            success: function (res) {
                console.log(res.reInvestInfo);
                $('.budgetYear').val(res.reInvestInfo.BudgetYear);
                $('.reinvestYear').val(res.reInvestInfo.ReinvestBudgetYear);
                $('.fromDate').val(res.reInvestInfo.FromDate);
                $('.toDate').val(res.reInvestInfo.ToDate);
                $('.profit').val(res.reInvestInfo.Profit);
                $('.reinvest_currency').val(res.reInvestInfo.ReinvestCurrency);

                if(res.reInvestInfo.reinvest_tax_exempt == "1"){
                    $('#taxYes').click();
                    $('.taxExemptDiv').removeClass('d-none');
                    $('.approvedYear').val(res.reInvestInfo.ApprovedYear);
                    $('.approvedYearFrom').val(res.reInvestInfo.ApprovedYearFrom);
                    $('.approvedYearTo').val(res.reInvestInfo.ApprovedYearTo);
                    $('.taxIncentiveYear').val(res.reInvestInfo.TaxIncentiveYear);
                    $('.taxYearFrom').val(res.reInvestInfo.TaxYearFrom);
                    $('.taxYearTo').val(res.reInvestInfo.TaxYearTo);
                    $('.taxIncentiveProfit').val(res.reInvestInfo.TaxIncentiveProfit);
                    $('.taxCurrency').val(res.reInvestInfo.TaxCurrency);

                }else{
                    $('#taxExemptDiv').addClass('d-none');
                }

            }
        });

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
        `<span class="en">${year} (From ${from} To ${to})</span>`
    );
}
