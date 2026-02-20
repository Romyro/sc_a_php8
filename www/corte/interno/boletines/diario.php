<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/doctrina.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/correo.js"></script>
	<title>BOLET&Iacute;N DIARIO</title>    
</head>

<body>
	<div id="toptabs">&nbsp;</div>
	<div id="container">
		<div id="navitabs">&nbsp;</div>
		<!--ENCABEZADO-->
		<hr>
		
		<div class="arriba"><br />SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA<br />&nbsp;</div>	
		<div class="centro">Acordada N&ordm; 18.675:&nbsp;&nbsp;Biblioteca Mart&iacute;n Zapata - Fallos Judiciales&nbsp;-&nbsp;Analista Jurisprudencial - Inform&aacute;tica Documental</div>
		<hr />
		<!--FIN ENCABEZADO-->
		<div id="botones" align="center">
			<form action="boletinVer.php" method="get">
				<input name="bEnviaMail" type="button" class="boton" id="bEnviaMail" value="Enviar por Mail" onClick="vaMail()">
				<input name="bCancelar" type="submit" class="boton" id="bCancelar" value="Cancelar">
				<input name="hFecha" type="hidden" id="hFecha" value="">
				<hr>
			</form>
		</div>
		<div id="esDiario">
			<div id="esFecha"></div>			
			<div class="diaIzq" id="sonDoctrinas">Doctrina</div>			
			<div id="sonFallos" class="diaDer">Fallos</div>
		</div>
		<br>
		   
		<div id="footer">Biblioteca Martín Zapata</div>
	</div><!--container-->					
</body>
</html>
<script language="javascript" type="text/javascript">
estado = leerCookie();
//alert(estado);
if(estado==true){
	var fecha = '<? echo $_GET[fecha]; ?>';
	//alert(fecha);
	document.getElementById('esFecha').innerHTML = "<h1 style='text-decoration:underline; '>BOLETÍN DEL " + fecha + "</h1><br>";
	document.getElementById('hFecha').value = fecha;
	armaTopTabs();
	setTimeout('verDiario(fecha)', 200);	
	setTimeout('armaNavitabs(\"boletin\")', 500);	
}
</script>
