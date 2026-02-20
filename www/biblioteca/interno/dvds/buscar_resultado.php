<?php  session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php require_once('funciones/php_funciones.php'); ?>
<?php
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_SqlPrestamos = "SELECT * FROM dvds_prestamos WHERE dvds_prestamos.id_unidad = $row_sql_unidades['id_unidad']";
$SqlPrestamos = mysql_query($query_SqlPrestamos, $juris_carga) or die(mysql_error());
$row_SqlPrestamos = mysql_fetch_assoc($SqlPrestamos);
$totalRows_SqlPrestamos = mysql_num_rows($SqlPrestamos);
*/

mysql_select_db($database_juris_carga, $juris_carga);
$query_resultado = "SELECT * FROM dvds WHERE $sql";
//echo"<br>query_resultado: ".$query_resultado."<br>";
$resultado = mysql_query($query_resultado, $juris_carga) or die(mysql_error());
$row_resultado = mysql_fetch_assoc($resultado);
$totalRows_resultado = mysql_num_rows($resultado);
?>


<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>B&Uacute;SQUEDA - RESULTADO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="buscar_resultado.php" method="get" name="f1">
      
	  <?php do { ?>
	  <p class="negrita"><?php echo strtoupper($row_resultado['titulo']); ?></p>
	  <p><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo ucwords($row_resultado['autor']); ?></p>
	  <p><span class="gris">Id:&nbsp;&nbsp;</span><?php echo $row_resultado['id_dvd']; ?>
	  &nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
	  <span class="gris">Ubicación:&nbsp;&nbsp;</span><?php echo strtoupper($row_resultado['ubicacion']); ?>
	  &nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
	  <span class="gris">Formato:&nbsp;&nbsp;</span><?php echo strtoupper($row_resultado['formato']); ?>
	  &nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;	  
	  <span class="gris">Copias:&nbsp;&nbsp;</span><?php echo $row_resultado['copias']; ?></p>
	  <br>
	  
	  
	  <label></label>
	  <table width="374" border="0" class="footcollapse">
	  	    <tr class="odd">
              <th width="141" align="left" valign="middle" scope="col"><div align="left"><span class="Estilo14">Unidad:</span></div></th>
              <th width="141" scope="col"><span class="Estilo14">Estado:</span></th>
              <th width="78" scope="col"><div align="left"></div></th>
            </tr><?php
				mysql_select_db($database_juris_carga, $juris_carga);
				$query_sql_unidades = "SELECT * FROM dvds_unidades WHERE dvds_unidades.id_dvd = ".$row_resultado['id_dvd'];
				//echo"<br>query_sql_unidades: ".$query_sql_unidades."<br>";
				$sql_unidades = mysql_query($query_sql_unidades, $juris_carga) or die(mysql_error());
				$row_sql_unidades = mysql_fetch_assoc($sql_unidades);
				$totalRows_sql_unidades = mysql_num_rows($sql_unidades);
			?>
			<?php do { ?>
			
            <tr class="odd">
              <td width="141" height="39" align="left" valign="middle"><?php echo $row_sql_unidades['unidad']; ?></td>
              <td><?php echo ucfirst($row_sql_unidades['estado']); ?></td>
              <td><?php if($row_sql_unidades['estado']=="disponible"){ ?>
              <a href="prestar.php?id=<?php echo $row_resultado['id_dvd']; ?>&id_unidad=<?php echo $row_sql_unidades['id_unidad']; ?>&unidad=<?php echo $row_sql_unidades['unidad']; ?>&prestar=1">Prestar &nbsp;&nbsp;Unidad</a>                <?php } ?>
			  	  <?php 
			  		if($row_sql_unidades['estado']=="prestado"){
						mysql_select_db($database_juris_carga, $juris_carga);
						$query_SqlPrestamos = "SELECT * FROM dvds_prestamos WHERE dvds_prestamos.id_unidad = ".$row_sql_unidades['id_unidad'];
						$SqlPrestamos = mysql_query($query_SqlPrestamos, $juris_carga) or die(mysql_error());
						$row_SqlPrestamos = mysql_fetch_assoc($SqlPrestamos);
						$totalRows_SqlPrestamos = mysql_num_rows($SqlPrestamos);
					
				  ?>
				  		<textarea name="area" cols="" rows="1"><?php echo convertir_fecha($row_SqlPrestamos['fechap']); ?>&nbsp;-&nbsp;<?php echo $row_SqlPrestamos['apenom']; ?>&nbsp;-&nbsp;<?php echo $row_SqlPrestamos['domicilio']; ?>&nbsp;-&nbsp;<?php echo $row_SqlPrestamos['telefono']; ?></textarea>
				  <?php } ?>
			  </td>
            </tr>
			  <?php } while ($row_sql_unidades = mysql_fetch_assoc($sql_unidades)); ?>
    </table>  
	
	<hr>      
    <?php } while ($row_resultado = mysql_fetch_assoc($resultado)); ?>
      
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
//mysql_free_result($SqlPrestamos);

mysql_free_result($sql_unidades);

mysql_free_result($resultado);
?>
