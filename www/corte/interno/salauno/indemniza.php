<?php 
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
if($ip==""){header("Location: index.php"); exit; }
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
<style>
#esVictima div div div select{width:99.1%; }
input#edad{width:99%; }
</style>
</head>
<body>

<div id="contenedor">

<div id="top">
	<h1>SUPREMA CORTE DE JUSTICIA - SALA UNO</h1>
	<div id="datosTop" class="derecha"><span id="tribunal">SC1</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span></div>
</div>

<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self" class="activo">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">	
	
	<h1>indemnizacion muerte</h1>
	
	
	<div id="esVictima">		
		<div class="subcolumns">
			<div class="c10l"><div class="subcl">
				<label>Edad</label><br><input id="edad" type="text">
			</div></div>
			
			<div class="c15l"><div class="subcl">
				<label>Sexo</label><br>
				<select id="sexo"><option value="0" selected>Seleccionar</option><option value="F">Femenino</option><option value="M">Masculino</option></select>
			</div></div>
			
			<div class="c15l"><div class="subcl">
				<label>Estado Civil</label><br>
				<select id="civil">
					<option value="0" selected>Seleccionar</option>
					<option value="casado">Casado/a</option>
					<option value="concubino">Concubino/a</option>
					<option value="soltero">Soltero/a</option>
					<option value="separado">Separado/a</option>
					<option value="viudo">Viudo/a</option>
	        	</select>		
			</div></div>
			
			<div class="c30l"><div class="subcl">
				<label>Capacitaci&oacute;n</label><br>
				<select id="capacitacion">
					<option value="0" selected>Seleccionar</option>
					<option value="Analfabeto">Analfabeto</option>
					<option value="Primario Completo">Primario Completo</option>
					<option value="Primario Incompleto">Primario Incompleto</option>
					<option value="Secundario Completo">Secundario Completo</option>
					<option value="Secundario Incompleto">Secundario Incompleto</option> 
					<option value="Terciario Completo">Terciario Completo</option>
					<option value="Terciario Incompleto">Terciario Incompleto</option>
					<option value="Universitario Completo">Universitario Completo</option>					
					<option value="Universitario Incompleto">Universitario Incompleto</option>					
					<option value="Postgrado">Postgrado</option>
				</select>
			</div></div>
	
			<div class="c30r"><div class="subcl">
				<label>Ocupaci&oacute;n</label><br>
				<select id="ocupacion"><option selected value="0">Seleccionar</option>
				<option value="Ama de Casa">Ama de Casa</option>
				<option value="Cadete">Cadete</option>
				<option value="Changas">Changas</option>
				<option value="Cosechador">Cosechador</option>
				<option value="Comerciante">Comerciante</option>
				<option value="Desocupado">Desocupado</option>
				<option value="Docente">Docente</option>
				<option value="Empleada Domestica">Empleada Domestica</option>	
				<option value="Empleado de Comercio">Empleado de Comercio</option>
				<option value="Empleado Administrativo">Empleado Administrativo</option>
				<option value="Fuerzas Armadas y de Seguridad">Fuerzas Armadas y de Seguridad</option>	
				<option value="Empresario">Empresario</option>
				<option value="Estudiante">Estudiante</option>
				<option value="Jubilado">Jubilado</option>
				<option value="Obrero">Obrero</option>
				<option value="Oficio">Oficio</option>
				<option value="Pensionado">Pensionado</option>
				<option value="Profesional">Profesional</option>
				<option value="Trabajador Rural">Trabajador Rural</option>
				<option value="Otro">Otro</option>
			</select>				
			</div></div>
	</div><!--esVictima-->
</div><!--cuerpo-->
</div><!--contenedor-->
</body>
</html>
