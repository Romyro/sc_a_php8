<?php
header ('Content-type: text/html; charset=utf-8');
$fechab = $_GET['fecha']; //echo $fechab; exit;
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="base/css/base.css">
    <link rel="stylesheet" type="text/css" href="base/css/boletin.css">
    
	
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>
	<script language="javascript" type="text/javascript" src="base/funciones/boletin.js"></script>
	<script language="javascript" type="text/javascript">var fechab = '<?php echo $fechab; ?>'</script>

	<title>BOLETIN</title>	

<style>


</style>

</head>


<body id="esbody">

<a id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png"></a></div>

<div id="navbar" class="navbar">
  <a href="#home" class="active"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>
  <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/doctrina/consulta/consultar.php" title="Doctrina">Doctrina</a>
  <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" title="Juriprudencia">Jurisprudencia</a>
  <!--
  <a href="#">Destacados de Mendoza</a>
  <a href="#">Boletines Diarios</a>
  <a href="#">Editoriales</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>
  -->
  
  <a href="https://jusmendoza.gob.ar/" title="Inicio Poder Judicial"><img id="imgSalir" src="base/images/layout_icon.png">Poder Judicial</a>
  
  <a href="#" class="icon" onclick="verMenu()"><i class="fas fa-align-justify"></i></a>

</div><!--navbar-->


<div id="content" class="content">		

	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="#">Biblioteca</a></li>
		<li id="breadFinal">Boletín Diario</li>
	</ul>


	<div class="row">
	
		<div id="side">  
			<div id="vmenu" class="vmenu">
				<a href="#">BOLETINES DIARIOS</a>
			</div>
		</div><!--id="side"-->
	  
		<div id="main">
			<div id="esBoletin">
				<h2 class="esDia" id="esFecha"></h2>
                
				<div id="esListado"></div>		
			
			</div><!--esBoletin-->	
		</div><!--id="main"-->
	  
	</div><!--class="row"-->
		
		
	<div id="pie" class="row">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: </p><a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>
	</div>





</div><!--id=content-->
<script>

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;



// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");


if(window.addEventListener){
	window.addEventListener("load", inicio); 
	
}else if(window.attachEvent){
	window.attachEvent("onclick", inicio); 
}


function inicio(){
	var hoy = esHoy(); //ajax
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;	
	buscaBol("",hoy,"visibles"); //boletin.js

}


</script>



</body>
</html>