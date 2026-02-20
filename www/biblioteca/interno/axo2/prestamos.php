<?php 
include('../prestamos2/funciones/ip.php');
$ip="";
$ip = getRealIpAddr(); //echo $ip;
if($ip==""){header("Location: www2.jus.mendoza.gov.ar"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BIBLIOTECA - ANEXO</title>
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="/biblioteca/interno/prestamos2/css/estilos.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all" >

<link rel="stylesheet" href="/biblioteca/interno/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1">
<script type="text/javascript" src="/biblioteca/interno/calendario/calendar.js"></script>
<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-setup.js"></script>

<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/eventos.js"></script>
<script type="text/javascript" src="funciones/prestamos.js"></script>
<!--
<script type="text/javascript" src="/biblioteca/interno/prestamos2/funciones/tabs2.js"></script>

<script type="text/javascript" src="/biblioteca/interno/prestamos2/funciones/busquedas2.js"></script>
-->
<style>
<!--
#esRespuesta{width:98.5%; margin-right:1%; }

#datosUs input{width:70%; margin:1px 5px 1px 0; }
#datosUs input.boton{width:85px; margin:10px 1px 10px 0; font-size:13px; }
-->
</style>

<title>BIBLIOTECA MART&Iacute;N ZAPATA</title></head>

<body>
<div id="menuD" class="fixed"></div>
<a name="arriba" id="arriba"></a>	
<div id="top">	
	<img src="/biblioteca/interno/axo1/images/logo.png">
	<div id="menuH">
		<ul><li><a href="/biblioteca/interno/prestamos2/index.php" title="Inicio" target="_self">Inicio</a></li>				
			<li><a href="/biblioteca/interno/prestamos2/movimientos.php" title="Movimientos" target="_self">Movimientos</a></li>
			<li><a href="/biblioteca/interno/prestamos2/prestamos.php" title="Prestamos" target="_self">Pr&eacute;stamos</a></li>		
			<li><a href="/biblioteca/interno/prestamos2/devoluciones.php" title="devoluciones" target="_self">Devoluciones</a></li>
		</ul>
	</div><!--menuH-->
</div><!--top-->


<div id="cuerpo">
<div id="contenido">
	<h4>PR&Eacute;STAMOS</h4>	
	<div id="esPantalla" class="subcolumns">
		<div id="izq" class="c50l">
			<div id="datosUs">
				<label>Apellido:</label> <input type="text" id="apellido">&nbsp;<a title="Borrar" class="equis" onclick="limpiarUs()" href="#"><img src="/biblioteca/interno/prestamos2/images/exit21.gif"></a>					
			</div>
				
			<div id="datosUn">
				<label>Inv.:</label> <input type="text" id="inventario">&nbsp;
				<label>Ubi.:</label> <input type="text" id="ubicacion">				
				<!--<a title='Buscar Unidad' class='lupa' onclick='validaUn("paraPrestar")' href='#'><img src="images/busca22.gif"></a>-->
				<a title='Borrar' class='equis' onclick='limpiarUn()' href='#'><img src="/biblioteca/interno/prestamos2/images/exit21.gif"></a>
			</div><!--datosUn-->
						
			<div id="neoUs" class="shadow"><div class="content"><h6 class="rojo">Nuevo Usuario</h6>
				<div id="datosUs" style="text-align:right; ">
					<label>DNI: </label><input id="neodni" type="text"><a href='#' class="equis" onClick='borra("neodni")'><img src="/biblioteca/interno/prestamos2/images/exit18.gif"></a><br>
					<label>Apellido: </label><input id="neoapellido" type="text"><a href='#' class="equis" onClick='borra("neoapellido")'><img src="/biblioteca/interno/prestamos2/images/exit18.gif"></a><br>
					<label>Nombre: </label><input id="neonombre" type="text"><a href='#' class="equis" onClick='borra("neonombre")'><img src="/biblioteca/interno/prestamos2/images/exit18.gif"></a><br>
					<label>Domicilio: </label><input id="neodomicilio" type="text"><a href='#' class="equis" onClick='borra("neodomicilio")'><img src="/biblioteca/interno/prestamos2/images/exit18.gif"></a><br>
					<label>Tel&eacute;fono: </label><input id="neotelefono" type="text"><a href='#'  class="equis" onClick='borra("neotelefono")'><img src="/biblioteca/interno/prestamos2/images/exit18.gif"></a><br>
					<label>E-mail: </label><input id="neomail" type="text"><a href='#' class="equis" onClick='borra("neomail")'><img src="/biblioteca/interno/prestamos2/images/exit18.gif"></a><br>
						<input id="bNeoUs" type="button" value="Grabar" class="boton" onClick="validaUs()">
						<input type="button" value="Borrar" class="boton" onClick="borraNeoUs()">
						<input type="button" value="Cancelar" class="boton" onClick="cancelaNeoUs()">					
				</div>
			</div></div><!--neoUs-->			
			
			<div id="buscando">Buscando...</div>
			<div id="esRespuesta"></div>
			
		</div><!--izq-->
		
		<div id="der" class="c50r">		
		
		<div class="shadow"><div class="content">
			<div id="esFecha"><label>Fecha: </label><input type="text" disabled="" id="fecha"><img width="30px" src="/biblioteca/interno/prestamos2/images/calender_48.gif" id="lanzador"></div>
			<div id="esBoleta">
				<div id="parcheUs">
					<div class="subcolumns"><div class="c100l">
					  <label class="menos11">Usuario:</label>
					  <div id="esUsuario"></div></div></div>
				</div><!--parcheUs-->
				
				<div id="sonUnidades">
					<div id="llevaUn"><div class="subcolumns"><div class="c100l">
					  <label class="menos11">Unidades:</label></div></div>
						<div class="subcolumns encabeza">
							<div class="c10l"><div class="centrado"><label>Inv.</label></div></div>
							<div class="c10l"><div class="centrado"><label>Ubica.</label></div></div>
							<div class="c70l"><div class="subcl"><label>Unidad</label></div></div>
							<div class="c10r"><div class="centrado"> </div></div>
						</div>
					</div><!--llevaUn-->					
				</div><!--sonUnidades-->
				<div class="controles">	
					<a onclick="validarPr()" href="#" id="linkAc">Prestar</a>&nbsp;		
					<a onclick="validarIm()" href="#" id="linkIm" style="display:none; " >Boleta</a>&nbsp;
					<a href="#" onclick="limpiarTodo()" id="linkCa">Cancelar</a>												
				</div><!--controles-->
				
				
			</div><!--esBoleta-->
		
		
		</div></div><!--class="shadow"-->
		
			
	
			
		</div><!--der-->
	</div><!--esPantalla-->
</div><!--contenido-->
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->
</div><!--cuerpo-->


<script type="text/javascript">
Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

var grabados = ""; //variable que indica los id_prestamos que se grabaron, la usan las funciones prestar(), limpiarTodo() y validarIm();

// EVENTOS
window.onload = function(){		
	$('fecha').value = esHoy();
	$('apellido').onkeypress = soloLetras; //events
	$('apellido').onkeyup = eApellido;	
	$('inventario').onkeypress = soloNumeros;
	$('inventario').onkeyup = validaUn;
	$('ubicacion').onkeypress = soloNumeros;
	$('ubicacion').onkeyup = validaUn;
	$('neodni').onkeypress = soloNumeros;
	$('neodni').onkeyup = eApellido;
	$('neoapellido').onkeypress = soloLetras;
	$('neoapellido').onkeyup = eApellido;
	$('neonombre').onkeypress = soloLetras;
	$('neonombre').onkeyup = eNombre;
	$('neodomicilio').onkeypress = letrasyNumeros;
	$('neodomicilio').onkeyup = salta;
	$('neotelefono').onkeypress = soloNumeros;
	$('neotelefono').onkeyup = salta;
	$('neomail').onkeypress = soloLetras;
	$('neomail').onkeyup = salta;
}

function limpiarTodo(){
	grabados = 0;
	$('apellido').value = "";
	$('inventario').value = "";
	$('ubicacion').value = "";
	borraHijos($('esRespuesta'));
	borraHijos($('esUsuario'));
	$('apellido').focus();
	
	var Un = getElementsByClass($("llevaUn"),"subcolumns","*")
	var lUn = Un.length;
	for(var i=2;i<lUn;i++){
		borraHijos(Un[i]);
		Un[i].parentNode.removeChild(Un[i]);	
	}	
	//$('esBoleta').style.display = "none";
	$('linkAc').style.display = "inline";
	$('linkIm').style.display = "none";
	//$('izq').style.display = "block";
}

function limpiarUs(){
	$('apellido').value = "";	
	borraHijos($('esRespuesta'));
	$('apellido').focus();	
}

function limpiarUn(){
	$('inventario').value = "";
	$('ubicacion').value = "";
	borraHijos($('esRespuesta'));
	$('inventario').focus();	
}

function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==13){
		if(id=="neodni"){$('neoapellido').focus(); }
		if(id=="neoapellido"){borraHijos($('esRespuesta')); $('neonombre').focus(); }
		if(id=="neonombre"){$('neodomicilio').focus(); }
		if(id=="neodomicilio"){$('neotelefono').focus(); }
		if(id=="neotelefono"){$('neomail').focus(); }
		if(id=="neomail"){$('bNeoUs').focus(); }		
	}
}

