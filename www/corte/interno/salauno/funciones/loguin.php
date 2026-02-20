<?php error_reporting(E_ALL);
include("../../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";
	
}//exit;
?>
<?php

if($funcion=="verifica"){
	$can=0; $r=""; //respuesta
	$sql = "SELECT * FROM cam_usuarios WHERE usuario LIKE '".$usuario."' ";
	$sql.= "AND clave LIKE '".$clave."' "; // echo $query; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	$r.= $can."@@";
	if($can>0){	
		$apenom = $res->fields['apenom']; $r.= $apenom."@@";
		$tribunal = $res->fields['tribunal']; $r.= $tribunal;
	}
	$db->Close();
	echo utf8_encode($r);
}

?>
