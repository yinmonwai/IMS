$(document).ready(function () {
    var y = document.getElementById("newStartDate_Y").value;
    var m = document.getElementById("newStartDate_M").value;
    var d = document.getElementById("newStartDate_D").value;
    var d = d.replace(/^0+/, "");
    document.getElementById("newStart").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " " +
        uniConvert(d) +
        " ရက်နေ့";
    document.getElementById("newStart1").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " " +
        uniConvert(d) +
        " ရက်နေ့";
    document.getElementById("newStart2").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " " +
        uniConvert(d) +
        " ရက်နေ့";

    var y = document.getElementById("newEndDate_Y").value;
    var m = document.getElementById("newEndDate_M").value;
    var d = document.getElementById("newEndDate_D").value;
    var d = d.replace(/^0+/, "");
    document.getElementById("newEnd").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " " +
        uniConvert(d) +
        " ရက်နေ့";
    document.getElementById("newEnd1").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " " +
        uniConvert(d) +
        " ရက်နေ့";
    document.getElementById("newEnd2").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " " +
        uniConvert(d) +
        " ရက်နေ့";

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
});
