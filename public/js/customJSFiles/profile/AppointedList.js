$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    getAppointedEmpList();

    $("#appointed_list").on('hidden.bs.modal', function () {
        $("#empSubmit").html("Save");
        $("#appointed_list").find("form").get(0).reset();
        $("#appointed_list").find("select").trigger("change");
        $("#labourAttachment").addClass("d-none");
        $("#appointed-letter-attach").prop("required", true);
        $("#labour-notry-attach").prop("required", true);
        $("#passportAtt").prop("required", true);
        $("#pledge-allegiance-attach").prop("required", true);
        moreAttachAppendArea.innerHTML = '';
    });

    function getAppointedEmpList() {
        let appointedListTable = "";
        $.ajax({
            type: "get",
            url: route('getAppointedEmployee'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.appointedLabours.length !== 0) {
                    let profileStatus = response.profile[0].status;
                    $("#appointedListTable").html("");
                    var i = 1;
                    $.each(response.appointedLabours, function (key, item) {
                        appointedListTable += `<tr>
                            <td>${i++}</td>
                            <td>${item.LabourName}</td>
                            <td>${item.position.PositionName}</td>
                            <td>
                            <span class="en">${
                                item.stay_extension.StayExtension
                            }</span>
                            <span class="mm">${
                                item.stay_extension.StayExtensionMM
                            }</span>
                            </td>
                            <td>${item.PassportNo}</td>
                            <td>${item.nationality.NationalityName}</td>
                            <td class="${
                                profileStatus == 2 ? "d-none" : ""
                            }"><button class="btn btn-warning btn-sm edit_appointedLabour" type="button" data-bs-toggle="modal" data-bs-target="#appointed_list" value="${
                            item.id
                        }" ><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger delete_appointedLabour btn-sm" type="button" value="${
                                    item.id
                                }" ><i class="far fa-trash-alt"></i></button>
                            </td>
                                </tr>`;
                        $("#appointedListTable").html(appointedListTable);
                    });
                } else {
                    appointedListTable = noDataHTML;
                    $("#appointedListTable").html(appointedListTable);
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    }
    $(document).on("click", ".delete_appointedLabour", function (e) {
        e.preventDefault();
        var appointedLabour_id = $(this).val();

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
                url: route('deleteAppointedEmployee'),
                data: { appointedLabour_id: appointedLabour_id },
                success: function (response) {
                    getAppointedEmpList();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });
    $(document).on("click", ".edit_appointedLabour", function (e) {
        e.preventDefault();
        var appointedLabour_id = $(this).val();
        $("#labourAttachment").removeClass("d-none");
        $("#empSubmit").html("Update");
        $("#labourId").val($(this).val());
        $.ajax({
            type: "GET",
            url: route('getIndividualEmployee'),
            data: { appointedLabour_id: appointedLabour_id },
            dataType: "json",
            success: function (response) {
                let labour_attachment = "";
                const item = response.appointedLabour;
                item.media.forEach((m) => addMoreAttachment(m.id, m.name, m.original_url))

                $("#appointed-letter-attach").prop("required", false);
                $("#labour-notry-attach").prop("required", false);
                $("#passportAtt").prop("required", false);
                $("#pledge-allegiance-attach").prop("required", false);

                $("#empName").val(item.LabourName);
                $("#phoneNo").val(item.phone);
                $("#empEmail").val(item.email);
                $("#empPassport").val(item.PassportNo);
                $("#empDob").val(item.DateOfBirth);
                $("#empGender").val(item.gender);
                $("#empNationality")
                    .select2({
                        theme: "bootstrap-5",
                        width: $(this).data("width")
                            ? $(this).data("width")
                            : $(this).hasClass("w-100")
                            ? "100%"
                            : "style",
                        dropdownParent: "#appointed_list",
                    })
                    .val(item.nationality_id)
                    .trigger("change");
                $("#empWorkPermit").val(
                    item.stayExtension_id
                );
                $("#empMicFrom").val(item.StartWorkingDate);
                $("#empMicTo").val(item.EndWorkingDate);

                $("#empMarital").val(item.MartialStatus);
                $("#empCountry")
                    .select2({
                        theme: "bootstrap-5",
                        width: $(this).data("width")
                            ? $(this).data("width")
                            : $(this).hasClass("w-100")
                            ? "100%"
                            : "style",
                        dropdownParent: "#appointed_list",
                    })
                    .val(item.country_id)
                    .trigger("change");

                $("#empPosition").val(item.position_id);
                $("#empSalary").val(item.CurrentSalary);
                $("#empCurrency").val(item.currency_id);

                $("#empLocalAddress").val(
                    item.LocalAddress
                );
                $("#empForeignAddress").val(
                    item.ForeignAddress
                );

                $("#empApprovalLetter").val(
                    item.LocalAddress
                );
                $("#comission-approval-date").val(
                    item.ApproveDate
                );

                $("#empStayExtension").val(
                    item.StayExtensionTime
                );

                labour_attachment = `<div class="border p-3">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="row">
                                                        <div class="col-md-9">
                                                            <label for=""><span class="en">Appointed Letter (MIC Permit)
                                                            </span><span class="mm"> MIC မှ ခန့်အပ်စာ </span></label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <a href="${item.MICPermitAttach}" class="btn btn-primary " target="_blank">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="row">
                                                        <div class="col-md-9">
                                                            <label for=""><span class="en"> Labour's Photo </span><span
                                                            class="mm"> ဝန်ထမ်းဓာတ်ပုံ </span></label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <a href="${item.LabourPhotoAttach}" class="btn btn-primary " target="_blank">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6">
                                                    <div class="row">
                                                        <div class="col-md-9">
                                                            <label for=""><span class="en"> Passport Copy </span><span class="mm"> နိုင်ငံကူးလက်မှတ် မိတ္တူ </span></label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <a href="${item.PassportCopyAttach}" class="btn btn-primary " target="_blank">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="row">
                                                        <div class="col-md-9">
                                                            <label for=""><span class="en">Pledge of
                                                            Allegiance</span><span class="mm">ကတိဝန်ခံချက်</span></label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <a href="${item.PledgeAllegianceAttach}" class="btn btn-primary " target="_blank">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>`;
                $("#labourAttachment").html("");
                $("#labourAttachment").append(labour_attachment);
            },
        });
    });

    // appointed add
    $(document).on("submit", "#addAppointedLabour", function (e) {
        $("#empSubmit").prop("disabled", true);
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: route('addAppointedEmployee'),
            data: new FormData(this),
            contentType: false,
            processData: false,
            success: function (response) {
                $("#errorAppointedLabour").empty();
                $("#appointed_list").modal("hide");
                getAppointedEmpList();
                alert(response.message);
            },
            error: function (res) {
                $("#errorAppointedLabour")
                    .html(
                        '<ul class="alert alert-danger alert-dismissible"></ul>'
                    )
                    .find("ul")
                    .append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"/>',
                        ...$.map(
                            res.responseJSON.errors ?? [res.responseJSON.message],
                            (v) => `<li>${v}</li>`
                        )
                    );
            },
            complete() {
                $("#empSubmit").prop("disabled", false);
            },
        });
    });
});
