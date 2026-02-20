<?php
session_start();
header('Content-Type: text/html; charset=UTF-8'); //print_r($_SESSION); exit;
if(isset($_SESSION['permiso']) && $_SESSION['permiso']=="si") {
	$usuario = $_SESSION['user'];
	$ip = $_SESSION['ip'];
	$acceso = $_SESSION['acceso'];
}else{
	header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php');
	exit;
}/*
if(isset($_SESSION['permiso']) && $_SESSION['permiso'] == "si"){
	if(isset($_SESSION['user']) && $_SESSION['user'] != ""){}
}else{header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php'); exit;}*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <!--<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">-->
    <link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="css/base.css" rel="stylesheet">
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="funciones/enlaces.js"></script>
	<title>ENLACES</title>
	
<style>
/*esIframe{}
#ifrm{width:100%; height:100px; border:1px solid black;}
*/
table {
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

table#sonFallos{font-size:14px; }



tr:nth-child(even), #esListado div.row:nth-child(even) {
  background-color: #f2f2f2
}

#esListado{font-size:14px !important; }
.encab{font-weight:bold; }

#esListado div.row div, #buscando{text-align:left; padding:15px 5px 15px 10px; }

#buscando{color:#4caf50; font-weight:bold; }

</style>



</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" >
<!--<a href="#"><img class="imagen" src="../boletines4/images/logo_biblio.png"></a>-->

<h1 style="font-family:fontawesome-alloy; font-weight:bold; color:#3f60ad; padding-left:20px;">JURISPRUDENCIA</h1>

</div>

<div id="navbar">  
      <a href="http://www.jus.mendoza.gov.ar/inicio" title="Inicio Poder Judicial"><i class="fas fa-home"></i>&nbsp; Inicio</a>
      <a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" title="Biblioteca Martín Zapata">Biblioteca</a>
      <a href="http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina">Doctrina</a>
      <a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Juriprudencia">Jurisprudencia</a>
      <a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>		
       	  
</div>



<div id="content" class="content">	
	<ul class="breadcrumb">
		<li><a href="#">Jurisprudencia</a></li>
		<li>Interno</li>
	</ul>

	<div class="container">
    	<div class="row">
        	<div class="c20 der"><label for="sTri">Tribunal</label></div>
            <div class="c80">
            	<select id="sTri" name="sTri">
            		<option value="0">Seleccionar...</option>
                    <option value="1SC1">Suprema Corte Sala Primera</option>
                    <option value="1SC2">Suprema Corte Sala Segunda</option>
                    <option value="1CC1">1° Cámara en lo Civil - 1° Circunscripción</option>
                    <option value="1CC2">2° Cámara en lo Civil - 1° Circunscripción</option>
                    <option value="1CC3">3° Cámara en lo Civil - 1° Circunscripción</option>
                    <option value="1CC4">4° Cámara en lo Civil - 1° Circunscripción</option>
                    <option value="1CC5">5° Cámara en lo Civil - 1° Circunscripción</option>
                    <option value="2CC1">1° Cámara en lo Civil - 2° Circunscripción</option>
                    <option value="2CC2">2° Cámara en lo Civil - 2° Circunscripción</option>
                 </select>
             </div>
        </div>
        <div class="row">
        	<div class="c20 der"><label for="expte">Expediente</label></div>
            <div class="c80 cen"><input type="text" id="expte"> </div>
        </div>   
        <div class="row">
        	<div class="c20"></div>
            <div class="c80 cen"><input type="button" value="Buscar" onClick="buscaFal()"> </div>
        </div>    
    </div><!--container-->

	<div id="esListado">
      <div id="buscando"></div>	
      <div class="row encab">
        <div class="c05">Trib</div>
        <div class="c10">Fec</div>
        <div class="c10">Expte</div>            
        <div class="c25">Cara.</div>
        <div class="c25">Web</div>
        <div class="c25">Neo</div>
      </div>
      
      <div id="sonFallos"></div>  
               				
    </div><!--esListado-->

   <!--<div class="esIframe"><iframe name="ifrm" id="ifrm" src="">Your browser doesn't support iframes.</iframe></div>-->
	

	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>

</div><!--id=content-->

<script>

var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;//

function setIframeSrc(id, url) {
    document.getElementById(id).src = url;
}

function setIframeLoc(nm, url) {
    window.frames[nm].location = url;
}

function replaceIframeURL(nm, url) {
    window.frames[nm].location.replace(url);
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

//buscaFal();
//loadDoc();

</script>

<?php 

?>



</body>
</html>