<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
$coneccion = "juris_consulta";
require '../funciones/pie.php';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="../../../fuentes/awesome/css/all.min.css" rel="stylesheet">	
<link href="../css/base.css" rel="stylesheet"> 
<link href="../css/grilla.css" rel="stylesheet"> 
<!--<link href="../css/modal.css" rel="stylesheet"> 



<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="../funciones/login.js"></script>
<script language="javascript" type="text/javascript" src="../funciones/menu.js"></script>
-->
<title>Descargar</title>

<script language="JavaScript">
<!--
function verifica() {
var usu = form1.usuario.value;
var cla = form1.clave.value;
var estado = 0;
var men = "";

if (!usu) {
			estado = 1;
			men = "..... ERROR .....\n\n El Nombre de USUARIO no puede estar vacío.-";
			}
if (!cla) {
			estado = 2;
			men = "..... ERROR .....\n\n El campo CLAVE no puede estar vacío.-";			
			}
if (estado == 0) {return true;}
else {
		alert(men);
		return false;
		}

}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
<style>

</style>
</head>

<body id="esbody">
<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>
	
<div class="header row" ><a href="#"><img class="imagen" src="images/logo_biblio.png"></a></div>

<div id="navbar">
	<div id="menuH"></div>     
    <div class="dropdown derecha">
        <button id="lUser" class="dropbtn" ><i class="fas fa-user"></i>&nbsp;</button>  		
        <div class="dropdown-content" id="elUser"></div>
    </div>       
</div><!-- id="navbar"-->

<div id="content" class="content">			  
    
    <ul class="breadcrumb">
        <li><a href="http://wwwjuri.jus.mendoza.gov.ar/sij/doctrina/index.php">Biblioteca</a></li>
        <li>Inicio</li>
    </ul>
    
    <h1>ÁREA INFORMÁTICA DOCUMENTAL</h1>

	<form name="form1" method="post" action="ingreso.php" onSubmit="return verifica()">
    	<div class="contenedor">
        	<div class="row">
            	<div class="c20 der"><label >Usuario: </label></div><div class="c50"><input type="text" name="usuario"></div>
             </div> 
             <div class="row">   
            	<div class="c20 der"><label >Usuario: </label></div><div class="c50"><input type="password" name="clave"></div>
           	</div>
            <div class="row">
            	<div class="c100 cen"><input type="submit" name="Submit" value="Ingresar"><input type="reset" name="Submit2" value="Borrar"></div>
            </div>
        
        
        </div> 
     
    </form>
 
	<div id="esRespuesta"></div>
    
<div id="pie"> <?php echo $pie; ?> </div>			
<a id="abajo" name="abajo"></a>    

</div><!-- id="content" class="content"-->




<script type="text/javascript" language="javascript">

if(valido == false){$('id01').style.display = "block"; }
else{$('id01').style.display = "none"; }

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

// Get the modal
var modal = document.getElementById('id01');

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}


// ** PIE 

if($('mapa')){$('mapa').style.display = "none"; }
function elMapa(){
	var estado = $('mapa').style.display;
	if(estado == "none"){$('mapa').style.display = "block"; }
	else{$('mapa').style.display = "none"; }	
}

</script>

</html>