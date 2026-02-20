<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/especial.js"></script>
	<!--<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>-->
		
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<title>BOLET&Iacute;N ESPECIAL - CONSULTAR</title>

</head>

<body>
	<div id="toptabs">&nbsp;</div>

	<div id="container">
		<!--<div id="logo">&nbsp;</div>-->
		<div id="navitabs">&nbsp;</div>
	
		<div id="desc">&nbsp;</div>
	
		<div id="main">	
        	<br />		
			<h3>CONSULTAR BOLETINES ESPECIALES </h3>
			<hr />
			
			<!--CONSULTAR-->
			<div id="tabla">
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td valign="top" class="celTit">Fecha:</td>
						<td valign="top">
							<input name="fecha" type="text" id="fecha" readonly="" />
							<input type="button" id="lanzador" value="..." style="height:auto; width:auto" />
						</td>
					  </tr>
					  <tr>
						<td width="23%" valign="top" class="celTit">Tema:</td>
						<td width="77%" valign="top">
							<input name="txtTema" id="txtTema" type="text" class="texto" />
						</td>
					  </tr>
					  <tr>
						<td class="celTit">T&iacute;tulo:</td>						
						<td>
							<input name="txtTitulo" id="txtTitulo" type="text" class="texto" />
						</td>
					  </tr>
					  <tr>
						<td class="celTit">Fuente:</td>
						<td><input name="txtFuente" id="txtFuente" type="text" class="texto" />
						</td>
					  </tr>
					  <tr>
						<td class="celTit">Texto:</td>
						<td>
							<input name="txtTexto" id="txtTexto" type="text" class="texto" />
						</td>
					  </tr>
				</table>	
			  <div align="center">
				<input name="consultar" type="button" class="boton" id="consultar" onclick="consultar()" value="Buscar"   />
                <input type="button" class="boton" name="borrar" value="Borrar" onclick="borraConsulta()" />
</div>
			  <hr />
          </div><!--tabla-->
          <div id="sonEspeciales" class="sonEspeciales" ></div>  
		  <div align="center" id="botones"></div>      
		  <div id="textoCompleto"></div>
		</div>

		<div id="sidebar"></div>    
		<div id="footer"></div>
		<div align="center" id="botones"></div>
		
		
	</div>
	
</body>
</html>

<script language="javascript" type="text/javascript">

estado = leerCookie();
//alert(estado);
if(estado==true){
	armaTopTabs();
	setTimeout('armaNavitabs(\"especial\")', 200);	
	setTimeout('menuEspecial()', 500);
}
	Calendar.setup({
    inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
  	});
	
	//--- Poner Fecha Automáticamente
	/*hoy = new Date();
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
	*/
		
</script>
