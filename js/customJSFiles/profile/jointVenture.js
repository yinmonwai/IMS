$(document).ready(function () {
    const noDataHTML = '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    
    fetchjointCompany()
            $('.add_jointcompany').click(function (e) { 
                e.preventDefault();
                
                var data = {
                    'name':$('.jointComName').val(),
                    'organizationType':$('.jointComOrg').val(),
                    'country':$('.jointComCountry').val(),
                    'phoneno':$('.JointComPhone').val(),
                    'email':$('.JointComEmail').val(),
                    'fax':$('.JointComFax').val(),
                    'address':$('.JointComAddress').val(),
                    'shareAmt':$('.JointComShareAmt').val(),
                };
                console.log(data);
                $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                $.ajax({
                    type: "post",
                    url: jointComAdd,
                    data: data,
                    dataType: "json",
                    success: function (response) {

                        if(response.status == 400){
                            $('#errorJoint').html("");
                            $('#errorJoint').addClass("alert alert-danger");
                            $.each(response.errors, function (key, err_values) { 
                                $("#errorJoint").append('<li>' +err_values+'</li>');
                            });
                        }
                        else{
                            $('#errorJoint').html("");
                            alert(response.message);
                            $('#joint_venture').modal("hide");
                            $('#joint_venture').find("input").val("");
                            fetchjointCompany();
                            
                        }
                    },
                    error: function(response){
                        console.log(response);
                    }
                });
                
            });

			function fetchjointCompany(){
				$.ajax({
					type: "get",
					url: jointComGet,
					dataType: "json",
					success: function (response) {  

                        $('.jointCompanyTable').html(""); 
                       
                        if(response.jointCompany.length !== 0){
                            $.each(response.jointCompany, function (key, item) { 
                                $('.jointCompanyTable').append('<tr>\
                                       <td class= ""><button class="btn btn-danger delete_jointCom" type="button" value="'+item.id+'" ><i class="far fa-trash-alt"></i></button></td>\
                                       <td>'+item.name+'</td>\
                                       <td>'+item.OrganizationType+'</td>\
                                       <td>'+item.CountryName+'</td>\
                                       <td>'+item.address+'</td>\
                                       <td>'+item.phone+'</td>\
                                       <td>'+item.fax+'</td>\
                                       <td>'+item.email+'</td>\
                                       <td>'+item.ShareAmount+'</td>\
                                   </tr>');
                           });
                        }else{
                            $('.jointCompanyTable').append(noDataHTML);
                        }  

					
                        
                     
					}
				});
			}
            $(document).on('click','.delete_jointCom', function (e) {
                e.preventDefault();
                var jointCom_id=$(this).val();
                if(confirm("Are you sure you want to delete")==true){
                    $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });
                    $.ajax({
                        type: "delete",
                        url: jointComDel,
                        data:{jointcom :jointCom_id},
                        success: function (response) {
                            alert(response.message);
                            fetchjointCompany();
                        }
                    });
                }
                
                
            });
        });

       