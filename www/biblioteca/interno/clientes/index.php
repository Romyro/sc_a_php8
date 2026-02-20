<?php
/*echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
exit;*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>BIBLIOTECA MART&Iacute;N ZAPATA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<script type="text/javascript" src="funciones/ajax.js"></script>
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">

<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; }
body{width:96%; margin:0 auto; border:1px solid #000; background-color:#666666; color:#FFFFFF; }
#contenendor{margin:5px 0px 5px 0px; }

#menuTop{position:fixed; width:96%; top:0; background-color:#FFFFFF; display:block; margin:0; padding:0; font-size:75%; }
/* MENU HORIZONTAL */
ul#nav {list-style-type: none; margin:0; padding: 0; overflow: hidden; background-color:#ED7C0A; }
ul#nav li{float:left; border-right:1px solid #FFFFFF;}
ul#nav li a {display: block; color: white; text-align: center; padding: 10px 12px; text-decoration: none; font-weight:bold; }
ul#nav li a:hover:not(.active){background-color:#87C540;  }
.active{background-color:#FFFFFF; text-align:left; color:#000000; }
/*fin menu horizontal*/

#top h3{padding:20px 10px; }
#esCantidad{padding:10px; }

#esListado{overflow:auto; }
#esListado div.linkC{margin:0; border-top:1px solid #BBBBBB; }
#esListado div.linkC a{display:block; padding:5px 5px 5px 15px; font-size:12px; cursor:pointer; }
#esListado div.linkC a:hover{background-color:#CCCCCC; color:#009900; }

#esListado div.linksB{text-align:right; padding:5px 15px 5px 10px; background-color:#CCCCCC; }

#esListado div.linksB a{padding:5px 15px; font-size:12px; font-weight:bold; color:#FFFFFF; text-decoration:none; margin:0; border-left:1px solid #ffffff; }
#esListado div.linksB a:hover{background-color:#009900;  }


#esCliente{border-top:2px solid #FFFFFF; padding:15px; font-size:15px;}
#esCliente .magistrado, #esCliente .funcionario, #esCliente .otro{text-align:right; font-weight:bold; }
#esCliente .magistrado{color:#ED7C0A; }
#esCliente .funcionario{color:#00CC00; }
#esCliente .otro{color:#66FFFF; }
#esCliente b{font-weight:bold; font-size:inherit; }
#esCliente b.mayor{font-size:16px; }
#esCliente label{font-size:11px; font-weight:bold; color:#CCCCCC; }
#esCliente label.color{color:#33FFFF; }
#esCliente a.correo{color:#FFFFFF; font-size:inherit; font-weight:bold; }

.subcolumns div div select, .subcolumns div div input[type="text"], .subcolumns div div textarea, .subcolumns div div label{font-size:75%;  }

.subcolumns div div select, .subcolumns div div input, .subcolumns div div textarea, .subcolumns div div label{margin:0; }

.subcolumns div div input.bot, .subcolumns div input.bot {height:auto; font-size:10px; color:#FF0000; font-weight:bold; text-transform:uppercase;}

.subcolumns div div select{width:30%; }
.subcolumns div div #dni{width:67.9%;  }
.subcolumns div div input[type="text"]{width:98.6%; }
.subcolumns div div #observaciones{width:98.6%; }
.subcolumns div div #categoria{width:99.2%; }

#sonDatos{display:none; z-index:1; }

#sonDatos div.caja01{border:0px solid #FFFFFF; padding:3px 3px 3px 20px; margin:20px 0 10px 0;; font-size:75%; font-weight:bold; color:#FFFFFF; background-color:#BBBBBB; }

#sonDatos #masDatos #botonera.botonera{text-align:center; }

#pie{position:absolute; bottom:0px; margin-bottom:0; padding-bottom:1px; 
text-align:right; display:block; width:96%; z-index:10; }
#pie p{text-align:right; padding:5px 0 1px 1px; margin:0; font-size:12px; }


html body div#contenedor div#cuerpo div#menuTop ul#nav li#l_i{visibility:hidden; }
</style>

</head>

<body>
<div id="contenedor">
<div id="top"><h3 onmousedown="isKeyPressed(event)">REGISTRO DE USUARIOS | BIBLIOTECA MART&Iacute;N ZAPATA</h3></div><!--top-->
<div id="cuerpo">
	<div id="menuTop">
		<ul id="nav">	
			<li id="l_b"><a href="#" onClick="busca()">&nbsp;BUCAR&nbsp;&nbsp;&nbsp;</a></li>							
			<li id="l_t"><a href="#" onClick="ve('t')" >&nbsp;TODOS&nbsp;&nbsp;&nbsp;</a></li>
			<li id="l_m"><a href="#" onClick="ve('m')" >&nbsp;MAGISTRADOS&nbsp;</a></li>
			<li id="l_f"><a href="#" onClick="ve('f')" >&nbsp;FUNCIONARIOS&nbsp;</a></li>
			<li id="l_r"><a href="#" onClick="ve('r')" >&nbsp;OTROS&nbsp;</a></li>
			<li id="l_i"><a href="#" onClick="carga()" >&nbsp;CARGA&nbsp;</a></li>			
		</ul><!--nav-->		
	</div><!--menuTop-->	
	
	<div id="esBuscar">		
			<!--Apellido-->			
			<div id="dAp" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Apellido/s:</label></div></div>
				<div class="c75l"><div class="subcl"><input type="text" id="ape" ></div></div>
				<div class="c10r"><div class="subcl">
					<input class="bot" type="button" value="x" onClick="borra('ape')" >
				</div></div>
			</div><!--dAp-->
	</div><!--esBuscar-->
	
	<div id="sonDatos">	
		<div id="c1" class="caja01">Datos Personales</div>	
		<!--DNI-->		
		<div id="dDni" class="subcolumns">
        	<div class="c15l"><div class="subcr"><label>Documento:</label></div></div>
			<div class="c75l"><div class="subcl">
				<select name="tipodoc" id="tipodoc" >
				  <option value="DNI">D.N.I.</option>
				  <option value="LE">L.E.</option>
				  <option value="LC">L.C.</option>
				  <option value="CePro">C&eacute;d.Prov.</option>
				  <option value="CeFed">C&eacute;d.Fed.</option>
				  <option value="Pasap">Pasaporte</option>
				</select>			
				<input name="dni" type="text" id="dni" >
			</div></div>            
			<div class="c10r"><div class="subcl">
				<input class="bot" type="button" value="x" onClick="borra('dni')" >
			</div></div>			
        </div><!--dDni-->
		<div id="masDatos">
			<!--Apellido-->			
			<div id="dApe" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Apellido/s:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="apellido" type="text" id="apellido" ></div></div>
				<div class="c10r"><div class="subcl">
					<input class="bot" type="button" value="x" onClick="borra('apellido')" >
				</div></div>
			</div><!--dApe-->
			
			<!--Nombre-->			
			<div id="dNom" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Nombre/s:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="nombre" type="text" id="nombre" ></div></div>
				<div class="c10r"><div class="subcl">
					<input class="bot" type="button" value="x" onClick="borra('nombre')" >
				</div></div>			
			</div><!--dNom-->
			<br>
			<div id="c2" class="caja01">Datos Laborales</div>		
			<!--Categoría-->			
			<div id="dCat" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Categoría:</label></div></div>
				<div class="c75l"><div class="subcl">
					<select name="categoria" id="categoria" onChange="eligeCate()">
					  <option value="0">Seleccionar</option>
					  <option value="F">Funcionario</option>
					  <option value="M">Magistrado</option>	
					  <option value="J">Jubilado</option>		
					  <option value="R">Otros</option>				
					</select>				
				</div></div>
				<div class="c10r"><input class="bot" type="button" value="x" onClick="borra('categoria')" ><div class="subcl"> </div></div>
			</div><!--dCar-->
			
			<!--Cargo-->			
			<div id="dCar" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Cargo:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="cargo" type="text" id="cargo" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('cargo')" ></div></div>
			</div><!--dCar-->
			
			<!--Domicilio Laboral-->			
			<div id="dDomL" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Oficina:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="dom_lab" type="text" id="dom_lab" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('dom_lab')" ></div></div>
			</div><!--dDomL-->
			
			<!--Teléfono Laboral-->			
			<div id="dTelL" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Tel&eacute;fono/s:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="tel_lab" type="text" id="tel_lab" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('tel_lab')" ></div></div>
			</div><!--dTelL-->
			
			<!--Email Laboral-->			
			<div id="dMaiL" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>E-mail:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="mail_lab" type="text" id="mail_lab" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('mail_lab')" ></div></div>
			</div><!--dMaiL-->
			<br>
			<div id="c3" class="caja01">Datos Particulares</div>
			<!--Domicilio Particular-->			
			<div id="dDomP" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Domicilio:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="dom_part" type="text" id="dom_part" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('dom_part')" ></div></div>
			</div><!--dDomP-->
			
			<!--Teléfono Particular Fijo-->			
			<div id="dTelP" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Tel&eacute;fono Fijo:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="telf_part" type="text" id="telf_part" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('telf_part')" ></div></div>
			</div><!--dTelP-->
			
			<!--Teléfono Particular Movil-->			
			<div id="dCelP" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Tel&eacute;fono M&oacute;vil:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="telm_part" type="text" id="telm_part" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('telm_part')" ></div></div>
			</div><!--dCelP-->
			
			<!--Email Particular-->			
			<div id="dMaiP" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>E-mail:</label></div></div>
				<div class="c75l"><div class="subcl"><input name="mail_part" type="text" id="mail_part" ></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('mail_part')" ></div></div>
			</div><!--dMaiP-->
			<br>
			<div id="c5" class="caja01">Observaciones</div>
			<!--Observaciones-->			
			<div id="dObs" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Observ.:</label></div></div>
				<div class="c75l"><div class="subcl"><textarea id="observaciones" name="observaciones" cols="20" rows="5"></textarea></div></div>
				<div class="c10r"><div class="subcl"><input class="bot" type="button" value="x" onClick="borra('observaciones')" ></div></div>
			</div><!--dObs-->
			
			<div id="botonera" class="botonera">
				<input id="bABM" type="button" value="bABM">
				<input id="bCancela" type="button" value="Cancelar" onClick="busca()">
			</div>
		</div><!--masdatos-->
	</div><!--sonDatos-->
	
	<div id="esCantidad"></div>
	<div id="esListado"></div><!--esListado-->
	
</div><!--cuerpo-->


</div><!--contenedor-->


<div id="pie"><p> </p></div><!--pie-->
</div><!--contenido-->

<script language="javascript" type="text/javascript">
var h = window.innerHeight; //alert(h); return;
var eL = $('esListado').offsetTop; //alert(eL); //return;
var altoP = $('pie').offsetTop;	//alert(altoP);

window.onload = function(){		
	var altoT = $('menuTop').offsetHeight; //alert(alto); return;
	$('top').style.marginTop = altoT +"px";
	busca();
	
//EVENTOS
	$('dni').onkeypress = soloNumeros;
	$('dni').onkeyup = evtBusca;
	$('ape').onkeypress = soloLetras;
	$('ape').onkeyup = evtBusca;
	
	$('bABM').onclick = hacer;
	$('apellido').onkeypress= siguiente;
	$('nombre').onkeypress= siguiente;
	$('cargo').onkeypress= siguiente;
	$('categoria').onkeypress= siguiente;
	$('dom_lab').onkeypress= siguiente;
	$('tel_lab').onkeypress= siguiente;
	$('mail_lab').onkeypress= siguiente;
	$('dom_part').onkeypress= siguiente;
	$('telf_part').onkeypress= siguiente;
	$('telm_part').onkeypress= siguiente;
	$('mail_part').onkeypress= siguiente;
	$('observaciones').onkeypress= siguiente;
	
}

///////////////////////

function buscaCli(busca,id,ape,nom,tipodoc,dni,cargo){
	var parametros = "funcion=buscaCli";
	parametros+= "&busca=" + encodeURIComponent(busca)
	if(busca=="A"){parametros+= "&ape=" + encodeURIComponent(ape); }
	if(busca=="D"){parametros+= "&dni=" + encodeURIComponent(dni); }
	if(busca=="Lista"){parametros+= "&categoria=" + encodeURIComponent(cargo); }
	if(busca=="Todo"){parametros+= "&id=" + encodeURIComponent(id); }
	$('esCantidad').innerHTML = "Buscando...";
		
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		  if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;
			resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar espacios en blanco inicio y final
			r = resp.split("@@");
			
			if(r[0]>0){
				//$('esCantidad').innerHTML = "Encontrados: " + r[0]; return;
				//$('esListado').innerHTML = r[1];	
				if(busca=="D"){$('masDatos').style.display = "none";	}
				else{$('l_i').style.visibility = "hidden"; }
				
				if(r[0]>12){
					var re = h - (h - altoP) - eL - 50; 
					if(busca=="D"){re = re-50; }	
					
					$('esListado').style.height = re + "px"; //alert(r);
				}
				
				
				
				
				if(busca=="Todo"){borraHijos($('esCantidad')); }
				else{$('esCantidad').innerHTML = "Encontrados: " + r[0]; }
				
				$('esListado').innerHTML = r[1];	
				
			}
				
			if(r[0]==0){
				borraHijos($('esCantidad'));
				borraHijos($('esListado'));
				if(busca=="D"){$('masDatos').style.display = "block"; }
				else{$('l_i').style.visibility = "visible"; }
			}				
				
		  }//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}    
	
}


