<?php //header("Location: http://www.jus.mendoza.gov.ar/camarasjuris/index5.php"); exit; ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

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
<link rel="stylesheet" href="css/respuesta.css" type="text/css" media="all" >
<link rel="stylesheet" href="/corte2/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="/corte2/calendario/calendar.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-setup.js"></script>

<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>
<script type="text/javascript" src="funciones/eventos.js"></script>
<script type="text/javascript" src="funciones/flotante.js"></script>
<script type="text/javascript" src="funciones/busquedas.js"></script>

<!--

<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
if(/MSIE 7/i.test(navigator.userAgent)) {ieVer=7;}
if(/MSIE 8/i.test(navigator.userAgent)) {ieVer=8;}
</script>

-->
</head>

<body>
<div id="contenedor">
<div id="top">
	<div class="subcolumns">
		<div class="c20l"><div class="subc"><img src="/corte2/interno/images/escu_bco_negro.gif" class="escudo"></div></div>
		<div class="c80r"><div class="subc">
		<h1>JURISPRUDENCIA | CONSULTAS</h1>
		<h2>PODER JUDICIAL DE MENDOZA</h2>
		<h3>SUPREMA CORTE DE JUSTICIA - SALA UNO</h3></div></div>
	</div>
	<div></div>
</div>

<div id="menuh"><a id="top" name="top"></a>
	<ul><li><a href='/corte2/interno/index.php' target="_self" >Jurisprudencia</a></li>
	<li><a href="index.php" title="Consultas" id="focus" >Consultas</a></li>
	<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="TESAURO" target="_blank">Tesauro</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">

	
<!--sonDatosF-->
	<div id="sonDatosF">		
		<div id="dTes" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Tesauro:</label></div></div>
			<div class="c75l"><div class="subcl"><input type="text" id="voces"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('voces')"></div></div>				
		</div>		
		
		<div id="dElTe" class="subcolumns" >
			<div class="c15l"><div class="subcr"></div></div>
			<div class="c75l"><div class="subcl" id="lasVoces"></div></div>
			<div class="c10r"><div class="subcl"></div></div>
		</div>
		
		<div id="dLib" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Libre:</label></div></div>
			<div class="c75l"><div class="subcl"><input type="text" id="libre"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('libre')"></div></div>				
		</div>		
		
		<div id="dMat" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Materia:</label></div></div>
			<div class="c75l"><div class="subcl"><select id="materia">
                      <option value="0">Seleccionar...</option>
                      <option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option>
                      <option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
                      <option value="DERECHO CIVIL">DERECHO CIVIL</option>
                      <option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option>
                      <option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>
                      <option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option>
                      <option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option>
                      <option value="DERECHO MINERO">DERECHO MINERO</option>
                      <option value="DERECHO PENAL">DERECHO PENAL</option>
                      <option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>
                      <option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option>
                      <option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>
                      <option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option>
                      <option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>
                      <option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option>
                      <option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>
                      <option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>
                      <option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>
                      <option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>
                    </select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('materia')"></div></div>				
		</div>
		
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subcl"><input type="text" id="numero"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('numero')"></div></div>				
		</div>
		
		<div id="dCar" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
			<div class="c75l"><div class="subcl"><input type="text" id="caratula"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('caratula')"></div></div>				
		</div>
		
		<div id="dJuez" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Preopinante:</label></div></div>
			<div class="c75l"><div class="subcl" id="esJuez"><input type="text" id="juez">			</div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('juez')"></div></div>	
		</div>
		
		<div id="dFec" class="subcolumns">			
			<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
			<div class="c75l"><div class="subcl"><select id="cota"><option value="0">Seleccionar...</option><option value="=">Igual</option><option value="&lt;=">Anterior</option><option value="&gt;=">Posterior</option></select><input type="text" id="fecha" disabled><input type="button" value=".." class="x" id="lanzador"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('fecha')"></div></div>
		</div>		
		
		<div id="dUbi" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Ubicaci&oacute;n:</label></div></div>
			<div class="c75l"><div class="subcl"><select id="ubica"><option value="0">Seleccionar...</option><option value="A">Libro de Autos</option><option value="S">Libro de Sentencias</option></select><label>&nbsp;&nbsp; Libro: </label><input type="text" id="libro" maxlength="4"><label>&nbsp;&nbsp; Fojas: </label><input type="text" id="fojas" maxlength="3"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('ubica')"></div></div>												
		</div>	
	
		<div id="dTip" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Tipo:</label></div></div>
			<div class="c75l"><div class="subcl"><select id="tipo"><option value="0" selected="">Seleccionar...</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tipo')"></div></div>				
		</div>
		
		<div id="botoneraF" class="subcolumns">
			<div class="c100l"><div class="subc"><br>		
                <input id='bBuscar' value='Buscar' class='boton' type='button' onClick='validar()'>              
              <input id="bLimpiar" value="Limpiar" class="boton" onClick="limpiar('d')" type="button">
			</div></div>
		</div><!--botoneraF-->					
	</div><!--sonDatosF-->				
	
	<div id="esRespuesta">				
		<div id="navega1" class="subcolumns">
			<div class="c70l"><div id="botNav1" class="subcl"></div></div>
			<div class="c30r"><div id="botNeo1" class="subcr"></div></div>
		</div>		
		<div id="info1" class="info"></div>				
		<div id="sonFichas"></div>
		<div id="navega2" class="subcolumns">			
			<div class="c70l"><div id="botNav2" class="subcl"></div></div>
			<div class="c30r"><div id="botNeo2" class="subcr"></div></div>
		</div>		
		<div id="info2" class="info"></div>					
	</div><!--esRespuesta-->
	<div id="esGif">Buscando&nbsp;&nbsp;<img alt="Buscando..." src="imagenes/103.gif"></div>
	
	<div id="esSql"></div>
	<div id="encontrados">0</div>
	
	
	
	
	
