<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="css/base.css" rel="stylesheet">
	<link href="css/estilos.css" rel="stylesheet">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/anexo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/prueba.js"></script>
	<title>PRUEBA</title>
	
	
	
<style>
</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>	
<div class="header row" >
	<a href="#"><img class="imagen" src="images/logo_biblio.png"></a>
</div>

<div id="navbar">  
      <a href="#" title="Home"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>
      <a href="#" title="Boletines">Boletines</a>
      <a href="#" title="Doctrina">Doctrina</a>
      <a href="#" title="Servicios">Servicios</a>
      <a href="#" title="Más">Más</a>		  	  
</div>
<div id="menuD" class="fixed"></div>
<div id="content" class="content">			  
	<ul class="breadcrumb">
		<li><a href="#">Inicio</a></li>	 
		<li><a href="#">Biblioteca</a></li>
		<li><a href="#">Doctrina</a></li>
		<li>Laboral</a>
	</ul>
	
	<div id="sonDatos" class="container">
		<div class="row">
			<div class="c15 der"></div>
			<div class="c80"></div>
			<div class="c05 izq"></div>
		</div>
		
		
		<div class="row">
			<div class="c15 der"><label for="sTipo">Tipo </label></div>
			<div class="c80">
				<select id="sTipo">
					<option value="all">Todo: Leyes, Libros y Revistas </option>
					<option value="ley">Leyes</option>
					<option value="libro">Libros</option>				
					<option value="revista">Revistas</option>
				</select>
			</div>
			<div class="c05 izq"></div>
		</div>
		
		<div class="row">
			<div class="c15 der"><label for="sBusqueda">Buscar </label>
			</div>
			<div class="c80">
				<select onchange="cbiaBusqueda()" id="sBusqueda">
					<option value="todo">Autor, Título, Tema</option>
					<option value="autor">Autor</option>
					<option value="titulo">Título</option>
					<option value="tema">Tema</option>		
					<option value="inventario">Inventario</option>
					<!--<option value="ubicacion">Ubicación</option>-->
				</select>
			</div>
			<div class="c05 izq"></div>
		</div>
		
		<div class="row">
			<div class="c15 der"><label for="sEditorial">Editorial </label></div>
			<div class="c80" id="sonEditoriales"><select id="sEditorial"></select></div>
			<div class="c05 izq"></div>
		</div>
		
		<div class="row">
			<div class="c15 der"><label for="dato">Dato </label></div>
			<div class="c80"><input type="text" id="dato"></div>
			<div class="c05 izq"></div>		
		</div>
		
		<div class="row">
			<div class="c15 der"></div>
			<div class="c80 cen">
				<input type="button" onclick="validarB()" class="boton" value="Buscar" id="botBus">	  
				<input type="button" onclick="limpiarBus()" class="boton" value="Limpiar" id="botLimp">
			</div>
			<div class="c05 izq"></div>
		</div>	
	</div><!--sonDatos-->
	
	<div id="esRespuesta"></div><!--esRespuesta-->

<a id="abajo"></a>
</div><!--content-->

<script>

window.onload = function(){
	$('dato').onkeypress = elige; 
	$('dato').onkeyup = ejecuta; 
}

if(window.addEventListener){
	window.addEventListener("load", verEditoriales); 
	window.addEventListener("load", crearMenuD); 
}else if(window.attachEvent){
	window.attachEvent("onload", verEditoriales); 
	window.attachEvent("onload", crearMenuD); 
}


function crearMenuD(){
var d = '<a href="#arriba"><img vspace="1" border="0" src="images/subir.gif"></a><br>';
	d+='<a href="#abajo"><img vspace="1" border="0" src="images/bajar.gif"></a><br>';
	$('menuD').innerHTML = d;
	return;
}

window.onscroll = function() {menufijo()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function menufijo() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
  }
}

function elige(event){	
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);   //return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); //return;
	var tipo = $('sBusqueda').value;
	if(tipo == "inventario"){
		var patron = /^[0-9]+$/;	
		if(tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
	}
	
	if(tipo == "autor"){
		var patron = /^[0-9A-Za-záÁéÉíÍóÓúÚñÑ]+$/;	
		if(tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13 || tecla==32 || tecla==46){return true; }	
	}
	
	
	return patron.test(te);		
}

function ejecuta(event){	
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);   //return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); //return;
	var tipo = $('sBusqueda').value;
	var dato = $('dato').value;
	if(tipo == "inventario"){
		if(tecla==13){
			if(dato>1){validarB(); }
		}	
	}
	
	if(tipo == "autor"){
		if(tecla==13){
			if(dato.length > 3 ){validarB(); }
		}
	}
	
	
	return patron.test(te);		
}

</script>


<script language="javascript" type="text/javascript">
	var sb = '<? echo $_GET[sbusqueda]; ?>';
	var d = '<? echo $_GET[dato]; ?>';	
	if(sb!="" && d!=""){
		$('sBusqueda').value = sb;
		$('dato').value = d;
		validarB();
	}
</script>

</body>
</html>
