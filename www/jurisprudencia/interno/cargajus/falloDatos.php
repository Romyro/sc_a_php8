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
	<div id="header">&nbsp;&nbsp;Jurisprudencia De Primera Instancia</div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div><!--izquierda-->
		
		<div id="derecha">
			<form action="" method="get" name="f1" id="f1">
				<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="15%" class="celTit">Fecha:</td>
					<td width="85%">
						<input name="fecha" type="text" id="fecha" readonly="" class="texto"/>
				    	<img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha"  class="calendario">					
					</td>
				  </tr>
				  <tr>
					<td class="celTit">N&uacute;mero:</td>
					<td>
                      <input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)" onpaste="return false" />
</td>
				  </tr>
				  <tr>
					<td class="celTit">Tribunal:</td>
					<td>
						<select name="sInstancia" id="sInstancia" onchange="buscaTri()" >
						  <option value="0" selected="selected">Seleccionar</option>
						  <option value="JCI">Juzgados Civiles</option>
						  <option value="JQU">Juzgados de Concursos</option>	
						  <option value="TTR">Tribunales Tributarios</option>							  
						</select>
					</td>
				  </tr>
				  <tr>
				    <td>&nbsp;</td>
				    <td id="sonJuzgados">&nbsp;</td>
			      </tr>
				  <tr>
				  	<td>&nbsp;</td>
					<td></td>
				  </tr>
				</table>
				<hr />
			  <div align="center">
					<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onclick="valeFal()" />
					<input name="bBorrar" type="reset" class="boton" id="bBorrar" value="Borrar" />
                    <!--<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" />-->
</div>		
				<input name="id_fallo" type="hidden" id="id_fallo" />		
				<input name="tribunal" type="hidden" id="tribunal" />		
				<input name="accion" type="hidden" id="accion" value="buscar" />
			</form><!--f1-->			
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		- Inform&aacute;tica Documental
-	</div>

</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});
menu();
var estado = leerCookie();
//alert(estado);

if(estado==false){
	document.f1.action="../index.php";
	document.f1.submit();
}

function esNombre(){	
	var t = document.getElementById('sTribunal').selectedIndex;
	var tribunal = document.getElementById('sTribunal').options[t].text;
	document.getElementById('tribunal').value = tribunal;
}
</script>
