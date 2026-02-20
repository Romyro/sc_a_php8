<?php
//FALLOS
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
?>
<?php 
if($funcion=="grabaTexto"){
//	bd; instancia; sala; circunscripcion; fecha;
//	expediente; actor; demandado; objeto;
//	magistrados; tipo; libro; fojas;
	$ba=esBase($bd);
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$alta = date('YmdHis');
	//Conocer el último fallo grabado
		$query = "SELECT fallo FROM ".$ba."_fallos ";
		$query.= "WHERE id = (SELECT MAX(id) FROM ".$ba."_fallos)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$fallo = $result->fields['fallo'];	
		settype($fallo, "int");
	//echo $fallo; exit;
	
?>
