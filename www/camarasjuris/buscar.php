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
<link rel="stylesheet" href="css/fuentes.css" type="text/css" media="all" >

<link rel="stylesheet" href="calendario/calendar-green.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="calendario/calendar.js"></script>
<script type="text/javascript" src="calendario/calendar-es.js"></script>
<script type="text/javascript" src="calendario/calendar-setup.js"></script>
<!--
<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/jueces.js"></script>
<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/menuh.js"></script>
<script type="text/javascript" src="funciones/busquedas.js"></script>
-->	
<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
</script>

</head>

<body><div id="contenedor">

<div id="top"><h1>JURISPRUDENCIA</h1></div>

<div id="menuh">
	<ul><li><a href='#'>Cargar</a></li><li><a href="#">Modificar</a></li><li><a href="#">Eliminar</a></li></ul>
</div><!--menuh-->
	
<div id="cuerpo">
	<h2 id="titulo"></h2>
		
	<div id="sonDatos">
		<div id="dVoces" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Voces:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="voces"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('voces')"></div></div>			
		</div>
		
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="numero" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('numero')"></div></div>				
		</div>
		
		<div id="dCar" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="caratula" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('caratula')"></div></div>				
		</div>
		
		<div id="dJuez" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Juez:</label></div></div>
			<div class="c75l"><div class="subc" id="esJuez"><select name="juez" class="x">
				<option value="nada"> </option>
			  	<option value="abalos">ABALOS, María Silvina</option>
				<option value="boulin">BOULIN, Alfonso Gabriel</option>
				<option value="colotto">COLOTTO, Gustavo Alejandro</option>
				<option value="furlotti">FURLOTTI, Silvina del Carmen</option>
				<option value="gianella">GIANELLA, Horacio Carlos</option>
				<option value="leiva">LEIVA, Claudio Fabricio</option>
				<option value="marsala">MARSALA, Gladys Delia</option>
				<option value="martinez ferreyra">MARTINEZ FERREYRA, Oscar Alberto</option>
				<option value="mastrascusa">MASTRASCUSA, Graciela</option>
				<option value="miquel">MIQUEL, Silvina</option>
				<option value="rodriguez saa">RODRIGUEZ SAA, Adolfo</option>
				<option value="sar sar ">SAR SAR , Mirta Susana</option>
				<option value="serra">SERRA, Juan Enrique</option>
				<option value="staib">STAIB, Alberto Luis</option>
				<option value="viotti">VIOTTI, Ana María</option>
			</select>
			</div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('juez')"></div></div>				
		</div>
		
		<div id="dFec" class="subcolumns">			
			<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" readonly="" id="fecha" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value=".." class="x" id="lanzador"></div></div>
		</div>		
		
			
		<div id="botonera" class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c85r"><div class="subc">			
				<input id="bBuscar" value="Buscar"class="boton" type="button">
				<input id="bLimpiarF" value="Limpiar" class="boton" onclick="" type="button">
			</div></div>
		</div>
		
	</div><!--sonDatos-->
	
	
	
	
	
</div><!--cuerpo-->
	
<div id="pie">Copyright © Site name, 20XX</div><!--pie-->

</div><!--contenedor-->

<script language="javascript" type="text/javascript">
var jueces = new Array("Alfonso Gabriel BOULIN","Ana Maria VIOTTI","Silvina MIQUEL");
var J1cc2 = new Array("Horacio Carlos GIANELLA","Gladys Delia MARSALA","Silvina Del Carmen FURLOTTI");
var J1cc3 = new Array("Gustavo Alejandro COLOTTO","Graciela MASTRASCUSA","Alberto Luis STAIB");
var J1cc4 = new Array("Mirta Susana SAR SAR","Maria Silvina ABALOS","Claudio Fabricio LEIVA");
var J1cc5 = new Array("Oscar Alberto MARTINEZ FERREYRA","Adolfo RODRIGUEZ SAA","Juan Enrique SERRA");


Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

function borra(id){
	document.getElementById(id).value = "";
	document.getElementById(id).focus();
	return;
}

</script>


</body>
</html>
