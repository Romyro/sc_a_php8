<?php session_start();?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php require_once('funciones/php_funciones.php'); ?>
<?php
//echo"<br>h_id_unidad: ".$h_id_unidad."<br>";
//echo"<br>h_unidad: ".$h_unidad."<br>";
?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_SqlUnidades = "SELECT * FROM dvds_unidades WHERE dvds_unidades.unidad = $h_unidad";
$SqlUnidades = mysql_query($query_SqlUnidades, $juris_carga) or die(mysql_error());
$row_SqlUnidades = mysql_fetch_assoc($SqlUnidades);
$totalRows_SqlUnidades = mysql_num_rows($SqlUnidades);

mysql_select_db($database_juris_carga, $juris_carga);
$query_SqlPrestamos = "SELECT * FROM dvds_prestamos WHERE dvds_prestamos.unidad = $h_unidad AND dvds_prestamos.fechad IS NULL";
$SqlPrestamos = mysql_query($query_SqlPrestamos, $juris_carga) or die(mysql_error());
$row_SqlPrestamos = mysql_fetch_assoc($SqlPrestamos);
$totalRows_SqlPrestamos = mysql_num_rows($SqlPrestamos);

mysql_select_db($database_juris_carga, $juris_carga);
$query_SqlDvds = "SELECT * FROM dvds WHERE dvds.id_dvd = ".$row_SqlUnidades['id_dvd'];
$SqlDvds = mysql_query($query_SqlDvds, $juris_carga) or die(mysql_error());
$row_SqlDvds = mysql_fetch_assoc($SqlDvds);
$totalRows_SqlDvds = mysql_num_rows($SqlDvds);

?>


<?php

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>PRESTAMO - RECIBO</title>
	<link rel="stylesheet" type="text/css" href="css/recibo.css" media="screen">
	<link rel="stylesheet" type="text/css" href="css/recibo_imprimir.css" media="print">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="prestar.php" method="post" name="f1">
   		
	  <div id="caja">
			<div align="center">
				<img src="imagenes/escudo4.JPG" alt="Escudo" class="escudo">
			</div>
			<br>
			<br>
			<p class="negrita"><?php echo strtoupper($row_SqlDvds['titulo']); ?></p><br>
			<p class="negrita"><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo $row_SqlDvds['autor']; ?></p>
			<p class="negrita"><span class="gris">Ubicación:&nbsp;&nbsp;</span><?php echo $row_SqlDvds['ubicacion']; ?>
			&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;	
			<span class="gris">Formato:&nbsp;&nbsp;</span><?php echo strtoupper($row_SqlDvds['formato']); ?>
			</p>
			<hr>
			<p class="negrita"><span class="gris">Fecha Préstamo:&nbsp;&nbsp;</span><?php echo convertir_fecha($row_SqlPrestamos['fechap']); ?></p>
			<p class="negrita"><span class="gris">Unidad:&nbsp;&nbsp;</span><?php echo $row_SqlPrestamos['unidad']; ?></p>
			<p class="negrita"><span class="gris">Apellido, Nombre:&nbsp;&nbsp;</span><?php echo $row_SqlPrestamos['apenom']; ?></p>
			<p class="negrita"><span class="gris">Domicilio:&nbsp;&nbsp;</span><?php echo $row_SqlPrestamos['domicilio']; ?></p>
			<p class="negrita"><span class="gris">Teléfono:&nbsp;&nbsp;</span><?php echo $row_SqlPrestamos['telefono']; ?></p>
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
mysql_free_result($SqlUnidades);

mysql_free_result($SqlPrestamos);

mysql_free_result($SqlDvds);
?>
