<?php error_reporting(E_ALL);
session_start();
include_once("../adodb/adodb.inc.php");
include_once('../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
include('funciones/usuarios.php');
$sala = 0;
$R = UsuarioSala($db); // print_r($R); exit;
/*
exit;


echo "sala " . $_SESSION["sala"] . "."; 
$R = explode("@@", $r); 
*/
if($R[0]===""){header("Location: http://www2.jus.mendoza.gov.ar/corte/interno/salas/errorU.php"); exit; }

if($R[1]===0){header("Location: http://www2.jus.mendoza.gov.ar/corte/interno/salas/errorSala.php"); exit;}
else{$sala=$R[1];}

 
if(isset($_COOKIE["usuarioSC"])){$usr = $_COOKIE["usuarioSC"]; } //echo "usr: ". $usr; exit;	 
else{header("Location: http://www2.jus.mendoza.gov.ar/corte/interno/salas/carga.php"); exit; }

$D = explode("|",$usr);
$tribunal = $D[2];
?>

<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">


<script type="text/javascript" language="javascript">
var s = "<?php echo $sala; ?>"; //alert(s);
var tribunal = "<?php echo $tribunal; ?>"; 
</script>

<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>
<script language="javascript" src="funciones/menu.js" type="text/javascript"></script>
<script language="javascript" src="funciones/abmFS.js" type="text/javascript"></script>
<script language="javascript" src="funciones/busquedas.js" type="text/javascript"></script>
<script language="javascript" src="funciones/tesauro.js" type="text/javascript"></script>
<script language="javascript" src="funciones/events.js" type="text/javascript"></script>

<link rel="stylesheet" type="text/css" media="all" href="css/base.css">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">
<!-- CALENDARIO -->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1">
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->
<title>SALA <?php echo $sala; ?></title>
<style>


ul{list-style-type:none; margin:0 0 0 30px;}
li{padding:5px; margin:0; }



.niv1{padding:0 5px 0 30px; margin:0; }
/*.niv1 li{padding:5px; }
.niv1 li.up{margin-left:20px; }

.niv1 li.dt, .niv2 li{list-style-type:disc; margin-left:20px; }
li.sin{list-style-type:none; margin-left:0;}
li.dt{list-style-type:none; margin-left:0;}*/
/* .niv2{margin-left:30px; }*/
</style>


</head>
<body>
<div id="contenedor">

<div id="top">
	<h1>SUPREMA CORTE DE JUSTICIA - SALA <span id="sala"><?php echo $sala; ?></span><br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="der"><?php echo $usr; ?></div>
</div>

<div id="menuh"></div><!--menuh-->

<div id="cuerpo">	
	<!--<div id="esTitulo" class="cont"><h5>CARGA DE DATOS</h5></div>-->	
	<div id="esListado">	
		<div id="menuLista"></div>				
		<div id="intoLista">				
			<div id="encontrados"></div>
			<div id="encabeza" class="subcolumns" style="border:1px solid #f0f0f0;">
				<div class="c05l"><div class="cen">&nbsp;</div></div>
				<div class="c10l"><div class="cen">Fecha</div></div>
				<div class="c15l"><div class="cen">Expediente</div></div>
				<div class="c50l"><div class="izq">Car&aacute;tula</div></div>
				<div class="c10l"><div class="cen">Sumarios</div></div>
				<div class="c10l"><div class="subc">&nbsp;</div></div>				
			</div><!--encabeza-->						
			<div id="laLista"></div>		
		</div><!--intoLista-->	
	</div><!--esListado-->
	
	<div id="esFallo" class="container"></div>
		
	<div id="sonDatosF" class="container">	
		&nbsp;<br>
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="numero">N&uacute;mero: </label></div></div>
			<div class="c70l"><div class="cen"><input id="numero" type="text"></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("numero")' class="bx">X</a></div></div>
		</div>
		
		<div id="esAntes">		
			<div class="subcolumns">
				<div class="c95l"><div class="der"><h6>Juriprudencia Anterior del Mismo Expediente</h6></div></div>
				<div class="c05l"><div class="der"><a id="lAntes" href='#' onClick="noAntes()" class="bx">X</a></div></div>
			</div>
			<div class="subcolumns"><div class="c100l"><div id="sonAnteriores" class="cen"></div></div></div>
		</div><!--esAntes-->
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="fecha">Fecha: </label></div></div>
			<div class="c67l"><div class="cen"><input id="fecha" type="text" disabled></div></div>
			<div class="c03l"><div class="cen"><a id='lanzador' href='#'><img src="images/cal_16.gif" alt="calendario" width="25"></a></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("fecha")' class="bx">X</a></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="actor">Car&aacute;tula: </label></div></div>
			<div class="c70l"><div class="cen"><input id="actor" type="text"></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("actor")' class="bx">X</a><br></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="magistrados">Magistrados: </label></div></div>
			<div class="c70l"><div class="cen"><input id="magistrados" type="text"></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("magistrados")' class="bx">X</a></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="tipo">Tipo de Resolucion: </label></div></div>
			<div class="c70l"><div class="cen"><select id="tipo"><option value="0" selected>Seleccionar</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("tipo")' class="bx">X</a></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="libro">Libro: </label></div></div>
			<div class="c70l"><div class="cen"><input id="libro" type="text"></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("libro")' class="bx">X</a></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="fojas">Fojas: </label></div></div>
			<div class="c70l"><div class="cen"><input id="fojas" type="text"></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("fojas")' class="bx">X</a></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="ubicacion">Ubicaci&oacute;n </label></div></div>
			<div class="c70l"><div class="cen"><input id="ubicacion" type="text" disabled></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("ubicacion")' class="bx">X</a></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l"><div class="der"><label for="web">Web: </label></div></div>
			<div class="c70l"><div class="cen"><input id="web" type="text"></div></div>
			<div class="c10l"><div class="izq"><a href='#' onClick='borra("web")' class="bx">X</a></div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c20l">&nbsp;</div>
			<div class="c70l"><div class="cen">
				<input type='button' onclick='abmF("a","")' value='Grabar' id='babmF'>
				<input type='button' onclick='limpia("sonDatosF")' value='Limpiar' id='bLimpiarF' >
				<input type='button' onclick='cancelaF()' value='Cancelar' id='bCancelarF' >
			</div></div>
			<div class="c10l">&nbsp;</div>
		</div>	
	</div><!--sonDatosF-->
	
	
	<div id="esEspere" class="container"><h6>Espere...</h6></div>	
	<div id="sonSumarios" class="container"></div>	
		
	<div id="sonDatosS">	
		<div class="subcolumns">		
			<div class="c50l" id="izqS">
			<div style="padding:20px 10px; border-right:3px solid silver;">	
			
				<label for="materia">Materia:</label><br><select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select>
				<div id="lasVoces"></div>			
				<label for="texto">Texto: </label><br><textarea id="texto" rows="10"></textarea><br>
				<span class="eti">Sumario: </span><span class="eti" id="idS"></span>
				<div class="centro">		
					<input type='button' value='Grabar' id='babmS' onClick='abmS("a","","")'>			
					<input type='button' onclick='limpia("izqS")' value='Limpiar'>
					<input type="button" onclick="cancelaS()" value="Cancelar" id="bcancelaS">
				</div>
				</div>
			</div><!--izquierdaS-->			
				
			<div class="c50l" id="derS">
			<div style="padding:20px 10px;">	
				<label for="sMetodo">Voces:</label>
				<select name="sMetodo" id="sMetodo">
					<option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option>
				</select>
				<input type="text" id="voz">
				<div class="cen">
					<input type="button" onclick="buscaVoz()" value="Buscar">
					<input type='button' onclick='limpia("derS")' value="Limpiar">
				</div>
				<div id="contador"><span id="txtCanV"></span><span id="canVoces"></span></div>
				<div id="listadoV"></div><!--listadoV-->
			</div>	
			</div><!--derechaS-->		
		</div>
	</div><!--sonDatosS-->	
</div><!--cuerpo-->

<form name="form" id="f1" method="post" action="carga.php"></form>
<div id="pie"><p>Desarrollo, Dise&ntilde;o y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->
</div><!--contenedor-->

<script language="javascript" type="text/javascript">

menuH("carga");//menu.js
sonAa()//menu.js;
//armaEncabeza(s);//menu.js

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});


