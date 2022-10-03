
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
	
	<link rel="stylesheet" type="text/css" href="../assets/paymentstyle.css" />
	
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
    		<td height="40" width="25%"><strong><a href="TokenCreate.php">Token Create</a></strong><br/>TokenCreate.php</td>
    		<td style="padding-bottom:5px">This is Token creation process and need to add cardnumber as a mandatory field. The return result is auto generation from payment gateway</td>
    	</tr>
    	<tr>
    		<td height="40" width="25%"><strong><a href="TokenCreateMS.php">Token Create(Merchant-Supply)</a></strong><br/>TokenCreateMS.php</td>
    		<td style="padding-bottom:5px">This token creation can be setup by merchant in various type. It can include both string and integer numbers.</td>
    	</tr>
		<tr>
    		<td height="40" width="25%"><strong><a href="TokenDelete.php">Token Delete</a></strong><br/>TokenDelete.php</td>
    		<td style="padding-bottom:5px">Token deletion process need previous created token Id that want to delete as a mandatory field</td>
    	</tr>
    	<tr>
    		<td height="40" width="25%"><strong><a href="TokenRetrieve.php">Token Retrieve</a></strong><br/>TokenRetrieve.php</td>
    		<td style="padding-bottom:5px">Can generate created token ID from this function.</td>
    	</tr>
    	<tr>
    		<td height="40" width="25%"><strong><a href="TokenUpdate.php">Token Update</a></strong><br/>TokenUpdate.php</td>
    		<td style="padding-bottom:5px">We can update expiry date of card by using token update option.</td>
    	</tr>
		<tr>
    		<td height="40" width="25%"><strong><a href="TokenUpdateMS.php">Token Update(Merchant-Supply)</a></strong><br/>TokenUpdateMS.php</td>
    		<td style="padding-bottom:5px">Token Update process made by merchant supplied token.</td>
    	</tr>
    </table>		
    </body>
</html>

