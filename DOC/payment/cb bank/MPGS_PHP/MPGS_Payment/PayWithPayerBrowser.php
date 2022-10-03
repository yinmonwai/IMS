<?php 
    session_start();  
    include("../config/constant.php");
    $api_version = isset($version) ? $version : '';

    $order_id = isset($orderID) ? $orderID : '';
    $trxn_id = isset($transactionID) ? $transactionID : '';

    $currency = isset($trxnCurrency) ? $trxnCurrency : '';
    $amount = isset($trxnAmount) ? $trxnAmount : '';
    $url = '';
    $url .= ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
    $url .= "://".$_SERVER['HTTP_HOST'];
    $url .= $_SERVER['REQUEST_URI'];

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <title>API Example Code</title>
        <meta http-equiv="Content-Type" content="text/html, charset=iso-8859-1">
        <link rel="stylesheet" type="text/css" href="../assets/paymentstyle.css" />
    </head>

    <body>
		<table align="center" bgcolor="#4682b4" width="60%" >
			<tr >
			<td  width="5%" align="center"  bgcolor="#4682b4">
			<img src="../assets/CBlogo.png" alt="CB Bank">
			</td>
			<td  align="center" width="40%" >
		
			 <h2 style="font-weight:bold;">PHP Example - REST (JSON)</h2>
			 <h3><center>Initiate Browser Payment</center></h3>
			</td>
			<td   width="5%" align="center"  bgcolor="#4682b4">
					<img src="../assets/master_logo.png" alt="Master Card">
			</td>
			</tr>
		</table>
        <p><a href="Index.php">Return to the Home Page</a></p>

        <form method="post">

        <table width="60%" align="center" cellpadding="5" border="0">

            <!-- Credit Card Fields -->
            <tr class="title">
                <td colspan="2" height="25"><P><strong>URL Fields</strong></P></td>
            </tr>

            <tr>
                <td colspan="2" height="25"><P class="desc">Order and Transaction IDs are required and used to calculate the URL along with the version and merchant ID. In your integration, you would calculate these fields within your code and not expose these to the card holder on this page, or pass them as hidden fields.</P></td>
            </tr>			

            <tr class="shade">
                <td align="right" width="50%"><strong>version </strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="version" value="<?php echo $api_version; ?>" size="8" maxlength="80" /></td>

               </tr>
			   <tr class="shade">
                <td align="right" width="50%"><strong>order.Id</strong></td>
                <td width="50%"><input type="text"  name="orderId" value="pay_bro_<?php echo $order_id; ?>" size="25%" maxlength="80" /></td>
            </tr>
			<tr class="shade">
                <td align="right" width="50%"><strong>transaction.Id</strong></td>
                <td width="50%"><input type="text"  name="transactionId" value="pay_bro_<?php echo $trxn_id ?>" value="" size="25%" maxlength="80" /></td>
            </tr>
 
            <tr><td colspan="2"></td></tr>

            <tr class="title">
                <td colspan="2" height="25"><P><strong>&nbsp;Data Fields</strong></P></td>
            </tr>
			    <tr class="shade">
                <td align="right" width="50%"><strong>method </strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="method" value="PUT" size="20" maxlength="80"/> ** See Note 1 Below</td>
            </tr>

            <tr>
                <td align="right" width="50%"><strong>apiOperation </strong></td>
                <td width="50%"><input type="text"  name="apiOperation" value="INITIATE_BROWSER_PAYMENT" size="30" maxlength="80"/></td>
            </tr>
			 <tr>                
                <td align="right" width="50%"><strong>browserPayment.operation</strong></td>
				<td><input type="text" name="browserPaymentoperation" value="PAY" size="30" maxlength="60"/></td>
            </tr>

            <tr class="shade">
                 <td align="right" width="50%"><strong>browserPayment.returnUrl </strong></td>
               <td><input type="text" name="browserPaymentreturnUrl" value="<?php echo $url; ?>" size="50" maxlength="60"/></td>
            </tr>

	
			<tr>                
                <td align="right" width="50%"><strong>order.amount</strong></td>
				<td><input type="text" name="orderamount" value="<?php echo $amount; ?>" size="20" maxlength="60"/></td>
            </tr>
			<tr>                
                <td align="right" width="50%"><strong>order.currency</strong></td>
				<td><input type="text" name="ordercurrency" value="<?php echo $currency; ?>" size="20" maxlength="60"/></td>
            </tr>
<tr>                
                <td align="right" width="50%"><strong>sourceOfFunds.type</strong></td>
				<td><input type="text" name="sourceOfFundstype" value="UNION_PAY" size="20" maxlength="60"/>NOTE:UNION_PAY</td>
            </tr>

            <tr>
                <td colspan="2"><center><input type="submit" name="submit" value="INITIATE_BROWSER_PAYMENT"/></center></td>
            </tr>

            <tr><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" height="25"><P class="desc"><strong>Note 1:</strong> This field is used by this example to set the HTTP Method for sending the transaction. In your integration, you should determine the HTTP Method in your code and never display it to the card holder or pass it as a hidden field.</P></td>
            </tr>

        </table>

        </form>
        <br/><br/>
    </body>
</html>
<?php
if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['submit']))
    {
        ParseRequest();
    }
    
function ParseRequest() {
    include( "../config/config.php");    
    //url parameter
    $orderId=$_POST['orderId'];
    $transactionId=$_POST['transactionId'];
    
    //transaction parameter
    $method=$_POST['method'];
    $apiOperation=$_POST['apiOperation'];
    $orderamount=$_POST['orderamount'];
    $ordercurrency=$_POST['ordercurrency'];
    $sourceOfFundstype=$_POST['sourceOfFundstype'];
    $browserPaymentoperation=$_POST['browserPaymentoperation'];
    $browserPaymentreturnUrl=htmlspecialchars($_POST['browserPaymentreturnUrl']);
    $postUrl = $upiurl.'/order/'.$orderId.'/transaction/'.$transactionId;
    //echo "Post url is ".$postUrl;
 
    $datatopost = array(
                "apiOperation"=>$apiOperation,
                "browserPayment"=>array("operation"=>$browserPaymentoperation,
                                        "returnUrl"=>str_replace("\r","",$browserPaymentreturnUrl)),
                "order"=>array("amount"=>$orderamount,
                                "currency"=>$ordercurrency
                ),
                "sourceOfFunds"=>array("type"=>$sourceOfFundstype)                 
                ); /* NITIATE_BROWSER_PAYMENT */
                
    $datatopost = json_encode($datatopost);
 error_log("Simple Pay With Payer Browser Post URL ".$postUrl." Post Data ".$datatopost); //
    // $header is from config.php;
    $result=executeRequest($method,$datatopost,$postUrl,$header);
    // error_log("Pay With PayerBrowser URL ".$postUrl);
    // error_log("Pay With PayerBrowser Post Data ".$datatopost);
    $data_response=json_decode($result,true);
    //$data_response_url=$data_response['browserPayment']['redirectUrl'];
    $redirect_url=$data_response['browserPayment']['redirectUrl'];
    
    echo "redirectUrl:".$redirect_url;
    error_log("RedirectUrl ".$redirect_url);
    echo $datatopost;
    if ($redirect_url != null){
       echo '<script type="text/javascript" language="Javascript">window.open("'.$redirect_url.'");</script>';
    }
}
?>

