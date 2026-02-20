<?php 
//header("Location: http://www.jus.mendoza.gov.ar/camarasjuris/index5.php");
//exit;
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
<link rel="stylesheet" href="/camarasjuris2/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="calendario/calendar.js"></script>
<script type="text/javascript" src="calendario/calendar-es.js"></script>
<script type="text/javascript" src="calendario/calendar-setup.js"></script>

<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/jueces.js"></script>
<script type="text/javascript" src="funciones/general2.js"></script>
<script type="text/javascript" src="funciones/eventos.js"></script>
<!--<script type="text/javascript" src="funciones/movible.js"></script>-->
<script type="text/javascript" src="funciones/abmF2.js"></script>
<script type="text/javascript" src="funciones/abmS2.js"></script>
<script type="text/javascript" src="funciones/tesauro.js"></script>

<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>	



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
		<!--<li><a href='#' onClick='menu("i")'>Indemnizaciones</a></li>-->
		<li><a href="/camarasjuris/externo/index.php" title="Consultas" target="_blank">Consultas</a></li>
		<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="Tesauro" target="_blank">Tesauro</a></li>
		<li><a href="http://www.jus.mendoza.gov.ar" title="Página Principal" target="_blank">P&aacute;gina Principal</a></li>
		<li><a href="http://www.jus.mendoza.gov.ar/camarasjuris/pautas.php" title="Pautas de Sumarización" target="_blank">Pautas de Sumarización</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">

	<h2 id="titulo"></h2>
	<div id="esSql"></div>
	
<!--sonIndemniza-->	
	<div id="sonIndemniza">	
<!--sonDatosI-->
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
		</div><!--botoneraI-->			
	</div><!--sonDatosI-->			
	</div><!--sonIndemniza-->
	
<!--Indemnizaciones-->
	<div id="laIndemniza">
		<div id="esIndemnizaF">
		</div>
	</div>
	</div><!--id=laIndemniza-->
	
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
			<div class="c75l"><div class="subc"><input type="text" id="numero" class="cfallo" onpaste="return false"></div></div>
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
			   <!-- <select id="juez" name="select" class="cfallo">
			      <option id="cero" selected>Seleccionar</option>
			      <option id="uno" value="">uno</option>
			      <option id="dos" value="">dos</option><option id="tres" value="">tres</option>
			    </select>-->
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
              <input id="bLimpiarF" value="Limpiar" class="boton" onClick="limpiar('f')" type="button">	 
              <input id="bCancelarF" value="Cancelar" class="boton" onClick="cancelarF()" type="button" style="display:none; ">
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
		
		<div id="dMateria" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Materia:</label></div></div>
			<div class="c75l"><div class="subc">
			<select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select>
			</div></div>		
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('materia')"></div></div>	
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
				<!--<li><a id="lmodificaS" href="#" >Modifica Criterio de</a></li>-->
				<li><a href="#" onClick="">Cancelar</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="losSumarios"></div>
	</div><!--sonSumarios-->	

	<div id="esFSasociado">
		<div class="esCierra"><label>Cerrar</label>&nbsp;&nbsp;<a href="#" onClick="cierraAsociado()">|X|</a></div>
		<div id="esAsociado">
			<div ></div>
		</div>
	</div><!--esFSasociado-->
	
</div><!--cuerpo-->
<form action="loguin.php" method="post" id="f1" name="form"></form>
<div id="pie"></div>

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
	var estado = "usuario=tercera|tribunal=1CC3"; 
	//var estado = checkCookie(); //alert(estado);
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
	}
	
	ocultarTodo();
	document.getElementById('numero').onkeypress = soloNumeros;
	document.getElementById('numero').onblur = blurNumero;
	document.getElementById('fecha').onkeypress = valeFecha;
	//document.getElementById('fecha').onblur = blurFecha;
	document.getElementById('numeroI').onkeypress = soloNumerosI;
	//document.getElementById('bLimpiarF').onmouseover = stopEvent;
	//document.getElementById('bCancelarF').onclick = stopEvent;
	//document.getElementById('texto').onclick = function(){cierraT(); document.getElementById('texto').focus(); }
}
//FIN EVENTOS

function cierraAsociado(){
	var a = document.getElementById('esAsociado');
	borraHijos(a);
	document.getElementById('esFSasociado').style.display = "none";
	document.getElementById('esFSasociado').style.visibility = "hidden";	
}

function borra(id){
	if(id=="materia"){document.getElementById(id).value = "0"; }
	else{document.getElementById(id).value = ""; }
	document.getElementById(id).focus();
	return;	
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
			document.getElementById('materia').value = "0";
		break;		
		case "i": datos = document.getElementById('sonDatosI'); break;
	}	
	
	var Datos = new Array();
	Datos = getElementsByClass(datos,"cfallo","*");
	var lon = Datos.length; 
	for(i=0;i<Datos.length;i++){Datos[i].value = ""; }
	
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

function cancelarS(){
	limpiar("s");
	document.getElementById('sonDatosS').style.display = "none";
	document.getElementById('esFallo').style.display = "block";
	document.getElementById('sonSumarios').style.display = "block";
	document.getElementById('menuS').style.display = "block";
	document.getElementById('losSumarios').style.display = "block";
}

</script>
</body>
</html>
