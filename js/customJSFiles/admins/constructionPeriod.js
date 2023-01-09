$(document).ready(function () {
    var year = document.getElementById("year").value;
    var month = document.getElementById("month").value;
    var day = document.getElementById("day").value;

    var historyYear = document.getElementById("historyYear").value;
    var historyMonth = document.getElementById("historyMonth").value;
    var historyDay = document.getElementById("historyDay").value;

    $(".year").text(myanmarNumToWord.convertToBurmeseNumber(year));
    $(".month").text(myanmarNumToWord.convertToBurmeseNumber(month));
    $(".day").text(myanmarNumToWord.convertToBurmeseNumber(day));
    $(".historyYear").text(
        myanmarNumToWord.convertToBurmeseNumber(historyYear)
    );
    $(".historyMonth").text(
        myanmarNumToWord.convertToBurmeseNumber(historyMonth)
    );
    $(".historyDay").text(myanmarNumToWord.convertToBurmeseNumber(historyDay));
    var constructStartYear = document.getElementById(
        "constructionStartDate_Y"
    ).value;
    var constructStartMonth = document.getElementById(
        "constructionStartDate_M"
    ).value;
    var constructStartDay = document.getElementById(
        "constructionStartDate_D"
    ).value;
    constructStartDay = constructStartDay.replace(/^0+/, "");

    var constructEndYear = document.getElementById(
        "constructionEndDate_Y"
    ).value;
    var constructEndMonth = document.getElementById(
        "constructionEndDate_M"
    ).value;
    var constructEndDay = document.getElementById(
        "constructionEndDate_D"
    ).value;
    constructEndDay = constructEndDay.replace(/^0+/, "");
    var StartMonth = constructStartMonth.replace(/^0+/, "");
    var EndMonth = constructEndMonth.replace(/^0+/, "");

    document.getElementById("extendDateFrom").innerHTML =
        uniConvert(constructStartDay) +
        "-" +
        uniConvert(StartMonth) +
        "-" +
        uniConvert(constructStartYear);
    document.getElementById("extendDateTo").innerHTML =
        uniConvert(constructEndDay) +
        "-" +
        uniConvert(EndMonth) +
        "-" +
        uniConvert(constructEndYear);

    document.getElementById("constructionDateFrom").innerHTML =
        uniConvert(constructStartYear) +
        " ခုနှစ်၊ " +
        MonthNameMM(constructStartMonth) +
        " " +
        uniConvert(constructStartDay) +
        " ရက်နေ့";
    document.getElementById("constructionDateTo").innerHTML =
        uniConvert(constructEndYear) +
        " ခုနှစ်၊ " +
        MonthNameMM(constructEndMonth) +
        " " +
        uniConvert(constructEndDay) +
        " ရက်နေ့";
});
