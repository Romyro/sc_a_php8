<?php 
$edi="rubinzal";
include("../funciones/ip.php");
$Ip = esPodJud($edi);
if($Ip==""){header("Location: http://suscriptores.rubinzal.com.ar/login"); exit; }
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Torres</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">


<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }

body{width:100%; margin:0px auto; background-color:#FFFFFF; padding:0px; text-align:center; }


iframe{width:99%; border:0; margin:auto;  } 

</style>


</head>

<body id="bo">
	
	<iframe id="fr" src="52888_Torres.pdf"></iframe>
				
				


<script language="javascript" type="text/javascript">

// BIEN
var x = document.defaultView; //alert(x);
var w = x.innerWidth; //alert(w);
var h = x.innerHeight; //alert(h);
document.getElementById('fr').style.height = h + "px";

</script>

</body>
</html>