function evtBusca(event){
	var busca = "";
	var longi = 0;
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var dni=""; 
	var ape="";
	if(id=="dni"){		
		dni = $('dni').value;
		longi= dni.length;
		busca = "D"
		if(tecla==13){
			var masD = $('masDatos').style.display		
			if(masD=="block"){$('apellido').focus(); return; }
		}		
	}//(id=="dni")
	
	if(id=="ape"){
		ape = $('ape').value;
		longi= ape.length;
		busca = "A";
	}//(id=="ape")
		
	if(longi<1){
		borraHijos($('esCantidad'));
		borraHijos($('esListado'));
		if(busca=="D"){$('masDatos').style.display = "block"; }
		else{$('l_i').style.visibility = "hidden"; }
		return;
	}	
	if(longi>0){buscaCli(busca,"",ape,"","",dni,""); } 
}

/*
function isKeyPressed(event) {
    if (event.altKey) {
		$('esTodo').style.display = "block";
		inicio();			
		botABM(); //abm.js

       // alert("The ALT key was pressed!");
    } else {
        alert("ALT");
    }
}


*/
function busca(){
	blanco();
	$('sonDatos').style.display = "none";
	$('esBuscar').style.display = "block"; 
	$('ape').focus();

}

function borra(id){
	var tn = $(id).tagName.toUpperCase(); //alert(tn); //return;
	if(tn=="INPUT" || tn=="TEXTAREA"){$(id).value = ""; }
	if(id=="dni"){
		$('tipodoc').value = "DNI"; 
		borraHijos($('esListado'));
		borraHijos($('esCantidad'));
	}
	if(id=="ape"){$('l_i').style.visibility = "hidden"; }
	if(id=="categoria"){$(id).value="0"; }		
	$(id).focus();
	return;
}


