<?php 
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
  echo $sql_final;
  exit;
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
echo "<br>".$query_consulta."<br>";
$query_limit_consulta = sprintf("%s LIMIT %d, %d", $query_consulta, $startRow_consulta, $maxRows_consulta);
//echo "<br>".$query_limit_consulta."<br>";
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

  echo "<br><br> query: ".$QUERY_STRING."<br><br>";
  echo "<br><br> sql_final: ".$sql_final."<br><br>";	

  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_consulta") == false && 
        stristr($param, "totalRows_consulta") == false) &&
		stristr($param, "sql_final") == false) {  // analizar 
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
<SCRIPT language=javascript src="fun_js.js">
//estoy incluyendo el fichero "fun_js.js"
</SCRIPT>
<body>
<form name="form" method="post" action="sc_datos.php">
  <table width="100%"  border="1">
    <tr>
      <td colspan="3">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="3">&nbsp; Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?><table border="0" width="50%" align="center">
          <tr>
            <td width="23%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, 0, urlencode($sql_final)); ?>">Primero</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="31%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, max(0, $pageNum_consulta - 1), urlencode($sql_final)); ?>">Anterior</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php 
				printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, min(urlencode($totalPages_consulta), urlencode($pageNum_consulta) + 1), urlencode($sql_final));?>">Siguiente</a>
              <?php } // Show if not last page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, $totalPages_consulta, urlencode($sql_final)); ?>">&Uacute;ltimo</a>
              <?php } // Show if not last page ?>
            </td>
          </tr>
        </table></td>
    </tr>
    <?php do { ?>
    <tr>
      <td width="20%">&nbsp;Materia:</td>
      <td width="41%"><?php echo $row_consulta['materia']; ?>
        <input name="textfield" type="text" value="<?php echo $row_consulta['sumario']; ?>"></td>
      <td width="39%">&nbsp;Tipo de Resoluci&oacute;n:&nbsp;&nbsp;        <?php convertir_tipo($row_consulta['tipo']); ?></td>
    </tr>
    <tr>
      <td>&nbsp;Voces:</td>
      <td colspan="2"><?php echo $row_consulta['thesauro']; ?>&nbsp;-&nbsp;<?php echo $row_consulta['voces']; ?></td>
    </tr>
    <tr>
      <td colspan="3">&nbsp;Texto:</td>
    </tr>
    <tr>
      <td colspan="3"><?php echo $row_consulta['texto']; ?></td>
    </tr>
    <tr>
      <td colspan="3">&nbsp;Referencias Normativas: </td>
    </tr>
    <tr>
      <td colspan="3"><?php echo $row_consulta['norma']; ?>&nbsp;<?php echo $row_consulta['numero']; ?>&nbsp;<?php echo $row_consulta['articulo']; ?>&nbsp; <?php echo $row_consulta['ano']; ?> </td>
    </tr>
    <tr>
      <td>&nbsp;Fecha:</td>
      <td colspan="2"><?php convertir_fecha($row_consulta['fecha']); ?></td>
    </tr>
    <tr>
      <td>&nbsp;Tribunal:</td>
      <td colspan="2">&nbsp;SUPREMA CORTE DE JUSTICIA</td>
    </tr>
    <tr>
      <td>&nbsp;Expediente:</td>
      <td colspan="2"><?php echo $row_consulta['expediente']; ?>&nbsp;<?php echo $row_consulta['actor']; ?>&nbsp;<?php echo $row_consulta['demandado']; ?>&nbsp;<?php echo $row_consulta['objeto']; ?></td>
    </tr>
    <tr>
      <td>&nbsp;Magistrados:</td>
      <td colspan="2"><?php echo $row_consulta['magistrados']; ?>&nbsp;<?php echo $row_consulta['disidentes']; ?></td>
    </tr>
    <tr>
      <td>&nbsp;Ubicaci&oacute;n:</td>
      <td colspan="2">&nbsp; L<?php echo $row_consulta['libro']; ?> - Fs.<?php echo $row_consulta['fojas']; ?>
          <?php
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
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="sc_fallo.php?Id=<?php echo $Id ?>" title="Fallo Completo" target="_blank">Fallo Completo</a>
          <?php
	}//end if
	?>
      </td>
    </tr>
    <tr>
      <td colspan="3"><hr size="2" color="#000000"></td>
    </tr>
    <?php } while ($row_consulta = mysql_fetch_assoc($consulta)); ?>
    <tr>
      <td colspan="3">&nbsp; Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?><table border="0" width="50%" align="center">
          <tr>
            <td width="23%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
               <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, 0, urlencode($sql_final)); ?>">Primero</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="31%" align="center"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, max(0, $pageNum_consulta - 1), urlencode($sql_final)); ?>">Anterior</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php 
				printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, min(urlencode($totalPages_consulta), urlencode($pageNum_consulta) + 1), urlencode($sql_final));?>">Siguiente</a>
              <?php } // Show if not last page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s", $currentPage, $totalPages_consulta, urlencode($sql_final)); ?>">&Uacute;ltimo</a>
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
