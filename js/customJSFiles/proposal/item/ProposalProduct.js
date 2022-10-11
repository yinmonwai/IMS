$(document).ready(function() {
    var modal = $('#ProposalProductModal');
    var btnSaveProduct = $('.btnSaveProduct');
    var btnUpdateProduct = $('.btnUpdateProduct');

	getProduct();

	$.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

	// auto calculate total price
    $('.p-1-qty, .p-1-price').on('input',function() {
        var qty = parseFloat($('.p-1-qty').val());
        var price = parseFloat($('.p-1-price').val());
        $('.p-1-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-2-qty, .p-2-price').on('input',function() {
        var qty = parseFloat($('.p-2-qty').val());
        var price = parseFloat($('.p-2-price').val());
        $('.p-2-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-3-qty, .p-3-price').on('input',function() {
        var qty = parseFloat($('.p-3-qty').val());
        var price = parseFloat($('.p-3-price').val());
        $('.p-3-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-4-qty, .p-4-price').on('input',function() {
        var qty = parseFloat($('.p-4-qty').val());
        var price = parseFloat($('.p-4-price').val());
        $('.p-4-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-5-qty, .p-5-price').on('input',function() {
        var qty = parseFloat($('.p-5-qty').val());
        var price = parseFloat($('.p-5-price').val());
        $('.p-5-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-6-qty, .p-6-price').on('input',function() {
        var qty = parseFloat($('.p-6-qty').val());
        var price = parseFloat($('.p-6-price').val());
        $('.p-6-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-7-qty, .p-7-price').on('input',function() {
        var qty = parseFloat($('.p-7-qty').val());
        var price = parseFloat($('.p-7-price').val());
        $('.p-7-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-8-qty, .p-8-price').on('input',function() {
        var qty = parseFloat($('.p-8-qty').val());
        var price = parseFloat($('.p-8-price').val());
        $('.p-8-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-9-qty, .p-9-price').on('input',function() {
        var qty = parseFloat($('.p-9-qty').val());
        var price = parseFloat($('.p-9-price').val());
        $('.p-9-total').val((qty * price ? qty * price : 0).toFixed(4));
    });
    $('.p-10-qty, .p-10-price').on('input',function() {
        var qty = parseFloat($('.p-10-qty').val());
        var price = parseFloat($('.p-10-price').val());
        $('.p-10-total').val((qty * price ? qty * price : 0).toFixed(4));
    });

	$('#addForeignProduct').click(function () {
		modal.find('input').val('');
        var product_currency_inputs = document.querySelectorAll('#product_currency');
        for (let i = 0; i < product_currency_inputs.length; i++) {
            product_currency_inputs[i].value = 'USD';
        }
        $('.proposalHsCode_id').val(null).trigger('change');
        $('#errorProduct').empty();
        $('#errorProduct').removeClass('alert alert-danger');
		modal.find('#p_title_mm').text('ပြည်ပထုတ်ကုန်ပစ္စည်းအသစ်ထည့်မည်');
		modal.find('#p_title_eng').text('Add new foreign product');
		modal.find('#p_label_mm').text('ပြည်ပထုတ်ကုန်ပစ္စည်းအမည်');
		modal.find('#p_label_eng').text('Foreign Product Name');

        modal.find('#product_type').val('product_foreign');
        modal.find('#product_currency_id').val(1);
        
        btnSaveProduct.show();
        btnUpdateProduct.hide();
	});

    $('#addLocalProduct').click(function () {
		modal.find('input').val('');
        var product_currency_inputs = document.querySelectorAll('#product_currency');
        for (let i = 0; i < product_currency_inputs.length; i++) {
            product_currency_inputs[i].value = 'MMK';
        }
        $('.proposalHsCode_id').val(null).trigger('change');
        $('#errorProduct').empty();
        $('#errorProduct').removeClass('alert alert-danger');
        modal.find('#p_title_mm').text('ပြည်တွင်းထုတ်ကုန်ပစ္စည်းအသစ်ထည့်မည်');
		modal.find('#p_title_eng').text('Add new local product');
		modal.find('#p_label_mm').text('ပြည်တွင်းထုတ်ကုန်ပစ္စည်းအမည်');
		modal.find('#p_label_eng').text('Local Product Name');

        modal.find('#product_type').val('product_local');
        modal.find('#product_currency_id').val(2);

        btnSaveProduct.show();
        btnUpdateProduct.hide();
	});

	// Insert Foreign Product Into DB
	btnSaveProduct.click(function (e) {
        e.preventDefault();
        var data = {
            "Description": $(".Description").val(),
            "proposalHsCode_id": $(".proposalHsCode_id").val(),
            "Brand": $(".Brand").val(),

            "qty": [$('.p-1-qty').val(), $('.p-2-qty').val(), $('.p-3-qty').val(), $('.p-4-qty').val(), $('.p-5-qty').val(), $('.p-6-qty').val(), $('.p-7-qty').val(), $('.p-8-qty').val(), $('.p-9-qty').val(), $('.p-10-qty').val()],

            "unit": [$('.p-1-unit').val(), $('.p-2-unit').val(), $('.p-3-unit').val(), $('.p-4-unit').val(), $('.p-5-unit').val(), $('.p-6-unit').val(), $('.p-7-unit').val(), $('.p-8-unit').val(), $('.p-9-unit').val(), $('.p-10-unit').val()],

            "price": [$('.p-1-price').val(), $('.p-2-price').val(), $('.p-3-price').val(), $('.p-4-price').val(), $('.p-5-price').val(), $('.p-6-price').val(), $('.p-7-price').val(), $('.p-8-price').val(), $('.p-9-price').val(), $('.p-10-price').val()],

            "total": [$('.p-1-total').val(), $('.p-2-total').val(), $('.p-3-total').val(), $('.p-4-total').val(), $('.p-5-total').val(), $('.p-6-total').val(), $('.p-7-total').val(), $('.p-8-total').val(), $('.p-9-total').val(), $('.p-10-total').val()],

            "currency": $('#product_currency_id').val(),
            "product_type": $('#product_type').val(),
        };

        $.ajax({
            type: "post",
            url: addProduct,
            data: data,
            dataType: 'json',
            success:function(response){
                if(response.status == 400){
                    $('#errorProduct').empty();
                    $('#errorProduct').addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) {
                        $("#errorProduct").append('<li>' +error+'</li>');
                    });
                }
                else if(response.success){
                    getProduct();
                    alert(response.message);
					modal.modal('hide');
                
                }else{
                    alert(response)
                }
            },
            error:function(error){
                console.log(error)
            }
        });
    });



    $(document).on('click','.editProductBtn',function(){
        $('#errorProduct').empty();
        $('#errorProduct').removeClass('alert alert-danger');

        btnSaveProduct.hide();
        btnUpdateProduct.show();
        modal.find('#p_title_mm').text('ထုတ်ကုန်ပစ္စည်းကိုပြင်ဆင်မည်');
		modal.find('#p_title_eng').text('Update product info');
		modal.find('#p_label_mm').text('ထုတ်ကုန်ပစ္စည်းအမည်');
		modal.find('#p_label_eng').text('Product Name');
        modal.modal('show');
        
        $.ajax({
            url: editProposalProduct,
            data: {id: $(this).val()},
            success: function(res) {
                var currency = res.yearly_products[0].currency_id;
                if(currency == 1){
                    var product_currency_inputs = document.querySelectorAll('#product_currency');
                    for (let i = 0; i < product_currency_inputs.length; i++) {
                        product_currency_inputs[i].value = 'USD';
                    }
                }else if(currency == 2){
                    var product_currency_inputs = document.querySelectorAll('#product_currency');
                    for (let i = 0; i < product_currency_inputs.length; i++) {
                        product_currency_inputs[i].value = 'MMK';
                    }
                }
                $('.modal-body #product_id').val(res.product.id);
                $('.Description').val(res.product.Description);
                $('.Brand').val(res.product.Brand);

                $('.p-1-qty').val(res.yearly_products[0].quantity)
                $('.p-1-unit').val(res.yearly_products[0].unit)
                $('.p-1-price').val(res.yearly_products[0].price)
                $('.p-1-total').val(res.yearly_products[0].total)

                $('.p-2-qty').val(res.yearly_products[1].quantity)
                $('.p-2-unit').val(res.yearly_products[1].unit)
                $('.p-2-price').val(res.yearly_products[1].price)
                $('.p-2-total').val(res.yearly_products[1].total)

                $('.p-3-qty').val(res.yearly_products[2].quantity)
                $('.p-3-unit').val(res.yearly_products[2].unit)
                $('.p-3-price').val(res.yearly_products[2].price)
                $('.p-3-total').val(res.yearly_products[2].total)

                $('.p-4-qty').val(res.yearly_products[3].quantity)
                $('.p-4-unit').val(res.yearly_products[3].unit)
                $('.p-4-price').val(res.yearly_products[3].price)
                $('.p-4-total').val(res.yearly_products[3].total)

                $('.p-5-qty').val(res.yearly_products[4].quantity)
                $('.p-5-unit').val(res.yearly_products[4].unit)
                $('.p-5-price').val(res.yearly_products[4].price)
                $('.p-5-total').val(res.yearly_products[4].total)

                $('.p-6-qty').val(res.yearly_products[5].quantity)
                $('.p-6-unit').val(res.yearly_products[5].unit)
                $('.p-6-price').val(res.yearly_products[5].price)
                $('.p-6-total').val(res.yearly_products[5].total)

                $('.p-7-qty').val(res.yearly_products[6].quantity)
                $('.p-7-unit').val(res.yearly_products[6].unit)
                $('.p-7-price').val(res.yearly_products[6].price)
                $('.p-7-total').val(res.yearly_products[6].total)

                $('.p-8-qty').val(res.yearly_products[7].quantity)
                $('.p-8-unit').val(res.yearly_products[7].unit)
                $('.p-8-price').val(res.yearly_products[7].price)
                $('.p-8-total').val(res.yearly_products[7].total)

                $('.p-9-qty').val(res.yearly_products[8].quantity)
                $('.p-9-unit').val(res.yearly_products[8].unit)
                $('.p-9-price').val(res.yearly_products[8].price)
                $('.p-9-total').val(res.yearly_products[8].total)

                $('.p-10-qty').val(res.yearly_products[9].quantity)
                $('.p-10-unit').val(res.yearly_products[9].unit)
                $('.p-10-price').val(res.yearly_products[9].price)
                $('.p-10-total').val(res.yearly_products[9].total)
            },
            error: function(res) {
                console.log(res);
            }
        });
    })
    btnUpdateProduct.click(function(){
        var data = {
            "product_id" : $('#product_id').val(),

            "Description": $(".Description").val(),
            "proposalHsCode_id": $(".proposalHsCode_id").val(),
            "Brand": $(".Brand").val(),

            "qty": [$('.p-1-qty').val(), $('.p-2-qty').val(), $('.p-3-qty').val(), $('.p-4-qty').val(), $('.p-5-qty').val(), $('.p-6-qty').val(), $('.p-7-qty').val(), $('.p-8-qty').val(), $('.p-9-qty').val(), $('.p-10-qty').val()],

            "unit": [$('.p-1-unit').val(), $('.p-2-unit').val(), $('.p-3-unit').val(), $('.p-4-unit').val(), $('.p-5-unit').val(), $('.p-6-unit').val(), $('.p-7-unit').val(), $('.p-8-unit').val(), $('.p-9-unit').val(), $('.p-10-unit').val()],

            "price": [$('.p-1-price').val(), $('.p-2-price').val(), $('.p-3-price').val(), $('.p-4-price').val(), $('.p-5-price').val(), $('.p-6-price').val(), $('.p-7-price').val(), $('.p-8-price').val(), $('.p-9-price').val(), $('.p-10-price').val()],

            "total": [$('.p-1-total').val(), $('.p-2-total').val(), $('.p-3-total').val(), $('.p-4-total').val(), $('.p-5-total').val(), $('.p-6-total').val(), $('.p-7-total').val(), $('.p-8-total').val(), $('.p-9-total').val(), $('.p-10-total').val()],
        };


        $.ajax({
            type: "POST",
            url: updateProduct,
            data: data,
            dataType: 'json',
            success: function (response) {
                if(response.status == 400){
                    $('#errorProduct').empty();
                    $('#errorProduct').addClass("alert alert-danger");
                    $.each(response.errors, function (key, error) { 
                        $("#errorProduct").append('<li>' +error+'</li>');
                    });
                }
                else if (response.success) {
                    getProduct();
                    alert(response.message);
                    modal.modal('hide');
                }
            },
            error: function (response) {
                console.log(response);
            },
        });
    })

    $(document).on('click','.deleteProductBtn',function(e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete") == true) {
            $.ajax({
                type: "delete",
                url: deleteProposalProduct,
                data: {'id' : $(this).val()},
                success: function (response) {
                    getProduct();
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
    function getProduct(){
        $.ajax({
            url: fetchProduct,
            type: 'GET',
            success: function(res) {
                $('#foreign_exportProduct').empty();
                $('#local_exportProduct').empty();
                var i = 1;
                $.each(res.products, function(key, val) {
                    var code = val.hscode ? val.hscode.code : '-';
                    var row = '<tr>\
                            <td>'+i+++'</td>\
                            <td><button class="btn btn-warning btn-sm editProductBtn" type="button" value="'+val.id+'" ><i class="fas fa-edit"></i></button>\
                            <button class="btn btn-danger btn-sm deleteProductBtn" type="button" value="'+val.id+'" ><i class="far fa-trash-alt"></i></button></td>\
                            <td>'+val.Description+'<br>'+code+'</td>\
                            <td>'+val.Brand+'</td>\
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

                        row += '</tr>';
                    if(val.product_type == 'product_foreign'){
                        $('#foreign_exportProduct').append(row);
                    }else if(val.product_type == 'product_local'){
                        $('#local_exportProduct').append(row)
                    }
                });
            },
            error: function(res) {
                console.log(res);
            }
        });
        
    }
});