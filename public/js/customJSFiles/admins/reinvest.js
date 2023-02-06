$(document).ready(function () {
    var y = document.getElementById("fromDate_Y").value;
    var m = document.getElementById("fromDate_M").value;
    var d = document.getElementById("fromDate_D").value;
    document.getElementById("fromDate").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " လ" +
        uniConvert(d) +
        " ရက်";

    var y = document.getElementById("toDate_Y").value;
    var m = document.getElementById("toDate_M").value;
    var d = document.getElementById("toDate_D").value;
    document.getElementById("toDate").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " လ" +
        uniConvert(d) +
        " ရက်";

    var p = document.getElementById("reinvestProfit").value;
    document.getElementById("profit").innerHTML = uniConvert(p);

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
