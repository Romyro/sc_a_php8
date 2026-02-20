<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php

$inventario = trim($_POST[inventario]);
if($inventario!=""){
	//Buscar
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_buscar = "SELECT * FROM ax_unidades WHERE ax_unidades.inventario = $inventario AND ax_unidades.estado NOT LIKE 'de baja'";	
	$buscar = mysql_query($query_buscar, $juris_carga) or die(mysql_error());
	$row_buscar = mysql_fetch_assoc($buscar);
	$totalRows_buscar = mysql_num_rows($buscar);
	if($totalRows_buscar<1){$mensaje="<br>NO EXISTEN COINCIDENCIAS<br>";}
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>MODIFICAR EJEMPLAR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_validar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">MODIFICAR EJEMPLAR</p><br><br>
		<label>Inventario:</label><input name="inventario" type="text" class="texto" id="inventario" value="<?php echo $row_buscar['inventario'] ?>"><br>
		<input name="h_existe" type="hidden" class="texto" id="h_existe" value="<?php echo $totalRows_buscar; ?>">
	  <div align="center">
			<input name="Buscar" type="button" class="boton" id="buscar" value="Buscar" onClick=" valInventario()">
		</div>
		<div class="mensaje"><?php echo $mensaje; ?></div>
	</form>
</div>


</body>
</html>
<?php if($inventario!=""){mysql_free_result($buscar);} ?>

<script type="text/javascript" language="javascript">

form.inventario.focus();
var existe = form.h_existe.value
if(existe>0){
	form.action="ej_modificar.php";
    form.submit();
}

function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	if(keycode == 13){valGrabAutor();}
}

</script>
