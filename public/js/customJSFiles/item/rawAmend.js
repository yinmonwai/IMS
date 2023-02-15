$(document).ready(function () {
    $("#myTableRaw").DataTable({
        scrollX: true,
        scrollY: "60vh",
        scrollCollapse: true,
        paging: false,
    });
    var token = "";
    var modal = $("#RawModal");
    btnSaveRaw = $(".btnSaveRaw");
    btnUpdateRaw = $(".btnUpdateRaw");
    // if($('#yearCount').val() == 0){
    //     $('#rawDiv').removeClass('d-none');
    //     fetchRawAmend();
    // }
    // auto calculate total price
    $(".qty1, .unitPrice1").on("input", function () {
        var qty = parseFloat($(".qty1").val());
        var price = parseFloat($(".unitPrice1").val());
        $(".totalPrice1").val((qty * price ? qty * price : 0).toFixed(4));
        var balanceAmt =
            parseFloat($(".totalPrice1").val()) -
            (parseFloat($("#applyAmt").val()) +
                parseFloat($("#applyingAmt").val())) +
            parseFloat($("#returnAmt").val());
        $(".remainAmt").val(balanceAmt);
    });
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $(".hsCode_id1").change(function () {
        var hsCode_id = $(this).val();
        if (hsCode_id) {
            $.ajax({
                type: "GET",
                url: route('get_firstHscode'),
                data: { code_id: hsCode_id },
                success: function (res) {
                    $(".first_hsCode_id1").empty();
                    $(".first_hsCode_id1").removeAttr("disabled");
                    $(".first_hsCode_id1").append(
                        '<option value="">Select</option>'
                    );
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
                },
            });
        }
    });
    $(".first_hsCode_id1").on("change", function () {
        var first_hscode_id = $(this).val();
        if (first_hscode_id) {
            $.ajax({
                type: "GET",
                url: route('get_secHscode'),
                data: { code_id: first_hscode_id },
                success: function (res) {
                    if (res) {
                        $(".sec_hsCode_id1").empty();
                        $(".sec_hsCode_id1").removeAttr("disabled");
                        $(".sec_hsCode_id1").append(
                            '<option value="">Select</option>'
                        );
                        $.each(res, function (key, value) {
                            $(".sec_hsCode_id1").append(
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

    $("#rawTable1").click(function () {
        modal.find("input").val(""); // reset form
        $(".first_hsCode_id1").prop("disabled", true);
        $(".sec_hsCode_id1").prop("disabled", true);
        $("#errorRaw").empty();
        $("#errorRaw").removeClass("alert alert-danger");
        $("#countryCol").removeClass("d-none");
        $(".qty1").removeAttr("readonly");
        $(".remainDiv").addClass("d-none");
        $(".applyDiv").addClass("d-none");
        $(".remainAmtDiv").addClass("d-none");
        btnSaveRaw.show();
        btnUpdateRaw.hide();
    });

    $("#btnSearch").click(function (event) {
        $("#myTableRaw").DataTable().clear();
        // if($('#yearSelect').val() == ''){
        //     $('#rawDiv').addClass('d-none');
        // }else{
        //     $('#rawDiv').removeClass('d-none');
        //     fetchRawAmend();
        // }
        var data = {
            year: $("#yearSelect").val(),
            appType_id: $("#appType_id").val(),
        };
        $.ajax({
            url: searchRawBalance,
            type: "GET",
            dataType: "json",
            data: data,
            success: function (res) {
                $("#rawDiv").removeClass("d-none");
                $("#myTableRaw").DataTable().clear();
                fetchRawAmend();
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    $(".btnSaveRaw").click(function (e) {
        e.preventDefault();
        var data = {
            description: $(".description1").val(),
            proposalHsCode_id: $(".hsCode_id1").val(),
            firstHsCode_id: $(".first_hsCode_id1").val(),
            hsCode_id: $(".sec_hsCode_id1").val(),
            unit: $(".unit1").val(),
            unitPrice: $(".unitPrice1").val(),
            qty: $(".qty1").val(),
            totalPrice: $(".totalPrice1").val(),
            isTaxExempt: $(".isTaxExempt").val(),
            country_id: $(".country_id1").val(),
        };
        $.ajax({
            type: "post",
            url: addRawBalance,
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#errorRaw").html("");
                    $("#errorRaw").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorRaw").append(
                            "<li>" +
                                error +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else if (response.message) {
                    alert(response.message);
                    $("#myTableRaw").DataTable().clear();
                    $("#RawModal").modal("hide");
                    fetchRawAmend();
                } else {
                    alert(response);
                }
            },
            error: function (error) {
                console.log(error);
            },
        });
    });
    $(document).on("click", ".editRawBtn", function () {
        $("#errorRaw").empty();
        $("#errorRaw").removeClass("alert alert-danger");
        btnSaveRaw.hide();
        btnUpdateRaw.show();

        $(".hsCode_id1 option").removeAttr("selected");
        $(".country_id1 option").removeAttr("selected");
        $(".currency_id1 option").removeAttr("selected");
        $(".isTaxExempt1").val();
        $(".isTaxExempt1 option").removeAttr("selected");
        modal.find(".modal-title-raw").text("Update Raw Information");

        $(".first_hsCode_id1").removeAttr("disabled");
        $(".sec_hsCode_id1").removeAttr("disabled");
        $(".qty1").attr("readonly", true);
        $(".remainDiv").removeClass("d-none");
        $(".applyQty").attr("readonly", true);
        $(".applyDiv").removeClass("d-none");
        $(".remainAmt").attr("readonly", true);
        $(".remainAmtDiv").removeClass("d-none");

        $.ajax({
            url: editRawBalance,
            dataType: "json",
            data: { id: $(this).val() },
            success: function (res) {
                var firstCode = res.data.firstHsCode_id;
                var hscode = res.data.hsCode_id;
                $.ajax({
                    type: "GET",
                    url: route('get_firstHscode'),
                    data: { code_id: res.data.proposalHsCode_id },
                    success: function (res) {
                        $(".first_hsCode_id").removeAttr("disabled");
                        $(".first_hsCode_id").empty();
                        $.each(res, function (key, value) {
                            if (value.id == firstCode) {
                                $(".first_hsCode_id1").append(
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
                                $(".first_hsCode_id1").append(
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
                    data: { code_id: res.data.firstHsCode_id },
                    success: function (res) {
                        $(".sec_hsCode_id").removeAttr("disabled");
                        $(".sec_hsCode_id").empty();
                        $.each(res, function (key, value) {
                            if (value.id == hscode) {
                                $(".sec_hsCode_id1").append(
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
                                $(".sec_hsCode_id1").append(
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
                    },
                });
                var applyQty =
                    parseFloat(res.data.Qty) - parseFloat(res.data.BalanceQty);

                modal.find(".modal-body #raw_id").val(res.data.id);
                modal
                    .find(".modal-body .description1")
                    .val(res.data.Description);
                modal
                    .find(".code" + res.data.proposalHsCode_id)
                    .attr("selected", true);
                modal.find(".modal-body .unitPrice1").val(res.data.UnitPrice);
                modal.find(".modal-body .unit1").val(res.data.Unit);
                modal.find(".modal-body .qty1").val(res.data.Qty);
                modal.find(".modal-body .totalPrice1").val(res.data.TotalPrice);
                modal
                    .find(".modal-body .isTaxExempt" + res.data.IsTaxExempted)
                    .attr("selected", true);
                modal
                    .find(".modal-body .rawCountry" + res.data.country_id)
                    .attr("selected", true);
                modal.find(".modal-body .remainQty").val(res.data.BalanceQty);
                modal.find(".modal-body .applyQty").val(applyQty);
                modal.find(".modal-body .remainAmt").val(res.data.BalanceAmt);
                modal.modal("show");

                $("#applyAmt").val(res.data.AppliedAmount);
                $("#applyingAmt").val(res.data.ApplyingAmount);
                $("#returnAmt").val(res.data.ReturnedAmt);
            },
            error: function (res) {
                console.log(res);
            },
        });
    });
    // calculate proposal qty from balance qty
    $(".remainQty").change(function (event) {
        // proposalQty = remain + approved qty
        var qty =
            parseFloat($(".remainQty").val()) +
            parseFloat($(".applyQty").val());
        $(".qty1").val(qty);
        $(".totalPrice1").val(
            parseFloat($(".qty1").val()) * parseFloat($(".unitPrice1").val())
        );
        var balanceAmt =
            parseFloat($(".totalPrice1").val()) -
            (parseFloat($("#applyAmt").val()) +
                parseFloat($("#applyingAmt").val())) +
            parseFloat($("#returnAmt").val());
        $(".remainAmt").val(balanceAmt);
    });
    btnUpdateRaw.click(function () {
        var data = {
            id: $("#raw_id").val(),
            description: $(".description1").val(),
            proposalHsCode_id: $(".hsCode_id1").val(),
            firstHsCode_id: $(".first_hsCode_id1").val(),
            hsCode_id: $(".sec_hsCode_id1").val(),
            unit: $(".unit1").val(),
            unitPrice: $(".unitPrice1").val(),
            qty: $(".qty1").val(),
            totalPrice: $(".totalPrice1").val(),
            isTaxExempt: $(".isTaxExempt").val(),
            country_id: $(".country_id1").val(),
            remainQty: $(".remainQty").val(),
            remainAmt: $(".remainAmt").val(),
        };
        console.log(data);
        $.ajax({
            type: "POST",
            url: updateRawBalance,
            data: data,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorRaw").html("");
                    $("#errorRaw").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorRaw").append(
                            "<li>" +
                                error +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else if (response.message) {
                    alert(response.message);
                    $("#myTableRaw").DataTable().clear();
                    $("#RawModal").modal("hide");
                    fetchRawAmend();
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
    $(document).on("click", ".deleteRawBtn", function (e) {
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
                url: deleteRawBalance,
                data: { id: $(this).val() },
                success: function (response) {
                    alert(response.message);
                    $("#myTableRaw").DataTable().clear();
                    $("#RawModal").modal("hide");
                    fetchRawAmend();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });
    function fetchRawAmend() {
        $.ajax({
            url: fetchRawBalance,
            type: "GET",
            dataType: "json",
            success: function (res) {
                $("#rawBalanceTable").html("");
                if (res.data.length == 0) {
                    $("#rawBalanceTable").append(noDataHTML);
                } else {
                    var i = 1;
                    var table = $("#myTableRaw").DataTable();
                    $.each(res.data, function (key, val) {
                        //console.log(val);
                        var row =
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
                            val.Qty +
                            "</td>\
                       <td>" +
                            val.UnitPrice +
                            " $</td>\
                       <td>" +
                            val.TotalPrice +
                            " $</td>\
                       <td>" +
                            val.AppliedQty +
                            "</td>\
                       <td>" +
                            val.AppliedAmount +
                            " $</td>\
                       <td>" +
                            val.ReturnedQty +
                            "</td>\
                       <td>" +
                            val.ReturnedAmt +
                            " $</td>\
                       <td>" +
                            val.ApplyingQty +
                            "</td>\
                       <td>" +
                            val.ApplyingAmount +
                            " $</td>\
                       <td>" +
                            val.BalanceQty +
                            "</td>\
                       <td>" +
                            val.BalanceAmt +
                            ' $</td>\
                       <td><button class="btn btn-warning btn-sm editRawBtn" type="button" value="' +
                            val.id +
                            '" ><i class="fas fa-edit"></i></button>\
                       <button class="btn btn-danger btn-sm deleteRawBtn" type="button" value="' +
                            val.id +
                            '" ><i class="far fa-trash-alt"></i></button></td>\
                        </tr>';
                        table.row.add($(row)).draw();
                    });
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
