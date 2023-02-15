$(document).ready(function () {
    $("#landDiv").hide();
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    $(document).on("click", "#viewLandBtn", function (event) {
        event.preventDefault();

        $("#LandInd").hide();
        //$('#landDiv input[type="text"], select, textarea, input[type="date"], input[type="number"], input[type="email"]').attr("disabled", "disabled");

        var data = { id: $(this).val() };

        $.ajax({
            type: "get",
            url: route('fetchLandAdmin'),
            data: data,
            dataType: "json",
            success: function (res) {
                $("#landRentFrom").val(res.land["leaseStartDate"]);
                $("#landRentTo").val(res.land["leaseEndDate"]);
                $("#leasePeriod").val(res.land["leasePeriod"]);
                $(
                    ".landOwnerType option[value='" +
                        res.land["OwnerType"] +
                        "']"
                ).attr("selected", "selected");
                $("#landIndName").val(res.land["Name"]);
                $("#landIndNRC").val(res.land["NRC"]);
                $("#landIndPhone").val(res.land["phone"]);
                $("#landIndEmail").val(res.land["email"]);
                $("#landIndAddress").val(res.land["Address"]);
                $("#landComName").val(res.land["CompanyName"]);
                $("#landComReg").val(res.land["CompanyRegistrationNo"]);
                $("#landGovName").val(res.land["GovernmentName"]);
                $("#landAddress").val(res.land["Address"]);
                $("#landContactName").val(res.land["ContactName"]);
                $("#landContactPosition").val(res.land["ContactPosition"]);
                $("#landContactPhone").val(res.land["ContactPhone"]);
                $("#landContactEmail").val(res.land["ContactEmail"]);
                $(
                    "#regionLandSelect option[value='" +
                        res.land["region_id"] +
                        "']"
                ).attr("selected", "selected");
                $(
                    "#districtLandSelect option[value='" +
                        res.land["district_id"] +
                        "']"
                ).attr("selected", "selected");
                $(
                    "#townshipLandSelect option[value='" +
                        res.land["township_id"] +
                        "']"
                ).attr("selected", "selected");
                $("#landWard").val(res.land["ward"]);
                $("#landIndAddress").val(res.land["DetailAddress"]);
                $(".businessRegion option[value='" + res.regionId + "']").attr(
                    "selected",
                    "selected"
                );
                $("#businessZone").append(
                    `<option value="">${res.zone}</option>`
                );
                $("#landArea").val(res.land["landAreaAcres"]);
                $("#landType").val(res.land["landType"]);
                $("#landLeasePriceYear").val(res.land["leasePriceOneYear"]);
                $("#landLeasePriceMonth").val(res.land["leasePriceOneMonth"]);
                $("#rentTypes").val(res.land["rentTypes"]);

                if (res.land["OwnerType"] == "1") {
                    $("#LandInd").show();
                    $(".landGov").hide();
                    $(".landCompany").hide();
                } else if (res.land["OwnerType"] == "2") {
                    $("#LandInd").hide();
                    $(".landGov").hide();
                    $(".landCompany").show();
                } else if (res.land["OwnerType"] == "3") {
                    $("#LandInd").hide();
                    $(".landGov").show();
                    $(".landCompany").hide();
                }
                $("#buildingInfo").html("");
                if (res.buildings.length !== 0) {
                    let meter = "";
                    let floor = "";
                    $.each(res.buildings, function (key, item) {
                        if (item.meter == null) {
                            meter = "-";
                        } else {
                            meter = item.meter;
                        }

                        if (item.floor == null) {
                            floor = "-";
                        } else {
                            floor = item.floor;
                        }
                        $("#buildingInfo").append(
                            "<tr>\
                               <td>" +
                                item.qty +
                                "</td>\
                               <td>" +
                                item.feet +
                                "</td>\
                               <td>" +
                                meter +
                                "</td>\
                               <td>" +
                                floor +
                                "</td>\
                           </tr>"
                        );
                    });
                } else {
                    $("#buildingInfo").append(noDataHTML);
                }

                $("#landDiv").hide(400);
                $("#landDiv").show(600);
            },
        });
    });

    $("#cancelBtn").click(function () {
        $("#landDiv").hide(300);
        $("#landTable").show(600);
        $("#permitLandDiv").show(600);
    });
});
