<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />	
	
	
	<title>BOLETINES</title>
	<link rel="stylesheet" type="text/css" href="css/ventana.css" media="screen"/>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	<style>
	.Estilo1 {font-size:xx-small;}
    </style>
</head>

<body>
	
	<div id="container">		
		<div id="main">
			<div id="desc"></div>	
			<div id="sonDatos">
				<div id="espera" style="visibility:hidden; ">
					<br /><img src="images/loading.gif" /><br />
					<b>Cargando...</b><br />
				</div><!--espera--> 	
			</div>
			<hr />			
			<div id="esTexto"></div>
		</div><!--main-->
		
		<div id="footer">				
	    <span class="Estilo1">Integramente Desarrollado por: Ing. Amira Eluani - Informática Documental</span>
		</div>
	</div><!--container-->

<script language="javascript" type="text/javascript">
var id = '<? echo $_GET[id]; ?>'
buscaFal(id);

</script>	
</body>

</html>
