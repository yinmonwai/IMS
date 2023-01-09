$(document).ready(function () {
    var y = document.getElementById("oldStartDate_Y").value;
    var m = document.getElementById("oldStartDate_M").value;
    var m = m.replace(/^0+/, "");
    var d = document.getElementById("oldStartDate_D").value;
    var d = d.replace(/^0+/, "");
    document.getElementById("oldStart").innerHTML =
        uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);

    var y = document.getElementById("oldEndDate_Y").value;
    var m = document.getElementById("oldEndDate_M").value;
    var m = m.replace(/^0+/, "");
    var d = document.getElementById("oldEndDate_D").value;
    var d = d.replace(/^0+/, "");
    document.getElementById("oldEnd").innerHTML =
        uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);

    var y = document.getElementById("newStartDate_Y").value;
    var m = document.getElementById("newStartDate_M").value;
    var m = m.replace(/^0+/, "");
    var d = document.getElementById("newStartDate_D").value;
    var d = d.replace(/^0+/, "");
    document.getElementById("newStart").innerHTML =
        uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);
    document.getElementById("newStart1").innerHTML =
        uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);

    var y = document.getElementById("newEndDate_Y").value;
    var m = document.getElementById("newEndDate_M").value;
    var m = m.replace(/^0+/, "");
    var d = document.getElementById("newEndDate_D").value;
    var d = d.replace(/^0+/, "");
    document.getElementById("newEnd").innerHTML =
        uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);
    document.getElementById("newEnd1").innerHTML =
        uniConvert(d) + "-" + uniConvert(m) + "-" + uniConvert(y);
});
