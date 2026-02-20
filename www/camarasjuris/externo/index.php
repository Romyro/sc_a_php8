<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="../../fuentes/awesome/css/all.min.css" rel="stylesheet">
	
<link href="css/base.css" rel="stylesheet"> 
<link href="css/inicio.css" rel="stylesheet"> 
<link href="css/tesauro.css" rel="stylesheet">

<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/buscar.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>
<script type="text/javascript" src="funciones/elegidos.js"></script>

<style></style>

<title>Jurisprudencia de Cámaras</title>
</head>

<body id="esbody">

<div id="contenedor">
	<a  id="arriba"></a>
	<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>
	
	<div class="header row" ><a href="#"><img class="imagen" src="../../sij/doctrina/images/logo_biblio.png"></a></div>

    <div id="navbar">
        <a href="http://wwwjuri.jus.mendoza.gov.ar/camarasjuris/externo/index.php" title="Consulta" class="active">Jurisprudencia</a>
        <a href='http://wwwjuri.jus.mendoza.gov.ar/cam_juris_help/ayuda/ayuda.php' target="_blank">Ayuda</a>
    </div><!-- id="navbar"-->

	<div id="content" class="content">			  
    
        <ul class="breadcrumb">
            <li><a href="#">Jurisprudencia</a></li>
            <li>Cámaras</li>
        </ul>    
    
    	<div id="sonDatos" class="sonDatos">
            
            <div class="row">
                <div class="c15 der"><span class="eti">Libre</span></div>
                <div class="c70"><input type="text" id="libre"></div>
                <div class="c10"><button class="x" onclick="borra('libre')"><i class="fas fa-window-close"></i></button></div>
            </div>
    	
            <div class="row">
                <div class="c15 der"><span class="eti">Tesauro</span></div>
                <div class="c70 cen"><input type="text" id="tes"></div>
                <div class="c10"><button class="x" onclick="borra('tes')"><i class="fas fa-window-close"></i></button></div>
            </div>           
        
            <div class="row">
                <div class="c15"></div>
                <div id="elTe" class="c85 izq"></div>        
            </div>
        
            <div class="row">
                <div class="c15 der"><span class="eti">Tribunal</span></div>
                <div class="c70">            	
                    <select id="tribunal" name="select">
                     <!--
                      <option value="0"> </option>
                      <option value="1CC1">1&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
                      <option value="1CC2">2&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
                      <option value="1CC3">3&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
                      <option value="1CC4">4&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
                      <option value="1CC5">5&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
                    -->
                      <option value="1CF1" selected="">C&aacute;mara de Apelaciones de Familia - 1&deg; Circunscripci&oacute;n Judicial</option> 
                      <!--<option value="2CC1">1&deg; C&aacute;mara en lo Civil - 2&deg; Circunscripci&oacute;n Judicial</option> 
                      <option value="2CC2">2&deg; C&aacute;mara en lo Civil - 2&deg; Circunscripci&oacute;n Judicial</option>-->
                    </select>
                </div>
                <div class="c10"><button class="x" onclick="borra('tribunal')"><i class="fas fa-window-close"></i></button></div>
            </div>      
        
            <div id="botoneraD" class="row">            
                <div class="c15 der"><span class="eti">Mostrar</span></div>
                <div class="c05"><select id="mostrar" class="schico"><option value="1">1</option><option value="5">5</option><option value="10" selected="selected">10</option></select></div>
                <div class="c70 cen">			
                        <input id="bBuscaJ" value="Buscar" class="boton" type="button" onClick="armaSqlJ()">
                        <input id="bLimpiaJ" value="Limpiar" class="boton" onclick="limpiar()" type="button">
                </div>
                <div class="c10">&nbsp;</div>                
            </div> <!--id="botoneraD"-->
        
    	</div><!-- id ="sonDatos" class="sonDatos"-->
    
    	<div id="esRespuesta">				
            <div class="navega" id="navega1" style="display:block ">
				<div class="row">
					<div class="c80"><div id="botNav1"></div></div>
					<div class="c20"><div id="botNeo1"></div></div>
				</div>
				<div id="info1"></div>
			</div><!-- class="navega"-->	
			
			<div id="sonFichas"></div>	
            		
			<div class="navega" id="navega2" style="display: block;">
				<div class="row">
					<div class="c80"><div id="botNav2"></div></div>
					<div class="c20"><div id="botNeo2"></div></div>
				</div>
				<div id="info2"></div>
			</div><!-- class="navega"-->			
		</div><!--esRespuesta-->        
        
		<div id="sTe" style="top:100px; left:55%; " ></div>
    
        <div id="sonElegidos">
        	<div class="row">
                <a onclick="elegidos(); return false" href="index.php">Ver</a>
                <a>|</a>
                <a onclick="limpEle(); return false" href="index.php">Limpiar</a>
            </div>
            <div id="elige" class="row"></div>	  
        </div><!--sonElegidos-->
		
        <div id="espacioblanco">
        	<button id="bEspere" class="buttonload"><i class="fa fa-spinner fa-spin"></i>Buscando</button>
        </div>
        
        <div id="pie">
        	<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
        </div>	
		
		<a id="abajo"></a>  
	</div><!--id="content" class="content"-->
</div> <!--id="contenedor"-->



<div id="imprimir" style="display:none; ">
	<div id="finimprime"><label>Cerrar&nbsp;&nbsp;</label><a href="#" onClick="finPrint()">|X|</a></div>
	<div id="pantalla"></div>
</div>



	<h2 id="titulo"></h2>
	<div id="esSql" style="display:none; "></div>
	<div id="encontrados" style="display:none; "></div>
	

<script language="javascript" type="text/javascript">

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

</script>


<script language="javascript" type="text/javascript">

window.onload = function(){	
	$('libre').focus();	
}	

// ***************************************************************************************************************
// EVENTOS
// ***************************************************************************************************************
if($('libre').addEventListener){                    // For all major browsers, except IE 8 and earlier
	$('libre').addEventListener("keyup", saltar);
}else if($('libre').attachEvent){                  // For IE 8 and earlier versions
	$('libre').attachEvent("onkeyup", saltar);
} 


if($('tes').addEventListener){	
	$('tes').addEventListener("keyup",validar);
}else if($('tes').attachEvent){	
	$('tes').attachEvent("onkeyup",validar);	
}

function saltar(event){
	var char = event.which || event.keyCode;  // Use either which or keyCode, depending on browser support
	var tecla = event.key
	//var origen = event.target.id
	if(char == 13){armaSqlJ(); }
}


// ***************************************************************************************************************
// BASICAS
// ***************************************************************************************************************

function borra(id){
	document.getElementById(id).value = "";	
	document.getElementById(id).focus();
	return;	
}


function limpiar(){
	$('esSql').innerHTML = "";
	$('encontrados').innerHTML = "";
	$('libre').value = "";
	$('tes').value = "";
	borraHijos($('elTe'));
	$('libre').focus();	
}

</script>


</body>
</html>
