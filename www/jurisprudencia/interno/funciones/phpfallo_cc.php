<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bTribunal = "SELECT * FROM tribunales WHERE tribunales.id_tribunal = $tribunal";
$bTribunal = mysql_query($query_bTribunal, $juris_carga) or die(mysql_error());
$row_bTribunal = mysql_fetch_assoc($bTribunal);
$totalRows_bTribunal = mysql_num_rows($bTribunal);
*/
?>
<?php require_once('php_basicas.php'); ?>
<?php header("Content-Type: text/html; charset=iso-8859-1"); ?>
<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";
}
$fecha = convertirFecha($fecha);

mysql_select_db($database_juris_carga, $juris_carga);
$query_bTribunal = "SELECT * FROM tribunales WHERE tribunales.id_tribunal = $tribunal";
$bTribunal = mysql_query($query_bTribunal, $juris_carga) or die(mysql_error());
$row_bTribunal = mysql_fetch_assoc($bTribunal);
$totalRows_bTribunal = mysql_num_rows($bTribunal);
$breve = $row_bTribunal['breve'];
$circunscripcion = $row_bTribunal['circunscripcion'];
mysql_free_result($bTribunal);

mysql_select_db($database_juris_carga, $juris_carga);
$query_bFallo = "SELECT * FROM cc_fallos WHERE cc_fallos.expediente LIKE '".$expediente."' AND cc_fallos.fecha = '".$fecha."' AND cc_fallos.instancia LIKE '".$breve."' AND cc_fallos.circunscripcion LIKE '".$circunscripcion."'";
$bFallo = mysql_query($query_bFallo, $juris_carga) or die(mysql_error());
$row_bFallo = mysql_fetch_assoc($bFallo);
$totalRows_bFallo = mysql_num_rows($bFallo);

if($totalRows_bFallo>0){
	$id=$row_bFallo['id'];
	$fallo=$row_bFallo['fallo'];
	$fecha=$row_bFallo['fecha'];
	$expediente=$row_bFallo['expediente'];
	$actor=normalHtml($row_bFallo['actor']);
	$demandado=normalHtml($row_bFallo['demandado']);
	$objeto=normalHtml($row_bFallo['objeto']);
	$magistrados=normalHtml($row_bFallo['magistrados']);
	$libro=$row_bFallo['libro'];
	$fojas=$row_bFallo['fojas'];	
	$existefallo=$row_bFallo['existefallo'];
	$f_completo=normalHtml($row_bFallo['f_completo']);
	$instancia = $row_bFallo['instancia'];
}else{$id=0;}

echo $id."@".$fallo."@".$fecha."@".$expediente."@".$actor."@".$demandado."@".$objeto."@".$magistrados."@".$libro."@".$fojas."@".$existefallo."@".$f_completo."@".$instancia;

mysql_free_result($bFallo);

?>
