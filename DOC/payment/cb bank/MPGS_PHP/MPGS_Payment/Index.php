
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
	<link rel="stylesheet" type="text/css" href="../assets/paymentstyle.css"/>
	<head>
		<title>API Example Code</title>
		<meta http-equiv="Content-Type" content="text/html, charset=iso-8859-1">  
	</head>
	
	<body>
		<table align="center" bgcolor="#4682b4" width="60%" >
		<tr >
		<td  width="5%" align="center"  bgcolor="#4682b4">
		<img src="../assets/CBlogo.png" alt="CB Bank">
		</td>
		<td  align="center" width="40%" >	
		 <h2 style="font-weight:bold;">API: REST(JSON)</h2>
         <h3><center>PHP Example Code Set</center></h3>
		</td>
		<td   width="5%" align="center"  bgcolor="#4682b4">
			<img src="../assets/master_logo.png" alt="Master Card">
		</td>
		</tr>
	</table>
    <br/>
		   <p ><a href="..\Index.php">Return to the Main Page</a></p> 
    <div style="width:60%;position:absolute;left:20%">
    	<p style="color:#000000">This set contains working example code to help you integrate your application into the payment gateway. Below are the transaction types covered in this example.</p>
    <table align="center">
    	<tr>
    		<td height="40" width="25%"><strong><a href="Authorize.php">Simple Authorize</a></strong><br/>Authorize.php</td>
    		<td style="padding-bottom:5px">Simple authorization transaction.Session is created using basic fields like Card Number, Expiry, Card Security Code.This session can be used to authorize.Transaction includes sessionid instead of card information and other required fields such as Amount, Currency, IP Address and Order & Transaction References. Requires merchant to specify Order & Transaction IDs.</td>
    	</tr>
        <tr>
            <td height="40" width="25%"><strong><a href="AuthorizeWithSession.php">Authorize With Session</a></strong><br/>AuthorizeWithSession.php</td>
            <td style="padding-bottom:5px">Simple authorization transaction. Includes only basic fields like Card Number, Expiry, Card Security Code, Amount, Currency, IP Address and Order & Transaction References. Requires merchant to specify Order & Transaction IDs.</td>
        </tr>
		<tr>
    		<td height="40" width="25%"><strong><a href="AuthorizeWithToken.php">Authorize With Token</a></strong><br/>AuthorizeWithToken.php</td>
    		<td style="padding-bottom:5px">Authorization transaction with tokenization. Includes only basic fields token ID and token Requestor ID and does not need session ID.</td>
    	</tr>
    	<tr>
    		<td height="40" width="25%"><strong><a href="Pay.php">Simple Pay</a></strong><br/>Pay.php</td>
    		<td style="padding-bottom:5px">Simple pay (aka purchase) transaction. Includes only basic fields like Card Number, Expiry, Card Security Code, Amount, Currency, IP Address and Order & Transaction References. Requires merchant to specify Order & Transaction IDs.</td>
    	</tr>
        <tr>
            <td height="40" width="25%"><strong><a href="PayWithSession.php">Pay With Session</a></strong><br/>PayWithSession.php</td>
            <td style="padding-bottom:5px">Simple pay (aka purchase) transaction. Session is created using basic fields like Card Number, Expiry, Card Security Code.This session can be used to purchase.Transaction includes sessionid instead of card information and other required fields such as Amount, Currency, IP Address and Order & Transaction References. Requires merchant to specify Order & Transaction IDs.</td>
        </tr>
		<tr>
    		<td height="40" width="25%"><strong><a href="PayWithToken.php">Pay With Token</a></strong><br/>PayWithToken.php</td>
    		<td style="padding-bottom:5px">Simple pay (aka purchase) transaction. Includes basic fields like Card Number, Expiry, Card Security Code, Amount, Currency, Token,TokenRequestorID,IP Address and Order & Transaction References. Requires merchant to specify Order & Transaction IDs.</td>
    	</tr>
    	<tr>
    		<td height="40" width="25%"><strong><a href="Capture.php">Simple Capture</a></strong><br/>Capture.php</td>
    		<td style="padding-bottom:5px">Captures against an existing Order. Includes the Amount and Currency as well as requiring the merchant to specify the Transaction ID for the capture and the Order ID created from the initial authorisation operation.</td>
    	</tr>
    	<tr>
    		<td height="40" width="25%"><strong><a href="Refund.php">Simple Refund</a></strong><br/>Refund.php</td>
    		<td style="padding-bottom:5px">Refunds against an existing Order. Includes the Amount and Currency as well as requiring the merchant to specify the Transaction ID for the refund and the Order ID created from the initial authorisation or pay operation.</td>
    	</tr>
		<tr>
    		<td height="40" width="25%"><strong><a href="Void.php">Simple Void</a></strong><br/>Void.php</td>
    		<td style="padding-bottom:5px">Voids a previous transaction. Requires the merchant to specify the Transaction ID and Order ID of the transaction to void. Includes basic fields like Transaction Reference.</td>
    	</tr>		
		<tr>
    		<td height="40" width="25%"><strong><a href="Verify.php">Verification</a></strong><br/>Verify.php</td>
    		<td style="padding-bottom:5px">Request to verify the cardholder's account before processing the financial transaction. The card is verified using the verification method supported by the acquirer and the data provided in the request.</td>
    	</tr>
		<tr>
    		<td height="40" width="25%"><strong><a href="Retrieve.php">Retrieve Order</a></strong><br/>Retrieve.php</td>
    		<td style="padding-bottom:5px">Request to retrieve the details of an order and all transactions associated with this order.</td>
    	</tr>
		<tr>
    		<td height="40" width="25%"><strong><a href="RetrieveTransaction.php">Retrieve Transaction</a></strong><br/>RetrieveTransaction.php</td>
    		<td style="padding-bottom:5px">Request to retrieve the details of a transaction. For example you can retrieve the details of an authorization that you previously executed.</td>
    	</tr>
    </table>		
   </body>
</html>

