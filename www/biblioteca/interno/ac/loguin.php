<?php
header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php');
exit;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>INICIO DE SESI&Oacute;N - IDENTIFICACI&Oacute;N DE USUARIO</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/login.js"></script>
	
		
<style>
td{
border:solid 1px #000000;
background-color:#ACC8E3;
color:#000000;
font-family:verdana, sans-serif; 
font-size: 10px; 
padding: 10px;
}

.lateral{width: 100px;}

.contenido{
width: 300px;
text-align: center;
}

</style>

    
</head>
<body>
<div id="cuerpo">
	<div id="header"></div>
	<div id="contenedor">
		<div id="izquierda" style="background-color:#FFFFFF; "></div><!--izquierda-->		
		<div id="derecha">
			<div id="esLoguin">
				<table align="center">
					<tr>
						<td colspan="2">
							<span class="top"><strong> * Login de usuarios </strong></span>
						</td>
					</tr>
					<tr>
						<td class="lateral">
							<form name="form" id="f1" method="post" action="index.php"> 								
								<br/>
								<span><strong>Usuario</strong></span>
								<br/> 
								<span><input type="text" name="usuario" id="usuario"></span> 
								<br/> 
								<span><strong>Password</strong></span> 
								<br/> 
								<span><input type="password" name="clave" id="clave"></span> 
								<br/>
								<input type="button" value="Aceptar" onclick="validarUsuario();" style="margin:5px 0 5px 0; width:146px; " />								
							</form> 						
						</td><!--class="lateral"-->
						<td class="contenido" id="respuesta">
							<!--<span id="respuesta" name="respuesta">&nbsp;</span>-->
						</td><!--class="contenido"-->
					</tr>
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
				</table>			
			</div><!--esLoguin-->		
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">
document.getElementById('usuario').focus();
</script>
