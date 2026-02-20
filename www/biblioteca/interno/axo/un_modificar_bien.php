<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>MODIFICAR UBICACI&Oacute;N</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_validar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>
<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">MODIFICAR UBICACION</p>
		<br><br>
		<label>Inventario:</label><input name="inventario" type="text" class="texto" id="inventario" >
		<br>		
	  	<div align="center">
			<input name="Buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="buscarUnidad()">
			<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onClick="borra()">
		</div>
		<div id="respuesta">
			<div id="listado" class="negrita"></div>
		</div>
	</form>
</div>
</body>
</html>

<script type="text/javascript" language="javascript">
form.inventario.focus();
function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}

function buscarUnidad(){
	var inventario = document.form.inventario.value;
	var numero = /^[1-9]\d*$/;
	if(inventario==""){
		alert("ERROR: Ingresar Número de Inventario.");
		document.form.inventario.focus();
		return;
	}
	if (!numero.test(inventario)){
		alert("ERROR: Número debe ser mayor a 1 \nSin puntos, ni comas.\n");
		document.form.inventario.focus();
		return;
	}else{	
		XMLHttp = crearInstancia();
		if(XMLHttp){
			url="funciones/php_funciones.php?inventario=" + inventario + "&funcion=buscarUnidad";
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eBuscarUnidad;
			XMLHttp.send(null)
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}
	}
}

function eBuscarUnidad(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		
		var vect = new Array();
		vect = resp.split("@");
		var existeUnidad = vect[0];
		var tabla = vect[1];
		var inventario = vect[2];
		if(existeUnidad==0){
			document.getElementById('listado').innerHTML = "";
			alert("No Existen Coincidencias \nPara El Inventario Nº " + inventario +".\n");
			document.form.inventario.focus();			
			return;
		}else{
			document.getElementById('listado').innerHTML = tabla;			
			document.getElementById('inventario').disabled = true;
			document.getElementById('buscar').disabled = true;
			document.getElementById('bBorrar').disabled = true;
			return;
		}		
	}
}

function modificarUbicacion(){
	var ubicacion = document.form.ubicacion.value;
	var inventario = document.form.inventario.value;
	if(ubicacion==""){
		alert("ERROR: Ingresar Ubicación.\n");
		document.form.ubicacion.focus();
		return;
	}else{
		XMLHttp = crearInstancia();
		if(XMLHttp){
			url="funciones/php_funciones.php?inventario=" + inventario + "&ubicacion=" + ubicacion + "&funcion=modificarUnidad";
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eModificarUnidad;
			XMLHttp.send(null)
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
	}
}

function eModificarUnidad(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		vect = resp.split("@");
		var seModifico = vect[0];		
		var mensaje = vect[1];
		if(seModifico == 0){
			alert(mensaje);
			return;
		}else{
			alert("Modificación Exitosa");
			//buscarUnidad();
			document.getElementById('inventario').disabled = false;
			document.getElementById('buscar').disabled = false;
			document.getElementById('bBorrar').disabled = false;
			document.getElementById('ubicacion').disabled = true;
			document.getElementById('bmodificar').disabled = true;
			document.getElementById('bcancelar').disabled = true;
			return;
		}
	}
}

function borra(){
	document.getElementById('inventario').value = "";
	document.getElementById('listado').innerHTML = "";
	return;
}

function cancelaModifica(){				
	document.getElementById('buscar').disabled = false;	
	document.getElementById('inventario').disabled = false;
	document.getElementById('bBorrar').disabled = false;	
	document.getElementById('listado').innerHTML = "";
	document.form.inventario.focus();
}
	
function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){buscarUnidad();}
}


function validarNumero(){
	var inventario = document.form.inventario.value;
	var numero = /^[1-9]\d{8}$/;

	if (!numero.test(inventario)){
		alert("ERROR: Número debe ser mayor a 1 \nSin puntos, ni comas.\n");
		document.form.inventario.focus();
		return;
	}   
}
</script>