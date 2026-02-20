<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');
//$_SERVER; //print_r($_SESSION); //exit;
if(isset($_SESSION['permiso']) && $_SESSION['permiso']=="si") {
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
	<link href="../../biblioteca/interno/base/css/base.css" rel="stylesheet">
	<link href="../../biblioteca/interno/base/css/modal.css" rel="stylesheet">
    
	
	<script language="javascript" type="text/javascript" src="../../biblioteca/interno/base/funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="../../biblioteca/interno/base/funciones/base.js"></script>	
	<script language="javascript" type="text/javascript"> acceso = '<?php echo $acceso; ?>';</script>
	<title>INICIO</title>
	
<style>

</style>



</head>

<body id="esbody">


<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="../../biblioteca/interno/base/images/logo_biblio.png" width="432" height="87"></a></div>

<div id="navbar"></div>


<div id="content" class="content">	
	<ul class="breadcrumb">
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/index.php">Jurisprudencia</a></li>
		<li>Interno</li>
	</ul>

    
   
	
	<div class="row">
		<div class="c10"><label for="origen">Origen</label></div>
      	<div class="c90">
			<select id="origen">
                <option value="0">Seleccionar</option>
                <option value="1SC0">Suprema Corte</option>
                <option value="1CC1">Primera Cámara Civil - Primera Circ.</option>
				<option value="1CC2">Segunda Cámara Civil - Primera Circ.</option>
				<option value="1CC3">Tercera Cámara Civil - Primera Circ.</option>
				<option value="1CC4">Cuarta Cámara Civil - Primera Circ.</option>
				<option value="1CC5">Quinta Cámara Civil - Primera Circ.</option>
				<option value="1CF1">Cámara de Familia - Primera Circ.</option>
				<option value="2CC1">Primera Cámara Civil - Segunda Circ.</option>
            </select>
		</div>
    </div>
   
    <div class="row">
		<div class="c10"><label for="estado">Estado</label></div>
      	<div class="c90">
        	<select id="estado">
            	<option selected="" value="0">Seleccionar</option><option value="1">Subidos a Base Externa</option><option value="2">No cumple Requisitos</option><option value="3">Sin Revisar</option>
            </select>
        </div
    </div>
     
    <div class="row">
		<div class="c10"><label for="numero">Expte</label></div>
      	<div class="c90"><input type="text" id="numero"></div> 
    </div>
        
   

	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>

</div><!--id=content-->

<script>

var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;//

//if(acceso != ""){losAccesos(acceso); }
function verUsuario(){if($('esUsuario')){$('esUsuario').innerHTML = '<?php echo $usuario." | ".$ip; ?>'; } }
/*
function setIframeSrc(id, url) {
    document.getElementById(id).src = url;
}

function setIframeLoc(nm, url) {
    window.frames[nm].location = url;
}

function replaceIframeURL(nm, url) {
    window.frames[nm].location.replace(url);
}

*/
</script>

<?php 

?>



</body>
</html>