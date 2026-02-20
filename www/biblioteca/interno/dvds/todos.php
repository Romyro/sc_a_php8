<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
$currentPage = $_SERVER["PHP_SELF"];

/*mysql_select_db($database_juris_carga, $juris_carga);
$query_prueba = "SELECT * FROM dvds_unidades";
$prueba = mysql_query($query_prueba, $juris_carga) or die(mysql_error());
$row_prueba = mysql_fetch_assoc($prueba);
$totalRows_prueba = mysql_num_rows($prueba);
*/
$maxRows_sql_dvds = 10;
$pageNum_sql_dvds = 0;
if (isset($_GET['pageNum_sql_dvds'])) {
  $pageNum_sql_dvds = $_GET['pageNum_sql_dvds'];
}
$startRow_sql_dvds = $pageNum_sql_dvds * $maxRows_sql_dvds;

mysql_select_db($database_juris_carga, $juris_carga);
$query_sql_dvds = "SELECT * FROM dvds";
$query_limit_sql_dvds = sprintf("%s LIMIT %d, %d", $query_sql_dvds, $startRow_sql_dvds, $maxRows_sql_dvds);
$sql_dvds = mysql_query($query_limit_sql_dvds, $juris_carga) or die(mysql_error());
$row_sql_dvds = mysql_fetch_assoc($sql_dvds);

if (isset($_GET['totalRows_sql_dvds'])) {
  $totalRows_sql_dvds = $_GET['totalRows_sql_dvds'];
} else {
  $all_sql_dvds = mysql_query($query_sql_dvds);
  $totalRows_sql_dvds = mysql_num_rows($all_sql_dvds);
}
$totalPages_sql_dvds = ceil($totalRows_sql_dvds/$maxRows_sql_dvds)-1;

$queryString_sql_dvds = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_sql_dvds") == false && 
        stristr($param, "totalRows_sql_dvds") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_sql_dvds = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_sql_dvds = sprintf("&totalRows_sql_dvds=%d%s", $totalRows_sql_dvds, $queryString_sql_dvds);

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>VIDEOS - TODOS</title>
<style type="text/css">
@import "css/estilos.css";

#encabezado{
	margin:5px;
	border-style:none;
}

table#encabezado tbody tr td{
	padding:5px;
	border-style:none;
}
table{
	text-align:left;
	border:1px solid #000000;
	margin:5px;
}

table tbody tr th{
	padding:5px;
	background-color:#ECE9D8;
	border-bottom:1px solid #cccccc;
}

table tbody tr td{
	padding:5px;
	border-bottom-color:#CCCCCC;
	border-bottom-style:solid;
	border-bottom-width:1px;
}


</style>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
		<br>
		<table border="0" width="75%" align="center" id="encabezado">
		  <tr>
			<td width="32%" align="center">Videos: <?php echo ($startRow_sql_dvds + 1) ?> a <?php echo min($startRow_sql_dvds + $maxRows_sql_dvds, $totalRows_sql_dvds) ?> de <?php echo $totalRows_sql_dvds ?></td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds > 0) { // Show if not first page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, 0, $queryString_sql_dvds); ?>">Primero</a>
				<?php } // Show if not first page ?>
			</td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds > 0) { // Show if not first page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, max(0, $pageNum_sql_dvds - 1), $queryString_sql_dvds); ?>">Anterior</a>
				<?php } // Show if not first page ?>
			</td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds < $totalPages_sql_dvds) { // Show if not last page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, min($totalPages_sql_dvds, $pageNum_sql_dvds + 1), $queryString_sql_dvds); ?>">Siguiente</a>
				<?php } // Show if not last page ?>
			</td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds < $totalPages_sql_dvds) { // Show if not last page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, $totalPages_sql_dvds, $queryString_sql_dvds); ?>">&Uacute;ltimo</a>
				<?php } // Show if not last page ?>
			</td>
		  </tr>
		</table>
		
		<table width="95%"  border="0">
		  <tr>
			<th scope="col">Id</th>
			<th scope="col">T&iacute;tulo</th>
			<th scope="col">Autor/es</th>
			<th scope="col">Copias</th>
			<th scope="col">Ubicaci&oacute;n</th>
			<th scope="col">Formato</th>
		  </tr>
		  <?php do { ?>
		  <tr>
			<td scope="row"><?php echo $row_sql_dvds['id_dvd']; ?></th>
			<td><?php echo $row_sql_dvds['titulo']; ?></td>
			<td><?php echo $row_sql_dvds['autor']; ?></td>
			<td><?php echo $row_sql_dvds['copias']; ?></td>
			<td><?php echo $row_sql_dvds['ubicacion']; ?></td>
			<td><?php echo $row_sql_dvds['formato']; ?></td>
		  </tr>
		  <?php } while ($row_sql_dvds = mysql_fetch_assoc($sql_dvds)); ?>
		</table>
		
		<table border="0" width="75%" align="center" id="encabezado">
		  <tr>
			<td width="32%" align="center">Videos: <?php echo ($startRow_sql_dvds + 1) ?> a <?php echo min($startRow_sql_dvds + $maxRows_sql_dvds, $totalRows_sql_dvds) ?> de <?php echo $totalRows_sql_dvds ?></td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds > 0) { // Show if not first page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, 0, $queryString_sql_dvds); ?>">Primero</a>
				<?php } // Show if not first page ?>
			</td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds > 0) { // Show if not first page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, max(0, $pageNum_sql_dvds - 1), $queryString_sql_dvds); ?>">Anterior</a>
				<?php } // Show if not first page ?>
			</td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds < $totalPages_sql_dvds) { // Show if not last page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, min($totalPages_sql_dvds, $pageNum_sql_dvds + 1), $queryString_sql_dvds); ?>">Siguiente</a>
				<?php } // Show if not last page ?>
			</td>
			<td width="18%" align="center"><?php if ($pageNum_sql_dvds < $totalPages_sql_dvds) { // Show if not last page ?>
				<a href="<?php printf("%s?pageNum_sql_dvds=%d%s", $currentPage, $totalPages_sql_dvds, $queryString_sql_dvds); ?>">&Uacute;ltimo</a>
				<?php } // Show if not last page ?>
			</td>
		  </tr>
		</table>
	</div>
</div>



</body>
</html>
<?php
mysql_free_result($sql_dvds);
?>
