<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?php require_once('../Connections/juris_carga.php'); ?>
<?php
//echo "<BR>Id: ".$Id."<br>";
//echo "<br>inst: ".$inst."<br>";
//exit;
mysql_select_db($database_juris_carga, $juris_carga);
$query_fallocompleto = "SELECT sc_fallos.f_completo FROM sc_fallos WHERE sc_fallos.id LIKE '$Id' AND sc_fallos.instancia LIKE '$inst' UNION SELECT cc_fallos.f_completo FROM cc_fallos WHERE cc_fallos.id LIKE '$Id' AND cc_fallos.instancia LIKE '$inst'";

//echo "<br>query_fallocompleto: ".$query_fallocompleto."<br>";

$fallocompleto = mysql_query($query_fallocompleto, $juris_carga) or die(mysql_error());
$row_fallocompleto = mysql_fetch_assoc($fallocompleto);
$totalRows_fallocompleto = mysql_num_rows($fallocompleto);

/*
"SELECT cc_fallos.id, cc_fallos.fallo, cc_fallos.fecha, cc_fallos.expediente, cc_fallos.actor, cc_fallos.demandado, cc_fallos.objeto, cc_fallos.magistrados, cc_fallos.disidentes, cc_fallos.instancia, cc_fallos.circunscripcion, cc_fallos.tipo, cc_fallos.libro, cc_fallos.fojas, cc_fallos.f_completo, cc_fallos.existefallo, cc_sumarios.sumario, cc_sumarios.materia, cc_sumarios.thesauro, cc_sumarios.voces, cc_sumarios.texto, cc_sumarios.fallo FROM cc_fallos, cc_sumarios WHERE cc_fallos.fallo = cc_sumarios.fallo and $sql_camaras UNION SELECT sc_fallos.id, sc_fallos.fallo, sc_fallos.fecha, sc_fallos.expediente, sc_fallos.actor, sc_fallos.demandado, sc_fallos.objeto, sc_fallos.magistrados, sc_fallos.disidentes, sc_fallos.instancia, sc_fallos.circunscripcion, sc_fallos.tipo, sc_fallos.libro, sc_fallos.fojas, sc_fallos.f_completo, sc_fallos.existefallo, sc_sumarios.sumario, sc_sumarios.materia, sc_sumarios.thesauro, sc_sumarios.voces, sc_sumarios.texto, sc_sumarios.fallo FROM sc_fallos, sc_sumarios WHERE sc_fallos.fallo = sc_sumarios.fallo and $sql_corte";

mysql_select_db($database_juris_carga, $juris_carga);
$query_fallocompleto = "SELECT sc_fallos.f_completo FROM sc_fallos WHERE sc_fallos.id LIKE '$Id'";
$fallocompleto = mysql_query($query_fallocompleto, $juris_carga) or die(mysql_error());
$row_fallocompleto = mysql_fetch_assoc($fallocompleto);
$totalRows_fallocompleto = mysql_num_rows($fallocompleto);

*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>FALLO COMPLETO</title>
</head>

<body>
<form name="form1" method="post" action="">
  <?php echo $row_fallocompleto['f_completo']; ?></form>
</body>
</html>
<?php
mysql_free_result($fallocompleto);
?>
