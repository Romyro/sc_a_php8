<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">

<link rel="stylesheet" href="/camarasjuris/externo/css/base.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/css/tablas.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/css/formulario.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/externo/css/tesauro.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/externo/css/respuesta.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/externo/css/fuentes.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/externo/css/consultas.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/externo/css/elegidos.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/externo/css/asociados.css" type="text/css" media="all" >
<link rel="stylesheet" href="/camarasjuris/externo/css/pie.css" type="text/css" media="all" >
<link rel="stylesheet" type="text/css" href="/camarasjuris/externo/css/imprimir.css" media="print"> 
<!--<link rel="stylesheet" href="/camarasjuris/css/indemniza.css" type="text/css" media="all" >
-->

<link rel="stylesheet" href="css/respuesta.css" type="text/css" media="all" >


<!---->


<script type="text/javascript" src="/camarasjuris/funciones/ajax.js"></script>
<script type="text/javascript" src="/camarasjuris/externo/funciones/buscar.js"></script>
<script type="text/javascript" src="/camarasjuris/externo/funciones/tesauro.js"></script>
<script type="text/javascript" src="/camarasjuris/externo/funciones/elegidos.js"></script>

<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
</script>
</head>

<body>
<div id="imprimir" style="display:none; ">
	<div id="finimprime"><label>Cerrar&nbsp;&nbsp;</label><a href="#" onClick="finPrint()">|X|</a></div>
	<div id="pantalla"></div>
</div>


<div id="contenedor">
<div id="top"><h1>CONSULTAS</h1></div>
<div id="menuh">
	<ul><li><a href='#' onClick='ver("ju")'>Jurisprudencia</a></li>
		<li><a href='http://www.jus.mendoza.gov.ar/cam_juris_help/ayuda/ayuda.php' target="_blank">Ayuda</a> </li>
		<li style="display:none; "><a href='#' onClick='ver("in")'>Indemnizaciones</a></li>
		
	</ul>
</div><!--menuh-->
<div id="cuerpo">
	<h2 id="titulo"></h2>
	<div id="esSql" style="display:none; "></div>
	<div id="encontrados" style="display:none; "></div>
	

<div id="sonIndemni"><!--indemnizaciones-->
</div>
	
