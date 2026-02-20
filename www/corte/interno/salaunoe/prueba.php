<?php 
/*
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
if($ip==""){header("Location: index.php"); exit; }
*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>
<!--
<script language="javascript" src="funciones/events.js" type="text/javascript"></script>
<script language="javascript" src="funciones/abmFS.js" type="text/javascript"></script>
<script language="javascript" src="funciones/busquedas.js" type="text/javascript"></script>
<script language="javascript" src="funciones/tesauro.js" type="text/javascript"></script>
-->

<link rel="stylesheet" type="text/css" media="all" href="css/base.css">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">
<!-- CALENDARIO -->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1">
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->
<title>SUPREMA CORTE - SALA UNO</title>
<style type="text/css">
<!--
#esVictima div div div select{width:99.1%; }
input#edad{width:99%; }
-->
</style>
</head>
<body>
<div id="contenedor">
	
<div id="top">
	<h1>SUPREMA CORTE DE JUSTICIA - SALA UNO<br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="derecha"><span id="tribunal">SC1</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span></div>
</div>

<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self" class="activo">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">
	<div id="menuLista"><!--
			<ul><li><a class="nada">Fallos Cargados:</a></li>
				<li><a id="aa2014">2014</a></li>
				<li><a id="aa2015">2015</a></li>
				<li><a id="aa2016">2016</a></li>				
				
				<li style="float:right; color:#FFFF66"><a id="closeLista" class="active"></a></li>
			</ul>
			-->
			<div id="yo"></div>
			
		</div><!--menuLista-->		
		
</div><!--cuerpo-->

</div><!--contenedor-->


<script language="javascript" type="text/javascript">
menuAaaa();
function menuAaaa(){
	var x = document.createElement("UL");
	$('menuLista').appendChild(x);
	var l = document.createElement("LI");
	var a = document.createElement("A");
	a.setAttribute("class", "nada");
	var t = document.createTextNode("Fallos Cargados:");
    a.appendChild(t);
	l.appendChild(a);
    x.appendChild(l);
	var fecha = new Date();
	var ini = 2014;
	var fin = fecha.getFullYear();
	var i = 0;
	var dif = fin - ini +1;
	for (i=0; i<dif; i++){
		var aaa = ini + i; //alert(aaa);		
		var l = document.createElement("LI");
		var a = document.createElement("A");
		var id= "aa" + aaa;
		a.setAttribute("id", id);
		var t = document.createTextNode(aaa);
		a.appendChild(t);
		l.appendChild(a);
    	x.appendChild(l);
	}
	var l = document.createElement("LI");
	l.style.cssFloat = "right";	
	var a = document.createElement("A"); 
	a.setAttribute("id","closeLista");
	a.setAttribute("class","active");
	l.appendChild(a);
	x.appendChild(l);
}
</script>
</body>
</html>
