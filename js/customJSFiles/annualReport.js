ShowHideForm();
annualReportDate();
function ShowHideForm() {
    var status = document.querySelector("#TypeOfBusinessChange");
    if (status.value == "1") {
        document.querySelector("#testHead").innerHTML =
            "ဆောက်လုပ်ရေးကဏ္ဏ၊ ပို့ဆောင်ရေးနှင့် ဆက်သွယ်ရေးကဏ္ဏ၊အခြားဝန်ဆောင်မှု";
        document.querySelector("#HotelAndTourismOne").classList.add("d-none");
        document.querySelector("#FormFour").classList.remove("d-none");
        document.querySelector("#HotelAndTourismFour").classList.add("d-none");
        document.querySelector("#construction").classList.remove("d-none");
        document.querySelector("#HotelAndTourismFive").classList.add("d-none");
        document.querySelector("#InputForteenOne").classList.remove("d-none");
        document.querySelector("#InputForteenTwo").classList.remove("d-none");
        document.querySelector("#ManufacturingFour").classList.add("d-none");
        document.querySelector("#ManufacturingFive").classList.add("d-none");
        document
            .querySelector(".OilAndGasFourPointOne")
            .classList.add("d-none");
        document
            .querySelector("#OilAndGasFourPointTwo")
            .classList.add("d-none");
        document.querySelector("#OilAndGasFive").classList.add("d-none");
        document.querySelector("#AllForm").classList.remove("d-none");
        document.querySelector(".salaryRow").classList.remove("d-none");
        document.querySelector(".otherRow").classList.remove("d-none");
        document.querySelector(".insuranceRow").classList.remove("d-none");
        document.querySelector(".serviceRow").classList.remove("d-none");
        document.querySelector(".landRow").classList.add("d-none");
    } else if (status.value == "2") {
        document.querySelector("#testHead").innerHTML =
            "ဟိုတယ်နှင့်ခရီးသွားလုပ်ငန်း";
        document
            .querySelector("#HotelAndTourismOne")
            .classList.remove("d-none");
        document.querySelector("#FormFour").classList.add("d-none");
        document
            .querySelector("#HotelAndTourismFour")
            .classList.remove("d-none");
        document.querySelector("#construction").classList.add("d-none");
        document
            .querySelector("#HotelAndTourismFive")
            .classList.remove("d-none");
        document.querySelector("#InputForteenOne").classList.remove("d-none");
        document.querySelector("#InputForteenTwo").classList.remove("d-none");
        document.querySelector("#ManufacturingFour").classList.add("d-none");
        document.querySelector("#ManufacturingFive").classList.add("d-none");
        document
            .querySelector(".OilAndGasFourPointOne")
            .classList.add("d-none");
        document
            .querySelector("#OilAndGasFourPointTwo")
            .classList.add("d-none");
        document.querySelector("#OilAndGasFive").classList.add("d-none");
        document.querySelector("#AllForm").classList.remove("d-none");
        document.querySelector(".salaryRow").classList.remove("d-none");
        document.querySelector(".otherRow").classList.remove("d-none");
        document.querySelector(".insuranceRow").classList.remove("d-none");
        document.querySelector(".serviceRow").classList.remove("d-none");
        document.querySelector(".landRow").classList.remove("d-none");
    } else if (status.value == "3") {
        document.querySelector("#HotelAndTourismOne").classList.add("d-none");
        document.querySelector("#testHead").innerHTML =
            "လယ်ယာကဏ္ဏ၊ မွေးမြူရေးနှင့်ရေးလုပ်ငန်းကဏ္ဏ၊ စက်မှုကဏ္ဏ";
        document.querySelector("#FormFour").classList.add("d-none");
        document.querySelector("#HotelAndTourismFour").classList.add("d-none");
        document.querySelector("#construction").classList.add("d-none");
        document.querySelector("#HotelAndTourismFive").classList.add("d-none");
        document.querySelector("#InputForteenOne").classList.add("d-none");
        document.querySelector("#InputForteenTwo").classList.add("d-none");
        document.querySelector("#ManufacturingFour").classList.remove("d-none");
        document.querySelector("#ManufacturingFive").classList.remove("d-none");
        document
            .querySelector(".OilAndGasFourPointOne")
            .classList.add("d-none");
        document
            .querySelector(".OilAndGasFourPointOne1")
            .classList.add("d-none");
        document
            .querySelector(".OilAndGasFourPointOne2")
            .classList.add("d-none");
        document
            .querySelector(".OilAndGasFourPointOne3")
            .classList.add("d-none");
        document
            .querySelector(".OilAndGasFourPointOne4")
            .classList.add("d-none");
        document
            .querySelector("#OilAndGasFourPointTwo")
            .classList.add("d-none");
        document.querySelector("#OilAndGasFive").classList.add("d-none");
        document.querySelector("#AllForm").classList.remove("d-none");
        document.querySelector(".salaryRow").classList.add("d-none");
        document.querySelector(".otherRow").classList.add("d-none");
        document.querySelector(".insuranceRow").classList.add("d-none");
        document.querySelector(".serviceRow").classList.add("d-none");
        document.querySelector(".landRow").classList.add("d-none");
    } else if (status.value == "4") {
        document.querySelector("#HotelAndTourismOne").classList.add("d-none");
        document.querySelector("#testHead").innerHTML =
            "သတ္တုကဏ္ဏ၊ လျှပ်စစ်ဓာတ်အားကဏ္ဏ၊ရေနံနှင့်သဘာဝဓာတ်ငွေ့ကဏ္ဏ";
        document.querySelector("#FormFour").classList.add("d-none");
        document.querySelector("#HotelAndTourismFour").classList.add("d-none");
        document.querySelector("#construction").classList.add("d-none");
        document.querySelector("#HotelAndTourismFive").classList.add("d-none");
        document.querySelector("#InputForteenOne").classList.add("d-none");
        document.querySelector("#InputForteenTwo").classList.add("d-none");
        document.querySelector("#ManufacturingFour").classList.remove("d-none");
        document.querySelector("#ManufacturingFive").classList.add("d-none");
        document
            .querySelector(".OilAndGasFourPointOne")
            .classList.remove("d-none");
        document
            .querySelector(".OilAndGasFourPointOne1")
            .classList.remove("d-none");
        document
            .querySelector(".OilAndGasFourPointOne2")
            .classList.remove("d-none");
        document
            .querySelector(".OilAndGasFourPointOne3")
            .classList.remove("d-none");
        document
            .querySelector(".OilAndGasFourPointOne4")
            .classList.remove("d-none");
        document
            .querySelector("#OilAndGasFourPointTwo")
            .classList.remove("d-none");
        document.querySelector("#OilAndGasFive").classList.remove("d-none");
        document.querySelector("#AllForm").classList.remove("d-none");
        document.querySelector(".salaryRow").classList.remove("d-none");
        document.querySelector(".otherRow").classList.add("d-none");
        document.querySelector(".insuranceRow").classList.add("d-none");
        document.querySelector(".serviceRow").classList.add("d-none");
        document.querySelector(".landRow").classList.remove("d-none");
        $("#productionEng").val("(Oil&Gas/Mining)");
        $("#productionMM").val("(ရေနံ၊သဘာဝဓာတ်ငွေ့ / သတ္တု)");
    } else {
        $('input[type="number"]').val("");
        document.querySelector("#testHead").innerHTML = "Choose";
        document.querySelector("#AllForm").classList.add("d-none");
    }
}

