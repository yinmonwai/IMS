$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchDirector();
    // console.log(directorGet);
    // <td class=""><button class="btn btn-danger delete_director btn-sm" type="button" value="'+item.id+'" ><i class="far fa-trash-alt"></i></button></td>\
    function fetchDirector() {
        $.ajax({
            type: "get",
            url: route('getDirector'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                $("#directorList").html("");
                if (response.director.length != 0) {
                    let profileStatus = response.profile[0].status;
                    let localAddress = "";
                    let foreignAddress = "";
                    $.each(response.director, function (key, item) {
                        let directorData =
                            "<tr>\
								<td>" +
                            item.name +
                            "</td>\
								<td>" +
                            item.phone +
                            "</td>\
								<td>" +
                            item.email +
                            "</td>\
								<td>" +
                            item.nationality +
                            "</td>\
								<td>" +
                            item.nrcandpassport +
                            "</td>\
								<td>" +
                            item.address +
                            "</td>";

                        if (profileStatus != 2) {
                            directorData +=
                                '<td><button class="btn btn-danger delete_director btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td> </tr>';
                        } else {
                            directorData += "</tr>";
                        }

                        $("#directorList").append(directorData);
                    });
                } else {
                    $("#directorList").append(noDataHTML);
                }
            },
        });
    }
    $(document).on("click", ".delete_director", function (e) {
        e.preventDefault();
        var director_id = $(this).val();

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
                url: route('deleteDirector'),
                data: { deleteDirector: director_id },
                success: function (response) {
                    fetchDirector();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // diretor add
    $(".addDirector").click(function (e) {
        $(".addDirector").attr("disabled", true);
        // console.log($('.directorNationality').val());
        e.preventDefault();
        var data = {
            name: $(".directorName").val(),
            phone: $(".directorPhone").val(),
            email: $(".directorEmail").val(),
            address: $(".directorAddress").val(),
            nationality: $(".directorNationality").val(),
            nrcandpassport: $(".directorNrcandPass").val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(data);
        $.ajax({
            type: "post",
            url: route('addDirector'),
            data: data,
            dataType: "json",
            success: function (response) {
                $(".addDirector").attr("disabled", null);
                if (response.status == 400) {
                    $("#errorDirector").html(
                        '<ul class="alert alert-danger alert-dismissible"></ul>'
                    );
                    $.each(response.errors, function (key, err_values) {
                        $("#errorDirector ul").append(
                            "<li>" + err_values + "</li>"
                        );
                    });

                    $("#errorDirector ul").append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                    );
                } else {
                    $("#errorDirector").html("");
                    $("#director_list").modal("hide");
                    alert(response.message);
                    $("#director_list").find("input").val("");
                    $("#director_list").find("textarea").val("");
                    $("#dirnationality").val("");
                    fetchDirector();
                }
            },
            error: function (response) {
                $(".addDirector").attr("disabled", null);
                console.log(response);
            },
        });
    });
    $("#director_list").on("hidden.bs.modal", function(){
        $("#errorDirector").html("");
        $("#director_list").find("input").val("");
        $("#director_list").find("textarea").val("");
        $("#dirnationality").val("");

    });

    $(document).on("click", ".show_showDirectorList", function (e) {
        alert("Director List");
    });
});
