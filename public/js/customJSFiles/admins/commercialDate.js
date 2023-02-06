$(document).ready(function () {
    var year = document.getElementById("commercialDate_Y").value;
    var month = document.getElementById("commercialDate_M").value;
    var day = document.getElementById("commercialDate_D").value;
    var day = day.replace(/^0+/, "");

    document.getElementById("CommercialDate").innerHTML =
        uniConvert(year) +
        " ခုနှစ်၊ " +
        MonthNameMM(month) +
        " " +
        uniConvert(day) +
        " ရက်နေ့";
    document.getElementById("CommercialDate1").innerHTML =
        uniConvert(year) +
        " ခုနှစ်၊ " +
        MonthNameMM(month) +
        " " +
        uniConvert(day) +
        " ရက်နေ့";
});

function MonthNameMM(n) {
    switch (n) {
        case "01":
            return "ဇန်နဝါရီလ";
            break;
        case "02":
            return "ဖေဖော်ဝါရီလ";
            break;
        case "03":
            return "မတ်လ";
            break;
        case "04":
            return "ဧပရယ်လ";
            break;
        case "05":
            return "မေလ";
            break;
        case "06":
            return "ဇွန်လ";
            break;
        case "07":
            return "ဇူလိုင်လ";
            break;
        case "08":
            return "ဩဂုတ်လ";
            break;
        case "09":
            return "စက်တင်ဘာလ";
            break;
        case "10":
            return "အောက်တိုဘာလ";
            break;
        case "11":
            return "နိုဝင်ဘာလ";
            break;
        case "12":
            return "ဒီဇင်ဘာလ";
            break;
    }
}
