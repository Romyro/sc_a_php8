<?php 
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
echo '<div style="font-size:12px; width:90%; margin:5px auto; text-align:right; color:#235A8F; "> Su Ip: '.$ip.'</div>';
if($ip==""){header("Location: index.php"); exit; }
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumario.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<title>JURISPRUDENCIA - SUPREMA CORTE - CARGA</title>
</head>

<body bgcolor="#FFFFFF">
	<div id="container">
		<div id="main">				
			<form action="falloEdita.php" method="get" name="f1" id="f1">
				<input name="id" type="hidden" id="id">
				
				<div id="botFallos">										
					<input name="bModFal" type="submit" class="boton" id="bModFal" value="Modificar Fallo">
					<input name="bEliFal" type="button" class="boton" id="bEliFal" value="Eliminar Fallo" onClick="elimiFal()">
					<input name="bCancela" type="button" class="boton" id="bCancela" value="Cancelar" onClick="cancelaFal()">					
				</div><!--botFallos-->				
			</form>
			
			<div id="esFallo" class="capa"></div><!--esFallo-->				
			
			<div id="sonSumarios" class="capa">				
				<div id="barra">					
					<div id="link"><span class="celTit" id="nuevoLink"></span></div>
					<div id="cantSum"></span>					
				</div><!--barra-->				
			</div><!--sonSumarios-->
			
			<div id="esResultado" class="capa" ></div>
		
		</div><!--main-->
		
		
		
		</div>
	</div><!--container-->
</body>
</html>
<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}
var id = '<? echo $_GET[id]; ?>';
var i = '<a href="sumCarga.php?id='+ id +'">Agregar Sumario</a>';
document.getElementById('id').value = id;
document.getElementById('nuevoLink').innerHTML = i;
setTimeout('muestraFallo()',250);
setTimeout('buscaSum()', 500)

function cancelaFal(){	
	document.f1.action="carga.php";
	document.f1.submit();
}


</script>