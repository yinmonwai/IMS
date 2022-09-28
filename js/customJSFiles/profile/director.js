$(document).ready(function () {
    const noDataHTML = '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
			fetchDirector();
			// console.log(directorGet);
			function fetchDirector(){
				$.ajax({
					type: "get",
					url: directorGet,
					dataType: "json",
					success: function (response) {
						//  console.log(response.director)
					if(response.director.length != 0){
						$('#directorList').html("");
						let localAddress='';
						let foreignAddress='';
						$.each(response.director, function (key, item) { 
							 $('#directorList').append('<tr>\
									<td>'+item.name+'</td>\
									<td>'+item.phone+'</td>\
									<td>'+item.email+'</td>\
									<td>'+item.nationality+'</td>\
									<td>'+item.nrcandpassport+'</td>\
									<td>'+item.address+'</td>\
									<td><button class="btn btn-danger delete_director btn-sm" type="button" value="'+item.id+'" ><i class="far fa-trash-alt"></i></button></td>\
								</tr>');
						});
					}
					else{
						$('#directorList').append(noDataHTML);
					}  
				}
			})
			}
			$(document).on('click','.delete_director', function (e) {
				e.preventDefault();
				var director_id=$(this).val();
		
				if(confirm("Are you sure you want to delete")==true){
					$.ajaxSetup({
									headers: {
										'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
									}
								});
					$.ajax({
						type: "delete",
						url: directorDelete,
						data:{deleteDirector : director_id},
                        success: function (response) {
							fetchDirector();
                            alert(response.message);
                        },
						error: function(response){
							console.log(response);
						}
					});
					
				}
				
				
			});

			// diretor add
			$('.addDirector').click(function (e) { 
				// console.log($('.directorNationality').val());
				e.preventDefault();
				var data = {
					'name':$('.directorName').val(),
					'phone':$('.directorPhone').val(),
					'email':$('.directorEmail').val(),
					'address':$('.directorAddress').val(),
					'nationality':$('.directorNationality').val(),
					'nrcandpassport':$('.directorNrcandPass').val()

				};
				console.log(data);
				$.ajaxSetup({
								headers: {
									'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
								}
							});
				// console.log(data);
				$.ajax({
					type: "post",
					url: directorAdd,
					data: data,
					dataType: "json",
					success: function (response) {
						if(response.status == 400){
							$('#errorDirector').html("");
							$('#errorDirector').addClass("alert alert-danger");
							$.each(response.errors, function (key, err_values) { 
								$("#errorDirector").append('<li>' +err_values+'</li>');
							});
						}
						else{
							$('#errorDirector').html("");
							$('#director_list').modal("hide");
							alert(response.message);
							$('#director_list').find("input").val("");
							$('#director_list').find("textarea").val("");
							fetchDirector();
							
						}
					}
				});
				
			});
});