function eNombre(event){
	var evento = window.event || event; 	
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;	
	var lim = 0; //caracteres necesarios para realizar la busqueda
	var a = $('neoapellido').value; //alert(v);
	var n = $('neonombre').value;
	if(a!=""){
		buscarUs("",a,n,"","neoA"); //clientes.js
	}
}

function eApellido(event){ //alert(event.type);
	var evento = window.event || event; 	
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;	
	var lim = 0; //caracteres necesarios para realizar la busqueda
	var v = $(id).value; //alert(v);
	if(v!=""){		
		if(id=="apellido"){buscarUs("",v,"","","paraPrestar"); } //clientes.js
		if(id=="neoapellido" && tecla!=13){buscarUs("",v,"","","neoA"); }
		if(id=="neoapellido" && tecla==13){salta(event)}
		if(id=="neodni" && tecla!=13){buscarUs("","","",v,"neoD"); }
		if(id=="neodni" && tecla==13){salta(event)}
	}else{
		borraHijos($('esRespuesta'));	
	}	
}

function validaUn(){
	var inv = $('inventario').value;
	var ubi = $('ubicacion').value;
	var accion = "verEstado";
	if(inv!=""){buscarUn(accion,"","inventario",inv,"",""); } //buscar ejemplar prestamos.js	
	else{
		if(ubi!=""){buscarUn(accion,"","ubicacion",ubi,"",""); }
		else{return; }
	}
}

