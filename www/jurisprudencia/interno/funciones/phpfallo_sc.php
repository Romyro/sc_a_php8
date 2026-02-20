<?php session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bFallo = "SELECT * FROM sc_fallos WHERE sc_fallos.fecha = '$fecha' AND sc_fallos.expediente LIKE '$expediente'";
$bFallo = mysql_query($query_bFallo, $juris_carga) or die(mysql_error());
$row_bFallo = mysql_fetch_assoc($bFallo);
$totalRows_bFallo = mysql_num_rows($bFallo);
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
//echo $fecha;
mysql_select_db($database_juris_carga, $juris_carga);
$query_bFallo = "SELECT * FROM sc_fallos WHERE sc_fallos.fecha = '$fecha' AND sc_fallos.expediente LIKE '$expediente'";
$bFallo = mysql_query($query_bFallo, $juris_carga) or die(mysql_error());
$row_bFallo = mysql_fetch_assoc($bFallo);
$totalRows_bFallo = mysql_num_rows($bFallo);
//echo "totalRows_bFallo: ".$totalRows_bFallo."\n";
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
