<?php
header("Location: https://www2.jus.mendoza.gov.ar/jur/interno/administrar/subir.php"); exit;
session_start();
header('Content-Type: text/html; charset=UTF-8');

/*
if(isset($_SESSION['permiso']) && $_SESSION['permiso']=="si") {
	$usuario = $_SESSION['user'];
	$ip = $_SESSION['ip'];
	$acceso = $_SESSION['acceso'];	
}else{
	header('Location: http://www2.jus.mendoza.gov.ar/corte/interno/salaunoe/login.php');
	exit;
}*/
//print_r($_SESSION);

?>
<?php
//echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
//exit; //header("Location: http://www2.jus.mendoza.gov.ar/camarasjuris/index5.php"); exit; 
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<?php 
include('funciones/ip.php');
$ip = getRealIpAddr();
?>
<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/formulario.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tesauro.css" type="text/css" media="all" >

<link rel="stylesheet" href="/corte2/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="/corte2/calendario/calendar.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-setup.js"></script>

<!-- -->
<script type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/listado.js"></script>
<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/subir.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/rechazados.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>

<!--<script type="text/javascript" src="funciones/jueces.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>	

<script type="text/javascript" src="funciones/eventos.js"></script>
<script type="text/javascript" src="funciones/menu.js"></script>
<script type="text/javascript" src="funciones/busquedas.js"></script>
<script type="text/javascript" src="funciones/movible.js"></script>

<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
if(/MSIE 7/i.test(navigator.userAgent)) {ieVer=7;}
if(/MSIE 8/i.test(navigator.userAgent)) {ieVer=8;}
</script>-->
<script language="javascript" type="text/javascript">
var criterios=["NO HAY JURISPRUDENCIA","DOCTRINA UNICA","AUTONOMIA O AUTOSUFICIENCIA","GENERALIDAD","ABSTRACCION","HECHOS RELEVANTES","BREVEDAD Y CONCISION","FIDELIDAD","SUMARIO TEXTUAL","TITULOS"];

</script>
</head>

<body>
<div id="contenedor">
<div id="top">
	<!--<img src="images/escu_bco_negro.gif" class="escudo">-->
	<div id="nombreTri">Suprema Corte</div>
	<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip; ?></span>&nbsp;&nbsp;</div>

</div>




<div id="menuh"><a id="top" name="top"></a>
	<ul><li><a href='listado.php' title="Administrar" id="focus" target="_self">Administrar</a>
	</li>
	<li><a href='/corte2/externo/index.php' title="Consultas" target="_blank">Consulta Interna</a></li>
	<li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Consultas" target="_blank">Consulta Externa</a></li>
	<li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="Tesauro" target="_blank">Tesauro</a></li>
	<li><a href="/corte2/interno/pautas.php" title="Pautas" target="_blank">Pautas para Sumariar</a></li>	
	<li><a href='rechazados.php' title="Pautas" target="_blank">Rechazados</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">

	
	<div id="esRechazado" class="subcolumns">
		<div id="sonMotivos" class="c30l"><div class="motEstilo">
			<h6>MOTIVOS DEL RECHAZO</h6><br>
			<input type="checkbox" id="NO HAY JURISPRUDENCIA" value="NO HAY JURISPRUDENCIA"> <label>No Hay Jurisprudencia</label><br>
			<input type="checkbox" id="DOCTRINA UNICA" value="DOCTRINA UNICA"> <label>Doctrina &Uacute;nica</label><br>
			<input type="checkbox" id="AUTONOMIA O AUTOSUFICIENCIA" value="AUTONOMIA O AUTOSUFICIENCIA">  <label>Autonom&iacute;a o Autosuficiencia</label><br>
			<input type="checkbox" id="GENERALIDAD" value="GENERALIDAD"> <label>Generalidad</label><br>
			<input type="checkbox" id="ABSTRACCION" value="ABSTRACCION"> <label>Abstraci&oacute;n</label><br>
			<input type="checkbox" id="HECHOS RELEVANTES" value="HECHOS RELEVANTES"> <label>Hechos Relevantes</label><br>
			<input type="checkbox" id="BREVEDAD Y CONCISION" value="BREVEDAD Y CONCISION"> <label>Brevedad y Concisi&oacute;n</label><br>
			<input type="checkbox" id="FIDELIDAD" value="FIDELIDAD"> <label>Fidelidad</label><br>
			<input type="checkbox" id="SUMARIO TEXTUAL" value="SUMARIO TEXTUAL"> <label>Sumario Textual</label><br>
			<input type="checkbox" id="TITULOS" value="TITULOS"> <label>T&iacute;tulos</label><br><br>
			
			<input type="button" id="bAceptarC" value="Grabar" class="boton" onclick="aceptarCri()">
			<input type="button" id="bCancelarC" value="Cancelar" class="boton" onclick="limpiarCheck()">
			</div><!--motEstilo-->
			</div><!--sonMotivos-->
		
		<div class="c70r" id="lista"></div>
	
	</div><!--esRechazado-->
	
	