function noeligeUs(){
	borraHijos($('esUsuario'));
	$('esUsuario').innerHTML = '';
	$('apellido').focus();	
}

function eligeUs(idUs,ape,nom,doL,teL,maL){
//alert(idUs); alert(ape); alert(nom); alert(doL); alert(teL);
	$('esBoleta').style.display = "block";
	var usuario = '<div id="u'+idUs+'" class="linea"><span class="apenom">' + ape + ', ' + nom + '</span>';
	usuario+= ' - ' + doL + ' - <label>T&eacute;l. </label>' + teL;
	usuario+= ' - <label>Email: </label><a class="correo" href="mailto:'+ maL +'">' + maL + '</a>';
	usuario+= '<br><a id="xUs" href="#" style="float:right;" onClick="noeligeUs()" > <img src="images/noperson18.gif"> </a>';
	usuario+= '<div style="clear:right;"> </div>';
	usuario+= '</div>';
	$('esUsuario').innerHTML = usuario;
	borraHijos($('esRespuesta'));
	$('datosUn').style.display = "block";
	$('inventario').focus();
	return;
}


function noeligeUn(inventario){
//http://www.codexexempla.org/curso/curso_4_3_d.php#rmCh
   //elemento_padre.removeChild(nodo_a_eliminar);
   var n = "e" + inventario;
   $(n).parentNode.removeChild($(n));
   var aa = "a"+inventario;
   if($(aa)){ $(aa).innerHTML = "Seleccionar";	}   
}