/*
*/
//EVENTOS

window.onload = function(){
	$("numero").focus();
	//var ip = $('ip').innerHTML;	
	//if(ip==""){$('f1').submit(); }	
	//$('tipo').onblur = blurTipo;
//	$('tipo').onchange = blurUbica; 
	$('numero').onkeypress = soloNumeros;
//	$('numero').onkeypress = esExpte
//	$('numero').onkeyup = salta;
	$('numero').onblur = eNumero;
//	$('magistrados').onkeypress = soloLetras;
//	$('magistrados').onkeyup = salta;
//	$('libro').onkeypress = soloNumeros;
//	$('libro').onkeyup = salta;
//	$('libro').onblur = blurUbica;
//	$('fojas').onkeypress = soloNumeros;
//	$('fojas').onkeyup = salta;
//	$('fojas').onblur = blurUbica;	
	$('voz').onkeyup = salta;
	
	/*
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
	/*$('numero').onfocus = cierraLista;*/
	
}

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
	var id = o.id;	//alert(id); return;
	if(tecla==13 || tecla==9){
//		if(id=="numero"){eNumero(event); $('lanzador').focus();  }
//		if(id=="actor"){$('magistrados').focus(); }
//		if(id=="magistrados"){$('tipo').focus(); }		
//		if(id=="tipo"){$('libro').focus(); }
//		if(id=="libro"){$('fojas').focus(); }
//		if(id=="fojas"){$('web').focus(); }
//		if(id=="web"){$('babmF').focus(); }
		if(id==="voz"){buscaVoz(); } //tesauro
	}
}

function eNumero(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var numero = $('numero').value; numero = numero.trim();	
	var patron = /^(13\-[0-9]{8}\-[0-9]{1}\/[0-9]{1,2})|(13\-[0-9]{8}\-[0-9]{1}\/?[0-9]{0,2})|([0-9]{5,})$/;
	if(patron.test(numero)){
		$('sonAnteriores').innerHTML = ""; 	
		$('esAntes').style.display = "none";
		var accion = "antes";
		var sala = s; alert(sala);
		if(numero!=""){buscaFS("","",numero,"",sala,"","","","",accion); }	
	}//else{alert("Numero invalido"); $('numero').focus(); return}
}

/*
function blurTipo(event){
	var t = $('tipo').value;
	if(t=="0"){
		$('tipo').value = "S"; //alert("\nSeleccionar Tipo de Resolución.\n");
		window.setTimeout(function(){$('tipo').focus();}, 0);
	}
}
*/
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
/*
function cancelaS(idF,accion){
	limpia('izqS');	
	$('sonDatosS').style.display = "none";
	$('sonSumarios').style.display = "block";
	if(idF>0 && accion!=""){
		buscaFS(idF,"","","","","","","","",accion)
	}
}
*/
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
