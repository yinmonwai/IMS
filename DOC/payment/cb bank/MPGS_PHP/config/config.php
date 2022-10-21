<?php

/*Your Merchant ID*/
$merchantID="";


/*Your API Credential Password */
$pwd="";


//api version number
$version=50;


/* live url*/

$base_url="https://cbbank.gateway.mastercard.com";

//url to call api
$api_url=$base_url."/api/rest/version/".$version."/merchant/".$merchantID;

//session.js url
$sessionjs_url=$base_url."/form/version/".$version."/merchant/".$merchantID."/session.js";

//hosted check out url
$hostedcheckout_url=$base_url."/checkout/version/".$version."/checkout.js";

//api credential
$credential="merchant.".$merchantID.":".$pwd;

//base 64 encoded credential
$encoded_credential=base64_encode($credential);


// api authorization
$header = array('Content-Type: application/json', 'Authorization: Basic '.$encoded_credential);

function getResp($method,$datatopost,$postUrl,$header)
{	
	$resp = executeRequest($method,$datatopost,$postUrl,$header);
	session_start();
	$_SESSION["res"]=(string)$resp;	
	echo '<script type="text/javascript">location.href ="../Result.php";</script>';
}

function executeRequest($method,$datatopost,$postUrl,$header)
{
	$ch = curl_init();          
	curl_setopt($ch, CURLOPT_URL, $postUrl);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
	curl_setopt($ch, CURLOPT_REFERER, $postUrl);                                                         
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
	curl_setopt($ch, CURLOPT_POSTFIELDS,$datatopost);                                                        
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);       
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, false);										 
	$result = curl_exec($ch);
	return $result;	
}

?>