<?php //header("Location: http://www.jus.mendoza.gov.ar/camarasjuris/index5.php"); exit; ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<?php 
include('funciones/ip.php');
$ip = getRealIpAddr();
?>
<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/formulario.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tesauro.css" type="text/css" media="all" >

<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/jueces.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>	
<script language="javascript" type="text/javascript" src="funciones/listado.js"></script>
<!--
<script type="text/javascript" src="funciones/eventos.js"></script>
<script type="text/javascript" src="funciones/menu.js"></script>
<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/busquedas.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>
<script type="text/javascript" src="funciones/movible.js"></script>
<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
if(/MSIE 7/i.test(navigator.userAgent)) {ieVer=7;}
if(/MSIE 8/i.test(navigator.userAgent)) {ieVer=8;}
-->
</script>
</head>

<body>
<div id="contenedor">
<div id="top">
	<img src="images/escu_bco_negro.gif" class="escudo">
	<div id="nombreTri"></div>
	<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip">10.20.3.41</span>&nbsp;&nbsp;</div>
</div><!--top-->

<div id="menuh">
	<ul><li><a href='index.php' onClick='menu("j")' id="focus">Jurisprudencia</a></li>
	<li><a href="/corte2/externo/index.php" title="Consultas" target="_self">Consultas</a></li>
	<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="TESAURO" target="_blank">Tesauro</a></li>
	<li><a href="pautas.php" title="Pautas" target="_blank">Pautas para Sumariar</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">
<!--sonDatosF-->
	<div id="sonDatosF">
		<div id="dEst" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Estado:</label></div></div>
			<div class="c75l"><div class="subc"><select id="estado" ><option selected="" value="0">Seleccionar</option><option value="1">Subidos a Base Externa</option><option value="2">No cumple Requisitos</option><option value="3">Sin Revisar</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('estado')"></div></div>				
		</div>
		
		<div id="dSal" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Sala:</label></div></div>
			<div class="c75l"><div class="subc"><select id="sala" ><option selected="" value="0">Seleccionar</option><option value="1">Sala 01</option><option value="2">Sala 02</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('sala')"></div></div>				
		</div>
				
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="expediente" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('expediente')"></div></div>				
		</div>
		
		<div id="dFec" class="subcolumns">			
			<div class="c15l"><div class="subcr"><label>Mes:</label></div></div>
			<div class="c75l"><div class="subc"><select id="mes"><option value="0"></option><option value="01">Ene</option><option value="02">Feb</option><option value="03">Mar</option><option value="04">Abr</option><option value="05">May</option><option value="06">Jun</option><option value="07">Jul</option><option value="08">Ago</option><option value="09">Sep</option><option value="10">Oct</option><option value="11">Nov</option><option value="12">Dic</option></select> <label>A&ntilde;o: </label> <input id="aaaa" type="text" size="4" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('mes')"></div></div>
		</div>	
		
		<div id="botoneraF" class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c75l"><div class="subc">			
              <input id='bBuscarFS' value='Buscar' class='boton' type='button' onClick='buscarFS()'>              
              <input id="bLimpiarF" value="Limpiar" class="boton" onClick="limpiar('f')" type="button">             
              <input id="bCancelarF" value="Cancelar" class="boton" type="button">			  
			</div></div>
			<div class="c10l"><div class="subcr">&nbsp;</div></div>
		</div><!--botoneraF-->		
	</div><!--sonDatosF-->		
	
	
	
	<div id="esListado">				
		<div class="subcolumns" id="navega1">
			<div class="c70l"><div class="subcl" id="botNav1"></div></div>
			<div class="c30r"><div class="subcr" id="botNeo1"></div></div>
		</div>		
		<div class="info" id="info1"></div>				
		<div id="elListado">elListado</div>
		<div class="subcolumns" id="navega2">			
			<div class="c70l"><div class="subcl" id="botNav2"></div></div>
			<div class="c30r"><div class="subcr" id="botNeo2"></div></div>
		</div>		
		<div class="info" id="info2"></div>					
	</div><!--esListado-->
	


	
	<div id="encontrados"></div>
	<div id="esSql"></div>
