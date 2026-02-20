<?php
include("funciones/ip.php");
$ip = getRealIpAddr();
if($ip==""){header('Location: usuario.php'); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>REFERENCIAS NORMATIVAS: CARGA</title>
		
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
	
    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">REFERENCIAS NORMATIVAS: CARGA
		<span style="text-align:right; display:block; margin-right:10px; "><a style="color:#FFFFFF; font-size:14px; " href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar2/" target="_blank">Consultar</a></span>
	</div>
	<div id="contenedor">				
		<form action="falloCarga.php" method="get" name="f1" id="f1">
			<input name="accionS" type="hidden" id="accionS" />
			<input name="accionF" type="hidden" id="accionF" value="buscarF" />
			<input name="fallo" type="hidden" id="fallo" />		
			<input name="sTribunal" type="hidden" id="sTribunal" readonly="" />
			<input name="sumario" type="hidden" id="sumario" readonly="" />		
		</form>
		
		<div id="sonSumarios">...Cargando Sumario...</div>
		<hr />
		
		<div id="lasNormas">
			<div id="tabla">
			<table width=""  border="0" cellspacing="0" cellpadding="0">
			  <tr>
				<td class="celTit" width="14%">Normativa:</td>
				<td id="sonNormas" width="86%">&nbsp;</td>
			  </tr>
			  <tr>
				<td class="celTit">Ley Número</td>
				<td><input name="numero" type="text" id="numero" maxlength="8" /></td>
			  </tr>
			  <tr>
				<td class="celTit">Artículo:</td>
				<td><input name="articulo" type="text" id="articulo" onpaste="return false" maxlength="7" /></td>
			  </tr>
			  <tr>
				<td class="celTit">Inciso:</td>
				<td><input name="inciso" type="text" id="inciso" onpaste="return false" maxlength="4" /></td>
			  </tr>
			</table>
			<hr />
			<input name="acepNorma" type="button" id="acepNorma" value="Grabar Normativa" onclick="valeNor()" class="boton" />
			<input name="cancNorma" type="button" id="cancNorma" value="Cerrar" onclick="cerrar()" class="boton" />	
			</div><!--tabla-->
			<div id="sonNormativas"></div>
	  </div><!--lasNormas-->

	</div><!--contenedor-->

	<!--<div id="footer">- Inform&aacute;tica Documental -</div>-->

</div><!--cuerpo-->

<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);
if(estado==false){
	$('f1').action="index.php";
	$('f1').f1.submit();
}else{
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	$('fallo').value = fallo;
	var sumario = '<?php echo $_GET["sumario"]; ?>';
	$('sumario').value = sumario;
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	$('sTribunal').value = sTribunal;
	var accionF = '<?php echo $_GET["accionF"]; ?>';
	$('accionF').value = accionF;
	var accionS = '<?php echo $_GET["accionS"]; ?>';
	$('accionS').value = accionS;
	normativa();
	setTimeout('buscaS("n")',700); //sumarios.js	
}

function cerrar(){
	$('f1').action="estaFal.php";
	$('f1').submit();
}

</script>

</body>
</html>
