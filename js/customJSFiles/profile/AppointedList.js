$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    getAppointedEmpList();

    function getAppointedEmpList() {
        let appointedListTable = "";
        $.ajax({
            type: "get",
            url: getAppointedEmployee,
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
                            <td>
                                <span class="eng">${
                                    item.stay_extension.StayExtension
                                }</span>
                                <span class="mm">${
                                    item.stay_extension.StayExtensionMM
                                }</span>
                            </td>
                            <td>${item.position.PositionName}</td>
                            <td>${item.PassportNo}</td>
                            <td>${item.nationality.NationalityName}</td>
                            <td class="${
                                profileStatus == 2 ? "d-none" : ""
                            }"><button class="btn btn-warning btn-sm me-2 edit_appointedLabour" type="button" data-bs-toggle="modal" data-bs-target="#appointed_list" value="${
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
                url: deleteAppointedEmployee,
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
        $("#empSubmit").html("Update");
        $("#labourId").val($(this).val());
        $.ajax({
            type: "GET",
            url: getIndividualEmployee,
            data: { appointedLabour_id: appointedLabour_id },
            dataType: "json",
            success: function (response) {
                let labour_attachment = "";
                if (response.status == 404) {
                    $("#success_message").html("");
                    $("#success_message").addClass("alert alert-danger");
                    $("#success_message").text(response.message);
                } else {
                    console.log(response.appointedLabour);
                    $("#appointed-letter-attach").removeAttr("required");
                    $("#labour-notry-attach").removeAttr("required");
                    $("#passportAtt").removeAttr("required");
                    $("#pledge-allegiance-attach").removeAttr("required");

                    $("#empName").val(response.appointedLabour.LabourName);
                    $("#phoneNo").val(response.appointedLabour.phone);
                    $("#empEmail").val(response.appointedLabour.email);
                    $("#empPassport").val(response.appointedLabour.PassportNo);
                    $("#empDob").val(response.appointedLabour.DateOfBirth);
                    $("#empGender").val(response.appointedLabour.gender);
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
                        .val(response.appointedLabour.nationality_id)
                        .trigger("change");
                    $("#empWorkPermit").val(
                        response.appointedLabour.stayExtension_id
                    );
                    $("#empMicFrom").val(
                        response.appointedLabour.StartWorkingDate
                    );
                    $("#empMicTo").val(response.appointedLabour.EndWorkingDate);

                    $("#empMarital").val(
                        response.appointedLabour.MartialStatus
                    );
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
                        .val(response.appointedLabour.country_id)
                        .trigger("change");

                    $("#empPosition").val(response.appointedLabour.position_id);
                    $("#empSalary").val(response.appointedLabour.CurrentSalary);
                    $("#empCurrency").val(response.appointedLabour.currency_id);

                    $("#empLocalAddress").val(
                        response.appointedLabour.LocalAddress
                    );
                    $("#empForeignAddress").val(
                        response.appointedLabour.ForeignAddress
                    );

                    $("#empApprovalLetter").val(
                        response.appointedLabour.LocalAddress
                    );
                    $("#comission-approval-date").val(
                        response.appointedLabour.ApproveDate
                    );

                    $("#empStayExtension").val(
                        response.appointedLabour.StayExtensionTime
                    );

                    labour_attachment = `<div class="border p-3">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <label for="">MIC မှ ခန့်အပ်စာ</label>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <a href="public${response.appointedLabour.MICPermitAttach}" class="btn btn-primary " target="_blank">View</a>             
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <label for="">ဝန်ထမ်းဓာတ်ပုံ</label>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <a href="public${response.appointedLabour.LabourPhotoAttach}" class="btn btn-primary " target="_blank">View</a>             
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col-6">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <label for="">နိုင်ငံကူးလက်မှတ် မိတ္တူ </label>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <a href="public${response.appointedLabour.PassportCopyAttach}" class="btn btn-primary " target="_blank">View</a>             
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <label for="">ကတိဝန်ခံချက်</label>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <a href="public${response.appointedLabour.PledgeAllegianceAttach}" class="btn btn-primary " target="_blank">View</a>             
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>`;
                    $("#labourAttachment").html("");
                    $("#labourAttachment").append(labour_attachment);
                }
            },
        });
    });

    // appointed add
    $(document).on("submit", "#addAppointedLabour", function (e) {
        $("#empSubmit").attr("disabled", true);
        e.preventDefault();
        let formData = new FormData($("#addAppointedLabour")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: addAppointedEmployee,
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                console.log("data ", response);
                $("#empSubmit").attr("disabled", null);
                if (response.status == 400) {
                    $("#errorAppointedLabour").html("");
                    $("#errorAppointedLabour").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorAppointedLabour").append(
                            "<li>" +
                                err_values +
                                '</li><span type="button" class="close" data-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else {
                    $("#errorAppointedLabour").html("");
                    $("#errorAppointedLabour").removeClass(
                        "alert alert-danger"
                    );
                    $("#appointed_list").modal("hide");
                    getAppointedEmpList();
                    alert(response.message);
                    $("#appointed_list").find("input").val("");
                    $("#appointed_list").find("select").val("");
                }
            },
            error: function (response) {
                $("#empSubmit").attr("disabled", null);
                console.log(response);
            },
        });
    });
});
