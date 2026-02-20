<?php
header("Location: https://partners.lejister.com/index.php"); exit; 
include("../funciones/ip.php");
$ip = getRealIpAddr();
if($ip==""){header('Location: ../usuario.php'); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="/jurisprudencia/interno/jurisp/css/base.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/cookies.js"></script>	
	<script language="javascript" type="text/javascript" src="../funciones/tribunal.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/fallosPI.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="/jurisprudencia/interno/calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="/jurisprudencia/interno/calendario/calendar.js"></script>
	<script type="text/javascript" src="/jurisprudencia/interno/calendario/calendar-es.js"></script>
	<script type="text/javascript" src="/jurisprudencia/interno/calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="titulo"><h1>Jurisprudencia De Primera Instancia</h1></div>
	<div id="contenedor">
		<form action="" method="get" name="f1" id="f1">
			<table border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td class="celTit">Fecha:</td>
					<td><input name="fecha" type="text" id="fecha" readonly class="texto"/><img src="/jurisprudencia/interno/cargajus/images/calendar.gif" id="lanzador" alt="Seleccionar Fecha" class="calendario"></td>
				</tr>
				<tr><td class="celTit">N&uacute;mero:</td>
					<td><input name="numero" type="text" id="numero" class="texto" onpaste="return false" /></td>
				</tr>
				<tr><td class="celTit">Tribunal:</td>
					<td><select name="sInstancia" id="sInstancia" >
						  <option value="0" selected="selected">Seleccionar</option>
						  <option value="JCI">Juzgados Civiles</option>
						  <option value="JQU">Juzgados de Concursos</option>	
						  <!--<option value="TTR">Tribunales Tributarios</option>-->							  						
						  </select>
					</td>
				</tr>
				<tr><td>&nbsp;</td><td id="sonJuzgados"></td></tr>
				<tr><td colspan="2"><hr></td>
				<tr><td colspan="2" class="botones"><input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="valeFalJ()" />	
					<input name="bBorrar" type="reset" class="boton" id="bBorrar" value="Borrar" />
					<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" /></td>
					</tr>
			</table>			
			<input name="id_fallo" type="hidden" id="id_fallo" />		
			<input name="tribunal" type="hidden" id="tribunal" />		
			<input name="accion" type="hidden" id="accion" value="buscar" />
		</form><!--f1-->		
		<br><br><br><br><br><br>
		<br><br><br><br><br><br>
	</div><!--contenedor-->
</div><!--cuerpo-->
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

var estado = leerCookie();

if(estado==false){
	$('f1').action="../index.php";
	$('f1').submit();
}

function esNombre(){	
	var t = $('sTribunal').selectedIndex; //alert(t);
	var tribunal = $('sTribunal').options[t].text; //alert(tribunal);
	$('tribunal').value = tribunal;
}

$('sInstancia').onmouseup = function(){
	$('tribunal').value = "";
	var s = $('sInstancia').value; //alert(s);
	if(s!="0"){buscaTri(); }
	else{$('sonJuzgados').innerHTML = ""; }
}

$('bCancelar').onclick = function(){
	$('f1').action="../index.php";
	$('f1').submit();
}

</script>

</body>
</html>
