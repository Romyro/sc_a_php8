<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include('../funciones/sesion.php');
require '../funciones/pie.php';
//print_r($_SESSION); 	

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
    <link href="css/revistas.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/login.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/revistas2.js"></script>
	<title>2 Revistas</title>

	
<style>
td{padding:0px !important; }
td a{display:block; padding:10px 5px !important; margin:0px !important; }

td a .menor{font-size:13px !important; }
td a.seguidos{display:inline-block !important; padding:10px 15px !important; text-align:center;  }
</style>
	
</head>

<body id="esbody">

<a id="arriba" name="arriba"></a>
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
		<li>Revistas</li>
	</ul>
	
    <div id="Colecciones">
    
    	<div class="row">        
			<div class="c15 der"><label for="sBusqueda">Editorial</label></div>
			<div class="c80">
				<select name="sEditorial" id="sEditorial"></select></div>
			<div class="c05"> </div>			
        </div>
    
    	<div class="row">        
			<div class="c15 der">&nbsp;</div>
			<div class="c80" id="lasRevista"></div>
			<div class="c05"> </div>			
        </div>
    
    </div><!--Colecciones-->
       
    <div id="esRespuesta"></div>
	<div id="esRevista" class="sidenav"></div>
	
	<div id="pie"> <?php echo $pie; ?> </div>	
	

  <p><a id="abajo" name="abajo"></a> </p>
 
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

///window.onload = function(){verTodo("")};

window.onload = function(){			
	sonEditoriales("listaRev");
	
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


// Eventos de seleccion
if($('sEditorial').addEventListener){
	$('sEditorial').addEventListener("change",cbiaColeccion); 
}else if($('sEditorial').attachEvent){
	$('sEditorial').attachEvent("onchange",cbiaColeccion); 
}


function openNav(){$("esRevista").style.width = "50%"; }
function closeNav(){$("esRevista").style.width = "0"; }

</script>




</body>
</html>
