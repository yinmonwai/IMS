/**
 * Function to change language
 * @param {String} lang - 'eng' or 'mm'
 */
function changeLanguage(lang) {
    switch (lang) {
        case "eng":
            $(".mm").hide();
            $(".eng").show();
            break;

        case "mm":
            $(".mm").show();
            $(".eng").hide();
            break;
    }
}

/**
 * Function to listent language change btn click
 */
function listentLanguageChange() {
    const mm = document.querySelector("[data-language-change='mm']");
    const eng = document.querySelector("[data-language-change='eng']");

    if (mm && eng) {
        mm.addEventListener("click", () => {
            sessionStorage.setItem("language", "mm");
            changeLanguage("mm");
        });
        eng.addEventListener("click", () => {
            sessionStorage.setItem("language", "eng");
            changeLanguage("eng");
        });
    }
}
 
// Load langauge when document is loaded
document.onreadystatechange = () => {
    if (document.readyState === "complete") {
        const data = sessionStorage.getItem("language");
        changeLanguage(data ?? "eng");
        listentLanguageChange();
    }
};
