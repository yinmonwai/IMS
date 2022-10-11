/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!********************************!*\
  !*** ./resources/js/engMya.js ***!
  \********************************/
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
  var mm = document.querySelector("[data-language-change='mm']");
  var eng = document.querySelector("[data-language-change='eng']");

  if (mm && eng) {
    mm.addEventListener("click", function () {
      sessionStorage.setItem("language", "mm");
      document.getElementById("myanmar").style.fontWeight = "bold";
      document.getElementById("english").style.fontWeight = "normal";
      changeLanguage("mm");
    });
    eng.addEventListener("click", function () {
      sessionStorage.setItem("language", "eng");
      document.getElementById("myanmar").style.fontWeight = "normal";
      document.getElementById("english").style.fontWeight = "bold";
      changeLanguage("eng");
    });


    
  
  }

} // Load langauge when document is loaded


// window.onload = function () {
//   document.getElementById("myanmar").click();
//   document.getElementById("myanmar").style.fontWeight = "bold";
//   document.getElementById("english").style.fontWeight = "normal";
// };








document.onreadystatechange = function () {
  if (document.readyState === "complete") {
    var data = sessionStorage.getItem("language");
    changeLanguage(data !== null && data !== void 0 ? data : "eng");
    listentLanguageChange();
  }
};
/******/ })()
;