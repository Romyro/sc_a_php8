<?php 
/*include('funciones/ip.php');
$ip=""; 
$ip = getRealIpAddr(); //echo $ip; exit;
if($ip==""){header("Location: http://www2.jus.mendoza.gov.ar/corte/interno/cargas/error.php"); exit; }
*/
?>


<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
<!--<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/jueces.js"></script>-->
<title>SUPREMA CORTE</title>
<style>
#cuerpo{display:block; }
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
	<h1>SUPREMA CORTE DE JUSTICIA - <span id="sala"></span><br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="derecha"><span id="usu"></span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip; ?></span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="tribunal"></span></div>

</div>
<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" class="activo" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
		<li><a href="pautas.php" title="Pautas" target="_self">Pautas</a></li>
	</ul>
</div><!--menuh-->

<div style="clear:both; "></div>
<div id="cuerpo">
	<div id="rpta"></div>
	
	<div class="shadow"><div class="content">
		
		<table align="center">
		<tbody>
		<tr><td colspan="2"><h4>* Login de usuarios</h4></td></tr>
		<tr><td class="lateral">
			<form action="index.php" method="post" id="f1" name="form">	
				<div class="sup">
					<label>Apellido</label><br><input type="text" id="apellido"><br>
					<label>Nombre</label><br><input type="text" id="nombre"><br>
					<label>Email</label><br><input type="text" id="email"><br>
					<label>Teléfono</label><br><input type="text" id="telefono"><br>
					<label>Oficina</label><br><input type="text" id="ofi"><br>
					<label>Ip</label><br><input type="text" id="EsIp" disabled><br>
				</div>				
				<div class="inf"><input type="button" onclick="validarUsuario();" value="Aceptar"></div>
				<!-- -->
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
window.onload = function(){
	validarUsuario(); //loguin.js
	
	
	/*document.getElementById('usuario').onkeyup = salta;
	document.getElementById('clave').onkeyup = salta;
	var estado = checkCookie(); //alert(estado); 
	if(estado=="false" || estado==false){
		document.getElementById('cuerpo').style.display = "block";
		document.getElementById('usuario').focus();	
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		document.getElementById('cuerpo').style.display = "none";
		//verTribunal(tri);	//jueces.js
		var ip = document.getElementById('ip').innerHTML;
		alert("BIENVENDIDO!!\nSu ip es: " + ip);
		document.getElementById('f1').action = "carga.php";
		document.getElementById('f1').submit();
	}
	*/
}


// teclas: 
// 8=Borra Uno Hacia Atrás; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atrás; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo;
// 46=Supr 47=Barra / 
// if(tecla==8 || tecla==9 || tecla==13 || tecla==32 || tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==46){return true; }	

function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==40 || tecla==13 || tecla==9){
		if(id=="usuario"){document.getElementById('clave').focus(); }
		if(id=="clave"){validarUsuario(); }
	}
	return;	
}

</script>

</body>
</html>
