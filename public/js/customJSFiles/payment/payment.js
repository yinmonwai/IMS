$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $("#btnSubmit").click(function (event) {
        let formData = new FormData($("#paymentForm")[0]);
        $.ajax({
            url: getKeyGenerate,
            type: "POST",
            dataType: "json",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                $("#hashValue").val(res.has_value);
                console.log($("#hashValue").val());
                alert(res.message);
                console.log(res.message);
            },
            error: function (res) {
                console.log(res);
            },
        });
    });
    $.ajax({
        url: imsPaymentRequest,
        type: "POST",
        dataType: "json",
        success: function (res) {
            console.log(res);
        },
        error: function (res) {
            console.log(res);
        },
    });

    $.ajax({
        url: imsPaymentResponse,
        type: "POST",
        dataType: "json",
        success: function (res) {
            console.log(res);
        },
        error: function (res) {
            console.log(res);
        },
    });
});
