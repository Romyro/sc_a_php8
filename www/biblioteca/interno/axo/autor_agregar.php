<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<?php 
foreach($_POST as $clave => $valor){$_POST[$clave] = trim($valor);}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>AUTOR - AGREGAR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		
		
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
		<p class="titulo">AGREGAR AUTOR</p>
		<br>
		<label>Apellido/s:</label>
		<input name="apellido" id="apellido" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
		<label>Nombre/s:</label>
		<input name="nombre" type="text" id="nombre" class="texto" onKeyPress="return Enter(this.form,event)"><br><br>
		<div align="center">
			<span>
				<input name="grabar" type="button" value="Grabar" class="boton" onClick="valGrabAutor()">			 				<input name="borrar" type="reset" class="boton" value="Borrar" onClick="form.submit()">
				<input name="volver" type="button" class="boton" value="Volver" onClick="salir()">
			
			</span>
			
		</div>
		<span id="respuesta" name="respuesta" class="mensaje">&nbsp;</span>		
	</form>
</div>


</body>
</html>


<script type="text/javascript" language="javascript">
form.apellido.focus();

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
	
function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){valGrabAutor();}
}


function valGrabAutor(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var apellido = document.form.apellido.value;
		var nombre = document.form.nombre.value;		
		url="funciones/php_funciones.php?apellido=" + apellido + "&nombre=" + nombre + "&funcion=grabar";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=estado
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
	
}


function estado(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		document.getElementById("respuesta").innerHTML=resp;
	}
}

function salir(){
	/*javascript:history.back(1);*/
	
	form.action='autor.php'; 
	form.submit();
}

</script>