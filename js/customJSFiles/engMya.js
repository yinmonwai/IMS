function change(lang = sessionStorage.lang ?? "mm") {
    sessionStorage.lang = document.documentElement.lang = lang;
    document
        .querySelectorAll(`[data-lang_${lang}]`)
        .forEach((e) => (e.textContent = e.dataset[`lang_${lang}`]));
}

addEventListener("DOMContentLoaded", () => change());
addEventListener("click", (e) => {
    change(e.target.closest("[data-language-change]")?.dataset.languageChange);
});

change();