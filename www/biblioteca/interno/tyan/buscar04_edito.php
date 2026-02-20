<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
/*
$inventario = trim($_POST[inventario]);
if($inventario!=""){
	//Buscar
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_buscar = "SELECT * FROM tyan_unidades, tyan_ejemplares WHERE tyan_unidades.id_ejemplar = tyan_ejemplares.id_ejemplar AND tyan_unidades.inventario = $inventario";	
	$buscar = mysql_query($query_buscar, $juris_carga) or die(mysql_error());
	$row_buscar = mysql_fetch_assoc($buscar);
	$totalRows_buscar = mysql_num_rows($buscar);
	if($totalRows_buscar<1){$mensaje="<br>NO EXISTEN COINCIDENCIAS<br>";}
}
*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>AGREGAR UNIDAD</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<!--<script language="javascript" type="text/javascript" src="funciones/js_validar.js"></script>-->
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>
<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">BUSCAR POR EDITORIAL </p>
		<br><br>
		<label>Editorial:</label>
		<input name="editorial" type="text" class="texto" id="editorial"> <br>
		<div align="center">
			<input name="buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="busPorEditorial()">
		</div>
		<div class="mensaje"></div>	
		<div id="sonEditoriales" class="scroll" style="height:320px; visibility:hidden "></div>
	</form>
</div>

</body>
</html>

<script type="text/javascript" language="javascript">
document.getElementById('editorial').focus();

//var editorial = form.editorial.value;

function Enter(form,e){
		var keycode;
		if(window.event) keycode = window.event.keyCode;
		else if (e) keycode = e.which;
		else return true;
		
		if(keycode == 13){valGrabAutor();}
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

function busPorEditorial(){	
	var editorial = document.getElementById('editorial').value;
	document.getElementById('sonEditoriales').style.visibility = 'hidden';
	//alert(editorial);return;
	XMLHttp = crearInstancia();
	if(XMLHttp){
		url="funciones/php_editorial.php?editorial=" + editorial +"&funcion=busEditorial";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBusEditorial;
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
	
}

function eBusEditorial(){
	var resp;
	//var letr = form.letr.value;	
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.trim();
		resp = resp.replace(/\n/gi, "");
		//alert(resp);return;
		if(resp=="0"){
			alert("\nNO EXISTEN COINCIDENCIAS.\n");			
		}else{
			document.getElementById('sonEditoriales').style.visibility = 'visible';
			document.getElementById('sonEditoriales').innerHTML = resp;
		
		}		
	}
}
String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/g,"");
	s = s.replace(/\s{1,}/g," ");	
	return s;
}

</script>