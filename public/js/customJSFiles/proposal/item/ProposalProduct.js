$(document).ready(function () {
    var modal = $("#ProposalProductModal");
    var btnSaveProduct = $(".btnSaveProduct");
    var btnUpdateProduct = $(".btnUpdateProduct");

    getProduct();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // Auto Calculate Total Price
    for (let i = 1; i <= 10; i++) {
        $(`.p-${i}-qty, .p-${i}-price`).on("input", function () {
            var qty = parseFloat($(`.p-${i}-qty`).val());
            var price = parseFloat($(`.p-${i}-price`).val());
            $(`.p-${i}-total`).val((qty * price ? qty * price : 0).toFixed(4));
        });
    }

    $("#addForeignProduct").click(function () {
        modal.find("input").val("");
        var product_currency_inputs =
            document.querySelectorAll("#product_currency");
        for (let i = 0; i < product_currency_inputs.length; i++) {
            product_currency_inputs[i].value = "USD";
        }
        $(".proposalHsCode_id").val(null).trigger("change");
        $("#productinfoselect").val("").trigger("change");
        $("#errorProduct").empty();
        $("#errorProduct").removeClass("alert alert-danger");
        modal.find("#p_title_mm").text("ပြည်ပထုတ်ကုန်ပစ္စည်းအသစ်ထည့်မည်");
        modal.find("#p_title_eng").text("Add new foreign product");
        modal.find("#p_label_mm").text("ပြည်ပထုတ်ကုန်ပစ္စည်းအမည်");
        modal.find("#p_label_eng").text("Foreign Product Name");

        modal.find("#product_type").val("product_foreign");
        modal.find("#product_currency_id").val(1);

        btnSaveProduct.show();
        btnUpdateProduct.hide();
    });

    $("#addLocalProduct").click(function () {
        modal.find("input").val("");
        var product_currency_inputs =
            document.querySelectorAll("#product_currency");
        for (let i = 0; i < product_currency_inputs.length; i++) {
            product_currency_inputs[i].value = "MMK";
        }
        $(".proposalHsCode_id").val(null).trigger("change");
        $("#productinfoselect").val("").trigger("change");
        $("#errorProduct").empty();
        $("#errorProduct").removeClass("alert alert-danger");
        modal.find("#p_title_mm").text("ပြည်တွင်းထုတ်ကုန်ပစ္စည်းအသစ်ထည့်မည်");
        modal.find("#p_title_eng").text("Add new local product");
        modal.find("#p_label_mm").text("ပြည်တွင်းထုတ်ကုန်ပစ္စည်းအမည်");
        modal.find("#p_label_eng").text("Local Product Name");

        modal.find("#product_type").val("product_local");
        modal.find("#product_currency_id").val(2);

        btnSaveProduct.show();
        btnUpdateProduct.hide();
    });

    // Insert Foreign Product Into DB
    btnSaveProduct.click(function (e) {
        btnSaveProduct.prop("disabled", true);

        e.preventDefault();
        var data = {
            Description: $(".Description").val(),
            type: $("#productinfoselect").val(),
            proposalHsCode_id: $(".proposalHsCode_id").val(),
            Brand: $(".Brand").val(),

            qty: [
                $(".p-1-qty").val(),
                $(".p-2-qty").val(),
                $(".p-3-qty").val(),
                $(".p-4-qty").val(),
                $(".p-5-qty").val(),
                $(".p-6-qty").val(),
                $(".p-7-qty").val(),
                $(".p-8-qty").val(),
                $(".p-9-qty").val(),
                $(".p-10-qty").val(),
            ],

            unit: [
                $(".p-1-unit").val(),
                $(".p-2-unit").val(),
                $(".p-3-unit").val(),
                $(".p-4-unit").val(),
                $(".p-5-unit").val(),
                $(".p-6-unit").val(),
                $(".p-7-unit").val(),
                $(".p-8-unit").val(),
                $(".p-9-unit").val(),
                $(".p-10-unit").val(),
            ],

            price: [
                $(".p-1-price").val(),
                $(".p-2-price").val(),
                $(".p-3-price").val(),
                $(".p-4-price").val(),
                $(".p-5-price").val(),
                $(".p-6-price").val(),
                $(".p-7-price").val(),
                $(".p-8-price").val(),
                $(".p-9-price").val(),
                $(".p-10-price").val(),
            ],

            total: [
                $(".p-1-total").val(),
                $(".p-2-total").val(),
                $(".p-3-total").val(),
                $(".p-4-total").val(),
                $(".p-5-total").val(),
                $(".p-6-total").val(),
                $(".p-7-total").val(),
                $(".p-8-total").val(),
                $(".p-9-total").val(),
                $(".p-10-total").val(),
            ],

            currency: $("#product_currency_id").val(),
            product_type: $("#product_type").val(),
        };

        $.post({
            url: route("proposal.addProduct"),
            data: data,
            dataType: "json",
            success(response) {
                getProduct();
                alert(response.message);
                modal.modal("hide");
            },
            complete: () => btnSaveProduct.prop("disabled", false),
            error(response) {
                $("#errorProduct").html(`
            <ul class="alert alert-danger alert-dismissible">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                ${$.map(
                    response.responseJSON.errors,
                    (error) => `<li>${error}</li>`
                ).join("")}
            </ul>`);
            },
        });
    });

    $(document).on("click", ".editProductBtn", function () {
        btnUpdateProduct.attr("disabled", false);

        $("#errorProduct").empty();
        $("#errorProduct").removeClass("alert alert-danger");

        btnSaveProduct.hide();
        btnUpdateProduct.show();
        modal.find("#p_title_mm").text("ထုတ်ကုန်ပစ္စည်းကိုပြင်ဆင်မည်");
        modal.find("#p_title_eng").text("Update product info");
        modal.find("#p_label_mm").text("ထုတ်ကုန်ပစ္စည်းအမည်");
        modal.find("#p_label_eng").text("Product Name");
        modal.modal("show");

        $.ajax({
            url: route("editProposalProduct"),
            data: { id: $(this).val() },
            success: function (res) {
                var currency = res.yearly_products[0].currency_id;
                if (currency == 1) {
                    var product_currency_inputs =
                        document.querySelectorAll("#product_currency");
                    for (let i = 0; i < product_currency_inputs.length; i++) {
                        product_currency_inputs[i].value = "USD";
                    }
                } else if (currency == 2) {
                    var product_currency_inputs =
                        document.querySelectorAll("#product_currency");
                    for (let i = 0; i < product_currency_inputs.length; i++) {
                        product_currency_inputs[i].value = "MMK";
                    }
                }
                $(".modal-body #product_id").val(res.product.id);
                $(".Description").val(res.product.Description);
                $("#productinfoselect").val(res.product.type);
                $(".Brand").val(res.product.Brand);

                // Remove selected value
                for (let child of document.querySelector(".proposalHsCode_id")
                    .children) {
                    child.removeAttribute("selected");
                }
                // Set selected value
                $(".proposalHsCode_id > option").each(function () {
                    if (this.value == res.product.proposalHsCode_id) {
                        document
                            .getElementById(`Pcode${this.value}`)
                            .setAttribute("selected", "");
                        console.log(
                            document.getElementById(`Pcode${this.value}`)
                        );
                    }
                });

                for (let i = 1; i <= 10; i++) {
                    $(`.p-${i}-qty`).val(res.yearly_products[i - 1].quantity);
                    $(`.p-${i}-unit`).val(res.yearly_products[i - 1].unit);
                    $(`.p-${i}-price`).val(res.yearly_products[i - 1].price);
                    $(`.p-${i}-total`).val(res.yearly_products[i - 1].total);
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    });
    btnUpdateProduct.click(function () {
        btnUpdateProduct.prop("disabled", true);
        var data = {
            product_id: $("#product_id").val(),
            type: $("#productinfoselect").val(),
            Description: $(".Description").val(),
            proposalHsCode_id: $(".proposalHsCode_id").val(),
            Brand: $(".Brand").val(),

            qty: [
                $(".p-1-qty").val(),
                $(".p-2-qty").val(),
                $(".p-3-qty").val(),
                $(".p-4-qty").val(),
                $(".p-5-qty").val(),
                $(".p-6-qty").val(),
                $(".p-7-qty").val(),
                $(".p-8-qty").val(),
                $(".p-9-qty").val(),
                $(".p-10-qty").val(),
            ],

            unit: [
                $(".p-1-unit").val(),
                $(".p-2-unit").val(),
                $(".p-3-unit").val(),
                $(".p-4-unit").val(),
                $(".p-5-unit").val(),
                $(".p-6-unit").val(),
                $(".p-7-unit").val(),
                $(".p-8-unit").val(),
                $(".p-9-unit").val(),
                $(".p-10-unit").val(),
            ],

            price: [
                $(".p-1-price").val(),
                $(".p-2-price").val(),
                $(".p-3-price").val(),
                $(".p-4-price").val(),
                $(".p-5-price").val(),
                $(".p-6-price").val(),
                $(".p-7-price").val(),
                $(".p-8-price").val(),
                $(".p-9-price").val(),
                $(".p-10-price").val(),
            ],

            total: [
                $(".p-1-total").val(),
                $(".p-2-total").val(),
                $(".p-3-total").val(),
                $(".p-4-total").val(),
                $(".p-5-total").val(),
                $(".p-6-total").val(),
                $(".p-7-total").val(),
                $(".p-8-total").val(),
                $(".p-9-total").val(),
                $(".p-10-total").val(),
            ],
        };

        $.ajax({
            type: "POST",
            url: route("updateProposalProduct"),
            data: data,
            dataType: "json",
            success(response) {
                getProduct();
                alert(response.message);
                modal.modal("hide");
            },
            error(response) {
                $("#errorProduct").html(`
            <ul class="alert alert-danger alert-dismissible">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                ${$.map(
                    response.responseJSON.errors,
                    (error) => `<li>${error}</li>`
                ).join("")}
            </ul>`);
            },
            complete() {
                btnUpdateProduct.prop("disabled", false);
            },
        });
    });

    $(document).on("click", ".deleteProductBtn", function (e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                type: "delete",
                url: route("proposal.deleteProduct"),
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

    // Get Products List
    function getProduct() {
        $.ajax({
            url: route("proposal.fetchProduct"),
            type: "GET",
            success: function (res) {
                $("#foreign_exportProduct").empty();
                $("#foreign_exportProduct1").empty();
                $("#local_exportProduct").empty();
                $("#local_exportProduct1").empty();
                var i = 1; // Product Foreign
                var j = 1; // Product Local
                $.each(res.products, function (key, val) {
                    var code = val.hscode ? val.hscode.code : "-";
                    var no;
                    if (val.product_type == "product_foreign") {
                        no = i++;
                    } else if (val.product_type == "product_local") {
                        no = j++;
                    }
                    var row = `<tr>
                            <td>${no}</td>
                            ${
                                canEdit
                                    ? `<td>
                            <button class="btn btn-warning btn-sm editProductBtn" type="button" value="${val.id}" ><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm deleteProductBtn" type="button" value="${val.id}" ><i class="far fa-trash-alt"></i></button>
                        </td>`
                                    : ""
                            }`;
                    console.log(val.type);
                    if (val.type == "0") {
                        row += `<td><span class="mm">မူလ</span><span class="en">As Per Proposal</span></td>`;
                    } else if (val.type == "1") {
                        row += `<td><span class="mm">ထပ်တိုး</span><span class="en">Another Extension</span></td>`;
                    } else {
                        row += `<td>-</td>`;
                    }
                    row += `<td>${val.Description}<br>${code}</td>
                                    <td>${val.Brand}</td>`;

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
                    if (
                        val.product_type == "product_foreign" &&
                        val.type == "0"
                    ) {
                        $("#foreign_exportProduct").append(row);
                    } else if (
                        val.product_type == "product_local" &&
                        val.type == "0"
                    ) {
                        $("#local_exportProduct").append(row);
                    } else if (
                        val.product_type == "product_foreign" &&
                        val.type == "1"
                    ) {
                        $("#foreign_exportProduct1").append(row);
                    } else if (
                        val.product_type == "product_local" &&
                        val.type == "1"
                    ) {
                        $("#local_exportProduct1").append(row);
                    }
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});

let renderProductsFn;
$(function () {
    const modal = ActualProposalProductModal;
    const $modal = $(ActualProposalProductModal);
    const $err = $modal.find("#errorProduct");
    const form = modal.querySelector("form");
    const $form = $(form);
    const tbody = actual_local_exportProduct;

    modal.addEventListener("hidden.bs.modal", () => form.reset());

    $form.find(".update").click(function () {
        form.reportValidity();
        if (!form.checkValidity()) return;
        update($form.serialize(), this);
    });

    $form.find(".save").click(function () {
        form.reportValidity();
        if (!form.checkValidity()) return;
        save($form.serialize(), this);
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    function save(data, ele) {
        ele.disabled = true;
        $.ajax({
            method: "POST",
            data,
            url: route("actual_products.create"),
            success(res) {
                $modal.modal("hide");
                alert("Product Created Successfully!");
                renderProductsFn();
            },
            error(res) {
                $err.html(
                    `<ul class="alert alert-danger">${Object.entries(
                        res.responseJSON.errors
                    )
                        .map(([k, v]) => `<li>${k} : ${v.join(" ")}</li>`)
                        .join(
                            ""
                        )}<span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">&times;</span></ul>`
                );
            },
            complete() {
                ele.disabled = false;
            },
        });
    }

    function update(data, ele) {
        ele.disabled = true;
        $.ajax({
            method: "PUT",
            data,
            url: route("actual_products.update", { id: ele.value }),
            success(res) {
                $modal.modal("hide");
                alert("Product Updated Successfully!");
                renderProductsFn();
            },
            error(res) {
                $err.html(
                    `<ul class="alert alert-danger">${Object.entries(
                        res.responseJSON.errors
                    )
                        .map(([k, v]) => `<li>${k} : ${v.join(" ")}</li>`)
                        .join(
                            ""
                        )}<span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">&times;</span></ul>`
                );
            },
            complete() {
                ele.disabled = false;
            },
        });
    }

    $(addActualLocalProduct).click((e) => {
        renderProductsFn = render;
        text(modal, {
            ".p_title.mm": "ပြည်တွင်းထုတ်ကုန်ပစ္စည်းအသစ်ထည့်မည်",
            ".p_title.en": "Add new local product",
            ".p_label.mm": "ပြည်တွင်းထုတ်ကုန်ပစ္စည်းအမည်",
            ".p_label.en": "Local Product Name",
        });

        refill(form, e.currentTarget.dataset);

        $modal.find(".save").show().prop("disabled", false);
        $modal.find(".update").hide().prop("disabled", true);
    });

    $(tbody).on("click", ".edit", (e) => {
        renderProductsFn = render;
        const id = e.currentTarget.value;
        refill(
            form,
            data.find((v) => v.id == id)
        );

        text(modal, {
            ".p_title.mm": "ပြည်တွင်းထုတ်ကုန်ပစ္စည်းကိုပြင်ဆင်မည်",
            ".p_title.en": "Update local product",
            ".p_label.mm": "ပြည်တွင်းထုတ်ကုန်ပစ္စည်းအမည်",
            ".p_label.en": "Local Product Name",
        });

        $modal.find(".update").show().val(id).prop("disabled", false);
        $modal.find(".save").hide().prop("disabled", true);
        $modal.modal("show");
    });
    $(tbody).on("click", ".delete", (e) => {
        renderProductsFn = render;
        if (!confirm("Are you sure you want to delete")) return;
        $.ajax({
            method: "DELETE",
            url: route("actual_products.delete", { id: e.currentTarget.value }),
            success() {
                renderProductsFn();
            },
        });
    });

    let data;
    render();
    async function render() {
        data = await renderProducts("local", tbody);
    }
});

$(function () {
    const modal = ActualProposalProductModal;
    const $modal = $(ActualProposalProductModal);
    const form = modal.querySelector("form");
    const tbody = actual_foreign_exportProduct;

    $(addActualForeignProduct).click((e) => {
        renderProductsFn = render;

        text(modal, {
            ".p_title.mm": "ပြည်ပထုတ်ကုန်ပစ္စည်းအသစ်ထည့်မည်",
            ".p_title.en": "Add new foreign product",
            ".p_label.mm": "ပြည်ပထုတ်ကုန်ပစ္စည်းအမည်",
            ".p_label.en": "Foreign Product Name",
        });

        refill(form, e.currentTarget.dataset);

        $modal.find(".save").show().prop("disabled", false);
        $modal.find(".update").hide().prop("disabled", true);
    });

    $(tbody).on("click", ".edit", (e) => {
        renderProductsFn = render;

        const id = e.currentTarget.value;
        refill(
            form,
            data.find((v) => v.id == id)
        );

        text(modal, {
            ".p_title.mm": "ပြည်ပထုတ်ကုန်ပစ္စည်းကိုပြင်ဆင်မည်",
            ".p_title.en": "Update foreign product",
            ".p_label.mm": "ပြည်ပထုတ်ကုန်ပစ္စည်းအမည်",
            ".p_label.en": "Foreign Product Name",
        });

        $modal.find(".update").show().val(id).prop("disabled", false);
        $modal.find(".save").hide().prop("disabled", true);
        $modal.modal("show");
    });
    $(tbody).on("click", ".delete", (e) => {
        renderProductsFn = render;
        if (!confirm("Are you sure you want to delete")) return;
        $.ajax({
            method: "DELETE",
            url: route("actual_products.delete", { id: e.currentTarget.value }),
            success: render,
        });
    });

    let data;
    render();
    async function render() {
        data = await renderProducts("foreign", tbody);
    }
});

async function renderProducts(export_type, tbody) {
    const data = await (
        await fetch(
            route("actual_products.all", {
                _query: { export_type },
            })
        )
    ).json();

    const html = data
        .map(
            (item, index) => `
    <tr>
        <td>${index + 1}</td>
        ${
            canEdit
                ? `<td>
        <button value="${item.id}" class="btn btn-warning btn-sm edit" type="button">
            <i class="fas fa-edit"></i>
        </button>
        <button value="${item.id}" class="btn btn-danger btn-sm delete" type="button">
            <i class="far fa-trash-alt"></i>
        </button>
    </td>`
                : ""
        }
        <td>${item.desc} / ${item.hs_code?.code ?? '-'}</td>
        <td>${item.brand}</td>
        <td>${item.unit}</td>
        <td>${item.qty}</td>
        <td>${item.total}</td>
        <td>${item.currency.type}</td>
    </tr>
    `
        )
        .join("");
    tbody.innerHTML = html;
    return data;
}

function cached(input) {
    input.hasOwnProperty("_value") && (input.value = input._value);
    delete input._value;
}

function refill(form, data) {
    for (const [k, v] of Object.entries(data)) {
        for (const input of $(form[Array.isArray(v) ? k + "[]" : k])) {
            input._value = v;
            switch (input.type) {
                case "radio":
                case "checkbox":
                    input.checked = input.value == v;
                    break;
                default:
                    $(input).val(v);
            }
        }
    }
}

function text(root, kv) {
    Object.entries(kv).forEach(([k, v]) => {
        root.querySelector(k).innerText = v;
    });
}
