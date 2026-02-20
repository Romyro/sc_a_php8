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
	<div id="contenedor"><form action="falloExiste.php" method="get" name="f1" id="f1">				
		<table border="0" cellspacing="0" cellpadding="0">
			<tr><td class="celTit">Fecha:</td>
				<td><input name="fecha" type="text" id="fecha" class="texto" readonly />					<img src="../images/calendar.gif" id="lanzador" alt="Seleccionar Fecha"  class="calendario" /></td>
			</tr>
			<tr><td class="celTit">Tribunal:</td>
				<td><input name="tribunal" type="text" id="tribunal" readonly class="texto"/></td>
			</tr>
			<tr><td class="celTit">&nbsp;</td>
				<td><select name="sInstancia" id="sInstancia" onchange="buscaTri()" >
                      <option value="0" selected="selected">Seleccionar</option>
                      <option value="JCI">Juzgados Civiles</option>
                      <option value="JQU">Juzgados de Concursos</option>
                      <option value="TTR">Tribunales Tributarios</option>
                    </select></td>
			</tr>
			<tr><td class="celTit">&nbsp;</td>
				<td id="sonJuzgados"></td>
			</tr>
			<tr><td class="celTit">N&uacute;mero:</td>
				<td><input name="numero" type="text" id="numero" class="texto" /></td>					
			</tr>
			<tr><td class="celTit">Caratula:</td>
				<td><input name="caratula" type="text" id="caratula" class="texto"></td>
			</tr>
			<tr><td class="celTit">Juez:</td>
				<td><input type="text" name="juez" id="juez" class="texto" /></td>
			</tr>
			<tr><td class="celTit">Tipo:</td>
				<td><select name="tipo" id="tipo">
				      <option value="0" selected="selected">Seleccionar</option>
				      <option value="S">Sentencia</option>
				      <option value="A">Auto</option>
				    </select></td>
			</tr>
			<tr><td class="celTit">Materia:</td>
			    <td id="sonMaterias"><select class="materia" id="materia" name="materia">
					<option value="0">Seleccionar</option>
					<option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option>
					<option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
					<option value="DERECHO CIVIL">DERECHO CIVIL</option>
					<option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option>
					<option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>
					<option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option>
					<option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option>
					<option value="DERECHO MINERO">DERECHO MINERO</option>
					<option value="DERECHO PENAL">DERECHO PENAL</option>
					<option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>
					<option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option>
					<option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>
					<option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option>
					<option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>
	  			    <option value="DERECHO PROCESAL DEL TRABAJO">DERECHO PROCESAL DEL TRABAJO</option>
					<option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option>
					<option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>
					<option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>
					<option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>
					<option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>
				</select></td>
			</tr>
			<tr><td class="celTit">Web:</td>
				<td><input type="text" name="web" id="web" class="texto"></td>
			</tr>
			<tr><td class="celTit">Tesauro:</td>
				<td><input type="text" onkeyup="busT()" id="tes" name="tes" class="texto"></td>
			</tr>
			<tr><td class="celTit">&nbsp;</td>
				<td id="elTe"></td>
			</tr> 
			<tr><td colspan="2"><hr></td>
			<tr><td colspan="2" class="botones">
					<input name="bModificar" type="button" class="boton" id="bModificar" value="Modificar" onclick="valeFalGrab()" />
					<input name="bCancelar" type="submit" class="boton" id="bCancelar" value="Cancelar" />
				</td>
			</tr>
			
		</table>
		<input name="tri" type="hidden" id="tri" />	
		<input name="sTri" type="hidden" id="sTri" />			
		<input name="id_fallo" type="hidden" id="id_fallo" />
		<input name="accion" type="hidden" id="accion" value="modificar" />
		</form><!--f1-->		
		<br><br>
	</div><!--contenedor-->
</div><!--cuerpo-->

<div style="z-index: 3; position: absolute; padding: 5px; right: 0px; top: 49px; visibility: visible; width: 40%; background-color: rgb(102, 153, 204); height: 300px; max-height: 299px; display:none; margin-right: 0px;" id="sTe"></div>

<script language="javascript" type="text/javascript">
var id_fallo = '<? echo $_GET[id_fallo]; ?>'
$('id_fallo').value = id_fallo;
editaFal();
var estado = leerCookie();

if(estado==false){
	$('f1').action="../index.php";
	$('f1').submit();
}

function esNombre(){
	var t = $('sTribunal').selectedIndex;
	var tribunal = $('sTribunal').options[t].text; //alert(tribunal);
	$('tribunal').value = tribunal;
}
	
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

</script>

</body>
</html>