$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    getConstructionInfo();

    let profile
    function getConstructionInfo() {
        let constructionTable = "";
        $.ajax({
            type: "get",
            url: route('fetchConstructionInfo'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                profile = response.profile;
                if (response.constructionPeriod.length !== 0) {
                    $("#constructionTable").html("");
                    // todo
                    $('.duplicated_construction_period').toggleClass('d-none', !profile.hasDuplicatedConstruction)
                    // todo
                    $('.phase_construction_period').toggleClass('d-none', !profile.phaseMissing)

                    const labels = {
                        0: {en: 'As Per Proposal', mm: 'မူလ'},
                        1: {en: 'First Time Extenstion', mm: 'ပထမအကြိမ်'},
                        2: {en: 'Second Times Extenstion', mm: 'ဒုတိယအကြိမ်'},
                        3: {en: 'Another Extension', mm: 'ထပ်တိုး'},
                    }

                    $.each(response.constructionPeriod, function (key, item) {
                        constructionTable += `<tr>`;
                        constructionTable += `<td class="phase-info">${item.phase ? `Phase ${item.phase}` : '-'}</td>`;
                        constructionTable += `<td><span class="mm">${labels[item.ApplyTimes].mm}</span><span class="en">${labels[item.ApplyTimes].en}</span></td>`;
                        constructionTable += `<td>${item.construction_date_from}</td>
													<td>${item.construction_date_to}</td>`;
                        constructionTable += `<td>${formatPeriod(item.ConstructionYear,item.ConstructionMonth,item.ConstructionDay)}</td>`;
                        if (profile.status != 2) {
                            constructionTable += `<td><button class="btn btn-warning edit_construction btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#construction_info" value="${item.id}"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger delete_construction btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>`;
                        }
                        $("#constructionTable").html(constructionTable);
                    });
                } else {
                    constructionTable = noDataHTML;
                    $("#constructionTable").html(constructionTable);
                }
                $(myForm.is_phase_construction).trigger('change')
            },
        });
    }
    $(document).on("click", ".delete_construction", function (e) {
        e.preventDefault();
        var construction_id = $(this).val();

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
                url: route('deleteConstructionInfo'),
                data: { construction_id: construction_id },
                success: function (response) {
                    getConstructionInfo();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // construction add

    $(document).on("submit", "#addConstructionInfo", function (e) {
        $("#constructionPeriodButton").attr("disabled", true);
        e.preventDefault();
        let formData = new FormData($("#addConstructionInfo")[0]);
        formData.append(conEndDate.name, conEndDate.value);
        formData.append('is_phase_construction', myForm.is_phase_construction.value);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: route('addConstructionInfo'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $("#constructionPeriodButton").attr("disabled", null);
                if (response.status == 400) {
                    $("#errorConstruction").html(
                        "<ul class='alert alert-danger alert-dismissible'></ul>"
                    );
                    $.each(response.errors, function (key, err_values) {
                        $("#errorConstruction ul").append(
                            "<li>" + err_values + "</li>"
                        );
                    });
                    $("#errorConstruction ul").append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" ></button>'
                    );
                } else {
                    $("#errorConstruction").html("");
                    $("#errorConstruction").removeClass("alert alert-danger");
                    $("#construction_info").modal("hide");
                    getConstructionInfo();
                    alert(response.message);
                    $("#construction_info").find("input").val("");
                    $("#construction_info").find("select").val("");
                }
            },
            error: function (response) {
                $("#constructionPeriodButton").attr("disabled", null);
                console.log(response);
            },
        });
    });
    $("#construction_info").on("hidden.bs.modal",function(){
        $("#construction_info").find("input").val("");
        $("#construction_info").find("select").val("");
        $("#errorConstruction").html("");
        $("#constructionPeriodButton").html("Save Changes");
        $("#con_id").val("");
    });
    $(document).on("click", ".edit_construction", function (e) {
        e.preventDefault();
        var construction_id = $(this).val();
        $('#con_id').val(construction_id);
        $("#constructionPeriodButton").html("Update");
        $.ajax({
            type: "GET",
            url:  route('getindiconstruction', {construction: construction_id}),
            dataType: "json",
            success: function (response) {
                $(addConstructionInfo.phase).val(response.phase);
                $("#constructionType").select().val(response.ApplyTimes).trigger("change");
                $("#conStartDate").val(response.construction_date_from);
                $("#conEndDate").val(response.construction_date_to);
                $("#conYear").val(response.ConstructionYear);
                $("#conMonth").val(response.ConstructionMonth);
                $("#conDay").val(response. ConstructionDay);
            },
        });
    });

    $(myForm.is_phase_construction).change(function () {
        const value = Boolean(+myForm.is_phase_construction.value)
        $('.phase-info').toggle(value)
        $('.phase_construction_period').toggleClass('d-none', !profile?.phaseMissing && !value)
        $('.duplicated_construction_period').toggleClass('d-none', value || !profile?.hasDuplicatedConstruction)
    }).trigger('change')
});
