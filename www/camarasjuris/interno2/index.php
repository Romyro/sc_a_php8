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

<title>CAMARAS JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">

<link rel="stylesheet" href="/camarasjuris/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1" />
<script type="text/javascript" src="/camarasjuris/calendario/calendar.js"></script>
<script type="text/javascript"  src="/camarasjuris/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/camarasjuris/calendario/calendar-setup.js"></script>

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/events.js"></script>

<script language="javascript" type="text/javascript">
//VERSION DE INTERNET EXPLORER
var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}

//Habilitar busqueda desde fecha cuando hay mas de un fallo con el mismo tribunal y numero de expte
var busFe = false; 
</script>

<title>JURISPRUDENCIA</title></head>

<body>
<div id="contenedor">
	<div id="top">
		<div id="nombreTri">Sexta C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial</div>
		<div id="datosTop"><span id="tribunal">1CC6</span> | <span id="ip">10.20.3.41</span></div>
	</div><!--top-->
	
	<div id="menuh">
		<ul><li><a title="Jurisprudencia" href="/camarasjuris/interno2/index.php" target="_self">Jurisprudencia</a></li>
			<li><a title="Consultas" href="/camarasjuris/externo/index.php">Consultas</a></li>
			<li><a title="Tesauro" href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php">Tesauro</a></li>
			<li><a title="Página Principal" href="http://www.jus.mendoza.gov.ar">P&aacute;gina Principal</a></li>
			<li><a target="_blank" title="Pautas de Sumarizacion" href="http://www.jus.mendoza.gov.ar/camarasjuris/pautas.php">Pautas de Sumarizaci&oacute;n</a></li>
		</ul>
	</div><!--menuh-->
	
	<div id="cuerpo">
		<h2>JURISPRUDENCIA</h2>
		
		<div id="esFallo">
			<div id="menuF">
				<ul><li><a onclick="editaF()" href="#" id="lmod">Modificar Fallo</a></li>
					<li><a onclick="eliminaF()" href="#" id="leli">Eliminar Fallo</a></li>
					<li><a onclick="menu('a')" href="#">Cancelar</a></li>
				</ul>
			</div><!--menuF-->
			<div id="elFallo"></div><!--elFallo-->
		</div><!--esFallo-->
		
		<div id="sonDatosF">
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" onpaste="return false" id="numero"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('numero')" class="x" value="X"></div></div>				
			</div>
			
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text"id="fecha"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" id="lanzador" class="x" value=".."></div></div>
			</div>	
				
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" id="caratula"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('caratula')" class="x" value="X"></div></div>				
			</div>		
			
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Juez:</label></div></div>
				<div class="c75l"><div id="esJuez" class="subcl"><input type="text" id="juez"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('juez')" class="x" value="X"></div></div>				
				</div>			
			
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Ubicaci&oacute;n:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" id="ubicacion"></div></div>	
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('ubicacion')" class="x" value="X"></div></div>												
			</div>
			
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>www:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" id="www"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('www')" class="x" value="X"></div></div>				
			</div>		
			
			<div class="subcolumns">
				<div class="c15l"><div class="subcr">&nbsp;</div></div>
				<div class="c85r"><div class="subcl">			
				  <input type="button" class="boton" value="Grabar" id="babmF" onClick="grabaF()">					
				  <input type="button" onclick="limpiarF()" class="boton" value="Limpiar" id="bLimpiarF">	 
				  <input type="button" onclick="cancelarF()" class="boton" value="Cancelar" id="bCancelarF">
				</div></div>
			</div>			
		</div><!--sonDatosF-->
		
		
		<div id="sonDatosS">
			<div class="subcolumns" id="dMantiene">
				<div class="c15l"><div class="subcr"><label>Mantiene:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" value="id_sumario mantiene" id="id_mantiene"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" onclick="buscaS()" value="B" id="b_modi" class="x"></div></div>
			</div><!--dMantiene-->
			
			<div class="subcolumns" id="dModifica">
				<div class="c15l"><div class="subcr"><label>Modifica:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" value="id_sumario modifica" id="id_modifica"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('id_modifica')" class="x" value="X"></div></div>
			</div><!--dModifica-->
		
			<div class="subcolumns" id="dMateria">
				<div class="c15l"><div class="subcr"><label>Materia:</label></div></div>
				<div class="c75l"><div class="subcl">
					<select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select>
				</div></div>		
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('materia')" class="x" value="X"></div></div>	
			</div>
		
			<div style="top: 100px; left: 55%;" id="sTe"></div>
		
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Voces:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" id="tes" onkeyup="busT()"></div></div>			
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('tes')" class="x" value="X"></div></div>			
			</div>
		
			<div class="subcolumns" id="delTe">		
				<div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div>
				<div class="c85r"><div id="elTe" class="subcl"></div></div>						
			</div>
	
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Texto:</label></div></div>
				<div class="c75l"><div class="subcl"><textarea rows="" cols="" id="texto"></textarea></div></div>
				<div class="c10r"><div class="subcl"><input type="button" onclick="borra('sumario')" class="x" value="X"></div></div>
			</div>
	
			<div class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Sumario:</label></div></div>
				<div class="c75l"><div class="subcl"><label id="idS">idS</label></div></div>
				<div class="c10r"><div class="subcl">&nbsp;</div></div>
			</div>
	
			<div class="subcolumns">
				<div class="c15l"><div class="subcr">&nbsp;</div></div>
				<div class="c85r"><div class="subcl">			
					<input type="button" class="boton" value="Grabar" id="babmS">
				      <input type="button" onClick="limpiarS()" class="boton" value="Limpiar" id="bLimpiarS"><input type="button" onclick="cancelarS()" class="boton" value="Cancelar" id="bCancelarS"></div></div>
			</div>		
		</div><!--sonDatosS-->		
		
		<div id="sonSumarios">
			<div id="menuS">
				<ul><li><a onclick="lneoS()" href="#" id="lneoS">Cargar Nuevo Sumario</a></li>
					<li><a onclick="mantieneS()" href="#" id="lmantieneS">Mantiene Criterio de</a></li>
					<li><a onclick="" href="#">Cancelar</a></li>
				</ul>
			</div><!--menuS-->			
			<div id="losSumarios"></div>		
		</div><!--sonSumarios-->
		
		<div id="esFSasociado">
			<div class="esCierra"><label>Cerrar</label>&nbsp;&nbsp;<a onclick="cierraAsociado()" href="#">|X|</a></div>
			<div id="esAsociado"></div>
		</div><!--esFSasociado-->
		
		
	</div><!--cuerpo-->
	
	<div id="pie">PIE</div><!--pie-->
