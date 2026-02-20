<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
$currentPage = $_SERVER["PHP_SELF"];

$maxRows_bEjemplares = 1;
$pageNum_bEjemplares = 0;
if($num_pagina==""){$num_pagina=1;}
if (isset($_GET['pageNum_bEjemplares'])) {
  $pageNum_bEjemplares = $_GET['pageNum_bEjemplares'];
  $num_pagina = $_GET['contador'];
  $num_pagina = $num_pagina + 1;
}
$startRow_bEjemplares = $pageNum_bEjemplares * $maxRows_bEjemplares;

mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplares = "SELECT * FROM tyan_ejemplares";
$query_limit_bEjemplares = sprintf("%s LIMIT %d, %d", $query_bEjemplares, $startRow_bEjemplares, $maxRows_bEjemplares);
$bEjemplares = mysql_query($query_limit_bEjemplares, $juris_carga) or die(mysql_error());
$row_bEjemplares = mysql_fetch_assoc($bEjemplares);

if (isset($_GET['totalRows_bEjemplares'])) {
  $totalRows_bEjemplares = $_GET['totalRows_bEjemplares'];
} else {
  $all_bEjemplares = mysql_query($query_bEjemplares);
  $totalRows_bEjemplares = mysql_num_rows($all_bEjemplares);
  mysql_free_result($all_bEjemplares);
}
$totalPages_bEjemplares = ceil($totalRows_bEjemplares/$maxRows_bEjemplares)-1;

 ?>
<?php

$queryString_bEjemplares = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_bEjemplares") == false && 
        stristr($param, "totalRows_bEjemplares") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_bEjemplares = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_bEjemplares = sprintf("&totalRows_bEjemplares=%d%s", $totalRows_bEjemplares, $queryString_bEjemplares);

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>BUSCAR TODOS LAS OBRAS</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_buscar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
	<script type="text/javascript" src="funciones/switchcontent.js"></script>
	<script type="text/javascript" src="funciones/switchicon.js"></script>
    <style type="text/css">
