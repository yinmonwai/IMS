$(document).ready(function () {
    // console.log();
    // alert('abc');
    fetchEmployee();
    function fetchEmployee() {
        $.ajax({
            type: "get",
            url: route("employee.index"),
            dataType: "json",
            success: function (res) {
                $(".empTable").html(
                    res.positions
                        .map((p, i) => {
                            const actions = freezed
                                ? ""
                                : `<td>
                                    <button class="btn btn-danger delete_emp btn-sm" type="button" data-key=${p.id}><i class="far fa-trash-alt"></i></button>
                                    <button class="btn btn-warning edit_emp btn-sm" type="button" data-key=${p.id} data-bs-target="#emp_list" data-bs-toggle="modal"><i class="far fa-edit"></i></button>
                                </td>`;
                            return `<tr>
                                ${actions}
                                <td>${i + 1}</td>
                                <td>${p.PositionName}</td>
                                <td>${p.employee_local.quantity}</td>
                                <td>${p.employee_local.amount}</td>
                                <td>${p.employee_local.PermittedList}</td>
                                <td>${p.employee_inc_local.quantity}</td>
                                <td>${p.employee_foreign.quantity}</td>
                                <td>${p.employee_foreign.amount}</td>
                                <td>${p.employee_foreign.PermittedList}</td>
                                <td>${p.employee_inc_foreign.quantity}</td>
                            </tr>`;
                        })
                        .join("")
                );

                $(".mmtotal, #localTotal").html(res.local.proposal);
                $(".mmPermit").html(res.local.permitted);
                $(".mmIncrease").html(res.local.increased);
                $(".mmOverallTotal").html(res.local.total);
                $(".mmPermitLeft").html(res.local.balance);

                $(".forTotal, #foreignTotal").html(res.foreign.proposal);
                $(".forPermit").html(res.foreign.permitted);
                $(".forIncrease").html(res.foreign.increased);
                $(".forOverallTotal").html(res.foreign.total);
                $(".forPermitLeft").html(res.foreign.balance);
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
                url: route("employee.delete"),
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

    async function get(position) {
        const eles = $(".addProposalEmp, #emp_list from input");
        eles.prop("disabled", true);
        const modal = emp_list;
        const form = modal.querySelector("form");
        const data = await $.get(route("employee.get", { position }));
        const map = (a, b) => ({
            [`${a}Qty`]: data[`employee_${b}`]?.quantity,
            [`${a}IncreaseList`]: data[`employee_inc_${b}`]?.quantity,
            [`${a}Amount`]: data[`employee_${b}`]?.amount,
            [`${a}PermitList`]: data[`employee_${b}`]?.PermittedList,
        });
        refill(form, {
            id: data.id,
            position: data.id,
            ...map("mm", "local"),
            ...map("for", "foreign"),
        });
        $(form).find('.select2-hidden-accessible').trigger('change')
        eles.prop("disabled", false);
    }

    $(document).on("click", ".edit_emp ", function () {
        get($(this).data("key"));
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
            id: emp_list.querySelector('form').id.value,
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
            url: route("employee.add"),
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
