<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
//require '../funciones/pie.php';
//$_SESSION['id_pagina'] = 3;
setcookie('Bib[id_pagina]',3,0,'/bib/');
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
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/revistas.js"></script>
	
    <title>Revistas</title>

	
	
<style>
td{padding:0px !important; }
td a{display:block; padding:10px 5px !important; margin:0px !important; }

td a .menor{font-size:13px !important; }
td a.seguidos{display:inline-block !important; padding:10px 15px !important; text-align:center;  }

tr.listado:hover{color:#4366AB;  cursor:pointer; }
tr.listado td{padding: 10px 10px 10px 20px !important;  }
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
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php">Biblioteca</a></li>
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
	
	<div id="pie"> <?php /*echo $pie; */ ?> </div>	
	

  <p><a id="abajo" name="abajo"></a> </p>
 
  <p>&nbsp;</p>
</div><!--content-->

<script type="text/javascript" language="javascript">
	var uname = '<?php 
					if(!isset($_COOKIE['Bib']['uname'])){echo 0; }
					else{echo $_COOKIE['Bib']['uname']; } 
				 ?>';
	if(uname == 0 || uname == ""){window.location.assign(iniWeb); }
	else{existeUsuario(uname); }					
</script>
<?php
echo '<br>&nbsp;<br><div style="font-size:10px; text-align:right;">';
print_r($_COOKIE['Bib']); 
echo '</div>';
?>

<script type="text/javascript">

///window.onload = function(){verTodo("")};

//window.onload = function(){			
	sonEditoriales("listaRev");
	
//}; 
		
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
/*
if($('mapa')){$('mapa').style.display = "none"; }
function elMapa(){
	var estado = $('mapa').style.display;
	if(estado == "none"){$('mapa').style.display = "block"; }
	else{$('mapa').style.display = "none"; }	
}

*/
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
