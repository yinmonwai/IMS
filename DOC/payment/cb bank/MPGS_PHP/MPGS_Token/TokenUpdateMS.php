
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <title>API Example Code</title>
        <meta http-equiv="Content-Type" content="text/html, charset=iso-8859-1">
		<link rel="stylesheet" type="text/css" href="../assets/paymentstyle.css" />
    </head>

    <body>
	<div style="width:60%;position:absolute;left:20%">
        <table align="center" bgcolor="#4682b4" width="100%" >
		<tr >
		<td  width="5%" align="center"  bgcolor="#4682b4">
		<img src="../assets/CBlogo.png" alt="CB Bank">
		</td>
		<td  align="center" width="40%" >
	
		 <h2 style="font-weight:bold;">PHP Example - REST (JSON)</h2>
         <h3><center>Update Token Operation (Merchant Supply Token)</center></h3>
		</td>
		<td   width="5%" align="center"  bgcolor="#4682b4">
				<img src="../assets/master_logo.png" alt="Master Card">
		</td>
		</tr>
	</table>
      <p><a href="Index.php">Return to the Home Page</a></p> 
        <form action="TokenCreateMS.php" method="post">
		
        <table width="100%" align="center" cellpadding="0" border="0">
                        
            <tr class="shade">
               <td colspan="2" height="25"><P class="desc">These credential fields are required for this test harness only. In your integration, you would add these fields within your serverside code and not expose these to the card holder on this page, or pass them as hidden fields.</P></td>
            </tr>


       
            <!-- Credit Card Fields -->
            <tr class="title">
                <td colspan="2" height="25"><P><strong>Transaction Fields</strong></P></td>
            </tr>

			<tr>
                <td align="right" width="50%"><strong>method </strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="method" value="PUT" size="20" maxlength="80"/> ** See Note 1 Below</td>
            </tr>
			
            <tr  class="shade">
                <td align="right" width="50%"><strong>session.id</strong></td>
                <td><input type="text" name="sessionid" value="" size="20" maxlength="60"/></td>
            </tr>

			<tr>
                <td align="right" width="50%"><strong>token.id</strong></td>
                <td><input type="text" name="tokenid" value="" size="20" maxlength="60"/>  New Token</td>				
            </tr>
			
            <tr  class="shade" >
                <td align="right" width="50%"><strong>apiOperation </strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="apiOperation" value="TOKENIZE" size="20" maxlength="80"/></td>
            </tr>

            <tr>
                <td align="right"><strong>sourceOfFunds.type </strong></td>
                <td><input type="text" name="sourceOfFundstype" value="CARD" size="19" maxlength="80"/></td>
            </tr>
			
			<tr class="shade">
                <td align="right"><strong>sourceOfFunds.token </strong></td>
                <td><input type="text" name="sourceOfFundstoken" value="" size="19" maxlength="80"/>  ID of the existing Token to update</td>
            </tr>
            
		   <tr>
               <td colspan="2"></td>
           </tr>
		   
		   <tr>
               <td colspan="2"><center><input type="submit" name="submit" value="Create Token"/></center></td>
           </tr>
		   <tr  class="shade">
                <td colspan="2" height="25"><P class="desc"><strong>Note 1:</strong> This field is used by this example to set the HTTP Method for sending the transaction. In your integration, you should determine the HTTP Method in your code and never display it to the card holder or pass it as a hidden field.</P></td>
            </tr>

        </table>

        </form>
		</div>
        <br/><br/> 
    </body>
</html>

<?php
if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['submit']))
    {
        ParseRequest();
    }
	
function ParseRequest() {
	include("../config/config.php");
	$tokenId=$_POST['tokenid'];
	$sessionId=$_POST['sessionid'];
	$sourceOfFundstoken=$_POST['sourceOfFundstoken'];
	$sourceOfFundstype=$_POST['sourceOfFundstype'];
	$method=$_POST['method'];
	//echo $tokenId;
    $postUrl = $api_url.'/token/'.$tokenId; 
    $datatopost = array(
				"session"=>array("id"=>$sessionId),
		 		"sourceOfFunds"=>array("token"=>$sourceOfFundstoken,
										"type"=>$sourceOfFundstype
										)
				); /* update token (MS)*/
				
	$datatopost = json_encode($datatopost);
	 //print_r($datatopost) ;
	
	getResp($method,$datatopost,$postUrl,$header);
}

?>