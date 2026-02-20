<?php
error_reporting(E_ALL);
//session_start();
header('Content-Type: text/html; charset=UTF-8');
require 'funciones/pie.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    
    <script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>


<title>INICIO</title>
<style>
* {box-sizing: border-box; margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:100%; }

body{    
	width: 100%;
    margin: 0 auto;
    padding-bottom: 1px;
    border-top: 5px solid #5480B9;
    border-bottom: 5px solid #5480B9;
    background-color: #FFFFFF;
}

img{border:none; }

.header{padding:5px 0px; }



#navbar {
  overflow: hidden;
  background-color: #34495E ;
}

#navbar a {
  float: left;
  display: block;
  color: #F2F2F2;
  text-align: center;
  padding: 10px 16px;
  text-decoration: none;
}

#navbar a:hover {
  background-color: #2D3E50;
}

#navbar a.active {
  background-color: #1189DD;
}

#navbar a i{margin-right:10px; }

.content {
  padding: 16px 10px;
}

.sticky {
  position: fixed;
  top: 0;
  width: 100%;
}

.sticky + .content {
  padding-top: 60px;
}




/* Create three unequal columns that floats next to each other */
.columna{
  float: left;
  padding: 10px;
}

/* Left and right column */
.columna.lado {
  width: 20%;
}

/* Middle column */
.columna.medio {
  width: 60%;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}


.vmenu {
    width: 98%;
    margin: 0 auto;
}

.vmenu a {
    background-color: #34495E;
    color: #F0F3F7;
    display: block;
    padding: 10px 2px 10px 30px;
    text-decoration: none;
    margin: 1px 0;
	font-size:14px;
}


#main {
    margin:  0;
    padding: 20px;
    border: 1px solid #ddd;
}

/* Responsive layout - makes the three columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
  .columna.lado, .columna.medio {
    width: 100%;
  }
}




/** PIE **/

#pie{
	border-top: 5px solid #F2F3F4;
	background-color:#F2F3F4; background-color:#F8F9FA;
	margin:80px 0 1px 0px;  
	padding:35px 15px 15px 35px; 
	line-height:normal; 
	font-size:87.5% /* 14px;  */
}

#pie .borde_der{border-right:1px dotted #999; }

#pie ul{
	list-style-position: inside; 
	list-style-type:none; 
	color:#152844; 
}


#pie ul li{padding:5px 5px 5px 5px;  }
#pie ul li i{color: #5b7dbe; font-size:16px !important; margin-right:10px; }
#pie #mapa{margin:10px 0; display:block; }
#pie #mapa iframe{width:100%; height:300px; border:0;}



#pie #mapa button{
	float:right;
	background-image:url(images/clear.png);
	background-color: #fff;
	background-position: -72px 0;
	opacity: .8;
	background-size: 96px 24px;
	height: 24px;
	width: 24px;
	cursor: pointer;
	border:0;
}


#pie #mapa button:hover {
	background-position: -24px 0;
    opacity: 1;
}

#pie a{color:#152844; text-decoration:none; }
#pie a:hover{color: #294F86; text-decoration:underline; }


</style>
</head>

<body id="esbody">

<div class="header">
<img src="images/logo_biblio.png" width="432" height="87" alt="Biblioteca"> 
</div>


<div id="navbar">	  
  <a href="#" title="Biblioteca" class="active"><i class="fas fa-home"></i>Inicio</a>
  <!--<a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" title="Biblioteca Martín Zapata">Biblioteca</a>-->
  <a href="http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina">Doctrina</a>
  <a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Juriprudencia">Jurisprudencia</a>
  <a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>		  	  
</div>



<div id="content" class="content">

	<div class="row">
    
      <div class="columna lado">
        <div id="vmenu" class="vmenu">
              <a href="#">BIBLIOTECAS</a>
              <a href="#">BOLETINES</a>
              <a href="#">SERVICIOS</a>
              <a href="#">ENLACES</a>
              
              <a href="#">DESTACADOS DE MENDOZA</a>
        </div>
      </div>
      
      <div class="columna medio">
      	<div id="main">        
          <h2>Main Content</h2>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sit amet pretium urna. Vivamus venenatis velit nec neque ultricies, eget elementum magna tristique. Quisque vehicula, risus eget aliquam placerat, purus leo tincidunt eros, eget luctus quam orci in velit. Praesent scelerisque tortor sed accumsan convallis.</p>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sit amet pretium urna. Vivamus venenatis velit nec neque ultricies, eget elementum magna tristique. Quisque vehicula, risus eget aliquam placerat, purus leo tincidunt eros, eget luctus quam orci in velit. Praesent scelerisque tortor sed accumsan convallis.</p>
          
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sit amet pretium urna. Vivamus venenatis velit nec neque ultricies, eget elementum magna tristique. Quisque vehicula, risus eget aliquam placerat, purus leo tincidunt eros, eget luctus quam orci in velit. Praesent scelerisque tortor sed accumsan convallis.</p>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sit amet pretium urna. Vivamus venenatis velit nec neque ultricies, eget elementum magna tristique. Quisque vehicula, risus eget aliquam placerat, purus leo tincidunt eros, eget luctus quam orci in velit. Praesent scelerisque tortor sed accumsan convallis.</p>
        </div> <!--id="main"-->
      </div>
      
      <div class="columna lado">
        <h2>Side</h2>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit..</p>
      </div>
    </div>
      
    
    
    
  <div id="pie"> <?php echo $pie; ?> </div>

</div><!--id="content" -->
<script>
window.onscroll = function() {myFunction()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function myFunction() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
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

</body>
</html>