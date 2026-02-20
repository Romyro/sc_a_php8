<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?php include('novisible.php'); ?>
<?php 
require_once('../Connections/juris_carga.php'); 
require_once('fun_cc_convertir_php.php');

?>
<?php
$currentPage = $_SERVER["PHP_SELF"];
?>
<?php 
//echo $sql_final;

if (!$sql_final)
{
  require_once('fun_cc_php.php');
}
else
{
  $sql_final = str_replace("\\","",$sql_final);
}  
?>
<?php
$maxRows_consulta_cc = 10;
$pageNum_consulta_cc = 0;
if (isset($_GET['pageNum_consulta_cc'])) {
  $pageNum_consulta_cc = $_GET['pageNum_consulta_cc'];
}

$startRow_consulta_cc = $pageNum_consulta_cc * $maxRows_consulta_cc;

mysql_select_db($database_juris_carga, $juris_carga);
$query_consulta_cc = "SELECT * FROM cc_fallos, cc_sumarios WHERE $sql_final";
$query_limit_consulta_cc = sprintf("%s LIMIT %d, %d", $query_consulta_cc, $startRow_consulta_cc, $maxRows_consulta_cc);
$consulta_cc = mysql_query($query_limit_consulta_cc, $juris_carga) or die(mysql_error());
$row_consulta_cc = mysql_fetch_assoc($consulta_cc);

//
//echo "<br> limit: ".$query_limit_consulta_cc."<br>";
//echo $consulta_cc."<br>";
//echo $row_consulta_cc."<br>";
//

if (isset($_GET['totalRows_consulta_cc'])) {
  $totalRows_consulta_cc = $_GET['totalRows_consulta_cc'];
} else {
//  echo $query_consulta_cc."<br><br>";
  $all_consulta_cc = mysql_query($query_consulta_cc);
  $totalRows_consulta_cc = mysql_num_rows($all_consulta_cc);
}
$totalPages_consulta_cc = ceil($totalRows_consulta_cc/$maxRows_consulta_cc)-1;

$queryString_consulta_cc = "";
if (!empty($_SERVER['QUERY_STRING'])) {
//  echo $QUERY_STRING."<br><br>";
  $params = explode("&", $_SERVER['QUERY_STRING']);
//  echo $params."<br>";
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_consulta_cc") == false && 
        stristr($param, "totalRows_consulta_cc") == false) {
        array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_consulta_cc = "&" . htmlentities(implode("&", $newParams));
  }
}

$queryString_consulta_cc = sprintf("&totalRows_consulta_cc=%d%s", $totalRows_consulta_cc, $queryString_consulta_cc);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">
<!--
body{
    color:#9A6A10;
	background-color: #C1CBD2;
}

p{
	color:#657A8A
}
-->
</style>
</head>
<SCRIPT language=javascript src="fun_js.js">
//estoy incluyendo el fichero "fun_js.js"
</SCRIPT>
<body onLoad="resultado_consulta(this.window)">
<form name="form" method="post" action="cl_datos.php">
<input name="h_resultado_sql" type="hidden" value="<?php echo $totalRows_consulta_cc ?>"> 
<!--
<div id="Layer1" style="position:absolute; left:15px; top:13px; width:735px; height:255px; z-index:1">
-->
<table width="100%"  border="1">
    <tr>
      <td colspan="3">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="3">Registros <?php echo ($startRow_consulta_cc + 1) ?> a <?php echo min($startRow_consulta_cc + $maxRows_consulta_cc, $totalRows_consulta_cc) ?> de <?php echo $totalRows_consulta_cc ?> 
        <table border="0" width="50%" align="center">
          <tr>
            <td width="23%" align="center"><?php if ($pageNum_consulta_cc > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, 0, $sql_final); ?>">Primero</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="31%" align="center"><?php if ($pageNum_consulta_cc > 0) { // Show if not first page ?>
              <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, max(0, $pageNum_consulta_cc - 1), $sql_final); ?>">Anterior</a>
              <?php } // Show if not first page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta_cc < $totalPages_consulta_cc) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, min($totalPages_consulta_cc, $pageNum_consulta_cc + 1), $sql_final); ?>">Siguiente</a>
              <?php } // Show if not last page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta_cc < $totalPages_consulta_cc) { // Show if not last page ?>
              <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, $totalPages_consulta_cc, $sql_final); ?>">&Uacute;ltimo</a>
              <?php } // Show if not last page ?>
            </td>
          </tr>
        </table>
        </p>
