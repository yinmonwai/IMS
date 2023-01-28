$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchLand();
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    $("#landSave").click(function (e) {
        e.preventDefault();
        var data = {
            // 'landRentFrom': $('#landRentFrom').val(),
            // 'landRentTo': $('#landRentTo').val(),
            // 'leasePeriod': $('#leasePeriod').val(),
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
            landRegion: $("#regionLandSelect").val(),
            landDistrict: $("#districtLandSelect").val(),
            landTownship: $("#townshipLandSelect").val(),
            landSubtownship: $("#subtownshipSelect").val(),
            landWard: $("#landWard").val(),
            landAddress: $("#landAddress").val(),
            checkZone: $(".checkZone").val(),
            businessZone: $("#businessZone").val(),
            // 'landArea': $('#landArea').val(),
            // 'landType': $('#landType').val(),
            // 'landLeasePriceYear': $('#landLeasePriceYear').val(),
            // 'paymentType': $('#paymentType').val(),
            // 'currency_id': $('#currency').val(),
            // 'rentTypeCheck': document.querySelector('input[name=rentTypeCheck]:checked').value,
            otherRental: $("#others").val(),
            proposal_land_id: $("#land_land_id").val(),
        };
        // console.log("land id id ", data);
        $.ajax({
            type: "post",
            url: addLandInfo,
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    $("#landError").html(
                        "<ul class='alert alert-danger alert-dismissible'></ul>"
                    );
                    $.each(response.errors, function (key, err_values) {
                        $("#landError ul").append(
                            "<li>" +
                                (err_values || "Duplicate Original Land") +
                                "</li>"
                        );
                    });
                    $("#landError ul").append(
                        '<button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>'
                    );
                } else {
                    $("#landError").html("").removeClass("alert alert-danger");
                    $("#landDiv").hide();
                    $("#landTable").show(600);
                    $("#permitLandDiv").show(600);
                    landform.reset();
                    $("[form=landform]").trigger("change");
                    fetchLand();
                }
            },
            error: function (response) {
                // console.log(response);
            },
        });
    });
    $(document).on("click", ".viewLandBtn", function (event) {
        event.preventDefault();
        $("#landDiv .title").text("View Location");

        $("#LandInd").hide();
        //$("#buildingActionCol").addClass("d-none");
        // $('#buildingNewBtn').addClass('d-none');
        // $('#landSave').addClass('d-none');
        //$('#landDiv input[type="text"], select, textarea, input[type="date"], input[type="number"], input[type="email"]').attr("disabled", "disabled");

        var data = { id: $(this).val() };
        // console.log("this is view land btn id ", data);

        $.ajax({
            type: "get",
            url: viewLandInfo,
            data: data,
            dataType: "json",
            success: function (res) {
                let profileStatus = res.profile[0].status;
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
                $("#land_land_id").val(res.land["id"]);
                // $('#landRentFrom').val(res.land['leaseStartDate']);
                // $('#landRentTo').val(res.land['leaseEndDate']);
                // $('#leasePeriod').val(res.land['leasePeriod']);
                $(".landOwnerType").val(res.land["OwnerType"]);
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

                $("#subtownshipSelect").prop(
                    "_value",
                    res.land["subtownship_id"]
                );
                $("#townshipLandSelect").prop(
                    "_value",
                    res.land["township_id"]
                );
                $("#districtLandSelect").prop(
                    "_value",
                    res.land["district_id"]
                );
                $("#regionLandSelect")
                    .val(res.land["region_id"])
                    .trigger("change");

                $("#landWard").val(res.land["ward"]);
                $("#landAddress").val(res.land["DetailAddress"]);
                zoneYes.checked = res.land.businessZone_id != null
                businessZone._value = res.land.businessZone_id
                $(".businessRegion").val(res.regionId).trigger('change')
                $(zoneYes).trigger('change')
                // $('#landArea').val(res.land['landAreaAcres']);
                // $('#landType').val(res.land['landType']);
                // if(res.land['leasePriceOneYear'] != null){
                //     $('#landLeasePriceYear').val(res.land['leasePriceOneYear']);
                //     $('#paymentType option[value=1]').attr("selected", "selected");
                // }
                // if(res.land['leasePriceOneMonth'] != null){
                //     $('#landLeasePriceYear').val(res.land['leasePriceOneMonth']);
                //     $('#paymentType option[value=2]').attr("selected", "selected");
                // }
                // $('#currency option[value='+res.land["currency_id"]+']').attr('selected', 'selected');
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
                                item.area +
                                "</td>\
                               <td>" +
                                item.floor +
                                '</td>\
                               <td><button class="btn btn-danger delete_buldingInfo btn-sm" type="button" value="' +
                                item.id +
                                '" >\
                               <i class="far fa-trash-alt"></i></button></td>\
                           </tr>'
                        );
                    });
                } else {
                    $("#buildingInfo").append(noDataHTML);
                }

                $("#LandRentTable").html(
                    landrenttable(res.landRents, profileStatus)
                );

                $("#landAreaTable").html("");

                $.each(res.landAreas, function (key, item) {
                    let landInform = "";
                    let landTypeText = "";
                    let currency = item.currency_id == 1 ? "USD" : "MMK";
                    let payment =
                        item.paymentType == 1 ? "Per Year" : "Per Month";
                    // console.log("this is land inform data ", item.information);
                    switch (item.information) {
                        case 0:
                            landInform =
                                '<td><span class="mm">မူလ</span><span class="en d-none">As Per Proposal</span></td>';
                            break;

                        case 1:
                            landInform =
                                '<td><span class="mm">ပထမအကြိမ်</span><span class="en d-none">First Time Extenstion</span></td>';
                            break;

                        case 2:
                            landInform =
                                '<td><span class="mm">ဒုတိယအကြိမ်</span><span class="en d-none">Second Times Extenstion</span></td>';
                            break;

                        case 3:
                            landInform =
                                '<td><span class="mm">ထပ်တိုး</span><span class="en d-none">Another Extension</span></td>';
                            break;
                    }
                    // console.log("this is land inform ", landInform);

                    landTypeText = `<td>${item.landType}</td>`;

                    let landAreaData =
                        "<tr>" +
                        landInform +
                        "<td>" +
                        item.landAreaAcres +
                        "</td>" +
                        landTypeText +
                        "<td>" +
                        (item.leasePriceOneYear || item.leasePriceOneMonth) +
                        "</td>\
                    <td>" +
                        payment +
                        "</td>\
                    <td>" +
                        currency +
                        "</td>";

                    // if (profileStatus != 2) {
                    landAreaData +=
                        '<td><button class="btn btn-danger delete_landArea btn-sm" type="button" value="' +
                        item.id +
                        '" >\
                        <i class="far fa-trash-alt"></i></button></td></tr>';
                    // } else {
                    //     landAreaData += '</tr>';
                    // }

                    $("#landAreaTable").append(landAreaData);
                });

                $("#landDiv").hide(400);
                $("#landDiv").show(600);
            },
        });
    });

    $(document).on("click", "#deleteLandBtn", function (event) {
        event.preventDefault();

        var id = $(this).val();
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
                url: deleteLandInfo,
                data: { id: id },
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
            url: fetchLandInfo,
            dataType: "json",
            success: function (response) {
                $("#landInfo").empty();
                // console.log("res res res ", response);
                $.each(response.lands, function (key, item) {
                    // console.log("item.id ", item.id);
                    let finalLeaseDate = null;
                    let actions = `<td><button class="btn btn-danger btn-sm" type="button" value="${item.id}" id="deleteLandBtn"><i class="far fa-trash-alt"></i></button>
                        <button class="btn btn-info btn-sm viewLandBtn" type="button" value="${item.id}"><i class="fas fa-clipboard"></i></button></td>`;
                    let cells = "";

                    let leaseStartDate;
                    $.each(
                        response.firstLandLeases,
                        function (key, firstLandLease) {
                            if (firstLandLease.proposal_land_id == item.id) {
                                leaseStartDate = firstLandLease.leaseStartDate;
                            }
                        }
                    );
                    cells += `<td>${leaseStartDate ?? "-"}</td>`;

                    $.each(
                        response.lastLandLeases,
                        function (key, lastLandLease) {
                            if (lastLandLease.proposal_land_id == item.id) {
                                if (
                                    finalLeaseDate == null ||
                                    new Date(lastLandLease.leaseEndDate) >
                                        new Date(finalLeaseDate)
                                ) {
                                    finalLeaseDate = lastLandLease.leaseEndDate;
                                }
                            }
                        }
                    );

                    if (finalLeaseDate == null) {
                        $.each(
                            response.firstLandLeases,
                            function (key, firstLandLease) {
                                if (
                                    firstLandLease.proposal_land_id == item.id
                                ) {
                                    finalLeaseDate =
                                        firstLandLease.leaseEndDate;
                                }
                            }
                        );
                    }

                    // console.log("finalLeaseDate", finalLeaseDate);

                    cells += `<td>${finalLeaseDate ?? "-"}</td>
                    <td>${item.DetailAddress ?? "-"}</td>`;

                    let finalLandArea =
                        response.lastLandAreas
                            .filter((v) => v.proposal_land_id == item.id)
                            .sort(
                                (a, b) =>
                                    new Date(a.created_at) -
                                    new Date(b.created_at)
                            )
                            .pop() ??
                        response.firstLandAreas.find(
                            (v) => v.proposal_land_id == item.id
                        );

                    // console.log("finalLandArea ", finalLandArea);

                    cells += `<td>${finalLandArea?.landAreaAcres ?? "-"}</td>
                    <td>${finalLandArea?.leasePriceOneYear ?? "-"}</td>
                    <td>${finalLandArea?.leasePriceOneMonth ?? "-"}</td>
                    <td>${finalLandArea?.currency?.type ?? "-"}</td>`;

                    $("#landInfo").append(`<tr>${actions}${cells}</tr>`);
                });
            },
        });
    }

    /**
     * Investment Location Region (select)
     */

    $("#regionLandSelect").change(function (e) {
        e.preventDefault();
        $("#districtLandSelect")
            .prop("disabled", true)
            .html("<option value>Select District</option>")
            .val("")
            .trigger("change");
        if (!this.value) return;

        var data = { region_id: this.value };

        $.ajax({
            type: "GET",
            url: "getDistrict",
            data: data,
            dataType: "JSON",
            success(res) {
                const select = $("#districtLandSelect")
                    .append(
                        res.map(
                            (v) =>
                                `<option value=${v.id}>${v.DistrictName}</option>`
                        )
                    )
                    .delay(200)
                    .prop("disabled", false);
                const value = select.prop("_value");
                value != null && select.val(value).trigger("change");
            },
        });
    });

    /**
     * Investmen Location District (select)
     */
    $("#districtLandSelect").change(function (e) {
        e.preventDefault();
        $("#townshipLandSelect")
            .prop("disabled", true)
            .html("<option value>Select Township</option>")
            .val("")
            .trigger("change");
        if (!this.value) return;
        var data = {
            district_id: this.value,
        };

        $.ajax({
            type: "GET",
            url: "getTownship",
            data: data,
            dataType: "JSON",
            success(res) {
                const select = $("#townshipLandSelect")
                    .prop("disabled", false)
                    .append(
                        res.map(
                            (v) =>
                                `<option value="${v.id}"${
                                    v.subtownships_count
                                        ? " data-subtownship"
                                        : ""
                                }>${v.TownshipName}</option>`
                        )
                    );
                const value = select.prop("_value");
                value != null && select.val(value).trigger("change");
            },
        });
    });

    $("#townshipLandSelect").change(async function (e) {
        e.preventDefault();
        $("#subtownshipSelect")
            .html("<option value>Select Subtownship</option>")
            .prop("disabled", true)
            .val("")
            .closest("#subtownshipWrapper")
            .hide();
        if (!this.value || !("subtownship" in this.selectedOptions[0].dataset))
            return;

        const res = await $.get({
            url: "getSubtownship",
            data: { township_id: this.value },
            dataType: "JSON",
        });
        // console.log(res);
        const select = $("#subtownshipSelect")
            .append(
                res.map(
                    (v) =>
                        `<option value="${v.id}">${v.subtownship_name}</option>`
                )
            )
            .prop("disabled", false);
        select.closest("#subtownshipWrapper").show();
        const value = select.prop("_value");
        console.log(value);
        value != null && select.val(value);
    });

    $("#btnAdd").click(function () {
        $("#landDiv").show(600).find("input, textarea").val("");
        $("#landDiv").find("select").prop('selectedIndex', 0);
        $("#landDiv .title").text("New Location");
        $("#buildingInfo, #LandRentTable, #landAreaTable").empty();
        landform.reset();
        $("[form=landform]").trigger("change");

        $.ajax({
            type: "get",
            url: route("initialLandInfo"),
            dataType: "json",
            success: function (response) {
                for (let land_id of document.getElementsByClassName(
                    "land_id"
                )) {
                    console.log(response.newLand.id);
                    land_id.value = response.newLand.id;
                }
                $("#cancelBtn").val(response.newLand.id);
            },
        });
    });
    $("#cancelBtn").click(function () {
        $.ajax({
            type: "post",
            url: route("cancleLandInfo"),
            data: {
                id: $("#cancelBtn").val(),
            },
            dataType: "json",
            success: function (response) {
                console.log(response);
            },
        });
        $("#landDiv").hide(300);
        $("#landTable").show(600);
        $("#permitLandDiv").show(600);
    });
    $('input[name="otherCheck"]').change(function (event) {
        if ($("#otherYes").is(":checked")) {
            $("#otherRental").removeClass("d-none");
        } else {
            $("#others").val("");
            $("#otherRental").addClass("d-none");
        }
    });
    $('input[name="rentTypeCheck"]').change(function () {
        if ($("#buildingCheck").is(":checked")) {
            $("#buildingTable").removeClass("d-none");
        } else {
            $("#buildingTable").addClass("d-none");
        }
    });
    $('input[name="checkZone"]').change(function () {
        if ($("#zoneYes").is(":checked")) {
            $("#zoneDiv").removeClass("d-none");
        } else {
            $("#zoneDiv").addClass("d-none");
        }
    });

    $('.businessRegion').change(function(e) {
        e.preventDefault();
        if ($(this).val() != '') {
            var select = $(this).val();
            var businessZone = '';
            $.ajax({
                type: "get",
                url: fetchBusinessZone,
                data: {
                    select: select
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.businessZone);
                    if (response.businessZone.length !== 0) {
                        $.each(response.businessZone, function(key, item) {
                            businessZone +=
                                `<option value="${item.id}"> ${item.name}</option>`
                        });
                        $('.businessZone').removeAttr('disabled');
                        $('.businessZone').html(businessZone)
                        const value = self.businessZone._value
                        value != null && (self.businessZone.value = value)
                        delete self.businessZone._value
                    } else {
                        businessZone = `<option value=""> ဇုန်မရှိသေးပါ</option>`;
                        $('.businessZone').html(businessZone);
                        $(".businessZone").attr('disabled', 'true');
                    }
                }
            })
        } else {
            businessZone = `<option value=""> </option>`;
            $('.businessZone').html(businessZone);
            $(".businessZone").attr('disabled', 'true');
        }
    });
});

