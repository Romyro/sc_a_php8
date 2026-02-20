<?php 
header("Location: http://www.jus.mendoza.gov.ar/camarasjuris/index5.php");
exit;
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
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">


<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >


<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/formulario.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/fuentes.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/indemniza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tesauro.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/asociados.css" type="text/css" media="all" >

<style type="text/css">
	
	.verticalgridline {
		padding-top: 27px;
	}
	.box, .handle {
		font-size: 14px;
		font-family: Arial, sans-serif;
		border: 1px solid #aaa;
	}
	.box {
		float: left;
		padding: 0px;
		width: 123px;
		height: 123px;
		margin: 5px;
		background-color: #eee;
		background-color:#FFCCFF;
		z-index: 1;
	}
	.handle {
		cursor: move;
		height: 14px;
		border-width: 0px 0px 1px 0px;
		background: #666;
		color: #eee;
		padding: 2px 6px;
		margin: 0px;
	}
	.box p {
		font-size: 12px;
		margin: 5px 5px 10px 5px;
		text-align: left;
		white-space: normal;
	}
	#boxDrag, #boxVerticalOnly, #boxHorizontalOnly, #boxRegionConstraint, 
	#boxThreshold, #boxAbsolute {
		cursor: move;
	}
	#boxAbsolute {
		position: absolute;
		bottom: 0px;
		right: 0px;
	}
	</style>
	
<link rel="stylesheet" href="/camarasjuris/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="calendario/calendar.js"></script>
<script type="text/javascript" src="calendario/calendar-es.js"></script>
<script type="text/javascript" src="calendario/calendar-setup.js"></script>


<script language="JavaScript" type="text/javascript" src="/tool-man/source/org/tool-man/core.js"></script>
<script language="JavaScript" type="text/javascript" src="/tool-man/source/org/tool-man/events.js"></script>
<script language="JavaScript" type="text/javascript" src="/tool-man/source/org/tool-man/css.js"></script>
<script language="JavaScript" type="text/javascript" src="/tool-man/source/org/tool-man/coordinates.js"></script>
<script language="JavaScript" type="text/javascript" src="/tool-man/source/org/tool-man/drag.js"></script>


<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/jueces.js"></script>
<script type="text/javascript" src="funciones/general.js"></script>
<script type="text/javascript" src="funciones/eventos.js"></script>
<!--<script type="text/javascript" src="funciones/movible.js"></script>-->
<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>

<script language="JavaScript"><!--
/*
window.onload = function() {
	var group
	var coordinates = ToolMan.coordinates()
	var drag = ToolMan.drag()

	var boxDrag = document.getElementById("boxDrag")
	drag.createSimpleGroup(boxDrag)

	var boxVerticalOnly = document.getElementById("boxVerticalOnly")
	group = drag.createSimpleGroup(boxVerticalOnly)
	group.verticalOnly()

	var boxHorizontalOnly = document.getElementById("boxHorizontalOnly")
	group = drag.createSimpleGroup(boxHorizontalOnly)
	group.horizontalOnly()

	var boxRegionConstraint = document.getElementById("boxRegionConstraint")
	group = drag.createSimpleGroup(boxRegionConstraint)
	var origin = coordinates.create(0, 0)
	group.addTransform(function(coordinate, dragEvent) {
		var originalTopLeftOffset = 
				dragEvent.topLeftOffset.minus(dragEvent.topLeftPosition)
		return coordinate.constrainTo(origin, originalTopLeftOffset)
	})

	var boxThreshold = document.getElementById("boxThreshold")
	group = drag.createSimpleGroup(boxThreshold)
	group.setThreshold(25)

	var boxHandle = document.getElementById("boxHandle")
	group = drag.createSimpleGroup(boxHandle, document.getElementById("handle"))

	var boxAbsolute = document.getElementById("boxAbsolute")
	group = drag.createSimpleGroup(boxAbsolute)
	group.verticalOnly()
	group.addTransform(function(coordinate, dragEvent) {
		var scrollOffset = coordinates.scrollOffset()
		if (coordinate.y < scrollOffset.y)
			return coordinates.create(coordinate.x, scrollOffset.y)

		var clientHeight = coordinates.clientSize().y
		var boxHeight = coordinates._size(boxAbsolute).y
		if ((coordinate.y + boxHeight) > (scrollOffset.y + clientHeight))
			return coordinates.create(coordinate.x, 
					(scrollOffset.y + clientHeight) - boxHeight)

		return coordinate
	})
}
*/
//-->
</script>
<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
</script>
</head>

