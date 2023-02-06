$(document).ready(function () {
    var extendYear = document.getElementById("extendYear").value;
    var extendMonth = document.getElementById("extendMonth").value;

    var year = document.getElementById("year").value;
    var month = document.getElementById("month").value;
    var day = document.getElementById("day").value;
    var capitalStartYear = document.getElementById("capitalFrom_Y").value;
    var capitalStartMonth = document.getElementById("capitalFrom_M").value;
    capitalStartMonth = capitalStartMonth.replace(/^0+/, "");
    var capitalStartDay = document.getElementById("capitalFrom_D").value;
    capitalStartDay = capitalStartDay.replace(/^0+/, "");

    var capitalEndYear = document.getElementById("capitalTo_Y").value;
    var capitalEndMonth = document.getElementById("capitalTo_M").value;
    capitalEndMonth = capitalEndMonth.replace(/^0+/, "");
    var capitalEndDay = document.getElementById("capitalTo_D").value;
    capitalEndDay = capitalEndDay.replace(/^0+/, "");
    $(".year").text(myanmarNumToWord.convertToBurmeseNumber(year));
    $(".month").text(myanmarNumToWord.convertToBurmeseNumber(month));
    $(".day").text(myanmarNumToWord.convertToBurmeseNumber(day));

    $(".extendYear").text(myanmarNumToWord.convertToBurmeseNumber(extendYear));
    $(".extendMonth").text(
        myanmarNumToWord.convertToBurmeseNumber(extendMonth)
    );

    document.getElementById("capitalDateFrom").innerHTML =
        uniConvert(capitalStartDay) +
        "-" +
        uniConvert(capitalStartMonth) +
        "-" +
        uniConvert(capitalStartYear) +
        " ရက်နေ့";
    document.getElementById("capitalDateTo").innerHTML =
        uniConvert(capitalEndDay) +
        "-" +
        uniConvert(capitalEndMonth) +
        "-" +
        uniConvert(capitalEndYear) +
        " ရက်နေ့";
});
