$(document).ready(function ($) {
    $("#changeDiv").hide(800); // hide change div for proposal data update
    var modal = $("#RawModal");
    // getRaw();

    // auto calculate total price
    $(".qty, .unitPrice").on("input", function () {
        var qty = parseFloat($(".qty").val());
        var price = parseFloat($(".unitPrice").val());
        $(".totalPrice").val((qty * price ? qty * price : 0).toFixed(4));
        //console.log(price);
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // $(document).on("click", ".editRawBtn", function () {
    //     $("#changeNo").prop("checked", true);
    //     $("#changeDiv").hide(800);
    //     $(".hsCode_id option").removeAttr("selected");
    //     $(".country_id option").removeAttr("selected");
    //     $(".isTaxExempt").val();
    //     $(".isTaxExempt option").removeAttr("selected");
    //     $('.btnSaveRaw').addClass('d-none')

    //     $(".first_hsCode_id").removeAttr("disabled");
    //     $(".sec_hsCode_id").removeAttr("disabled");

    //     $.ajax({
    //         url: editInitailRaw,
    //         data: { id: $(this).val() },
    //         success: function (res) {
    //             var firstCode = res.data.firstHsCode_id;
    //             var hscode = res.data.hsCode_id;
    //             $.ajax({
    //                 type: "GET",
    //                 url: route('get_firstHscode'),
    //                 data: { code_id: res.data.proposalHsCode_id },
    //                 success: function (res) {
    //                     $(".first_hsCode_id").removeAttr("disabled");
    //                     $(".first_hsCode_id").empty();
    //                     $.each(res, function (key, value) {
    //                         if (value.id == firstCode) {
    //                             $(".first_hsCode_id").append(
    //                                 '<option selected class="fcode' +
    //                                     value.id +
    //                                     '" value="' +
    //                                     value.id +
    //                                     '">' +
    //                                     value.code +
    //                                     "|" +
    //                                     value.name +
    //                                     "</option>"
    //                             );
    //                         } else {
    //                             $(".first_hsCode_id").append(
    //                                 '<option class="fcode' +
    //                                     value.id +
    //                                     '" value="' +
    //                                     value.id +
    //                                     '">' +
    //                                     value.code +
    //                                     "|" +
    //                                     value.name +
    //                                     "</option>"
    //                             );
    //                         }
    //                     });
    //                 },
    //             });
    //             $.ajax({
    //                 type: "GET",
    //                 url: route('get_secHscode'),
    //                 data: { code_id: res.data.firstHsCode_id },
    //                 success: function (res) {
    //                     $(".sec_hsCode_id").removeAttr("disabled");
    //                     $(".sec_hsCode_id").empty();
    //                     $.each(res, function (key, value) {
    //                         if (value.id == hscode) {
    //                             $(".sec_hsCode_id").append(
    //                                 '<option selected class="scode' +
    //                                     value.id +
    //                                     '" value="' +
    //                                     value.id +
    //                                     '">' +
    //                                     value.code +
    //                                     "|" +
    //                                     value.name +
    //                                     "</option>"
    //                             );
    //                         } else {
    //                             $(".sec_hsCode_id").append(
    //                                 '<option class="scode' +
    //                                     value.id +
    //                                     '" value="' +
    //                                     value.id +
    //                                     '">' +
    //                                     value.code +
    //                                     "|" +
    //                                     value.name +
    //                                     "</option>"
    //                             );
    //                         }
    //                     });
    //                 },
    //             });
    //             modal.find(".modal-body #raw_id").val(res.data.id);
    //             modal
    //                 .find(".modal-body .description")
    //                 .val(res.data.Description);
    //             modal
    //                 .find(".code" + res.data.proposalHsCode_id)
    //                 .attr("selected", true);
    //             modal.find(".modal-body .unitPrice").val(res.data.UnitPrice);
    //             modal.find(".modal-body .unit").val(res.data.Unit);
    //             modal.find(".modal-body .qty").val(res.data.Qty);
    //             modal.find(".modal-body .totalPrice").val(res.data.TotalPrice);
    //             modal
    //                 .find(".modal-body .country_id" + res.data.country_id)
    //                 .attr("selected", true);
    //             modal.modal("show");
    //         },
    //         error: function (res) {
    //             console.log(res);
    //         },
    //     });
    // });

    // $(".btnUpdate").click(function () {
    //     var IsChanged = "";
    //     if ($("#changeYes").is(":checked")) {
    //         IsChanged = "option1";
    //     }
    //     var data = {
    //         id: $("#raw_id").val(),
    //         description: $(".description").val(),
    //         proposalHsCode_id: $(".hsCode_id").val(),
    //         firstHsCode_id: $(".first_hsCode_id").val(),
    //         hsCode_id: $(".sec_hsCode_id").val(),
    //         unit: $(".unit").val(),
    //         unitPrice: $(".unitPrice").val(),
    //         qty: $(".qty").val(),
    //         totalPrice: $(".totalPrice").val(),
    //         country_id: $(".country_id").val(),
    //         IsChanged: IsChanged,
    //     };
    //     $.ajax({
    //         type: "POST",
    //         url: updateInitailRawForm6,
    //         data: data,
    //         success: function (response) {
    //             if (response.success) {
    //                 alert(response.message);
    //                 $("#myTableRaw").DataTable().clear();
    //                 getRaw();
    //                 modal.modal("hide");
    //             }
    //         },
    //         error: function (response) {
    //             console.log(response);
    //         },
    //     });
    // });
    function getRaw() {
        $.ajax({
            url: fetchInitialRaw,
            type: "GET",
            dataType: "json",
            success: function (res) {
                var i = 1;
                var table = $("#myTableRaw").DataTable();
                $.each(res.data, function (key, val) {
                    var row =
                        "<tr>\
                   <td>" +
                        i++ +
                        "</td>\
                   <td>" +
                        val.Description +
                        "<br>" +
                        val.code +
                        "</td>\
                   <td>" +
                        val.Unit +
                        "</td>\
                   <td>" +
                        val.Qty +
                        "</td>\
                   <td>" +
                        val.UnitPrice +
                        "</td>\
                   <td>" +
                        val.TotalPrice +
                        " $</td>\
                   <td>" +
                        val.CountryName +
                        '</td>\
                   <td><input type="number" class="addQty" id="qty' +
                        val.id +
                        '" name="qty[' +
                        val.id +
                        ']" disabled min="0" step="any"></td>\
                   <td><input type="checkbox" name="checkbox' +
                        val.id +
                        '" id="checkbox' +
                        val.id +
                        '"></td>\
                   <td><button class="btn btn-warning btn-sm editRawBtn" type="button" value="' +
                        val.id +
                        '" ><i class="fas fa-edit"></i></button></td>\
                </tr>';
                    table.row.add($(row)).draw();
                    $("#checkbox" + val.id + "").change(function () {
                        if (this.checked) {
                            $("#qty" + val.id + "").removeAttr("disabled");
                            $("#qty" + val.id + "").prop("required", true);
                        } else {
                            $("#qty" + val.id + "").attr(
                                "disabled",
                                "disabled"
                            );
                            $("#qty" + val.id + "").removeAttr("required");
                        }
                    });
                });
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
