<?php 
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr2();
//if($ip==""){header("Location: index.php"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>
<script language="javascript" src="funciones/events.js" type="text/javascript"></script>
<!--<script language="javascript" src="funciones/abmFS.js" type="text/javascript"></script>
<script language="javascript" src="funciones/busquedas.js" type="text/javascript"></script>-->
<script language="javascript" src="funciones/tesauro.js" type="text/javascript"></script>

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/consulta.css" type="text/css" media="all">
<!-- CALENDARIO -->
<link rel="stylesheet" type="text/css" media="all" href="../../calendario/calendar-green.css" title="win2k-cold-1">
<script type="text/javascript" src="../../calendario/calendar.js"></script>
<script type="text/javascript" src="../../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../../calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->
<title>SUPREMA CORTE - SALA UNO</title></head>
<body>
<div id="contenedor">
<div id="top">
	<h1>SUPREMA CORTE DE JUSTICIA - SALA UNO<br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="derecha"><span id="tribunal">SC1</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span></div>
</div>

<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self">Carga</a></li>
		<li><a href="consulta.php" title="Consulta" target="_self" class="activo">Consulta</a></li>
		<li><a href="estadisticas.php" title="Estadisticas" target="_self">Estad&iacute;sticas</a></li>
	</ul>
</div><!--menuh-->
	
<div id="cuerpo">	
	<div class="subcolumns">
		<div class="c50l"></div>
		<div class="c50l"></div>
	</div>

	<div id="esTitulo" class="cont"><h5>B&Uacute;SQUEDA</h5></div>
	
	<div style="position:relative;top:-15px;left:-5px; z-index:11; ">
	<div id="ventanaTe" style="z-index:11; " >
		<div id="cierraTe" class="derecha">
			Cerrar&nbsp;&nbsp;<a href="#" onclick="cierraT()">|X|</a>
		</div><!--cierraTe-->
		<div id="listaTe"></div><!--listaTe-->
	</div><!--ventanaTe--></div>
	
	<div class="cont">
	<div id="sonDatos" class="derecha" style="padding-right:240px; padding-top:10px; ">	
		<label>Tesauro: </label>
		<input id="tes" type="text"><a href='#' onClick='borra("tes")' class="bx">X</a><br>
		<div id="elTe"></div>
		
		<label>Libre: </label>
		<input id="libre" type="text"><a href='#' onClick='borra("libre")' class="bx">X</a><br>
		<label>Materia: </label><select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select><a href='#' onClick='borra("materia")' class="bx">X</a><br>		
		<label>N&uacute;mero: </label>
		<input id="numero" type="text"><a href='#' onClick='borra("numero")' class="bx">X</a><br>			
		<label>Car&aacute;tula: </label>
		<input id="actor" type="text"><a href='#' onClick='borra("actor")' class="bx">X</a><br>
		<label>Fecha: </label><select id='cota'><option value='0'>Seleccionar...</option><option value='='>Igual</option><option value='<='>Anterior</option><option value='>='>Posterior</option></select> <input id="fecha" type="text" disabled><a id='lanzador' href='#'><img src="images/cal_16.gif"  alt="calendario"></a> <a href='#' onClick='borra("fecha")' class="bx">X</a><br>	
		<label>Preopinante: </label>
		<input id="magistrados" type="text"><a href='#' onClick='borra("magistrados")' class="bx">X</a><br>		
		<label>Tipo: </label>
		<select id="tipo"><option value="0" selected>Seleccionar</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select><a href='#' onClick='borra("tipo")' class="bx">X</a><br>
		<label>Sala: </label><select id="sala"><option value="0">Seleccionar...</option><option value="1">Uno</option><option value="2">Dos</option></select><a href='#' onClick='borra("sala")' class="bx">X</a><br>
		<label>Mostrar: </label><select id="mostrar"><option value="1" selected="selected">1</option><option value="5">5</option><option value="10">10</option></select><a href='#' onClick='borra("mostrar")' class="bx">X</a>
		<div class="centro">
			<input type='button' id="bBusca" onclick='armaBus()' value='Buscar'>
			<input type='button' onclick='limpia()' value='Limpiar'>
		</div>
	</div>	<!--sonDatos--></div>
		
	<div id="esEspere" class="cont negrita">Espere <img src="/corte/interno/salauno/images/load.gif"></div>	
	<div id="esRespuesta"></div>
	
</div><!--cuerpo-->
<form name="form" id="f1" method="post" action="consulta.php"></form>
<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->
</div><!--contenedor-->
</body>
<script language="javascript" type="text/javascript">

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

//EVENTOS
window.onload = function(){		
	$('tes').focus();
	$('tes').onkeypress = letrasyNumeros;
	$('tes').onkeyup = eTes;
	$('libre').onkeypress = letrasyNumeros;
	$('libre').onkeyup = salta;
	$('materia').onkeyup = salta;
	$('numero').onkeypress = soloNumeros;
	$('numero').onkeyup = salta;
	$('actor').onkeypress = letrasyNumeros;
	$('actor').onkeyup = salta;
	$('cota').onkeyup = salta;
	$('magistrados').onkeypress = soloLetras;
	$('magistrados').onkeyup = salta;	
	$('tipo').onkeyup = salta;
	$('sala').onkeyup = salta;
	$('mostrar').onkeyup = salta;
}

