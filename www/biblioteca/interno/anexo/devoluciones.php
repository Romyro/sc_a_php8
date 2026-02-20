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
	<link href="css/devoluciones.css" rel="stylesheet">
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
	<!--<script language="javascript" type="text/javascript" src="funciones/devoluciones.js"></script>-->
	<script language="javascript" type="text/javascript" src="funciones/busquedas.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/events.js"></script>
	
		
	<link rel="stylesheet" href="/biblioteca/interno/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1">
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar.js"></script>
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-es.js"></script>
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-setup.js"></script>

	
	<title>DEVOLUCIONES</title>
	
	
	
<style>

.unidad{margin:0 !important; }
.rojo{color:#FF0000; }
.linea{padding:1px 20px 10px 20px; border-bottom:0px solid #666; }
.eti2{color:#999999; font-size:small; }

#esRespuesta div div.der.linea a{text-decoration:none; padding:2px 5px; display:inline-block; vertical-align:middle; }
#esRespuesta div div.der.linea a:hover{color:#0389DE;  }
a#linkDev:hover{border-bottom:1px solid #3AB829; }
#linkDev .fa-caret-square-left{color:#3AB829; font-size:20px; }
a#linkRen:hover{border-bottom:1px solid #B82937; }
a#linkRen .fas.fa-caret-square-right{color:#B82937; font-size:20px; }

#esRespuesta div div.der.linea a i{padding:0px 5px 0px 5px; }


.user div{padding:1px 0px !important; }
</style>
	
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
	<li>Laboral: Devoluciones</li>
</ul>
	
<div class="container">
	<div class="row">
		<div class="c15 der"><label for="fecha">Fecha: </label></div>
		<div class="c80"><input type="text" id="fecha"></div>
		<div class="c05"><img width="30px" src="images/calender_48.gif" id="lanzador"></div>
	</div>
	<div class="row">
		<div class="c15 der"><label for="apellido">Apellido</label></div>
		<div class="c80"><input type="text" id="apellido"></div>
		<div class='c05 izq'><a class='boX' onClick='borra("apellido")'>X</a></div>
	</div>
	<div class="row">
		<div class="c15 der"><label for="inventario">Inventario</label></div>
		<div class="c80"><input type="text" id="inventario"></div>
		<div class='c05 izq'><a class="boX" onClick='borra("inventario")'>X</a></div>
	</div>
	<div class="row">
		<div class="c15 der"> </div>
		<div class="c80"> </div>
		<div class="c05 izq"> </div>
	</div>

</div><!--container-->
	
<div id="esRespuesta">	

	
</div><!--esRespuesta-->	
	
	
	

<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">
menuBib();
Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});


function borra(id){
/*	$(id).value = "";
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
	
	$(id).focus();*/
}



function limpiarTodo(){
/*	grabados = 0;
	borra("apellido");
	borra("inventario");
	borraHijos($('esUsuario'));
	borraHijos($("llevaUn"));
	$('controles').style.display = "none";
	$('apellido').focus();*/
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
		if(id=="apellido"){buscarUs("",v,"","","listarDevolverU"); } // busquedas.js
		
	}else{
		if(id=="apellido"){borra("apellido");}
	}	
}

function validaUn(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; 
	if( tecla==13){
		var inv = $('inventario').value;
		//var ubi = $('ubicacion').value;
		var ubi="";
		if(inv!=""){
			$('apellido').value = "";
			buscarPU("","","",inv,"listarDevolverV")
		}else{return; }
	}
}
</script>

</body>
</html>