<!--sonDatosF-->
	<div id="esBuscaFS">
		<div id="dEst" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Estado:</label></div></div>
			<div class="c75l"><div class="subc"><select id="estado" ><option selected="" value="0">Seleccionar</option><option value="1">Subidos a Base Externa</option><option value="2">No cumple Requisitos</option><option value="3">Sin Revisar</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('estado')"></div></div>				
		</div>
		
		<div id="dSal" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Sala:</label></div></div>
			<div class="c75l"><div class="subc"><select id="salas" ><option selected="" value="0">Seleccionar</option><option value="1">Sala 01</option><option value="2">Sala 02</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('salas')"></div></div>				
		</div>
				
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="numero" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('numero')"></div></div>				
		</div>
		
		<div id="dFec" class="subcolumns">			
			<div class="c15l"><div class="subcr"><label>Mes:</label></div></div>
			<div class="c75l"><div class="subc"><select id="mes"><option value="0"></option><option value="01">Ene</option><option value="02">Feb</option><option value="03">Mar</option><option value="04">Abr</option><option value="05">May</option><option value="06">Jun</option><option value="07">Jul</option><option value="08">Ago</option><option value="09">Sep</option><option value="10">Oct</option><option value="11">Nov</option><option value="12">Dic</option></select> <label>A&ntilde;o: </label> <input id="aaaa" type="text" size="4" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('mes')"></div></div>
		</div>	
		
		<div class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c75l"><div class="subc">			
              <input id='bBuscarFS' value='Buscar' class='boton' type='button' onClick='buscarFS()'>
			  <input id="bLimpiarFS" value="Limpiar" class="boton" type="button" onClick="limpiarFS()">              
			</div></div>
			<div class="c10l"><div class="subcr">&nbsp;</div></div>
		</div><!--botoneraF-->		
	</div><!--esBuscaFS-->			
	
	<div id="esGif">Procesando&nbsp;&nbsp;<img alt="Procesando..." src="images/espere.gif"></div>
	
	<div id="esListado"></div>

	<div id="esSql"></div> <div id="encontrados"></div>
	
	<div id="sonDatosF">
		<div class="subcolumns" id="dTip">
			<div class="c15l"><div class="subcr"><label>Tipo:</label></div></div>
			<div class="c75l"><div class="subc"><select id="tipo"><option value="0" selected="">Seleccionar</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('tipo')" class="x" value="X"></div></div>				
		</div>
		
		<div class="subcolumns" id="dNum">
			<div class="c15l"><div class="subcr"><label>Número:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" class="cfallo" id="expediente"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('expediente')" class="x" value="X"></div></div>				
		</div>
		
		<div class="subcolumns" id="dFec">			
			<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" class="cfallo" id="fecha"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" id="lanzador" class="x" value=".."></div></div>
		</div>	
		
		<div class="subcolumns" id="dCar">
			<div class="c15l"><div class="subcr"><label>Carátula:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" class="cfallo" id="caratula"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('caratula')" class="x" value="X"></div></div>				
		</div>
		
		<div class="subcolumns" id="dJuez">
			<div class="c15l"><div class="subcr"><label>Juez:</label></div></div>
			<div class="c75l"><div id="esJuez" class="subc"><input type="text" class="cfallo" id="juez">			</div></div>
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('juez')" class="x" value="X"></div></div>				
		</div>
		
		<div class="subcolumns" id="dLib">
			<div class="c15l"><div class="subcr"><label>Libro:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" maxlength="4" class="cfallo" id="libro"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('libro')" class="x" value="X"></div></div>												
		</div>
		
		<div class="subcolumns" id="dFoj">
			<div class="c15l"><div class="subcr"><label>Fojas:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" maxlength="3" class="cfallo" id="fojas"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('fojas')" class="x" value="X"></div></div>												
		</div>
		
		<div class="subcolumns" id="dUbi">
			<div class="c15l"><div class="subcr"><label>Ubicación:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" class="cfallo" id="ubicacion"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" class="x" value="X"></div></div>												
		</div>
		
		<div class="subcolumns" id="dWeb">
			<div class="c15l"><div class="subcr"><label>Web:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" class="cfallo" id="www"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('www')" class="x" value="X"></div></div>				
		</div>		
		
		<div class="subcolumns" id="botoneraF">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c75l"><div class="subc">			
              <input type="button" class="boton" value="Grabar" id="babmF">              
              <input type="button" class="boton" value="Limpiar" id="bLimpiarF">             
              <input type="button" class="boton" value="Cancelar" id="bCancelarF" onClick="mostrarSolo('');">			  
			</div></div>
			<div class="c10l"><div class="subcr">&nbsp;</div></div>
		</div><!--botoneraF-->		
	</div><!--sonDatosF-->
	
	
	<div id="esFallo">
		<div class="lineaTop" id="menuF">
			<ul><li><a href="#" onClick="cancelarFS()">Cancelar</a></li>
			<li><a href="#">Eliminar Fallo</a></li>
			<li><a href="#" onClick="editaF()">Modificar Fallo</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="elFallo"></div>
	</div><!--esFallo-->
	
	
	<div id="sonSumarios">
		<!--<div id="menuS">
			<ul><li><a href="#" id="lneoS">Cargar Nuevo Sumario</a></li></ul>
		</div>	-->
		<div id="losSumarios"></div>		
	</div><!--sonSumarios-->
	
	
	<div id="sonDatosS">
	<div class="subcolumns">		
		<div class="c50l" id="izquierdaS">				
			<div class="subcolumns" id="dMateria">
				<div class="c100l"><div class="subcl"><label>Materia:</label><br>			
				<select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select>
				</div></div>
			</div><!--dMateria-->
			
			<div id="lasVoces"></div><!--lasVoces-->
			
			<div class="subcolumns" id="dSum">
				<div class="c100l"><div class="subcl"><label>Texto:</label><br>
				<textarea class="cfallo" rows="" cols="" id="texto"></textarea></div></div>
			</div><!--dSum-->	
			
			<div class="subcolumns" id="dIdS">
				<div class="c15l"><div class="subcr"><label>Sumario:</label></div></div>
				<div class="c75l"><div class="subcl"><label id="idS"></label></div></div>
				<div class="c10r"><div class="subcl">&nbsp;</div></div>
			</div><!--dIdS-->
			
			<div class="subcolumns" id="botoneraS"><div class="c100l"><div class="subc">		
			  <input type="button" class="boton" value="Grabar" id="babmS">			
			  <input type="button" onclick="limpiarSum()" class="boton" value="Limpiar" id="bLimpiarS">
				<input type="button" onclick="cancelarSum()" class="boton" value="Cancelar" id="bCancelarS">
			</div></div></div><!--botoneraS-->		
		</div><!--izquierdaS-->
		
		<div class="c50r" id="derechaS">		
			<div class="subcolumns" id="dVoces">
				<div class="c100l"><div class="subcl"><label>Voces:</label><br><select name="sMetodo" size="1" id="sMetodo"><option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option></select><br><input type="text" class="cfallo" id="voz"></div></div>			
			</div><!--dVoces-->
					
			<div class="subcolumns">
				<div class="c100l"><div class="subc">
					<input type="button" onclick="buscaVoz()" value="Buscar" class="boton">
					<input type="button" onclick="limpiaT()" value="Limpiar" class="boton"> 
				</div></div>			
			</div>
					
			<div id="contador"><span id="txtCanV"></span><span id="canVoces"></span></div>
			<div id="listadoV"></div>
		</div><!--derechaS-->		
	</div><!--subcolumns-->
	</div><!--sonDatosS-->
	
	
	
	
	
	
			
</div><!--cuerpo-->
<form action="loguin.php" method="post" id="f1" name="form"></form>
<div id="pie">	
		 <p>Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202&nbsp;&nbsp;</p>
	</div>

</div>
</div><!--contenedor-->
<script language="javascript" type="text/javascript">

Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

// EVENTOS
window.onload = function(){	
	nuevaConsulta();
	//$('numero').onkeypress = soloNumeros;
}();


function cancelarSum(){
	limpiarSum();
	mostrarSolo("");
	$('esFallo').style.display = "block";
	$('sonSumarios').style.display = "block";
}

function limpiarSum(){
	$('materia').value = "0";
	borraHijos($('lasVoces'));
	$('texto').value = "";
	limpiaT(); //tesauro.js
}

function nuevaConsulta(){
	limpiaTodo();
	mostrarSolo($('esBuscaFS'));
}


function limpiaTodo(){
	$('esSql').innerHTML = "";
	$('encontrados').innerHTML = "";
	borraHijos($('esListado'));
	borraHijos($('elFallo'));
	borraHijos($('losSumarios'));
	limpiarSum();
	return;
}


function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var patron = /^[0-9\-\/]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
	return patron.test(te);	
}






</script>

</body>
</html>
