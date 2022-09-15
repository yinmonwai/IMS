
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
	
		 <h2 style="font-weight:bold;">PHP Example - REST (JSON)</h2>
         <h3><center>Check 3D Secure Enrollment <Custom> </center></h3>
		</td>
		<td   width="5%" align="center"  bgcolor="#4682b4">
				<img src="../assets/master_logo.png" alt="Master Card">
		</td>
		</tr>
	</table>
        <p><a href="Index.php">Return to the Home Page</a></p>

        <form action="3dCustom.php" method="post">

        <table width="60%" align="center" cellpadding="5" border="0">

           <!-- Credit Card Fields -->
            <tr class="title">
                <td colspan="2" height="25"><P><strong>URL Fields</strong></P></td>
            </tr>
            <tr class="shade">
                <td align="right" width="50%"><strong>version </strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="version" value="50" size="8" maxlength="80" /></td>
            </tr>
			
            <tr>                
                <td align="right" width="50%"><strong>3DSecure ID</strong></td>
				<td><input type="text" name="secureId" value="" size="20" maxlength="60"/></td>
            </tr>
			
            <tr class="title">
                <td colspan="2" height="25"><P><strong>Transaction Fields</strong></P></td>
            </tr>
			
			<tr>                
                <td align="right" width="50%"><strong>3DSecure.authenticationRedirect.pageGenerationMode </strong></td>
				<td><input type="text" name="pageGenerationMode" value="CUSTOMIZED" size="20" maxlength="60"/></td>
            </tr>

            <tr class="shade">
                <td align="right" width="50%"><strong>3DSecure.authenticationRedirect.responseUrl</strong></td>
                <td width="50%"><input type="text" name="responseUrl" value="http://localhost/MPGS_UAT/3D_Secure/ACSResult.php" size="20" maxlength="100%"/></td>
            </tr>				
						
			<tr class="shade">
                <td align="right" width="50%"><strong>apiOperation</strong></td>
                <td width="50%"><input type="text" name="apiOperation" value="CHECK_3DS_ENROLLMENT" size="20" maxlength="200"/> </td>
            </tr>
			
			<tr>                
                <td align="right" width="50%"><strong>order.amount</strong></td>
				<td><input type="text" name="amount" value="" size="20" maxlength="60"/></td>
            </tr>

            <tr class="shade">
                <td align="right" width="50%"><strong>order.currency</strong></td>
                <td width="50%"><input type="text" name="currency" value="" size="20" maxlength="80"/></td>
            </tr>
							
			 <tr>                
                <td align="right" width="50%"><strong>session.id</strong></td>
				<td><input type="text" name="sessionId" value="" size="20" maxlength="60"/></td>
            </tr>

            <tr class="shade">
                <td align="right" width="50%"><strong>method </strong></td>
                <td width="50%"><input type="text" readonly="readonly" name="method" value="PUT" size="20" maxlength="80"/> ** See Note 1 Below</td>
            </tr>
                <td colspan="2"><center><input type="submit" name="submit" value="3D Secure"/></center></td>
            </tr>

            <tr><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" height="25"><P class="desc"><strong>Note 1:</strong> This field is used by this example to set the HTTP Method for sending the transaction. In your integration, you should determine the HTTP Method in your code and never display it to the card holder or pass it as a hidden field.</P></td>
            </tr>

        </table>
		
    </form><br/><br/>
    
  </body>
  
</html>
   

