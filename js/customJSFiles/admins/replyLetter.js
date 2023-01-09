$(document).ready(function () {
    var letter = document.getElementById("approveLetterNo").value;

    var al = document.getElementById("approveLetterNo_sourceID").value;
    //var dd = document.getElementById("date_sourceID").value;

    var year = document.getElementById("approveDate_Y").value;
    var month = document.getElementById("approveDate_M").value;
    var day = document.getElementById("approveDate_D").value;
    var day = day.replace(/^0+/, "");

    var y = document.getElementById("permit_Y").value;
    var m = document.getElementById("permit_M").value;
    var m = m.replace(/^0+/, "");
    var d = document.getElementById("permit_D").value;
    var d = d.replace(/^0+/, "");

    var fy = document.getElementById("final_Y").value;
    var fm = document.getElementById("final_M").value;
    var fm = fm.replace(/^0+/, "");
    var fd = document.getElementById("final_D").value;
    var fd = fd.replace(/^0+/, "");

    document.getElementById("ApproveLetterNo").innerHTML =
        " " + letter + uniConvert(al);
    //document.getElementById("date1").innerHTML = uniConvert(dd);

    document.getElementById("ApproveDate").innerHTML =
        uniConvert(year) +
        " ခုနှစ်၊ " +
        MonthNameMM(month) +
        " " +
        uniConvert(day) +
        " ရက်";

    document.getElementById("PermitDate").innerHTML =
        "(" + uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y) + ")";

    $(".finalApplyDate").html(
        uniConvert(fd) + "-" + uniConvert(fm) + "-" + uniConvert(fy)
    );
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
