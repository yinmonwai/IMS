function makeMachineDataTable(id) {
    return $(id).DataTable({
        footerCallback(row, data) {
            if (!data.length) {
                $(row).hide();
                return;
            }
            $(row).show();
            $(this.DataTable().column(16).footer()).html(
                data.reduce((p, c) => p + (parseInt(c[16]) || 0), 0) + " $"
            );
        },
        scrollX: true,
        fixedColumns: {
            left: 1,
            right: 1,
        },
        columnDefs: [
            {
                orderable: false,
                targets: Array.from({ length: 10 }, (_, i) => 5 + i).concat(-1),
            },
        ],
    });
}

$(() => {
    $(document).on("reset", (e) => {
        $(e.target).find("[type=hidden]").val("");
    });
});
