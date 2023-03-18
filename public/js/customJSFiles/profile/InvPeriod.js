$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchdata();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $("#btnSaveInvPeriod").click(function (event) {
        $("#btnSaveInvPeriod").attr("disabled", true);
        event.preventDefault();
        var data = {
            investmentStartDate: $("#investmentStartDate").val(),
            investmentEndDate: $("#investmentEndDate").val(),
            id: $("#invest_id").val(),
            invYear: $("#invYear").val(),
            invMonth: $("#invMonth").val(),
            invDay: $("#invDay").val(),
            investmentType: $("#investmentType").val(),
        };

        $.ajax({
            url: route('addInvPeriod'),
            type: "POST",
            dataType: "json",
            data: data,
            success: function (res) {
                $("#btnSaveInvPeriod").attr("disabled", null);
                if (res.status == 400) {
                    $("#errorInvPeriod").html(
                        "<ul class='alert alert-danger alert-dismissible'></ul>"
                    );
                    $.each(res.errors, function (key, err_values) {
                        $("#errorInvPeriod ul").append(
                            "<li>" + err_values + "</li>"
                        );

                        $("#errorInvPeriod ul").append(
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                        );
                    });
                } else {
                    $("#errorInvPeriod").html("");
                    alert(res.message);
                    $("#invPeriod_info").modal("hide");
                    $("#invPeriod_info").find("input").val("");
                    $("#investmentStartDate").val("");
                    $("#investmentEndDate").val("");

                    fetchdata();
                }
            },
            error: function (res) {
                $("#btnSaveInvPeriod").attr("disabled", null);
                console.log(res);
            },
        });
    });
    $("#invPeriod_info").on("hidden.bs.modal",function(){
        $("#errorInvPeriod").html("");
        $("#invPeriod_info").find("input").val("");
        $("#investmentType").select().val("");
        $("#investmentStartDate").val("");
        $("#investmentEndDate").val("");
        $('#invest_id').val("");
        $("#btnSaveInvPeriod").html("Save Changes");

    })
    $(document).on("click", ".edit_InvPeriod", function (e) {
        e.preventDefault();
        var InvPeriod_id = $(this).val();
        $('#invest_id').val(InvPeriod_id);
        $("#btnSaveInvPeriod").html("Update");
        $.ajax({
            type: "GET",
            url:  route('getindiinvestperiod', {investperiod: InvPeriod_id}),
            dataType: "json",
            success: function (response) {
                $("#investmentType").select().val(response.ApplyTimes).trigger("change");
                $("#investmentStartDate").val(response.InvestmentStartDate);
                $("#investmentEndDate").val(response.InvestmentEndDate);
                $("#invYear").val(response.InvYear);
                $("#invMonth").val(response.InvMonth);
                $("#invDay").val(response.InvDay);
            },
        });
    });

    $(document).on("click", ".deleteInvPeriod", function (event) {
        event.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                url: route('deleteInvPeriod'),
                type: "delete",
                data: { id: $(this).val() },
                success: function (res) {
                    alert(res.message);
                    fetchdata();
                },
                error: function (res) {
                    console.log(res);
                },
            });
        }
    });

    function fetchdata() {
        $.ajax({
            url: route('fetchInvPeriod'),
            type: "GET",
            success: function (res) {
                if (res.data.length !== 0) {
                    const labels = {
                        0:{en: 'As Per Proposal',mm: 'မူလ'},
                        1:{en: 'First Time Extension',mm: 'ပထမအကြိမ်'},
                        2:{en: 'Second Times Extension',mm: 'ဒုတိယအကြိမ်'},
                        3:{en: 'Another Extension',mm:'ထပ်တိုး'}
                    }
                    let profileStatus = res.profile[0].status;
                    $("#invPeriodTable").html("");

                    $.each(res.data, function (key, val) {
                        let perData = "<tr>";
					    perData += `<td><span class="mm">${labels[val.ApplyTimes].mm}</span><span class="en">${labels[val.ApplyTimes].en}</span></td>`;
                        perData += "<td>" + val.InvestmentStartDate + "</td>\
                                    <td>" + val.InvestmentEndDate + "</td>\
					                <td>" + formatPeriod(val.InvYear,val.InvMonth,val.InvDay) + "</td>";
                        if (profileStatus != 2) {
                            perData +=
                                '<td><button class="btn btn-warning edit_InvPeriod btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#invPeriod_info" value="' + val.id + '"><i class="fas fa-edit"></i></button>\
                                <button class="btn btn-danger deleteInvPeriod btn-sm" type="button" value="' + val.id + '" ><i class="far fa-trash-alt"></i></button></td> </tr>';
                        } else {
                            perData += "</tr>";
                        }

                        $("#invPeriodTable").append(perData);
                    });
                } else {
                    $("#invPeriodTable").html(noDataHTML);
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
