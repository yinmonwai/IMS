<?php

include("../config/config.php"); 

	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		$request_raw_data = array(
						"apiOperation" => "CREATE_CHECKOUT_SESSION",
						"interaction"  => array("operation" => $_POST['apiOperation'] ),
						"order"		   => array("amount" => $_POST['amount'], "currency" => $_POST['currency'], "id" => $_POST['id'])
					);

		$result =executeRequest( $_SERVER['REQUEST_METHOD'], json_encode($request_raw_data), $api_url."/session", $header);

		if($result != null)
		{
			error_log($result);
			$response = (array)json_decode($result,true);
			if(array_key_exists('session', $response))
			{
				echo $response['session']['id'];
			}
			
		}

		// $output = $api->formatJsonApiResult($result, FALSE);
		// if($output['result']['status'] == 'SUCCESS')
		// {
		// 	error_log($output['response']['session']['id']);
		// 	echo $output['response']['session']['id'];
		// }else
		// {
		// 	error_log('fail');
		// 	echo 'fail';
		// }

	}
	else
	{
		//error_log('fail');
		echo 'fail';
	}







?>