<?php
/*header("Location: https://partners.lejister.com/index.php"); exit; 
echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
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

<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/jueces.js"></script>

<link rel="stylesheet" type="text/css" media="all" href="css/base.css">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">
<!-- CALENDARIO -->
<link rel="stylesheet" type="text/css" media="all" href="/camarasjuris/calendario/calendar-blue.css"  title="win2k-cold-1">
<script type="text/javascript" src="/camarasjuris/calendario/calendar.js"></script>
<script type="text/javascript" src="/camarasjuris/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/camarasjuris/calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->

<title>CAMARAS EN LO CIVIL</title></head>
<body>
<div id="contenedor">
<div id="top">
	<h1 id="nombreTri">PRIMERA CAMARA EN LO CIVIL<br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="derecha"><span id="tribunal">1CC1</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip; ?></span></div>
</div>

<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self" class="activo">Carga</a></li>
		<li><a href="/camarasjuris/externo/index.php" title="Consultas" target="_blank">Consultas</a></li>
		<li><a href="pautas.php" title="Pautas" target="_blank">Pautas de Sumarizaci&oacute;n</a></li>
		<!--<li><a href="estadisticas.php" title="Estadisticas" target="_self">Estad&iacute;sticas</a></li>-->
		
	</ul>
</div><!--menuh-->

<div id="cuerpo">
	
	<div id="esTitulo" class="cont"><h5>CARGA DE DATOS</h5></div>
	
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
		<label>N&uacute;mero: </label>
		<input id="numero" type="text"><a href='#' onClick='borra("numero")' class="bx">X</a><br>		
		<div id="esAntes">
			<div class="top"><b>Juriprudencia Anterior del Mismo Expediente</b> <a id="lAntes" href='#' onClick="noAntes()" class="bx">X</a></div>
			<div id="sonAnteriores">sonAnteriores</div>		
		</div><!--esAntes-->
		<label>Fecha: </label><input id="fecha" type="text"><a id='lanzador' href='#'><img src="images/cal_16.gif"  alt="calendario"></a> <a href='#' onClick='borra("fecha")' class="bx">X</a><br>				
		<label>Car&aacute;tula: </label>
		<input id="caratula" type="text"><a href='#' onClick='borra("caratula")' class="bx">X</a><br>
		<label>Magistrados: </label>
		<input id="juez" type="text" placeholder="Apellidos Solamente"><a href='#' onClick='borra("juez")' class="bx">X</a><br>		
		<label>Tipo de Resolucion: </label>
		<select id="tipo"><option value="0" selected>Seleccionar</option><option value="S">Sentencia</option><option value="A">Auto</option></select><a href='#' onClick='borra("tipo")' class="bx">X</a><br>
		<label>Ubicaci&oacute;n </label>
		<input id="ubicacion" type="text"><a href='#' onClick='borra("ubicacion")' class="bx">X</a><br>
		<label>Web: </label>
		<input id="www" type="text"><a href='#' onClick='borra("www")' class="bx">X</a>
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

<form name="form" id="f1" method="post" action="index.php">
  
</form>
<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseo y Programacin: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->
</div><!--contenedor-->

<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botn que lanzar el calendario
});

//EVENTOS
//window.onload = function(){
	var estado = checkCookie(); //alert(estado); return;
	if(estado=="false" || estado==false){
		document.getElementById('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		verTribunal(tri);	//jueces.js
		$("numero").focus();
	}
	//$("numero").focus();
	var ip = $('ip').innerHTML;	
	if(ip==""){$('f1').submit(); }	
	$('tipo').onblur = blurTipo;
	$('numero').onkeypress = soloNumeros;
	$('numero').onkeyup = salta;
	$('numero').onblur = eNumero;
	$('voz').onkeyup = salta;	
	
	var origen = $('tribunal').innerHTML;
	
	$('aa2014').onclick = function(){
		manejaLista('aa2014');						
		buscaFS('','2014','','','','','','',origen,'listado'); }		
	$('aa2015').onclick = function(){		
		manejaLista('aa2015');		
		buscaFS('','2015','','','','','','',origen,'listado'); }
	$('aa2016').onclick = function(){
		manejaLista('aa2016');		
		buscaFS('','2016','','','','','','',origen,'listado'); }	
	$('aa2017').onclick = function(){
		manejaLista('aa2017');		
		buscaFS('','2017','','','','','','',origen,'listado'); }	
	$('aa2018').onclick = function(){
		manejaLista('aa2018');		
		buscaFS('','2018','','','','','','',origen,'listado'); }	
	$('aa2019').onclick = function(){
		manejaLista('aa2019');		
		buscaFS('','2019','','','','','','',origen,'listado'); }
	$('aa2020').onclick = function(){
		manejaLista('aa2020');		
		buscaFS('','2020','','','','','','',origen,'listado'); }	
	$('aa2021').onclick = function(){
		manejaLista('aa2021');		
		buscaFS('','2021','','','','','','',origen,'listado'); }	
	$('aa2022').onclick = function(){
		manejaLista('aa2022');		
		buscaFS('','2022','','','','','','',origen,'listado'); }	
	$('aa2023').onclick = function(){
		manejaLista('aa2023');		
		buscaFS('','2023','','','','','','',origen,'listado'); }	
	$('aa2024').onclick = function(){
		manejaLista('aa2024');		
		buscaFS('','2024','','','','','','',origen,'listado'); }	
	$('aa2025').onclick = function(){
		manejaLista('aa2025');		
		buscaFS('','2025','','','','','','',origen,'listado'); }		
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

//END EVENTOS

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


function cancelaS(idF,accion){
	limpia('izqS');	
	$('sonDatosS').style.display = "none";
	$('sonSumarios').style.display = "block";
	if(idF>0 && accion!=""){
		//buscaFS(idF,"","","","","","","","",accion)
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
	lAntes.title = "Ver Ms"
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
	var i = 0;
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
	var tribunal = $('tribunal').innerHTML;
	if(idF>0 && tribunal!=""){	
		cierraLista();				
		buscaFS(idF,"","","","","","","",tribunal,accion); //busquedas.js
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
