$(document).ready(function () {
    const noDataHTML =
        '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    var modal = $("#ProductModal");
    fetchProduct();

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $(".btnUpdateProduct").click(function (event) {
        let formData = new FormData($("#productForm")[0]);
        $.ajax({
            url: updateProductRatio,
            type: "POST",
            dataType: "json",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                $("#myTableProduct").DataTable().clear();
                alert(res.message);
                modal.modal("hide");
                fetchProduct();
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    $(document).on("click", ".editProductBtn", function (e) {
        e.preventDefault();
        var id = $(this).val();
        $("#product_id").val(id);

        $.ajax({
            url: editProductRatio,
            type: "get",
            dataType: "json",
            data: { id: id },
            success: function (res) {
                $(".PhsCode_id option").removeAttr("selected");
                $(".countrySelect option").removeAttr("selected");
                modal.find(".modal-body #product_id").val(res.data.id);
                modal
                    .find(".modal-body .Pdescription")
                    .val(res.data.Description);
                modal
                    .find(".code" + res.data.proposalHsCode_id)
                    .attr("selected", true);
                modal.find(".modal-body .PBrand").val(res.data.Brand);
                $.each(res.countries, function (index, val) {
                    modal.find("#productCountry" + val).attr("selected", true);
                });
                $(".exportType option").removeAttr("selected");
                modal
                    .find(".export" + res.data.ExportType)
                    .attr("selected", true);
                $(".btnUpdateProduct").show();
                modal.modal("show");
            },
            error: function (res) {
                console.log(res);
            },
        });
    });

    function fetchProduct() {
        $.ajax({
            url: fetchProductRatio,
            type: "GET",
            dataType: "json",
            success: function (res) {
                $("#productBody").html("");
                if (res.data.length == 0) {
                    $("#productBody").append(noDataHTML);
                } else {
                    var i = 1;
                    var table = $("#myTableProduct").DataTable();
                    $.each(res.data, function (key, val) {
                        var country = "";
                        if (val.country_id != null) {
                            var countryArr = val.country_id.split(",");
                            $.each(countryArr, function (index, val) {
                                console.log(val);
                                console.log(
                                    $("#productCountry" + val + "").text()
                                );
                                //console.log($('.productCountry'+val+'').text());
                                country =
                                    country +
                                    $("#productCountry" + val + "").text() +
                                    ",";
                                console.log(country);
                            });
                        } else {
                            country = "-";
                        }
                        var row =
                            "<tr>\
							<td>" +
                            i++ +
                            "</td>\
			  			<td>" +
                            val.Description +
                            "<br>" +
                            val.code +
                            "</td>\
	            <td>" +
                            val.Brand +
                            "</td>\
	            <td>" +
                            country +
                            "</td>\
	            <td>" +
                            val.ExportTypeMM +
                            '</td>\
			  			<td><button class="btn btn-warning editProductBtn btn-sm" type="button" value="' +
                            val.id +
                            '" ><i class="fas fa-edit"></i></button>\
			  			</td></tr>';
                        table.row.add($(row)).draw();
                    });
                }
            },
            error: function (res) {
                console.log(res);
            },
        });
    }
});
