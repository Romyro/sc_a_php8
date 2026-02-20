<?php
header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/carga_sc.php"); exit; 
/*echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
exit;*/
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
if($ip==""){header("Location: index.php"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>
<script language="javascript" src="funciones/events.js" type="text/javascript"></script>
<script language="javascript" src="funciones/abmFS.js" type="text/javascript"></script>
<script language="javascript" src="funciones/busquedas.js" type="text/javascript"></script>
<script language="javascript" src="funciones/tesauro.js" type="text/javascript"></script>

<link rel="stylesheet" type="text/css" media="all" href="css/base.css">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">
<!-- CALENDARIO -->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1">
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->
<title>SUPREMA CORTE - SALA UNO</title>
<style>
</style>
</head>
<body>
<div id="contenedor">
<div id="top">
	<h1>SUPREMA CORTE DE JUSTICIA - SALA UNO<br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="derecha"><span id="tribunal">SC1</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span></div>
</div>

<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self" class="activo">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">	
	<!--<div id="esTitulo" class="cont"><h5>CARGA DE DATOS</h5></div>-->	
	<div id="esListado" class="cont">	
		<div id="menuLista">
			<ul><li><a class="nada">Fallos Cargados:</a></li>
				<li><a id="aa2014">2014</a></li>
				<li><a id="aa2015">2015</a></li>
				<li><a id="aa2016">2016</a></li>	
				<li><a id="aa2017">2017</a></li>		
				<li><a id="aa2018">2018</a></li>	
				<li><a id="aa2019">2019</a></li>	
				<li><a id="aa2020">2020</a></li>	
				<li><a id="aa2021">2021</a></li>
				<li><a id="aa2022">2022</a></li>
				<li><a id="aa2023">2023</a></li>
				<li><a id="aa2024">2024</a></li>
				<li><a id="aa2025">2025</a></li>
				<!--<li><a id="todo">Todos</a></li>-->
				<li style="float:right; color:#FFFF66"><a id="closeLista" class="active"></a></li>
			</ul>
		</div><!--menuLista-->		
				
		<div id="intoLista">				
			<div id="encabeza">
				<div id="encontrados"></div>							
				<div class="subcolumns">			
					<div class="c15l"><div class="subc">Fecha</div></div>
					<div class="c15l"><div class="subc">Expte.</div></div>
					<div class="c30l"><div class="subcl">Caratula.</div></div>
					<div class="c15l"><div class="subc">Sumarios</div></div>
					<div class="c15l"><div class="subc">Subidos</div></div>
					<div class="c10r"><div class="subcl">link</div></div>			
				</div>				
			</div><!--encabeza-->			
			<div id="laLista"></div>			
		</div><!--intoLista-->	
	</div><!--esListado-->
	
	<div id="esFallo" class="cont"></div>	
	<div class="cont derecha"><div id="sonDatosF">		
    
		<label>Competencia: </label>
		<select id="competencia"><option value="0">Seleccionar</option><option value="S1">Sala Primera</option><option value="ORI">Originaria</option><</select><a href='#' onClick='borra("competencia")' class="bx">X</a><br>
    
    
		<label>N&uacute;mero: </label>
		<input id="numero" type="text"><a href='#' onClick='borra("numero")' class="bx">X</a><br>		
		<div id="esAntes">
			<div class="top"><b>Juriprudencia Anterior del Mismo Expediente</b> <a id="lAntes" href='#' onClick="noAntes()" class="bx">X</a></div>
			<div id="sonAnteriores">sonAnteriores</div>		
		</div><!--esAntes-->
		<label>Fecha: </label>
		<input id="fecha" type="text" disabled><a id='lanzador' href='#'><img src="images/cal_16.gif"  alt="calendario"></a> <a href='#' onClick='borra("fecha")' class="bx">X</a><br>				
		<label>Car&aacute;tula: </label>
		<input id="actor" type="text"><a href='#' onClick='borra("actor")' class="bx">X</a><br>
		<label>Magistrados: </label>
		<input id="magistrados" type="text"><a href='#' onClick='borra("magistrados")' class="bx">X</a><br>		
		<label>Tipo de Resolucion: </label>
		<select id="tipo"><option value="0" selected>Seleccionar</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select><a href='#' onClick='borra("tipo")' class="bx">X</a><br>
		<label>Libro: </label>
		<input id="libro" type="text"><a href='#' onClick='borra("libro")' class="bx">X</a><br>
		<label>Fojas: </label>
		<input id="fojas" type="text"><a href='#' onClick='borra("fojas")' class="bx">X</a><br>
		<label>Ubicaci&oacute;n </label>
		<input id="ubicacion" type="text" disabled><a href='#' onClick='borra("ubicacion")' class="bx">X</a><br>
		<label>Web: </label>
		<input id="web" type="text"><a href='#' onClick='borra("web")' class="bx">X</a>
		<div class="centro">
			<input type='button' onclick='abmF("a","")' value='Grabar' id='babmF'>
			<input type='button' onclick='limpia("sonDatosF")' value='Limpiar' id='bLimpiarF' >
			<input type='button' onclick='cancelaF()' value='Cancelar' id='bCancelarF' >
		</div>
	</div><!--sonDatosF--></div><!--class=cont-->	
	<div id="esEspere" class="cont"><h6>Espere...</h6></div>
	<div id="sonSumarios" class="cont"></div>		
	<div id="sonDatosS" style="background-color:#ECE9D8;" class="cont"><div class="subcolumns">		
		<div class="c50l" id="izqS"><div class="cont">
			<label>Materia:</label><br><select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select>
			<div id="lasVoces"></div>			
			<label>Texto: </label><br><textarea id="texto" cols="10" rows="10"></textarea><br>
			<label>Sumario: </label><label id="idS"></label>
			<div class="centro">		
				<input type='button' value='Grabar' id='babmS' onClick='abmS("a","","")'>			
			  	<input type='button' onclick='limpia("izqS")' value='Limpiar'>
				<input type="button" onclick="cancelaS()" value="Cancelar" id="bcancelaS">
			</div>
		</div></div><!--izquierdaS-->			
			
		<div class="c50r" id="derS"><div class="cont">
			<label>Voces:</label><br><select name="sMetodo" size="1" id="sMetodo"><option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option></select><br><input type="text" id="voz">
			<div class="centro">
				<input type="button" onclick="buscaVoz()" value="Buscar">
				<input type='button' onclick='limpia("derS")' value="Limpiar">
			</div>
			<div id="contador"><span id="txtCanV"></span><span id="canVoces"></span></div>
			<div id="listadoV"></div>
			
		</div></div><!--derechaS-->		
	</div></div><!--sonDatosS-->	
</div><!--cuerpo-->

<form name="form" id="f1" method="post" action="loguin.php"></form>
<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->
</div><!--contenedor-->

<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

//EVENTOS
//window.onload = function(){
	$("numero").focus();
	var ip = $('ip').innerHTML;	
	if(ip==""){$('f1').submit(); }	
	$('tipo').onblur = blurTipo;
	$('tipo').onchange = blurUbica; 
	$('numero').onkeypress = soloNumeros;
	//$('numero').onkeypress = esExpte
	$('numero').onkeyup = salta;
	$('numero').onblur = eNumero;
	$('magistrados').onkeypress = soloLetras;
	$('magistrados').onkeyup = salta;
	$('libro').onkeypress = soloNumeros;
	$('libro').onkeyup = salta;
	$('libro').onblur = blurUbica;
	$('fojas').onkeypress = soloNumeros;
	$('fojas').onkeyup = salta;
	$('fojas').onblur = blurUbica;	
	$('voz').onkeyup = salta;
	
	$('aa2014').onclick = function(){
		manejaLista('aa2014');				
		buscaFS('','2014','','','1','','','','','listado'); }	
	$('aa2015').onclick = function(){		
		manejaLista('aa2015');		
		buscaFS('','2015','','','1','','','','','listado'); }
	$('aa2016').onclick = function(){
		manejaLista('aa2016');		
		buscaFS('','2016','','','1','','','','','listado');}	
	$('aa2017').onclick = function(){
		manejaLista('aa2017');		
		buscaFS('','2017','','','1','','','','','listado');}	
	$('aa2018').onclick = function(){
		manejaLista('aa2018');		
		buscaFS('','2018','','','1','','','','','listado');}	
	$('aa2019').onclick = function(){
		manejaLista('aa2019');		
		buscaFS('','2019','','','1','','','','','listado');}		
	$('aa2020').onclick = function(){
		manejaLista('aa2020');		
		buscaFS('','2020','','','1','','','','','listado');}			
	$('aa2021').onclick = function(){
		manejaLista('aa2021');		
		buscaFS('','2021','','','1','','','','','listado');}			
	$('aa2022').onclick = function(){
		manejaLista('aa2022');		
		buscaFS('','2022','','','1','','','','','listado');}			
	$('aa2023').onclick = function(){
		manejaLista('aa2023');		
		buscaFS('','2023','','','1','','','','','listado');}				
	$('aa2024').onclick = function(){
		manejaLista('aa2024');		
		buscaFS('','2024','','','1','','','','','listado');}					
	$('aa2025').onclick = function(){
		manejaLista('aa2025');		
		buscaFS('','2025','','','1','','','','','listado');}	
	$('closeLista').onclick = cierraLista;
	/*function(){
		$('closeLista').innerHTML = "";
		$('intoLista').style.display = "none"; 
		var A =	$('menuLista').getElementsByTagName("A");
		var i = 0;
		for(i=0; i<A.length;i++){A[i].style.backgroundColor = '#F0F0F0'; }	
		$('encontrados').innerHTML = '';
		borraHijos($('laLista'));
	}*/
	$('numero').onfocus = cierraLista;
	
//}

function cierraLista(){
	$('closeLista').innerHTML = "";
	$('intoLista').style.display = "none"; 
	var A =	$('menuLista').getElementsByTagName("A");
	var i = 0;
	for(i=0; i<A.length;i++){A[i].style.backgroundColor = '#F0F0F0'; }	
	$('encontrados').innerHTML = '';
	borraHijos($('laLista'));
}

function manejaLista(aaaa){
	$('closeLista').innerHTML = "X";
	$('intoLista').style.display = "block";
	var A =	$('menuLista').getElementsByTagName("A");
	var i = 0;
	for(i=0; i<A.length;i++){A[i].style.backgroundColor = '#F0F0F0'; }	
	$(aaaa).style.backgroundColor = '#84C886';
	$('encontrados').innerHTML = 'Buscando...';
	borraHijos($('laLista'));
	
	return;
} 
function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	if(tecla==13 || tecla==9){
		if(id=="numero"){eNumero(event); $('lanzador').focus();  }
		if(id=="actor"){$('magistrados').focus(); }
		if(id=="magistrados"){$('tipo').focus(); }		
		if(id=="tipo"){$('libro').focus(); }
		if(id=="libro"){$('fojas').focus(); }
		if(id=="fojas"){$('web').focus(); }
		if(id=="web"){$('babmF').focus(); }
		if(id==="voz"){buscaVoz(); } //tesauro
	}
}

function eNumero(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	var numero = $('numero').value; numero = numero.trim();	
	var patron = /^(13\-[0-9]{8}\-[0-9]{1}\/[0-9]{1,2})|(13\-[0-9]{8}\-[0-9]{1}\/?[0-9]{0,2})|([0-9]{5,})$/;
	if(patron.test(numero)){
		$('sonAnteriores').innerHTML = ""; 	
		$('esAntes').style.display = "none";
		var accion = "antes";
		var sala = 1;
		if(numero!=""){buscaFS("","",numero,"",sala,"","","","",accion); }	
	}//else{alert("Numero invalido"); $('numero').focus(); return}
}


function blurTipo(event){
	var t = $('tipo').value;
	if(t=="0"){
		$('tipo').value = "S"; //alert("\nSeleccionar Tipo de Resolución.\n");
		window.setTimeout(function(){$('tipo').focus();}, 0);
	}
}

function blurUbica(event){
	var tipo = $('tipo').value;
	var libro = $('libro').value;
	var fojas = $('fojas').value;
	if(libro!=""){
		var l = libro.length;
		while(l<3){libro = "0" + libro; l++; }
	}
	if(fojas!=""){
		var l = fojas.length;
		while(l<3){fojas = "0" + fojas; l++; }
	}
	if(tipo=="A"){u="LA"; }
	else{u="LS"; }
	libro = $('libro').value = libro;
	fojas = $('fojas').value = fojas;
	if(libro==""){libro="000"; }
	if(fojas==""){fojas="000"; }
	$('ubicacion').value = u + libro + "-" + fojas;
}
//END EVENTOS

function cancelaS(idF,accion){
	limpia('izqS');	
	$('sonDatosS').style.display = "none";
	$('sonSumarios').style.display = "block";
	if(idF>0 && accion!=""){
		buscaFS(idF,"","","","","","","","",accion)
	}
}

function salirF(){
	$('f1').action = "carga.php"; 
	$('f1').submit();
}

function cancelaF(){	
	if($('esFallo').innerHTML !=""){
		ocultaTodo();
		limpia("sonDatosF")
		$('esFallo').style.display = "block";
		$('sonSumarios').style.display = "block";
	}
}

function noAntes(){
	//borraHijos($('sonAnteriores')); 
	$('sonAnteriores').style.display = "none";
	var lAntes = $('lAntes')
	lAntes.innerHTML = "Ver";
	lAntes.title = "Ver Más"
	eval('lAntes.onclick= function(){siAntes()}');
}

function siAntes(){
	//borraHijos($('sonAnteriores')); 
	$('sonAnteriores').style.display = "block";
	var lAntes = $('lAntes')
	lAntes.innerHTML = "X";
	lAntes.title = "Cerrar";
	eval('lAntes.onclick= function(){noAntes()}');
}

function borra(id){
	var t = $(id).type; 
	if(t=="text"){$(id).value=""; }
	if(t=="select-one"){$(id).value = "0"; }	
	$(id).focus();
}

function limpia(n){	
	borraHijos($('sonAnteriores'));
	var lAntes = $('lAntes');
	lAntes.innerHTML = "X";
	lAntes.title = "Cerrar";
	eval('lAntes.onclick= function(){noAntes()}');
	$('esAntes').style.display = "none";
	if(n=="derS"){
		$('txtCanV').innerHTML = "";
		$('canVoces').innerHTML = "";
		$('sMetodo').value="1";
		borraHijos($('listadoV'));
		$('voz').value="";		
		return;		
	}
	
	if(n=="izqS"){
		$('txtCanV').innerHTML = "";
		$('canVoces').innerHTML = "";
		borraHijos($('lasVoces')); 
		$('sMetodo').value="1";
		borraHijos($('listadoV'));
		$('voz').value="";		
	}	
	var inp = $(n).getElementsByTagName("input");
	var li = inp.length;
	for(i=0;i<li;i++){var t = inp[i].type;
		if(t=="text"){inp[i].value=""; }
	}
	var sel = $(n).getElementsByTagName("select");
	var li = sel.length;
	for(i=0;i<li;i++){sel[i].value="0"; }		
	var are = $(n).getElementsByTagName("textarea");
	var li = are.length;
	for(i=0;i<li;i++){are[i].value=""; }		
}

function editaF(idF,accion){//alert(idF);		
	if(idF>0){	
		cierraLista();	
		buscaFS(idF,"","","","","","","","",accion); 
	}
}

function ocultaTodo(){
	$('esFallo').style.display = "none";
	$('sonDatosF').style.display = "none";
	$('esAntes').style.display = "none";
	$('sonSumarios').style.display = "none";
	$('sonDatosS').style.display = "none";
	$('bCancelarF').style.display = "none";
	$('esEspere').style.display = "none";
	return;
}
</script>
</body>
</html>
