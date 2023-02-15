$(document).ready(function () {
    // console.log();
    // alert('abc');
    fetchEmployee();
    function fetchEmployee() {
        $.ajax({
            type: "get",
            url: route('employee.get'),
            dataType: "json",
            success: function (response) {
                // console.log(response.investor);
                // $('.investorTable').html("");
                html = "";
                var t = 1;
                var mmTotal = 0;
                var mmSalary = 0;
                var mmPermit = 0;
                var mmIncrease = 0;

                var forTotal = 0;
                var forSalary = 0;
                var forPermit = 0;
                var forIncrease = 0;
                var profileStatus = response.profile[0].status;

                $.each(response.localEmp, function (key, local) {
                    // console.log (local);
                    $.each(response.foreignEmp, function (key, foreign) {
                        $.each(response.localInc, function (key, localInc) {
                            $.each(
                                response.foreignInc,
                                function (key, foreignInc) {
                                    //  console.log(foreignInc);
                                    if (
                                        local.position_id ==
                                            foreign.position_id &&
                                        local.position_id ==
                                            localInc.position_id &&
                                        local.position_id ==
                                            foreignInc.position_id
                                    ) {
                                        if (profileStatus != 2) {
                                            html += `
                                        var
                                        <tr>
                                            <td>
                                            <button class="btn btn-danger delete_emp" type="button" data-key=${
                                                local.position_id
                                            }><i class="far fa-trash-alt"></i></button></td>
                                            <td>${t++}</td>
                                            <td>${foreign.pname}</td>
                                            <td colspan="1">${
                                                local.quantity
                                            }</td>
                                            <td colspan="1" >${
                                                local.amount
                                            }</td>
                                            <td colspan="1">${
                                                local.PermittedList
                                            }</td>
                                            <td colspan="1" >${
                                                localInc.quantity
                                            }</td>
                                            <td colspan="1">${
                                                foreign.quantity
                                            }</td>
                                            <td colspan="1">${
                                                foreign.amount
                                            }</td>
                                            <td colspan="1">${
                                                foreign.PermittedList
                                            }</td>
                                            <td colspan="1">${
                                                foreignInc.quantity
                                            }</td>
                                        </tr>`;
                                        } else {
                                            html += `
                                        var
                                        <tr>
                                            <td>${t++}</td>
                                            <td>${foreign.pname}</td>
                                            <td colspan="1">${
                                                local.quantity
                                            }</td>
                                            <td colspan="1" >${
                                                local.amount
                                            }</td>
                                            <td colspan="1">${
                                                local.PermittedList
                                            }</td>
                                            <td colspan="1" >${
                                                localInc.quantity
                                            }</td>
                                            <td colspan="1">${
                                                foreign.quantity
                                            }</td>
                                            <td colspan="1">${
                                                foreign.amount
                                            }</td>
                                            <td colspan="1">${
                                                foreign.PermittedList
                                            }</td>
                                            <td colspan="1">${
                                                foreignInc.quantity
                                            }</td>
                                        </tr>`;
                                        }

                                        mmTotal += parseInt(local.quantity);
                                        mmSalary += parseInt(local.amount);
                                        mmPermit += parseInt(
                                            local.PermittedList
                                        );
                                        mmIncrease += parseInt(
                                            localInc.quantity
                                        );

                                        forTotal += parseInt(foreign.quantity);
                                        forSalary += parseInt(foreign.amount);
                                        forPermit += parseInt(
                                            foreign.PermittedList
                                        );
                                        forIncrease += parseInt(
                                            foreignInc.quantity
                                        );
                                    }
                                }
                            );
                        });
                    });
                });
                // console.log(mmTotal);
                $(".empTable").html(html);
                $(".mmtotal").html(mmTotal);
                $(".mmPermit").html(mmPermit);
                $(".mmIncrease").html(mmIncrease);
                $(".mmOverallTotal").html(mmTotal + mmIncrease);
                $(".mmPermitLeft").html(mmTotal + mmIncrease - mmPermit);
                $("#localTotal").val(mmTotal);

                $(".forTotal").html(forTotal);

                $(".forPermit").html(forPermit);
                $(".forIncrease").html(forIncrease);
                $(".forOverallTotal").html(forTotal + forIncrease);
                $(".forPermitLeft").html(forTotal + forIncrease - forPermit);
                $("#foreignTotal").val(forTotal);
            },
            error: function (response) {
                console.log(response);
            },
        });
    }

    $(document).on("click", ".delete_emp ", function (e) {
        e.preventDefault();
        var position_id = $(this).data("key");
        console.log(position_id);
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
                url: route('employee.delete'),
                data: { position: position_id },
                success: function (response) {
                    alert(response.message);
                    fetchEmployee();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // investor add
    $(document).on("submit", "#emp_list form", function (e) {
        e.preventDefault();

        var mmPermitList = parseInt($(".mmPermitList").val()) || 0;
        var forPermitList = parseInt($(".forPermitList").val()) || 0;
        var mmIncList = parseInt($(".mmIncList").val()) || 0;
        var forIncList = parseInt($(".forIncList").val()) || 0;
        var mmQty = parseInt($(".mmQty").val()) || 0;
        var forQty = parseInt($(".forQty").val()) || 0;
        var mmAmount = parseInt($(".mmAmount").val()) || 0;
        var forAmount = parseInt($(".forAmount").val()) || 0;

        if (
            forQty + forIncList < forPermitList ||
            mmQty + mmIncList < mmPermitList
        ) {
            $("#error").html(
                '<ul class="alert alert-danger alert-dismissible fade show"><li> Permitted List cannot be greater than Original List</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></ul>'
            );
            return;
        }

        var data = {
            position: $(".position").val(),
            "Qty[1]": mmQty,
            "Currency[1]": $(".mmCurrency").val(),
            "Amount[1]": mmAmount,
            "PermitList[1]": mmPermitList,
            "Qty[2]": forQty,
            "Currency[2]": $(".forCurrency").val(),
            "Amount[2]": forAmount,
            "PermitList[2]": forPermitList,
            "IncreaseList[1]": mmIncList,
            "IncreaseList[2]": forIncList,
        };
        // console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $(".addProposalEmp").prop("disabled", true);
        $.ajax({
            type: "post",
            url: route('employee.add'),
            data: data,
            dataType: "json",
            success: function (response) {
                alert(response.message);
                $("#emp_list").modal("hide");
                $("#emp_list").find("input").val("");
                $("#employeeposition").val("");
                fetchEmployee();
            },
            error(res) {
                let value = '<ul class="alert alert-danger alert-dismissible">';
                $.each(
                    res.responseJSON.errors,
                    (key, [err_values]) =>
                        (value += "<li>" + err_values + "</li>")
                );
                value +=
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></ul>';
                $("#error").html(value);
            },
            complete() {
                $(".addProposalEmp").prop("disabled", false);
            },
        });
    });

    $("#emp_list").on("hidden.bs.modal", function () {
        $(this).find("form").get(0).reset();
        $(this).find("#error").empty();
    });
});
