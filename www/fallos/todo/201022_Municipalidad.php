<?php
header ('Content-type: text/html; charset=utf-8');
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	<link rel="stylesheet" type="text/css" href="../../fuentes/awesome/css/all.css">
  
	<!--<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="base/css/base.css">
	<link rel="stylesheet" type="text/css" href="base/css/ini.css">
  
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
	<script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>-->
	
  <title>Municipalidad</title>	

<style>

*{
	margin:0; 
	padding:0; 
	box-sizing:border-box; 
	font-family: 'Font Awesome 5 Free', Arial, Helvetica, sans-serif; 
	line-height:1.5; 
}



body{
	width:100%; 
	margin:0 auto; 
	border-top:5px solid #5480B9; 
	border-bottom:5px solid #5480B9; 
	background-color:#FFFFFF;
	/* padding-left:3%; padding-right:3%; padding-bottom:20px; */
}

::before, ::after {box-sizing:inherit;}

.header{padding:5px 0; }

#navbar{
 overflow: hidden;
 background-color: #34495e;
 font-family: Arial, Helvetica, sans-serif;
 margin-bottom:20px;  
}

#navbar a{
 float: left;
 font-size:15px;
 color: white;
 text-align: center;
 padding: 10px 16px;
 text-decoration: none;
}

#navbar a.icon {
 display: none;
}

#imgSalir{
	height: auto;
	vertical-align: middle;
	border: 0;
	max-width: 22px;
	max-height: 22px;
}



#navbar a:hover {
 background-color: #2D3E50;
}

#navbar a.active{background-color:#118ade; }



.row::after {
  content: "";
  display: table;
  clear: both;
}

.izq{text-align:left; }
.cen{text-align:center; }
.der{text-align:right; }

/* BOTON IR ARRIBA 

#irArriba{display: none; position: fixed; bottom: 20px; right:5px; z-index: 99; font-size:24px; border: none; outline: none; color:#2980B9; cursor:pointer; 
line-height:normal; margin:0; padding:0; background-color:transparent; }

#irArriba:hover{color:#555; }
*/


#pie {
  border-top:1px solid #E1E1E1;
  text-align: right;
  padding: 10px 15px 5px 15px;
  font-size: 12px;
  line-height: normal !important;
}

#pie p{line-height: normal !important; color: #939eb4; }

b{font-weight:bold; line-height:inherit; font-size:inherit; color:inherit; }

.submenu {
  overflow: hidden;
  background-color: #f1f1f1;
  border-radius: 3px;
  border:1px solid #f0f0f0;
}

.submenu a {
  float: left;
  display: block;
 
  text-align: center;
  padding: 5px 10px;
  text-decoration: none;
  font-size: 14px;
  color: #2980b9;
  
}

.submenu a:hover {
  
  color: #01447e;
  text-decoration: underline;
}

.submenu a.active {
 
}



/* Page content */
.content {
  padding: 16px;
  width:96%; margin:0 auto;
}

/* The sticky class is added to the header with JS when it reaches its scroll position */
.sticky {
  position: fixed;
  top: 0;
 
  width:96% !important;
  margin:0 2% !important; 
}

/* Add some top padding to the page content to prevent sudden quick movement (as the header gets a new position at the top of the page (position:fixed and top:0) */
.sticky + .content {
  padding-top: 102px;
}


#fijo{width:96%; margin:0 2%; background-color:#FFF; border-bottom:1px solid #F1F1F1; }

#caratula{ }


#ifrm{display:block; width:100%; border:none; }


</style>

</head>


<body id="esbody">


<a id="arriba"></a><!--
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		
-->
<div class="header row" ><img class="imagen" src="../images/logo_biblio.png" ></div>



<div id="navbar" class="navbar">      
    <a href="#r130918">13/09/2018 - 21 Juzgado Civil</a>
    <!-- http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=4731950214 -->
    <a href="#rfecha02">fecha02 - 2&deg; C&aacute;mara Civil</a>
    <!-- http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=5728789806 -->
    <a href="#rfecha01">fecha01 - Suprema Corte Sala Primera</a>
    <!-- http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6731792796 -->
    <a href="http://www.jus.mendoza.gov.ar/inicio" title="Inicio Poder Judicial"><img id="imgSalir" src="../images/layout_icon.png">Poder Judicial</a>   
