$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchForeignCapital();
    function fetchForeignCapital() {
        $.ajax({
            type: "get",
            url: route('getForeignCapitalBrought'),
            dataType: "json",
            success: function (response) {
                if (!response.foreignCapital.length) {
                    return $("#foreignCapitalTable").html(noDataHTML);
                }

                let profileStatus = response.profile[0].status;
                const getActions = (id) =>
                    profileStatus != 2
                        ? `<td><button id="edit_foreignCapital" data-show-modal="foreignCapital_info" class="btn btn-warning edit_foreignCapital btn-sm" type="button" value="${id}"><i class="fas fa-edit"></i></button>&nbsp;&nbsp;<button class="btn btn-danger delete_foreignCapital btn-sm" type="button" value="${id}"><i class="far fa-trash-alt"></i></button></td>`
                        : "";
                const getCol = (type) =>
                    type == "0"
                        ? `<td><span class="mm">မူလ</span><span class="en">As Per Proposal</span></td>`
                        : `<td><span class="mm">ထပ်တိုး</span><span class="en">Another Extension</span></td>`;
                $("#foreignCapitalTable").html(
                    response.foreignCapital.map(
                        (item) => `<tr>
                        ${getCol(item.type)}
                        <td>${item.CapitalBroughtDateFrom}</td>
                        <td>${item.CapitalBroughtDateTo}</td>
                        <td>${formatPeriod(
                            item.capital_brought_year,
                            item.capital_brought_month
                        )}</td>
                        ${getActions(item.id)}
                    </tr>`
                    )
                );
            },
        });
    }
    $(document).on("click", ".delete_foreignCapital", function (e) {
        e.preventDefault();
        var foreignCapital_id = $(this).val();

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
                url: route('delForeignCapitalBrought'),
                data: { foreignCapital_id: foreignCapital_id },
                success: function (response) {
                    fetchForeignCapital();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    const modal = $(foreignCapital_info);
    const errors = modal.find(".errors");

    modal.on("hidden.bs.modal", () => {
        errors.empty();
        modal.find("form").get(0).reset();
        $('#foreignCapitalButton').html('Save');
    });
    // foreign capital brought period add
    $(document).on("submit", "#addForeignCapitalBrought", function (e) {
        $("#foreignCapitalButton").attr("disabled", true);
        e.preventDefault();
        let formData = new FormData($("#addForeignCapitalBrought")[0]);
        formData.append(capitalTo.name, capitalTo.value);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: route('addForeignCapitalBrought'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $("#foreignCapitalButton").attr("disabled", null);
                if (response.status == 400) {
                    const ul = errors
                        .html(
                            '<ul class="alert alert-danger alert-dismissible"><button type="button" class="btn-close" data-bs-dismiss="alert" /></ul>'
                        )
                        .find("ul");

                    $.each(response.errors, function (key, err_values) {
                        ul.append("<li>" + err_values + "</li>");
                    });
                } else {
                    errors.empty();
                    $("#foreignCapital_info").modal("hide");
                    fetchForeignCapital();
                    alert(response.message);
                    $("#foreignCapital_info").find("input").val("");
                    $("#foreigncapitalselect").val("");
                }
            },
            error: function (response) {
                $("#foreignCapitalButton").attr("disabled", null);
                console.log(response);
            },
        });
    });
    $(document).on('click','#edit_foreignCapital',function(e){
        e.preventDefault();
        $('#foreignCapitalId').val($(this).val());
        $('#foreignCapitalButton').html('Update');
        var data = {
            id: $(this).val()
        };
        $.ajax({
            type: "get",
            url: route("viewForeignCapitalInfo"),
            data: data,
            dataType: "json",
            success: function (res) {
                console.log(res.foreignCapitalInfo);
                $('#foreigncapitalselect').val(res.foreignCapitalInfo.type);
                $('#capitalFrom').val(res.foreignCapitalInfo.CapitalBroughtDateFrom);
                $('#capitalTo').val(res.foreignCapitalInfo.CapitalBroughtDateTo);
                $('#year').val(res.foreignCapitalInfo.capital_brought_year);
                $('#month').val(res.foreignCapitalInfo.capital_brought_month);

            }
        });
    });
});