</div><!--cuerpo-->

<div id="pie"><p>Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202&nbsp;&nbsp;</p></div>

<div id="flotaTe">
	<div id="cierraTe" onMouseDown="dragStart(event, 'flotaTe')";><span class="cierre">Cerrar&nbsp;</span><a href="#" onclick="cierraT()">|X|</a></div><!--cierraTe-->
	<div id="listaTe"></div><!--listaTe-->
</div><!--flotaTe-->



</div><!--contenedor-->
<script language="javascript" type="text/javascript">
Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

// EVENTOS
window.onload = function(){		
	$('voces').onkeypress = letnumsinacento;
	$('voces').onkeyup = function(event){
		var v = $('voces').value;
		var lv = v.length;
		if(lv > 2){buscaVoz(); } //tesauro.php
	}
	$('libre').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('materia').focus(); }
	}
	$('materia').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('numero').focus(); }
	}
	$('numero').onkeypress = soloNumeros;
	$('caratula').onkeypress = letnumsinacento;
	$('juez').onkeypress = letras;	
	$('cota').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('lanzador').focus(); }
	}
	$('ubica').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('libro').focus(); }
	}
	$('libro').onkeypress = soloNumeros;	
	$('fojas').onkeypress = soloNumeros;

}
//FIN EVENTOS

function borra(id){
	if(id=="materia"){$(id).value = "0"; }
	if(id=="tipo"){$(id).value = "0"; }
	if(id=="ubica"){
		$('ubica').value = "0"; 
		$('libro').value = "";
		$('fojas').value = "";
	}
	else{$(id).value = ""; }
	$(id).focus();
	if(id=="fecha"){
		$(id).value = ""; 
		$('cota').value = "0"; 
		$('cota').focus(); 
	}	
	return;	
}

function limpiar(t){//t:tipo, t:d=datos a buscar; 
	switch(t){
		case "d": 			
			$('voces').value = "";
			$('libre').value = "";
			$('materia').value = "0";
			$('tipo').value = "0";
			$('numero').value = "";
			$('caratula').value = "";
			$('juez').value = "";
			$('cota').value = "0";
			$('fecha').value = "";
			$('ubica').value = "0"; 
			$('libro').value = "";
			$('fojas').value = "";
			$('lasVoces').innerHTML = "";
			$('listaTe').innerHTML = "";
			$('flotaTe').style.display = "none";
		break;		
	}		
	return;
}



</script>

</body>
</html>
