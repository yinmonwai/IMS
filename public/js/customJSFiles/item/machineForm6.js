$(document).ready(function ($) {
    $("#changeDiv").hide(800); // hide change div for proposal data update
    var modal = $("#MachineModal");

    // auto calculate total price
    $(".qty, .unitPrice").on("input", function () {
        var qty = parseFloat($(".qty").val());
        var price = parseFloat($(".unitPrice").val());
        $(".totalPrice").val((qty * price ? qty * price : 0).toFixed(4));
        console.log(price);
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // machine
    var myTable1 = $("#myTable1").DataTable({
        orderCellsTop: true,
        processing: false,
        serverSide: true,
        ajax: {
            url: route('proposal.fetchMachine'),
        },
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex" },
            {
                data: "Description",
                name: "Description",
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

    // building machine
    // var myTable2 = $('#myTable2').DataTable({

    // 	orderCellsTop: true,
    // 	processing: false,
    // 	serverSide: true,
    // 	ajax: {
    // 		url: fetchBuildingMachine,
    // 	},
    // 	columns: [
    // 		{data: 'DT_RowIndex', name: 'DT_RowIndex'},
    // 		{
    // 			data: 'Description',
    // 			name: 'Description',
    // 		},
    // 		{
    // 			data: 'PHSCode',
    // 			name: 'PHSCode',
    // 		},
    // 		{
    // 			data: 'HsCode',
    // 			name: 'HsCode',
    // 		},
    // 		{
    // 			data: 'Unit',
    // 			name: 'Unit',
    // 		},
    // 		{
    // 			data: 'Qty',
    // 			name: 'Qty',
    // 		},
    // 		{
    // 			data: 'UnitPrice',
    // 			name: 'UnitPrice',
    // 		},
    // 		{
    // 			data: 'TotalPrice',
    // 			name: 'TotalPrice',
    // 		},
    // 		{
    // 			data: 'CountryName',
    // 			name: 'CountryName',
    // 		},
    // 		{
    //             data: 'action',
    //             name: 'action',
    //             orderable: true,
    //             searchable: true
    //         },
    //         {
    //         	data: 'country_id',
    //         	"visible": false,
    //         	"searchable": false,
    //         },
    //         {
    //            	data: 'proposalCode',
    //            	"visible": false,
    //            	"searchable": false,
    //            },
    //         {
    //            	data: 'firstHsCode_id',
    //            	"visible": false,
    //            	"searchable": false,
    //            },
    //            {
    //            	data: 'hsCode_id',
    //            	"visible": false,
    //            	"searchable": false,
    //            },
    // 	]
    // });

    $(document).on("click", ".btn-edit", function () {
        $(".hsCode_id option").removeAttr("selected");
        $(".country_id option").removeAttr("selected");
        $(".machineType_id option").removeAttr("selected");
        $("#errorMachine").empty();
        $("#errorMachine").removeClass("alert alert-danger");

        var table_id = $(this).data("table_id");
        console.log(table_id);
        if (table_id == "1")
            var rowData = myTable1.row($(this).parents("tr")).data();
        else if (table_id == "2")
            var rowData = myTable2.row($(this).parents("tr")).data();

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

        modal.find(".modal-body #id").val(rowData.id);
        modal.find(".modal-body #table_id").val(table_id);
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
            .find(".machineType" + rowData.machineType_id)
            .attr("selected", true);
        modal.modal("show");
    });

    $(".btnUpdate").click(function () {
        var IsChanged = "";
        if ($("#changeYes").is(":checked")) {
            IsChanged = "option1";
        }
        var data = {
            id: $("#id").val(),
            description: $(".description").val(),
            proposalHsCode_id: $(".hsCode_id").val(),
            firstHsCode_id: $(".first_hsCode_id").val(),
            hsCode_id: $(".sec_hsCode_id").val(),
            machineType_id: $(".machineType_id").val(),
            unit: $(".unit").val(),
            unitPrice: $(".unitPrice").val(),
            qty: $(".qty").val(),
            totalPrice: $(".totalPrice").val(),
            importType_id: $(".importType_id").val(),
            country_id: $(".country_id").val(),
            tableNo: $("#table_id").val(),
            IsChanged: IsChanged,
        };

        console.log(data["tableNo"]);
        $.ajax({
            type: "POST",
            url: updateMachineForm6,
            data: data,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorMachine").html("");
                    $("#errorMachine").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorMachine").append(
                            "<li>" +
                                error +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else if (response.success) {
                    $("#errorMachine").html("");
                    // reload data table
                    if (data["tableNo"] == "1")
                        myTable1.ajax.reload(null, false);
                    else if (data["tableNo"] == "2")
                        myTable2.ajax.reload(null, false);

                    modal.modal("hide");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
});
