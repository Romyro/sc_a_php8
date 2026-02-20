<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
		
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<!--
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/falYsum.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
	<!--<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>-->
	
    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">CARGA DE JURISPRUDENCIA</div>
	<div id="contenedor">		
		<div id="esFallo"></div>
		<hr />
		<form action="falloCarga.php" method="get" name="f1" id="f1">
			<input name="accionS" type="text" id="accionS" />
			<input name="accionF" type="text" id="accionF" value="buscarF" />
			<input name="fallo" type="text" id="fallo" />		
			<input name="sTribunal" type="text" id="sTribunal" readonly="" />
			<input name="sumario" type="text" id="sumario" readonly="" />		
		</form>
		<div id="elSumario">
			<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="15%" class="celTit">Materia:</td>
					<td width="85%" id="sonMaterias">&nbsp;</td>
				</tr>
				<tr>
					<td class="celTit">Tesauro:</td>
					<td><textarea name="thesauro" cols="" rows="" id="thesauro" class="textarea"></textarea></td>
				</tr>
				<tr>
					<td class="celTit">Voces:</td>
					<td><input name="voces" type="text" id="voces" /></td>
				</tr>
				<tr>
					<td class="celTit">Texto:</td>
					<td>
						<textarea name="texto" cols="" rows="" id="texto" class="textarea" ></textarea>
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				</tr>			
			</table>
			<hr />
			
			<div align="center">
			  <input name="bGrabar" type="button" class="boton" id="bGrabar" value="Grabar" onclick="valeS()" />			
			  <input name="bNormativa" type="button" class="boton" id="bNormativa" value="Normativa" disabled onclick="ir()" />
				<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onclick="borra()" />
				<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="cancela()" />
		  </div>	
		</div><!--elSumario-->
		
		<hr />
		
		<div id="lasNormas" style="display:none; visibility:hidden">
			<input name="normativas" type="text" id="normativas" value="0" />
		
			<div id="sonNormativas">id sonNormativas
			</div><!--sonNormativas-->
		
			<table width="100%"  border="1" cellspacing="0" cellpadding="0">
			  <tr>
				<td class="celTit">Normativa:</td>
				<td id="sonNormas">&nbsp;</td>
			  </tr>
			  <tr>
				<td class="celTit">Ley Número</td>
				<td><input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)" onpaste="return false" maxlength="6" /></td>
			  </tr>
			  <tr>
				<td class="celTit">Artículo:</td>
				<td><input name="articulo" type="text" id="articulo" onpaste="return false" maxlength="4" /></td>
			  </tr>
			  <tr>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			  </tr>
			  <tr>
				<td colspan="2">
					<input name="acepNorma" type="button" id="acepNorma" value="Grabar Normativa" onclick="valeNor()" />
					<input name="cancNorma" type="button" id="cancNorma" value="Cancelar Normativa" />
				</td>
			  </tr>
			  <tr>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			  </tr>
			</table>	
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
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sTribunal;
	var accionS = '<?php echo $_GET["accionS"]; ?>';
	document.getElementById('accionS').value = accionS;
	//buscaFal()//falYsum.js
	
	setTimeout('buscaMat()',1000);
	setTimeout('normativa()',1500);
}
</script>
