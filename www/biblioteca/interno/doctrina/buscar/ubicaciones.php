<?php 
/*include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
*/
?>

<!--<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">-->
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/ubicaciones.js"></script>
	<!--
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/pie.js"></script>	
	-->
	<link href="css/estilos.css" rel="stylesheet" type="text/css" media="screen" >
	<link href="css/grilla.css" rel="stylesheet" type="text/css" >
	<link href="css/ventana.css" rel="stylesheet" type="text/css" >
	<title>AUDITORIA</title>
	<!-- www.cssplantillas.es.tl -->
<style>
#Floater layer#Floater a img{margin:1px 1px; } 
#esRespuesta{display:block; }
</style>
</head>
<body> 
<script language="JavaScript" type="text/javascript" src="funciones/floating_menu.js"></script>


<div id="contenedor">
	<div id="top">Este programa muestra las ubicaciones que no se han usado o sea disponibles</div>
	<div id="esRespuesta">
	
	
	
	</div>
</div><!--contenedor-->


<script language="javascript" type="text/javascript">
buscar();
function buscar(){
	var parametros = "funcion=buscar";	
	$('esRespuesta').innerHTML = '<div class="dato negrita">Buscando...</div>';
	abortarAjax();
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/ubicaciones.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;  //alert(resp); return
			  //var r = resp.split("@@");
			  $('esRespuesta').innerHTML = resp;
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}

</script>

</body>
</html>

