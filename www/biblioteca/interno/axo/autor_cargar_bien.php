<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>CARGAR AUTOR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">CARGAR AUTOR</p>
		<br>
		<label>Apellido/s:</label>
		<input name="apellido" id="apellido" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
		<label>Nombre/s:</label>
		<input name="nombre" type="text" id="nombre" class="texto" onKeyPress="return Enter(this.form,event)"><br><br>
		<div align="center">
			<span><input name="grabar" type="button" value="Grabar" class="boton" onClick="valGrabAutor()"><input name="borrar" type="reset" class="boton" value="Borrar" onClick="form.submit()">
			
			</span>
			
		</div>
		<span id="respuesta" name="respuesta" class="mensaje">&nbsp;</span>
		 
		
	</form>



</div><!--contenedor-->
</body>
</html>
<script type="text/javascript" language="javascript">
	form.apellido.focus();
	function Enter(form,e){
		var keycode;
		if(window.event) keycode = window.event.keyCode;
		else if (e) keycode = e.which;
		else return true;
		
		if(keycode == 13){valGrabAutor();}
	}
</script>