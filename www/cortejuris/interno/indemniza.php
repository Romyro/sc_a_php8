<?php 
if(!$_GET['esidF']){header('Location: jurisprudencia.php'); } 
else{
	$idF = $_GET['esidF'];
	include('funciones/ip.php');
	$ip = getRealIpAddr(); 
} 
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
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
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/reclamantes.css" type="text/css" media="all" >

<link rel="stylesheet" href="/camarasjuris/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="/camarasjuris/calendario/calendar.js"></script>
<script type="text/javascript" src="/camarasjuris/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/camarasjuris/calendario/calendar-setup.js"></script>

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
<script language="javascript" type="text/javascript" src="funciones/buscarJ.js"></script>
<script language="javascript" type="text/javascript" src="funciones/buscarI.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abmH.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abmR.js"></script>
<script language="javascript" type="text/javascript" src="funciones/indemniza.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventosJ.js"></script>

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
	<ul><li><a href="/cortejuris/interno/jurisprudencia.php" title="Jurisprudencia" target="_self" >Jurisprudencia</a></li>
		<li><a href="/cortejuris/interno/jurisprudencia.php" title="Indemnizaciones" target="_self">Indemnizaciones</a></li>
		<li><a href="/cortejuris/externo/index.php" title="Consultar" target="_blank">Consultas</a></li>
		<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="Tesauro" target="_blank">Tesauro</a></li></ul>			
</div><!--menuh-->

<div id="cuerpo">
<h2 id="INDEMNIZACIONES"></h2>
<div id="esidF"><?php echo $idF; ?></div>		
<div class="out wide"><div class="in ltin tpin">
	<div id="elFallo"></div>
	<div id="elHecho"></div>		
	<div id="losReclamantes"></div>				
	<div id="esAgrega"><input id="b_agregarI" type="button" value="Agregar" onClick="agegarHR()"></div>			
</div></div>	
	
<!--sonHechosI-->
<div id="sonHechosI" >
	<div id="dFecI" class="subcolumns">
		<div class="c100l"><div class="subcr"><label>Fecha del Hecho: </label><input type="text" id="fechaI" class="datoI" disabled ><input type="button" value=".." class="x" id="lanzadorI"></div></div>		
	</div><!--dFecI-->		
	<div id="dHecI" class="subcolumns">
		<div class="c100l"><div class="subcc"><label>Hechos</label><br><textarea id="hechos" cols="" rows="" maxlength="65535" onkeyup="return areamaxima(this)"  ></textarea></div></div>		
	</div><!--dHecI-->		
</div>		


