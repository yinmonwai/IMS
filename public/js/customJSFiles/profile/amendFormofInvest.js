$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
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
                        investComTable += ` <td>${item.type}</td>
                            <td>${item.name||item.CompanyName||item.GovernmentName||'-'}</td>
                            <td>${item.ultiInvest}</td>;
                            <td>${item.ulticountry.CountryName}</td>
                            <td>${item.qty}</td>
                            <td>${item.rate}</td>
                            <td>${item.ratio}</td>
                            <td>${item.total}</td>
                            <td>${item.currency.type}</td>
                            <td style="width:100px;"><button type="button" class="btn btn-success show_investmentCom ms-1 btn-sm me-2" value="${item.id}" data-bs-toggle="modal" data-bs-target="#shareholderDetail"><i class="fas fa-clipboard"></i></button>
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
                    $(".sharenationality").val("");
                    $(".shareHolderType").val('Individual').trigger('change');
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
    $("#investment_company").on("hidden.bs.modal", function(){
        $("#errorInvest").html("");
        $("#investment_company").find("input").val("");
        $("#investment_company").find("textarea").val("");
        $(".currency").val("");
        $(".Country2").val("");
        $(".sharenationality").val("");
        $(".shareHolderType").val('Individual').trigger('change');
    });
    $(document).on("click", ".show_investmentCom", function (e) {
        e.preventDefault();
        var shareholder_id = $(this).val();
        // console.log(shareholder_id);
        $.ajax({
            type: "GET",
            url: investComDetail,
            data: { sharholderID: shareholder_id },
            dataType: "json",
            success: function (response) {
                let first_shareHolder = "";
                let second_shareHolder = "";
                let third_shareHolder = "";
                if (response.status == 404) {
                    $("#success_message").html("");
                    $("#success_message").addClass("alert alert-danger");
                    $("#success_message").text(response.message);
                } else {
                    $("#shareQty").val(response.shareholder.qty);
                    $("#shareRate").val(response.shareholder.rate);
                    $("#shareRatio").val(response.shareholder.ratio);
                    $("#shareTotal").val(response.shareholder.total);
                    $("#currency").val(response.shareholder.currency_id);
                    $("#ultiInvest").val(response.shareholder.ultiInvest);
                    $("#ultiCountry").val(response.shareholder.ultiCountry);
                    $("#incash").val(response.shareholder.incash);
                    $("#inkind").val(response.shareholder.inkind);
                    $("#loan").val(response.shareholder.loan);
                    $("#ckltotal2").val(response.shareholder.ckltotal);
                    $("#currency2_id").val(response.shareholder.currency2_id);
                    $("#totalpercent").val(response.shareholder.totalpercent);
                    var nationName = "";
                    for (var i = 0; i < nationality.length; i++) {
                        if (
                            response.shareholder.nationality_id ==
                            nationality[i]["id"]
                        ) {
                            nationName = nationality[i]["NationalityName"];
                            break;
                        }
                    }
                    var countryName = "";
                    for (var i = 0; i < country.length; i++) {
                        if (
                            response.shareholder.country_id == country[i]["id"]
                        ) {
                            countryName = country[i]["CountryName"];
                            break;
                        }
                    }

                    first_shareHolder += ` <div class="col-6 form-group ">
                                                        <fieldset class="form-group">
                                                            <label >
                                                                <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
                                                                <span class="en">Organization Type</span>
                                                            </label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${response.shareholder.type}</option>
                                                            </select>
                                                        </fieldset>
                                                </div>`;
                    if (response.shareholder.name != null) {
                        first_shareHolder += ` <div class="col-6 form-group" >
                                                    <fieldset class="form-group">
                                                        <label >
                                                            <span class="mm">အမည်</span>
                                                            <span class="en">Name</span>
                                                        </label>
                                                        <input type="text" disabled  class="form-control" value="${response.shareholder.name}">
                                                    </fieldset>
                                                </div>`;
                    } else if (response.shareholder.CompanyName != null) {
                        first_shareHolder += `    <div class="col-6 form-group " >
                                                        <fieldset class="form-group">
                                                            <label >
                                                                <span class="mm">ကုမ္ပဏီအမည်</span>
                                                                <span class="en">Company Name</span>
                                                            </label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyName}">
                                                        </fieldset>
                                                    </div>
                                                    `;

                        third_shareHolder += `<div class="col-4 form-group " >
                                                        <fieldset class="form-group">
                                                            <label >
                                                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                                <span class="en">Registration Number</span>
                                                            </label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyRegistrationNo}">
                                                        </fieldset>
                                                </div>
                                                <div class="col-4 form-group " >
                                                        <fieldset class="form-group">
                                                            <label >
                                                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span>
                                                                <span class="en">Company Registration Date</span>
                                                            </label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyRegistrationDate}">
                                                        </fieldset>
                                                </div>
                                                <div class="col-4 form-group ">
                                                        <fieldset class="form-group">
                                                            <label >
                                                                <span class="mm"> နိုင်ငံ</span>
                                                                <span class="en"> Country</span>
                                                            </label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${countryName}</option>
                                                            </select>
                                                        </fieldset>
                                                </div>`;
                    } else if (response.shareholder.GovernmentName != null) {
                        first_shareHolder += `<div class="col-6 form-group ">
                                                            <fieldset class="form-group">
                                                                <label >
                                                                    <span class="mm">အစိုးရဌာနအမည်</span>
                                                                    <span class="en">Government Department/Organization</span>
                                                                </label>
                                                                <input type="text" disabled  class="form-control" value="${response.shareholder.GovernmentName}">
                                                            </fieldset>
                                                 </div>`;
                    }

                    if (response.shareholder.name != null) {
                        second_shareHolder = `<div class="col-6 form-group ">
                                                        <fieldset class="form-group">
                                                            <label >
                                                                <span class="mm"> နိုင်ငံသား </span>
                                                                <span class="en">Nationality</span>
                                                            </label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${nationName}</option>
                                                            </select>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-6 form-group">
                                                        <fieldset class="form-group">
                                                            <label >
                                                                <span class="mm"> နိုင်ငံကူးလက်မှတ်အမှတ်</span>
                                                                <span class="en">NRC No./Passport No.</span>
                                                            </label>
                                                            <input type="text" disabled  class="form-control" value="${response.shareholder.passport}">
                                                        </fieldset>
                                                    </div>`;
                    } else if (response.shareholder.GovernmentName != null) {
                        second_shareHolder = ` <div class="col-12 mt-3">
                                                            <fieldset class="form-group">
                                                                <label >
                                                                    <span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊ နိုင်ငံ)</span>
                                                                    <span class="en">Detail Address</span>
                                                                </label> <b class="text-danger">*</b>
                                                                <br/>
                                                                <textarea class="form-control" disabled >${response.shareholder.GovernmentAddress}</textarea>
                                                            </fieldset>
                                                        </div>`;
                    }
                    $(".first_shareHolder").html(first_shareHolder);
                    $(".second_shareHolder").html(second_shareHolder);
                    $(".third_shareHolder").html(third_shareHolder);
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
});
