<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php //include("../../adodb/adodb.inc.php"); //casa?>
<?php //include('conex.php'); //casa?>
<?php


if ($_GET[usuario] && $_GET[clave]){
	$usuario = $_GET[usuario];
	$clave = $_GET[clave];
	
	if($usuario=="jurispr" AND $clave=="cargaj25"){	
		echo '1'; 
	}else{
		echo '0';
	}
	
	/*$query = "SELECT * FROM juris_usuarios WHERE usuario LIKE '".$usuario."'  AND clave LIKE '".$clave."'";
	$result = $db->Execute($query);// or die("Error in query: $query. " . $db->ErrorMsg());
	if($result==true){
		$cant = $result->RecordCount();
		if($cant==1){echo '1';}
		else{echo '0';}
	}else{echo '2';}
	$db->Close();*/
}else{echo '2';}
?>