<div id="sonLesiones"><div id="datosReclamante">
	
	<div id="dCar" class="subcolumns">
		<div class="c100l"><div class="subcc"><label>Caracter</label><br>
		<select id="caracter" class="datoI"></select></div></div>
	</div><!--dRec-->
	
	<div id="dRec" class="subcolumns">
		<div class="c100l"><div class="subcc"><label>Reclamante:</label><br><input type="text" id="reclamante" class="datoI" maxlength="55"></div></div>
	</div><!--dRec-->
	
	<div id="dMasI" class="subcolumns">
		<div class="c25l"><div class="subl"><label>Edad</label><br><input type="text" class="datoI" id="edad" maxlength="3"></div></div>
		<div class="c25l"><div class="subl"><label>Sexo</label><br><select id="sexo" class="datoI"><option value="Seleccionar">Seleccionar</option><option value="F">F</option><option value="M">M</option> </select></div></div>
		<div class="c25l"><div class="subl"><label>Capacitaci&oacute;n</label><br><select id="capacitacion" class="datoI"><option value="Seleccionar">Seleccionar</option><option value="Analfabeto">Analfabeto</option><option value="Primario">Primario</option><option value="Secundario">Secundario</option><option value="Secundario Tecnico">Secundario Tecnico</option> <option value="Terciario">Terciario</option><option value="Universitario">Universitario</option></select></div></div>		
		<div class="c25r"><div class="subl"><label>Estado Civil</label><br><select id="estadocivil" class="datoI"><option value="Seleccionar">Seleccionar</option><option value="Casado">Casado/a</option><option value="Soltero">Soltero/a</option><option value="Separado">Separado/a</option><option value="Viudo">Viudo/a</option></select></div></div>
	</div><!--dMasI-->	
	
	<div id="dOcu" class="subcolumns">
		<div class="c100l"><div class="subcc"><label>Ocupaci&oacute;n</label><br><input type="text" id="ocupacion" class="datoI" maxlength="55"></div></div>
	</div><!--dOcu-->	
	
	<div id="lasLesiones">
	<div id="dLes" class="subcolumns">		
		<div class="c100l"><div class="subcc"><label>Tipo de Lesi&oacute;n</label><br><select id="tipolesion" class="datoI"><option value="Seleccionar">Seleccionar</option><option value="Alteración Sensorial Singular">Alteración Sensorial Singular</option><option value="Alteraciones Sensoriales Múltiples">Alteraciones Sensoriales Múltiples</option><option value="Daños Psíquicos Múltiples">Daños Psíquicos Múltiples</option><option value="Daño Psíquico Singular">Daño Psíquico Singular</option><option value="Lesion Física Puntual">Lesion Física Puntual</option><option value="Lesiones Fisicas Múltiples">Lesiones Fisicas Múltiples</option></select></div></div>
	</div><!--dLes-->	
	
	<div id="dLug" class="subcolumns">
		<div class="c30l"><div class="subcc"><label>Lugar del Cuerpo</label><br><select id="lugar" class="datoI"><option value="Seleccionar" selected>Seleccionar</option><option value ="Cabeza">Cabeza</option><option value ="Glandulas">Glandulas</option><option value ="Miembro Superior Diestro">Miembro Superior Diestro</option><option value ="Miembro Superior No Diestro">Miembro Superior No Diestro</option><option value ="Miembro Inferior Diestro">Miembro Inferior Diestro</option><option value ="Miembro Inferior No Diestro">Miembro Inferior No Diestro</option><option value ="Organos">Organos</option><option value ="Psiquis">Psiquis</option><option value ="Sentidos">Sentidos</option><option value ="Tronco">Tronco</option></select></div></div>
		<div class="c20l"><div class="subcc"><label>&nbsp;</label><br><select id="especifico"></select></div></div>
		<div class="c40l"><div class="subcc"><label>Secuelas</label><br><input id="secuelas" type="text" class="datoI" maxlength="100" ></div></div>		
		<div class="c10r"><div class="subcl"><br><a onClick="agregaLugar()">Agregar</a></div></div>		
	</div><!--dLug-->
	
	<div id="dLugares" class="subcolumns"><div class="c100l"><div class="subcc" id="losLugares"></div></div></div>
	
	</div><!--lasLesiones-->
			
	<div id="dIndL" class="subcolumns">
		<div class="c50l"><div class="subcc"><label>Rubros Indemnizados: </label><br>
		<select id="rubroL"></select></div></div>
		<div class="c20l"><div class="subcl"><label>Monto</label><br><input type="text" id="monto" class="datoI"></div></div>
		<div class="c20l"><div class="subcl"><label>Porcentaje</label><br><input type="text" id="porcentaje" class="datoI"></div></div>
		<div class="c10r"><div class="subcl"><br><a onClick="agregaIncapacidad()">Agregar</a></div></div>
	</div><!--dIndL-->
	
	<div id="dRubros" class="subcolumns">
		<div class="c100l"><div class="subcc" id="losRubrosL"></div></div>
	</div><!--dRubros-->
			
	<div id="dObs" class="subcolumns">
		<div class="c100l"><div class="subcc"><label>Observaciones</label><br><textarea id="observaciones" cols="" rows="" maxlength="500" onkeyup="return areamaxima(this)"  ></textarea></div></div>
	</div><!--dObs-->
	
	<div id="idI"></div>
</div><!--datosReclamante--></div><!--sonLesiones-->	
	
	
	<div id="botoneraI" class="subcolumns">
		<div class="c100l"><div class="subc">
          <input id="b_abm" value="Grabar" class="boton" type="button" onClick="abmI('a')" >			
          <input id="b_Limpiar" value="Limpiar" class="boton" onclick="limpiarI()" type="button">
		  <input id="b_Cancelar" value="Cancelar" class="boton" onClick="cancelarI()" type="button">
		</div></div>
	</div><!--botoneraI-->		
	


</div><!--cuerpo-->

</div><!--contenedor-->
<script language="javascript" type="text/javascript">

Calendar.setup({
inputField : "fechaI", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzadorI" // el id del botón que lanzará¡ el calendario
});
//var d = "áéíóúÁÉÍÓÚ"; //d = sinAcentos(d); //alert(d);

function sinAcentos(s){
	//http://know-how.com.es/reemplazar-acentos-con-javascript-gracias-forosdelweb/
	return s = s.replace(/á|é|í|ó|ú|Á|É|Í|Ó|Ú/ig,function(str,offset,s){
	  var str = str=="á"?"a":str=="é"?"e":str=="í"?"i":str=="ó"?"o":str=="ú"?"u":str=="Á"?"A":str=="É"?"E":str=="Í"?"I":str=="Ó"?"O":str=="Ú"?"U":str; return(str); })
}

