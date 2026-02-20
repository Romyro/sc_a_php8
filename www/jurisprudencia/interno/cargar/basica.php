<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>SUPREMA CORTE - CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="css/cargar.css" media="screen" />	
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<script type="text/javascript" src="funciones/js_funciones.js"></script>

</head>
<body>
<div id="maincontainer">

	<div id="topsection">
		<div class="innertube"></div><!--innertube-->
	</div><!--topsection-->
	
	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div class="innertube">
				<div id="datos">
					<table width="80%" align="center" border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td width="25%" class="izq">Fecha:&nbsp;</td>
						<td width="75%">
							<input type="text" name="tFecha" id="tFecha" readonly="" class="fec"/>
							<input type="button" id="bLanzador" value="..." class="lanzador"/>
						 </td>
					  </tr>
					  <tr>
						<td class="izq">Tribunal:&nbsp;</td>
						<td><select name="sTribunal" class="seleccion">
                        </select></td>
					  </tr>
					  <tr>
						<td class="izq">Expte. Nº:&nbsp;</td>
						<td><input name="tExpediente" type="text" class="texto" id="tExpediente" /></td>
					  </tr>
					  <tr>
						<td colspan="2"><hr /></td>
					  </tr>
					  <tr>
						<td colspan="2" align="center">
							<input name="bBuscaFallo" type="button" class="boton" id="bBuscaFallo" value="Buscar" />
							<input name="bBorraDatos" type="button" class="boton" id="bBorraDatos" value="Borrar" />
						</td>
					  </tr>
					</table>

				</div><!--datos-->
			</div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
	

	

</div><!--maincontainer-->
</body>
</html>

<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "tFecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "bLanzador"   // el id del botón que lanzará el calendario
});

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){		
		validarFallo('sc');
		//alert("DISCULPE LA MOLESTIA.\nPÁGINA EN CONSTRUCCIÓN.\n");
		return false;
   }else{return true;}
}
</script>