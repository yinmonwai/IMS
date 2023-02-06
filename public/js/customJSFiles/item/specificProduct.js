$(document).ready(function () {
    var token = "";
    var modal = $("#ProductModal");
    getRawHistory();
    getProduct();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $(".Pqty, .PunitPrice").on("input", function () {
        var qty = parseFloat($(".Pqty").val());
        var price = parseFloat($(".PunitPrice").val());
        $(".PTotal").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });
    $("#productBtn").click(function (event) {
        modal.find("input").val("");
        $(".PhsCode_id").val("");
        modal.modal("show");
        $(".btnSaveProduct").show();
        $(".btnUpdateProduct").hide();
    });
    $(".btnSaveProduct").click(function (e) {
        $(".btnSaveProduct").attr("disabled", true);
        e.preventDefault();
        let formData = new FormData($("#productForm")[0]);
        $.ajax({
            type: "post",
            url: addSpecificProduct,
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $(".btnSaveProduct").attr("disabled", null);
                if (response.status == 400) {
                    $("#errorProduct").empty();
                    $("#errorProduct").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorProduct").append(
                            "<li>" +
                                error +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else if (response.success) {
                    $("#myTableProduct").DataTable().clear();
                    alert(response.message);
                    modal.modal("hide");
                    getProduct();
                } else {
                    alert(response);
                }
            },
            error: function (response) {
                $(".btnSaveProduct").attr("disabled", null);
                console.log(response);
            },
        });
    });

    $(document).on("click", ".editProductBtn", function (e) {
        e.preventDefault();

        var id = $(this).val();
        $("#product_id").val(id);

        $.ajax({
            url: editSpecificProduct,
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
    $(".btnUpdateProduct").click(function (event) {
        let formData = new FormData($("#productForm")[0]);
        $.ajax({
            url: updateSpecificProduct,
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
                    getProduct();
                }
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
                url: deleteSpecificProduct,
                type: "delete",
                dataType: "json",
                data: { id: id },
                success: function (res) {
                    $("#myTableProduct").DataTable().clear();
                    alert(res.message);
                    getProduct();
                },
                error: function (res) {
                    console.log(res);
                },
            });
        }
    });
    function getProduct() {
        $.ajax({
            url: fetchSpecificProduct,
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
                                country =
                                    country +
                                    $("#productCountry" + val + "").text() +
                                    ",";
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
    $("#historySave").click(function () {
        var data = {
            BudgetYear: $(".BudgetYear").val(),
            ApprovedQty: $(".ApprovedQty").val(),
            ApprovedAmt: $(".ApprovedAmt").val(),
            ApprovedImportQty: $(".ApprovedImportQty").val(),
            ApprovedImportAmt: $(".ApprovedImportAmt").val(),
            ImportLicenceQty: $(".ImportLicenceQty").val(),
            ImportLicenceAmt: $(".ImportLicenceAmt").val(),
            ActualImportQty: $(".ActualImportQty").val(),
            ActualImportAmt: $(".ActualImportAmt").val(),
            ActualManufactureQty: $(".ActualManufactureQty").val(),
            ActualManufactureAmt: $(".ActualManufactureAmt").val(),
        };
        console.log(data);
        $.ajax({
            url: addRawHistory,
            type: "POST",
            dataType: "json",
            data: data,
            success: function (res) {
                if (res.status == 400) {
                    $("#errorHistory").html("");
                    $("#errorHistory").addClass("alert alert-danger");
                    $.each(res.errors, function (key, err_values) {
                        $("#errorHistory").append(
                            "<li>" + err_values + "</li>"
                        );
                    });
                } else {
                    console.log("scripts");
                    alert(res.message);
                    $("#BalanceHistoryModal").modal("hide");
                    getRawHistory();
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    $(document).on("click", ".deleteHistory", function (event) {
        event.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                url: deleteRawHistory,
                type: "delete",
                data: { id: $(this).val() },
                success: function (res) {
                    alert("Successfully deleted.");
                    getRawHistory();
                },
                error: function (res) {
                    console.log(res);
                },
            });
        }
    });
    function getRawHistory() {
        $.ajax({
            url: fetchRawHistory,
            type: "GET",
            success: function (res) {
                $("#historyBody").html("");
                $.each(res.data, function (index, val) {
                    console.log(val.BudgetYear);
                    $("#historyBody").append(
                        "<tr>\
                   <td>" +
                            val.BudgetYear +
                            "</td>\
                   <td>" +
                            val.ApprovedQty +
                            "</td>\
                   <td>" +
                            val.ApprovedAmt +
                            " $</td>\
                   <td>" +
                            val.ApprovedImportQty +
                            "</td>\
                   <td>" +
                            val.ApprovedImportAmt +
                            " $</td>\
                   <td>" +
                            val.ImportLicenceQty +
                            "</td>\
                   <td>" +
                            val.ImportLicenceAmt +
                            " $</td>\
                   <td>" +
                            val.ActualImportQty +
                            "</td>\
                   <td>" +
                            val.ActualImportAmt +
                            " $</td>\
                   <td>" +
                            val.ActualManufactureQty +
                            "</td>\
                   <td>" +
                            val.ActualManufactureAmt +
                            ' $</td>\
                   <td><button class="btn btn-danger deleteHistory btn-sm" type="button" value="' +
                            val.id +
                            '" ><i class="far fa-trash-alt"></i></button></td>\
               </tr>'
                    );
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
