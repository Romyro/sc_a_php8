<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
$id_ejemplar = $_POST[id_ejemplar];
//echo"<br>id_ejemplar: ".$id_ejemplar."<br>";
$inventario = $_POST[inventario];
//echo"<br>inventario: ".$inventario."<br>";
?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar LIKE '$id_ejemplar'";
$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
$totalRows_bEjemplares = mysql_num_rows($bEjemplares);
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar";
$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
$row_bUnidades = mysql_fetch_assoc($bUnidades);
$totalRows_bUnidades = mysql_num_rows($bUnidades);
*/
mysql_select_db($database_juris_carga, $juris_carga);
$query_bPrestamos = "SELECT * FROM tyan_prestamos WHERE tyan_prestamos.id_ejemplar LIKE '$id_ejemplar' AND tyan_prestamos.inventario LIKE '$inventario'";
//echo"<br>query_bPrestamos: <br>".$query_bPrestamos."<br>";
$bPrestamos = mysql_query($query_bPrestamos, $juris_carga) or die(mysql_error());
$row_bPrestamos = mysql_fetch_assoc($bPrestamos);
$totalRows_bPrestamos = mysql_num_rows($bPrestamos);
?>
<?php
function fechaOrdenada($fe){
	$vector=split("-", $fe);
	$aa = trim($vector[0]);
	$mm = trim($vector[1]);
	$dd = trim($vector[2]);
	$fe = $dd."/".$mm."/".$aa;
	return $fe;
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>PRESTAMO - RECIBO</title>
	<link rel="stylesheet" type="text/css" href="css/recibo.css" media="screen">
	<link rel="stylesheet" type="text/css" href="css/recibo_imprimir.css" media="print">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
    <style type="text/css">
<!--
.Estilo1 {font-size: 18px}
-->
    </style>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="prestar.php" method="post" name="f1">
   		
	  <div id="caja">
			<div align="center">
				<img src="imagenes/escudo4.png" alt="Escudo" class="escudo">
			</div>
			<br><br>
			<p class="negrita Estilo1"><?php echo $row_bEjemplares['titulo']; ?></p>
			<br>
			<p class="negrita"><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo $row_bEjemplares['autor']; ?></p>
			<?php
				mysql_select_db($database_juris_carga, $juris_carga);
				$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar";
				$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
				$row_bUnidades = mysql_fetch_assoc($bUnidades);
				$totalRows_bUnidades = mysql_num_rows($bUnidades);
			?>			
			<p class="negrita"><span class="gris">Ubicación:&nbsp;&nbsp;</span><?php echo $row_bUnidades['ubicacion']; ?>
			</p>
			<hr>
			<p class="negrita"><span class="gris">Fecha Préstamo:&nbsp;&nbsp;</span><?php echo fechaOrdenada($row_bPrestamos['f_prestamo']); ?></p>
			<p class="negrita"><span class="gris">Inventario:&nbsp;&nbsp;</span><?php echo $row_bPrestamos['inventario']; ?></p>
			<p class="negrita"><span class="gris">Apellido, Nombre:&nbsp;&nbsp;</span><?php echo $row_bPrestamos['nombre']; ?>&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;<?php echo $row_bPrestamos['cargo']; ?></p>			
			<p class="negrita"><span class="gris">Teléfono:&nbsp;&nbsp;</span><?php echo $row_bPrestamos['telefono']; ?></p>
			<p class="negrita"><span class="gris">Domicilio:&nbsp;&nbsp;</span><?php echo $row_bPrestamos['domicilio']; ?></p>
			  <div align="right">
			  	<br><br><br><br><br>
			  	Firma&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<br><br><br><br>	    
		      </div>
	  </div>
	  
   
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
mysql_free_result($bEjemplares);
mysql_free_result($bUnidades);
mysql_free_result($bPrestamos);
?>
