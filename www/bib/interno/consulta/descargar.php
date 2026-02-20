<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
require '../funciones/pie.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="../css/base.css" rel="stylesheet">
    <link href="../css/grilla.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/login.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/menu.js"></script>
    
	<script language="javascript" type="text/javascript" src="funciones/descargar.js"></script>

	<title>NEO DESCARGAR</title>
	
<style>
</style>

	
</head>

<body id="esbody">


<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>
<div class="header row" >
	<a href="#"><img class="imagen" src="images/logo_biblio.png"></a>
</div>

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
		<li>Descargar</li>
	</ul>
	
   
    <input type="button" id="b_Corte" onClick="armarSC()" value="Corte" >
    <div id="esRespuesta"></div>
    
    
    
    
  <div id="pie"> <?php echo $pie; ?> </div>	
	

  <p><a id="abajo"></a> </p>
 
  <p>&nbsp;</p>
</div><!--content-->



<?php
if(isset($_SESSION['biblioteca']) && $_SESSION['biblioteca'] == true){//echo "si";	
	//print_r($_SESSION);
	if(isset($_SESSION['uname']) && $_SESSION['uname'] != ""){
		if(isset($_SESSION['nivel']) && $_SESSION['nivel'] > 0){ ?>
			<script type="text/javascript" language="javascript">
				var uname = '<?php echo $_SESSION['uname']; ?>';
				existeBiblioteca(uname);
				armarMenuH();
            </script>
<?php 						
		}else{?><script type="text/javascript" language="javascript">noExisteBiblioteca();</script><?php }
	}else{?><script type="text/javascript" language="javascript">noExisteBiblioteca();</script><?php }
}else{ ?> <script type="text/javascript" language="javascript">window.location.assign(iniWeb);</script> <?php } 
?>

<script type="text/javascript">

window.onload = function(){
	sonEditoriales("listaColec");
//	armarMenuH();
	}; 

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


// ** PIE 

if($('mapa')){$('mapa').style.display = "none"; }
function elMapa(){
	var estado = $('mapa').style.display;
	if(estado == "none"){$('mapa').style.display = "block"; }
	else{$('mapa').style.display = "none"; }	
}

/*
// Eventos de seleccion
if($('sEditorial').addEventListener){
	$('sEditorial').addEventListener("change",cbiaColeccion); 
}else if($('sEditorial').attachEvent){
	$('sEditorial').attachEvent("onchange",cbiaColeccion); 
}

*/


</script>

</body>
</html>
