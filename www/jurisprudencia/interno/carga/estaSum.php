<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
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
	<div id="titulo">REFERENCIAS NORMATIVAS: CARGA</div>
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
				<td><input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)" onpaste="return false" maxlength="6" /></td>
			  </tr>
			  <tr>
				<td class="celTit">Artículo:</td>
				<td><input name="articulo" type="text" id="articulo" onpaste="return false" maxlength="4" /></td>
			  </tr>
			</table>
			<hr />
			<input name="acepNorma" type="button" id="acepNorma" value="Grabar Normativa" onclick="valeNor()" class="boton" />
			<input name="cancNorma" type="button" id="cancNorma" value="Cerrar" onclick="cerrar()" class="boton" />	
			</div><!--tabla-->
			<div id="sonNormativas"></div>
	  </div><!--lasNormas-->

	</div><!--contenedor-->

	<div id="footer">- Inform&aacute;tica Documental -</div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);
if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}else{
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	document.getElementById('fallo').value = fallo;
	var sumario = '<?php echo $_GET["sumario"]; ?>';
	document.getElementById('sumario').value = sumario;
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sTribunal;
	var accionF = '<?php echo $_GET["accionF"]; ?>';
	document.getElementById('accionF').value = accionF;
	var accionS = '<?php echo $_GET["accionS"]; ?>';
	document.getElementById('accionS').value = accionS;
	normativa();
	setTimeout('buscaS("n")',700); //sumarios.js	
}

function cerrar(){
	document.f1.action="estaFal.php";
	document.f1.submit();
}

</script>
