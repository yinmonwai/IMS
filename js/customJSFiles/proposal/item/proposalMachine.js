$(document).ready(function () {
    const modal = $("#MachineModal");
    const btnSave = $(".btnSave").hide();
    const btnUpdate = $(".btnUpdate").hide();

    modal.on("hidden.bs.modal", () => {
        modal.find("form").get(0).reset();
        modal.find("form select").trigger("change");
        modal.find("#errorMachine").empty();
        btnSave.hide();
        btnUpdate.hide();
    });

    $(".currency_id").change(function () {
        if ($(".currency_id").val() == 2) {
            $(".exchangeRate").prop("disabled", false);
        } else {
            $(".exchangeRate").prop("disabled", true);
        }
    });

    $(".exchangeRate").on("input", function () {
        var qty = parseFloat($(".qty").val());
        var price = parseFloat($(".unitPrice").val());
        if ($(".currency_id").val() == 2) {
            price = price / parseFloat($(".exchangeRate").val());
        }
        $(".totalPrice").val((qty * price ? qty * price : 0).toFixed(4));
    });

    // auto calculate total price
    $(".qty, .unitPrice").on("input", function () {
        var qty = parseFloat($(".qty").val());
        var price = parseFloat($(".unitPrice").val());
        if ($(".currency_id").val() == 2) {
            price = price / parseFloat($(".exchangeRate").val());
        }
        $(".totalPrice").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });

    $(".importQty, .importPrice").on("input", function () {
        var qty = parseFloat($(".importQty").val());
        var price = parseFloat($(".importPrice").val());
        $(".importAmt").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // pass data to controller by click btn add (1- machine with taxexempted/ 2- machine with tax, etc)
    $("#table1").click(function () {
        // foreign purchase (tax exempt)
        modal.find(".modal-title-machine").text("Add New Machine Information");
        $("#countryDiv").show(); // foreign purchase show country
        $("#table_id").val(1);
        btnSave.show();
    });
    $("#table2").click(function () {
        // foreign purchase (tax)
        modal.find(".modal-title-machine").text("Add New Machine Information");
        $("#countryDiv").show(); // foreign purchase show country
        $("#table_id").val(2);
        btnSave.show();
    });
    $("#table3").click(function () {
        // local purchase
        modal.find(".modal-title-machine").text("Add New Machine Information");
        $("#countryDiv").hide(); // local purchase hide country
        $("#table_id").val(3);
        btnSave.show();
    });

    // insert machine to db
    $(".btnSave").click(function (e) {
        $(".btnSave").prop("disabled", true);
        e.preventDefault();
        let countries = $(".country_id  :selected");
        let countries_id = [];
        countries.each(function (i, sel) {
            countries_id.push($(sel).val());
        });
        var data = {
            description: $(".description").val(),
            proposalHsCode_id: $(".hsCode_id").val(),
            firstHsCode_id: $(".first_hsCode_id").val(),
            // "hsCode_id": $(".sec_hsCode_id").val(),
            unit: $(".unit").val(),
            unitPrice: $(".unitPrice").val(),
            currency_id: $(".currency_id").val(),
            exchangeRate: $(".exchangeRate").val(),
            qty: $(".qty").val(),
            totalPrice: $(".totalPrice").val(),
            machineType_id: $(".machineType_id").val(),
            // country ids
            country_id: countries_id,
            importQty: $(".importQty").val(),
            importPrice: $(".importPrice").val(),
            importAmt: $(".importAmt").val(),
            tableNo: $("#table_id").val(),
        };
        // console.log("data 2", data);
        //console.log(data);

        $.ajax({
            type: "post",
            url: addMachine,
            data: data,
            dataType: "json",
            success: function (response) {
                $(".btnSave").prop("disabled", false);
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger">';
                    $.each(
                        response.errors,
                        (key, error) => (value += "<li>" + error + "</li>")
                    );
                    value +=
                        '<span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span></ul>';
                    $("#errorMachine").html(value);
                } else if (response.success) {
                    $("#errorMachine").html("");
                    alert(response.message);
                    getMachine();
                    modal.modal("hide");
                } else {
                    alert(response);
                }
            },
            error: function (error) {
                $(".btnSave").prop("disabled", false);
                console.log(error);
            },
        });
    });

    $(document).on("click", ".editMachineBtn", function () {
        modal.find(".modal-title-machine").text("Update Machine Information");
        btnUpdate.show();

        $.ajax({
            url: editMachine,
            dataType: "json",
            data: { id: $(this).val() },
            success: function (res) {
                const item = res.data;
                if (item.currency_id == 2) {
                    $(".exchangeRate").removeAttr("disabled");
                }

                console.log("this is res data ", res);

                var firstCode = item.firstHsCode_id;
                $.ajax({
                    type: "GET",
                    url: get_firstHsCode,
                    data: { code_id: item.proposalHsCode_id },
                    success: function (res) {
                        $(".first_hsCode_id").removeAttr("disabled");
                        $(".first_hsCode_id").empty();
                        $.each(res, function (key, value) {
                            if (value.id == firstCode) {
                                $(".first_hsCode_id").append(
                                    '<option selected class="fcode' +
                                        value.id +
                                        '" value="' +
                                        value.id +
                                        '">' +
                                        value.code +
                                        "|" +
                                        value.name +
                                        "</option>"
                                );
                            } else {
                                $(".first_hsCode_id").append(
                                    '<option class="fcode' +
                                        value.id +
                                        '" value="' +
                                        value.id +
                                        '">' +
                                        value.code +
                                        "|" +
                                        value.name +
                                        "</option>"
                                );
                            }
                        });
                    },
                });

                if (item.itemType_id == 0) {
                    $("#countryDiv").hide(); // local purchase hide country
                } else {
                    $("#countryDiv").show(); // show purchase hide country
                }

                item.countries_id
                    .split(",")
                    .forEach((v) =>
                        $(`#importCountry${v}`).prop("selected", true)
                    );
                importCountries.loadOptions();

                // $('.filter-option-inner-inner').empty();
                modal.find(".modal-body #id").val(item.id);
                modal.find(".modal-body .description").val(item.Description);
                modal
                    .find(".code" + item.proposalHsCode_id)
                    .prop("selected", true);
                modal.find(".modal-body .unitPrice").val(item.UnitPrice);
                modal
                    .find(".modal-body .currency" + item.currency_id)
                    .prop("selected", true);
                modal.find(".modal-body .exchangeRate").val(item.ExchangeRate);
                modal.find(".modal-body .unit").val(item.Unit);
                modal.find(".modal-body .qty").val(item.Qty);
                modal.find(".modal-body .totalPrice").val(item.TotalPrice);
                modal
                    .find(`.modal-body .machineType_id`)
                    .val(item.machineType_id);
                modal.find(".modal-body .importQty").val(item.ImportQty);
                modal.find(".modal-body .importPrice").val(item.ImportPrice);
                modal.find(".modal-body .importAmt").val(item.ImportAmount);
                modal.find("form select, input").trigger("change");
                modal.modal("show");
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    btnUpdate.click(function () {
        let countries = $(".country_id  :selected");
        let countries_id = [];
        countries.each(function (i, sel) {
            countries_id.push($(sel).val());
        });
        var data = {
            id: $("#id").val(),
            description: $(".description").val(),
            proposalHsCode_id: $(".hsCode_id").val(),
            firstHsCode_id: $(".first_hsCode_id").val(),
            hsCode_id: $(".sec_hsCode_id").val(),
            unit: $(".unit").val(),
            unitPrice: $(".unitPrice").val(),
            currency_id: $(".currency_id").val(),
            exchangeRate: $(".exchangeRate").val(),
            qty: $(".qty").val(),
            totalPrice: $(".totalPrice").val(),
            machineType_id: $(".machineType_id").val(),
            country_id: countries_id,
            importQty: $(".importQty").val(),
            importPrice: $(".importPrice").val(),
            importAmt: $(".importAmt").val(),
        };

        //console.log(data["tableNo"]);
        $.ajax({
            type: "POST",
            url: updateMachine,
            data: data,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorMachine").html("");
                    $("#errorMachine").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorMachine").append(
                            "<li>" +
                                error +
                                '</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else if (response.success) {
                    alert(response.message);
                    getMachine();
                    modal.modal("hide");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });

    $(document).on("click", ".deleteMachineBtn", function (e) {
        e.preventDefault();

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
                url: deleteProposalMachine,
                data: { id: $(this).val() },

                success: function (response) {
                    console.log("Deleted");
                    getMachine();
                    modal.modal("hide");
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    $(".hsCode_id").change(function () {
        var hsCode_id = $(this).val();
        if (hsCode_id) {
            $.ajax({
                type: "GET",
                url: get_firstHsCode,
                data: { code_id: hsCode_id },
                success: function (res) {
                    $(".first_hsCode_id").empty();
                    $(".first_hsCode_id").removeAttr("disabled");
                    $(".first_hsCode_id").append(
                        '<option value="">Select</option>'
                    );
                    $.each(res, function (key, value) {
                        $(".first_hsCode_id").append(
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
                },
            });
        }
    });
    $(".first_hsCode_id").on("change", function () {
        var first_hscode_id = $(this).val();
        if (first_hscode_id) {
            $.ajax({
                type: "GET",
                url: get_secHsCode,
                data: { code_id: first_hscode_id },
                success: function (res) {
                    if (res) {
                        $(".sec_hsCode_id").empty();
                        $(".sec_hsCode_id").removeAttr("disabled");
                        $(".sec_hsCode_id").append(
                            '<option value="">Select</option>'
                        );
                        $.each(res, function (key, value) {
                            $(".sec_hsCode_id").append(
                                '<option value="' +
                                    value.id +
                                    '">' +
                                    value.code +
                                    "|" +
                                    value.name +
                                    "</option>"
                            );
                        });
                    }
                },
            });
        }
    });

    const exemptMachine = "#exempt-machine-";
    const exemptMachines = [];
    const tables = new Map(
        [
            "#myTable2",
            "#myTable3",
            ...[1, 2, 3].map((v) => exemptMachine + v),
        ].map((id) => {
            return [
                id,
                $(id).DataTable({
                    footerCallback: function (row, data) {
                        if (!data.length) {
                            $(row).hide();
                            return;
                        }
                        $(row).show();
                        const subtotal = data.reduce(
                            (p, c) => p + (parseInt(c[5]) ?? 0),
                            0
                        );
                        id.startsWith(exemptMachine) &&
                            exemptMachines.push(subtotal);
                        exemptMachineTotal.innerText = exemptMachines.reduce(
                            (p, c) => p + c
                        );
                        $(this.DataTable().column(5).footer()).html(
                            subtotal + " $"
                        );
                    },
                }),
            ];
        })
    );
    getMachine();

    function getMachine() {
        exemptMachines.length = 0;
        $.ajax({
            url: fetchMachine,
            type: "GET",
            dataType: "json",
            success: function (res) {
                // console.log("hello machine", res);
                tables.forEach((v) => v.clear().draw());
                var total = 0,
                    idx = {},
                    getIndex = (k) => (idx[k] = (idx[k] ?? 0) + 1);
                const cleared = [];

                $.each(res.data, function (key, val) {
                    let country = "";
                    if (val.countries_id != null) {
                        // console.log("This is hello", val.countries_id);
                        var countriesArr = val.countries_id.split(",");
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

                    const action =
                        res.profile.status == 2
                            ? ""
                            : `<button class="btn btn-warning btn-sm editMachineBtn" id="gg" type="button" value="${val.id}"  onclick="showMachineCountry()"><i class="fas fa-edit"></i></button><button class="btn btn-danger btn-sm deleteMachineBtn" type="button" value="${val.id}" ><i class="far fa-trash-alt"></i></button>`;
                    const id =
                        val.itemType_id == 1
                            ? val.IsTaxExempted == 1
                                ? "#exempt-machine-" + val.machineType_id
                                : "#myTable2"
                            : "#myTable3";
                    var datatable = tables.get(id);

                    datatable.row
                        .add(
                            $(`<tr>
                    <td>${getIndex(id)}</td>
                    <td>${val.Description}<br>${val.code}</td>
                    <td>${val.Unit}</td>
                    <td>${val.Qty}</td>
                    <td>${val.UnitPrice} $</td>
                    <td>${val.TotalPrice} $</td>
                    <td>${country}</td>
                    <td>${val.machinetype}</td>
                    <td>${val.ImportQty}</td>
                    <td>${val.ImportAmount} $</td>
                    <td>${action}</td>
            </tr>`)
                        )
                        .draw();
                    total += val.TotalPrice;
                    $("#machineTotal").text(total);
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
