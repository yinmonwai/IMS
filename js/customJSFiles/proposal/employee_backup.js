$(document).ready(function () {
    console.log();
    // alert('abc');
    fetchEmployee();
    function fetchEmployee() {
        $.ajax({
            type: "get",
            url: empGet,
            dataType: "json",
            success: function (response) {
                // console.log(response.investor);
                // $('.investorTable').html("");
                html = "";
                var t = 1;
                var mmTotal = 0;
                var mmSalary = 0;
                

                var forTotal = 0;
                var forSalary = 0;
                
                $.each(response.localEmp, function (key, local) {
                    // console.log (local);
                    $.each(response.foreignEmp, function (key, foreign) {
                        
                            // console.log(localInc);
                                    if (local.position_id ==foreign.position_id ) {
                                        html += `
											var
											<tr>
												<td>
												<button class="btn btn-danger delete_emp" type="button" data-key=${
                                                    local.position_id
                                                }><i class="far fa-trash-alt"></i></button></td>
												<td>${t++}</td>
												<td>${foreign.pname}</td>
												<td colspan="2">${local.quantity}</td>
												<td colspan="2" >${local.amount}</td>												
												<td colspan="2">${foreign.quantity}</td>
												<td colspan="2">${foreign.amount}</td>							
											</tr>`;
                                                
                                        mmTotal += local.quantity;
                                        mmSalary += local.amount;
                                        
                                        forTotal += foreign.quantity;
                                        forSalary += foreign.amount;
                                        
                                    }  
                    });
                });
                console.log(mmTotal);
                $(".empTable").html(html);
                $("#mmtotal").html(mmTotal);
                $(".mmSalary").html((mmSalary / mmTotal).toFixed(3));
                

                $(".forTotal").html(forTotal);
                $(".forSalary").html((forSalary / forTotal).toFixed(3));
                
            },
        });
    }
    $(document).on("click", ".delete_emp ", function (e) {
        e.preventDefault();
        var position_id = $(this).data("key");
        console.log(position_id);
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
                url: empDel ,
                data: {position : position_id} ,
                success: function (response) {
                    alert(response.message);
                    fetchEmployee();
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });


			// investor add
			$('.addProposalEmp').click(function (e) { 
                $(".addProposalEmp").attr("disabled", true);
				e.preventDefault();
				var data = {
					'position':$('.position').val(),
                    'Qty[1]':$('.mmQty').val(),
                    'Currency[1]':$('.mmCurrency').val(),
                    'Amount[1]':$('.mmAmount').val(),
                    'PermitList[1]':$('.mmPermitList').val(),
                    'IncreaseList[1]':$('.mmIncreaseList').val(),
					'Qty[2]':$('.forQty').val(),
                    'Currency[2]':$('.forCurrency').val(),
                    'Amount[2]':$('.forAmount').val(),
                    'PermitList[2]':$('.forPermitList').val(),
                    'IncreaseList[2]':$('.forIncreaseList').val(),
				};
              	console.log(data);
				$.ajaxSetup({
								headers: {
									'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
								}
							});
				$.ajax({
					type: "post",
					url: {{ route('employee') }},
					data: data,
					dataType: "json",
					success: function (response) {
                        $(".addProposalEmp").attr("disabled", false);
                        console.log(response);
						if(response.status == 400){
							$('#error').html("");
							$('#error').addClass("alert alert-danger");
							$.each(response.errors, function (key, err_values) { 
								$("#error").append('<li>' +err_values+'</li>');
							});
						}
						else{
							$('#error').html("");
							alert(response.message);
							$('#emp_list').modal("hide");
							$('#emp_list').find("input").val("");
							fetchEmployee();
							
						}
					},
                    error:function(response){
                        $(".addProposalEmp").attr("disabled", false);
                        console.log(response);
                    }
				});
				
			});


    // investor add
    $(".addProposalEmp").click(function (e) {
        e.preventDefault();
        var data = {
            position: $(".position").val(),
            "Qty[1]": $(".mmQty").val(),
            "Currency[1]": $(".mmCurrency").val(),
            "Amount[1]": $(".mmAmount").val(),
            "PermitList[1]": $(".mmPermitList").val(),
            "Qty[2]": $(".forQty").val(),
            "Currency[2]": $(".forCurrency").val(),
            "Amount[2]": $(".forAmount").val(),
            "PermitList[2]": $(".forPermitList").val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            type: "post",
            url: empAdd,
            data: data,
            dataType: "json",
            success: function (response) {
                console.log(response);
                if (response.status == 400) {
                    $("#error").html("");
                    $("#error").addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) {
                        $("#error").append("<li>" + err_values + "</li>");
                    });
                } else {
                    $("#error").html("");
                    alert(response.message);
                    $("#emp_list").modal("hide");
                    $("#emp_list").find("input").val("");
                    fetchEmployee();
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    });
});
>>>>>>> ac1b977a09b3b03117df0f1aa2c61f5605baf191:public/js/customJSFiles/proposal/employee.js
