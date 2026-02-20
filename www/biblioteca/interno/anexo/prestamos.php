<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="css/base.css" rel="stylesheet">
	<link href="css/estilos.css" rel="stylesheet">
	<link href="css/prestamos.css" rel="stylesheet">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/prestamos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/events.js"></script>
	
		
	<link rel="stylesheet" href="/biblioteca/interno/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1">
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar.js"></script>
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-es.js"></script>
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-setup.js"></script>

	
	<title>PRESTAMOS</title>
	
	
	
<style></style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>	
<div class="header row" >
	<a href="#"><img class="imagen" src="images/logo_biblio.png"></a>
</div>

<div id="navbar"></div>
<div id="menuD" class="fixed"></div>

<div id="content" class="content">			  
	<ul class="breadcrumb">
		<li><a href="#">Inicio</a></li>	 
		<li><a href="#">Biblioteca</a></li>
		<li>Laboral: Préstamos</li>
	</ul>
	
	<div class="row">
		<div id="Izquierda">
			<div class="container">
				<div class="row">
					<div class="c15 der"><label for="apellido">Apellido</label></div>
					<div class="c80"><input type="text" id="apellido"></div>
					<div class='c05 cen'><a class='boX' onClick='borra("apellido")'>X</a></div>
				</div>
				<div class="row">
					<div class="c15 der"><label for="inventario">Inventario</label></div>
					<div class="c80"><input type="text" id="inventario"></div>
					<div class='c05 cen'><a class="boX" onClick='borra("inventario")'>X</a></div>
				</div>
				<div class="row">
					<div class="c15 der"> </div>
					<div class="c80"> </div>
					<div class="c05 izq"> </div>
				</div>
			
			</div><!--class="container"-->
		
			<div id="esRespuesta">	
				<div id="acordion">	
				
						<div class="accItem close">
							<div id="acordUs" class="accTit"></div>
							<div id="losUs" class="accCont"></div>
						</div>
					
						<div class="accItem close">
							<div  id="acordUn" class="accTit"></div>
							<div  id="lasUn" class="accCont"></div>
						</div>
					
				</div><!--id="acordion"-->
			</div><!--esRespuesta-->
		</div><!--Izquierda -->
		
		
		
		<div id="Derecha" style="background-color:#FFFFFF; box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24); ">
			<div class="container">
				<div class="row">
					<div class="c10 der"><label for="fecha">Fecha: </label></div>
					<div class="c85"><input type="text" id="fecha"></div>
					<div class="c05"><img width="30px" src="images/calender_48.gif" id="lanzador"></div>
				</div><!--row-->
				<br>
				<div id="esBoleta">
					<span class="eti13">Usuario</span>
					<div id="esUsuario" class="row"></div>
					<span class="eti13">Unidades</span>
					<div class="row">
						<div class="c10 cen"><span class="eti">Inv.</span></div>
						<div class="c85"><span class="eti">Ejemplar</span></div>
						<div class="c05"> </div>				
					</div>
					<div id="llevaUn"></div>
					<div id="controles">
						<a id="linkP" href="#" onclick="validarPr()"><i class="fas fa-book"></i> Prestar</a>
						<a id="linkI" href="#" onclick="validarIm()" style="display:none; "><i class="fas fa-print"></i> Imprimir</a>
						<a id="linkC" href="#" onclick="limpiarTodo()"><i class="fas fa-undo"></i> Cancelar</a>
					</div>
				</div><!--esBoleta-->
			</div><!--container-->
		
		</div><!--Derecha -->
	
	</div>
	
	
		</div><!--sonDatos-->
	
	

<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">
menuBib();
Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});
// ACCORDION
var accItem = document.getElementsByClassName('accItem');
var accHD = document.getElementsByClassName('accTit');
for (i = 0; i < accHD.length; i++) {
	accHD[i].addEventListener('click', toggleItem, false);
}

function toggleItem() {
	var itemClass = this.parentNode.className;
	for (i = 0; i < accItem.length; i++) {
		accItem[i].className = 'accItem close';
	}
	if (itemClass == 'accItem close') {
		this.parentNode.className = 'accItem open';
	}
}


function borra(id){
	$(id).value = "";
	if(id=="apellido"){
		borraHijos($('losUs')); 
		$('acordUs').innerText="";		
		if($('acordUs').classList){
			var n = $('acordUs').parentNode.classList.contains("open");
		}else{
			var n = /\bopen\b/g.test($('acordUs').parentNode.className)	;
		}
		
		if(n===true){$('acordUs').click();}
		
	}
	
	if(id=="inventario"){
		borraHijos($('lasUn')); 
		$('acordUn').innerText="";
		
		if($('acordUn').classList){
			var n = $('acordUn').parentNode.classList.contains("open");
		}else{
			var n = /\bopen\b/g.test($('acordUn').parentNode.className)	;
		}
		
		if(n===true){$('acordUn').click();}
		
	}
	
	$(id).focus();
}



function limpiarTodo(){
	grabados = 0;
	borra("apellido");
	borra("inventario");
	borraHijos($('esUsuario'));
	borraHijos($("llevaUn"));
	$('controles').style.display = "none";
	$('apellido').focus();
}


window.onload = function(){
	esHoy()
	$('apellido').onkeypress = soloLetras; //events
	$('apellido').onkeyup = eApellido;
	$('inventario').onkeypress = soloNumeros;
	$('inventario').onkeyup = validaUn;	
}

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo()};

function eApellido(event){ //alert(event.type);
	var evento = window.event || event; 	
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;	
	var lim = 0; //caracteres necesarios para realizar la busqueda
	var v = $(id).value; //alert(v);
	if(v!=""){		
		if(id=="apellido"){buscarUs("",v,"","","paraPrestar"); } //prestados.js
		if(id=="neoapellido" && tecla!=13){buscarUs("",v,"","","neoA"); }
		if(id=="neoapellido" && tecla==13){salta(event)}
		if(id=="neodni" && tecla!=13){buscarUs("","","",v,"neoD"); }
		if(id=="neodni" && tecla==13){salta(event)}
	}else{
		if(id=="apellido"){borra("apellido");}
	}	
}


</script>

</body>
</html>
