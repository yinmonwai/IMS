$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    fetchBuilding();
    fetchLand();
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $(".addBuildingInfo").click(function (e) {
        $(".addBuildingInfo").attr("disabled", true);
        e.preventDefault();
        var data = {
            qty: $(".buildingInfoQty").val(),
            unit: $(".buildingUnit").val(),
            area: $(".buildingArea").val(),
            floor: $(".buildingInfoFloor").val(),
        };

        $.ajax({
            type: "post",
            url: addBuildingAmend,
            data: data,
            dataType: "json",
            success: function (response) {
                $(".addBuildingInfo").attr("disabled", null);
                if (response.status == 400) {
                    $("#errorBuilding").html("");
                    $("#errorBuilding").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorBuilding").append(
                            "<li>" +
                                err_values +
                                '</li><span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span>'
                        );
                    });
                } else {
                    $("#errorBuilding").html("");
                    alert(response.message);
                    $("#building_info").modal("hide");
                    $("#building_info").find("input").val("");
                    fetchBuilding();
                }
            },
            error: function (response) {
                $(".addBuildingInfo").attr("disabled", null);
                console.log(response);
            },
        });
    });

    function fetchBuilding() {
        $.ajax({
            type: "get",
            url: fetchBuildingAmend,
            dataType: "json",
            success: function (response) {
                $("#buildingInfo").html("");

                if (response.buildingInfo.length !== 0) {
                    $.each(response.buildingInfo, function (key, item) {
                        $("#buildingInfo").append(
                            "<tr>\
                               <td>" +
                                item.qty +
                                "</td>\
                               <td>" +
                                item.unit +
                                "</td>\
                               <td>" +
                                item.area +
                                "</td>\
                               <td>" +
                                item.floor +
                                '</td>\
                               <td><button class="btn btn-danger delete_buldingInfo btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                           </tr>'
                        );
                    });
                } else {
                    $("#buildingInfo").append(noDataHTML);
                }
            },
        });
    }
    $(document).on("click", ".delete_buldingInfo", function (e) {
        e.preventDefault();
        var id = $(this).val();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                type: "delete",
                url: deleteBuildingAmend,
                data: { id: id },
                success: function (response) {
                    alert(response.message);
                    fetchBuilding();
                },
            });
        }
    });

    $("#landSave").click(function (e) {
        e.preventDefault();
        var data = {
            landRentFrom: $("#landRentFrom").val(),
            landRentTo: $("#landRentTo").val(),
            leasePeriod: $("#leasePeriod").val(),
            landOwnerType: $("#landOwnerType").val(),
            landIndName: $("#landIndName").val(),
            landIndNRC: $("#landIndNRC").val(),
            landIndPhone: $("#landIndPhone").val(),
            landIndEmail: $("#landIndEmail").val(),
            landComName: $("#landComName").val(),
            landComReg: $("#landComReg").val(),
            landGovName: $("#landGovName").val(),
            landIndAddress: $("#landIndAddress").val(),
            landContactName: $("#landContactName").val(),
            landContactPosition: $("#landContactPosition").val(),
            landContactPhone: $("#landContactPhone").val(),
            landContactEmail: $("#landContactEmail").val(),
            landRegion: $("#region-land").val(),
            landDistrict: $("#district-land").val(),
            landTownship: $("#township-land").val(),
            landWard: $("#landWard").val(),
            landAddress: $("#landAddress").val(),
            checkZone: $(".checkZone").val(),
            businessZone: $("#businessZone").val(),
            landArea: $("#landArea").val(),
            landType: $("#landType").val(),
            landLeasePriceYear: $("#landLeasePriceYear").val(),
            paymentType: $("#paymentType").val(),
            currency_id: $("#currency").val(),
            rentTypeCheck: document.querySelector(
                "input[name=rentTypeCheck]:checked"
            ).value,
            otherRental: $("#others").val(),
        };

        $.ajax({
            type: "post",
            url: addLandFormInfo,
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#landError").html("");
                    $("#landError").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#landError").append("<li>" + err_values + "</li>");
                    });
                } else {
                    $("#landError").html("");
                    $("#landError").removeClass("alert alert-danger");
                    $("#landDiv").hide();
                    $("#landTable").show(600);
                    $("#permitLandDiv").show(600);
                    fetchLand();
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
    $(document).on("click", "#viewLandBtn", function (event) {
        event.preventDefault();

        $("#LandInd").hide();
        $("#buildingActionCol").addClass("d-none");
        $("#buildingNewBtn").addClass("d-none");
        $("#landSave").addClass("d-none");
        //$('#landDiv input[type="text"], select, textarea, input[type="date"], input[type="number"], input[type="email"]').attr("disabled", "disabled");

        var data = {
            id: $(this).val(),
            showId: $(this).data("id"),
        };
        console.log(data);
        $.ajax({
            type: "get",
            url: viewLandFormInfo,
            data: data,
            dataType: "json",
            success: function (res) {
                if (res.land["rentTypes"] == "1") {
                    $("#landCheck").prop("checked", true);
                    $("#buildingTable").addClass("d-none");
                } else {
                    $("#buildingCheck").prop("checked", true);
                    $("#buildingTable").removeClass("d-none");
                }
                if (res.land["otherRental"] != null) {
                    $("#otherYes").prop("checked", true);
                    $("#otherRental").removeClass("d-none");
                } else {
                    $("#otherNo").prop("checked", true);
                    $("#otherRental").addClass("d-none");
                }

                $("#landRentFrom").val(res.land["leaseStartDate"]);
                $("#landRentTo").val(res.land["leaseEndDate"]);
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
                    "#region-land option[value='" + res.land["region_id"] + "']"
                ).attr("selected", "selected");
                $(
                    "#district-land option[value='" +
                        res.land["district_id"] +
                        "']"
                ).attr("selected", "selected");
                $(
                    "#township-land option[value='" +
                        res.land["township_id"] +
                        "']"
                ).attr("selected", "selected");
                $("#landWard").val(res.land["ward"]);
                $("#landAddress").val(res.land["DetailAddress"]);
                if (res.zone != null) {
                    $("#zoneDiv").removeClass("d-none");
                    $(
                        ".businessRegion option[value='" + res.regionId + "']"
                    ).attr("selected", "selected");
                    $("#businessZone").append(
                        `<option value="">${res.zone}</option>`
                    );
                    $("#zoneYes").prop("checked", true);
                } else {
                    $("#zoneDiv").addClass("d-none");
                    $("#zoneNo").prop("checked", true);
                }
                $("#landArea").val(res.land["landAreaAcres"]);
                $("#landType").val(res.land["landType"]);
                if (res.land["leasePriceOneYear"] != null) {
                    $("#landLeasePriceYear").val(res.land["leasePriceOneYear"]);
                    $("#paymentType option[value=1]").attr(
                        "selected",
                        "selected"
                    );
                }
                if (res.land["leasePriceOneMonth"] != null) {
                    $("#landLeasePriceYear").val(
                        res.land["leasePriceOneMonth"]
                    );
                    $("#paymentType option[value=2]").attr(
                        "selected",
                        "selected"
                    );
                }
                $(
                    "#currency option[value=" + res.land["currency_id"] + "]"
                ).attr("selected", "selected");
                $("#others").val(res.land["otherRental"]);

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
                    $.each(res.buildings, function (key, item) {
                        $("#buildingInfo").append(
                            "<tr>\
                               <td>" +
                                item.qty +
                                "</td>\
                               <td>" +
                                item.unit +
                                "</td>\
                               <td>" +
                                item.width +
                                "</td>\
                               <td>" +
                                item.height +
                                "</td>\
                               <td>" +
                                item.floor +
                                "</td>\
                               <td></td>\
                           </tr>"
                        );
                    });
                } else {
                    $("#buildingInfo").append(noDataHTML);
                }

                $("#landDiv").hide(400);
                $("#landDiv").show(600);
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    $(document).on("click", "#deleteLandBtn", function (event) {
        event.preventDefault();

        var id = $(this).val();
        var deleteId = $(this).data("id");

        console.log(deleteId);
        if (confirm("Are you sure you want to delete") == true) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });

            var data = {
                id: id,
                deleteId: deleteId,
            };
            $.ajax({
                type: "delete",
                url: deleteLandFormInfo,
                data: data,
                success: function (response) {
                    alert(response.message);
                    fetchLand();
                },
            });
        }
    });

    function fetchLand() {
        $.ajax({
            type: "get",
            url: fetchLandFormInfo,
            dataType: "json",
            success: function (response) {
                $("#landInfo").empty();
                $.each(response.oldLands, function (key, item) {
                    var currency = "";
                    if (item.currency_id == "1") {
                        currency = "$";
                    } else {
                        currency = "ကျပ်";
                    }
                    var price = 0;
                    if (item.leasePriceOneYear != null) {
                        price = item.leasePriceOneYear;
                    } else if (item.leasePriceOneMonth != null) {
                        price = item.leasePriceOneMonth;
                    }
                    $("#landInfo").append(
                        '<tr>\
                           <td><button class="btn btn-danger btn-sm" type="button" value="' +
                            item.id +
                            '" id="deleteLandBtn" data-id="1"><i class="far fa-trash-alt"></i></button>\
                           <button class="btn btn-info btn-sm" type="button" value="' +
                            item.id +
                            '" id="viewLandBtn" data-id="1"><i class="fas fa-clipboard"></i></button></td>\
                           <td>' +
                            item.leaseStartDate +
                            "</td>\
                           <td>" +
                            item.leaseEndDate +
                            "</td>\
                           <td>" +
                            item.leasePeriod +
                            "</td>\
                           <td>" +
                            item.DetailAddress +
                            "</td>\
                           <td>" +
                            item.landAreaAcres +
                            "</td>\
                           <td>" +
                            price +
                            " " +
                            currency +
                            "</td>\
                       </tr>"
                    );
                });
                $.each(response.newLands, function (key, item) {
                    var currency = "";
                    if (item.currency_id == "1") {
                        currency = "$";
                    } else {
                        currency = "ကျပ်";
                    }
                    var price = 0;
                    if (item.leasePriceOneYear != null) {
                        price = item.leasePriceOneYear;
                    } else if (item.leasePriceOneMonth != null) {
                        price = item.leasePriceOneMonth;
                    }
                    $("#landInfo").append(
                        '<tr>\
                           <td><button class="btn btn-danger btn-sm" type="button" value="' +
                            item.id +
                            '" id="deleteLandBtn" data-id="2"><i class="far fa-trash-alt"></i></button>\
                           <button class="btn btn-info btn-sm" type="button" value="' +
                            item.id +
                            '" id="viewLandBtn" data-id="2"><i class="fas fa-clipboard"></i></button></td>\
                           <td>' +
                            item.leaseStartDate +
                            "</td>\
                           <td>" +
                            item.leaseEndDate +
                            "</td>\
                           <td>" +
                            item.leasePeriod +
                            "</td>\
                           <td>" +
                            item.DetailAddress +
                            "</td>\
                           <td>" +
                            item.landAreaAcres +
                            "</td>\
                           <td>" +
                            price +
                            " " +
                            currency +
                            "</td>\
                       </tr>"
                    );
                });
            },
        });
    }

    const regionSelectOffice = document.getElementById("region-land");
    const districtSelectOffice = document.getElementById("district-land");
    const townshipSelectOffice = document.getElementById("township-land");

    function createOpTag(value, text) {
        return `<option value='${value}'>${text}</option>`;
    }

    function regionDistrict(discticts) {
        districtSelectOffice.innerHTML = "<option value=''>Select</option>";
        for (var d of discticts) {
            districtSelectOffice.insertAdjacentHTML(
                "beforeend",
                createOpTag(d.id, d.name)
            );
        }
    }

    function distRelatedTownship(townships) {
        townshipSelectOffice.innerHTML = "<option value=''>Select</option>";
        for (var t of townships) {
            townshipSelectOffice.insertAdjacentHTML(
                "beforeend",
                createOpTag(t.id, t.name)
            );
        }
    }

    regionSelectOffice.addEventListener("change", (e) => {
        if (e.target.value === "") {
            districtSelectOffice.innerHTML = "<option value=''>Select</option>";
            townshipSelectOffice.innerHTML = "<option value=''>Select</option>";
            districtSelectOffice.disabled = true;
            townshipSelectOffice.disabled = true;
        } else {
            districtSelectOffice.disabled = false;
            regionDistrict(
                REGION_DISTRICT_TOWNSHIP.find((i) => i.id === e.target.value)
                    .districts
            );
        }
    });

    districtSelectOffice.addEventListener("change", (e) => {
        if (e.target.value === "" || regionSelectOffice.id === "") {
            townshipSelectOffice.innerHTML = "<option value=''>Select</option>";
            townshipSelectOffice.disabled = true;
        } else {
            townshipSelectOffice.disabled = false;
            const { districts } = REGION_DISTRICT_TOWNSHIP.find(
                (i) => i.id === regionSelectOffice.value
            );

            distRelatedTownship(
                districts.find((i) => i.id === e.target.value).townships
            );
        }
    });
});