</div><!--contenedor-->
<script language="javascript" type="text/javascript">

Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará el calendario
});


window.onload = function(){	
	$('numero').focus();
	$('numero').onkeypress = soloNumeros; //events
	$('numero').onkeyup = eBuscaIni;	
	$('fecha').onkeypress = soloNumeros;	
	$('fecha').onblur = eVerFecha;
	$('fecha').onkeyup = salta;
	$('caratula').onkeyup = salta;
	$('juez').onkeyup = salta;
	$('ubicacion').onkeyup = salta;	
	$('www').onkeyup = salta;	
}



/*function buscaIni(){
	var numero = $('numero').value;
	var tribunal = $('tribunal').innerHTML;
	var fecha = $('fecha').value;
	if(numero!="" && tribunal!=""){
		buscarF("",tribunal,fecha,numero,"","","altaF");
	}
}*/

function grabaF(){
	var accion = "altaF"; 
	var tribunal = $('tribunal').innerHTML;
	if(tribunal!=""){
		abmF(accion,"",tribunal);
	}else{
		alert("\nERROR GRAVE: \nFuncion grabaF:\nTribunal no definido.\n");
		return;
	}		
}

function editaF(idF){
	if(idF==0 || idF==""){ 
		alert("\nERROR GRAVE: \nFuncion editaF:\nidF no definido.\n");
		return;
	}
	buscarF(idF,"","","","","","editaF");
}

