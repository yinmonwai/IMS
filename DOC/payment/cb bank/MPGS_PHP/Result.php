<html>
<head>
<link rel="stylesheet" type="text/css" href="assets/paymentstyle.css" />
<meta charset="ISO-8859-1">
<title>Insert title here</title>
</head>
<body>
<div style="width:60%;position:absolute;left:20%">
	<table align="center" bgcolor="#4682b4" width="100%" >
		<tr >
		<td  width="5%" align="center"  bgcolor="#4682b4">
		<img src="assets/CBlogo.png" alt="CB Bank">
		</td>
		<td  align="center" width="40%" >
	
		 <h2 style="font-weight:bold;">PHP Example - REST (JSON)</h2>
         <h3><center>Response Page</center></h3>
		</td>
		<td   width="5%" align="center"  bgcolor="#4682b4">
			<img src="assets/master_logo.png" alt="Master Card">
		</td>
		</tr>
		</table>
		<p><a href="javascript:history.go(-1)">GO BACK</a></p>	
		<p id="result" style="color:#000;" align="left" ></p>
		<div width="400px" id ="response"></div>
		</div>		
</body>
<?php 
include('config/config.php');
session_start();
$param = $_SESSION['res'];
?>
<script type="text/javascript">    
    var ressobj =  <?php echo $param; ?>; 
	console.log(ressobj);    
    if (ressobj != null && ressobj != '') {
    //json = JSON.parse(ressobj);
    var result = ressobj.result;        
    var str = JSON.stringify(ressobj, undefined, 3);
    document.getElementById('result').innerHTML = "Transaction " + result + "!";
    document.getElementById('response').innerHTML = "<pre>" + str + "</pre>";       
    } else {
        document.getElementById('result').innerHTML = "PAYMENT Error!";
    }    
   </script>
</html>