<div id="esJurisprudencia">
	<div id="sonDatos">
		
		<div id="sTe" style="top:100px; left:55%; "></div>
		
		<div id="dVoces" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Tesauro:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" onkeyup="busT()" id="tes" class="cfallo"></div></div>			
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tes')"></div></div>			
		</div>
		
		<div id="delTe" class="subcolumns">		
			<div class="c15l"><div class="subcr"></div></div>
			<div class="c85r"><div class="subl" id="elTe"></div></div>						
		</div>	
	
		<div id="dSum" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Libre:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="libre" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('libre')"></div></div>
		</div>
		
		<div class="subcolumns" id="dTri">
			<div class="c15l"><div class="subcr"><label>Tribunal:</label></div></div>
			<div class="c75l"><div id="esJuez" class="subc">
			    <select class="cfallo" name="select" id="tribunal">
			      <option selected="" id="cero"></option>
			      <option value="1CC1">1&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
			      <option value="1CC2">2&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
			      <option value="1CC3">3&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
			      <option value="1CC4">4&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
			      <option value="1CC5">5&deg; C&aacute;mara en lo Civil - 1&deg; Circunscripci&oacute;n Judicial</option>
				  <option value="1CM1">C&aacute;mara de Apelaciones de Familia - 1&deg; Circunscripci&oacute;n Judicial</option>
			    </select>
			</div></div>
			<div class="c10r"><div class="subcl"><input type="button" onclick="borra('tribunal')" class="x" value="X"></div></div>				
		</div>
				
		<div id="botoneraD" class="subcolumns">
			<div class="c15l"><div class="subcr"></div></div>
			<div class="c30l"><div class="subcl"><label>Mostrar: </label><select id="mostrar" class="schico"><option value="1">1</option><option value="5" selected="selected">5</option><option value="10">10</option></select></div></div>
			<div class="c55r"><div class="subcl">			
					<input id="bBuscaJ" value="Buscar"class="boton" type="button" onClick="armaSqlJ()">
					<input id="bLimpiaJ" value="Limpiar" class="boton" onclick="limpiar('ju')" type="button">					
			</div>
			</div>
		</div>
	
	</div><!--sonDatos-->
		
	<div id="esRespuesta" style="display:block; ">		
			<div class="navega" id="navega1" style="display:block ">
				<div class="subcolumns">
					<div class="c70l"><div class="subc" id="botNav1"></div></div>
					<div class="c30r"><div class="subc" id="botNeo1"></div></div>
				</div>
				<div id="info1"></div>
			</div><!-- class="navega"-->	
			
			<div id="sonFichas"></div>			
			<div class="navega" id="navega2" style="display: block;">
				<div class="subcolumns">
					<div class="c70l"><div class="subc" id="botNav2"></div></div>
					<div class="c30r"><div class="subc" id="botNeo2"></div></div>
				</div>
				<div id="info2"></div>
			</div><!-- class="navega"-->		
		<!--</div>-->
		
	</div><!--esRespuesta-->
	
	<div id="sonElegidos">
			<a onclick="elegidos(); return false" href="index.php">Ver</a>
			&nbsp;&nbsp;|&nbsp;&nbsp;
			<a onclick="limpEle(); return false" href="index.php">Limpiar</a>
			&nbsp;&nbsp;|&nbsp;&nbsp;
			<div id="elige"></div>	  
	</div><!--sonElegidos-->
	
<div id="esFSasociado"><!-- asociados.css -->
	<!--<div id="esFSCierra" class="esCierra">Cerrar&nbsp;&nbsp;<a href="#" onClick="cierraAsociado()">|X|</a></div>
	<div id="esAsociado"></div>-->
</div>
	
</div><!--esJurisprudencia-->
	

</div><!--cuerpo-->


