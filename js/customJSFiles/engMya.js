function change(lang = sessionStorage.lang ?? "mm") {
    return (sessionStorage.lang = document.documentElement.lang = lang);
}
change();
addEventListener("click", (e) => {
    change(e.target.closest("[data-language-change]")?.dataset.languageChange);
});
