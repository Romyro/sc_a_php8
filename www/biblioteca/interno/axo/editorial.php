
<?php 

foreach($_POST AS $clave => $valor) {
	${$clave} = trim($valor);
	//echo $clave." = ".$valor."\n";
}

$seleccionada = $editorial;
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>EDITORIAL</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<input name="id_ejemplar" type="hidden" id="id_ejemplar" class="texto" value="<?php echo $id_ejemplar; ?>">		
		<input name="inventario" type="hidden" id="inventario" class="texto" value="<?php echo $inventario; ?>">
		<input name="tipo" type="hidden" id="tipo" class="texto" value="<?php echo $tipo; ?>">
		<input type="hidden" name="titulo" id="titulo" class="texto" value="<?php echo $titulo; ?>">
		<input type="hidden" name="autor" id="autor" class="texto" value="<?php echo $autor;?>">
		<input type="hidden" name="tomo" id="tomo" class="texto" value="<?php echo $tomo; ?>">
		<input type="hidden" name="editorial" id="editorial" class="texto" value="<?php echo $editorial ?>">
		<input type="hidden" name="ano" id="ano" class="texto" value="<?php echo $ano; ?>">
		<input type="hidden" name="paginas" id="paginas" class="texto" value="<?php echo $paginas; ?>">
		<input type="hidden" name="ubicacion" id="ubicacion" class="texto" value="<?php echo $ubicacion; ?>">
		<input name="unidades" type="hidden" class="texto" id="unidades" value="<?php echo $unidades; ?>">
		<input type="hidden" name="isbn" id="isbn" class="texto" value="<?php echo $isbn; ?>">
		<input type="hidden" name="direccion" id="direccion" class="texto" value="<?php echo $direccion; ?>">
		<input type="hidden" name="coordinacion" id="coordinacion" class="texto" value="<?php echo $coordinacion; ?>">
		<input type="hidden" name="ej_observaciones" id="ej_observaciones" class="texto" value="<?php echo $ej_observaciones; ?>">		
	
		<p class="titulo">EDITORIALES</p><br><br>
		<label>Editorial</label><input name="editoriales" type="text" class="texto" id="editoriales" onKeyUp="buscarEditorial()" onFocus="buscarEditorial()" value="<?php echo $editoriales; ?>"><br>
		<script language="javascript" type="text/javascript">//form.editoriales.focus();</script>
		<label></label><div id="busqued"><br><br></div>
		<label></label><textarea name="seleccionada" cols="" rows="2" readonly><?php echo $seleccionada; ?></textarea>
	  <div align="center">
        <input name="aceptar" type="button" class="boton" value="Aceptar" onClick="Acepta()">		
        <input name="agregar" type="button" value="Agregar Editorial" class="boton" onClick="form.action = 'editorial_agregar.php'; form.submit()">
		<input name="borrar" type="button" class="boton" value="Borrar" onClick="">
	  </div>
	  <br><br>
	  <div id="agregar">
	  
	  </div>
		
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">

document.form.editoriales.focus();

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

function buscarEditorial(){
	//alert("entro");
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var editoriales = document.form.editoriales.value;		
		url ="funciones/php_funciones.php?editoriales=" + editoriales + "&funcion=buscar_Editorial";
		//alert(url);						
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBuscar_Editorial;
		XMLHttp.send(null)			
		
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}	
}

function eBuscar_Editorial(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);
		document.getElementById("busqued").innerHTML=resp;		
	}
}

function armarSeleccionados(){
	var elegida = form.busqueda.options[form.busqueda.selectedIndex].text;	
	form.seleccionada.value = elegida;
}

function Acepta(){
var id_ejemplar = form.id_ejemplar.value;
if(id_ejemplar!=""){
	form.action='ej_modificar.php';
	form.editorial.value=form.seleccionada.value;
	form.submit();
}else{
	form.action='ej_cargar.php'; 
	form.editorial.value = form.seleccionada.value;
	form.submit();
}
}

</script>