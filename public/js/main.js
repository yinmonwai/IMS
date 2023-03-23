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
        setTimeout(() => $(e.target).find(".select2-hidden-accessible").trigger('change'))
    });
});
