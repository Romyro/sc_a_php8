<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php 
$editorial = $_GET['editorial']; //echo $id_editorial; exit;
if(!$editorial){$editorial = $_POST['editorial'];}
//$sql = "SELECT * FROM tyan_ejemplares ";
$sql.= "editorial LIKE '".$editorial."'";
//echo $sql; exit;

?>
<?php 
if(!$sql){
	foreach($_POST AS $clave => $valor){
		${$clave} = trim($valor);
		//echo $clave." = ".$valor."\n";
	}
}
$sql = str_replace("\\","",$sql);
?>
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
if(!$sql){$sql = $_GET['sql'];$sql = str_replace("\\","",$sql);}

mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplares = "SELECT * FROM tyan_ejemplares WHERE $sql "; //echo $query_bEjemplares; exit;
$query_limit_bEjemplares = sprintf("%s LIMIT %d, %d", $query_bEjemplares, $startRow_bEjemplares, $maxRows_bEjemplares);
//echo $query_limit_bEjemplares; //exit;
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
	<title>BUSQUEDA POR TITULO / AUTOR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	
	<script language="javascript" type="text/javascript" src="funciones/js_buscar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
	<script type="text/javascript" src="funciones/switchcontent.js"></script>
	<script type="text/javascript" src="funciones/switchicon.js"></script>
    <style type="text/css">
