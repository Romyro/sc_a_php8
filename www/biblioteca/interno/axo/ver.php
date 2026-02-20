<?php session_start(); ?>
<?php // if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
//echo "id: ".$id_ejemplar;
$id_ejemplar = $_GET['id_ejemplar'];
mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplares = "SELECT * FROM ax_ejemplares WHERE ax_ejemplares.id_ejemplar = $id_ejemplar";
//echo $query_bEjemplares; exit;
$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
$totalRows_bEjemplares = mysql_num_rows($bEjemplares);
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bUnidades = "SELECT * FROM ax_unidades WHERE ax_unidades.id_ejemplar = $id_ejemplar AND ax_unidades.estado NOT LIKE 'de baja'";
$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
$row_bUnidades = mysql_fetch_assoc($bUnidades);
$totalRows_bUnidades = mysql_num_rows($bUnidades);
*/
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>EJEMPLAR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_buscar.js"></script>	
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
    <style type="text/css">
<!--
.Estilo3 {font-size: 11px; }
-->
    </style>
</head>

<body onBlur="self.focus()" onLoad="self.focus()">
<div id="contenedor">
	<form action="" method="get">		
		<table width="100%"  border="0" cellspacing="0" cellpadding="0" style="margin:10px; font-family:Arial, Helvetica, sans-serif; ">
		  <tr>
			<td colspan="2" class="azul"><strong><?php echo ucwords($row_bEjemplares['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_bEjemplares['titulo']; ?></strong></td>
		  </tr>
		  <?php if($row_bEjemplares['tomo']!=""){ ?>
		  <tr>
		    <td class="gris">&nbsp;</td>
		    <td>&nbsp;</td>
	      </tr>
		  <tr>
			<td width="16%" class="gris"><div align="left">Tomo:</div></td>
			<td width="84%"><?php echo $row_bEjemplares['tomo']; ?></td>
		  </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['autor']!=""){ ?>
		  <tr>
			<td class="gris"><div align="left">Autor/es:</div></td>
			<td><?php echo $row_bEjemplares['autor']; ?></td>
		  </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['editorial']){ ?>
		  <tr>
			<td class="gris"><div align="left">Editorial:</div></td>
			<td><?php echo $row_bEjemplares['editorial']; ?></td>
		  </tr>
		  <?php } ?>		 
		  <tr>
			<td class="gris"><div align="left">A&ntilde;o:</div></td>
			<td><?php echo $row_bEjemplares['ano']; ?></td>
		  </tr>
		  <tr>
			<td class="gris"><div align="left">P&aacute;ginas:</div></td>
			<td><?php echo $row_bEjemplares['paginas']; ?></td>
		  </tr>
		  <?php if($row_bEjemplares['isbn']!=""){ ?>
		  <tr>
			<td class="gris"><div align="left">Isbn:</div></td>
			<td><?php echo $row_bEjemplares['isbn']; ?></td>
		  </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['direccion']!=""){ ?>
		  <tr>
		    <td class="gris"><div align="left">Direcci&oacute;n:</div></td>
		    <td><?php echo $row_bEjemplares['direccion']; ?></td>
	      </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['coordinacion']!=""){ ?>
		  <tr>
			<td class="gris"><div align="left">Coordinaci&oacute;n:</div></td>
			<td><?php echo $row_bEjemplares['coordinacion']; ?></td>
		  </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['ej_observaciones']!=""){ ?>
		  <tr>
			<td class="gris"><div align="left">Observaciones:</div></td>
			<td><?php echo $row_bEjemplares['ej_observaciones']; ?></td>
		  </tr>
		  <?php } ?>		    
		</table>
		
		
		<?php
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_bUnidades = "SELECT * FROM ax_unidades WHERE ax_unidades.id_ejemplar = $id_ejemplar AND ax_unidades.estado NOT LIKE 'de baja'";
			$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
			$row_bUnidades = mysql_fetch_assoc($bUnidades);
			$totalRows_bUnidades = mysql_num_rows($bUnidades);
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bIndices = "SELECT * FROM ax_indices WHERE ax_indices.id_ejemplar = $id_ejemplar AND ax_indices.pagina NOT LIKE '0'";
$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
$row_bIndices = mysql_fetch_assoc($bIndices);
$totalRows_bIndices = mysql_num_rows($bIndices);
	*/		
		
		?>
		
		<div class="scroll" style="background-color:#FFFFFF; height:auto ">		
		<table width="100%"  border="0" cellspacing="0" cellpadding="0" style=" font-family:Arial, Helvetica, sans-serif ">
		  <tr>
			<td colspan="4"><div align="center" class="eg-bar" style="border-style:none ">Unidades</div></td>
		  </tr>
		  <tr><td colspan="4">&nbsp;</td></tr>
		  <tr class="gris">
			<td width="12%"><div align="center">N&ordm; Inv. </div></td>
			<td width="20%">Ubicaci&oacute;n</td>
			<td width="20%">Estado</td>
			<td width="48%">&nbsp;</td>
		  </tr>
		  <?php do { ?>
		  <tr>
            <td><div align="center" class="Estilo3"><?php echo $row_bUnidades['inventario']; ?></div></td>
            <td><span class="Estilo3"><?php echo $row_bUnidades['ubicacion']; ?></span></td>
            <td><span class="Estilo3"><?php echo ucwords($row_bUnidades['estado']); ?></span></td>
            <td>
				<?php if($row_bUnidades['estado']=="disponible"){ ?>						
						<a href="#" onClick="Salir(<?php echo $row_bUnidades['inventario']; ?>)">Prestar</a>						
				<?php } ?>
				<?php if($row_bUnidades['estado']=="prestado"){ 
						$inventario = $row_bUnidades['inventario'];
						mysql_select_db($database_juris_carga, $juris_carga);
						$query_bPrestamos = "SELECT * FROM ax_prestamos WHERE ax_prestamos.inventario = $inventario";
						$bPrestamos = mysql_query($query_bPrestamos, $juris_carga) or die(mysql_error());
						$row_bPrestamos = mysql_fetch_assoc($bPrestamos);
						$totalRows_bPrestamos = mysql_num_rows($bPrestamos);
				?>
						<span class="grisclaro"><?php echo $row_bPrestamos['f_prestamo']; ?>&nbsp;&nbsp;<?php echo $row_bPrestamos['nombre']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['cargo']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['telefono']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['domicilio']; ?></span>
				<?php } ?>
				
				
				
			
			
			
			</td>
	      </tr>
          <?php } while ($row_bUnidades = mysql_fetch_assoc($bUnidades)); ?>		  
          
		</table>
		</div>
		<?php
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_bIndices = "SELECT * FROM ax_indices WHERE ax_indices.id_ejemplar = $id_ejemplar AND ax_indices.pagina != 0";
			$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
			$row_bIndices = mysql_fetch_assoc($bIndices);
			$totalRows_bIndices = mysql_num_rows($bIndices);
		?>
		<div class="scroll" style="border-top-style:none; ">
		<table width="90%"  border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td width="10%">&nbsp;</td>
			<td width="90%">&nbsp;</td>
		  </tr>
		  <tr>
			<td colspan="2"><div align="center">&Iacute;ndices</div></td>
		  </tr>
		  <?php do { ?>
		  <tr>
			<td><div align="left">P&aacute;g:</div></td>
			<td><?php echo $row_bIndices['pagina']; ?></td>
		  </tr>
		  <tr>
			<td><div align="left">T&iacute;tulo:</div></td>
			<td><?php echo $row_bIndices['in_titulo']; ?></td>
		  </tr>
		  <tr>
		    <td><div align="left">Tema:</div></td>
		    <td><?php echo $row_bIndices['tema']; ?></td>
	      </tr>
		  <tr>
		  	<td colspan="2"><hr></td>
		  </tr>
		  <?php } while ($row_bIndices = mysql_fetch_assoc($bIndices)); ?>
		  <tr>
		    <td>&nbsp;</td>
		    <td>&nbsp;</td>
	      </tr>
		</table>

		</div>


	</form>
</div>
</body>
</html>
<?php
mysql_free_result($bEjemplares);

mysql_free_result($bUnidades);

mysql_free_result($bIndices);
?>

<script language="javascript" type="text/javascript">
function Salir(donde){
	opener.location = "prestar_datos.php?inventario="+donde;
	window.close(); 
}
</script>