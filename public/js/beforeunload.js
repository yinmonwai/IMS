// setup beforeunload if there was any input event outside of modals or DataTable elements
$(document).on("input", (e) => {
    if (e.target.closest(".modal, .dataTables_length, .dataTables_filter")) return;
    onbeforeunload = () => false;
});
// bypass beforeunload for a specific class
$(document).on("click", ".bypass-unload", () => (onbeforeunload = null));
