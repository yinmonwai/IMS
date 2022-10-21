<?php include("../config/config.php"); ?>
<html>

 <link rel="stylesheet" type="text/css" href="../assets/paymentstyle.css" />

    <head>
	 <script src="<?php echo $hostedcheckout_url; ?>"
                data-error="errorCallback"
                data-cancel="cancelCallback"
                 data-complete="completeCallback">
        </script>

      
    </head>
    <body>
        <h1 style="text-align:center;">Hosted Checkout</h1>
		<table align="center" bgcolor="#4682b4" >
			<tr>
				<td  width="17.8%" align="center"  bgcolor="#4682b4">
					<img src="../assets/CBlogo.png" alt="CB Bank">
				</td>
				<td  align="center" width="40%" >	
					<h2 style="font-weight:bold;">PHP Example - REST (JSON)</h2>
					<h3>Simple Pay Operation</h3>
				</td>
				<td   width="20%" align="center"  bgcolor="#4682b4">
					<img src="../assets/master_logo.png" alt="Master Card">
				</td>
			</tr>
		</table>
	     <p><a href="Index.php">Return to the Home Page</a></p> 
		  
	<table width="60%" align="center">
	<tr >
	<td>
	<p style="color:#000000">
		The Hosted Checkout model allows you to collect payment details from your payer through an interaction hosted and displayed by the MasterCard Payment Gateway. With this model of integration, you never see or handle payment details directly because these are collected by the hosted payment interface and submitted directly from the payer's browser to the MasterCard Payment Gateway.
		</p>
	</td>
	</tr>
		<tr>
	<td>
	<p style="color:#000000;font-weight:bold;" >Hosted Checkout can be implemented as:
		<li>
		A Lightbox in a modal dialog over the top of your existing merchant website.
		</li>
		<li>
		A Hosted Payment Page is a web page hosted and displayed by the MasterCard Payment Gateway.
		</li>
	</p>
	</td>
	</tr>
	<tr>
	<td>
	<p align="center" style="color:black">Amount:<input type="textbox" id="txtpaymentAmount" value ="100" name="txtpaymentAmount" size="20" maxlength="80" /></p>	
	</td>
	</tr>
	<tr>
		<td>
			<p align="center" style="color:black">Currency:<input type="textbox" id="txtcurrency" value="MMK" name="txtcurrency" size="20" maxlength="80" /></p>	
		</td>
	</tr>
	<tr>
		<td>
			<p align="center" style="color:black">Order ID :<input type="textbox" id="txtOrderId" value="ord_id_098383" name="txtOrderId" size="20" maxlength="80" /></p>	
		</td>
	</tr>
	<tr>
		<td>
			<p align="center" style="color:black">Order Ref:<input type="textbox" id="txtOrderRef" value="ord_ref_93838" name="txtpaytype" size="20" maxlength="80" /></p>	
		</td>
	</tr>
	<tr>
		<td>
			<p align="center" style="color:black">Payment Type:<input type="textbox" id="txtpaytype" name="txtpaytype" size="20" 
				value ="PURCHASE" maxlength="80" /></p>	
		</td>
	</tr>
	<tr>
	<td class="shade" align="center">
	        <input type="button" value="Pay with Lightbox" onclick="getSession('lightBox');" />
        <input type="button" value="Pay with Payment Page" onclick="getSession('payment');" /> 
	</td>
	</tr>
	</table>
	
			<script type="text/javascript">

			var session_id = '';
			
            function errorCallback(error) {
                  console.log(JSON.stringify(error));
            }
            function cancelCallback() {				
                  console.log('Payment cancelled');
            }

            function completeCallback()
            {
            	console.log('success');
            }
			
			function getSession(value)
            {
            var xhttp = new XMLHttpRequest();

 

            xhttp.open("POST", "http://localhost/MPGS_PHP/mpgs_sample/HostedCheckout/getCheckoutSessionValue.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            //xhttp.send("fname=Henry&lname=Ford");
           // xhttp.timeout = 3000;
            xhttp.send("amount="+document.getElementById('txtpaymentAmount').value+"&currency="+document.getElementById('txtcurrency').value+"&apiOperation="+document.getElementById('txtpaytype').value
                +"&id="+document.getElementById('txtOrderId').value);
            xhttp.onreadystatechange = function() 
            {
                if (this.readyState == 4 && this.status == 200) 
                {
                    session_id = this.responseText;
                  //  console.log("session get session value "+session_id);
                    if(value == 'lightBox')
                    {
                        Checkout.showLightbox();
                    }else if(value == 'payment')
                    {
                        Checkout.showPaymentPage();
                    }
                }else
                {
                    return '';
                }
            };

 

            
        }
        
        function lightBox()
        {
            session_id = getSession('lightBox');

 

        }

 

        function paymentPage()
        {
            session_id = getSession('payment');
        }
			
            Checkout.configure({

            	session: { 
                        id: function()
                        {
                        	return session_id
                        }
                   },

                merchant: '<?php echo $merchantID; ?>',
                order: {
                    amount: function() {
                        //Dynamic calculation of amount
                     	var	 Amount = document.getElementById('txtpaymentAmount').value;
						Amt = parseFloat(Amount);
                        return Amt;
                    },
                    currency: function()
					{
						var	 curr = document.getElementById('txtcurrency').value;

						currency = String(curr);
						console.log(currency);
						return currency;
					},
                    description: 'Ordered goods',
					reference:function(){
                    	var ref = document.getElementById('txtOrderRef').value;
                    	return ref;
                    },
                   id: document.getElementById('txtOrderId').value
                },
				
				
							
               interaction: {
					operation : function()
					{
                    	var paytype = document.getElementById('txtpaytype').value;
                    	return paytype;
                    },
					merchant      : {
						name   : '<?php echo $merchantID; ?>',
						address: {
									  line1: '200 Sample St',
									  line2: '1234 Example Town'            
						},						
						phone  : '09123456789'
						//logo   : 'https://10.10.6.21:8443/MPGS_LIVE/assets/CBlogo.png'
					},
					locale        : 'en_US',
					theme         : 'default',
					displayControl: {
						billingAddress  : 'OPTIONAL',
						customerEmail   : 'OPTIONAL',
						orderSummary    : 'SHOW',
						shipping        : 'HIDE'
					}
				},
    			
				
            });
        </script>	
		
	
		<br>		
       
    </body>
</html>