function eligeUn(inventario,titulo,tomo,autor,aaaa,ubicacion){
//http://www.webmasterworld.com/forum91/3975.htm
	//var m = "Inv.: " + inventario; m+= "\nTitulo: " + titulo; m+= "\nTomo: " + tomo;
	//m+= "\nAutor: " + autor; m+= "\nAño: " + aaaa; 	m+= "\nUbica: " + ubicacion; alert(m); //return;
	var visible = "";
	visible = $('linkIm').style.display; 
	//alert(visible);
	if(visible=="inline" || visible=="block"){
		borraHijos($('esUsuario'));
		var Un = getElementsByClass($("llevaUn"),"subcolumns","*")
		var lUn = Un.length;
		for(var i=2;i<lUn;i++){
			borraHijos(Un[i]);
			Un[i].parentNode.removeChild(Un[i]);	
		}	
		$('linkAc').style.display = "inline";
		$('linkIm').style.display = "none";
	}
	var aux = "e"+inventario;
	if($(aux)){
		var aa = "a"+inventario;
   		$(aa).innerHTML = "<label>Seleccionado</label>";
		return; 
	}
	$('esBoleta').style.display = "block";	
	$('sonUnidades').style.display = "block";
	var un = titulo; 	
	if(autor==""){autor = " - "; }
	un+= '<br><label>Autor: </label>' + autor; // alert(un);
	if(tomo!=""){un+= ' | <label>Tomo: </label>' + tomo; }
	var tr = document.createElement("DIV");
	tr.id = 'e' + inventario;
	//tr.style = "borderBottom:1px solid #F8F8F8;";  return;
	tr.className = "subcolumns lista"
	var td1 = document.createElement("DIV"); 
	td1.className = "c10l"; 
	var dd = document.createElement("DIV");
	dd.className = "subc";
	dd.innerHTML = inventario;
	td1.appendChild(dd);
	tr.appendChild(td1);
	
	var td2 = document.createElement("DIV");
	td2.className = "c10l"
	var dd = document.createElement("DIV");
	dd.className = "subc";
	dd.innerHTML = ubicacion;
	td2.appendChild(dd);
	tr.appendChild(td2);
	
	var td3 = document.createElement("DIV");
	td3.className = "c70l"
	var dd = document.createElement("DIV");
	dd.className = "subcl";
	dd.innerHTML = un;
	td3.appendChild(dd);
	tr.appendChild(td3);
	
	var td4 = document.createElement("DIV");
	td4.className = "c10r"
	var dd = document.createElement("DIV");
	dd.className = "centrado";
	dd.id = "x" + inventario;
	var li = document.createElement("A");
	li.className = "button";
	li.title = "Eliminar Unidad";
	var t = document.createTextNode("X");
	li.onclick = function(){noeligeUn(inventario); }
	li.appendChild(t);
	dd.appendChild(li);
	td4.appendChild(dd);
	tr.appendChild(td4);	
	$('llevaUn').appendChild(tr);
	var aa = "a"+inventario;
	$(aa).innerHTML = "<label>Seleccionado</label>";
}

function ver(n){
	$('datosUn').style.display = "none";
	$('datosUs').style.display = "none";
	if(n=="un"){n= $('datosUn'); }
	if(n=="us"){n= $('datosUs'); }
	n.style.display = "block";
}

function validarPr(){
	var idUs= "";
	var Inv = new Array();
	var fec = Date.parse($('fecha').value);
	var hoy = new Date();
	var aa=hoy.getYear();
	if(aa < 1000){aa+=1900; }
	var dd=hoy.getDate();
	var mm=hoy.getMonth(); mm = mm + 1;
	var actual = dd+"/"+mm+"/"+aa; //alert(actual);
	hoy = Date.parse(actual);
	if(fec > hoy){
		alert("\nError: Fecha Inválida!\nPosterior a la fecha actual.\n");
		return false;
	}else{
		fec = $('fecha').value;
		var Fec = fec.split("/");
		fec = Fec[2]+Fec[1]+Fec[0];
	}
	//* id_usuario	
	var D = 0;
	D = getElementsByClass($('esUsuario'),"linea","*");
	var lD = D.length
	if(lD==0){
		alert("\nError: Ingresar Usuario.\n");
		$('apellido').focus();
		return;
	}else{
		if(lD==1){
			var aux = D[0].id;
			idUs=aux.slice(1);	
		}
	}
	//leer inventarios de unidades
	var Un = getElementsByClass($("llevaUn"),"subcolumns lista","*");
	var lUn = Un.length; //alert(lUn); return;
	if(lUn>0){
		for(var i=0;i<lUn;i++){
			if(Un[i].id){
				var aux = Un[i].id
				aux = aux.slice(1);
				if(aux>0){Inv.push(aux); }
			}//agregar id al vector		
		}
	}else{
		if(lUn==1){
			alert("\nError: Ingresar Unidades a Prestar.\n");
			$('inventario').focus();
			return;
		}		
	}
	
	if(idUs!="" && Inv.length>0){
		prestar(idUs,Inv,fec);
	}else{
		if(Inv.length==0){
			alert("\nError: Ingresar Unidades a Prestar.\n");
			$('inventario').focus();
			return;
		}
	}	
}

