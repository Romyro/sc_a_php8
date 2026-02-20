<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="css/base.css" rel="stylesheet">
	<link href="css/consulta.css" rel="stylesheet">
	<link href="css/modal.css" rel="stylesheet">
 	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/consultar.js"></script>

	<title>NEO DOCTRINA</title>
	
<style>

.resaltado{background-color:#E1F2F1; }
.collapsible, .active{
 /* background-color: #777;
  color: white;
  cursor: pointer;
  padding: 18px;
  width: 100%;*/
  background-color:#FFF;
  border: none;
  text-align: left;
  outline: none;  
  color:#B82937; font-size:16px; cursor:pointer;
}



 .collapsible:hover {
  color:#B85F29; 
}

.collapsible:after {
  content: '\002B';
  color: white;
  font-weight: bold;
  float: right;
  margin-left: 5px;
}

.active:after {
  content: "\2212";
}

.estado {
  padding: 0 18px;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.2s ease-out;
  background-color: #f1f1f1;
}
/*
.lotiene{color:#FF0000; font-weight:normal; }
.unte{margin:0px 0; }
.resaltado{background-color:#E1F2F1; }
.trabajo{margin:0; }

b{font-weight:bold; color:inherit; font-size:inherit; }

#esRespuesta .unte .der{
padding: 5px 15px;
    border-bottom: 1px solid #CAD8E9;
	
}*/

.dato, .datot {
    background-color: #FFFFFF;
    padding: 5px 15px;
    border-bottom: 1px solid #CAD8E9;
	text-align:justify; 
}


.datot{padding:5px 25px 5px 30px !important }
.titulo{font-size:15px; font-weight:bold; }

.nume{padding:1px 15px; background-color:#E8EFF6; color:#000; font-size:12px !important; }



.tema .ti{/*padding-top:12px !important; /*padding-bottom:10px !important; */}

.indice{!important; font-size:15px !important; font-weight:bold !important; }

.msg {
    background-color: #FFFFFF;
    padding: 5px 15px;
    text-align:left;
	font-weight:normal;
}

.red{
	color:#B82937 !important;
}
/*
.lotiene{color:#B82937; font-size:14px; text-decoration:none; cursor:pointer; }
.lotiene:hover{color:#B85F29; }
a.masC{font-size:16px; padding: 4px 6px;
border:1px solid #ccc;
border-radius: 4px;
cursor: pointer;
text-decoration:none !important;
color:#FF0000;
font-weight:bold;
}

a.masC:hover{background-color:#F4F4F4; }


*/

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
		<li>Doctrina</li>
	</ul>
	
	
	<div class="containerF">
		<div class="row">
			<div class="c15 der"><label for="sBusqueda">Buscar por </label></div>
			<div class="c80">
				<select name="sBusqueda" id="sBusqueda">
					<option value="todo">Título / Tema y Autor</option>
					<!--<option value="bibli">Autor, Título, Tema - Biblioteca</option>
					<option value="sala">Autor, Título, Tema - Sala de Lectura</option>-->
					<option value="autor">Autor</option>
					<option value="titulo">Título / Tema</option>					
					<option value="inventario">Inventario</option>
					<option value="ubicacion">Ubicación</option>
				</select></div>
			<div class="c05"> </div>	
		</div>	
		<div class="row">
			<div class="c15 der"><label for="sUbica">Formato </label></div>
			<div class="c80">
				<select name="sUbica" id="sUbica">
					<option value="todo">Libros y Revistas</option>
					<option value="libros">Libros</option>
					<option value="revistas">Revistas</option>
				</select></div>
			<div class="c05"> </div>	
		</div>	
		<div class="row">
			<div class="c15 der"><label for="sForma"></label></div>
			<div class="c80" ><select id="sForma"><option value="no">Que contenga...</option><option value="igual">Que contenga exactamente...</option></select> </div>
			<div class="c05"> </div>	
		</div>
		<div id="uno" class="row">
			<div class="c15 der"><label for="dato">Dato a buscar</label></div>
			<div class="c80"><input type="text" id="dato"></div>
			<div class="c05"> </div>	
		</div>	
		
        <div id="dos" class="row">
			<div class="c15 der"><label for="ape">Dato a buscar</label></div>
			<div class="c40"><input type="text" id="tit" placeholder="Título"></div>
			<div class="c40"><input type="text" id="ape" placeholder="Apellido"></div>
			<div class="c05"> </div>	
		</div>	
        
        
        
		<div class="row">
			<div class="c15 der"><label for="sA">Desde </label></div>
			<div class="c80">
				<select id="sA">
					<option value="0" selected="">Todos</option>
				</select></div>
			<div class="c05"> </div>	
		</div>
		
    <!--    <div class="row">
			<div class="c15 der"> </div>
			<div class="c80" > 
            	<div class="row">
                	<div class="c95">&nbsp;</div>
                    <div class="c05 cen">Cant</div>
                </div>
            </div>
			<div class="c05"> </div>	
		</div>
        -->

		<div class="row">
			<div class="c15 der"><label for="listaBus">Sus búsquedas </label></div>
			<div class="c80" id="listaBus"></div>
			<div class="c05"> </div>	
		</div>
		<div class="row">
			<div class="c15 der"> </div>
			<div class="c80" > </div>
			<div class="c05"> </div>	
		</div>
		<div class="row">
			<div class="c15 der"></div>
			<div class="c80">            
				<input type="button" id="botBus" value="Buscar" class="boton" >
				<input type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()" ></div>
			<div class="c05"> </div>	
		</div>
	</div><!--class="containerF"-->
	<div id="esRespuesta"></div>
	
	
	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>	
		
	<!-- The Modal -->
	<div id="esModal" class="modal">	
		<!-- Modal content -->
		<div class="modal-content">
			<div class="modal-header">
				<span id="closeModal" class="close">&times;</span>
				<h2 id="modalHeader"></h2>
			</div>
			<div id="modalBody" class="modal-body">
				<p>Some text in the Modal Body</p>
				<p>Some other text...</p>
			</div>
			<div class="modal-footer">
				<p>Biblioteca Martín Zapata</p>
			</div>
		</div>
	
	</div><!--esModal-->
	

<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">

var galletas = getCookie("_busquedas"); //alert(galletas);

if(galletas!=null && galletas!=""){
	var enlace = armarAntes(galletas); 
	$('listaBus').innerHTML = enlace;	
}

/**/


window.onclick = function(event){
	if (event.target == $('esModal')){
		$('esModal').style.display = "none"; 
		borraHijos($('modalBody'));
	}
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


// Eventos de seleccion
if($('sBusqueda').addEventListener){
	$('sBusqueda').addEventListener("change",cambiaBusqueda); 
}else if($('sBusqueda').attachEvent){
	$('sBusqueda').attachEvent("onchange",cambiaBusqueda); 
}


// Eventos de teclado
if($('dato').addEventListener){
	$('dato').addEventListener("keypress",valeDato); 
	
	$('tit').addEventListener("keypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var tit = $('tit').value.trim();
			$('tit').value = tit;
			if(tit!=""){
				if($('ape').value.trim() != ""){validar();}
				else{$('ape').focus(); }
			}
		}		
	});
	
	$('ape').addEventListener("keypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var ape = $('ape').value.trim();
			$('ape').value = ape;
			if(ape!=""){
				if($('tit').value.trim()!=""){validar(); }
				else{$('tit').focus(); }
			}
		}		
	});
	
}else if($('dato').attachEvent){
	$('dato').attachEvent("onkeypress",valeDato);
	
	$('tit').attachEvent("onkeypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var tit = $('tit').value.trim();
			$('tit').value = tit;
			if(tit!=""){
				if($('ape').value.trim() != ""){validar();}
				else{$('ape').focus(); }
			}
		}		
	});
	
	$('ape').attachEvent("onkeypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var ape = $('ape').value.trim();
			$('ape').value = ape;
			if(ape!=""){
				if($('tit').value.trim()!=""){validar(); }
				else{$('tit').focus(); }
			}
		}		
	});
	
	
	//$('dato').attachEvent("onkeyup",valeDato);
}


// Eventos de mouse: click
if($('botBus').addEventListener){
	$('botBus').addEventListener("click",validar);
	$('closeModal').addEventListener("click",function(){
		$('esModal').style.display = "none";		
		borraHijos($('modalBody'));
	});
	
}else if($('botBus').attachEvent){
	$('botBus').attachEvent("onclick",validar); 
}

function valeDato2(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	if(tecla==13){
		var dato = $('dato').value.trim();
		if(dato!=""){validar(); }
	}
}

function valeDato(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); // return;	
	//var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	//var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	//var id = o.id;	//alert(id); return;
	var patron = /^[0-9A-Za-záÁéÉíÍóÓúÚñÑ]+$/;
	var busqueda = $('sBusqueda').value;
	if(busqueda=="inventario" || busqueda == "ubicacion"){patron = /^[0123456789]+$/; }
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==32){return true; }
	if(tecla==13){
		var dato = $('dato').value.trim();
		if(dato!=""){validar(); }
	}
	if(patron.test(te)==false){evento.preventDefault();}
}




</script>

</body>
</html>
