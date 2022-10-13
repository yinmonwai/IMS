$(document).ready(function () {
    const noDataHTML = '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    getConstructionInfo();
			
			function getConstructionInfo(){
                let constructionTable="";
				$.ajax({
					type: "get",
					url: fetchConstructionInfo,
					dataType: "json",
					success: function (response) {
						//  console.log(response.director)
						if(response.constructionPeriod.length !== 0){
							let profileStatus = response.profile[0].status;
<<<<<<< HEAD
						$('#constructionTable').html("");
=======
							$('#constructionTable').html("");
>>>>>>> f64aac9 (Changed land.js, landRent.js, landArea.js, buildingInformation.js, ProposalController.js, web.php, etc...)
                        
						$.each(response.constructionPeriod, function (key, item) { 
		
                            constructionTable +=`<tr>`;
                            if(item.ApplyTimes == '0'){
                                constructionTable += `<td>မူလ</td>`;
                            }else if(item.ApplyTimes == '1'){
                                constructionTable += `<td>ပထမအကြိမ်</td>`;
                            }else if(item.ApplyTimes == '2'){
                                constructionTable += `<td>ဒုတိယအကြိမ်</td>`;
                            }else if(item.ApplyTimes == '3'){
                                constructionTable += `<td>ထပ်တိုး</td>`;
                            }
                            constructionTable += `<td>${item.construction_date_from}</td>
													<td>${item.construction_date_to}</td>`;
                            if(item.ConstructionYear !=null && item.ConstructionMonth !=null && item.ConstructionDay !=null){
                                constructionTable += `<td>${item.ConstructionYear}နှစ် ${item.ConstructionMonth}လ ${item.ConstructionDay} ရက် </td>`;
                            }else if(item.ConstructionYear !=null && item.ConstructionMonth !=null && item.ConstructionDay ==null){
                                constructionTable += `<td>${item.ConstructionYear}နှစ် ${item.ConstructionMonth}လ </td>`;
                            }else if(item.ConstructionYear !=null && item.ConstructionMonth ==null && item.ConstructionDay !=null){
                                constructionTable += `<td>${item.ConstructionYear}နှစ် ${item.ConstructionDay}ရက် </td>`;
                            }else if(item.ConstructionYear ==null && item.ConstructionMonth !=null && item.ConstructionDay !=null){
                                constructionTable += `<td>${item.ConstructionMonth}လ ${item.ConstructionDay}ရက် </td>`;
                            }else if(item.ConstructionYear !=null && item.ConstructionMonth ==null && item.ConstructionDay ==null){
                                constructionTable += `<td>${item.ConstructionYear}နှစ် </td>`;
                            }else if(item.ConstructionYear ==null && item.ConstructionMonth !=null && item.ConstructionDay ==null){
                                constructionTable += `<td>${item.ConstructionMonth}လ </td>`;
                            }
                            if (profileStatus != 2) {
								constructionTable += `<td><button class="btn btn-danger delete_construction btn-sm" type="button" value="${item.id}" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>` ; 
							}
<<<<<<< HEAD
                                $('#constructionTable').html(constructionTable)      	
=======
                                $('#constructionTable').html(constructionTable)       	
>>>>>>> f64aac9 (Changed land.js, landRent.js, landArea.js, buildingInformation.js, ProposalController.js, web.php, etc...)
						});
					}
					else{
                        constructionTable=noDataHTML;
						$('#constructionTable').html(constructionTable);
					}  
				}
			})
			}
			$(document).on('click','.delete_construction', function (e) {
				e.preventDefault();
				var construction_id=$(this).val();
		
				if(confirm("Are you sure you want to delete")==true){
					$.ajaxSetup({
									headers: {
										'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
									}
								});
					$.ajax({
						type: "delete",
						url: deleteConstructionInfo,
						data:{construction_id : construction_id},
                        success: function (response) {
                            getConstructionInfo();
                            alert(response.message);
                            
                        },
						error: function(response){
							console.log(response);
						}
					});
					
				}
			});

			// construction add
            
            $(document).on('submit','#addConstructionInfo', function (e) {
                e.preventDefault();
                let formData=new FormData($('#addConstructionInfo')[0]);
                $.ajaxSetup({
								headers: {
									'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
								}
							});
				$.ajax({
					type: "post",
					url: addConstructionInfo,
					data: formData,
                    contentType:false,
                    processData:false,
					success: function (response) {
						if(response.status == 400){
							$('#errorConstruction').html("");
							$('#errorConstruction').addClass("alert alert-danger");
							$.each(response.errors, function (key, err_values) { 
								$("#errorConstruction").append('<li>' +err_values+'</li>');
							});
						}
						else{
							$('#errorConstruction').html("");
                            $('#errorConstruction').removeClass("alert alert-danger");
							$('#construction_info').modal("hide");
                             getConstructionInfo();
							alert(response.message);
							$('#construction_info').find("input").val("");
							$('#construction_info').find("select").val("");
						}
					}
				});
            });
});