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
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
    
</head>
<body>
<div id="cuerpo">
	<div id="header">instancia </div>
	<div id="contenedor">
		<form action="" method="get" name="f1" id="f1">
        	<input name="accionF" type="text" id="accionF"  />
			<input name="accionS" type="text" id="accionS" />
			<input name="fallo" type="text" id="fallo" />		
			<input name="sTribunal" type="text" id="sTribunal" readonly="" />		
		</form><!--f1-->									
		<div id="esFallo"></div>
		<div id="esEnlace">
		<hr />
					<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				  		<tr>
							<td width="20%" class="celTit">Sumario Nº:</td>
							<td width="80%">
								<input name="sumario" type="text" class="texto" id="sumario"  onkeypress="return acceptNum(event)" />								
							</td>
				  		</tr>
						<tr>
							<td colspan="2">
							&nbsp;<hr />
							</td>
						</tr>
				  		<tr>
							<td colspan="2" align="center">
								<input name="bBuscaS" type="button" class="boton" id="bBuscaS" value="Buscar" onclick="sumEnlace()" />
								<input name="bBorraS" type="button" class="boton" id="bBorraS" value="Borrar" onclick="borra()" />
								<input name="bCancelaS" type="button" class="boton" id="bCancelaS" value="Cancelar" onclick="cancela()" />
								<input name="bEnlazaS" type="button" class="boton" id="bEnlazaS" value="Enlazar" onclick="relacionarFS()" disabled />
							</td>
				  		</tr>
					</table>
					<hr />
				</div><!--esEnlace-->
				<div id="esSumario"></div>

	</div><!--contenedor-->

	<div id="footer">- Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
var accionF = '<?php echo $_GET["accionF"]; ?>';
document.getElementById('accionF').value = "mostrarF";	
document.getElementById('accionS').value = "cargarS";
var fallo = '<?php echo $_GET["fallo"]; ?>';
document.getElementById('fallo').value = fallo;	
var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
document.getElementById('sTribunal').value = sTribunal;	

var estado = leerCookie();//alert(estado);
if(estado==false){
	//document.f1.action="loguin.php";
	//document.f1.submit();
}

buscaF(); //fallos.js
document.getElementById('sumario').focus();

function cancela(){
	document.f1.action="falloExiste.php";
	document.f1.submit();
}

function borra(){
	document.getElementById('sumario').value = "";
	document.getElementById('esSumario').innerHTML = "";			
	document.getElementById('sumario').focus();
	document.getElementById('bEnlazaS').disabled = true;
}

</script>
