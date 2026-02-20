<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	
	<!--<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript1.2" type="text/javascript" src="richtext.js"></script>-->
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<title>BOLET&Iacute;N DIARIO - CARGAR</title>

</head>

<body>
	<div id="toptabs">&nbsp;</div>

	<div id="container">
		
		<div id="navitabs">&nbsp;</div>
	
		<div id="desc">&nbsp;</div>
	
		<div id="main">
        	<br />	
			<form action="" method="get" name="f1" id="f1">
			<br />
			<table width="100%"  border="0" cellspacing="0" cellpadding="0">
			  <tr>
				<td width="23%" valign="top" class="celTit">Fecha:</td>
				<td width="77%" valign="top"><input name="fecha" type="text" id="fecha" />
					<input type="button" id="lanzador" value="..." style="height:auto; width:auto" />
                    <input name="botDiario" type="button" class="boton" value="Aceptar" onclick="validaFecha()"/>
</td>
			  </tr>
			</table>
			</form>
		</div><!--main-->

		<div id="sidebar"></div>    
		<div id="footer"></div>

	</div>
	
</body>
</html>

<script language="javascript" type="text/javascript">

estado = leerCookie();
//alert(estado);
if(estado==true){
	armaTopTabs();
	setTimeout('armaNavitabs(\"boletin\")', 200);	
	//setTimeout('armaDiario()', 500);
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
