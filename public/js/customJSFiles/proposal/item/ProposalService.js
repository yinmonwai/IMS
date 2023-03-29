$(document).ready(function () {
    var modal = $("#ProposalServiceModal");
    var btnSaveService = $(".btnSaveService");
    var btnUpdateService = $(".btnUpdateService");

    getService();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // Auto Calculate Total Price
    for (let i = 1; i <= 10; i++) {
        $(`.s-${i}-qty, .s-${i}-price`).on("input", function () {
            var qty = parseFloat($(`.s-${i}-qty`).val());
            var price = parseFloat($(`.s-${i}-price`).val());
            $(`.s-${i}-total`).val((qty * price ? qty * price : 0).toFixed(4));
        });
    }

    $("#addForeignService").click(function () {
        foreign_serviceForm.reset();
        var service_currency_inputs =
            document.querySelectorAll("#service_currency");
        for (let i = 0; i < service_currency_inputs.length; i++) {
            service_currency_inputs[i].value = "USD";
        }
        $("#errorService").empty();
        $("#errorService").removeClass("alert alert-danger");
        $("#serviceinfoselect").val("").trigger("change");
        $('.Remark').val("");
        modal.find("#s_title_mm").text("ပြည်ပဝန်ဆောင်မှုအသစ်ထည့်မည်");
        modal.find("#s_title_eng").text("Add new foreign service");
        modal.find("#s_label_mm").text("ပြည်ပဝန်ဆောင်မှုအမျိုးအမည်");
        modal.find("#s_label_eng").text("Foreign Service Name");

        modal.find("#service_type").val("service_foreign");
        modal.find("#service_currency_id").val(1);

        btnSaveService.show();
        btnUpdateService.hide();
    });

    $("#addLocalService").click(function () {
        foreign_serviceForm.reset();
        var service_currency_inputs =
            document.querySelectorAll("#service_currency");
        for (let i = 0; i < service_currency_inputs.length; i++) {
            service_currency_inputs[i].value = "MMK";
        }
        $("#errorService").empty();
        $("#errorService").removeClass("alert alert-danger");
        $("#serviceinfoselect").val("").trigger("change");
        $(".Remark").val("");
        modal.find("#s_title_mm").text("ပြည်တွင်းဝန်ဆောင်မှုအသစ်ထည့်မည်");
        modal.find("#s_title_eng").text("Add new local service");
        modal.find("#s_label_mm").text("ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအမည်");
        modal.find("#s_label_eng").text("Local Service Name");

        modal.find("#service_type").val("service_local");
        modal.find("#service_currency_id").val(2);

        btnSaveService.show();
        btnUpdateService.hide();
    });

    // Insert Foreign Product Into DB
    btnSaveService.click(function (e) {
        $(".btnSaveService").attr("disabled", true);
        e.preventDefault();
        var data = {
            Description: $(".Service_Description").val(),
            type: $('#serviceinfoselect').val(),
            proposalHsCode_id: $(".service_proposalHsCode_id").val(),
            expected_income: $('.expected_income1').val(),
            Remark: $(".Remark").val(),

            qty: [
                $(".s-1-qty").val(),
                $(".s-2-qty").val(),
                $(".s-3-qty").val(),
                $(".s-4-qty").val(),
                $(".s-5-qty").val(),
                $(".s-6-qty").val(),
                $(".s-7-qty").val(),
                $(".s-8-qty").val(),
                $(".s-9-qty").val(),
                $(".s-10-qty").val(),
            ],

            unit: [
                $(".s-1-unit").val(),
                $(".s-2-unit").val(),
                $(".s-3-unit").val(),
                $(".s-4-unit").val(),
                $(".s-5-unit").val(),
                $(".s-6-unit").val(),
                $(".s-7-unit").val(),
                $(".s-8-unit").val(),
                $(".s-9-unit").val(),
                $(".s-10-unit").val(),
            ],

            price: [
                $(".s-1-price").val(),
                $(".s-2-price").val(),
                $(".s-3-price").val(),
                $(".s-4-price").val(),
                $(".s-5-price").val(),
                $(".s-6-price").val(),
                $(".s-7-price").val(),
                $(".s-8-price").val(),
                $(".s-9-price").val(),
                $(".s-10-price").val(),
            ],

            total: [
                $(".s-1-total").val(),
                $(".s-2-total").val(),
                $(".s-3-total").val(),
                $(".s-4-total").val(),
                $(".s-5-total").val(),
                $(".s-6-total").val(),
                $(".s-7-total").val(),
                $(".s-8-total").val(),
                $(".s-9-total").val(),
                $(".s-10-total").val(),
            ],

            currency: $("#service_currency_id").val(),
            product_type: $("#service_type").val(),
        };

        $.ajax({
            type: "post",
            url: route('proposal.addProduct'),
            data: data,
            dataType: "json",
            success: function (response) {
                getService();
                alert(response.message);
                modal.modal("hide");
            },
            complete() {
                $(".btnSaveService").attr("disabled", null);
            },
            error: function (res) {
                const ul = $("#errorService").html('<ul class="alert alert-danger alert-dismissible"><button type="button" class="btn-close" data-bs-dismiss="alert"/></ul>').find('ul');
                $.each(res.responseJSON.errors, function (key, error) {
                        ul.append("<li>" + error + "</li>");
                });
            },
        });
    });

    $(document).on("click", ".editServiceBtn", function () {
        btnUpdateService.attr("disabled", null);

        $("#errorService").empty();
        $("#errorService").removeClass("alert alert-danger");

        btnSaveService.hide();
        btnUpdateService.show();
        modal.find("#s_title_mm").text("ဝန်ဆောင်မှု အချက်အလက်ကိုပြင်ဆင်မည်");
        modal.find("#s_title_eng").text("Update service info");
        modal.find("#s_label_mm").text("ဝန်ဆောင်မှု အမျိုးအစားအမည်");
        modal.find("#s_label_eng").text("Service Name");
        modal.modal("show");

        $.ajax({
            url: route('editProposalProduct'),
            data: { id: $(this).val() },
            success: function (res) {
                var currency = res.yearly_products[0].currency_id;
                if (currency == 1) {
                    var service_currency_inputs =
                        document.querySelectorAll("#service_currency");
                    for (let i = 0; i < service_currency_inputs.length; i++) {
                        service_currency_inputs[i].value = "USD";
                    }
                } else if (currency == 2) {
                    var service_currency_inputs =
                        document.querySelectorAll("#service_currency");
                    for (let i = 0; i < service_currency_inputs.length; i++) {
                        service_currency_inputs[i].value = "MMK";
                    }
                }
                $(".modal-body #product_id").val(res.product.id);
                $(".Service_Description").val(res.product.Description);
                $('.expected_income1').val(res.product.expected_income);
                $("#serviceinfoselect").val(res.product.type);
                $(".Remark").val(res.product.Remark);
                // Remove selected value
                for (let child of document.querySelector(".service_proposalHsCode_id")
                    .children) {
                    child.removeAttribute("selected");
                }
                // Set selected value
                $(".service_proposalHsCode_id > option").each(function () {
                    if (this.value == res.product.proposalHsCode_id) {
                        document
                            .getElementById(`Scode${this.value}`)
                            .setAttribute("selected", "");
                        console.log(
                            document.getElementById(`Scode${this.value}`)
                        );
                    }
                });
                for (let i = 1; i <= 10; i++) {
                    $(`.s-${i}-qty`).val(res.yearly_products[i - 1].quantity);
                    $(`.s-${i}-unit`).val(res.yearly_products[i - 1].unit);
                    $(`.s-${i}-price`).val(res.yearly_products[i - 1].price);
                    $(`.s-${i}-total`).val(res.yearly_products[i - 1].total);
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    });
    btnUpdateService.click(function () {
        btnUpdateService.prop("disabled", true);

        var data = {
            product_id: $("#product_id").val(),
            type: $('#serviceinfoselect').val(),
            proposalHsCode_id: $(".service_proposalHsCode_id").val(),
            expected_income: $(".expected_income1").val(),
            Description: $(".Service_Description").val(),
            Remark: $(".Remark").val(),

            qty: [
                $(".s-1-qty").val(),
                $(".s-2-qty").val(),
                $(".s-3-qty").val(),
                $(".s-4-qty").val(),
                $(".s-5-qty").val(),
                $(".s-6-qty").val(),
                $(".s-7-qty").val(),
                $(".s-8-qty").val(),
                $(".s-9-qty").val(),
                $(".s-10-qty").val(),
            ],

            unit: [
                $(".s-1-unit").val(),
                $(".s-2-unit").val(),
                $(".s-3-unit").val(),
                $(".s-4-unit").val(),
                $(".s-5-unit").val(),
                $(".s-6-unit").val(),
                $(".s-7-unit").val(),
                $(".s-8-unit").val(),
                $(".s-9-unit").val(),
                $(".s-10-unit").val(),
            ],

            price: [
                $(".s-1-price").val(),
                $(".s-2-price").val(),
                $(".s-3-price").val(),
                $(".s-4-price").val(),
                $(".s-5-price").val(),
                $(".s-6-price").val(),
                $(".s-7-price").val(),
                $(".s-8-price").val(),
                $(".s-9-price").val(),
                $(".s-10-price").val(),
            ],

            total: [
                $(".s-1-total").val(),
                $(".s-2-total").val(),
                $(".s-3-total").val(),
                $(".s-4-total").val(),
                $(".s-5-total").val(),
                $(".s-6-total").val(),
                $(".s-7-total").val(),
                $(".s-8-total").val(),
                $(".s-9-total").val(),
                $(".s-10-total").val(),
            ],
        };

        $.ajax({
            type: "POST",
            url: route('updateProposalProduct'),
            data: data,
            dataType: "json",
            success(response) {
                getService();
                alert(response.message);
                modal.modal("hide");
            },
            error(response) {
                $("#errorService").html(`
                <ul class="alert alert-danger alert-dismissible">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    ${$.map(
                        response.responseJSON.errors,
                        (error) => `<li>${error}</li>`
                    ).join('')}
                </ul>`);
            },
            complete() {
                btnUpdateService.prop("disabled", false);
            },
        });
    });

    // Delete Service
    $(document).on("click", ".deleteServiceBtn", function (e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                type: "delete",
                url: route('proposal.deleteProduct'),
                data: { id: $(this).val() },
                success: function (response) {
                    getService();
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
    function getService() {
        $.ajax({
            url: route('proposal.fetchProduct'),
            type: "GET",
            success: function (res) {
                // console.log(res)
                $("#foreign_exportService").empty();
                $("#foreign_exportService1").empty();
                $("#local_exportService").empty();
                $("#local_exportService1").empty();
                var k = 1; // Service Foreign
                var l = 1; // Service Local
                $.each(res.products, function (key, val) {
                    var no;
                    var code = val.hscode ? val.hscode.code : "-";
                    if (val.product_type == "service_foreign") {
                        no = k++;
                    } else if (val.product_type == "service_local") {
                        no = l++;
                    }

                    var row = `<tr>
                            <td>${no}</td>
                            ${
                                canEdit
                                    ? `<td>
                            <button class="btn btn-warning btn-sm editServiceBtn" type="button" value="${val.id}" ><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm deleteServiceBtn" type="button" value="${val.id}" ><i class="far fa-trash-alt"></i></button>
                        </td>`
                                    : ""
                            }`
                            if (val.type == "0") {
                                row += `<td><span class="mm">မူလ</span><span class="en">As Per Proposal</span></td>`;
                            }else if (val.type == "1") {
                                row += `<td><span class="mm">ထပ်တိုး</span><span class="en">Another Extension</span></td>`;
                            }else{
                                row += `<td>-</td>`;
                            }
                            row += `<td>${val.Description}</td>`;
                            row += `<td>${val.expected_income}</td>`;
                            row += `<td>${val.Description}<br>${code}</td>`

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

                    var Remark = val.Remark ? val.Remark : "-";
                    row +=
                        "<td>" +
                        Remark +
                        "</td>\
                            </tr>";
                    if (val.product_type == "service_foreign" && val.type == "0") {
                        $("#foreign_exportService").append(row);
                    } else if (val.product_type == "service_local" && val.type == "0") {
                        $("#local_exportService").append(row);
                    }else if (val.product_type == "service_foreign" && val.type == "1") {
                        $("#foreign_exportService1").append(row);
                    }else if (val.product_type == "service_local" && val.type == "1") {
                        $("#local_exportService1").append(row);
                    }
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});

let renderServicesFn;
$(function () {
    const modal = ActualProposalServiceModal;
    const $modal = $(ActualProposalServiceModal);
    const $err = $modal.find("#errorService");
    const form = modal.querySelector("form");
    const $form = $(form);
    const tbody = actual_local_exportService;

    modal.addEventListener("hidden.bs.modal", () => {
        form.reset();
        $err.empty();
    });

    $form.find(".update").click(function () {
        form.reportValidity() && update($form.serialize(), this);
    });

    $form.find(".save").click(function () {
        form.reportValidity() && save($form.serialize(), this);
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
            url: route("actual_services.create"),
            success(res) {
                $modal.modal("hide");
                alert('Service Created Successfully!');
                renderServicesFn();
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
            url: route("actual_services.update", { id: ele.value }),
            success(res) {
                $modal.modal("hide");
                alert('Service Updated Successfully!');
                renderServicesFn();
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

    $(addActualLocalService).click((e) => {
        renderServicesFn = render;
        text(modal, {
            ".p_title.mm": "ပြည်တွင်းဝန်ဆောင်မှုအသစ်ထည့်မည်",
            ".p_title.en": "Add new local service",
            ".p_label.mm": "ပြည်တွင်းဝန်ဆောင်မှုအမည်",
            ".p_label.en": "Local Service Name",
        });

        refill(form, e.currentTarget.dataset);

        $modal.find(".save").show().prop("disabled", false);
        $modal.find(".update").hide().prop("disabled", true);
    });

    $(tbody).on("click", ".edit", (e) => {
        renderServicesFn = render;
        const id = e.currentTarget.value;
        refill(
            form,
            data.find((v) => v.id == id)
        );

        text(modal, {
            ".p_title.mm": "ပြည်တွင်းဝန်ဆောင်မှုကိုပြင်ဆင်မည်",
            ".p_title.en": "Update local service",
            ".p_label.mm": "ပြည်တွင်းဝန်ဆောင်မှုအမည်",
            ".p_label.en": "Local Service Name",
        });

        $modal.find(".update").show().val(id).prop("disabled", false);
        $modal.find(".save").hide().prop("disabled", true);
        $modal.modal("show");
    });
    $(tbody).on("click", ".delete", (e) => {
        renderServicesFn = render;
        if (!confirm("Are you sure you want to delete")) return;
        $.ajax({
            method: "DELETE",
            url: route("actual_services.delete", { id: e.currentTarget.value }),
            success() {
                renderServicesFn();
            },
        });
    });

    let data;
    render();
    async function render() {
        data = await renderServices("local", tbody);
    }
});

$(function () {
    const modal = ActualProposalServiceModal;
    const $modal = $(ActualProposalServiceModal);
    const form = modal.querySelector("form");
    const tbody = actual_foreign_exportService;

    $(addActualForeignService).click((e) => {
        renderServicesFn = render;

        text(modal, {
            ".p_title.mm": "ပြည်ပဝန်ဆောင်မှုအသစ်ထည့်မည်",
            ".p_title.en": "Add new foreign service",
            ".p_label.mm": "ပြည်ပဝန်ဆောင်မှုအမည်",
            ".p_label.en": "Foreign Service Name",
        });

        refill(form, e.currentTarget.dataset);

        $modal.find(".save").show().prop("disabled", false);
        $modal.find(".update").hide().prop("disabled", true);
    });

    $(tbody).on("click", ".edit", (e) => {
        renderServicesFn = render;

        const id = e.currentTarget.value;
        refill(
            form,
            data.find((v) => v.id == id)
        );

        text(modal, {
            ".p_title.mm": "ပြည်ပဝန်ဆောင်မှုကိုပြင်ဆင်မည်",
            ".p_title.en": "Update foreign service",
            ".p_label.mm": "ပြည်ပဝန်ဆောင်မှုအမည်",
            ".p_label.en": "Foreign Service Name",
        });

        $modal.find(".update").show().val(id).prop("disabled", false);
        $modal.find(".save").hide().prop("disabled", true);
        $modal.modal("show");
    });
    $(tbody).on("click", ".delete", (e) => {
        renderServicesFn = render;
        if (!confirm("Are you sure you want to delete")) return;
        $.ajax({
            method: "DELETE",
            url: route("actual_services.delete", { id: e.currentTarget.value }),
            success: render,
        });
    });

    let data;
    render();
    async function render() {
        data = await renderServices("foreign", tbody);
    }
});

async function renderServices(export_type, tbody) {
    const data = await (
        await fetch(
            route("actual_services.all", {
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
        <td>${item.desc}</td>
        <td>${item.desc} / ${item.hs_code?.code ?? '-'}</td>
        <td>${item.qty}</td>
        <td>${item.unit}</td>
        <td>${item.expected_income ?? '-'}</td>
        <td>${item.total}</td>
        <td>${item.currency.type}</td>
        <td>${item.remark || '-'}</td>
    </tr>
    `
        )
        .join("");
    tbody.innerHTML = html;
    return data;
}
