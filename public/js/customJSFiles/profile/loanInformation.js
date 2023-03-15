$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="11">No Data Added</td>';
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
                                            <td>${item.country?.CountryName ?? '-'}</td>
                                            <td>${item.creditor_relation?.creditor_relation_en ?? '-'}</td>
                                            <td>${item.term_range?.termrange_en ?? '-'}</td>
											<td>${item.LoanAmount}</td>
											<td>${item.interest}</td>
											<td>${item.currency?.type ?? '-'}</td>`;
                        if (item.LoanAttah == null) {
                            loanInfoTable += `<td>-</td>`;
                        } else {
                            loanInfoTable += `<td><a href="${item.LoanAttah}" class="btn btn-info btn-info">View</a></td>`;
                        }
                        if (profileStatus != 2) {
                            loanInfoTable += `<td><button id="edit_loan" data-show-modal="loan_info" class="btn btn-warning edit_loan btn-sm" type="button" value="${item.id}"><i class="fas fa-edit"></i></button>&nbsp;&nbsp;<button class="btn btn-danger delete_loan btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>\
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
        $('#loanInformationButton').html('Save');
        $("#attachView").html("");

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
    $(document).on('click','#edit_loan',function(e){
        e.preventDefault();
        $('#loanId').val($(this).val());
        $('#loanInformationButton').html('Update');
        var data = {
            id: $(this).val()
        };
        $.ajax({
            type: "get",
            url: route("viewLoanInfo"),
            data: data,
            dataType: "json",
            success: function (res) {
                console.log(res.loanInfo);
                $('#loanType').val(res.loanInfo.LoanType);
                $('#loanInfo').val(res.loanInfo.LoanInfo);
                $('#loanOrg').val(res.loanInfo.LoanOrganization);
                $('#loancountry').val(res.loanInfo.country_id);
                $('#creditorRelation').val(res.loanInfo.creditor_relation_id);
                $('#loanTermRange').val(res.loanInfo.term_range_id);
                $('#loanInterest').val(res.loanInfo.interest);
                $('#loanAmount').val(res.loanInfo.LoanAmount);
                $('#reinvestCurrency').val(res.loanInfo.currency_id);
                if(res.loanInfo.LoanAttah !=null){
                    $('#loanYes').click();

                    $("#attachView").html("");
                    let attachView = '<div><a href="'+res.loanInfo.LoanAttah+'" class="btn btn-info btn-info">View</a></div>';
                    $('#attachView').html(attachView);

                }
            }
        });
    });
});
