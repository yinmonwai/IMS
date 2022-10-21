
<?php
include("../config/config.php");
	//url parameter
	$orderId=$_POST['orderId'];
	$transactionId=$_POST['transactionId'];
	
	//transaction parameter
	$sessionId=$_POST['sessionId'];
	$method=$_POST['method'];
	$apiOperation=$_POST['apiOperation'];
	$secureId=$_POST['secureId'];
	$orderamount=$_POST['orderamount'];
	$ordercurrency=$_POST['ordercurrency'];
	
    $postUrl = $api_url.'/order/'.$orderId.'/transaction/'.$transactionId;
	
    $datatopost = array(
				"3DSecureId"=>$secureId,
				"apiOperation"=>$apiOperation,
				"order"=>array("currency"=>$ordercurrency,
								"amount"=>$orderamount),
				"session"=>array("id"=>$sessionId)	
			); /* final result */
				
	$datatopost = json_encode($datatopost);
	//print_r($datatopost) ;

	getResp($method,$datatopost,$postUrl,$header);

?>