function buscaTodo(id){
	blanco();
	buscaCli("Todo",id,"","","","","");
}

function hacer(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
	if(origen.value=="Grabar"){abm("carga"); }
	if(origen.value=="Modificar"){abm("modifica"); }
}


function abm(o){
	//Leer y Validar datos	
	var tipo = $('tipodoc').value.trim();
	var dni = $('dni').value.trim();
	var apellido = $('apellido').value.trim().toUpperCase();
	var nombre = $('nombre').value.trim().toUpperCase();
	var cargo = $('cargo').value.trim().toUpperCase();	
	var categoria = $('categoria').value;	
	var dom_lab = $('dom_lab').value.trim().toUpperCase();
	var tel_lab = $('tel_lab').value.trim();
	var mail_lab = $('mail_lab').value.trim(); 
	var dom_part = $('dom_part').value.trim().toUpperCase();	
	var telf_part = $('telf_part').value.trim();
	var telm_part = $('telm_part').value.trim();
	var mail_part = $('mail_part').value.trim();
	var observaciones = $('observaciones').value.trim();	
	var msg = "\n";
	var todo = true;
	
	if(dni==""){
		msg+= "Ingresar Documento.\n"; todo = false;
	}

	if(apellido==""){
		msg+="Ingresar Apellido.\n"; todo = false;	
	}else{$('apellido').value = apellido; }


	if(nombre==""){
		msg+= "Ingresar Nombre.\n"; todo = false;		
	}else{$('nombre').value = nombre; }
	
	if(categoria=="0"){msg+= "Seleccionar Categoría.\n"; todo = false; }
					
	if(categoria!="R"){//R=otros
		if(cargo==""){
			msg+= "Ingresar Cargo.\n"; todo = false;		
		}else{$('cargo').value = cargo; }
	}
	
	if(categoria!="J" && categoria!="R"){//R=otros
		if(dom_lab==""){msg+= "Ingresar Domicilio Laboral.\n"; todo=false; }		
		if(tel_lab==""){msg+= "Ingresar Telefono Laboral.\n"; todo=false; }	
		if(mail_lab==""){msg+= "Ingresar Email Laboral.\n"; todo=false; }	
	}//(categoria!="J")
	
	if(categoria=="J" || categoria=="R"){//R=otros
		if(dom_part==""){msg+="Ingresar Domicilio Particular.\n"; todo=false; }
		if(telf_part=="" && telm_part==""){msg+= "Ingresar algún Teléfono Particular.\n"; todo=false; }		
	}//(categoria=="J")
	
	if(todo==false){alert(msg); return; }
	
	$('dom_lab').value = dom_lab;
	$('tel_lab').value = tel_lab;	
	$('dom_part').value = dom_part;
	$('telf_part').value = telf_part;
	$('telm_part').value = telm_part;
	$('mail_part').value = dom_lab;	
	var parametros = "funcion=" + encodeURIComponent(o);
	
	if($('bABM').value = "Modificar" && $('bABM').name >0){
		parametros+= "&id=" + $('bABM').name ; 
	}
	
	parametros+= "&tipo=" + encodeURIComponent(tipo);
	parametros+= "&dni=" + encodeURIComponent(dni);
	parametros+= "&apellido=" + encodeURIComponent(apellido);
	parametros+= "&nombre=" + encodeURIComponent(nombre);
	parametros+= "&cargo=" + encodeURIComponent(cargo);
	parametros+= "&categoria=" + encodeURIComponent(categoria);
	parametros+= "&dom_lab=" + encodeURIComponent(dom_lab);
	parametros+= "&tel_lab=" + encodeURIComponent(tel_lab);
	parametros+= "&mail_lab=" + encodeURIComponent(mail_lab);
	parametros+= "&dom_part=" + encodeURIComponent(dom_part);
	parametros+= "&telf_part=" + encodeURIComponent(telf_part);
	parametros+= "&telm_part=" + encodeURIComponent(telm_part);
	parametros+= "&mail_part=" + encodeURIComponent(mail_part);	
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);
	//alert(parametros);				
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/altas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			
			if(o=="carga" || o=="modifica"){
				if(resp>0){
					$('sonDatos').style.display = "none";
					buscaTodo(resp); 
				}
				if(resp==0){alert("\nERROR: Registro NO grabado.\n"); }
			}//(o=="carga")			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}


