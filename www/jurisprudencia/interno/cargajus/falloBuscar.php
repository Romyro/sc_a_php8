<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>	
    <link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallosPI.js"></script>
</head>
<body>
<div id="cuerpo">
	<div id="header">&nbsp;&nbsp;Jurisprudencia De Primera Instancia </div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div>
		
		<div id="derecha">
			<form action="" method="get" name="f1" id="f1">
				
				<table width="99%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="19%" class="celTit">Buscar Por:</td>
					<td width="18%">
						<input name="bFecha" type="button" value="Fecha" class="bot2" onclick="habilita('f')" />
					</td>
					<td width="18%">
						<input name="bNumero" type="button" value="Número" class="bot2" onclick="habilita('n')" />
					</td>
					<td width="45%">&nbsp;</td>
				  </tr>
				</table>
				
				
				<!--<label>Buscar Por:</label>
				<div align="center">
					<input name="bFecha" type="button" value="Fecha" class="boton" onclick="habilita('f')" />
					<input name="bNumero" type="button" value="Número" class="boton" onclick="habilita('n')" />
				</div>-->
				<div id="porFecha" style="display:none ">				
					<hr />
					<table width="99%"  border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td width="12%" class="celTit">Fecha:</td>
						<td width="24%">
							<input name="fecha" id="fecha" type="text" size="10" maxlength="10" onKeyUp = "this.value=formateafecha(this.value);" > 
						</td>
						<td width="18%"><input name="bBuscF" type="button" id="bBuscF" value="Buscar" onclick="buscaFallos()" class="bot2" /></td>
						<td width="45%">&nbsp;</td>
					  </tr>
					</table>
				</div><!--porFecha-->
				
				<div id="porNumero" style="display:none ">
					<hr />
					<table width="99%"  border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td width="12%" class="celTit">Número:</td>
						<td width="24%">
							<input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)" />
						</td>
						<td width="18%">
							<input name="bBuscN" type="button" id="bBuscN" value="Buscar" onclick="buscaFallos()" class="bot2" />
						<td width="45%">&nbsp;</td>
					  </tr>
					</table>
				</div><!--porNumero-->
				<hr />
				<div id="esFallo"></div>
			</form>
		</div>
	</div><!--contenedor-->

	<div id="footer">
		- Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
menu();

function habilita(campo){
	//alert(campo);
	switch(campo){
		case "f":
			document.getElementById('numero').value = "";
			document.getElementById('porNumero').style.display = "none";
			document.getElementById('porFecha').style.display = "block";
		break;
		case "n":
			document.getElementById('fecha').value = "";
			document.getElementById('porFecha').style.display = "none";
			document.getElementById('porNumero').style.display = "block";
		break;			
	}
	document.getElementById('esFallo').innerHTML = "";
}
</script>