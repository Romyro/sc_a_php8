<?php session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php require_once('php_basicas.php'); ?>
<?php header("Content-Type: text/html; charset=iso-8859-1"); ?>
<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";
}
if($bd=="sc"){$sql = "UPDATE sc_fallos SET f_completo = '$texto', existefallo = 's' WHERE id = $id";}
if($bd=="cc"){$sql = "UPDATE cc_fallos SET f_completo = '$texto', existefallo = 's' WHERE id = $id";}

$texto = utfVer($texto);
mysql_select_db($database_juris_carga, $juris_carga);
//$sql = "UPDATE sc_fallos SET f_completo = '$texto', existefallo = 's' WHERE id = $id";
$result = mysql_query($sql, $juris_carga);
if (!mysql_error()){$mensaje = "1@Texto Grabado Exitosamente";}
else{
	$mensaje= "ERROR Al Grabar Texto - ".mysql_errno().": ".mysql_error();
	$mensaje = "0@".$mensaje;
}
echo $mensaje;
/*"SELECT * FROM sc_fallos WHERE sc_fallos.fecha = '$fecha' AND sc_fallos.expediente LIKE '$expediente'";
$bFallo = mysql_query($query_bFallo, $juris_carga) or die(mysql_error());
$row_bFallo = mysql_fetch_assoc($bFallo);
$totalRows_bFallo = mysql_num_rows($bFallo);
//echo "totalRows_bFallo: ".$totalRows_bFallo."\n";
if($totalRows_bFallo>0){
	$id=$row_bFallo['id'];
	$fallo=$row_bFallo['fallo'];
	$fecha=$row_bFallo['fecha'];
	$expediente=$row_bFallo['expediente'];
	$actor=$row_bFallo['actor'];
	$demandado=$row_bFallo['demandado'];
	$objeto=$row_bFallo['objeto'];
	$magistrados=$row_bFallo['magistrados'];
	$libro=$row_bFallo['libro'];
	$fojas=$row_bFallo['fojas'];	
	$existefallo=$row_bFallo['existefallo'];
	$f_completo=$row_bFallo['f_completo'];
}else{$id=0;}
echo $id."@".$fallo."@".$fecha."@".$expediente."@".$actor."@".$demandado."@".$objeto."@".$magistrados."@".$libro."@".$fojas."@".$existefallo."@".$f_completo;

mysql_free_result($bFallo);
*/
?>
