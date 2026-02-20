<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="css/base.css" rel="stylesheet">
<!--	
    
	<link href="css/consulta.css" rel="stylesheet">
	<link href="css/modal.css" rel="stylesheet">
 -->	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/revistas.js"></script>
<!--	
    	
	<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
-->
	<title>Revistas</title>
	
<style>

#esRespuesta{padding:20px 5px; }
#esRespuesta .editorial{padding:20px; font-weight:bold; }
#esRespuesta .coleccion{padding:10px 20px 10px 40px; font-weight:bold; }
#esRespuesta .cuadro{border:1px solid #666; }

#esRespuesta div div div.linea{padding:10px 20px; border-bottom:1px dotted #000; }
#esRespuesta div div div.encabeza{font-weight:bold; }
/*
#esRespuesta .cuadro div div div a{text-decoration:none; margin-left:5px; margin-right:5px; padding:10px; color:#2980b9; }
#esRespuesta .cuadro div div div a:hover{color:#FFF; background-color:#2980b9; }
*/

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
  padding: 16px 5px;
  border-bottom:1px solid #ddd;
}

tr td a.te{display:block; }
tr{ }

tr:nth-child(even) {
  /*background-color: #f2f2f2*/
}

th.aaa{width:10%; text-align:center; }

#esRevista{padding:20px 0px 20px 0px; font-size:15px !important; }
#esRevista.sidenav {
  height: 100%;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  right:0;
  background-color:#F1F1F1;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px; 
}



#esRevista.sidenav .encabeza{margin-top:20px; }
#esRevista.sidenav .encabeza, #esRevista.sidenav .temario{padding:20px; }
#esRevista.sidenav .temario{border-bottom:1px dotted #000000; }
/*
#esRevista.sidenav .dato{padding:5px 5px 3px 0px; }
#esRevista.sidenav .titulo{font-weight:bold; }
#esRevista.sidenav .identificador{margin-bottom:20px; border-bottom:1px dotted #000000; }
#esRevista.sidenav .temario{margin-top:10px; margin-bottom:10px; padding:5px 20px;}
*/

.sidenav a {
  padding: 0;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  left:15px;
  font-size: 36px;
  color:#F00 !important; }
 /* margin-left:20px;*/
}


</style>

	
</head>

<body id="esbody">


<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>
<div class="header row" >
	<a href="#"><img class="imagen" src="images/logo_biblio.png"></a>
</div>

<div id="navbar"><a title="Inicio" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php"><i class="fas fa-home"></i> Biblioteca</a><a title="Boletines Diarios" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Boletines Diarios</a></div>
<!--<div id="menuD" class="fixed"></div>-->

<div id="content" class="content">			  
	<ul class="breadcrumb">
		<!--<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 -->
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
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
	
	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>	
	

<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">

///window.onload = function(){verTodo("")};
window.onload = function(){sonEditoriales("listaRev")}; 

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
