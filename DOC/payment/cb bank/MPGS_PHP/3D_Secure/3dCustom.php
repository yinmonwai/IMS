<?php
include("../config/config.php");
	//url parameter
	$secureId=$_POST['secureId'];
	
	//transaction parameter
	$sessionId=$_POST['sessionId'];
	$method=$_POST['method'];
	$apiOperation=$_POST['apiOperation'];
	$orderamount=$_POST['amount'];
	$ordercurrency=$_POST['currency'];
	$pageGenerationMode=$_POST['pageGenerationMode'];
	$responseUrl=$_POST['responseUrl'];
	
    $postUrl = $api_url.'/3DSecureId/'.$secureId;
	
    $datatopost = array(
				"3DSecure"=>array("authenticationRedirect"=>array("pageGenerationMode"=>$pageGenerationMode,
																	"responseUrl"=>$responseUrl
																)),
				"apiOperation"=>$apiOperation,
				"order"=>array("amount"=>$orderamount,
								"currency"=>$ordercurrency
							),
				"session"=>array("id"=>$sessionId)
											
						);/* check 3ds */
				
	$datatopost = json_encode($datatopost);
	//print_r($datatopost) ;
	//echo "<br>------------------------------------------------------------------------------------------------------<br>";
										 
	$result = executeRequest($method,$datatopost,$postUrl,$header);
	//print_r($result);
	$response=(array)json_decode($result,true);
	//print_r($response);
	
	$veResEnrolled = $response['3DSecure']['veResEnrolled'];
	
	if($veResEnrolled == "Y"){
		$acsUrl = $response['3DSecure']['authenticationRedirect']['customized']['acsUrl'];
		$paReq=$response['3DSecure']['authenticationRedirect']['customized']['paReq'];
	}else{
		$acsUrl = "";
		$paReq = "";
		echo '<script>alert("Your card is not 3DSecure Enrollment. Please go back Check 3D Secure Enrollment");history.go(-1);</script>';
	}
	
	

?>
 <!-- Populate the form action attribute with the value returned in the 3DSecure.authenticationRedirect.customized.acsUrl response parameter -->

  <form name="3dsRedirect" action="<?php echo $acsUrl; ?>" method="POST" accept-charset="UTF-8">
 
  <!-- Populate the mandatory PaReq parameter with the value returned in the 3DSecure.authenticationRedirect.customized.paReq response parameter.  -->
  
  <input type="text" name="PaReq" value="<?php echo $paReq; ?>"/>  
 
  <!-- Populate the mandatory TermUrl value with the URL to which you want the payer returned when the authentication process has completed. This should be the same value as supplied in the 3DSecure.authenticationRedirect.responseUrl  parameter to the CHECK_ENROLLMENT request. -->
 
  <input type="text" name="TermUrl" value="<?php echo $responseUrl; ?>"/>

  <!-- The ACS will echo the contents of the mandatory MD parameter when the payer is returned to the URL specified in the TermUrl parameter.  You can use this parameter to establish a link between the ACS request and response. -->

  <input type="text" name="MD" value="<?php echo $secureId; ?>"/> 

  <input type="submit" value="Continue" class="button">

  </form>