<!--
.Estilo22 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; }
.Estilo23 {font-size: 12px}
.Estilo25 {font-family: Arial, Helvetica, sans-serif; font-weight: bold; font-size: 12px; color: #666666; }
.Estilo26 {
	color: #666666;
	font-weight: bold;
}
-->
    </style>
</head>

<body>
<div id="contenedor">

	<form name="form" id="form" method="post">	
	<table width="98%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="titulo">BUSQUEDA DE TODAS LAS OBRAS</td>
    <td>&nbsp;</td>
  </tr>
</table>
<br>
		<div class="scroll">
		<table width="95%"  border="0" cellspacing="0" cellpadding="0">		  
		  
          <?php do { ?>
		  
		  <?php
				$id_ejemplar = $row_bEjemplares['id_ejemplar'];			
				mysql_select_db($database_juris_carga, $juris_carga);
				$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar AND tyan_unidades.estado NOT LIKE 'de baja'";
				$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
				$row_bUnidades = mysql_fetch_assoc($bUnidades);
				$totalRows_bUnidades = mysql_num_rows($bUnidades);
		  ?>
		  		  
          <tr>
            <td colspan="2"><span class="azul"><strong><?php echo ucwords($row_bEjemplares['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_bEjemplares['titulo']; ?></strong></span></td>
          </tr>
          <tr valign="top">
            <td class="gris">&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr valign="top">
            <td width="17%" class="gris"><span class="gris">Autor/es:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['autor']; ?></span></td>
          </tr>
		  <?php if($row_bEjemplares['tomo']>0){ ?>
          <tr valign="top">
            <td class="gris"><span class="gris">Tomo:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['tomo']; ?></span></td>
          </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['editorial']!=""){ ?>
          <tr valign="top">
            <td class="gris"><span class="gris">Editorial:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['editorial']; ?></span></td>
          </tr>
		  <?php } ?>
          <tr valign="top">
            <td class="gris"><span class="gris">A&ntilde;o:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['ano']; ?></span></td>
          </tr>
          <tr valign="top">
            <td class="gris"><span class="gris">P&aacute;ginas: </span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['paginas']; ?></span></td>
          </tr>
		  <!--
          <tr valign="top">
            <td class="gris"><span class="gris">Ubicaci&oacute;n:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['ubicacion']; ?></span></td>
          </tr>
		  -->
		  <?php if($row_bEjemplares['isbn']!=""){ ?>
		  <tr valign="top">
            <td class="gris"><span class="gris">Isbn</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['isbn']; ?></span></td>
          </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['direccion']!=""){ ?>
          <tr valign="top">
		     <td class="gris"><span class="gris">Direccion:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['direccion']; ?></span></td>
          </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['coordinacion']!=""){ ?>
		  <tr valign="top">
            <td class="gris"><span class="gris">Coordinacion:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['coordinacion']; ?></span></td>
          </tr>
		  <?php } ?>
		  <?php if($row_bEjemplares['ej_observaciones']!=""){ ?>
          <tr valign="top">
            <td class="gris"><span class="gris">Observaciones:</span></td>
            <td><span class="Estilo22"><?php echo $row_bEjemplares['ej_observaciones']; ?></span></td>
          </tr>          
		  <?php } ?>
          <tr valign="top">
            <td class="gris"><span class="gris">Unidades:</span></td>
            <td><span class="Estilo22"><?php echo $totalRows_bUnidades; ?></span></td>
          </tr>
		  <tr valign="top">
            <td class="gris"><span class="Estilo23"></span></td>
            <td><span class="Estilo23"></span></td>
          </tr>          
	  </table>
      </div>  
	    
			<?php /*
			$id_ejemplar = $row_bEjemplares['id_ejemplar'];			
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar AND tyan_unidades.estado NOT LIKE 'de baja'";
			$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
			$row_bUnidades = mysql_fetch_assoc($bUnidades);
			$totalRows_bUnidades = mysql_num_rows($bUnidades);
			*/
			?>
			<div class="eg-bar"><span id="faq2-title" class="iconspan"><img src="imagenes/minus.gif" alt="Comprimir" class="iconspan"></span>Unidades</div>
		  <div id="faq2" class="icongroup1">
			<div class="scrol5">
			<table width="100%"  border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
			 
			  <tr>
			  	<td width="15%" class="Estilo22"><div align="center" class="Estilo26">Nº Inv.</div></td>
				<td width="20%" class="Estilo25">Ubicaci&oacute;n</td>
				<td width="15%" class="Estilo25">Estado</td>
				<td width="50%" class="Estilo22">&nbsp;</td>
			  </tr>
			  <?php do { ?>	
              <tr>
                <td class="Estilo22"><div align="center"><?php echo $row_bUnidades['inventario']; ?></div></td>
				 <td class="Estilo22"><div align="left"><?php echo $row_bUnidades['ubicacion']; ?></div></td>
                <td class="Estilo22"><?php echo ucwords($row_bUnidades['estado']); ?></td>
                <td class="Estilo22">
				<?php if($row_bUnidades['estado']=="disponible"){?><a href="prestar_datos.php?inventario=<?php echo $row_bUnidades['inventario']; ?>">Prestar</a> <?php } 
				if($row_bUnidades['estado']=="prestado"){
					$inventario = $row_bUnidades['inventario'];
					mysql_select_db($database_juris_carga, $juris_carga);
					$query_bPrestamos = "SELECT * FROM tyan_prestamos WHERE tyan_prestamos.inventario = $inventario";
					$bPrestamos = mysql_query($query_bPrestamos, $juris_carga) or die(mysql_error());
					$row_bPrestamos = mysql_fetch_assoc($bPrestamos);
					$totalRows_bPrestamos = mysql_num_rows($bPrestamos);
					mysql_free_result($bPrestamos);
				?>
				<span class="grisclaro"><?php echo $row_bPrestamos['f_prestamo']; ?>&nbsp;&nbsp;<?php echo $row_bPrestamos['nombre']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['cargo']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['telefono']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['domicilio']; ?></span>
				<?php 
				}
				if($row_bUnidades['estado']=="de baja"){?><span class="grisclaro"><?php echo strftime("%d/%m/%Y",strtotime($row_bUnidades['un_febaja'])); ?>&nbsp;&nbsp;Motivo:&nbsp;<?php echo ucwords($row_bUnidades['motivo']); ?></span>
				<?php } ?></td>
              </tr> 			                             
			  <?php } while ($row_bUnidades = mysql_fetch_assoc($bUnidades)); ?>
			  <tr>
			  	<td colspan="3">&nbsp;</td>
			  </tr>
            </table>
			</div>
			</div>
			<?php
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_bIndices = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar = $id_ejemplar AND tyan_indices.pagina NOT LIKE '0' ORDER BY tyan_indices.pagina";
			$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
			$row_bIndices = mysql_fetch_assoc($bIndices);
			$totalRows_bIndices = mysql_num_rows($bIndices);
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bPrestamos = "SELECT * FROM tyan_prestamos WHERE tyan_prestamos.inventario = $inventario";
$bPrestamos = mysql_query($query_bPrestamos, $juris_carga) or die(mysql_error());
$row_bPrestamos = mysql_fetch_assoc($bPrestamos);
$totalRows_bPrestamos = mysql_num_rows($bPrestamos);
*/
			?>			
			<div class="eg-bar"><span id="faq1-title" class="iconspan"><img src="imagenes/minus.gif" alt="Comprimir" class="iconspan"></span>Índice</div>
		  <div id="faq1" class="icongroup1">
			<div class="scrol5">
			<table width="100%"  border="0" cellpadding="0" cellspacing="0" bgcolor="">
			  
			<?php do{ ?>
			  <?php if($row_bIndices['pagina']!=""){ ?>
              <tr>
                <td class="Estilo22"><span class="gris">Pág.:</span>&nbsp;&nbsp;&nbsp;<?php echo $row_bIndices['pagina']; ?></td>
              </tr>
			  <?php } ?>
			  <?php if($row_bIndices['in_titulo']!=""){ ?>
              <tr>
                <td class="Estilo22"><span class="gris">Título:</span>&nbsp;<?php echo $row_bIndices['in_titulo']; ?></td>
              </tr>
			  <?php } ?>
			  <?php if($row_bIndices['tema']!=""){ ?>
              <tr>
                <td class="Estilo22"><span class="gris">Tema:</span>&nbsp;<?php echo $row_bIndices['tema']; ?></td>
              </tr>
			  <?php } ?>
              <tr>
                <td class="Estilo22">&nbsp;</td>
              </tr>
			<?php } while ($row_bIndices = mysql_fetch_assoc($bIndices)); ?> 
            </table></td>
          </tr>
          <tr>
            <td><span class="Estilo23"></span></td>
            <td><span class="Estilo23"></span></td>
          </tr>
          <?php } while ($row_bEjemplares = mysql_fetch_assoc($bEjemplares)); ?>
        </table>
		<br>
		</div>
		</div>
		<br>
		  <table border="0" width="75%" align="center">
          <tr>
            <td width="15%" align="center"><?php echo min($startRow_bEjemplares + $maxRows_bEjemplares, $totalRows_bEjemplares) ?> de <?php echo $totalRows_bEjemplares ?> </td>
            <td width="15%" align="center"><?php if ($pageNum_bEjemplares > 0) { // Show if not first page ?>
                <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d", $currentPage, 0, urlencode($sql), $num_pagina); ?>">Primero</a>										
                <?php } // Show if not first page ?>
            </td>
            <td width="15%" align="center"><?php if ($pageNum_bEjemplares > 0) { // Show if not first page ?>
                <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d", $currentPage, max(0, $pageNum_bEjemplares - 1), urlencode($sql),$num_pagina); ?>">Anterior</a>								
                <?php } // Show if not first page ?>
            </td>
            <td width="15%" align="center"><?php if ($pageNum_bEjemplares < $totalPages_bEjemplares) { // Show if not last page ?>
                <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d", $currentPage, min(urlencode($totalPages_bEjemplares), urlencode($pageNum_bEjemplares) + 1), urlencode($sql),$num_pagina); ?>">Siguiente</a>
							
                <?php } // Show if not last page ?>
            </td>
            <td width="15%" align="center"><?php if ($pageNum_bEjemplares < $totalPages_bEjemplares) { // Show if not last page ?>
                <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d", $currentPage, $totalPages_bEjemplares, urlencode($sql),$num_pagina); ?>">&Uacute;ltimo</a>				
				
                <?php } // Show if not last page ?>
            </td>
          </tr>
        </table>
        <br>
		
	</form>
</div>


</body>
</html>
<?php
mysql_free_result($bEjemplares);

mysql_free_result($bUnidades);

mysql_free_result($bIndices);


//mysql_free_result($bPrestamos);
?>

<script type="text/javascript">

var faq=new switchicon("icongroup1", "div") //Limit scanning of switch contents to just "div" elements
faq.setHeader("<img src='imagenes/minus.gif' class='iconspan'  />", "<img src='imagenes/plus.gif' class='iconspan' wei/>") //set icon HTML
faq.collapsePrevious(true) //Allow only 1 content open at any time
faq.setPersist(false) //No persistence enabled
faq.defaultExpanded(0) //Set 1st content to be expanded by default
faq.init()

</script>
