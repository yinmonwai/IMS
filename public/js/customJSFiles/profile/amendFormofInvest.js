$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="15">No Data Added</td>';
    fetchInvestorCompanyAmend();
    // console.log(directorGet);
    function fetchInvestorCompanyAmend() {
        let investComTable = "";
        $.ajax({
            type: "get",
            url: investComAmendGet,
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.investComInfo.length !== 0) {
                    // $("#investComTable").html("");
                    $(".investComTable").html("");

                    $.each(response.investComInfo, function (key, item) {
                        //  console.log(item);
                        investComTable += `<tr>`;
                        // let investname = '-';
                        // if (item.name != null) {
                        //     investname = item.name;
                        // } else if (item.CompanyName != null) {
                        //     investname = item.CompanyName;
                        // } else if (item.GovernmentName != null) {
                        //     investname = item.GovernmentName;
                        // }

                        //  <td>${item.country?.CountryName || item.nationality?.NationalityName || '-'}</td>
                        // data-bs-target="#shareholderDetail"
                        investComTable += ` <td>${item.type}</td>
                            <td>${item.name||item.CompanyName||item.GovernmentName||'-'}</td>
                            <td>${item.ultiInvest}</td>;
                            <td>${item.ulticountry.CountryName}</td>
                            <td>${item.qty}</td>
                            <td>${item.rate}</td>
                            <td>${item.ratio}</td>
                            <td>${item.total}</td>
                            <td>${item.currency.type}</td>
                            <td style="width:100px;"><button type="button" class="btn btn-warning edit_investmentCom ms-1 btn-sm me-2" value="${item.id}" data-bs-toggle="modal" data-bs-target="#investment_company"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger delete_investmentCom btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>
                        </tr>`;
                        // $("#investComTable").html(investComTable);
                        $(".investComTable").html(investComTable);
                    });
                } else {
                    investComTable = noDataHTML;
                    // $("#investComTable").html(investComTable);
                    $(".investComTable").html(investComTable);
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    }
    $(document).on("click", ".delete_investmentCom", function (e) {
        e.preventDefault();
        var investmentCom_id = $(this).val();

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
                url: investComAmendDel,
                data: { deleteInvestment: investmentCom_id },
                success: function (response) {
                    fetchInvestorCompanyAmend();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // capital add
    $(document).on("submit", "#addInvestCom", function (e) {
        $(".add_shareTransfer").attr("disabled", true);
        e.preventDefault();
        let formData = new FormData($("#addInvestCom")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: investComAmendAdd,
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorInvest").html("<ul class='alert alert-danger alert-dismissible'></ul>");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorInvest ul").append(
                            "<li>" + err_values  + "</li>"
                        );
                    });
                    $("#errorInvest ul").append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                    );
                } else if (response.status == 250) {
                    $("#errorInvest").html("<ul class='alert alert-danger alert-dismissible'></ul>");
                    $("#errorInvest ul").append(
                        "<li>" + response.errors  + "</li>"
                    );
                    $("#errorInvest ul").append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                    );
                } else {
                    $("#errorInvest").html("");
                    $("#errorInvest").removeClass("alert alert-danger");
                    $("#investment_company").modal("hide");
                    fetchInvestorCompanyAmend();
                    alert(response.message);
                    $("#investment_company").find("input").val("");
                    $("#investment_company").find("textarea").val("");
                    $(".currency").val("");
                    $(".Country2").val("");
                    $(".shareNationality").val("");
                    $(".shareHolderType").val('Individual').trigger('change');
                }
            },
            error: function (response) {
                console.log(response);
            },
            complete: function(){
                $(".add_shareTransfer").attr("disabled", null);
            }
        });
    });
    $("#investment_company").on("hidden.bs.modal", function(){
        $("#errorInvest").html("");
        $("#investment_company").find("input").val("");
        $("#investment_company").find("textarea").val("");
        $(".currency").val("");
        $(".currency2").val("");
        $(".Country2").val("");
        $(".shareNationality").val('').trigger('change');
        $(".ultiCountry").val('').trigger('change');
        $(".shareHolderType").val('Individual').trigger('change');
        $('.add_shareTransfer').html('Save Changes');
    });


    $(document).on("click", ".edit_investmentCom", function (e) {
        $('.add_shareTransfer').html('Update');
        e.preventDefault();
        var shareholder_id = $(this).val();
        // console.log(shareholder_id);
        $.ajax({
            type: "GET",
            url: investComDetail,
            data: { sharholderID: shareholder_id },
            dataType: "json",
            success: function (response) {
                if (response.status == 404) {
                    $("#success_message").html("");
                    $("#success_message").addClass("alert alert-danger");
                    $("#success_message").text(response.message);
                } else {
                    $('#id').val(shareholder_id);
                    $(".shareqty").val(response.shareholder.qty);
                    $(".sharerate").val(response.shareholder.rate);
                    $(".shareratio").val(response.shareholder.ratio);
                    $(".sharetotal").val(response.shareholder.total);
                    $(".currency").val(response.shareholder.currency_id);
                    $("#ultiInvest").val(response.shareholder.ultiInvest);
                    $("#ultiCountry").val(response.shareholder.ultiCountry).trigger('change');
                    $("#incash").val(response.shareholder.incash);
                    $("#inkind").val(response.shareholder.inkind);
                    $("#loan").val(response.shareholder.loan);
                    $("#ckltotal").val(response.shareholder.ckltotal);
                    $("#ckltotal1").val(response.shareholder.ckltotal);
                    $("#currency2_id").val(response.shareholder.currency2_id);
                    $("#totalpercent").val(response.shareholder.totalpercent);

                    if(response.shareholder.name !=null){
                        $('.shareHolderType').val('Individual').trigger('change');
                        $('#shareHolderName').val(response.shareholder.name);
                        $('#shareNationality').val(response.shareholder.nationality_id).trigger('change');
                        $('#sharePassport').val(response.shareholder.passport);
                    }else if(response.shareholder.CompanyName !=null){
                        $('.shareHolderType').val('Company').trigger('change');
                        $('#country2').val(response.shareholder.country_id).trigger('change');
                        $('#shareCompanyName').val(response.shareholder.CompanyName);
                        $('#shareCompanyRegNo').val(response.shareholder.CompanyRegistrationNo);
                        $('#shareCompanyRegDate').val(response.shareholder.CompanyRegistrationDate);

                    }else{
                        $('.shareHolderType').val('Government').trigger('change');
                        $('#shareGovernmentName').val(response.shareholder.GovernmentName);
                        $('#shareGovAddress').val(response.shareholder.GovernmentAddress);

                    }
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
});
