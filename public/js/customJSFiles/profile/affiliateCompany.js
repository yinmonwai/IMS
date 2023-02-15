$(document).ready(function () {
    const noData =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

    fetchAffiliateCompany();
    $(".add_affiliate").click(function (e) {
        $(".add_affiliate").attr("disabled", true);
        e.preventDefault();

        var data = {
            affiliateName: $(".affiliateName").val(),
            affiliateCountry: $(".affiliateCountry").val(),
        };

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: route('addAffiliateCompany'),
            data: data,
            dataType: "json",
            error: (e) => {
                console.log(e);
            },
            success: function (response) {
                $(".add_affiliate").attr("disabled", null);
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger alert-dismissible">';
                    $.each(
                        response.errors,
                        (key, err_values) =>
                            (value += "<li>" + err_values + "</li>")
                    );
                    value +=
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></ul>';
                    $("#errorAffiliate").html(value);
                } else {
                    $("#errorAffiliate").html("");
                    alert(response.message);
                    $("#fellowInvestCom").modal("hide");
                    $(".affiliateCountry").val("").trigger("change");
                    $("#fellowInvestCom").find("input").val("");
                    fetchAffiliateCompany();
                }
            },
            error: function (response) {
                $(".add_affiliate").attr("disabled", null);
                console.log(response);
            },
        });
    });
    function fetchAffiliateCompany() {
        $.ajax({
            type: "get",
            url: route('getAffiliateCompany'),
            dataType: "json",
            success: function (response) {
                $(".affiliateComList").html("");
                if (response.affiliateCompany.length !== 0) {
                    let profileStatus = response.profile[0].status;
                    $.each(response.affiliateCompany, function (key, item) {
                        // console.log(response.affiliateCompany);
                        let companyData =
                            "<tr>\
                                    <td>" +
                            item.name +
                            "</td>\
                                    <td>" +
                            item.CountryName +
                            "</td>";
                        if (profileStatus != 2) {
                            companyData +=
                                '<td><button class="btn btn-danger delete_affiliate btn-sm" type="button" value="' +
                                item.id +
                                '" ><i class="far fa-trash-alt"></i></button></td></tr>';
                        } else {
                            companyData += "</tr>";
                        }
                        $(".affiliateComList").append(companyData);
                    });
                } else {
                    $(".affiliateComList").append(noData);
                }
            },
        });
    }
    $("#fellowInvestCom").on("hidden.bs.modal", function(){
        $("#errorAffiliate").html("");
        $(".affiliateCountry").val("").trigger("change");
        $("#fellowInvestCom").find("input").val("");

    });
    $(document).on("click", ".delete_affiliate", function (e) {
        e.preventDefault();
        var affiliateCom_id = $(this).val();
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
                url: route('deleteAffiliateCom'),
                data: { afflilateCom: affiliateCom_id },
                success: function (response) {
                    alert(response.message);
                    fetchAffiliateCompany();
                },
            });
        }
    });
});
