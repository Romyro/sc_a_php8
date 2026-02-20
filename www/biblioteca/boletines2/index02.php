<?php
header ('Content-type: text/html; charset=utf-8');
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../boletines4/css/base.css">
	<link rel="stylesheet" type="text/css" href="../boletines4/css/boletin.css">
	
	<script language="javascript" type="text/javascript" src="../boletines4/funciones/ajax.js"></script>	
	<script language="javascript" type="text/javascript" src="../boletines4/funciones/boletin.js"></script>


	<title>BOLETIN</title>	

<style>

</style>

</head>


<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="../boletines4/images/logo_biblio.png"></a></div>

<div id="navbar">  
      <a href="http://www.jus.mendoza.gov.ar/inicio" title="Inicio Poder Judicial"><i class="fas fa-home"></i>&nbsp; Inicio</a>
      <a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" title="Biblioteca Martín Zapata">Biblioteca</a>
      <a href="http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina">Doctrina</a>
      <a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Juriprudencia">Jurisprudencia</a>
      <a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>		  	  
</div>

<div id="content" class="content">		
<!--
	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
		<li>Mendoza: Destacados</li>
	</ul>
-->

	<div class="row">
	
		<div id="side">  
			<div id="vmenu" class="vmenu">
				<!--<a href="#">BIBLIOTECAS</a>
				<a href="#">SERVICIOS</a>
				<a href="#">ENLACES</a>
				<a href="http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php">DOCTRINA</a>-->
				<a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/mendoza.php"><b>DESTACADOS DE MENDOZA</b></a>
                <a href="#">Enlaces</a>
				<a href="#">Novedades</a>
			</div>
		</div><!--id="side"-->
	  
		<div id="main">
			<div id="esBoletin">
				<h2 class="esDia" id="esFecha"></h2></div>
				<div id="esListado"></div>		
			
			</div><!--esBoletin-->	
		</div><!--id="main"-->
	  
	</div><!--class="row"-->
		
		
	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>





</div><!--id=content-->
<script>

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;



// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}

function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }
	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
}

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