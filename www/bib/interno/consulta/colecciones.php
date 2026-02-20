<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
require '../funciones/pie.php';
setcookie('Bib[id_pagina]',4,0,'/bib/');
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
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/coleccion.js"></script>

	<title>Colecciones</title>
	
<style>
#nombre {
  background-image: url('images/searchicon.png');
  background-position: 10px 10px;
  background-repeat: no-repeat;
  width: 100%;
  font-size: 16px;
  padding: 12px 20px 12px 40px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
}

#porNombre {
  border-collapse: collapse;
  width: 100%;
  border: 1px solid #ddd;
  font-size: 18px;
}

#porNombre th, #porNombre td {
  text-align: left;
  padding: 12px;
}

#porNombre tr {
  border-bottom: 1px solid #ddd;
}

#porNombre tr.header, #porNombre tr:hover {
  background-color: #f1f1f1;
}

#esRespuesta #porAa tr td a{text-decoration:none; margin-left:5px; margin-right:5px; padding:10px; color:#2980b9; }
#esRespuesta #porAa tr td a:hover{color:#FFF; background-color:#2980b9; }

table {
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

th i{
 cursor: pointer;
}

th, td {
  text-align: left;
  padding: 16px 0px;
  border:1px solid #ddd;
}

tr td a.te{display:block; }
tr{ }

tr:nth-child(even) {
  /*background-color: #f2f2f2*/
}

th.aaa{width:10%; text-align:center; }

#esRevista{padding:20px 0px 20px 0px; font-size:15px !important; 
	border-top: 5px solid #5480B9;
	/*border-bottom: 5px solid #5480B9;
	background-color: #FFFFFF;*/
}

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
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php">Biblioteca</a></li>
		<li>Colecciones</li>
	</ul>
	
    <div id="Colecciones">
    
    	<div class="row">        
			<div class="c15 der"><label for="sEditorial">Editorial</label></div>
			<div class="c80">
				<select name="sEditorial" id="sEditorial"></select></div>
			<div class="c05"> </div>			
        </div>
    
    	<div class="row">        
			<div class="c15 der">&nbsp;</div>
			<div class="c80" id="lasColecciones"></div>
			<div class="c05"> </div>			
        </div>
    
       
    
    </div><!--Colecciones-->
    
    <div id="esRespuesta"></div>
	<div id="esColeccion" class="sidenav"></div>
	
	<div id="pie"> <?php echo $pie; ?> </div>	
	

  <p><a id="abajo"></a> </p>
 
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
//print_r($_COOKIE['Bib']);
echo '</div>';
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


// Eventos de seleccion
if($('sEditorial').addEventListener){
	$('sEditorial').addEventListener("change",cbiaColeccion); 
}else if($('sEditorial').attachEvent){
	$('sEditorial').attachEvent("onchange",cbiaColeccion); 
}




</script>

</body>
</html>