<!--
.Estilo22 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; }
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
	<table width="100%"  border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td width="70%" class="titulo">BUSQUEDA POR EDITORIAL </td>
		<td width="30%"><div align="right"><!--<input type="button" name="menu" value="Salir" onClick="form.action='buscar01.php';form.submit();" class="boton">&nbsp;&nbsp;&nbsp;&nbsp;--></div>
		</td>
	  </tr>
	  <tr></tr>
	</table>
	<br>
	<?php do{ ?>
	<div class="scroll">
	<table width="90%" border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td><span class="azul"><strong><?php echo ucwords($row_bEjemplares['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_bEjemplares['titulo']; ?></strong></span></td>
	  </tr>
	  <tr>
		<td>&nbsp;</td>
	  </tr>
	</table>
	
	<?php
			$id_ejemplar = $row_bEjemplares['id_ejemplar'];			
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar AND tyan_unidades.estado NOT LIKE 'de baja'";
			$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
			$row_bUnidades = mysql_fetch_assoc($bUnidades);
			$totalRows_bUnidades = mysql_num_rows($bUnidades);			
	?>
	
		
	<table width="90%"  border="0" cellspacing="0" cellpadding="0" bgcolor="">
		<tr valign="top" bgcolor="">
			<td width="17%" class="gris"><span class="gris">Autor/es:</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['autor']; ?></span></td>
		</tr>
		<?php if($row_bEjemplares['tomo']>0){ ?>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Tomo:</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['tomo']; ?></span></td>
		</tr>
		<?php } ?>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Editorial:</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['editorial']; ?></span></td>
		</tr>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">A&ntilde;o:</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['ano']; ?></span></td>
		</tr>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">P&aacute;ginas: </span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['paginas']; ?></span></td>
		</tr>
		<!--
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Ubicaci&oacute;n:</span></td>
			<td><span class="Estilo22"><?php //echo $row_bEjemplares['ubicacion']; ?></span></td>
		</tr>
		-->
		<?php if($row_bEjemplares['isbn']!=""){ ?>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Isbn</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['isbn']; ?></span></td>
		</tr>
		<?php } ?>
		<?php if($row_bEjemplares['direccion']!=""){ ?>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Direccion:</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['direccion']; ?></span></td>
		</tr>
		<?php } ?>
		<?php if($row_bEjemplares['coordinacion']!=""){ ?>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Coordinacion:</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['coordinacion']; ?></span></td>
		</tr>
		<?php } ?>
		<?php if($row_bEjemplares['ej_observaciones']!=""){ ?>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Observaciones:</span></td>
			<td><span class="Estilo22"><?php echo $row_bEjemplares['ej_observaciones']; ?></span></td>
		</tr>          
		<?php } ?>
		<tr valign="top" bgcolor="">
			<td class="gris"><span class="gris">Unidades:</span></td>
			<td><span class="Estilo22"><?php echo $totalRows_bUnidades; ?></span></td>
		</tr>
	</table>
	</div>		
		 	  
		  <div class="eg-bar"><span id="faq2-title" class="iconspan"><img src="imagenes/minus.gif" alt="Comprimir" class="iconspan"></span>Unidades</div>
		  <div id="faq2" class="icongroup1">
		  <div class="scrol5">
		  <table width="100%"  border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
		  	  <tr>
			  	<td colspan="4">&nbsp;</td>
			  </tr>
			  <tr>
			  	<td width="10%" class="Estilo22"><div align="center" class="Estilo26">Nº Inv.</div></td>				
				<td width="24%" class="Estilo25">Ubicaci&oacute;n</td>
				<td width="14%" class="Estilo25">Estado</td>
				<td width="52%" class="Estilo22">&nbsp;</td>
			  </tr>
			  <?php do { ?>	
			  <?php
			    $inventario=$row_bUnidades['inventario'];				
			  ?>
              <tr>
			  	<td><div align="center"><?php echo $row_bUnidades['inventario']; ?></div></td>
				<td><?php echo $row_bUnidades['ubicacion']; ?></td>
				<td>
					<?php if($row_bUnidades['estado']=="disponible"){ ?>Diponible<?php }?>
					<?php if($row_bUnidades['estado']=="prestado"){?>Prestado<?php 
						$inventario=$row_bUnidades['inventario'];
						mysql_select_db($database_juris_carga, $juris_carga);
						$query_bPrestamos = "SELECT * FROM tyan_prestamos WHERE tyan_prestamos.inventario LIKE '$inventario'";
						$bPrestamos = mysql_query($query_bPrestamos, $juris_carga) or die(mysql_error());
						$row_bPrestamos = mysql_fetch_assoc($bPrestamos);
						$totalRows_bPrestamos = mysql_num_rows($bPrestamos);
					    mysql_free_result($bPrestamos);
					} ?>
					<?php if($row_bUnidades['estado']=="de baja"){?>De Baja<?php 
						mysql_select_db($database_juris_carga, $juris_carga);
						$query_bBajas = "SELECT * FROM tyan_unidades WHERE tyan_unidades.inventario = $inventario";						
						$bBajas = mysql_query($query_bBajas, $juris_carga) or die(mysql_error());
						$row_bBajas = mysql_fetch_assoc($bBajas);
						$totalRows_bBajas = mysql_num_rows($bBajas);
						mysql_free_result($bBajas);
					} ?>
					
				</td>
				<td>
					<?php if($row_bUnidades['estado']=="disponible"){?><a href="prestar_datos.php?inventario=<?php echo $row_bUnidades['inventario']; ?>">Prestar</a> <?php } ?>
					<?php if($row_bUnidades['estado']=="prestado"){?><span class="grisclaro"><?php echo fechaOrdenada($row_bPrestamos['f_prestamo']); ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['nombre']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['cargo']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['telefono']; ?>&nbsp;-&nbsp;<?php echo $row_bPrestamos['domicilio']; ?></span><?php } ?>	
					<?php if($row_bUnidades['estado']=="de baja"){?>
					<span class="grisclaro"><?php echo strftime("%d/%m/%Y",strtotime($row_bBajas['un_febaja'])); ?>&nbsp;&nbsp;-&nbsp;&nbsp;Motivo:&nbsp;&nbsp;<?php echo ucwords($row_bBajas['motivo']); ?></span>
					
					<?php }	?>
					
				</td>
			  </tr>			  
			  <?php } while ($row_bUnidades = mysql_fetch_assoc($bUnidades)); ?>
			  <tr>
			  	<td colspan="3">&nbsp;</td>
			  </tr>
		 	</table>
			</div>
		</div>		 	
				
<div class="eg-bar"><span id="faq1-title" class="iconspan"><img src="imagenes/minus.gif" alt="Comprimir" class="iconspan"></span>Índice</div>
<div id="faq1" class="icongroup1">
<div class="scrol5">
	<!--Empieza el campo con scroll-->	
			
			<?php
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_bIndices = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar = $id_ejemplar AND tyan_indices.pagina NOT LIKE '0' ORDER BY tyan_indices.pagina";
			$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
			$row_bIndices = mysql_fetch_assoc($bIndices);
			$totalRows_bIndices = mysql_num_rows($bIndices);
			?>				
				<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				<?php do{ ?>
				  <tr>
					<td width="9%"><span class="gris">&nbsp;P&aacute;gina:</span></td>
					<td width="91%"><?php echo $row_bIndices['pagina']; ?></td>
				  </tr>
				  <tr>
					<td class="gris">&nbsp;T&iacute;tulo:</td>
					<td><?php echo $row_bIndices['in_titulo']; ?></td>
				  </tr>
				  <tr>
					<td class="gris">&nbsp;Tema:</td>
					<td><?php echo $row_bIndices['tema']; ?></td>
				  </tr>
				  <tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				<?php } while ($row_bIndices = mysql_fetch_assoc($bIndices)); ?> 
				</table>					
			
	<!--Termina el campo con scroll-->
	
	
	
</div>
</div>

          <?php } while ($row_bEjemplares = mysql_fetch_assoc($bEjemplares)); ?>
      
	<br>	
        <table border="0" width="75%" align="center">
          <tr>
            <td width="15%" align="center"><?php echo min($startRow_bEjemplares + $maxRows_bEjemplares, $totalRows_bEjemplares) ?> de <?php echo $totalRows_bEjemplares ?> </td>
            <td width="15%" align="center"><div align="center">
              <?php if ($pageNum_bEjemplares > 0) { // Show if not first page ?>
                  <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d&editorial=%s", $currentPage, 0, urlencode($sql), $num_pagina, $editorial); ?>">Primero</a>										
                  <?php } // Show if not first page ?>
            </div></td>
            <td width="15%" align="center"><div align="center">
              <?php if ($pageNum_bEjemplares > 0) { // Show if not first page ?>
                  <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d&editorial=%s", $currentPage, max(0, $pageNum_bEjemplares - 1), urlencode($sql),$num_pagina, $editorial); ?>">Anterior</a>								
                  <?php } // Show if not first page ?>
            </div></td>
            <td width="15%" align="center"><div align="center">
              <?php if ($pageNum_bEjemplares < $totalPages_bEjemplares) { // Show if not last page ?>
                  <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d&editorial=%s", $currentPage, min(urlencode($totalPages_bEjemplares), urlencode($pageNum_bEjemplares) + 1), urlencode($sql),$num_pagina, $editorial); ?>">Siguiente</a>
							  
                <?php } // Show if not last page ?>
            </div></td>
            <td width="23%" align="center"><div align="center">
              <?php if ($pageNum_bEjemplares < $totalPages_bEjemplares) { // Show if not last page ?>
                  <a href="<?php printf("%s?pageNum_bEjemplares=%d&sql=%s&contador=%d&editorial=%s", $currentPage, $totalPages_bEjemplares, urlencode($sql),$num_pagina,$editorial); ?>">&Uacute;ltimo</a>				
				  
                <?php } // Show if not last page ?>
            </div></td>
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
?>

<script type="text/javascript" language="javascript">
function mostrar(nombreCapa){
document.getElementById(nombreCapa).style.visibility="visible";
}
function ocultar(nombreCapa){
document.getElementById(nombreCapa).style.visibility="hidden";
} 
</script>
<script type="text/javascript">

var faq=new switchicon("icongroup1", "div") //Limit scanning of switch contents to just "div" elements
faq.setHeader("<img src='imagenes/minus.gif' class='iconspan'  />", "<img src='imagenes/plus.gif' class='iconspan' wei/>") //set icon HTML
faq.collapsePrevious(true) //Allow only 1 content open at any time
faq.setPersist(false) //No persistence enabled
faq.defaultExpanded(0) //Set 1st content to be expanded by default
faq.init()

</script>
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
