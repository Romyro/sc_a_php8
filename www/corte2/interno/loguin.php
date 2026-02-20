<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>JURISPRUDENCIA | Identificaci&oacute;n de Usuario</title>

<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/fuentes.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<style>
td{background-color:#ACC8E3; border: 1px solid #000000; color: #000000; padding:10px; }
.lateral{width:100px; }
.contenido{text-align:center; width: 300px; }
html body div#contenedor table{width:600px; margin:5px auto; }
</style>

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>	
</head>

<body>
<div id="contenedor">
	<div id="top"><h1><span id="nombreTri">JURISPRUDENCIA DE C&Aacute;MARA</span></h1></div>

	<table align="center">
		<tbody>
		<tr><td colspan="2"><span class="top"><strong>* Login de usuarios </strong></span></td></tr>
		<tr><td class="lateral">
			<form action="index.php" method="post" id="f1" name="form">
				<br>
				<span><strong>Usuario</strong></span><br>
				<span><input type="text" id="usuario"></span><br>
				<span><strong>Password</strong></span><br>  	
				<span><input type="password" id="clave"></span><br> 
				<input type="button" style="margin:5px 0 5px 0; width:146px; " onclick="validarUsuario();" value="Aceptar">	
			</form></td><!--class="lateral"-->
			<td id="respuesta" class="contenido"></td></tr>
		<tr><td colspan="2">&nbsp;</td></tr>
		</tbody>
	</table>

</div><!--contenedor-->
<script language="javascript" type="text/javascript" >
window.onload = function(){	
	document.getElementById('usuario').focus();
	
	/*if(estado=="false"){
		document.getElementById('f1').action = "loguin.php";
		document.getElementById('f1').submit();
	}*/
	//estado = leerCookie();
}


</script>
</body>
</html>