<br>&nbsp;<br>
<div id="pie">
<div class="subcolumns coolsubcol" id="sonLinksPie">
        <div class="c33l"><div class="subcl">
			<ul><li class="titulo">Poder Judicial de Mendoza</li>
			  <li><a target="_blank" title="Organigrama" href="http://www.jus.mendoza.gov.ar/informacion/organigrama/index.htm">Organigrama</a>&nbsp;|&nbsp;
			  	<a target="_blank" title="Guía" href="http://www.jus.mendoza.gov.ar/guia/busqueda.php">Guía Judicial</a>&nbsp;|&nbsp;
				<a target="_blank" title="Notificaciones Electrónicas" href="https://notificaciones.jus.mendoza.gov.ar/user/login">Notificaciones Electrónicas.</a>&nbsp;|&nbsp;
				<a target="_blank" title="Registro de Juicios Universales" href="http://www.jus.mendoza.gov.ar/registros/rju/index.php">Juicios Universales</a>&nbsp;|&nbsp;
				<a target="_blank" title="Registro de Deudores Alimentarios Morosos" href="http://www.jus.mendoza.gov.ar/rda/consultas/index.php">Deudores Alimentarios Morosos</a>&nbsp;|&nbsp;
				<a target="_blank" title="Registro Único de Adopción" href="http://www.jus.mendoza.gov.ar/organismos/registro_adopcion/index.htm">Registro Único de Adopción</a>&nbsp;|&nbsp;
				<a target="_blank" title="Dirección de Registros Públicos" href="http://www.jus.mendoza.gov.ar/registros/drp/">Registros Públicos</a>&nbsp;|&nbsp;
				<a target="_blank" title="Sistema de Listas" href="http://www.jus.mendoza.gov.ar/listas/proveidos/ingreso.php?donde=listas.php">Sistema de Listas</a>&nbsp;|&nbsp;
				<a target="_blank" title="Movimiento Exptes." href="http://www.jus.mendoza.gov.ar/siccom/expedientes/index.php">Movimiento de Expedientes</a>&nbsp;|&nbsp;
				<a target="_blank" title="Jurisprudencia" href="http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php">Jurisprudencia</a>&nbsp;|&nbsp;
				<a target="_blank" title="Doctrina" href="http://www.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php">Doctrina</a>&nbsp;|&nbsp;
				<a target="_blank" title="Fallos Judiciales" href="http://www.jus.mendoza.gov.ar/organismos/fallos_judiciales/index.htm">Fallos Judiciales</a>&nbsp;|&nbsp;
				<a target="_blank" title="Digesto Administrativo" href="http://www.jus.mendoza.gov.ar/documental/jurisprudencia/consultas/digesto/index.php">Digesto Administrativo</a>&nbsp;|&nbsp;
				<a target="_blank" title="Novedades" href="http://www.jus.mendoza.gov.ar/novedades/novedades.php">Novedades</a>&nbsp;|&nbsp;</li>
			</ul>		
		</div></div>
        <div class="c33l"><div class="subcl">
			<ul><li><a target="_blank" title="Ministerio Público" href="http://www.jus.mendoza.gov.ar/organismos/ministerio_publico/redis/principal.htm">Ministerio Público</a>&nbsp;|&nbsp;<a target="_blank" title="Dirección de Administración" href="http://www.jus.mendoza.gov.ar/dadministracion/rf/consultas/">Administración</a>&nbsp;|&nbsp;<a target="_blank" title="Centro de Capacitación Dr. Manuel A. Sáez" href="http://www.jus.mendoza.gov.ar/organismos/centro_capacitacion/index.php">Centro de Capacitación Dr. Manuel A. Sáez</a>&nbsp;|&nbsp;<a target="_blank" title="Dirección de Inform´tica" href="http://www.jus.mendoza.gov.ar/informatica/">Dirección de Informática</a>&nbsp;|&nbsp;<a target="_blank" title="Aula Virtual" href="http://www.jus.mendoza.gov.ar/aulavirtual/index.php">Aula Virtual</a>&nbsp;|&nbsp;<a target="_blank" title="Prensa" href="http://prensa.jus.mendoza.gov.ar/">Prensa</a>&nbsp;|&nbsp;</li>
			<li class="titulo">Links de Interés</li>
			<li><a target="_blank" title="Gobierno de Mendoza" href="http://www.mendoza.gov.ar">Gobierno de Mendoza</a>&nbsp;|&nbsp;<a target="_blank" title="Honorable Cámara de Senadores" href="http://www.legislaturamendoza.gov.ar/">H. Cámara de Senadores</a>&nbsp;|&nbsp;<a target="_blank" title="H. Cámara de Diputados" href="http://www.hcdmza.gov.ar/">H. Cámara de Diputados</a>&nbsp;|&nbsp;<a target="_blank" title="Boletín Oficial" href="http://www.gobernac.mendoza.gov.ar/boletin/">Boletín Oficial</a>&nbsp;|&nbsp;<a target="_blank" title="Tribunet" href="http://tribunet.com.ar">Tribunet</a>&nbsp;|&nbsp;</li>			
			</ul>
		</div></div>
        <div class="c33r"><div class="subcr">		
			<ul>
				<li id="lsc"><a target="_blank" href="/biblioteca/listados/2012/sc_02.php">S.C.J. - Feb. 2012</a></li>
				<li id="lcc"><a target="_blank" href="/biblioteca/listados/2012/cc_02.php">Cám. Civiles - Feb. 2012</a></li>
				<li id="lot"><a target="_blank" href="/biblioteca/boletines2/varios/leyorganica.pdf">Ley Orgánica de Tribunales</a></li>
				<li id="rpj"><a target="_blank" href="/biblioteca/boletines2/varios/reglamento.pdf">Reglamento del Poder Judicial</a></li>
				<li id="paginicio"><a onclick="this.style.behavior='url(#default#homepage)';this.setHomePage('http://www.jus.mendoza.gov.ar/biblioteca/boletines2/index.php');" href="http://www.jus.mendoza.gov.ar">Hacer página de inicio</a></li>
				<li id="favoritos"><a href="#" onclick="favoritos()" title="Guardar en favoritos">Guardar en favoritos</a></li>
				<li id="mail"><a href="mailto:aeluani@jus.mendoza.gov.ar">Enviar correo</a></li>			
			</ul>		
		</div></div>
    </div>
	
	<div id="mas"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>&nbsp;-&nbsp;Colaboraci&oacute;n: <a href="mailto:macherubini@jus.mendoza.gov.ar">Mariana Cherubini</a>, <a href="mailto:cdibello@jus.mendoza.gov.ar">Carlos Di Bello</a>&nbsp;-&nbsp;Tel.:4493596</p>
	</div>
