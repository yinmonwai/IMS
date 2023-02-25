$(document).ready(function () {
    const form = RawModal;
    const modal = $("#RawModal");
    const btnSave = modal.find(".btnSave");
    const countries = form["countries_id[]"];
    const countrySelect = modal.find("#importCtryContainer").hide();

    $("#rawTable1").click(function () {
        modal.find(".modal-title-raw").text("Add New Raw Information");
        form.table_id.value = 1;
        countrySelect.show();
        btnSave.text("Save");
    });
    $("#rawTable2").click(function () {
        modal.find(".modal-title-raw").text("Add New Raw Information");
        form.table_id.value = 2;
        btnSave.text("Save");
    });

    modal.on("hidden.bs.modal", () => {
        form.reset();
        modal.find("select").trigger("change");
        modal.find("#errorRaw").empty();
        $(".first_hsCode_id").prop("disabled", true);
        $(".qtyAlert").addClass("d-none");

        btnSave.text("Save");
        $(qty_amends_header).hide();
        $(".qty_amend").remove();
        countrySelect.hide();
    });

    modal.on("show.bs.modal", function () {
        $(qty_amends_header).hide();
    });

    $(form.currency_id).change(function (e) {
        const input = form.ExchangeRate;
        input.disabled = this.value == 1;
        cached(input);
    });

    $(form).on("input", ".qty_amend", calcTotal);
    $([form.currency_id, form.UnitPrice, form.Qty, form.ExchangeRate]).on(
        "input",
        calcTotal
    );

    function calcTotal() {
        const currency_id = form.currency_id.value;

        const UnitPrice = form.UnitPrice.valueAsNumber;
        const Qty = form.Qty.valueAsNumber;
        const ExchangeRate = form.ExchangeRate.valueAsNumber;

        const total =
            [...modal.find(".qty_amend")].reduce(
                (p, c) =>
                    p +
                    $(c).find(".amend_qty").first().val() *
                        $(c).find(".step").first().val(),
                Qty
            ) *
            (UnitPrice / (currency_id == 2 ? ExchangeRate : 1));

        form.TotalPrice.value = isNaN(total) ? "" : total.toFixed(4);
    }

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    btnSave.click(async function (e) {
        e.preventDefault();
        btnSave.prop("disabled", true);

        const res = await $.post(
            route("raw.store"),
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
            $("#errorRaw").html(value);
        } else if (res.success) {
            $("#errorRaw").html("");
            alert(res.message);
            getRaw();
            modal.modal("hide");
        } else {
            alert(res);
        }
    });

    $(document).on("click", ".raw .edit", async function () {
        modal.find(".modal-title-raw").text("Update Raw Information");
        btnSave.text("Update");
        countrySelect.toggle("foreign" in this.dataset);

        const item = await $.get(route("raw.show", { id: this.value }));
        refill(form, item);
        $(qty_amends).append(item.qty_amends.map(getQtyAmendTemplate));
        $(qty_amends_header).toggle(!!item.qty_amends.length);
        modal.find("select, input").trigger("change");
        countries.loadOptions();
        modal.modal("show");
    });

    $(document).on("click", ".raw .delete", function (e) {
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
                url: route("raw.destroy", { id: $(this).val() }),
            })
                .done(function (response) {
                    console.log("Deleted");
                    getRaw();
                    modal.modal("hide");
                })
                .fail(function (response) {
                    console.log(response);
                });
        }
    });

    const ids = ["#myRawTable1", "#myRawTable2"];
    const tables = new Map(ids.map((id) => [id, makeMachineDataTable(id)]));

    getRaw();

    async function getRaw() {
        let total = 0;
        const items = await $.get(route("raw.index"));
        tables.forEach((v) => v.clear().draw());
        const idx = {};
        const getIndex = (k) => (idx[k] = (idx[k] ?? 0) + 1);

        $.each(items, function (key, val) {
            if (val.apply_times) {
                val.qty_amends_keyed[val.apply_times] = { qty: val.Qty };
                val.Qty = "-";
            }
            const id = val.itemType_id == 1 ? "#myRawTable1" : "#myRawTable2";
            var datatable = tables.get(id);

            const type =
                val.IsTaxExempted == 1
                    ? "<span class='mm'>အခွန်ကင်းလွတ်</span><span class='en'>Tax incentive</span>"
                    : "<span class='mm'>အခွန်ပေးဆောင်</span><span class='en'>Tax</span>";
            const countries =
                val.countries
                    .map(
                        (v) =>
                            `<span class="badge bg-primary badge-sm">${v.CountryName}</span>`
                    )
                    .join("") || "-";

            datatable.row.add(
                $(`\
<tr>
<td>${getIndex(id)}</td>
<td>${val.Description}<br>${val.hs_code?.code}</td>
<td>${getApplyTimes(val)}</td>
<td>${val.Unit}</td>
<td>${val.Qty}</td>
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
            total += val.TotalPrice;
        });

        tables.forEach((v) => v.draw());
        rawTotal.innerText = total;
    }
});
$(() => {
    $(document).on("reset", function () {
        $(this).find("[type=hidden]").val("");
    });
});
