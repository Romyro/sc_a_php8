<?php
header ('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
<title>Bolet&iacute;n</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/boletin.js"></script>

<link href="../../minionpro/fuentes.css" rel="stylesheet">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/formulario.css" type="text/css" media="all">
<!--<link rel="stylesheet" href="css/grids.css" type="text/css" media="all">-->
<link rel="stylesheet" href="css/menuh.css" type="text/css" media="all">
<link rel="stylesheet" href="css/menuv.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">
<style>



</style>
</head>
<body>
<div id="contenedor"></div><!--contenedor-->

<button onclick="topFunction()" id="bTop" title="Go to top"><i class="up"></i></button>
  
<div id="top" class="row">
	<div class="c80"><img src="images/logo_biblio.png"></div>
	<div class="c20"></div>
</div><!--top-->	


<div class="menuh">
	<a href='#' onClick='hacer("a")'>Inicio</a>
	<a href='#' onClick='hacer("e")'>Jurisprudencia</a> 
	<a href="#">M&aacute;s</a>
	<a href="#">M&aacute;s</a>
</div>
  
  
<div class="row">

	<div id="side">  
		<div id="vmenu" class="vmenu">
			<a href="#">BIBLIOTECAS</a>
			<a href="#">SERVICIOS</a>
			<a href="#">ENLACES</a>
			<a href="#">DOCTRINA</a>
			<a href="#">BOLETINES</a>
		</div>
	</div><!--id="side"-->
  
	<div id="main">
		<div id="esBoletin">
			<h2 class="esDia" id="esFecha"></h2></div>
			<div id="esListado"></div>		
		
		</div><!--esBoletin-->	
	</div><!--id="main"-->
  
</div><!--class="row"-->

 <div class="footer"><h2>Footer</h2></div>



<script language="javascript" type="text/javascript">

window.onload = function(){inicio();};


// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function(){scrollFunction()};




function scrollFunction(){
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){$('bTop').style.display = "block"; }
	else{$('bTop').style.display = "none"; }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0; document.documentElement.scrollTop = 0;
}



if(window.addEventListener){
	//window.addEventListener("load", losAa); //los años para el select
	//window.addEventListener("load", limpiar); 
	window.addEventListener("load", inicio); 
}else if(window.attachEvent){
	//window.attachEvent("onclick", losAa); 
	//window.attachEvent("onclick", limpiar); 
	window.attachEvent("onclick", inicio); 
}

function inicio(){
	var hoy = esHoy(); //ajax
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;
	buscaBol("",hoy,"visibles"); //boletin.js
	
}



/*

function borra(o){
	var t = $(o).type; //alert(t);	
	if(t=="select-one"){$(o).value = "0"; }
	if(t=="text" || t=="textarea"){$(o).value = ""; }
	if(o=="numero"){$('subnum').value = "0"; }
	if(o!="fecha"){$(o).focus();}
}


function limpiar(){
	var T = document.getElementsByTagName("INPUT");
	for (i = 0; i < T.length; i++) {if (T[i].type == "text"){T[i].value = "";}}
	var S = document.getElementsByTagName("SELECT");
	for (i = 0; i <S.length; i++) {if (S[i].type == "select-one"){S[i].value = "0";}}
	var Ta = document.getElementsByTagName("TEXTAREA");
	for (i = 0; i < Ta.length; i++) {if (Ta[i].type == "textarea"){Ta[i].value = "";}} 
	borraHijos($('Respuesta'));
	return;
}


*/
</script>

</body>
</html>