function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==13 || tecla==9){
		if(id=="tes"){$('libre').focus();  }
		if(id=="libre"){$('materia').focus();  }
		if(id=="materia"){$('numero').focus();  }
		if(id=="numero"){$('actor').focus();  }
		if(id=="actor"){$('cota').focus();  }		
		if(id=="cota"){$('lanzador').focus();  }				
		if(id=="magistrados"){$('tipo').focus();  }			
		if(id=="tipo"){$('sala').focus();  }			
		if(id=="sala"){$('mostrar').focus();  }
		if(id=="mostrar"){$('bBusca').focus(); }
	}
}

function eTes(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(id=="tes"){
		var voces = $('tes').value; voces = voces.trim();
		var vl = voces.length;
		if(vl<=1){borraHijos($('listaTe')); }
		if(vl>1){busT(voces); }	
		if(vl<2 && (tecla==13 || tecla==9)){
			borraHijos($('listaTe')); 
			$('ventanaTe').style.display = "none";
			salta(event) 
		}
	}
}
	
function neoConsulta(){
	borraHijos($('esRespuesta'));
	$('sonDatos').style.display = "block";
}	
	
function cierraT(){
	borraHijos($('listaTe'));
	$('ventanaTe').style.display = "none";
}

function borra(id){
	if(id=="mostrar"){$('mostrar').value = "1"; }
	else{
		var t = $(id).type; 
		if(t=="text"){$(id).value=""; }
		if(t=="select-one"){$(id).value = "0"; }	
		if(id=="tes"){borraHijos($('elTe')); }
		if(id=="fecha"){
			$('cota').value = "0"; 
			$('cota').focus();
			return;
		}
	}
	$(id).focus();
}

function limpia(){$('f1').submit(); }

function armaBus(){
	var vale = false;
	var parametros = "funcion=armaBus";
	var voces = leeSeleccion(); //tesauro.js 
	if(voces!=""){vale=true; }
	parametros+="&voces="+encodeURIComponent(voces); 
	var libre = $('libre').value; libre=libre.trim();
	if(libre!=""){vale=true; }
	parametros+="&libre="+encodeURIComponent(libre);  
	var materia = $('materia').value; 
	if(materia!="0"){vale=true; }
	parametros+="&materia="+encodeURIComponent(materia); 
	var numero = $('numero').value; numero=numero.trim();
	if(numero!=""){vale=true; }
	parametros+="&numero="+encodeURIComponent(numero);  
	var actor = $('actor').value; actor=actor.trim();
	if(actor!=""){vale=true; }
	parametros+="&actor="+encodeURIComponent(actor); 
	var cota = $('cota').value; 
	if(cota!="0"){
		var fecha = $('fecha').value;
		if(fecha!=""){vale=true; }
	}else{var fecha=""; }  
	parametros+="&cota="+encodeURIComponent(cota); 
	parametros+="&fecha="+encodeURIComponent(fecha); 
	var magistrados = $('magistrados').value; magistrados=magistrados.trim();
	if(magistrados!=""){vale=true; }
	parametros+="&preopinante="+encodeURIComponent(magistrados); 
	var tipo = $('tipo').value; 
	if(tipo!="0"){vale=true; }
	parametros+="&tipo="+encodeURIComponent(tipo);  	
	var sala = $('sala').value; 
	if(sala!="0"){vale=true; }
	parametros+="&sala="+encodeURIComponent(sala);  
	var mostrar = $('mostrar').value; 
	parametros+="&mostrar="+encodeURIComponent(mostrar);  
	if(vale==false){alert("\nIngresar Algún Dato.\n"); return; }
	//alert(parametros);
	$('esEspere').style.display = "block";
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/consulta.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
		  	$('esEspere').style.display = "none";
		  	var resp = ajax.responseText; //alert(resp); 
			if(resp==0){alert("\nSin Coincidencias.\n"); return; }
			$('esRespuesta').innerHTML = resp; 
			$('sonDatos').style.display = "none";
			borraHijos($('listaTe')); 
			$('ventanaTe').style.display = "none";
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)	
	
}

function mueve(sql,next_p,cant){//next_p:pagina siguiente, cant=registros encontrados
  	$('esEspere').style.display = "block";
	var parametros = "funcion=mueve";
	if(sql!=""){parametros+= "&sql=" + sql; //encodeURIComponent(sql);  
	}else{alert("ERROR en sql"); return; }
	if(next_p>0){parametros+= "&next_p=" + encodeURIComponent(next_p);  
	}else{alert("ERROR en next_p"); return; }
	if(cant>0){parametros+= "&cant=" + encodeURIComponent(cant);  
	}else{alert("ERROR en cant"); return; }	
	var mostrar = $('mostrar').value;
	parametros+="&mostrar="+encodeURIComponent(mostrar); 
	//alert(parametros); return;
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/consulta.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){//$vale."@@".$can."@@".utf8_encode($sql); 		  	
		  	$('esEspere').style.display = "none";
		  	var resp = ajax.responseText; //alert(resp); 
			$('esRespuesta').innerHTML = resp;
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)		
}
</script>
</body>
</html>
