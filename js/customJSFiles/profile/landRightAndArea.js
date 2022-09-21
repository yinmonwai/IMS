$(document).ready(function () {
    const noDataHTML = '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    
    fetchLandRightAndArea();
    $('.addlandRightAndArea').click(function (e) { 
        e.preventDefault();
        var data = {
            'leaseStartDate':$('#landRentFrom').val(),
            'leaseEndDate':$('#landRentTo').val(),
            'region_id':$('#regionLandSelect').val(),
            'district_id':$('#districtLandSelect').val(),
            'township_id':$('#townshipLandSelect').val(),
            'DetailAddress':$('#landAddress').val(),
            'businessZone_id':$('#businessZone').val(),
            'landAreaAcres':$('#landArea').val(),
            'landType':$('#landType').val(),
            'paymentType':$('#paymentType').val(),
            'leasePriceOneYear':$('#landLeasePriceYear').val(),
            'currency_id':$('#currency_id').val(),
        };
        console.log(data);
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: LandRightAndAreaAdd,
            data: data,
            dataType: "json",
            success: function (response) {

                if(response.status == 400){
                    $('#errorLandRightAndArea').html("");
                    $('#errorLandRightAndArea').addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) { 
                        $("#errorLandRightAndArea").append('<li>' +err_values+'</li>');
                    });
                }
                else{
                    $('#errorLandRightAndArea').html("");
                    alert(response.message);
                    $('#LandModal').modal("hide");
                    $('#LandModal').find("input").val("");
                    fetchLandRightAndArea();
                    
                }
            },
            error: function(response){
                console.log(response);
            }
        });
        
    });

	function fetchLandRightAndArea(){
		$.ajax({
			type: "get",
			url: LandRightAndAreaGet,
			dataType: "json",
			success: function (response) {  

                $('#LandRightAndArea').html(""); 
               
                if(response.LandRightAndArea.length !== 0){
                    $.each(response.LandRightAndArea, function (key, item) {
                        console.log(item.floor)
                        $('#LandRightAndArea').append('<tr>\
                               <td>'+item.leaseStartDate+'</td>\
                               <td>'+item.leaseEndDate+'</td>\
                               <td>'+item.landAreaAcres+'</td>\
                               <td>'+item.landType+'</td>\
                               <td>'+item.leasePriceOneYear+'</td>\
                               <td>'+item.area+'</td>\
                               <td>'+item.floor+'</td>\
                               <td><button class="btn btn-danger delete_buldingInfo btn-sm" type="button" value="'+item.id+'" ><i class="far fa-trash-alt"></i></button></td>\
                           </tr>');
                   });
                }else{
                    $('#LandRightAndArea').append(noDataHTML);
                }                
			}
		});
	}
    $(document).on('click','.delete_buldingInfo', function (e) {
        e.preventDefault();
        var LandRightAndArea=$(this).val();
        if(confirm("Are you sure you want to delete")==true){
            $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
            $.ajax({
                type: "delete",
                url: LandRightAndAreaDel,
                data:{LandRightAndArea :LandRightAndArea},
                success: function (response) {
                    alert(response.message);
                    fetchLandRightAndArea();
                }
            });
        }
    });
});

       