<?php 
/* include('funciones/ip.php');
$ip = getRealIpAddr(); 
*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<title>CAMARAS EN LO CIVIL</title>

<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/formulario.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tesauro.css" type="text/css" media="all" >

<link rel="stylesheet" href="/corte2/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="/corte2/calendario/calendar.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/corte2/calendario/calendar-setup.js"></script>


<script type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/listado.js"></script>
<script type="text/javascript" src="funciones/abmS.js"></script>
<script type="text/javascript" src="funciones/subir.js"></script>
<!--<script type="text/javascript" src="funciones/abmF.js"></script>
<script type="text/javascript" src="funciones/rechazados.js"></script>-->
<script type="text/javascript" src="funciones/tesauro.js"></script>

<!--<script type="text/javascript" src="funciones/jueces.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>	

<script type="text/javascript" src="funciones/eventos.js"></script>
<script type="text/javascript" src="funciones/menu.js"></script>
<script type="text/javascript" src="funciones/busquedas.js"></script>
<script type="text/javascript" src="funciones/movible.js"></script>
<script language="javascript" type="text/javascript">
var criterios=["NO HAY JURISPRUDENCIA","DOCTRINA UNICA","AUTONOMIA O AUTOSUFICIENCIA","GENERALIDAD","ABSTRACCION","HECHOS RELEVANTES","BREVEDAD Y CONCISION","FIDELIDAD","SUMARIO TEXTUAL","TITULOS"];
</script>
-->
</head>

<body>
<div id="contenedor">
<div id="top">
	<!--<img src="images/escu_bco_negro.gif" class="escudo">-->
	<div id="nombreTri">Suprema Corte</div>
	<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip">10.20.3.41</span>&nbsp;&nbsp;</div>

</div>




<div id="menuh"><a id="top" name="top"></a>
	<ul><li><a href='' title="Administrar" id="focus" target="_self">Administrar</a></li>
	<!--<li><a href='/corte2/externo/index.php' title="Consultas" target="_blank">Consulta Interna</a></li>
	<li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Consultas" target="_blank">Consulta Externa</a></li>
	<li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="Tesauro" target="_blank">Tesauro</a></li>
	<li><a href="/corte2/interno/pautas.php" title="Pautas" target="_blank">Pautas para Sumariar</a></li>	
	<li><a href='rechazados.php' title="Pautas" target="_blank">Rechazados</a></li>-->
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
		
		<div id="dCam" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>C&aacute;mara:</label></div></div>
			<div class="c75l"><div class="subc"><select id="camaras" name="select" class="cfallo">
			      <option id="cero" selected=""></option>
			      <option value="1CC1">1 C&aacutem. en lo Civil - 1 Circ. Jud.</option>
			      <option value="1CC2">2 C&aacutem. en lo Civil - 1 Circ. Jud.</option>
			      <option value="1CC3">3 C&aacutem. en lo Civil - 1 Circ. Jud.</option>
			      <option value="1CC4">4 C&aacutem. en lo Civil - 1 Circ. Jud.</option>
			      <option value="1CC5">5 C&aacutem. en lo Civil - 1 Circ. Jud.</option>
				  <option value="1CF1">C&aacutem. de Apelaciones de Familia - 1 Circ. Jud.</option> 
				  <option value="2CC1">1 C&aacutem. en lo Civil - 2 Circ. Jud.</option> 
				  <option value="2CC2">2 C&aacutem. en lo Civil - 2 Circ. Jud.</option>
			    </select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('camaras')"></div></div>				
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
	/*var estado = checkCookie(); //alert(estado);
	if(estado=="false" || estado==false){
		$('f1').action = "loguin.php";
		$('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var camaras = e[1];
		var T = camaras.split("=");
		var tri = T[1];
		verTribunal(tri); //jueces.js		
	}*/
	nuevaConsulta();
	/*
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
	*/
}
/*
window.onscroll= flotar;
//FIN EVENTOS

*/

