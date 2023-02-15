$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    var modal = $("#ProductModal");
    var modal1 = $("#RawModal");
    fetchProduct();
    fetchRawAmend();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    // auto calculate total price
    $(".Pqty, .PunitPrice").on("input", function () {
        var qty = parseFloat($(".Pqty").val());
        var price = parseFloat($(".PunitPrice").val());
        $(".PTotal").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });
    $("#tableProduct").click(function (event) {
        modal.find("input").val("");
        $(".PhsCode_id").val("");
        modal.modal("show");
        $(".btnSaveProduct").show();
        $(".btnUpdateProduct").hide();
    });

    $(".btnSaveProduct").click(function (event) {
        $(".btnSaveProduct").attr("disabled", true);
        let formData = new FormData($("#productForm")[0]);
        $.ajax({
            url: addProductAmend,
            type: "POST",
            dataType: "json",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                $(".btnSaveProduct").attr("disabled", null);
                if (res.status == 400) {
                    $("#errorProduct").html("");
                    $("#errorProduct").addClass("alert alert-danger");
                    $.each(res.errors, function (key, err_value) {
                        $("#errorProduct").append(
                            "<li>" +
                                err_value +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else {
                    $("#myTableProduct").DataTable().clear();
                    alert(res.message);
                    modal.modal("hide");
                    fetchProduct();
                }
            },
            error: function (res) {
                $(".btnSaveProduct").attr("disabled", null);
                console.log(res);
            },
        });
    });

    $(".btnUpdateProduct").click(function (event) {
        let formData = new FormData($("#productForm")[0]);
        $.ajax({
            url: updateProductAmend,
            type: "POST",
            dataType: "json",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                if (res.status == 400) {
                    $("#errorProduct").html("");
                    $("#errorProduct").addClass("alert alert-danger");
                    $.each(res.errors, function (key, err_value) {
                        $("#errorProduct").append(
                            "<li>" +
                                err_value +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else {
                    $("#myTableProduct").DataTable().clear();
                    alert(res.message);
                    modal.modal("hide");
                    fetchProduct();
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    $(document).on("click", ".editProductBtn", function (e) {
        e.preventDefault();

        var id = $(this).val();
        $("#product_id").val(id);

        $.ajax({
            url: editProductAmend,
            type: "get",
            dataType: "json",
            data: { id: id },
            success: function (res) {
                $(".PhsCode_id option").removeAttr("selected");
                $(".countrySelect option").removeAttr("selected");
                modal.find(".modal-body #product_id").val(res.data.id);
                modal
                    .find(".modal-body .Pdescription")
                    .val(res.data.Description);
                modal
                    .find(".code" + res.data.proposalHsCode_id)
                    .attr("selected", true);
                modal.find(".modal-body .PBrand").val(res.data.Brand);
                $.each(res.countries, function (index, val) {
                    modal.find("#productCountry" + val).attr("selected", true);
                });
                modal.find(".modal-body .Pqty").val(res.data.Qty);
                modal.find(".modal-body .PunitPrice").val(res.data.UnitPrice);
                modal.find(".modal-body .PTotal").val(res.data.TotalPrice);
                modal
                    .find(".export" + res.data.ExportType)
                    .attr("selected", true);
                $(".btnSaveProduct").hide();
                $(".btnUpdateProduct").show();
                modal.modal("show");
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    $(document).on("click", ".deleteProductBtn", function (event) {
        var id = $(this).val();

        if (confirm("Are you sure you want to delete?") == true) {
            $.ajax({
                url: deleteProductAmend,
                type: "delete",
                dataType: "json",
                data: { id: id },
                success: function (res) {
                    $("#myTableProduct").DataTable().clear();
                    alert(res.message);
                    fetchProduct();
                },
                error: function (res) {
                    console.log(res);
                },
            });
        }
    });

    function fetchProduct() {
        $.ajax({
            url: fetchProductAmend,
            type: "GET",
            dataType: "json",
            success: function (res) {
                $("#productBody").html("");
                if (res.data.length == 0) {
                    $("#productBody").append(noDataHTML);
                } else {
                    var i = 1;
                    var table = $("#myTableProduct").DataTable();
                    $.each(res.data, function (key, val) {
                        var country = "";
                        if (val.country_id != null) {
                            var countryArr = val.country_id.split(",");
                            $.each(countryArr, function (index, val) {
                                console.log(val);
                                console.log(
                                    $("#productCountry" + val + "").text()
                                );
                                //console.log($('.productCountry'+val+'').text());
                                country =
                                    country +
                                    $("#productCountry" + val + "").text() +
                                    ",";
                                console.log(country);
                            });
                        } else {
                            country = "-";
                        }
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
                            val.Brand +
                            "</td>\
	            <td>" +
                            country +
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
                            val.ExportTypeMM +
                            '</td>\
			  			<td><button class="btn btn-warning editProductBtn btn-sm" type="button" value="' +
                            val.id +
                            '" ><i class="fas fa-edit"></i></button>\
			  			<button class="btn btn-danger deleteProductBtn btn-sm" type="button" value="' +
                            val.id +
                            '" ><i class="far fa-trash-alt"></i></button>\
			  			</td></tr>';
                        table.row.add($(row)).draw();
                    });
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
    btnSaveRaw = $(".btnSaveRaw");
    btnUpdateRaw = $(".btnUpdateRaw");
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
        modal1.find("input").val(""); // reset form
        $(".first_hsCode_id1").prop("disabled", true);
        $(".sec_hsCode_id1").prop("disabled", true);
        $("#errorRaw").empty();
        $("#errorRaw").removeClass("alert alert-danger");
        btnSaveRaw.show();
        btnUpdateRaw.hide();
    });

    $(".btnSaveRaw").click(function (e) {
        $(".btnSaveRaw").attr("disabled", true);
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
            // "isTaxExempt": $(".isTaxExempt").val(),
            country_id: $(".country_id1").val(),
        };
        $.ajax({
            type: "post",
            url: addIncreaseRaw,
            data: data,
            dataType: "json",
            success: function (response) {
                $(".btnSaveRaw").attr("disabled", null);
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
                $(".btnSaveRaw").attr("disabled", null);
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
        $(".isTaxExempt1").val();
        $(".isTaxExempt1 option").removeAttr("selected");
        modal.find(".modal-title-raw").text("Update Raw Information");

        $(".first_hsCode_id1").removeAttr("disabled");
        $(".sec_hsCode_id1").removeAttr("disabled");

        $.ajax({
            url: editIncreaseRaw,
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

                modal1.find(".modal-body #raw_id").val(res.data.id);
                modal1
                    .find(".modal-body .description1")
                    .val(res.data.Description);
                modal1
                    .find(".code" + res.data.proposalHsCode_id)
                    .attr("selected", true);
                modal1.find(".modal-body .unitPrice1").val(res.data.UnitPrice);
                modal1.find(".modal-body .unit1").val(res.data.Unit);
                modal1.find(".modal-body .qty1").val(res.data.Qty);
                modal1
                    .find(".modal-body .totalPrice1")
                    .val(res.data.TotalPrice);
                modal1
                    .find(".modal-body .isTaxExempt" + res.data.IsTaxExempted)
                    .attr("selected", true);
                modal1
                    .find(".modal-body .rawCountry" + res.data.country_id)
                    .attr("selected", true);
                modal1.modal("show");
            },
            error: function (res) {
                console.log(res);
            },
        });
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
            // "isTaxExempt": $(".isTaxExempt").val(),
            country_id: $(".country_id1").val(),
        };
        console.log(data);
        $.ajax({
            type: "POST",
            url: updateIncreaseRaw,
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
            $.ajax({
                type: "delete",
                url: deleteIncreaseRaw,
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
            url: fetchIncreaseRaw,
            type: "GET",
            success: function (res) {
                $("#rawTable").html("");
                if (res.data.length == 0) {
                    $("#rawTable").append(noDataHTML);
                } else {
                    var i = 1;
                    var table = $("#myTableRaw").DataTable();
                    $.each(res.data, function (key, val) {
                        var country = "-";
                        if (val.country_id != null) country = val.CountryName;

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
                            '</td>\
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
