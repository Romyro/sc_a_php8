<?php //header("Location: http://www2.jus.mendoza.gov.ar/camarasjuris/index5.php"); exit; ?>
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
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tesauro.css" type="text/css" media="all" >
<link rel="stylesheet" href="/corte2/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="/corte2/calendario/calendar.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-setup.js"></script>

<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/jueces.js"></script>
<script type="text/javascript" src="funciones/eventos.js"></script>
<script type="text/javascript" src="funciones/menu.js"></script>
<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/busquedas.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>	
<script type="text/javascript" src="funciones/movible.js"></script>
<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
if(/MSIE 7/i.test(navigator.userAgent)) {ieVer=7;}
if(/MSIE 8/i.test(navigator.userAgent)) {ieVer=8;}
</script>
</head>

<body>
<div id="contenedor">
<div id="top">
	<img src="images/escu_bco_negro.gif" class="escudo">
	<div id="nombreTri"></div>
	<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip">10.20.3.41</span>&nbsp;&nbsp;</div>

</div>




<div id="menuh"><a id="top" name="top"></a>
	<ul><li><a href='index.php' onClick='menu("j")' id="focus">Jurisprudencia</a></li>
	<li><a href="/corte2/externo/index.php" title="Consultas" target="_self">Consultas</a></li>
	<li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="TESAURO" target="_blank">Tesauro</a></li>
	<li><a href="pautas.php" title="Pautas" target="_blank">Pautas para Sumariar</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">
<!--esFallo-->				
	<div id="esFallo">
		<div id="menuF" class="lineaTop">
			<ul><li><a href="#" onClick="menu('a')">Cancelar</a></li>
			<li><a id="leli" href="#" onclick="eliminaF()" >Eliminar Fallo</a></li>
			<li><a id="lmod" href="#" onClick="editaF()" >Modificar Fallo</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="elFallo"></div>
	</div><!-- id="esFallo" -->
	
<!--sonDatosF-->
	<div id="sonDatosF">
		<div id="dTip" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Tipo:</label></div></div>
			<div class="c75l"><div class="subc"><select id="tipo" ><option selected="" value="0">Seleccionar</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tipo')"></div></div>				
		</div>
		
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="expediente" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('expediente')"></div></div>				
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
			<div class="c75l"><div class="subc" id="esJuez"><input type="text" id="juez" class="cfallo">			</div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('juez')"></div></div>				
		</div>
		
		<div id="dLib" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Libro:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="libro" class="cfallo" maxlength="4"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('libro')"></div></div>												
		</div>
		
		<div id="dFoj" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Fojas:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="fojas" class="cfallo" maxlength="3"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('fojas')"></div></div>												
		</div>
		
		<div id="dUbi" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Ubicaci&oacute;n:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="ubicacion" class="cfallo" disabled></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x"></div></div>												
		</div>
		
		<div id="dWeb" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Web:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="www" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('www')"></div></div>				
		</div>		
		
		<div id="botoneraF" class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c75l"><div class="subc">			
              <input id='babmF' value='Grabar' class='boton' type='button' onClick='abmF("a")'>              
              <input id="bLimpiarF" value="Limpiar" class="boton" onClick="limpiar('f')" type="button">             
              <input id="bCancelarF" value="Cancelar" class="boton" type="button">			  
			</div></div>
			<div class="c10l"><div class="subcr">&nbsp;</div></div>
		</div><!--botoneraF-->		
	</div><!--sonDatosF-->		

<!--sonSumarios-->	
	<div id="sonSumarios" >	
		<!-- <div id="menuSum" >
			<ul><li><a id="lneoS" href="#" onClick="lneoS()" >Cargar Nuevo Sumario</a></li></ul>
		</div>-->			
		<div id="menuS">
			<ul><li><a id="lneoS" href="#" onClick="lneoS()" >Cargar Nuevo Sumario</a></li></ul>
		</div>
		
		<div id="losSumarios"></div>		
	</div><!--sonSumarios-->

<!--sonDatosS-->	
<div id="sonDatosS" style="background-color:#FBCC9D; ">
	<div class="subcolumns">		
		<div id="izquierdaS" class="c50l">				
			<div id="dMateria" class="subcolumns">
				<div class="c100l"><div class="subcl"><label>Materia:</label><br>			
				<select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select>
				</div></div>
			</div><!--dMateria-->
			
			<div id="lasVoces"></div><!--lasVoces-->
			
			<div id="dSum" class="subcolumns">
				<div class="c100l"><div class="subcl"><label>Texto:</label><br>
				<textarea id="texto" cols="" rows="" class="cfallo"></textarea></div></div>
			</div><!--dSum-->	
			
			<div id="dIdS" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Sumario:</label></div></div>
				<div class="c75l"><div class="subcl"><label id="idS"></label></div></div>
				<div class="c10r"><div class="subcl">&nbsp;</div></div>
			</div><!--dIdS-->
			
			<div id="botoneraS" class="subcolumns"><div class="c100l"><div class="subc">		
			  <input id="babmS" value="Grabar" class="boton" type="button">			
			  <input id="bLimpiarS" value="Limpiar" class="boton" onclick="limpiar('s')" type="button">
				<input id="bCancelarS" value="Cancelar" class="boton" onclick="cancelarS()" type="button">
			</div></div></div><!--botoneraS-->		
		</div><!--izquierdaS-->
		
		<div id="derechaS" class="c50r">		
			<div id="dVoces" class="subcolumns">
				<div class="c100l"><div class="subcl"><label>Voces:</label><br><select id="sMetodo" size="1" name="sMetodo"><option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option></select><br><input type="text" id="voz" class="cfallo"></div></div>			
			</div><!--dVoces-->
					
			<div class="subcolumns">
				<div class="c100l"><div class="subc">
					<input type="button" class="boton" value="Buscar" onclick="buscaVoz()" >
					<input type="button" class="boton" value="Limpiar" onclick="limpiaT()" > 
				</div></div>			
			</div>
					
			<div id="contador"><span id="txtCanV">Coincidencias: </span><span id="canVoces"></span></div>
			<div id="listadoV">Listado de Voces</div>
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

