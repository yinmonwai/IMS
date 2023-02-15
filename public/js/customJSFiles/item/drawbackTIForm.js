$(document).ready(function ($) {
    var token = "";
    var form = $(".rawForm");
    var modal = $("#RawModal");
    btnSaveDrawback = $(".btnSaveDrawback");
    btnUpdateDrawback = $(".btnUpdateDrawback");

    // auto calculate total price
    $(".qty, .unitPrice").on("input", function () {
        var qty = parseFloat($(".qty").val());
        var price = parseFloat($(".unitPrice").val());
        $(".totalPrice").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // raw table
    var myTableRaw = $("#drawbackTable").DataTable({
        orderCellsTop: true,
        processing: false,
        serverSide: true,
        ajax: {
            url: fetchMachineDrawback,
        },
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex" },
            {
                data: "Description",
                name: "Description",
            },
            {
                data: "PHSCode",
                name: "PHSCode",
            },
            {
                data: "HsCode",
                name: "HsCode",
            },
            {
                data: "Unit",
                name: "Unit",
            },
            {
                data: "Qty",
                name: "Qty",
            },
            {
                data: "UnitPrice",
                name: "UnitPrice",
            },
            {
                data: "TotalPrice",
                name: "TotalPrice",
            },
            {
                data: "CountryName",
                name: "CountryName",
            },
            {
                data: "action",
                name: "action",
                orderable: true,
                searchable: true,
            },
            {
                data: "country_id",
                visible: false,
                searchable: false,
            },
            {
                data: "proposalCode",
                visible: false,
                searchable: false,
            },
            {
                data: "firstHsCode_id",
                visible: false,
                searchable: false,
            },
            {
                data: "hsCode_id",
                visible: false,
                searchable: false,
            },
        ],
    });

    $("#rawTable1").click(function () {
        modal.find("input").val(""); // reset form
        $(".first_hsCode_id").prop("disabled", true);
        $(".sec_hsCode_id").prop("disabled", true);
        $(".exchangeRate").prop("disabled", true);
        $("#errorDrawback").removeClass("alert alert-danger");
        modal.find(".modal-title-raw").text("Add New Raw Information");
        $("#rawTable_id").val(1);
        btnSaveDrawback.show();
        btnUpdateDrawback.hide();
    });

    // insert draw back machine to db
    $(".btnSaveDrawback").click(function (e) {
        e.preventDefault();
        var data = {
            description: $(".description").val(),
            proposalHsCode_id: $(".hsCode_id").val(),
            firstHsCode_id: $(".first_hsCode_id").val(),
            hsCode_id: $(".sec_hsCode_id").val(),
            unit: $(".unit").val(),
            unitPrice: $(".unitPrice").val(),
            qty: $(".qty").val(),
            totalPrice: $(".totalPrice").val(),
            importType_id: $(".importType_id").val(),
            country_id: $(".country_id").val(),
            machineType_id: $(".machineType_id").val(),
        };
        //console.log(data["tableNo"]);
        console.log(data);
        $.ajax({
            type: "post",
            url: addMachineDrawback,
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#errorDrawback").html("");
                    $("#errorDrawback").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorDrawback").append("<li>" + error + "</li>");
                    });
                } else if (response.success) {
                    // reload data table

                    myTableRaw.ajax.reload(null, false);
                    modal.modal("hide");
                } else {
                    alert(response);
                }
            },
            error: function (error) {
                console.log(error);
            },
        });
    });

    $(document).on("click", ".btn-edit", function () {
        btnSaveDrawback.hide();
        btnUpdateDrawback.show();
        $("#errorDrawback").empty();
        $("#errorDrawback").removeClass("alert alert-danger");
        $(".hsCode_id option").removeAttr("selected");
        $(".country_id option").removeAttr("selected");

        var rowData = myTableRaw.row($(this).parents("tr")).data();
        console.log(rowData);
        $(".code" + rowData.proposalCode + "").attr("selected", true);

        $(".first_hsCode_id").on("change", function () {
            var first_hscode_id = $(this).val();
            if (first_hscode_id) {
                $.ajax({
                    type: "GET",
                    url: route('get_secHscode'),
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

        $.ajax({
            type: "GET",
            url: route('get_firstHscode'),
            data: { code_id: rowData.proposalCode },
            success: function (res) {
                $(".first_hsCode_id").removeAttr("disabled");
                $(".first_hsCode_id").empty();
                $(".first_hsCode_id").append(
                    '<option value="">Select</option>'
                );
                $.each(res, function (key, value) {
                    if (value.id == rowData.firstHsCode_id) {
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

        $.ajax({
            type: "GET",
            url: route('get_secHscode'),
            data: { code_id: rowData.firstHsCode_id },
            success: function (res) {
                if (res) {
                    $(".sec_hsCode_id").removeAttr("disabled");
                    $(".sec_hsCode_id").empty();
                    $(".sec_hsCode_id").append(
                        '<option value="">Select</option>'
                    );
                    $.each(res, function (key, value) {
                        if (value.id == rowData.hsCode_id) {
                            $(".sec_hsCode_id").append(
                                '<option selected class="scode' +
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
                            $(".sec_hsCode_id").append(
                                '<option class="scode' +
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
                }
            },
        });

        modal.find(".modal-body #raw_id").val(rowData.id);
        modal.find(".modal-body .description").val(rowData.Description);
        modal.find(".code" + rowData.hscodeId).attr("selected", true);
        modal.find(".modal-body .unitPrice").val(rowData.UnitPrice);
        modal.find(".modal-body .unit").val(rowData.Unit);
        modal.find(".modal-body .qty").val(rowData.Qty);
        modal.find(".modal-body .totalPrice").val(rowData.TotalPrice);
        modal
            .find(".modal-body .country" + rowData.country_id)
            .attr("selected", true);
        modal
            .find(".modal-body .rawImport" + rowData.itemType_id)
            .attr("selected", true);
        modal
            .find(".modal-body .machineType" + rowData.machineType_id)
            .attr("selected", true);

        modal.modal("show");
    });

    $(".btnUpdateDrawback").click(function () {
        var data = {
            id: $("#raw_id").val(),
            description: $(".description").val(),
            proposalHsCode_id: $(".hsCode_id").val(),
            firstHsCode_id: $(".first_hsCode_id").val(),
            hsCode_id: $(".sec_hsCode_id").val(),
            unit: $(".unit").val(),
            unitPrice: $(".unitPrice").val(),
            qty: $(".qty").val(),
            totalPrice: $(".totalPrice").val(),
            importType_id: $(".importType_id").val(),
            country_id: $(".country_id").val(),
            machineType_id: $(".machineType_id").val(),
        };

        console.log(data);
        $.ajax({
            type: "POST",
            url: updateMachineDrawback,
            data: data,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorDrawback").html("");
                    $("#errorDrawback").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorDrawback").append("<li>" + error + "</li>");
                    });
                } else if (response.success) {
                    // reload data table

                    myTableRaw.ajax.reload(null, false);
                    modal.modal("hide");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });

    $(document).on("click", ".btn-delete", function (e) {
        e.preventDefault();

        var rowData = myTableRaw.row($(this).parents("tr")).data();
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
                url: deleteMachineDrawback,
                data: { id: rowData.id },

                success: function (response) {
                    alert(response.message);
                    myTableRaw.ajax.reload(null, false);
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
                url: route('get_firstHscode'),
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
                url: route('get_secHscode'),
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
});