</div><!--navbar-->

    
<div id="fijo">

    <div id="submenu" class="submenu">
        <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7869851579" id="SC" target="ifrm" onClick="setIframeSrc('ifrm', this.href, this.id); return false">22/10/2020 - Suprema Corte Sala Segunda</a>
        <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7293196001" id="CC" target="ifrm" onClick="setIframeSrc('ifrm', this.href, this.id); return false">29/10/2019 - 4º Cámara Civil</a>
        <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6339521654" id="JCs" target="ifrm" onClick="setIframeSrc('ifrm', this.href, this.id); return false">13/09/2018 - 1º Trib. Gestión Judicial Asociada </a>
    </div><!--submenu-->   
        
    <div id="caratula"></div>

</div><!--fijo-->


<div id="content" class="content">		
    
    	<iframe id="ifrm" src="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7869851579">Your browser does not support iframes.</iframe>
    <div id="difrm"></div><!--cuerpo-->
                
                
                
                
    
        
    
    
    

	
  <!--
    <div id="pie" class="row">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: </p><a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>
	</div>
    -->
</div><!--content-->


<script>



function $(element) {
	var element = document.getElementById(element);
 	return element;
}



window.onscroll = function(){menufijo(); };

var fijo = document.getElementById("fijo");
var sticky = fijo.offsetTop;


// Botón ir arriba
//var mybutton = document.getElementById("irArriba");


function menufijo(){
	if(window.pageYOffset > sticky){fijo.classList.add("sticky"); }
	else{fijo.classList.remove("sticky"); }
	
	//BOTON IR ARRIBA
	//if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
   // else{mybutton.style.display = "none"; }
}



function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


function setIframeSrc(id, url, origen) {
    document.getElementById(id).src = url;
	
	var A = $('submenu').getElementsByTagName("A");
	for(var i=0; i < A.length; i++){
		if(A[i].className){A[i].classList.remove(A[i].className); }
	}//for
	$(origen).classList.add("active");
	
	/*
	alert(origen);
	if(origen=='SC'){		$('caratula').innerHTML = 'LOPEZ ENRIQUE ARMANDO EN J&deg; 250305 / 13-00861350-2 (010302-52099 )LOPEZ ENRIQUE ARMANDO C/ DOMINGUEZ CORIA JORGE RUBEN Y OT. P/ D. Y P. (ACCIDENTE DE TR&Aacute;NSITO) P/ REC.EXT. PROVINCIAL';
		document.getElementsByTagName("TITLE")[0].text = 'LOPEZ'
	
		
	}
	*/	
}


/**********************************
  Free code from dyn-web.com 
***********************************/

function dw_getWindowDims() {
    var doc = document, w = window;
    var docEl = (doc.compatMode && doc.compatMode === 'CSS1Compat')? doc.documentElement: doc.body;
    
    var width = docEl.clientWidth;
    var height = docEl.clientHeight;
    
    // mobile zoomed in?
    if ( w.innerWidth && width > w.innerWidth ) {
        width = w.innerWidth;
        height = w.innerHeight;
    }
    
    return {width: width, height: height};
}

// arguments: iframe id, height  (e.g., .5 for height="50%")
function setIframeHeight(id, h) {
    var ifrm = document.getElementById(id);
    if (ifrm) {
        var winHt = dw_getWindowDims().height;
        ifrm.style.height = Math.round( h * winHt ) + "px";
       // ifrm.style.marginTop = Math.round( ( winHt - parseInt(ifrm.style.height) )/2 ) + "px";
    }
		
}

// for sizing and positioning the iframe in the window
// pass iframe id and height (e.g., .5 for height="50%")
window.onload = function() { setIframeHeight('ifrm', .8); }
window.onresize = function() { setIframeHeight('ifrm', .8); }

</script>
</body>
</html>
