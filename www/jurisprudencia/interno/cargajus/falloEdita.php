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
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallosPI.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="header">&nbsp;&nbsp;Jurisprudencia De Primera Instancia </div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div><!--izquierda-->
		
		<div id="derecha">
			<form action="falloDatos.php" method="get" name="f1" id="f1">				
				<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="15%" class="celTit">Fecha:</td>
					<td width="85%">
						<input name="fecha" type="text" id="fecha" class="texto" />
						<img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha"  class="calendario" />					</td>
				  </tr>
				  <tr>
					<td class="celTit">Tribunal:</td>
					<td>
                      <input name="tribunal" type="text" id="tribunal" readonly=""/>
</td>
				  </tr>
				  <tr>
				    <td class="celTit">&nbsp;</td>
				    <td><select name="sInstancia" id="sInstancia" onchange="buscaTri()" >
                      <option value="0" selected="selected">Seleccionar</option>
                      <option value="JCI">Juzgados Civiles</option>
                      <option value="JQU">Juzgados de Concursos</option>
                      <option value="TTR">Tribunales Tributarios</option>
                    </select></td>
			      </tr>
				  <tr>
				    <td class="celTit">&nbsp;</td>
				    <td id="sonJuzgados">&nbsp;</td>
			      </tr>
				  <tr>
					<td class="celTit">N&uacute;mero:</td>
					<td>
                      <input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)" />
					</td>
				  </tr>
				  <tr>
				    <td class="celTit">Caratula:</td>
				    <td>
                      <textarea name="caratula" cols="" rows="1" id="caratula"></textarea>
</td>
			      </tr>
				  <tr>
				    <td class="celTit">Juez:</td>
				    <td><input type="text" name="juez" id="juez" /></td>
			      </tr>
				  <tr>
				    <td class="celTit">Tipo:</td>					
				    <td><select name="tipo" id="tipo">
				      <option value="0" selected="selected">Seleccionar</option>
				      <option value="S">Sentencia</option>
				      <option value="A">Auto</option>
				    </select></td>
			      </tr>
				  <!--
				  <tr>
				    <td class="celTit">Libro:</td>
				    <td><input name="libro" type="text" id="libro" readonly="" /></td>
			      </tr>
				  <tr>
				    <td class="celTit">Fojas:</td>
				    <td><input name="fojas" type="text" id="fojas" readonly=""/></td>
			      </tr>
				  -->
				  <tr>
				    <td class="celTit">Materia:</td>
				    <td id="sonMaterias">&nbsp;</td>
			      </tr>
				  <tr>
				    <td class="celTit">Voces:</td>
				    <td>
                      <textarea name="voces" cols="" rows="3" id="voces"></textarea>
</td>
			      </tr>
				  <tr>
					<td class="celTit">Web:</td>
					<td><textarea name="web" cols="" rows="2" id="web"></textarea>
					</td>
				  </tr>
				  <tr>
				  	<td>&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				</table>
				<hr />
			  <div align="center">
					<input name="bModificar" type="button" class="boton" id="bModificar" value="Modificar" onclick="valeModiFal()" />					
                    <input name="bCancelar" type="submit" class="boton" id="bCancelar" value="Cancelar" />
</div>	
				<input name="tri" type="hidden" id="tri" />	
				<input name="sTri" type="hidden" id="sTri" />			
				<input name="id_fallo" type="hidden" id="id_fallo" />
				<input name="accion" type="hidden" id="accion" value="modificar" />
			</form><!--f1-->			
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		-Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">

//var query = '<? echo $_GET[query]; ?>'
//document.getElementById('query').value = "";
var id_fallo = '<? echo $_GET[id_fallo]; ?>'
document.getElementById('id_fallo').value = id_fallo;
buscaMat();
setTimeout('menu()',250);
setTimeout('editaFal()',500);
setTimeout('seleccionaTri()',750);
//SetTimeout('seleccionaIns()',1000);
//setTimeout('armaTri()',1000)
//document.getElementById('caratula').focus(); 
var estado = leerCookie();
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}
function esNombre(){
	//var tri = document.getElementById('sTribunal').text = "";
	//var tribunal = f1.sTribunal.options[f1.sTribunal.selectedIndex].text
	var t = document.getElementById('sTribunal').selectedIndex;
	var tribunal = document.getElementById('sTribunal').options[t].text;
	//alert(tribunal);
	document.getElementById('tribunal').value = tribunal;
}

//function seleccionaIns(){
//	var ins = document.getElementById('sTri').value;
//	alert(ins);
//}

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});
</script>
