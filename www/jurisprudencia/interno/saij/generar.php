<?php 
/*include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
if($ip==""){header("Location: http://www.jus.mendoza.gov.ar"); exit; }*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/buscar.js"></script>
<title>S.A.I.J</title>
<style>
#esListado .subcolumns{ border-bottom:1px solid #000000; padding:5px 0;}
#esListado .subcolumns div{font-size:12px; }
</style>

</head>
<body>

<div id="contenedor">
<div id="top"><h1 id="nombreTri">S.A.I.J.<br></h1></div>
<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" class="activo" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
	</ul>
</div><!--menuh-->


<div id="cuerpo">
<div id="sonDatos">

</div><!--sonDatos-->
	<div class="subcolumns">
		<div class="c100l">
			<label>A&ntilde;o: </label> <select id="aa"></select> 
			<label>Origen: </label> <select id="ta">
			  <option value="sc">Corte</option>
			  <option value="cc">C&aacute;maras</option>
			</select> 					
			<input id="bBusca" type="button" value="Buscar" >
		</div>
	</div>

<div id="esListado">

</div>

<!--
<div class="subcolumns">
	<div class="c10l">Fecha</div>
	<div class="c10l">Expte.</div>
	<div class="c50l">Caratula</div>
	<div class="c10l">S</div>
	<div class="c10l">c</div>
	<div class="c10r">e</div>	
</div>

-->
</div><!--cuerpo-->

<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->

</div><!--contenedor-->


<script language="javascript" type="text/javascript" >

window.onload = function(){
	sonAa(); // buscar.js
	$('bBusca').onclick = armaBusca;
}

function armaBusca(){
	var aa = $('aa').value;
	var ta = $('ta').value;		
	
	busca(ta,aa,'','','','','','','','','','');
//ta:tabla: corte o carmaras - aa:año de la sentencia
//idf:sc_fallos.id, fa:sc_fallos.fallo, fe:sc_fallos.fecha
//nu:sc_fallos.expediente, ca:sc_fallos.actor, sa:sc_fallos.sala 
//ids:sc_sumarios.sumario 
//idsa:sc_saij.id_saij, nf:sc_saij.num_f, ns:sc_saij.num_s
	
}

function procesa(){
	var Fallos = [];   
	var f="";
	var estado = "";
	$('sinCargar')	
	var inputs = $('sinCargar').getElementsByTagName('input');	
	for(var i=0; i<inputs.length; i++){
		var tipo = inputs[i].getAttribute("type");
		if(tipo=="checkbox"){
			if(true===(estado=inputs[i].checked)){
				f = inputs[i].id; 
				f = f.replace('n',''); //alert(f);
				Fallos.push(f);						
			}
		}//(tipo=="checkbox")
	}//for			
	if(Fallos.length > 0){
		var parametros = "funcion=procesa";	
		parametros+= "&fallos=" + Fallos;
		parametros+= "&ta=" + $('ta').value;		
		parametros+="&aa=" + $('aa').value;
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; alert(resp); //return;			
				armaBusca();
				//$('esListado').innerHTML = resp; //return;
				//var r = resp.split("@@");
				
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");}  
		
		
	
	}//(Fallos.length > 0)
}


function checVerifica(o){ 	
	var estado = o.checked;		
	var inputs = $('sinCargar').getElementsByTagName('input');	
	for(var i=0; i<inputs.length; i++){
		var tipo = inputs[i].getAttribute("type");
		if(tipo=="checkbox"){inputs[i].checked=estado; }
	}			
	if(estado===true){$('b_procesa').disabled=false; }
	if(estado===false){
		$('b_procesa').disabled=true; 
		i=0;
	}			
	$('contador').innerHTML = 'Fallos Seleccionados: ' + i; 
	return;	
}


function indivi(){
	$('todos').checked = false;
	var t=0; 
	var inputs = $('sinCargar').getElementsByTagName('input')
	for(var i=0; i<inputs.length; i++){
		var tipo = inputs[i].getAttribute("type");
		if(tipo=="checkbox"){
			var estado= inputs[i].checked; 
			if(estado===true){t++; }
		}
	}	
	if(t>0){$('b_procesa').disabled=false;}
	if(t==0){$('b_procesa').disabled=true; }
	$('contador').innerHTML = 'Fallos Seleccionados: ' + t; 
	return;	
}


/*window.onload = function(){
	document.getElementById('usuario').onkeyup = salta;
	document.getElementById('clave').onkeyup = salta;
	var estado = checkCookie(); //alert(estado); 
	if(estado=="false" || estado==false){
		document.getElementById('cuerpo').style.display = "block";
		document.getElementById('usuario').focus();	
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		document.getElementById('cuerpo').style.display = "none";
		//verTribunal(tri);	//jueces.js
		var ip = document.getElementById('ip').innerHTML;
		alert("BIENVENDIDO!!\nSu ip es: " + ip);
		document.getElementById('f1').action = "carga.php";
		document.getElementById('f1').submit();
	}
}

// teclas: 
// 8=Borra Uno Hacia Atrás; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atrás; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo;
// 46=Punto "."; 47=Barra "/";
function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==40 || tecla==13 || tecla==9){
		if(id=="usuario"){document.getElementById('clave').focus(); }
		if(id=="clave"){validarUsuario(); }
	}
	return;	
}
*/
</script>

</body>
</html>
