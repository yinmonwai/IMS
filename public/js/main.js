function makeMachineDataTable(id, opts = {}) {
    return $(id).DataTable({
        scrollX: true,
        fixedColumns: { left: 1, right: 1 },
        ...opts,
    });
}

$(() => {
    $(document).on("reset", (e) => {
        $(e.target).find("[type=hidden]").val("");
        setTimeout(() =>
            $(e.target).find(".select2-hidden-accessible").trigger("change")
        );
    });
});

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

// machine/raw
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

// setup beforeunload if there was any input event outside of modals
$(document).on("input", (e) => {
    if (e.target.closest(".modal")) return;
    onbeforeunload = () => false;
});
// bypass beforeunload for a specific class
$(document).on("click", ".bypass-unload", () => (onbeforeunload = null));