<body><div id="contenedor">

<div id="top"><h1><span id="nombreTri"></span></h1></div>
<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span>&nbsp;&nbsp;</div>
<div id="menuh">
	<ul><li><a href='#' onClick='menu("j")'>Juriprudencia</a></li>
		<li><a href='#' onClick='menu("i")'>Indemnizaciones</a></li>
	</ul>
</div><!--menuh-->
	
<div id="cuerpo">
	<h2 id="titulo"></h2>
	<div id="esSql"></div>
	
	<div id="sonIndemniza">
	<div id="sonDatosI" >			
		<div id="dNumI" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="numeroI" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('numeroI')"></div></div>				
		</div>
		
		<div id="dFecI" class="subcolumns">			
			<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" readonly="" id="fechaI" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value=".." class="x" id="lanzadorI"></div></div>
		</div>		
			
		<div id="dCarI" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="caratulaI" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('caratulaI')"></div></div>				
		</div>
			
		<div id="dCasI" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Caso:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="casoI" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('casoI')"></div></div>				
		</div>
		
		<div id="dWebI" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Web:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="wwwI" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('wwwI')"></div></div>				
		</div>
		
		<div id="dMasI" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div>
			<div class="c19l"><div class="subc"><label>Edad</label><br><input type="text" id="edadI" class="cfallo"></div></div>
			<div class="c19l"><div class="subc"><label>Sexo</label><br><select id="sexoI"><option value=""></option><option value="F">F</option><option value="M">M</option></select></div></div>
			<div class="c19l"><div class="subc"><label>Porcentaje</label><br><input type="text" id="porcentajeI" class="cfallo"></div></div>
			<div class="c19l"><div class="subc"><label>Monto</label><br><input type="text" id="montoI" class="cfallo"></div></div>		
		</div><!--dMasI-->
		
		<div id="botoneraI" class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c85r"><div class="subc">			
					<input id="babmI" value="Grabar"class="boton" type="button">
					<input id="bLimpiarI" value="Limpiar" class="boton" onclick="limpiar('i')" type="button">
					<input id="bCancelarI" value="Cancelar" class="boton" onClick="cancelarI()" type="button">
			</div>
			</div>
		</div>
			
	</div><!--sonDatosI-->		
	<div id="laIndemniza">
		<div id="esIndemnizaF">
		</div>
	</div>
	</div><!--Indemnizaciones-->

<!--esFallo-->				
	<div id="esFallo">
		<div id="menuF" class="lineaTop">
			<ul><li><a id="lmod" href="#" onClick="editaF()" >Modificar Fallo</a></li>
				<li><a id="leli" href="#" onclick="eliminaF()" >Eliminar Fallo</a></li>
				<li><a href="#" onClick="menu('a')">Cancelar</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="elFallo"></div>
	</div><!-- id="esFallo" -->
	
