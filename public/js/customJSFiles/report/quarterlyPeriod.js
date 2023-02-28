$(document).ready(function () {
    fetchQuarterlyShare();
    fetchQuarterlyInsurace();
    fetchQuarterlyLocalEmp();
    fetchQuarterlyProduct();
    const noDataHTML =
        ' <td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="15">No Data Added</td>';

    function fetchQuarterlyShare() {
        let quarterlyShareTable = "";
        let quarterlyCapitalTable = "";
        let quarterlyLoanTable = "";
        var shareRatio = 0;
        $.ajax({
            type: "get",
            url: route('fetchQuarterlyReportShare'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.shareholder.length !== 0) {
                    $("#quarterlyShare").html("");
                    $("#capitalAmt").html("");
                    $("#loanAmt").html("");
                    var i = 1;
                    $.each(response.shareholder, function (key, item) {
                        quarterlyShareTable += `<tr>
											<td>${i++}</td>
                                            <td>${item.name}</td>
                                            <td>${item.ratio}%</td>
                                            <td>${item.CountryName}</td>
                                            <td><button class="btn btn-warning edit_shareQuarter btn-sm me-2"  data-bs-toggle="modal" data-bs-target="#edit_quarterly_shareholder" value="${
                                                item.id
                                            }" ><i class="fas fa-edit"></i></button>
											<button class="btn btn-danger delete_shareQuarter btn-sm" type="button" value="${
                                                item.id
                                            }" ><i class="far fa-trash-alt"></i></button>
											</td>\
								</tr>`;
                        quarterlyCapitalTable += `<tr>
                                            <td>${item.name}</td>
											<td>${item.CountryName}</td>
											<td> <select  name="currencyCapital${item.id}" id="" class="form-control " >
													<option value="1">USD</option>
													<option value="2">MMK</option>
												</select>
											</td>
                                            <td>${item.ratio}%</td>
											<td><input type="number"  class="lastCapital"  name="capitalLastQuarter${item.id}" onchange="calculateTotal('capitalLast${item.id}','nonCapitalLast${item.id}','retainLast${item.id}','reserveLast${item.id}','totalEquityLast${item.id}','lastEquityTotal','totalEquityLast'),calculateRowTotal('lastCapital','lastCapitalTotal')" id="capitalLast${item.id}" type="any" value="0"></td>
											<td><input type="number"  class="lastNonCapital"  name="NonCapitalLastQuarter${item.id}" onchange="calculateTotal('capitalLast${item.id}','nonCapitalLast${item.id}','retainLast${item.id}','reserveLast${item.id}','totalEquityLast${item.id}','lastEquityTotal','totalEquityLast'),calculateRowTotal('lastNonCapital','lastNonCapitalTotal')" id="nonCapitalLast${item.id}" type="any" value="0"></td>
											<td><input type="number" class="retainLast"  name="retainLastQuarter${item.id}" onchange="calculateTotal('capitalLast${item.id}','nonCapitalLast${item.id}','retainLast${item.id}','reserveLast${item.id}','totalEquityLast${item.id}','lastEquityTotal','totalEquityLast'),calculateRowTotal('retainLast','lastRetainTotal')" id="retainLast${item.id}" type="any" value="0"></td>
											<td><input type="number" class="reserveLast"  name="reserveLastQuarter${item.id}" onchange="calculateTotal('capitalLast${item.id}','nonCapitalLast${item.id}','retainLast${item.id}','reserveLast${item.id}','totalEquityLast${item.id}','lastEquityTotal','totalEquityLast'),calculateRowTotal('reserveLast','lastReserveTotal')" id="reserveLast${item.id}" type="any" value="0"></td>
											<td><input type="number" class="totalEquityLast"  name="totalEquityLastQuarter${item.id}" id="totalEquityLast${item.id}" onchange="totalAmount('lastEquityTotal','totalEquityLast')" type="any" value="0"></td>
											<td><input type="number" class="capital"  name="capital${item.id}" type="any" onchange="calculateTotal('capital${item.id}','nonCapital${item.id}','retain${item.id}','reserve${item.id}','totalEquity${item.id}','EquityTotal','totalEquity'),calculateRowTotal('capital','CapitalTotal')" id="capital${item.id}" type="any" value="0"></td>

											<td><input type="number" class="nonCapital"  name="nonCapital${item.id}" type="any" onchange="calculateTotal('capital${item.id}','nonCapital${item.id}','retain${item.id}','reserve${item.id}','totalEquity${item.id}','EquityTotal','totalEquity'),calculateRowTotal('nonCapital','NonCapitalAmount')" id="nonCapital${item.id}" type="any" value="0"></td>

											<td><input type="number" class="retain"   name="retain${item.id}" type="any" onchange="calculateTotal('capital${item.id}','nonCapital${item.id}','retain${item.id}','reserve${item.id}','totalEquity${item.id}','EquityTotal','totalEquity'),calculateRowTotal('retain','RetainTotal')" id="retain${item.id}" type="any" value="0"></td>
											<td><input type="number" class="reserve"   name="reserve${item.id}" type="any" onchange="calculateTotal('capital${item.id}','nonCapital${item.id}','retain${item.id}','reserve${item.id}','totalEquity${item.id}','EquityTotal','totalEquity'),calculateRowTotal('reserve','ReserveTotal')" id="reserve${item.id}" type="any" value="0"></td>
											<td><input type="number" class="totalEquity"  name="equity${item.id}" type="any" id="totalEquity${item.id}" onchange="totalAmount('EquityTotal','totalEquity')" value="0"></td>
								</tr>`;
                        quarterlyLoanTable += `<tr>
                                            <td>${item.name}</td>
											<td>${item.CountryName}</td>
											<td > <select name="loanType${item.id}" id="" class="form-control loan-select" >`;
                        $.each(response.loanTypes, function (key, loanType) {
                            quarterlyLoanTable += `<option value="${loanType.id}">${loanType.name}</option>`;
                        });
                        quarterlyLoanTable += `</select>
													</td>
													<td > <select  name="currencyLoan${item.id}" id="" class="form-control " >
															<option value="1">USD</option>
															<option value="2">MMK</option>
														</select>
													</td>
													<td><input type="number" name="debtInsLast${item.id}" onchange="calculateTotal('debtInsLast${item.id}','newDebtLast${item.id}','debtExtLast${item.id}','totalDebtLast${item.id}')" id="debtInsLast${item.id}" type="any" value="0"></td>
													<td><input type="number" name="newDebtLast${item.id}" onchange="calculateTotal('debtInsLast${item.id}','newDebtLast${item.id}','debtExtLast${item.id}','totalDebtLast${item.id}')" id="newDebtLast${item.id}" type="any" value="0"></td>
													<td><input type="number" name="debtExtLast${item.id}" onchange="calculateTotal('debtInsLast${item.id}','newDebtLast${item.id}','debtExtLast${item.id}','totalDebtLast${item.id}')" id="debtExtLast${item.id}" type="any" value="0"></td>
													<td><input type="number" name="totalDebtLast${item.id}" id="totalDebtLast${item.id}" type="any" value="0"></td>
													<td><input type="number" name="debtIns${item.id}" onchange="calculateTotal('debtIns${item.id}','newDebt${item.id}','debtExt${item.id}','debt${item.id}')" id="debtIns${item.id}" type="any" value="0"></td>
													<td><input type="number" name="newDebt${item.id}" onchange="calculateTotal('debtIns${item.id}','newDebt${item.id}','debtExt${item.id}','debt${item.id}')" id="newDebt${item.id}" type="any" value="0"></td>
													<td><input type="number" name="debtExt${item.id}" onchange="calculateTotal('debtIns${item.id}','newDebt${item.id}','debtExt${item.id}','debt${item.id}')" id="debtExt${item.id}" type="any" value="0"></td>
													<td><input type="number" name="debt${item.id}" id="debt${item.id}"  type="any" value="0"></td>
								</tr>`;
                        shareRatio += parseInt(item.ratio);
                    });
                    $("#quarterlyShare").html(quarterlyShareTable);
                    $("#loanAmt").html(quarterlyLoanTable);
                    quarterlyCapitalTable += `<tr>
													<td colspan="3" >Total</td>
													<td id="totalPercentage">${shareRatio}%</td>
													<td id="lastCapitalTotal"></td>
													<td id="lastNonCapitalTotal"></td>
													<td id="lastRetainTotal"></td>
													<td id="lastReserveTotal"></td>
													<td id="lastEquityTotal"></td>
													<td id="CapitalTotal"></td>
													<td id="NonCapitalAmount"></td>
													<td id="RetainTotal"></td>
													<td id="ReserveTotal"></td>
													<td id="EquityTotal"></td>
												</tr>`;
                    $("#capitalAmt").html(quarterlyCapitalTable);
                } else {
                    quarterlyShareTable = noDataHTML;
                    $("#quarterlyShare").html(quarterlyShareTable);
                    $("#capitalAmt").html(quarterlyShareTable);
                    $("#loanAmt").html(quarterlyShareTable);
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    }

    $(document).on("click", ".delete_shareQuarter", function (e) {
        e.preventDefault();
        var share_id = $(this).val();
        // console.log(share_id);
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
                url: route('deleteQuarterlyReportShare'),
                data: { share_id: share_id },
                success: function (response) {
                    fetchQuarterlyShare();
                    alert(response.message);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    $(document).on("click", ".edit_shareQuarter", function (e) {
        e.preventDefault();
        var share_id = $(this).val();
        //  console.log(share_id);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "GET",
            url: route('getIndividualShareHolder'),
            data: { share_id: share_id },
            dataType: "json",
            success: function (response) {
                if (response.status == 404) {
                    $("#success_message").html("");
                    $("#success_message").addClass("alert alert-danger");
                    $("#success_message").text(response.message);
                } else {
                    console.log(response.shareholder);
                    $("#shareName").val(response.shareholder.name);
                    $("#shareRatio").val(response.shareholder.ratio);
                    $("#country").val(response.shareholder.country_id);
                    $("#share_id").val(response.shareholder.id);
                }
            },
        });
    });
    //share add
    $(document).on("submit", "#addQuarterShare", function (e) {
        e.preventDefault();
        let formData = new FormData($("#addQuarterShare")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: route('quarterlyReportShare'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger alert-dismissible">'
                    $.each(response.errors, (key, err_values) => value += '<li>'+err_values+'</li>')
                    value += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></ul>'
                    $('#errorQuareterlyShare').html(value);
                } else {
                    $("#errorQuareterlyShare").html("");
                    $("#errorQuareterlyShare").removeClass(
                        "alert alert-danger"
                    );
                    alert(response.message);
                    $("#quarterly_shareholder").modal("hide");
                    $("#quarterly_shareholder").find("input").val("");
                    $("#quarterly_shareholder").find("select").val("");
                    fetchQuarterlyShare();
                }
            },
        });
    });

    //share edit
    $(document).on("click", ".edit_share", function (e) {
        e.preventDefault();
        var data = {
            share_id: $("#share_id").val(),
            shareName: $("#shareName").val(),
            shareRatio: $("#shareRatio").val(),
            country: $("#country").val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: route('updateIndividualShareHolder'),
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger alert-dismissible">'
                    $.each(response.errors, (key, err_values)=> value+= '<li>' + err_values + '</li>');
                    value+='<button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="alert"></button></ul>'
                    $("#errorQuareterlyShareEdit").html(value);
                } else {
                    $("#errorQuareterlyShareEdit").html("");
                    $("#errorQuareterlyShareEdit").removeClass(
                        "alert alert-danger"
                    );
                    alert(response.message);
                    $("#edit_quarterly_shareholder").modal("hide");
                    $("#edit_quarterly_shareholder").find("input").val("");
                    $("#edit_quarterly_shareholder").find("select").val("");
                    fetchQuarterlyShare();
                }
            },
        });
    });

    //add insurance quarterly
    $(document).on("submit", "#addQuarterInsurance", function (e) {
        e.preventDefault();
        let formData = new FormData($("#addQuarterInsurance")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: route('quarterlyReportInsurance'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    let value = '<ul class="alert alert-danger alert-dismissible">'
                    $.each(response.errors, (key, err_values)=> value+= "<li>" + err_values + "</li>");
                    value+='<button type="button" data-bs-dismiss="alert" aria-label="Close" class="btn-close"></button></ul>';
                    $("#errorQuareterlyInsurance").html(value);
                } else {
                    $("#errorQuareterlyInsurance").html("");
                    $("#errorQuareterlyInsurance").removeClass(
                        "alert alert-danger"
                    );
                    alert(response.message);
                    $("#quarterly_insurance").modal("hide");
                    $("#quarterly_insurance").find("input").val("");
                    $("#quarterly_insurance").find("select").val("");
                    fetchQuarterlyInsurace();
                }
            },
        });
    });

    // insurance show
    function fetchQuarterlyInsurace() {
        let insuranceTable = "";
        $.ajax({
            type: "get",
            url: route('fetchQuarterlyReportInsurance'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.insurance.length !== 0) {
                    $("#insuranceTable").html("");
                    var i = 1;
                    $.each(response.insurance, function (key, item) {
                        insuranceTable += `<tr>
											<td>${i++}</td>
                                            <td>${item.insuranceType}</td>
                                            <td>${item.insuranceName}</td>
                                            <td>
                                            <button class="btn btn-warning edit_Insurance btn-sm" data-bs-toggle="modal" data-bs-target="#quarterly_insurance" type="button" value="${
                                                item.id
                                            }"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-danger delete_Insurance btn-sm" type="button" value="${
                                                item.id
                                            }" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>`;
                        $("#insuranceTable").html(insuranceTable);
                    });
                } else {
                    insuranceTable = noDataHTML;
                    $("#insuranceTable").html(insuranceTable);
                }
            },
        });
    }
    $("#quarterly_insurance").on("hidden.bs.modal",function(){
        $('.add_shareHolder').html("Save Changes");
        $('.insuranceType').val("");
        $('.insuranceCom').val("");

    });

    $(document).on("click", ".edit_Insurance", function(e){
        e.preventDefault();
        var insurance_id = $(this).val();
        $('#ins_id').val(insurance_id);
        $('.add_shareHolder').html("Update");
        $.ajax({
            type: "GET",
            url: route('getindiInsurance',{ins: insurance_id}),
            dataType: "json",
            success: function(response){
                $('.insuranceType').val(response.insuranceType);
                $('.insuranceCom').val(response.insuranceName);
            }
        })
    });

    //delete insurance
    $(document).on("click", ".delete_Insurance", function (e) {
        e.preventDefault();
        var insurance_id = $(this).val();
        // console.log(share_id);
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
                url: route('deleteQuarterlyReportInsurance'),
                data: { insurance_id: insurance_id },
                success: function (response) {
                    alert(response.message);
                    fetchQuarterlyInsurace();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    //add insurance quarterly
    $(document).on("submit", "#addQuarterLocalEmp", function (e) {
        e.preventDefault();
        let formData = new FormData($("#addQuarterLocalEmp")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: route('quarterlyReportLocalEmp'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    let value ="<ul class= 'alert alert-danger alert-dismissible'>"
                    $.each(response.errors, (key, err_values)=> value+="<li>" + err_values + "</li>");
                    value += '<button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="alert"></button></ul>'
                    $("#errorQuareterlyLocalEmp").html(value);
                } else {
                    $("#errorQuareterlyLocalEmp").html("");
                    $("#errorQuareterlyLocalEmp").removeClass(
                        "alert alert-danger"
                    );
                    alert(response.message);
                    $("#quarterly_localEmp").modal("hide");
                    $("#quarterly_localEmp").find("input").val("");
                    $("#quarterly_localEmp").find("select").val("");
                    fetchQuarterlyLocalEmp();
                }
            },
        });
    });

    //show local employee
    function fetchQuarterlyLocalEmp() {
        let localEmpTable = "";
        $.ajax({
            type: "get",
            url: route('fetchQuarterlyReportLocalEmp'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.localEmp.length !== 0) {
                    $("#localEmpTable").html("");
                    var i = 1;
                    var total = 0;
                    $.each(response.localEmp, function (key, item) {
                        localEmpTable += `<tr>
												<td>${i++}</td>
												<td>${item.PositionName}</td>
												<td>${item.appointedQty}</td>
												<td>
                                                <button class="btn btn-warning edit_localEmp btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#quarterly_localEmp" value="${
                                                    item.id
                                                }" ><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-danger delete_localEmp btn-sm" type="button" value="${
                                                    item.id
                                                }" ><i class="far fa-trash-alt"></i></button></td>\
									</tr>`;
                        total += parseInt(item.appointedQty);
                        $("#localEmpTable").html(localEmpTable);
                    });
                    $("#localEmp").html(total);
                } else {
                    localEmpTable = noDataHTML;
                    $("#localEmpTable").html(localEmpTable);
                }
            },
        });
    }
    $("#quarterly_localEmp").on("hidden.bs.modal",function(){
        $('.add_shareHolder').html("Save Changes");
        $('.position').select().val("").trigger("change");
        $('.appointedEmp').val("");
    });

    $(document).on("click", ".edit_localEmp", function (e) {
        e.preventDefault();
        var localEmp_id = $(this).val();
        $('#quarterlocalemp_id').val(localEmp_id);
        $('.add_shareHolder').html("Update");
        $.ajax({
            type: "GET",
            url: route('getindilocalemp',{localemplo: localEmp_id}),
            dataType: "json",
            success: function(response){
                $('.position').select().val(response.position_id).trigger("change");
                $('.appointedEmp').val(response.appointedQty);
            }
        })
    });

    //delete local emp
    $(document).on("click", ".delete_localEmp", function (e) {
        e.preventDefault();
        var localEmp_id = $(this).val();
        // console.log(share_id);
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
                url: route('deleteQuarterlyReportLocalEmp'),
                data: { localEmp_id: localEmp_id },
                success: function (response) {
                    alert(response.message);
                    fetchQuarterlyLocalEmp();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    //add product quarterly
    $(document).on("submit", "#addQuarterProduct", function (e) {
        e.preventDefault();
        let formData = new FormData($("#addQuarterProduct")[0]);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        // console.log(formData);
        $.ajax({
            type: "post",
            url: route('quarterlyReportPrduct'),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status == 400) {
                    $("#errorQuareterlyProduct").html("");
                    $("#errorQuareterlyProduct").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#errorQuareterlyProduct").append(
                            "<li>" + err_values + "</li>"
                        );
                    });
                } else {
                    $("#errorQuareterlyProduct").html("");
                    $("#errorQuareterlyProduct").removeClass(
                        "alert alert-danger"
                    );
                    alert(response.message);
                    $("#quarterly_product").modal("hide");
                    $("#quarterly_product").find("input").val("");
                    $("#quarterly_product").find("select").val("");
                    fetchQuarterlyProduct();
                }
            },
        });
    });
    // show product
    function fetchQuarterlyProduct() {
        let quarterlyProduct = "";
        $.ajax({
            type: "get",
            url: route('fetchQuarterlyReportProduct'),
            dataType: "json",
            success: function (response) {
                //  console.log(response.director)
                if (response.product.length !== 0) {
                    $("#quarterlyProduct").html("");
                    var i = 1;
                    var total = 0;
                    $.each(response.product, function (key, item) {
                        quarterlyProduct += `<tr>
													<td>${i++}</td>
													<td>${item.product_description}</td>
													<td>${item.brand}</td>
													<td>${item.qty}</td>
													<td>${item.unitPrice}</td>
													<td>${item.qty * item.unitPrice}</td>
													<td>${item.market_type}</td>
													<td>${item.CountryName}</td>
													<td>
                                                    <button class="btn btn-warning edit_product btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#quarterly_product" value="${
                                                        item.id
                                                    }" ><i class="fas fa-edit"></i></button>
                                                    <button class="btn btn-danger delete_product btn-sm" type="button" value="${
                                                        item.id
                                                    }" ><i class="far fa-trash-alt"></i></button></td>\
										</tr>`;
                        $("#quarterlyProduct").html(quarterlyProduct);
                    });
                } else {
                    quarterlyProduct = noDataHTML;
                    $("#quarterlyProduct").html(quarterlyProduct);
                }
            },
        });
    }
    $("#quarterly_product").on("hidden.bs.modal",function(){
        $('.product_save').html("Save Changes");
        $('.productName').val("");
        $('.exportCountry').select().val("").trigger('change');
        $('.productMarket').select().val("").trigger('change');
        $('.brand').val("");
        $('.productQty').val("");
        $('.productUnit').val("");
    });

    $(document).on("click", ".edit_product", function (e) {
        e.preventDefault();
        var product_id = $(this).val();
        $('#q-product_id').val(product_id);
        $('.product_save').html("Update");
        $.ajax({
            type: "GET",
            url: route('getindiproduct',{product: product_id}),
            dataType: "json",
            success: function(response){
                $('.productName').val(response.product_description);
                $('.exportCountry').select().val(response.country_id).trigger('change');
                $('.productMarket').select().val(response.market_type).trigger('change');
                $('.brand').val(response.brand);
                $('.productQty').val(response.qty);
                $('.productUnit').val(response.unitPrice);
                $('.productTotal').val(response.qty * response.unitPrice);
            }
        })
    });
    //delete product
    $(document).on("click", ".delete_product", function (e) {
        e.preventDefault();
        var product_id = $(this).val();
        // console.log(share_id);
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
                url: route('deleteQuarterlyReportProduct'),
                data: { product_id: product_id },
                success: function (response) {
                    alert(response.message);
                    fetchQuarterlyProduct();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });
});
