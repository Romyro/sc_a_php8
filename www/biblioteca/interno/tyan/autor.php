<?php //session_start(); ?>
<?php //if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php 
foreach($_POST as $clave => $valor){$_POST[$clave] = trim($valor);}
$seleccionados = $autor;
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>AUTOR/ES</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<!--<iframe src="menu.php" style="left: -150px; top: 5px; width: 180px; height: 500px;" id="slidemenubar2">
</iframe>-->
<script language="javascript1.2" type="text/javascript">//buscarAutor();</script>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<input name="id_ejemplar" type="hidden" id="id_ejemplar" class="texto" value="<?php echo $id_ejemplar; ?>">
		<input name="inventario" type="hidden" id="inventario" class="texto" value="<?php echo $inventario; ?>">
		<input type="hidden" name="tipo" id="tipo" class="texto" value="<?php echo $tipo; ?>">
		<input type="hidden" name="titulo" id="titulo" class="texto" value="<?php echo $titulo; ?>">
		<input type="hidden" name="autor" id="autor" class="texto" value="<?php echo $autor;?>">
		<input type="hidden" name="tomo" id="tomo" class="texto" value="<?php echo $tomo; ?>">
		<input type="hidden" name="editorial" id="editorial" class="texto" value="<?php echo $editorial ?>">
		<input type="hidden" name="ano" id="ano" class="texto" value="<?php echo $ano; ?>">
		<input type="hidden" name="paginas" id="paginas" class="texto" value="<?php echo $paginas; ?>">
		<input type="hidden" name="ubicacion" id="ubicacion" class="texto" value="<?php echo $ubicacion; ?>">
		<input type="hidden" name="unidades" class="texto" id="unidades" value="<?php echo $unidades; ?>">
		<input type="hidden" name="isbn" id="isbn" class="texto" value="<?php echo $isbn; ?>">
		<input type="hidden" name="direccion" id="direccion" class="texto" value="<?php echo $direccion; ?>">
		<input type="hidden" name="coordinacion" id="coordinacion" class="texto" value="<?php echo $coordinacion; ?>">
		<input type="hidden" name="ej_observaciones" id="ej_observaciones" class="texto" value="<?php echo $ej_observaciones; ?>">		
	
		<p class="titulo">AUTOR/ES</p><br><br>
		<label>Apellido</label><input name="apellido" type="text" onFocus="buscarAutor();" class="texto" value="<?php echo $apellido; ?>" id="apellido" onKeyUp="buscarAutor()"><br>
		<label></label><div id="busqued"><br><br></div>		
		
	  
	  <label></label><textarea name="seleccionados" cols="" rows="2" readonly><?php echo $seleccionados; ?></textarea>
	  <div align="center">
	  	<input name="aceptar" type="button" class="boton" value="Aceptar" onClick="Aceptar(this.form)">
		<input name="agregar" type="button" value="Agregar Autor" class="boton" onClick="form.action = 'autor_agregar.php'; form.submit()">
		<input name="borrar" type="button" class="boton" value="Borrar" onClick="form.autor.value='';form.apellido.value='';form.seleccionados.value=''; ">
	  </div>
	  <br><br>
	  <div id="agregar">
	  
	  </div>
		
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">
document.form.apellido.focus();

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

function buscarAutor(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var apellido = document.form.apellido.value;		
		url ="funciones/php_funciones.php?apellido=" + apellido + "&funcion=buscar_Autor";			
		//alert(apellido);
					
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBuscar_Autor;
		XMLHttp.send(null)					
		
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}	
}

function eBuscar_Autor(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;						
		document.getElementById("busqued").innerHTML=resp;
	}
}

function armarSeleccionados(){
	var elegido = form.busqueda.options[form.busqueda.selectedIndex].text;	
	var seleccionados = form.seleccionados.value;
	if (seleccionados==""){
		seleccionados = elegido;
	}else{
		seleccionados = seleccionados + " - " + elegido;
	}
	form.seleccionados.value = seleccionados;
}

function Aceptar(form){
id_ejemplar=form.id_ejemplar.value;
if(id_ejemplar!=""){
	form.action='ej_modificar.php';
	form.autor.value=form.seleccionados.value;
	form.submit();
}else{
	form.action='ej_cargar.php'; 
	form.autor.value = form.seleccionados.value;
	form.submit();
}

}

</script>