<!--sonDatosF-->
	<div id="sonDatosF">
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="numero" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('numero')"></div></div>				
		</div>
		
		<div id="dFec" class="subcolumns">			
			<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="fecha" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value=".." class="x" id="lanzador"></div></div>
		</div>	
		
		<div id="dCar" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="caratula" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('caratula')"></div></div>				
		</div>
		
		<div id="dJuez" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Juez:</label></div></div>
			<div class="c75l"><div class="subc" id="esJuez">
			    <select id="juez" name="select" class="cfallo">
			      <option id="cero" selected></option>
			      <option id="uno" value="">uno</option>
			      <option id="dos" value="">dos</option><option id="tres" value="">tres</option>
			    </select>
			</div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('juez')"></div></div>				
		</div>
		
		<div id="dUbi" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Ubicaci&oacute;n:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="ubicacion" class="cfallo"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('ubicacion')"></div></div>												
		</div>
		
		<div id="dWeb" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>www:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="www" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('www')"></div></div>				
		</div>
		
		
		<div id="botoneraF" class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c85r"><div class="subc">			
					<input id="babmF" value="Grabar"class="boton" type="button">
					<input id="bLimpiarF" value="Limpiar" class="boton" onclick="limpiar('f')" type="button">
					<input id="bCancelarF" value="Cancelar" class="boton" onClick="cancelarF()" type="button">
			</div>
			</div>
		</div>
		
	</div><!--sonDatosF-->	

	
	<div id="sonDatosS">
		<div id="dMantiene" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Mantiene:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="id_mantiene" value="id_sumario mantiene" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input id="b_modi" type="button" value="B" class="" onclick="buscaS()"></div></div>
		</div>
	
		<div id="dModifica" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Modifica:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="id_modifica" value="id_sumario modifica" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('id_modifica')"></div></div>
		</div>
				
		<div id="sTe" style="top:100px; left:55%; "></div>

		
		<div id="dVoces" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Voces:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" onkeyup="busT()" id="tes" class="cfallo"></div></div>			
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tes')"></div></div>			
		</div>
		
		<div id="delTe" class="subcolumns">		
			<div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div>
			<div class="c85r"><div class="subl" id="elTe"></div></div>						
		</div>
	
		<div id="dSum" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Texto:</label></div></div>
			<div class="c75l"><div class="subc"><textarea id="texto" cols="" rows="" class="cfallo"></textarea></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('sumario')"></div></div>
		</div>
	
		<div id="dIdS" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Sumario:</label></div></div>
			<div class="c75l"><div class="subcl"><label id="idS"></label></div></div>
			<div class="c10r"><div class="subcl">&nbsp;</div></div>
		</div>
	
		<div id="botoneraS" class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c85r"><div class="subc">			
					<input id="babmS" value="Grabar" class="boton" type="button">
					<input id="bLimpiarS" value="Limpiar" class="boton" onclick="limpiar('s')" type="button">
					<input id="bCancelarS" value="Cancelar" class="boton" onclick="cancelarS()" type="button"></div></div>
		</div>
	</div><!--sonDatosS-->	
	
	<div id="sonSumarios">
		<div id="menuS" class="lineaTop">
			<ul><li><a id="lneoS" href="#" onClick="lneoS()" >Cargar Nuevo Sumario</a></li>
				<li><a id="lmantieneS" href="#" onClick="mantieneS()" >Mantiene Criterio de</a></li>
				<li><a id="lmodificaS" href="#" >Modifica Criterio de</a></li>
				<li><a href="#" onClick="">Cancelar</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="losSumarios"></div>
	</div><!--sonSumarios-->
	
	
	<div id="esFSasociado"> <!-- asociados.css -->
		<div class="esCierra"><label>Cerrar</label>&nbsp;&nbsp;<a href="#" onClick="cierraAsociado()">|X|</a></div>
		<div id="esAsociado">
			<div >Esto es una prueba</div>
		</div>
	</div>
	
	<!--
	<div id="boxDrag" class="box">
		<p>drag to move</p>
	</div>
	
	<div id="boxHandle" class="box">
		<div id="handle" class="handle">&nbsp;</div>
		<p>drag handle to move</p>
	</div>
	<div id="boxVerticalOnly" class="box">
		<p>drag to move</p>
		<p>vertical constraint</p>
	</div>
	<br style="clear: left;"/>
	<div id="boxHorizontalOnly" class="box">
		<p>drag to move</p>
		<p>horizontal constraint</p>
	</div>
	<div id="boxRegionConstraint" class="box">
		<p>drag to move</p>
		<p>contrained to region</p>
	</div>
	<div id="boxThreshold" class="box">
		<p>drag to move</p>
		<p>exaggerated drag threshold</p>
	</div>
	-->
</div><!--cuerpo-->

<!--
<div id="boxAbsolute" class="box">
	<p>drag to move</p>
	<p>absolutely positioned, constrained vertically and
	within visible area</p>
</div>
-->
	
	
<div id="pie">Copyright © Site name, 20XX</div><!--pie-->

</div><!--contenedor-->

<script language="javascript" type="text/javascript">
Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

Calendar.setup({
inputField : "fechaI", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzadorI" // el id del botón que lanzará¡ el calendario
});

// EVENTOS
window.onload = function (){	
	verTribunal("1CC1"); //jueces.js
	ocultarTodo();
	document.getElementById('numero').onkeypress = soloNumeros;
	document.getElementById('fecha').onkeypress = valeFecha;
	document.getElementById('numeroI').onkeypress = soloNumerosI;
}	

