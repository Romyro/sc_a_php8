<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?PHP session_start(); ?>
<?php require_once('../Connections/juris_carga.php'); ?>
<?php
$t_libre = $libre;
//echo "<br>libre: ".$GLOBALS['libre']."<br>";
/*
$t_tesauro = $_GET['tesauro'];
$t_h_mat_elegida = $_GET['h_mat_elegida'];
$t_h_mat_elegida_02 = $_GET['h_mat_elegida_02'];
$t_numero = $_GET['numero'];

$t_caratula = $HTTP_POST_VARS['caratula'];
$t_preopinante = $HTTP_POST_VARS['preopinante'];
$t_pagina = $HTTP_POST_VARS['pagina'];
$t_h_CotaTemporal = $HTTP_POST_VARS['h_CotaTemporal'];
$t_fecha01 = $HTTP_POST_VARS['fecha01'];
$t_fecha02 = $HTTP_POST_VARS['fecha02'];
$t_libro = $HTTP_POST_VARS['libro'];
$t_libronumero = $HTTP_POST_VARS['libronumero'];
$t_fojas = $HTTP_POST_VARS['fojas'];
$t_normas = $HTTP_POST_VARS['normas'];
$t_ley_numero = $HTTP_POST_VARS['ley_numero'];
$t_articulo = $HTTP_POST_VARS['articulo'];
*/
?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_fallocompleto = "SELECT cc_fallos.f_completo FROM cc_fallos WHERE cc_fallos.id LIKE '$Id'";
$fallocompleto = mysql_query($query_fallocompleto, $juris_carga) or die(mysql_error());
$row_fallocompleto = mysql_fetch_assoc($fallocompleto);
$totalRows_fallocompleto = mysql_num_rows($fallocompleto);

//echo $Id;
//exit;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>FALLO COMPLETO</title>
</head>

<body>
<form name="form1" method="post" action="">

  <input type="hidden" name="pagina" value="<?php echo $t_pagina; ?>">
  <input type="hidden" name="libre"  value="<?php echo $t_libre; ?>">
  <input type="hidden" name="h_tesauro" value="<?php echo $t_tesauro; ?>">
  <input type="hidden" name="h_mat_elegida" value="<?php echo $t_h_mat_elegida; ?>">  
  <input type="hidden" name="h_mat_elegida_02" value="<?php echo $t_h_mat_elegida_02;?>">
  <input type="hidden" name="numero" value="<?php echo $t_numero; ?>">
  <input type="hidden" name="caratula" value="<?php echo $t_caratula; ?>">
  <input type="hidden" name="preopinante" value="<?php echo $t_preopinante; ?>">
  <input type="hidden" name="h_CotaTemporal" value="<?php echo $t_h_CotaTemporal; ?>">
  <input type="hidden" name="fecha01" value="<?php echo $t_fecha01; ?>">
  <input type="hidden" name="fecha02" value="<?php echo $t_fecha02; ?>">
  <input type="hidden" name="libro" value="<?php echo $t_libro; ?>">
  <input type="hidden" name="libronumero" value="<?php echo $t_libronumero; ?>">
  <input type="hidden" name="fojas" value="<?php echo $t_fojas; ?>">
  <input type="hidden" name="normas" value="<?php echo $t_normas; ?>">
  <input type="hidden" name="ley_numero" value="<?php echo $t_ley_numero; ?>">
  <input type="hidden" name="articulo" value="<?php echo $t_articulo; ?>">
  
  <?php echo $row_fallocompleto['f_completo']; ?>
  </form>
</body>
</html>
<?php
mysql_free_result($fallocompleto);
?>
