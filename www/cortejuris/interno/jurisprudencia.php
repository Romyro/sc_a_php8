<?php 
include('funciones/ip.php');
$ip = getRealIpAddr();
?>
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
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tesauro.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/asociados.css" type="text/css" media="all" >

<link rel="stylesheet" href="/camarasjuris/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="/camarasjuris/calendario/calendar.js"></script>
<script type="text/javascript" src="/camarasjuris/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/camarasjuris/calendario/calendar-setup.js"></script>

<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>	
<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/jueces.js"></script>
<script type="text/javascript" src="funciones/eventosJ.js"></script>
<script type="text/javascript" src="funciones/buscarJ.js"></script>
<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>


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
			<!--<li><a href="/cortejuris/interno/jurisprudencia.php" title="Indemnizaciones" target="_self">Indemnizaciones</a></li>-->
			<li><a href="/cortejuris/externo/index.php" title="Consultar" target="_blank">Consultas</a></li>
			<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="Tesauro" target="_blank">Tesauro</a></li>		
		</ul>
	</div><!--menuh-->
<!--dentro de contenedor-->
<div id="cuerpo">
	<h2 id="titulo"></h2>
	<div id="esSql"></div>
<!--esFallo-->				
	<div id="esFallo">
		<div id="menuF" class="lineaTop">
			<ul><li><a id="lmod" href="#" onClick="editaF()" >Modificar Fallo</a></li>
				<li><a id="leli" href="#" onclick="eliminaF()" >Eliminar Fallo</a></li>
				<li><a href="/cortejuris/interno/jurisprudencia.php">Cancelar</a></li>
			</ul>
		</div>
		
		<div id="minimenuI" class="lineaTop">
			<ul><li><a id="lmod" href="#" onClick="cargaI()" >Indemnizaciones</a></li></ul>
		</div>
		<div id="elFallo"></div>
	</div><!-- id="esFallo" -->
		
<!--sonDatosF-->
	<div id="sonDatosF">
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="numero"  class="cfallo"></div></div>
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
			<div class="c75l"><div class="subc" id="esJuez"><input type="text" id="juez" class="cfallo">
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
              <input id="babmF" value="Grabar"class="boton" type="button" onClick="abmF('a')">					
              <input id="bLimpiarF" value="Limpiar" class="boton" onClick="limpiar('f')" type="button">
			</div>
			</div>
		</div><!--botoneraF-->		
	</div><!--sonDatosF-->	

<!--sonDatosS-->	
	<div id="sonDatosS">
		<div id="dMantiene" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Mantiene:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="id_mantiene" value="id_sumario mantiene" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input id="b_modi" type="button" value="B" class="" onclick="buscaS()"></div></div>
		</div>
	
		<div id="dModifica" class="subcolumns" style="display:none; ">
			<div class="c15l"><div class="subcr"><label></label></div></div>
			<div class="c75l"><div class="subc" style="display:none; "><input type="text" id="id_modifica" value="id_sumario modifica" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl" style="display:none; "><input type="button" value="X" class="x" onclick="borra('id_modifica')"></div></div>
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
		</div><!--botoneraS-->
	</div><!--sonDatosS-->	

<!--sonSumarios-->	
	<div id="sonSumarios">
		<div id="menuS" class="lineaTop">
			<ul><li><a id="lneoS" href="#" onClick="lneoS()" >Cargar Nuevo Sumario</a></li>
				<li><a id="lmantieneS" href="#" onClick="mantieneS()" >Mantiene Criterio de</a></li>
				<!--<li><a id="lmodificaS" href="#" >Modifica Criterio de</a></li>
				<li><a href="#" >Cancelar</a></li>-->
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="losSumarios"></div>
	</div><!--sonSumarios-->	

	<div id="esFSasociado">
		<div class="esCierra"><label>Cerrar</label>&nbsp;&nbsp;<a href="#" onClick="cierraAsociado()">|X|</a></div>
		<div id="esAsociado"></div>
	</div><!--esFSasociado-->
	
