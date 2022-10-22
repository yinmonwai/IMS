$(document).ready(function() {
    var modal = $('#ProposalServiceModal');
    var btnSaveService = $('.btnSaveService');
    var btnUpdateService = $('.btnUpdateService');

	getService();

	$.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // Auto Calculate Total Price
    for (let i = 1; i <= 10; i++) {
        $(`.s-${i}-qty, .s-${i}-price`).on('input',function() {
            var qty = parseFloat($(`.s-${i}-qty`).val());
            var price = parseFloat($(`.s-${i}-price`).val());
            $(`.s-${i}-total`).val((qty * price ? qty * price : 0).toFixed(4));
        });
    }

	$('#addForeignService').click(function () {
		modal.find('input').val('');
        var service_currency_inputs = document.querySelectorAll('#service_currency');
        for (let i = 0; i < service_currency_inputs.length; i++) {
            service_currency_inputs[i].value = 'USD';
        }
        $('#errorService').empty();
        $('#errorService').removeClass('alert alert-danger');
		modal.find('#s_title_mm').text('ပြည်ပဝန်ဆောင်မှုအသစ်ထည့်မည်');
		modal.find('#s_title_eng').text('Add new foreign service');
		modal.find('#s_label_mm').text('ပြည်ပဝန်ဆောင်မှုအမျိုးအမည်');
		modal.find('#s_label_eng').text('Foreign Service Name');

        modal.find('#service_type').val('service_foreign');
        modal.find('#service_currency_id').val(1);
        
        btnSaveService.show();
        btnUpdateService.hide();
	});

    $('#addLocalService').click(function () {
		modal.find('input').val('');
        var service_currency_inputs = document.querySelectorAll('#service_currency');
        for (let i = 0; i < service_currency_inputs.length; i++) {
            service_currency_inputs[i].value = 'MMK';
        }
        $('#errorService').empty();
        $('#errorService').removeClass('alert alert-danger');
        modal.find('#s_title_mm').text('ပြည်တွင်းဝန်ဆောင်မှုအသစ်ထည့်မည်');
		modal.find('#s_title_eng').text('Add new local service');
		modal.find('#s_label_mm').text('ပြည်တွင်းဝန်ဆောင်မှုအမျိုးအမည်');
		modal.find('#s_label_eng').text('Local Service Name');

        modal.find('#service_type').val('service_local');
        modal.find('#service_currency_id').val(2);

        btnSaveService.show();
        btnUpdateService.hide();
	});

	// Insert Foreign Product Into DB
	btnSaveService.click(function (e) {
        $(".btnSaveService").attr("disabled", true);
        e.preventDefault();
        var data = {
            "Description": $(".Service_Description").val(),
            "Remark": $(".Remark").val(),

            "qty": [$('.s-1-qty').val(), $('.s-2-qty').val(), $('.s-3-qty').val(), $('.s-4-qty').val(), $('.s-5-qty').val(), $('.s-6-qty').val(), $('.s-7-qty').val(), $('.s-8-qty').val(), $('.s-9-qty').val(), $('.s-10-qty').val()],

            "unit": [$('.s-1-unit').val(), $('.s-2-unit').val(), $('.s-3-unit').val(), $('.s-4-unit').val(), $('.s-5-unit').val(), $('.s-6-unit').val(), $('.s-7-unit').val(), $('.s-8-unit').val(), $('.s-9-unit').val(), $('.s-10-unit').val()],

            "price": [$('.s-1-price').val(), $('.s-2-price').val(), $('.s-3-price').val(), $('.s-4-price').val(), $('.s-5-price').val(), $('.s-6-price').val(), $('.s-7-price').val(), $('.s-8-price').val(), $('.s-9-price').val(), $('.s-10-price').val()],

            "total": [$('.s-1-total').val(), $('.s-2-total').val(), $('.s-3-total').val(), $('.s-4-total').val(), $('.s-5-total').val(), $('.s-6-total').val(), $('.s-7-total').val(), $('.s-8-total').val(), $('.s-9-total').val(), $('.s-10-total').val()],

            "currency": $('#service_currency_id').val(),
            "product_type": $('#service_type').val(),
        };

        $.ajax({
            type: "post",
            url: addProduct,
            data: data,
            dataType: 'json',
            success:function(response){
                if(response.status == 400){
                    $(".btnSaveService").attr("disabled", false);
                    $('#errorService').empty();
                    $('#errorService').addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorService").append('<li>' +error+'</li>');
                    });
                }
                else if(response.success){
                    getService();
                    alert(response.message);
					modal.modal('hide');
                
                }else{
                    alert(response)
                }
            },
            error:function(error){
                $(".btnSaveService").attr("disabled", false);
                console.log(error)
            }
        });
    });



    $(document).on('click','.editServiceBtn',function(){
        btnUpdateService.attr('disabled', false);

        $('#errorService').empty();
        $('#errorService').removeClass('alert alert-danger');

        btnSaveService.hide();
        btnUpdateService.show();
        modal.find('#s_title_mm').text('ဝန်ဆောင်မှု အချက်အလက်ကိုပြင်ဆင်မည်');
		modal.find('#s_title_eng').text('Update service info');
		modal.find('#s_label_mm').text('ဝန်ဆောင်မှု အမျိုးအစားအမည်');
		modal.find('#s_label_eng').text('Service Name');
        modal.modal('show');
        
        $.ajax({
            url: editProposalProduct,
            data: {id: $(this).val()},
            success: function(res) {
                var currency = res.yearly_products[0].currency_id;
                if(currency == 1){
                    var service_currency_inputs = document.querySelectorAll('#service_currency');
                    for (let i = 0; i < service_currency_inputs.length; i++) {
                        service_currency_inputs[i].value = 'USD';
                    }
                }else if(currency == 2){
                    var service_currency_inputs = document.querySelectorAll('#service_currency');
                    for (let i = 0; i < service_currency_inputs.length; i++) {
                        service_currency_inputs[i].value = 'MMK';
                    }
                }

                $('.modal-body #product_id').val(res.product.id);
                $('.Service_Description').val(res.product.Description);
                $('.Remark').val(res.product.Remark);

                for (let i = 1; i <= 10; i++) {
                    $(`.s-${i}-qty`).val(res.yearly_products[i-1].quantity)
                    $(`.s-${i}-unit`).val(res.yearly_products[i-1].unit)
                    $(`.s-${i}-price`).val(res.yearly_products[i-1].price)
                    $(`.s-${i}-total`).val(res.yearly_products[i-1].total)
                }
            },
            error: function(res) {
                console.log(res);
            }
        });
    })
    btnUpdateService.click(function(){
        $(this).attr('disabled', true);

        var data = {
            "product_id" : $('#product_id').val(),

            "Description": $(".Service_Description").val(),
            "Remark": $(".Remark").val(),

            "qty": [$('.s-1-qty').val(), $('.s-2-qty').val(), $('.s-3-qty').val(), $('.s-4-qty').val(), $('.s-5-qty').val(), $('.s-6-qty').val(), $('.s-7-qty').val(), $('.s-8-qty').val(), $('.s-9-qty').val(), $('.s-10-qty').val()],

            "unit": [$('.s-1-unit').val(), $('.s-2-unit').val(), $('.s-3-unit').val(), $('.s-4-unit').val(), $('.s-5-unit').val(), $('.s-6-unit').val(), $('.s-7-unit').val(), $('.s-8-unit').val(), $('.s-9-unit').val(), $('.s-10-unit').val()],

            "price": [$('.s-1-price').val(), $('.s-2-price').val(), $('.s-3-price').val(), $('.s-4-price').val(), $('.s-5-price').val(), $('.s-6-price').val(), $('.s-7-price').val(), $('.s-8-price').val(), $('.s-9-price').val(), $('.s-10-price').val()],

            "total": [$('.s-1-total').val(), $('.s-2-total').val(), $('.s-3-total').val(), $('.s-4-total').val(), $('.s-5-total').val(), $('.s-6-total').val(), $('.s-7-total').val(), $('.s-8-total').val(), $('.s-9-total').val(), $('.s-10-total').val()],

        };


        $.ajax({
            type: "POST",
            url: updateProduct,
            data: data,
            dataType: 'json',
            success: function (response) {
                if(response.status == 400){
                    $('#errorService').empty();
                    $('#errorService').addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) { 
                        $("#errorService").append('<li>' +error+'</li>');
                    });
                }
                else if (response.success) {
                    getService();
                    alert(response.message);
                    modal.modal('hide');
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    })

    // Delete Service
    $(document).on('click','.deleteServiceBtn',function(e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                type: "delete",
                url: deleteProposalProduct,
                data: {'id' : $(this).val()},
                success: function (response) {
                    getService();
                    alert(response.message);
                    modal.modal('hide');
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }
    });

    // Get Products List
    function getService(){
        $.ajax({
            url: fetchProduct,
            type: 'GET',
            success: function(res) {
                // console.log(res)
                $('#foreign_exportService').empty();
                $('#local_exportService').empty();
                var k = 1; // Service Foreign
                var l = 1; // Service Local
                $.each(res.products, function(key, val) {
                    var no;
                    if(val.product_type == 'service_foreign'){
                        no = k++;
                    }else if(val.product_type == 'service_local'){
                        no = l++;
                    }
                    
                    var row = '<tr>\
                            <td>'+ no +'</td>\
                            <td><button class="btn btn-warning btn-sm editServiceBtn" type="button" value="'+val.id+'" ><i class="fas fa-edit"></i></button>\
                            <button class="btn btn-danger btn-sm deleteServiceBtn" type="button" value="'+val.id+'" ><i class="far fa-trash-alt"></i></button></td>\
                            <td>'+val.Description+'</td>\
                            ';

                    $.each(res.yearly_products, function (ykey, yval) { 
                        if(val.id == yval.product_id){
                            var currency = yval.currency_id == 1 ? 'USD' : 'MMK';
                            var unit = yval.unit ? yval.unit : '-';
                            var quantity = yval.quantity ? yval.quantity : '-';
                            var price = yval.price ? yval.price : '-';
                            var total = yval.total ? yval.total : '-';
                            row += '<td>'+unit+'</td>\
                                    <td>'+quantity+'</td>\
                                    <td>'+price+'</td>\
                                    <td>'+total+'</td>\
                                    <td>'+currency+'</td>\
                                    ';
                        }
                    });

                    var Remark = val.Remark ? val.Remark : '-';
                    row += '<td>'+Remark+'</td>\
                            </tr>';
                    if(val.product_type == 'service_foreign'){
                        $('#foreign_exportService').append(row);
                    }else if(val.product_type == 'service_local'){
                        $('#local_exportService').append(row)
                    }
                });
            },
            error: function(res) {
                console.log(res);
            }
        });
        
    }
});