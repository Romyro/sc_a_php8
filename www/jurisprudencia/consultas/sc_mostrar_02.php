<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?php
require_once('../Connections/juris_carga.php'); 
require_once('fun_cc_convertir_php.php');
?>
<?php
$currentPage = $_SERVER["PHP_SELF"];
?>
<?php 
if (!$sql_final)
{
  require_once('fun_php.php');
//  echo $sql_final;
//  exit;
}
else 
{
  $sql_final = str_replace("\\","",$sql_final);
//  $sql_final = str_replace("\'","'",$sql_final);
  //echo "Siguiente: " .$sql_final;
}
//echo $sql_final."<br>";
?>
<?php
$maxRows_consulta = 10;
$pageNum_consulta = 0;
if (isset($_GET['pageNum_consulta'])) {
  $pageNum_consulta = $_GET['pageNum_consulta'];
}
$startRow_consulta = $pageNum_consulta * $maxRows_consulta;

mysql_select_db($database_juris_carga, $juris_carga);
$query_consulta = "SELECT * FROM sc_fallos LEFT JOIN sc_sumarios on sc_fallos.fallo = sc_sumarios.fallo LEFT JOIN sc_referencias ON sc_sumarios.sumario = sc_referencias.sumario WHERE $sql_final";
$query_limit_consulta = sprintf("%s LIMIT %d, %d", $query_consulta, $startRow_consulta, $maxRows_consulta);
$consulta = mysql_query($query_limit_consulta, $juris_carga) or die(mysql_error());
$row_consulta = mysql_fetch_assoc($consulta);

if (isset($_GET['totalRows_consulta'])) {
  $totalRows_consulta = $_GET['totalRows_consulta'];
} else {
  $all_consulta = mysql_query($query_consulta);
  $totalRows_consulta = mysql_num_rows($all_consulta);
}
$totalPages_consulta = ceil($totalRows_consulta/$maxRows_consulta)-1;

$queryString_consulta = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_consulta") == false && 
        stristr($param, "totalRows_consulta") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_consulta = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_consulta = sprintf("&totalRows_consulta=%d%s", $totalRows_consulta, $queryString_consulta);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<form name="form1" method="post" action="">
  <table width="100%"  border="1">
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp; Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?><table border="0" width="50%" align="center">
          <tr>
            <td width="23%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, 0, $queryString_consulta); ?>">Primero</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="31%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, max(0, $pageNum_consulta - 1), $queryString_consulta); ?>">Anterior</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, min($totalPages_consulta, $pageNum_consulta + 1), $queryString_consulta); ?>">Siguiente</a>
              <?php } // Show if not last page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, $totalPages_consulta, $queryString_consulta); ?>">&Uacute;ltimo</a>
              <?php } // Show if not last page ?>
            </td>
          </tr>
        </table></td>
    </tr>
    <tr>
      <?php do { ?>
      <td>&nbsp;Materia: &nbsp;<?php echo $row_consulta['materia']; ?> &nbsp;Tipo de Resolución:&nbsp;        <?php convertir_tipo($row_consulta['tipo']); ?>        <br>
&nbsp;Voces: &nbsp; <?php echo $row_consulta['thesauro']; ?><br>
&nbsp;Texto: &nbsp;<br>
&nbsp; <?php echo $row_consulta['texto']; ?><br>
&nbsp;Fecha:&nbsp;<?php convertir_fecha($row_consulta['fecha']); ?><br>
&nbsp;Tribunal: &nbsp; SUPREMA CORTE DE JUSTICIA &nbsp;<br>
&nbsp;Expediente: &nbsp;<?php echo $row_consulta['expediente']; ?>&nbsp;<?php echo $row_consulta['actor']; ?>&nbsp;<?php echo $row_consulta['demandado']; ?>&nbsp;<?php echo $row_consulta['objeto']; ?>&nbsp;<br>
&nbsp;<?php echo $row_consulta['magistrados']; ?>&nbsp;<?php echo $row_consulta['disidentes']; ?><br>
&nbsp;UBICACIÓN:&nbsp;L<?php echo $row_consulta['libro']; ?> - Fs.<?php echo $row_consulta['fojas']; ?>&nbsp;&nbsp;&nbsp;&nbsp;<?php
    		$existe = $row_consulta['existefallo'];
			//echo $existe;
			//exit;
			if ($existe == 's')
			{
			  //echo $existe;
			  $Id = $row_consulta['id'];
			  //echo $Texto;
			  //exit;
	?>
	<a href="sc_fallo.php?Id=<?php echo $Id ?>" title="Fallo Completo" target="_blank">Fallo Completo</a>
	<?php
	}//end if
	?>	<br>
	
			
			
	  </td>
      <?php } while ($row_consulta = mysql_fetch_assoc($consulta)); ?>
    </tr>
    <tr>
      <td>&nbsp; Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?><table border="0" width="50%" align="center">
          <tr>
            <td width="23%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, 0, $queryString_consulta); ?>">Primero</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="31%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, max(0, $pageNum_consulta - 1), $queryString_consulta); ?>">Anterior</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, min($totalPages_consulta, $pageNum_consulta + 1), $queryString_consulta); ?>">Siguiente</a>
              <?php } // Show if not last page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d%s", $currentPage, $totalPages_consulta, $queryString_consulta); ?>">&Uacute;ltimo</a>
              <?php } // Show if not last page ?>
            </td>
          </tr>
        </table></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
mysql_free_result($consulta);
?>