</div><!--cuerpo-->
<form action="loguin.php" method="get" id="f1" name="form"></form>
<div id="pie"></div>

</div><!--contenedor-->
<script language="javascript" type="text/javascript">

Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});
window.onload = function (){	
	var estado = checkCookie();
	if(estado=="false" || estado==false){
		document.getElementById('f1').action = "loguin.php";
		document.getElementById('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		verTribunal(tri); //jueces.js
		//var s = document.getElementById('numero').style.visibility;
		document.getElementById('esFallo').style.visibility = 'visible'; //para ie6
		var s =  document.getElementById('esFallo').style.visibility;		//alert(s); return;
		document.getElementById('numero').focus();		
	}
	document.getElementById('numero').onkeypress = soloNumeros;
	document.getElementById('numero').onblur = blurNumero;
}
	
/*
	ocultarTodo();
	document.getElementById('fecha').onkeypress = valeFecha;
	//document.getElementById('fecha').onblur = blurFecha;
	document.getElementById('numeroI').onkeypress = soloNumerosI;
	document.getElementById('bLimpiarF').onmouseover = stopEvent;
	document.getElementById('bCancelarF').onclick = stopEvent;
	//document.getElementById('texto').onclick = function(){cierraT(); document.getElementById('texto').focus(); }
}
//FIN EVENTOS
*/
function cierraAsociado(){
	var a = document.getElementById('esAsociado');
	borraHijos(a);
	document.getElementById('esFSasociado').style.display = "none";
	document.getElementById('esFSasociado').style.visibility = "hidden";	
}

function borra(id){
	document.getElementById(id).value = "";	
	document.getElementById(id).focus();
	return;	
}
/*
function ocultarTodo(){
	document.getElementById('sonIndemniza').style.display = "none";
	document.getElementById('laIndemniza').style.display = "none";
	document.getElementById('esFallo').style.display = "none";
	document.getElementById('sonSumarios').style.display = "none";
	document.getElementById('sonDatosF').style.display = "none";
	document.getElementById('sonDatosS').style.display = "none";
	document.getElementById('esFSasociado').style.display = "none";	
}
*/
function limpiar(t){//t:tipo, t:f=fallo;  t:s=sumario; t:i=indemnizaciones
	var datos= "";
	switch(t){
		case "f": datos = document.getElementById('sonDatosF'); break;
		case "s": datos = document.getElementById('sonDatosS');
			var elTe = document.getElementById('elTe');
			borraHijos(elTe); //ajax.js
			var sTe = document.getElementById('sTe');
			borraHijos(sTe);
		break;	
	}	
	//Buscar clases cfallos borrar contenido
	var Datos = new Array();
	Datos = getElementsByClass(datos,"cfallo","*");
	var lon = Datos.length; 
	for(i=0;i<Datos.length;i++){Datos[i].value = ""; }
	
	var disp = ""
	if(t=="f"){
		disp = document.getElementById('sonDatosF').style.display;
		if(disp!="none"){document.getElementById('numero').focus(); }
	}
	if(t=="s"){
		disp = document.getElementById('sonDatosS').style.display;
		if(disp!="none"){document.getElementById('tes').focus(); }
	}	
	return;
}

function cancelarS(){
	limpiar("s");
	document.getElementById('sonDatosS').style.display = "none";
	document.getElementById('esFallo').style.display = "block";
	document.getElementById('sonSumarios').style.display = "block";
	document.getElementById('menuS').style.display = "block";
	document.getElementById('losSumarios').style.display = "block";
}

function cargaI(){
	var idF = document.getElementById('idF').innerHTML; 
	var formulario = document.getElementById('f1');
	elem=document.createElement('input');
	elem.id = "esidF";
	elem.name = "esidF";
	elem.type = "text";
	elem.value = idF;
	
	formulario.appendChild(elem);
	formulario.action = "indemniza.php";
	formulario.submit();
}
</script>
</body>
</html>