function landrenttable(landRents, profileStatus) {
    let rows = "";
    $.each(landRents, (key, item) => {
        let landInform = "";
        let [year, month, day] = item.leasePeriod.split(",");
        let period = formatDateMM({ year, month, day });

        switch (item.information) {
            case 0:
                landInform =
                    '<td><span class="mm">မူလ</span><span class="en d-none">As Per Proposal</span></td>';
                break;

            case 1:
                landInform =
                    '<td><span class="mm">ပထမအကြိမ်</span><span class="en d-none">First Time Extenstion</span></td>';
                break;

            case 2:
                landInform =
                    '<td><span class="mm">ဒုတိယအကြိမ်</span><span class="en d-none">Second Times Extenstion</span></td>';
                break;

            case 3:
                landInform =
                    '<td><span class="mm">ထပ်တိုး</span><span class="en d-none">Another Extension</span></td>';
                break;
        }

        let landRentData =
            "<tr>" +
            landInform +
            "<td>" +
            item.leaseStartDate +
            "</td>\
                            <td>" +
            item.leaseEndDate +
            "</td>\
                            <td>" +
            period +
            "</td>";
        if (profileStatus != 2) {
            landRentData +=
                '<td><button class="btn btn-danger delete_landRent btn-sm" type="button" value="' +
                item.id +
                '" >\
            <i class="far fa-trash-alt"></i></button></td></tr>';
        } else {
            landRentData += "</tr>";
        }
        rows += landRentData;
    });
    return rows;
}
