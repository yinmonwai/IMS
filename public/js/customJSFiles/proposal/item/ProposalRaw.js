$(document).ready(function () {
    var token = "";
    var form = $(".rawForm");
    var modal = $("#RawModal");
    const btnSaveRaw = $(".btnSaveRaw").hide();
    const btnUpdateRaw = $(".btnUpdateRaw").hide();

    getRaw();

    modal.on("hidden.bs.modal", function () {
        this.reset();
        $("#errorRaw").html("");
        modal.find("input, select").trigger("change");
        modal.find(".first_hsCode_id1").prop("disabled", true);
        btnSaveRaw.hide();
        btnUpdateRaw.hide();
    });

    // auto calculate total price
    $(".currency_id1").change(function () {
        if ($(".currency_id1").val() == 2) {
            $(".exchangeRate1").prop("disabled", false);
        } else {
            $(".exchangeRate1").prop("disabled", true);
        }
    });

    $(".exchangeRate1").on("input", function () {
        var qty = parseFloat($(".qty1").val());
        var price = parseFloat($(".unitPrice1").val());
        if ($(".currency_id1").val() == 2) {
            price = price / parseFloat($(".exchangeRate1").val());
        }
        $(".totalPrice1").val((qty * price ? qty * price : 0).toFixed(4));
    });

    // auto calculate total price
    $(".qty1, .unitPrice1").on("input", function () {
        var qty = parseFloat($(".qty1").val());
        var price = parseFloat($(".unitPrice1").val());
        if ($(".currency_id1").val() == 2) {
            price = price / parseFloat($(".exchangeRate1").val());
        }
        $(".totalPrice1").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });

    $(".importQty1, .importPrice1").on("input", function () {
        var qty = parseFloat($(".importQty1").val());
        var price = parseFloat($(".importPrice1").val());
        $(".importAmt1").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // pass data to controller by click btn add (1- machine with taxexempted/ 2- machine with tax, etc)
    $("#rawTable1").click(function () {
        modal.find(".modal-title-raw").text("Add New Raw Information");
        $("#rawTable_id").val(1);

        btnSaveRaw.show();
    });
    $("#rawTable2").click(function () {
        modal.find(".modal-title-raw").text("Add New Raw Information");
        $("#rawTable_id").val(2);
        btnSaveRaw.show();
    });
    //console.log($(".totalPrice").val());

    // insert raw to db
    $(".btnSaveRaw").click(function (e) {
        $(".btnSaveRaw").prop("disabled", true);
        e.preventDefault();
        let countries = $(".country_id1 :selected");
        let countries_id = [];
        countries.each(function (i, sel) {
            countries_id.push($(sel).val());
        });
        var data = {
            description: $(".description1").val(),
            proposalHsCode_id: $(".hsCode_id1").val(),
            firstHsCode_id: $(".first_hsCode_id1").val(),
            hsCode_id: $(".sec_hsCode_id1").val(),
            unit: $(".unit1").val(),
            unitPrice: $(".unitPrice1").val(),
            currency_id: $(".currency_id1").val(),
            exchangeRate: $(".exchangeRate1").val(),
            qty: $(".qty1").val(),
            totalPrice: $(".totalPrice1").val(),
            isTaxExempt: $(".isTaxExempt").val(),
            country_id: countries_id,
            importQty: $(".importQty1").val(),
            importPrice: $(".importPrice1").val(),
            importAmt: $(".importAmt1").val(),
            tableNo: $("#rawTable_id").val(),
        };
        //console.log(data["tableNo"]);
        console.log(data);

        $.ajax({
            type: "post",
            url: addRaw,
            data: data,
            dataType: "json",
            success: function (response) {
                $(".btnSaveRaw").prop("disabled", false);
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger alert-dismissible">';
                    $.each(
                        response.errors,
                        (key, error) => (value += "<li>" + error + "</li>")
                    );
                    value +=
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" ></button></ul>';
                    $("#errorRaw").html(value);
                } else if (response.success) {
                    alert(response.message);
                    $("#myRawTable1").DataTable().clear();
                    $("#myRawTable2").DataTable().clear();
                    $("#hscode1").val("").trigger("change");
                    $("#hscode2").val("").trigger("change");
                    $("#exportCountries").val("");
                    getRaw();
                    modal.modal("hide");
                } else {
                    alert(response);
                }
            },
            error: function (error) {
                $(".btnSaveRaw").prop("disabled", false);
                console.log(error);
            },
        });
    });

    $(document).on("click", ".editRawBtn", function () {
        $("#errorRaw").empty();
        $("#errorRaw").removeClass("alert alert-danger");
        btnUpdateRaw.show();
        modal.find(".modal-title-raw").text("Update Raw Information");

        var table_id = $(this).data("table_id");

        $.ajax({
            url: editRaw,
            dataType: "json",
            data: { id: $(this).val() },
            success: function (res) {
                console.log(res);
                if (res.data.currency_id == 2) {
                    $(".exchangeRate").prop("disabled", false);
                }

                hscode2._value = res.data.firstHsCode_id;
                modal.find(".hsCode_id1").val(res.data.proposalHsCode_id);

                if (res.data.itemType_id == 0) {
                    $("#countryCol").addClass("d-none"); // local purchase hide country
                } else {
                    $("#countryCol").removeClass("d-none"); // show purchase hide country
                }

                modal
                    .find("#exportCountries")
                    .val(res.data.countries_id.split(","));
                exportCountries.loadOptions();

                modal.find(".modal-body #raw_id").val(res.data.id);
                modal
                    .find(".modal-body .description1")
                    .val(res.data.Description);

                modal.find(".modal-body .unitPrice1").val(res.data.UnitPrice);
                modal
                    .find(".modal-body .currency1" + res.data.currency_id)
                    .attr("selected", true);
                modal
                    .find(".modal-body .exchangeRate1")
                    .val(res.data.ExchangeRate);
                modal.find(".modal-body .unit1").val(res.data.Unit);
                modal.find(".modal-body .qty1").val(res.data.Qty);
                modal.find(".modal-body .totalPrice1").val(res.data.TotalPrice);
                modal
                    .find(".modal-body .isTaxExempt" + res.data.IsTaxExempted)
                    .attr("selected", true);
                // $.each(countriesArr3, function(index, val2) {
                //     modal.find('#exportCountries #rawCountry'+val2).attr('selected', true);
                // });
                modal.find(".modal-body .importQty1").val(res.data.ImportQty);
                modal
                    .find(".modal-body .importPrice1")
                    .val(res.data.ImportPrice);
                modal
                    .find(".modal-body .importAmt1")
                    .val(res.data.ImportAmount);
                modal.find("select, input").trigger("change");
                modal.modal("show");
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    btnUpdateRaw.click(function () {
        let countries = $(".country_id1 :selected");
        let countries_id = [];
        countries.each(function (i, sel) {
            countries_id.push($(sel).val());
        });
        var data = {
            id: $("#raw_id").val(),
            description: $(".description1").val(),
            proposalHsCode_id: $(".hsCode_id1").val(),
            firstHsCode_id: $(".first_hsCode_id1").val(),
            hsCode_id: $(".sec_hsCode_id1").val(),
            unit: $(".unit1").val(),
            unitPrice: $(".unitPrice1").val(),
            currency_id: $(".currency_id1").val(),
            exchangeRate: $(".exchangeRate1").val(),
            qty: $(".qty1").val(),
            totalPrice: $(".totalPrice1").val(),
            isTaxExempt: $(".isTaxExempt").val(),
            country_id: countries_id,
            importQty: $(".importQty1").val(),
            importPrice: $(".importPrice1").val(),
            importAmt: $(".importAmt1").val(),
            tableNo: $("#rawTable_id").val(),
        };

        //console.log(data["tableNo"]);
        $.ajax({
            type: "POST",
            url: updateRaw,
            data: data,
            success: function (response) {
                if (response.status == 400) {
                    let value =
                        '<ul class="alert alert-danger alert-dismissible">';
                    $.each(
                        response.errors,
                        (key, error) => (value += "<li>" + error + "</li>")
                    );
                    value +=
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></ul>';
                    $("#errorRaw").html(value);
                } else if (response.success) {
                    $("#myRawTable1").DataTable().clear();
                    $("#myRawTable2").DataTable().clear();
                    getRaw();

                    modal.modal("hide");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });

    $(document).on("click", ".deleteRawBtn", function (e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete this raw") == true) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });

            $.ajax({
                type: "delete",
                url: deleteProposalRaw,
                data: { id: $(this).val() },

                success: function (response) {
                    alert(response.message);
                    $("#myRawTable1").DataTable().clear();
                    $("#myRawTable2").DataTable().clear();
                    getRaw();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    $(".hsCode_id1").change(function () {
        var hsCode_id = $(this).val();
        $(".first_hsCode_id1").empty();
        $(".first_hsCode_id1").append('<option value="">Select</option>');
        if (hsCode_id) {
            $(".first_hsCode_id1").removeAttr("disabled");
            $.ajax({
                type: "GET",
                url: get_firstHsCode,
                data: { code_id: hsCode_id },
                success: function (res) {
                    $.each(res, function (key, value) {
                        $(".first_hsCode_id1").append(
                            '<option value="' +
                                value.id +
                                '">' +
                                value.code +
                                "|" +
                                value.name +
                                "</option>"
                        );
                        //console.log(res);
                    });
                    hscode2.value = hscode2._value || "";
                    delete hscode2._value;
                },
            });
        }
    });
    // $(".first_hsCode_id1").on("change", function () {
    //     var first_hscode_id = $(this).val();
    //     if (first_hscode_id) {
    //         $.ajax({
    //             type: "GET",
    //             url: get_secHsCode,
    //             data: { code_id: first_hscode_id },
    //             success: function (res) {
    //                 if (res) {
    //                     $(".sec_hsCode_id1").empty();
    //                     $(".sec_hsCode_id1").removeAttr("disabled");
    //                     $(".sec_hsCode_id1").append(
    //                         '<option value="">Select</option>'
    //                     );
    //                     $.each(res, function (key, value) {
    //                         $(".sec_hsCode_id1").append(
    //                             '<option value="' +
    //                                 value.id +
    //                                 '">' +
    //                                 value.code +
    //                                 "|" +
    //                                 value.name +
    //                                 "</option>"
    //                         );
    //                     });
    //                 }
    //             },
    //         });
    //     }
    // });

    function getRaw() {
        $.ajax({
            url: fetchRaw,
            type: "GET",
            dataType: "json",
            success: function (res) {
                $("#rawForeign").empty();
                $("#rawLocal").empty();
                var total = 0;
                var i = 1;
                var j = 1;
                let profileStatus = res.profile[0].status;
                // console.log(res);
                $.each(res.data, function (key, val) {
                    // console.log(val);
                    let country = "";
                    if (val.countries_id != null) {
                        // console.log("This is hello", val.countries_id);
                        var countriesArr = val.countries_id.split(",");
                        // console.log("this is country arr ", countriesArr);
                        $.each(countriesArr, function (index, val1) {
                            if (index != countriesArr.length - 1) {
                                country =
                                    country +
                                    $("#importCountry" + val1 + "").text() +
                                    ", ";
                            } else {
                                country =
                                    country +
                                    $("#importCountry" + val1 + "").text();
                            }
                        });
                    } else {
                        country = "-";
                    }
                    // console.log("this is country arr text ", country);
                    if (val.itemType_id == 1) {
                        var table = $("#myRawTable1").DataTable();
                        var isTax = "";
                        if (val.IsTaxExempted == 1) isTax = "<span class='mm'>အခွန်ကင်းလွတ်</span><span class='en'>Tax incentive</span>";
                        else isTax = "<span class='mm'>အခွန်ပေးဆောင်</span><span class='en'>Tax</span>";
                        var row = "";
                        if (profileStatus == 2) {
                            row +=
                                "<tr>\
                                <td>" +
                                i++ +
                                "</td>\
                                <td>" +
                                val.Description +
                                "<br>" +
                                val.code +
                                "</td>\
                                <td>" +
                                val.Unit +
                                "</td>\
                                <td>" +
                                val.Qty +
                                "</td>\
                                <td>" +
                                val.UnitPrice +
                                "</td>\
                                <td>" +
                                val.TotalPrice +
                                " $</td>\
                                <td>" +
                                country +
                                "</td>\
                                <td>" +
                                isTax +
                                "</td>\
                                <td>" +
                                val.ImportQty +
                                "</td>\
                                <td>" +
                                val.ImportAmount +
                                ' $</td>\
                                <td class="d-none"><button class="btn btn-warning btn-sm editRawBtn" type="button" value="' +
                                val.id +
                                '" onclick="showRawCountry()"><i class="fas fa-edit"></i></button>\
                                <button class="btn btn-danger btn-sm deleteRawBtn" type="button" value="' +
                                val.id +
                                '"><i class="far fa-trash-alt"></i></button></td>\
                            </tr>';
                        } else {
                            row +=
                                "<tr>\
                            <td>" +
                                i++ +
                                "</td>\
                            <td>" +
                                val.Description +
                                "<br>" +
                                val.code +
                                "</td>\
                            <td>" +
                                val.Unit +
                                "</td>\
                            <td>" +
                                val.Qty +
                                "</td>\
                            <td>" +
                                val.UnitPrice +
                                "</td>\
                            <td>" +
                                val.TotalPrice +
                                " $</td>\
                            <td>" +
                                country +
                                "</td>\
                            <td>" +
                                isTax +
                                "</td>\
                            <td>" +
                                val.ImportQty +
                                "</td>\
                            <td>" +
                                val.ImportAmount +
                                ' $</td>\
                            <td><button class="btn btn-warning btn-sm editRawBtn" type="button" value="' +
                                val.id +
                                '" onclick="showRawCountry()"><i class="fas fa-edit"></i></button>\
                            <button class="btn btn-danger btn-sm deleteRawBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                            </tr>';
                        }
                        table.row.add($(row)).draw();
                        total += val.TotalPrice;
                    } // local raw
                    if (val.itemType_id == 2) {
                        var table = $("#myRawTable2").DataTable();
                        if (val.IsTaxExempted == 1) isTax = "<span class='mm'>အခွန်ကင်းလွတ်</span><span class='en'>Tax incentive</span>";
                        else isTax = "<span class='mm'>အခွန်ပေးဆောင်</span><span class='en'>Tax</span>";
                        var row = "";
                        if (profileStatus == 2) {
                            row +=
                                "<tr>\
                            <td>" +
                                j++ +
                                "</td>\
                            <td>" +
                                val.Description +
                                "<br>" +
                                val.code +
                                "</td>\
                            <td>" +
                                val.Unit +
                                "</td>\
                            <td>" +
                                val.Qty +
                                "</td>\
                            <td>" +
                                val.UnitPrice +
                                "</td>\
                            <td>" +
                                val.TotalPrice +
                                " $</td>\
                            <td>" +
                                country +
                                "</td>\
                            <td>" +
                                isTax +
                                "</td>\
                            <td>" +
                                val.ImportQty +
                                "</td>\
                            <td>" +
                                val.ImportAmount +
                                ' $</td>\
                            <td class="d-none"><button class="btn btn-warning btn-sm editRawBtn" type="button" value="' +
                                val.id +
                                '" onclick="hideRawCountry()"><i class="fas fa-edit"></i></button>\
                            <button class="btn btn-danger btn-sm deleteRawBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                        </tr>';
                        } else {
                            row +=
                                "<tr>\
                            <td>" +
                                j++ +
                                "</td>\
                            <td>" +
                                val.Description +
                                "<br>" +
                                val.code +
                                "</td>\
                            <td>" +
                                val.Unit +
                                "</td>\
                            <td>" +
                                val.Qty +
                                "</td>\
                            <td>" +
                                val.UnitPrice +
                                "</td>\
                            <td>" +
                                val.TotalPrice +
                                " $</td>\
                            <td>" +
                                country +
                                "</td>\
                            <td>" +
                                isTax +
                                "</td>\
                            <td>" +
                                val.ImportQty +
                                "</td>\
                            <td>" +
                                val.ImportAmount +
                                ' $</td>\
                            <td><button class="btn btn-warning btn-sm editRawBtn" type="button" value="' +
                                val.id +
                                '" onclick="hideRawCountry()"><i class="fas fa-edit"></i></button>\
                            <button class="btn btn-danger btn-sm deleteRawBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                        </tr>';
                        }
                        table.row.add($(row)).draw();
                        total += val.TotalPrice;
                    }
                    $("#rawTotal").text(total);
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
