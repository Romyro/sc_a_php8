<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>SUPREMA CORTE - CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen" />	
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="calendario/calendar.js"></script>
	<script type="text/javascript" src="calendario/calendar-es.js"></script>
	<script type="text/javascript" src="calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<script type="text/javascript" src="funciones/js_funciones.js"></script>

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
			
				<div id="datosFallo">
					<input name="hBd" type="hidden" id="hBd" value="sc" />					
					<table width="100%" border="0" cellspacing="0" cellpadding="0">					  
					  <tr>
					    <td class="izq"><label>Sala:&nbsp;</label></td>
					    <td><select name="sSala" id="sSala">
                          <option value="0" selected="selected"></option>
                          <option value="1">Uno</option>
                          <option value="2">Dos</option>
                        </select>
					      <label>Tipo de Fallo:&nbsp;</label>
                          <select name="sFallo" id="sFallo" onchange="cambiarLibro()">
                            <option value="0" selected="selected"></option>
                            <option value="1">Auto</option>
                            <option value="2">Sentencia</option>
                            <option value="3">Plenario</option>
                            <option value="4">Corte en Pleno</option>
                          </select>
                          <label>Fecha:&nbsp;</label>
                          <input type="text" name="tFecha" id="tFecha" readonly="" class="fec"/>
                          <input type="button" id="bLanzador" value="..." class="lanzador"/></td>
				      </tr>
					  <tr>
						<td class="izq" width="14%"><label>N&ordm; Expte.:&nbsp;</label></td>
						<td width="86%"><input name="tExpediente" type="text" class="texto" id="tExpediente" onKeyPress="return submitenter(this,event)" /></td>
					  </tr>
					  <tr>
						<td class="izq" ><label>Actor:&nbsp;</label></td>
						<td><input name="tActor" type="text" class="texto" id="tActor" onKeyPress="return submitenter(this,event)" /></td>
					  </tr>
					  <tr>
						<td class="izq" ><label>Demandado:&nbsp;</label></td>
						<td><input name="tDemandado" type="text" class="texto" id="tDemandado" onKeyPress="return submitenter(this,event)" /></td>
					  </tr>
					  <tr>
						<td class="izq" ><label>Objeto:&nbsp;</label></td>
						<td><input name="tObjeto" type="text" class="texto" id="tObjeto" onKeyPress="return submitenter(this,event)" /></td>
					  </tr>
					  <tr>
						<td class="izq" ><label>Magistrados:&nbsp;</label></td>
						<td><input name="tMagistrados" type="text" class="texto" id="tMagistrados" onKeyPress="return submitenter(this,event)" /></td>
					  </tr>
					  <tr>
						<td class="izq" ><label>Ubicaci&oacute;n:&nbsp;</label></td>
						<td><label id="lLibre"></label>&nbsp;
						  <input name="tLibro" type="text" id="tLibro" class="fojas" onKeyPress="return submitenter(this,event)" />						  &nbsp;
					    <label>Fojas:&nbsp;</label><input name="tFojas" type="text" id="tFojas" class="fojas" onKeyPress="return submitenter(this,event)" /></td>
					  </tr>
					  <tr>
						<td colspan="2">&nbsp;<hr />&nbsp;</td>
					  </tr>
					  <tr>
						<td colspan="2" align="center">
							<input name="bGrabFallo" type="button" class="boton" id="bGrabFallo" value="Grabar" onclick="validarFallo('sc');" />
							<input name="bCancelar" type="button" class="boton" value="Cancelar" />
						</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					</table>

					
					
					

				</div><!--datosFallo-->
				
				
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
</script>