function altura(){
	var r = h - (h - altoP) - eL - 50; 	//alert(r);
	$('esListado').style.height = r + "px";
}




function ve(o){
	borraHijos($('esCantidad'));
	borraHijos($('esListado'));
	$('sonDatos').style.display = "none";
	buscaCli("Lista","","","","","",o);
}

function carga(){
	blanco();	
	
	$('bABM').value = "Grabar";
	$('bABM').name = "Grabar";
	$('sonDatos').style.display = "block";
	$('masDatos').style.display = "block";
	$('esBuscar').style.display = "none";
	$('dni').focus();	
	var alto = $('sonDatos').offsetHeight;
	//alert(alto);
	$('pie').Top = alta + 10 +"px";
}

function edita(id){
	blanco();	
	$('bABM').value = "Modificar";
	$('bABM').name = id;
	abortarAjax();//ajax.js
	var parametros = "funcion=edita";
	parametros+= "&id=" + encodeURIComponent(id);					
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); return;
				resp = resp.trim();
				var re = resp.split("@@");		
				$('sonDatos').style.display = "block";
				$('apellido').value = re[1];
				$('nombre').value = re[2];
				$('tipodoc').value = re[3];
				$('dni').value = re[4];
				$('cargo').value = re[5];				
				$('dom_lab').value = re[6];
				$('tel_lab').value = re[7];
				$('mail_lab').value = re[8];
				$('dom_part').value = re[9];
				$('telf_part').value = re[10];
				$('telm_part').value = re[11];
				$('mail_part').value = re[12];
				$('observaciones').value = re[13];			
				$('categoria').value = re[14];
				if(resp==""){resp="ERROR"; }
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
		    return;
		}else{alert("No se pudo crear la instancia");}  	
}

