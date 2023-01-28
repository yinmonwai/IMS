$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchShareholder();
    $(".add_shareHolder").click(function (e) {
        $(".add_shareHolder").attr("disabled", true);
        e.preventDefault();

        var data = {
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
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: shareholderAdd,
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
                        '<button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>'
                    );
                } else if (response.status == 250) {
                    const ul = $("#errorShareholder")
                        .html('<ul class="alert alert-danger alert-dismissible"></ul>')
                        .find("ul");
                    ul.append(
                        `<li>${response.errors}</li>`,
                        '<button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>'
                    );
                } else {
                    $("#errorShareholder").html("");
                    alert(response.message);
                    $("#shareholder_info").modal("hide");
                    $("#shareholder_info").find("input").val("");
                    $("#shareholder_info").find("textarea").val("");
                    $(".shareNationality").val("");
                    $("#currency1").val("");
                    $("#currency2_id").val("");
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
        $("#shareholder_info").find("input").val("");
        $("#shareholder_info").find("textarea").val("");
        $(".shareNationality").val("");
        $("#currency1").val("");
        $("#currency2_id").val("");
        $("#country2").val("");
        fetchShareholder();
    });

    function fetchShareholder() {
        $.ajax({
            type: "get",
            url: shareholderGet,
            dataType: "json",
            success: function (response) {
                $(".shareHolderTable").html("");
                $("#errorShareholder").html("");
                if (response.shareholder.length !== 0) {
                    var shareName = "";
                    let profileStatus = response.profile[0].status;
                    $.each(response.shareholder, function (key, item) {
                        if (item.type == "Individual") {
                            shareName = item.name;
                        } else if (item.type == "Company") {
                            shareName = item.CompanyName;
                        } else {
                            shareName = item.GovernmentName;
                        }
                        let sharedata =
                            "<tr>\
                                <td>" +
                            item.type +
                            "</td>\
                                <td>" +
                            shareName +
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
                                '<td><button type="button" class="btn btn-success show_shareHolder ms-1 btn-sm me-2" value="' +
                                item.id +
                                '"  data-bs-toggle="modal" data-bs-target="#shareholderDetail"><i class="fas fa-clipboard"></i></button><button class="btn btn-danger delete_shareHolder btn-sm" type="button" value="' +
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
                url: shareholderDel,
                data: { shareholder: shareholder_id },
                success: function (response) {
                    alert(response.message);
                    fetchShareholder();
                },
            });
        }
    });

    $(document).on("click", ".show_shareHolder", function (e) {
        e.preventDefault();
        var shareholder_id = $(this).val();
        console.log(shareholder_id);
        $.ajax({
            type: "GET",
            url: shareholderDetail,
            data: { sharholderID: shareholder_id },
            dataType: "json",
            success: function (response) {
                let first_shareHolder = "";
                let second_shareHolder = "";
                let third_shareHolder = "";
                let ifshare = "";
                if (response.status == 404) {
                    $("#success_message").html("");
                    $("#success_message").addClass("alert alert-danger");
                    $("#success_message").text(response.message);
                } else {
                    $("#shareQty").val(response.shareholder.qty);
                    $("#shareRate").val(response.shareholder.rate);
                    $("#shareRatio").val(response.shareholder.ratio);
                    $("#shareTotal").val(response.shareholder.total);
                    $("#shareincash").val(response.shareholder.incash);
                    $("#shareinkind").val(response.shareholder.inkind);
                    $("#shareloan").val(response.shareholder.loan);
                    $("#shareckltotal").val(response.shareholder.ckltotal);
                    $("#sharetotalpercent").val(response.shareholder.totalpercent);
                    if (response.shareholder.currency_id == 1) {
                        $("#currency_idu").val("USD");
                    } else {
                        $("#currency_idu").val("MMK");
                    }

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
                    first_shareHolder += ` <div class="col form-group">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span></label>
                                                            <select class="form-control " disabled>
                                                                <option >${response.shareholder.type}</option>
                                                            </select>
                                                        </fieldset>
                                                </div>`;
                    if (response.shareholder.name != null) {
                        first_shareHolder += ` <div class="col-6 form-group" >
                                                    <fieldset class="form-group">
                                                        <label ><span class="mm">အမည်</span></label>
                                                        <input type="text" disabled  class="form-control" value="${response.shareholder.name}">
                                                    </fieldset>
                                                </div>`;
                    } else if (response.shareholder.CompanyName != null) {
                        first_shareHolder += `    <div class="col-6 form-group " >
                                                        <fieldset class="form-group">
                                                            <label ><span class="">ကုမ္ပဏီအမည်</span></label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyName}">
                                                        </fieldset>
                                                    </div>
                                                    `;

                        third_shareHolder += `<div class="col-4 form-group " >
                                                        <fieldset class="form-group">
                                                            <label ><span class="">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span></label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyRegistrationNo}">
                                                        </fieldset>
                                                </div>
                                                <div class="col-4 form-group " >
                                                        <fieldset class="form-group">
                                                        <label ><span class="">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span></label>
                                                        <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyRegistrationDate}">
                                                        </fieldset>
                                                </div>
                                                <div class="col-4 form-group ">
                                                        <fieldset class="form-group">
                                                            <label ><span class=""> နိုင်ငံ</span></label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${countryName}</option>
                                                            </select>
                                                        </fieldset>
                                                </div>`;
                    } else if (response.shareholder.GovernmentName != null) {
                        first_shareHolder += `<div class="col-6 form-group ">
                                                            <fieldset class="form-group">
                                                                <label ><span class="mm">အစိုးရဌာနအမည်</span></label>
                                                                <input type="text" disabled  class="form-control" value="${response.shareholder.GovernmentName}">
                                                            </fieldset>
                                                </div>`;
                    }

                    if (response.shareholder.name != null) {
                        second_shareHolder = `<div class="col-6 form-group ">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံသား </span></label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${nationName}</option>
                                                            </select>
                                                        </fieldset>
                                                    </div>

                                                    <div class="col-6 form-group">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံကူးလက်မှတ်အမှတ်/ပတ်စ ပို.</span></label>
                                                            <input type="text" disabled  class="form-control" value="${response.shareholder.passport}">
                                                        </fieldset>
                                                    </div>`;
                    } else if (response.shareholder.GovernmentName != null) {
                        second_shareHolder = ` <div class="col-12 mt-3">
                                                            <fieldset class="form-group">
                                                                <label ><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊ နိုင်ငံ)</span></label> <b class="text-danger">*</b>
                                                                <br/>
                                                                <textarea class="form-control" disabled >${response.shareholder.GovernmentAddress}</textarea>
                                                            </fieldset>
                                                        </div>`;
                    } if (response.shareholder.currency2_id != null){
                        
                        ifshare=
                        `<div class = "row mt-3">
                            <div class = "col-12 mt-3">
                                <fieldset class="form-group">
                                        <h5>
                                            <span class="mm">အစုရှယ်ယာရှင်၏ ရင်းနှီးမြှုပ်နှံမှု ထည့်ဝင်မှု စာရင်း</span>
                                            <span class="eng">List of shareholder's investment contributions</span>
                                        </h5>
                                        <hr style="color: green;"/>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေသားထည့်ဝင်မှု</span><span class="eng">In
                                            Cash</span></label>
                                    <input id="shareincash" class="form-control" value="${response.shareholder.incash}" readonly>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="eng">In
                                            Kind</span></label>
                                    <input id="shareinkind" class="form-control" value="${response.shareholder.inkind}" readonly>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                            class="eng">Loan</span></label>
                                    <input id="shareloan" class="form-control" value="${response.shareholder.loan}" readonly>
                                </fieldset>
                            </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                        class="eng">Total Currency</span></label>
                                <input id="shareckltotal" class="form-control total" value="${response.shareholder.ckltotal}" readonly>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-2">
                            <fieldset class="form-group">
                                <label><span class="mm">ငွေကြေးပုံစံ</span><span class="eng">Currency
                                    </span></label>
                                <input id="sharecurrency" value="${response.shareholder.currency2.type}" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​မှု(%)</span><span
                                        class="eng">Total %</span></label>
                                <input id="sharetotalpercent" readonly value="${response.shareholder.totalpercent}" class="form-control">
                            </fieldset>
                        </div> 
                    </div>`
                    }

                    $(".first_shareHolder").html(first_shareHolder);
                    $(".second_shareHolder").html(second_shareHolder);
                    $(".third_shareHolder").html(third_shareHolder);
                    $(".ifshare").html(ifshare);
                }
            },
        });
    });
});
