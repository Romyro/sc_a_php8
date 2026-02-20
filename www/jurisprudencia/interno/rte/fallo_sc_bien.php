<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>SUPREMA CORTE - CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="../css/estilo.css" media="screen" />	
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<script type="text/javascript" src="../funciones/texto_cargar.js"></script>

</head>
<body>
<div id="maincontainer">

	<div id="topsection">
		<div class="innertube">
			<h1>CSS Fixed Layout #2.1- (Fixed-Fixed)</h1>
		</div><!--innertube-->
	</div><!--topsection-->
	
	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div class="innertube">
				<div id="datos">
					<table width="100%"  border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td width="33%"><label>Tribunal: </label>SUPREMA CORTE DE JUSTICIA
						  <input name="hBd" type="hidden" id="hBd" value="sc" /></td>
						<td width="33%"><label>Expediente: </label>
						  <input name="tExpediente" type="text" class="fec" id="tExpediente" /></td>
						<td width="33%"><label>Fecha: </label> 
						  <input name="tFecha" type="text" class="fec" id="tFecha" /><input type="button" id="bLanzador" value="..." class="lanzador"/></td>
					  </tr>
					  <tr>
						  <td colspan="3"><hr /></td>
					  </tr>
					  <tr align="center">
					    <td colspan="3">&nbsp;</td>
				      </tr>
					  <tr align="center">
					    <td colspan="3"><input name="bBusFallo" type="button" class="boton" id="bBusFallo" value="Buscar" onclick="validarFallo('sc');"  />						    
				        <input name="bBorFallo" type="button" class="boton" value="Borrar" onclick="borrarFallo('sc')" /></td></tr>					  
					</table>
				</div><!--datos-->
                		
              <div id="esFallo"></div><!--esFallo-->
			  <input name="hId" type="hidden" value="" id="hId" />
			  
			</div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
	

	<div id="footer">Dynamic Drive CSS Library</div><!--footer-->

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

document.getElementById('tExpediente').focus();
</script>