$(document).ready(function () {
    const form = MachineModal;
    const modal = $("#MachineModal");
    const btnSave = modal.find(".btnSave");
    const countries = form["countries_id[]"];
    const countrySelect = modal.find("#importCtryContainer").hide();

    modal.on("hidden.bs.modal", () => {
        form.reset();
        modal.find("select").trigger("change");
        modal.find("#errorMachine").empty();
        $(form.proposalHsCode_id).trigger("change");
        $(".qtyAlert").addClass("d-none");

        btnSave.text("Save");
        modal.find(".qty_amends_header").hide();
        modal.find(".qty_amend").remove();
        countrySelect.hide();
    });
    $(form.currency_id).on("input", function (e) {
        console.log("currency is", this.value);
        const input = form.ExchangeRate;
        cached(input);
        if ((input.disabled = this.value == 1)) {
            input._value = input.value;
            input.value = "";
        }
    });

    $(form).on("input", ".qty_amend", () => calcTotal(form, modal));
    $([form.currency_id, form.UnitPrice, form.Qty, form.ExchangeRate]).on(
        "input",
        () => calcTotal(form, modal)
    );

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // pass data to controller by click btn add (1- machine with taxexempted/ 2- machine with tax, etc)
    $("#table1").click(function () {
        // foreign purchase (tax exempt)
        modal.find(".modal-title-machine").text("Add New Machine Information");
        countrySelect.show(); // foreign purchase show country
        form.table_id.value = 1;
    });

    $("#table2").click(function () {
        // foreign purchase (tax)
        modal.find(".modal-title-machine").text("Add New Machine Information");
        countrySelect.show(); // foreign purchase show country
        form.table_id.value = 2;
    });

    $("#table3").click(function () {
        // local purchase
        modal.find(".modal-title-machine").text("Add New Machine Information");
        form.table_id.value = 3;
    });

    // insert machine to db
    btnSave.click(async function (e) {
        e.preventDefault();
        btnSave.prop("disabled", true);

        const res = await $.post(
            route("machine.store"),
            modal.serializeArray().concat(
                ["TotalPrice", "ExchangeRate"].map((name) => ({
                    name,
                    value: form[name].value,
                }))
            )
        );
        btnSave.prop("disabled", false);

        if (res.status == 400) {
            let value = '<ul class="alert alert-danger alert-dismissible">';
            $.each(
                res.errors,
                (key, error) => (value += "<li>" + error + "</li>")
            );
            value +=
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" ></button></ul>';
            $("#errorMachine").html(value);
        } else if (res.success) {
            $("#errorMachine").html("");
            alert(res.message);
            getMachine();
            modal.modal("hide");
        } else {
            alert(res);
        }
    });

    $(document).on("click", ".machine .edit", async function () {
        modal.find(".modal-title-machine").text("Update Machine Information");
        btnSave.text("Update");
        countrySelect.toggle("foreign" in this.dataset);

        const machine = await $.get(route("machine.show", { id: this.value }));
        refill(form, machine);
        modal
            .find(".qty_amends")
            .append(machine.qty_amends.map(getQtyAmendTemplate));
        modal
            .find(".qty_amends_header")
            .toggle(Boolean(machine.qty_amends.length));
        modal.find("select, input").trigger("change").trigger("input");
        countries.loadOptions();
        modal.modal("show");
    });

    $(document).on("click", ".machine .delete", function (e) {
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
                url: route("machine.destroy", { id: $(this).val() }),
            })
                .done(function (response) {
                    console.log("Deleted");
                    getMachine();
                    modal.modal("hide");
                })
                .fail(function (response) {
                    console.log(response);
                });
        }
    });
    const exemptMachine = "#exempt-machine-";
    const tax = "#tax";
    const ids = [
        ...[1, 2, 3].map((v) => tax + v),
        "#myTable3",
        ...[1, 2, 3].map((v) => exemptMachine + v),
    ];
    const tables = new Map(
        ids.map((id) => [
            id,
            makeMachineDataTable(id, {
                columnDefs,
                footerCallback,
            }),
        ])
    );
    getMachine();

    async function getMachine() {
        const machines = await $.get(route("machine.index"));
        tables.forEach((v) => v.clear().draw());
        let exemptedTotal = 0,
            importedExemptTotal = 0;
        const idx = {};
        const getIndex = (k) => (idx[k] = (idx[k] ?? 0) + 1);

        $.each(machines, function (key, val) {
            if (val.apply_times) {
                val.qty_amends_keyed[val.apply_times] = { qty: val.Qty };
                val.Qty = "-";
            }
            let exempted;
            let tax;
            const id =
                val.itemType_id == 1
                    ? val.IsTaxExempted == 1
                        ? (exempted = "#exempt-machine-" + val.machineType_id)
                        : (tax = "#tax" + val.machineType_id)
                    : "#myTable3";
            var datatable = tables.get(id);

            const type = `<span class="en">${val.machine_type.name}</span><span class="mm">${val.machine_type.name_mm}</span>`;
            const countries =
                val.countries.map((v) => v.CountryName).join(", ") || "-";

            datatable.row.add(
                $(`\
<tr>
<td>${getIndex(id)}</td>
<td>${val.Description}<br>${val.hs_code?.code}</td>
<td>${getApplyTimes(val)}</td>
<td>${val.Unit}</td>
<td>${val.Qty}</td>
<td>${val.remark ?? '-'}</td>
${Array.from(
    { length: 10 },
    (_, i) => `<td>${val.qty_amends_keyed[i + 1]?.qty ?? ""}</td>`
)}
<td>${val.UnitPrice} $</td>
<td>${val.TotalPrice} $</td>
<td>${countries}</td>
<td>${type}</td>
<td>${val.ImportQty}</td>
<td>${val.ImportAmount} $</td>
${getActions(val)}
</tr>`)
            );
            if (exempted) {
                exemptedTotal += val.TotalPrice;
                importedExemptTotal += val.ImportAmount;
            }
        });

        tables.forEach((v) => v.draw());
        exemptMachineTotal.innerText = exemptedTotal;
        importedExemptMachineTotal.innerText = importedExemptTotal;
        const exceed = importedExemptTotal > exemptedTotal;
        $(".imported-machine-total").toggleClass("bg-danger", exceed);
        $(".imported-machine-alert").toggleClass("d-none", !exceed);
    }
});

