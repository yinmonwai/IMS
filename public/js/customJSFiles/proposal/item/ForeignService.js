$(document).ready(function () {
    var token = "";
    var modal = $("#ForeignServiceModal");
    btnSaveProduct = $(".btnSaveProduct");
    btnUpdateProduct = $(".btnUpdateProduct");
    getProduct();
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
    $("#tableProduct").click(function () {
        modal.find("input").val(""); // reset form
        modal.find("select").val("");
        $("#errorProduct").empty();
        $("#errorProduct").removeClass("alert alert-danger");
        modal.find(".modal-title-product").text("Add New Product Information");
        btnSaveProduct.show();
        btnUpdateProduct.hide();
    });
    //console.log($(".totalPrice").val());

    // insert raw to db
    $(".btnSaveforeignService").click(function (e) {
        $(".btnSaveforeignService").attr("disabled", true);
        e.preventDefault();
        // var data = {
        //     "description": $(".Pdescription").val(),
        //     "proposalHsCode_id": $(".PhsCode_id").val(),
        //     "qty": $(".Pqty").val(),
        //     "unit": $(".Punit").val(),
        //     "unitPrice": $(".PunitPrice").val(),
        //     "brand": $(".PBrand").val(),
        //     "country_id": $(".Pcountry").val(),
        //     "total": $(".PTotal").val(),
        //     "export": $(".exportType").val(),
        // };
        // console.log(data);

        let formData = new FormData($("#foreign_serviceForm")[0]);
        $.ajax({
            type: "post",
            url: route('proposal.addProduct'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $(".btnSaveforeignService").attr("disabled", null);
                console.log(response);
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
                    $("#ForeignServiceTable").DataTable().clear();
                    getProduct();
                    alert(response.message);
                    modal.modal("hide");
                } else {
                    alert(response);
                }
            },
            error: function (error) {
                $(".btnSaveforeignService").attr("disabled", null);
                console.log(error);
            },
        });
    });
    $(document).on("click", ".editBtn", function () {
        $("#errorProduct").empty();
        $("#errorProduct").removeClass("alert alert-danger");

        btnSaveProduct.hide();
        btnUpdateProduct.show();
        modal.find(".modal-title-product").text("Update Product Information");

        $.ajax({
            url: route('editProposalProduct'),
            data: { id: $(this).val() },
            success: function (res) {
                $(".PhsCode_id option").removeAttr("selected");
                modal.find(".modal-body #product_id").val(res.data.id);
                modal
                    .find(".modal-body .Pdescription")
                    .val(res.data.Description);
                modal
                    .find("#Pcode" + res.data.proposalHsCode_id)
                    .attr("selected", true);
                modal.find(".modal-body .PBrand").val(res.data.Brand);
                $.each(res.countries, function (index, val) {
                    modal.find("#productCountry" + val).attr("selected", true);
                });
                modal.find(".modal-body .Punit").val(res.data.Unit);
                modal.find(".modal-body .Pqty").val(res.data.Qty);
                modal.find(".modal-body .PunitPrice").val(res.data.UnitPrice);
                modal.find(".modal-body .PTotal").val(res.data.TotalPrice);
                modal
                    .find(".export" + res.data.ExportType)
                    .attr("selected", true);
            },
            error: function (res) {
                console.log(res);
            },
        });
        modal.modal("show");
    });
    btnUpdateProduct.click(function () {
        // var data = {
        // 	"id" : $("#product_id").val(),
        //     "description": $(".Pdescription").val(),
        //     "proposalHsCode_id": $(".PhsCode_id").val(),
        //     "unit": $(".Punit").val(),
        //     "qty": $(".Pqty").val(),
        //     "unitPrice": $(".PunitPrice").val(),
        //     "brand": $(".PBrand").val(),
        //     "country_id": $(".countrySelect").val(),
        //     "total": $(".PTotal").val(),
        //     "export": $(".exportType").val(),
        // };

        let formData = new FormData($("#productForm")[0]);
        $.ajax({
            type: "POST",
            url: route('updateProposalProduct'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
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
                    $("#ForeignServiceTable").DataTable().clear();
                    getProduct();
                    alert(response.message);
                    modal.modal("hide");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
    $(document).on("click", ".deleteBtn", function (e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                type: "delete",
                url: route('proposal.deleteProduct'),
                data: { id: $(this).val() },
                success: function (response) {
                    $("#ForeignServiceTable").DataTable().clear();
                    getProduct();
                    alert(response.message);
                    modal.modal("hide");
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });
    function getProduct() {
        $.ajax({
            url: route('proposal.fetchProduct'),
            type: "GET",
            success: function (res) {
                $("#exportProduct").empty();
                var table = $("#ForeignServiceTable").DataTable();
                var i = 1;
                $.each(res.data, function (key, val) {
                    var country = "";
                    if (val.country_id != null) {
                        console.log("This is hello", val.country_id);
                        var countryArr = val.country_id.split(",");
                        $.each(countryArr, function (index, val) {
                            //console.log(val);
                            //console.log($('#productCountry'+val+'').text());
                            //console.log($('.productCountry'+val+'').text());
                            country =
                                country +
                                $("#productCountry" + val + "").text() +
                                ",";
                            //console.log(country);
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
                       <td><button class="btn btn-warning btn-sm editBtn" type="button" value="' +
                        val.id +
                        '" ><i class="fas fa-edit"></i></button>\
                       <button class="btn btn-danger btn-sm deleteBtn" type="button" value="' +
                        val.id +
                        '" ><i class="far fa-trash-alt"></i></button></td>\
                    </tr>';
                    table.row.add($(row)).draw();
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
    $("#ForeignServiceTable").DataTable({
        scrollX: true,
    });
});