$(".localEquity").change(function (event) {
    var total = 0;
    $(".localEquity").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalLocalEquity").val(total);
    totalAllProposaAmt();
});
$(".foreignEquityKyat").change(function (event) {
    var total = 0;
    $(".foreignEquityKyat").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalForeignEquityK").val(total);
    totalAllProposaAmt();
});
$(".foreignEquityUS").change(function (event) {
    var total = 0;
    $(".foreignEquityUS").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalForeignEquityUS").val(total);
    totalAllProposaAmt();
});
function sumProposalAmtKyat() {
    var k = 3;
    while (k <= 30) {
        var i = k - 2;
        var j = k - 1;
        $("#proposalAmtKyat" + k + "").val(
            parseFloat($("#proposalAmtKyat" + i + "").val()) +
                parseFloat($("#proposalAmtKyat" + j + "").val())
        );
        k = k + 3;
    }
}
function totalAllProposaAmt() {
    var k = 3;
    var total = 0;
    while (k <= 30) {
        if ($("#proposalAmtKyat" + k + "").val() != "")
            total += parseFloat($("#proposalAmtKyat" + k + "").val());
        console.log($("#proposalAmtKyat" + k + "").val());
        k = k + 3;
    }
    console.log(total);
    $("#proposalAmtKyat31").val(total);
}

$(".localEquity_Y").change(function (event) {
    var total = 0;
    $(".localEquity_Y").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalLocalEquity_Y").val(total);
    totalAllFiscalYearAmt();
});
$(".foreignEquityKyat_Y").change(function (event) {
    var total = 0;
    $(".foreignEquityKyat_Y").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalForeignEquityK_Y").val(total);
    totalAllFiscalYearAmt();
});
$(".foreignEquityUS_Y").change(function (event) {
    var total = 0;
    $(".foreignEquityUS_Y").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalForeignEquityUS_Y").val(total);
    totalAllFiscalYearAmt();
});
function sumFiscalYearAmtKyat() {
    var k = 3;
    while (k <= 30) {
        var i = k - 2;
        var j = k - 1;
        $("#fiscalYearAmtKyat" + k + "").val(
            parseFloat($("#fiscalYearAmtKyat" + i + "").val()) +
                parseFloat($("#fiscalYearAmtKyat" + j + "").val())
        );
        k = k + 3;
    }
}
function totalAllFiscalYearAmt() {
    var k = 3;
    var total = 0;
    while (k <= 30) {
        if ($("#fiscalYearAmtKyat" + k + "").val() != "")
            total += parseFloat($("#fiscalYearAmtKyat" + k + "").val());
        console.log($("#fiscalYearAmtKyat" + k + "").val());
        k = k + 3;
    }
    $("#fiscalYearAmtKyat31").val(total);
}