</td>
    </tr>
    <tr bgcolor="#657A8A">
      <td height="25" colspan="3"><input name="h_sql_final" type="hidden" value="<?php echo $sql_final;?>"></td>
    </tr>
    <?php do { ?>
    <tr>
      <td><p>Materia:</p></td>
      <td width="39%"><?php echo $row_consulta_cc['materia']; ?></td>
      <td width="42%">Tipo de Resoluci&oacute;n: <?php convertir_tipo($row_consulta_cc['tipo']);?>
	  </td>
    </tr>
    <tr>
      <td><p>Voces:</p></td>
      <td colspan="2"><?php echo $row_consulta_cc['thesauro']; ?> <?php echo $row_consulta_cc['voces']; ?> </td>
    </tr>
    <tr>
      <td width="19%"><p>Texto:</p></td>
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="3" style="text-align:justify; font-weight:bold"><?php echo $row_consulta_cc['texto']; ?></td>
    </tr>
    <tr>
      <td><p>Fecha:</p></td>
      <td colspan="2"><?php convertir_fecha($row_consulta_cc['fecha']); ?></td>
    </tr>
    <tr>
      <td><p>Tribunal:</p></td>
      <td colspan="2"><?php  convertir_instancia($row_consulta_cc['instancia']); ?> - <?php convertir_circ($row_consulta_cc['circunscripcion']);?></td>
    </tr>
    <tr>
      <td><p>Expediente:</p></td>
      <td colspan="2"><?php echo $row_consulta_cc['expediente']; ?> - <?php echo $row_consulta_cc['actor']; ?> <?php echo $row_consulta_cc['demandado']; ?> <?php echo $row_consulta_cc['objeto']; ?></td>
    </tr>
    <tr>
      <td><p>Magistrados:</p></td>
      <td colspan="2"><?php echo $row_consulta_cc['magistrados']; ?> <?php echo $row_consulta_cc['disidentes']; ?> </td>
    </tr>
    <tr>
      <td><p>Ubicaci&oacute;n:</p></td>
      <td>L<?php echo $row_consulta_cc['libro']; ?> - Fs.<?php echo $row_consulta_cc['fojas']; ?></td>
      <td></td>
    </tr>
    <tr bgcolor="#657A8A">
      <td colspan="3">&nbsp;</td>
    </tr>
    <?php } while ($row_consulta_cc = mysql_fetch_assoc($consulta_cc)); ?>
    <tr>
      <td colspan="3">&nbsp; Registros <?php echo ($startRow_consulta_cc + 1) ?> a <?php echo min($startRow_consulta_cc + $maxRows_consulta_cc, $totalRows_consulta_cc) ?> de <?php echo $totalRows_consulta_cc ?>
        <table border="0" width="50%" align="center">
          <tr>
            <td width="23%" align="center"><?php if ($pageNum_consulta_cc > 0) { // Show if not first page ?>
                <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, 0, $sql_final); ?>">Primero</a>
                <?php } // Show if not first page ?>
            </td>
            <td width="31%" align="center"><?php if ($pageNum_consulta_cc > 0) { // Show if not first page ?>
                <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, max(0, $pageNum_consulta_cc - 1), $sql_final); ?>">Anterior</a>
                <?php } // Show if not first page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta_cc < $totalPages_consulta_cc) { // Show if not last page ?>
                <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, min($totalPages_consulta_cc, $pageNum_consulta_cc + 1), $sql_final); ?>">Siguiente</a>
                <?php } // Show if not last page ?>
            </td>
            <td width="23%" align="center"><?php if ($pageNum_consulta_cc < $totalPages_consulta_cc) { // Show if not last page ?>
                <a href="<?php printf("%s?pageNum_consulta_cc=%d&sql_final=%s", $currentPage, $totalPages_consulta_cc, $sql_final); ?>">&Uacute;ltimo</a>
                <?php } // Show if not last page ?>
            </td>
          </tr>
        </table></td>
    </tr>
  </table>
<!--  
</div>
-->
</form>
</body>
</html>
<?php
mysql_free_result($consulta_cc);
?>
