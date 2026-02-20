<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
require '../funciones/pie.php';
//$_SESSION['id_pagina'] = 7;
setcookie('Bib[id_pagina]',7,0,'/bib/');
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
    <link href="css/deudores.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/deudores.js"></script>
	<title>VENCIDOS</title>
	
<style>

#esListado{margin-top:30px; }

table {
  border-collapse: collapse;
  width: 100%;
  border: 1px solid #ddd;
  font-size:14px;
}

table.encabeza {
  background-color: #f1f1f1;
}

tr {
  border-bottom: 1px solid #ddd;
}

th, td {
  /*text-align: left;*/
  padding: 12px 5px;
  vertical-align: text-top;
}



.rojo {color:#F00; }

.notification {
 /* background-color: #555;
  color: white;
  text-decoration: none;
  padding: 15px 26px;
   border-radius: 2px;
  */
  position: relative;
  display: inline-block;
 
}

.notification:hover {
  background: red;
}

.notification .badge {
  position: absolute;
  top: -10px;
  right: -10px;
  padding: 5px 10px;
  border-radius: 50%;
  background-color: red;
  color: white;
}/*
.recuadro{padding:20px 30px; border:1px solid #CCC; margin:20px 0px; }

.cantidad{padding:20px 30px; border:1px solid #D5DEE8; margin:10px 0 0 0; }

.lista{max-height:300px; overflow:auto; border:1px solid #D5DEE8; border-top-width:0; }

.lista a{display:block; padding:7px 10px 7px 20px; cursor:pointer; color:#34495E; border-left:5px solid transparent; }

.lista a:hover{background-color:#F0F3F7; border-left:5px solid #D5DEE8; }



.usuario{border:0px solid #CCC; margin:20px 0px 0px 0px; background-color:#f8f6ed; padding-bottom:15px; }
.usuario h4{display:block; padding:5px 30px; background-color:#2980b9; color:#FFF; border-radius: 1px;}

.usuario ul.data{margin:20px 10px 20px 30px; }

.usuario ul.data li{list-style:none; padding:2px 5px 2px 0; }

.usuario ul.data ul li{padding: 1px 5px 1px 30px;}

.unidad{margin:0px; padding:0px 0px; }

.linea{
	background-color: #FFFFFF;
	padding: 5px 15px 5px 30px;
	border-bottom: 1px solid #CAD8E9;
	text-align: justify;
}

.mas{
	color: #2980b9;
	font-weight:bold;
	text-transform:uppercase; 
}

.titulo{font-weight:bold; }

.unidad .linea .eti{padding-right:10px; }

.rojo{color:#F00; }

.botones{
	background-color: #FFFFFF;
	padding: 5px 15px 5px 30px;
	border-bottom: 3px solid #CAD8E9;
	text-align: right;
	margin-bottom:1px;
}

.btn {
  background-color: DodgerBlue;
  border: none;
  color: white;
  padding: 5px 10px;
  font-size: 16px;
  cursor: pointer;
}

.btn:hover {
  background-color: RoyalBlue;
}
*/

</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Subir"><i class="fas fa-caret-square-up"></i></button>

<div class="header row" ><a href="#"><img class="imagen" src="../consulta/images/logo_biblio.png"></a></div>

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
		<li>Préstamos vencidos</li>
	</ul>
    
    <div id="losDatos" class="recuadro">
    	<div class="row">	
            <div class="c29"><input id="apellido" type="text"  placeholder="Apellido"></div>
            <div class="c05 izq"><button class="borra" onClick='borrar("apellido")'><i class="fas fa-window-close"></i></button></div> 
            <div class="c28"><input id="inventario" type="text"  placeholder="Inventario"></div>
            <div class="c05 izq"><button class="borra" onClick='borrar("inventario")'><i class="fas fa-window-close"></i></button></div> 
            <div class="c28"><input type="text" id="fecha"></div>
            <div class="c05 izq"><button id="lanzador" class="borra"><i class="fas fa-calendar-alt"></i></button></div>
        </div> <!--row-->	
	</div><!--losDatos-->
    
    <div id="esListado">
    	<table class="encabeza">
        	<tr>
            	<td width="7%" class="cen"><a href="#"><i class="fas fa-caret-square-up"></i></a> Inv. <a href="#"><i class="fas fa-caret-square-down"></i></a></td>
            	<td width="33%"><a href="#"><i class="fas fa-caret-square-up"></i></a> Título <a href="#"><i class="fas fa-caret-square-down"></i></a></td>
                <td width="20%"><a href="#"><i class="fas fa-caret-square-up"></i></a> Usuario <a href="#"><i class="fas fa-caret-square-down"></i></a></td>
                <td width="10%" class="cen"><a href="#"><i class="fas fa-caret-square-up"></i></a> Prestado <a href="#"><i class="fas fa-caret-square-down"></i></a></td>
                <td width="10%" class="cen"><a href="#"><i class="fas fa-caret-square-up"></i></a> Vence <a href="#"><i class="fas fa-caret-square-down"></i></a></td>
                <td width="10%" class="cen"><a href="#"><i class="fas fa-caret-square-up"></i></a> Reclamo <a href="#"><i class="fas fa-caret-square-down"></i></a></td>
                <td width="10%"><a href="#"><i class="fas fa-caret-square-up"></i></a> Enviar mail <a href="#"><i class="fas fa-caret-square-down"></i></a></td>            
        	</tr>
        </table>        
        <table id="esTabla"></table>
    
    </div>
    
    
    
    
    <div id="esRespuesta"></div>


	<div id="pie"> <?php echo $pie; ?> </div>			
	<a id="abajo" name="abajo"></a> 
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
	buscaV('','','',"fecha","DESC","listado"); 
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
