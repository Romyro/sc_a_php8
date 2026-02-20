<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>CARGAR EDITORIAL</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">CARGAR EDITORIAL</p>
		<br>
		<label>Editorial:</label>
		<input name="editorial" id="editorial" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br><br>
	  <div align="center">
			<input name="grabar" type="button" value="Grabar" class="boton" onClick="GrabEdit()">
		    <input name="bBorrar" type="button" class="boton" id="bBorrar" onClick="form.action='editorial_cargar.php'; form.submit()" value="Borrar">
	  </div>	
		<span id="respuesta" name="respuesta" class="mensaje">&nbsp;</span>	
	</form>
</div><!--contenedor-->
</body>
</html>
<script language="javascript" type="text/javascript">
if(document.form.editorial){document.form.editorial.focus();}
function Enter(form,e){	
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	variable = document.form.editorial.value;
	if(keycode == 13){GrabEdit();}
	//document.form.editorial.value = variable;
}

function GrabEdit(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var editorial = document.form.editorial.value;
		url="funciones/php_funciones.php?editorial=" + editorial + "&funcion=editorialGrabar";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=estadoGrabEdit		
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
}

function estadoGrabEdit(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		document.getElementById("respuesta").innerHTML=resp;
	}
}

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
</script>
