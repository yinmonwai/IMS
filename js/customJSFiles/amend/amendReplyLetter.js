$(document).ready(function () {
    var y = document.getElementById("permit_Y").value;
    var m = document.getElementById("permit_M").value;
    var d = document.getElementById("permit_D").value;
    var d = d.replace(/^0+/, "");
    document.getElementById("permitDate").innerHTML =
        uniConvert(y) +
        " ခုနှစ်၊ " +
        MonthNameMM(m) +
        " " +
        uniConvert(d) +
        " ရက်စွဲ";

    var yy = document.getElementById("meeting_Y").value;
    var mm = document.getElementById("meeting_M").value;
    var dd = document.getElementById("meeting_D").value;
    var dd = dd.replace(/^0+/, "");

    var ay = document.getElementById("approve_Y").value;
    var am = document.getElementById("approve_M").value;
    var ad = document.getElementById("approve_D").value;
    var ad = ad.replace(/^0+/, "");
    if (yy % 10 == 0) {
        var decade = " ပြည့်နှစ်၊ ";
    } else {
        var decade = " ခုနှစ်၊ ";
    }

    document.getElementById("meetingDate").innerHTML =
        uniConvert(yy) +
        decade +
        MonthNameMM(mm) +
        " " +
        uniConvert(dd) +
        " ရက်";
    document.getElementById("approveDate").innerHTML =
        uniConvert(ay) +
        decade +
        MonthNameMM(am) +
        " " +
        uniConvert(ad) +
        " ရက်";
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
