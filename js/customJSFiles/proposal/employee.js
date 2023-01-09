$(document).ready(function () {
    // console.log();
    // alert('abc');
    fetchEmployee();
    function fetchEmployee() {
        $.ajax({
            type: "get",
            url: empGet,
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
                url: empDel,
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
    $(".addProposalEmp").click(function (e) {
        $(".addProposalEmp").attr("disabled", true);
        e.preventDefault();
        var mmPermitList = parseInt($(".mmPermitList").val());
        var forPermitList = parseInt($(".forPermitList").val());
        var mmIncList = parseInt($(".mmIncList").val());
        var forIncList = parseInt($(".forIncList").val());
        var mmQty = parseInt($(".mmQty").val());
        var forQty = parseInt($(".forQty").val());
        var mmAmount = parseInt($(".mmAmount").val());
        var forAmount = parseInt($(".forAmount").val());

        if (isNaN(mmAmount) == true) {
            mmAmount = 0;
        }
        if (isNaN(forAmount) == true) {
            forAmount = 0;
        }
        if (isNaN(mmPermitList) == true) {
            mmPermitList = 0;
        }
        if (isNaN(forPermitList) == true) {
            forPermitList = 0;
        }
        if (isNaN(mmIncList) == true) {
            mmIncList = 0;
        }
        if (isNaN(forIncList) == true) {
            forIncList = 0;
        }
        if (isNaN(mmQty) == true) {
            mmQty = 0;
        }
        if (isNaN(forQty) == true) {
            forQty = 0;
        }
        if (
            forQty + forIncList < forPermitList ||
            mmQty + mmIncList < mmPermitList
        ) {
            $("#error").html("");
            $("#error").addClass(
                "alert alert-danger alert-dismissible fade show"
            );
            $("#error").append(
                '<li> Permitted List cannot be greater than Original List</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
            );
        } else {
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
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });
            $.ajax({
                type: "post",
                url: empAdd,
                data: data,
                dataType: "json",
                success: function (response) {
                    $(".addProposalEmp").attr("disabled", null);
                    if (response.status == 400) {
                        let value = '<ul class="alert alert-danger">';
                        $.each(
                            response.errors,
                            (key, err_values) =>
                                (value += "<li>" + err_values + "</li>")
                        );
                        value +=
                            '<span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span></ul>';
                        $("#error").html(value);
                    } else if (response.status == 300) {
                        let value = '<ul class="alert alert-danger">';
                        value += "<li>" + response.errors + "</li>";
                        value +=
                            '<span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span></ul>';
                        $("#error").html(value);
                    } else {
                        $("#error").html("");
                        alert(response.message);
                        $("#emp_list").modal("hide");
                        $("#emp_list").find("input").val("");
                        $("#employeeposition").val("");
                        fetchEmployee();
                    }
                },
                error: function (response) {
                    $(".addProposalEmp").attr("disabled", null);
                    console.log(response);
                },
            });
        }
    });
});