$(".localEquity_T").change(function (event) {
    var total = 0;
    $(".localEquity_T").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalLocalEquity_T").val(total);
    totalAllTotalAmt();
});
$(".foreignEquityKyat_T").change(function (event) {
    var total = 0;
    $(".foreignEquityKyat_T").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalForeignEquityK_T").val(total);
    totalAllTotalAmt();
});
$(".foreignEquityUS_T").change(function (event) {
    var total = 0;
    $(".foreignEquityUS_T").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalForeignEquityUS_T").val(total);
    totalAllTotalAmt();
});
function sumTotalAmtKyat() {
    var k = 3;
    while (k <= 30) {
        var i = k - 2;
        var j = k - 1;
        $("#totalAmtKyat" + k + "").val(
            parseFloat($("#totalAmtKyat" + i + "").val()) +
                parseFloat($("#totalAmtKyat" + j + "").val())
        );
        k = k + 3;
    }
}
function totalAllTotalAmt() {
    var k = 3;
    var total = 0;
    while (k <= 30) {
        if ($("#totalAmtKyat" + k + "").val() != "")
            total += parseFloat($("#totalAmtKyat" + k + "").val());
        console.log($("#totalAmtKyat" + k + "").val());
        k = k + 3;
    }
    $("#totalAmtKyat31").val(total);
}

$(".lastCostLocalKyat").change(function (event) {
    var total = 0;
    $(".lastCostLocalKyat").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalLastCostLocalKyat").val(total);
});
$(".lastCostUS").change(function (event) {
    var total = 0;
    $(".lastCostUS").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalLastCostUS").val(total);
});
$(".currentCostLocalKyat").change(function (event) {
    var total = 0;
    $(".currentCostLocalKyat").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalCurrentCostLocalKyat").val(total);
});
$(".currentCostUS").change(function (event) {
    var total = 0;
    $(".currentCostUS").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalCurrentCostUS").val(total);
});
$(".estimateCostLocalKyat").change(function (event) {
    var total = 0;
    $(".estimateCostLocalKyat").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalEstimateCostLocalKyat").val(total);
});
$(".estimateCostUS").change(function (event) {
    var total = 0;
    $(".estimateCostUS").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalEstimateCostUS").val(total);
});
$(".salaryRate").change(function (event) {
    var total = 0;
    $(".salaryRate").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalSalaryRate").val(total);
});
$(".proposalLocal").change(function (event) {
    var total = 0;
    $(".proposalLocal").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalProposalLocal").val(total);
});
$(".proposalExpatriate").change(function (event) {
    var total = 0;
    $(".proposalExpatriate").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalProposalExpatriate").val(total);
});
$(".appointedLocal").change(function (event) {
    var total = 0;
    $(".appointedLocal").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalAppointedLocal").val(total);
});
$(".appointedExpatriate").change(function (event) {
    var total = 0;
    $(".appointedExpatriate").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalAppointedExpatriate").val(total);
});
$(".lastFinancialkyat").change(function (event) {
    var total = 0;
    $(".lastFinancialkyat").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalLastFinancialkyat").val(total);
});
$(".lastFinancialUS").change(function (event) {
    var total = 0;
    $(".lastFinancialUS").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalLastFinancialUS").val(total);
});
$(".currentFinancialKyat").change(function (event) {
    var total = 0;
    $(".currentFinancialKyat").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalCurrentFinancialKyat").val(total);
});
$(".currentFinancialUS").change(function (event) {
    var total = 0;
    $(".currentFinancialUS").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalCurrentFinancialUS").val(total);
});
$(".estimateFinancialKyat").change(function (event) {
    var total = 0;
    $(".estimateFinancialKyat").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalEstimateFinancialKyat").val(total);
});
$(".estimateFinancialUS").change(function (event) {
    var total = 0;
    $(".estimateFinancialUS").each(function (index, val) {
        if ($(this).val() != "") total += parseFloat($(this).val());
    });
    $(".totalEstimateFinancialUS").val(total);
});

function annualReportDate() {
    var fromdate = formatDate(new Date($("#fromdate").val()));
    var todate = formatDate(new Date($("#todate").val()));
    var date = " " + fromdate + " - " + todate;

    var fromdateMM = myanmarNumToWord.convertToBurmeseNumber(fromdate);
    var todateMM = myanmarNumToWord.convertToBurmeseNumber(todate);
    var dateMM = fromdateMM + " မှ " + todateMM + " အထိ ";

    document.getElementById("equityDate").innerHTML = date;
    document.getElementById("equityDateMM").innerHTML = dateMM;

    $(".currentDateStart").val($("#fromdate").val());
    $(".currentDateEnd").val($("#todate").val());
}

function formatDate(date) {
    return [
        padTo2Digits(date.getDate()),
        padTo2Digits(date.getMonth() + 1),
        date.getFullYear(),
    ].join("/");
}
function padTo2Digits(num) {
    return num.toString().padStart(2, "0");
}
