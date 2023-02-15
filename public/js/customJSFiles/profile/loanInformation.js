$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchLoanInfo();
    // // console.log(directorGet);
    function fetchLoanInfo() {
        let loanInfoTable = "";

        $.ajax({
            type: "get",
            url: route('getLoanInfo'),
            dataType: "json",
            success: function (response) {
                // console.log(response)
                //  console.log(response.director)
                if (response.loanInfo.length !== 0) {
                    let profileStatus = response.profile[0].status;
                    $("#loanInfoTable").html("");

                    $.each(response.loanInfo, function (key, item) {
                        // console.log(item)

                        loanInfoTable += `<tr>
                                            <td>${item.name}</td>
											<td>${item.LoanInfo}</td>
											<td>${item.LoanOrganization}</td>
											<td>${item.LoanAmount}</td>
											<td>${item.interest}</td>
											<td>${item.currency}</td>`;
                        if (item.LoanAttah == null) {
                            loanInfoTable += `<td>-</td>`;
                        } else {
                            loanInfoTable += `<td><a href="${item.LoanAttah}" class="btn btn-info btn-info">View</a></td>`;
                        }
                        if (profileStatus != 2) {
                            loanInfoTable += `<td><button class="btn btn-danger delete_loan btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>\
									</tr>`;
                        }

                        $("#loanInfoTable").html(loanInfoTable);
                    });
                } else {
                    loanInfoTable = noDataHTML;
                    $("#loanInfoTable").html(loanInfoTable);
                }
            },
        });
    }
    $(document).on("click", ".delete_loan", function (e) {
        e.preventDefault();
        var loan_id = $(this).val();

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
                url: route('deleteLoanInfo'),
                data: { deleteLoan: loan_id },
                success: function (response) {
                    fetchLoanInfo();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });
    $("#loan_info").on("hidden.bs.modal",function(){
        $("#errorLoan").html("");
        addTransferInfo.reset();
        $("#addTransferInfo").find("select, input").trigger('change');
        $(".loanAttach").hide(1000);

    });
    // loan add
    $(document).on("submit", "#addTransferInfo", function (e) {
        $("#loanInformationButton").attr("disabled", true);
        e.preventDefault();
        let formData = new FormData($("#addTransferInfo")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: route('addLoanInfo'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $("#loanInformationButton").attr("disabled", null);
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger alert-dismissible">';
                    $.each(
                        response.errors,
                        (key, err_values) =>
                            (value += "<li>" + err_values + "</li>")
                    );
                    value +=
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" ></button></ul>';
                    $("#errorLoan").html(value);
                } else {
                    $("#errorLoan").html("");
                    $("#errorLoan").removeClass("alert alert-danger");
                    $("#loan_info").modal("hide");
                    fetchLoanInfo();
                    alert(response.message);
                    $("#addTransferInfo").get(0).reset();
                    $("#addTransferInfo").find("select, input").trigger('change');
                    $(".loanAttach").hide(1000);
                }
            },
            error: function (response) {
                $("#loanInformationButton").attr("disabled", null);
                console.log(response);
            },
        });
    });
});
