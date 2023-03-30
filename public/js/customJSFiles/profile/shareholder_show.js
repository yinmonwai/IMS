$(document).ready(function () {
    $(document).on("click", ".show_shareHolder", function (e) {
        e.preventDefault();
        var shareholder_id = $(this).val();
        console.log(shareholder_id);
        $.ajax({
            type: "GET",
            url: route('detailShareholder'),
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
                    if(response.shareholder.ultiInvest){
                        $('input[name="hasUltimateShareholderAdmin"][value="1"]').prop('checked', true).trigger('change');
                        $('#ultiInvest').val(response.shareholder.ultiInvest);
                        var ultiCountryName = "";
                        for (var i = 0; i < country.length; i++) {
                            if (
                                response.shareholder.ultiCountry == country[i]["id"]
                            ) {
                                ultiCountryName = country[i]["CountryName"];
                                break;
                            }
                        }
                        var ultiCountry="";
                        ultiCountry += `<option >${ultiCountryName}</option>`;
                        $(".ultiCountry").html(ultiCountry);
                    }else{
                        $('input[name="hasUltimateShareholderAdmin"][value="0"]').prop('checked', true).trigger('change');
                    }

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
                                                            <label ><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span>
                                                            <span class="en"> Organization Type </span></label>
                                                            <select class="form-control " disabled>
                                                                <option >${response.shareholder.type}</option>
                                                            </select>
                                                        </fieldset>
                                                </div>`;
                    if (response.shareholder.name != null) {
                        first_shareHolder += ` <div class="col-6 form-group" >
                                                    <fieldset class="form-group">
                                                        <label ><span class="mm">အမည်</span>
                                                        <span class="en">Name</span></label>
                                                        <input type="text" disabled  class="form-control" value="${response.shareholder.name}">
                                                    </fieldset>
                                                </div>`;
                    } else if (response.shareholder.CompanyName != null) {
                        first_shareHolder += `    <div class="col-6 form-group " >
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm">ကုမ္ပဏီအမည်</span>
                                                            <span class="en">Company Name</span></label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyName}">
                                                        </fieldset>
                                                    </div>
                                                    `;

                        third_shareHolder += `<div class="col-4 form-group " >
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                                            <span class="en">Company Registration Number</span></label>
                                                            <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyRegistrationNo}">
                                                        </fieldset>
                                                </div>
                                                <div class="col-4 form-group " >
                                                        <fieldset class="form-group">
                                                        <label ><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span>
                                                        <span class="en">Company Registration Date</span> </label>
                                                        <input type="text" disabled  class="form-control " value="${response.shareholder.CompanyRegistrationDate}">
                                                        </fieldset>
                                                </div>
                                                <div class="col-4 form-group ">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံ</span>
                                                            <span class="en">Country</span></label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${countryName}</option>
                                                            </select>
                                                        </fieldset>
                                                </div>`;
                    } else if (response.shareholder.GovernmentName != null) {
                        first_shareHolder += `<div class="col-6 form-group ">
                                                            <fieldset class="form-group">
                                                                <label ><span class="mm">အစိုးရဌာနအမည်</span>
                                                                <span class="en">Government Department/Organization</span></label>
                                                                <input type="text" disabled  class="form-control" value="${response.shareholder.GovernmentName}">
                                                            </fieldset>
                                                </div>`;
                    }

                    if (response.shareholder.name != null) {
                        second_shareHolder = `<div class="col-6 form-group ">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံသား </span>
                                                            <span class="en"> Nationality </span></label>
                                                            <select class="form-control" disabled>
                                                                <option value="">${nationName}</option>
                                                            </select>
                                                        </fieldset>
                                                    </div>

                                                    <div class="col-6 form-group">
                                                        <fieldset class="form-group">
                                                            <label ><span class="mm"> နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ်</span>
                                                            <span class="en"> NRC No./Passport No. </span></label>
                                                            <input type="text" disabled  class="form-control" value="${response.shareholder.passport}">
                                                        </fieldset>
                                                    </div>`;
                    } else if (response.shareholder.GovernmentName != null) {
                        second_shareHolder = ` <div class="col-12 mt-3">
                                                            <fieldset class="form-group">
                                                                <label ><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊ နိုင်ငံ)</span>
                                                                <span class="en"> Detail Address </span></label> <b class="text-danger">*</b>
                                                                <br/>
                                                                <textarea class="form-control" disabled >${response.shareholder.GovernmentAddress}</textarea>
                                                            </fieldset>
                                                        </div>`;
                    } if (response.shareholder.totalpercent != null){

                        ifshare=
                        `<div class = "row mt-3">
                            <div class = "col-12 mt-3">
                                <fieldset class="form-group">
                                        <h5>
                                            <span class="mm">အစုရှယ်ယာရှင်၏ ရင်းနှီးမြှုပ်နှံမှု ထည့်ဝင်မှု စာရင်း</span>
                                            <span class="en">List of shareholder's investment contributions</span>
                                        </h5>
                                        <hr style="color: green;"/>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေသားထည့်ဝင်မှု</span><span class="en">In
                                            Cash</span></label>
                                    <input id="shareincash" class="form-control" value="${response.shareholder.incash}" disabled>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="en">In
                                            Kind</span></label>
                                    <input id="shareinkind" class="form-control" value="${response.shareholder.inkind}" disabled>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                            class="en">Loan</span></label>
                                    <input id="shareloan" class="form-control" value="${response.shareholder.loan}" disabled>
                                </fieldset>
                            </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                        class="en">Total Currency</span></label>
                                <input id="shareckltotal" class="form-control total" value="${response.shareholder.ckltotal}" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-2">
                            <fieldset class="form-group">
                                <label><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency
                                    </span></label>
                                <input id="sharecurrency" value="${response.shareholder.currency2.type}" class="form-control mt-2" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​မှု(%)</span><span
                                        class="en">Total %</span></label>
                                <input id="sharetotalpercent" disabled value="${response.shareholder.totalpercent}" class="form-control">
                            </fieldset>
                        </div>
                    </div>`
                    }

                    $(".first_shareHolder").html(first_shareHolder);
                    $(".second_shareHolder").html(second_shareHolder);
                    $(".third_shareHolder").html(third_shareHolder);
                    $(".ifshare").html(ifshare);
                    $('#shareholderDetail').modal('show')
                }
            },
        });
    });
});
