// setup beforeunload if there was any input event outside of modals
$(document).on("input", (e) => {
    if (e.target.closest(".modal")) return;
    onbeforeunload = () => false;
});
// bypass beforeunload for a specific class
$(document).on("click", ".bypass-unload", () => (onbeforeunload = null));
