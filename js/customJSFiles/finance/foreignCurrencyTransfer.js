$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchBudgetInfo();
    fetchFundInfo();
    // // console.log(directorGet);
    function fetchBudgetInfo() {
        let budgetInfoTable = "";
        $.ajax({
            type: "get",
            url: budgetYearGet,
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.budgetInfo.length !== 0) {
                    $("#budgetInfoTable").html("");

                    $.each(response.budgetInfo, function (key, item) {
                        budgetInfoTable += `<tr>
                                            <td>${item.budgetYear}</td>
                                            <td>${item.gross}</td>
											<td>${item.remainProfit}</td>
                                            <td>${item.type}</td>`;
                        budgetInfoTable += `<td><button class="btn btn-danger delete_budgetYear btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>`;
                        $("#budgetInfoTable").html(budgetInfoTable);
                    });
                } else {
                    budgetInfoTable = noDataHTML;
                    $("#budgetInfoTable").html(budgetInfoTable);
                }
            },
        });
    }
    $(document).on("click", ".delete_budgetYear", function (e) {
        e.preventDefault();
        var budget_id = $(this).val();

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
                url: budgetYearDelete,
                data: { budget_id: budget_id },
                success: function (response) {
                    fetchBudgetInfo();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // budget year  add
    $(document).on("submit", "#addBudgetInfo", function (e) {
        e.preventDefault();
        let formData = new FormData($("#addBudgetInfo")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: budgetYearAdd,
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorBudgetInfo").html("");
                    $("#errorBudgetInfo").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorBudgetInfo").append(
                            "<li>" + err_values + "</li>"
                        );
                    });
                } else {
                    $("#errorBudgetInfo").html("");
                    $("#errorBudgetInfo").removeClass("alert alert-danger");
                    $("#budget_info").modal("hide");
                    fetchBudgetInfo();
                    alert(response.message);
                    $("#budget_info").find("input").val("");
                    $("#budget_info").find("select").val("");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
    $("#budget_info").on("hidden.bs.modal", function(){
        addBudgetInfo.reset();
        fetchBudgetInfo();
    });

    //fund repatriation information add
    $(document).on("submit", "#addFundInfo", function (e) {
        e.preventDefault();
        let formData = new FormData($("#addFundInfo")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: fundAdd,
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorFund").html("");
                    $("#errorFund").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorFund").append("<li>" + err_values + "</li>");
                    });
                } else {
                    $("#errorFund").html("");
                    $("#errorFund").removeClass("alert alert-danger");
                    $("#foreign_currency").modal("hide");
                    fetchFundInfo();
                    alert(response.message);
                    $("#foreign_currency").find("input").val("");
                    $("#foreign_currency").find("select").val("");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
    function fetchFundInfo() {
        let fundInfoTable = "";
        $.ajax({
            type: "get",
            url: fundInfoGet,
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.fundInfo.length !== 0) {
                    $("#fundInfoTable").html("");

                    $.each(response.fundInfo, function (key, item) {
                        fundInfoTable += `<tr>
                                            <td>${item.name}</td>
                                            <td>${item.ratio}%</td>
											<td>${item.repatriateAmount}</td>
                                            <td>${item.type}</td>
                                            <td>${item.CountryName}</td>
                                            <td>${item.receiver_bank}</td>
                                            <td>${item.transfer_bank}</td>
                                            <td>${item.bank_account_no}</td>`;
                        fundInfoTable += `<td><button class="btn btn-danger delete_fund btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>`;
                        $("#fundInfoTable").html(fundInfoTable);
                    });
                } else {
                    fundInfoTable = noDataHTML;
                    $("#fundInfoTable").html(fundInfoTable);
                }
            },
        });
    }
    $("#foreign_currency").on("hidden.bs.modal", function(){
        addFundInfo.reset();
        fetchFundInfo();
    });
    $(document).on("click", ".delete_fund", function (e) {
        e.preventDefault();
        var fund_id = $(this).val();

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
                url: fundDelete,
                data: { fund_id: fund_id },
                success: function (response) {
                    fetchFundInfo();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });
});
