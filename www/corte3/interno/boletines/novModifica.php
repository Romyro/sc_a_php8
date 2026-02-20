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
	<script language="javascript" type="text/javascript" src="funciones/novedad.js"></script>
	<script type="text/javascript" src="richtext.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>		
	
	<title>NOVEDADES - MODIFICAR</title>
	
</head>

<body>
	<div id="toptabs">
	</div>

	<div id="container">
		
		<div id="navitabs">&nbsp;</div>
		<div id="desc"></div>
		
		<div id="main">			
				<br />
				<h3>MODIFICAR NOVEDADES </h3>
				<hr />
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="23%" valign="top" class="celTit">Fecha:</td>
					<td width="77%" valign="top">
					<input name="fecha" type="text" id="fecha" readonly="" />
					<input type="button" id="lanzador" value="..." style="height:auto; width:auto" />
					<input type="text" name="id" id="id"  />
					<input type="text" name="hEstaDia" id="hEstaDia"/>
					<input type="text" name="tabla" id="tabla" value="novedad"/>
					<input type="text" name="accion" id="accion" value="modifica"/>
					</td>
				  </tr>
				  <tr>
					<td class="celTit">&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				</table>
				
				<div align="center">
		    		<input name="buscar" type="button" class="boton" id="buscar" onclick="listaNov()" value="Buscar"   />
		    		<input type="button" class="boton" name="borrar" value="Borrar" onclick="bBorraModifica()" />				
		 		</div>
          		
				
				<div id="sonNovedades"></div>
				      
		</div><!--main-->
	
		<div id="sidebar">&nbsp;</div>
		
		<div id="footer">Biblioteca Martín Zapata</div>
	
	</div>
</body>
</html>

<script language="javascript" type="text/javascript">

estado = leerCookie();
//alert(estado);
if(estado==true){
	armaTopTabs();
	setTimeout('armaNavitabs(\"novedad\")', 200);	
	setTimeout('menuNovedad()', 500);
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