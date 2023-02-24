$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    fetchBuildingInfo();
    $(".addBuildingInfo").click(function (e) {
        e.preventDefault();

        var data = {
            qty: $(".buildingInfoQty").val(),
            unit: $(".buildingUnit").val(),
            area: $(".buildingArea").val(),
            floor: $(".buildingInfoFloor").val(),
            land_id: $("#land_land_id").val(),
            building_id:$("#buildingId").val()
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: route('addBuildingInfo'),
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger">';
                    $.each(
                        response.errors,
                        (key, err_values) =>
                            (value += "<li>" + err_values + "</li>")
                    );
                    value +=
                        '<span type="button" class="close" data-bs-dismiss="alert" aria-label="Close" style="position:absolute;top:15px;right:15px;font-weight:bold;">X</span></ul>';
                    $("#errorBuilding").html(value);
                } else {
                    $("#errorBuilding").html("");
                    alert(response.message);
                    $("#building_info").modal("hide");
                    $("#building_info").find("input").val("");
                    fetchBuildingInfo();
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });

    $("#building_info").on("hidden.bs.modal", function(){
        $("#errorBuilding").html("");
        $("#building_info").find("input").val("");
        $(".buildingUnit").val("feet");
    });

    function fetchBuildingInfo() {
        $.ajax({
            type: "get",
            url: route('getBuildingInfo'),
            dataType: "json",
            success: function (response) {
                $("#buildingInfo").html("");

                if (response.buildingInfo.length !== 0) {
                    $.each(response.buildingInfo, function (key, item) {
                        console.log("building ", item.area);
                        if (item.land_id == $("#land_land_id").val()) {
                            console.log("aaaaa");
                            let building =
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
                                <td><button id="edit_buldingInfo" data-show-modal="building_info" class="btn btn-warning edit_buldingInfo btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="fas fa-edit"></i></button>&nbsp;&nbsp;<button class="btn btn-danger delete_buldingInfo btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td>\
                            </tr>';
                            console.log("build var ", building);
                            $("#buildingInfo").append(building);
                        }
                    });
                } else {
                    $("#buildingInfo").append(noDataHTML);
                }
            },
        });
    }
    $(document).on("click", ".delete_buldingInfo", function (e) {
        e.preventDefault();
        var buildingInfo = $(this).val();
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
                url: route('deleteBuildingInfo'),
                data: { buildingInfo: buildingInfo },
                success: function (response) {
                    alert(response.message);
                    fetchBuildingInfo();
                },
            });
        }
    });
    $(document).on('click','#edit_buldingInfo',function(e){
        e.preventDefault();

        $('#buildingId').val($(this).val());

        var data = {
            id: $(this).val()
        };
        $.ajax({
            type: "get",
            url: route("viewBuildingInfo"),
            data: data,
            dataType: "json",
            success: function (res) {
                console.log(res);
                $('.buildingInfoQty').val(res.buildingInfo.qty);
                $('.buildingInfoFloor').val(res.buildingInfo.floor);
                $('.buildingUnit').val(res.buildingInfo.unit);
                $('.buildingArea').val(res.buildingInfo.area);
            }
        });
    });
});
