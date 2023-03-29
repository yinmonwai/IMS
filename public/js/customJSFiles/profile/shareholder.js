$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchShareholder();
    $(".add_shareHolder").click(function (e) {
        $(".add_shareHolder").attr("disabled", true);
        e.preventDefault();

        var data = {
            id: $('#share_id').val(),
            country1: $("#country1").val(),
            country2: $("#country2").val(),
            type: $(".shareHolderType").val(),
            shareHolderName: $(".shareHolderName").val(),
            shareNationality: $(".shareNationality").val(),
            sharePassport: $(".sharePassport").val(),
            shareCompanyName: $(".shareCompanyName").val(),
            shareCompanyRegNo: $(".shareCompanyRegNo").val(),
            shareCompanyRegDate: $(".shareCompanyRegDate").val(),
            shareGovernmentName: $(".shareGovernmentName").val(),
            shareGovAddress: $(".shareGovAddress").val(),
            shareQty: $(".shareQty").val(),
            shareRate: $(".shareRate").val(),
            shareRatio: $(".shareRatio").val(),
            shareTotal: $(".shareTotal").val(),
            currency_id: $(".currency").val(),
            incash: $("#incash").val(),
            inkind: $("#inkind").val(),
            loan: $("#loan").val(),
            ckltotal: $("#ckltotal").val(),
            currency2_id: $("#currency2_id").val(),
            totalpercent: $("#totalpercent").val(),
            ultiInvest: $('#ultiInvest').val(),
            ultiCountry: $('.ultiCountry').val(),
            hasUltimateShareholder: $("input[name=hasUltimateShareholder]:checked").val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: route('addShareholder'),
            data: data,
            dataType: "json",
            success: function (response) {
                $(".add_shareHolder").attr("disabled", null);
                // console.log(response);
                if (response.status == 400) {
                    const ul = $("#errorShareholder")
                        .html('<ul class="alert alert-danger alert-dismissible"></ul>')
                        .find("ul");
                    $.each(response.errors, function (key, err_values) {
                        ul.append("<li>" + err_values + "</li>");
                    });
                    ul.append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                    );
                } else if (response.status == 250) {
                    const ul = $("#errorShareholder")
                        .html('<ul class="alert alert-danger alert-dismissible"></ul>')
                        .find("ul");
                    ul.append(
                        `<li>${response.errors}</li>`,
                        '<button type="button" class="close" data-bs-dismiss="alert" aria-label="Close"></button>'
                    );
                } else {
                    $("#errorShareholder").html("");
                    alert(response.message);
                    $("#shareholder_info").modal("hide");
                    $("#shareholder_info").find("input:not([type=radio])").val("");
                    $("#shareholder_info").find("textarea").val("");
                    $(".shareNationality").val("");
                    $("#currency1").val("");
                    $("#currency2_id").val("");
                    $('#ultiInvest').val(""),
                    $(".ultiCountry").val(''),
                    $("#country2").val("");
                    fetchShareholder();
                }
            },
            error: function (response) {
                $(".add_shareHolder").attr("disabled", null);
                console.log(response);
            },
        });
    });
    $("#shareholder_info").on("hidden.bs.modal",function(){
        $("#errorShareholder").html("");
        $("#InCoGo").val("Individual").trigger("change");
        $("#shareholder_info").find("input:not([type=radio])").val("");
        $("#shareholder_info").find("textarea").val("");
        $(".shareNationality").val("").trigger('change');
        $("#currency1").val("");
        $("#currency2_id").val("");
        $("#country2").val("").trigger('change');
        $('#ultiInvest').val(""),
        $(".ultiCountry").val('').trigger('change'),
        $(".add_shareHolder").html("Save Changes");
        $('#share_id').val("");
    });
    $(document).on("click", ".edit_shareholder", function (e) {
        e.preventDefault();
        var shareholder_id= $(this).val();
        $('#share_id').val(shareholder_id);
        $(".add_shareHolder").html("Update");
        $.ajax({
            type: "GET",
            url:  route('getindishareholder', {shareholder: shareholder_id}),
            dataType: "json",
            success: function (response) {
                    $(".shareHolderType").select().val(response.type).trigger('change'),
                    $(".shareHolderName").val(response.name),
                    $(".sharePassport").val(response.passport),
                    $(".shareCompanyName").val(response.CompanyName),
                    $(".shareCompanyRegNo").val(response.CompanyRegistrationNo),
                    $(".shareCompanyRegDate").val(response.CompanyRegistrationDate),
                    $(".shareGovernmentName").val(response.GovernmentName),
                    $(".shareGovAddress").val(response.GovernmentAddress),
                    $(".shareQty").val(response.qty),
                    $(".shareRate").val(response.rate),
                    $(".shareRatio").val(response.ratio),
                    $(".shareTotal").val(response.total),
                    $(".currency").val(response.currency_id),
                    $("#incash").val(response.incash),
                    $("#inkind").val(response.inkind),
                    $("#loan").val(response.loan),
                    $("#ckltotal").val(response.ckltotal),
                    $("#currency2_id").val(response.currency2_id),
                    $("#totalpercent").val(response.totalpercent);
                    if(response.ultiInvest){
                        $('input[name="hasUltimateShareholder"][value="1"]').prop('checked', true).trigger('change');
                        $('#ultiInvest').val(response.ultiInvest);
                        $(".ultiCountry").select({
                            theme: "bootstrap-5",
                            width: $(this).data("width")
                                ? $(this).data("width")
                                : $(this).hasClass("w-100")
                                ? "100%"
                                : "style",
                            dropdownParent: "#shareholder_info",
                        }).val(response.ultiCountry).trigger("change");

                    }else{
                        $('input[name="hasUltimateShareholder"][value="0"]').prop('checked', true).trigger('change');
                    }
                    $(".shareNationality")
                    .select({
                        theme: "bootstrap-5",
                        width: $(this).data("width")
                            ? $(this).data("width")
                            : $(this).hasClass("w-100")
                            ? "100%"
                            : "style",
                        dropdownParent: "#shareholder_info",
                    })
                    .val(response.nationality_id).trigger("change")
                    $("#country2")
                    .select({
                        theme: "bootstrap-5",
                        width: $(this).data("width")
                            ? $(this).data("width")
                            : $(this).hasClass("w-100")
                            ? "100%"
                            : "style",
                        dropdownParent: "#shareholder_info",
                    })
                    .val(response.country_id).trigger("change");
            },
        });
    });
    function fetchShareholder() {
        $.ajax({
            type: "get",
            url: route('getShareholder'),
            dataType: "json",
            success: function (response) {
                $(".shareHolderTable").html("");
                $("#errorShareholder").html("");
                if (response.shareholder.length !== 0) {
                    var shareName = "";
                    let profileStatus = response.profile[0].status;
                    var ultiInvestorName = "";
                    var ultiCountryName = "";
                    $.each(response.shareholder, function (key, item) {
                        if (item.type == "Individual") {
                            shareName = item.name;
                        } else if (item.type == "Company") {
                            shareName = item.CompanyName;
                        } else {
                            shareName = item.GovernmentName;
                        }
                        ultiInvestorName = item.ultiInvest? item.ultiInvest :"-";
                        ultiCountryName = item.ultiInvest? item.ulticountry.CompanyName:"-";
                        let sharedata =
                            "<tr>\
                                <td>" +
                            item.type +
                            "</td>\
                                <td>" +
                            shareName +
                            "</td>\
                                <td>" +
                            ultiInvestorName +
                            "</td>\
                                <td>" +
                            ultiCountryName +
                            "</td>\
                                <td>" +
                            item.qty +
                            "</td>\
                                <td>" +
                            item.rate +
                            "</td>\
                                <td>" +
                            item.ratio +
                            "</td>\
                                <td>" +
                            item.total +
                            "</td>\
                                <td>" +
                            item.currency +
                            "</td>";

                        if (profileStatus != 2) {
                            sharedata +=
                                '<td><button type="button" class="btn btn-warning edit_shareholder ms-1 btn-sm me-1" data-bs-toggle="modal" data-bs-target="#shareholder_info" value="' +
                                item.id +
                                '"><i class="fas fa-edit"></i></button><button class="btn btn-danger delete_shareHolder btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td> </tr>';
                        } else {
                            sharedata += "</tr>";
                        }
                        $(".shareHolderTable").append(sharedata);
                    });
                } else {
                    $(".shareHolderTable").append(noDataHTML);
                }
            },
        });
    }
    $(document).on("click", ".delete_shareHolder", function (e) {
        e.preventDefault();
        var shareholder_id = $(this).val();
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
                url: route('deleteShareholder'),
                data: { shareholder: shareholder_id },
                success: function (response) {
                    alert(response.message);
                    fetchShareholder();
                },
            });
        }
    });
});