</div><!--pie-->

</div><!--contenedor-->



<script language="javascript" type="text/javascript">
// EVENTOS
window.onload = function(){	
	document.getElementById('esFSasociado').style.display = "none"; 	
	document.getElementById('esJurisprudencia').style.display = "block";
	document.getElementById('sonIndemni').style.display = "none";
}	
//FIN EVENTOS

function cierraAsociado(s){//s=id_sumario
	var id = "aso" + s; //alert(id);
	var a = document.getElementById(id);
	borraHijos(a);
	document.getElementById(id).style.display = "none";
	//document.getElementById('esFSasociado').style.display = "none";
	//document.getElementById('esFSasociado').style.visibility = "hidden";
	//id="s"+xx;
	//document.getElementById(id).focus();
	//alert("x= " + xx);
	//alert("y= " + yy);
	
}



function ocultarTodo(){
/*	document.getElementById('sonIndemniza').style.display = "none";
	document.getElementById('laIndemniza').style.display = "none";
	document.getElementById('esFallo').style.display = "none";
	document.getElementById('sonSumarios').style.display = "none";
	document.getElementById('sonDatosF').style.display = "none";
	document.getElementById('sonDatosS').style.display = "none";
	document.getElementById('esFSasociado').style.display = "none";	
	*/
}


function borra(id){
	document.getElementById(id).value = "";	
	document.getElementById(id).focus();
	return;	
}

function limpiarI(){
//Buscar clases cfallos borrar contenido
/*	var datosI= document.getElementById('sonDatosI');
	var DatosI = new Array();
	DatosI = getElementsByClass(datosI,"cfallo","*");
	var lon = DatosI.length; 
	for(i=0;i<DatosI.length;i++){
		DatosI[i].value = ""; 		
	}
	*/
}

function limpiar(t){//t:tipo, t:ju=jurisprudencia;  t:in=indemnizaciones
	//alert(t);
	switch(t){
		case "ju":
			document.getElementById('tes').value = "";
			var elTe = document.getElementById('elTe');
			borraHijos(elTe);
			document.getElementById('libre').value = "";
			document.getElementById('tribunal').value = "";
			document.getElementById('tes').focus();
	}
}



function ocultarDivs(nodo,clase){
	/*
	var datos = new Array();
	datos = getElementsByClass(nodo,clase,"*");
	var l_datos = datos.length;
	for(i=0;i<l_datos;i++){datos[i].style.display = "none"; }
	return;	
	*/
}

function mostrarDivs(nodo,clase){
	/*var datos = new Array();
	datos = getElementsByClass(nodo,clase,"*");
	var l_datos = datos.length;
	for(i=0;i<l_datos;i++){datos[i].style.display = "block"; }
	return;
	*/
}



</script>


</body>
</html>