function buscarF(idF,tri,fec,num,car,jue,accion){
	if(idF=="" && tri=="" && fec=="" && num=="" && car=="" && jue=="" && accion==""){return; }	
	var parametros = "funcion=buscarF";
	parametros+= "&idF=" + idF;
	parametros+= "&tribunal=" + tri;
	parametros+= "&fecha=" + fec;
	parametros+= "&numero=" + num;
	parametros+= "&caratula=" + car;
	parametros+= "&juez=" + jue;
	parametros+= "&accion=" + accion; 	//alert(parametros); return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){					
			var resp = ajax.responseText;//alert(resp); return;
			//var r = resp.replace(/\n/ig,"");	
			var r = resp.split("@@");
//* buscaIniN			
			if(accion=="buscaIniN"){//$can."@@".$fa."@@".$su		
				var can = r[0];
				if(r[0]==1){//Un solo fallo					
					$('esFallo').innerHTML = r[1];
					$('losSumarios').innerHTML = r[2];
					$('numero').blur();
				}				
				if(r[0]>1){
					$('fecha').focus();
					busFe = true; //búsqueda desde Fecha.
				}				
				if(r[0]==0){
					$('fecha').focus();
					busFe = false; //búsqueda desde Fecha.
				}
			}//(accion=="buscaIniN")
			
			if(accion=="buscaIniF"){//$can."@@".$fa."@@".$su		
				var can = r[0];
				if(r[0]==1){//Un solo fallo					
					$('esFallo').innerHTML = r[1];
					$('losSumarios').innerHTML = r[2];					
				}//(r[0]==1)				
				if(r[0]==0){
					$('caratula').focus();
					busFe = false; //búsqueda desde Fecha.
				}//(r[0]>1)
			}//(accion=="buscaIniF")
			
//* editaF			
			if(accion=="editaF"){//$can."@@".$idF."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."$sum=""
			
				var idF=r[1];
				var tri=r[2];
				$('fecha').value=r[3];
				$('numero').value=r[4];
				$('caratula').value=r[5];
				$('juez').value=r[6];
				$('ubicacion').value=r[7];
				$('www').value=r[8];
				var babmF = $('babmF');				
				eval('babmF.onclick= function(){abmF("m",idF,tri)}');
			}//(accion=="editaF")
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}


