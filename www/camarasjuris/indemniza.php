<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<?php 
include('funciones/ip.php');
$ip = getRealIpAddr();
?>
<title>INDEMNIZACIONES</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >

<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/formulario.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/fuentes.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/indemniza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/box.css" type="text/css" media="all" >
<!--
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tesauro.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/asociados.css" type="text/css" media="all" >

<link rel="stylesheet" href="/camarasjuris/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="calendario/calendar.js"></script>
<script type="text/javascript" src="calendario/calendar-es.js"></script>
<script type="text/javascript" src="calendario/calendar-setup.js"></script>
-->
<!--
<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/general.js"></script>
-->
<!--<script type="text/javascript" src="funciones/movible.js"></script>-->
<!--
<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>	
-->

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookiesI.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguinI.js"></script>
<script language="javascript" type="text/javascript" src="funciones/indemniza.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventosI.js"></script>
<script language="javascript" type="text/javascript" src="funciones/busquedasI.js"></script>

<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
</script>
</head>

<body>

<div id="contenedor">

<div id="top"><h1><span id="nombreTri"></span></h1></div>

<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span>&nbsp;&nbsp;</div>

<div id="menuh">
	<ul><li><a href='#' onClick='menu("j")'>Jurisprudencia</a></li>
		<li><a href='#' onClick='menu("i")'>Indemnizaciones</a></li>
		<li><a href="/camarasjuris/externo/index.php" title="Consultas" target="_blank">Consultas</a></li>
		<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="TESAURO" target="_blank">Tesauro</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">

	<h2 id="INDEMNIZACIONES"></h2>
	<div id="idI">0</div>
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
		<div class="c75l"><div class="subc" id="esJuez"><input type="text" id="juez" class="cfallo"></div></div>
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
            <input id="bLimpiarF" value="Limpiar" class="boton" onClick="limpiar('f')" type="button">	 
            <input id="bCancelarF" value="Cancelar" class="boton" onClick="cancelarF()" type="button">
		</div></div>
	</div><!--botoneraF-->		
	
</div><!--sonDatosF-->	
	
<!--sonDatosI-->
<div id="sonDatosI" >			
	<div id="dMasI" class="subcolumns">
		<div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div>
		<div class="c19l"><div class="subl"><label>Edad</label><br><input type="text" class="datoI" id="edad" maxlength="3"></div></div>
		<div class="c19l"><div class="subl"><label>Sexo</label><br><select id="sexo" class="datoI"><option value=""></option><option value="F">F</option><option value="M">M</option></select></div></div>
		<div class="c19l"><div class="subl"><label>Capacitaci&oacute;n</label><br><select id="capacitacion" class="datoI"><option value="" selected></option><option value="Analfabeto">Analfabeto</option><option value="Primario">Primario</option><option value="Secundario">Secundario</option><option value="Secundario Tecnico">Secundario Tecnico</option> <option value="Terciario">Terciario</option><option value="Universitario">Universitario</option></select></div></div>
		<div class="c19l"><div class="subl"><label>Ocupaci&oacute;n</label><br><select id="ocupacion" class="datoI"><option value="" selected></option><option value="Ama de Casa">Ama de Casa</option><option value="Cadete">Cadete</option><option value="Changas">Changas</option><option value="Comerciante">Comerciante</option><option value="Desocupado">Desocupado</option><option value="Docente">Docente</option><option value="Empleado Administrativo">Empleado Administrativo</option><option value="Empleada Domestica">Empleada Domestica</option><option value="Empleado con Ascensos Pautados">Empleado con Ascensos Pautados</option><option value="Empleado Jerarquizado">Empleado Jerarquizado</option><option value="Fuerzas Armadas y de Seguridad">Fuerzas Armadas y de Seguridad</option><option value="Empleado de Comercio">Empleado de Comercio</option><option value="Empresario">Empresario</option><option value="Estudiante">Estudiante</option><option value="Jubilado">Jubilado</option><option value="Obrero">Obrero</option><option value="Oficio">Oficio</option><option value="Pensionado">Pensionado</option><option value="Profesional">Profesional</option><option value="Otras Categorias">Otras Categorias</option></select></div></div>
		<div class="c09r"><div class="subcl">&nbsp;</div></div>
	</div><!--dMasI-->
		
	<div id="dMas1I" class="subcolumns">			
		<div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div>
		<div class="c19l"><div class="subl"><label>Estado Civil</label><br><select id="estadocivil" class="datoI"><option value=" " selected>Seleccionar</option><option value="casado">Casado/a</option><option value="soltero">Soltero/a</option><option value="separado">Separado/a</option><option value="viudo">Viudo/a</option></select></div></div>
		<div class="c19l"><div class="subl"><label>Hijos</label><br><input type="text" id="hijos" maxlength="2" class="datoI"></div></div>
		<div class="c19l"><div class="subl"><label>Monto</label><br><input type="text" id="monto"  class="datoI"></div></div>
		<div class="c19l"><div class="subl"><label>Porcentaje</label><br><input type="text" id="porcentaje" class="datoI"></div></div>
		<div class="c09r"><div class="subcl">&nbsp;</div></div>
	</div>
		
	<div id="dMas2I" class="subcolumns">
		<div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div>
		<div class="c375l"><div class="subcc"><label>Tipo de Lesi&oacute;n</label><br><select id="tipolesion" class="datoI"><option value=" " selected>Seleccionar</option><option value="Alteración Sensorial Singular">Alteración Sensorial Singular</option><option value="Alteraciones Sensoriales Múltiples">Alteraciones Sensoriales Múltiples</option><option value="Daños Psíquicos Múltiples">Daños Psíquicos Múltiples</option><option value="Daño Psíquico Singular">Daño Psíquico Singular</option><option value="Lesion Física Puntual">Lesion Física Puntual</option><option value="Lesiones Fisicas Múltiples">Lesiones Fisicas Múltiples</option></select></div></div>			
		<div class="c375l"><div class="subcc"><label>Secuelas</label><br><select id="secuelas" class="datoI"><option value="Sin Secuelas">Sin Secuelas</option><option value="Secuela Funcional (Disminución De Capacidad)">Secuela Funcional (Disminución De Capacidad)</option><option value="Secuela Funcional (Pérdida De Capacidad)">Secuela Funcional (Pérdida De Capacidad)</option><option value="Secuela Álgica (Dolor Ocasional)">Secuela Álgica (Dolor Ocasional)</option><option value="Secuela Álgica (Dolor Constante)">Secuela Álgica (Dolor Constante)</option><option value="Secuela Estética">Secuela Estética</option><option value="Secuela Conductual (Trastorno Ocasional De La Personalidad)">Secuela Conductual (Trastorno Ocasional De La Personalidad)</option><option value="Secuela Conductual (Trastorno Permanente De La Personalidad)">Secuela Conductual (Trastorno Permanente De La Personalidad)</option></select></div></div>
		<div class="c10r"><div class="subcr"><label>&nbsp;</label></div></div>
	</div><!--dMas2I-->
		
	<div id="dMas3I" class="subcolumns">
		<div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div>
		<div class="c375l"><div class="subcc"><label>Lugar del Cuerpo</label><br><select id="lugar" class="datoI"><option value=" " selected>Seleccionar</option><option value ="Cabeza">Cabeza</option><option value ="Glandulas">Glandulas</option><option value ="Miembro Superior Diestro">Miembro Superior Diestro</option><option value ="Miembro Superior No Diestro">Miembro Superior No Diestro</option><option value ="Miembro Inferior Diestro">Miembro Inferior Diestro</option><option value ="Miembro Inferior No Diestro">Miembro Inferior No Diestro</option><option value ="organos">Órganos</option><option value ="Psiquis">Psiquis</option><option value ="Sentidos">Sentidos</option><option value ="Tronco">Tronco</option>
