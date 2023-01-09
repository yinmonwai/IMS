function invoiceNumberShow() {
    var invoiceNumberCheck = document.querySelector("#invoiceNumberCheck");
    var invoiceNumberBox = document.querySelector("#invoiceNumberBox");
    if (invoiceNumberCheck.checked == true) {
        invoiceNumberBox.style.display = "block";
    } else {
        invoiceNumberBox.style.display = "none";
    }
}

function invoiceDateShow() {
    var invoiceDateCheck = document.querySelector("#invoiceDateCheck");
    var invoiceDateBox = document.querySelector("#invoiceDateBox");
    if (invoiceDateCheck.checked == true) {
        invoiceDateBox.style.display = "block";
    } else {
        invoiceDateBox.style.display = "none";
    }
}

function portOfLoadingShow() {
    var portOfLoadingCheck = document.querySelector("#portOfLoadingCheck");
    var portOfLoadingBox = document.querySelector("#portOfLoadingBox");
    if (portOfLoadingCheck.checked == true) {
        portOfLoadingBox.style.display = "block";
    } else {
        portOfLoadingBox.style.display = "none";
    }
}

function countryOfOriginShow() {
    var countryOfOriginCheck = document.querySelector("#countryOfOriginCheck");
    var countryOfOriginBox = document.querySelector("#countryOfOriginBox");
    if (countryOfOriginCheck.checked == true) {
        countryOfOriginBox.style.display = "block";
    } else {
        countryOfOriginBox.style.display = "none";
    }
}

function portOfDestinationShow() {
    var portOfDestinationCheck = document.querySelector(
        "#portOfDestinationCheck"
    );
    var portOfDestinationBox = document.querySelector("#portOfDestinationBox");
    if (portOfDestinationCheck.checked == true) {
        portOfDestinationBox.style.display = "block";
    } else {
        portOfDestinationBox.style.display = "none";
    }
}

function modeOfTransportShow() {
    var modeOfTransportCheck = document.querySelector("#modeOfTransportCheck");
    var modeOfTransportBox = document.querySelector("#modeOfTransportBox");
    if (modeOfTransportCheck.checked == true) {
        modeOfTransportBox.style.display = "block";
    } else {
        modeOfTransportBox.style.display = "none";
    }
}

function termsOfPaymentShow() {
    var termsOfPaymentCheck = document.querySelector("#termsOfPaymentCheck");
    var termsOfPaymentBox = document.querySelector("#termsOfPaymentBox");
    if (termsOfPaymentCheck.checked == true) {
        termsOfPaymentBox.style.display = "block";
    } else {
        termsOfPaymentBox.style.display = "none";
    }
}

function timeOfPaymentShow() {
    var timeOfPaymentCheck = document.querySelector("#timeOfPaymentCheck");
    var timeOfPaymentBox = document.querySelector("#timeOfPaymentBox");
    if (timeOfPaymentCheck.checked == true) {
        timeOfPaymentBox.style.display = "block";
    } else {
        timeOfPaymentBox.style.display = "none";
    }
}

function shipmentShow() {
    var shipmentCheck = document.querySelector("#shipmentCheck");
    var shipmentBox = document.querySelector("#shipmentBox");
    if (shipmentCheck.checked == true) {
        shipmentBox.style.display = "block";
    } else {
        shipmentBox.style.display = "none";
    }
}

function bankNameShow() {
    var bankNameCheck = document.querySelector("#bankNameCheck");
    var bankNameBox = document.querySelector("#bankNameBox");
    if (bankNameCheck.checked == true) {
        bankNameBox.style.display = "block";
    } else {
        bankNameBox.style.display = "none";
    }
}
