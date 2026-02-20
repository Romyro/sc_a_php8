
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>DEVOLVER LIBRO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_validar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">DEVOLVER LIBRO</p><br><br>
		<label>Inventario:</label><input name="inventario" type="text" class="texto" id="inventario" onKeyPress="return submitenter(this,event)"><br>
		<br>
	  <div align="center">
	    <input name="buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="vInventario()">
</div>
		<div id="respuesta"></div>
	  <div id="capa2" style="position:static;visibility:hidden; width:100%; background-color:#FFFFFF" align="center">
		<input name="devolver" type="button" class="boton" id="devolver" value="Devolver" onClick="Devolver();">
	  </div>
		
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">
form.inventario.focus();
//mostrar();
function vInventario(){
	var inventario = form.inventario.value;
	if(inventario==""){
		validar=false;
		alert("ERROR: Ingresar Inventario.");
		form.inventario.focus();
		return;
	}else{		
		esNum=Numero(inventario);
		//alert(esNum);
		if(esNum==false){
			validar=false;
			alert("ERROR: Inventario Debe Ser Igual o Mayor a 1.");
			form.inventario.focus();
			return;
		}else{
			XMLHttp = crearInstancia();
			if(XMLHttp){
				url="funciones/php_devolver.php?inventario=" + inventario + "&funcion=buscarInventario";
				XMLHttp.open("POST", url, true)
				XMLHttp.onreadystatechange=eBuscarInventario;
				XMLHttp.send(null)
			}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
		}
	}
}

function eBuscarInventario(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		if(resp!=1){document.getElementById("respuesta").innerHTML=resp; ocultar();}
		else{
		var inventario = form.inventario.value;
		XMLHttp = crearInstancia();
			if(XMLHttp){
				url="funciones/php_devolver.php?inventario=" + inventario + "&funcion=buscarPrestado";
				XMLHttp.open("POST", url, true)
				XMLHttp.onreadystatechange=eBuscarPrestado;
				XMLHttp.send(null)
			}else{alert("ERROR de Conexión - No se puede crear la instancia");}				
		}
		
	}
}	


function eBuscarPrestado(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
	    document.getElementById("respuesta").innerHTML=resp;
		mostrar();
		form.devolver.focus();
	}
}

function Devolver(){
	inventario = form.inventario.value;
	if(XMLHttp){
		url="funciones/php_devolver.php?inventario=" + inventario + "&funcion=devolver";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eDevolver;
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}				
}

function eDevolver(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		alert(resp);
	    //document.getElementById("respuesta").innerHTML=resp;
		//mostrar();
		form.action="devolver.php";
		form.submit();
	}
}

function mostrar(){
document.getElementById('capa2').style.visibility="visible";
}
function ocultar(){
document.getElementById('capa2').style.visibility="hidden";
} 

function trim(s) {
return s.replace( /^\s*/, "" ).replace( /\s*$/, "" );
}

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		vInventario();
		//myfield.form.submit();
		return false;
   }else{return true;}
}
</script>