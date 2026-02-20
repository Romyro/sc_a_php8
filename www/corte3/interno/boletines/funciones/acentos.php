<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}
?>
<?php

if($funcion=="graba"){
	
	$alta = date('YmdHis');
	$texto = utf8_decode($texto);
	$query = "INSERT INTO bol_diarios (dia_alta, dia_texto) ";
	$query.= "VALUES ('$alta', '$texto')";
	//echo "\n".$query."\n"; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	if($result){echo 1;}
	else{echo 0;}	

}

?>