const columnDefs = [
    {
        orderable: false,
        targets: Array.from({ length: 10 }, (_, i) => 5 + i).concat(-1),
    },
];

function footerCallback(row, data) {
    if (!data.length) {
        $(row).hide();
        return;
    }
    $(row).show();
    $(this.DataTable().column(17).footer()).html(
        data.reduce((p, c) => p + (parseInt(c[17]) || 0), 0) + " $"
    );
}

function getApplyTimes(val) {
    return apply_times[val.apply_times];
    // return `<span class="mm">${v.mm}</span><span class="en">${v.en}</span>`;
}

function getActions(val) {
    return freezed
        ? `<td class="d-none"></td>`
        : `<td class="bg-light px-0">
                <button class="btn btn-warning btn-sm me-1 edit" type="button" value="${
                    val.id
                }" data-${
              item_types[val.itemType_id]
          }><i class="fas fa-edit"></i></button>
                <button class="btn btn-danger btn-sm delete" type="button" value="${
                    val.id
                }"><i class="far fa-trash-alt"></i></button>
            </td>`;
}

$(() => {
    const getCount = (v) => $(v).find("#qty_amends .qty_amend").length;
    $(".qty_amends_header").hide();

    $(document).on("click", ".add_qty_amend", function () {
        const modal = $(this).closest(".modal");
        modal.find(".qty_amends_header").show();
        modal
            .find(".qty_amends")
            .append($(getQtyAmendTemplate({ id: getCount(this) })));
        modal.find(".qty_amend").trigger("input");
    });

    $(document).on("click", ".delete_qty_amend", function () {
        if (!confirm("Are you sure you want to delete this?")) return;
        const amend = this.closest(".qty_amend");
        const modal = amend.closest(".modal");
        amend.remove();
        $(modal).find("input, select").trigger("input");
        getCount(modal) || $(modal).find(".qty_amends_header").hide();
    });
});

const item_types = { 1: "foreign", 2: "local" };

$(() => {
    $("[name=proposalHsCode_id]").change(async function (e) {
        var hsCode_id = this.value;
        const next = this.closest("form").firstHsCode_id;
        $(next).prop("disabled", true).html("<option value>Select</option>");
        if (!hsCode_id || !next) return;

        next.disabled = false;
        const items = await $.get(route("get_firstHscode"), {
            code_id: hsCode_id,
        });
        next.innerHTML += items
            .map((v) => {
                const text = v.code + "|" + v.name;
                return `<option value="${v.id}">${text}</option>`;
            })
            .join("");
        cached(next);
        next.selectedIndex == -1 && (next.selectedIndex = 0);
    });
});

function calcTotal(form, modal) {
    const currency_id = form.currency_id.value;
    const amends = modal.find(".qty_amend");

    const price = form.UnitPrice.valueAsNumber;
    const qty = form.Qty.valueAsNumber;
    const rate = currency_id == 2 ? form.ExchangeRate.valueAsNumber : 1;

    const last_amended_price = amends.last().find(".amend_price").val();
    const amended_qty = [...amends].reduce(
        (p, c) =>
            p +
            $(c).find(".amend_qty").first().val() *
                $(c).find(".step").first().val(),
        qty
    );
    const amended_total = amended_qty * (last_amended_price / rate);

    const total = qty * (price / rate);
    form.TotalPrice.value = isNaN(total) ? "" : total.toFixed(4);
}
