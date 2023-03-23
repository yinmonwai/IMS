$(document).ready(function () {

    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchdata();

    $("#transferModal").on("hidden.bs.modal",function(){
        $("#profitTransfererror").html("");
        $("#transferModal").find("input").val("");
        $("#transferCountry").val("").trigger('change');
        $("#transferCurrency").val("1");
        $('#saveProfitTransfer').html('Save');
    });

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $("#saveProfitTransfer").click(function (e) {
        e.preventDefault();
        console.log('click');
        $("#saveProfitTransfer").attr("disabled", true);
        var data = {
            tannsferId: $('#transferId').val(),
            transferYear: $("#transferYear").val(),
            transferAmount: $("#transferAmount").val(),
            transferCurrency: $("#transferCurrency").val(),
            transfereeName: $("#transfereeName").val(),
            transferCountry: $("#transferCountry").val(),
        }
        console.log(data);

        $.ajax({
            url: route("proposal.createProfitTransfer"),
            type: "POST",
            dataType: "json",
            data: data,
            success: function (res) {
                $("#saveProfitTransfer").attr("disabled", null);
                if (res.status == 400) {
                    $("#profitTransfererror").html(
                        "<ul class='alert alert-danger alert-dismissible'></ul>"
                    );
                    $.each(res.errors, function (key, err_values) {
                        $("#profitTransfererror ul").append(
                            "<li>" + err_values + "</li>"
                        );

                        $("#profitTransfererror ul").append(
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                        );
                    });
                } else {
                    $("#profitTransfererror").html("");
                    alert(res.message);
                    $("#transferModal").modal("hide");
                    $("#transferModal").find("input").val("");
                    $("#transferCountry").val("");
                    $("#transferCurrency").val("1");
                    fetchdata();
                }
            },
            error: function (res) {
                $("#btnSaveInvPeriod").attr("disabled", null);
                console.log(res);
            },
        });

    });

    function fetchdata() {
        $.ajax({
            url: route('proposal.getProfitTransfers'),
            type: "GET",
            success: function (res) {
                console.log(res.data);
                $("#tranferBody").html("");
                if (res.data.length != 0) {
                    $.each(res.data, function (key, item) {
                        let directorData =
                            "<tr class='text-center'>\
								<td>" +
                            item.transfer_year +
                            "</td>\
								<td>" +
                            item.transfer_amount +
                            "</td>\
								<td>" +
                            item.currency.type +
                            "</td>\
								<td>" +
                            item.transfree_name +
                            "</td>\
								<td>" +
                            item.country.CountryName +
                            "</td>";

                        if (canEdit) {
                            directorData +=
                                '<td><button id="edit_transfer" data-show-modal="transferModal" class="btn btn-warning edit_transfer btn-sm" type="button" value="' +
                                item.id +
                                '"><i class="fas fa-edit"></i></button>&nbsp;&nbsp;<button class="btn btn-danger delete_transfer btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td> </tr>';
                        } else {
                            directorData += "</tr>";
                        }

                        $("#tranferBody").append(directorData);
                    });
                } else {
                    $("#tranferBody").append(noDataHTML);
                }

            },
            error: function (res) {
                console.log(res);
            },
        });
    }


    $(document).on("click", ".delete_transfer", function (e) {
        e.preventDefault();
        var transferid = $(this).val();

        if (confirm("Are you sure you want to delete") == true) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });
            $.ajax({
                type: "delete",
                url: route('proposal.deleteProfitTransfer'),
                data: { id: transferid },
                success: function (response) {
                    fetchdata();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });
    $(document).on('click','.edit_transfer',function(e){
        e.preventDefault();
        $('#transferId').val($(this).val());
        $('#saveProfitTransfer').html('Update');
        var data = {
            id: $(this).val()
        };
        $.ajax({
            type: "get",
            url: route("viewTransferInfo"),
            data: data,
            dataType: "json",
            success: function (res) {
                console.log(res.transferInfo);
                $('#transferYear').val(res.transferInfo.transfer_year);
                $('#transferAmount').val(res.transferInfo.transfer_amount);
                $('#transferCurrency').val(res.transferInfo.currency_id);
                $('#transfereeName').val(res.transferInfo.transfree_name);
                $('#transferCountry').val(res.transferInfo.country_id);

            }
        });
    });
});