</div><!--cuerpo-->

<form action="loguin.php" method="post" id="f1" name="form"></form>

<div id="pie"><p>Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202&nbsp;&nbsp;</p></div><!--pie-->




</div><!--contenedor-->

<script language="javascript" type="text/javascript">

// EVENTOS
window.onload = function(){	
	var estado = checkCookie(); //alert(estado);
	if(estado=="false" || estado==false){
		$('f1').action = "loguin.php";
		$('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		verTribunal(tri); //jueces.js		
	}
	/*
	ocultarTodo();
	limpiaT(); //tesauro.js
	$('sonDatosF').style.display = "block";
	$('bCancelarF').onfocus = function(event){
		$('f1').action = "index.php";
		$('f1').submit();
	}
	
	$('tipo').onblur = blurTipo;
	$('expediente').onkeypress = soloNumeros;
	$('expediente').onblur = blurNumero;
	$('fecha').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('caratula').focus(); }
	}
	$('caratula').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('juez').focus(); }
	}
	$('juez').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('libro').focus(); }
	}
	$('libro').onkeypress = soloNumeros;
	$('libro').onblur = blurUbica;
	$('fojas').onkeypress = soloNumeros;
	$('fojas').onblur = blurUbica;	
	$('www').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('babmF').focus(); }
	}
	
	$('tipo').onchange = blurUbica;	
	$('voz').onkeypress = letnumsinacento;
	$('voz').onkeyup = function(event){
		var v = $('voz').value;
		var lv = v.length;
		if(lv > 2){buscaVoz(); }
	}	
	*/
}

/*
window.onscroll= flotar;
//FIN EVENTOS

*/

function borra(id){
	if(id=="mes"){
		$('mes').value = "0";	
		$('aaaa').value = ""; 
	}
	if(id=="sala"){$(id).value = "0"; }
	if(id=="estado"){$(id).value = "0"; }
	else{$(id).value = ""; }
	$(id).focus();
	return;	
}
/*
function ocultarTodo(){
	$('esFallo').style.display = "none";
	$('sonSumarios').style.display = "none";
	$('sonDatosF').style.display = "none";
	$('sonDatosS').style.display = "none";
}
*/
function limpiar(t){

	
}
/*
function cancelarS(){
	limpiar("s");
	$('sonDatosS').style.display = "none";
	$('esFallo').style.display = "block";
	$('sonSumarios').style.display = "block";
	$('menuS').style.display = "block";
	$('losSumarios').style.display = "block";
}

function cancelarF(){
	if(event.stopPropagation){event.stopPropagation;}
	event.cancelBubble=true;
	$('f1').action = "index.php";
	$('f1').submit();
}

function posicion(){//posicion inicial de menuS
	var losSumarios = $('losSumarios');
	var esTop =  $('losSumarios').offsetTop;
	alert(esTop);
	$('menuS').style.top = esTop + "px";
	
}


function flotar(ev){
//Para ie	
	if(ieVer>5){
		var f = $('elFallo');
		var s = $('sonSumarios');
		var vi = s.style.display;
		if(vi=="block"){
			var ts = s.offsetTop; //alert(ts); return; //retorna donde empieza sonSumarios
			var menuS= $('menuS');
			menuS.style.top = ts; //alert(ts); return;
			ev= window.event? event: ev;				
			var pY=0; var sY=0;
			if(window.pageXOffset!=undefined){sY= window.pageYOffset;}
			else{
				var d= document.documentElement;
				var b= document.body;
				sY= d.scrollTop+ b.scrollTop;
			}
			var esY = pY + sY;
			if(esY > ts){//alert("mayor"); 
				$('menuS').style.position = "absolute";
				$('menuS').style.top = (esY + 450) + "px";
			}
		}//(vi=="block")
	}//(ieVer>5)
}

*/

</script>

</body>
</html>