function prestar(idUs,Inv,fec){//Inv es un vector porque pueden prestarse uno o más libros
	//$('izq').style.display = "none";
	$('linkAc').style.display = "none";
	$('linkIm').style.display = "none";
	$('xUs').style.display = "none";
	$('linkCa').onclick = function(){alert("\nEspere..\n"); }
	
	borraHijos($('esRespuesta'));
	var parametros = "funcion=prestar";
	parametros+= "&fecha=" + encodeURIComponent(fec);
	parametros+= "&id_usuario=" + idUs;
	parametros+= "&Inventario=" + Inv;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/prestamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			// $si."@@".$no."@@".$idsP;
			var resp = ajax.responseText; //alert(resp);  return;			
			var r = resp.split("@@");		
			if(r[0]!=""){
				var u =  r[0].split(",");
				var lu= u.length;
				for(i=0;i<lu;i++){
					var id = "x" +  u[i];
					var id2 = "e" + u[i];
					borraHijos($(id));
					$(id2).className = "subcolumns";
					$(id2).id="gr" + u[i];
					var imagen = document.createElement("img");
            		imagen.src = "images/check15.gif";
					$(id).appendChild(imagen);					
				}
				grabados = r[2];
				$('linkIm').style.display = "inline";
				$('linkCa').onclick = function(){limpiarTodo(); }
			}						
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}

function validarIm(){
	var fec = $('fecha').value;
	var Fec = fec.split("/");
	fec = Fec[2]+Fec[1]+Fec[0];
	var D = 0;
	D = getElementsByClass($('esUsuario'),"linea","*");
	var lD = D.length
	if(lD==0){
		alert("\nError: No Usuario.\n");	
		return;
	}else{
		if(lD==1){
			var aux = D[0].id;
			idUs=aux.slice(1);	 
		}
	}
	if(grabados!="" && idUs!=""){
		var Url = "/biblioteca/interno/prestamos2/boleta.php?idsP="+grabados;
		Url+= "&id_usuario=" + idUs;
		Url+= "&fecha=" + fec;
		var nombre = "BOLETA";
		var ventana = window.open(Url,nombre);
		ventana.focus();
	}
}

function cargarUs(){
	borraHijos($('esRespuesta'));
	$('neoUs').style.display = "block";
	$('datosUs').style.display = "none";
	$('datosUn').style.display = "none";
	$('neodni').focus();
	$('neoapellido').value =  $('apellido').value.trim().toUpperCase();
	
}

function borra(id){
	$(id).value = "";
	$(id).focus();
}

function borraNeoUs(){
 $('neodni').value = "";
 $('neoapellido').value = "";
 $('neonombre').value = "";
 $('neodomicilio').value = "";
 $('neotelefono').value = "";
 $('neomail').value = "";
 return; 
}

function cancelaNeoUs(){
	borraNeoUs();
	$('neoUs').style.display = "none";
	$('datosUs').style.display = "block";
	$('datosUn').style.display = "block";
	
}

function validaUs(){
	var antes = $('esRespuesta').innerHTML;
	if(antes!=""){alert("\nUsuario Existente.\n"); return; }
	var msg = "";
	var dni = $('neodni').value; dni = dni.trim();
	var apellido = $('neoapellido').value; apellido = apellido.trim();
	if(apellido==""){msg+= "\nIngresar Apellido."; }
	apellido = apellido.toUpperCase();
	var nombre = $('neonombre').value; nombre = nombre.trim();
	if(nombre==""){msg+= "\nIngresar Nombre."; }
	nombre = nombre.toUpperCase();
	var domicilio = $('neodomicilio').value; domicilio = domicilio.trim();
	if(domicilio==""){msg+= "\nIngresar Domicilio."; }
	domicilio = domicilio.toUpperCase();
	var telefono =  $('neotelefono').value; telefono = telefono.trim();
	if(telefono==""){msg+= "\nIngresar Teléfono."; }
	var mail =  $('neomail').value; mail = mail.trim();
	if(mail==""){msg+= "\nIngresar Email."; }
	mail = mail.toLowerCase();
	if(msg!=""){
		msg = "\nERROR:" + msg; 
		alert(msg);
		return;
	}
	var parametros = "funcion=altaUs";
	parametros+= "&dni=" + encodeURIComponent(dni); 
	parametros+= "&apellido=" + encodeURIComponent(apellido); 
	parametros+= "&nombre=" + encodeURIComponent(nombre); 
	parametros+= "&domicilio=" + encodeURIComponent(domicilio);
	parametros+= "&telefono=" + encodeURIComponent(telefono);  
	parametros+= "&mail=" + encodeURIComponent(mail); 
	//parametros+= "&accion=" + encodeURIComponent(accion); 
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/usuarios.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;
			var r = resp.replace(/\n/ig,"");	
			$('esRespuesta').innerHTML = r; //return;			
			if(r==""){alert("\nERROR AL GRABAR.\n"); }
			else{
				cancelaNeoUs();
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}

</script>
</body>
</html>
