<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	<script language="javascript1.2" type="text/javascript" src="richtext.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<title>FALLOS - MODIFICAR</title>

</head>

<body>
	<div id="toptabs">&nbsp;</div>

	<div id="container">
		
		<div id="navitabs">&nbsp;</div>
	
		<div id="desc">&nbsp;</div>
	
		<div id="main">	
        <br />				
		<form method="post" name="RTEDemo">
			<h3>MODIFICAR - FALLO</h3>
			<hr />
			<table width="100%"  border="0" cellspacing="0" cellpadding="0">
			  <tr>
				<td width="23%" valign="top" class="celTit">Fecha:</td>
				<td width="77%" valign="top"><input name="fecha" type="text" id="fecha" readonly="true" />			      
				  <input type="button" id="lanzador" value="..." style="height:auto; width:auto;" disabled="true"/>
			      <input type="hidden" name="id" id="id"  />
				  <input type="hidden" name="hEstaDia" id="hEstaDia" />
				  <input type="hidden" name="tabla" id="tabla" value="fallos"/>
				  <input type="hidden" name="accion" id="accion" value="modifica"/>
			    </td></tr>
			  <tr>
				<td valign="top" class="celTit">N&uacute;mero:</td>
				<td valign="top"><input name="txtNumero" id="txtNumero" type="text" class="texto" /></td>
			  </tr>
			  <tr>
				<td valign="top" class="celTit">Car&aacute;tula:</td>
				<td valign="top"><input name="txtCaratula" id="txtCaratula" type="text" class="texto" /></td>
			  </tr>
			  <tr>
			    <td class="celTit">Voces:</td>
			    <td><input name="txtVoces" id="txtVoces" type="text" class="texto" /></td>
		      </tr>
			  <tr>
			    <td class="celTit">Origen:</td>
			    <td><input name="txtOrigen" id="txtOrigen" type="text" class="texto" /></td>
		      </tr>
			  <tr>
			    <td class="celTit">Fuente:</td>
			    <td><input name="txtFuente" id="txtFuente" type="text" class="texto" /></td>
		      </tr>
			  <tr>
				<td><h3>&nbsp;Texto:</h3></td>
				<td>&nbsp;</td>
			  </tr>
			</table>			
			
			<script language="javascript1.2" type="text/javascript">
			<!--					
			//Usage: initRTE(imagesPath, includesPath, cssFile)
				initRTE("images/", "", "");
			//-->
			</script>			
			<script language="JavaScript" type="text/javascript">
			<!--
			//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)			
				writeRichText('rte1', '', 510, 200, true, false);	
				document.writeln('<br><br>');			
			//-->
			</script>	
			
		  <div align="center">				
            <input name="modificar" type="button" class="boton" id="modificar" onclick="valeFallo()" value="Modificar"   />                
            <input type="button" class="boton" name="borrar" value="Borrar" onclick="borraFallo()" />				
		  </div>
		</form>
		</div>

		<div id="sidebar"></div>    
		<div id="footer"></div>

	</div>
	
</body>
</html>

<script language="javascript" type="text/javascript">
var id = '<? echo $_GET[id]; ?>'
estado = leerCookie();
//alert(estado);
if(estado==true){
	armaTopTabs();
	setTimeout('armaNavitabs(\"fallo\")', 200);		
	setTimeout('menuFallos()', 500);
	setTimeout('editaFallo(id)', 700);
}
	Calendar.setup({
    inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
  	});
	
	//--- Poner Fecha Automáticamente
	hoy = new Date();
	var dd = hoy.getDate();
	var mm = hoy.getMonth();
	var mm = mm + 1;
	//alert(mm);
	var aa = hoy.getYear();
	if(aa < 2000){aa += 1900;}	
	
	if(dd<10){dd="0"+dd;}
	if(mm<10){mm="0"+mm;}	
	var fe= dd + "/" + mm + "/" + aa;
	document.getElementById('fecha').value = fe;
		
</script>