function abmF(accion,idF,tribunal){// accion = altaF:alta, m:modificacion
	//alert(accion); alert(idF); alert(tribunal);	
	var parametros = "";
	if(accion=="m"){
		parametros+="funcion=modificaF";			
		if(idF==""){alert("\nERROR FATAL\nidF no especificado.\nFuncion abmF: modificar.\n");
			return;
		}else{parametros+="&id_fallo=" + encodeURIComponent(idF);}
	}//(a=="m")
	
	if(accion=="altaF"){parametros+="funcion=altaF"; }	
	
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	if(tribunal==""){alert("\nERROR FATAL:\nTribunal no especificado.\nFuncion abmF.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var numero = $('numero').value;
	numero = numero.trim();
	if(numero==""){alert("\nERROR: Ingresar Numero.\n");
		$('numero').focus();
		return;
	}else{parametros+="&numero=" + encodeURIComponent(numero);}
	
	var fecha = $('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		$('fecha').focus;
		return;
	}else{//(fecha=="")
		//validar fecha
		var patron = /^(0?[1-9]|[12][0-9]|3[01])[\/](0?[1-9]|1[012])[\/](19|20)\d{2}$/; 
		var v = patron.test(fecha); 
		if(v==true){//esta en el formato correcto
			//Comparar que no sea posterior a la fecha de hoy
			var hoy = new Date();
			hoy = new Date(hoy.getFullYear(),hoy.getMonth(),hoy.getDate()); //alert(hoy);
			var F = fecha.split("/");
			var fec = new Date(F[2],F[1]-1,F[0]); //alert(fec);
			if(hoy<fec){
				var msg = "\nERROR: Fecha del fallo\n";
				msg+= "NO DEBE ser posterior a la actual:\n";
				msg+= hoy.getDate() + "/" + (hoy.getMonth()+1) + "/" +hoy.getFullYear();
				msg+= "\n";
				alert(msg);
				$('fecha').focus();
				return;
			}//(hoy<fec)
		}//(v==true)	
		parametros+="&fecha=" + encodeURIComponent(fecha);
	}//(fecha=="")

	var caratula = $('caratula').value;
	caratula = caratula.trim();
	caratula = caratula.toUpperCase();	
	if(caratula==""){
		alert("\nERROR: Ingresar Carátula.\n");
		$('caratula').focus();
		return;
	}else{
		$('caratula').value = caratula;
		parametros+="&caratula=" + encodeURIComponent(caratula);
	}
	
	var juez = $('juez').value;
	juez = juez.trim();
	if(juez!=""){
		juez = juez.toUpperCase();
		$('juez').value = juez;
	}
	parametros+="&juez=" + encodeURIComponent(juez);
	
	var ubicacion = $('ubicacion').value;
	ubicacion = ubicacion.trim();
	ubicacion = ubicacion.toUpperCase();
	$('ubicacion').value = ubicacion;
	parametros+="&ubicacion=" + encodeURIComponent(ubicacion);
		
	var www = $('www').value;		
	www = www.trim();
	$('www').value = www;
	parametros+="&www=" + encodeURIComponent(www);		
	
	alert(parametros); //return;	
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$antesCamF."@@".$afe."@@".$fa."@@".$su						
			var resp = ajax.responseText; alert(resp); //return; 
			var r = resp.split("@@");	
			if(r[0]==1){//el fallo existe desde antes
				limpiarF();
				var babmF = $('babmF');				
				eval('babmF.onclick= function(){}');
				limpiarS();	
				$('esFallo').innerHTML = r[2];
				$('losSumarios').innerHTML = r[3];				
			}//(r[0]==1)
		/*	
			if(r[0]!=""){
				$('sonDatosF').style.display = "none";	
				$('titulo').style.display = "none";
				$('esFallo').style.display = "block";
				$('sonSumarios').style.display = "block";
				$('menuS').style.display = "block";
				$('losSumarios').style.display = "block";									
				$('elFallo').innerHTML = r[0];
				if(r[1]!=""){$('losSumarios').innerHTML = r[1]; }					
			}else{//(resp!="")
				//$('sonDatosF').style.display = "block";				
				//alert("\nERROR al grabar/modificar.\n");
			}//(resp!="")
			*/
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}

function limpiarF(){
	$('numero').value = "";	
	$('fecha').value = "";
	$('caratula').value = "";
	$('juez').value = "";
	$('ubicacion').value = "";
	$('www').value = "";
}

function limpiarS(){
	$('materia').value = "0";
	$('numero').value = "";	
	$('tes').value = "";
	$('numero').value = "";
	borraHijos($('elTe'));
	$('texto').value = "";	
	$('idS').innerHTML = "";
}
/*
function buscarFS(idF,tri,fec,num,car,jue,idS,mat,voc,sum){	
	if(idF=="" && tri=="" && fec=="" && num=="" && car=="" && jue=="" && idS=="" && mat=="" && voc=="" &&sum==""){return; }	
	var parametros = "funcion=buscarFS";
	parametros+= "&idF=" + idF;
	parametros+= "&tri=" + tri;
	parametros+= "&fec=" + fec;
	parametros+= "&num=" + num;
	parametros+= "&car=" + car;
	parametros+= "&jue=" + jue;
	parametros+= "&idS=" + idS;
	parametros+= "&mat=" + mat;
	parametros+= "&voc=" + voc;
	parametros+= "&sum=" + sum;
	alert(parametros);
}
*/
</script>
</body>
</html>
