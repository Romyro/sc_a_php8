<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/especial.js"></script>
	<script type="text/javascript" src="richtext.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>		
	
	<title>BOLET&Iacute;N ESPECIAL - MODIFICAR</title>
	
</head>

<body>
	<div id="toptabs">
	</div>

	<div id="container">
		
		<div id="navitabs">&nbsp;</div>
		<div id="desc"></div>
		
		<div id="main">
			<form method="post" name="RTEDemo">
				<br />
				<h3>MODIFICAR BOLET&iacute;N ESPECIAL </h3>
				<hr />
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="23%" valign="top" class="celTit">Fecha:</td>
					<td width="77%" valign="top">
                      <input name="fecha" type="text" id="fecha" readonly="" />					
                      <input type="button" id="lanzador" value="..." style="height:auto; width:auto" />
					<input type="text" name="id" id="id"  />
					<input type="text" name="hEstaDia" id="hEstaDia"/>
					<input type="text" name="tabla" id="tabla" value="especial"/>
					<input type="text" name="accion" id="accion" value="modifica"/>
					</td>
				  </tr>
				  <tr>
					<td valign="top" class="celTit">Tema:</td>
					<td valign="top"><input name="txtTema" id="txtTema" type="text" class="texto" /></td>
				  </tr>
				  <tr>
				    <td class="celTit">T&iacute;tulo</td>
				    <td valign="top"><input name="txtTitulo" id="txtTitulo" type="text" class="texto" /></td>
			      </tr>
				  <tr>
				    <td class="celTit">Fuente:</td>
				    <td valign="top"><input name="txtFuente" id="txtFuente" type="text" class="texto" /></td>
			      </tr>
				  <tr>
					<td class="celTit">Duraci&oacute;n:</td>
					<td valign="top">
						<select name="sDuracion" id="sDuracion">
						  <option value="10">10 días</option>
						  <option value="15">15 días</option>
						  <option value="20">20 días</option>
						  <option value="25">25 días</option>
						  <option value="30">30 días</option>
						  <option value="35">35 días</option>
						  <option value="40">40 días</option>
						  <option value="45">45 días</option>
						  <option value="50">50 días</option>
						  <option value="55">55 días</option>
						  <option value="60">60 días</option>
						  <option value="65">65 días</option>
						  <option value="70">70 días</option>
						  <option value="75">75 días</option>
						  <option value="80">80 días</option>
						  <option value="85">85 días</option>
						  <option value="90">90 días</option>					
						</select>
					</td>
				  </tr>
				  <tr>
					<td class="celTit">&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				  <tr>
					<td><h3>Texto:</h3></td>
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
				<br />
				<hr />
				<div align="center">
					<input name="aceptar" type="button" class="boton" id="aceptar" onclick="valeEspecial()" value="Modificar"   />            
					<input type="button" class="boton" name="borrar" value="Borrar" onclick="borraEsp()" />	
				</div>
			</form>        	
		</div><!--main-->
	
		<div id="sidebar">&nbsp;</div>
		
		<div id="footer">Biblioteca Martín Zapata</div>
	
	</div>
</body>
</html>

<script language="javascript" type="text/javascript">
var id = '<? echo $_GET[id]; ?>'
estado = leerCookie();
//alert(estado);
if(estado==true){
	armaTopTabs();
	setTimeout('armaNavitabs(\"especial\")', 200);	
	setTimeout('menuEspecial()', 500);
	setTimeout('editaEsp(id)', 700);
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
	//RTEDemo.fecha.value = fecha;
		
</script>