// EVENTOS
window.onload = function (){	
	armaCaracter(); //indemniza.js
	armaRubrosI();  //indemniza.js
	document.getElementById('lugar').onchange = verEspecifico; //indemniza.js
	document.getElementById('monto').onkeypress = esDecimal; //eventosJ.js
	document.getElementById('monto').onblur = aMiles; //eventosJ.js
	document.getElementById('porcentaje').onkeypress = esDecimal; //eventosJ.js
	document.getElementById('caracter').onblur = verCarga; //indemniza.js
	
	
	var estado = checkCookie(); //alert(estado);
	if(estado=="false" || estado==false){
		document.getElementById('f1').action = "loguin.php";
		document.getElementById('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		verTribunal(tri);//jueces.js
		var idF = document.getElementById('esidF').innerHTML;
		if(idF<1){	
			alert("\nERROR: Cargar Datos del Fallo.\n");
			document.getElementById('f1').action = "jurisprudencia.php";
			document.getElementById('f1').submit();
		}else{//(idF<1)
			var tribunal = document.getElementById('tribunal').innerHTML;
			var datos = "tribunal=" + tribunal;
			datos+= "&id_fallo=" + idF; 
			datos+= "&accion=verFI"; //alert(datos); //F:fallo I:indemnizacion
			buscaJ(datos);	//buscarJ.js
		}//(idF<1)
	}
	
	document.getElementById('rubroL').onchange = function(){document.getElementById('monto').value = ""; document.getElementById('porcentaje').value = ""; document.getElementById('monto').focus();}
	
	document.getElementById('caracter').onchange = function(){document.getElementById('reclamante').focus(); }
}	
//FIN EVENTOS
/*
function agegarHR(){
	limpiarI();
	//var boton = document.getElementById('b_abm');
	//boton.value = "Grabar";
	//eval('boton.onclick= function(){abmI("a")}')
	document.getElementById('botoneraI').style.display = "block";
	document.getElementById('sonHechosI').style.display = "block";
	document.getElementById('sonLesiones').style.display = "block";
	var hechos = "";
	hechos = document.getElementById('elHecho').innerHTML;
	if(hechos==""){
		document.getElementById('sonHechosI').style.display = "block";
		document.getElementById('hechos').focus();
	}else{
		document.getElementById('sonHechosI').style.display = "none";
		document.getElementById('caracter').focus();
	}
}
	*/
function cancelarI(){
	limpiarI();
	document.getElementById('sonHechosI').style.display = "none"; 
	document.getElementById('sonLesiones').style.display = "none";
	document.getElementById('botoneraI').style.display = "none";
	var hayH = document.getElementById('elHecho').innerHTML;
	if(hayH!=""){
		document.getElementById('elHecho').style.display = "block"; 
		var hayR = document.getElementById('losReclamantes').innerHTML;
		if(hayR!=""){document.getElementById('losReclamantes').style.display = "block"; }
	}
}

function limpiarI(){
	document.getElementById('fechaI').value = "";
	document.getElementById('hechos').value = "";
	document.getElementById('caracter').value = "Seleccionar";
	document.getElementById('reclamante').value = "";
	document.getElementById('edad').value = "";
	document.getElementById('sexo').value = "Seleccionar";
	document.getElementById('capacitacion').value = "Seleccionar";
	document.getElementById('estadocivil').value = "Seleccionar";
	document.getElementById('ocupacion').value = "";
	//document.getElementById('hijos').value = "";
	document.getElementById('tipolesion').value = "Seleccionar";
	document.getElementById('secuelas').value = "";	
	document.getElementById('lugar').value = "Seleccionar";
	var especifico = document.getElementById('especifico');
	borraHijos(especifico);	
	//especifico.style.display = "none"; 
	var losLugares = document.getElementById('losLugares');
	borraHijos(losLugares);	
	document.getElementById('rubroL').value = "Seleccionar";
	document.getElementById('monto').value = "";
	document.getElementById('porcentaje').value = "";
	var losRubrosL = document.getElementById('losRubrosL');
	borraHijos(losRubrosL);	
	document.getElementById('observaciones').value = "";	
	var elHecho = document.getElementById('elHecho').innerHTML;
	//if(elHecho==""){document.getElementById('hechos').focus(); }
	//else{document.getElementById('reclamante').focus(); }
		
}

function areamaxima(obj){
	var mlength=obj.getAttribute? parseInt(obj.getAttribute("maxlength")) : ""
	if (obj.getAttribute && obj.value.length>mlength)
	obj.value=obj.value.substring(0,mlength)
}


</script>
</body>
</html>
