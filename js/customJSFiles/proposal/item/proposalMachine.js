$(document).ready(function () {
    var token = "";
    var modal = $("#MachineModal");
    btnSave = $(".btnSave");
    btnUpdate = $(".btnUpdate");

    getMachine();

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
        modal.find("input").val(""); // reset form
        $(".first_hsCode_id").prop("disabled", true);
        $(".sec_hsCode_id").prop("disabled", true);
        $(".exchangeRate").prop("disabled", true);
        $("#errorMachine").empty();
        $("#errorMachine").removeClass("alert alert-danger");
        $(".machineType_id").val("");
        $(".country_id").val("");
        $('#hscodeid').val("").trigger('change');
        $('#secondhscodeid').val("").trigger('change');
        // remove the previous selected ones
        for (let child of document.getElementById("importCountries").children) {
            child.removeAttribute("selected");
        }
        document.getElementById("importCountries").loadOptions();
        $("#countryDiv").removeClass("d-none"); // foreign purchase show country
        modal.find(".modal-title-machine").text("Add New Machine Information");
        $("#table_id").val(1);
        btnSave.show();
        btnUpdate.hide();
    });
    $("#table2").click(function () {
        // foreign purchase (tax)
        modal.find("input").val(""); // reset form
        $(".first_hsCode_id").prop("disabled", true);
        $(".sec_hsCode_id").prop("disabled", true);
        $(".exchangeRate").prop("disabled", true);
        $("#errorMachine").empty();
        $("#errorMachine").removeClass("alert alert-danger");
        $(".machineType_id").val("");
        $(".country_id").val("");
        $('#hscodeid').val("").trigger('change');
        $('#secondhscodeid').val("").trigger('change');
        // remove the previous selected ones
        for (let child of document.getElementById("importCountries").children) {
            child.removeAttribute("selected");
        }
        document.getElementById("importCountries").loadOptions();
        $("#countryDiv").removeClass("d-none"); // foreign purchase show country
        modal.find(".modal-title-machine").text("Add New Machine Information");
        $("#table_id").val(2);
        btnSave.show();
        btnUpdate.hide();
    });
    $("#table3").click(function () {
        // local purchase
        modal.find("input").val(""); // reset form
        $(".first_hsCode_id").prop("disabled", true);
        $(".sec_hsCode_id").prop("disabled", true);
        $(".exchangeRate").prop("disabled", true);
        $("#errorMachine").empty();
        $("#errorMachine").removeClass("alert alert-danger");
        $(".machineType_id").val("");
        $(".country_id").val("");
        $('#hscodeid').val("").trigger('change');
        $('#secondhscodeid').val("").trigger('change');
        // remove the previous selected ones
        for (let child of document.getElementById("importCountries").children) {
            child.removeAttribute("selected");
        }
        document.getElementById("importCountries").loadOptions();
        $("#countryDiv").addClass("d-none"); // local purchase hide country
        modal.find(".modal-title-machine").text("Add New Machine Information");
        $("#table_id").val(3);
        btnSave.show();
        btnUpdate.hide();
    });
    //console.log($(".totalPrice").val());

    // insert machine to db
    $(".btnSave").click(function (e) {
        $(".btnSave").attr("disabled", true);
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
                $(".btnSave").attr("disabled", null);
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
                    $("#errorMachine").html("");
                    $("#myTable1").DataTable().clear();
                    $("#myTable2").DataTable().clear();
                    $("#myTable3").DataTable().clear();
                    alert(response.message);
                    getMachine();
                    modal.modal("hide");
                } else {
                    alert(response);
                }
            },
            error: function (error) {
                $(".btnSave").attr("disabled", null);
                console.log(error);
            },
        });
    });

    $(document).on("click", ".editMachineBtn", function () {
        $("#errorMachine").empty();
        $("#errorMachine").removeClass("alert alert-danger");
        btnSave.hide();
        btnUpdate.show();

        $(".hsCode_id option").removeAttr("selected");
        // $('.country_id option').removeAttr('selected');
        $(".currency_id option").removeAttr("selected");
        $(".machineType_id").val();
        $(".machineType_id option").removeAttr("selected");

        modal.find(".modal-title-machine").text("Update Machine Information");

        $(".first_hsCode_id").removeAttr("disabled");
        $(".sec_hsCode_id").removeAttr("disabled");

        var table_id = $(this).data("table_id");
        //console.log(table_id);

        $.ajax({
            url: editMachine,
            dataType: "json",
            data: { id: $(this).val() },
            success: function (res) {
                if (res.data.currency_id == 2) {
                    $(".exchangeRate").removeAttr("disabled");
                }

                console.log("this is res data ", res);

                var firstCode = res.data.firstHsCode_id;
                var hscode = res.data.hsCode_id;
                $.ajax({
                    type: "GET",
                    url: get_firstHsCode,
                    data: { code_id: res.data.proposalHsCode_id },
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

                // $.ajax({
                //     type: "GET",
                //     url: get_secHsCode,
                //     data : { "code_id" : res.data.firstHsCode_id },
                //     success:function(res){
                //         $(".sec_hsCode_id").removeAttr('disabled');
                //         $(".sec_hsCode_id").empty();
                //         $.each(res,function(key,value){
                //             if(value.id == hscode){
                //                 $(".sec_hsCode_id").append('<option selected class="scode'+value.id+'" value="'+value.id+'">'+value.code+'|'+value.name+'</option>');
                //             }else{
                //                 $(".sec_hsCode_id").append('<option class="scode'+value.id+'" value="'+value.id+'">'+value.code+'|'+value.name+'</option>');
                //             }
                //         });
                //     }
                // });

                if (res.data.itemType_id == 0) {
                    $("#countryDiv").addClass("d-none"); // local purchase hide country
                } else {
                    $("#countryDiv").removeClass("d-none"); // show purchase hide country
                }

                var countriesArr2 = res.data.countries_id.split(",");
                let country = "-";
                if (countriesArr2) {
                    $.each(countriesArr2, function (index, val1) {
                        if (index != countriesArr2.length - 1) {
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
                }

                // remove the previous selected ones
                for (let child of document.getElementById("importCountries")
                    .children) {
                    child.removeAttribute("selected");
                }

                // select the new ones
                $.each(countriesArr2, function (index, val2) {
                    document
                        .getElementById(`importCountry${val2}`)
                        .setAttribute("selected", "");
                });

                document.getElementById("importCountries").loadOptions();

                // $('.filter-option-inner-inner').empty();
                modal.find(".modal-body #id").val(res.data.id);
                modal
                    .find(".modal-body .description")
                    .val(res.data.Description);
                modal
                    .find(".code" + res.data.proposalHsCode_id)
                    .attr("selected", true);
                modal.find(".modal-body .unitPrice").val(res.data.UnitPrice);
                modal
                    .find(".modal-body .currency" + res.data.currency_id)
                    .attr("selected", true);
                modal
                    .find(".modal-body .exchangeRate")
                    .val(res.data.ExchangeRate);
                modal.find(".modal-body .unit").val(res.data.Unit);
                modal.find(".modal-body .qty").val(res.data.Qty);
                modal.find(".modal-body .totalPrice").val(res.data.TotalPrice);
                modal
                    .find(".modal-body .machineType" + res.data.machineType_id)
                    .attr("selected", true);
                // modal.find('.modal-body .country_id').attr('selected', true);

                // modal.find('.modal-body .country'+res.data.country_id).attr('selected', true);
                modal.find(".modal-body .importQty").val(res.data.ImportQty);
                modal
                    .find(".modal-body .importPrice")
                    .val(res.data.ImportPrice);
                modal.find(".modal-body .importAmt").val(res.data.ImportAmount);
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
                    // console.log('Hello updated')
                    $("#myTable1").DataTable().clear();
                    $("#myTable2").DataTable().clear();
                    $("#myTable3").DataTable().clear();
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
                    $("#myTable1").DataTable().clear();
                    $("#myTable2").DataTable().clear();
                    $("#myTable3").DataTable().clear();
                    alert(response.message);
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

    function getMachine() {
        $.ajax({
            url: fetchMachine,
            type: "GET",
            dataType: "json",
            success: function (res) {
                // console.log("hello machine", res);
                $("#taxExemptMachine").empty();
                $("#taxMachine").empty();
                $("#localMachine").empty();
                var total = 0;
                var i = 1;
                var j = 1;
                var k = 1;
                let profileStatus = res.profile[0].status;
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
                    // foreign machine tax exempt
                    if (val.itemType_id == 1 && val.IsTaxExempted == 1) {
                        var table = $("#myTable1").DataTable();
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
                                " $</td>\
                        <td>" +
                                val.TotalPrice +
                                " $</td>\
                        <td>" +
                                country +
                                "</td>\
                        <td>" +
                                val.machinetype +
                                "</td>\
                        <td>" +
                                val.ImportQty +
                                "</td>\
                        <td>" +
                                val.ImportAmount +
                                ' $</td>\
                        <td class="d-none"><button class="btn btn-warning btn-sm editMachineBtn" id="gg" type="button" value="' +
                                val.id +
                                '"  onclick="showMachineCountry()"><i class="fas fa-edit"></i></button>\
                        <button class="btn btn-danger btn-sm deleteMachineBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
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
                                " $</td>\
                        <td>" +
                                val.TotalPrice +
                                " $</td>\
                        <td>" +
                                country +
                                "</td>\
                        <td>" +
                                val.machinetype +
                                "</td>\
                        <td>" +
                                val.ImportQty +
                                "</td>\
                        <td>" +
                                val.ImportAmount +
                                ' $</td>\
                        <td><button class="btn btn-warning btn-sm editMachineBtn" id="gg" type="button" value="' +
                                val.id +
                                '"  onclick="showMachineCountry()"><i class="fas fa-edit"></i></button>\
                        <button class="btn btn-danger btn-sm deleteMachineBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                        </tr>';
                        }
                        table.row.add($(row)).draw();
                        total += val.TotalPrice;
                    } // foreign machien tax
                    if (val.itemType_id == 1 && val.IsTaxExempted == 0) {
                        var table = $("#myTable2").DataTable();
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
                                " $</td>\
                        <td>" +
                                val.TotalPrice +
                                " $</td>\
                        <td>" +
                                country +
                                "</td>\
                        <td>" +
                                val.machinetype +
                                "</td>\
                        <td>" +
                                val.ImportQty +
                                "</td>\
                        <td>" +
                                val.ImportAmount +
                                ' $</td>\
                        <td class="d-none"><button class="btn btn-warning btn-sm editMachineBtn d-none" id="gg" type="button" value="' +
                                val.id +
                                '"  onclick="showMachineCountry()"><i class="fas fa-edit"></i></button>\
                        <button class="btn btn-danger btn-sm deleteMachineBtn d-none" type="button" value="' +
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
                                " $</td>\
                        <td>" +
                                val.TotalPrice +
                                " $</td>\
                        <td>" +
                                country +
                                "</td>\
                        <td>" +
                                val.machinetype +
                                "</td>\
                        <td>" +
                                val.ImportQty +
                                "</td>\
                        <td>" +
                                val.ImportAmount +
                                ' $</td>\
                        <td><button class="btn btn-warning btn-sm editMachineBtn" id="gg" type="button" value="' +
                                val.id +
                                '"  onclick="showMachineCountry()"><i class="fas fa-edit"></i></button>\
                        <button class="btn btn-danger btn-sm deleteMachineBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                        </tr>';
                        }
                        table.row.add($(row)).draw();
                        total += val.TotalPrice;
                    }
                    if (val.itemType_id == 2) {
                        // local machine
                        var table = $("#myTable3").DataTable();
                        var row = "";
                        if (profileStatus == 2) {
                            row +=
                                "<tr>\
                        <td>" +
                                k++ +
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
                                " $</td>\
                        <td>" +
                                val.TotalPrice +
                                " $</td>\
                        <td>" +
                                country +
                                "</td>\
                        <td>" +
                                val.machinetype +
                                "</td>\
                        <td>" +
                                val.ImportQty +
                                "</td>\
                        <td>" +
                                val.ImportAmount +
                                ' $</td>\
                        <td class="d-none"><button class="btn btn-warning btn-sm editMachineBtn" id="gg" type="button" value="' +
                                val.id +
                                '"  onclick="showMachineCountry()"><i class="fas fa-edit"></i></button>\
                        <button class="btn btn-danger btn-sm deleteMachineBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                        </tr>';
                        } else {
                            row +=
                                "<tr>\
                        <td>" +
                                k++ +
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
                                " $</td>\
                        <td>" +
                                val.TotalPrice +
                                " $</td>\
                        <td>" +
                                country +
                                "</td>\
                        <td>" +
                                val.machinetype +
                                "</td>\
                        <td>" +
                                val.ImportQty +
                                "</td>\
                        <td>" +
                                val.ImportAmount +
                                ' $</td>\
                        <td><button class="btn btn-warning btn-sm editMachineBtn" id="gg" type="button" value="' +
                                val.id +
                                '"  onclick="showMachineCountry()"><i class="fas fa-edit"></i></button>\
                        <button class="btn btn-danger btn-sm deleteMachineBtn" type="button" value="' +
                                val.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                        </tr>';
                        }
                        table.row.add($(row)).draw();
                        total += val.TotalPrice;
                    }
                    $("#machineTotal").text(total);
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
