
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
         <h3><center>Simple Pay Operation</center></h3>
		</td>
		<td   width="5%" align="center"  bgcolor="#4682b4">
				<img src="../assets/master_logo.png" alt="Master Card">
		</td>
		</tr>
	</table>
      <p><a href="">Return to the Home Page</a></p> 
	   

        <form action="API_Reporting.php" method="post">

        <table width="60%" align="center" cellpadding="5" border="0">

            <!-- Credit Card Fields -->
            <tr class="title">
                <td colspan="2" height="25"><P><strong>URL Fields</strong></P></td>
            </tr>

            <tr>
                <td colspan="2" height="25">
					<P class="desc">The following fields are only testing and you can be referenced documentation for adding more fields and must be used the corrected format such as "order.id".</P>
				</td>
            </tr>

             <tr class="shade">                
                 <td width="50%"><center> <input type="text" readonly="readonly" name="version" value="1" size="8" maxlength="80" />****version</center></td>
             </tr>
			 
			 <tr>				
                 <td><center> <input type="text" readonly name="merchant" value="merchant" size="20" maxlength="60"/></center></td>
             </tr>

             <tr class="shade">				 
                 <td><center><input type="text" readonly name="orderId" value="order.id" size="20" maxlength="60"/></center></td>
             </tr>

             <tr class="">		
                <td><center><input type="text" readonly name="transactionId" value="transaction.id" size="20" maxlength="60"/></center></td>
             </tr>
			 
			 <tr class="shade">		
                <td><center><input type="text" readonly name="transactionType" value="transaction.type" size="20" maxlength="60"/></center></td>
             </tr>
			 
			  <tr>				
                 <td><center><input type="text" readonly name="transactionAmt" value="transaction.amount" size="20" maxlength="60"/></center></td>
             </tr>

             <tr class="shade">				
                <td><center><input type="text" readonly name="transactionCurrency" value="transaction.currency" size="20" maxlength="60"/></center></td>
             </tr>
			 
			 <tr class="">				
                <td><center><input type="text" readonly name="timeOfRecord" value="timeOfRecord" size="20" maxlength="60"/></center></td>
             </tr>
			 
			 <tr class="shade">	
				 <td colspan="2">The following are the name of columns in your report and can be specified as you like.Notice that the space is invalid in coloum name(e.g Order_Id, not Order Id)</td>
			</tr>
			 
			 <tr>		
                 <td><center><input type="text" name="col_merchant" value="Merchant" size="20" maxlength="60"/></center></td>
             </tr>

             <tr class="shade">				
                 <td><center> <input type="text" name="col_order_id" value="Order_Id" size="20" maxlength="60"/></center></td>
             </tr>

             <tr class="">			
                <td><center><input type="text" name="col_trans_id" value="Transaction_Id" size="20" maxlength="60"/></center></td>
             </tr>
			 
			 <tr class="shade">				
                <td><center><input type="text" name="col_trans_type" value="Transaction_Type" size="20" maxlength="60"/></center></td>
             </tr>
			 
			  <tr>			
                 <td><center><input type="text" name="col_trans_amt" value="Transaction_Amount" size="20" maxlength="60"/></center></td>
             </tr>

             <tr class="shade">			
                <td><center><input type="text" name="col_trans_currency" value="Transaction_Currency" size="20" maxlength="60"/></center></td>
             </tr>
			 
			 <tr class="">				
                <td><center><input type="text" name="col_record_time" value="Record_Time" size="20" maxlength="60"/></center></td>
             </tr>
			 
			 <tr class="shade">			
				 <td colspan="2"><center>The start time and the end can be specified.</center></td>
			</tr>
			
			<tr>		
                 <td><center><input type="text" name="time_record_start" value="2019-08-05T18:38:40" size="20" maxlength="60"/></center></td>
             </tr>

             <tr class="shade">			
                <td><center><input type="text" name="time_record_end" value="2019-08-06T18:43:54" size="20" maxlength="60"/></center></td>
             </tr> 		

             <tr>             
                 <td width="50%"><center> <input type="text" readonly="readonly" name="method" value="GET" size="20" maxlength="80"/></center></td>
             </tr> 

             <tr class="shade">
                 <td colspan="2"><center><input type="submit" name="submit" value="Generate Report"/></center></td>
             </tr>

             <tr><td colspan="2"></td></tr>

             <tr class="shade">
                 <td colspan="2" height="25"><P class="desc"><strong>Note 1:</strong> This field is used by this example to set the HTTP Method for sending the transaction. In your integration, you should determine the HTTP Method in your code and never display it to the card holder or pass it as a hidden field.</P></td>
             </tr>

        </table>
        </form>
        <br/><br/>
    </body>
</html>

<?php
if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['submit']))
    {	if(isset($_POST['method']))	{
		ParseRequest();
	}        
   }
	
function ParseRequest() {
	$merchant = $_POST['merchant'];
	$orderId = $_POST['orderId'];
	$transId=$_POST['transactionId'];
	$transAmt=$_POST['transactionAmt'];
	$transCurrency=$_POST['transactionCurrency'];
	$recordTime=$_POST['timeOfRecord'];
	$col_merchant=$_POST['col_merchant'];
	$col_order_id=$_POST['col_order_id'];
	$col_trans_id=$_POST['col_trans_id'];
	$col_trans_amt=$_POST['col_trans_amt'];
	$col_trans_currency=$_POST['col_trans_currency'];
	$col_record_time=$_POST['col_record_time'];
	$endTime=$_POST['time_record_end'];
	$startTime=$_POST['time_record_start'];
	$method=$_POST['method'];	
	
	$postUrl = "https://cbbank.gateway.mastercard.com/history/version/1/merchant/CBBANKTEST/transaction?columns=".$merchant.",".$orderId.",".$transId.",".$transAmt.",".$transCurrency.",".$recordTime."&columnHeaders=".$col_merchant.",".$col_order_id.",".$col_trans_id.",".$col_trans_amt.",".$col_trans_currency.",".$col_record_time."&timeOfRecord.end=".$endTime."&timeOfRecord.start=".$startTime;
	$credential="merchant.default:dfccd53f0153b351820bc10d4fc8a7a7";	
	$encoded_credential=base64_encode($credential);	
	$header = array('Content-Type: ASCII', 'Authorization: Basic '.$encoded_credential);
	
	 //print_r($datatopost) ;
    
	$ch = curl_init();          
	curl_setopt($ch, CURLOPT_URL, $postUrl);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
	curl_setopt($ch, CURLOPT_REFERER, $postUrl);                                                         
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);	                                                      
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);       
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, false);										 
	$result = curl_exec($ch);	
	print_r($result);
}

?>
