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
    <!--<link rel="stylesheet" type="text/css" href="base/css/boletin.css">
	<link rel="stylesheet" href="boletines2/css/base.css">-->
	<!--<link rel="stylesheet" type="text/css" href="boletines2/css/boletin.css">-->
	
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
	<!--<script language="javascript" type="text/javascript" src="base/funciones/boletin.js"></script>
	<script language="javascript" type="text/javascript">var fechab = '<?php echo $fechab; ?>'</script>-->

	<title>DOS MENDOZA</title>	

<style>


</style>

</head>


<a id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png"></a></div>

<div id="navbar" class="navbar">
  <a href="http://www.jus.mendoza.gov.ar/inicio" title="Inicio Poder Judicial"><i class="fas fa-home"></i>&nbsp; Inicio</a>
  <div class="dropdown">
      <button class="dropbtn" onclick="subMenuBi()">Biblioteca &nbsp;<i class="fa fa-caret-down"></i></button>    
      <div class="dropdown-content" id="myDropdown">
          <a href="#">Destacados de Mendoza</a>
          <a href="#">Boletines Diarios</a>
          <a href="#">Editoriales</a>
      </div><!--myDropdown-->
  </div> <!--class="dropdown"-->
  <a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina">Doctrina</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Juriprudencia">Jurisprudencia</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>
</div><!--navbar-->


<div id="content" class="content">		

	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="#">Biblioteca</a></li>
		<li id="breadFinal">Mendoza: Destacados</li>
	</ul>


	
	<div class="row">
		<div id="Izq" class="c20">				
			<div class="sidebar" id="menuV"></div>
		</div><!--Izq -->
		
		
		
		<div id="Der" class="c80">
				<div class="dia">DESTACADOS <span id="esEspecial"></span> MENDOZA: <span id="dia"></span></div>
			<div class="container">
				<div id="esBol"></div>
			</div><!--container-->
		
		</div><!--Derecha -->
	
	</div>
		
		
	<div id="pie" class="row">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>





</div><!--id=content-->
<script>
// When the user clicks on the button, toggle between hiding and showing the dropdown content 
function subMenuBi(){
  document.getElementById("myDropdown").classList.toggle("show");
}

// Close the dropdown if the user clicks outside of it
window.onclick = function(e) {
	if (!e.target.matches('.dropbtn')) {
		var myDropdown = document.getElementById("myDropdown");
		if (myDropdown.classList.contains('show')) {
	  		myDropdown.classList.remove('show');
		}
	}
}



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
	/*
	var hoy = esHoy(); //ajax
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;	
	buscaBol("",hoy,"visibles"); //boletin.js
*/
}


</script>



</body>
</html>