function elimina(id){alert("\nEn Desarrollo.\n"); return; }

function blanco(){
	borraHijos($('esCantidad'));
	borraHijos($('esListado'));	
	var Inputs = document.getElementsByTagName("INPUT")
	for(i=0; i<Inputs.length; i++){		
		if(Inputs[i].type.toUpperCase()=="TEXT"){Inputs[i].value = ""; }
	}
	$('tipodoc').value = "DNI";
	$('categoria').value = "0";
	$('observaciones').value = "";
	$('bABM').value = "";
	$('bABM').name = "";
}

function siguiente(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 		
	var ide = origen.id; //alert("Id: " +ide);
	if(tecla==13){
		switch(ide){
			case "apellido": $('nombre').focus(); return false; break;
			case "nombre": $('cargo').focus(); return false; break;
			case "categoria": $('cargo').focus(); return false; break;
			case "cargo": $('dom_lab').focus(); return false; break;
			case "dom_lab": $('tel_lab').focus(); return false; break;
			case "tel_lab": $('mail_lab').focus(); return false; break;
			case "mail_lab": 
				$('mail_lab').value = $('mail_lab').value + "@jus.mendoza.gov.ar";
				$('dom_part').focus(); 
				return false; break;
			case "dom_part": $('telf_part').focus(); return false; break;
			case "telf_part": $('telm_part').focus(); return false; break;
			case "telm_part": $('mail_part').focus(); return false; break;
			case "mail_part": $('observaciones').focus(); return false; break;
			case "observaciones": $('bABM').focus(); return false; break;
		}
	}
	return true;
}
</script>

<script language="javascript" type="text/javascript">
// teclas: 
// 8=Borra Uno Hacia Atrás; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atrás; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo

function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	
	var patron = /^[0-9]+$/;	
	if(tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
	return patron.test(te);	
}

function soloLetras(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	
	var patron = /^[A-Za-záÁéÉíÍóÓúÚñÑ@'\.]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32){return true; }
	return patron.test(te);	
}

function isKeyPressed(event) {
    if (event.altKey) {
		document.getElementById('cuerpo').style.display = "block";
		//inicio();			
	//	botABM(); //abm.js

       // alert("The ALT key was pressed!");
    } else {
        alert("ALT");
    }
}


</script>
</body>
</html>