</select></div></div>
		<div class="c375l"><div class="subcc"><label>&nbsp;</label><br><select id="especifico"></select></div></div>
		<div class="c10r"><div class="subcr"><label>&nbsp;</label></div></div>		
	</div><!--dMas3I-->
		
	<div id="botoneraI" class="subcolumns">
		<div class="c15l"><div class="subcr">&nbsp;</div></div>
		<div class="c85r"><div class="subc">
			<input id="b_abm" value="Grabar" class="boton" type="button" onClick="abm('a')" >
			<input id="b_Limpiar" value="Limpiar" class="boton" onclick="limpiar('i')" type="button">
			<input id="bCancelarI" value="Cancelar" class="boton" onClick="cancelarI()" type="button">
		</div>
		</div>
	</div><!--botoneraI-->			
</div><!--sonDatosI-->			
	
<div id="esRespuestaI">
	<div id="box1"><div id="box2"><div id="box3"><div id="box4">Text
		<br>&nbsp;<br>&nbsp;<br>
		<div id="box5"></div>
	</div></div></div></div>
</div><!--esRespuestaI-->
	
</div><!--cuerpo-->
<form action="loguinI.php" method="post" id="f1" name="form"></form>
<div id="pie"></div>

</div><!--contenedor-->
<script language="javascript" type="text/javascript">
/*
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
*/

// EVENTOS
window.onload = function (){	
	document.getElementById('lugar').onchange = verEspecifico; //indemniza.js
	var estado = checkCookie(); //alert(estado);	
	if(estado=="false" || estado==false){
		document.getElementById('f1').action = "loguinI.php";
		document.getElementById('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		verTribunal(tri);//jueces.js
		document.getElementById('numero').focus();
	}	
	document.getElementById('lugar').onchange =
	document.getElementById('numero').onblur = blurNumero;
	document.getElementById('numero').onkeypress = soloNumeros;
	document.getElementById('edad').onkeypress = soloNumeros;
	document.getElementById('hijos').onkeypress = soloNumeros;
	document.getElementById('monto').onkeypress = soloNumDeci;
	document.getElementById('porcentaje').onkeypress = soloNumDeci;
	
}
//FIN EVENTOS
/*


function borra(id){
	document.getElementById(id).value = "";	
	document.getElementById(id).focus();
	return;	
}

*/
</script>
</body>
</html>
