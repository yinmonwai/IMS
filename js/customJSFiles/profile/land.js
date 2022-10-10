$(document).ready(function () {
    const noDataHTML = '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';
    fetchLand();
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#landSave').click(function (e) { 
        e.preventDefault();
        var data = {
            'landRentFrom': $('#landRentFrom').val(),
            'landRentTo': $('#landRentTo').val(),
            'leasePeriod': $('#leasePeriod').val(),
            'landOwnerType': $('#landOwnerType').val(),
            'landIndName': $('#landIndName').val(),
            'landIndNRC': $('#landIndNRC').val(),
            'landIndPhone': $('#landIndPhone').val(),
            'landIndEmail': $('#landIndEmail').val(),
            'landComName': $('#landComName').val(),
            'landComReg': $('#landComReg').val(),
            'landGovName': $('#landGovName').val(),
            'landIndAddress': $('#landIndAddress').val(),
            'landContactName': $('#landContactName').val(),
            'landContactPosition': $('#landContactPosition').val(),
            'landContactPhone': $('#landContactPhone').val(),
            'landContactEmail': $('#landContactEmail').val(),
            'landRegion': $('#regionLandSelect').val(),
            'landDistrict': $('#districtLandSelect').val(),
            'landTownship': $('#townshipLandSelect').val(),
            'landWard': $('#landWard').val(),
            'landAddress': $('#landAddress').val(),
            'checkZone': $('.checkZone').val(),
            'businessZone': $('#businessZone').val(),
            'landArea': $('#landArea').val(),
            'landType': $('#landType').val(),
            'landLeasePriceYear': $('#landLeasePriceYear').val(),
            'paymentType': $('#paymentType').val(),
            'currency_id': $('#currency').val(),
            'rentTypeCheck': document.querySelector('input[name=rentTypeCheck]:checked').value,
            'otherRental': $('#others').val(),
        };
        $.ajax({
            type: "post",
            url: addLandInfo,
            data: data,
            dataType: "json",
            success: function (response) {
                if(response.status == 400){
                    $('#landError').html("");
                    $('#landError').addClass("alert alert-danger");
                    $.each(response.errors, function (key, err_values) { 
                        $("#landError").append('<li>' +err_values+'</li>');
                    });
                }else{
                    $('#landError').html("");
                    $('#landError').removeClass("alert alert-danger");
                    $('#landDiv').hide();
                    $('#landTable').show(600);
                    $('#permitLandDiv').show(600);
                    fetchLand();
                }     
            },
            error: function(response){
                console.log(response);
            }
        });
        
    });
    $(document).on('click', '#viewLandBtn', function(event) {
        event.preventDefault();

        $('#LandInd').hide();
        $('#buildingActionCol').addClass('d-none');
        $('#buildingNewBtn').addClass('d-none');
        $('#landSave').addClass('d-none');
        //$('#landDiv input[type="text"], select, textarea, input[type="date"], input[type="number"], input[type="email"]').attr("disabled", "disabled");

        var data = {'id': $(this).val()};
        
        $.ajax({
            type: "get",
            url: viewLandInfo,
            data: data,
            dataType: "json",
            success: function (res) {
                if(res.land['rentTypes'] == '1'){
                    $('#landCheck').prop('checked', true);
                    $('#buildingTable').addClass('d-none');
                }else{
                    $('#buildingCheck').prop('checked', true);
                    $('#buildingTable').removeClass('d-none');
                }
                if(res.land['otherRental'] != null){
                    $("#otherYes").prop('checked', true);
                    $('#otherRental').removeClass('d-none');
                }else{
                    $("#otherNo").prop('checked', true);
                    $('#otherRental').addClass('d-none');
                }

                $('#landRentFrom').val(res.land['leaseStartDate']); 
                $('#landRentTo').val(res.land['leaseEndDate']);
                $('#leasePeriod').val(res.land['leasePeriod']);
                $(".landOwnerType option[value='"+res.land['OwnerType']+"']").attr("selected", "selected");
                $('#landIndName').val(res.land['Name']);
                $('#landIndNRC').val(res.land['NRC']);
                $('#landIndPhone').val(res.land['phone']);
                $('#landIndEmail').val(res.land['email']);
                $('#landIndAddress').val(res.land['Address']);
                $('#landComName').val(res.land['CompanyName']);
                $('#landComReg').val(res.land['CompanyRegistrationNo']);
                $('#landGovName').val(res.land['GovernmentName']);
                $('#landAddress').val(res.land['Address']);
                $('#landContactName').val(res.land['ContactName']);
                $('#landContactPosition').val(res.land['ContactPosition']);
                $('#landContactPhone').val(res.land['ContactPhone']);
                $('#landContactEmail').val(res.land['ContactEmail']);
                $("#regionLandSelect option[value='"+res.land['region_id']+"']").attr("selected", "selected");
                $("#districtLandSelect option[value='"+res.land['district_id']+"']").attr("selected", "selected");
                $("#townshipLandSelect option[value='"+res.land['township_id']+"']").attr("selected", "selected");
                $('#landWard').val(res.land['ward']);
                $('#landAddress').val(res.land['DetailAddress']);
                if(res.zone != null){
                    $('#zoneDiv').removeClass('d-none');
                    $(".businessRegion option[value='"+res.regionId+"']").attr("selected", "selected");
                    $('#businessZone').append(`<option value="">${res.zone}</option>`);
                    $('#zoneYes').prop("checked", true);
                }else{
                    $('#zoneDiv').addClass('d-none');
                    $('#zoneNo').prop("checked", true);
                }
                $('#landArea').val(res.land['landAreaAcres']);
                $('#landType').val(res.land['landType']);
                if(res.land['leasePriceOneYear'] != null){
                    $('#landLeasePriceYear').val(res.land['leasePriceOneYear']);
                    $('#paymentType option[value=1]').attr("selected", "selected");
                }
                if(res.land['leasePriceOneMonth'] != null){
                    $('#landLeasePriceYear').val(res.land['leasePriceOneMonth']);
                    $('#paymentType option[value=2]').attr("selected", "selected");
                }
                $('#currency option[value='+res.land["currency_id"]+']').attr('selected', 'selected');
                $('#others').val(res.land['otherRental']);
                
                if(res.land['OwnerType'] == '1'){
                    $('#LandInd').show();
                    $('.landGov').hide();
                    $('.landCompany').hide();
                }else if(res.land['OwnerType'] == '2'){
                    $('#LandInd').hide();
                    $('.landGov').hide();
                    $('.landCompany').show();
                }else if(res.land['OwnerType'] == '3'){
                    $('#LandInd').hide();
                    $('.landGov').show();
                    $('.landCompany').hide();
                }
                $('#buildingInfo').html("");                        
                if(res.buildings.length !== 0){
                    let profileStatus = response.profile[0].status;
                    $.each(res.buildings, function (key, item) {
                        $('#buildingInfo').append('<tr>\
                               <td>'+item.qty+'</td>\
                               <td>'+item.unit+'</td>\
                               <td>'+item.width+'</td>\
                               <td>'+item.height+'</td>\
                               <td>'+item.floor+'</td>\
                               <td class="'+profileStatus+'== 2 ? d-none : "" "><button class="btn btn-danger delete_buldingInfo btn-sm" type="button" value="'+item.id+'" ><i class="far fa-trash-alt"></i></button></td>\
                           </tr>');
                   });
                }else{
                    $('#buildingInfo').append(noDataHTML);
                }
                
                $('#landDiv').hide(400);
                $('#landDiv').show(600);
            }
        });
    });

    $(document).on('click', '#deleteLandBtn', function(event) {
        event.preventDefault();
        
        var id = $(this).val();        
        if(confirm("Are you sure you want to delete") == true){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "delete",
                url: deleteLandInfo,
                data:{id :id},
                success: function (response) {
                    alert(response.message);
                    fetchLand();
                }
            });
        }
    });

    function fetchLand(){
        $.ajax({
            type: "get",
            url: fetchLandInfo,
            dataType: "json",
            success: function (response) {   
                $('#landInfo').empty();
                $.each(response.lands, function (key, item) {
                    var currency = '';
                    if(item.currency_id == '1'){
                        currency = '$';
                    }else{
                        currency = 'ကျပ်';
                    }
                    var price = 0;
                    if(item.leasePriceOneYear != null){
                        price = item.leasePriceOneYear;
                    }else if(item.leasePriceOneMonth != null){
                        price = item.leasePriceOneMonth;
                    }
                    $('#landInfo').append('<tr>\
                           <td><button class="btn btn-danger btn-sm" type="button" value="'+item.id+'" id="deleteLandBtn"><i class="far fa-trash-alt"></i></button>\
                           <button class="btn btn-info btn-sm" type="button" value="'+item.id+'" id="viewLandBtn"><i class="fas fa-clipboard"></i></button></td>\
                           <td>'+item.leaseStartDate+'</td>\
                           <td>'+item.leaseEndDate+'</td>\
                           <td>'+item.leasePeriod+'</td>\
                           <td>'+item.DetailAddress+'</td>\
                           <td>'+item.landAreaAcres+'</td>\
                           <td>'+price+' '+currency+'</td>\
                       </tr>');
               });
                               
            }
        });
    }
});

       