//var theRoot   = document.getElementById("sTe");
//var theHandle = document.getElementById("sTe");
//Drag.init(theHandle, theRoot);
//Drag.init(document.getElementById("sTe"));
	//
	/*
	
	
	document.getElementById('caratula').onkeypress = siguiente;
	document.getElementById('juez').onkeypress = siguiente;
	document.getElementById('ubicacion').onkeypress = siguiente;
	document.getElementById('www').onkeypress = siguiente;
	
	document.getElementById('numeroI').onkeypress = soloNumeros;
	document.getElementById('numeroI').onblur  = verNumeros;
	document.getElementById('caratulaI').onkeypress = siguiente;
	document.getElementById('casoI').onkeypress = siguiente;
	document.getElementById('wwwI').onkeypress = siguiente;
	document.getElementById('edadI').onkeypress = siguiente;
	document.getElementById('sexoI').onkeypress = siguiente;
	document.getElementById('porcentajeI').onkeypress = siguiente;
	document.getElementById('montoI').onkeypress = siguiente;
	*/

	
/*	//menuh.js
	document.getElementById('lDoctrinas').onclick = function(){mhSeleccion("doc")}
*/
//FIN EVENTOS

function cierraAsociado(){
/*	var a = document.getElementById('esAsociado');
	borraHijos(a);
	document.getElementById('esFSasociado').style.display = "none";
	document.getElementById('esFSasociado').style.visibility = "hidden";
	*/
}


function cancelar(){
/*	limpiarTodo();
	ocultarTodo();
	return;
*/
}

function ocultarTodo(){
	document.getElementById('sonIndemniza').style.display = "none";
	document.getElementById('laIndemniza').style.display = "none";
	document.getElementById('esFallo').style.display = "none";
	document.getElementById('sonSumarios').style.display = "none";
	document.getElementById('sonDatosF').style.display = "none";
	document.getElementById('sonDatosS').style.display = "none";
	document.getElementById('esFSasociado').style.display = "none";	
}

function limpiarTodo(){
	/*document.getElementById('titulo').innerHTML = "";
	//contenido de formularios
	limpiarF();
	limpiarS();
	limpiarI();
	//contenido de datos no formularios
	var f = document.getElementById('elFallo');
	//borraHijos(f); //ajax.js
	var s = document.getElementById('losSumarios');
	//borraHijos(s); //ajax.js*/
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

function limpiar(t){//t:tipo, t:f=fallo;  t:s=sumario; t:i=indemnizaciones
//Buscar clases cfallos borrar contenido
	var datos= "";
	switch(t){
		case "f": datos = document.getElementById('sonDatosF'); break;
		case "s": datos = document.getElementById('sonDatosS');
			var elTe = document.getElementById('elTe');
			borraHijos(elTe); //ajax.js
			var sTe = document.getElementById('sTe');
			borraHijos(sTe);
		break;		
		case "i": datos = document.getElementById('sonDatosI'); break;
	}	
	
	var Datos = new Array();
	Datos = getElementsByClass(datos,"cfallo","*");
	var lon = Datos.length; 
	for(i=0;i<Datos.length;i++){
		Datos[i].value = ""; 		
	}
	
	var disp = ""
	if(t=="f"){
		disp = document.getElementById('sonDatosF').style.display;
		if(disp=="block"){document.getElementById('numero').focus(); }
	}
	if(t=="s"){
		disp = document.getElementById('sonDatosS').style.display;
		if(disp=="block"){document.getElementById('tes').focus(); }
	}	
	if(t=="i"){
		disp = document.getElementById('sonDatosI').style.display;
		if(disp=="block"){document.getElementById('numeroI').focus(); }
	}
	return;
}

function limpiarS(){
/*	var elTe = document.getElementById('elTe');
	borraHijos(elTe); //ajax.js
	var sTe = document.getElementById('sTe');
	borraHijos(sTe);
	document.getElementById('tes').value = "";
	document.getElementById('texto').value = "";
	document.getElementById('id_mantiene').value = "";
	document.getElementById('id_modifica').value = "";
	*/
}

function cancelarI(){
/*	limpiarI();
	document.getElementById('Indemnizaciones').style.display = "none";*/
}

function cancelarF(){
/*	limpiarF();
	document.getElementById('sonDatosF').style.display = "none";
	document.getElementById('esFallo').style.display = "block";
	document.getElementById('sonSumarios').style.display = "block";
	document.getElementById('menuS').style.display = "block";
	document.getElementById('losSumarios').style.display = "block";*/
}

function cancelarS(){
	limpiar("s");
	document.getElementById('sonDatosS').style.display = "none";
	document.getElementById('esFallo').style.display = "block";
	document.getElementById('sonSumarios').style.display = "block";
	document.getElementById('menuS').style.display = "block";
	document.getElementById('losSumarios').style.display = "block";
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
