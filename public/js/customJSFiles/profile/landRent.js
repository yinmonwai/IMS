$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    $(".addlandRent").click(function (e) {
        $(".addlandRent").attr("disabled", true);
        e.preventDefault();
        var data = {
            landRentId:$("#landRentId").val(),
            leaseStartDate: $("#landRentFrom").val(),
            leaseEndDate: $("#landRentTo").val(),
            leasePeriod: [
                $("#leasePeriod_year").val(),
                $("#leasePeriod_month").val(),
                $("#leasePeriod_date").val(),
            ],
            information: $("#landRentInformation").val(),
            proposal_land_id: $("#land_land_id").val(),
            // 'region_id':$('#regionLandSelect').val(),
            // 'district_id':$('#districtLandSelect').val(),
            // 'township_id':$('#townshipLandSelect').val(),
            // 'DetailAddress':$('#landAddress').val(),
            // 'businessZone_id':$('#businessZone').val(),
            // 'landAreaAcres':$('#landArea').val(),
            // 'landType':$('#landType').val(),
            // 'paymentType':$('#paymentType').val(),
            // 'leasePriceOneYear':$('#landLeasePriceYear').val(),
            // 'currency_id':$('#currency_id').val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: route('addLandRent'),
            data: data,
            dataType: "json",
            success: function (response) {
                $(".addlandRent").attr("disabled", null);
                console.log("this is addLandRent", response);
                if (response.status == 400) {
                    $("#errorLandRent").html(
                        "<ul class='alert alert-danger alert-dismissible'></ul>"
                    );
                    $.each(response.errors, function (key, err_values) {
                        console.log(err_values);
                        $("#errorLandRent ul").append(
                            "<li>" + err_values + "</li>"
                        );
                    });
                    $("#errorLandRent ul").append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                    );

                } else {
                    $("#errorLandRent").html("");
                    alert(response.message);
                    $("#LandRentModal").modal("hide");
                    $("#LandRentModal").find("input").val("");
                    $("#landRentInformation").val("");
                    fetchLandRent();
                }
            },
            error: function (response) {
                $(".addlandRent").attr("disabled", null);
                console.log(response);
            },
        });
    });
    $("#LandRentModal").on("hidden.bs.modal", function () {
        $("#errorLandRent").html("");
        $("#LandRentModal").find("input").val("");
        $("#landRentInformation").val("");
        $(".addlandRent").html('Save');
    });

    async function fetchLandRent() {
        const res = await $.get(
            route("getLandRent", { id: landDiv.dataset.id })
        );
        const html = res.landRents.length
            ? landrenttable(res.landRents, res.profile.status)
            : noDataHTML;
        $("#LandRentTable").html(html);
    }

    $(document).on("click", ".delete_landRent", function (e) {
        e.preventDefault();
        var toDelLandRent = $(this).val();
        if (confirm("Are you sure you want to delete")) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });
            $.ajax({
                type: "delete",
                url: route('deleteLandRent'),
                data: { toDelLandRent: toDelLandRent },
                success: function (response) {
                    alert(response.message);
                    fetchLandRent();
                },
            });
        }
    });

    $(document).on("click","#viewLandRentBtn",function(e){

        e.preventDefault();

        $('#landRentId').val($(this).val());
        $(".addlandRent").html('Update');

        var data = {
            id: $(this).val()
        };
        $.ajax({
            type: "get",
            url: route("viewLandRentInfo"),
            data: data,
            dataType: "json",
            success: function (res) {
                console.log(res.landRents);

                var leasePeriod = res.landRents.leasePeriod.split(",");
                var year = leasePeriod[0];
                var month = leasePeriod[1];
                var day = leasePeriod[2];

                $('#leasePeriod_year').val(year);
                $('#leasePeriod_month').val(month);
                $('#leasePeriod_date').val(day);

                $('#landRentInformation').val(res.landRents.information);
                $('#landRentFrom').val(res.landRents.leaseStartDate);
                $('#landRentTo').val(res.landRents.leaseEndDate);
            }
        });
    });
});
