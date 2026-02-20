<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');if(isset($_SESSION['permiso']) && $_SESSION['permiso']=="si") {
	$usuario = $_SESSION['user'];
	$ip = $_SESSION['ip'];
	$acceso = $_SESSION['acceso'];
}else{
	header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php');
	exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="base/css/base.css" rel="stylesheet">
	<link href="base/css/boletin.css" rel="stylesheet">
    
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>	
    
	<script language="javascript" type="text/javascript"> acceso = '<?php echo $acceso; ?>';</script>
    
	<title>NEO BOLETIN</title>
	
<style>
iframe#ifrm{width:100%; height:750px; }
</style>

	
</head>

<body id="esbody">


<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png" width="432" height="87"></a></div>

<div id="navbar"> </div>


<div id="content" class="content">	
			  
	<ul class="breadcrumb">
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/index.php">Biblioteca</a></li>
		<li>Boletín Diario</li>
	</ul>

    <iframe id="ifrm" src="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php"></iframe>
    

	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>

</div><!--id=content-->
<script>

var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
//
function verUsuario(){if($('esUsuario')){$('esUsuario').innerHTML = '<?php echo $usuario." | ".$ip; ?>'; } }

$('ifrm').onload = function(){
	var iframe = document.getElementById("ifrm");
	iframe.contentWindow.document.getElementById('top').style.display = "none";
	//elmnt.style.display = "none";
	$("ifrm").contentWindow.$("footer").style.display = "none";
	$("ifrm").contentWindow.$("tipo").style.display = "none";

}
</script>

</body>
</html>