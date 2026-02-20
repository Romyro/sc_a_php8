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
			<form action="falloCarga.php" method="get" name="f1" id="f1">
				
				<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="15%" class="celTit">Fecha:</td>
					<td width="85%">
						<input name="fecha" type="text" id="fecha" readonly="" class="texto" />
					</td>
				  </tr>
				  <tr>
					<td class="celTit">Tribunal:</td>
					<td>
						<input name="tribunal" type="text" id="tribunal" readonly=""/>
					</td>
				  </tr>
				  <tr>
					<td class="celTit">N&uacute;mero:</td>
					<td>
                      <input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)" readonly=""/>
					</td>
				  </tr>
				  <tr>
				    <td class="celTit">Caratula:</td>
				    <td>
                      <textarea name="caratula" cols="" rows="3" id="caratula"></textarea>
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
					<input name="bGrabar" type="button" class="boton" id="bGrabar" value="Grabar" onclick="valeFalGrab()" />
					<input name="bBorrar" type="submit" class="boton" id="bBorrar" value="Borrar"  />
					<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="cancela()" />
				</div>	
				<input name="tri" type="hidden" id="tri" />			
				<input name="id_fallo" type="hidden" id="id_fallo" />
				<input name="accion" type="hidden" id="accion" value="cargar" />
			</form><!--f1-->			
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		- Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
var fecha = '<? echo $_GET[fecha]; ?>'
document.getElementById('fecha').value = fecha;
var tribunal = '<? echo $_GET[tribunal]; ?>'
document.getElementById('tribunal').value = tribunal;
var tri = '<? echo $_GET[sTribunal]; ?>'
document.getElementById('tri').value = tri;
var numero = '<? echo $_GET[numero]; ?>'
document.getElementById('numero').value = numero;
var estado = leerCookie();//alert(estado);
menu();
setTimeout('buscaMat()',250);
document.getElementById('caratula').focus(); 

if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}

function borraFal(){
	document.getElementById('fecha').value = "";
	document.getElementById('numero').value = "";
	document.getElementById('tribunal').value = "";
	document.getElementById('sInstancia').value = "0";
	document.getElementById('sonJuzgados').innerHTML = "";
	document.getElementById('lanzador').focus(); 
}

function cancela(){
	document.f1.action="falloDatos.php";
	document.f1.submit();
}
</script>
