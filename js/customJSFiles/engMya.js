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
      document.getElementById("myanmar").style.opacity = "0.5";
      document.getElementById("english").style.opacity = "1";
      break;

    case "mm":
      $(".mm").show();
      $(".eng").hide();
      document.getElementById("myanmar").style.opacity = "1"
      document.getElementById("english").style.opacity = "0.5";
      break;
  }
}
/**
 * Function to listent language change btn click
 */


function listentLanguageChange() {
  var mm = document.getElementById("myanmar");
  var eng = document.getElementById("english");
  console.log("eng",eng)
  if (mm && eng) {
    mm.addEventListener("click", function () {
      sessionStorage.setItem("language", "mm");
      changeLanguage("mm");
    });
    eng.addEventListener("click", function () {
      sessionStorage.setItem("language", "eng");
      changeLanguage("eng");
    });
    
  }

} // Load langauge when document is loaded

document.onreadystatechange = function () {
  if (document.readyState === "complete") {
    var data = sessionStorage.getItem("language");
    changeLanguage(data !== null && data !== void 0 ? data : "eng");
    
    listentLanguageChange();
  }
};


// window.onload = function () {
//   document.getElementById("myanmar").click();
//   document.getElementById("myanmar").style.fontWeight = "bold";
//   document.getElementById("english").style.fontWeight = "normal";
// };









/******/ })()
;