//<span class="mot">Doctrina &Uacute;nica </span><a href="#" onClick="criterio('c1')">|+|</a>

//armarCriterios();
/*
function armarCriterios(){
	var lo = criterios.length;
	if(lo>0){
		var ul=document.createElement("ul");
		ul.setAttribute('id','lcri');
		for(var i=0;i<lo;i++){
			var c = criterios[i];
			var li=document.createElement('li');
			li.setAttribute("id","li_" + i);
			var a = document.createElement('a');
			a.setAttribute("id","a_" + i);
			a.setAttribute('class', 'mot');
			a.setAttribute('href', '#');
			a.setAttribute("onclick", "eligeC(\'"+criterios[i]+"\')");			
			ul.appendChild(li);
			li.innerHTML=li.innerHTML + criterios[i] + " ";
			tn= document.createTextNode('|+|');
			a.appendChild(tn);
			li.appendChild(a);
			//a.innerHTML=a.innerHTML + '|+|';
		} //for	
		$('sonMotivos').appendChild(ul);
	} //(l>0)	
}
*/

/*
function cancelarFS(){
buscarFS()
}
*/
/*
function cancelarSum(){
	limpiarSum();
	mostrarSolo("");
	$('esFallo').style.display = "block";
	$('sonSumarios').style.display = "block";
}
*/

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

/*
function borra(id){
	if(id=="mes"){
		$('mes').value = "0";	
		$('aaaa').value = ""; 
	}
	if(id=="cams"){$(id).value = "0"; }
	if(id=="estado"){$(id).value = "0"; }
	else{$(id).value = ""; }
	$(id).focus();
	return;	
}

*/
/*
function limpiarFS(){
	$('estado').value = "0";
	$('cams').value = "0";
	$('numero').value = "";
	$('mes').value = "0";	
	$('aaaa').value = ""; 
	return;	
}
*/

function mostrarSolo(nodo){
	$('esBuscaFS').style.display = "none";
	$('esListado').style.display = "none";
	$('sonDatosF').style.display = "none";
	$('esFallo').style.display = "none";
	$('sonDatosS').style.display = "none";
	$('sonSumarios').style.display = "none";
	$('esRechazado').style.display = "none";
	//$('esGif').style.display = "none";
	
	if(nodo!=""){nodo.style.display = "block"; }
}
/*
function cancelarS(){
	limpiar("s");
	$('sonDatosS').style.display = "none";
	$('esFallo').style.display = "block";
	$('sonSumarios').style.display = "block";
	$('menuS').style.display = "block";
	$('losSumarios').style.display = "block";
}

*/
/*
function cancelarF(){
	if(event.stopPropagation){event.stopPropagation;}
	event.cancelBubble=true;
	$('f1').action = "index.php";
	$('f1').submit();
}

*/
/*
function posicion(){//posicion inicial de menuS
	var losSumarios = $('losSumarios');
	var esTop =  $('losSumarios').offsetTop;
	alert(esTop);
	$('menuS').style.top = esTop + "px";
	
}

*/
/*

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






/*function eligeC(c){//alert(c); 
	//if($(c)){/*alert("Voz existente"); / return; }
	var i	=criterios.indexOf(c) ; //alert(y); //return;
	var a = $('a_' + i);
	//var pr = a.firstChild.nodeValue; alert(pr); return;
	a.firstChild.nodeValue = "";
	a.removeAttribute('onclick');
	/*var ul = $('elegidosC');
	var li=document.createElement('li');
	li.setAttribute("id","li_" + y);
			var a = document.createElement('a');
			a.setAttribute("id","a_" + i);
			a.setAttribute('class', 'mot');
			a.setAttribute('href', '#');
			a.setAttribute("onclick", "eligeC(\'"+criterios[i]+"\')");			
			ul.appendChild(li);
			li.innerHTML=li.innerHTML + criterios[i] + " ";
			tn= document.createTextNode('|+|');
			a.appendChild(tn);
			li.appendChild(a);
			*/
	
	
	
//}

</script>

</body>
</html>
