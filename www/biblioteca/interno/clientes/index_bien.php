<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>BIBLIOTECA MART&Iacute;N ZAPATA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<script type="text/javascript" src="funciones/ajax.js"></script>
<script type="text/javascript" src="funciones/menu.js"></script>
<script type="text/javascript" src="funciones/abm.js"></script>
<script type="text/javascript" src="funciones/eventos.js"></script>

<!--
<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/menuh.css" type="text/css" media="all" >
-->
<link rel="stylesheet" href="css/formulario.css" type="text/css" media="all" >

<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; }
body{width:96%; margin:0 auto; border:1px solid #000; background-color:#333333; color:#CCCCCC; }
#contenido{margin:5px 0px 5px 0px; }

#menuTop{position:fixed; width:96%; top:0; background-color:#FFFFFF; display:block; margin:0; padding:0; font-size:75%; }

/* MENU HORIZONTAL */
ul#nav {list-style-type: none; margin:0; padding: 0; overflow: hidden; background-color:#ED7C0A; }
ul#nav li{float:left; border-right:1px solid #FFFFFF;}
ul#nav li a {display: block; color: white; text-align: center; padding: 10px 12px; text-decoration: none; font-weight:bold; }
ul#nav li a:hover:not(.active){
background-color:#FFFFFF; color:#ED7C0A; }
.active{background-color:#FFFFFF; text-align:left; color:#000000; }
/*fin menu horizontal*/


</style>
</head>

<body>
<!--<div id="encabezado"></div>-->
<div id="contenido">

<h3 onmousedown="isKeyPressed(event)">REGISTRO DE USUARIOS | BIBLIOTECA MART&Iacute;N ZAPATA</h3>

<div id="esTodo" style="display:none;">
	
	<div id="menuTop">
		<ul id="nav">								
			<li id="l_t"><a href="#" onClick="ve('t')" >&nbsp;TODOS&nbsp;&nbsp;&nbsp;</a></li>
			<li id="l_m"><a href="#" onClick="ve('m')" >&nbsp;MAGISTRADOS&nbsp;</a></li>
			<li id="l_f"><a href="#" onClick="ve('f')" >&nbsp;FUNCIONARIOS&nbsp;</a></li>
			<li id="l_r"><a href="#" onClick="ve('r')" >&nbsp;OTROS&nbsp;</a></li>
			<li id="l_i"><a href="#" onClick="inicio()" >&nbsp;CARGA&nbsp;</a></li>			
		</ul><!--nav-->		
	</div><!--menuTop-->	
	
	<div id="esEspera">Espere...</div>
	
	<span id="accion"></span> <span id="idC"></span> <span id="busqueda"></span>
	
	<div id="sonDatos">	
		<div id="c1" class="caja01">Datos Personales</div>	
		<!--Blanco 01 -->		
		<div id="dB1" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r">&nbsp;</div></div>
			<div class="c75l"><div class="subcl alin_l">&nbsp;</div></div>
            <div class="c10r"><div class="subcr alin_l">&nbsp;</div></div>
        </div>
		<!--DNI-->		
		<div id="dDni" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Documento:</label></div></div>
			<div class="c75l"><div class="subcl alin_l">
			<select name="tipodoc" id="tipodoc" >
			  <option value="DNI">D.N.I.</option>
			  <option value="LE">L.E.</option>
			  <option value="LC">L.C.</option>
			  <option value="CePro">C&eacute;d.Prov.</option>
			  <option value="CeFed">C&eacute;d.Fed.</option>
			  <option value="Pasap">Pasaporte</option>
			</select>			
			<input name="dni" type="text" id="dni" style="display:block; " >
			<input class="bot" type="button" value="x" onClick="borra('dni')" >
			</div></div>            
			<div class="c10r"><div class="subcr alin_l"></div></div>			
        </div><!--dDni-->
		
		<!--Apellido-->			
		<div id="dApe" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Apellido/s:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="apellido" type="text" id="apellido" ><input class="bot" type="button" value="x" onClick="borra('apellido')" ></div></div>
            <div class="c10r"><div class="subcr alin_l"></div></div>
        </div><!--dApe-->
		
		<!--Nombre-->			
		<div id="dNom" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Nombre/s:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="nombre" type="text" id="nombre" ><input class="bot" type="button" value="x" onClick="borra('nombre')" ></div></div>
            <div class="c10r"><div class="subcr alin_l"></div></div>			
        </div><!--dNom-->
		
		<div id="c2" class="caja01">Datos Laborales</div>		
		<!--Categoría-->			
		<div id="dCat" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Categoría:</label></div></div>
			<div class="c75l"><div class="subcl alin_l">
				<select name="categoria" id="categoria" onChange="eligeCate()">
				  <option value="0">Seleccionar</option>
				  <option value="F">Funcionario</option>
				  <option value="M">Magistrado</option>	
				  <option value="J">Jubilado</option>		
				  <option value="R">Otros</option>				
				</select>				
			</div></div>
            <div class="c10r"><div class="subcr alin_l"></div></div>
        </div><!--dCar-->
		
		<!--Cargo-->			
		<div id="dCar" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Cargo:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="cargo" type="text" id="cargo" ><input class="bot" type="button" value="x" onClick="borra('cargo')" ></div></div>
            <div class="c10r"><div class="subcr alin_l"></div></div>
        </div><!--dCar-->
		
		<!--Domicilio Laboral-->			
		<div id="dDomL" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Oficina:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="dom_lab" type="text" id="dom_lab" ><input class="bot" type="button" value="x" onClick="borra('dom_lab')" ></div></div>
            <div class="c10r"><div class="subcr"></div></div>
        </div><!--dDomL-->
		
		<!--Teléfono Laboral-->			
		<div id="dTelL" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Tel&eacute;fono/s:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="tel_lab" type="text" id="tel_lab" ><input class="bot" type="button" value="x" onClick="borra('tel_lab')" ></div></div>
            <div class="c10r"><div class="subcr"></div></div>
        </div><!--dTelL-->
		
		<!--Email Laboral-->			
		<div id="dMaiL" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>E-mail:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="mail_lab" type="text" id="mail_lab" ><input class="bot" type="button" value="x" onClick="borra('mail_lab')" ></div></div>
            <div class="c10r"><div class="subcr alin_l"></div></div>
        </div><!--dMaiL-->
		<br>
		<div id="c3" class="caja01">Datos Particulares</div>
		<!--Domicilio Particular-->			
		<div id="dDomP" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Domicilio:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="dom_part" type="text" id="dom_part" ><input class="bot" type="button" value="x" onClick="borra('dom_part')" ></div></div>
            <div class="c10r"><div class="subcr"></div></div>
        </div><!--dDomP-->
		
		<!--Teléfono Particular Fijo-->			
		<div id="dTelP" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Tel&eacute;fono Fijo:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="telf_part" type="text" id="telf_part" ><input class="bot" type="button" value="x" onClick="borra('telf_part')" ></div></div>
            <div class="c10r"><div class="subcr"></div></div>
        </div><!--dTelP-->
		
		<!--Teléfono Particular Movil-->			
		<div id="dCelP" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Tel&eacute;fono M&oacute;vil:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="telm_part" type="text" id="telm_part" ><input class="bot" type="button" value="x" onClick="borra('telm_part')" ></div></div>
            <div class="c10r"><div class="subcr"></div></div>
        </div><!--dCelP-->
		
		<!--Email Particular-->			
		<div id="dMaiP" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>E-mail:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><input name="mail_part" type="text" id="mail_part" ><input class="bot" type="button" value="x" onClick="borra('mail_part')" ></div></div>
            <div class="c10r"><div class="subcr"></div></div>
        </div><!--dMaiP-->
		<br>
		<div id="c5" class="caja01">Observaciones</div>
		<!--Observaciones-->			
		<div id="dObs" class="subcolumns">
        	<div class="c15l"><div class="subcl alin_r"><label>Observ.:</label></div></div>
			<div class="c75l"><div class="subcl alin_l"><textarea id="observaciones" name="observaciones" cols="20" rows="20"></textarea><input class="bot" type="button" value="x" onClick="borra('observaciones')" ></div></div>
            <div class="c10r"><div class="subcr"></div></div>
        </div><!--dObs-->
		
		<div id="botonera" class="botonera"></div>
	</div><!--sonDatos-->
	<div id="esCantidad"></div>
	<div id="esListado">&nbsp;</div><!--esListado-->
	<div id="sonDatosC"></div>
	
</div><!--esTodo-->
</div><!--contenido-->

<script language="javascript" type="text/javascript">
window.onload = function(){	
}

//eval('boton.onclick= function(){abm(opcion)}')




//inicio();			
//botABM(); //abm.js


function isKeyPressed(event) {
    if (event.altKey) {
		document.getElementById('esTodo').style.display = "block";
		inicio();			
		botABM(); //abm.js

       // alert("The ALT key was pressed!");
    } else {
        alert("ALT");
    }
}


function eligeCate(){
	var cate = document.getElementById('categoria').value; //alert(cate); return;
	if(cate=="J"){
		var cargo = document.getElementById('cargo').value;
		if(cargo!=""){document.getElementById('cargo').value = cargo + "(JUBILADO)"; }
		if(cargo==""){document.getElementById('cargo').value = "JUBILADO"; }
		//document.getElementById('dom_lab').value = "Jubilado";
		//document.getElementById('tel_lab').value = "Jubilado";
		//document.getElementById('mail_lab').value = "jubilado@-";
		//document.getElementById('dom_part').focus();
	}else{
		//document.getElementById('dom_lab').value = "";
		//document.getElementById('tel_lab').value = "";
		//document.getElementById('mail_lab').value = "";
	}
	
	
}

function inicio(){
	document.getElementById('sonDatos').style.display = "block";
	document.getElementById('esCantidad').innerHTML = "";
	normaliza();
	limpiaDatos();
	displayCampos('n');	
	document.getElementById('dDni').style.display = "block";
	var dni = document.getElementById('dni');
	var dniVisible = dni.style.display;
	document.getElementById('accion').innerHTML = "inicio";
	document.getElementById('dB1').style.display = "block"; //blanco superior	
	if(dniVisible=="block"){document.getElementById('dni').focus(); }	
	return;
}

function borra(id){
	document.getElementById(id).value = "";
	if(id=="dni"){
		document.getElementById('tipodoc').value = "DNI"; 
		var nodo = document.getElementById('esListado');
		borraHijosRecursiva(nodo);
		var nodo = document.getElementById('sonDatosC');
		borraHijosRecursiva(nodo);
	}
	document.getElementById(id).focus();
	return;
}

function displayCampos(o){//o: b="block" n="none;
	var display;
	if(o=="b"){display = "block"; }
	if(o=="n"){display = "none"; }
	var sonDatos = document.getElementById('sonDatos');
	var divs = sonDatos.getElementsByTagName("div")
	var longD = divs.length;
	var i;
	for(i=0;i<longD;i++){
		var ele = divs[i];
		var ide = ele.id; //alert(ide)
		if(ide && ide!=""){
			document.getElementById(ide).style.display = display;			
		}		
	}
	return;
}

function limpiaDatos(){
	var inputs = document.getElementsByTagName("input");
	var longI = inputs.length; 
	for(i=0;i<longI;i++){
		var ele = inputs[i];
		var ide = ele.id;// alert(ide)
		if(ide && ide!=""){
			var tipo = document.getElementById(ide).type;
			if(tipo=="text"){document.getElementById(ide).value = ""; }
		}		
	}
	document.getElementById('tipodoc').value = "DNI";
	document.getElementById('categoria').value = "0";
	document.getElementById('observaciones').value = "";
	var ape = document.getElementById('apellido')
	var visible = ape.style.display;
	if(visible=="block"){document.getElementById('apellido').focus(); }
	var nodo = document.getElementById('esListado');
	borraHijosRecursiva(nodo);
	var nodo = document.getElementById('sonDatosC');
	borraHijosRecursiva(nodo);
	document.getElementById('idC').innerHTML = "";
	return;	
}


// EVENTOS
document.getElementById('dni').onkeypress = soloNumeros;
document.getElementById('dni').onkeyup = evtBuscaDNI;
document.getElementById('tel_lab').onkeypress = numerosyGuion;
document.getElementById('mail_lab').onblur = completaMail;
document.getElementById('apellido').onkeypress= siguiente;
document.getElementById('nombre').onkeypress= siguiente;
document.getElementById('cargo').onkeypress= siguiente;
document.getElementById('categoria').onkeypress= siguiente;
document.getElementById('dom_lab').onkeypress= siguiente;
document.getElementById('tel_lab').onkeypress= siguiente;
document.getElementById('mail_lab').onkeypress= siguiente;
document.getElementById('dom_part').onkeypress= siguiente;
document.getElementById('telf_part').onkeypress= siguiente;
document.getElementById('telm_part').onkeypress= siguiente;
document.getElementById('mail_part').onkeypress= siguiente;
document.getElementById('observaciones').onkeypress= siguiente;
document.getElementById('letra').onkeypress=eligeLetra;
</script>


</body>
</html>
