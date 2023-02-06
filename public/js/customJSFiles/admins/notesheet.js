$(document).ready(function () {
    var year = document.getElementById("date_Y").value;
    var month = document.getElementById("date_M").value;
    var day = document.getElementById("date_D").value;
    var day = day.replace(/^0+/, "");

    var y = document.getElementById("permit_Y").value;
    var m = document.getElementById("permit_M").value;
    var m = m.replace(/^0+/, "");
    var d = document.getElementById("permit_D").value;
    var d = d.replace(/^0+/, "");

    var commercial_y = document.getElementById("commercial_to_Y").value;
    var commercial_m = document.getElementById("commercial_to_M").value;
    var commercial_m = commercial_m.replace(/^0+/, "");
    var commercial_d = document.getElementById("commercial_to_D").value;
    var commercial_d = commercial_d.replace(/^0+/, "");

    var construct_from_y = document.getElementById("construct_from_Y").value;
    var construct_from_m = document.getElementById("construct_from_M").value;
    var construct_from_m = construct_from_m.replace(/^0+/, "");
    var construct_from_d = document.getElementById("construct_from_D").value;
    var construct_from_d = construct_from_d.replace(/^0+/, "");

    var construct_to_y = document.getElementById("construct_to_Y").value;
    var construct_to_m = document.getElementById("construct_to_M").value;
    var construct_to_m = construct_to_m.replace(/^0+/, "");
    var construct_to_d = document.getElementById("construct_to_D").value;
    var construct_to_d = construct_to_d.replace(/^0+/, "");

    var inv_from_y = document.getElementById("inv_from_Y").value;
    var inv_from_m = document.getElementById("inv_from_M").value;
    var inv_from_m = inv_from_m.replace(/^0+/, "");
    var inv_from_d = document.getElementById("inv_from_D").value;
    var inv_from_d = inv_from_d.replace(/^0+/, "");

    var inv_to_y = document.getElementById("inv_to_Y").value;
    var inv_to_m = document.getElementById("inv_to_M").value;
    var inv_to_m = inv_to_m.replace(/^0+/, "");
    var inv_to_d = document.getElementById("inv_to_D").value;
    var inv_to_d = inv_to_d.replace(/^0+/, "");

    document.getElementById("dateYmd").innerHTML =
        uniConvert(year) +
        " ခုနှစ်၊ " +
        MonthNameMM(month) +
        " " +
        uniConvert(day) +
        " ရက်";

    document.getElementById("PermitDate").innerHTML =
        uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);

    document.getElementById("commercialDate").innerHTML =
        uniConvert(commercial_d) +
        "-" +
        uniConvert(commercial_m) +
        "-" +
        uniConvert(commercial_y);

    document.getElementById("fromDate").innerHTML =
        "(" +
        uniConvert(construct_from_d) +
        "-" +
        uniConvert(construct_from_m) +
        "-" +
        uniConvert(construct_from_y) +
        ")";

    document.getElementById("toDate").innerHTML =
        "(" +
        uniConvert(construct_to_d) +
        "-" +
        uniConvert(construct_to_m) +
        "-" +
        uniConvert(construct_to_y) +
        ")";

    document.getElementById("invFromDate").innerHTML =
        "(" +
        uniConvert(inv_from_d) +
        "-" +
        uniConvert(inv_from_m) +
        "-" +
        uniConvert(inv_from_y) +
        ")";

    document.getElementById("invToDate").innerHTML =
        "(" +
        uniConvert(inv_to_d) +
        "-" +
        uniConvert(inv_to_m) +
        "-" +
        uniConvert(inv_to_y) +
        ")";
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
