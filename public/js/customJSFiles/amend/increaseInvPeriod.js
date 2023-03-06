$(document).ready(function () {
    var oldstartdate = document.querySelector(".oldStartDate").value;
    document.querySelector(".oldStart").innerHTML = oldstartdate;

    var oldenddate = document.querySelector(".oldEndDate").value;
    document.querySelector(".oldEnd").innerHTML = oldenddate;

    var newstartdate = document.querySelector(".newStartDate").value;
    document.querySelector(".newStart").innerHTML = newstartdate;
    document.getElementById("newStart1").innerHTML = newstartdate;

    var newenddate = document.querySelector(".newEndDate").value;
    document.querySelector(".newEnd").innerHTML = newenddate;
    document.getElementById("newEnd1").innerHTML = newenddate;
});
