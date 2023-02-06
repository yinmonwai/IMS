function nameShow() {
    var nameCheck = document.querySelector("#changeNameCheck");
    var nameForm = document.querySelector("#nameBox");
    if (nameCheck.checked == true) {
        nameForm.style.display = "block";
    } else {
        nameForm.style.display = "none";
        $("#investorName").find("input").val("");
    }
}

function addressShow() {
    var addressCheck = document.querySelector("#changeAddressCheck");
    var addressForm = document.querySelector("#addressBox");
    if (addressCheck.checked == true) {
        addressForm.style.display = "block";
    } else {
        addressForm.style.display = "none";
        $("#address").find("select").val("");
        $("#local").find("textarea").val("");
    }
}

function nationalityShow() {
    var nationalityCheck = document.querySelector("#changeNationalityCheck");
    var nationalityForm = document.querySelector("#nationalityBox");
    if (nationalityCheck.checked == true) {
        nationalityForm.style.display = "block";
    } else {
        nationalityForm.style.display = "none";
        $(".passport").hide();
        $(".nrc").hide();
        $("#nationality").find("select").val("");
        $(".passport").find("input").val("");
        $(".nrc").find("input").val("");
    }
}
