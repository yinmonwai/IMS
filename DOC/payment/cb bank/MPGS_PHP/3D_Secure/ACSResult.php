
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<?php 
//response after submitting ACS form
//print_r($_POST);
//echo "<br>".json_encode($_POST); 

$paRes="";
if(isset($_POST)){
 
$paRes=$_POST['PaRes'];
$secureId=$_POST['MD'];

//echo $secureId;
}else{
	echo "paRes not found";
}
?>   
    <head>
        <title>API Example Code</title>
        <meta http-equiv="Content-Type" content="text/html, charset=iso-8859-1">
		<link rel="stylesheet" type="text/css" href="../assets/paymentstyle.css" />
    </head>

    <body>
		<table align="center" bgcolor="#4682b4" width="60%" >
			<tr>
				<td  width="5%" align="center"  bgcolor="#4682b4">
				<img src="../assets/CBlogo.png" alt="CB Bank">
				</td>
				<td  align="center" width="40%" >
			
				 <h2 style="font-weight:bold;">PHP Example - REST (JSON)</h2>
				 <h3><center>ACS Result<Custom> </center></h3>
				</td>
				<td   width="5%" align="center"  bgcolor="#4682b4">
						<img src="../assets/master_logo.png" alt="Master Card">
				</td>
			</tr>
		</table>
        <p><a href="Index.php">Return to the Home Page</a></p>

        <form action="3DSecurePay.php" method="post" type="hidden">

        <table width="60%" align="center" cellpadding="5" border="0">

           <!-- Credit Card Fields -->
            <tr class="title">
                <td colspan="2" height="25"><P><strong>URL Fields</strong></P></td>
            </tr>

            <tr>
                <td colspan="2" height="25"><P class="desc">Order and Transaction IDs are required and used to calculate the URL along with the version and merchant ID. In your integration, you would calculate these fields within your code and not expose these to the card holder on this page, or pass them as hidden fields.</P></td>
            </tr>			

            <tr class="shade">
                <td align="right" width="50%"><strong>version</strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="version" value="50" size="8" maxlength="80" /></td>
            </tr>
			
            <tr>                
                <td align="right" width="50%"><strong>3DSecure ID</strong></td>
				<td><input type="text" name="secureId" value="<?php echo $secureId; ?>" size="20" maxlength="60"/></td>
            </tr>

            <!--  <tr class="shade">
                 <td align="right" width="50%"><strong>transaction ID</strong></td>
               <td><input type="text" name="transactionId" value="" size="20" maxlength="60"/></td>
            </tr>

            <tr><td colspan="2"></td></tr>-->

            <tr class="title">
                <td colspan="2" height="25"><P><strong>Transaction Fields</strong></P></td>
            </tr>
			
			<tr>                
                <td align="right" width="50%"><strong>3DSecure.paRes</strong></td>
				<td><input type="text" name="paRes" value="<?php echo $paRes;?>" size="20" maxlength="60"/></td>
            </tr>

           
			<tr class="shade">
                <td align="right" width="50%"><strong>apiOperation</strong></td>
                <td width="50%"><input type="text" name="apiOperation" value="PROCESS_ACS_RESULT" size="20" maxlength="200"/> </td>
            </tr>			
			
            <tr class="">
                <td align="right" width="50%"><strong>method</strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="method" value="POST" size="20" maxlength="80"/> ** See Note 1 Below</td>
            </tr>
			<tr>
                <td colspan="2"><center><input type="submit" name="submit" value="ACS Result"/></center></td>
            </tr>

            <tr><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" height="25"><P class="desc"><strong>Note 1:</strong>This field is used by this example to set the HTTP Method for sending the transaction. In your integration, you should determine the HTTP Method in your code and never display it to the card holder or pass it as a hidden field.</P></td>
            </tr>
        </table>
        </form>
        <br/><br/>
  </body>
</html>
   