/*Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

// EVENTOS
window.onload = function(){	
	var estado = checkCookie(); //alert(estado);
	if(estado=="false" || estado==false){
		$('f1').action = "loguin.php";
		$('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		verTribunal(tri); //jueces.js		
	}
	
	ocultarTodo();
	limpiaT(); //tesauro.js
	$('sonDatosF').style.display = "block";
	$('bCancelarF').onfocus = function(event){
		$('f1').action = "index.php";
		$('f1').submit();
	}
	
	$('tipo').onblur = blurTipo;
	$('expediente').onkeypress = soloNumeros;
	$('expediente').onblur = blurNumero;
	$('fecha').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('caratula').focus(); }
	}
	$('caratula').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('juez').focus(); }
	}
	$('juez').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('libro').focus(); }
	}
	$('libro').onkeypress = soloNumeros;
	$('libro').onblur = blurUbica;
	$('fojas').onkeypress = soloNumeros;
	$('fojas').onblur = blurUbica;	
	$('www').onkeypress = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode; 
		if(tecla==13){$('babmF').focus(); }
	}
	
	$('tipo').onchange = blurUbica;	
	$('voz').onkeypress = letnumsinacento;
	$('voz').onkeyup = function(event){
		var v = $('voz').value;
		var lv = v.length;
		if(lv > 2){buscaVoz(); }
	}	
}

window.onscroll= flotar;
//FIN EVENTOS



function borra(id){
	if(id=="materia"){$(id).value = "0"; }
	if(id=="tipo"){$(id).value = "0"; }
	else{$(id).value = ""; }
	$(id).focus();
	return;	
}

function ocultarTodo(){
	$('esFallo').style.display = "none";
	$('sonSumarios').style.display = "none";
	$('sonDatosF').style.display = "none";
	$('sonDatosS').style.display = "none";
}

function limpiar(t){//t:tipo, t:f=fallo;  t:s=sumario; 
//Buscar clases cfallos borrar contenido
	var disp = ""
	switch(t){
		case "f": 			
			var Datos = new Array();
			Datos = getElementsByClass($('sonDatosF'),"cfallo","*");
			var lon = Datos.length; 
			for(i=0;i<Datos.length;i++){Datos[i].value = ""; }	
		break;
		case "s": 
			$('materia').value = "0";
			$('texto').value = "";
			$('lasVoces').innerHTML = "";
		break;		
	}	
	
	if(t=="f"){
		$('tipo').value = "0"; 
		disp = $('sonDatosF').style.display;
		if(disp=="block"){$('tipo').focus(); }
	}
	if(t=="s"){
		disp = $('sonDatosS').style.display;
		if(disp=="block"){$('materia').focus(); }
	}		
	return;
}

function cancelarS(){
	limpiar("s");
	$('sonDatosS').style.display = "none";
	$('esFallo').style.display = "block";
	$('sonSumarios').style.display = "block";
	$('menuS').style.display = "block";
	$('losSumarios').style.display = "block";
}

function cancelarF(){
	if(event.stopPropagation){event.stopPropagation;}
	event.cancelBubble=true;
	$('f1').action = "index.php";
	$('f1').submit();
}

function posicion(){//posicion inicial de menuS
	var losSumarios = $('losSumarios');
	var esTop =  $('losSumarios').offsetTop;
	alert(esTop);
	$('menuS').style.top = esTop + "px";
	
}


function flotar(ev){
//Para ie	
	if(ieVer>5){
		var f = $('elFallo');
		var s = $('sonSumarios');
		var vi = s.style.display;
		if(vi=="block"){
			var ts = s.offsetTop; //alert(ts); return; //retorna donde empieza sonSumarios
			var menuS= $('menuS');
			menuS.style.top = ts; //alert(ts); return;
			ev= window.event? event: ev;				
			var pY=0; var sY=0;
			if(window.pageXOffset!=undefined){sY= window.pageYOffset;}
			else{
				var d= document.documentElement;
				var b= document.body;
				sY= d.scrollTop+ b.scrollTop;
			}
			var esY = pY + sY;
			if(esY > ts){//alert("mayor"); 
				$('menuS').style.position = "absolute";
				$('menuS').style.top = (esY + 450) + "px";
			}
		}//(vi=="block")
	}//(ieVer>5)
}

*/

</script>

</body>
</html>
