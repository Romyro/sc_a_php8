<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
//$inventario = $_POST[inventario];
foreach($_POST as $clave => $valor){$_POST[$clave] = trim($valor);}
//echo"<br>inventario: ".$inventario."<br>";
mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjeUni = "SELECT * FROM ax_ejemplares, ax_unidades WHERE ax_ejemplares.id_ejemplar = ax_unidades.id_ejemplar AND ax_unidades.inventario = $inventario AND ax_unidades.estado NOT LIKE 'de baja'";
$bEjeUni = mysql_query($query_bEjeUni, $juris_carga) or die(mysql_error());
$row_bEjeUni = mysql_fetch_assoc($bEjeUni);
$totalRows_bEjeUni = mysql_num_rows($bEjeUni);






$tipo = strtolower($row_bEjemplar['tipo']);
if($tipo=="libro"){$liElegido="selected";}
	if($tipo=="ley"){$leElegido="selected";}
	if($tipo=="revista"){$reElegido="selected";}
	if($tipo=="otro"){$otElegido="selected";}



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
		<p class="titulo">MODIFICAR</p><br><br>		
		<input name="id_ejemplar" type="hidden" class="texto" id="id_ejemplar" value="<?php echo $row_bEjeUni['id_ejemplar']; ?>">
		<label>Inventario:</label><input name="inventario" type="text" class="texto" id="inventario" value="<?php echo $row_bEjeUni['inventario']; ?>" readonly="">
		*<br>
		<label>Tipo:</label><select name="tipo" id="tipo" onChange="">
		  <option value="libro"<?php echo $liElegido; ?>>Libro</option>
		  <option value="ley"<?php echo $leElegido; ?>>Ley</option>
		  <option value="revista"<?php echo $reElegido; ?>>Revista</option>
		  <option value="otro"<?php echo $otElegido; ?>>Otro</option>
		</select>*<br>
		<label>Título:</label><input name="titulo" type="text" class="texto" id="titulo" value="<?php echo $row_bEjeUni['titulo']; ?>">
		*<br>
		<label>Autor/es:</label><textarea name="autor" cols="" rows="2" onFocus="ingresarAutores()"><?php echo $row_bEjeUni['autor']; ?></textarea>*<br>
		<label>Tomo:</label><input name="tomo" type="text" class="texto" id="tomo" value="<?php echo $row_bEjeUni['tomo']; ?>">
		<br>
		<label>Editorial:</label><input name="editorial" type="text" class="texto" id="editorial" onFocus="ingresarEditorial()" value="<?php echo $row_bEjeUni['editorial']; ?>">
		*<br>
		<label>Año:</label><input name="ano" type="text" class="texto" id="ano" value="<?php echo $row_bEjeUni['ano']; ?>">
		*<br>
		<label>Cant. Páginas:</label><input name="paginas" type="text" class="texto" id="paginas" value="<?php echo $row_bEjeUni['paginas']; ?>">
		*<br>
		<!--<label>Ubicación:</label>--><input name="ubicacion" type="hidden" class="texto" id="ubicacion" value="<?php echo $row_bEjeUni['ubicacion']; ?>">
		
		<!--
		<label>Cant. Unidades:</label>--><input name="unidades" type="hidden" class="texto" id="unidades" readonly="" value="<?php echo $row_bEjeUni['unidades']; ?>">
		
		
		<label>I.S.B.N.:</label><input name="isbn" type="text" class="texto" id="isbn" value="<?php echo $row_bEjeUni['isbn']; ?>">
		<br>
		<label>Dirección:</label><input name="direccion" type="text" class="texto" id="direccion" value="<?php echo $row_bEjeUni['direccion']; ?>">
		<br>
		<label>Coordinación:</label><input name="coordinacion" type="text" class="texto" id="coordinacion" value="<?php echo $row_bEjeUni['coordinacion']; ?>">
		<br>
		<label>Observaciones:</label><textarea name="ej_observaciones" id="ej_observaciones" cols="" rows="2"><?php echo $row_bEjeUni['ej_observaciones']; ?></textarea>
		<br>
		<label></label><p>* <span class="gris">Campos obligatorios</span></p>
		<br>
	  <div align="center">
			<input name="modificar" type="button" class="boton" id="modificar" value="Modificar" onClick="form.action='ej_modificar_resultado.php'; validarCargar()">
	  </div>
	</form>
</div>


</body>
</html>
<?php
mysql_free_result($bEjeUni);
?>

<script type="text/javascript" language="javascript">
function ingresarAutores(){
	form.action = "autor.php";
	form.submit();
}

function ingresarEditorial(){
	form.action="editorial.php";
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
