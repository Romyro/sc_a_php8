<?php error_reporting(E_ALL);
session_start();
include_once("../adodb/adodb.inc.php");
include_once('../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
include('funciones/usuarios.php');
$v=0;
$v = UsuarioSala($db);
if($v===0){echo " USUARIO INCORRECCTO"; exit; }
//header("Location: http://www.jus.mendoza.gov.ar"); exit;

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<title>SUPREMA CORTE</title>
<style>
#cuerpo{display:none; }
td{background-color:transparent; border:1px solid #000000; }
.lateral{background-color:#808080; width:250px; }
.contenido{text-align:center; width:450px;}
.sup{margin:10px 0 0 0; padding:10px 10px 5px 10px; }
.inf{margin:1px 0 10px 0; padding:10px 0 0 0; border-top:1px solid #EAEAEA; text-align:center; }
label{font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#EAEAEA; font-weight:bold; padding:0 0 0 2px; }
input{width:99.1%; margin:2px 0 10px 0; }
.inf input{width:45%; }
</style>

</head>
<body>

<div id="contenedor">
<div id="top">
	<h1 id="nombreTri">SUPREMA CORTE DE JUSTICIA<br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="derecha"><span id="tribunal"></span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"></span></div>
</div>
<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" class="activo" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
	</ul>
</div><!--menuh-->


<div id="cuerpo">
	<div class="shadow"><div class="content">
		<table align="center">
		<tbody>
		<tr><td colspan="2"><h4>* Login de usuarios</h4></td></tr>
		<tr><td class="lateral">
			<form action="index.php" method="post" id="f1" name="form">	
				<div class="sup">
					<label>Usuario</label><br><input type="text" id="usuario"><br>
					<label>Password</label><br><input type="password" id="clave">
				</div>				
				<div class="inf"><input type="button" onclick="validarUsuario();" value="Aceptar"></div>
			</form></td><!--class="lateral"-->
			<td id="respuesta" class="contenido"></td></tr>
			<tr><td colspan="2">&nbsp;</td></tr>
		</tbody>
		</table>
	</div></div>
</div><!--cuerpo-->

<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->

</div><!--contenedor-->


<script language="javascript" type="text/javascript" >
// teclas: 
// 8=Borra Uno Hacia Atrás; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atrás; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo;
// 46=Punto "."; 47=Barra "/";

</script>

</body>
</html>
