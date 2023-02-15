$(document).ready(function () {
    var modal = $("#LocalProductModal");
    var btnSaveProduct = $(".btnSavelocalProduct");
    var btnUpdateProduct = $(".btnUpdatelocalProduct");

    getLocalProduct();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // auto calculate total price
    $(".pl-1-qty, .pl-1-price").on("input", function () {
        var qty = parseFloat($(".pl-1-qty").val());
        var price = parseFloat($(".pl-1-price").val());
        $(".pl-1-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-2-qty, .pl-2-price").on("input", function () {
        var qty = parseFloat($(".pl-2-qty").val());
        var price = parseFloat($(".pl-2-price").val());
        $(".pl-2-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-3-qty, .pl-3-price").on("input", function () {
        var qty = parseFloat($(".pl-3-qty").val());
        var price = parseFloat($(".pl-3-price").val());
        $(".pl-3-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-4-qty, .pl-4-price").on("input", function () {
        var qty = parseFloat($(".pl-4-qty").val());
        var price = parseFloat($(".pl-4-price").val());
        $(".pl-4-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-5-qty, .pl-5-price").on("input", function () {
        var qty = parseFloat($(".pl-5-qty").val());
        var price = parseFloat($(".pl-5-price").val());
        $(".pl-5-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-6-qty, .pl-6-price").on("input", function () {
        var qty = parseFloat($(".pl-6-qty").val());
        var price = parseFloat($(".pl-6-price").val());
        $(".pl-6-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-7-qty, .pl-7-price").on("input", function () {
        var qty = parseFloat($(".pl-7-qty").val());
        var price = parseFloat($(".pl-7-price").val());
        $(".pl-7-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-8-qty, .pl-8-price").on("input", function () {
        var qty = parseFloat($(".pl-8-qty").val());
        var price = parseFloat($(".pl-8-price").val());
        $(".pl-8-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-9-qty, .pl-9-price").on("input", function () {
        var qty = parseFloat($(".pl-9-qty").val());
        var price = parseFloat($(".pl-9-price").val());
        $(".pl-9-total").val((qty * price ? qty * price : 0).toFixed(4));
    });
    $(".pl-10-qty, .pl-10-price").on("input", function () {
        var qty = parseFloat($(".pl-10-qty").val());
        var price = parseFloat($(".pl-10-price").val());
        $(".pl-10-total").val((qty * price ? qty * price : 0).toFixed(4));
    });

    $("#tableProduct").click(function () {
        modal.find("input").val("");
        $(".proposalHsCode_id").val(null).trigger("change");
        $("#local_errorProduct").empty();
        $("#local_errorProduct").removeClass("alert alert-danger");
        modal.find(".modal-title-product").text("Add New Product Information");
        btnSaveProduct.show();
        btnUpdateProduct.hide();
    });

    // Insert local Product Into DB
    $(".btnSavelocalProduct").click(function (e) {
        e.preventDefault();
        var data = {
            Description: $(".Description").val(),
            proposalHsCode_id: $(".proposalHsCode_id").val(),
            Brand: $(".Brand").val(),

            qty: [
                $(".pl-1-qty").val(),
                $(".pl-2-qty").val(),
                $(".pl-3-qty").val(),
                $(".pl-4-qty").val(),
                $(".pl-5-qty").val(),
                $(".pl-6-qty").val(),
                $(".pl-7-qty").val(),
                $(".pl-8-qty").val(),
                $(".pl-9-qty").val(),
                $(".pl-10-qty").val(),
            ],

            unit: [
                $(".pl-1-unit").val(),
                $(".pl-2-unit").val(),
                $(".pl-3-unit").val(),
                $(".pl-4-unit").val(),
                $(".pl-5-unit").val(),
                $(".pl-6-unit").val(),
                $(".pl-7-unit").val(),
                $(".pl-8-unit").val(),
                $(".pl-9-unit").val(),
                $(".pl-10-unit").val(),
            ],

            price: [
                $(".pl-1-price").val(),
                $(".pl-2-price").val(),
                $(".pl-3-price").val(),
                $(".pl-4-price").val(),
                $(".pl-5-price").val(),
                $(".pl-6-price").val(),
                $(".pl-7-price").val(),
                $(".pl-8-price").val(),
                $(".pl-9-price").val(),
                $(".pl-10-price").val(),
            ],

            total: [
                $(".pl-1-total").val(),
                $(".pl-2-total").val(),
                $(".pl-3-total").val(),
                $(".pl-4-total").val(),
                $(".pl-5-total").val(),
                $(".pl-6-total").val(),
                $(".pl-7-total").val(),
                $(".pl-8-total").val(),
                $(".pl-9-total").val(),
                $(".pl-10-total").val(),
            ],

            currency: 2,

            status: 1,
        };
        console.log(data);

        $.ajax({
            type: "post",
            url: route('proposal.addProduct'),
            data: data,
            dataType: "json",
            success: function (response) {
                console.log(response);
                if (response.status == 400) {
                    $("#local_errorProduct").empty();
                    $("#local_errorProduct").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#local_errorProduct").append(
                            "<li>" +
                                error +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else if (response.success) {
                    getLocalProduct();
                    alert(response.message);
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

    $(document).on("click", ".editlocalProductBtn", function () {
        $("#local_errorProduct").empty();
        $("#local_errorProduct").removeClass("alert alert-danger");

        btnSaveProduct.hide();
        btnUpdateProduct.show();
        modal.find(".modal-title-product").text("Update Product Information");
        modal.modal("show");

        $.ajax({
            url: route('editProposalProduct'),
            data: { id: $(this).val() },
            success: function (res) {
                $(".modal-body #product_id").val(res.product.id);
                $(".Description").val(res.product.Description);
                $(".Brand").val(res.product.Brand);

                $(".pl-1-qty").val(res.yearly_products[0].quantity);
                $(".pl-1-unit").val(res.yearly_products[0].unit);
                $(".pl-1-price").val(res.yearly_products[0].price);
                $(".pl-1-total").val(res.yearly_products[0].total);

                $(".pl-2-qty").val(res.yearly_products[1].quantity);
                $(".pl-2-unit").val(res.yearly_products[1].unit);
                $(".pl-2-price").val(res.yearly_products[1].price);
                $(".pl-2-total").val(res.yearly_products[1].total);

                $(".pl-3-qty").val(res.yearly_products[2].quantity);
                $(".pl-3-unit").val(res.yearly_products[2].unit);
                $(".pl-3-price").val(res.yearly_products[2].price);
                $(".pl-3-total").val(res.yearly_products[2].total);

                $(".pl-4-qty").val(res.yearly_products[3].quantity);
                $(".pl-4-unit").val(res.yearly_products[3].unit);
                $(".pl-4-price").val(res.yearly_products[3].price);
                $(".pl-4-total").val(res.yearly_products[3].total);

                $(".pl-5-qty").val(res.yearly_products[4].quantity);
                $(".pl-5-unit").val(res.yearly_products[4].unit);
                $(".pl-5-price").val(res.yearly_products[4].price);
                $(".pl-5-total").val(res.yearly_products[4].total);

                $(".pl-6-qty").val(res.yearly_products[5].quantity);
                $(".pl-6-unit").val(res.yearly_products[5].unit);
                $(".pl-6-price").val(res.yearly_products[5].price);
                $(".pl-6-total").val(res.yearly_products[5].total);

                $(".pl-7-qty").val(res.yearly_products[6].quantity);
                $(".pl-7-unit").val(res.yearly_products[6].unit);
                $(".pl-7-price").val(res.yearly_products[6].price);
                $(".pl-7-total").val(res.yearly_products[6].total);

                $(".pl-8-qty").val(res.yearly_products[7].quantity);
                $(".pl-8-unit").val(res.yearly_products[7].unit);
                $(".pl-8-price").val(res.yearly_products[7].price);
                $(".pl-8-total").val(res.yearly_products[7].total);

                $(".pl-9-qty").val(res.yearly_products[8].quantity);
                $(".pl-9-unit").val(res.yearly_products[8].unit);
                $(".pl-9-price").val(res.yearly_products[8].price);
                $(".pl-9-total").val(res.yearly_products[8].total);

                $(".pl-10-qty").val(res.yearly_products[9].quantity);
                $(".pl-10-unit").val(res.yearly_products[9].unit);
                $(".pl-10-price").val(res.yearly_products[9].price);
                $(".pl-10-total").val(res.yearly_products[9].total);
            },
            error: function (res) {
                console.log(res);
            },
        });
    });
    btnUpdateProduct.click(function () {
        var data = {
            product_id: $("#product_id").val(),

            Description: $(".Description").val(),
            proposalHsCode_id: $(".proposalHsCode_id").val(),
            Brand: $(".Brand").val(),

            qty: [
                $(".pl-1-qty").val(),
                $(".pl-2-qty").val(),
                $(".pl-3-qty").val(),
                $(".pl-4-qty").val(),
                $(".pl-5-qty").val(),
                $(".pl-6-qty").val(),
                $(".pl-7-qty").val(),
                $(".pl-8-qty").val(),
                $(".pl-9-qty").val(),
                $(".pl-10-qty").val(),
            ],

            unit: [
                $(".pl-1-unit").val(),
                $(".pl-2-unit").val(),
                $(".pl-3-unit").val(),
                $(".pl-4-unit").val(),
                $(".pl-5-unit").val(),
                $(".pl-6-unit").val(),
                $(".pl-7-unit").val(),
                $(".pl-8-unit").val(),
                $(".pl-9-unit").val(),
                $(".pl-10-unit").val(),
            ],

            price: [
                $(".pl-1-price").val(),
                $(".pl-2-price").val(),
                $(".pl-3-price").val(),
                $(".pl-4-price").val(),
                $(".pl-5-price").val(),
                $(".pl-6-price").val(),
                $(".pl-7-price").val(),
                $(".pl-8-price").val(),
                $(".pl-9-price").val(),
                $(".pl-10-price").val(),
            ],

            total: [
                $(".pl-1-total").val(),
                $(".pl-2-total").val(),
                $(".pl-3-total").val(),
                $(".pl-4-total").val(),
                $(".pl-5-total").val(),
                $(".pl-6-total").val(),
                $(".pl-7-total").val(),
                $(".pl-8-total").val(),
                $(".pl-9-total").val(),
                $(".pl-10-total").val(),
            ],

            currency: 1,
        };

        $.ajax({
            type: "POST",
            url: route('updateProposalProduct'),
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#local_errorProduct").empty();
                    $("#local_errorProduct").addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#local_errorProduct").append(
                            "<li>" +
                                error +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else if (response.success) {
                    getLocalProduct();
                    alert(response.message);
                    modal.modal("hide");
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });

    $(document).on("click", ".deletelocalProductBtn", function (e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                type: "delete",
                url: route('proposal.deleteProduct'),
                data: { id: $(this).val() },
                success: function (response) {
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

    // Get Local Products List
    function getLocalProduct() {
        $.ajax({
            url: route('proposal.fetchLocalProduct'),
            type: "GET",
            success: function (res) {
                $("#local_exportProduct").empty();
                var i = 1;
                $.each(res.products, function (key, val) {
                    var row =
                        "<tr>\
                            <td>" +
                        i++ +
                        '</td>\
                            <td><button class="btn btn-warning btn-sm editlocalProductBtn" type="button" value="' +
                        val.id +
                        '" ><i class="fas fa-edit"></i></button>\
                            <button class="btn btn-danger btn-sm deletelocalProductBtn" type="button" value="' +
                        val.id +
                        '" ><i class="far fa-trash-alt"></i></button></td>\
                            <td>' +
                        val.Description +
                        "<br>" +
                        val.code +
                        "</td>\
                            <td>" +
                        val.Brand +
                        "</td>\
                            ";

                    $.each(res.yearly_products, function (ykey, yval) {
                        if (val.id == yval.product_id) {
                            var currency =
                                yval.currency_id == 1 ? "USD" : "MMK";
                            var unit = yval.unit ? yval.unit : "-";
                            var quantity = yval.quantity ? yval.quantity : "-";
                            var price = yval.price ? yval.price : "-";
                            var total = yval.total ? yval.total : "-";
                            row +=
                                "<td>" +
                                unit +
                                "</td>\
                                        <td>" +
                                quantity +
                                "</td>\
                                        <td>" +
                                price +
                                "</td>\
                                        <td>" +
                                total +
                                "</td>\
                                        <td>" +
                                currency +
                                "</td>\
                                        ";
                        }
                    });

                    row += "</tr>";
                    // console.log(row);
                    $("#local_exportProduct").append(row);
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
