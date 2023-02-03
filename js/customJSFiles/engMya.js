function changeLang(lang = sessionStorage.lang ?? "mm") {
    sessionStorage.lang = document.documentElement.lang = lang;
    document
        .querySelectorAll(`[data-lang_${lang}]`)
        .forEach((e) => (e.textContent = e.dataset[`lang_${lang}`]));
}

addEventListener("DOMContentLoaded", () => changeLang());
addEventListener("click", (e) => {
    changeLang(e.target.closest("[data-language-change]")?.dataset.languageChange);
});

changeLang();
