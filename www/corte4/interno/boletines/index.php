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
	
	
	<title>GESTI&Oacute;N DE BOLETINES</title>
</head>

<body>
	<div id="toptabs">
	</div>

	<div id="container">
		
		<div id="navitabs">&nbsp;</div>
		<div id="desc"></div>
		
		<div id="main">
        	<br /><br />
            <div class="arriba"><br />SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA<br />&nbsp;</div>	
			<div class="centro">Acordada N&ordm; 18.675:&nbsp;&nbsp;Biblioteca Mart&iacute;n Zapata - Fallos Judiciales&nbsp;-&nbsp;Analista Jurisprudencial - Inform&aacute;tica Documental</div>
			<hr />
			<!--
            <h3>T&iacute;tulo h3</h3>
			<p>Primer p&aacute;rrafo</p>
			
			<p class="block"><strong>Bloque en Negrita</strong>
			<br />
			Sigue el bloque pero sin negritas</p>
				
			<h3>Sacamos el bloque volvemos a título de párrafo h3</h3>
			<p>Párrafo</p>
            -->
		</div>
	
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
	setTimeout('armaNavitabs(\"indice\")', 200);	
	setTimeout('menuIndex()', 500);
}else{}



</script>