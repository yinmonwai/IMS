<html>
<title></title>
<head></head>
<body>
<form method="post">
Order ID: <input type="text" id="order" name="order"/><br>
Order Currency:<input type="text" id="currency" name="currency"/><br>
Operation:<input type="text" id="operation" name="operation"/> (PURCHASE,AUTHORIZE,NONE,VERIFY)<br>
<input type="submit" value="submit" text="submit" name="submit"/><br>
</form>
</body>
</html>
<?php 
if(isset($_POST['submit']))
    {
        ParseRequest();
    }
function ParseRequest() {	
 	$method="POST";
    $postUrl = "https://test-gateway.mastercard.com/api/rest/version/50/merchant/MEIS3399/session";	
	$apiOperation="CREATE_CHECKOUT_SESSION";
	$orderid=$_POST['order'];	
	$ordercurrency=$_POST['currency'];
	$operation=$_POST['operation'];
	
	
	 $datatopost = array(
					"apiOperation"=>$apiOperation,
					"interaction"=>array("operation"=>$operation),
					"order"=>array("currency"=>$ordercurrency,
									"id"=>$orderid));					
					 /* Pay */
					 
	print_r($datatopost);
	$credential='merchant.MEIS3399:c29886fbb13f4d747983dd809480ba13';  
	$encode_credential=base64_encode($credential);
				
	$datatopost = json_encode($datatopost);
	$ch = curl_init();    
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Authorization: Basic '.$encode_credential));	
	curl_setopt($ch, CURLOPT_URL, $postUrl );
	//($ch, CURLOPT_HTTPHEADER, $header);
	curl_setopt($ch, CURLOPT_REFERER, $postUrl);                                                         
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);                                                                     
	curl_setopt($ch, CURLOPT_POSTFIELDS,$datatopost);                                                         
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);       
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, false);          
										 
	$result = curl_exec($ch);
	
	$response=(array)json_decode($result,true);
	
	print_r($response);
		
	 
}
?>